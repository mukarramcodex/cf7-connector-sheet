<?php
/**
 * Admin Settings
 * 
 * @package CF7ConnectorSheet
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Register settings
 */
function cf7cs_register_settings() {
    register_setting('cf7cs_settings_group', 'cf7cs_form_id', array(
        'type' => 'string',
        'sanitize_callback' => 'sanitize_text_field',
        'default' => ''
    ));
    
    register_setting('cf7cs_settings_group', 'cf7cs_webhook_url', array(
        'type' => 'string',
        'sanitize_callback' => 'esc_url_raw',
        'default' => ''
    ));
    
    register_setting('cf7cs_settings_group', 'cf7cs_sheet_name', array(
        'type' => 'string',
        'sanitize_callback' => 'sanitize_text_field',
        'default' => 'Website Leads'
    ));
    
    register_setting('cf7cs_settings_group', 'cf7cs_redirect_url', array(
        'type' => 'string',
        'sanitize_callback' => 'esc_url_raw',
        'default' => ''
    ));
    
    register_setting('cf7cs_settings_group', 'cf7cs_enable_logs', array(
        'type' => 'string',
        'sanitize_callback' => 'sanitize_text_field',
        'default' => '1'
    ));
    
    register_setting('cf7cs_settings_group', 'cf7cs_timeout', array(
        'type' => 'integer',
        'sanitize_callback' => 'absint',
        'default' => 30
    ));
    
    // Add settings sections
    add_settings_section(
        'cf7cs_main_section',
        __('Main Settings', 'cf7-connector-sheet'),
        'cf7cs_main_section_callback',
        'cf7-connector-sheet'
    );
    
    add_settings_section(
        'cf7cs_advanced_section',
        __('Advanced Settings', 'cf7-connector-sheet'),
        'cf7cs_advanced_section_callback',
        'cf7-connector-sheet'
    );
    
    // Add settings fields
    add_settings_field(
        'cf7cs_form_id',
        __('Contact Form 7 ID', 'cf7-connector-sheet'),
        'cf7cs_form_id_callback',
        'cf7-connector-sheet',
        'cf7cs_main_section'
    );
    
    add_settings_field(
        'cf7cs_webhook_url',
        __('Google Apps Script Webhook URL', 'cf7-connector-sheet'),
        'cf7cs_webhook_url_callback',
        'cf7-connector-sheet',
        'cf7cs_main_section'
    );
    
    add_settings_field(
        'cf7cs_sheet_name',
        __('Google Sheet Name', 'cf7-connector-sheet'),
        'cf7cs_sheet_name_callback',
        'cf7-connector-sheet',
        'cf7cs_main_section'
    );
    
    add_settings_field(
        'cf7cs_redirect_url',
        __('Thank You Page URL', 'cf7-connector-sheet'),
        'cf7cs_redirect_url_callback',
        'cf7-connector-sheet',
        'cf7cs_main_section'
    );
    
    add_settings_field(
        'cf7cs_enable_logs',
        __('Enable Logging', 'cf7-connector-sheet'),
        'cf7cs_enable_logs_callback',
        'cf7-connector-sheet',
        'cf7cs_advanced_section'
    );
    
    add_settings_field(
        'cf7cs_timeout',
        __('Request Timeout (seconds)', 'cf7-connector-sheet'),
        'cf7cs_timeout_callback',
        'cf7-connector-sheet',
        'cf7cs_advanced_section'
    );
}
add_action('admin_init', 'cf7cs_register_settings');

/**
 * Main section callback
 */
function cf7cs_main_section_callback() {
    echo '<p>' . esc_html__('Configure the connection between Contact Form 7 and Google Sheets.', 'cf7-connector-sheet') . '</p>';
}

/**
 * Advanced section callback
 */
function cf7cs_advanced_section_callback() {
    echo '<p>' . esc_html__('Advanced configuration options.', 'cf7-connector-sheet') . '</p>';
}

/**
 * Form ID field callback
 */
function cf7cs_form_id_callback() {
    $value = get_option('cf7cs_form_id', '');
    $forms = cf7cs_get_cf7_forms();
    
    if (empty($forms)) {
        echo '<p class="description">' . esc_html__('No Contact Form 7 forms found. Please create a form first.', 'cf7-connector-sheet') . '</p>';
        return;
    }
    
    echo '<select name="cf7cs_form_id" id="cf7cs_form_id" class="regular-text">';
    echo '<option value="">' . esc_html__('Select a form', 'cf7-connector-sheet') . '</option>';
    
    foreach ($forms as $id => $title) {
        printf(
            '<option value="%s"%s>%s (ID: %s)</option>',
            esc_attr($id),
            selected($value, $id, false),
            esc_html($title),
            esc_html($id)
        );
    }
    
    echo '</select>';
    echo '<p class="description">' . esc_html__('Select the Contact Form 7 form to connect to Google Sheets.', 'cf7-connector-sheet') . '</p>';
}

/**
 * Webhook URL field callback
 */
