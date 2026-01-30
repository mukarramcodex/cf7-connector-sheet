<?php
/**
 * Logger
 * 
 * @package CF7ConnectorSheet
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Log webhook activity
 *
 * @param int $form_id Form ID
 * @param string $status Status (success/failed)
 * @param int $http_code HTTP response code
 * @param string $message Log message
 * @param string $redirect_status Redirect status
 */
function cf7cs_log_activity($form_id, $status, $http_code, $message, $redirect_status = 'N/A') {
    // Check if logging is enabled
    if (get_option('cf7cs_enable_logs', '1') !== '1') {
        return;
    }
    
    // Get current logs
    $logs = get_option('cf7cs_logs', array());
    
    // Create log entry
    $log_entry = array(
        'timestamp' => current_time('Y-m-d H:i:s'),
        'form_id' => $form_id,
        'status' => $status,
        'http_code' => $http_code,
        'message' => $message,
        'redirect_status' => $redirect_status
    );
    
    // Add to logs
    $logs[] = $log_entry;
    
    // Keep only last 500 logs to prevent database bloat
    if (count($logs) > 500) {
        $logs = array_slice($logs, -500);
    }
    
    // Update logs
    update_option('cf7cs_logs', $logs);
}

/**
 * Get all logs
 *
 * @return array Array of log entries
 */
function cf7cs_get_logs() {
    return get_option('cf7cs_logs', array());
}

/**
 * Clear all logs
 */
function cf7cs_clear_logs() {
    update_option('cf7cs_logs', array());
}

/**
 * Get log statistics
 *
 * @return array Statistics array
 */
function cf7cs_get_log_stats() {
    $logs = cf7cs_get_logs();
    $total = count($logs);
    $success = 0;
    $failed = 0;
    
    foreach ($logs as $log) {
        if ($log['status'] === 'success') {
            $success++;
        } else {
            $failed++;
        }
    }
    
    return array(
        'total' => $total,
        'success' => $success,
        'failed' => $failed,
        'success_rate' => $total > 0 ? round(($success / $total) * 100, 2) : 0
    );
}
