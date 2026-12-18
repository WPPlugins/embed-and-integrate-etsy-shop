<?php

/**
 * The admin-specific functionality of the plugin.
 *
 * @see       Etsy360
 * @since      1.0.0
 */

/**
 * The admin-specific functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the admin-specific stylesheet and JavaScript.
 *
 * @author     Etsy360 <info@etsy360.com>
 */
class Embed_Integrate_Etsy_Shop_Admin
{
    /**
     * The ID of this plugin.
     *
     * @since    1.0.0
     *
     * @var string the ID of this plugin
     */
    private $plugin_name;

    /**
     * The version of this plugin.
     *
     * @since    1.0.0
     *
     * @var string the current version of this plugin
     */
    private $version;

    /**
     * Initialize the class and set its properties.
     *
     * @since    1.0.0
     *
     * @param string $plugin_name the name of this plugin
     * @param string $version     the version of this plugin
     */
    public function __construct($plugin_name, $version)
    {
        $this->plugin_name = $plugin_name;
        $this->version     = $version;

        add_action('admin_head', [$this, 'print_banner_resource_hints'], 1);
    }

    /**
     * Absolute path to the admin directory (trailing slash).
     *
     * @return string
     */
    private function admin_path()
    {
        return plugin_dir_path(__FILE__);
    }

    /**
     * Load shared What's New / banner data if present.
     *
     * @return bool Whether the data file was loaded.
     */
    private function load_whats_new_data()
    {
        if (function_exists('ee_get_promo_banner_content')) {
            return true;
        }

        $data_file = $this->admin_path() . 'includes/ee-whats-new-data.php';

        if (! is_readable($data_file)) {
            return false;
        }

        require_once $data_file;

        return function_exists('ee_get_promo_banner_content');
    }

    /**
     * Register the stylesheets for the admin area.
     *
     * @since    1.0.0
     */
    public function enqueue_styles($hook_suffix = '')
    {
        if ($this->should_enqueue_listings_genie_notice_assets()) {
            $this->enqueue_listings_genie_notice_styles();
        }

        if ($hook_suffix !== 'toplevel_page_etsy_embed') {
            return;
        }

        wp_enqueue_style($this->plugin_name, plugin_dir_url(__FILE__) . 'css/embed-integrate-etsy-shop-admin.css', [], $this->version, 'all');
    }

    /**
     * Register the JavaScript for the admin area.
     *
     * @since    1.0.0
     */
    public function enqueue_scripts($hook_suffix = '')
    {
        if ($this->should_enqueue_listings_genie_notice_assets()) {
            $this->enqueue_listings_genie_notice_script();
        }

        if ($hook_suffix !== 'toplevel_page_etsy_embed') {
            return;
        }

        add_action('admin_head', [$this, 'print_plans_embed_resource_hints'], 1);

        wp_enqueue_script($this->plugin_name, plugin_dir_url(__FILE__) . 'js/embed-integrate-etsy-shop-admin.js', ['jquery'], $this->version, false);
        wp_enqueue_script(
            $this->plugin_name . '-plans',
            ee_embed360_app_url('embed/plans.js'),
            [],
            null,
            true
        );
        wp_script_add_data($this->plugin_name . '-plans', 'defer', true);
        $this->load_whats_new_data();
        $setup_wizard_url = ee_embed360_app_url('embed/etsy/setup');
        if (function_exists('ee_whats_new_route_url')) {
            $mapped_setup_url = ee_whats_new_route_url('embed.etsy.setup');
            if ($mapped_setup_url) {
                $setup_wizard_url = $mapped_setup_url;
            }
        }
        $shop_state = Embed_Integrate_Etsy_Shop_Pages::get_admin_state();
        wp_localize_script(
            $this->plugin_name,
            'ee_embed_admin',
            [
                'ajaxurl'                   => admin_url('admin-ajax.php'),
                'listingsGenieDismissNonce' => wp_create_nonce('ee_dismiss_listings_genie'),
                'whatsNewDismissNonce'      => wp_create_nonce('ee_dismiss_whats_new_modal'),
                'createShopNonce'           => wp_create_nonce('ee_create_shop_page'),
                'saveTokenNonce'            => wp_create_nonce('ee_save_user_token'),
                'savingLabel'               => __('Saving…', 'embed-integrate-etsy-shop'),
                'saveTokenError'            => __('Could not save the token. Please try again.', 'embed-integrate-etsy-shop'),
                'setupWizardUrl'            => $setup_wizard_url,
                'shopPage'                  => [
                    'exists'  => ! empty($shop_state['exists']),
                    'viewUrl' => $shop_state['view_url'],
                    'editUrl' => $shop_state['edit_url'],
                ],
                'createShopError'           => __('Could not create the shop page. Please try again.', 'embed-integrate-etsy-shop'),
                'shopPageCreated'           => __('Your shop page is ready.', 'embed-integrate-etsy-shop'),
                'shopPageMenuAdded'         => __('Added to your menu.', 'embed-integrate-etsy-shop'),
                'shopPageNavHint'           => __('Add this page to your site menu in Appearance → Editor → Navigation (or Appearance → Menus).', 'embed-integrate-etsy-shop'),
                'plansErrorMessage'         => __('Unable to load plans right now. Please refresh or try again.', 'embed-integrate-etsy-shop'),
                'plansScriptUrl'            => ee_embed360_app_url('embed/plans.js'),
                'plansDataUrl'              => ee_embed360_app_url('plans/embed'),
            ]
        );
    }

