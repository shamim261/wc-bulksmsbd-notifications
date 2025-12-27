<?php
/**
 * Message Template Parser
 *
 * @package WC_BulkSMSBD_Notifications
 */

namespace WC_BulkSMSBD;

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Message Parser class
 */
class Message_Parser {

	/**
	 * Parse message template with placeholders
	 *
	 * @param string $template Template with placeholders.
	 * @param int    $order_id WooCommerce order ID.
	 * @return string Parsed message.
	 */
	public function parse( $template, $order_id ) {
		$order = wc_get_order( $order_id );

		if ( ! $order ) {
			return $template;
		}

		$placeholders = $this->get_placeholders( $order );

		// Replace placeholders
		foreach ( $placeholders as $key => $value ) {
			$template = str_replace( '{' . $key . '}', $value, $template );
		}

		return $template;
	}

	/**
	 * Get all available placeholders and their values
	 *
	 * @param \WC_Order $order WooCommerce order object.
	 * @return array Placeholders array.
	 */
	private function get_placeholders( $order ) {
		$placeholders = array(
			'order_id'            => $order->get_id(),
			'order_number'        => $order->get_order_number(),
			'order_status'        => wc_get_order_status_name( $order->get_status() ),
			'customer_name'       => $order->get_billing_first_name() . ' ' . $order->get_billing_last_name(),
			'customer_first_name' => $order->get_billing_first_name(),
			'customer_last_name'  => $order->get_billing_last_name(),
			'customer_email'      => $order->get_billing_email(),
			'customer_phone'      => $order->get_billing_phone(),
			'order_total'         => wp_strip_all_tags( html_entity_decode( $order->get_formatted_order_total(), ENT_QUOTES, 'UTF-8' ) ),
			'order_subtotal'      => wp_strip_all_tags( html_entity_decode( wc_price( $order->get_subtotal() ), ENT_QUOTES, 'UTF-8' ) ),
			'order_tax'           => wp_strip_all_tags( html_entity_decode( wc_price( $order->get_total_tax() ), ENT_QUOTES, 'UTF-8' ) ),
			'order_shipping'      => wp_strip_all_tags( html_entity_decode( wc_price( $order->get_shipping_total() ), ENT_QUOTES, 'UTF-8' ) ),
			'payment_method'      => $order->get_payment_method_title(),
			'shipping_method'     => $order->get_shipping_method(),
			'order_date'          => $order->get_date_created()->format( 'Y-m-d H:i:s' ),
			'site_name'           => get_bloginfo( 'name' ),
			'site_url'            => get_site_url(),
			'billing_address'     => $this->get_billing_address( $order ),
			'shipping_address'    => $this->get_shipping_address( $order ),
			'order_items'         => $this->get_order_items( $order ),
		);

		return apply_filters( 'wc_bulksmsbd_message_placeholders', $placeholders, $order );
	}

	/**
	 * Get billing address as string
	 *
	 * @param \WC_Order $order WooCommerce order object.
	 * @return string Billing address.
	 */
	private function get_billing_address( $order ) {
		return sprintf(
			'%s, %s, %s',
			$order->get_billing_address_1(),
			$order->get_billing_city(),
			$order->get_billing_country()
		);
	}

	/**
	 * Get shipping address as string
	 *
	 * @param \WC_Order $order WooCommerce order object.
	 * @return string Shipping address.
	 */
	private function get_shipping_address( $order ) {
		if ( ! $order->get_shipping_address_1() ) {
			return $this->get_billing_address( $order );
		}

		return sprintf(
			'%s, %s, %s',
			$order->get_shipping_address_1(),
			$order->get_shipping_city(),
			$order->get_shipping_country()
		);
	}

	/**
	 * Get order items as string
	 *
	 * @param \WC_Order $order WooCommerce order object.
	 * @return string Order items list.
	 */
	private function get_order_items( $order ) {
		$items = array();

		foreach ( $order->get_items() as $item ) {
			$items[] = $item->get_name() . ' x ' . $item->get_quantity();
		}

		return implode( ', ', $items );
	}

	/**
	 * Get placeholder list for documentation
	 *
	 * @return array Placeholder list with descriptions.
	 */
	public function get_placeholder_list() {
		return array(
			'{order_id}'            => __( 'Order ID', 'wc-bulksmsbd-notifications' ),
			'{order_number}'        => __( 'Order Number', 'wc-bulksmsbd-notifications' ),
			'{order_status}'        => __( 'Order Status', 'wc-bulksmsbd-notifications' ),
			'{customer_name}'       => __( 'Customer Full Name', 'wc-bulksmsbd-notifications' ),
			'{customer_first_name}' => __( 'Customer First Name', 'wc-bulksmsbd-notifications' ),
			'{customer_last_name}'  => __( 'Customer Last Name', 'wc-bulksmsbd-notifications' ),
			'{customer_email}'      => __( 'Customer Email', 'wc-bulksmsbd-notifications' ),
			'{customer_phone}'      => __( 'Customer Phone', 'wc-bulksmsbd-notifications' ),
			'{order_total}'         => __( 'Order Total', 'wc-bulksmsbd-notifications' ),
			'{order_subtotal}'      => __( 'Order Subtotal', 'wc-bulksmsbd-notifications' ),
			'{order_tax}'           => __( 'Order Tax', 'wc-bulksmsbd-notifications' ),
			'{order_shipping}'      => __( 'Shipping Cost', 'wc-bulksmsbd-notifications' ),
			'{payment_method}'      => __( 'Payment Method', 'wc-bulksmsbd-notifications' ),
			'{shipping_method}'     => __( 'Shipping Method', 'wc-bulksmsbd-notifications' ),
			'{order_date}'          => __( 'Order Date', 'wc-bulksmsbd-notifications' ),
			'{site_name}'           => __( 'Site Name', 'wc-bulksmsbd-notifications' ),
			'{site_url}'            => __( 'Site URL', 'wc-bulksmsbd-notifications' ),
			'{billing_address}'     => __( 'Billing Address', 'wc-bulksmsbd-notifications' ),
			'{shipping_address}'    => __( 'Shipping Address', 'wc-bulksmsbd-notifications' ),
			'{order_items}'         => __( 'Order Items', 'wc-bulksmsbd-notifications' ),
		);
	}
}
