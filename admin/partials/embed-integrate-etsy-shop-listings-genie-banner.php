<?php

/**
 * Shared Listings Genie promo banner markup (welcome screen + admin notice).
 *
 * @package Embed_Integrate_Etsy_Shop
 */
if (! defined('ABSPATH')) {
    exit;
}

$ee_lg_logo_url = plugin_dir_url(dirname(__DIR__) . '/class-embed-integrate-etsy-shop-admin.php') . 'imgs/logo-white.png';

?>
<a href="https://app.embed360.co/listings-genie/optimize" class="ee-lg-banner" target="_blank" rel="noopener noreferrer">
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
            <span class="ee-lg-banner__badge ee-lg-banner__badge--new">New feature</span>
        </span>
        <span class="ee-lg-banner__title">Try Listings Genie FREE — optimize titles, tags, and descriptions in minutes.</span>
        <span class="ee-lg-banner__subtitle">Easy to use, just pick a listing, and let Listings Genie do the rest.</span>
    </span>
    <span class="ee-lg-banner__cta">
        <span class="ee-lg-banner__btn">Try Listings Genie →</span>
    </span>
</a>
