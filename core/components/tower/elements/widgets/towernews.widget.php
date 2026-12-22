<?php
/**
 * Tower News Widget
 *
 * Shows the current news from the Tower software or a default welcome text.
 *
 * @package tower
 * @subpackage widget
 */

class modDashboardWidgetTowerNews extends modDashboardWidgetInterface
{
    /**
     * Renders the content of the block in the appropriate size
     * @return string
     */
    public function process()
    {
        $output = $this->render();
        if (!empty($output)) {
            $widgetArray = $this->widget->toArray();
            $widgetArray['content'] = $output;
            $widgetArray['class'] = 'tower-widget';
            $output = $this->getFileChunk('dashboard/block.tpl', $widgetArray);
            $output = preg_replace('@\[\[(?:[^]\[]+|(?R))*+]]@i', '', $output);
        }
        return $output;
    }

    /**
     * @return string
     */
    public function render()
    {
        $corePath = $this->modx->getOption('tower.core_path', null, $this->modx->getOption('core_path') . 'components/tower/');
        $assetsUrl = $this->modx->getOption('tower.assets_url', null, $this->modx->getOption('assets_url') . 'components/tower/');

        /** @var Tower $tower */
        $tower = $this->modx->getService('tower', 'Tower', $corePath . 'model/tower/', array('core_path' => $corePath));

        $news = $tower ? $tower->getNews() : null;
        if (!$news) {
            $news = array(
                'title' => $this->modx->lexicon('towernews.default_title'),
                'text' => $this->modx->lexicon('towernews.default_text'),
                'image' => $assetsUrl . 'img/widget-default.jpg',
                'button_text' => '',
                'button_url' => '',
            );
        }

        $text = '';
        if ($news['text'] !== '') {
            $text = '<p class="towerWidget__text">' . nl2br($this->escape($news['text'])) . '</p>';
        }

        $button = '';
        if ($news['button_text'] !== '' && $news['button_url'] !== '') {
            $button = '<a class="towerWidget__button" href="' . $this->escape($news['button_url']) . '" target="_blank" rel="noopener noreferrer">' . $this->escape($news['button_text']) . '</a>';
        }

        // characters that could end the url('...') in the style attribute
        $image = str_replace(array('\\', "'", '"', '(', ')', ' ', "\n", "\r"), array('%5C', '%27', '%22', '%28', '%29', '%20', '', ''), $news['image']);

        return $this->getFileChunk($corePath . 'templates/towernews.widget.tpl', array(
            'title' => $this->escape($news['title']),
            'text' => $text,
            'button' => $button,
            'image' => $this->escape($image),
        ));
    }

    /**
     * Escapes HTML and MODX tags
     *
     * @param string $value
     * @return string
     */
    private function escape($value)
    {
        return str_replace(array('[', ']', '`'), array('&#91;', '&#93;', '&#96;'), htmlspecialchars($value, ENT_QUOTES, 'UTF-8'));
    }
}

return 'modDashboardWidgetTowerNews';
