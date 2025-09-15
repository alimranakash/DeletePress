<?php
/**
 * DeleteBulk Dashboard Template
 *
 * @package DeleteBulk
 * @since 1.0.0
 */

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Get DeleteBulk-specific statistics
$total_posts = wp_count_posts()->publish;
$total_pages = wp_count_posts('page')->publish;
$total_media = wp_count_posts('attachment')->inherit;
$total_comments = wp_count_comments()->approved;
$trash_posts = wp_count_posts()->trash ?? 0;
$spam_comments = wp_count_comments()->spam ?? 0;

// Get DeleteBulk activity data
$recent_deletions = get_option('deletebulk_recent_deletions', []);
$storage_saved = get_option('deletebulk_storage_saved', 0);
$total_deletions = get_option('deletebulk_total_deletions', 0);
?>

<!-- Debug: Test if CSS is loading -->
<style>
.deletebulk-dashboard {
    background: #f0f8ff !important;
    border: 2px solid #ff0000 !important;
    padding: 20px !important;
}
.deletebulk-header {
    background: #e6ffe6 !important;
    border: 1px solid #00ff00 !important;
}
</style>

<div class="deletebulk-dashboard">
    <!-- Header -->
    <div class="deletebulk-header">
        <div class="deletebulk-header-content">
            <div class="deletebulk-logo">
                <div class="deletebulk-logo-icon">
                    <span class="dashicons dashicons-trash"></span>
                </div>
                <h1><?php esc_html_e('DeleteBulk Dashboard', 'deletebulk'); ?></h1>
            </div>
            <div class="deletebulk-header-actions">
                <div class="deletebulk-search">
                    <input type="text" placeholder="<?php esc_attr_e('Search...', 'deletebulk'); ?>" class="deletebulk-search-input">
                    <span class="dashicons dashicons-search deletebulk-search-icon"></span>
                </div>
                <div class="deletebulk-user-info">
                    <?php echo get_avatar(get_current_user_id(), 32); ?>
                    <span><?php echo esc_html(wp_get_current_user()->display_name); ?></span>
                </div>
            </div>
        </div>
    </div>

    <div class="deletebulk-main-content">
        <!-- Sidebar -->
        <div class="deletebulk-sidebar">
            <nav class="deletebulk-nav">
                <ul>
                    <li class="active">
                        <a href="#overview" class="deletebulk-nav-item">
                            <span class="dashicons dashicons-dashboard"></span>
                            <span><?php esc_html_e('Overview', 'deletebulk'); ?></span>
                        </a>
                    </li>
                    <li>
                        <a href="#bulk-posts" class="deletebulk-nav-item">
                            <span class="dashicons dashicons-admin-post"></span>
                            <span><?php esc_html_e('Bulk Delete Posts', 'deletebulk'); ?></span>
                            <?php if ($total_posts > 0): ?>
                                <span class="deletebulk-count"><?php echo esc_html($total_posts); ?></span>
                            <?php endif; ?>
                        </a>
                    </li>
                    <li>
                        <a href="#bulk-pages" class="deletebulk-nav-item">
                            <span class="dashicons dashicons-admin-page"></span>
                            <span><?php esc_html_e('Bulk Delete Pages', 'deletebulk'); ?></span>
                        </a>
                    </li>
                    <li>
                        <a href="#media-cleanup" class="deletebulk-nav-item">
                            <span class="dashicons dashicons-admin-media"></span>
                            <span><?php esc_html_e('Media Cleanup', 'deletebulk'); ?></span>
                        </a>
                    </li>
                    <li>
                        <a href="#comment-cleanup" class="deletebulk-nav-item">
                            <span class="dashicons dashicons-admin-comments"></span>
                            <span><?php esc_html_e('Comment Cleanup', 'deletebulk'); ?></span>
                            <?php if ($spam_comments > 0): ?>
                                <span class="deletebulk-count"><?php echo esc_html($spam_comments); ?></span>
                            <?php endif; ?>
                        </a>
                    </li>
                    <li>
                        <a href="#reports" class="deletebulk-nav-item">
                            <span class="dashicons dashicons-chart-bar"></span>
                            <span><?php esc_html_e('Reports', 'deletebulk'); ?></span>
                        </a>
                    </li>
                </ul>
            </nav>

            <div class="deletebulk-sidebar-footer">
                <a href="#settings" class="deletebulk-nav-item">
                    <span class="dashicons dashicons-admin-settings"></span>
                    <span><?php esc_html_e('Settings', 'deletebulk'); ?></span>
                </a>
                <a href="#help" class="deletebulk-nav-item">
                    <span class="dashicons dashicons-sos"></span>
                    <span><?php esc_html_e('Help Center', 'deletebulk'); ?></span>
                </a>
            </div>

            <!-- Pro Upgrade Card -->
            <!-- <div class="deletebulk-pro-card">
                <div class="deletebulk-pro-icon">
                    <span class="dashicons dashicons-star-filled"></span>
                </div>
                <h3><?php esc_html_e('DeletePress Pro', 'deletebulk'); ?></h3>
                <p><?php esc_html_e('Advanced deletion features', 'deletebulk'); ?></p>
                <button class="deletebulk-pro-button">
                    <?php esc_html_e('Upgrade Now', 'deletebulk'); ?>
                </button>
            </div> -->
        </div>

        <!-- Main Content -->
        <div class="deletebulk-content">
            <div class="deletebulk-content-area">
                <!-- Dashboard Header -->
                <div class="deletebulk-dashboard-header">
                    <h2><?php esc_html_e('Dashboard Overview', 'deletebulk'); ?></h2>
                    <p><?php esc_html_e('Monitor your WordPress content and manage deletions efficiently.', 'deletebulk'); ?></p>
                </div>

                <!-- Stats Cards -->
                <div class="deletebulk-stats-grid">
                    <div class="deletebulk-stat-card">
                        <div class="deletebulk-stat-icon posts">
                            <span class="dashicons dashicons-admin-post"></span>
                        </div>
                        <div class="deletebulk-stat-content">
                            <h3><?php echo esc_html(number_format($total_posts)); ?></h3>
                            <p><?php esc_html_e('Posts Available', 'deletebulk'); ?></p>
                            <?php if ($trash_posts > 0): ?>
                                <span class="deletebulk-stat-note"><?php echo sprintf(__('%d in trash', 'deletebulk'), $trash_posts); ?></span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="deletebulk-stat-card">
                        <div class="deletebulk-stat-icon pages">
                            <span class="dashicons dashicons-admin-page"></span>
                        </div>
                        <div class="deletebulk-stat-content">
                            <h3><?php echo esc_html(number_format($total_pages)); ?></h3>
                            <p><?php esc_html_e('Pages Available', 'deletebulk'); ?></p>
                        </div>
                    </div>

                    <div class="deletebulk-stat-card">
                        <div class="deletebulk-stat-icon media">
                            <span class="dashicons dashicons-admin-media"></span>
                        </div>
                        <div class="deletebulk-stat-content">
                            <h3><?php echo esc_html(number_format($total_media)); ?></h3>
                            <p><?php esc_html_e('Media Files', 'deletebulk'); ?></p>
                        </div>
                    </div>

                    <div class="deletebulk-stat-card">
                        <div class="deletebulk-stat-icon deletions">
                            <span class="dashicons dashicons-trash"></span>
                        </div>
                        <div class="deletebulk-stat-content">
                            <h3><?php echo esc_html(number_format($total_deletions)); ?></h3>
                            <p><?php esc_html_e('Total Deletions', 'deletebulk'); ?></p>
                            <?php if ($storage_saved > 0): ?>
                                <span class="deletebulk-stat-note positive"><?php echo sprintf(__('%s saved', 'deletebulk'), size_format($storage_saved)); ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="deletebulk-dashboard-row">
                    <div class="deletebulk-quick-actions">
                        <h3><?php esc_html_e('Quick Actions', 'deletebulk'); ?></h3>
                        <div class="deletebulk-actions-grid">
                            <button class="deletebulk-quick-action" data-action="delete-old-posts">
                                <span class="dashicons dashicons-admin-post"></span>
                                <span><?php esc_html_e('Delete Old Posts', 'deletebulk'); ?></span>
                            </button>
                            <button class="deletebulk-quick-action" data-action="clean-spam-comments">
                                <span class="dashicons dashicons-admin-comments"></span>
                                <span><?php esc_html_e('Clean Spam Comments', 'deletebulk'); ?></span>
                            </button>
                            <button class="deletebulk-quick-action" data-action="cleanup-media">
                                <span class="dashicons dashicons-admin-media"></span>
                                <span><?php esc_html_e('Cleanup Media', 'deletebulk'); ?></span>
                            </button>
                            <button class="deletebulk-quick-action" data-action="empty-trash">
                                <span class="dashicons dashicons-trash"></span>
                                <span><?php esc_html_e('Empty Trash', 'deletebulk'); ?></span>
                            </button>
                        </div>
                    </div>

                    <!-- Storage Saved -->
                    <div class="deletebulk-storage-card">
                        <h3><?php esc_html_e('Storage Saved', 'deletebulk'); ?></h3>
                        <div class="deletebulk-storage-chart">
                            <div class="deletebulk-chart-circle">
                                <span class="deletebulk-chart-percentage">75%</span>
                            </div>
                            <p class="deletebulk-storage-label"><?php esc_html_e('Total Storage Optimized', 'deletebulk'); ?></p>
                            <p class="deletebulk-storage-amount"><?php echo esc_html(size_format($storage_saved ?: 1024 * 1024 * 150)); ?></p>
                        </div>
                    </div>
                </div>

                <!-- Recent Activity -->
                <div class="deletebulk-dashboard-row">
                    <!-- Recent Deletions -->
                    <div class="deletebulk-recent-deletions">
                        <div class="deletebulk-section-header">
                            <h3><?php esc_html_e('Recent Deletions', 'deletebulk'); ?></h3>
                            <a href="#reports" class="deletebulk-view-all"><?php esc_html_e('View All', 'deletebulk'); ?></a>
                        </div>
                        <div class="deletebulk-activity-list">
                            <?php if (!empty($recent_deletions)): ?>
                                <?php foreach (array_slice($recent_deletions, 0, 5) as $deletion): ?>
                                    <div class="deletebulk-activity-item">
                                        <div class="deletebulk-activity-icon">
                                            <span class="dashicons dashicons-trash"></span>
                                        </div>
                                        <div class="deletebulk-activity-content">
                                            <p class="deletebulk-activity-title">
                                                <?php echo sprintf(__('Deleted %d %s', 'deletebulk'), $deletion['count'] ?? 0, $deletion['type'] ?? 'items'); ?>
                                            </p>
                                            <p class="deletebulk-activity-time">
                                                <?php echo esc_html(human_time_diff($deletion['timestamp'] ?? time())); ?> <?php esc_html_e('ago', 'deletebulk'); ?>
                                            </p>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="deletebulk-empty-state">
                                    <span class="dashicons dashicons-info"></span>
                                    <p><?php esc_html_e('No recent deletions', 'deletebulk'); ?></p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Content Overview -->
                    <div class="deletebulk-content-overview">
                        <h3><?php esc_html_e('Content Overview', 'deletebulk'); ?></h3>
                        <div class="deletebulk-overview-list">
                            <div class="deletebulk-overview-item posts">
                                <span class="dashicons dashicons-admin-post"></span>
                                <span class="deletebulk-overview-label"><?php esc_html_e('Published Posts', 'deletebulk'); ?></span>
                                <span class="deletebulk-overview-count"><?php echo esc_html(number_format($total_posts)); ?></span>
                            </div>
                            <div class="deletebulk-overview-item pages">
                                <span class="dashicons dashicons-admin-page"></span>
                                <span class="deletebulk-overview-label"><?php esc_html_e('Published Pages', 'deletebulk'); ?></span>
                                <span class="deletebulk-overview-count"><?php echo esc_html(number_format($total_pages)); ?></span>
                            </div>
                            <div class="deletebulk-overview-item media">
                                <span class="dashicons dashicons-admin-media"></span>
                                <span class="deletebulk-overview-label"><?php esc_html_e('Media Files', 'deletebulk'); ?></span>
                                <span class="deletebulk-overview-count"><?php echo esc_html(number_format($total_media)); ?></span>
                            </div>
                            <div class="deletebulk-overview-item comments">
                                <span class="dashicons dashicons-admin-comments"></span>
                                <span class="deletebulk-overview-label"><?php esc_html_e('Comments', 'deletebulk'); ?></span>
                                <span class="deletebulk-overview-count"><?php echo esc_html(number_format($total_comments)); ?></span>
                            </div>
                            <?php if ($spam_comments > 0): ?>
                                <div class="deletebulk-overview-item spam">
                                    <span class="dashicons dashicons-warning"></span>
                                    <span class="deletebulk-overview-label"><?php esc_html_e('Spam Comments', 'deletebulk'); ?></span>
                                    <span class="deletebulk-overview-count"><?php echo esc_html(number_format($spam_comments)); ?></span>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Confirmation Modal -->
    <div id="deletebulk-modal-overlay" class="deletebulk-modal-overlay">
        <div class="deletebulk-modal">
            <div class="deletebulk-modal-header">
                <div id="deletebulk-modal-icon" class="deletebulk-modal-icon warning">
                    <span class="dashicons dashicons-warning"></span>
                </div>
                <h3 id="deletebulk-modal-title" class="deletebulk-modal-title">
                    <?php esc_html_e('Confirm Action', 'deletebulk'); ?>
                </h3>
            </div>
            <div class="deletebulk-modal-body">
                <p id="deletebulk-modal-message" class="deletebulk-modal-message">
                    <?php esc_html_e('Are you sure you want to proceed with this action?', 'deletebulk'); ?>
                </p>
                <div id="deletebulk-modal-details" class="deletebulk-modal-details" style="display: none;">
                    <h4><?php esc_html_e('Details:', 'deletebulk'); ?></h4>
                    <ul id="deletebulk-modal-details-list"></ul>
                </div>
                <div class="deletebulk-modal-actions">
                    <button id="deletebulk-modal-cancel" class="deletebulk-modal-btn deletebulk-modal-btn-secondary">
                        <span class="dashicons dashicons-no"></span>
                        <?php esc_html_e('Cancel', 'deletebulk'); ?>
                    </button>
                    <button id="deletebulk-modal-confirm" class="deletebulk-modal-btn deletebulk-modal-btn-danger">
                        <span class="dashicons dashicons-yes"></span>
                        <?php esc_html_e('Yes, Proceed', 'deletebulk'); ?>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Debug JavaScript -->
<script>
console.log('DeleteBulk Dashboard Template Loaded');
console.log('DELETEBULK object:', typeof DELETEBULK !== 'undefined' ? DELETEBULK : 'Not defined');
jQuery(document).ready(function($) {
    console.log('jQuery loaded, dashboard elements:', $('.deletebulk-dashboard').length);
    console.log('CSS classes found:', $('.deletebulk-header').length);
});
</script>
