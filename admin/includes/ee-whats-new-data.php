<?php

/**
 * Shared copy for dashboard “What’s new” modal and What’s New admin tab.
 * Bump EE_DASHBOARD_WHATS_NEW_RELEASE_ID when modal or admin banner content changes so users see them again once.
 *
 * Feature cards are grouped by category (Etsy Embed vs Listings Genie).
 * Add shipped items to ee_get_whats_new_shipped(); upcoming items to ee_get_whats_coming().
 *
 * @package Embed_Integrate_Etsy_Shop
 */

if (! defined('ABSPATH')) {
    exit;
}

/** Bump when modal or wp-admin banner highlights change — returning users see them again once. */
if (! defined('EE_DASHBOARD_WHATS_NEW_RELEASE_ID')) {
    define('EE_DASHBOARD_WHATS_NEW_RELEASE_ID', '2026.08.dashboard-whats-new-v9');
}

/** @var string Etsy Embed product line. */
const EE_WHATS_NEW_CAT_EMBED = 'etsy_embed';

/** @var string Listings Genie product line. */
const EE_WHATS_NEW_CAT_GENIE = 'listings_genie';

/**
 * Map Embed360 app routes to full URLs.
 *
 * @param string $link_route Route key from changelog data.
 * @return string|null URL or null if unknown.
 */
if (! function_exists('ee_whats_new_route_url')) :
function ee_whats_new_route_url($link_route)
{
    $routes = [
        'listings-genie.create'   => 'listings-genie/create',
        'listings-genie.optimize' => 'listings-genie/optimize',
        'embed.etsy.embed-code'   => 'embed/etsy/embed-code',
        'embed.etsy.setup'        => 'embed/etsy/setup',
    ];

    if (! isset($routes[$link_route])) {
        return null;
    }

    return function_exists('ee_embed360_app_url')
        ? ee_embed360_app_url($routes[$link_route])
        : 'https://app.embed360.co/' . $routes[$link_route];
}
endif;

/**
 * Feature category labels and descriptions for the What's New tab.
 *
 * @return array<string, array{label: string, description: string}>
 */
if (! function_exists('ee_get_whats_new_categories')) :
function ee_get_whats_new_categories()
{
    return [
        EE_WHATS_NEW_CAT_EMBED => [
            'label'       => __('Etsy Embed', 'embed-integrate-etsy-shop'),
            'description' => __(
                'Showcase your Etsy shop on WordPress — listings, item pages, carousels, and reviews.',
                'embed-integrate-etsy-shop'
            ),
        ],
        EE_WHATS_NEW_CAT_GENIE => [
            'label'       => __('Listings Genie', 'embed-integrate-etsy-shop'),
            'description' => __(
                'Create and optimize Etsy listings faster with Nova inside your Embed360 account.',
                'embed-integrate-etsy-shop'
            ),
        ],
    ];
}
endif;

/**
 * Ordered category keys for rendering.
 *
 * @return string[]
 */
if (! function_exists('ee_get_whats_new_category_order')) :
function ee_get_whats_new_category_order()
{
    return [EE_WHATS_NEW_CAT_EMBED, EE_WHATS_NEW_CAT_GENIE];
}
endif;

/**
 * Admin promo banner copy — CTA to the What's New tab.
 *
 * @return array{
 *     title: string,
 *     badge: string,
 *     description: string,
 *     cta: string,
 *     badge_class: string,
 *     highlights: array<int, array{label: string, detail: string, modifier: string}>
 * }
 */
if (! function_exists('ee_get_promo_banner_content')) :
function ee_get_promo_banner_content()
{
    return [
        'title'       => __('Richer listing galleries are live', 'embed-integrate-etsy-shop'),
        'badge'       => __('New', 'embed-integrate-etsy-shop'),
        'description' => __(
            'Buyers can browse every listing photo on item details, and Pro plans get listing videos with hover previews in the shop grid. Re-sync your shop to pull in the latest media.',
            'embed-integrate-etsy-shop'
        ),
        'cta'         => __("See what's new", 'embed-integrate-etsy-shop'),
        'badge_class' => 'ee-lg-banner__badge--new',
        'highlights'  => [
            [
                'label'    => __('Listing image gallery', 'embed-integrate-etsy-shop'),
                'detail'   => __('Every photo on item details', 'embed-integrate-etsy-shop'),
                'modifier' => 'ee-lg-banner__highlight--gallery',
            ],
            [
                'label'    => __('Listing videos', 'embed-integrate-etsy-shop'),
                'detail'   => __('Pro · play in gallery & grid', 'embed-integrate-etsy-shop'),
                'modifier' => 'ee-lg-banner__highlight--video',
            ],
        ],
    ];
}
endif;

