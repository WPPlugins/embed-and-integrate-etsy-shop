<?php

/**
 * The public-facing functionality of the plugin.
 *
 * @see       Etsy360
 * @since      1.0.0
 */

/**
 * The public-facing functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the public-facing stylesheet and JavaScript.
 *
 * @author     Etsy360 <info@etsy360.com>
 */
class Embed_Integrate_Etsy_Shop_Public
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
     * @param string $plugin_name the name of the plugin
     * @param string $version     the version of this plugin
     */
    public function __construct($plugin_name, $version)
    {
        $this->plugin_name = $plugin_name;
        $this->version     = $version;
    }

    /**
     * Register the stylesheets for the public-facing side of the site.
     *
     * @since    1.0.0
     */
    public function enqueue_styles()
    {
        /*
         * This function is provided for demonstration purposes only.
         *
         * An instance of this class should be passed to the run() function
         * defined in Embed_Integrate_Etsy_Shop_Loader as all of the hooks are defined
         * in that particular class.
         *
         * The Embed_Integrate_Etsy_Shop_Loader will then create the relationship
         * between the defined hooks and the functions defined in this
         * class.
         */

        wp_enqueue_style($this->plugin_name, plugin_dir_url(__FILE__) . 'css/embed-integrate-etsy-shop-public.css', [], $this->version, 'all');
    }

    /**
     * Register the JavaScript for the public-facing side of the site.
     *
     * @since    1.0.0
     */
    public function enqueue_scripts()
    {
        /*
         * This function is provided for demonstration purposes only.
         *
         * An instance of this class should be passed to the run() function
         * defined in Embed_Integrate_Etsy_Shop_Loader as all of the hooks are defined
         * in that particular class.
         *
         * The Embed_Integrate_Etsy_Shop_Loader will then create the relationship
         * between the defined hooks and the functions defined in this
         * class.
         */

        wp_enqueue_script($this->plugin_name, plugin_dir_url(__FILE__) . 'js/embed-integrate-etsy-shop-public.js', ['jquery'], $this->version, false);
    }

    /**
     * Register public shortcodes.
     *
     * @since 1.3.0
     */
    public function register_shortcodes()
    {
        add_shortcode(Embed_Integrate_Etsy_Shop_Pages::shortcode_tag(), [$this, 'render_shop_shortcode']);
    }

    /**
     * Output the listings mount. Embed360.js still loads globally when a token is saved.
     *
     * @since 1.3.0
     *
     * @return string
     */
    public function render_shop_shortcode()
    {
        return Embed_Integrate_Etsy_Shop_Pages::listings_mount_html();
    }

    public function add_supporting_js_src()
    {
        $token = get_option('user_token');

        wp_print_script_tag(
            [
                'data-token'   => sanitize_text_field($token),
                'data-app-url' => ee_embed360_app_url(),
                'src'          => ee_embed360_widget_js_url(),
            ]
        );
    }
}
