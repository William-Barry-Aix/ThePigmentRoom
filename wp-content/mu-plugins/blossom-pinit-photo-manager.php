<?php
/**
 * Plugin Name: Blossom Pinit Photo Manager (MU Loader)
 * Description: Loads the Blossom Pinit Photo Manager as a must-use plugin.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$blossom_pinit_mu_plugin = __DIR__ . '/blossom-pinit-photo-manager/blossom-pinit-photo-manager.php';

if ( file_exists( $blossom_pinit_mu_plugin ) ) {
	require_once $blossom_pinit_mu_plugin;
}
