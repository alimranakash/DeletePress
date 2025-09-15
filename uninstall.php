<?php
/**
 * DeleteBulk Uninstall Script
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

// Define DeleteBulk options to delete
$deletable_options = [
    'deletebulk_version',
    'deletebulk_install_time',
    'deletebulk_basic',
    'deletebulk_tools',
    'deletebulk_activity_log',
    'deletebulk_settings',
    'deletebulk_stats_cache',
];

// Delete all DeleteBulk options
foreach ( $deletable_options as $option ) {
    delete_option( $option );

    // Also delete from multisite if applicable
    if ( is_multisite() ) {
        delete_site_option( $option );
    }
}

// Clean up any transients
global $wpdb;

// Delete DeleteBulk transients
$wpdb->query(
    $wpdb->prepare(
        "DELETE FROM {$wpdb->options} WHERE option_name LIKE %s OR option_name LIKE %s",
        '_transient_deletebulk_%',
        '_transient_timeout_deletebulk_%'
    )
);

// Delete multisite transients if applicable
if ( is_multisite() ) {
    $wpdb->query(
        $wpdb->prepare(
            "DELETE FROM {$wpdb->sitemeta} WHERE meta_key LIKE %s OR meta_key LIKE %s",
            '_site_transient_deletebulk_%',
            '_site_transient_timeout_deletebulk_%'
        )
    );
}

// Clean up any user meta related to DeleteBulk
$wpdb->query(
    $wpdb->prepare(
        "DELETE FROM {$wpdb->usermeta} WHERE meta_key LIKE %s",
        'deletebulk_%'
    )
);

// Remove any scheduled cron jobs
wp_clear_scheduled_hook( 'deletebulk_cleanup_cron' );
wp_clear_scheduled_hook( 'deletebulk_stats_update' );

// Clear any cached data
if ( function_exists( 'wp_cache_flush' ) ) {
    wp_cache_flush();
}

// Log the uninstall (optional, for debugging)
if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
    error_log( 'DeleteBulk plugin has been uninstalled and all data cleaned up.' );
}