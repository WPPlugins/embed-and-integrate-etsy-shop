<?php

/**
 * The file that defines the core plugin class.
 *
 * A class definition that includes attributes and functions used across both the
 * public-facing side of the site and the admin area.
 *
 * @see       Etsy360
 * @since      1.0.0
 */

/**
 * The core plugin class.
 *
 * This is used to define internationalization, admin-specific hooks, and
 * public-facing site hooks.
 *
 * Also maintains the unique identifier of this plugin as well as the current
 * version of the plugin.
 *
 * @since      1.0.0
 *
 * @author     Etsy360 <info@etsy360.com>
 */
class Embed_Integrate_Etsy_Shop
{
    /**
     * The loader that's responsible for maintaining and registering all hooks that power
     * the plugin.
     *
     * @since    1.0.0
     *
     * @var Embed_Integrate_Etsy_Shop_Loader maintains and registers all hooks for the plugin
     */
    protected $loader;

    /**
     * The unique identifier of this plugin.
     *
     * @since    1.0.0
     *
     * @var string the string used to uniquely identify this plugin
     */
    protected $plugin_name;

    /**
     * The current version of the plugin.
     *
     * @since    1.0.0
     *
     * @var string the current version of the plugin
     */
    protected $version;

    /**
     * Define the core functionality of the plugin.
     *
     * Set the plugin name and the plugin version that can be used throughout the plugin.
     * Load the dependencies, define the locale, and set the hooks for the admin area and
     * the public-facing side of the site.
     *
     * @since    1.0.0
     */
    public function __construct()
    {
        if (defined('EMBED_INTEGRATE_ETSY_SHOP_VERSION')) {
            $this->version = EMBED_INTEGRATE_ETSY_SHOP_VERSION;
        } else {
            $this->version = '1.0.0';
        }
        $this->plugin_name = 'embed-integrate-etsy-shop';

        $this->load_dependencies();
        $this->set_locale();
        $this->define_admin_hooks();
        $this->define_public_hooks();
    }

    /**
     * Load the required dependencies for this plugin.
     *
     * Include the following files that make up the plugin:
     *
     * - Embed_Integrate_Etsy_Shop_Loader. Orchestrates the hooks of the plugin.
     * - Embed_Integrate_Etsy_Shop_i18n. Defines internationalization functionality.
     * - Embed_Integrate_Etsy_Shop_Admin. Defines all hooks for the admin area.
     * - Embed_Integrate_Etsy_Shop_Public. Defines all hooks for the public side of the site.
     *
     * Create an instance of the loader which will be used to register the hooks
     * with WordPress.
     *
     * @since    1.0.0
     */
    private function load_dependencies()
    {
        /**
         * The class responsible for orchestrating the actions and filters of the
         * core plugin.
         */
        require_once plugin_dir_path(dirname(__FILE__)).'includes/class-embed-integrate-etsy-shop-loader.php';

        require_once plugin_dir_path(dirname(__FILE__)).'includes/ee-embed360-app.php';

        /**
         * The class responsible for defining internationalization functionality
         * of the plugin.
         */
        require_once plugin_dir_path(dirname(__FILE__)).'includes/class-embed-integrate-etsy-shop-i18n.php';

        /**
         * The class responsible for defining all actions that occur in the admin area.
         */
        require_once plugin_dir_path(dirname(__FILE__)).'admin/class-embed-integrate-etsy-shop-admin.php';

        /**
         * The class responsible for defining all actions that occur in the public-facing
         * side of the site.
         */
        require_once plugin_dir_path(dirname(__FILE__)).'public/class-embed-integrate-etsy-shop-public.php';

        /**
         * Shop page creation and [embed360_shop] shortcode helpers.
         */
        require_once plugin_dir_path(dirname(__FILE__)).'includes/class-embed-integrate-etsy-shop-pages.php';

        $this->loader = new Embed_Integrate_Etsy_Shop_Loader();
    }

    /**
     * Define the locale for this plugin for internationalization.
     *
     * Uses the Embed_Integrate_Etsy_Shop_i18n class in order to set the domain and to register the hook
     * with WordPress.
     *
     * @since    1.0.0
     */
    private function set_locale()
    {
        $plugin_i18n = new Embed_Integrate_Etsy_Shop_i18n();

        $this->loader->add_action('plugins_loaded', $plugin_i18n, 'load_plugin_textdomain');
    }

    /**
     * Register all of the hooks related to the admin area functionality
     * of the plugin.
     *
     * @since    1.0.0
     */
    private function define_admin_hooks()
    {
        $plugin_admin = new Embed_Integrate_Etsy_Shop_Admin($this->get_plugin_name(), $this->get_version());

        // load styles and scripts
        $this->loader->add_action('admin_enqueue_scripts', $plugin_admin, 'enqueue_styles');
        $this->loader->add_action('admin_enqueue_scripts', $plugin_admin, 'enqueue_scripts');

        $this->loader->add_action('admin_menu', $plugin_admin, 'embed_etsy_menu');

        $this->loader->add_action('admin_notices', $plugin_admin, 'maybe_listings_genie_admin_notice');
        $this->loader->add_action('wp_ajax_ee_dismiss_listings_genie_notice', $plugin_admin, 'dismiss_listings_genie_notice_callback');
        $this->loader->add_action('wp_ajax_ee_dismiss_whats_new_modal', $plugin_admin, 'dismiss_whats_new_modal_callback');

        // load ajax dependence
        $this->loader->add_action('wp_head', $plugin_admin, 'ee_ajax');

        // Load Ajax callback functions for checking user token
        $this->loader->add_action('wp_ajax_nopriv_save_user_token', $plugin_admin, 'save_user_token_callback');
        $this->loader->add_action('wp_ajax_save_user_token', $plugin_admin, 'save_user_token_callback');
        $this->loader->add_action('wp_ajax_ee_create_shop_page', $plugin_admin, 'create_shop_page_callback');
    }

    /**
     * Register all of the hooks related to the public-facing functionality
     * of the plugin.
     *
     * @since    1.0.0
     */
    private function define_public_hooks()
    {
        $plugin_public = new Embed_Integrate_Etsy_Shop_Public($this->get_plugin_name(), $this->get_version());

        $this->loader->add_action('wp_enqueue_scripts', $plugin_public, 'enqueue_styles');
        $this->loader->add_action('wp_enqueue_scripts', $plugin_public, 'enqueue_scripts');
        $this->loader->add_action('init', $plugin_public, 'register_shortcodes');

        $this->loader->add_action('wp_print_footer_scripts', $plugin_public, 'add_supporting_js_src');
    }

    /**
     * Run the loader to execute all of the hooks with WordPress.
     *
     * @since    1.0.0
     */
    public function run()
    {
        $this->loader->run();
    }

    /**
     * The name of the plugin used to uniquely identify it within the context of
     * WordPress and to define internationalization functionality.
     *
     * @since     1.0.0
     *
     * @return string the name of the plugin
     */
    public function get_plugin_name()
    {
        return $this->plugin_name;
    }

    /**
     * The reference to the class that orchestrates the hooks with the plugin.
     *
     * @since     1.0.0
     *
     * @return Embed_Integrate_Etsy_Shop_Loader orchestrates the hooks of the plugin
     */
    public function get_loader()
    {
        return $this->loader;
    }

    /**
     * Retrieve the version number of the plugin.
     *
     * @since     1.0.0
     *
     * @return string the version number of the plugin
     */
    public function get_version()
    {
        return $this->version;
    }
}
