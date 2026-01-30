=== CF 7 Connector Sheet ===
Contributors: yourname
Tags: contact form 7, google sheets, webhook, form integration, cf7
Requires at least: 5.8
Tested up to: 6.9
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Connect Contact Form 7 to Google Sheets using Google Apps Script webhook with dynamic configuration, logging, and redirection.

== Description ==

CF 7 Connector Sheet seamlessly connects your Contact Form 7 submissions to Google Sheets using a Google Apps Script webhook. This plugin provides a simple, reliable way to store form submissions in Google Sheets without requiring complex OAuth authentication.

= Features =

* **Easy Integration**: Connect any Contact Form 7 form to Google Sheets with just a few clicks
* **Dynamic Sheet Management**: Automatically create and manage Google Sheets
* **Custom Redirection**: Redirect users to a custom Thank You page after successful submission
* **Comprehensive Logging**: Track all submissions with detailed logs in WordPress admin
* **Flexible Configuration**: Configure timeout, sheet names, and more
* **Secure**: All data is sanitized and validated before sending
* **No OAuth Required**: Uses Google Apps Script webhook for simple setup
* **Future-Proof**: Built with modern WordPress APIs for long-term compatibility

= How It Works =

1. Create a Google Apps Script web app that receives form data
2. Configure the plugin with your webhook URL and form settings
3. When a form is submitted, data is automatically sent to your Google Sheet
4. Optionally redirect users to a thank you page
5. Monitor all activity in the built-in logs viewer

= Requirements =

* WordPress 5.8 or higher
* PHP 7.4 or higher
* Contact Form 7 plugin
* Google Apps Script webhook endpoint

= Use Cases =

* Lead generation and CRM integration
* Customer feedback collection
* Event registrations
* Newsletter signups
* Contact form submissions
* Survey responses
* Any form data that needs to be stored in Google Sheets

== Installation ==

= Automatic Installation =

1. Log in to your WordPress admin panel
2. Navigate to Plugins > Add New
3. Search for "CF 7 Connector Sheet"
4. Click "Install Now" and then "Activate"

= Manual Installation =

1. Download the plugin zip file
2. Extract the zip file
3. Upload the `cf7-connector-sheet` folder to `/wp-content/plugins/`
4. Activate the plugin through the 'Plugins' menu in WordPress

= Setup =

1. Create a Google Apps Script web app with the webhook endpoint
2. Deploy the script and copy the web app URL
3. In WordPress admin, go to CF 7 Connector Sheet > Settings
4. Paste your webhook URL
5. Select your Contact Form 7 form
6. Configure the Google Sheet name and other settings
7. Save settings and test your form!

== Frequently Asked Questions ==

= Do I need a Google API key? =

No! This plugin uses Google Apps Script webhooks, which don't require OAuth authentication or API keys.

= Which Contact Form 7 version is supported? =

The plugin is compatible with Contact Form 7 5.0 and higher.

= Can I connect multiple forms? =

Currently, the plugin supports one form at a time. Future versions may support multiple forms.

= Where are the logs stored? =

Logs are stored in the WordPress options table. You can view and clear them from the Logs page in admin.

= What happens if the webhook fails? =

The submission will be logged as failed, and users won't be redirected. You can check the logs for error details.

= Can I customize the sheet name? =

Yes! You can specify any sheet name in the settings. The sheet will be auto-created if it doesn't exist.

= Is the data secure? =

Yes. All data is sanitized before sending, and the connection uses HTTPS. Always use secure webhook URLs.

= What data is sent to Google Sheets? =

All Contact Form 7 fields are sent, along with form ID, form name, submission timestamp, and sheet name.

== Screenshots ==

1. Main settings page
2. Logs viewer with detailed submission tracking
3. Form submission flow diagram
4. Google Sheets integration example

== Changelog ==

= 1.0.0 =
* Initial release
* Contact Form 7 integration
* Google Apps Script webhook support
* Dynamic sheet name configuration
* Custom redirect URL
* Comprehensive logging system
* Admin settings interface
* Security and validation

== Upgrade Notice ==

= 1.0.0 =
Initial release of CF 7 Connector Sheet.

== Additional Information ==

= Support =

For support, please visit the plugin's support forum or contact the developer.

= Contributing =

This plugin is open source. Contributions are welcome!

= Privacy =

This plugin sends form data to Google Apps Script webhooks. Please ensure your privacy policy reflects this data processing.

== Credits ==

Developed with ❤️ for the WordPress community.