function cf7cs_webhook_url_callback() {
    $value = get_option('cf7cs_webhook_url', '');
    
    printf(
        '<input type="url" name="cf7cs_webhook_url" id="cf7cs_webhook_url" value="%s" class="large-text" placeholder="https://script.google.com/macros/s/...">',
        esc_attr($value)
    );
    echo '<p class="description">' . esc_html__('Enter your Google Apps Script web app URL (must start with https://).', 'cf7-connector-sheet') . '</p>';
}

/**
 * Sheet name field callback
 */
function cf7cs_sheet_name_callback() {
    $value = get_option('cf7cs_sheet_name', 'Website Leads');
    
    printf(
        '<input type="text" name="cf7cs_sheet_name" id="cf7cs_sheet_name" value="%s" class="regular-text" placeholder="Website Leads">',
        esc_attr($value)
    );
    echo '<p class="description">' . esc_html__('The name of the sheet where data will be stored (will be auto-created if it doesn\'t exist).', 'cf7-connector-sheet') . '</p>';
}

/**
 * Redirect URL field callback
 */
function cf7cs_redirect_url_callback() {
    $value = get_option('cf7cs_redirect_url', '');
    
    printf(
        '<input type="url" name="cf7cs_redirect_url" id="cf7cs_redirect_url" value="%s" class="large-text" placeholder="https://example.com/thank-you">',
        esc_attr($value)
    );
    echo '<p class="description">' . esc_html__('URL to redirect users to after successful form submission (optional).', 'cf7-connector-sheet') . '</p>';
}

/**
 * Enable logs field callback
 */
function cf7cs_enable_logs_callback() {
    $value = get_option('cf7cs_enable_logs', '1');
    
    printf(
        '<label><input type="checkbox" name="cf7cs_enable_logs" id="cf7cs_enable_logs" value="1"%s> %s</label>',
        checked($value, '1', false),
        esc_html__('Enable logging of all form submissions and webhook responses', 'cf7-connector-sheet')
    );
}

/**
 * Timeout field callback
 */
function cf7cs_timeout_callback() {
    $value = get_option('cf7cs_timeout', 30);
    
    printf(
        '<input type="number" name="cf7cs_timeout" id="cf7cs_timeout" value="%s" min="5" max="300" class="small-text"> %s',
        esc_attr($value),
        esc_html__('seconds', 'cf7-connector-sheet')
    );
    echo '<p class="description">' . esc_html__('Maximum time to wait for webhook response (5-300 seconds).', 'cf7-connector-sheet') . '</p>';
}

/**
 * Render settings page
 */
function cf7cs_render_settings_page() {
    if (!current_user_can('manage_options')) {
        return;
    }
    
    // Check if settings were saved
    if (isset($_GET['settings-updated'])) {
        add_settings_error('cf7cs_messages', 'cf7cs_message', __('Settings Saved', 'cf7-connector-sheet'), 'updated');
    }
    
    settings_errors('cf7cs_messages');
    ?>
    <div class="wrap">
        <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
        
        <div class="cf7cs-settings-header" style="background: #fff; padding: 20px; margin: 20px 0; border-left: 4px solid #2271b1;">
            <h2><?php esc_html_e('Welcome to CF 7 Connector Sheet', 'cf7-connector-sheet'); ?></h2>
            <p><?php esc_html_e('Connect your Contact Form 7 forms to Google Sheets seamlessly. Follow these steps:', 'cf7-connector-sheet'); ?></p>
            <ol>
                <li><?php esc_html_e('Create a Google Apps Script web app with the webhook endpoint', 'cf7-connector-sheet'); ?></li>
                <li><?php esc_html_e('Copy the web app URL and paste it in the Webhook URL field below', 'cf7-connector-sheet'); ?></li>
                <li><?php esc_html_e('Select your Contact Form 7 form', 'cf7-connector-sheet'); ?></li>
                <li><?php esc_html_e('Configure the sheet name and other settings', 'cf7-connector-sheet'); ?></li>
                <li><?php esc_html_e('Save settings and test your form!', 'cf7-connector-sheet'); ?></li>
            </ol>
        </div>
        
        <form action="options.php" method="post">
            <?php
            settings_fields('cf7cs_settings_group');
            do_settings_sections('cf7-connector-sheet');
            submit_button(__('Save Settings', 'cf7-connector-sheet'));
            ?>
        </form>
        
        <div class="cf7cs-info-box" style="background: #f0f6fc; padding: 15px; margin: 20px 0; border-left: 4px solid #0073aa;">
            <h3><?php esc_html_e('Need Help?', 'cf7-connector-sheet'); ?></h3>
            <p><?php esc_html_e('Check the logs page to monitor form submissions and webhook responses.', 'cf7-connector-sheet'); ?></p>
            <p>
                <a href="<?php echo esc_url(admin_url('admin.php?page=cf7-connector-sheet-logs')); ?>" class="button button-secondary">
                    <?php esc_html_e('View Logs', 'cf7-connector-sheet'); ?>
                </a>
            </p>
        </div>
    </div>
    <?php
}
