<?php
/**
 * Contact Form 7 Hooks
 * 
 * @package CF7ConnectorSheet
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Handle successful form submission
 *
 * @param WPCF7_ContactForm $contact_form CF7 contact form object
 */
function cf7cs_on_success($contact_form) {
    // Check if CF7 is active
    if (!class_exists('WPCF7')) {
        return;
    }
    
    // Get configured form ID
    $configured_form_id = get_option('cf7cs_form_id', '');
    
    // Get current form ID
    $current_form_id = $contact_form->id();
    
    // Only process if this is the configured form
    if (empty($configured_form_id) || $configured_form_id != $current_form_id) {
        return;
    }
    
    // Get form data
    $submission = WPCF7_Submission::get_instance();
    
    if (!$submission) {
        cf7cs_log_activity(
            $current_form_id,
            'failed',
            0,
            __('No submission data available', 'cf7-connector-sheet'),
            'N/A'
        );
        return;
    }
    
    // Get posted data
    $posted_data = $submission->get_posted_data();
    
    // Get form name
    $form_name = $contact_form->title();
    
    // Send to webhook
    $result = cf7cs_send_to_webhook($current_form_id, $form_name, $posted_data);
    
    // Determine redirect status
    $redirect_url = get_option('cf7cs_redirect_url', '');
    $redirect_status = 'N/A';
    
    if (!empty($redirect_url) && $result['status'] === 'success') {
        $redirect_status = __('Enabled', 'cf7-connector-sheet');
    } elseif (!empty($redirect_url) && $result['status'] === 'failed') {
        $redirect_status = __('Skipped (webhook failed)', 'cf7-connector-sheet');
    }
    
    // Log the activity
    cf7cs_log_activity(
        $current_form_id,
        $result['status'],
        $result['http_code'],
        $result['message'],
        $redirect_status
    );
    
    // Store result for redirect handler
    if ($result['status'] === 'success') {
        set_transient('cf7cs_webhook_success_' . $current_form_id, true, 60);
    }
}
add_action('wpcf7_mail_sent', 'cf7cs_on_success', 10, 1);

/**
 * Handle failed form submission
 *
 * @param WPCF7_ContactForm $contact_form CF7 contact form object
 */
function cf7cs_on_failure($contact_form) {
    // Check if CF7 is active
    if (!class_exists('WPCF7')) {
        return;
    }
    
    // Get configured form ID
    $configured_form_id = get_option('cf7cs_form_id', '');
    
    // Get current form ID
    $current_form_id = $contact_form->id();
    
    // Only process if this is the configured form
    if (empty($configured_form_id) || $configured_form_id != $current_form_id) {
        return;
    }
    
    // Log the mail failure
    cf7cs_log_activity(
        $current_form_id,
        'failed',
        0,
        __('Contact Form 7 mail sending failed', 'cf7-connector-sheet'),
        'N/A'
    );
}
add_action('wpcf7_mail_failed', 'cf7cs_on_failure', 10, 1);

/**
 * Handle form submission redirect
 *
 * @param array $response AJAX response
 * @param WPCF7_ContactForm $contact_form CF7 contact form object
 * @return array Modified response
 */
function cf7cs_redirect($response, $contact_form) {
    // Check if CF7 is active
    if (!class_exists('WPCF7')) {
        return $response;
    }
    
    // Get configured form ID
    $configured_form_id = get_option('cf7cs_form_id', '');
    
    // Get current form ID
    $current_form_id = $contact_form->id();
    
    // Only process if this is the configured form
    if (empty($configured_form_id) || $configured_form_id != $current_form_id) {
        return $response;
    }
    
    // Get redirect URL
    $redirect_url = get_option('cf7cs_redirect_url', '');
    
    // Only redirect if URL is set and webhook was successful
    if (empty($redirect_url)) {
        return $response;
    }
    
    // Check if webhook was successful
    $webhook_success = get_transient('cf7cs_webhook_success_' . $current_form_id);
    
    if (!$webhook_success) {
        return $response;
    }
    
    // Clean up transient
    delete_transient('cf7cs_webhook_success_' . $current_form_id);
    
    // Validate redirect URL
    if (!filter_var($redirect_url, FILTER_VALIDATE_URL)) {
        return $response;
    }
    
    // Add redirect URL to response
    $response['status'] = 'mail_sent';
    $response['message'] = $contact_form->message('mail_sent_ok');
    
    // Set redirect URL - CF7 5.0+ handles this automatically
    if (function_exists('wpcf7_redirect_url')) {
        $response['redirect'] = esc_url_raw($redirect_url);
    } else {
        // Fallback for older CF7 versions
        $response['redirect'] = esc_url_raw($redirect_url);
    }
    
    return $response;
}
add_filter('wpcf7_ajax_json_echo', 'cf7cs_redirect', 10, 2);

/**
 * Alternative redirect handler (fallback)
 * Some CF7 versions use different hooks
 */
function cf7cs_redirect_alternative($contact_form) {
    // Get configured form ID
    $configured_form_id = get_option('cf7cs_form_id', '');
    
    // Get current form ID
    $current_form_id = $contact_form->id();
    
    // Only process if this is the configured form
    if (empty($configured_form_id) || $configured_form_id != $current_form_id) {
        return;
    }
    
    // Get redirect URL
    $redirect_url = get_option('cf7cs_redirect_url', '');
    
    if (empty($redirect_url)) {
        return;
    }
    
    // Check if webhook was successful
    $webhook_success = get_transient('cf7cs_webhook_success_' . $current_form_id);
    
    if ($webhook_success) {
        delete_transient('cf7cs_webhook_success_' . $current_form_id);
        
        if (filter_var($redirect_url, FILTER_VALIDATE_URL)) {
            wp_redirect(esc_url_raw($redirect_url));
            exit;
        }
    }
}
add_action('wpcf7_mail_sent', 'cf7cs_redirect_alternative', 20, 1);

/**
 * Add custom JavaScript for redirect handling (CF7 5.0+)
 */
function cf7cs_redirect_script() {
    // Only load on pages with CF7 forms
    if (!function_exists('wpcf7_enqueue_scripts')) {
        return;
    }
    
    $configured_form_id = get_option('cf7cs_form_id', '');
    $redirect_url = get_option('cf7cs_redirect_url', '');
    
    if (empty($configured_form_id) || empty($redirect_url)) {
        return;
    }
    
    ?>
    <script type="text/javascript">
    document.addEventListener('wpcf7mailsent', function(event) {
        if ('<?php echo esc_js($configured_form_id); ?>' == event.detail.contactFormId) {
            var redirectUrl = '<?php echo esc_js($redirect_url); ?>';
            if (redirectUrl) {
                window.location.href = redirectUrl;
            }
        }
    }, false);
    </script>
    <?php
}
add_action('wp_footer', 'cf7cs_redirect_script');
