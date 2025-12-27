<?php
/**
 * BulkSMSBD API Client
 *
 * @package WC_BulkSMSBD_Notifications
 */

namespace WC_BulkSMSBD;

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * API Client class
 */
class API_Client {

	/**
	 * API URL for sending SMS
	 */
	const SMS_API_URL = 'http://bulksmsbd.net/api/smsapi';

	/**
	 * API URL for checking balance
	 */
	const BALANCE_API_URL = 'http://bulksmsbd.net/api/getBalanceApi';

	/**
	 * Error code messages
	 *
	 * @var array
	 */
	private $error_codes = array(
		'202'  => 'SMS sent successfully',
		'1001' => 'Invalid number',
		'1002' => 'Sender ID not correct/disabled',
		'1003' => 'Required fields missing',
		'1005' => 'Internal error',
		'1006' => 'Balance validity not available',
		'1007' => 'Balance insufficient',
		'1011' => 'User ID not found',
		'1012' => 'Masking SMS must be in Bengali',
		'1013' => 'Sender ID not found for gateway by API key',
		'1014' => 'Sender type name not found using this sender by API key',
		'1015' => 'Sender ID not found for any valid gateway by API key',
		'1016' => 'Sender type name active price info not found',
		'1017' => 'Sender type name price info not found',
		'1018' => 'Account owner is disabled',
		'1019' => 'Sender type price is disabled',
		'1020' => 'Parent account not found',
		'1021' => 'Parent active price not found',
		'1031' => 'Account not verified. Contact administrator',
		'1032' => 'IP not whitelisted',
	);

	/**
	 * Send SMS
	 *
	 * @param string $phone_number Phone number in 880XXXXXXXXXX format.
	 * @param string $message      SMS message text.
	 * @return array Result array with 'success', 'code', and 'message' keys.
	 */
	public function send_sms( $phone_number, $message ) {
		// Get API credentials
		$credentials = $this->get_api_credentials();

		if ( ! $credentials['api_key'] || ! $credentials['sender_id'] ) {
			return array(
				'success' => false,
				'code'    => 'missing_credentials',
				'message' => __( 'API credentials not configured', 'wc-bulksmsbd-notifications' ),
			);
		}

		// Build request parameters
		$params = array(
			'api_key'  => $credentials['api_key'],
			'senderid' => $credentials['sender_id'],
			'number'   => $phone_number,
			'message'  => $message,
		);

		// Send request
		$response = $this->make_request( self::SMS_API_URL, $params, $credentials['request_method'] );

		return $response;
	}

	/**
	 * Get account balance
	 *
	 * @return array Result array with 'success' and 'balance' or 'message' keys.
	 */
	public function get_balance() {
		// Get API credentials
		$credentials = $this->get_api_credentials();

		if ( ! $credentials['api_key'] ) {
			return array(
				'success' => false,
				'message' => __( 'API key not configured', 'wc-bulksmsbd-notifications' ),
			);
		}

		// Build request URL
		$url = add_query_arg( 'api_key', $credentials['api_key'], self::BALANCE_API_URL );

		// Send request
		$response = wp_remote_get(
			$url,
			array(
				'timeout' => 15,
				'sslverify' => false,
			)
		);

		// Check for errors
		if ( is_wp_error( $response ) ) {
			return array(
				'success' => false,
				'message' => $response->get_error_message(),
			);
		}

		// Get response body
		$body = wp_remote_retrieve_body( $response );

		// Try to parse as JSON (new API format)
		$json_data = json_decode( $body, true );
		if ( json_last_error() === JSON_ERROR_NONE && isset( $json_data['balance'] ) ) {
			// Check if response code is 202 (success)
			if ( isset( $json_data['response_code'] ) && '202' === (string) $json_data['response_code'] ) {
				$balance = number_format( (float) $json_data['balance'], 2, '.', '' );
				return array(
					'success' => true,
					'balance' => $balance,
				);
			} else {
				return array(
					'success' => false,
					'message' => __( 'Failed to retrieve balance', 'wc-bulksmsbd-notifications' ),
				);
			}
		}

		// Fallback: Treat as plain number (old API format)
		$balance = number_format( (float) $body, 2, '.', '' );
		return array(
			'success' => true,
			'balance' => $balance,
		);
	}

	/**
	 * Make API request
	 *
	 * @param string $url           API URL.
	 * @param array  $params        Request parameters.
	 * @param string $method        Request method (GET or POST).
	 * @return array Result array.
	 */
	private function make_request( $url, $params, $method = 'POST' ) {
		if ( 'GET' === strtoupper( $method ) ) {
			// GET request
			$full_url = add_query_arg( $params, $url );
			$response = wp_remote_get(
				$full_url,
				array(
					'timeout'   => 30,
					'sslverify' => false,
				)
			);
		} else {
			// POST request
			$response = wp_remote_post(
				$url,
				array(
					'timeout'   => 30,
					'body'      => $params,
					'sslverify' => false,
				)
			);
		}

		// Check for network errors
		if ( is_wp_error( $response ) ) {
			return array(
				'success' => false,
				'code'    => 'network_error',
				'message' => $response->get_error_message(),
			);
		}

		// Get response body
		$body = wp_remote_retrieve_body( $response );

		// Try to parse as JSON (new API format)
		$json_data = json_decode( $body, true );
		if ( json_last_error() === JSON_ERROR_NONE && isset( $json_data['response_code'] ) ) {
			$code = (string) $json_data['response_code'];
			return $this->parse_response( $code );
		}

		// Fallback: Treat as plain response code (old API format)
		$code = trim( $body );
		return $this->parse_response( $code );
	}

	/**
	 * Parse API response code
	 *
	 * @param string $code Response code.
	 * @return array Result array.
	 */
	private function parse_response( $code ) {
		if ( '202' === $code ) {
			return array(
				'success' => true,
				'code'    => $code,
				'message' => $this->get_error_message( $code ),
			);
		}

		return array(
			'success' => false,
			'code'    => $code,
			'message' => $this->get_error_message( $code ),
		);
	}

	/**
	 * Get error message for response code
	 *
	 * @param string $code Response code.
	 * @return string Error message.
	 */
	private function get_error_message( $code ) {
		if ( isset( $this->error_codes[ $code ] ) ) {
			return $this->error_codes[ $code ];
		}

		return sprintf(
			/* translators: %s: Error code */
			__( 'Unknown error code: %s', 'wc-bulksmsbd-notifications' ),
			$code
		);
	}

	/**
	 * Get API credentials from settings
	 *
	 * @return array
	 */
	private function get_api_credentials() {
		$settings = Plugin::get_settings();

		return array(
			'api_key'        => ! empty( $settings['api_key'] ) ? $settings['api_key'] : '',
			'sender_id'      => ! empty( $settings['sender_id'] ) ? $settings['sender_id'] : '',
			'request_method' => ! empty( $settings['request_method'] ) ? $settings['request_method'] : 'POST',
		);
	}
}
