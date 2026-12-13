<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Hooks into WordPress personal data export and erasure, matched by e-mail address.
 */
class TPRLT_Privacy {

	public static function register() {
		add_filter( 'wp_privacy_personal_data_exporters', [ __CLASS__, 'register_exporter' ] );
		add_filter( 'wp_privacy_personal_data_erasers', [ __CLASS__, 'register_eraser' ] );
	}

	public static function register_exporter( $exporters ) {
		$exporters['tpr-lead-tracker'] = [
			'exporter_friendly_name' => __( 'TPR Leads', 'tpr-lead-tracker' ),
			'callback'               => [ __CLASS__, 'export' ],
		];

		return $exporters;
	}

	public static function register_eraser( $erasers ) {
		$erasers['tpr-lead-tracker'] = [
			'eraser_friendly_name' => __( 'TPR Leads', 'tpr-lead-tracker' ),
			'callback'             => [ __CLASS__, 'erase' ],
		];

		return $erasers;
	}

	public static function export( $email_address, $page = 1 ) {
		$columns = TPRLT_Database::columns();
		$items   = [];

		foreach ( TPRLT_Database::find_by_email( $email_address ) as $lead ) {
			$data = [];

			foreach ( $columns as $key => $label ) {
				$data[] = [
					'name'  => $label,
					'value' => (string) ( $lead[ $key ] ?? '' ),
				];
			}

			$items[] = [
				'group_id'    => 'tprlt-leads',
				'group_label' => __( 'TPR Leads', 'tpr-lead-tracker' ),
				'item_id'     => 'tprlt-lead-' . $lead['id'],
				'data'        => $data,
			];
		}

		return [
			'data' => $items,
			'done' => true,
		];
	}

	public static function erase( $email_address, $page = 1 ) {
		$count = TPRLT_Database::delete_by_email( $email_address );

		return [
			'items_removed'  => $count > 0,
			'items_retained' => false,
			'messages'       => [],
			'done'           => true,
		];
	}
}
