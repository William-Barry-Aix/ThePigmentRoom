<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class TPRLT_Database {

	const STAGE_RANKS = [
		'lead_captured'     => 1,
		'booking_submitted' => 2,
	];

	const PERSONAL_COLUMNS = [
		'first_name',
		'last_name',
		'email',
		'phone',
		'service_name',
		'service_id',
		'amelia_booking_id',
	];

	const ATTRIBUTION_COLUMNS = [
		'utm_source',
		'utm_medium',
		'utm_campaign',
		'utm_content',
		'utm_term',
		'fbclid',
		'fbc',
		'fbp',
		'landing_page',
		'referrer',
	];

	public static function table() {
		global $wpdb;

		return $wpdb->prefix . 'tprlt_leads';
	}

	/**
	 * Column key => label, used for the admin detail view, the CSV export and privacy exports.
	 */
	public static function columns() {
		return [
			'id'                  => 'ID',
			'created_at'          => 'Created (UTC)',
			'updated_at'          => 'Updated (UTC)',
			'journey_id'          => 'Journey ID',
			'first_name'          => 'First name',
			'last_name'           => 'Last name',
			'email'               => 'Email',
			'phone'               => 'Phone',
			'service_name'        => 'Service',
			'service_id'          => 'Service ID',
			'amelia_booking_id'   => 'Amelia booking ID',
			'lead_status'         => 'Lead status',
			'booking_status'      => 'Booking status',
			'payment_status'      => 'Payment status',
			'payment_provider'    => 'Payment provider',
			'amount'              => 'Amount',
			'currency'            => 'Currency',
			'consent_status'      => 'Consent status',
			'consent_recorded_at' => 'Consent recorded (UTC)',
			'utm_source'          => 'UTM source',
			'utm_medium'          => 'UTM medium',
			'utm_campaign'        => 'UTM campaign',
			'utm_content'         => 'UTM content',
			'utm_term'            => 'UTM term',
			'fbclid'              => 'fbclid',
			'fbc'                 => 'fbc',
			'fbp'                 => 'fbp',
			'landing_page'        => 'Landing page',
			'referrer'            => 'Referrer',
		];
	}

	public static function create_table() {
		global $wpdb;

		require_once ABSPATH . 'wp-admin/includes/upgrade.php';

		$table   = self::table();
		$charset = $wpdb->get_charset_collate();

		$sql = "CREATE TABLE $table (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			journey_id varchar(64) NOT NULL,
			first_name varchar(100) DEFAULT NULL,
			last_name varchar(100) DEFAULT NULL,
			email varchar(190) DEFAULT NULL,
			phone varchar(40) DEFAULT NULL,
			service_name varchar(200) DEFAULT NULL,
			service_id bigint(20) unsigned DEFAULT NULL,
			amelia_booking_id bigint(20) unsigned DEFAULT NULL,
			lead_status varchar(32) NOT NULL DEFAULT 'lead_captured',
			booking_status varchar(32) NOT NULL DEFAULT 'unknown',
			payment_status varchar(32) NOT NULL DEFAULT 'unknown',
			payment_provider varchar(32) NOT NULL DEFAULT 'unknown',
			amount decimal(10,2) DEFAULT NULL,
			currency char(3) DEFAULT NULL,
			consent_status varchar(16) NOT NULL DEFAULT 'unknown',
			consent_recorded_at datetime DEFAULT NULL,
			utm_source varchar(190) DEFAULT NULL,
			utm_medium varchar(190) DEFAULT NULL,
			utm_campaign varchar(190) DEFAULT NULL,
			utm_content varchar(190) DEFAULT NULL,
			utm_term varchar(190) DEFAULT NULL,
			fbclid varchar(255) DEFAULT NULL,
			fbc varchar(255) DEFAULT NULL,
			fbp varchar(255) DEFAULT NULL,
			landing_page varchar(500) DEFAULT NULL,
			referrer varchar(500) DEFAULT NULL,
			created_at datetime NOT NULL,
			updated_at datetime NOT NULL,
			PRIMARY KEY  (id),
			UNIQUE KEY journey_id (journey_id),
			KEY email (email(100)),
			KEY lead_status (lead_status),
			KEY created_at (created_at),
			KEY updated_at (updated_at)
		) $charset;";

		dbDelta( $sql );
		update_option( 'tprlt_db_version', TPRLT_DB_VERSION );
	}

	public static function maybe_upgrade() {
		if ( get_option( 'tprlt_db_version' ) !== TPRLT_DB_VERSION ) {
			self::create_table();
		}
	}

	/**
	 * Creates or updates the lead for a journey.
	 *
	 * Personal fields keep the latest non-empty value, attribution is first-touch,
	 * consent is recorded once, and the funnel stage only moves forward.
	 *
	 * @return array|WP_Error { created: bool, stage: string }
	 */
	public static function upsert_lead( array $lead, $consent ) {
		global $wpdb;

		$table       = self::table();
		$now         = current_time( 'mysql', true );
		$stage       = 'booking_submitted' === $lead['event'] ? 'booking_submitted' : 'lead_captured';
		$attribution = is_array( $lead['attribution'] ?? null ) ? $lead['attribution'] : [];

		$existing = $wpdb->get_row(
			$wpdb->prepare( "SELECT * FROM $table WHERE journey_id = %s", $lead['journey_id'] ),
			ARRAY_A
		);

		if ( ! $existing ) {
			$row = [
				'journey_id'          => $lead['journey_id'],
				'lead_status'         => $stage,
				'booking_status'      => 'booking_submitted' === $stage ? 'submitted' : 'unknown',
				'consent_status'      => $consent ? 'granted' : 'denied',
				'consent_recorded_at' => $now,
				'created_at'          => $now,
				'updated_at'          => $now,
			];

			foreach ( self::PERSONAL_COLUMNS as $column ) {
				if ( ! empty( $lead[ $column ] ) ) {
					$row[ $column ] = $lead[ $column ];
				}
			}

			if ( $consent ) {
				foreach ( self::ATTRIBUTION_COLUMNS as $column ) {
					if ( ! empty( $attribution[ $column ] ) ) {
						$row[ $column ] = $attribution[ $column ];
					}
				}
			}

			if ( false === $wpdb->insert( $table, $row ) ) {
				return new WP_Error( 'tprlt_db_insert', 'Lead could not be saved.' );
			}

			return [ 'created' => true, 'stage' => $stage ];
		}

		$update = [];

		foreach ( self::PERSONAL_COLUMNS as $column ) {
			if ( ! empty( $lead[ $column ] ) ) {
				$update[ $column ] = $lead[ $column ];
			}
		}

		if ( $consent ) {
			foreach ( self::ATTRIBUTION_COLUMNS as $column ) {
				if ( empty( $existing[ $column ] ) && ! empty( $attribution[ $column ] ) ) {
					$update[ $column ] = $attribution[ $column ];
				}
			}

			if ( 'granted' !== $existing['consent_status'] ) {
				$update['consent_status']      = 'granted';
				$update['consent_recorded_at'] = $now;
			}
		} elseif ( 'unknown' === $existing['consent_status'] ) {
			$update['consent_status']      = 'denied';
			$update['consent_recorded_at'] = $now;
		}

		if ( 'booking_submitted' === $stage ) {
			$update['booking_status'] = 'submitted';
		}

		$current_rank = self::STAGE_RANKS[ $existing['lead_status'] ] ?? 0;

		if ( self::STAGE_RANKS[ $stage ] > $current_rank ) {
			$update['lead_status'] = $stage;
		}

		$update['updated_at'] = $now;

		if ( false === $wpdb->update( $table, $update, [ 'id' => (int) $existing['id'] ] ) ) {
			return new WP_Error( 'tprlt_db_update', 'Lead could not be updated.' );
		}

		return [
			'created' => false,
			'stage'   => $update['lead_status'] ?? $existing['lead_status'],
		];
	}

	/**
	 * @return array { items: array, total: int }
	 */
	public static function get_leads( array $filters, $page = 1, $per_page = 25 ) {
		global $wpdb;

		$table              = self::table();
		list( $where, $args ) = self::build_where( $filters );
		$page               = max( 1, (int) $page );
		$per_page           = min( 500, max( 1, (int) $per_page ) );
		$offset             = ( $page - 1 ) * $per_page;

		$total = (int) $wpdb->get_var( self::prepare_if( "SELECT COUNT(*) FROM $table WHERE $where", $args ) );

		$items = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT * FROM $table WHERE $where ORDER BY created_at DESC, id DESC LIMIT %d OFFSET %d",
				array_merge( $args, [ $per_page, $offset ] )
			),
			ARRAY_A
		);

		return [
			'items' => $items ?: [],
			'total' => $total,
		];
	}

	public static function get_lead( $id ) {
		global $wpdb;

		return $wpdb->get_row(
			$wpdb->prepare( 'SELECT * FROM ' . self::table() . ' WHERE id = %d', (int) $id ),
			ARRAY_A
		);
	}

	public static function find_by_email( $email ) {
		global $wpdb;

		return $wpdb->get_results(
			$wpdb->prepare(
				'SELECT * FROM ' . self::table() . ' WHERE email = %s ORDER BY created_at ASC, id ASC',
				strtolower( trim( $email ) )
			),
			ARRAY_A
		) ?: [];
	}

	public static function delete_lead( $id ) {
		global $wpdb;

		return (bool) $wpdb->delete( self::table(), [ 'id' => (int) $id ], [ '%d' ] );
	}

	public static function delete_by_email( $email ) {
		global $wpdb;

		return (int) $wpdb->query(
			$wpdb->prepare( 'DELETE FROM ' . self::table() . ' WHERE email = %s', strtolower( trim( $email ) ) )
		);
	}

	/**
	 * Deletes leads not updated within the given number of days.
	 */
	public static function purge_expired( $days ) {
		global $wpdb;

		$cutoff = gmdate( 'Y-m-d H:i:s', time() - ( (int) $days * DAY_IN_SECONDS ) );

		return (int) $wpdb->query(
			$wpdb->prepare( 'DELETE FROM ' . self::table() . ' WHERE updated_at < %s', $cutoff )
		);
	}

	public static function valid_date( $value ) {
		if ( ! is_string( $value ) || ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $value ) ) {
			return '';
		}

		$valid = checkdate( (int) substr( $value, 5, 2 ), (int) substr( $value, 8, 2 ), (int) substr( $value, 0, 4 ) );

		return $valid ? $value : '';
	}

	private static function build_where( array $filters ) {
		global $wpdb;

		$clauses = [ '1=1' ];
		$args    = [];

		$search = isset( $filters['s'] ) ? trim( (string) $filters['s'] ) : '';

		if ( '' !== $search ) {
			$like      = '%' . $wpdb->esc_like( $search ) . '%';
			$clauses[] = '(email LIKE %s OR first_name LIKE %s OR last_name LIKE %s OR phone LIKE %s)';
			array_push( $args, $like, $like, $like, $like );
		}

		$status = $filters['status'] ?? '';

		if ( isset( self::STAGE_RANKS[ $status ] ) ) {
			$clauses[] = 'lead_status = %s';
			$args[]    = $status;
		}

		$campaign = isset( $filters['campaign'] ) ? trim( (string) $filters['campaign'] ) : '';

		if ( '' !== $campaign ) {
			$clauses[] = 'utm_campaign = %s';
			$args[]    = $campaign;
		}

		$from = self::valid_date( $filters['from'] ?? '' );

		if ( '' !== $from ) {
			$clauses[] = 'created_at >= %s';
			$args[]    = get_gmt_from_date( $from . ' 00:00:00' );
		}

		$to = self::valid_date( $filters['to'] ?? '' );

		if ( '' !== $to ) {
			$clauses[] = 'created_at <= %s';
			$args[]    = get_gmt_from_date( $to . ' 23:59:59' );
		}

		return [ implode( ' AND ', $clauses ), $args ];
	}

	private static function prepare_if( $sql, array $args ) {
		global $wpdb;

		return $args ? $wpdb->prepare( $sql, $args ) : $sql;
	}
}
