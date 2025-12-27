<?php
/**
 * Admin Controller
 *
 * @package WC_BulkSMSBD_Notifications
 */

namespace WC_BulkSMSBD\Admin;

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Admin class
 */
class Admin {

	/**
	 * API Client instance
	 *
	 * @var \WC_BulkSMSBD\API_Client
	 */
	private $api_client;

	/**
	 * Settings Page instance
	 *
	 * @var Settings_Page
	 */
	private $settings_page;

	/**
	 * Templates Page instance
	 *
	 * @var Templates_Page
	 */
	private $templates_page;

	/**
	 * Logs Page instance
	 *
	 * @var Logs_Page
	 */
	private $logs_page;

	/**
	 * Test SMS Page instance
	 *
	 * @var Test_SMS_Page
	 */
	private $test_sms_page;

	/**
	 * Constructor
	 *
	 * @param \WC_BulkSMSBD\API_Client $api_client API Client instance.
	 */
	public function __construct( $api_client ) {
		$this->api_client = $api_client;

		$this->init();
	}

	/**
	 * Initialize admin hooks
	 */
	private function init() {
		// Initialize page classes
		$this->settings_page  = new Settings_Page( $this->api_client );
		$this->templates_page = new Templates_Page();
		$this->logs_page      = new Logs_Page();
		$this->test_sms_page  = new Test_SMS_Page( $this->api_client );

		// Admin menu
		add_action( 'admin_menu', array( $this, 'add_admin_menu' ) );

		// Enqueue assets
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_assets' ) );

		// AJAX handlers
		add_action( 'wp_ajax_wc_bulksmsbd_test_sms', array( $this, 'handle_ajax_test_sms' ) );
		add_action( 'wp_ajax_wc_bulksmsbd_check_balance', array( $this, 'handle_ajax_check_balance' ) );
	}

	/**
	 * Add admin menu
	 */
	public function add_admin_menu() {
		add_submenu_page(
			'woocommerce',
			__( 'SMS Notifications', 'wc-bulksmsbd-notifications' ),
			__( 'SMS Notifications', 'wc-bulksmsbd-notifications' ),
			'manage_woocommerce',
			'wc-bulksmsbd-notifications',
			array( $this, 'render_admin_page' )
		);
	}

	/**
	 * Render admin page
	 */
	public function render_admin_page() {
		// Check user capabilities
		if ( ! current_user_can( 'manage_woocommerce' ) ) {
			wp_die( esc_html__( 'You do not have sufficient permissions to access this page.', 'wc-bulksmsbd-notifications' ) );
		}

		// Get current tab
		$current_tab = isset( $_GET['tab'] ) ? sanitize_key( $_GET['tab'] ) : 'settings'; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

		?>
		<div class="wrap wc-bulksmsbd-admin">
			<h1><?php esc_html_e( 'WooCommerce SMS Notifications', 'wc-bulksmsbd-notifications' ); ?></h1>

			<nav class="nav-tab-wrapper woo-nav-tab-wrapper">
				<a href="?page=wc-bulksmsbd-notifications&tab=settings" class="nav-tab <?php echo 'settings' === $current_tab ? 'nav-tab-active' : ''; ?>">
					<?php esc_html_e( 'Settings', 'wc-bulksmsbd-notifications' ); ?>
				</a>
				<a href="?page=wc-bulksmsbd-notifications&tab=templates" class="nav-tab <?php echo 'templates' === $current_tab ? 'nav-tab-active' : ''; ?>">
					<?php esc_html_e( 'Templates', 'wc-bulksmsbd-notifications' ); ?>
				</a>
				<a href="?page=wc-bulksmsbd-notifications&tab=logs" class="nav-tab <?php echo 'logs' === $current_tab ? 'nav-tab-active' : ''; ?>">
					<?php esc_html_e( 'Logs', 'wc-bulksmsbd-notifications' ); ?>
				</a>
				<a href="?page=wc-bulksmsbd-notifications&tab=test" class="nav-tab <?php echo 'test' === $current_tab ? 'nav-tab-active' : ''; ?>">
					<?php esc_html_e( 'Test SMS', 'wc-bulksmsbd-notifications' ); ?>
				</a>
			</nav>

			<div class="tab-content">
				<?php
				switch ( $current_tab ) {
					case 'templates':
						$this->templates_page->render();
						break;
					case 'logs':
						$this->logs_page->render();
						break;
					case 'test':
						$this->test_sms_page->render();
						break;
					case 'settings':
					default:
						$this->settings_page->render();
						break;
				}
				?>
			</div>
		</div>
		<?php
	}

