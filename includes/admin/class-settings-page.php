<?php
/**
 * Settings Page
 *
 * @package WC_BulkSMSBD_Notifications
 */

namespace WC_BulkSMSBD\Admin;

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Settings Page class
 */
class Settings_Page {

	/**
	 * API Client instance
	 *
	 * @var \WC_BulkSMSBD\API_Client
	 */
	private $api_client;

	/**
	 * Constructor
	 *
	 * @param \WC_BulkSMSBD\API_Client $api_client API Client instance.
	 */
	public function __construct( $api_client ) {
		$this->api_client = $api_client;

		// Handle form submission
		add_action( 'admin_init', array( $this, 'handle_form_submit' ) );
	}

	/**
	 * Render settings page
	 */
	public function render() {
		$settings         = \WC_BulkSMSBD\Plugin::get_settings();
		$enabled_statuses = \WC_BulkSMSBD\Plugin::get_enabled_statuses();
		$all_statuses     = wc_get_order_statuses();

		require_once WC_BULKSMSBD_PLUGIN_DIR . 'includes/admin/views/settings.php';
	}

	/**
	 * Handle form submission
	 */
	public function handle_form_submit() {
		if ( ! isset( $_POST['wc_bulksmsbd_settings_nonce'] ) ) {
			return;
		}

		if ( ! wp_verify_nonce( sanitize_key( $_POST['wc_bulksmsbd_settings_nonce'] ), 'wc_bulksmsbd_save_settings' ) ) {
			return;
		}

		if ( ! current_user_can( 'manage_woocommerce' ) ) {
			return;
		}

		// Save settings
		$settings = array(
			'enabled'        => isset( $_POST['enabled'] ) ? true : false,
			'api_key'        => isset( $_POST['api_key'] ) ? sanitize_text_field( wp_unslash( $_POST['api_key'] ) ) : '',
			'sender_id'      => isset( $_POST['sender_id'] ) ? sanitize_text_field( wp_unslash( $_POST['sender_id'] ) ) : '',
			'request_method' => isset( $_POST['request_method'] ) ? sanitize_text_field( wp_unslash( $_POST['request_method'] ) ) : 'POST',
		);

		update_option( 'wc_bulksmsbd_settings', $settings );

		// Save enabled statuses
		$enabled_statuses = isset( $_POST['enabled_statuses'] ) && is_array( $_POST['enabled_statuses'] )
			? array_map( 'sanitize_text_field', wp_unslash( $_POST['enabled_statuses'] ) )
			: array();

		update_option( 'wc_bulksmsbd_enabled_statuses', $enabled_statuses );

		// Show success message
		add_settings_error(
			'wc_bulksmsbd_settings',
			'settings_updated',
			__( 'Settings saved successfully.', 'wc-bulksmsbd-notifications' ),
			'success'
		);
	}
}
