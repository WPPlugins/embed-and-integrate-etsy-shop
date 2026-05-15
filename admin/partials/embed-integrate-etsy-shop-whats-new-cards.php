<?php

/**
 * Feature cards grid for What's New / What's Coming (expects $ee_sections, optional $ee_card_modifier).
 *
 * @package Embed_Integrate_Etsy_Shop
 */

if (! defined('ABSPATH')) {
    exit;
}

if (empty($ee_sections) || ! is_array($ee_sections)) {
    return;
}

$ee_card_modifier = isset($ee_card_modifier) ? $ee_card_modifier : '';

?>
<div class="ee-whats-new-entry__cards">
    <?php foreach ($ee_sections as $ee_section) :
        $ee_link_url = ! empty($ee_section['link_route']) && function_exists('ee_whats_new_route_url')
            ? ee_whats_new_route_url($ee_section['link_route'])
            : null;
        $ee_badge_class = function_exists('ee_whats_new_card_badge_class')
            ? ee_whats_new_card_badge_class($ee_section)
            : 'ee-whats-new-card__badge';
        $ee_card_classes = 'ee-whats-new-card';
        if ($ee_card_modifier) {
            $ee_card_classes .= ' ' . $ee_card_modifier;
        }
        ?>
        <div class="<?php echo esc_attr($ee_card_classes); ?>">
            <div class="ee-whats-new-card__meta">
                <span class="<?php echo esc_attr($ee_badge_class); ?>"><?php echo esc_html($ee_section['badge']); ?></span>
                <?php if (! empty($ee_section['period'])) : ?>
                    <span class="ee-whats-new-card__period"><?php echo esc_html($ee_section['period']); ?></span>
                <?php endif; ?>
            </div>
            <h4 class="ee-whats-new-card__title"><?php echo esc_html($ee_section['title']); ?></h4>
            <p class="ee-whats-new-card__description"><?php echo esc_html($ee_section['description']); ?></p>
            <?php if ($ee_link_url) : ?>
                <a
                    href="<?php echo esc_url($ee_link_url); ?>"
                    class="ee-whats-new-card__link"
                    target="_blank"
                    rel="noopener noreferrer">
                    <?php esc_html_e('Open in Embed360', 'embed-integrate-etsy-shop'); ?>
                    <span aria-hidden="true"> &#8599;</span>
                </a>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
</div>
