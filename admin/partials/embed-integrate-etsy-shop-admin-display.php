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

$has_token = (string) get_option('user_token') !== '';
$shop_state = class_exists('Embed_Integrate_Etsy_Shop_Pages')
    ? Embed_Integrate_Etsy_Shop_Pages::get_admin_state()
    : [
        'exists'              => false,
        'view_url'            => '',
        'edit_url'            => '',
        'menus'               => [],
        'preferred_menu_id'   => 0,
        'default_add_to_menu' => false,
        'has_classic_menus'   => false,
    ];
$setup_wizard_url = ee_embed360_app_url('embed/etsy/setup');
if (function_exists('ee_whats_new_route_url')) {
    $mapped_setup_url = ee_whats_new_route_url('embed.etsy.setup');
    if ($mapped_setup_url) {
        $setup_wizard_url = $mapped_setup_url;
    }
}
$shop_page_exists = ! empty($shop_state['exists']);
$shop_menus = isset($shop_state['menus']) && is_array($shop_state['menus']) ? $shop_state['menus'] : [];
$has_classic_menus = ! empty($shop_state['has_classic_menus']);
$preferred_menu_id = isset($shop_state['preferred_menu_id']) ? (int) $shop_state['preferred_menu_id'] : 0;

?>
<div class="ee-wrap wrap">
    <?php // WordPress moves admin notices (ours and other plugins') to just after this marker, i.e. above our layout instead of inside the content panel. ?>
    <hr class="wp-header-end">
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
                                    <a href="<?php echo esc_url(ee_embed360_app_url('register')); ?>" target="_blank" rel="noopener noreferrer"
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
                                        esc_url(ee_embed360_app_url('embed/etsy/embed-code'))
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

                            <div id="ee-create-shop-page" <?php echo $has_token ? '' : 'hidden'; ?>>
                                <div class="ee-optionHeader">
                                    <h3 class="ee-title2"><?php esc_html_e('Create Shop Page', 'embed-integrate-etsy-shop'); ?></h3>
                                </div>
                                <div class="ee-fieldsContainer">
                                    <div class="ee-fieldsContainer-description">
                                        <?php esc_html_e('Create a published Shop page with your listings ready to go. You can add it to a menu at the same time.', 'embed-integrate-etsy-shop'); ?>
                                    </div>
                                </div>
                                <div class="ee-fieldsContainer-fieldset">
                                    <div id="ee-create-shop-page-form" <?php echo $shop_page_exists ? 'hidden' : ''; ?>>
                                        <?php if ($has_classic_menus) : ?>
                                            <div class="ee-field ee-shop-page-menu">
                                                <label class="ee-shop-page-menu-label" for="ee-add-to-menu">
                                                    <input type="checkbox" id="ee-add-to-menu" name="ee_add_to_menu" value="1" <?php checked(! empty($shop_state['default_add_to_menu'])); ?>>
                                                    <?php esc_html_e('Add to menu', 'embed-integrate-etsy-shop'); ?>
                                                </label>
                                                <?php if (count($shop_menus) > 1) : ?>
                                                    <label class="ee-shop-page-menu-select-label" for="ee-shop-menu-id">
                                                        <span class="screen-reader-text"><?php esc_html_e('Menu', 'embed-integrate-etsy-shop'); ?></span>
                                                        <select id="ee-shop-menu-id" name="ee_shop_menu_id">
                                                            <?php foreach ($shop_menus as $menu) : ?>
                                                                <option value="<?php echo esc_attr((string) $menu['id']); ?>" <?php selected($preferred_menu_id, (int) $menu['id']); ?>>
                                                                    <?php echo esc_html($menu['name']); ?>
                                                                </option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                    </label>
                                                <?php elseif (count($shop_menus) === 1) : ?>
                                                    <input type="hidden" id="ee-shop-menu-id" value="<?php echo esc_attr((string) $shop_menus[0]['id']); ?>">
                                                <?php endif; ?>
                                            </div>
                                        <?php endif; ?>
                                        <div class="ee-field ee-field-account">
                                            <button type="button" id="ee-create-shop-page-button" class="ee-button ee-button--icon ee-button--small">
                                                <?php esc_html_e('Create Shop Page', 'embed-integrate-etsy-shop'); ?>
                                            </button>
                                            <p id="ee-create-shop-page-status" class="ee-shop-page-status" role="status" aria-live="polite"></p>
                                        </div>
                                    </div>
                                    <div id="ee-create-shop-page-result" <?php echo $shop_page_exists ? '' : 'hidden'; ?>>
                                        <p id="ee-shop-page-ready" class="ee-shop-page-status is-success">
                                            <?php esc_html_e('Your shop page is ready.', 'embed-integrate-etsy-shop'); ?>
                                        </p>
                                        <div class="ee-shop-page-actions">
                                            <a id="ee-shop-page-view" class="ee-button ee-button--icon ee-button--small" href="<?php echo $shop_page_exists ? esc_url($shop_state['view_url']) : '#'; ?>" target="_blank" rel="noopener noreferrer">
                                                <?php esc_html_e('View Shop', 'embed-integrate-etsy-shop'); ?>
                                            </a>
                                            <a id="ee-shop-page-edit" class="ee-button ee-button--icon ee-button--small" href="<?php echo $shop_page_exists ? esc_url($shop_state['edit_url']) : '#'; ?>">
                                                <?php esc_html_e('Edit Page', 'embed-integrate-etsy-shop'); ?>
                                            </a>
                                        </div>
                                        <p id="ee-shop-page-menu-note" class="ee-shop-page-status is-success" hidden></p>
                                        <p id="ee-shop-page-nav-hint" class="ee-shop-page-status" <?php echo ($shop_page_exists && ! $has_classic_menus) ? '' : 'hidden'; ?>>
                                            <?php esc_html_e('Add this page to your site menu in Appearance → Editor → Navigation (or Appearance → Menus).', 'embed-integrate-etsy-shop'); ?>
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="ee-optionHeader">
                                <h3 class="ee-title2"><?php esc_html_e('Setup Wizard', 'embed-integrate-etsy-shop'); ?></h3>
                            </div>
                            <div class="ee-fieldsContainer">
                                <div id="ee-setup-wizard-before-token" class="ee-fieldsContainer-description" <?php echo $has_token ? 'hidden' : ''; ?>>
                                    <?php esc_html_e('Need a walkthrough? Open the Setup Wizard to connect your shop, copy your token, and finish install.', 'embed-integrate-etsy-shop'); ?>
                                </div>
                                <div id="ee-setup-wizard-after-token" class="ee-fieldsContainer-description" <?php echo $has_token ? '' : 'hidden'; ?>>
                                    <?php esc_html_e('Finish the rest of setup in the Embed360 Setup Wizard — sync listings, optional embed blocks, settings, and the install video.', 'embed-integrate-etsy-shop'); ?>
                                </div>
                            </div>
                            <div class="ee-field ee-field-account">
                                <a href="<?php echo esc_url($setup_wizard_url); ?>" target="_blank" rel="noopener noreferrer"
                                    class="ee-button ee-button--icon ee-button--small"><?php esc_html_e('Open Setup Wizard', 'embed-integrate-etsy-shop'); ?></a>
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
