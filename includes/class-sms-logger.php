<?php
/**
 * SMS Logger
 *
 * @package WC_BulkSMSBD_Notifications
 */

namespace WC_BulkSMSBD;

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * SMS Logger class
 */
class SMS_Logger {

	/**
	 * Log Repository instance
	 *
	 * @var Database\Log_Repository
	 */
	private $repository;

	/**
	 * Constructor
	 */
	public function __construct() {
		$this->repository = new Database\Log_Repository();
	}

	/**
	 * Log SMS attempt
	 *
	 * @param array $data Log data.
	 * @return int|false Log ID on success, false on failure.
	 */
	public function log( $data ) {
		return $this->repository->insert( $data );
	}

	/**
	 * Get logs with filters
	 *
	 * @param array $args Query arguments.
	 * @return array Log entries.
	 */
	public function get_logs( $args = array() ) {
		return $this->repository->get_logs( $args );
	}

	/**
	 * Get total log count with filters
	 *
	 * @param array $args Query arguments.
	 * @return int Total count.
	 */
	public function get_total_count( $args = array() ) {
		return $this->repository->get_total_count( $args );
	}

	/**
	 * Delete log entry
	 *
	 * @param int $log_id Log ID.
	 * @return bool True on success, false on failure.
	 */
	public function delete( $log_id ) {
		return $this->repository->delete( $log_id );
	}

	/**
	 * Delete old logs
	 *
	 * @param int $days Number of days to keep logs.
	 * @return int Number of deleted rows.
	 */
	public function delete_old_logs( $days = 90 ) {
		return $this->repository->delete_old_logs( $days );
	}

	/**
	 * Get log by ID
	 *
	 * @param int $log_id Log ID.
	 * @return object|null Log object or null if not found.
	 */
	public function get_log( $log_id ) {
		return $this->repository->get_log( $log_id );
	}
}