	/**
	 * Enqueue admin assets
	 *
	 * @param string $hook Current admin page hook.
	 */
	public function enqueue_assets( $hook ) {
		// Only load on our admin page
		if ( 'woocommerce_page_wc-bulksmsbd-notifications' !== $hook ) {
			return;
		}

		// Enqueue CSS
		wp_enqueue_style(
			'wc-bulksmsbd-admin',
			WC_BULKSMSBD_PLUGIN_URL . 'assets/css/admin.css',
			array(),
			WC_BULKSMSBD_VERSION
		);

		// Enqueue JS
		wp_enqueue_script(
			'wc-bulksmsbd-admin',
			WC_BULKSMSBD_PLUGIN_URL . 'assets/js/admin.js',
			array( 'jquery' ),
			WC_BULKSMSBD_VERSION,
			true
		);

		// Localize script
		wp_localize_script(
			'wc-bulksmsbd-admin',
			'wcBulkSMSBD',
			array(
				'ajax_url' => admin_url( 'admin-ajax.php' ),
				'nonce'    => wp_create_nonce( 'wc_bulksmsbd_ajax' ),
				'i18n'     => array(
					'sending'         => __( 'Sending...', 'wc-bulksmsbd-notifications' ),
					'sent'            => __( 'SMS sent successfully!', 'wc-bulksmsbd-notifications' ),
					'failed'          => __( 'Failed to send SMS', 'wc-bulksmsbd-notifications' ),
					'checking'        => __( 'Checking balance...', 'wc-bulksmsbd-notifications' ),
					'confirm_delete'  => __( 'Are you sure you want to delete this log?', 'wc-bulksmsbd-notifications' ),
				),
			)
		);
	}

	/**
	 * Handle AJAX test SMS request
	 */
	public function handle_ajax_test_sms() {
		check_ajax_referer( 'wc_bulksmsbd_ajax', 'nonce' );

		if ( ! current_user_can( 'manage_woocommerce' ) ) {
			wp_send_json_error( array( 'message' => __( 'Unauthorized', 'wc-bulksmsbd-notifications' ) ) );
		}

		$phone   = isset( $_POST['phone'] ) ? sanitize_text_field( wp_unslash( $_POST['phone'] ) ) : '';
		$message = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';

		if ( empty( $phone ) || empty( $message ) ) {
			wp_send_json_error( array( 'message' => __( 'Phone number and message are required', 'wc-bulksmsbd-notifications' ) ) );
		}

		// Format phone number
		$formatted_phone = \WC_BulkSMSBD\Phone_Formatter::format( $phone );

		if ( is_wp_error( $formatted_phone ) ) {
			wp_send_json_error( array( 'message' => $formatted_phone->get_error_message() ) );
		}

		// Send SMS
		$result = $this->api_client->send_sms( $formatted_phone, $message );

		// Log the test
		$logger = new \WC_BulkSMSBD\SMS_Logger();
		$logger->log(
			array(
				'order_id'         => 0,
				'phone_number'     => $formatted_phone,
				'message'          => $message,
				'status'           => $result['success'] ? 'success' : 'failed',
				'response_code'    => $result['code'],
				'response_message' => $result['message'],
				'trigger_event'    => 'test',
				'sent_at'          => current_time( 'mysql' ),
			)
		);

		if ( $result['success'] ) {
			wp_send_json_success(
				array(
					'message' => sprintf(
						/* translators: %s: Response message */
						__( 'SMS sent successfully! Response: %s', 'wc-bulksmsbd-notifications' ),
						$result['message']
					),
				)
			);
		} else {
			wp_send_json_error(
				array(
					'message' => sprintf(
						/* translators: 1: Error code, 2: Error message */
						__( 'Failed to send SMS. Error code: %1$s - %2$s', 'wc-bulksmsbd-notifications' ),
						$result['code'],
						$result['message']
					),
				)
			);
		}
	}

	/**
	 * Handle AJAX balance check request
	 */
	public function handle_ajax_check_balance() {
		check_ajax_referer( 'wc_bulksmsbd_ajax', 'nonce' );

		if ( ! current_user_can( 'manage_woocommerce' ) ) {
			wp_send_json_error( array( 'message' => __( 'Unauthorized', 'wc-bulksmsbd-notifications' ) ) );
		}

		$result = $this->api_client->get_balance();

		if ( $result['success'] ) {
			wp_send_json_success(
				array(
					'balance' => $result['balance'],
				)
			);
		} else {
			wp_send_json_error(
				array(
					'message' => $result['message'],
				)
			);
		}
	}
}
