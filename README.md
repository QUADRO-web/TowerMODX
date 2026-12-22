# Tower

Returns some MODX data like MODX and PHP version to use for site management within external services. Pull in this information via API.

## Endpoints
- Get Infos: https://yourdomain.de/assets/components/tower/connector.php?action=getinfo&site-key=XXXXXX

## Settings
- Site-Key (required)
- IP-Whitelist (optional but recommended)
- Tower-URL (optional, address of the Tower software, required for news in the dashboard widget)

## Dashboard widget
Shows the current news for the installed MODX version from the Tower software, otherwise a default welcome text. News are cached for one hour (10 minutes if Tower is not available).

