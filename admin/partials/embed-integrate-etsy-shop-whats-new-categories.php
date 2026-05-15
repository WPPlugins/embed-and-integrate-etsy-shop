<?php

/**
 * Renders feature categories + cards (expects $ee_block with heading, summary, categories).
 *
 * @package Embed_Integrate_Etsy_Shop
 */

if (! defined('ABSPATH')) {
    exit;
}

if (empty($ee_block['categories']) || ! is_array($ee_block['categories'])) {
    return;
}

$ee_categories_meta = function_exists('ee_get_whats_new_categories') ? ee_get_whats_new_categories() : [];
$ee_category_order  = function_exists('ee_get_whats_new_category_order') ? ee_get_whats_new_category_order() : array_keys($ee_block['categories']);
$ee_card_modifier   = isset($ee_card_modifier) ? $ee_card_modifier : '';
$ee_has_any         = false;

foreach ($ee_category_order as $ee_cat_key) {
    if (function_exists('ee_whats_new_category_has_items') && ee_whats_new_category_has_items($ee_block['categories'], $ee_cat_key)) {
        $ee_has_any = true;
        break;
    }
}

if (! $ee_has_any) {
    return;
}

?>
<div class="ee-whats-new-by-category">
    <?php foreach ($ee_category_order as $ee_cat_key) :
        if (! function_exists('ee_whats_new_category_has_items') || ! ee_whats_new_category_has_items($ee_block['categories'], $ee_cat_key)) {
            continue;
        }

        $ee_cat_meta = isset($ee_categories_meta[$ee_cat_key]) ? $ee_categories_meta[$ee_cat_key] : ['label' => $ee_cat_key, 'description' => ''];
        $ee_cat_id   = 'ee-whats-new-cat-' . sanitize_html_class($ee_cat_key);
        ?>
        <div class="ee-whats-new-category">
            <header class="ee-whats-new-category__header">
                <h4 id="<?php echo esc_attr($ee_cat_id); ?>" class="ee-whats-new-category__title">
                    <?php echo esc_html($ee_cat_meta['label']); ?>
                </h4>
                <?php if (! empty($ee_cat_meta['description'])) : ?>
                    <p class="ee-whats-new-category__description"><?php echo esc_html($ee_cat_meta['description']); ?></p>
                <?php endif; ?>
            </header>
            <?php
            $ee_sections = $ee_block['categories'][$ee_cat_key];
            require dirname(__FILE__) . '/embed-integrate-etsy-shop-whats-new-cards.php';
            ?>
        </div>
    <?php endforeach; ?>
</div>
