<?php
/**
 * Helper Functions
 * 
 * @package CF7ConnectorSheet
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Sanitize settings array
 *
 * @param array $input Settings input
 * @return array Sanitized settings
 */
function cf7cs_sanitize_settings($input) {
    $sanitized = array();
    
    if (isset($input['cf7cs_form_id'])) {
        $sanitized['cf7cs_form_id'] = sanitize_text_field($input['cf7cs_form_id']);
    }
    
    if (isset($input['cf7cs_webhook_url'])) {
        $sanitized['cf7cs_webhook_url'] = esc_url_raw($input['cf7cs_webhook_url']);
    }
    
    if (isset($input['cf7cs_sheet_name'])) {
        $sanitized['cf7cs_sheet_name'] = sanitize_text_field($input['cf7cs_sheet_name']);
    }
    
    if (isset($input['cf7cs_redirect_url'])) {
        $sanitized['cf7cs_redirect_url'] = esc_url_raw($input['cf7cs_redirect_url']);
    }
    
    if (isset($input['cf7cs_enable_logs'])) {
        $sanitized['cf7cs_enable_logs'] = '1';
    } else {
        $sanitized['cf7cs_enable_logs'] = '0';
    }
    
    if (isset($input['cf7cs_timeout'])) {
        $timeout = intval($input['cf7cs_timeout']);
        $sanitized['cf7cs_timeout'] = ($timeout > 0 && $timeout <= 300) ? $timeout : 30;
    }
    
    return $sanitized;
}

/**
 * Validate webhook URL
 *
 * @param string $url URL to validate
 * @return bool True if valid
 */
function cf7cs_validate_webhook_url($url) {
    if (empty($url)) {
        return false;
    }
    
    // Check if it's a valid URL
    if (!filter_var($url, FILTER_VALIDATE_URL)) {
        return false;
    }
    
    // Check if it starts with https (Google Apps Script requirement)
    if (strpos($url, 'https://') !== 0) {
        return false;
    }
    
    return true;
}

/**
 * Get all Contact Form 7 forms
 *
 * @return array Array of form ID => title
 */
function cf7cs_get_cf7_forms() {
    $forms = array();
    
    if (!class_exists('WPCF7')) {
        return $forms;
    }
    
    $cf7_forms = get_posts(array(
        'post_type' => 'wpcf7_contact_form',
        'numberposts' => -1,
        'orderby' => 'title',
        'order' => 'ASC'
    ));
    
    foreach ($cf7_forms as $form) {
        $forms[$form->ID] = $form->post_title;
    }
    
    return $forms;
}

/**
 * Format timestamp for display
 *
 * @param string $timestamp Timestamp
 * @return string Formatted date/time
 */
function cf7cs_format_timestamp($timestamp) {
    return date_i18n(get_option('date_format') . ' ' . get_option('time_format'), strtotime($timestamp));
}

/**
 * Get status badge HTML
 *
 * @param string $status Status (success/failed)
 * @return string HTML badge
 */
function cf7cs_get_status_badge($status) {
    $class = ($status === 'success') ? 'success' : 'error';
    $text = ($status === 'success') ? __('Success', 'cf7-connector-sheet') : __('Failed', 'cf7-connector-sheet');
    
    return sprintf(
        '<span class="cf7cs-status-badge cf7cs-status-%s">%s</span>',
        esc_attr($class),
        esc_html($text)
    );
}
