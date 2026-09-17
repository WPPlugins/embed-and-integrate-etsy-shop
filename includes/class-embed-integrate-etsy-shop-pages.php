<?php

/**
 * Shop page creation, shortcode markup, and classic-menu helpers.
 *
 * @since 1.3.0
 */
if (! defined('ABSPATH')) {
    exit;
}

class Embed_Integrate_Etsy_Shop_Pages
{
    const OPTION_PAGE_ID = 'embed360_shop_page_id';

    const SHORTCODE = 'embed360_shop';

    /**
     * Shortcode tag used in page content and add_shortcode().
     *
     * @return string
     */
    public static function shortcode_tag()
    {
        return self::SHORTCODE;
    }

    /**
     * Listings mount that Embed360 hydrates. Same HTML as a pasted Custom HTML block.
     *
     * @return string
     */
    public static function listings_mount_html()
    {
        return '<div id="listings"></div>';
    }

    /**
     * Gutenberg shortcode block wrapping [embed360_shop].
     *
     * @return string
     */
    public static function page_content()
    {
        $tag = self::SHORTCODE;

        return "<!-- wp:shortcode -->\n[{$tag}]\n<!-- /wp:shortcode -->";
    }

    /**
     * Stored shop page ID if the page still exists and is not in trash.
     *
     * @return int
     */
    public static function get_shop_page_id()
    {
        $page_id = absint(get_option(self::OPTION_PAGE_ID, 0));

        if ($page_id <= 0) {
            return 0;
        }

        $post = get_post($page_id);

        if (! $post instanceof WP_Post || $post->post_type !== 'page' || $post->post_status === 'trash') {
            return 0;
        }

        return $page_id;
    }

    /**
     * Classic nav menus (empty on many block themes).
     *
     * @return array<int, array{id:int, name:string}>
     */
    public static function get_classic_menus()
    {
        if (! function_exists('wp_get_nav_menus')) {
            return [];
        }

        $menus = [];

        foreach (wp_get_nav_menus() as $menu) {
            $menus[] = [
                'id'   => (int) $menu->term_id,
                'name' => $menu->name,
            ];
        }

        return $menus;
    }

    /**
     * Prefer a theme-location menu, otherwise the first classic menu.
     *
     * @param array<int, array{id:int, name:string}>|null $menus
     * @return int
     */
    public static function get_preferred_menu_id($menus = null)
    {
        if ($menus === null) {
            $menus = self::get_classic_menus();
        }

        $ids = [];

        foreach ($menus as $menu) {
            $ids[] = (int) $menu['id'];
        }

        $locations = get_nav_menu_locations();

        if (is_array($locations)) {
            $preferred_keys = ['primary', 'menu-1', 'main', 'header', 'primary-menu', 'navigation'];

            foreach ($preferred_keys as $key) {
                if (empty($locations[$key])) {
                    continue;
                }

                $menu_id = (int) $locations[$key];

                if ($menu_id && in_array($menu_id, $ids, true)) {
                    return $menu_id;
                }
            }

            foreach ($locations as $menu_id) {
                $menu_id = (int) $menu_id;

                if ($menu_id && in_array($menu_id, $ids, true)) {
                    return $menu_id;
                }
            }
        }

        return isset($menus[0]['id']) ? (int) $menus[0]['id'] : 0;
    }

    /**
     * State for the Welcome UI and localized admin script.
     *
     * @return array<string, mixed>
     */
    public static function get_admin_state()
    {
        $page_id = self::get_shop_page_id();
        $menus   = self::get_classic_menus();

        return [
            'page_id'             => $page_id,
            'exists'              => $page_id > 0,
            'view_url'            => $page_id ? get_permalink($page_id) : '',
            'edit_url'            => $page_id ? get_edit_post_link($page_id, 'raw') : '',
            'title'               => $page_id ? get_the_title($page_id) : '',
            'menus'               => $menus,
            'preferred_menu_id'   => self::get_preferred_menu_id($menus),
            'default_add_to_menu' => count($menus) === 1,
            'has_classic_menus'   => count($menus) > 0,
        ];
    }

    /**
     * Publish a Shop page (or return the existing one). Optionally add it to a classic menu.
     *
     * @param bool $add_to_menu
     * @param int  $menu_id
     * @return array<string, mixed>|\WP_Error
     */
    public static function create_shop_page($add_to_menu = false, $menu_id = 0)
    {
        $existing = self::get_shop_page_id();

        if ($existing) {
            return self::page_payload($existing, false);
        }

        $slug  = 'shop';
        $title = __('Shop', 'embed-integrate-etsy-shop');

        if (! self::slug_is_available($slug)) {
            $slug  = 'etsy-shop';
            $title = __('Etsy Shop', 'embed-integrate-etsy-shop');
        }

        $page_id = wp_insert_post(
            [
                'post_title'     => $title,
                'post_name'      => $slug,
                'post_status'    => 'publish',
                'post_type'      => 'page',
                'post_content'   => self::page_content(),
                'post_author'    => get_current_user_id(),
                'comment_status' => 'closed',
                'ping_status'    => 'closed',
            ],
            true
        );

        if (is_wp_error($page_id)) {
            return $page_id;
        }

        $page_id = (int) $page_id;

        if ($page_id <= 0) {
            return new WP_Error(
                'ee_shop_page_failed',
                __('Could not create the shop page. Please try again.', 'embed-integrate-etsy-shop')
            );
        }

        update_option(self::OPTION_PAGE_ID, $page_id);

        $menu_added = false;

        if ($add_to_menu) {
            $menu_added = self::add_page_to_menu($page_id, (int) $menu_id);
        }

        return self::page_payload($page_id, $menu_added);
    }

    /**
     * @param int  $page_id
     * @param bool $menu_added
     * @return array<string, mixed>
     */
    public static function page_payload($page_id, $menu_added)
    {
        $menus = self::get_classic_menus();

        return [
            'page_id'           => (int) $page_id,
            'view_url'          => get_permalink($page_id),
            'edit_url'          => get_edit_post_link($page_id, 'raw'),
            'title'             => get_the_title($page_id),
            'menu_added'        => (bool) $menu_added,
            'has_classic_menus' => count($menus) > 0,
        ];
    }

    /**
     * @param string $slug
     * @return bool
     */
    private static function slug_is_available($slug)
    {
        $page = get_page_by_path($slug, OBJECT, 'page');

        return ! ($page instanceof WP_Post);
    }

    /**
     * Append a page to a classic nav menu. Does not mutate block-theme Navigation posts.
     *
     * @param int $page_id
     * @param int $menu_id
     * @return bool
     */
    private static function add_page_to_menu($page_id, $menu_id)
    {
        if (! current_user_can('edit_theme_options')) {
            return false;
        }

        $menus = self::get_classic_menus();

        if ($menus === []) {
            return false;
        }

        $valid_ids = [];

        foreach ($menus as $menu) {
            $valid_ids[] = (int) $menu['id'];
        }

        $menu_id = (int) $menu_id;

        if ($menu_id <= 0 || ! in_array($menu_id, $valid_ids, true)) {
            $menu_id = self::get_preferred_menu_id($menus);
        }

        if ($menu_id <= 0) {
            return false;
        }

        $item_id = wp_update_nav_menu_item(
            $menu_id,
            0,
            [
                'menu-item-title'     => get_the_title($page_id),
                'menu-item-object'    => 'page',
                'menu-item-object-id' => $page_id,
                'menu-item-type'      => 'post_type',
                'menu-item-status'    => 'publish',
            ]
        );

        return ! is_wp_error($item_id) && (int) $item_id > 0;
    }
}
