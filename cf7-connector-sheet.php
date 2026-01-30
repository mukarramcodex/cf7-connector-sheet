<?php
/**
 * Plugin Name: CF 7 Connector Sheet
 * Plugin URI: https://example.com/cf7-connector-sheet
 * Description: Connects Contact Form 7 to Google Sheets using Google Apps Script webhook with dynamic configuration, logging, and redirection.
 * Version: 1.0.0
 * Author: Dev Innovations Pakistan
 * Author URI: https://devinnovations.pk
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: cf7-connector-sheet
 * Domain Path: /languages
 * Requires at least: 5.8
 * Requires PHP: 7.4
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Define plugin constants
define('CF7CS_VERSION', '1.0.0');
define('CF7CS_PATH', plugin_dir_path(__FILE__));
define('CF7CS_URL', plugin_dir_url(__FILE__));

// Load dependencies
require_once CF7CS_PATH . 'includes/helpers.php';
require_once CF7CS_PATH . 'includes/logger.php';
require_once CF7CS_PATH . 'includes/webhook-sender.php';
require_once CF7CS_PATH . 'includes/cf7-hooks.php';

// Load admin functionality
if (is_admin()) {
    require_once CF7CS_PATH . 'includes/admin-menu.php';
    require_once CF7CS_PATH . 'includes/admin-settings.php';
}

/**
 * Activation hook
 */
function cf7cs_activate() {
    // Set default options
    add_option('cf7cs_form_id', '');
    add_option('cf7cs_webhook_url', '');
    add_option('cf7cs_sheet_name', 'Website Leads');
    add_option('cf7cs_redirect_url', '');
    add_option('cf7cs_enable_logs', '1');
    add_option('cf7cs_timeout', '30');
    add_option('cf7cs_logs', array());
    
    // Flush rewrite rules
    flush_rewrite_rules();
}
register_activation_hook(__FILE__, 'cf7cs_activate');

/**
 * Deactivation hook
 */
function cf7cs_deactivate() {
    // Flush rewrite rules
    flush_rewrite_rules();
}
register_deactivation_hook(__FILE__, 'cf7cs_deactivate');

/**
 * Load plugin textdomain
 */
function cf7cs_load_textdomain() {
    load_plugin_textdomain('cf7-connector-sheet', false, dirname(plugin_basename(__FILE__)) . '/languages');
}
add_action('plugins_loaded', 'cf7cs_load_textdomain');

/**
 * Check if Contact Form 7 is active
 */
function cf7cs_check_cf7_dependency() {
    if (!class_exists('WPCF7')) {
        add_action('admin_notices', 'cf7cs_cf7_missing_notice');
    }
}
add_action('admin_init', 'cf7cs_check_cf7_dependency');

/**
 * Display admin notice if CF7 is not active
 */
function cf7cs_cf7_missing_notice() {
    ?>
    <div class="notice notice-error">
        <p><?php esc_html_e('CF 7 Connector Sheet requires Contact Form 7 to be installed and activated.', 'cf7-connector-sheet'); ?></p>
    </div>
    <?php
}
