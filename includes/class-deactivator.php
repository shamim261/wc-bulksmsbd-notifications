<?php
/**
 * Plugin Deactivator
 *
 * @package WC_BulkSMSBD_Notifications
 */

namespace WC_BulkSMSBD;

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Deactivator class
 */
class Deactivator {

	/**
	 * Deactivate the plugin
	 */
	public static function deactivate() {
		// Clear scheduled events if any
		wp_clear_scheduled_hook( 'wc_bulksmsbd_cleanup_logs' );

		// Flush rewrite rules
		flush_rewrite_rules();

		// Note: Don't delete data on deactivation, only on uninstall
	}
}
