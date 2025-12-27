<?php
/**
 * WooCommerce Order Handler
 *
 * @package WC_BulkSMSBD_Notifications
 */

namespace WC_BulkSMSBD;

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Order Handler class
 */
class Order_Handler {

	/**
	 * API Client instance
	 *
	 * @var API_Client
	 */
	private $api_client;

	/**
	 * Message Parser instance
	 *
	 * @var Message_Parser
	 */
	private $message_parser;

	/**
	 * SMS Logger instance
	 *
	 * @var SMS_Logger
	 */
	private $logger;

	/**
	 * Constructor
	 *
	 * @param API_Client $api_client API Client instance.
	 */
	public function __construct( $api_client ) {
		$this->api_client     = $api_client;
		$this->message_parser = new Message_Parser();
		$this->logger         = new SMS_Logger();

		$this->init();
	}

	/**
	 * Initialize hooks
	 */
	private function init() {
		// Hook into WooCommerce order status changes
		add_action( 'woocommerce_order_status_changed', array( $this, 'on_order_status_changed' ), 10, 4 );
	}

	/**
	 * Handle order status change
	 *
	 * @param int      $order_id   Order ID.
	 * @param string   $old_status Old order status.
	 * @param string   $new_status New order status.
	 * @param \WC_Order $order      Order object.
	 */
	public function on_order_status_changed( $order_id, $old_status, $new_status, $order ) {
		// Check if plugin is enabled
		if ( ! Plugin::is_enabled() ) {
			return;
		}

		// Add 'wc-' prefix to status for consistency
		$status_key = 'wc-' . $new_status;

		// Check if this status should trigger SMS
		if ( ! $this->should_send_sms( $status_key ) ) {
			return;
		}

		// Get customer phone number
		$phone_number = $this->get_customer_phone( $order );

		if ( ! $phone_number ) {
			$this->logger->log(
				array(
					'order_id'         => $order_id,
					'phone_number'     => '',
					'message'          => '',
					'status'           => 'failed',
					'response_code'    => 'no_phone',
					'response_message' => __( 'Customer phone number not found', 'wc-bulksmsbd-notifications' ),
					'trigger_event'    => $status_key,
					'sent_at'          => current_time( 'mysql' ),
				)
			);
			return;
		}

		// Format phone number
		$formatted_phone = Phone_Formatter::format( $phone_number );

		if ( is_wp_error( $formatted_phone ) ) {
			$this->logger->log(
				array(
					'order_id'         => $order_id,
					'phone_number'     => $phone_number,
					'message'          => '',
					'status'           => 'failed',
					'response_code'    => 'invalid_phone',
					'response_message' => $formatted_phone->get_error_message(),
					'trigger_event'    => $status_key,
					'sent_at'          => current_time( 'mysql' ),
				)
			);
			return;
		}

		// Get message template
		$template = $this->get_message_template( $status_key );

		if ( ! $template ) {
			$this->logger->log(
				array(
					'order_id'         => $order_id,
					'phone_number'     => $formatted_phone,
					'message'          => '',
					'status'           => 'failed',
					'response_code'    => 'no_template',
					'response_message' => __( 'Message template not found for this status', 'wc-bulksmsbd-notifications' ),
					'trigger_event'    => $status_key,
					'sent_at'          => current_time( 'mysql' ),
				)
			);
			return;
		}

		// Parse message template
		$message = $this->message_parser->parse( $template, $order_id );

		// Send SMS
		$result = $this->api_client->send_sms( $formatted_phone, $message );

		// Log result
		$this->logger->log(
			array(
				'order_id'         => $order_id,
				'phone_number'     => $formatted_phone,
				'message'          => $message,
				'status'           => $result['success'] ? 'success' : 'failed',
				'response_code'    => $result['code'],
				'response_message' => $result['message'],
				'trigger_event'    => $status_key,
				'sent_at'          => current_time( 'mysql' ),
			)
		);
	}

	/**
	 * Check if SMS should be sent for this status
	 *
	 * @param string $status Order status with 'wc-' prefix.
	 * @return bool True if should send SMS, false otherwise.
	 */
	private function should_send_sms( $status ) {
		$enabled_statuses = Plugin::get_enabled_statuses();
		return in_array( $status, $enabled_statuses, true );
	}

	/**
	 * Get customer phone number from order
	 *
	 * @param \WC_Order $order Order object.
	 * @return string|null Phone number or null if not found.
	 */
	private function get_customer_phone( $order ) {
		$phone = $order->get_billing_phone();

		if ( empty( $phone ) ) {
			return null;
		}

		return $phone;
	}

	/**
	 * Get message template for status
	 *
	 * @param string $status Order status with 'wc-' prefix.
	 * @return string|null Template or null if not found.
	 */
	private function get_message_template( $status ) {
		$templates = Plugin::get_templates();

		if ( isset( $templates[ $status ] ) && ! empty( $templates[ $status ] ) ) {
			return $templates[ $status ];
		}

		return null;
	}
}