    /**
     * Warm connections to Embed360 before the plans embed script runs.
     *
     * @since 1.1.3
     */
    public function print_plans_embed_resource_hints()
    {
        $origin     = ee_embed360_app_origin();
        $host       = ee_embed360_app_host();
        $plans_js   = ee_embed360_app_url('embed/plans.js');
        $plans_data = ee_embed360_app_url('plans/embed');

        echo '<link rel="dns-prefetch" href="//' . esc_attr($host) . '">' . "\n";
        echo '<link rel="preconnect" href="' . esc_url($origin) . '" crossorigin>' . "\n";
        echo '<link rel="preload" href="' . esc_url($plans_js) . '" as="script">' . "\n";
        echo '<link rel="prefetch" href="' . esc_url($plans_data) . '" crossorigin>' . "\n";
    }

    /**
     * Listings Genie promo on other wp-admin screens (hidden on the plugin page and when dismissed).
     *
     * @since 1.0.9
     */
    public function maybe_listings_genie_admin_notice()
    {
        if (! $this->should_enqueue_listings_genie_notice_assets()) {
            return;
        }

        if (! $this->load_whats_new_data()) {
            return;
        }

        // "inline" stops WordPress's common.js from relocating the notice after load, which made the banner jump.
        echo '<div class="notice inline ee-listings-genie-admin-notice-wrap" role="region" aria-label="' . esc_attr__("Etsy Embed — What's New", 'embed-integrate-etsy-shop') . '">';
        $ee_lg_show_dismiss = true;
        require $this->admin_path() . 'partials/embed-integrate-etsy-shop-listings-genie-banner.php';
        unset($ee_lg_show_dismiss);
        echo '</div>';
    }

    /**
     * Whether the Listings Genie admin notice should render (and its assets enqueue).
     *
     * @return bool
     */
    private function should_enqueue_listings_genie_notice_assets()
    {
        if (! is_admin() || ! current_user_can('manage_options')) {
            return false;
        }

        if (! $this->load_whats_new_data()) {
            return false;
        }

        if (! function_exists('ee_should_show_admin_banner_notice') || ! ee_should_show_admin_banner_notice()) {
            return false;
        }

        if (isset($_GET['page']) && sanitize_key(wp_unslash($_GET['page'])) === 'etsy_embed') {
            return false;
        }

        $screen = function_exists('get_current_screen') ? get_current_screen() : null;

        if ($screen && $screen->id === 'toplevel_page_etsy_embed') {
            return false;
        }

        return true;
    }

