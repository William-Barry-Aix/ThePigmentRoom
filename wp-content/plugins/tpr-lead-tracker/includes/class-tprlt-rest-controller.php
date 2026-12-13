<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * POST /wp-json/tpr/v1/event
 *
 * Checks run in this order: nonce, body size, rate limit, JSON shape, payload validation, server-side consent.
 */
class TPRLT_REST_Controller {

	const ROUTE_NAMESPACE = 'tpr/v1';
	const RATE_LIMIT      = 30;
	const RATE_WINDOW     = 600;
	const MAX_BODY_BYTES  = 8192;

	public static function register_routes() {
		register_rest_route(
			self::ROUTE_NAMESPACE,
			'/event',
			[
				'methods'             => 'POST',
				'callback'            => [ __CLASS__, 'handle_event' ],
				// Guests submit the form, so access is open; the nonce, rate limit and payload checks protect the endpoint.
				'permission_callback' => '__return_true',
			]
		);
	}

	public static function handle_event( WP_REST_Request $request ) {
		$nonce = (string) $request->get_header( 'x_wp_nonce' );

		if ( '' === $nonce || false === wp_verify_nonce( $nonce, 'wp_rest' ) ) {
			return new WP_Error( 'tprlt_bad_nonce', 'Invalid request token.', [ 'status' => 403 ] );
		}

		if ( strlen( (string) $request->get_body() ) > self::MAX_BODY_BYTES ) {
			return new WP_Error( 'tprlt_too_large', 'Payload too large.', [ 'status' => 413 ] );
		}

		if ( self::is_rate_limited() ) {
			return new WP_Error( 'tprlt_rate_limited', 'Too many requests.', [ 'status' => 429 ] );
		}

		self::record_hit();

		$payload = $request->get_json_params();

		if ( ! is_array( $payload ) ) {
			return new WP_Error( 'tprlt_bad_json', 'Invalid JSON body.', [ 'status' => 400 ] );
		}

		$lead = TPRLT_Amelia_Adapter::parse( $payload );

		if ( is_wp_error( $lead ) ) {
			return $lead;
		}

		$settings = TPRLT_Settings::get();
		$cookies  = isset( $_COOKIE ) ? wp_unslash( $_COOKIE ) : [];
		$consent  = TPRLT_Meta::consent_granted( (array) $cookies, $settings );

		$result = TPRLT_Database::upsert_lead( $lead, $consent );

		if ( is_wp_error( $result ) ) {
			return $result;
		}

		if ( ! empty( $settings['debug'] ) ) {
			// Logs contain only the event name and outcome, never personal data.
			error_log( sprintf( 'TPRLT event=%s created=%s stage=%s consent=%s', $lead['event'], $result['created'] ? 'yes' : 'no', $result['stage'], $consent ? 'yes' : 'no' ) );
		}

		return rest_ensure_response(
			[
				'ok'      => true,
				'created' => $result['created'],
				'stage'   => $result['stage'],
			]
		);
	}

	/**
	 * The client IP is only used as a salted hash key for a transient. It is never stored raw, and X-Forwarded-For is not trusted.
	 */
	private static function rate_key() {
		$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';

		return 'tprlt_rl_' . md5( wp_salt( 'auth' ) . $ip );
	}

	private static function is_rate_limited() {
		return (int) get_transient( self::rate_key() ) >= self::RATE_LIMIT;
	}

	private static function record_hit() {
		$key = self::rate_key();

		set_transient( $key, (int) get_transient( $key ) + 1, self::RATE_WINDOW );
	}
}
