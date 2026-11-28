<?php
/**
 * EXAMPLE: Modified template-promo-duo.php integration
 * 
 * This shows exactly how to modify your template-promo-duo.php file
 * to use photos from the Blossom Pinit Photo Manager plugin.
 * 
 * Lines shown are approximate and from the original file around line 15-60
 */

// ==============================================================================
// ORIGINAL CODE (before modification) - Lines ~15-60
// ==============================================================================
/*
get_header();

while ( have_posts() ) :
    the_post();

    $hero_fallback = has_post_thumbnail() ? get_the_post_thumbnail_url( get_the_ID(), 'full' ) : '';

    $resolve_image_url = static function ( $meta_key, $fallback = '' ) {
        $value = get_post_meta( get_the_ID(), $meta_key, true );

        if ( empty( $value ) ) {
            return $fallback;
        }

        if ( is_numeric( $value ) ) {
            $url = wp_get_attachment_image_url( (int) $value, 'full' );
            if ( $url ) {
                return $url;
            }
        }

        if ( filter_var( $value, FILTER_VALIDATE_URL ) ) {
            return $value;
        }

        return $fallback;
    };

    $hero_image_url     = $resolve_image_url( '_promo_duo_hero_image', $hero_fallback );
    $lipblush_image_url = $resolve_image_url( '_promo_duo_lipblush_image' );
    $lashlift_image_url = $resolve_image_url( '_promo_duo_lashlift_image' );
    
    // ... image definitions continue
*/

// ==============================================================================
// MODIFIED CODE (after adding plugin integration)
// ==============================================================================

get_header();

