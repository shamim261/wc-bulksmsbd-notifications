<?php
/**
 * Logs Page
 *
 * @package WC_BulkSMSBD_Notifications
 */

namespace WC_BulkSMSBD\Admin;

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Logs Page class
 */
class Logs_Page {

	/**
	 * SMS Logger instance
	 *
	 * @var \WC_BulkSMSBD\SMS_Logger
	 */
	private $logger;

	/**
	 * Constructor
	 */
	public function __construct() {
		$this->logger = new \WC_BulkSMSBD\SMS_Logger();

		// Handle log deletion
		add_action( 'admin_init', array( $this, 'handle_log_deletion' ) );

		// Handle export
		add_action( 'admin_init', array( $this, 'handle_export' ) );
	}

	/**
	 * Render logs page
	 */
	public function render() {
		// Get filter parameters
		$status    = isset( $_GET['filter_status'] ) ? sanitize_text_field( wp_unslash( $_GET['filter_status'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$search    = isset( $_GET['s'] ) ? sanitize_text_field( wp_unslash( $_GET['s'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$paged     = isset( $_GET['paged'] ) ? absint( $_GET['paged'] ) : 1; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$per_page  = 50;
		$offset    = ( $paged - 1 ) * $per_page;

		// Build query args
		$args = array(
			'limit'  => $per_page,
			'offset' => $offset,
		);

		if ( ! empty( $status ) ) {
			$args['status'] = $status;
		}

		if ( ! empty( $search ) ) {
			$args['search'] = $search;
		}

		// Get logs
		$logs        = $this->logger->get_logs( $args );
		$total_logs  = $this->logger->get_total_count( $args );
		$total_pages = ceil( $total_logs / $per_page );

		require_once WC_BULKSMSBD_PLUGIN_DIR . 'includes/admin/views/logs.php';
	}

	/**
	 * Handle log deletion
	 */
	public function handle_log_deletion() {
		if ( ! isset( $_GET['action'] ) || 'delete' !== $_GET['action'] ) {
			return;
		}

		if ( ! isset( $_GET['log_id'] ) || ! isset( $_GET['_wpnonce'] ) ) {
			return;
		}

		if ( ! wp_verify_nonce( sanitize_key( $_GET['_wpnonce'] ), 'delete_log_' . absint( $_GET['log_id'] ) ) ) {
			return;
		}

		if ( ! current_user_can( 'manage_woocommerce' ) ) {
			return;
		}

		$log_id = absint( $_GET['log_id'] );
		$this->logger->delete( $log_id );

		wp_safe_redirect( remove_query_arg( array( 'action', 'log_id', '_wpnonce' ) ) );
		exit;
	}

	/**
	 * Handle export
	 */
	public function handle_export() {
		if ( ! isset( $_GET['action'] ) || 'export' !== $_GET['action'] ) {
			return;
		}

		if ( ! isset( $_GET['_wpnonce'] ) ) {
			return;
		}

		if ( ! wp_verify_nonce( sanitize_key( $_GET['_wpnonce'] ), 'export_logs' ) ) {
			return;
		}

		if ( ! current_user_can( 'manage_woocommerce' ) ) {
			return;
		}

		// Get all logs (no pagination)
		$logs = $this->logger->get_logs( array( 'limit' => 99999 ) );

		// Set headers for CSV download
		header( 'Content-Type: text/csv; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename=sms-logs-' . gmdate( 'Y-m-d-H-i-s' ) . '.csv' );
		header( 'Pragma: no-cache' );
		header( 'Expires: 0' );

		// Create output stream
		$output = fopen( 'php://output', 'w' );

		// Add CSV headers
		fputcsv(
			$output,
			array(
				'ID',
				'Order ID',
				'Phone Number',
				'Message',
				'Status',
				'Response Code',
				'Response Message',
				'Trigger Event',
				'Sent At',
			)
		);

		// Add data rows
		foreach ( $logs as $log ) {
			fputcsv(
				$output,
				array(
					$log->id,
					$log->order_id,
					$log->phone_number,
					$log->message,
					$log->status,
					$log->response_code,
					$log->response_message,
					$log->trigger_event,
					$log->sent_at,
				)
			);
		}

		fclose( $output ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fclose
		exit;
	}
}
