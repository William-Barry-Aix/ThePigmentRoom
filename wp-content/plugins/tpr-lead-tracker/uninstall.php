<?php
/**
 * Runs when the plugin is deleted. Data is kept unless "Delete data on uninstall" is enabled.
 */
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

$tprlt_settings = get_option( 'tprlt_settings', [] );

if ( is_array( $tprlt_settings ) && ! empty( $tprlt_settings['delete_on_uninstall'] ) ) {
	global $wpdb;

	$wpdb->query( "DROP TABLE IF EXISTS {$wpdb->prefix}tprlt_leads" ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared

	delete_option( 'tprlt_settings' );
	delete_option( 'tprlt_db_version' );

	$wpdb->query(
		$wpdb->prepare(
			"DELETE FROM {$wpdb->options} WHERE option_name LIKE %s OR option_name LIKE %s",
			$wpdb->esc_like( '_transient_tprlt_rl_' ) . '%',
			$wpdb->esc_like( '_transient_timeout_tprlt_rl_' ) . '%'
		)
	);
}
