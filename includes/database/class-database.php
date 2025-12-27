<?php
/**
 * Database Schema Manager
 *
 * @package WC_BulkSMSBD_Notifications
 */

namespace WC_BulkSMSBD\Database;

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Database class
 */
class Database {

	/**
	 * Table name (without prefix)
	 */
	const TABLE_NAME = 'wc_bulksmsbd_logs';

	/**
	 * Get table name with prefix
	 *
	 * @return string
	 */
	public static function get_table_name() {
		global $wpdb;
		return $wpdb->prefix . self::TABLE_NAME;
	}

	/**
	 * Create database tables
	 */
	public static function create_tables() {
		global $wpdb;

		$table_name      = self::get_table_name();
		$charset_collate = $wpdb->get_charset_collate();

		$sql = "CREATE TABLE {$table_name} (
			id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
			order_id BIGINT(20) UNSIGNED NOT NULL,
			phone_number VARCHAR(20) NOT NULL,
			message TEXT NOT NULL,
			status VARCHAR(20) NOT NULL,
			response_code VARCHAR(10) DEFAULT NULL,
			response_message TEXT DEFAULT NULL,
			trigger_event VARCHAR(50) NOT NULL,
			sent_at DATETIME NOT NULL,
			created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
			PRIMARY KEY (id),
			KEY order_id (order_id),
			KEY phone_number (phone_number),
			KEY status (status),
			KEY sent_at (sent_at)
		) {$charset_collate};";

		require_once ABSPATH . 'wp-admin/includes/upgrade.php';
		dbDelta( $sql );

		// Update version
		update_option( 'wc_bulksmsbd_db_version', WC_BULKSMSBD_VERSION );
	}

	/**
	 * Drop tables (used during uninstall)
	 */
	public static function drop_tables() {
		global $wpdb;
		$table_name = self::get_table_name();
		$wpdb->query( "DROP TABLE IF EXISTS {$table_name}" ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	}
}
