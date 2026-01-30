# CF 7 Connector Sheet

**Version:** 1.0.0  
**Requires WordPress:** 5.8+  
**Requires PHP:** 7.4+  
**License:** GPLv2 or later

A production-ready WordPress plugin that connects Contact Form 7 to Google Sheets using Google Apps Script webhooks.

---

## 📋 Table of Contents

- [Features](#features)
- [Requirements](#requirements)
- [Installation](#installation)
- [Quick Start](#quick-start)
- [Plugin Structure](#plugin-structure)
- [How It Works](#how-it-works)
- [Configuration](#configuration)
- [API Reference](#api-reference)
- [Hooks & Filters](#hooks--filters)
- [Security](#security)
- [Troubleshooting](#troubleshooting)
- [Development](#development)
- [Contributing](#contributing)
- [License](#license)

---

## ✨ Features

- ✅ **Seamless CF7 Integration** - Captures form submissions automatically
- ✅ **Google Sheets Connection** - Sends data via Google Apps Script webhook
- ✅ **Dynamic Sheet Management** - Auto-creates sheets and headers
- ✅ **Smart Redirection** - Redirects users to thank you pages on success
- ✅ **Comprehensive Logging** - Tracks all submissions with detailed logs
- ✅ **Secure & Validated** - All inputs sanitized, all outputs escaped
- ✅ **No OAuth Required** - Simple webhook-based integration
- ✅ **Future-Proof** - Built with modern WordPress APIs
- ✅ **Performance Optimized** - Minimal database impact
- ✅ **Developer Friendly** - Well-documented and extensible

---

## 📦 Requirements

### Minimum Requirements
- WordPress 5.8 or higher
- PHP 7.4 or higher
- Contact Form 7 plugin (5.0+)
- Google account with Apps Script access

### Recommended
- WordPress 6.0+
- PHP 8.0+
- HTTPS enabled website
- Modern browser for admin interface

---

## 🚀 Installation

### Quick Installation

1. **Download the plugin**
   ```bash
   # If you have the zip file
   unzip cf7-connector-sheet.zip
   ```

2. **Upload to WordPress**
   - Go to WordPress Admin → Plugins → Add New
   - Click "Upload Plugin"
   - Choose the zip file
   - Click "Install Now" → "Activate"

3. **Verify Installation**
   - Check for "CF 7 Connector Sheet" in admin menu
   - Ensure no error messages appear

### Manual Installation

1. Upload `cf7-connector-sheet` folder to `/wp-content/plugins/`
2. Activate via WordPress Plugins page
3. Configure settings in CF 7 Connector Sheet menu

For detailed setup instructions, see [QUICK-START.md](QUICK-START.md)

---

## ⚡ Quick Start

**1. Setup Google Apps Script (2 minutes)**

```javascript
// Copy code from google-apps-script/Code.gs
// Deploy as Web App with "Anyone" access
// Copy the deployment URL
```

**2. Configure Plugin (1 minute)**

1. Go to **CF 7 Connector Sheet** → **Settings**
2. Select your CF7 form
3. Paste webhook URL
4. Set sheet name
5. Save settings

**3. Test (1 minute)**

- Submit your form
- Check Google Sheets for data
- Check Logs page for status

See [QUICK-START.md](QUICK-START.md) for step-by-step guide.

---

## 📁 Plugin Structure

```
cf7-connector-sheet/
│
├── cf7-connector-sheet.php        # Main plugin file
│
├── includes/                       # Core functionality
│   ├── admin-menu.php             # Admin menu & logs page
│   ├── admin-settings.php         # Settings page & fields
│   ├── cf7-hooks.php              # CF7 integration hooks
│   ├── webhook-sender.php         # HTTP request handler
│   ├── logger.php                 # Logging system
│   └── helpers.php                # Utility functions
│
├── assets/                         # Frontend assets
│   └── admin.css                  # Admin styles
│
├── google-apps-script/             # Google Apps Script
│   └── Code.gs                    # Webhook receiver script
│
├── uninstall.php                   # Cleanup on deletion
├── readme.txt                      # WordPress.org readme
├── INSTALLATION.md                 # Full installation guide
├── QUICK-START.md                  # Quick start guide
├── TESTING-CHECKLIST.md            # Testing checklist
└── README.md                       # This file
```

---

## 🔄 How It Works

```
User Submits Form
       ↓
CF7 Processes Submission
       ↓
Plugin Captures Data (wpcf7_mail_sent hook)
       ↓
Validate Form ID Match
       ↓
Build JSON Payload
       ↓
Send to Google Apps Script (wp_remote_post)
       ↓
Google Apps Script Processes
       ↓
Write to Google Sheets
       ↓
Return Response to WordPress
       ↓
Log Result (Success/Failure)
       ↓
Redirect User (if successful & configured)
```

### Data Flow

**WordPress → Google Apps Script:**
```json
{
  "form_id": 12,
  "form_name": "Contact Form",
  "submitted_at": "2024-01-30 14:30:00",
  "e_gs_SheetName": "Website Leads",
  "your-name": "John Doe",
  "your-email": "john@example.com",
  "your-message": "Hello!"
}
```

**Google Apps Script → WordPress:**
```json
{
  "result": "success",
  "message": "Data added to Google Sheets",
  "sheet": "Website Leads",
  "row": 42
}
```

---

## ⚙️ Configuration

### Required Settings

| Setting | Description | Example |
|---------|-------------|---------|
| **CF7 Form ID** | Contact Form 7 form to connect | 123 |
| **Webhook URL** | Google Apps Script web app URL | https://script.google.com/... |
| **Sheet Name** | Target sheet name (auto-created) | Website Leads |

### Optional Settings

| Setting | Default | Description |
|---------|---------|-------------|
| **Redirect URL** | (empty) | Thank you page URL |
| **Enable Logs** | Enabled | Track all submissions |
| **Timeout** | 30 seconds | HTTP request timeout |

### Setting Defaults

All settings have sensible defaults:
- Sheet Name: "Website Leads"
- Enable Logs: Enabled
- Timeout: 30 seconds

---

## 🔌 API Reference

### Functions

#### `cf7cs_send_to_webhook($form_id, $form_name, $form_data)`
Send form data to Google Apps Script webhook.

**Parameters:**
- `$form_id` (int) - Contact Form 7 ID
- `$form_name` (string) - Form name/title
- `$form_data` (array) - Submitted form data

**Returns:** (array) Result with status, http_code, message

```php
$result = cf7cs_send_to_webhook(123, 'Contact Form', $_POST);
if ($result['status'] === 'success') {
    // Success
}
```

#### `cf7cs_log_activity($form_id, $status, $http_code, $message, $redirect_status)`
Log webhook activity.

**Parameters:**
- `$form_id` (int) - Form ID
- `$status` (string) - 'success' or 'failed'
- `$http_code` (int) - HTTP response code
- `$message` (string) - Log message
- `$redirect_status` (string) - Redirect status

```php
cf7cs_log_activity(123, 'success', 200, 'Data sent', 'Enabled');
```

#### `cf7cs_validate_webhook_url($url)`
Validate webhook URL format.

**Returns:** (bool) True if valid

```php
if (cf7cs_validate_webhook_url($url)) {
    // URL is valid
}
```

---

## 🎣 Hooks & Filters

### Actions

#### `wpcf7_mail_sent`
Fires when CF7 successfully sends email.
```php
add_action('wpcf7_mail_sent', 'cf7cs_on_success', 10, 1);
```

#### `wpcf7_mail_failed`
Fires when CF7 email sending fails.
```php
add_action('wpcf7_mail_failed', 'cf7cs_on_failure', 10, 1);
```

### Filters

#### `wpcf7_ajax_json_echo`
Modify CF7 AJAX response (used for redirection).
```php
add_filter('wpcf7_ajax_json_echo', 'cf7cs_redirect', 10, 2);
```

### Custom Hooks

You can add your own hooks:

```php
// Before sending to webhook
add_action('cf7cs_before_webhook_send', function($form_id, $data) {
    // Your code here
}, 10, 2);

// After webhook response
add_filter('cf7cs_webhook_response', function($response, $form_id) {
    // Modify response
    return $response;
}, 10, 2);
```

---

## 🔒 Security

### Input Sanitization
- All form data: `sanitize_text_field()`
- URLs: `esc_url_raw()`
- Keys: `sanitize_key()`

### Output Escaping
- HTML output: `esc_html()`
- Attributes: `esc_attr()`
- URLs: `esc_url()`

### Security Features
- ✅ Nonce verification for admin actions
- ✅ Capability checks (`manage_options`)
- ✅ Direct file access prevention
- ✅ SQL injection protection (using WP APIs)
- ✅ XSS prevention (output escaping)
- ✅ CSRF protection (nonces)

### Best Practices
1. Always use HTTPS for webhook URLs
2. Keep webhook URL private
3. Regularly review logs for suspicious activity
4. Update WordPress, PHP, and plugins regularly
5. Use strong passwords for WordPress admin

---

## 🐛 Troubleshooting

### Common Issues

#### No Data in Google Sheets
**Solutions:**
1. Check Logs page for error messages
2. Verify webhook URL is correct
3. Ensure Google Apps Script is deployed as "Anyone"
4. Test the Google Apps Script directly

#### HTTP Error 403
**Cause:** Script not set to "Anyone" access
**Solution:** Re-deploy with correct access settings

#### HTTP Error 404
**Cause:** Invalid webhook URL
**Solution:** Copy the correct URL from Google Apps Script

#### Redirect Not Working
**Cause:** Various reasons
**Solutions:**
1. Check that redirect URL is valid
2. Verify webhook succeeded (check logs)
3. Clear browser cache
4. Test without caching plugins

For more troubleshooting, see [INSTALLATION.md](INSTALLATION.md#troubleshooting)

---

## 👨‍💻 Development

### Development Setup

```bash
# Clone or download the plugin
cd /wp-content/plugins/
git clone [repository-url] cf7-connector-sheet

# Enable WordPress debug mode
# Edit wp-config.php:
define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);
```

### Coding Standards

This plugin follows:
- WordPress PHP Coding Standards
- WordPress JavaScript Coding Standards
- WordPress Accessibility Standards

### Testing

Run through the [TESTING-CHECKLIST.md](TESTING-CHECKLIST.md) before deployment.

Key test areas:
- Form submission flows
- Error handling
- Security validation
- Cross-browser compatibility
- WordPress version compatibility

### File Modification

**Core Files:**
- `cf7-connector-sheet.php` - Main plugin initialization
- `includes/webhook-sender.php` - HTTP request logic
- `includes/cf7-hooks.php` - CF7 integration

**Admin Files:**
- `includes/admin-settings.php` - Settings interface
- `includes/admin-menu.php` - Menu and logs page

**Utilities:**
- `includes/helpers.php` - Helper functions
- `includes/logger.php` - Logging system

---

## 🤝 Contributing

Contributions are welcome!

### How to Contribute

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Test thoroughly
5. Submit a pull request

### Guidelines

- Follow WordPress coding standards
- Add comments for complex logic
- Update documentation
- Test all changes
- Maintain backward compatibility

---

## 📄 License

This plugin is licensed under the GPLv2 or later.

```
This program is free software; you can redistribute it and/or modify
it under the terms of the GNU General Public License as published by
the Free Software Foundation; either version 2 of the License, or
(at your option) any later version.

This program is distributed in the hope that it will be useful,
but WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
GNU General Public License for more details.
```

---

## 📞 Support

- **Documentation:** See included markdown files
- **Issues:** Check logs page for error details
- **Community:** WordPress.org support forums

---

## 🎯 Roadmap

Future enhancements may include:
- [ ] Multiple form support
- [ ] Column ordering configuration
- [ ] Field mapping interface
- [ ] Conditional logic support
- [ ] Email notifications from plugin
- [ ] Export logs feature
- [ ] Dashboard widgets
- [ ] Multisite support

---

## 🙏 Credits

Developed for the WordPress community with best practices in mind.

**Technologies Used:**
- WordPress Plugin API
- Contact Form 7 hooks
- Google Apps Script
- wp_remote_post() for HTTP requests

---

## 📊 Stats

- **Total Files:** 14
- **PHP Files:** 8
- **Lines of Code:** ~2,000+
- **WordPress APIs Used:** 15+
- **Security Checks:** 20+

---

**Made with ❤️ for WordPress**

Version 1.0.0 | January 2024
