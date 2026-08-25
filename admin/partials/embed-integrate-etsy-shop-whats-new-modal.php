<?php

/**
 * One-time What's New modal on the Welcome tab.
 *
 * @package Embed_Integrate_Etsy_Shop
 */

if (! defined('ABSPATH')) {
    exit;
}

if (! function_exists('ee_should_show_whats_new_modal') || ! function_exists('ee_get_whats_new_modal_sections')) {
    return;
}

if (! ee_should_show_whats_new_modal()) {
    return;
}

$ee_modal_sections = ee_get_whats_new_modal_sections();

?>
<div
    class="ee-whats-new-modal"
    id="ee-whats-new-modal"
    role="dialog"
    aria-modal="true"
    aria-labelledby="ee-whats-new-modal-title"
    hidden>
    <div class="ee-whats-new-modal__backdrop" data-ee-modal-close tabindex="-1"></div>
    <div class="ee-whats-new-modal__dialog">
        <header class="ee-whats-new-modal__header">
            <h2 id="ee-whats-new-modal-title" class="ee-whats-new-modal__title">
                <?php esc_html_e("What's New", 'embed-integrate-etsy-shop'); ?>
            </h2>
            <button type="button" class="ee-whats-new-modal__close" data-ee-modal-close aria-label="<?php esc_attr_e('Close', 'embed-integrate-etsy-shop'); ?>">
                <span aria-hidden="true">&times;</span>
            </button>
        </header>
        <div class="ee-whats-new-modal__body">
            <?php foreach ($ee_modal_sections as $ee_section) :
                $ee_link_url = ! empty($ee_section['link_route'])
                    ? ee_whats_new_route_url($ee_section['link_route'])
                    : null;
                $ee_badge_class = function_exists('ee_whats_new_card_badge_class')
                    ? ee_whats_new_card_badge_class($ee_section)
                    : 'ee-whats-new-card__badge ee-whats-new-card__badge--beta';
                ?>
                <article class="ee-whats-new-modal__item">
                    <span class="<?php echo esc_attr($ee_badge_class); ?>"><?php echo esc_html($ee_section['badge']); ?></span>
                    <h3 class="ee-whats-new-modal__item-title"><?php echo esc_html($ee_section['title']); ?></h3>
                    <p class="ee-whats-new-modal__item-description"><?php echo esc_html($ee_section['description']); ?></p>
                    <?php if ($ee_link_url) : ?>
                        <a
                            href="<?php echo esc_url($ee_link_url); ?>"
                            class="ee-whats-new-modal__item-link"
                            target="_blank"
                            rel="noopener noreferrer">
                            <?php esc_html_e('Try it in Embed360', 'embed-integrate-etsy-shop'); ?>
                            <span aria-hidden="true"> &#8599;</span>
                        </a>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        </div>
        <footer class="ee-whats-new-modal__footer">
            <button type="button" class="ee-button ee-whats-new-modal__btn-primary" data-ee-modal-see-all>
                <?php esc_html_e('See all updates', 'embed-integrate-etsy-shop'); ?>
            </button>
            <button type="button" class="ee-whats-new-modal__btn-dismiss" data-ee-modal-dismiss>
                <?php esc_html_e('Dismiss', 'embed-integrate-etsy-shop'); ?>
            </button>
        </footer>
    </div>
</div>
