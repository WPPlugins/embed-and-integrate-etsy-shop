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
     * Register the stylesheets for the admin area.
     *
     * @since    1.0.0
     */
    public function enqueue_styles()
    {
        wp_enqueue_style($this->plugin_name, plugin_dir_url(__FILE__) . 'css/embed-integrate-etsy-shop-admin.css', [], $this->version, 'all');
    }

    /**
     * Register the JavaScript for the admin area.
     *
     * @since    1.0.0
     */
    public function enqueue_scripts()
    {
        wp_enqueue_script($this->plugin_name, plugin_dir_url(__FILE__) . 'js/embed-integrate-etsy-shop-admin.js', ['jquery'], $this->version, false);
        wp_localize_script(
            $this->plugin_name,
            'ee_embed_admin',
            [
                'ajaxurl'                   => admin_url('admin-ajax.php'),
                'listingsGenieDismissNonce' => wp_create_nonce('ee_dismiss_listings_genie'),
            ]
        );
    }

    /**
     * Listings Genie promo on other wp-admin screens (hidden on the plugin page and when dismissed).
     *
     * @since 1.0.9
     */
    public function maybe_listings_genie_admin_notice()
    {
        if (! current_user_can('manage_options')) {
            return;
        }

        if (get_user_meta(get_current_user_id(), 'ee_dismiss_listings_genie_notice', true)) {
            return;
        }

        if (isset($_GET['page']) && sanitize_key(wp_unslash($_GET['page'])) === 'etsy_embed') {
            return;
        }

        $screen = function_exists('get_current_screen') ? get_current_screen() : null;
        if ($screen && $screen->id === 'toplevel_page_etsy_embed') {
            return;
        }

        echo '<div class="notice ee-listings-genie-admin-notice-wrap is-dismissible" role="region" aria-label="' . esc_attr__('Listings Genie', 'embed-integrate-etsy-shop') . '">';
        require plugin_dir_path(__FILE__) . 'partials/embed-integrate-etsy-shop-listings-genie-banner.php';
        echo '</div>';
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

        update_user_meta(get_current_user_id(), 'ee_dismiss_listings_genie_notice', '1');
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
        require_once plugin_dir_path(__FILE__) . 'partials/' . $this->plugin_name . '-admin-display.php';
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