    /**
     * Banner styles for Listings Genie admin notice on non-plugin screens.
     *
     * @since 1.1.0
     */
    private function enqueue_listings_genie_notice_styles()
    {
        $this->enqueue_banner_stylesheet();
    }

    /**
     * Stylesheet handle for the shared promo banner.
     *
     * @return string
     */
    private function get_banner_stylesheet_handle()
    {
        return $this->plugin_name . '-banner';
    }

    /**
     * Enqueue banner CSS plus inline layout rules to prevent admin FOUC / layout shift.
     *
     * @since 1.2.2
     */
    private function enqueue_banner_stylesheet()
    {
        $handle = $this->get_banner_stylesheet_handle();

        wp_enqueue_style(
            $handle,
            plugin_dir_url(__FILE__) . 'css/embed-integrate-etsy-shop-admin-banner.css',
            [],
            $this->version,
            'all'
        );
        wp_add_inline_style($handle, $this->get_banner_critical_css());
    }

    /**
     * Minimal banner layout rules printed with the stylesheet for first paint.
     *
     * @return string
     */
    private function get_banner_critical_css()
    {
        return '.ee-listings-genie-admin-notice-wrap.notice{margin:20px 20px 24px 2px;clear:both;padding:0;border:0;background:transparent;box-shadow:none}@media(max-width:782px){.ee-listings-genie-admin-notice-wrap.notice{margin:16px 20px 20px 2px}}'
            . '.ee-lg-banner{min-height:132px;display:flex;align-items:center;gap:24px;padding:22px 28px;position:relative;box-sizing:border-box;background:linear-gradient(120deg,#fff 0%,#f5f1ff 55%,#fbeaf3 100%);border:1px solid #e8d8ef;border-radius:20px;flex-wrap:wrap;color:#1a1a2e;font-family:Inter,-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,sans-serif}'
            . '.ee-lg-banner__brand{flex-shrink:0;display:flex;flex-direction:column;align-items:stretch;justify-content:center;gap:6px;min-width:148px;box-sizing:border-box}'
            . '.ee-lg-banner__brand-mark{display:flex;align-items:center}.ee-lg-banner__brand-label{align-self:flex-start;font-size:11px;font-weight:600;line-height:1.2;color:#4a4a6a;letter-spacing:.04em;text-transform:uppercase}'
            . '.ee-lg-banner__logo{display:block;height:44px;width:148px;max-width:148px;object-fit:contain}'
            . '.ee-lg-banner__body{flex:1 1 260px;min-width:0}'
            . '.ee-lg-banner__highlights{display:flex;flex-wrap:wrap;gap:8px;margin:12px 0 0;padding:0;list-style:none}'
            . '@media(max-width:782px){.ee-lg-banner{flex-direction:column;align-items:stretch}.ee-lg-banner__body{flex:0 0 auto}.ee-lg-banner__brand{align-self:center;align-items:center}}';
    }

    /**
     * Preload the banner logo so the brand block does not resize after first paint.
     *
     * @since 1.2.2
     */
    public function print_banner_resource_hints()
    {
        if (! $this->should_print_banner_resource_hints()) {
            return;
        }

        $logo_url = plugin_dir_url(__FILE__) . 'imgs/logo.png';
        echo '<link rel="preload" href="' . esc_url($logo_url) . '" as="image">' . "\n";
    }

    /**
     * Whether the welcome banner or wp-admin notice banner is shown on this request.
     *
     * @return bool
     */
    private function should_print_banner_resource_hints()
    {
        return $this->should_enqueue_listings_genie_notice_assets();
    }

    /**
     * Dismiss script for Listings Genie admin notice on non-plugin screens.
     *
     * @since 1.1.0
     */
    private function enqueue_listings_genie_notice_script()
    {
        $notice_handle = $this->plugin_name . '-notice';
        wp_enqueue_script(
            $notice_handle,
            plugin_dir_url(__FILE__) . 'js/embed-integrate-etsy-shop-admin-notice.js',
            ['jquery'],
            $this->version,
            true
        );
        wp_localize_script(
            $notice_handle,
            'ee_embed_admin',
            [
                'ajaxurl'                   => admin_url('admin-ajax.php'),
                'listingsGenieDismissNonce' => wp_create_nonce('ee_dismiss_listings_genie'),
            ]
        );
    }

