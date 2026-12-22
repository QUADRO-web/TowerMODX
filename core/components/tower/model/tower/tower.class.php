<?php
/**
 * @package Tower
 */
class Tower {

    public $modx;

    /**
     * Tower constructor
     *
     * @param MODX A reference to the MODX instance.
     */
     public function __construct(modX &$modx, array $config = array())
     {
        // init modx
        $this->modx = & $modx;
    }


    public function getData()
    {
        $data = array();

        // MODX infos
        $data['version'] = include MODX_CORE_PATH . 'docs/version.inc.php';
        $data['manager_url'] = $this->modx->getOption('manager_url');
        $data['core_outside_root'] = strpos(MODX_CORE_PATH, MODX_BASE_PATH) === false;
        $data['base_url'] = MODX_BASE_URL;
        $errorFile = $this->modx->getOption('cache_path') . 'logs/error.log';
        $data['error_log_size'] = file_exists($errorFile) ? filesize($errorFile) : 0;

        // server infos
        $data['php_version'] = PHP_VERSION;
        $data['disk_free_space'] = @disk_free_space(MODX_BASE_PATH);
        $data['disk_total_space'] = @disk_total_space(MODX_BASE_PATH);

        // user infos
        $data['users'] = $this->modx->getCount('modUser');
        $data['users_sudo'] = $this->modx->getCount('modUser', ['sudo' => true]);

        return $data;
    }


    // check Security
    public function checkSecurity()
    {
        // check if site key is empty
        if (!array_key_exists('site-key', $_REQUEST)) {
            http_response_code(401);
            return json_encode(['success' => false, 'message' => 'Missing authentication.']);
        }

        // check for correct site key
        $siteKey = (string) $this->modx->getOption('tower.site_key');
        if (empty($siteKey) || !is_string($_REQUEST['site-key']) || !hash_equals($siteKey, $_REQUEST['site-key'])) {
            http_response_code(401);
            return json_encode(['success' => false, 'message' => 'Missing authentication.']);
        }

        // check for correct ip
        if (!empty($this->modx->getOption('tower.ip_whitelist'))) {
            $ips = array_map('trim', explode(',', $this->modx->getOption('tower.ip_whitelist')));
            if (!in_array($_SERVER['REMOTE_ADDR'], $ips, true)) {
                http_response_code(401);
                return json_encode(['success' => false, 'message' => 'Missing authentication.']);
            }
        }

        return true;
    }


    /**
     * Get the current news for the dashboard widget from the Tower software.
     * The result is cached, so the dashboard does not have to wait for Tower.
     *
     * @return array|null
     */
    public function getNews()
    {
        $apiUrl = rtrim(trim((string) $this->modx->getOption('tower.api_url')), '/');
        $siteKey = (string) $this->modx->getOption('tower.site_key');
        if ($apiUrl === '' || $siteKey === '') return null;

        $version = $this->modx->getVersionData();
        $version = $version['full_version'];

        // new key after a MODX update or if the settings change
        $cacheKey = 'news/' . md5($apiUrl . $siteKey . $version);
        $cacheOptions = array(xPDO::OPT_CACHE_KEY => 'tower');

        $cached = $this->modx->getCacheManager()->get($cacheKey, $cacheOptions);
        if (is_array($cached)) return $cached['news'];

        $response = $this->requestNews($apiUrl, $siteKey, $version);
        $news = $response ? $this->prepareNews($response['data']) : null;

        // try again sooner if Tower was not available
        $cached = array('news' => $news);
        $this->modx->getCacheManager()->set($cacheKey, $cached, $response ? 3600 : 600, $cacheOptions);

        return $news;
    }


    /**
     * @return array|null The decoded response or null if the request failed
     */
    private function requestNews($apiUrl, $siteKey, $version)
    {
        if (!function_exists('curl_init')) return null;

        $curl = curl_init($apiUrl . '/api/widget-news?version=' . rawurlencode($version));
        curl_setopt_array($curl, array(
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 2,
            CURLOPT_TIMEOUT => 4,
            CURLOPT_HTTPHEADER => array('Accept: application/json', 'X-Site-Key: ' . $siteKey),
        ));
        $body = curl_exec($curl);
        $status = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        $error = curl_error($curl);

        $response = $status === 200 ? json_decode($body, true) : null;
        if (!is_array($response) || !array_key_exists('data', $response)) {
            $this->modx->log(modX::LOG_LEVEL_ERROR, '[Tower] Could not load widget news (HTTP ' . $status . ') ' . $error);
            return null;
        }

        return $response;
    }


    /**
     * Only accept complete news with http(s) links
     *
     * @return array|null
     */
    private function prepareNews($data)
    {
        if (!is_array($data)) return null;

        $news = array();
        foreach (array('title', 'text', 'image', 'button_text', 'button_url') as $field) {
            $news[$field] = isset($data[$field]) && is_string($data[$field]) ? trim($data[$field]) : '';
        }

        if ($news['title'] === '') return null;
        foreach (array('image', 'button_url') as $field) {
            if (!preg_match('#^https?://#i', $news[$field])) $news[$field] = '';
        }

        return $news;
    }

}
