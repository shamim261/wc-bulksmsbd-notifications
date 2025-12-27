<?php
/**
 * Uninstall Script
 *
 * @package WC_BulkSMSBD_Notifications
 */

// Exit if accessed directly or not uninstalling
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

// Delete plugin options
delete_option( 'wc_bulksmsbd_settings' );
delete_option( 'wc_bulksmsbd_templates' );
delete_option( 'wc_bulksmsbd_enabled_statuses' );
delete_option( 'wc_bulksmsbd_version' );
delete_option( 'wc_bulksmsbd_db_version' );

// Drop database tables
global $wpdb;
$table_name = $wpdb->prefix . 'wc_bulksmsbd_logs';
$wpdb->query( "DROP TABLE IF EXISTS {$table_name}" ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared

// Clear any cached data
wp_cache_flush();