/**
 * URL for the promo banner (What's New tab on the Etsy Embed admin page).
 *
 * @return string
 */
if (! function_exists('ee_get_promo_banner_url')) :
function ee_get_promo_banner_url()
{
    return admin_url('admin.php?page=etsy_embed#whats-new');
}
endif;

/**
 * Highlights shown in the one-time dashboard modal (latest wave).
 *
 * @return array<int, array{title: string, badge: string, description: string, link_route?: string}>
 */
if (! function_exists('ee_get_whats_new_modal_sections')) :
function ee_get_whats_new_modal_sections()
{
    return [
        [
            'title'       => __('Listing image gallery', 'embed-integrate-etsy-shop'),
            'badge'       => __('Etsy Embed', 'embed-integrate-etsy-shop'),
            'description' => __(
                'Item details now show the full listing photo set, and listing cards in the shop grid use those same images so the catalog looks consistent from browse to click-through.',
                'embed-integrate-etsy-shop'
            ),
            'link_route'  => 'embed.etsy.embed-code',
        ],
        [
            'title'       => __('Listing Videos', 'embed-integrate-etsy-shop'),
            'badge'       => __('Etsy Embed · Pro', 'embed-integrate-etsy-shop'),
            'description' => __(
                'When a listing includes Etsy video, shoppers can watch it in the item details gallery and get a muted preview on hover in the listings grid.',
                'embed-integrate-etsy-shop'
            ),
            'link_route'  => 'embed.etsy.embed-code',
        ],
    ];
}
endif;

/**
 * Upcoming features grouped by category (What's Coming block).
 *
 * @return array{heading: string, summary: string, categories: array<string, array<int, array<string, string>>>}
 */
if (! function_exists('ee_get_whats_coming')) :
function ee_get_whats_coming()
{
    return [
        'heading'    => __("What's Coming", 'embed-integrate-etsy-shop'),
        'summary'    => __(
            'A preview of what we\'re building next — organized by product so you can see what\'s ahead for your shop and your listings.',
            'embed-integrate-etsy-shop'
        ),
        'categories' => [],
    ];
}
endif;

/**
 * Shipped features grouped by category (Recently shipped block).
 *
 * @return array{heading: string, summary: string, categories: array<string, array<int, array<string, string>>>}
 */
if (! function_exists('ee_get_whats_new_shipped')) :
function ee_get_whats_new_shipped()
{
    return [
        'heading'    => __('Recently shipped', 'embed-integrate-etsy-shop'),
        'summary'    => __(
            'Features that are live now in Embed360 and on your WordPress site.',
            'embed-integrate-etsy-shop'
        ),
        'categories' => [
            EE_WHATS_NEW_CAT_EMBED => [
                [
                    'title'       => __('Listing image gallery', 'embed-integrate-etsy-shop'),
                    'badge'       => __('Etsy Embed', 'embed-integrate-etsy-shop'),
                    'description' => __(
                        'Buyers can browse every listing photo on the item details page instead of a single primary image. The shop grid uses the same listing images so cards and details stay in sync.',
                        'embed-integrate-etsy-shop'
                    ),
                    'link_route'  => 'embed.etsy.embed-code',
                    'period'      => __('August 2026', 'embed-integrate-etsy-shop'),
                ],
                [
                    'title'       => __('Listing Videos', 'embed-integrate-etsy-shop'),
                    'badge'       => __('Etsy Embed · Pro', 'embed-integrate-etsy-shop'),
                    'description' => __(
                        'Etsy listing videos play in the item details gallery, and cards in the listings grid show a play badge with a muted hover preview — so shoppers see products in motion before they click through.',
                        'embed-integrate-etsy-shop'
                    ),
                    'link_route'  => 'embed.etsy.embed-code',
                    'period'      => __('August 2026', 'embed-integrate-etsy-shop'),
                ],
                [
                    'title'       => __('Featured listings carousel', 'embed-integrate-etsy-shop'),
                    'badge'       => __('Etsy Embed · Starter', 'embed-integrate-etsy-shop'),
                    'description' => __(
                        'Showcase your top Etsy products in a sleek, swipeable carousel that stays in sync with your shop and keeps shoppers browsing longer.',
                        'embed-integrate-etsy-shop'
                    ),
                    'link_route'  => 'embed.etsy.embed-code',
                    'period'      => __('April 2026', 'embed-integrate-etsy-shop'),
                ],
                [
                    'title'       => __('Shop reviews carousel', 'embed-integrate-etsy-shop'),
                    'badge'       => __('Etsy Embed · Starter', 'embed-integrate-etsy-shop'),
                    'description' => __(
                        'Turn social proof into more sales by featuring Etsy reviews on your site with flexible carousel or grid layouts and easy display controls.',
                        'embed-integrate-etsy-shop'
                    ),
                    'link_route'  => 'embed.etsy.embed-code',
                    'period'      => __('April 2026', 'embed-integrate-etsy-shop'),
                ],
            ],
            EE_WHATS_NEW_CAT_GENIE => [
                [
                    'title'       => __('Listings Genie - Create', 'embed-integrate-etsy-shop'),
                    'badge'       => __('Beta', 'embed-integrate-etsy-shop'),
                    'description' => __(
                        'Create Listing is here: turn ideas into market-ready Etsy drafts fast, improve with Nova in one click, and publish with confidence.',
                        'embed-integrate-etsy-shop'
                    ),
                    'link_route'  => 'listings-genie.create',
                    'period'      => __('May 2026', 'embed-integrate-etsy-shop'),
                ],
                [
                    'title'       => __('Listings Genie - Optimize', 'embed-integrate-etsy-shop'),
                    'badge'       => __('Beta', 'embed-integrate-etsy-shop'),
                    'description' => __(
                        'Boost visibility without losing your brand voice. Nova helps you sharpen titles, tags, and descriptions so the right shoppers find your listings faster.',
                        'embed-integrate-etsy-shop'
                    ),
                    'link_route'  => 'listings-genie.optimize',
                    'period'      => __('April 2026', 'embed-integrate-etsy-shop'),
                ],
            ],
        ],
    ];
}
endif;

