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
$ee_highlights     = isset($ee_banner['highlights']) && is_array($ee_banner['highlights']) ? $ee_banner['highlights'] : [];

?>
<div class="ee-lg-banner">
    <div class="ee-lg-banner__brand">
        <img
            src="<?php echo esc_url($ee_lg_logo_url); ?>"
            alt="<?php echo esc_attr__('Embed360', 'embed-integrate-etsy-shop'); ?>"
            class="ee-lg-banner__logo"
            width="140"
            height="40"
            loading="lazy"
            decoding="async">
    </div>
    <div class="ee-lg-banner__body">
        <div class="ee-lg-banner__badges">
            <span class="ee-lg-banner__badge <?php echo esc_attr($ee_lg_badge_class); ?>"><?php echo esc_html($ee_banner['badge']); ?></span>
        </div>
        <h3 class="ee-lg-banner__title"><?php echo esc_html($ee_banner['title']); ?></h3>
        <p class="ee-lg-banner__subtitle"><?php echo esc_html($ee_banner['description']); ?></p>
        <?php if (! empty($ee_highlights)) : ?>
            <ul class="ee-lg-banner__highlights">
                <?php foreach ($ee_highlights as $ee_highlight) :
                    $ee_modifier = ! empty($ee_highlight['modifier']) ? $ee_highlight['modifier'] : '';
                    ?>
                    <li class="ee-lg-banner__highlight <?php echo esc_attr($ee_modifier); ?>">
                        <span class="ee-lg-banner__highlight-label"><?php echo esc_html($ee_highlight['label']); ?></span>
                        <span class="ee-lg-banner__highlight-detail"><?php echo esc_html($ee_highlight['detail']); ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>
    <div class="ee-lg-banner__cta">
        <a href="<?php echo esc_url($ee_lg_banner_url); ?>" class="ee-lg-banner__btn">
            <?php echo esc_html($ee_banner['cta']); ?> &rarr;
        </a>
    </div>
</div>
