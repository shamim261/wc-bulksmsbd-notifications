<?php
/**
 * Log Repository
 *
 * @package WC_BulkSMSBD_Notifications
 */

namespace WC_BulkSMSBD\Database;

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Log Repository class
 */
class Log_Repository {

	/**
	 * Insert log entry
	 *
	 * @param array $data Log data.
	 * @return int|false Log ID on success, false on failure.
	 */
	public function insert( $data ) {
		global $wpdb;

		$table_name = Database::get_table_name();

		$result = $wpdb->insert(
			$table_name,
			array(
				'order_id'         => ! empty( $data['order_id'] ) ? $data['order_id'] : 0,
				'phone_number'     => ! empty( $data['phone_number'] ) ? $data['phone_number'] : '',
				'message'          => ! empty( $data['message'] ) ? $data['message'] : '',
				'status'           => ! empty( $data['status'] ) ? $data['status'] : 'pending',
				'response_code'    => ! empty( $data['response_code'] ) ? $data['response_code'] : null,
				'response_message' => ! empty( $data['response_message'] ) ? $data['response_message'] : null,
				'trigger_event'    => ! empty( $data['trigger_event'] ) ? $data['trigger_event'] : '',
				'sent_at'          => ! empty( $data['sent_at'] ) ? $data['sent_at'] : current_time( 'mysql' ),
			),
			array(
				'%d', // order_id
				'%s', // phone_number
				'%s', // message
				'%s', // status
				'%s', // response_code
				'%s', // response_message
				'%s', // trigger_event
				'%s', // sent_at
			)
		);

		if ( $result ) {
			return $wpdb->insert_id;
		}

		return false;
	}

	/**
	 * Get logs with filters
	 *
	 * @param array $args Query arguments.
	 * @return array Log entries.
	 */
	public function get_logs( $args = array() ) {
		global $wpdb;

		$table_name = Database::get_table_name();

		// Default arguments
		$defaults = array(
			'order_id'   => null,
			'status'     => null,
			'date_from'  => null,
			'date_to'    => null,
			'search'     => null,
			'orderby'    => 'sent_at',
			'order'      => 'DESC',
			'limit'      => 50,
			'offset'     => 0,
		);

		$args = wp_parse_args( $args, $defaults );

		// Build query
		$where_clauses = array( '1=1' );
		$prepare_args  = array();

		if ( ! empty( $args['order_id'] ) ) {
			$where_clauses[] = 'order_id = %d';
			$prepare_args[]  = $args['order_id'];
		}

		if ( ! empty( $args['status'] ) ) {
			$where_clauses[] = 'status = %s';
			$prepare_args[]  = $args['status'];
		}

		if ( ! empty( $args['date_from'] ) ) {
			$where_clauses[] = 'sent_at >= %s';
			$prepare_args[]  = $args['date_from'];
		}

		if ( ! empty( $args['date_to'] ) ) {
			$where_clauses[] = 'sent_at <= %s';
			$prepare_args[]  = $args['date_to'];
		}

		if ( ! empty( $args['search'] ) ) {
			$where_clauses[] = '(phone_number LIKE %s OR message LIKE %s OR order_id = %d)';
			$prepare_args[]  = '%' . $wpdb->esc_like( $args['search'] ) . '%';
			$prepare_args[]  = '%' . $wpdb->esc_like( $args['search'] ) . '%';
			$prepare_args[]  = intval( $args['search'] );
		}

		$where = implode( ' AND ', $where_clauses );

		// Sanitize orderby and order
		$allowed_orderby = array( 'id', 'order_id', 'phone_number', 'status', 'sent_at', 'created_at' );
		$orderby         = in_array( $args['orderby'], $allowed_orderby, true ) ? $args['orderby'] : 'sent_at';
		$order           = 'ASC' === strtoupper( $args['order'] ) ? 'ASC' : 'DESC';

		$query = "SELECT * FROM {$table_name} WHERE {$where} ORDER BY {$orderby} {$order} LIMIT %d OFFSET %d";

		$prepare_args[] = $args['limit'];
		$prepare_args[] = $args['offset'];

		if ( ! empty( $prepare_args ) ) {
			$query = $wpdb->prepare( $query, $prepare_args ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
		}

		return $wpdb->get_results( $query ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
	}

	/**
	 * Get total log count with filters
	 *
	 * @param array $args Query arguments.
	 * @return int Total count.
	 */
	public function get_total_count( $args = array() ) {
		global $wpdb;

		$table_name = Database::get_table_name();

		// Build where clauses
		$where_clauses = array( '1=1' );
		$prepare_args  = array();

		if ( ! empty( $args['order_id'] ) ) {
			$where_clauses[] = 'order_id = %d';
			$prepare_args[]  = $args['order_id'];
		}

		if ( ! empty( $args['status'] ) ) {
			$where_clauses[] = 'status = %s';
			$prepare_args[]  = $args['status'];
		}

		if ( ! empty( $args['date_from'] ) ) {
			$where_clauses[] = 'sent_at >= %s';
			$prepare_args[]  = $args['date_from'];
		}

		if ( ! empty( $args['date_to'] ) ) {
			$where_clauses[] = 'sent_at <= %s';
			$prepare_args[]  = $args['date_to'];
		}

		if ( ! empty( $args['search'] ) ) {
			$where_clauses[] = '(phone_number LIKE %s OR message LIKE %s OR order_id = %d)';
			$prepare_args[]  = '%' . $wpdb->esc_like( $args['search'] ) . '%';
			$prepare_args[]  = '%' . $wpdb->esc_like( $args['search'] ) . '%';
			$prepare_args[]  = intval( $args['search'] );
		}

		$where = implode( ' AND ', $where_clauses );

		$query = "SELECT COUNT(*) FROM {$table_name} WHERE {$where}";

		if ( ! empty( $prepare_args ) ) {
			$query = $wpdb->prepare( $query, $prepare_args ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
		}

		return (int) $wpdb->get_var( $query ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
	}

	/**
	 * Get log by ID
	 *
	 * @param int $log_id Log ID.
	 * @return object|null Log object or null if not found.
	 */
	public function get_log( $log_id ) {
		global $wpdb;

		$table_name = Database::get_table_name();

		return $wpdb->get_row(
			$wpdb->prepare(
				"SELECT * FROM {$table_name} WHERE id = %d", // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
				$log_id
			)
		);
	}

	/**
	 * Delete log entry
	 *
	 * @param int $log_id Log ID.
	 * @return bool True on success, false on failure.
	 */
	public function delete( $log_id ) {
		global $wpdb;

		$table_name = Database::get_table_name();

		$result = $wpdb->delete(
			$table_name,
			array( 'id' => $log_id ),
			array( '%d' )
		);

		return false !== $result;
	}

	/**
	 * Delete old logs
	 *
	 * @param int $days Number of days to keep logs.
	 * @return int Number of deleted rows.
	 */
	public function delete_old_logs( $days = 90 ) {
		global $wpdb;

		$table_name = Database::get_table_name();

		$cutoff_date = gmdate( 'Y-m-d H:i:s', strtotime( "-{$days} days" ) );

		$result = $wpdb->query(
			$wpdb->prepare(
				"DELETE FROM {$table_name} WHERE sent_at < %s", // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
				$cutoff_date
			)
		);

		return (int) $result;
	}
}
