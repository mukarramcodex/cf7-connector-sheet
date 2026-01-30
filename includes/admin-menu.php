<?php
/**
 * Admin Menu
 * 
 * @package CF7ConnectorSheet
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Register admin menu
 */
function cf7cs_register_admin_menu() {
    add_menu_page(
        __('CF 7 Connector Sheet', 'cf7-connector-sheet'),
        __('CF 7 Connector Sheet', 'cf7-connector-sheet'),
        'manage_options',
        'cf7-connector-sheet',
        'cf7cs_render_settings_page',
        'dashicons-networking',
        80
    );
    
    // Add submenu for logs
    add_submenu_page(
        'cf7-connector-sheet',
        __('Logs', 'cf7-connector-sheet'),
        __('Logs', 'cf7-connector-sheet'),
        'manage_options',
        'cf7-connector-sheet-logs',
        'cf7cs_render_logs_page'
    );
}
add_action('admin_menu', 'cf7cs_register_admin_menu');

/**
 * Render logs page
 */
function cf7cs_render_logs_page() {
    // Handle clear logs action
    if (isset($_POST['cf7cs_clear_logs']) && check_admin_referer('cf7cs_clear_logs_action', 'cf7cs_clear_logs_nonce')) {
        update_option('cf7cs_logs', array());
        echo '<div class="notice notice-success"><p>' . esc_html__('Logs cleared successfully.', 'cf7-connector-sheet') . '</p></div>';
    }
    
    $logs = get_option('cf7cs_logs', array());
    $logs = array_reverse($logs); // Show newest first
    
    // Pagination
    $per_page = 20;
    $current_page = isset($_GET['paged']) ? max(1, intval($_GET['paged'])) : 1;
    $total_logs = count($logs);
    $total_pages = ceil($total_logs / $per_page);
    $offset = ($current_page - 1) * $per_page;
    $logs_to_display = array_slice($logs, $offset, $per_page);
    
    ?>
    <div class="wrap">
        <h1><?php esc_html_e('CF 7 Connector Sheet - Logs', 'cf7-connector-sheet'); ?></h1>
        
        <div class="cf7cs-logs-header" style="margin: 20px 0; display: flex; justify-content: space-between; align-items: center;">
            <p><?php printf(esc_html__('Total Logs: %d', 'cf7-connector-sheet'), $total_logs); ?></p>
            
            <form method="post" onsubmit="return confirm('<?php esc_attr_e('Are you sure you want to clear all logs?', 'cf7-connector-sheet'); ?>');">
                <?php wp_nonce_field('cf7cs_clear_logs_action', 'cf7cs_clear_logs_nonce'); ?>
                <input type="submit" name="cf7cs_clear_logs" class="button button-secondary" value="<?php esc_attr_e('Clear All Logs', 'cf7-connector-sheet'); ?>">
            </form>
        </div>
        
        <?php if (empty($logs_to_display)) : ?>
            <div class="notice notice-info">
                <p><?php esc_html_e('No logs found.', 'cf7-connector-sheet'); ?></p>
            </div>
        <?php else : ?>
            <table class="wp-list-table widefat fixed striped">
                <thead>
                    <tr>
                        <th><?php esc_html_e('Timestamp', 'cf7-connector-sheet'); ?></th>
                        <th><?php esc_html_e('Form ID', 'cf7-connector-sheet'); ?></th>
                        <th><?php esc_html_e('Status', 'cf7-connector-sheet'); ?></th>
                        <th><?php esc_html_e('HTTP Code', 'cf7-connector-sheet'); ?></th>
                        <th><?php esc_html_e('Message', 'cf7-connector-sheet'); ?></th>
                        <th><?php esc_html_e('Redirect', 'cf7-connector-sheet'); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($logs_to_display as $log) : ?>
                        <tr>
                            <td><?php echo esc_html(cf7cs_format_timestamp($log['timestamp'])); ?></td>
                            <td><?php echo esc_html($log['form_id']); ?></td>
                            <td><?php echo cf7cs_get_status_badge($log['status']); ?></td>
                            <td><?php echo esc_html($log['http_code']); ?></td>
                            <td><?php echo esc_html($log['message']); ?></td>
                            <td><?php echo esc_html($log['redirect_status']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            
            <?php if ($total_pages > 1) : ?>
                <div class="tablenav bottom">
                    <div class="tablenav-pages">
                        <?php
                        echo paginate_links(array(
                            'base' => add_query_arg('paged', '%#%'),
                            'format' => '',
                            'prev_text' => __('&laquo;'),
                            'next_text' => __('&raquo;'),
                            'total' => $total_pages,
                            'current' => $current_page
                        ));
                        ?>
                    </div>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
    <?php
}

/**
 * Enqueue admin styles
 */
function cf7cs_enqueue_admin_styles($hook) {
    if (strpos($hook, 'cf7-connector-sheet') === false) {
        return;
    }
    
    wp_enqueue_style('cf7cs-admin', CF7CS_URL . 'assets/admin.css', array(), CF7CS_VERSION);
}
add_action('admin_enqueue_scripts', 'cf7cs_enqueue_admin_styles');
