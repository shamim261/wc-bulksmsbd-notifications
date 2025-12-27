<?php
/**
 * Debug Script - Run this to check for errors
 * Access via: your-site.com/wp-content/plugins/wc-bulksmsbd-notifications/debug.php
 */

// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>WooCommerce BulkSMSBD Plugin Debug</h1>";

// Load WordPress
$wp_load_path = dirname(__FILE__) . '/../../../../wp-load.php';
if (file_exists($wp_load_path)) {
    require_once $wp_load_path;
    echo "<p>✅ WordPress loaded successfully</p>";
} else {
    die("<p>❌ Could not load WordPress. Path: " . $wp_load_path . "</p>");
}

// Check WooCommerce
if (class_exists('WooCommerce')) {
    echo "<p>✅ WooCommerce is active</p>";
} else {
    echo "<p>❌ WooCommerce is NOT active - Plugin requires WooCommerce!</p>";
}

// Check if plugin is active
if (is_plugin_active('wc-bulksmsbd-notifications/wc-bulksmsbd-notifications.php')) {
    echo "<p>✅ Plugin is active</p>";
} else {
    echo "<p>⚠️ Plugin is NOT active</p>";
}

// Test autoloader
echo "<h2>Testing Autoloader</h2>";

$test_classes = [
    'WC_BulkSMSBD\Plugin',
    'WC_BulkSMSBD\API_Client',
    'WC_BulkSMSBD\Admin\Admin',
    'WC_BulkSMSBD\Database\Database',
];

foreach ($test_classes as $class) {
    if (class_exists($class)) {
        echo "<p>✅ Class exists: <code>{$class}</code></p>";
    } else {
        echo "<p>❌ Class NOT found: <code>{$class}</code></p>";
    }
}

// Check database table
global $wpdb;
$table_name = $wpdb->prefix . 'wc_bulksmsbd_logs';
$table_exists = $wpdb->get_var("SHOW TABLES LIKE '{$table_name}'") === $table_name;

if ($table_exists) {
    echo "<p>✅ Database table exists: <code>{$table_name}</code></p>";
} else {
    echo "<p>❌ Database table NOT found: <code>{$table_name}</code></p>";
}

// Check options
$settings = get_option('wc_bulksmsbd_settings');
if ($settings !== false) {
    echo "<p>✅ Settings option exists</p>";
    echo "<pre>" . print_r($settings, true) . "</pre>";
} else {
    echo "<p>⚠️ Settings option NOT found (may not be configured yet)</p>";
}

echo "<h2>File Structure</h2>";
$plugin_dir = dirname(__FILE__);
echo "<p>Plugin directory: <code>{$plugin_dir}</code></p>";

$required_files = [
    'wc-bulksmsbd-notifications.php',
    'includes/class-plugin.php',
    'includes/class-api-client.php',
    'includes/admin/class-admin.php',
    'includes/database/class-database.php',
];

foreach ($required_files as $file) {
    $full_path = $plugin_dir . '/' . $file;
    if (file_exists($full_path)) {
        echo "<p>✅ File exists: <code>{$file}</code></p>";
    } else {
        echo "<p>❌ File NOT found: <code>{$file}</code></p>";
    }
}

echo "<h2>PHP Info</h2>";
echo "<p>PHP Version: " . phpversion() . "</p>";
echo "<p>WordPress Version: " . get_bloginfo('version') . "</p>";
if (class_exists('WooCommerce')) {
    echo "<p>WooCommerce Version: " . WC()->version . "</p>";
}

echo "<hr><p><strong>If you see any ❌ errors above, those need to be fixed.</strong></p>";
