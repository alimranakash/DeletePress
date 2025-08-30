<?php
/**
 * DeletePress Dashboard Template
 *
 * @package DeletePress
 * @since 1.0.0
 */

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Get DeletePress-specific statistics
$total_posts = wp_count_posts()->publish;
$total_pages = wp_count_posts('page')->publish;
$total_media = wp_count_posts('attachment')->inherit;
$total_comments = wp_count_comments()->approved;
$trash_posts = wp_count_posts()->trash ?? 0;
$spam_comments = wp_count_comments()->spam ?? 0;

// Get DeletePress activity data
$recent_deletions = get_option('deletepress_recent_deletions', []);
$storage_saved = get_option('deletepress_storage_saved', 0);
$total_deletions = get_option('deletepress_total_deletions', 0);
?>

<div class="deletepress-dashboard">
    <!-- Header -->
    <div class="deletepress-header">
        <div class="deletepress-header-content">
            <div class="deletepress-logo">
                <div class="deletepress-logo-icon">
                    <span class="dashicons dashicons-trash"></span>
                </div>
                <h1><?php esc_html_e('DeletePress Dashboard', 'deletepress'); ?></h1>
            </div>
            <div class="deletepress-header-actions">
                <div class="deletepress-search">
                    <input type="text" placeholder="<?php esc_attr_e('Search...', 'deletepress'); ?>" class="deletepress-search-input">
                    <span class="dashicons dashicons-search deletepress-search-icon"></span>
                </div>
                <div class="deletepress-user-info">
                    <?php echo get_avatar(get_current_user_id(), 32); ?>
                    <span><?php echo esc_html(wp_get_current_user()->display_name); ?></span>
                </div>
            </div>
        </div>
    </div>

    <div class="deletepress-main-content">
        <!-- Sidebar -->
        <div class="deletepress-sidebar">
            <nav class="deletepress-nav">
                <ul>
                    <li class="active">
                        <a href="#overview" class="deletepress-nav-item">
                            <span class="dashicons dashicons-dashboard"></span>
                            <span><?php esc_html_e('Overview', 'deletepress'); ?></span>
                        </a>
                    </li>
                    <li>
                        <a href="#bulk-posts" class="deletepress-nav-item">
                            <span class="dashicons dashicons-admin-post"></span>
                            <span><?php esc_html_e('Bulk Delete Posts', 'deletepress'); ?></span>
                            <?php if ($total_posts > 0): ?>
                                <span class="deletepress-count"><?php echo esc_html($total_posts); ?></span>
                            <?php endif; ?>
                        </a>
                    </li>
                    <li>
                        <a href="#bulk-pages" class="deletepress-nav-item">
                            <span class="dashicons dashicons-admin-page"></span>
                            <span><?php esc_html_e('Bulk Delete Pages', 'deletepress'); ?></span>
                        </a>
                    </li>
                    <li>
                        <a href="#media-cleanup" class="deletepress-nav-item">
                            <span class="dashicons dashicons-admin-media"></span>
                            <span><?php esc_html_e('Media Cleanup', 'deletepress'); ?></span>
                        </a>
                    </li>
                    <li>
                        <a href="#comment-cleanup" class="deletepress-nav-item">
                            <span class="dashicons dashicons-admin-comments"></span>
                            <span><?php esc_html_e('Comment Cleanup', 'deletepress'); ?></span>
                            <?php if ($spam_comments > 0): ?>
                                <span class="deletepress-count"><?php echo esc_html($spam_comments); ?></span>
                            <?php endif; ?>
                        </a>
                    </li>
                    <li>
                        <a href="#reports" class="deletepress-nav-item">
                            <span class="dashicons dashicons-chart-bar"></span>
                            <span><?php esc_html_e('Reports', 'deletepress'); ?></span>
                        </a>
                    </li>
                </ul>
            </nav>

            <div class="deletepress-sidebar-footer">
                <a href="#settings" class="deletepress-nav-item">
                    <span class="dashicons dashicons-admin-settings"></span>
                    <span><?php esc_html_e('Settings', 'deletepress'); ?></span>
                </a>
                <a href="#help" class="deletepress-nav-item">
                    <span class="dashicons dashicons-sos"></span>
                    <span><?php esc_html_e('Help Center', 'deletepress'); ?></span>
                </a>
            </div>

            <!-- Pro Upgrade Card -->
            <!-- <div class="deletepress-pro-card">
                <div class="deletepress-pro-icon">
                    <span class="dashicons dashicons-star-filled"></span>
                </div>
                <h3><?php esc_html_e('DeletePress Pro', 'deletepress'); ?></h3>
                <p><?php esc_html_e('Advanced deletion features', 'deletepress'); ?></p>
                <button class="deletepress-pro-button">
                    <?php esc_html_e('Upgrade Now', 'deletepress'); ?>
                </button>
            </div> -->
        </div>

        <!-- Main Content -->
        <div class="deletepress-content">
            <div class="deletepress-content-area">
                <!-- Dashboard Header -->
                <div class="deletepress-dashboard-header">
                    <h2><?php esc_html_e('Dashboard Overview', 'deletepress'); ?></h2>
                    <p><?php esc_html_e('Monitor your WordPress content and manage deletions efficiently.', 'deletepress'); ?></p>
                </div>

                <!-- Stats Cards -->
                <div class="deletepress-stats-grid">
                    <div class="deletepress-stat-card">
                        <div class="deletepress-stat-icon posts">
                            <span class="dashicons dashicons-admin-post"></span>
                        </div>
                        <div class="deletepress-stat-content">
                            <h3><?php echo esc_html(number_format($total_posts)); ?></h3>
                            <p><?php esc_html_e('Posts Available', 'deletepress'); ?></p>
                            <?php if ($trash_posts > 0): ?>
                                <span class="deletepress-stat-note"><?php echo sprintf(__('%d in trash', 'deletepress'), $trash_posts); ?></span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="deletepress-stat-card">
                        <div class="deletepress-stat-icon pages">
                            <span class="dashicons dashicons-admin-page"></span>
                        </div>
                        <div class="deletepress-stat-content">
                            <h3><?php echo esc_html(number_format($total_pages)); ?></h3>
                            <p><?php esc_html_e('Pages Available', 'deletepress'); ?></p>
                        </div>
                    </div>

                    <div class="deletepress-stat-card">
                        <div class="deletepress-stat-icon media">
                            <span class="dashicons dashicons-admin-media"></span>
                        </div>
                        <div class="deletepress-stat-content">
                            <h3><?php echo esc_html(number_format($total_media)); ?></h3>
                            <p><?php esc_html_e('Media Files', 'deletepress'); ?></p>
                        </div>
                    </div>

                    <div class="deletepress-stat-card">
                        <div class="deletepress-stat-icon deletions">
                            <span class="dashicons dashicons-trash"></span>
                        </div>
                        <div class="deletepress-stat-content">
                            <h3><?php echo esc_html(number_format($total_deletions)); ?></h3>
                            <p><?php esc_html_e('Total Deletions', 'deletepress'); ?></p>
                            <?php if ($storage_saved > 0): ?>
                                <span class="deletepress-stat-note positive"><?php echo sprintf(__('%s saved', 'deletepress'), size_format($storage_saved)); ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="deletepress-dashboard-row">
                    <div class="deletepress-quick-actions">
                        <h3><?php esc_html_e('Quick Actions', 'deletepress'); ?></h3>
                        <div class="deletepress-actions-grid">
                            <button class="deletepress-quick-action" data-action="delete-old-posts">
                                <span class="dashicons dashicons-admin-post"></span>
                                <span><?php esc_html_e('Delete Old Posts', 'deletepress'); ?></span>
                            </button>
                            <button class="deletepress-quick-action" data-action="clean-spam-comments">
                                <span class="dashicons dashicons-admin-comments"></span>
                                <span><?php esc_html_e('Clean Spam Comments', 'deletepress'); ?></span>
                            </button>
                            <button class="deletepress-quick-action" data-action="cleanup-media">
                                <span class="dashicons dashicons-admin-media"></span>
                                <span><?php esc_html_e('Cleanup Media', 'deletepress'); ?></span>
                            </button>
                            <button class="deletepress-quick-action" data-action="empty-trash">
                                <span class="dashicons dashicons-trash"></span>
                                <span><?php esc_html_e('Empty Trash', 'deletepress'); ?></span>
                            </button>
                        </div>
                    </div>

                    <!-- Storage Saved -->
                    <div class="deletepress-storage-card">
                        <h3><?php esc_html_e('Storage Saved', 'deletepress'); ?></h3>
                        <div class="deletepress-storage-chart">
                            <div class="deletepress-chart-circle">
                                <span class="deletepress-chart-percentage">75%</span>
                            </div>
                            <p class="deletepress-storage-label"><?php esc_html_e('Total Storage Optimized', 'deletepress'); ?></p>
                            <p class="deletepress-storage-amount"><?php echo esc_html(size_format($storage_saved ?: 1024 * 1024 * 150)); ?></p>
                        </div>
                    </div>
                </div>

                <!-- Recent Activity -->
                <div class="deletepress-dashboard-row">
                    <!-- Recent Deletions -->
                    <div class="deletepress-recent-deletions">
                        <div class="deletepress-section-header">
                            <h3><?php esc_html_e('Recent Deletions', 'deletepress'); ?></h3>
                            <a href="#reports" class="deletepress-view-all"><?php esc_html_e('View All', 'deletepress'); ?></a>
                        </div>
                        <div class="deletepress-activity-list">
                            <?php if (!empty($recent_deletions)): ?>
                                <?php foreach (array_slice($recent_deletions, 0, 5) as $deletion): ?>
                                    <div class="deletepress-activity-item">
                                        <div class="deletepress-activity-icon">
                                            <span class="dashicons dashicons-trash"></span>
                                        </div>
                                        <div class="deletepress-activity-content">
                                            <p class="deletepress-activity-title">
                                                <?php echo sprintf(__('Deleted %d %s', 'deletepress'), $deletion['count'] ?? 0, $deletion['type'] ?? 'items'); ?>
                                            </p>
                                            <p class="deletepress-activity-time">
                                                <?php echo esc_html(human_time_diff($deletion['timestamp'] ?? time())); ?> <?php esc_html_e('ago', 'deletepress'); ?>
                                            </p>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="deletepress-empty-state">
                                    <span class="dashicons dashicons-info"></span>
                                    <p><?php esc_html_e('No recent deletions', 'deletepress'); ?></p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Content Overview -->
                    <div class="deletepress-content-overview">
                        <h3><?php esc_html_e('Content Overview', 'deletepress'); ?></h3>
                        <div class="deletepress-overview-list">
                            <div class="deletepress-overview-item posts">
                                <span class="dashicons dashicons-admin-post"></span>
                                <span class="deletepress-overview-label"><?php esc_html_e('Published Posts', 'deletepress'); ?></span>
                                <span class="deletepress-overview-count"><?php echo esc_html(number_format($total_posts)); ?></span>
                            </div>
                            <div class="deletepress-overview-item pages">
                                <span class="dashicons dashicons-admin-page"></span>
                                <span class="deletepress-overview-label"><?php esc_html_e('Published Pages', 'deletepress'); ?></span>
                                <span class="deletepress-overview-count"><?php echo esc_html(number_format($total_pages)); ?></span>
                            </div>
                            <div class="deletepress-overview-item media">
                                <span class="dashicons dashicons-admin-media"></span>
                                <span class="deletepress-overview-label"><?php esc_html_e('Media Files', 'deletepress'); ?></span>
                                <span class="deletepress-overview-count"><?php echo esc_html(number_format($total_media)); ?></span>
                            </div>
                            <div class="deletepress-overview-item comments">
                                <span class="dashicons dashicons-admin-comments"></span>
                                <span class="deletepress-overview-label"><?php esc_html_e('Comments', 'deletepress'); ?></span>
                                <span class="deletepress-overview-count"><?php echo esc_html(number_format($total_comments)); ?></span>
                            </div>
                            <?php if ($spam_comments > 0): ?>
                                <div class="deletepress-overview-item spam">
                                    <span class="dashicons dashicons-warning"></span>
                                    <span class="deletepress-overview-label"><?php esc_html_e('Spam Comments', 'deletepress'); ?></span>
                                    <span class="deletepress-overview-count"><?php echo esc_html(number_format($spam_comments)); ?></span>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Confirmation Modal -->
    <div id="deletepress-modal-overlay" class="deletepress-modal-overlay">
        <div class="deletepress-modal">
            <div class="deletepress-modal-header">
                <div id="deletepress-modal-icon" class="deletepress-modal-icon warning">
                    <span class="dashicons dashicons-warning"></span>
                </div>
                <h3 id="deletepress-modal-title" class="deletepress-modal-title">
                    <?php esc_html_e('Confirm Action', 'deletepress'); ?>
                </h3>
            </div>
            <div class="deletepress-modal-body">
                <p id="deletepress-modal-message" class="deletepress-modal-message">
                    <?php esc_html_e('Are you sure you want to proceed with this action?', 'deletepress'); ?>
                </p>
                <div id="deletepress-modal-details" class="deletepress-modal-details" style="display: none;">
                    <h4><?php esc_html_e('Details:', 'deletepress'); ?></h4>
                    <ul id="deletepress-modal-details-list"></ul>
                </div>
                <div class="deletepress-modal-actions">
                    <button id="deletepress-modal-cancel" class="deletepress-modal-btn deletepress-modal-btn-secondary">
                        <span class="dashicons dashicons-no"></span>
                        <?php esc_html_e('Cancel', 'deletepress'); ?>
                    </button>
                    <button id="deletepress-modal-confirm" class="deletepress-modal-btn deletepress-modal-btn-danger">
                        <span class="dashicons dashicons-yes"></span>
                        <?php esc_html_e('Yes, Proceed', 'deletepress'); ?>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
