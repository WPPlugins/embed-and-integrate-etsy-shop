<?php

/**
 * Shared admin promo banner (welcome screen + admin notice) — links to What's New.
 *
 * @package Embed_Integrate_Etsy_Shop
 */
if (! defined('ABSPATH')) {
    exit;
}

if (! function_exists('ee_get_promo_banner_content') || ! function_exists('ee_get_promo_banner_url')) {
    return;
}

$ee_banner         = ee_get_promo_banner_content();
$ee_lg_logo_url    = plugin_dir_url(dirname(__DIR__) . '/class-embed-integrate-etsy-shop-admin.php') . 'imgs/logo-white.png';
$ee_lg_banner_url  = ee_get_promo_banner_url();
$ee_lg_badge_class = $ee_banner['badge_class'];

?>
<a href="<?php echo esc_url($ee_lg_banner_url); ?>" class="ee-lg-banner">
    <span class="ee-lg-banner__brand">
        <img
            src="<?php echo esc_url($ee_lg_logo_url); ?>"
            alt="<?php echo esc_attr__('Embed360', 'embed-integrate-etsy-shop'); ?>"
            class="ee-lg-banner__logo"
            width="140"
            height="40"
            loading="lazy"
            decoding="async">
    </span>
    <span class="ee-lg-banner__body">
        <span class="ee-lg-banner__badges">
            <span class="ee-lg-banner__badge <?php echo esc_attr($ee_lg_badge_class); ?>"><?php echo esc_html($ee_banner['badge']); ?></span>
        </span>
        <span class="ee-lg-banner__title"><?php echo esc_html($ee_banner['title']); ?></span>
        <span class="ee-lg-banner__subtitle"><?php echo esc_html($ee_banner['description']); ?></span>
    </span>
    <span class="ee-lg-banner__cta">
        <span class="ee-lg-banner__btn"><?php echo esc_html($ee_banner['cta']); ?> &rarr;</span>
    </span>
</a>
