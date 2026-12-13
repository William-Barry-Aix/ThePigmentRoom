<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class TPRLT_Settings {

	const OPTION = 'tprlt_settings';

	public static function defaults() {
		return [
			'pixel_id'            => '',
			'consent_cookie_name'  => '',
			'consent_cookie_value' => '',
			'consent_paused'      => 0,
			'retention_days'      => 365,
			'debug'               => 0,
			'delete_on_uninstall' => 0,
		];
	}

	public static function get( $key = null ) {
		$stored   = get_option( self::OPTION, [] );
		$settings = array_merge( self::defaults(), is_array( $stored ) ? $stored : [] );

		if ( null === $key ) {
			return $settings;
		}

		return $settings[ $key ] ?? null;
	}

	/**
	 * Sanitizes the settings form. Invalid values fall back to their defaults.
	 */
	public static function sanitize( $input ) {
		$input = is_array( $input ) ? $input : [];
		$out   = self::defaults();

		$pixel              = isset( $input['pixel_id'] ) ? trim( (string) $input['pixel_id'] ) : '';
		$out['pixel_id']    = preg_match( '/^\d{8,20}$/', $pixel ) ? $pixel : '';

		$cookie_name                = isset( $input['consent_cookie_name'] ) ? trim( (string) $input['consent_cookie_name'] ) : '';
		$out['consent_cookie_name'] = preg_match( '/^[A-Za-z0-9_-]{1,64}$/', $cookie_name ) ? $cookie_name : '';

		$cookie_value                = isset( $input['consent_cookie_value'] ) ? sanitize_text_field( (string) $input['consent_cookie_value'] ) : '';
		$out['consent_cookie_value'] = substr( $cookie_value, 0, 100 );

		$days                    = isset( $input['retention_days'] ) ? absint( $input['retention_days'] ) : 365;
		$out['retention_days']   = min( 1095, max( 30, $days ) );

		$out['consent_paused']      = empty( $input['consent_paused'] ) ? 0 : 1;

		$out['debug']               = empty( $input['debug'] ) ? 0 : 1;
		$out['delete_on_uninstall'] = empty( $input['delete_on_uninstall'] ) ? 0 : 1;

		return $out;
	}
}
