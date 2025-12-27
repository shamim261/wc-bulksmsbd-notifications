<?php
/**
 * Phone Number Formatter
 *
 * @package WC_BulkSMSBD_Notifications
 */

namespace WC_BulkSMSBD;

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Phone Formatter class
 */
class Phone_Formatter {

	/**
	 * Format phone number to Bangladesh format (880XXXXXXXXXX)
	 *
	 * @param string $phone_number Phone number in any format.
	 * @return string|WP_Error Formatted phone number or WP_Error on failure.
	 */
	public static function format( $phone_number ) {
		// Clean the phone number
		$clean = self::clean( $phone_number );

		if ( empty( $clean ) ) {
			return new \WP_Error( 'empty_phone', __( 'Phone number is empty', 'wc-bulksmsbd-notifications' ) );
		}

		// Handle different formats
		$length = strlen( $clean );

		// Case 1: 01XXXXXXXXX (11 digits starting with 01)
		if ( 11 === $length && '01' === substr( $clean, 0, 2 ) ) {
			return '88' . $clean;
		}

		// Case 2: 8801XXXXXXXXX (13 digits starting with 8801)
		if ( 13 === $length && '8801' === substr( $clean, 0, 4 ) ) {
			return $clean;
		}

		// Case 3: 880XXXXXXXXX (12 digits starting with 880)
		if ( 12 === $length && '880' === substr( $clean, 0, 3 ) ) {
			return '8' . $clean; // Add missing '8' to make it 13 digits
		}

		// Case 4: 1XXXXXXXXX (10 digits starting with 1) - missing leading 0
		if ( 10 === $length && '1' === substr( $clean, 0, 1 ) ) {
			return '880' . $clean;
		}

		// Case 5: 8809XXXXXXXXX (13 digits starting with 8809 - landline)
		if ( 13 === $length && '8809' === substr( $clean, 0, 4 ) ) {
			return $clean;
		}

		// Validate the result
		if ( self::validate( $clean ) ) {
			return $clean;
		}

		return new \WP_Error(
			'invalid_phone',
			sprintf(
				/* translators: %s: Phone number */
				__( 'Invalid Bangladesh phone number format: %s', 'wc-bulksmsbd-notifications' ),
				$phone_number
			)
		);
	}

	/**
	 * Validate Bangladesh phone number
	 *
	 * @param string $phone_number Phone number to validate.
	 * @return bool True if valid, false otherwise.
	 */
	public static function validate( $phone_number ) {
		$clean = self::clean( $phone_number );

		// Must be 13 digits
		if ( 13 !== strlen( $clean ) ) {
			return false;
		}

		// Must start with 880
		if ( '880' !== substr( $clean, 0, 3 ) ) {
			return false;
		}

		// Mobile numbers: 8801[3-9]XXXXXXXX
		// Landline numbers: 8809XXXXXXXXX
		$fourth_digit = substr( $clean, 3, 1 );

		if ( '1' === $fourth_digit ) {
			// Mobile number - 5th digit should be 3-9
			$fifth_digit = substr( $clean, 4, 1 );
			return in_array( $fifth_digit, array( '3', '4', '5', '6', '7', '8', '9' ), true );
		}

		if ( '9' === $fourth_digit ) {
			// Landline number
			return true;
		}

		return false;
	}

	/**
	 * Clean phone number (remove non-numeric characters)
	 *
	 * @param string $phone_number Phone number to clean.
	 * @return string Cleaned phone number (numeric only).
	 */
	private static function clean( $phone_number ) {
		// Remove all non-numeric characters
		$cleaned = preg_replace( '/[^0-9]/', '', $phone_number );

		return $cleaned;
	}

	/**
	 * Format phone number for display (with formatting)
	 *
	 * @param string $phone_number Phone number.
	 * @return string Formatted phone number for display.
	 */
	public static function format_for_display( $phone_number ) {
		$formatted = self::format( $phone_number );

		if ( is_wp_error( $formatted ) ) {
			return $phone_number;
		}

		// Format: +880 1XXX-XXXXXX
		if ( 13 === strlen( $formatted ) && '8801' === substr( $formatted, 0, 4 ) ) {
			return '+880 ' . substr( $formatted, 3, 4 ) . '-' . substr( $formatted, 7 );
		}

		return $formatted;
	}
}
