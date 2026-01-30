<?php
/**
 * Uninstall Handler
 * 
 * Fired when the plugin is uninstalled.
 * 
 * @package CF7ConnectorSheet
 */

// If uninstall not called from WordPress, exit
if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

// Delete plugin options
delete_option('cf7cs_form_id');
delete_option('cf7cs_webhook_url');
delete_option('cf7cs_sheet_name');
delete_option('cf7cs_redirect_url');
delete_option('cf7cs_enable_logs');
delete_option('cf7cs_timeout');

// Delete logs
delete_option('cf7cs_logs');

// Delete transients
global $wpdb;
$wpdb->query("DELETE FROM {$wpdb->options} WHERE option_name LIKE '%cf7cs_webhook_success_%'");

// Clear any cached data
wp_cache_flush();
