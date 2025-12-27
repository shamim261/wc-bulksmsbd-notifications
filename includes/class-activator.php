<?php
/**
 * Plugin Activator
 *
 * @package WC_BulkSMSBD_Notifications
 */

namespace WC_BulkSMSBD;

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Activator class
 */
class Activator {

	/**
	 * Activate the plugin
	 */
	public static function activate() {
		// Check if WooCommerce is active
		if ( ! class_exists( 'WooCommerce' ) ) {
			deactivate_plugins( WC_BULKSMSBD_PLUGIN_BASENAME );
			wp_die(
				esc_html__( 'This plugin requires WooCommerce to be installed and active.', 'wc-bulksmsbd-notifications' ),
				esc_html__( 'Plugin Activation Error', 'wc-bulksmsbd-notifications' ),
				array( 'back_link' => true )
			);
		}

		// Check PHP version
		if ( version_compare( PHP_VERSION, '7.4', '<' ) ) {
			deactivate_plugins( WC_BULKSMSBD_PLUGIN_BASENAME );
			wp_die(
				esc_html__( 'This plugin requires PHP 7.4 or higher.', 'wc-bulksmsbd-notifications' ),
				esc_html__( 'Plugin Activation Error', 'wc-bulksmsbd-notifications' ),
				array( 'back_link' => true )
			);
		}

		// Create database tables
		require_once WC_BULKSMSBD_PLUGIN_DIR . 'includes/database/class-database.php';
		Database\Database::create_tables();

		// Set default options if not exist
		if ( ! get_option( 'wc_bulksmsbd_settings' ) ) {
			add_option(
				'wc_bulksmsbd_settings',
				array(
					'enabled'        => false,
					'api_key'        => '',
					'sender_id'      => '',
					'request_method' => 'POST',
				)
			);
		}

		if ( ! get_option( 'wc_bulksmsbd_templates' ) ) {
			add_option( 'wc_bulksmsbd_templates', self::get_default_templates() );
		}

		if ( ! get_option( 'wc_bulksmsbd_enabled_statuses' ) ) {
			add_option( 'wc_bulksmsbd_enabled_statuses', array( 'wc-processing', 'wc-completed' ) );
		}

		if ( ! get_option( 'wc_bulksmsbd_version' ) ) {
			add_option( 'wc_bulksmsbd_version', WC_BULKSMSBD_VERSION );
		}

		// Flush rewrite rules
		flush_rewrite_rules();
	}

	/**
	 * Get default message templates
	 *
	 * @return array
	 */
	private static function get_default_templates() {
		return array(
			'wc-pending'    => __( 'Dear {customer_name}, your order #{order_number} has been received. Total: {order_total}. Thank you!', 'wc-bulksmsbd-notifications' ),
			'wc-processing' => __( 'Dear {customer_name}, your order #{order_number} is being processed. Total: {order_total}. Thank you for shopping with us!', 'wc-bulksmsbd-notifications' ),
			'wc-on-hold'    => __( 'Order #{order_number} is on hold pending payment confirmation. Total: {order_total}.', 'wc-bulksmsbd-notifications' ),
			'wc-completed'  => __( 'Your order #{order_number} has been completed and is ready! Thank you for choosing {site_name}.', 'wc-bulksmsbd-notifications' ),
			'wc-cancelled'  => __( 'Order #{order_number} has been cancelled. If you have questions, please contact us.', 'wc-bulksmsbd-notifications' ),
			'wc-refunded'   => __( 'Order #{order_number} has been refunded. The amount will be credited to your account shortly.', 'wc-bulksmsbd-notifications' ),
			'wc-failed'     => __( 'Order #{order_number} payment failed. Please try again or contact us for assistance.', 'wc-bulksmsbd-notifications' ),
		);
	}
}
