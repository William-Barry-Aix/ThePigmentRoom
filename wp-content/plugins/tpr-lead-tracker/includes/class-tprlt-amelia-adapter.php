<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Validates the event payload sent by the front-end hooks.
 */
class TPRLT_Amelia_Adapter {

	const EVENTS = [ 'checkout_started', 'booking_submitted' ];

	/**
	 * @return array|WP_Error Normalized lead data.
	 */
	public static function parse( array $payload ) {
		$journey = isset( $payload['journey_id'] ) && is_string( $payload['journey_id'] ) ? trim( $payload['journey_id'] ) : '';

		if ( ! preg_match( '/^[A-Za-z0-9-]{8,64}$/', $journey ) ) {
			return new WP_Error( 'tprlt_invalid_journey', 'Invalid journey identifier.', [ 'status' => 422 ] );
		}

		$event = $payload['event'] ?? '';

		if ( ! in_array( $event, self::EVENTS, true ) ) {
			return new WP_Error( 'tprlt_invalid_event', 'Unknown event.', [ 'status' => 422 ] );
		}

		$email = is_scalar( $payload['email'] ?? null ) ? strtolower( sanitize_email( (string) $payload['email'] ) ) : '';

		if ( '' === $email || ! is_email( $email ) ) {
			return new WP_Error( 'tprlt_invalid_email', 'A valid email is required.', [ 'status' => 422 ] );
		}

		$phone = is_scalar( $payload['phone'] ?? null ) ? preg_replace( '/[^0-9+()\-\s.]/', '', (string) $payload['phone'] ) : '';
		$phone = TPRLT_Meta::truncate( trim( $phone ), 40 );

		return [
			'journey_id'        => $journey,
			'event'             => $event,
			'first_name'        => self::text_field( $payload, 'first_name', 100 ),
			'last_name'         => self::text_field( $payload, 'last_name', 100 ),
			'email'             => $email,
			'phone'             => '' === $phone ? null : $phone,
			'service_name'      => self::text_field( $payload, 'service_name', 200 ),
			'service_id'        => self::id_field( $payload, 'service_id' ),
			'amelia_booking_id' => self::id_field( $payload, 'amelia_booking_id' ),
			'attribution'       => isset( $payload['attribution'] ) && is_array( $payload['attribution'] )
				? TPRLT_Meta::sanitize_attribution( $payload['attribution'] )
				: null,
		];
	}

	private static function text_field( array $payload, $key, $max ) {
		if ( ! isset( $payload[ $key ] ) || ! is_scalar( $payload[ $key ] ) ) {
			return null;
		}

		$value = TPRLT_Meta::truncate( sanitize_text_field( (string) $payload[ $key ] ), $max );

		return '' === $value ? null : $value;
	}

	private static function id_field( array $payload, $key ) {
		if ( ! isset( $payload[ $key ] ) || ! is_scalar( $payload[ $key ] ) ) {
			return null;
		}

		$id = absint( $payload[ $key ] );

		return $id > 0 ? $id : null;
	}
}
