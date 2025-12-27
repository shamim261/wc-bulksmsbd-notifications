# Troubleshooting Guide

I've compiled this guide based on common issues you might encounter. Most problems can be solved quickly by following these steps. Let me help you get the plugin running smoothly!

## Critical Error on Activation

If you're seeing "There has been a critical error on this website" when activating the plugin, don't worry - this is usually an easy fix. Follow these steps:

### Step 1: Check WooCommerce is Installed

**This plugin requires WooCommerce to work!**

1. Go to WordPress Admin → Plugins
2. Make sure WooCommerce is installed and activated
3. If not installed, install WooCommerce first:
   - Go to Plugins → Add New
   - Search for "WooCommerce"
   - Click "Install Now" then "Activate"
4. After WooCommerce is active, try activating this plugin again

### Step 2: Check PHP Version

This plugin requires **PHP 7.4 or higher**.

To check your PHP version:
1. Go to WordPress Admin → Tools → Site Health
2. Click on "Info" tab
3. Expand "Server" section
4. Look for "PHP version"

If your PHP version is below 7.4, contact your hosting provider to upgrade.

### Step 3: Enable Debug Mode

To see the actual error message:

1. Edit your `wp-config.php` file (in the root of your WordPress installation)
2. Find this line:
   ```php
   define( 'WP_DEBUG', false );
   ```
3. Change it to:
   ```php
   define( 'WP_DEBUG', true );
   define( 'WP_DEBUG_LOG', true );
   define( 'WP_DEBUG_DISPLAY', true );
   ```
4. Save the file
5. Try activating the plugin again
6. You should now see the actual error message
7. Check `wp-content/debug.log` for error details

### Step 4: Run Debug Script

I've built a debug script into the plugin to help you identify issues quickly:

1. Make sure the plugin folder is uploaded to `wp-content/plugins/`
2. Access this URL in your browser:
   ```
   https://your-site.com/wp-content/plugins/wc-bulksmsbd-notifications/debug.php
   ```
3. You'll see a report showing:
   - ✅ Green checkmarks = OK
   - ❌ Red X marks = Issues that need fixing
4. Fix any issues shown with red X marks

### Step 5: Common Issues and Solutions

#### Issue: "WooCommerce is NOT active"
**Solution:** Install and activate WooCommerce plugin first.

#### Issue: "Class NOT found"
**Solution:**
1. Make sure all plugin files were uploaded correctly
2. Check file permissions (should be 644 for files, 755 for directories)
3. Re-upload the plugin if needed

#### Issue: "Database table NOT found"
**Solution:**
1. Deactivate the plugin
2. Delete it completely
3. Re-upload and activate (this will create the tables)

#### Issue: Fatal error about class not found
**Solution:**
1. Make sure the autoloader is working (run debug script)
2. Check all files are in correct locations
3. Verify file permissions

### Step 6: Manual Database Table Creation

If the database table isn't created automatically, you can create it manually:

1. Go to phpMyAdmin (or your database management tool)
2. Select your WordPress database
3. Run this SQL query (replace `wp_` with your table prefix if different):

```sql
CREATE TABLE wp_wc_bulksmsbd_logs (
    id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
    order_id BIGINT(20) UNSIGNED NOT NULL,
    phone_number VARCHAR(20) NOT NULL,
    message TEXT NOT NULL,
    status VARCHAR(20) NOT NULL,
    response_code VARCHAR(10) DEFAULT NULL,
    response_message TEXT DEFAULT NULL,
    trigger_event VARCHAR(50) NOT NULL,
    sent_at DATETIME NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY order_id (order_id),
    KEY phone_number (phone_number),
    KEY status (status),
    KEY sent_at (sent_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### Step 7: Check File Structure

Your plugin folder should look like this:

```
wc-bulksmsbd-notifications/
├── wc-bulksmsbd-notifications.php
├── uninstall.php
├── readme.txt
├── debug.php
├── TROUBLESHOOTING.md
├── includes/
│   ├── class-plugin.php
│   ├── class-activator.php
│   ├── class-deactivator.php
│   ├── class-api-client.php
│   ├── class-phone-formatter.php
│   ├── class-message-parser.php
│   ├── class-order-handler.php
│   ├── class-sms-logger.php
│   ├── admin/
│   │   ├── class-admin.php
│   │   ├── class-settings-page.php
│   │   ├── class-templates-page.php
│   │   ├── class-logs-page.php
│   │   ├── class-test-sms-page.php
│   │   └── views/
│   │       ├── settings.php
│   │       ├── templates.php
│   │       ├── logs.php
│   │       └── test-sms.php
│   └── database/
│       ├── class-database.php
│       └── class-log-repository.php
├── assets/
│   ├── css/
│   │   └── admin.css
│   └── js/
│       └── admin.js
└── languages/
```

### Step 8: Fresh Installation

If nothing else works:

1. **Deactivate** the plugin (if possible)
2. **Delete** the plugin completely
3. **Delete these database options** (via phpMyAdmin or Plugins → WP-CLI):
   ```sql
   DELETE FROM wp_options WHERE option_name LIKE 'wc_bulksmsbd%';
   DROP TABLE IF EXISTS wp_wc_bulksmsbd_logs;
   ```
4. **Re-upload** the plugin folder
5. **Activate** the plugin again

### Step 9: Still Having Issues?

If you're still experiencing issues:

1. Make sure you have the latest version of WordPress (5.8+)
2. Make sure you have the latest version of WooCommerce (6.0+)
3. Try disabling other plugins temporarily to check for conflicts
4. Switch to a default WordPress theme (Twenty Twenty-Three) temporarily
5. Check your server error logs for detailed error messages
6. Contact your hosting support if server-related

### Getting Help

If you're still stuck after trying these solutions, I'd be happy to help! When reaching out, please include:
- WordPress version
- WooCommerce version
- PHP version
- The exact error message you're seeing
- Output from the debug.php script
- Contents of wp-content/debug.log (last 50 lines)

This information helps me understand exactly what's happening and provide you with a faster solution.

## After Successful Activation

Once the plugin is activated successfully:

1. Go to **WooCommerce → SMS Notifications**
2. Enter your BulkSMSBD API credentials
3. Configure your settings
4. Test with the "Test SMS" tab
5. Enable SMS notifications

That's it! Your plugin should now be working correctly.

---

I hope this troubleshooting guide helped you resolve any issues. If you have suggestions for improving this documentation or the plugin itself, I'd love to hear from you!
