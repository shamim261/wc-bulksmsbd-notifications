<?php
/**
 * Plugin Name: WooCommerce BulkSMSBD Notifications
 * Plugin URI: https://github.com/yourname/bulksmsbd-wp
 * Description: Send SMS notifications to customers via BulkSMSBD API on WooCommerce order status changes
 * Version: 1.0.0
 * Author: Shamim Reza
 * Author URI: https://devshamim.com
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: wc-bulksmsbd-notifications
 * Domain Path: /languages
 * Requires at least: 5.8
 * Requires PHP: 7.4
 * WC requires at least: 6.0
 * WC tested up to: 8.5
 *
 * @package WC_BulkSMSBD_Notifications
 */


// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Define plugin constants
define( 'WC_BULKSMSBD_VERSION', '1.0.0' );
define( 'WC_BULKSMSBD_PLUGIN_FILE', __FILE__ );
define( 'WC_BULKSMSBD_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'WC_BULKSMSBD_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'WC_BULKSMSBD_PLUGIN_BASENAME', plugin_basename( __FILE__ ) );

/**
 * Check if WooCommerce is active
 */
function wc_bulksmsbd_check_woocommerce() {
	if ( ! class_exists( 'WooCommerce' ) ) {
		add_action( 'admin_notices', 'wc_bulksmsbd_woocommerce_missing_notice' );
		return false;
	}
	return true;
}

/**
 * WooCommerce missing notice
 */
function wc_bulksmsbd_woocommerce_missing_notice() {
	?>
	<div class="error">
		<p>
			<?php
			echo wp_kses_post(
				sprintf(
					/* translators: %s: WooCommerce plugin name */
					__( '<strong>WooCommerce BulkSMSBD Notifications</strong> requires %s to be installed and activated.', 'wc-bulksmsbd-notifications' ),
					'<a href="https://wordpress.org/plugins/woocommerce/" target="_blank">WooCommerce</a>'
				)
			);
			?>
		</p>
	</div>
	<?php
}

/**
 * Autoloader for plugin classes
 */
spl_autoload_register( function ( $class ) {
	// Project-specific namespace prefix
	$prefix = 'WC_BulkSMSBD\\';

	// Base directory for the namespace prefix
	$base_dir = WC_BULKSMSBD_PLUGIN_DIR . 'includes/';

	// Does the class use the namespace prefix?
	$len = strlen( $prefix );
	if ( strncmp( $prefix, $class, $len ) !== 0 ) {
		return;
	}

	// Get the relative class name
	$relative_class = substr( $class, $len );

	// Replace namespace separators with directory separators
	$relative_class = str_replace( '\\', '/', $relative_class );

	// Split into parts (directories and class name)
	$parts = explode( '/', $relative_class );

	// Convert only the last part (class name) to kebab-case
	$class_name = array_pop( $parts );

	// Replace underscores with hyphens and convert to lowercase
	$class_name = str_replace( '_', '-', $class_name );
	$class_name = strtolower( preg_replace( '/([a-z])([A-Z])/', '$1-$2', $class_name ) );

	// Convert directory parts to lowercase
	$parts = array_map( 'strtolower', $parts );

	// Build the file path
	$file = $base_dir;
	if ( ! empty( $parts ) ) {
		$file .= implode( '/', $parts ) . '/';
	}
	$file .= 'class-' . $class_name . '.php';

	// If the file exists, require it
	if ( file_exists( $file ) ) {
		require $file;
	}
} );

/**
 * Activation hook
 */
function wc_bulksmsbd_activate() {
	require_once WC_BULKSMSBD_PLUGIN_DIR . 'includes/class-activator.php';
	WC_BulkSMSBD\Activator::activate();
}
register_activation_hook( __FILE__, 'wc_bulksmsbd_activate' );

/**
 * Deactivation hook
 */
function wc_bulksmsbd_deactivate() {
	require_once WC_BULKSMSBD_PLUGIN_DIR . 'includes/class-deactivator.php';
	WC_BulkSMSBD\Deactivator::deactivate();
}
register_deactivation_hook( __FILE__, 'wc_bulksmsbd_deactivate' );

/**
 * Initialize the plugin
 */
function wc_bulksmsbd_init() {
	// Check if WooCommerce is active
	if ( ! wc_bulksmsbd_check_woocommerce() ) {
		return;
	}

	// Load plugin class
	require_once WC_BULKSMSBD_PLUGIN_DIR . 'includes/class-plugin.php';

	// Initialize plugin
	WC_BulkSMSBD\Plugin::instance();
}
add_action( 'plugins_loaded', 'wc_bulksmsbd_init' );

/**
 * Declare HPOS compatibility
 */
add_action( 'before_woocommerce_init', function() {
	if ( class_exists( \Automattic\WooCommerce\Utilities\FeaturesUtil::class ) ) {
		\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', __FILE__, true );
	}
} );
