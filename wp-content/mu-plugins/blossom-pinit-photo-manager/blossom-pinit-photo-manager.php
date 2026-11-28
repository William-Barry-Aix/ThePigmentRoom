<?php
/**
 * Plugin Name: Blossom Pinit Photo Manager
 * Plugin URI: https://thepigmentroom.com
 * Description: Manage and upload photos for the Blossom Pinit promo duo section
 * Version: 1.0.0
 * Author: The Pigment Room
 * Author URI: https://thepigmentroom.com
 * License: GPL v2 or later
 * Text Domain: blossom-pinit-photo-manager
 * Domain Path: /languages
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Blossom_Pinit_Photo_Manager {

	private static $instance = null;

	public static function get_instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	public function __construct() {
		add_action( 'admin_menu', array( $this, 'add_menu_page' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_scripts' ) );
		add_action( 'wp_ajax_blossom_pinit_upload_photo', array( $this, 'handle_photo_upload' ) );
		add_action( 'wp_ajax_blossom_pinit_remove_photo', array( $this, 'handle_photo_removal' ) );
		add_action( 'wp_ajax_blossom_pinit_get_photos', array( $this, 'handle_get_photos' ) );
		add_action( 'wp_ajax_blossom_pinit_save_photo', array( $this, 'handle_save_photo' ) );
	}

	public function add_menu_page() {
		add_menu_page(
			__( 'Blossom Pinit Photos', 'blossom-pinit-photo-manager' ),
			__( 'Pinit Photos', 'blossom-pinit-photo-manager' ),
			'manage_options',
			'blossom-pinit-photos',
			array( $this, 'render_page' ),
			'dashicons-camera',
			58
		);
	}

	public function enqueue_scripts( $hook ) {
		if ( 'toplevel_page_blossom-pinit-photos' !== $hook ) {
			return;
		}

		wp_enqueue_media();
		wp_enqueue_script(
			'blossom-pinit-photo-manager',
			plugin_dir_url( __FILE__ ) . 'js/photo-manager.js',
			array( 'jquery', 'wp-util' ),
			'1.0.0',
			true
		);

		wp_enqueue_style(
			'blossom-pinit-photo-manager',
			plugin_dir_url( __FILE__ ) . 'css/photo-manager.css',
			array(),
			'1.0.0'
		);

		wp_localize_script(
			'blossom-pinit-photo-manager',
			'blossomPinitPhotos',
			array(
				'ajaxUrl' => admin_url( 'admin-ajax.php' ),
				'nonce'   => wp_create_nonce( 'blossom_pinit_photo_nonce' ),
				'photos'  => $this->get_all_photos(),
			)
		);
	}

	public function render_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( __( 'You do not have permission to access this page.', 'blossom-pinit-photo-manager' ) );
		}

		$photos = $this->get_all_photos();
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'Blossom Pinit Photo Manager', 'blossom-pinit-photo-manager' ); ?></h1>
			
			<div class="blossom-pinit-container">
				<div class="photo-grid-section">
					<h2><?php esc_html_e( 'Photo Slots', 'blossom-pinit-photo-manager' ); ?></h2>
					<div class="photo-grid" id="photoGrid">
						<?php $this->render_photo_slots( $photos ); ?>
					</div>
				</div>
			</div>
		</div>
		<?php
	}

	private function render_photo_slots( $photos ) {
		$slots = array(
			'hero_image'                => __( 'Hero Image (Duo Offer)', 'blossom-pinit-photo-manager' ),
			'lipblush_image'            => __( 'Lipblush Image (Duo Offer)', 'blossom-pinit-photo-manager' ),
			'lashlift_image'            => __( 'Lashlift Image (Duo Offer)', 'blossom-pinit-photo-manager' ),
			'lipblush_before_url'       => __( 'Lipblush Before', 'blossom-pinit-photo-manager' ),
			'lipblush_after_url'        => __( 'Lipblush After', 'blossom-pinit-photo-manager' ),
			'work_row1_left_url'        => __( 'Work Row 1 Left', 'blossom-pinit-photo-manager' ),
			'work_row1_right_url'       => __( 'Work Row 1 Right', 'blossom-pinit-photo-manager' ),
			'work_row2_wide_url'        => __( 'Work Row 2 Wide', 'blossom-pinit-photo-manager' ),
			'work_row3_left_url'        => __( 'Work Row 3 Left', 'blossom-pinit-photo-manager' ),
			'work_row3_right_url'       => __( 'Work Row 3 Right', 'blossom-pinit-photo-manager' ),
			'work_row4_left_url'        => __( 'Work Row 4 Left', 'blossom-pinit-photo-manager' ),
			'work_row4_right_url'       => __( 'Work Row 4 Right', 'blossom-pinit-photo-manager' ),
			'work_row5_square_url'      => __( 'Work Row 5 Square', 'blossom-pinit-photo-manager' ),
			'work_row6_portrait_url'    => __( 'Work Row 6 Portrait', 'blossom-pinit-photo-manager' ),
			'lashlift_before_1_url'     => __( 'Lashlift Before 1', 'blossom-pinit-photo-manager' ),
			'lashlift_after_1_url'      => __( 'Lashlift After 1', 'blossom-pinit-photo-manager' ),
			'lashlift_before_2_url'     => __( 'Lashlift Before 2', 'blossom-pinit-photo-manager' ),
			'lashlift_after_2_url'      => __( 'Lashlift After 2', 'blossom-pinit-photo-manager' ),
			'about_image_url'           => __( 'About Image', 'blossom-pinit-photo-manager' ),
			'about_secondary_image_url' => __( 'About Secondary Image', 'blossom-pinit-photo-manager' ),
			'studio_image_url'          => __( 'Studio Image', 'blossom-pinit-photo-manager' ),
			'studio_secondary_image_url' => __( 'Studio Secondary Image', 'blossom-pinit-photo-manager' ),
			'studio_third_image_url'    => __( 'Studio Third Image', 'blossom-pinit-photo-manager' ),
		);

		foreach ( $slots as $key => $label ) {
			$photo_url = isset( $photos[ $key ] ) ? $photos[ $key ] : '';
			?>
			<div class="photo-slot" data-slot="<?php echo esc_attr( $key ); ?>">
				<div class="photo-slot-label">
					<h3><?php echo esc_html( $label ); ?></h3>
				</div>
				<div class="photo-slot-preview">
					<?php if ( $photo_url ) : ?>
						<img src="<?php echo esc_url( $photo_url ); ?>" alt="<?php echo esc_attr( $label ); ?>" class="slot-image">
						<div class="photo-slot-actions">
							<button class="button button-small btn-change-photo"><?php esc_html_e( 'Change', 'blossom-pinit-photo-manager' ); ?></button>
							<button class="button button-small button-secondary btn-remove-photo"><?php esc_html_e( 'Remove', 'blossom-pinit-photo-manager' ); ?></button>
						</div>
					<?php else : ?>
						<div class="photo-slot-empty">
							<p><?php esc_html_e( 'No image selected', 'blossom-pinit-photo-manager' ); ?></p>
							<button class="button btn-upload-photo"><?php esc_html_e( 'Upload Photo', 'blossom-pinit-photo-manager' ); ?></button>
						</div>
					<?php endif; ?>
				</div>
			</div>
			<?php
		}
	}

	public function get_all_photos() {
		return get_option( 'blossom_pinit_photos', array() );
	}

	public function handle_photo_upload() {
		check_ajax_referer( 'blossom_pinit_photo_nonce', 'nonce' );

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Permission denied', 'blossom-pinit-photo-manager' ) ) );
		}

		if ( ! isset( $_FILES['photo'] ) ) {
			wp_send_json_error( array( 'message' => __( 'No file uploaded', 'blossom-pinit-photo-manager' ) ) );
		}

		$attachment_id = media_handle_upload( 'photo', 0 );

		if ( is_wp_error( $attachment_id ) ) {
			wp_send_json_error( array( 'message' => $attachment_id->get_error_message() ) );
		}

		$photo_url = wp_get_attachment_url( $attachment_id );

		wp_send_json_success( array(
			'attachment_id' => $attachment_id,
			'url'           => $photo_url,
		) );
	}

	public function handle_save_photo() {
		check_ajax_referer( 'blossom_pinit_photo_nonce', 'nonce' );

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Permission denied', 'blossom-pinit-photo-manager' ) ) );
		}

		if ( ! isset( $_POST['slot'] ) || ! isset( $_POST['url'] ) ) {
			wp_send_json_error( array( 'message' => __( 'Missing required parameters', 'blossom-pinit-photo-manager' ) ) );
		}

		$slot = sanitize_key( $_POST['slot'] );
		$url  = esc_url_raw( $_POST['url'] );

		$photos = $this->get_all_photos();
		$photos[ $slot ] = $url;

		update_option( 'blossom_pinit_photos', $photos );

		wp_send_json_success( array(
			'message' => __( 'Photo saved successfully', 'blossom-pinit-photo-manager' ),
			'photos'  => $photos,
		) );
	}

	public function handle_photo_removal() {
		check_ajax_referer( 'blossom_pinit_photo_nonce', 'nonce' );

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Permission denied', 'blossom-pinit-photo-manager' ) ) );
		}

		if ( ! isset( $_POST['slot'] ) ) {
			wp_send_json_error( array( 'message' => __( 'Missing slot parameter', 'blossom-pinit-photo-manager' ) ) );
		}

		$slot   = sanitize_key( $_POST['slot'] );
		$photos = $this->get_all_photos();

		unset( $photos[ $slot ] );

		update_option( 'blossom_pinit_photos', $photos );

		wp_send_json_success( array(
			'message' => __( 'Photo removed successfully', 'blossom-pinit-photo-manager' ),
			'photos'  => $photos,
		) );
	}

	public function handle_get_photos() {
		check_ajax_referer( 'blossom_pinit_photo_nonce', 'nonce' );

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Permission denied', 'blossom-pinit-photo-manager' ) ) );
		}

		wp_send_json_success( array(
			'photos' => $this->get_all_photos(),
		) );
	}
}

Blossom_Pinit_Photo_Manager::get_instance();

function blossom_pinit_get_photos() {
	$instance = Blossom_Pinit_Photo_Manager::get_instance();
	return $instance->get_all_photos();
}
