<?php
/**
 * Plugin Name: TPR Lead Tracker
 * Description: Captures Amelia Step-by-step booking leads before payment, with consent-gated attribution and Meta Pixel Lead events, an admin screen, CSV export and privacy tools.
 * Version: 1.0.0
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * Text Domain: tpr-lead-tracker
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'TPRLT_VERSION', '1.0.0' );
define( 'TPRLT_DB_VERSION', '1' );
define( 'TPRLT_DIR', plugin_dir_path( __FILE__ ) );
define( 'TPRLT_URL', plugin_dir_url( __FILE__ ) );

require_once TPRLT_DIR . 'includes/class-tprlt-settings.php';
require_once TPRLT_DIR . 'includes/class-tprlt-meta.php';
require_once TPRLT_DIR . 'includes/class-tprlt-database.php';
require_once TPRLT_DIR . 'includes/class-tprlt-amelia-adapter.php';
require_once TPRLT_DIR . 'includes/class-tprlt-rest-controller.php';
require_once TPRLT_DIR . 'includes/class-tprlt-privacy.php';
require_once TPRLT_DIR . 'includes/class-tprlt-admin.php';
require_once TPRLT_DIR . 'includes/class-tprlt-plugin.php';

register_activation_hook( __FILE__, [ 'TPRLT_Plugin', 'activate' ] );
register_deactivation_hook( __FILE__, [ 'TPRLT_Plugin', 'deactivate' ] );
add_action( 'plugins_loaded', [ 'TPRLT_Plugin', 'init' ] );
