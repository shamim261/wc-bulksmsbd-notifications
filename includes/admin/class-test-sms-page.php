<?php
/**
 * Test SMS Page
 *
 * @package WC_BulkSMSBD_Notifications
 */

namespace WC_BulkSMSBD\Admin;

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Test SMS Page class
 */
class Test_SMS_Page {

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
	}

	/**
	 * Render test SMS page
	 */
	public function render() {
		// Get balance
		$balance_result = $this->api_client->get_balance();
		$balance        = $balance_result['success'] ? $balance_result['balance'] : __( 'Unable to fetch balance', 'wc-bulksmsbd-notifications' );

		// Get recent test logs
		$logger = new \WC_BulkSMSBD\SMS_Logger();
		$recent_logs = $logger->get_logs(
			array(
				'limit'  => 5,
				'offset' => 0,
			)
		);

		require_once WC_BULKSMSBD_PLUGIN_DIR . 'includes/admin/views/test-sms.php';
	}
}
