# Installation Guide

Thanks for choosing my WooCommerce BulkSMSBD Notifications plugin! I've tried to make the installation process as simple as possible. Follow these steps to get started.

## Quick Start (3 Steps)

### Step 1: Install WooCommerce (Required!)
This plugin **requires WooCommerce** to work.

1. Go to WordPress Admin → Plugins → Add New
2. Search for "WooCommerce"
3. Click "Install Now" then "Activate"

### Step 2: Upload and Activate Plugin

**Option A: Via WordPress Admin (Recommended)**
1. Create a ZIP file of the `wc-bulksmsbd-notifications` folder
2. Go to WordPress Admin → Plugins → Add New
3. Click "Upload Plugin"
4. Choose your ZIP file and click "Install Now"
5. Click "Activate Plugin"

**Option B: Via FTP/File Manager**
1. Upload the entire `wc-bulksmsbd-notifications` folder to:
   ```
   /wp-content/plugins/
   ```
2. Go to WordPress Admin → Plugins
3. Find "WooCommerce BulkSMSBD Notifications"
4. Click "Activate"

### Step 3: Configure Settings
1. Go to **WooCommerce → SMS Notifications**
2. Enter your BulkSMSBD API credentials:
   - **API Key**: Your BulkSMSBD API key
   - **Sender ID**: Your approved sender ID
3. Click "Save Settings"

## Detailed Configuration

### 1. Settings Tab

#### Enable SMS Notifications
- ✅ Check this box to activate automatic SMS sending

#### API Credentials
- **API Key**: Get this from your BulkSMSBD account dashboard
- **Sender ID**: Your approved sender ID from BulkSMSBD
- **Request Method**: Keep as POST (recommended)

#### SMS Balance
- Click "Refresh" to check your current SMS balance
- Make sure you have sufficient balance before enabling

#### Order Status Triggers
Select which order statuses will trigger SMS:
- ✅ **Processing** - When order is being processed (recommended)
- ✅ **Completed** - When order is completed (recommended)
- ☐ **Pending** - When order is pending payment
- ☐ **On Hold** - When payment is on hold
- ☐ **Cancelled** - When order is cancelled
- ☐ **Refunded** - When order is refunded
- ☐ **Failed** - When payment fails

**Tip**: Start with just "Processing" and "Completed" to avoid sending too many SMS.

### 2. Templates Tab

Customize your SMS messages using placeholders:

**Example Template for "Processing" status:**
```
Dear {customer_name}, your order #{order_number} is being processed. Total: {order_total}. Thank you for shopping with us!
```

**Available Placeholders:**
- `{order_id}` - Order ID number
- `{order_number}` - Order number (may differ from ID)
- `{customer_name}` - Full name (First + Last)
- `{customer_first_name}` - First name only
- `{customer_last_name}` - Last name only
- `{order_total}` - Order total with currency
- `{order_status}` - Current order status
- `{payment_method}` - Payment method used
- `{site_name}` - Your website name
- And 10+ more!

**Tips for Good Templates:**
- Keep under 160 characters for single SMS
- Be clear and concise
- Include order number for reference
- Always be polite and professional

### 3. Test SMS Tab

**Before going live, test your setup!**

1. Enter a Bangladesh phone number (example: `01712345678`)
2. Write a test message
3. Click "Send Test SMS"
4. Verify you received the SMS
5. Check the result message

**Supported Phone Formats:**
- `01712345678` ✓
- `+8801712345678` ✓
- `8801712345678` ✓

All formats will be automatically converted to `8801712345678`.

### 4. Logs Tab

Monitor all sent SMS:

**Features:**
- Filter by status (Success/Failed)
- Search by phone number or order ID
- View sent date and time
- See response codes and messages
- Export logs to CSV

**Understanding Status:**
- 🟢 **Success** - SMS sent successfully (Code: 202)
- 🔴 **Failed** - SMS failed to send (check response code)
- 🟡 **Pending** - SMS is being processed

## Common Response Codes

| Code | Meaning | Action |
|------|---------|--------|
| 202 | SMS sent successfully | ✓ No action needed |
| 1001 | Invalid number | Check phone number format |
| 1002 | Invalid Sender ID | Verify your Sender ID |
| 1003 | Required fields missing | Check API credentials |
| 1007 | Insufficient balance | Add credits to your account |
| 1031 | Account not verified | Contact BulkSMSBD support |
| 1032 | IP not whitelisted | Add your server IP to whitelist |

## Post-Installation Checklist

After installation, verify these items:

- [ ] WooCommerce is installed and active
- [ ] Plugin is activated successfully
- [ ] API credentials are entered correctly
- [ ] Balance check shows your current balance
- [ ] At least one order status is selected as trigger
- [ ] Message templates are customized
- [ ] Test SMS was sent successfully
- [ ] You received the test SMS on your phone
- [ ] "Enable SMS Notifications" is checked
- [ ] Settings are saved

## Testing the Plugin

### Test Order Flow

1. **Create a Test Order:**
   - Add a product to cart
   - Proceed to checkout
   - Enter a test phone number (your own number)
   - Complete the order

2. **Change Order Status:**
   - Go to WooCommerce → Orders
   - Edit the test order
   - Change status to "Processing"
   - Click "Update"

3. **Verify SMS:**
   - Check your phone for SMS
   - Check Logs tab for delivery status
   - Verify message content is correct

4. **Check Logs:**
   - Go to SMS Notifications → Logs
   - Find your test order
   - Verify status is "Success"
   - Check response code is 202

## Important Notes

### Phone Number Requirements
- Only Bangladesh numbers are supported
- Numbers will be auto-formatted to 880XXXXXXXXXX
- Invalid numbers will be logged as failed

### SMS Costs
- Each SMS costs based on your BulkSMSBD plan
- Monitor your balance regularly
- Set up balance alerts in your BulkSMSBD account

### Best Practices
1. **Start Small**: Enable only important statuses first
2. **Test Thoroughly**: Always test before going live
3. **Monitor Logs**: Check logs regularly for failures
4. **Keep Balance**: Maintain sufficient SMS balance
5. **Update Templates**: Customize for your brand
6. **Review Messages**: Keep under 160 characters when possible

### Privacy & Compliance
- Ensure you have customer consent to send SMS
- Include opt-out information if required by law
- Comply with local SMS marketing regulations
- Don't send SMS at inappropriate hours

## Troubleshooting

If you encounter issues, see [TROUBLESHOOTING.md](TROUBLESHOOTING.md) for detailed solutions.

**Quick Fixes:**
- **Critical Error**: Make sure WooCommerce is installed first
- **SMS Not Sending**: Check API credentials and balance
- **Wrong Format**: Phone numbers are auto-formatted, don't worry
- **Can't Find Menu**: Look under WooCommerce → SMS Notifications

## Support

Need help?
- **Plugin Issues**: Check [TROUBLESHOOTING.md](TROUBLESHOOTING.md) first - I've documented common issues and solutions
- **BulkSMSBD API**: For API-related questions, visit https://bulksmsbd.net or contact their support team
- **WooCommerce**: For general WooCommerce questions, visit the WooCommerce documentation

## Uninstallation

To completely remove the plugin:

1. Deactivate the plugin
2. Delete the plugin
3. All settings and logs will be automatically deleted

**Note**: Uninstalling removes ALL data including:
- Settings and API credentials
- Message templates
- SMS logs and history

Make sure to export logs if needed before uninstalling!

---

**Congratulations!** You're now ready to automatically notify your customers via SMS.

I hope this plugin helps your business run more smoothly. If you encounter any issues or have suggestions for improvements, feel free to reach out!
