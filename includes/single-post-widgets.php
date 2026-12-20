<?php
/**
 * Single Post Under-Post Modules & 6-Category Sidebar
 *
 * Implements:
 * - Under post: Latest (6 posts) & Most Read (under 36hr most view 6)
 * - Sidebar: Main 6 categories with 3 posts each (3D for category)
 *   (Local, Political, Off road, Business, Sports, Foreign)
 *
 * @package BuzzMag
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Render Under-Post Blocks: Related News (same tag within 2 weeks, up to 6 posts),
 * Latest (6 posts), and Most Read (staged 96 hours, 6 posts)
 *
 * @param int  $current_post_id Current post ID to exclude (and match tags for Related News).
 * @param bool $show_middle_ad  Whether to render bottom ads between Latest and Most Read (e.g. Category page).
 */
function buzzmag_render_single_under_post( $current_post_id = 0, $show_middle_ad = false ) {
    $exclude = array();
    if ( ! empty( $current_post_id ) ) {
        $exclude[] = (int) $current_post_id;
    }

    $related_6 = null;
    if ( ! empty( $current_post_id ) && 'post' === get_post_type( $current_post_id ) && function_exists( 'buzzmag_query_related_posts_by_tag' ) ) {
        $related_6 = buzzmag_query_related_posts_by_tag( $current_post_id, 14, 6 );
    }

    $latest_6 = new WP_Query( array(
        'post_type'           => 'post',
        'post_status'         => 'publish',
        'posts_per_page'      => 6,
        'post__not_in'        => $exclude,
        'ignore_sticky_posts' => 1,
    ) );

    $most_read_6 = buzzmag_query_most_viewed_hours( 96, 6, $exclude );
    ?>
    <div class="fl-single-under-post-blocks">
        <?php if ( $related_6 && $related_6->have_posts() ) : ?>
            <!-- 0. Related Posts (Same Tag within 2 Weeks, up to 6 posts) -->
            <div class="fl-under-block fl-under-related">
                <div class="fl-block-header">
                    <span class="fl-badge" style="background:#2980b9;"><i class="fa fa-tags"></i></span>
                    <h3><?php esc_html_e( 'සබැදි පුවත් (Related News)', 'buzzmag' ); ?></h3>
                </div>
                <div class="fl-3d-grid-3">
                    <?php
                    while ( $related_6->have_posts() ) :
                        $related_6->the_post();
                        buzzmag_render_3d_post_card( get_the_ID(), 'card' );
                    endwhile;
                    wp_reset_postdata();
                    ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- 1. Latest Posts (6 posts) -->
        <div class="fl-under-block fl-under-latest">
            <div class="fl-block-header">
                <span class="fl-badge" style="background:#ed0e28;"><i class="fa fa-bolt"></i></span>
                <h3><?php esc_html_e( 'නවතම පුවත් (Latest News)', 'buzzmag' ); ?></h3>
            </div>
            <div class="fl-3d-grid-3">
                <?php if ( $latest_6->have_posts() ) :
                    while ( $latest_6->have_posts() ) :
                        $latest_6->the_post();
                        buzzmag_render_3d_post_card( get_the_ID(), 'card' );
                    endwhile;
                    wp_reset_postdata();
                endif; ?>
            </div>
        </div>

        <?php
        // Ad Space: Bottom Ads in between categories (Latest News and Most Read on Category page)
        if ( $show_middle_ad && function_exists( 'buzzmag_render_stacked_centered_ads' ) ) {
            buzzmag_render_stacked_centered_ads( 'post_img_bottom_1', 'post_img_bottom_2', 'fl-cat-between-ads' );
        }
        ?>

        <!-- Mobile: Two (300x300) ads between Latest News and Most Read -->
        <?php if ( function_exists( 'buzzmag_is_mobile' ) ? buzzmag_is_mobile() : wp_is_mobile() ) : ?>
            <div class="fl-mobile-only fl-under-between-ads-mobile">
                <?php
                if ( function_exists( 'buzzmag_render_stacked_300_ads' ) ) {
                    buzzmag_render_stacked_300_ads( 'mobile_post_between_latest_1', 'mobile_post_between_latest_2', 'fl-post-between-latest-mostread', 'mobile_home_between_latest_1', 'mobile_home_between_latest_2' );
                }
                ?>
            </div>
        <?php endif; ?>

        <!-- 2. Most Read Posts (Most Viewed in 96h, 6 posts) -->
        <div class="fl-under-block fl-under-most-read">
            <div class="fl-block-header">
                <span class="fl-badge" style="background:#e67e22;"><i class="fa fa-fire"></i></span>
                <h3><?php esc_html_e( 'වැඩිම පිරිසක් කියවූ (Most Read)', 'buzzmag' ); ?></h3>
            </div>
            <div class="fl-3d-grid-3">
                <?php if ( $most_read_6->have_posts() ) :
                    while ( $most_read_6->have_posts() ) :
                        $most_read_6->the_post();
                        buzzmag_render_3d_post_card( get_the_ID(), 'card' );
                    endwhile;
                    wp_reset_postdata();
                endif; ?>
            </div>
        </div>
    </div>
    <?php
}

