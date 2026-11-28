<?php
/**
 * Integration file for Blossom Pinit Photo Manager with the template
 * 
 * This file should be included in the theme's functions.php to automatically
 * use photos from the plugin when available.
 */

if ( ! function_exists( 'blossom_pinit_get_promo_photos' ) ) {
	/**
	 * Get promo photos with fallback to plugin photos
	 */
	function blossom_pinit_get_promo_photos() {
		if ( ! function_exists( 'blossom_pinit_get_photos' ) ) {
			return array();
		}

		$plugin_photos = blossom_pinit_get_photos();
		
		return array_filter( $plugin_photos );
	}
}

if ( ! function_exists( 'blossom_pinit_resolve_image_with_plugin' ) ) {
	/**
	 * Resolve image URL with plugin override
	 */
	function blossom_pinit_resolve_image_with_plugin( $key, $fallback = '' ) {
		$plugin_photos = blossom_pinit_get_promo_photos();

		if ( isset( $plugin_photos[ $key ] ) && ! empty( $plugin_photos[ $key ] ) ) {
			return $plugin_photos[ $key ];
		}

		return $fallback;
	}
}

/**
 * Filter hook to modify template images
 * This can be called from the template to override images
 */
add_filter( 'blossom_pinit_resolve_image', function( $url, $key, $fallback ) {
	return blossom_pinit_resolve_image_with_plugin( $key, $fallback );
}, 10, 3 );
