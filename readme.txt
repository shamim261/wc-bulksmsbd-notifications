=== WooCommerce BulkSMSBD Notifications ===
Contributors: Shamim
Tags: woocommerce, sms, notifications, bulksmsbd, bangladesh
Requires at least: 5.8
Tested up to: 6.4
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Send SMS notifications to customers via BulkSMSBD API when WooCommerce order statuses change.

== Description ==

I created this plugin to automatically send SMS notifications to customers when WooCommerce order statuses change. It integrates seamlessly with BulkSMSBD's API to keep your customers informed about their orders in real-time.

= Features =

* **Automatic SMS Sending** - Send SMS automatically when order status changes
* **Custom Triggers** - Choose which order statuses trigger SMS notifications
* **Message Templates** - Customize SMS templates for each order status
* **20+ Placeholders** - Use dynamic placeholders like {order_id}, {customer_name}, {order_total}
* **Phone Number Formatting** - Automatically formats Bangladesh phone numbers
* **SMS Logs** - Track all sent SMS with detailed logs
* **Balance Checking** - Check your SMS balance directly from admin
* **Test SMS** - Send test SMS before going live
* **Export Logs** - Export SMS logs to CSV
* **WooCommerce HPOS Compatible** - Works with WooCommerce High-Performance Order Storage

= Supported Order Statuses =

* Pending Payment
* Processing
* On Hold
* Completed
* Cancelled
* Refunded
* Failed

= Available Placeholders =

* {order_id} - Order ID
* {order_number} - Order Number
* {order_status} - Order Status
* {customer_name} - Customer Full Name
* {customer_first_name} - Customer First Name
* {customer_last_name} - Customer Last Name
* {customer_email} - Customer Email
* {customer_phone} - Customer Phone
* {order_total} - Order Total
* {order_subtotal} - Order Subtotal
* {order_tax} - Order Tax
* {order_shipping} - Shipping Cost
* {payment_method} - Payment Method
* {shipping_method} - Shipping Method
* {order_date} - Order Date
* {site_name} - Site Name
* {site_url} - Site URL
* {billing_address} - Billing Address
* {shipping_address} - Shipping Address
* {order_items} - Order Items

== Installation ==

1. Upload the plugin files to the `/wp-content/plugins/wc-bulksmsbd-notifications` directory, or install the plugin through the WordPress plugins screen directly.
2. Activate the plugin through the 'Plugins' screen in WordPress.
3. Navigate to WooCommerce → SMS Notifications to configure the plugin.
4. Enter your BulkSMSBD API credentials (API Key and Sender ID).
5. Select which order statuses should trigger SMS notifications.
6. Customize your message templates.
7. Test your configuration using the Test SMS tab.
8. Enable SMS notifications and you're done!

== Frequently Asked Questions ==

= Do I need a BulkSMSBD account? =

Yes, you need an active BulkSMSBD account with API credentials. You can sign up at https://bulksmsbd.net

= What phone number formats are supported? =

The plugin automatically formats Bangladesh phone numbers. You can enter numbers in any of these formats:
* 01XXXXXXXXX
* +8801XXXXXXXXX
* 8801XXXXXXXXX

All formats will be automatically converted to 8801XXXXXXXXX format required by the API.

= Can I customize the SMS messages? =

Yes! You can fully customize the SMS templates for each order status using 20+ dynamic placeholders.

= Will SMS be sent for all order statuses? =

No, you choose which order statuses trigger SMS notifications. By default, only "Processing" and "Completed" statuses are enabled.

= Can I see a history of sent SMS? =

Yes, the Logs tab shows a complete history of all sent SMS with filtering and export options.

= How do I check my SMS balance? =

Your current SMS balance is displayed on the Settings page. Click the Refresh button to update it.

= Does it work with custom order statuses? =

Yes, the plugin automatically detects and supports custom WooCommerce order statuses.

== Screenshots ==

1. Settings page - Configure API credentials and enable notifications
2. Templates page - Customize SMS templates with placeholders
3. Logs page - View SMS history with filtering options
4. Test SMS page - Send test SMS before going live

== Changelog ==

= 1.0.0 =
* Initial release
* Automatic SMS sending on order status changes
* Customizable message templates
* Phone number auto-formatting for Bangladesh
* SMS logging and history
* Balance checking
* Test SMS functionality
* Export logs to CSV
* WooCommerce HPOS compatibility

== Upgrade Notice ==

= 1.0.0 =
Initial release of WooCommerce BulkSMSBD Notifications.

== Additional Info ==

API Documentation: http://bulksmsbd.net/api

For more information about BulkSMSBD service, visit https://bulksmsbd.net

= Privacy Policy =

This plugin sends customer data (phone numbers and order information) to BulkSMSBD API for SMS delivery. Please ensure you have proper consent from your customers and comply with local privacy regulations.

= About =

I built this plugin to help WooCommerce store owners in Bangladesh easily send SMS notifications to their customers using the BulkSMSBD service. If you find it useful, I'd appreciate your feedback!