/**
 * Render Single Post Sidebar 6 Main Categories (3 posts each in 3D category cards)
 *
 * Categories: Local, Political, Off Road, Business, Sports, Foreign
 *
 * Ad sequence:
 *  - Top: post_sidebar_top (300x300 Ad)
 *  - After Category 1 (Local): post_sidebar_ad_1 (300x300 Ad 1)
 *  - After Category 2 (Political): post_sidebar_vert_1 & post_sidebar_vert_2 (Two Vertical Ads 155x600 side-by-side)
 *  - After Category 3 (Off Road): post_sidebar_ad_2 (300x300 Ad 2)
 *  - After Category 4 (Business): post_sidebar_ad_3 (300x300 Ad 3, desktop only)
 *  - After Category 5 (Sports): post_sidebar_ad_4 (300x300 Ad 4, desktop only)
 *
 * @param int $current_post_id Current post ID.
 */
function buzzmag_render_single_sidebar_categories( $current_post_id = 0 ) {
    $is_mobile     = function_exists( 'buzzmag_is_mobile' ) ? buzzmag_is_mobile() : wp_is_mobile();
    $local_slug    = get_theme_mod( 'cat_slug_local', 'local' );
    $offroad_slug  = get_theme_mod( 'cat_slug_offroad', 'off-road' );
    $biz_slug      = get_theme_mod( 'cat_slug_business', 'business' );
    $sports_slug   = get_theme_mod( 'cat_slug_sports', 'sports' );
    $foreign_slug  = get_theme_mod( 'cat_slug_foreign', 'foreign' );
    $political_slug = get_theme_mod( 'cat_slug_political', get_theme_mod( 'cat_slug_politics', 'political' ) );

    $categories = array(
        array(
            'title' => get_theme_mod( 'cat_title_local', 'Local News' ),
            'slug'  => $local_slug,
            'icon'  => 'fa-map-marker',
            'color' => '#2980b9',
        ),
        array(
            'title' => get_theme_mod( 'cat_title_political', get_theme_mod( 'cat_title_politics', 'Political' ) ),
            'slug'  => $political_slug,
            'icon'  => 'fa-balance-scale',
            'color' => '#8e44ad',
        ),
        array(
            'title' => get_theme_mod( 'cat_title_offroad', 'Off Road' ),
            'slug'  => $offroad_slug,
            'icon'  => 'fa-road',
            'color' => '#e67e22',
        ),
        array(
            'title' => get_theme_mod( 'cat_title_business', 'Business' ),
            'slug'  => $biz_slug,
            'icon'  => 'fa-line-chart',
            'color' => '#27ae60',
        ),
        array(
            'title' => get_theme_mod( 'cat_title_sports', 'Sports' ),
            'slug'  => $sports_slug,
            'icon'  => 'fa-trophy',
            'color' => '#ed0e28',
        ),
        array(
            'title' => get_theme_mod( 'cat_title_foreign', 'Foreign' ),
            'slug'  => $foreign_slug,
            'icon'  => 'fa-globe',
            'color' => '#16a085',
        ),
    );
    ?>
    <div class="fl-single-sidebar-categories">
        <?php
        // Custom Customer Sidebar Ad (Position: top)
        if ( function_exists( 'buzzmag_render_custom_sidebar_ad' ) ) {
            buzzmag_render_custom_sidebar_ad( 'post_sidebar', 'top' );
        }

        // 1. Beginning of Side Panel (300x300 Ad)
        if ( function_exists( 'buzzmag_render_ad_space' ) ) {
            buzzmag_render_ad_space( 'post_sidebar_top', 'fl-ad-300x300' );
        }
        ?>

        <?php foreach ( $categories as $idx => $cat ) : ?>
            <div class="fl-sidebar-cat-widget">
                <?php buzzmag_render_category_3d_card( $cat['title'], $cat['slug'], 3, $cat['icon'], $cat['color'] ); ?>
            </div>

            <?php
            // Side Panel Ad 1: After Category 1 (Local, idx 0)
            if ( 0 === $idx && function_exists( 'buzzmag_render_ad_space' ) ) {
                buzzmag_render_ad_space( 'post_sidebar_ad_1', 'fl-ad-300x300' );
            }

            // Custom Customer Sidebar Ad (Position: after_first)
            if ( 0 === $idx && function_exists( 'buzzmag_render_custom_sidebar_ad' ) ) {
                buzzmag_render_custom_sidebar_ad( 'post_sidebar', 'after_first' );
            }

            // Side Panel Middle: Two Vertical Ads (155x600 side-by-side, after Category 2 Political, idx 1)
            if ( 1 === $idx && function_exists( 'buzzmag_render_twin_vertical_ads' ) ) {
                buzzmag_render_twin_vertical_ads( 'post_sidebar_vert_1', 'post_sidebar_vert_2' );
            }

            // Side Panel Ad 2: After Category 3 (Off Road, idx 2)
            if ( 2 === $idx && function_exists( 'buzzmag_render_ad_space' ) ) {
                buzzmag_render_ad_space( 'post_sidebar_ad_2', 'fl-ad-300x300' );
            }

            // Custom Customer Sidebar Ad (Position: middle)
            if ( 2 === $idx && function_exists( 'buzzmag_render_custom_sidebar_ad' ) ) {
                buzzmag_render_custom_sidebar_ad( 'post_sidebar', 'middle' );
            }

            // Side Panel Ad 3: After Category 4 (Business, idx 3) - Desktop Only
            if ( ! $is_mobile && 3 === $idx && function_exists( 'buzzmag_render_ad_space' ) ) {
                buzzmag_render_ad_space( 'post_sidebar_ad_3', 'fl-ad-300x300 fl-desktop-only' );
            }

            // Side Panel Ad 4: After Category 5 (Sports, idx 4) - Desktop Only
            if ( ! $is_mobile && 4 === $idx && function_exists( 'buzzmag_render_ad_space' ) ) {
                buzzmag_render_ad_space( 'post_sidebar_ad_4', 'fl-ad-300x300 fl-desktop-only' );
            }
            ?>
        <?php endforeach; ?>

        <?php
        // Custom Customer Sidebar Ad (Position: bottom)
        if ( function_exists( 'buzzmag_render_custom_sidebar_ad' ) ) {
            buzzmag_render_custom_sidebar_ad( 'post_sidebar', 'bottom' );
        }
        ?>
    </div>

    <!-- Mobile-Only: Homepage 3rd Column Utilities (Videos & Sri Lankan Utilities) at bottom of single post view -->
    <?php if ( $is_mobile ) : ?>
        <div class="fl-mobile-only fl-single-mobile-utilities-wrap">
            <div class="fl-mobile-videos-utilities">
                <?php buzzmag_render_mobile_column_3_utilities(); ?>
            </div>
        </div>
    <?php endif; ?>
    <?php
}