/**
 * @deprecated 1.1.0 Use ee_get_whats_new_shipped().
 * @return array<int, array{period: string, summary: string, sections: array<int, array<string, string>>}>
 */
if (! function_exists('ee_get_whats_new_changelog')) :
function ee_get_whats_new_changelog()
{
    return [];
}
endif;

/**
 * Badge class for a feature card from its badge label or explicit badge_class.
 *
 * @param array<string, string> $section
 * @return string
 */
if (! function_exists('ee_whats_new_card_badge_class')) :
function ee_whats_new_card_badge_class($section)
{
    if (! empty($section['badge_class'])) {
        return 'ee-whats-new-card__badge ' . $section['badge_class'];
    }

    $badge_class = 'ee-whats-new-card__badge';

    if (stripos($section['badge'], 'Pro') !== false) {
        $badge_class .= ' ee-whats-new-card__badge--pro';
    } elseif (stripos($section['badge'], 'Starter') !== false) {
        $badge_class .= ' ee-whats-new-card__badge--starter';
    } elseif (stripos($section['badge'], 'Beta') !== false) {
        $badge_class .= ' ee-whats-new-card__badge--beta';
    } elseif (stripos($section['badge'], 'Coming') !== false) {
        $badge_class .= ' ee-whats-new-card__badge--coming';
    }

    return $badge_class;
}
endif;

/**
 * Whether a category has any feature cards.
 *
 * @param array<string, array<int, array<string, string>>> $categories_by_key
 * @param string                                         $category_key
 * @return bool
 */
if (! function_exists('ee_whats_new_category_has_items')) :
function ee_whats_new_category_has_items($categories_by_key, $category_key)
{
    return ! empty($categories_by_key[$category_key]);
}
endif;

/**
 * User meta key for modal dismissal for the current release.
 *
 * @return string
 */
if (! function_exists('ee_whats_new_modal_dismiss_meta_key')) :
function ee_whats_new_modal_dismiss_meta_key()
{
    return 'ee_dismiss_whats_new_modal_' . EE_DASHBOARD_WHATS_NEW_RELEASE_ID;
}
endif;

/**
 * Whether the current user should see the What's New modal.
 *
 * @return bool
 */
if (! function_exists('ee_should_show_whats_new_modal')) :
function ee_should_show_whats_new_modal()
{
    if (! current_user_can('manage_options')) {
        return false;
    }

    return ! get_user_meta(get_current_user_id(), ee_whats_new_modal_dismiss_meta_key(), true);
}
endif;

/**
 * User meta key for wp-admin banner notice dismissal for the current release.
 *
 * @return string
 */
if (! function_exists('ee_admin_banner_notice_dismiss_meta_key')) :
function ee_admin_banner_notice_dismiss_meta_key()
{
    return 'ee_dismiss_admin_banner_' . EE_DASHBOARD_WHATS_NEW_RELEASE_ID;
}
endif;

/**
 * Whether the current user should see the wp-admin promo banner notice.
 *
 * @return bool
 */
if (! function_exists('ee_should_show_admin_banner_notice')) :
function ee_should_show_admin_banner_notice()
{
    if (! current_user_can('manage_options')) {
        return false;
    }

    return ! get_user_meta(get_current_user_id(), ee_admin_banner_notice_dismiss_meta_key(), true);
}
endif;
