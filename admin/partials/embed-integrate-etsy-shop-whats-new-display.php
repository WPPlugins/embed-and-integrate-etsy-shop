<?php

/**
 * What's New tab — What's Coming + Recently shipped, grouped by feature category.
 *
 * @package Embed_Integrate_Etsy_Shop
 */

if (! defined('ABSPATH')) {
    exit;
}

if (! function_exists('ee_get_whats_new_shipped') || ! function_exists('ee_get_whats_new_categories')) {
    return;
}

$ee_shipped = ee_get_whats_new_shipped();
$ee_coming  = function_exists('ee_get_whats_coming') ? ee_get_whats_coming() : null;

?>
<div id="whats-new" class="ee-Page" data-ee-tab-panel="whats-new" hidden>
    <div class="ee-sectionHeader">
        <h2 class="ee-title1"><?php esc_html_e("What's New", 'embed-integrate-etsy-shop'); ?></h2>
    </div>

    <?php if ($ee_coming && ! empty($ee_coming['categories'])) : ?>
        <section class="ee-whats-coming" aria-labelledby="ee-whats-coming-heading">
            <header class="ee-whats-new-entry__header">
                <h3 id="ee-whats-coming-heading" class="ee-whats-coming__heading">
                    <?php echo esc_html($ee_coming['heading']); ?>
                </h3>
                <?php if (! empty($ee_coming['summary'])) : ?>
                    <p class="ee-whats-new-entry__summary"><?php echo esc_html($ee_coming['summary']); ?></p>
                <?php endif; ?>
            </header>
            <?php
            $ee_block         = $ee_coming;
            $ee_card_modifier = 'ee-whats-new-card--coming';
            require dirname(__FILE__) . '/embed-integrate-etsy-shop-whats-new-categories.php';
            ?>
        </section>
    <?php endif; ?>

    <section class="ee-whats-new-shipped" aria-labelledby="ee-whats-new-shipped-heading">
        <header class="ee-whats-new-entry__header">
            <h3 id="ee-whats-new-shipped-heading" class="ee-whats-new-shipped__heading">
                <?php echo esc_html($ee_shipped['heading']); ?>
            </h3>
            <?php if (! empty($ee_shipped['summary'])) : ?>
                <p class="ee-whats-new-entry__summary"><?php echo esc_html($ee_shipped['summary']); ?></p>
            <?php endif; ?>
        </header>
        <?php
        $ee_block         = $ee_shipped;
        $ee_card_modifier = '';
        require dirname(__FILE__) . '/embed-integrate-etsy-shop-whats-new-categories.php';
        ?>
    </section>
</div>