    /**
     * Persist dismissal of the Listings Genie admin notice.
     *
     * @since 1.0.9
     */
    public function dismiss_listings_genie_notice_callback()
    {
        check_ajax_referer('ee_dismiss_listings_genie', 'nonce');

        if (! current_user_can('manage_options')) {
            wp_send_json_error(null, 403);
        }

        if (! $this->load_whats_new_data() || ! function_exists('ee_admin_banner_notice_dismiss_meta_key')) {
            wp_send_json_error(null, 500);
        }

        update_user_meta(get_current_user_id(), ee_admin_banner_notice_dismiss_meta_key(), '1');
        wp_send_json_success();
    }

    /**
     * Register admin menu.
     *
     * @since 1.0.0
     */
    public function embed_etsy_menu()
    {
        // Top-level page
        $page_title = __('Etsy Embed');
        $menu_title = __('Etsy Embed');
        $capability = 'manage_options';
        $menu_slug  = 'etsy_embed';
        $function   = 'display_options_page';
        $icon       = plugin_dir_url(__FILE__) . '/imgs/icon-16x16.png';
        $position   = 3;

        add_menu_page($page_title, $menu_title, $capability, $menu_slug, [$this, $function], $icon, $position);
    }

    public function display_options_page()
    {
        $this->load_whats_new_data();
        require_once $this->admin_path() . 'partials/' . $this->plugin_name . '-admin-display.php';
    }

    /**
     * Persist dismissal of the What's New modal for the current release.
     *
     * @since 1.1.0
     */
    public function dismiss_whats_new_modal_callback()
    {
        check_ajax_referer('ee_dismiss_whats_new_modal', 'nonce');

        if (! current_user_can('manage_options')) {
            wp_send_json_error(null, 403);
        }

        if (! $this->load_whats_new_data()) {
            wp_send_json_error(null, 500);
        }

        update_user_meta(get_current_user_id(), ee_whats_new_modal_dismiss_meta_key(), '1');
        wp_send_json_success();
    }

    public function ee_ajax()
    {
        echo '<script type="text/javascript">
        var ajaxurl = "' . admin_url('admin-ajax.php') . '";
        </script>
        ';
    }

    /***
     * Save user token using Ajax request
     */
    public function save_user_token_callback()
    {
        check_ajax_referer('ee_save_user_token', 'nonce');

        if (! current_user_can('manage_options')) {
            wp_send_json_error(null, 403);
        }

        $token = isset($_POST['token']) ? sanitize_text_field(wp_unslash($_POST['token'])) : '';
        update_option('user_token', $token);
        wp_send_json_success();
    }

    /**
     * Publish a Shop page with [embed360_shop] and optionally add it to a classic menu.
     *
     * @since 1.3.0
     */
    public function create_shop_page_callback()
    {
        check_ajax_referer('ee_create_shop_page', 'nonce');

        if (! current_user_can('manage_options') || ! current_user_can('edit_pages')) {
            wp_send_json_error(
                [
                    'message' => __('You do not have permission to create pages.', 'embed-integrate-etsy-shop'),
                ],
                403
            );
        }

        $add_to_menu = isset($_POST['add_to_menu']) && (string) wp_unslash($_POST['add_to_menu']) === '1';
        $menu_id     = isset($_POST['menu_id']) ? absint(wp_unslash($_POST['menu_id'])) : 0;

        $result = Embed_Integrate_Etsy_Shop_Pages::create_shop_page($add_to_menu, $menu_id);

        if (is_wp_error($result)) {
            wp_send_json_error(
                [
                    'message' => $result->get_error_message(),
                ]
            );
        }

        wp_send_json_success($result);
    }
}
