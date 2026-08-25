<?php

/**
 * Provide a admin area view for the plugin.
 *
 * This file is used to markup the admin-facing aspects of the plugin.
 *
 * @see       Etsy360
 * @since      1.0.0
 */
if (! defined('ABSPATH')) {
    exit;
}

$logo_url = plugin_dir_url(__DIR__) . 'imgs/logo.png';

?>
<div class="ee-wrap wrap">
    <div class="ee-body">

        <header class="ee-Header">
            <div class="ee-Header-logo">
                <img src="<?php echo esc_url($logo_url); ?>"
                    width="120" alt="<?php esc_attr_e('Logo', 'embed-integrate-etsy-shop'); ?>" class="ee-Header-logo-desktop">
            </div>
            <nav class="ee-Header-nav" aria-label="<?php esc_attr_e('Etsy Embed sections', 'embed-integrate-etsy-shop'); ?>">
                <a href="#welcome" class="ee-menuItem isActive" data-ee-tab="welcome">
                    <div class="ee-menuItem-title"><?php esc_html_e('Welcome', 'embed-integrate-etsy-shop'); ?></div>
                    <div class="ee-menuItem-description"><?php esc_html_e('Getting Started', 'embed-integrate-etsy-shop'); ?></div>
                </a>
                <a href="#whats-new" class="ee-menuItem" data-ee-tab="whats-new">
                    <div class="ee-menuItem-title"><?php esc_html_e("What's New", 'embed-integrate-etsy-shop'); ?></div>
                    <div class="ee-menuItem-description"><?php esc_html_e('Product updates', 'embed-integrate-etsy-shop'); ?></div>
                </a>
                <a href="#plans" class="ee-menuItem" data-ee-tab="plans">
                    <div class="ee-menuItem-title"><?php esc_html_e('Plans', 'embed-integrate-etsy-shop'); ?></div>
                    <div class="ee-menuItem-description"><?php esc_html_e('Pricing & features', 'embed-integrate-etsy-shop'); ?></div>
                </a>
            </nav>
        </header>

        <section class="ee-Content isNotFull">
            <form action="options.php" method="POST" id="etsy_embed_options">
                <input type="hidden" name="action" value="update">
                <div class="ee-TabPanels">
                    <div id="welcome" class="ee-Page is-active" data-ee-tab-panel="welcome">
                        <div class="ee-sectionHeader">
                            <h2 class="ee-title1 ee-icon-home"><?php esc_html_e('Welcome', 'embed-integrate-etsy-shop'); ?></h2>
                        </div>

                        <div class="ee-Page-row">
                            <div class="ee-fieldsContainer">
                                <div class="ee-fieldsContainer-description">
                                    <?php esc_html_e('Thank you so much for installing and welcome to the installation of Etsy Embed by Embed360!', 'embed-integrate-etsy-shop'); ?>
                                </div>
                                <div class="ee-lg-bannerWrap">
                                    <?php require plugin_dir_path(__FILE__) . 'embed-integrate-etsy-shop-listings-genie-banner.php'; ?>
                                </div>
                            </div>

                            <div class="ee-Page-col">
                                <div class="ee-optionHeader">
                                    <h3 class="ee-title2"><?php esc_html_e('Getting Started', 'embed-integrate-etsy-shop'); ?></h3>
                                </div>
                                <div class="ee-fieldsContainer">
                                    <div class="ee-fieldsContainer-description">
                                        <?php esc_html_e('If you haven\'t already, start by creating your free Embed360 account by clicking the "Create FREE Account" button. You\'ll be asked to log in with your Etsy Account on the next screen.', 'embed-integrate-etsy-shop'); ?>
                                    </div>
                                </div>

                                <div class="ee-field ee-field-account">
                                    <a href="https://app.embed360.co/" target="_blank" rel="noopener noreferrer"
                                        class="ee-button ee-button--icon ee-button--small"><?php esc_html_e('Create FREE Account', 'embed-integrate-etsy-shop'); ?></a>
                                </div>
                            </div>

                            <div class="ee-optionHeader">
                                <h3 class="ee-title2"><?php esc_html_e('User Token', 'embed-integrate-etsy-shop'); ?></h3>
                            </div>
                            <div class="ee-fieldsContainer">
                                <div class="ee-fieldsContainer-description">
                                    <?php
                                    printf(
                                        /* translators: %s: link to Embed Code page */
                                        wp_kses(
                                            __('Next, copy Your User Token found on the <a target="_blank" rel="noopener noreferrer" href="%s">Embed Code Page</a> and paste in the box below, then click the "save token" button.', 'embed-integrate-etsy-shop'),
                                            ['a' => ['target' => [], 'rel' => [], 'href' => []]]
                                        ),
                                        esc_url('https://app.embed360.co/embed/etsy/embed-code')
                                    );
                                    ?>
                                </div>
                            </div>
                            <div class="ee-fieldsContainer-fieldset">
                                <div class="ee-field">
                                    <div id="ee-cnames-list">
                                        <div class="ee-text">
                                            <input type="text" id="user_token" name="etsy_embed_settings[user_token][0]"
                                                value="<?php echo esc_attr(get_option('user_token')); ?>" placeholder="e.g. ert2444qsda44tfadd2344dadd" class="">
                                            <div class="ee-field-description ee-field-description-helper"></div>
                                        </div>
                                    </div>

                                    <div class="ee-field ee-field-account">
                                        <a href="#" id="validate-token-button"
                                            class="ee-button ee-button--icon ee-button--small"><?php esc_html_e('Save Token', 'embed-integrate-etsy-shop'); ?></a>
                                    </div>
                                </div>
                            </div>

                            <div class="ee-optionHeader">
                                <h3 class="ee-title2"><?php esc_html_e('Installation Instructions', 'embed-integrate-etsy-shop'); ?></h3>
                            </div>

                            <div class="ee-fieldsContainer">
                                <div class="ee-fieldsContainer-description">
                                    <?php
                                    printf(
                                        wp_kses(
                                            __('Follow the installation instructions located <a href="%s" target="_blank" rel="noopener noreferrer">here &#8599;</a>, which include both video and written guides.', 'embed-integrate-etsy-shop'),
                                            ['a' => ['href' => [], 'target' => [], 'rel' => []]]
                                        ),
                                        esc_url('https://embed360.helpscoutdocs.com/article/51-wordpress')
                                    );
                                    ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <?php require plugin_dir_path(__FILE__) . 'embed-integrate-etsy-shop-whats-new-display.php'; ?>
                    <?php require plugin_dir_path(__FILE__) . 'embed-integrate-etsy-shop-plans-display.php'; ?>
                </div>
            </form>
        </section>

    </div>

    <?php require plugin_dir_path(__FILE__) . 'embed-integrate-etsy-shop-whats-new-modal.php'; ?>
</div>
