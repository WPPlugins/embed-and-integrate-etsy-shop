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

        $banner_handle = $this->plugin_name . '-banner';
        wp_enqueue_style($banner_handle, plugin_dir_url(__FILE__) . 'css/embed-integrate-etsy-shop-admin-banner.css', [], $this->version, 'all');
        wp_enqueue_style($this->plugin_name, plugin_dir_url(__FILE__) . 'css/embed-integrate-etsy-shop-admin.css', [$banner_handle], $this->version, 'all');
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
            'https://app.embed360.co/embed/plans.js',
            [],
            null,
            true
        );
        wp_script_add_data($this->plugin_name . '-plans', 'defer', true);
        wp_localize_script(
            $this->plugin_name,
            'ee_embed_admin',
            [
                'ajaxurl'                   => admin_url('admin-ajax.php'),
                'listingsGenieDismissNonce' => wp_create_nonce('ee_dismiss_listings_genie'),
                'whatsNewDismissNonce'      => wp_create_nonce('ee_dismiss_whats_new_modal'),
                'plansErrorMessage'         => __('Unable to load plans right now. Please refresh or try again.', 'embed-integrate-etsy-shop'),
                'plansScriptUrl'            => 'https://app.embed360.co/embed/plans.js',
                'plansDataUrl'              => 'https://app.embed360.co/plans/embed/data',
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
        echo '<link rel="dns-prefetch" href="//app.embed360.co">' . "\n";
        echo '<link rel="preconnect" href="https://app.embed360.co" crossorigin>' . "\n";
        echo '<link rel="preload" href="https://app.embed360.co/embed/plans.js" as="script">' . "\n";
        echo '<link rel="prefetch" href="https://app.embed360.co/plans/embed/data" crossorigin>' . "\n";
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

        echo '<div class="notice ee-listings-genie-admin-notice-wrap is-dismissible" role="region" aria-label="' . esc_attr__("Etsy Embed — What's New", 'embed-integrate-etsy-shop') . '">';
        require $this->admin_path() . 'partials/embed-integrate-etsy-shop-listings-genie-banner.php';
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
        wp_enqueue_style(
            $this->plugin_name . '-banner',
            plugin_dir_url(__FILE__) . 'css/embed-integrate-etsy-shop-admin-banner.css',
            [],
            $this->version,
            'all'
        );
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
        $token = sanitize_text_field($_REQUEST['token']);
        update_option('user_token', $token);
    }
}