while ( have_posts() ) :
    the_post();

    $hero_fallback = has_post_thumbnail() ? get_the_post_thumbnail_url( get_the_ID(), 'full' ) : '';

    $resolve_image_url = static function ( $meta_key, $fallback = '' ) {
        $value = get_post_meta( get_the_ID(), $meta_key, true );

        if ( empty( $value ) ) {
            return $fallback;
        }

        if ( is_numeric( $value ) ) {
            $url = wp_get_attachment_image_url( (int) $value, 'full' );
            if ( $url ) {
                return $url;
            }
        }

        if ( filter_var( $value, FILTER_VALIDATE_URL ) ) {
            return $value;
        }

        return $fallback;
    };

    // ========================================================================
    // NEW: Get plugin photos (add this section)
    // ========================================================================
    $plugin_photos = function_exists( 'blossom_pinit_get_photos' ) 
        ? blossom_pinit_get_photos() 
        : array();

    // Helper function to get images with plugin override
    $get_image_with_plugin = static function ( $plugin_key, $meta_key, $fallback = '' ) use ( $plugin_photos, $resolve_image_url ) {
        if ( ! empty( $plugin_photos[ $plugin_key ] ) ) {
            return $plugin_photos[ $plugin_key ];
        }
        return $resolve_image_url( $meta_key, $fallback );
    };
    // ========================================================================

    $hero_image_url     = $resolve_image_url( '_promo_duo_hero_image', $hero_fallback );
    $lipblush_image_url = $resolve_image_url( '_promo_duo_lipblush_image' );
    $lashlift_image_url = $resolve_image_url( '_promo_duo_lashlift_image' );
    
    // ========================================================================
    // MODIFIED: Use $get_image_with_plugin instead of $resolve_image_url
    // ========================================================================
    // Before: $lipblush_before_url = $resolve_image_url( '_promo_duo_lipblush_before_image', $lipblush_image_url );
    // After:
    $lipblush_before_url = $get_image_with_plugin( 'lipblush_before_url', '_promo_duo_lipblush_before_image', $lipblush_image_url );
    
    // Before: $lipblush_after_url  = $resolve_image_url( '_promo_duo_lipblush_after_image', $lipblush_image_url );
    // After:
    $lipblush_after_url  = $get_image_with_plugin( 'lipblush_after_url', '_promo_duo_lipblush_after_image', $lipblush_image_url );
    
    // Before: $work_row1_left_url  = $resolve_image_url( '_promo_duo_work_row1_left', $lipblush_image_url );
    // After:
    $work_row1_left_url  = $get_image_with_plugin( 'work_row1_left_url', '_promo_duo_work_row1_left', $lipblush_image_url );
    
    // Before: $work_row1_right_url = $resolve_image_url( '_promo_duo_work_row1_right', $lipblush_image_url );
    // After:
    $work_row1_right_url = $get_image_with_plugin( 'work_row1_right_url', '_promo_duo_work_row1_right', $lipblush_image_url );
    
    // Before: $work_row2_wide_url  = $resolve_image_url( '_promo_duo_work_row2_wide', $lipblush_image_url );
    // After:
    $work_row2_wide_url  = $get_image_with_plugin( 'work_row2_wide_url', '_promo_duo_work_row2_wide', $lipblush_image_url );
    
    // Before: $work_row3_left_url  = $resolve_image_url( '_promo_duo_work_row3_left', $lipblush_image_url );
    // After:
    $work_row3_left_url  = $get_image_with_plugin( 'work_row3_left_url', '_promo_duo_work_row3_left', $lipblush_image_url );
    
    // Before: $work_row3_right_url = $resolve_image_url( '_promo_duo_work_row3_right', $lipblush_image_url );
    // After:
    $work_row3_right_url = $get_image_with_plugin( 'work_row3_right_url', '_promo_duo_work_row3_right', $lipblush_image_url );
    
    // Before: $work_row4_left_url  = $resolve_image_url( '_promo_duo_work_row4_left', $lipblush_image_url );
    // After:
    $work_row4_left_url  = $get_image_with_plugin( 'work_row4_left_url', '_promo_duo_work_row4_left', $lipblush_image_url );
    
    // Before: $work_row4_right_url = $resolve_image_url( '_promo_duo_work_row4_right', $lipblush_image_url );
    // After:
    $work_row4_right_url = $get_image_with_plugin( 'work_row4_right_url', '_promo_duo_work_row4_right', $lipblush_image_url );
    
    // Before: $work_row5_square_url = $resolve_image_url( '_promo_duo_work_row5_square', $lipblush_image_url );
    // After:
    $work_row5_square_url = $get_image_with_plugin( 'work_row5_square_url', '_promo_duo_work_row5_square', $lipblush_image_url );
    
    // Before: $work_row6_portrait_url = $resolve_image_url( '_promo_duo_work_row6_portrait', $lipblush_image_url );
    // After:
    $work_row6_portrait_url = $get_image_with_plugin( 'work_row6_portrait_url', '_promo_duo_work_row6_portrait', $lipblush_image_url );
    
    // Before: $lashlift_before_1_url = $resolve_image_url( '_promo_duo_lashlift_before_1_image', $lashlift_image_url );
    // After:
    $lashlift_before_1_url = $get_image_with_plugin( 'lashlift_before_1_url', '_promo_duo_lashlift_before_1_image', $lashlift_image_url );
    
    // Before: $lashlift_after_1_url  = $resolve_image_url( '_promo_duo_lashlift_after_1_image', $lashlift_image_url );
    // After:
    $lashlift_after_1_url  = $get_image_with_plugin( 'lashlift_after_1_url', '_promo_duo_lashlift_after_1_image', $lashlift_image_url );
    
    // Before: $lashlift_before_2_url = $resolve_image_url( '_promo_duo_lashlift_before_2_image', $lashlift_image_url );
    // After:
    $lashlift_before_2_url = $get_image_with_plugin( 'lashlift_before_2_url', '_promo_duo_lashlift_before_2_image', $lashlift_image_url );
    
    // Before: $lashlift_after_2_url  = $resolve_image_url( '_promo_duo_lashlift_after_2_image', $lashlift_image_url );
    // After:
    $lashlift_after_2_url  = $get_image_with_plugin( 'lashlift_after_2_url', '_promo_duo_lashlift_after_2_image', $lashlift_image_url );
    
    // Before: $about_image_url = $resolve_image_url( '_promo_duo_about_image', $hero_image_url );
    // After:
    $about_image_url = $get_image_with_plugin( 'about_image_url', '_promo_duo_about_image', $hero_image_url );
    
    // Before: $about_secondary_image_url = $resolve_image_url( '_promo_duo_about_secondary_image', $about_image_url );
    // After:
    $about_secondary_image_url = $get_image_with_plugin( 'about_secondary_image_url', '_promo_duo_about_secondary_image', $about_image_url );
    // ========================================================================

    // Rest of the template continues as normal...
