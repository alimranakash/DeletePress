<?php
/**
 * DeletePress Uninstall Script
 *
 * Perform cleanup when the plugin is being uninstalled
 */

// If uninstall is not called, exit
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
    exit;
}

// Only run uninstall if user has proper permissions
if ( ! current_user_can( 'activate_plugins' ) ) {
    exit;
}

// Define DeletePress options to delete
$deletable_options = [
    'deletepress_version',
    'deletepress_install_time',
    'deletepress_basic',
    'deletepress_tools',
    'deletepress_activity_log',
    'deletepress_settings',
    'deletepress_stats_cache',
];

// Delete all DeletePress options
foreach ( $deletable_options as $option ) {
    delete_option( $option );

    // Also delete from multisite if applicable
    if ( is_multisite() ) {
        delete_site_option( $option );
    }
}

// Clean up any transients
global $wpdb;

// Delete DeletePress transients
$wpdb->query(
    $wpdb->prepare(
        "DELETE FROM {$wpdb->options} WHERE option_name LIKE %s OR option_name LIKE %s",
        '_transient_deletepress_%',
        '_transient_timeout_deletepress_%'
    )
);

// Delete multisite transients if applicable
if ( is_multisite() ) {
    $wpdb->query(
        $wpdb->prepare(
            "DELETE FROM {$wpdb->sitemeta} WHERE meta_key LIKE %s OR meta_key LIKE %s",
            '_site_transient_deletepress_%',
            '_site_transient_timeout_deletepress_%'
        )
    );
}

// Clean up any user meta related to DeletePress
$wpdb->query(
    $wpdb->prepare(
        "DELETE FROM {$wpdb->usermeta} WHERE meta_key LIKE %s",
        'deletepress_%'
    )
);

// Remove any scheduled cron jobs
wp_clear_scheduled_hook( 'deletepress_cleanup_cron' );
wp_clear_scheduled_hook( 'deletepress_stats_update' );

// Clear any cached data
if ( function_exists( 'wp_cache_flush' ) ) {
    wp_cache_flush();
}

// Log the uninstall (optional, for debugging)
if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
    error_log( 'DeletePress plugin has been uninstalled and all data cleaned up.' );
}