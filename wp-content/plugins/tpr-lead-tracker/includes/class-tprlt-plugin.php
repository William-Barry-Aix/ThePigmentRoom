<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class TPRLT_Plugin {

	const CRON_HOOK = 'tprlt_daily_retention';

	public static function init() {
		TPRLT_Database::maybe_upgrade();

		add_action( 'rest_api_init', [ 'TPRLT_REST_Controller', 'register_routes' ] );
		add_action( 'wp_enqueue_scripts', [ __CLASS__, 'enqueue_frontend' ] );
		add_action( self::CRON_HOOK, [ __CLASS__, 'run_retention' ] );

		TPRLT_Privacy::register();

		if ( is_admin() ) {
			TPRLT_Admin::register();
		}
	}

	public static function activate() {
		TPRLT_Database::create_table();

		if ( ! wp_next_scheduled( self::CRON_HOOK ) ) {
			wp_schedule_event( time() + HOUR_IN_SECONDS, 'daily', self::CRON_HOOK );
		}
	}

	public static function deactivate() {
		wp_clear_scheduled_hook( self::CRON_HOOK );
	}

	public static function run_retention() {
		TPRLT_Database::purge_expired( TPRLT_Settings::get( 'retention_days' ) );
	}

	/**
	 * Loaded in the footer on every front-end page so attribution is captured on the landing page.
	 */
	public static function enqueue_frontend() {
		$settings = TPRLT_Settings::get();

		wp_enqueue_script( 'tprlt-frontend', TPRLT_URL . 'assets/js/tprlt-frontend.js', [], TPRLT_VERSION, true );
		wp_localize_script(
			'tprlt-frontend',
			'TPRLT',
			[
				'restUrl'            => rest_url( TPRLT_REST_Controller::ROUTE_NAMESPACE . '/event' ),
				'nonce'              => wp_create_nonce( 'wp_rest' ),
				'pixelId'            => $settings['pixel_id'],
				'consentCookieName'  => $settings['consent_cookie_name'],
				'consentCookieValue' => $settings['consent_cookie_value'],
				'consentPaused'      => (bool) $settings['consent_paused'],
				'attributionTtlDays' => 30,
			]
		);
	}
}
