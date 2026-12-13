<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class TPRLT_Meta {

	const ATTR_TEXT_MAX = 190;
	const ATTR_URL_MAX  = 500;

	public static function truncate( $value, $max ) {
		$value = (string) $value;

		return function_exists( 'mb_substr' ) ? mb_substr( $value, 0, $max ) : substr( $value, 0, $max );
	}

	/**
	 * Consent is granted only when the configured CMP cookie exists and matches
	 * the configured value exactly or as one token of a delimited list.
	 * While consent is paused for debugging, every request counts as granted.
	 */
	public static function consent_granted( array $cookies, array $settings ) {
		if ( ! empty( $settings['consent_paused'] ) ) {
			return true;
		}

		$name     = $settings['consent_cookie_name'] ?? '';
		$expected = $settings['consent_cookie_value'] ?? '';

		if ( '' === $name || '' === $expected || ! isset( $cookies[ $name ] ) ) {
			return false;
		}

		$raw = (string) $cookies[ $name ];

		if ( $raw === $expected ) {
			return true;
		}

		$tokens = preg_split( '/[,|:\s]+/', $raw, -1, PREG_SPLIT_NO_EMPTY );

		return in_array( $expected, $tokens, true );
	}

	/**
	 * Returns a whitelisted attribution array. Every key is present; unknown or invalid values are null.
	 */
	public static function sanitize_attribution( $input ) {
		$input = is_array( $input ) ? $input : [];
		$out   = [];

		foreach ( [ 'utm_source', 'utm_medium', 'utm_campaign', 'utm_content', 'utm_term' ] as $key ) {
			$out[ $key ] = self::text_value( $input, $key, self::ATTR_TEXT_MAX );
		}

		$out['fbclid'] = self::pattern_value( $input, 'fbclid', '/^[A-Za-z0-9_-]{1,255}$/' );
		$out['fbc']    = self::pattern_value( $input, 'fbc', '/^fb\.\d\.\d{10,20}\.[A-Za-z0-9_.\-]{1,200}$/' );
		$out['fbp']    = self::pattern_value( $input, 'fbp', '/^fb\.\d\.\d{10,20}\.\d{1,20}$/' );

		$out['landing_page'] = self::url_value( $input, 'landing_page' );
		$out['referrer']     = self::url_value( $input, 'referrer' );

		return $out;
	}

	private static function text_value( array $input, $key, $max ) {
		if ( ! isset( $input[ $key ] ) || ! is_scalar( $input[ $key ] ) ) {
			return null;
		}

		$value = self::truncate( sanitize_text_field( (string) $input[ $key ] ), $max );

		return '' === $value ? null : $value;
	}

	private static function pattern_value( array $input, $key, $pattern ) {
		if ( ! isset( $input[ $key ] ) || ! is_scalar( $input[ $key ] ) ) {
			return null;
		}

		$value = trim( (string) $input[ $key ] );

		return preg_match( $pattern, $value ) ? self::truncate( $value, 255 ) : null;
	}

	private static function url_value( array $input, $key ) {
		if ( ! isset( $input[ $key ] ) || ! is_scalar( $input[ $key ] ) ) {
			return null;
		}

		$value = esc_url_raw( self::truncate( $input[ $key ], 2000 ) );

		return '' === $value ? null : self::truncate( $value, self::ATTR_URL_MAX );
	}
}
