<?php
/**
 * Webhook Sender
 * 
 * @package CF7ConnectorSheet
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Send data to Google Apps Script webhook
 *
 * @param int $form_id CF7 Form ID
 * @param string $form_name CF7 Form Name
 * @param array $form_data Submitted form data
 * @return array Result array with status, http_code, message
 */
function cf7cs_send_to_webhook($form_id, $form_name, $form_data) {
    // Get settings
    $webhook_url = get_option('cf7cs_webhook_url', '');
    $sheet_name = get_option('cf7cs_sheet_name', 'Website Leads');
    $timeout = absint(get_option('cf7cs_timeout', 30));
    
    // Validate webhook URL
    if (empty($webhook_url) || !cf7cs_validate_webhook_url($webhook_url)) {
        return array(
            'status' => 'failed',
            'http_code' => 0,
            'message' => __('Invalid or missing webhook URL', 'cf7-connector-sheet')
        );
    }
    
    // Build payload
    $payload = cf7cs_build_payload($form_id, $form_name, $form_data, $sheet_name);
    
    // Prepare request arguments
    $args = array(
        'timeout' => $timeout,
        'headers' => array(
            'Content-Type' => 'application/json',
        ),
        'body' => wp_json_encode($payload),
        'method' => 'POST',
        'data_format' => 'body'
    );
    
    // Send request
    $response = wp_remote_post($webhook_url, $args);
    
    // Handle response
    return cf7cs_process_response($response);
}

/**
 * Build payload for webhook
 *
 * @param int $form_id Form ID
 * @param string $form_name Form name
 * @param array $form_data Form data
 * @param string $sheet_name Sheet name
 * @return array Payload array
 */
function cf7cs_build_payload($form_id, $form_name, $form_data, $sheet_name) {
    // Start with required fields
    $payload = array(
        'form_id' => absint($form_id),
        'form_name' => sanitize_text_field($form_name),
        'submitted_at' => current_time('Y-m-d H:i:s'),
        'e_gs_SheetName' => sanitize_text_field($sheet_name)
    );
    
    // Add all form fields as flat key/value pairs
    foreach ($form_data as $key => $value) {
        // Sanitize key
        $sanitized_key = sanitize_key($key);
        
        // Handle arrays (like checkboxes)
        if (is_array($value)) {
            $sanitized_value = implode(', ', array_map('sanitize_text_field', $value));
        } else {
            $sanitized_value = sanitize_text_field($value);
        }
        
        // Add to payload
        $payload[$sanitized_key] = $sanitized_value;
    }
    
    return $payload;
}

/**
 * Process webhook response
 *
 * @param mixed $response WP HTTP response
 * @return array Result array
 */
function cf7cs_process_response($response) {
    // Check for WP errors
    if (is_wp_error($response)) {
        return array(
            'status' => 'failed',
            'http_code' => 0,
            'message' => sprintf(
                __('Connection error: %s', 'cf7-connector-sheet'),
                $response->get_error_message()
            )
        );
    }
    
    // Get response code
    $http_code = wp_remote_retrieve_response_code($response);
    $response_body = wp_remote_retrieve_body($response);
    
    // Check for success (200-299 range)
    if ($http_code >= 200 && $http_code < 300) {
        // Try to decode response
        $decoded = json_decode($response_body, true);
        
        // Check if Google Apps Script returned success
        if (is_array($decoded) && isset($decoded['result']) && $decoded['result'] === 'success') {
            return array(
                'status' => 'success',
                'http_code' => $http_code,
                'message' => __('Data sent successfully to Google Sheets', 'cf7-connector-sheet')
            );
        }
        
        // Success but no clear result
        return array(
            'status' => 'success',
            'http_code' => $http_code,
            'message' => __('Webhook responded successfully', 'cf7-connector-sheet')
        );
    }
    
    // Handle specific error codes
    $error_messages = array(
        400 => __('Bad request - invalid data format', 'cf7-connector-sheet'),
        401 => __('Unauthorized - check webhook permissions', 'cf7-connector-sheet'),
        403 => __('Forbidden - access denied', 'cf7-connector-sheet'),
        404 => __('Webhook URL not found', 'cf7-connector-sheet'),
        500 => __('Server error - Google Apps Script error', 'cf7-connector-sheet'),
        502 => __('Bad gateway - webhook timeout', 'cf7-connector-sheet'),
        503 => __('Service unavailable', 'cf7-connector-sheet'),
    );
    
    $message = isset($error_messages[$http_code]) 
        ? $error_messages[$http_code] 
        : sprintf(__('HTTP error: %d', 'cf7-connector-sheet'), $http_code);
    
    return array(
        'status' => 'failed',
        'http_code' => $http_code,
        'message' => $message
    );
}

/**
 * Test webhook connection
 *
 * @return array Test result
 */
function cf7cs_test_webhook() {
    $test_payload = array(
        'form_id' => 0,
        'form_name' => 'Test Connection',
        'submitted_at' => current_time('Y-m-d H:i:s'),
        'e_gs_SheetName' => get_option('cf7cs_sheet_name', 'Website Leads'),
        'test_field' => 'This is a test submission'
    );
    
    $webhook_url = get_option('cf7cs_webhook_url', '');
    $timeout = absint(get_option('cf7cs_timeout', 30));
    
    if (empty($webhook_url)) {
        return array(
            'status' => 'failed',
            'message' => __('No webhook URL configured', 'cf7-connector-sheet')
        );
    }
    
    $args = array(
        'timeout' => $timeout,
        'headers' => array(
            'Content-Type' => 'application/json',
        ),
        'body' => wp_json_encode($test_payload),
        'method' => 'POST',
        'data_format' => 'body'
    );
    
    $response = wp_remote_post($webhook_url, $args);
    
    return cf7cs_process_response($response);
}
