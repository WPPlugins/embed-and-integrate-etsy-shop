# wp-plugin-embed-and-integrate-etsy-shop

## Local development

Point the plugin at a local Embed360 app by adding this to `wp-config.php` (above “That's all, stop editing!”):

```php
define('EE_EMBED360_APP_URL', 'https://embed360.test');
```

Leave the constant undefined for production (`https://app.embed360.co`).

Local WordPress sites (`WP_ENVIRONMENT_TYPE` = `local`) automatically load `embed360.js` from `https://embed360.test`. Set `EE_EMBED360_APP_URL` if you need a different origin.

The widget script, Plans embed, Setup Wizard, and other admin app links all use this base.
