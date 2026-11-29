<?php
/**
 * Desktop Homepage Layout
 *
 * Structure:
 * - Lead Post Section (3D Hero card)
 * - 3-Column Grid:
 *   - Col 1: Latest 10 posts (excluding lead) + Top Viewed post from last 4 days
 *   - Col 2: Category blocks (5 posts each) - Local, Off road, Business, Sports
 *   - Col 3: Video channels, Calendar, Rahu Kalaya, Subha Dishawa, Maru Sitina, Cartoon, WhatsApp Banner
 * - Below Sections: Politics (6 posts) + Featured (6 posts)
 *
 * @package BuzzMag
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$lead_post = buzzmag_get_lead_post();
$lead_id   = $lead_post ? $lead_post->ID : 0;

// Category slugs with Customizer overrides
$local_slug   = get_theme_mod( 'cat_slug_local', 'local' );
$offroad_slug = get_theme_mod( 'cat_slug_offroad', 'off-road' );
$biz_slug     = get_theme_mod( 'cat_slug_business', 'business' );
$sports_slug  = get_theme_mod( 'cat_slug_sports', 'sports' );
?>

<div class="fl-home-desktop-wrapper">
    <!-- Ad: Two different (728x90) ads top of leading post (centered) -->
    <?php buzzmag_render_stacked_centered_ads( 'home_lead_top_1', 'home_lead_top_2', 'fl-home-lead-top-ads' ); ?>

    <!-- 1. Lead Post Section -->
    <?php if ( $lead_post ) : ?>
        <section class="fl-lead-section">
            <?php buzzmag_render_3d_post_card( $lead_post, 'lead' ); ?>
        </section>
    <?php endif; ?>

    <!-- 2. Main 3-Column Grid -->
    <div class="fl-home-3col-grid">
        <!-- ================= Main Column 1 & 2 Wrapper ================= -->
        <div class="fl-home-main-cols-wrap">
            <div class="fl-home-2col-subgrid">
                <!-- ================= Column 1: Latest 10 & 4-Day Most Viewed ================= -->
                <div class="fl-home-col fl-col-latest">
            <div class="fl-col-header">
                <span class="fl-col-badge red"><i class="fa fa-newspaper-o"></i></span>
                <h3><?php esc_html_e( 'Latest News', 'buzzmag' ); ?></h3>
            </div>

            <!-- Latest 10 Posts (Excluding Lead) -->
            <div class="fl-latest-10-stack">
                <?php
                $latest_10 = buzzmag_query_latest_posts_ex_lead( $lead_id, 10 );
                if ( $latest_10->have_posts() ) :
                    while ( $latest_10->have_posts() ) :
                        $latest_10->the_post();
                        buzzmag_render_3d_post_card( get_the_ID(), 'compact-row' );
                    endwhile;
                    wp_reset_postdata();
                else : ?>
                    <p class="fl-no-posts"><?php esc_html_e( 'පුවත් නොමැත', 'buzzmag' ); ?></p>
                <?php endif; ?>
            </div>

            <!-- Ad: Desktop Column 1 300x300 Ad after Latest News -->
            <?php
            $show_last_ads_in_col12 = get_theme_mod( 'show_col3_last_ads_in_col12', true );
            if ( $show_last_ads_in_col12 && function_exists( 'buzzmag_render_ad_space' ) ) {
                buzzmag_render_ad_space( 'home_col3_ad_3', 'fl-ad-300x300 fl-col1-ad-300' );
            }
            ?>

            <!-- Under Latest 10: Top Most Viewed Post from last 4 days -->
            <div class="fl-most-viewed-4days-wrap">
                <div class="fl-col-header sub-header">
                    <span class="fl-col-badge orange"><i class="fa fa-fire"></i></span>
                    <h4><?php esc_html_e( 'Top Viewed', 'buzzmag' ); ?></h4>
                </div>
                <div class="fl-most-viewed-stack">
                    <?php
                    $top_4days = buzzmag_query_most_viewed_days( 4, 10 );
                    if ( $top_4days->have_posts() ) :
                        while ( $top_4days->have_posts() ) :
                            $top_4days->the_post();
                            buzzmag_render_3d_post_card( get_the_ID(), 'horizontal-card' );
                        endwhile;
                        wp_reset_postdata();
                    endif;
                    ?>
                </div>
            </div>
        </div>

        <!-- ================= Column 2: Category Blocks (5 Posts each) ================= -->
        <div class="fl-home-col fl-col-categories">
            <!-- 1. Local News -->
            <?php
            buzzmag_render_category_3d_card(
                get_theme_mod( 'cat_title_local', 'Local News' ),
                $local_slug,
                5,
                'fa-map-marker',
                '#2980b9'
            );
            ?>

            <!-- Ad: Desktop Column 2 300x300 Ad after Local News -->
            <?php
            if ( $show_last_ads_in_col12 && function_exists( 'buzzmag_render_ad_space' ) ) {
                buzzmag_render_ad_space( 'home_col3_ad_4', 'fl-ad-300x300 fl-col2-ad-300' );
            }
            ?>

            <!-- 2. Off Road / Foreign -->
            <?php
            buzzmag_render_category_3d_card(
                get_theme_mod( 'cat_title_offroad', 'Off Road' ),
                $offroad_slug,
                5,
                'fa-globe',
                '#e67e22'
            );
            ?>

            <!-- 3. Business -->
            <?php
            buzzmag_render_category_3d_card(
                get_theme_mod( 'cat_title_business', 'Business' ),
                $biz_slug,
                5,
                'fa-line-chart',
                '#27ae60'
            );
            ?>

            <!-- 4. Sports -->
            <?php
            buzzmag_render_category_3d_card(
                get_theme_mod( 'cat_title_sports', 'Sports' ),
                $sports_slug,
                5,
                'fa-trophy',
                '#ed0e28'
            );
            ?>
        </div>
            </div>

            <!-- Ad: Two different (728x90) ads under 1st and 2nd column (Home Ad 3 & 4) -->
            <?php buzzmag_render_stacked_centered_ads( 'home_lead_bottom_1', 'home_lead_bottom_2', 'fl-home-col12-bottom-ads' ); ?>
        </div>

        <!-- ================= Column 3: Videos & Sri Lankan Utility Cards ================= -->
        <div class="fl-home-col fl-col-utilities">
            <?php buzzmag_render_column_3_utilities(); ?>
        </div>
    </div>

    <!-- 3. Below Sections: Politics (6 posts) & Featured (6 posts) -->
    <?php buzzmag_render_below_sections(); ?>
</div>

