<?php
/**
 * Main Plugin Class
 *
 * @package WC_BulkSMSBD_Notifications
 */

namespace WC_BulkSMSBD;

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Main Plugin class
 */
class Plugin {

	/**
	 * Single instance of the class
	 *
	 * @var Plugin
	 */
	protected static $instance = null;

	/**
	 * API Client instance
	 *
	 * @var API_Client
	 */
	public $api_client;

	/**
	 * Order Handler instance
	 *
	 * @var Order_Handler
	 */
	public $order_handler;

	/**
	 * Admin instance
	 *
	 * @var Admin\Admin
	 */
	public $admin;

	/**
	 * Get single instance
	 *
	 * @return Plugin
	 */
	public static function instance() {
		if ( is_null( self::$instance ) ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Constructor
	 */
	private function __construct() {
		$this->init();
	}

	/**
	 * Initialize the plugin
	 */
	private function init() {
		// Load text domain
		add_action( 'init', array( $this, 'load_textdomain' ) );

		// Initialize components
		$this->init_components();

		// Initialize admin
		if ( is_admin() ) {
			$this->init_admin();
		}

		// Initialize order handler
		$this->init_order_handler();
	}

	/**
	 * Load plugin text domain
	 */
	public function load_textdomain() {
		load_plugin_textdomain(
			'wc-bulksmsbd-notifications',
			false,
			dirname( WC_BULKSMSBD_PLUGIN_BASENAME ) . '/languages'
		);
	}

	/**
	 * Initialize core components
	 */
	private function init_components() {
		// Initialize API Client
		$this->api_client = new API_Client();
	}

	/**
	 * Initialize admin components
	 */
	private function init_admin() {
		$this->admin = new Admin\Admin( $this->api_client );
	}

	/**
	 * Initialize order handler
	 */
	private function init_order_handler() {
		$this->order_handler = new Order_Handler( $this->api_client );
	}

	/**
	 * Get plugin settings
	 *
	 * @return array
	 */
	public static function get_settings() {
		return get_option(
			'wc_bulksmsbd_settings',
			array(
				'enabled'        => false,
				'api_key'        => '',
				'sender_id'      => '',
				'request_method' => 'POST',
			)
		);
	}

	/**
	 * Get enabled statuses
	 *
	 * @return array
	 */
	public static function get_enabled_statuses() {
		return get_option( 'wc_bulksmsbd_enabled_statuses', array( 'wc-processing', 'wc-completed' ) );
	}

	/**
	 * Get message templates
	 *
	 * @return array
	 */
	public static function get_templates() {
		return get_option( 'wc_bulksmsbd_templates', self::get_default_templates() );
	}

	/**
	 * Get default message templates
	 *
	 * @return array
	 */
	public static function get_default_templates() {
		return array(
			'wc-pending'    => __( 'Dear {customer_name}, your order #{order_number} has been received. Total: {order_total}. Thank you!', 'wc-bulksmsbd-notifications' ),
			'wc-processing' => __( 'Dear {customer_name}, your order #{order_number} is being processed. Total: {order_total}. Thank you for shopping with us!', 'wc-bulksmsbd-notifications' ),
			'wc-on-hold'    => __( 'Order #{order_number} is on hold pending payment confirmation. Total: {order_total}.', 'wc-bulksmsbd-notifications' ),
			'wc-completed'  => __( 'Your order #{order_number} has been completed and is ready! Thank you for choosing {site_name}.', 'wc-bulksmsbd-notifications' ),
			'wc-cancelled'  => __( 'Order #{order_number} has been cancelled. If you have questions, please contact us.', 'wc-bulksmsbd-notifications' ),
			'wc-refunded'   => __( 'Order #{order_number} has been refunded. The amount will be credited to your account shortly.', 'wc-bulksmsbd-notifications' ),
			'wc-failed'     => __( 'Order #{order_number} payment failed. Please try again or contact us for assistance.', 'wc-bulksmsbd-notifications' ),
		);
	}

	/**
	 * Check if plugin is enabled
	 *
	 * @return bool
	 */
	public static function is_enabled() {
		$settings = self::get_settings();
		return ! empty( $settings['enabled'] );
	}
}
