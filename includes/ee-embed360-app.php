<?php

/**
 * Embed360 app origin used for widgets, Plans, and admin deep links.
 *
 * Override in wp-config.php for local testing:
 *
 *     define('EE_EMBED360_APP_URL', 'https://embed360.test');
 *
 * @package Embed_Integrate_Etsy_Shop
 */

if (! defined('ABSPATH')) {
    exit;
}

if (! defined('EE_EMBED360_APP_URL_DEFAULT')) {
    define('EE_EMBED360_APP_URL_DEFAULT', 'https://app.embed360.co');
}

/**
 * Base Embed360 app URL with no trailing slash.
 *
 * @param string $path Optional path, with or without a leading slash.
 * @return string
 */
function ee_embed360_app_url($path = '')
{
    $base = EE_EMBED360_APP_URL_DEFAULT;

    if (defined('EE_EMBED360_APP_URL') && is_string(EE_EMBED360_APP_URL) && EE_EMBED360_APP_URL !== '') {
        $base = EE_EMBED360_APP_URL;
    } elseif (ee_embed360_is_local_environment()) {
        $base = 'https://embed360.test';
    }

    $base = untrailingslashit(trim($base));

    if (function_exists('apply_filters')) {
        $filtered = apply_filters('ee_embed360_app_url', $base);
        if (is_string($filtered) && $filtered !== '') {
            $base = untrailingslashit(trim($filtered));
        }
    }

    $path = ltrim((string) $path, '/');

    if ($path === '') {
        return $base;
    }

    return $base . '/' . $path;
}

/**
 * Whether this WordPress site is a local environment.
 *
 * @return bool
 */
function ee_embed360_is_local_environment()
{
    if (defined('WP_ENVIRONMENT_TYPE') && WP_ENVIRONMENT_TYPE === 'local') {
        return true;
    }

    return function_exists('wp_get_environment_type') && wp_get_environment_type() === 'local';
}

/**
 * Public widget script. Override with EE_EMBED360_APP_URL or the ee_embed360_widget_js_url filter.
 *
 * @return string
 */
function ee_embed360_widget_js_url()
{
    $url = ee_embed360_app_url('widgets/js/embed360.js');

    if (function_exists('apply_filters')) {
        $filtered = apply_filters('ee_embed360_widget_js_url', $url);
        if (is_string($filtered) && $filtered !== '') {
            return $filtered;
        }
    }

    return $url;
}

/**
 * Scheme + host (+ port) for resource hints.
 *
 * @return string
 */
function ee_embed360_app_origin()
{
    $parts = wp_parse_url(ee_embed360_app_url());

    if (empty($parts['scheme']) || empty($parts['host'])) {
        return EE_EMBED360_APP_URL_DEFAULT;
    }

    $origin = $parts['scheme'] . '://' . $parts['host'];

    if (! empty($parts['port'])) {
        $origin .= ':' . $parts['port'];
    }

    return $origin;
}

/**
 * Hostname for dns-prefetch.
 *
 * @return string
 */
function ee_embed360_app_host()
{
    $host = wp_parse_url(ee_embed360_app_url(), PHP_URL_HOST);

    return $host ? $host : 'app.embed360.co';
}
