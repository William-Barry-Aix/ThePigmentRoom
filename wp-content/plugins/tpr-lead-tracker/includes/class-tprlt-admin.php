<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class TPRLT_Admin {

	const PAGE_LEADS    = 'tprlt-leads';
	const PAGE_SETTINGS = 'tprlt-settings';
	const PER_PAGE      = 25;

	public static function register() {
		add_action( 'admin_menu', [ __CLASS__, 'menu' ] );
		add_action( 'admin_init', [ __CLASS__, 'register_settings' ] );
		add_action( 'admin_enqueue_scripts', [ __CLASS__, 'enqueue' ] );
		add_action( 'admin_post_tprlt_delete_lead', [ __CLASS__, 'handle_delete' ] );
		add_action( 'admin_post_tprlt_export_csv', [ __CLASS__, 'handle_export' ] );
	}

	public static function menu() {
		add_menu_page(
			__( 'TPR Leads', 'tpr-lead-tracker' ),
			__( 'TPR Leads', 'tpr-lead-tracker' ),
			'manage_options',
			self::PAGE_LEADS,
			[ __CLASS__, 'render_leads' ],
			'dashicons-groups',
			58
		);

		add_submenu_page(
			self::PAGE_LEADS,
			__( 'TPR Lead Settings', 'tpr-lead-tracker' ),
			__( 'Settings', 'tpr-lead-tracker' ),
			'manage_options',
			self::PAGE_SETTINGS,
			[ __CLASS__, 'render_settings' ]
		);
	}

	public static function enqueue( $hook ) {
		if ( false === strpos( (string) $hook, 'tprlt-' ) ) {
			return;
		}

		wp_enqueue_style( 'tprlt-admin', TPRLT_URL . 'assets/css/tprlt-admin.css', [], TPRLT_VERSION );
	}

	public static function register_settings() {
		register_setting(
			'tprlt_settings_group',
			TPRLT_Settings::OPTION,
			[
				'type'              => 'array',
				'sanitize_callback' => [ 'TPRLT_Settings', 'sanitize' ],
				'default'           => TPRLT_Settings::defaults(),
			]
		);
	}

	public static function render_settings() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You are not allowed to access this page.', 'tpr-lead-tracker' ) );
		}

		$s = TPRLT_Settings::get();
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'TPR Lead Settings', 'tpr-lead-tracker' ); ?></h1>
			<form method="post" action="options.php">
				<?php settings_fields( 'tprlt_settings_group' ); ?>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><label for="tprlt_pixel_id"><?php esc_html_e( 'Meta Pixel ID', 'tpr-lead-tracker' ); ?></label></th>
						<td>
							<input type="text" id="tprlt_pixel_id" name="tprlt_settings[pixel_id]" value="<?php echo esc_attr( $s['pixel_id'] ); ?>" class="regular-text" inputmode="numeric">
							<p class="description"><?php esc_html_e( 'Digits only, 8 to 20 characters. Leave empty to disable the Pixel. Purchase events are never sent.', 'tpr-lead-tracker' ); ?></p>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="tprlt_consent_cookie_name"><?php esc_html_e( 'Consent cookie name', 'tpr-lead-tracker' ); ?></label></th>
						<td>
							<input type="text" id="tprlt_consent_cookie_name" name="tprlt_settings[consent_cookie_name]" value="<?php echo esc_attr( $s['consent_cookie_name'] ); ?>" class="regular-text">
							<p class="description"><?php esc_html_e( 'Name of the cookie written by your consent management platform. Without it, no attribution is stored and the Pixel never loads.', 'tpr-lead-tracker' ); ?></p>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="tprlt_consent_cookie_value"><?php esc_html_e( 'Consent cookie value', 'tpr-lead-tracker' ); ?></label></th>
						<td>
							<input type="text" id="tprlt_consent_cookie_value" name="tprlt_settings[consent_cookie_value]" value="<?php echo esc_attr( $s['consent_cookie_value'] ); ?>" class="regular-text">
							<p class="description"><?php esc_html_e( 'Value that means marketing/analytics consent was granted. Matched exactly or as one token of a comma, pipe or colon separated list.', 'tpr-lead-tracker' ); ?></p>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="tprlt_retention_days"><?php esc_html_e( 'Retention (days)', 'tpr-lead-tracker' ); ?></label></th>
						<td>
							<input type="number" id="tprlt_retention_days" name="tprlt_settings[retention_days]" value="<?php echo esc_attr( $s['retention_days'] ); ?>" min="30" max="1095" class="small-text">
							<p class="description"><?php esc_html_e( 'Leads not updated for this many days are deleted daily. Between 30 and 1095.', 'tpr-lead-tracker' ); ?></p>
						</td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'Pause consent check', 'tpr-lead-tracker' ); ?></th>
						<td>
							<label><input type="checkbox" name="tprlt_settings[consent_paused]" value="1" <?php checked( $s['consent_paused'], 1 ); ?>> <?php esc_html_e( 'Treat every visitor as consented (temporary, for debugging leads).', 'tpr-lead-tracker' ); ?></label>
							<p class="description" style="color:#b32d2e;"><?php esc_html_e( 'Warning: while on, attribution is stored and the Pixel loads without the CMP cookie, and leads are recorded as consent granted. Turn it off when done.', 'tpr-lead-tracker' ); ?></p>
						</td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'Debug logging', 'tpr-lead-tracker' ); ?></th>
						<td>
							<label><input type="checkbox" name="tprlt_settings[debug]" value="1" <?php checked( $s['debug'], 1 ); ?>> <?php esc_html_e( 'Log event outcomes to the PHP error log (no personal data).', 'tpr-lead-tracker' ); ?></label>
						</td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'Delete data on uninstall', 'tpr-lead-tracker' ); ?></th>
						<td>
							<label><input type="checkbox" name="tprlt_settings[delete_on_uninstall]" value="1" <?php checked( $s['delete_on_uninstall'], 1 ); ?>> <?php esc_html_e( 'Drop the leads table and delete settings when the plugin is deleted.', 'tpr-lead-tracker' ); ?></label>
						</td>
					</tr>
				</table>
				<?php submit_button(); ?>
			</form>
		</div>
		<?php
	}

	public static function render_leads() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You are not allowed to access this page.', 'tpr-lead-tracker' ) );
		}

		$view_id = isset( $_GET['view'] ) ? absint( $_GET['view'] ) : 0;

		if ( $view_id ) {
			self::render_detail( $view_id );
			return;
		}

		$filters = self::read_filters( $_GET );
		$page    = isset( $_GET['paged'] ) ? max( 1, absint( $_GET['paged'] ) ) : 1;
		$result  = TPRLT_Database::get_leads( $filters, $page, self::PER_PAGE );
		$pages   = max( 1, (int) ceil( $result['total'] / self::PER_PAGE ) );
		$columns = TPRLT_Database::columns();

		$stage_labels = [
			'lead_captured'     => __( 'Lead captured', 'tpr-lead-tracker' ),
			'booking_submitted' => __( 'Booking submitted', 'tpr-lead-tracker' ),
		];
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'TPR Leads', 'tpr-lead-tracker' ); ?></h1>

			<?php if ( isset( $_GET['deleted'] ) ) : ?>
				<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Lead deleted.', 'tpr-lead-tracker' ); ?></p></div>
			<?php endif; ?>

			<form method="get" class="tprlt-filters">
				<input type="hidden" name="page" value="<?php echo esc_attr( self::PAGE_LEADS ); ?>">
				<input type="search" name="s" value="<?php echo esc_attr( $filters['s'] ); ?>" placeholder="<?php esc_attr_e( 'Name, email or phone', 'tpr-lead-tracker' ); ?>">
				<select name="status">
					<option value=""><?php esc_html_e( 'All stages', 'tpr-lead-tracker' ); ?></option>
					<?php foreach ( $stage_labels as $value => $label ) : ?>
						<option value="<?php echo esc_attr( $value ); ?>" <?php selected( $filters['status'], $value ); ?>><?php echo esc_html( $label ); ?></option>
					<?php endforeach; ?>
				</select>
				<input type="text" name="campaign" value="<?php echo esc_attr( $filters['campaign'] ); ?>" placeholder="<?php esc_attr_e( 'UTM campaign', 'tpr-lead-tracker' ); ?>">
				<label><?php esc_html_e( 'From', 'tpr-lead-tracker' ); ?> <input type="date" name="from" value="<?php echo esc_attr( $filters['from'] ); ?>"></label>
				<label><?php esc_html_e( 'To', 'tpr-lead-tracker' ); ?> <input type="date" name="to" value="<?php echo esc_attr( $filters['to'] ); ?>"></label>
				<?php submit_button( __( 'Filter', 'tpr-lead-tracker' ), 'secondary', '', false ); ?>
			</form>

			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" class="tprlt-filters">
				<input type="hidden" name="action" value="tprlt_export_csv">
				<?php wp_nonce_field( 'tprlt_export_csv', '_tprlt_nonce' ); ?>
				<?php foreach ( $filters as $key => $value ) : ?>
					<input type="hidden" name="<?php echo esc_attr( $key ); ?>" value="<?php echo esc_attr( $value ); ?>">
				<?php endforeach; ?>
				<?php submit_button( __( 'Export CSV', 'tpr-lead-tracker' ), 'secondary', '', false ); ?>
				<span class="tprlt-muted"><?php echo esc_html( sprintf( /* translators: %d: number of leads */ _n( '%d lead', '%d leads', $result['total'], 'tpr-lead-tracker' ), $result['total'] ) ); ?></span>
			</form>

			<table class="widefat striped">
				<thead>
					<tr>
						<th><?php echo esc_html( $columns['created_at'] ); ?></th>
						<th><?php esc_html_e( 'Name', 'tpr-lead-tracker' ); ?></th>
						<th><?php echo esc_html( $columns['email'] ); ?></th>
						<th><?php echo esc_html( $columns['phone'] ); ?></th>
						<th><?php echo esc_html( $columns['service_name'] ); ?></th>
						<th><?php echo esc_html( $columns['lead_status'] ); ?></th>
						<th><?php echo esc_html( $columns['booking_status'] ); ?></th>
						<th><?php echo esc_html( $columns['consent_status'] ); ?></th>
						<th><?php echo esc_html( $columns['utm_campaign'] ); ?></th>
						<th><?php esc_html_e( 'Details', 'tpr-lead-tracker' ); ?></th>
					</tr>
				</thead>
				<tbody>
					<?php if ( empty( $result['items'] ) ) : ?>
						<tr><td colspan="10"><?php esc_html_e( 'No leads found.', 'tpr-lead-tracker' ); ?></td></tr>
					<?php endif; ?>
					<?php foreach ( $result['items'] as $lead ) : ?>
						<tr>
							<td><?php echo esc_html( $lead['created_at'] ); ?></td>
							<td><?php echo esc_html( trim( $lead['first_name'] . ' ' . $lead['last_name'] ) ); ?></td>
							<td><?php echo esc_html( $lead['email'] ); ?></td>
							<td><?php echo esc_html( $lead['phone'] ); ?></td>
							<td><?php echo esc_html( $lead['service_name'] ); ?></td>
							<td><?php echo esc_html( $stage_labels[ $lead['lead_status'] ] ?? $lead['lead_status'] ); ?></td>
							<td><?php echo esc_html( $lead['booking_status'] ); ?></td>
							<td><?php echo esc_html( $lead['consent_status'] ); ?></td>
							<td><?php echo esc_html( $lead['utm_campaign'] ); ?></td>
							<td><a href="<?php echo esc_url( add_query_arg( [ 'page' => self::PAGE_LEADS, 'view' => (int) $lead['id'] ], admin_url( 'admin.php' ) ) ); ?>"><?php esc_html_e( 'View', 'tpr-lead-tracker' ); ?></a></td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>

			<?php
			echo wp_kses_post(
				paginate_links(
					[
						'base'    => add_query_arg( 'paged', '%#%' ),
						'format'  => '',
						'current' => $page,
						'total'   => $pages,
					]
				)
			);
			?>
		</div>
		<?php
	}

	private static function render_detail( $id ) {
		$lead    = TPRLT_Database::get_lead( $id );
		$columns = TPRLT_Database::columns();
		$back    = add_query_arg( 'page', self::PAGE_LEADS, admin_url( 'admin.php' ) );
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'Lead details', 'tpr-lead-tracker' ); ?></h1>
			<p><a href="<?php echo esc_url( $back ); ?>">&larr; <?php esc_html_e( 'Back to leads', 'tpr-lead-tracker' ); ?></a></p>

			<?php if ( ! $lead ) : ?>
				<div class="notice notice-error"><p><?php esc_html_e( 'This lead does not exist.', 'tpr-lead-tracker' ); ?></p></div>
				<?php
				echo '</div>';
				return;
			endif;
			?>

			<table class="widefat tprlt-detail-table">
				<?php foreach ( $columns as $key => $label ) : ?>
					<tr>
						<th scope="row"><?php echo esc_html( $label ); ?></th>
						<td><?php echo esc_html( (string) ( $lead[ $key ] ?? '' ) ); ?></td>
					</tr>
				<?php endforeach; ?>
			</table>

			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" class="tprlt-actions" onsubmit="return confirm('<?php echo esc_js( __( 'Delete this lead permanently?', 'tpr-lead-tracker' ) ); ?>');">
				<input type="hidden" name="action" value="tprlt_delete_lead">
				<input type="hidden" name="id" value="<?php echo (int) $lead['id']; ?>">
				<?php wp_nonce_field( 'tprlt_delete_lead_' . (int) $lead['id'], '_tprlt_nonce' ); ?>
				<?php submit_button( __( 'Delete lead', 'tpr-lead-tracker' ), 'delete', '', false ); ?>
			</form>
		</div>
		<?php
	}

	public static function handle_delete() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You are not allowed to do this.', 'tpr-lead-tracker' ) );
		}

		$id = isset( $_POST['id'] ) ? absint( $_POST['id'] ) : 0;

		check_admin_referer( 'tprlt_delete_lead_' . $id, '_tprlt_nonce' );

		TPRLT_Database::delete_lead( $id );

		wp_safe_redirect( add_query_arg( [ 'page' => self::PAGE_LEADS, 'deleted' => 1 ], admin_url( 'admin.php' ) ) );
		exit;
	}

	public static function handle_export() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You are not allowed to do this.', 'tpr-lead-tracker' ) );
		}

		check_admin_referer( 'tprlt_export_csv', '_tprlt_nonce' );

		$filters = self::read_filters( $_POST );
		$columns = TPRLT_Database::columns();
		$keys    = array_keys( $columns );
		$batch   = 500;
		$page    = 1;

		nocache_headers();
		header( 'Content-Type: text/csv; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename="tpr-leads-' . gmdate( 'Ymd-His' ) . '.csv"' );

		$out = fopen( 'php://output', 'w' );

		// UTF-8 BOM so spreadsheet software reads accents correctly.
		fwrite( $out, "\xEF\xBB\xBF" );
		fputcsv( $out, array_map( [ __CLASS__, 'csv_safe' ], array_values( $columns ) ) );

		do {
			$result = TPRLT_Database::get_leads( $filters, $page, $batch );

			foreach ( $result['items'] as $lead ) {
				$line = [];

				foreach ( $keys as $key ) {
					$line[] = self::csv_safe( $lead[ $key ] ?? '' );
				}

				fputcsv( $out, $line );
			}

			++$page;
		} while ( count( $result['items'] ) === $batch );

		fclose( $out );
		exit;
	}

	/**
	 * Prefixes values that spreadsheet software would evaluate as formulas.
	 */
	public static function csv_safe( $value ) {
		$value = (string) $value;

		if ( '' !== $value && in_array( $value[0], [ '=', '+', '-', '@', "\t", "\r" ], true ) ) {
			return "'" . $value;
		}

		return $value;
	}

	private static function read_filters( array $source ) {
		$text = static function ( $key ) use ( $source ) {
			return isset( $source[ $key ] ) ? sanitize_text_field( wp_unslash( $source[ $key ] ) ) : '';
		};

		return [
			's'        => $text( 's' ),
			'status'   => isset( $source['status'] ) ? sanitize_key( wp_unslash( $source['status'] ) ) : '',
			'campaign' => $text( 'campaign' ),
			'from'     => $text( 'from' ),
			'to'       => $text( 'to' ),
		];
	}
}
