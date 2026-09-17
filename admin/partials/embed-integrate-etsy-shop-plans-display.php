<?php

/**
 * Plans tab — Embed360 pricing embed.
 *
 * @package Embed_Integrate_Etsy_Shop
 */

if (! defined('ABSPATH')) {
    exit;
}

?>
<div id="plans" class="ee-Page ee-Page--plans" data-ee-tab-panel="plans" hidden>
    <div class="ee-sectionHeader">
        <h2 class="ee-title1"><?php esc_html_e('Plans', 'embed-integrate-etsy-shop'); ?></h2>
    </div>

    <div class="ee-fieldsContainer">
        <div class="ee-fieldsContainer-description">
            <?php esc_html_e('Compare Embed360 plans for Etsy Embed, listing tools, and Pro features like listing videos. Upgrade anytime from your Embed360 account.', 'embed-integrate-etsy-shop'); ?>
        </div>
    </div>

    <div class="ee-plans-embed is-loading" id="ee-plans-embed">
        <div class="ee-plans-embed__stage">
            <div class="ee-plans-embed__loading" aria-live="polite" aria-busy="true">
                <span class="ee-plans-embed__spinner" aria-hidden="true"></span>
                <span class="ee-plans-embed__loading-text"><?php esc_html_e('Loading plans…', 'embed-integrate-etsy-shop'); ?></span>
            </div>
            <div class="ee-plans-embed__mount" aria-hidden="true">
                <div data-embed360-plans></div>
            </div>
            <div class="ee-plans-embed__error" hidden>
                <p class="ee-plans-embed__error-text"></p>
                <button type="button" id="ee-plans-embed-retry" class="ee-button ee-button--icon ee-button--small">
                    <?php esc_html_e('Try again', 'embed-integrate-etsy-shop'); ?>
                </button>
            </div>
        </div>
    </div>
</div>
