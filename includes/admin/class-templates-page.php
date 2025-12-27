<?php
/**
 * Templates Page
 *
 * @package WC_BulkSMSBD_Notifications
 */

namespace WC_BulkSMSBD\Admin;

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Templates Page class
 */
class Templates_Page {

	/**
	 * Message Parser instance
	 *
	 * @var \WC_BulkSMSBD\Message_Parser
	 */
	private $message_parser;

	/**
	 * Constructor
	 */
	public function __construct() {
		$this->message_parser = new \WC_BulkSMSBD\Message_Parser();

		// Handle form submission
		add_action( 'admin_init', array( $this, 'handle_form_submit' ) );
	}

	/**
	 * Render templates page
	 */
	public function render() {
		$templates        = \WC_BulkSMSBD\Plugin::get_templates();
		$all_statuses     = wc_get_order_statuses();
		$placeholders     = $this->message_parser->get_placeholder_list();

		require_once WC_BULKSMSBD_PLUGIN_DIR . 'includes/admin/views/templates.php';
	}

	/**
	 * Handle form submission
	 */
	public function handle_form_submit() {
		if ( ! isset( $_POST['wc_bulksmsbd_templates_nonce'] ) ) {
			return;
		}

		if ( ! wp_verify_nonce( sanitize_key( $_POST['wc_bulksmsbd_templates_nonce'] ), 'wc_bulksmsbd_save_templates' ) ) {
			return;
		}

		if ( ! current_user_can( 'manage_woocommerce' ) ) {
			return;
		}

		// Save templates
		$templates = array();

		if ( isset( $_POST['templates'] ) && is_array( $_POST['templates'] ) ) {
			foreach ( $_POST['templates'] as $status => $template ) {
				$status_key              = sanitize_key( $status );
				$templates[ $status_key ] = sanitize_textarea_field( wp_unslash( $template ) );
			}
		}

		update_option( 'wc_bulksmsbd_templates', $templates );

		// Show success message
		add_settings_error(
			'wc_bulksmsbd_templates',
			'templates_updated',
			__( 'Templates saved successfully.', 'wc-bulksmsbd-notifications' ),
			'success'
		);
	}
}
