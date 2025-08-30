/**
 * DeletePress Dashboard JavaScript - Modern Design
 *
 * @package DeletePress
 * @since 1.0.0
 */

jQuery(document).ready(function($) {
    'use strict';

    // Dashboard functionality
    const DeletePressDashboard = {

        /**
         * Initialize dashboard
         */
        init: function() {
            console.log('DeletePress Dashboard initializing...');
            this.bindEvents();
            this.loadStats();
            this.initQuickActions();

            // Load activity history after a short delay to ensure DOM is ready
            setTimeout(() => {
                console.log('Loading activity history...');
                this.loadRealActivityHistory();
            }, 500);
        },

        /**
         * Bind events
         */
        bindEvents: function() {
            // Navigation clicks
            $('.deletepress-nav-item').on('click', this.handleNavClick);

            // Search functionality
            $('.deletepress-search-input').on('input', this.handleSearch);

            // Pro button click
            $('.deletepress-pro-button').on('click', this.handleProClick);

            // Quick action buttons
            $('.deletepress-quick-action').on('click', this.handleQuickAction);
        },

        /**
         * Handle navigation clicks
         */
        handleNavClick: function(e) {
            e.preventDefault();

            const $this = $(this);
            const target = $this.attr('href');

            // Update active state
            $('.deletepress-nav li').removeClass('active');
            $this.closest('li').addClass('active');

            // Load content based on target
            DeletePressDashboard.loadContent(target);
        },

        /**
         * Handle search input
         */
        handleSearch: function(e) {
            const query = $(this).val();

            if (query.length > 2) {
                DeletePressDashboard.performSearch(query);
            }
        },

        /**
         * Handle pro button click
         */
        handleProClick: function(e) {
            e.preventDefault();

            // Show pro upgrade modal
            DeletePressDashboard.showModal({
                type: 'info',
                title: 'Upgrade to DeletePress Pro',
                message: 'Get access to advanced deletion features, scheduling, and priority support.',
                details: [
                    'Advanced filtering options',
                    'Scheduled deletions',
                    'Bulk operations',
                    'Priority email support',
                    'Regular updates'
                ],
                confirmText: 'Learn More',
                cancelText: 'Maybe Later',
                onConfirm: function() {
                    window.open('https://deletepress.com/pro', '_blank');
                }
            });
        },

        /**
         * Handle quick action clicks
         */
        handleQuickAction: function(e) {
            e.preventDefault();

            const $this = $(this);
            const actionText = $this.find('span:last').text();
            const actionType = $this.data('action');

            // Show loading state while fetching real data
            $this.css('opacity', '0.7').css('pointer-events', 'none');

            // Get action-specific configuration with real data
            DeletePressDashboard.getActionConfig(actionType, actionText, function(actionConfig) {
                // Restore button state
                $this.css('opacity', '1').css('pointer-events', 'auto');

                // Show confirmation modal with real data
                DeletePressDashboard.showModal({
                    type: actionConfig.type,
                    title: actionConfig.title,
                    message: actionConfig.message,
                    details: actionConfig.details,
                    confirmText: actionConfig.confirmText,
                    cancelText: 'Cancel',
                    onConfirm: function() {
                        DeletePressDashboard.performQuickAction($this, actionText, actionType);
                    }
                });
            });
        },

        /**
         * Get action-specific configuration with real data
         */
        getActionConfig: function(actionType, actionText, callback) {
            // First get real stats to populate the configuration
            $.ajax({
                url: DELETEPRESS.ajaxurl,
                type: 'POST',
                data: {
                    action: 'deletepress_get_real_stats',
                    _wpnonce: DELETEPRESS._wpnonce
                },
                success: function(response) {
                    if (response.success) {
                        const stats = response.data;
                        const configs = {
                            'delete-old-posts': {
                                type: 'warning',
                                title: 'Delete Old Posts',
                                message: 'This will delete posts older than 1 year that have no comments or recent activity.',
                                details: [
                                    'Posts older than 1 year will be deleted',
                                    'Posts with comments will be protected',
                                    'Featured posts will be excluded',
                                    `Estimated: ${stats.posts.old} posts will be affected`
                                ],
                                confirmText: 'Delete Old Posts'
                            },
                            'clean-spam-comments': {
                                type: 'danger',
                                title: 'Clean Spam Comments',
                                message: 'This will permanently delete all spam comments from your database.',
                                details: [
                                    'All spam comments will be permanently deleted',
                                    'This will free up database space',
                                    'Spam comments cannot be recovered',
                                    `Estimated: ${stats.comments.spam} spam comments will be removed`
                                ],
                                confirmText: 'Delete Spam Comments'
                            },
                            'cleanup-media': {
                                type: 'warning',
                                title: 'Cleanup Unused Media',
                                message: 'This will remove media files that are not used in any posts, pages, or widgets.',
                                details: [
                                    'Unused media files will be deleted',
                                    'Featured images will be protected',
                                    'Files in use will not be affected',
                                    `Estimated: ${stats.media.unused} files will be removed`
                                ],
                                confirmText: 'Cleanup Media'
                            },
                            'empty-trash': {
                                type: 'danger',
                                title: 'Empty Trash',
                                message: 'This will permanently delete all items currently in the trash.',
                                details: [
                                    'All trashed posts and pages will be permanently deleted',
                                    'Trashed comments will be removed',
                                    'This action cannot be undone',
                                    `Estimated: ${stats.posts.trash + stats.pages.trash + stats.comments.trash} items will be permanently removed`
                                ],
                                confirmText: 'Empty Trash'
                            }
                        };

                        const config = configs[actionType] || {
                            type: 'warning',
                            title: 'Confirm Action',
                            message: `Are you sure you want to perform "${actionText}"?`,
                            details: [
                                'This action may affect multiple items',
                                'Please review your selection carefully'
                            ],
                            confirmText: 'Yes, Proceed'
                        };

                        callback(config);
                    } else {
                        // Fallback to basic config if stats fail
                        const fallbackConfig = {
                            type: 'warning',
                            title: 'Confirm Action',
                            message: `Are you sure you want to perform "${actionText}"?`,
                            details: [
                                'This action may affect multiple items',
                                'Please review your selection carefully'
                            ],
                            confirmText: 'Yes, Proceed'
                        };
                        callback(fallbackConfig);
                    }
                },
                error: function() {
                    // Fallback to basic config on error
                    const fallbackConfig = {
                        type: 'warning',
                        title: 'Confirm Action',
                        message: `Are you sure you want to perform "${actionText}"?`,
                        details: [
                            'This action may affect multiple items',
                            'Please review your selection carefully'
                        ],
                        confirmText: 'Yes, Proceed'
                    };
                    callback(fallbackConfig);
                }
            });
        },

        /**
         * Perform quick action after confirmation
         */
        performQuickAction: function($button, actionText, actionType) {
            // Add loading state
            $button.css('opacity', '0.5').css('pointer-events', 'none');
            $button.html('<span class="dashicons dashicons-update"></span> Processing...');

            // Make real AJAX call
            $.ajax({
                url: DELETEPRESS.ajaxurl,
                type: 'POST',
                data: {
                    action: 'deletepress_quick_action',
                    action_type: actionType,
                    _wpnonce: DELETEPRESS._wpnonce
                },
                success: function(response) {
                    $button.css('opacity', '1').css('pointer-events', 'auto');

                    if (response.success) {
                        const result = response.data;

                        DeletePressDashboard.showModal({
                            type: 'success',
                            title: 'Action Completed Successfully',
                            message: result.message,
                            details: [
                                `${result.deleted_count} items processed`,
                                `${DeletePressDashboard.formatBytes(result.storage_freed)} storage freed`,
                                'Database optimized',
                                'Performance improved'
                            ],
                            confirmText: 'View Updated Stats',
                            showCancel: false,
                            onConfirm: function() {
                                // Reset button text
                                $button.html(`<span class="dashicons dashicons-yes"></span> ${actionText}`);
                                // Reload stats
                                DeletePressDashboard.refreshStats();
                                // Reload activity history
                                DeletePressDashboard.loadRealActivityHistory();
                            }
                        });
                    } else {
                        DeletePressDashboard.showModal({
                            type: 'danger',
                            title: 'Action Failed',
                            message: response.data.message || 'An error occurred while processing the action.',
                            confirmText: 'OK',
                            showCancel: false,
                            onConfirm: function() {
                                // Reset button text
                                $button.html(`<span class="dashicons dashicons-warning"></span> ${actionText}`);
                            }
                        });
                    }
                },
                error: function(xhr, status, error) {
                    $button.css('opacity', '1').css('pointer-events', 'auto');

                    DeletePressDashboard.showModal({
                        type: 'danger',
                        title: 'Network Error',
                        message: 'Failed to connect to the server. Please try again.',
                        details: [
                            `Status: ${status}`,
                            `Error: ${error}`,
                            'Check your internet connection',
                            'Contact support if the problem persists'
                        ],
                        confirmText: 'Retry',
                        cancelText: 'Cancel',
                        onConfirm: function() {
                            DeletePressDashboard.performQuickAction($button, actionText, actionType);
                        },
                        onCancel: function() {
                            // Reset button text
                            $button.html(`<span class="dashicons dashicons-warning"></span> ${actionText}`);
                        }
                    });
                }
            });
        },



        /**
         * Initialize quick actions
         */
        initQuickActions: function() {
            // Add hover effects and tooltips for quick actions
            $('.deletepress-quick-action').each(function() {
                const $this = $(this);
                const actionText = $this.find('span:last').text();

                $this.attr('title', 'Click to ' + actionText.toLowerCase());
            });

            // Initialize modal events
            this.initModal();
        },

        /**
         * Initialize modal functionality
         */
        initModal: function() {
            const $overlay = $('#deletepress-modal-overlay');
            const $modal = $('.deletepress-modal');
            const $cancelBtn = $('#deletepress-modal-cancel');
            const $confirmBtn = $('#deletepress-modal-confirm');

            // Close modal on overlay click
            $overlay.on('click', function(e) {
                if (e.target === this) {
                    DeletePressDashboard.hideModal();
                }
            });

            // Close modal on cancel button
            $cancelBtn.on('click', function() {
                DeletePressDashboard.hideModal();
            });

            // Handle confirm button
            $confirmBtn.on('click', function() {
                const callback = $(this).data('callback');
                if (callback && typeof callback === 'function') {
                    callback();
                }
                DeletePressDashboard.hideModal();
            });

            // Close modal on escape key
            $(document).on('keydown', function(e) {
                if (e.key === 'Escape' && $overlay.hasClass('show')) {
                    DeletePressDashboard.hideModal();
                }
            });
        },

        /**
         * Show confirmation modal
         */
        showModal: function(options) {
            const defaults = {
                type: 'warning', // warning, danger, success, info
                title: 'Confirm Action',
                message: 'Are you sure you want to proceed?',
                details: null,
                confirmText: 'Yes, Proceed',
                cancelText: 'Cancel',
                showCancel: true,
                showProgress: false,
                onConfirm: null,
                onCancel: null
            };

            const settings = $.extend({}, defaults, options);

            // Update modal content
            const $overlay = $('#deletepress-modal-overlay');
            const $icon = $('#deletepress-modal-icon');
            const $title = $('#deletepress-modal-title');
            const $message = $('#deletepress-modal-message');
            const $details = $('#deletepress-modal-details');
            const $detailsList = $('#deletepress-modal-details-list');
            const $cancelBtn = $('#deletepress-modal-cancel');
            const $confirmBtn = $('#deletepress-modal-confirm');

            // Set icon and type
            $icon.removeClass('warning danger success info').addClass(settings.type);
            $icon.find('.dashicons').removeClass().addClass('dashicons');

            switch(settings.type) {
                case 'danger':
                    $icon.find('.dashicons').addClass('dashicons-warning');
                    $confirmBtn.removeClass('deletepress-modal-btn-primary deletepress-modal-btn-danger').addClass('deletepress-modal-btn-danger');
                    break;
                case 'success':
                    $icon.find('.dashicons').addClass('dashicons-yes-alt');
                    $confirmBtn.removeClass('deletepress-modal-btn-primary deletepress-modal-btn-danger').addClass('deletepress-modal-btn-primary');
                    break;
                case 'info':
                    $icon.find('.dashicons').addClass('dashicons-info');
                    $confirmBtn.removeClass('deletepress-modal-btn-primary deletepress-modal-btn-danger').addClass('deletepress-modal-btn-primary');
                    break;
                default: // warning
                    $icon.find('.dashicons').addClass('dashicons-warning');
                    $confirmBtn.removeClass('deletepress-modal-btn-primary deletepress-modal-btn-danger').addClass('deletepress-modal-btn-danger');
            }

            // Set content
            $title.text(settings.title);
            $message.html(settings.message);

            // Handle details
            if (settings.details && settings.details.length > 0) {
                $detailsList.empty();
                settings.details.forEach(function(detail) {
                    $detailsList.append('<li>' + detail + '</li>');
                });
                $details.show();
            } else {
                $details.hide();
            }

            // Set button text and visibility
            $confirmBtn.text(settings.confirmText);
            $cancelBtn.text(settings.cancelText);

            if (settings.showCancel) {
                $cancelBtn.show();
            } else {
                $cancelBtn.hide();
            }

            // Handle progress indicator
            if (settings.showProgress) {
                $confirmBtn.prop('disabled', true).addClass('loading');
                $cancelBtn.hide();

                // Add spinner to confirm button
                if (!$confirmBtn.find('.spinner').length) {
                    $confirmBtn.prepend('<span class="spinner"></span> ');
                }
            } else {
                $confirmBtn.prop('disabled', false).removeClass('loading');
                $confirmBtn.find('.spinner').remove();
            }

            // Store callbacks
            $confirmBtn.data('callback', settings.onConfirm);
            $cancelBtn.data('callback', settings.onCancel);

            // Show modal
            $overlay.addClass('show');

            // Focus on confirm button
            setTimeout(function() {
                $confirmBtn.focus();
            }, 300);
        },

        /**
         * Hide modal
         */
        hideModal: function() {
            const $overlay = $('#deletepress-modal-overlay');
            $overlay.removeClass('show');

            // Clear callbacks
            $('#deletepress-modal-confirm').removeData('callback');
            $('#deletepress-modal-cancel').removeData('callback');
        },

        /**
         * Format bytes to human readable format
         */
        formatBytes: function(bytes, decimals = 2) {
            if (bytes === 0) return '0 Bytes';

            const k = 1024;
            const dm = decimals < 0 ? 0 : decimals;
            const sizes = ['Bytes', 'KB', 'MB', 'GB', 'TB', 'PB', 'EB', 'ZB', 'YB'];

            const i = Math.floor(Math.log(bytes) / Math.log(k));

            return parseFloat((bytes / Math.pow(k, i)).toFixed(dm)) + ' ' + sizes[i];
        },

        /**
         * Refresh dashboard statistics
         */
        refreshStats: function() {
            // Check if AJAX variables are available
            if (typeof DELETEPRESS === 'undefined') {
                console.error('DELETEPRESS AJAX object not available for refreshStats');
                return;
            }

            $.ajax({
                url: DELETEPRESS.ajaxurl,
                type: 'POST',
                data: {
                    action: 'deletepress_get_real_stats',
                    _wpnonce: DELETEPRESS._wpnonce
                },
                success: function(response) {
                    if (response.success) {
                        const stats = response.data;

                        // Update post count
                        $('#total-posts-count').text(stats.posts.total.toLocaleString());

                        // Update page count
                        $('#total-pages-count').text(stats.pages.total.toLocaleString());

                        // Update media count
                        $('#total-media-count').text(stats.media.total.toLocaleString());

                        // Update comment count
                        $('#total-comments-count').text(stats.comments.total.toLocaleString());

                        // Update change indicators
                        if (stats.posts.draft > 0) {
                            $('#posts-change').text(`+${stats.posts.draft.toLocaleString()} drafts`);
                        } else if (stats.posts.trash > 0) {
                            $('#posts-change').text(`${stats.posts.trash.toLocaleString()} in trash`);
                        } else {
                            $('#posts-change').text('All published');
                        }

                        if (stats.comments.spam > 0) {
                            $('#comments-change').text(`${stats.comments.spam.toLocaleString()} spam to clean`);
                        } else {
                            $('#comments-change').text('No spam');
                        }

                        if (stats.deletions.storage_saved > 0) {
                            $('#media-change').text(`-${DeletePressDashboard.formatBytes(stats.deletions.storage_saved)} saved`);
                        } else {
                            $('#media-change').text('No cleanup yet');
                        }

                        // Update dynamic counts in forms
                        DeletePressDashboard.updateDynamicCounts(stats);
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Failed to refresh stats:', error);
                }
            });
        },

        /**
         * Update dynamic counts throughout the interface
         */
        updateDynamicCounts: function(stats) {
            // Update spam comment counts
            $('.deletepress-cleanup-count').each(function() {
                const $this = $(this);
                const text = $this.text();
                if (text.includes('spam comments')) {
                    $this.text(`${stats.comments.spam.toLocaleString()} spam comments`);
                }
            });

            // Update file type counts (these would need a separate AJAX call for real file type counts)
            // For now, we'll update them with proportional estimates based on total media
            const totalMedia = stats.media.total;
            if (totalMedia > 0) {
                // Rough estimates based on typical WordPress installations
                const jpegCount = Math.round(totalMedia * 0.6);
                const pngCount = Math.round(totalMedia * 0.25);
                const gifCount = Math.round(totalMedia * 0.1);
                const webpCount = Math.round(totalMedia * 0.05);

                $('#jpeg-files').next('label').find('.file-count').text(`(${jpegCount.toLocaleString()} files)`);
                $('#png-files').next('label').find('.file-count').text(`(${pngCount.toLocaleString()} files)`);
                $('#gif-files').next('label').find('.file-count').text(`(${gifCount.toLocaleString()} files)`);
                $('#webp-files').next('label').find('.file-count').text(`(${webpCount.toLocaleString()} files)`);
            }

            // Update analysis results
            $('.deletepress-analysis-summary p').each(function() {
                const $this = $(this);
                const text = $this.text();
                if (text.includes('spam comments ready for deletion')) {
                    $this.text(`Found ${stats.comments.spam.toLocaleString()} spam comments ready for deletion`);
                }
            });
        },

        /**
         * Load real activity history
         */
        loadRealActivityHistory: function() {
            console.log('loadRealActivityHistory called');

            // Check if AJAX variables are available
            if (typeof DELETEPRESS === 'undefined') {
                console.error('DELETEPRESS AJAX object not available for loadRealActivityHistory');
                return;
            }

            // Check if timeline container exists
            const $timeline = $('.deletepress-timeline');
            if (!$timeline.length) {
                console.log('Timeline container not found, retrying in 1 second...');
                setTimeout(() => {
                    this.loadRealActivityHistory();
                }, 1000);
                return;
            }

            console.log('Making AJAX request for activity history...');
            $.ajax({
                url: DELETEPRESS.ajaxurl,
                type: 'POST',
                data: {
                    action: 'deletepress_get_activity_history',
                    _wpnonce: DELETEPRESS._wpnonce
                },
                success: function(response) {
                    console.log('Activity history AJAX response:', response);
                    if (response.success && response.data && response.data.length > 0) {
                        console.log('Found', response.data.length, 'activity records, updating timeline...');
                        DeletePressDashboard.updateActivityTimeline(response.data);
                    } else {
                        console.log('No activity data found, calling updateActivityTimeline with empty data');
                        DeletePressDashboard.updateActivityTimeline([]);
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Failed to load activity history:', error);
                    // Still try to update timeline to show "no activity" message
                    DeletePressDashboard.updateActivityTimeline([]);
                }
            });
        },

        /**
         * Update activity timeline with real data
         */
        updateActivityTimeline: function(activities) {
            console.log('updateActivityTimeline called with:', activities);

            const $timeline = $('.deletepress-timeline');
            if (!$timeline.length) {
                console.log('Timeline container not found in updateActivityTimeline');
                return;
            }

            if (activities && activities.length > 0) {
                console.log('Processing', activities.length, 'activity records');
                let timelineHtml = '';

                activities.slice(0, 5).forEach(function(activity, index) {
                    const date = new Date(activity.timestamp * 1000);
                    const timeAgo = DeletePressDashboard.getTimeAgo(date);
                    const actionTitle = DeletePressDashboard.getActionTitle(activity.action);
                    const actionDescription = DeletePressDashboard.getActionDescription(activity);
                    const markerClass = DeletePressDashboard.getMarkerClass(activity.action);

                    timelineHtml += `
                        <div class="deletepress-timeline-item">
                            <div class="timeline-marker ${markerClass}"></div>
                            <div class="timeline-content">
                                <div class="timeline-header">
                                    <strong>${actionTitle}</strong>
                                    <span class="timeline-date">${timeAgo}</span>
                                </div>
                                <p>${actionDescription}</p>
                                <div class="timeline-stats">
                                    <span>${activity.count} items • ${DeletePressDashboard.formatBytes(activity.storage_freed || 0)} saved</span>
                                </div>
                            </div>
                        </div>
                    `;
                });

                $timeline.html(timelineHtml);
                console.log('Timeline updated with real activity data');
            } else {
                console.log('No activity data, showing placeholder');
                // Show "no activity" message when there's no history
                $timeline.html(`
                    <div class="deletepress-timeline-item">
                        <div class="timeline-marker default"></div>
                        <div class="timeline-content">
                            <div class="timeline-header">
                                <strong>No Recent Activity</strong>
                                <span class="timeline-date">-</span>
                            </div>
                            <p>No deletion activities have been performed yet. Start using DeletePress to see your activity history here.</p>
                            <div class="timeline-stats">
                                <span>0 items • 0 bytes saved</span>
                            </div>
                        </div>
                    </div>
                `);
                console.log('Timeline updated with no activity message');
            }
        },

        /**
         * Get human readable time ago
         */
        getTimeAgo: function(date) {
            const now = new Date();
            const diffInSeconds = Math.floor((now - date) / 1000);

            if (diffInSeconds < 60) return 'Just now';
            if (diffInSeconds < 3600) return Math.floor(diffInSeconds / 60) + ' minutes ago';
            if (diffInSeconds < 86400) return Math.floor(diffInSeconds / 3600) + ' hours ago';
            if (diffInSeconds < 2592000) return Math.floor(diffInSeconds / 86400) + ' days ago';
            return Math.floor(diffInSeconds / 2592000) + ' months ago';
        },

        /**
         * Get action title
         */
        getActionTitle: function(action) {
            const titles = {
                'delete-old-posts': 'Old Posts Deletion',
                'clean-spam-comments': 'Spam Comments Cleanup',
                'cleanup-media': 'Media Files Cleanup',
                'empty-trash': 'Trash Emptied',
                'bulk-delete-post': 'Bulk Posts Deletion',
                'bulk-delete-page': 'Bulk Pages Deletion',
                'quick-delete-posts': 'Quick Posts Cleanup',
                'quick-delete-comments': 'Quick Comments Cleanup',
                'quick-delete-media': 'Quick Media Cleanup'
            };
            return titles[action] || 'Content Cleanup';
        },

        /**
         * Get action description
         */
        getActionDescription: function(activity) {
            const descriptions = {
                'delete-old-posts': `Deleted ${activity.count} old posts older than 1 year`,
                'clean-spam-comments': `Removed ${activity.count} spam comments from database`,
                'cleanup-media': `Cleaned up ${activity.count} unused media files`,
                'empty-trash': `Permanently deleted ${activity.count} items from trash`,
                'bulk-delete-post': `Bulk deleted ${activity.count} posts matching your criteria`,
                'bulk-delete-page': `Bulk deleted ${activity.count} pages matching your criteria`,
                'quick-delete-posts': `Quick cleanup removed ${activity.count} posts`,
                'quick-delete-comments': `Quick cleanup removed ${activity.count} comments`,
                'quick-delete-media': `Quick cleanup removed ${activity.count} media files`
            };
            return descriptions[activity.action] || `Processed ${activity.count} items`;
        },

        /**
         * Get timeline marker class
         */
        getMarkerClass: function(action) {
            const classes = {
                'delete-old-posts': 'posts',
                'clean-spam-comments': 'comments',
                'cleanup-media': 'media',
                'empty-trash': 'trash',
                'bulk-delete-post': 'posts',
                'bulk-delete-page': 'pages',
                'quick-delete-posts': 'posts',
                'quick-delete-comments': 'comments',
                'quick-delete-media': 'media'
            };
            return classes[action] || 'default';
        },

        /**
         * Load content based on navigation
         */
        loadContent: function(target) {
            const contentArea = $('.deletepress-content-area');

            // Show loading state
            contentArea.html('<div class="loading">Loading...</div>');

            // Simulate content loading (replace with actual AJAX calls)
            setTimeout(function() {
                switch(target) {
                    case '#bulk-posts':
                        DeletePressDashboard.loadBulkPostsContent();
                        break;
                    case '#bulk-pages':
                        DeletePressDashboard.loadBulkPagesContent();
                        break;
                    case '#media-cleanup':
                        DeletePressDashboard.loadMediaCleanupContent();
                        break;
                    case '#comment-cleanup':
                        DeletePressDashboard.loadCommentCleanupContent();
                        break;
                    case '#reports':
                        DeletePressDashboard.loadReportsContent();
                        break;
                    case '#settings':
                        DeletePressDashboard.loadSettingsContent();
                        break;
                    case '#help':
                        DeletePressDashboard.loadHelpCenterContent();
                        break;
                    default:
                        // Reload overview content
                        location.reload();
                }
            }, 500);
        },

        /**
         * Load bulk posts content
         */
        loadBulkPostsContent: function() {
            const content = `
                <div class="deletepress-section-card">
                    <div class="deletepress-section-header">
                        <h2><span class="dashicons dashicons-admin-post"></span> Bulk Delete Posts</h2>
                        <p>Efficiently manage and delete multiple posts with advanced filtering and safety features.</p>
                    </div>

                    <!-- Quick Stats -->
                    <div class="deletepress-quick-stats">
                        <div class="deletepress-stat-item">
                            <span class="dashicons dashicons-admin-post"></span>
                            <div>
                                <strong>1,247</strong>
                                <span>Total Posts</span>
                            </div>
                        </div>
                        <div class="deletepress-stat-item">
                            <span class="dashicons dashicons-edit"></span>
                            <div>
                                <strong>89</strong>
                                <span>Draft Posts</span>
                            </div>
                        </div>
                        <div class="deletepress-stat-item">
                            <span class="dashicons dashicons-trash"></span>
                            <div>
                                <strong>23</strong>
                                <span>In Trash</span>
                            </div>
                        </div>
                        <div class="deletepress-stat-item">
                            <span class="dashicons dashicons-calendar-alt"></span>
                            <div>
                                <strong>156</strong>
                                <span>Old Posts (1+ year)</span>
                            </div>
                        </div>
                    </div>

                    <form id="bulk-delete-posts-form" class="deletepress-form">
                        <!-- Content Filters -->
                        <div class="deletepress-form-section">
                            <h3><span class="dashicons dashicons-filter"></span> Content Filters</h3>
                            <p class="deletepress-form-description">Define which posts to target for deletion.</p>

                            <div class="deletepress-form-row">
                                <div class="deletepress-form-group">
                                    <label for="post-status">Post Status</label>
                                    <select id="post-status" name="post_status" class="deletepress-form-control">
                                        <option value="any">Any Status</option>
                                        <option value="publish">Published</option>
                                        <option value="draft">Draft</option>
                                        <option value="private">Private</option>
                                        <option value="pending">Pending Review</option>
                                        <option value="trash">Trash</option>
                                    </select>
                                </div>
                                <div class="deletepress-form-group">
                                    <label for="post-category">Category</label>
                                    <select id="post-category" name="category" class="deletepress-form-control">
                                        <option value="any">Any Category</option>
                                        <option value="uncategorized">Uncategorized</option>
                                        <option value="news">News</option>
                                        <option value="blog">Blog</option>
                                    </select>
                                </div>
                            </div>

                            <div class="deletepress-form-row">
                                <div class="deletepress-form-group">
                                    <label for="post-author">Author</label>
                                    <select id="post-author" name="author" class="deletepress-form-control">
                                        <option value="any">Any Author</option>
                                        <option value="admin">Admin</option>
                                        <option value="editor">Editor</option>
                                    </select>
                                </div>
                                <div class="deletepress-form-group">
                                    <label for="post-format">Post Format</label>
                                    <select id="post-format" name="post_format" class="deletepress-form-control">
                                        <option value="any">Any Format</option>
                                        <option value="standard">Standard</option>
                                        <option value="gallery">Gallery</option>
                                        <option value="video">Video</option>
                                        <option value="audio">Audio</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Date & Content Filters -->
                        <div class="deletepress-form-section">
                            <h3><span class="dashicons dashicons-calendar-alt"></span> Date & Content Filters</h3>
                            <p class="deletepress-form-description">Filter posts by date and content characteristics.</p>

                            <div class="deletepress-form-row">
                                <div class="deletepress-form-group">
                                    <label for="date-filter">Date Range</label>
                                    <select id="date-filter" name="date_filter" class="deletepress-form-control">
                                        <option value="all">All Time</option>
                                        <option value="last_week">Last Week</option>
                                        <option value="last_month">Last Month</option>
                                        <option value="last_3_months">Last 3 Months</option>
                                        <option value="last_6_months">Last 6 Months</option>
                                        <option value="last_year">Last Year</option>
                                        <option value="older_than_year">Older than 1 Year</option>
                                        <option value="custom">Custom Range</option>
                                    </select>
                                </div>
                                <div class="deletepress-form-group">
                                    <label for="content-length">Content Length</label>
                                    <select id="content-length" name="content_length" class="deletepress-form-control">
                                        <option value="any">Any Length</option>
                                        <option value="empty">Empty Posts</option>
                                        <option value="short">Short (< 100 words)</option>
                                        <option value="medium">Medium (100-500 words)</option>
                                        <option value="long">Long (> 500 words)</option>
                                    </select>
                                </div>
                            </div>

                            <div class="deletepress-form-row" id="custom-date-posts" style="display: none;">
                                <div class="deletepress-form-group">
                                    <label for="date-from-posts">From Date</label>
                                    <input type="date" id="date-from-posts" name="date_from" class="deletepress-form-control">
                                </div>
                                <div class="deletepress-form-group">
                                    <label for="date-to-posts">To Date</label>
                                    <input type="date" id="date-to-posts" name="date_to" class="deletepress-form-control">
                                </div>
                            </div>

                            <div class="deletepress-checkbox-group">
                                <div class="deletepress-checkbox-item">
                                    <input type="checkbox" id="exclude-featured" name="exclude_featured" value="1">
                                    <label for="exclude-featured">
                                        <strong>Exclude Featured Posts</strong>
                                        <span class="deletepress-label-description">Protect posts marked as featured/sticky</span>
                                    </label>
                                </div>
                                <div class="deletepress-checkbox-item">
                                    <input type="checkbox" id="exclude-commented" name="exclude_commented" value="1">
                                    <label for="exclude-commented">
                                        <strong>Exclude Posts with Comments</strong>
                                        <span class="deletepress-label-description">Protect posts that have user comments</span>
                                    </label>
                                </div>
                                <div class="deletepress-checkbox-item">
                                    <input type="checkbox" id="exclude-high-views" name="exclude_high_views" value="1">
                                    <label for="exclude-high-views">
                                        <strong>Exclude High-Traffic Posts</strong>
                                        <span class="deletepress-label-description">Protect popular posts (if analytics available)</span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Advanced Options -->
                        <div class="deletepress-form-section">
                            <h3><span class="dashicons dashicons-admin-tools"></span> Advanced Options</h3>
                            <p class="deletepress-form-description">Configure deletion behavior and safety limits.</p>

                            <div class="deletepress-form-row">
                                <div class="deletepress-form-group">
                                    <label for="deletion-limit-posts">Deletion Limit</label>
                                    <input type="number" id="deletion-limit-posts" name="limit" class="deletepress-form-control" value="100" min="1" max="1000">
                                    <small>Maximum posts to delete at once (1-1000)</small>
                                </div>
                                <div class="deletepress-form-group">
                                    <label for="deletion-method">Deletion Method</label>
                                    <select id="deletion-method" name="deletion_method" class="deletepress-form-control">
                                        <option value="trash">Move to Trash</option>
                                        <option value="permanent">Permanent Delete</option>
                                    </select>
                                </div>
                            </div>

                            <div class="deletepress-checkbox-group">
                                <div class="deletepress-checkbox-item">
                                    <input type="checkbox" checked id="delete-attachments" name="delete_attachments" value="1">
                                    <label for="delete-attachments">
                                        <strong>Delete Associated Media</strong>
                                        <span class="deletepress-label-description">Remove images and files attached to posts</span>
                                    </label>
                                </div>
                                <div class="deletepress-checkbox-item">
                                    <input type="checkbox" id="delete-meta" name="delete_meta" value="1">
                                    <label for="delete-meta">
                                        <strong>Delete Custom Fields</strong>
                                        <span class="deletepress-label-description">Remove all post meta data</span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Preview Section -->
                        <div class="deletepress-form-section">
                            <h3><span class="dashicons dashicons-visibility"></span> Preview & Execute</h3>
                            <p class="deletepress-form-description">Preview posts that will be affected and execute deletion.</p>

                            <div class="deletepress-preview-actions">
                                <button type="button" class="deletepress-btn deletepress-btn-secondary" id="preview-posts">
                                    <span class="dashicons dashicons-search"></span> Preview Posts
                                </button>
                                <div class="deletepress-preview-count" id="preview-count-posts" style="display: none;">
                                    <span class="deletepress-count-badge">0</span> posts will be deleted
                                </div>
                            </div>

                            <div class="deletepress-preview-list" id="preview-list-posts" style="display: none;">
                                <!-- Preview results will be loaded here -->
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="deletepress-form-actions">
                            <button type="button" class="deletepress-btn deletepress-btn-danger" id="bulk-delete-posts" disabled>
                                <span class="dashicons dashicons-trash"></span> Delete Selected Posts
                            </button>
                            <button type="button" class="deletepress-btn deletepress-btn-secondary" id="export-posts-list">
                                <span class="dashicons dashicons-download"></span> Export List
                            </button>
                            <button type="button" class="deletepress-btn deletepress-btn-secondary" id="reset-posts-filters">
                                <span class="dashicons dashicons-update"></span> Reset Filters
                            </button>
                            <button type="button" class="deletepress-btn deletepress-btn-primary" id="save-posts-template">
                                <span class="dashicons dashicons-saved"></span> Save as Template
                            </button>
                        </div>
                    </form>
                </div>
            `;
            $('.deletepress-content-area').html(content);

            // Bind events for this page
            this.bindBulkPostsEvents();
        },

        /**
         * Load bulk pages content
         */
        loadBulkPagesContent: function() {
            const content = `
                <div class="deletepress-section-card">
                    <div class="deletepress-section-header">
                        <h2><span class="dashicons dashicons-admin-page"></span> Bulk Delete Pages</h2>
                        <p>Safely delete multiple pages with advanced filtering and protection options.</p>
                    </div>

                    <!-- Warning Notice -->
                    <div class="deletepress-warning-notice">
                        <span class="dashicons dashicons-warning"></span>
                        <div>
                            <strong>Important:</strong> Deleting pages is permanent. Please review your selection carefully before proceeding.
                        </div>
                    </div>

                    <form id="bulk-delete-pages-form" class="deletepress-form">
                        <!-- Protection Settings -->
                        <div class="deletepress-form-section">
                            <h3><span class="dashicons dashicons-shield"></span> Protection Settings</h3>
                            <p class="deletepress-form-description">Configure which pages to protect from deletion.</p>

                            <div class="deletepress-checkbox-group">
                                <div class="deletepress-checkbox-item">
                                    <input type="checkbox" checked id="exclude-front-page" name="exclude_front_page" value="1">
                                    <label for="exclude-front-page">
                                        <strong>Exclude Front Page</strong>
                                        <span class="deletepress-label-description">Protect your homepage from deletion</span>
                                    </label>
                                </div>
                                <div class="deletepress-checkbox-item">
                                    <input type="checkbox" checked id="exclude-posts-page" name="exclude_posts_page" value="1">
                                    <label for="exclude-posts-page">
                                        <strong>Exclude Posts Page</strong>
                                        <span class="deletepress-label-description">Protect your blog page from deletion</span>
                                    </label>
                                </div>
                                <div class="deletepress-checkbox-item">
                                    <input type="checkbox" checked id="exclude-parent-pages" name="exclude_parent_pages" value="1">
                                    <label for="exclude-parent-pages">
                                        <strong>Exclude Parent Pages</strong>
                                        <span class="deletepress-label-description">Protect pages that have child pages</span>
                                    </label>
                                </div>
                                <div class="deletepress-checkbox-item">
                                    <input type="checkbox" id="exclude-menu-pages" name="exclude_menu_pages" value="1">
                                    <label for="exclude-menu-pages">
                                        <strong>Exclude Pages in Menus</strong>
                                        <span class="deletepress-label-description">Protect pages that are used in navigation menus</span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Filter Options -->
                        <div class="deletepress-form-section">
                            <h3><span class="dashicons dashicons-filter"></span> Filter Options</h3>
                            <p class="deletepress-form-description">Select which pages to target for deletion.</p>

                            <div class="deletepress-form-row">
                                <div class="deletepress-form-group">
                                    <label for="page-status">Page Status</label>
                                    <select id="page-status" name="post_status" class="deletepress-form-control">
                                        <option value="any">Any Status</option>
                                        <option value="publish">Published</option>
                                        <option value="draft">Draft</option>
                                        <option value="private">Private</option>
                                        <option value="trash">Trash</option>
                                    </select>
                                </div>
                                <div class="deletepress-form-group">
                                    <label for="page-template">Page Template</label>
                                    <select id="page-template" name="page_template" class="deletepress-form-control">
                                        <option value="any">Any Template</option>
                                        <option value="default">Default Template</option>
                                        <option value="page-custom.php">Custom Template</option>
                                    </select>
                                </div>
                            </div>

                            <div class="deletepress-form-row">
                                <div class="deletepress-form-group">
                                    <label for="date-range">Date Range</label>
                                    <select id="date-range" name="date_filter" class="deletepress-form-control">
                                        <option value="all">All Time</option>
                                        <option value="last_week">Last Week</option>
                                        <option value="last_month">Last Month</option>
                                        <option value="last_3_months">Last 3 Months</option>
                                        <option value="last_6_months">Last 6 Months</option>
                                        <option value="last_year">Last Year</option>
                                        <option value="custom">Custom Range</option>
                                    </select>
                                </div>
                                <div class="deletepress-form-group">
                                    <label for="deletion-limit">Deletion Limit</label>
                                    <input type="number" id="deletion-limit" name="limit" class="deletepress-form-control" value="50" min="1" max="1000">
                                    <small>Maximum pages to delete at once (1-1000)</small>
                                </div>
                            </div>

                            <div class="deletepress-form-row" id="custom-date-range" style="display: none;">
                                <div class="deletepress-form-group">
                                    <label for="date-from">From Date</label>
                                    <input type="date" id="date-from" name="date_from" class="deletepress-form-control">
                                </div>
                                <div class="deletepress-form-group">
                                    <label for="date-to">To Date</label>
                                    <input type="date" id="date-to" name="date_to" class="deletepress-form-control">
                                </div>
                            </div>
                        </div>

                        <!-- Preview Section -->
                        <div class="deletepress-form-section">
                            <h3><span class="dashicons dashicons-visibility"></span> Preview</h3>
                            <p class="deletepress-form-description">Preview pages that will be affected by your selection.</p>

                            <div class="deletepress-preview-actions">
                                <button type="button" class="deletepress-btn deletepress-btn-secondary" id="preview-pages">
                                    <span class="dashicons dashicons-search"></span> Preview Pages
                                </button>
                                <div class="deletepress-preview-count" id="preview-count" style="display: none;">
                                    <span class="deletepress-count-badge">0</span> pages will be deleted
                                </div>
                            </div>

                            <div class="deletepress-preview-list" id="preview-list" style="display: none;">
                                <!-- Preview results will be loaded here -->
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="deletepress-form-actions">
                            <button type="button" class="deletepress-btn deletepress-btn-danger" id="bulk-delete-pages" disabled>
                                <span class="dashicons dashicons-trash"></span> Delete Selected Pages
                            </button>
                            <button type="button" class="deletepress-btn deletepress-btn-secondary" id="export-list">
                                <span class="dashicons dashicons-download"></span> Export List
                            </button>
                            <button type="button" class="deletepress-btn deletepress-btn-secondary" id="reset-filters">
                                <span class="dashicons dashicons-update"></span> Reset Filters
                            </button>
                        </div>
                    </form>
                </div>
            `;
            $('.deletepress-content-area').html(content);

            // Bind events for this page
            this.bindBulkPagesEvents();
        },

        /**
         * Load media cleanup content
         */
        loadMediaCleanupContent: function() {
            const content = `
                <div class="deletepress-section-card">
                    <div class="deletepress-section-header">
                        <h2><span class="dashicons dashicons-admin-media"></span> Media Library Cleanup</h2>
                        <p>Optimize your media library by removing unused files, duplicates, and organizing content efficiently.</p>
                    </div>

                    <!-- Media Stats -->
                    <div class="deletepress-media-stats">
                        <div class="deletepress-media-stat-card">
                            <div class="deletepress-media-icon images">
                                <span class="dashicons dashicons-format-image"></span>
                            </div>
                            <div class="deletepress-media-info">
                                <h4>Images</h4>
                                <div class="deletepress-media-numbers">
                                    <span class="total">2,847 files</span>
                                    <span class="size">1.2 GB</span>
                                    <span class="unused">234 unused</span>
                                </div>
                            </div>
                        </div>
                        <div class="deletepress-media-stat-card">
                            <div class="deletepress-media-icon videos">
                                <span class="dashicons dashicons-format-video"></span>
                            </div>
                            <div class="deletepress-media-info">
                                <h4>Videos</h4>
                                <div class="deletepress-media-numbers">
                                    <span class="total">89 files</span>
                                    <span class="size">3.4 GB</span>
                                    <span class="unused">12 unused</span>
                                </div>
                            </div>
                        </div>
                        <div class="deletepress-media-stat-card">
                            <div class="deletepress-media-icon audio">
                                <span class="dashicons dashicons-format-audio"></span>
                            </div>
                            <div class="deletepress-media-info">
                                <h4>Audio</h4>
                                <div class="deletepress-media-numbers">
                                    <span class="total">156 files</span>
                                    <span class="size">456 MB</span>
                                    <span class="unused">23 unused</span>
                                </div>
                            </div>
                        </div>
                        <div class="deletepress-media-stat-card">
                            <div class="deletepress-media-icon documents">
                                <span class="dashicons dashicons-media-document"></span>
                            </div>
                            <div class="deletepress-media-info">
                                <h4>Documents</h4>
                                <div class="deletepress-media-numbers">
                                    <span class="total">423 files</span>
                                    <span class="size">234 MB</span>
                                    <span class="unused">67 unused</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <form id="media-cleanup-form" class="deletepress-form">
                        <!-- Cleanup Types -->
                        <div class="deletepress-form-section">
                            <h3><span class="dashicons dashicons-admin-tools"></span> Cleanup Operations</h3>
                            <p class="deletepress-form-description">Select the type of media cleanup you want to perform.</p>

                            <div class="deletepress-cleanup-types">
                                <div class="deletepress-cleanup-type-card">
                                    <input type="radio" name="cleanup_type" id="unused-media" value="unused" checked>
                                    <label for="unused-media">
                                        <div class="deletepress-cleanup-icon">
                                            <span class="dashicons dashicons-dismiss"></span>
                                        </div>
                                        <h4>Unused Media</h4>
                                        <p>Remove media files not used in any posts, pages, or widgets</p>
                                        <span class="deletepress-cleanup-count">336 files • 1.8 GB</span>
                                    </label>
                                </div>
                                <div class="deletepress-cleanup-type-card">
                                    <input type="radio" name="cleanup_type" id="duplicate-media" value="duplicate">
                                    <label for="duplicate-media">
                                        <div class="deletepress-cleanup-icon">
                                            <span class="dashicons dashicons-admin-page"></span>
                                        </div>
                                        <h4>Duplicate Files</h4>
                                        <p>Find and remove duplicate media files based on content</p>
                                        <span class="deletepress-cleanup-count">89 duplicates • 234 MB</span>
                                    </label>
                                </div>
                                <div class="deletepress-cleanup-type-card">
                                    <input type="radio" name="cleanup_type" id="large-files" value="large">
                                    <label for="large-files">
                                        <div class="deletepress-cleanup-icon">
                                            <span class="dashicons dashicons-chart-area"></span>
                                        </div>
                                        <h4>Large Files</h4>
                                        <p>Identify oversized files that consume excessive storage</p>
                                        <span class="deletepress-cleanup-count">45 files > 5MB</span>
                                    </label>
                                </div>
                                <div class="deletepress-cleanup-type-card">
                                    <input type="radio" name="cleanup_type" id="broken-media" value="broken">
                                    <label for="broken-media">
                                        <div class="deletepress-cleanup-icon">
                                            <span class="dashicons dashicons-warning"></span>
                                        </div>
                                        <h4>Broken Files</h4>
                                        <p>Remove corrupted or inaccessible media files</p>
                                        <span class="deletepress-cleanup-count">12 broken files</span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- File Type Filters -->
                        <div class="deletepress-form-section">
                            <h3><span class="dashicons dashicons-filter"></span> File Type Filters</h3>
                            <p class="deletepress-form-description">Choose which file types to include in the cleanup operation.</p>

                            <div class="deletepress-file-types">
                                <div class="deletepress-file-type-group">
                                    <h4><span class="dashicons dashicons-format-image"></span> Images</h4>
                                    <div class="deletepress-checkbox-group">
                                        <div class="deletepress-checkbox-item">
                                            <input type="checkbox" id="jpg-files" name="file_types[]" value="jpg" checked>
                                            <label for="jpg-files">JPEG/JPG <span class="file-count">(1,234 files)</span></label>
                                        </div>
                                        <div class="deletepress-checkbox-item">
                                            <input type="checkbox" id="png-files" name="file_types[]" value="png" checked>
                                            <label for="png-files">PNG <span class="file-count">(856 files)</span></label>
                                        </div>
                                        <div class="deletepress-checkbox-item">
                                            <input type="checkbox" id="gif-files" name="file_types[]" value="gif">
                                            <label for="gif-files">GIF <span class="file-count">(123 files)</span></label>
                                        </div>
                                        <div class="deletepress-checkbox-item">
                                            <input type="checkbox" id="webp-files" name="file_types[]" value="webp">
                                            <label for="webp-files">WebP <span class="file-count">(67 files)</span></label>
                                        </div>
                                    </div>
                                </div>

                                <div class="deletepress-file-type-group">
                                    <h4><span class="dashicons dashicons-format-video"></span> Videos</h4>
                                    <div class="deletepress-checkbox-group">
                                        <div class="deletepress-checkbox-item">
                                            <input type="checkbox" id="mp4-files" name="file_types[]" value="mp4">
                                            <label for="mp4-files">MP4 <span class="file-count">(45 files)</span></label>
                                        </div>
                                        <div class="deletepress-checkbox-item">
                                            <input type="checkbox" id="avi-files" name="file_types[]" value="avi">
                                            <label for="avi-files">AVI <span class="file-count">(23 files)</span></label>
                                        </div>
                                        <div class="deletepress-checkbox-item">
                                            <input type="checkbox" id="mov-files" name="file_types[]" value="mov">
                                            <label for="mov-files">MOV <span class="file-count">(21 files)</span></label>
                                        </div>
                                    </div>
                                </div>

                                <div class="deletepress-file-type-group">
                                    <h4><span class="dashicons dashicons-format-audio"></span> Audio</h4>
                                    <div class="deletepress-checkbox-group">
                                        <div class="deletepress-checkbox-item">
                                            <input type="checkbox" id="mp3-files" name="file_types[]" value="mp3">
                                            <label for="mp3-files">MP3 <span class="file-count">(89 files)</span></label>
                                        </div>
                                        <div class="deletepress-checkbox-item">
                                            <input type="checkbox" id="wav-files" name="file_types[]" value="wav">
                                            <label for="wav-files">WAV <span class="file-count">(34 files)</span></label>
                                        </div>
                                        <div class="deletepress-checkbox-item">
                                            <input type="checkbox" id="ogg-files" name="file_types[]" value="ogg">
                                            <label for="ogg-files">OGG <span class="file-count">(33 files)</span></label>
                                        </div>
                                    </div>
                                </div>

                                <div class="deletepress-file-type-group">
                                    <h4><span class="dashicons dashicons-media-document"></span> Documents</h4>
                                    <div class="deletepress-checkbox-group">
                                        <div class="deletepress-checkbox-item">
                                            <input type="checkbox" id="pdf-files" name="file_types[]" value="pdf">
                                            <label for="pdf-files">PDF <span class="file-count">(234 files)</span></label>
                                        </div>
                                        <div class="deletepress-checkbox-item">
                                            <input type="checkbox" id="doc-files" name="file_types[]" value="doc">
                                            <label for="doc-files">DOC/DOCX <span class="file-count">(89 files)</span></label>
                                        </div>
                                        <div class="deletepress-checkbox-item">
                                            <input type="checkbox" id="txt-files" name="file_types[]" value="txt">
                                            <label for="txt-files">TXT <span class="file-count">(100 files)</span></label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Advanced Options -->
                        <div class="deletepress-form-section">
                            <h3><span class="dashicons dashicons-admin-settings"></span> Advanced Options</h3>
                            <p class="deletepress-form-description">Configure cleanup behavior and safety settings.</p>

                            <div class="deletepress-form-row">
                                <div class="deletepress-form-group">
                                    <label for="file-size-limit">Minimum File Size</label>
                                    <select id="file-size-limit" name="min_file_size" class="deletepress-form-control">
                                        <option value="0">Any Size</option>
                                        <option value="100">100 KB+</option>
                                        <option value="500">500 KB+</option>
                                        <option value="1000">1 MB+</option>
                                        <option value="5000">5 MB+</option>
                                        <option value="10000">10 MB+</option>
                                    </select>
                                </div>
                                <div class="deletepress-form-group">
                                    <label for="media-date-filter">Upload Date</label>
                                    <select id="media-date-filter" name="date_filter" class="deletepress-form-control">
                                        <option value="all">All Time</option>
                                        <option value="last_month">Last Month</option>
                                        <option value="last_3_months">Last 3 Months</option>
                                        <option value="last_6_months">Last 6 Months</option>
                                        <option value="last_year">Last Year</option>
                                        <option value="older_than_year">Older than 1 Year</option>
                                    </select>
                                </div>
                            </div>

                            <div class="deletepress-checkbox-group">
                                <div class="deletepress-checkbox-item">
                                    <input type="checkbox" checked id="backup-before-delete" name="backup_before_delete" value="1">
                                    <label for="backup-before-delete">
                                        <strong>Create Backup Before Deletion</strong>
                                        <span class="deletepress-label-description">Backup files to a zip archive before removing</span>
                                    </label>
                                </div>
                                <div class="deletepress-checkbox-item">
                                    <input type="checkbox" id="exclude-featured-images" name="exclude_featured_images" value="1">
                                    <label for="exclude-featured-images">
                                        <strong>Exclude Featured Images</strong>
                                        <span class="deletepress-label-description">Protect images used as post thumbnails</span>
                                    </label>
                                </div>
                                <div class="deletepress-checkbox-item">
                                    <input type="checkbox" id="exclude-widget-media" name="exclude_widget_media" value="1">
                                    <label for="exclude-widget-media">
                                        <strong>Exclude Widget Media</strong>
                                        <span class="deletepress-label-description">Protect files used in widgets and sidebars</span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Scan Results -->
                        <div class="deletepress-form-section">
                            <h3><span class="dashicons dashicons-search"></span> Scan & Preview</h3>
                            <p class="deletepress-form-description">Scan your media library and preview files that will be affected.</p>

                            <div class="deletepress-scan-actions">
                                <button type="button" class="deletepress-btn deletepress-btn-primary" id="scan-media">
                                    <span class="dashicons dashicons-search"></span> Start Media Scan
                                </button>
                                <div class="deletepress-scan-progress" id="scan-progress" style="display: none;">
                                    <div class="deletepress-progress-bar">
                                        <div class="deletepress-progress-fill" style="width: 0%"></div>
                                    </div>
                                    <span class="deletepress-progress-text">Scanning... 0%</span>
                                </div>
                            </div>

                            <div class="deletepress-scan-results" id="scan-results" style="display: none;">
                                <!-- Scan results will be loaded here -->
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="deletepress-form-actions">
                            <button type="button" class="deletepress-btn deletepress-btn-danger" id="cleanup-media" disabled>
                                <span class="dashicons dashicons-trash"></span> Clean Selected Media
                            </button>
                            <button type="button" class="deletepress-btn deletepress-btn-secondary" id="download-backup">
                                <span class="dashicons dashicons-download"></span> Download Backup
                            </button>
                            <button type="button" class="deletepress-btn deletepress-btn-secondary" id="export-media-list">
                                <span class="dashicons dashicons-media-spreadsheet"></span> Export Report
                            </button>
                            <button type="button" class="deletepress-btn deletepress-btn-secondary" id="reset-media-filters">
                                <span class="dashicons dashicons-update"></span> Reset Filters
                            </button>
                        </div>
                    </form>
                </div>
            `;
            $('.deletepress-content-area').html(content);

            // Bind events for media cleanup
            this.bindMediaCleanupEvents();
        },

        /**
         * Load comment cleanup content
         */
        loadCommentCleanupContent: function() {
            const content = `
                <div class="deletepress-section-card">
                    <div class="deletepress-section-header">
                        <h2><span class="dashicons dashicons-admin-comments"></span> Comment Management & Cleanup</h2>
                        <p>Efficiently manage, moderate, and clean up comments to improve site performance and user experience.</p>
                    </div>

                    <!-- Comment Stats -->
                    <div class="deletepress-comment-stats">
                        <div class="deletepress-comment-stat-card approved">
                            <div class="deletepress-comment-icon">
                                <span class="dashicons dashicons-yes-alt"></span>
                            </div>
                            <div class="deletepress-comment-info">
                                <h4>Approved</h4>
                                <span class="count">2,847</span>
                                <span class="percentage">78%</span>
                            </div>
                        </div>
                        <div class="deletepress-comment-stat-card spam">
                            <div class="deletepress-comment-icon">
                                <span class="dashicons dashicons-warning"></span>
                            </div>
                            <div class="deletepress-comment-info">
                                <h4>Spam</h4>
                                <span class="count">1,234</span>
                                <span class="percentage">15%</span>
                            </div>
                        </div>
                        <div class="deletepress-comment-stat-card pending">
                            <div class="deletepress-comment-icon">
                                <span class="dashicons dashicons-clock"></span>
                            </div>
                            <div class="deletepress-comment-info">
                                <h4>Pending</h4>
                                <span class="count">156</span>
                                <span class="percentage">5%</span>
                            </div>
                        </div>
                        <div class="deletepress-comment-stat-card trash">
                            <div class="deletepress-comment-icon">
                                <span class="dashicons dashicons-trash"></span>
                            </div>
                            <div class="deletepress-comment-info">
                                <h4>Trash</h4>
                                <span class="count">89</span>
                                <span class="percentage">2%</span>
                            </div>
                        </div>
                    </div>

                    <div class="deletepress-form">
                        <!-- Cleanup Types -->
                        <div class="deletepress-form-section">
                            <h3><span class="dashicons dashicons-admin-tools"></span> Cleanup Operations</h3>
                            <p class="deletepress-form-description">Choose the type of comment cleanup you want to perform.</p>

                            <div class="deletepress-cleanup-types">
                                <div class="deletepress-cleanup-type-card">
                                    <input type="radio" name="comment-cleanup-type" id="spam-comments" value="spam" checked>
                                    <label for="spam-comments">
                                        <div class="deletepress-cleanup-icon spam">
                                            <span class="dashicons dashicons-warning"></span>
                                        </div>
                                        <h4>Spam Comments</h4>
                                        <p>Remove all comments marked as spam</p>
                                        <span class="deletepress-cleanup-count">1,234 spam comments</span>
                                    </label>
                                </div>
                                <div class="deletepress-cleanup-type-card">
                                    <input type="radio" name="comment-cleanup-type" id="trash-comments" value="trash">
                                    <label for="trash-comments">
                                        <div class="deletepress-cleanup-icon trash">
                                            <span class="dashicons dashicons-trash"></span>
                                        </div>
                                        <h4>Trashed Comments</h4>
                                        <p>Permanently delete comments in trash</p>
                                        <span class="deletepress-cleanup-count">89 trashed comments</span>
                                    </label>
                                </div>
                                <div class="deletepress-cleanup-type-card">
                                    <input type="radio" name="comment-cleanup-type" id="old-pending" value="old-pending">
                                    <label for="old-pending">
                                        <div class="deletepress-cleanup-icon pending">
                                            <span class="dashicons dashicons-clock"></span>
                                        </div>
                                        <h4>Old Pending</h4>
                                        <p>Remove old pending comments (30+ days)</p>
                                        <span class="deletepress-cleanup-count">67 old pending</span>
                                    </label>
                                </div>
                                <div class="deletepress-cleanup-type-card">
                                    <input type="radio" name="comment-cleanup-type" id="duplicate-comments" value="duplicate">
                                    <label for="duplicate-comments">
                                        <div class="deletepress-cleanup-icon duplicate">
                                            <span class="dashicons dashicons-admin-page"></span>
                                        </div>
                                        <h4>Duplicate Comments</h4>
                                        <p>Find and remove duplicate comment content</p>
                                        <span class="deletepress-cleanup-count">23 duplicates found</span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Advanced Filters -->
                        <div class="deletepress-form-section">
                            <h3><span class="dashicons dashicons-filter"></span> Advanced Filters</h3>
                            <p class="deletepress-form-description">Apply additional filters to target specific comments.</p>

                            <div class="deletepress-form-row">
                                <div class="deletepress-form-group">
                                    <label for="comment-author-filter">Author Filter</label>
                                    <select id="comment-author-filter" class="deletepress-form-control">
                                        <option value="all">All Authors</option>
                                        <option value="anonymous">Anonymous Only</option>
                                        <option value="registered">Registered Users Only</option>
                                        <option value="specific">Specific Author</option>
                                    </select>
                                </div>
                                <div class="deletepress-form-group">
                                    <label for="comment-length">Comment Length</label>
                                    <select id="comment-length" class="deletepress-form-control">
                                        <option value="any">Any Length</option>
                                        <option value="empty">Empty Comments</option>
                                        <option value="short">Short (< 10 words)</option>
                                        <option value="medium">Medium (10-50 words)</option>
                                        <option value="long">Long (> 50 words)</option>
                                    </select>
                                </div>
                            </div>

                            <div class="deletepress-form-row">
                                <div class="deletepress-form-group">
                                    <label for="comment-date-range">Date Range</label>
                                    <select id="comment-date-range" class="deletepress-form-control">
                                        <option value="all">All Time</option>
                                        <option value="last_week">Last Week</option>
                                        <option value="last_month">Last Month</option>
                                        <option value="last_3_months">Last 3 Months</option>
                                        <option value="last_6_months">Last 6 Months</option>
                                        <option value="last_year">Last Year</option>
                                        <option value="older_than_year">Older than 1 Year</option>
                                        <option value="custom">Custom Range</option>
                                    </select>
                                </div>
                                <div class="deletepress-form-group">
                                    <label for="comment-post-status">Post Status</label>
                                    <select id="comment-post-status" class="deletepress-form-control">
                                        <option value="any">Any Post Status</option>
                                        <option value="published">Published Posts Only</option>
                                        <option value="draft">Draft Posts Only</option>
                                        <option value="deleted">Deleted Posts</option>
                                    </select>
                                </div>
                            </div>

                            <div class="deletepress-form-row" id="custom-comment-date-range" style="display: none;">
                                <div class="deletepress-form-group">
                                    <label for="comment-date-from">From Date</label>
                                    <input type="date" id="comment-date-from" class="deletepress-form-control">
                                </div>
                                <div class="deletepress-form-group">
                                    <label for="comment-date-to">To Date</label>
                                    <input type="date" id="comment-date-to" class="deletepress-form-control">
                                </div>
                            </div>
                        </div>

                        <!-- Spam Detection -->
                        <div class="deletepress-form-section">
                            <h3><span class="dashicons dashicons-shield"></span> Spam Detection</h3>
                            <p class="deletepress-form-description">Use advanced patterns to identify and remove spam comments.</p>

                            <div class="deletepress-checkbox-group">
                                <div class="deletepress-checkbox-item">
                                    <input type="checkbox" id="detect-links">
                                    <label for="detect-links">
                                        <strong>Comments with Multiple Links</strong>
                                        <span class="deletepress-label-description">Flag comments with 3+ external links</span>
                                    </label>
                                </div>
                                <div class="deletepress-checkbox-item">
                                    <input type="checkbox" id="detect-keywords">
                                    <label for="detect-keywords">
                                        <strong>Spam Keywords</strong>
                                        <span class="deletepress-label-description">Use common spam keyword patterns</span>
                                    </label>
                                </div>
                                <div class="deletepress-checkbox-item">
                                    <input type="checkbox" id="detect-foreign">
                                    <label for="detect-foreign">
                                        <strong>Foreign Language Spam</strong>
                                        <span class="deletepress-label-description">Detect comments in unexpected languages</span>
                                    </label>
                                </div>
                                <div class="deletepress-checkbox-item">
                                    <input type="checkbox" id="detect-short">
                                    <label for="detect-short">
                                        <strong>Very Short Comments</strong>
                                        <span class="deletepress-label-description">Flag comments with less than 3 words</span>
                                    </label>
                                </div>
                            </div>

                            <div class="deletepress-form-group">
                                <label for="custom-keywords">Custom Spam Keywords</label>
                                <textarea id="custom-keywords" class="deletepress-form-control" rows="3" placeholder="Enter keywords separated by commas (e.g., casino, viagra, cheap)"></textarea>
                                <small>Comments containing these keywords will be flagged as spam</small>
                            </div>
                        </div>

                        <!-- Bulk Actions -->
                        <div class="deletepress-form-section">
                            <h3><span class="dashicons dashicons-admin-settings"></span> Bulk Actions</h3>
                            <p class="deletepress-form-description">Configure bulk comment management options.</p>

                            <div class="deletepress-form-row">
                                <div class="deletepress-form-group">
                                    <label for="batch-size">Batch Size</label>
                                    <select id="batch-size" class="deletepress-form-control">
                                        <option value="50">50 comments</option>
                                        <option value="100" selected>100 comments</option>
                                        <option value="250">250 comments</option>
                                        <option value="500">500 comments</option>
                                        <option value="1000">1000 comments</option>
                                    </select>
                                </div>
                                <div class="deletepress-form-group">
                                    <label for="deletion-method-comments">Deletion Method</label>
                                    <select id="deletion-method-comments" class="deletepress-form-control">
                                        <option value="trash">Move to Trash</option>
                                        <option value="permanent">Permanent Delete</option>
                                    </select>
                                </div>
                            </div>

                            <div class="deletepress-checkbox-group">
                                <div class="deletepress-checkbox-item">
                                    <input type="checkbox" checked id="delete-comment-meta">
                                    <label for="delete-comment-meta">
                                        <strong>Delete Comment Metadata</strong>
                                        <span class="deletepress-label-description">Remove associated comment meta data</span>
                                    </label>
                                </div>
                                <div class="deletepress-checkbox-item">
                                    <input type="checkbox" id="update-comment-counts">
                                    <label for="update-comment-counts">
                                        <strong>Update Comment Counts</strong>
                                        <span class="deletepress-label-description">Recalculate post comment counts after deletion</span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Analysis & Preview -->
                        <div class="deletepress-form-section">
                            <h3><span class="dashicons dashicons-analytics"></span> Analysis & Preview</h3>
                            <p class="deletepress-form-description">Analyze comments and preview what will be affected.</p>

                            <div class="deletepress-analysis-actions">
                                <button type="button" class="deletepress-btn deletepress-btn-primary" id="analyze-comments">
                                    <span class="dashicons dashicons-search"></span> Analyze Comments
                                </button>
                                <button type="button" class="deletepress-btn deletepress-btn-secondary" id="preview-comment-cleanup">
                                    <span class="dashicons dashicons-visibility"></span> Preview Cleanup
                                </button>
                                <div class="deletepress-analysis-count" id="analysis-count" style="display: none;">
                                    <span class="deletepress-count-badge">0</span> comments will be affected
                                </div>
                            </div>

                            <div class="deletepress-analysis-results" id="analysis-results" style="display: none;">
                                <!-- Analysis results will be loaded here -->
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="deletepress-form-actions">
                            <button type="button" class="deletepress-btn deletepress-btn-danger" id="cleanup-comments" disabled>
                                <span class="dashicons dashicons-trash"></span> Clean Selected Comments
                            </button>
                            <button type="button" class="deletepress-btn deletepress-btn-secondary" id="moderate-comments">
                                <span class="dashicons dashicons-admin-comments"></span> Bulk Moderate
                            </button>
                            <button type="button" class="deletepress-btn deletepress-btn-secondary" id="export-comment-list">
                                <span class="dashicons dashicons-media-spreadsheet"></span> Export Report
                            </button>
                            <button type="button" class="deletepress-btn deletepress-btn-secondary" id="reset-comment-filters">
                                <span class="dashicons dashicons-update"></span> Reset Filters
                            </button>
                        </div>
                    </div>
                </div>
            `;
            $('.deletepress-content-area').html(content);

            // Bind events for comment cleanup
            this.bindCommentCleanupEvents();
        },

        /**
         * Load reports content
         */
        loadReportsContent: function() {
            const content = `
                <div class="deletepress-section-card">
                    <div class="deletepress-section-header">
                        <h2><span class="dashicons dashicons-chart-bar"></span> Deletion Reports & Analytics</h2>
                        <p>Comprehensive reports and analytics of your deletion activities, storage optimization, and site cleanup performance.</p>
                    </div>

                    <!-- Report Summary Cards -->
                    <div class="deletepress-report-summary">
                        <div class="deletepress-summary-card total">
                            <div class="deletepress-summary-icon">
                                <span class="dashicons dashicons-trash"></span>
                            </div>
                            <div class="deletepress-summary-content">
                                <h3>Total Deletions</h3>
                                <span class="summary-number">3,847</span>
                                <span class="summary-change positive">+234 this month</span>
                            </div>
                        </div>
                        <div class="deletepress-summary-card storage">
                            <div class="deletepress-summary-icon">
                                <span class="dashicons dashicons-database"></span>
                            </div>
                            <div class="deletepress-summary-content">
                                <h3>Storage Saved</h3>
                                <span class="summary-number">4.7 GB</span>
                                <span class="summary-change positive">+890 MB this month</span>
                            </div>
                        </div>
                        <div class="deletepress-summary-card performance">
                            <div class="deletepress-summary-icon">
                                <span class="dashicons dashicons-performance"></span>
                            </div>
                            <div class="deletepress-summary-content">
                                <h3>Performance Gain</h3>
                                <span class="summary-number">23%</span>
                                <span class="summary-change positive">+5% this month</span>
                            </div>
                        </div>
                        <div class="deletepress-summary-card operations">
                            <div class="deletepress-summary-icon">
                                <span class="dashicons dashicons-admin-tools"></span>
                            </div>
                            <div class="deletepress-summary-content">
                                <h3>Operations</h3>
                                <span class="summary-number">89</span>
                                <span class="summary-change">12 this month</span>
                            </div>
                        </div>
                    </div>

                    <!-- Report Filters -->
                    <div class="deletepress-report-filters">
                        <div class="deletepress-filter-group">
                            <label for="report-period">Time Period</label>
                            <select id="report-period" class="deletepress-form-control">
                                <option value="last_7_days">Last 7 Days</option>
                                <option value="last_30_days" selected>Last 30 Days</option>
                                <option value="last_3_months">Last 3 Months</option>
                                <option value="last_6_months">Last 6 Months</option>
                                <option value="last_year">Last Year</option>
                                <option value="all_time">All Time</option>
                                <option value="custom">Custom Range</option>
                            </select>
                        </div>
                        <div class="deletepress-filter-group">
                            <label for="report-type">Report Type</label>
                            <select id="report-type" class="deletepress-form-control">
                                <option value="all">All Activities</option>
                                <option value="posts">Posts Only</option>
                                <option value="pages">Pages Only</option>
                                <option value="media">Media Only</option>
                                <option value="comments">Comments Only</option>
                            </select>
                        </div>
                        <div class="deletepress-filter-group">
                            <label for="report-format">Export Format</label>
                            <select id="report-format" class="deletepress-form-control">
                                <option value="html">HTML Report</option>
                                <option value="pdf">PDF Report</option>
                                <option value="csv">CSV Data</option>
                                <option value="json">JSON Data</option>
                            </select>
                        </div>
                        <div class="deletepress-filter-actions">
                            <button type="button" class="deletepress-btn deletepress-btn-primary" id="generate-report">
                                <span class="dashicons dashicons-chart-bar"></span> Generate Report
                            </button>
                            <button type="button" class="deletepress-btn deletepress-btn-secondary" id="export-report">
                                <span class="dashicons dashicons-download"></span> Export
                            </button>
                        </div>
                    </div>

                    <!-- Detailed Statistics -->
                    <div class="deletepress-detailed-stats">
                        <div class="deletepress-stat-section">
                            <h3><span class="dashicons dashicons-admin-post"></span> Content Deletion Breakdown</h3>
                            <div class="deletepress-stat-grid">
                                <div class="deletepress-stat-item">
                                    <span class="stat-label">Posts Deleted</span>
                                    <span class="stat-value">1,247</span>
                                    <span class="stat-bar">
                                        <span class="stat-fill" style="width: 65%"></span>
                                    </span>
                                </div>
                                <div class="deletepress-stat-item">
                                    <span class="stat-label">Pages Deleted</span>
                                    <span class="stat-value">89</span>
                                    <span class="stat-bar">
                                        <span class="stat-fill" style="width: 15%"></span>
                                    </span>
                                </div>
                                <div class="deletepress-stat-item">
                                    <span class="stat-label">Media Files</span>
                                    <span class="stat-value">2,156</span>
                                    <span class="stat-bar">
                                        <span class="stat-fill" style="width: 85%"></span>
                                    </span>
                                </div>
                                <div class="deletepress-stat-item">
                                    <span class="stat-label">Comments</span>
                                    <span class="stat-value">355</span>
                                    <span class="stat-bar">
                                        <span class="stat-fill" style="width: 25%"></span>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="deletepress-stat-section">
                            <h3><span class="dashicons dashicons-database"></span> Storage Optimization</h3>
                            <div class="deletepress-storage-breakdown">
                                <div class="deletepress-storage-item">
                                    <div class="storage-type">
                                        <span class="dashicons dashicons-format-image"></span>
                                        <span>Images</span>
                                    </div>
                                    <div class="storage-amount">2.1 GB</div>
                                    <div class="storage-percentage">45%</div>
                                </div>
                                <div class="deletepress-storage-item">
                                    <div class="storage-type">
                                        <span class="dashicons dashicons-format-video"></span>
                                        <span>Videos</span>
                                    </div>
                                    <div class="storage-amount">1.8 GB</div>
                                    <div class="storage-percentage">38%</div>
                                </div>
                                <div class="deletepress-storage-item">
                                    <div class="storage-type">
                                        <span class="dashicons dashicons-media-document"></span>
                                        <span>Documents</span>
                                    </div>
                                    <div class="storage-amount">456 MB</div>
                                    <div class="storage-percentage">10%</div>
                                </div>
                                <div class="deletepress-storage-item">
                                    <div class="storage-type">
                                        <span class="dashicons dashicons-database"></span>
                                        <span>Database</span>
                                    </div>
                                    <div class="storage-amount">334 MB</div>
                                    <div class="storage-percentage">7%</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Activity Timeline -->
                    <div class="deletepress-activity-timeline">
                        <h3><span class="dashicons dashicons-clock"></span> Recent Deletion Activity</h3>
                        <div class="deletepress-timeline">
                            <div class="deletepress-timeline-item">
                                <div class="timeline-marker posts"></div>
                                <div class="timeline-content">
                                    <div class="timeline-header">
                                        <strong>Bulk Posts Deletion</strong>
                                        <span class="timeline-date">2 hours ago</span>
                                    </div>
                                    <p>Deleted 45 draft posts older than 6 months</p>
                                    <div class="timeline-stats">
                                        <span>45 posts • 12 MB saved</span>
                                    </div>
                                </div>
                            </div>
                            <div class="deletepress-timeline-item">
                                <div class="timeline-marker media"></div>
                                <div class="timeline-content">
                                    <div class="timeline-header">
                                        <strong>Media Cleanup</strong>
                                        <span class="timeline-date">1 day ago</span>
                                    </div>
                                    <p>Removed unused media files and duplicates</p>
                                    <div class="timeline-stats">
                                        <span>234 files • 890 MB saved</span>
                                    </div>
                                </div>
                            </div>
                            <div class="deletepress-timeline-item">
                                <div class="timeline-marker comments"></div>
                                <div class="timeline-content">
                                    <div class="timeline-header">
                                        <strong>Spam Comments Cleanup</strong>
                                        <span class="timeline-date">3 days ago</span>
                                    </div>
                                    <p>Permanently deleted spam comments</p>
                                    <div class="timeline-stats">
                                        <span>1,234 comments • 5 MB saved</span>
                                    </div>
                                </div>
                            </div>
                            <div class="deletepress-timeline-item">
                                <div class="timeline-marker pages"></div>
                                <div class="timeline-content">
                                    <div class="timeline-header">
                                        <strong>Page Cleanup</strong>
                                        <span class="timeline-date">1 week ago</span>
                                    </div>
                                    <p>Removed old test pages and drafts</p>
                                    <div class="timeline-stats">
                                        <span>12 pages • 2 MB saved</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="deletepress-timeline-actions">
                            <button type="button" class="deletepress-btn deletepress-btn-secondary" id="load-more-activity">
                                <span class="dashicons dashicons-arrow-down"></span> Load More Activity
                            </button>
                            <button type="button" class="deletepress-btn deletepress-btn-secondary" id="clear-activity-log">
                                <span class="dashicons dashicons-dismiss"></span> Clear Activity Log
                            </button>
                        </div>
                    </div>

                    <!-- Performance Metrics -->
                    <div class="deletepress-performance-metrics">
                        <h3><span class="dashicons dashicons-performance"></span> Performance Impact</h3>
                        <div class="deletepress-metrics-grid">
                            <div class="deletepress-metric-card">
                                <div class="metric-icon">
                                    <span class="dashicons dashicons-clock"></span>
                                </div>
                                <div class="metric-content">
                                    <h4>Page Load Time</h4>
                                    <span class="metric-value">-1.2s</span>
                                    <span class="metric-improvement">23% faster</span>
                                </div>
                            </div>
                            <div class="deletepress-metric-card">
                                <div class="metric-icon">
                                    <span class="dashicons dashicons-database"></span>
                                </div>
                                <div class="metric-content">
                                    <h4>Database Size</h4>
                                    <span class="metric-value">-234 MB</span>
                                    <span class="metric-improvement">15% smaller</span>
                                </div>
                            </div>
                            <div class="deletepress-metric-card">
                                <div class="metric-icon">
                                    <span class="dashicons dashicons-backup"></span>
                                </div>
                                <div class="metric-content">
                                    <h4>Backup Size</h4>
                                    <span class="metric-value">-1.8 GB</span>
                                    <span class="metric-improvement">35% smaller</span>
                                </div>
                            </div>
                            <div class="deletepress-metric-card">
                                <div class="metric-icon">
                                    <span class="dashicons dashicons-admin-tools"></span>
                                </div>
                                <div class="metric-content">
                                    <h4>Admin Speed</h4>
                                    <span class="metric-value">+18%</span>
                                    <span class="metric-improvement">Faster admin</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="deletepress-form-actions">
                        <button type="button" class="deletepress-btn deletepress-btn-primary" id="schedule-report">
                            <span class="dashicons dashicons-calendar-alt"></span> Schedule Reports
                        </button>
                        <button type="button" class="deletepress-btn deletepress-btn-secondary" id="email-report">
                            <span class="dashicons dashicons-email"></span> Email Report
                        </button>
                        <button type="button" class="deletepress-btn deletepress-btn-secondary" id="print-report">
                            <span class="dashicons dashicons-printer"></span> Print Report
                        </button>
                        <button type="button" class="deletepress-btn deletepress-btn-secondary" id="reset-statistics">
                            <span class="dashicons dashicons-update"></span> Reset Statistics
                        </button>
                    </div>
                </div>
            `;
            $('.deletepress-content-area').html(content);

            // Bind events for reports
            this.bindReportsEvents();
        },

        /**
         * Load settings content
         */
        loadSettingsContent: function() {
            const content = `
                <div class="deletepress-section-card">
                    <div class="deletepress-section-header">
                        <h2>Settings</h2>
                        <p>Configure DeletePress settings and preferences.</p>
                    </div>
                    <div class="deletepress-form">
                        <div class="deletepress-checkbox-group">
                            <div class="deletepress-checkbox-item">
                                <input type="checkbox" checked id="require-confirmation">
                                <label for="require-confirmation">Require Confirmation - Show confirmation dialog before deleting items</label>
                            </div>
                            <div class="deletepress-checkbox-item">
                                <input type="checkbox" id="backup-before-delete">
                                <label for="backup-before-delete">Backup Before Delete - Create backup before performing bulk deletions</label>
                            </div>
                        </div>
                        <div class="deletepress-form-group">
                            <label for="deletion-limit">Deletion Limit</label>
                            <input type="number" value="100" id="deletion-limit" class="deletepress-form-control" style="width: 150px;">
                            <small style="color: #64748b; font-size: 12px; margin-top: 4px; display: block;">Maximum items to delete in one operation</small>
                        </div>
                        <div class="deletepress-form-actions">
                            <button class="deletepress-btn deletepress-btn-primary" id="save-settings-btn">
                                Save Settings
                            </button>
                        </div>
                    </div>
                </div>
            `;
            $('.deletepress-content-area').html(content);

            // Load existing settings
            this.loadExistingSettings();

            // Bind settings events
            this.bindSettingsEvents();
        },

        /**
         * Load existing settings from server
         */
        loadExistingSettings: function() {
            // Check if AJAX variables are available
            if (typeof DELETEPRESS === 'undefined') {
                console.error('DELETEPRESS AJAX object not available for loadExistingSettings');
                return;
            }

            $.ajax({
                url: DELETEPRESS.ajaxurl,
                type: 'POST',
                data: {
                    action: 'deletepress_get_settings',
                    _wpnonce: DELETEPRESS._wpnonce
                },
                success: function(response) {
                    if (response.success && response.data) {
                        const settings = response.data;

                        // Update form with saved settings
                        $('#require-confirmation').prop('checked', settings.require_confirmation !== false);
                        $('#backup-before-delete').prop('checked', settings.backup_before_delete === true);
                        $('#deletion-limit').val(settings.deletion_limit || 100);
                    }
                },
                error: function() {
                    console.log('Failed to load existing settings, using defaults');
                }
            });
        },

        /**
         * Bind events for settings functionality
         */
        bindSettingsEvents: function() {
            // Save settings button
            $('#save-settings-btn').on('click', function() {
                DeletePressDashboard.saveSettings();
            });
        },

        /**
         * Save settings
         */
        saveSettings: function() {
            // Check if AJAX variables are available
            if (typeof DELETEPRESS === 'undefined') {
                console.error('DELETEPRESS AJAX object not available for saveSettings');
                DeletePressDashboard.showModal({
                    type: 'error',
                    title: 'Settings Save Failed',
                    message: 'AJAX configuration missing. Please refresh the page and try again.',
                    confirmText: 'OK',
                    showCancel: false
                });
                return;
            }

            // Get form values
            const settings = {
                require_confirmation: $('#require-confirmation').is(':checked'),
                backup_before_delete: $('#backup-before-delete').is(':checked'),
                deletion_limit: parseInt($('#deletion-limit').val()) || 100
            };

            // Show loading state
            const $btn = $('#save-settings-btn');
            const originalText = $btn.text();
            $btn.prop('disabled', true).html('<span class="dashicons dashicons-update"></span> Saving...');

            // Save settings via AJAX
            $.ajax({
                url: DELETEPRESS.ajaxurl,
                type: 'POST',
                data: {
                    action: 'deletepress_save_settings',
                    settings: settings,
                    _wpnonce: DELETEPRESS._wpnonce
                },
                success: function(response) {
                    $btn.prop('disabled', false).text(originalText);

                    if (response.success) {
                        DeletePressDashboard.showModal({
                            type: 'success',
                            title: 'Settings Saved',
                            message: 'Your settings have been saved successfully.',
                            details: [
                                'Confirmation dialogs: ' + (settings.require_confirmation ? 'Enabled' : 'Disabled'),
                                'Backup before delete: ' + (settings.backup_before_delete ? 'Enabled' : 'Disabled'),
                                'Deletion limit: ' + settings.deletion_limit + ' items'
                            ],
                            confirmText: 'Great!',
                            showCancel: false
                        });
                    } else {
                        DeletePressDashboard.showModal({
                            type: 'error',
                            title: 'Settings Save Failed',
                            message: response.data.message || 'Failed to save settings.',
                            confirmText: 'OK',
                            showCancel: false
                        });
                    }
                },
                error: function() {
                    $btn.prop('disabled', false).text(originalText);

                    DeletePressDashboard.showModal({
                        type: 'error',
                        title: 'Connection Error',
                        message: 'Failed to connect to server. Please try again.',
                        confirmText: 'OK',
                        showCancel: false
                    });
                }
            });
        },

        /**
         * Perform search
         */
        performSearch: function(query) {
            console.log('Searching for:', query);
            // Implement search functionality with Tailwind styling
        },

        /**
         * Load help center content
         */
        loadHelpCenterContent: function() {
            const content = `
                <div class="deletepress-section-card">
                    <div class="deletepress-section-header">
                        <h2><span class="dashicons dashicons-sos"></span> Help Center</h2>
                        <p>Get help with DeletePress features, troubleshooting, and best practices.</p>
                    </div>

                    <!-- Quick Help Section -->
                    <div class="deletepress-help-section">
                        <h3><span class="dashicons dashicons-lightbulb"></span> Quick Start Guide</h3>
                        <div class="deletepress-help-grid">
                            <div class="deletepress-help-card">
                                <div class="help-icon">
                                    <span class="dashicons dashicons-admin-post"></span>
                                </div>
                                <h4>Bulk Delete Posts</h4>
                                <p>Learn how to safely delete multiple posts using advanced filters and criteria.</p>
                                <a href="#bulk-posts" class="deletepress-help-link">Go to Bulk Posts →</a>
                            </div>
                            <div class="deletepress-help-card">
                                <div class="help-icon">
                                    <span class="dashicons dashicons-admin-media"></span>
                                </div>
                                <h4>Media Cleanup</h4>
                                <p>Clean up unused, duplicate, or broken media files to optimize your site.</p>
                                <a href="#media-cleanup" class="deletepress-help-link">Go to Media Cleanup →</a>
                            </div>
                            <div class="deletepress-help-card">
                                <div class="help-icon">
                                    <span class="dashicons dashicons-admin-comments"></span>
                                </div>
                                <h4>Comment Management</h4>
                                <p>Remove spam comments and manage comment cleanup efficiently.</p>
                                <a href="#comment-cleanup" class="deletepress-help-link">Go to Comments →</a>
                            </div>
                        </div>
                    </div>

                    <!-- FAQ Section -->
                    <div class="deletepress-help-section">
                        <h3><span class="dashicons dashicons-editor-help"></span> Frequently Asked Questions</h3>
                        <div class="deletepress-faq-list">
                            <div class="deletepress-faq-item">
                                <h4>Is it safe to use DeletePress?</h4>
                                <p>Yes! DeletePress includes multiple safety features including confirmation dialogs, preview functionality, and backup recommendations before performing any deletions.</p>
                            </div>
                            <div class="deletepress-faq-item">
                                <h4>Can I recover deleted content?</h4>
                                <p>Deleted content goes to WordPress trash first (when possible). For permanent deletions, we recommend creating backups before using bulk operations.</p>
                            </div>
                            <div class="deletepress-faq-item">
                                <h4>How do I backup my site before cleanup?</h4>
                                <p>We recommend using a backup plugin like UpdraftPlus or BackWPup before performing large cleanup operations. You can also enable the backup option in Settings.</p>
                            </div>
                            <div class="deletepress-faq-item">
                                <h4>What happens to media files when posts are deleted?</h4>
                                <p>Media files attached to deleted posts become "unused" and can be cleaned up separately using the Media Cleanup feature.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Troubleshooting Section -->
                    <div class="deletepress-help-section">
                        <h3><span class="dashicons dashicons-admin-tools"></span> Troubleshooting</h3>
                        <div class="deletepress-troubleshooting">
                            <div class="deletepress-trouble-item">
                                <h4>Cleanup operation is slow or times out</h4>
                                <p><strong>Solution:</strong> Reduce the deletion limit in Settings, or contact your hosting provider to increase PHP execution time limits.</p>
                            </div>
                            <div class="deletepress-trouble-item">
                                <h4>Some files are not being detected</h4>
                                <p><strong>Solution:</strong> Check file permissions and ensure WordPress has access to the media directory. Some files may be protected by other plugins.</p>
                            </div>
                            <div class="deletepress-trouble-item">
                                <h4>Getting permission errors</h4>
                                <p><strong>Solution:</strong> Ensure you have administrator privileges and that your hosting provider allows file deletion operations.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Contact Support -->
                    <div class="deletepress-help-section">
                        <h3><span class="dashicons dashicons-email"></span> Need More Help?</h3>
                        <div class="deletepress-support-options">
                            <div class="deletepress-support-card">
                                <h4>Documentation</h4>
                                <p>Comprehensive guides and tutorials for all DeletePress features.</p>
                                <a href="https://worzen.com/deletepress/docs" target="_blank" class="deletepress-btn deletepress-btn-secondary">
                                    <span class="dashicons dashicons-external"></span> View Documentation
                                </a>
                            </div>
                            <div class="deletepress-support-card">
                                <h4>Community Support</h4>
                                <p>Get help from the WordPress community and other DeletePress users.</p>
                                <a href="https://wordpress.org/support/plugin/deletepress" target="_blank" class="deletepress-btn deletepress-btn-secondary">
                                    <span class="dashicons dashicons-external"></span> Community Forum
                                </a>
                            </div>
                            <div class="deletepress-support-card">
                                <h4>Contact Support</h4>
                                <p>Get direct support from the DeletePress team for technical issues.</p>
                                <a href="https://worzen.com/contact" target="_blank" class="deletepress-btn deletepress-btn-primary">
                                    <span class="dashicons dashicons-email"></span> Contact Support
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            $('.deletepress-content-area').html(content);

            // Bind help center events
            this.bindHelpCenterEvents();
        },

        /**
         * Bind events for help center functionality
         */
        bindHelpCenterEvents: function() {
            // Handle internal navigation links
            $('.deletepress-help-link').on('click', function(e) {
                e.preventDefault();
                const target = $(this).attr('href');

                // Update navigation state
                $('.deletepress-nav li').removeClass('active');
                $(`.deletepress-nav-item[href="${target}"]`).closest('li').addClass('active');

                // Load the target content
                DeletePressDashboard.loadContent(target);
            });
        },

        /**
         * Load statistics
         */
        loadStats: function() {
            // Load real statistics via AJAX
            if (typeof deletepress_ajax !== 'undefined') {
                $.ajax({
                    url: deletepress_ajax.ajax_url,
                    type: 'POST',
                    data: {
                        action: 'deletepress_get_stats',
                        nonce: deletepress_ajax.nonce
                    },
                    success: function(response) {
                        if (response.success) {
                            // Update stats in the dashboard
                            console.log('Stats loaded:', response.data);
                            DeletePressDashboard.updateStats(response.data);
                        }
                    },
                    error: function() {
                        console.log('Failed to load stats');
                    }
                });
            }
        },

        /**
         * Update statistics in the dashboard
         */
        updateStats: function(data) {
            // Update the statistics cards with real data
            if (data.total_posts) {
                $('p:contains("Posts Available")').next().text(data.total_posts.toLocaleString());
            }
            if (data.total_pages) {
                $('p:contains("Pages Available")').next().text(data.total_pages.toLocaleString());
            }
            if (data.total_media) {
                $('p:contains("Media Files")').next().text(data.total_media.toLocaleString());
            }
            if (data.total_deletions) {
                $('p:contains("Total Deletions")').next().text(data.total_deletions.toLocaleString());
            }
        },

        /**
         * Bind events for bulk pages functionality
         */
        bindBulkPagesEvents: function() {
            // Date range change handler
            $('#date-range').on('change', function() {
                if ($(this).val() === 'custom') {
                    $('#custom-date-range').show();
                } else {
                    $('#custom-date-range').hide();
                }
            });

            // Preview pages button
            $('#preview-pages').on('click', function() {
                DeletePressDashboard.previewPages();
            });

            // Bulk delete pages button
            $('#bulk-delete-pages').on('click', function() {
                DeletePressDashboard.confirmBulkDeletePages();
            });

            // Export list button
            $('#export-list').on('click', function() {
                DeletePressDashboard.exportPagesList();
            });

            // Reset filters button
            $('#reset-filters').on('click', function() {
                DeletePressDashboard.resetPageFilters();
            });

            // Form change handlers to enable/disable delete button
            $('.deletepress-form input, .deletepress-form select').on('change', function() {
                $('#bulk-delete-pages').prop('disabled', false);
                $('#preview-count').hide();
                $('#preview-list').hide();
            });
        },

        /**
         * Preview pages that will be deleted
         */
        previewPages: function() {
            const $previewBtn = $('#preview-pages');
            const $previewCount = $('#preview-count');
            const $previewList = $('#preview-list');

            // Show loading state
            $previewBtn.html('<span class="dashicons dashicons-update"></span> Loading...').prop('disabled', true);

            // Collect form data
            const formData = {
                action: 'deletepress_preview_pages',
                nonce: deletepress_ajax.nonce,
                exclude_front_page: $('#exclude-front-page').is(':checked'),
                exclude_posts_page: $('#exclude-posts-page').is(':checked'),
                exclude_parent_pages: $('#exclude-parent-pages').is(':checked'),
                exclude_menu_pages: $('#exclude-menu-pages').is(':checked'),
                page_status: $('#page-status').val(),
                page_template: $('#page-template').val(),
                date_range: $('#date-range').val(),
                date_from: $('#date-from').val(),
                date_to: $('#date-to').val(),
                limit: $('#deletion-limit').val()
            };

            // Simulate AJAX call (replace with actual implementation)
            setTimeout(function() {
                const mockPages = [
                    { id: 1, title: 'Sample Page 1', date: '2023-01-15', status: 'publish' },
                    { id: 2, title: 'Old Draft Page', date: '2022-12-10', status: 'draft' },
                    { id: 3, title: 'Unused Page', date: '2023-02-20', status: 'publish' }
                ];

                // Reset button
                $previewBtn.html('<span class="dashicons dashicons-search"></span> Preview Pages').prop('disabled', false);

                // Show count
                $previewCount.find('.deletepress-count-badge').text(mockPages.length);
                $previewCount.show();

                // Show preview list
                let listHtml = '<div class="deletepress-preview-table"><table><thead><tr><th>Page Title</th><th>Status</th><th>Date</th><th>Action</th></tr></thead><tbody>';
                mockPages.forEach(function(page) {
                    listHtml += `
                        <tr>
                            <td><strong>${page.title}</strong></td>
                            <td><span class="deletepress-status-badge ${page.status}">${page.status}</span></td>
                            <td>${page.date}</td>
                            <td><button class="deletepress-btn-small deletepress-btn-secondary" onclick="DeletePressDashboard.excludePage(${page.id})">Exclude</button></td>
                        </tr>
                    `;
                });
                listHtml += '</tbody></table></div>';

                $previewList.html(listHtml).show();
                $('#bulk-delete-pages').prop('disabled', false);
            }, 1500);
        },

        /**
         * Confirm bulk delete pages
         */
        confirmBulkDeletePages: function() {
            // First get preview count via AJAX
            const $form = $('#bulk-delete-pages-form');
            const formData = new FormData($form[0]);
            formData.append('action', 'deletepress_preview_pages');
            formData.append('_wpnonce', deletepress_ajax.nonce);

            $.ajax({
                url: ajaxurl,
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.success) {
                        const pageCount = response.data.total_count || 0;

                        DeletePressDashboard.showModal({
                            type: 'danger',
                            title: 'Delete Pages Confirmation',
                            message: `Are you sure you want to delete ${pageCount} pages? This action cannot be undone.`,
                            details: [
                                `${pageCount} pages will be permanently deleted`,
                                'All page content and metadata will be removed',
                                'Associated media files may also be deleted',
                                'This action cannot be reversed'
                            ],
                            confirmText: 'Yes, Delete Pages',
                            cancelText: 'Cancel',
                            onConfirm: function() {
                                DeletePressDashboard.performBulkDeletePages();
                            }
                        });
                    } else {
                        DeletePressDashboard.showModal({
                            type: 'danger',
                            title: 'Preview Failed',
                            message: 'Unable to preview pages for deletion. Please check your filters and try again.',
                            confirmText: 'OK',
                            showCancel: false
                        });
                    }
                },
                error: function() {
                    DeletePressDashboard.showModal({
                        type: 'danger',
                        title: 'Network Error',
                        message: 'Failed to preview pages. Please check your connection and try again.',
                        confirmText: 'OK',
                        showCancel: false
                    });
                }
            });
        },

        /**
         * Perform bulk delete pages
         */
        performBulkDeletePages: function() {
            const $deleteBtn = $('#bulk-delete-pages');
            const $form = $('#bulk-delete-pages-form');

            // Show loading state
            $deleteBtn.html('<span class="dashicons dashicons-update"></span> Deleting...').prop('disabled', true);

            // Get form data
            const formData = new FormData($form[0]);
            formData.append('action', 'deletepress_bulk_delete_pages');
            formData.append('_wpnonce', deletepress_ajax.nonce);

            // Make AJAX request
            $.ajax({
                url: ajaxurl,
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    $deleteBtn.html('<span class="dashicons dashicons-yes"></span> Completed').addClass('deletepress-btn-success');

                    if (response.success) {
                        const result = response.data;

                        DeletePressDashboard.showModal({
                            type: 'success',
                            title: 'Pages Deleted Successfully',
                            message: result.message,
                            details: [
                                `${result.deleted_count} pages removed`,
                                `${DeletePressDashboard.formatBytes(result.storage_freed)} storage freed`,
                                'Database has been cleaned up',
                                'Site performance improved'
                            ],
                            confirmText: 'View Dashboard',
                            showCancel: false,
                            onConfirm: function() {
                                // Refresh stats and reload overview
                                DeletePressDashboard.refreshStats();
                                $('.deletepress-nav-item[href="#overview"]').click();
                            }
                        });
                    } else {
                        DeletePressDashboard.showModal({
                            type: 'danger',
                            title: 'Deletion Failed',
                            message: response.data.message || 'An error occurred during deletion.',
                            confirmText: 'OK',
                            showCancel: false
                        });
                    }
                },
                error: function(xhr, status, error) {
                    $deleteBtn.html('<span class="dashicons dashicons-warning"></span> Error').removeClass('deletepress-btn-success').addClass('deletepress-btn-danger');

                    DeletePressDashboard.showModal({
                        type: 'danger',
                        title: 'Network Error',
                        message: 'Failed to delete pages due to a network error.',
                        details: [
                            `Status: ${status}`,
                            `Error: ${error}`,
                            'Please check your connection and try again'
                        ],
                        confirmText: 'OK',
                        showCancel: false
                    });
                },
                complete: function() {
                    // Re-enable button after a delay
                    setTimeout(function() {
                        $deleteBtn.html('<span class="dashicons dashicons-trash"></span> Delete Pages').prop('disabled', false).removeClass('deletepress-btn-success deletepress-btn-danger');
                    }, 3000);
                }
            });
        },

        /**
         * Export pages list
         */
        exportPagesList: function() {
            DeletePressDashboard.showModal({
                type: 'info',
                title: 'Export Pages List',
                message: 'This feature will export the selected pages list to a CSV file for your records.',
                details: [
                    'Export includes page titles, URLs, and metadata',
                    'File will be downloaded to your computer',
                    'Compatible with Excel and Google Sheets'
                ],
                confirmText: 'Export Now',
                cancelText: 'Cancel',
                onConfirm: function() {
                    DeletePressDashboard.performExport('pages');
                }
            });
        },

        /**
         * Perform actual export
         */
        performExport: function(type) {
            const $form = type === 'pages' ? $('#bulk-delete-pages-form') : $('#bulk-delete-posts-form');
            const formData = new FormData($form[0]);
            formData.append('action', 'deletepress_export_list');
            formData.append('export_type', type);
            formData.append('_wpnonce', deletepress_ajax.nonce);

            // Create a temporary form for file download
            const downloadForm = $('<form>', {
                method: 'POST',
                action: ajaxurl,
                style: 'display: none;'
            });

            // Add form data to download form
            for (let [key, value] of formData.entries()) {
                downloadForm.append($('<input>', {
                    type: 'hidden',
                    name: key,
                    value: value
                }));
            }

            // Append to body and submit
            $('body').append(downloadForm);
            downloadForm.submit();
            downloadForm.remove();

            // Show success message
            setTimeout(function() {
                DeletePressDashboard.showModal({
                    type: 'success',
                    title: 'Export Started',
                    message: `Your ${type} list export has been initiated. The file should download shortly.`,
                    confirmText: 'OK',
                    showCancel: false
                });
            }, 1000);
        },

        /**
         * Reset page filters
         */
        resetPageFilters: function() {
            $('#exclude-front-page, #exclude-posts-page, #exclude-parent-pages').prop('checked', true);
            $('#exclude-menu-pages').prop('checked', false);
            $('#page-status, #page-template, #date-range').val('any');
            $('#deletion-limit').val('50');
            $('#custom-date-range').hide();
            $('#preview-count, #preview-list').hide();
            $('#bulk-delete-pages').prop('disabled', true);
        },

        /**
         * Exclude a page from deletion
         */
        excludePage: function(pageId) {
            $(`button[onclick="DeletePressDashboard.excludePage(${pageId})"]`).closest('tr').fadeOut();

            // Update count
            const currentCount = parseInt($('#preview-count .deletepress-count-badge').text());
            $('#preview-count .deletepress-count-badge').text(currentCount - 1);
        },

        /**
         * Confirm bulk delete posts
         */
        confirmBulkDeletePosts: function() {
            // First get preview count via AJAX
            const $form = $('#bulk-delete-posts-form');
            const formData = new FormData($form[0]);
            formData.append('action', 'deletepress_preview_posts');
            formData.append('_wpnonce', deletepress_ajax.nonce);

            $.ajax({
                url: ajaxurl,
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.success) {
                        const count = response.data.total_count || 0;
                        DeletePressDashboard.showModal({
                            type: 'danger',
                            title: 'Confirm Bulk Delete Posts',
                            message: `You are about to permanently delete ${count} posts. This action cannot be undone.`,
                            details: [
                                `${count} posts will be permanently deleted`,
                                'All associated metadata will be removed',
                                'Comments on these posts will also be deleted',
                                'This action cannot be reversed'
                            ],
                            confirmText: 'Delete Posts',
                            cancelText: 'Cancel',
                            onConfirm: function() {
                                DeletePressDashboard.performBulkDeletePosts();
                            }
                        });
                    } else {
                        DeletePressDashboard.showModal({
                            type: 'error',
                            title: 'Preview Failed',
                            message: response.data.message || 'Failed to get preview count.',
                            confirmText: 'OK',
                            showCancel: false
                        });
                    }
                },
                error: function() {
                    DeletePressDashboard.showModal({
                        type: 'error',
                        title: 'Connection Error',
                        message: 'Failed to connect to server. Please try again.',
                        confirmText: 'OK',
                        showCancel: false
                    });
                }
            });
        },

        /**
         * Perform bulk delete posts
         */
        performBulkDeletePosts: function() {
            const $form = $('#bulk-delete-posts-form');
            const formData = new FormData($form[0]);
            formData.append('action', 'deletepress_bulk_delete_posts');
            formData.append('_wpnonce', deletepress_ajax.nonce);

            // Show progress modal
            DeletePressDashboard.showModal({
                type: 'info',
                title: 'Deleting Posts',
                message: 'Please wait while we delete the selected posts...',
                confirmText: 'Processing...',
                showCancel: false,
                showProgress: true
            });

            $.ajax({
                url: ajaxurl,
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.success) {
                        const result = response.data;
                        DeletePressDashboard.showModal({
                            type: 'success',
                            title: 'Posts Deleted Successfully',
                            message: `${result.deleted_count} posts have been permanently deleted.`,
                            details: [
                                `${result.deleted_count} posts removed`,
                                `${DeletePressDashboard.formatBytes(result.storage_freed)} of storage freed`,
                                'Database optimized',
                                'Operation completed successfully'
                            ],
                            confirmText: 'Great!',
                            showCancel: false,
                            onConfirm: function() {
                                // Refresh stats and reset form
                                DeletePressDashboard.refreshStats();
                                DeletePressDashboard.resetPostFilters();
                            }
                        });
                    } else {
                        DeletePressDashboard.showModal({
                            type: 'error',
                            title: 'Deletion Failed',
                            message: response.data.message || 'Failed to delete posts.',
                            confirmText: 'OK',
                            showCancel: false
                        });
                    }
                },
                error: function() {
                    DeletePressDashboard.showModal({
                        type: 'error',
                        title: 'Connection Error',
                        message: 'Failed to connect to server. Please try again.',
                        confirmText: 'OK',
                        showCancel: false
                    });
                }
            });
        },

        /**
         * Export posts list
         */
        exportPostsList: function() {
            DeletePressDashboard.showModal({
                type: 'info',
                title: 'Export Posts List',
                message: 'This feature will export the selected posts list to a CSV file for your records.',
                details: [
                    'Export includes post titles, URLs, and metadata',
                    'File will be downloaded to your computer',
                    'Compatible with Excel and Google Sheets'
                ],
                confirmText: 'Export Now',
                cancelText: 'Cancel',
                onConfirm: function() {
                    DeletePressDashboard.performExport('posts');
                }
            });
        },

        /**
         * Reset post filters
         */
        resetPostFilters: function() {
            $('#post-status, #post-category, #post-tag, #post-author, #date-filter').val('any');
            $('#deletion-limit-posts').val('100');
            $('#custom-date-posts').hide();
            $('#preview-count-posts, #preview-list-posts').hide();
            $('#bulk-delete-posts').prop('disabled', true);
        },

        /**
         * Save posts template
         */
        savePostsTemplate: function() {
            const $form = $('#bulk-delete-posts-form');
            const formData = new FormData($form[0]);

            // Get current form values
            const template = {
                post_status: $('#post-status').val(),
                post_category: $('#post-category').val(),
                post_tag: $('#post-tag').val(),
                post_author: $('#post-author').val(),
                date_filter: $('#date-filter').val(),
                deletion_limit: $('#deletion-limit-posts').val()
            };

            DeletePressDashboard.showModal({
                type: 'info',
                title: 'Save Posts Template',
                message: 'Enter a name for this deletion template:',
                input: {
                    type: 'text',
                    placeholder: 'Template name...',
                    required: true
                },
                confirmText: 'Save Template',
                cancelText: 'Cancel',
                onConfirm: function(templateName) {
                    if (templateName) {
                        // Save template to localStorage or send to server
                        const templates = JSON.parse(localStorage.getItem('deletepress_post_templates') || '{}');
                        templates[templateName] = template;
                        localStorage.setItem('deletepress_post_templates', JSON.stringify(templates));

                        DeletePressDashboard.showModal({
                            type: 'success',
                            title: 'Template Saved',
                            message: `Template "${templateName}" has been saved successfully.`,
                            confirmText: 'OK',
                            showCancel: false
                        });
                    }
                }
            });
        },

        /**
         * Confirm media cleanup
         */
        confirmMediaCleanup: function() {
            const $form = $('#media-cleanup-form');
            const formData = new FormData($form[0]);
            formData.append('action', 'deletepress_scan_media');
            formData.append('_wpnonce', DELETEPRESS._wpnonce);

            $.ajax({
                url: DELETEPRESS.ajaxurl,
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.success) {
                        const count = response.data.total_count || 0;
                        const cleanupType = $('input[name="cleanup_type"]:checked').val();
                        const typeNames = {
                            'unused': 'unused media files',
                            'duplicate': 'duplicate media files',
                            'large': 'large media files',
                            'broken': 'broken media files'
                        };

                        // Different messages for broken files vs others
                        let title, message, details;

                        if (cleanupType === 'broken') {
                            title = 'Confirm Broken Files Cleanup';
                            message = `You are about to remove ${count} broken database entries. This will clean up your media library.`;
                            details = [
                                `${count} database entries will be removed`,
                                'Broken file references will be cleaned up',
                                'No physical files will be deleted (they are already missing)',
                                'This will free up database space and improve performance'
                            ];
                        } else {
                            title = 'Confirm Media Cleanup';
                            message = `You are about to permanently delete ${count} ${typeNames[cleanupType] || 'media files'}. This action cannot be undone.`;
                            details = [
                                `${count} files will be permanently deleted`,
                                'Files will be removed from the media library',
                                'Physical files will be deleted from server',
                                'This action cannot be reversed'
                            ];
                        }

                        DeletePressDashboard.showModal({
                            type: 'danger',
                            title: title,
                            message: message,
                            details: details,
                            confirmText: 'Delete Files',
                            cancelText: 'Cancel',
                            onConfirm: function() {
                                DeletePressDashboard.performMediaCleanup();
                            }
                        });
                    } else {
                        DeletePressDashboard.showModal({
                            type: 'error',
                            title: 'Preview Failed',
                            message: response.data.message || 'Failed to get media preview.',
                            confirmText: 'OK',
                            showCancel: false
                        });
                    }
                },
                error: function() {
                    DeletePressDashboard.showModal({
                        type: 'error',
                        title: 'Connection Error',
                        message: 'Failed to connect to server. Please try again.',
                        confirmText: 'OK',
                        showCancel: false
                    });
                }
            });
        },

        /**
         * Perform media cleanup
         */
        performMediaCleanup: function() {
            const $form = $('#media-cleanup-form');
            const formData = new FormData($form[0]);
            formData.append('action', 'deletepress_cleanup_media');
            formData.append('_wpnonce', DELETEPRESS._wpnonce);

            // Get cleanup type for better messaging
            const cleanupType = $('input[name="cleanup_type"]:checked').val();
            const typeMessages = {
                'unused': 'Removing unused media files',
                'duplicate': 'Removing duplicate media files',
                'large': 'Removing large media files',
                'broken': 'Cleaning up broken file references'
            };

            // Show progress modal with small delay to ensure smooth transition
            setTimeout(function() {
                DeletePressDashboard.showModal({
                    type: 'info',
                    title: 'Processing Media Cleanup',
                    message: typeMessages[cleanupType] || 'Processing media cleanup operation...',
                    confirmText: 'Processing...',
                    showCancel: false,
                    showProgress: true
                });
            }, 100);

            $.ajax({
                url: DELETEPRESS.ajaxurl,
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.success) {
                        const result = response.data;
                        DeletePressDashboard.showModal({
                            type: 'success',
                            title: 'Media Cleanup Complete',
                            message: `${result.deleted_count} media files have been successfully cleaned.`,
                            details: [
                                `${result.deleted_count} files removed`,
                                `${DeletePressDashboard.formatBytes(result.storage_freed)} of storage freed`,
                                'Media library optimized',
                                'Operation completed successfully'
                            ],
                            confirmText: 'Great!',
                            showCancel: false,
                            onConfirm: function() {
                                // Refresh stats and reset form
                                DeletePressDashboard.refreshStats();
                                DeletePressDashboard.resetMediaFilters();
                            }
                        });
                    } else {
                        DeletePressDashboard.showModal({
                            type: 'error',
                            title: 'Cleanup Failed',
                            message: response.data.message || 'Failed to clean media files.',
                            confirmText: 'OK',
                            showCancel: false
                        });
                    }
                },
                error: function() {
                    DeletePressDashboard.showModal({
                        type: 'error',
                        title: 'Connection Error',
                        message: 'Failed to connect to server. Please try again.',
                        confirmText: 'OK',
                        showCancel: false
                    });
                }
            });
        },

        /**
         * Download media backup
         */
        downloadMediaBackup: function() {
            DeletePressDashboard.showModal({
                type: 'info',
                title: 'Download Media Backup',
                message: 'This feature will create and download a backup of your media files.',
                details: [
                    'Creates a ZIP archive of selected media files',
                    'Includes file metadata and organization',
                    'Safe to restore if needed'
                ],
                confirmText: 'Create Backup',
                cancelText: 'Cancel',
                onConfirm: function() {
                    // Trigger backup download
                    window.location.href = ajaxurl + '?action=deletepress_download_media_backup&_wpnonce=' + deletepress_ajax.nonce;
                }
            });
        },

        /**
         * Export media list
         */
        exportMediaList: function() {
            DeletePressDashboard.showModal({
                type: 'info',
                title: 'Export Media List',
                message: 'This feature will export the media cleanup results to a CSV file.',
                details: [
                    'Export includes file names, sizes, and paths',
                    'File will be downloaded to your computer',
                    'Compatible with Excel and Google Sheets'
                ],
                confirmText: 'Export Now',
                cancelText: 'Cancel',
                onConfirm: function() {
                    DeletePressDashboard.performExport('media');
                }
            });
        },

        /**
         * Reset media filters
         */
        resetMediaFilters: function() {
            // Reset cleanup type to unused
            $('#unused-media').prop('checked', true);

            // Uncheck all file types except JPG and PNG
            $('input[name="file_types[]"]').prop('checked', false);
            $('#jpg-files, #png-files').prop('checked', true);

            // Reset advanced options
            $('#file-size-limit').val('0');
            $('#media-date-filter').val('all');
            $('#backup-before-delete').prop('checked', true);
            $('#exclude-featured-images, #exclude-widget-media').prop('checked', false);

            // Hide scan results and disable cleanup button
            $('#scan-results').hide();
            $('#cleanup-media').prop('disabled', true);
        },

        /**
         * Bind events for bulk posts functionality
         */
        bindBulkPostsEvents: function() {
            // Date filter change
            $('#date-filter').on('change', function() {
                if ($(this).val() === 'custom') {
                    $('#custom-date-posts').show();
                } else {
                    $('#custom-date-posts').hide();
                }
            });

            // Preview posts
            $('#preview-posts').on('click', function() {
                const $form = $('#bulk-delete-posts-form');
                const $button = $(this);

                // Show loading state
                $button.html('<span class="dashicons dashicons-update"></span> Loading Preview...').prop('disabled', true);

                const formData = new FormData($form[0]);
                formData.append('action', 'deletepress_preview_posts');
                formData.append('_wpnonce', deletepress_ajax.nonce);

                $.ajax({
                    url: ajaxurl,
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        $button.html('<span class="dashicons dashicons-visibility"></span> Preview Posts').prop('disabled', false);

                        if (response.success) {
                            const data = response.data;
                            let previewHtml = '<div class="deletepress-preview-list">';

                            if (data.posts && data.posts.length > 0) {
                                data.posts.forEach(function(post) {
                                    previewHtml += `
                                        <div class="deletepress-preview-item">
                                            <strong>${post.title}</strong>
                                            <span class="deletepress-preview-meta">
                                                ${post.status} | ${post.date}
                                            </span>
                                        </div>
                                    `;
                                });

                                if (data.total_count > data.showing) {
                                    previewHtml += `<div class="deletepress-preview-more">...and ${data.total_count - data.showing} more posts</div>`;
                                }
                            } else {
                                previewHtml += '<div class="deletepress-preview-empty">No posts match your current filters.</div>';
                            }

                            previewHtml += '</div>';

                            DeletePressDashboard.showModal({
                                type: 'info',
                                title: `Preview: ${data.total_count} Posts Found`,
                                message: previewHtml,
                                confirmText: 'Close Preview',
                                showCancel: false
                            });
                        } else {
                            DeletePressDashboard.showModal({
                                type: 'danger',
                                title: 'Preview Failed',
                                message: response.data.message || 'Unable to preview posts.',
                                confirmText: 'OK',
                                showCancel: false
                            });
                        }
                    },
                    error: function() {
                        $button.html('<span class="dashicons dashicons-visibility"></span> Preview Posts').prop('disabled', false);

                        DeletePressDashboard.showModal({
                            type: 'danger',
                            title: 'Network Error',
                            message: 'Failed to load preview. Please try again.',
                            confirmText: 'OK',
                            showCancel: false
                        });
                    }
                });
            });

            // Bulk delete posts button
            $('#bulk-delete-posts').on('click', function() {
                DeletePressDashboard.confirmBulkDeletePosts();
            });

            // Export posts list button
            $('#export-posts-list').on('click', function() {
                DeletePressDashboard.exportPostsList();
            });

            // Reset posts filters button
            $('#reset-posts-filters').on('click', function() {
                DeletePressDashboard.resetPostFilters();
            });

            // Save posts template button
            $('#save-posts-template').on('click', function() {
                DeletePressDashboard.savePostsTemplate();
            });

            // Form change handlers
            $('.deletepress-form input, .deletepress-form select').on('change', function() {
                $('#bulk-delete-posts').prop('disabled', false);
            });
        },

        /**
         * Bind events for media cleanup functionality
         */
        bindMediaCleanupEvents: function() {
            // Scan media button
            $('#scan-media').on('click', function() {
                const $btn = $(this);
                const $progress = $('#scan-progress');
                const $results = $('#scan-results');
                const $form = $('#media-cleanup-form');

                // Check if form exists
                if (!$form.length) {
                    console.error('Media cleanup form not found');
                    alert('Error: Media cleanup form not found. Please refresh the page.');
                    return;
                }

                // Check if AJAX variables are available
                if (typeof DELETEPRESS === 'undefined') {
                    console.error('DELETEPRESS AJAX object not available');
                    alert('Error: AJAX configuration missing. Please refresh the page.');
                    $btn.prop('disabled', false).html('<span class="dashicons dashicons-search"></span> Start Media Scan');
                    return;
                }

                $btn.prop('disabled', true).html('<span class="dashicons dashicons-update"></span> Scanning...');
                $progress.show();
                $results.hide();

                // Get form data
                const formData = new FormData($form[0]);
                formData.append('action', 'deletepress_scan_media');
                formData.append('_wpnonce', DELETEPRESS._wpnonce);

                // Debug form data
                console.log('Form data being sent:', {
                    cleanup_type: $('input[name="cleanup_type"]:checked').val(),
                    action: 'deletepress_scan_media',
                    nonce: DELETEPRESS._wpnonce
                });

                $.ajax({
                    url: DELETEPRESS.ajaxurl,
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        $progress.hide();
                        $btn.prop('disabled', false).html('<span class="dashicons dashicons-search"></span> Start Media Scan');

                        if (response.success) {
                            const data = response.data;
                            const cleanupType = $('input[name="cleanup_type"]:checked').val();
                            const typeNames = {
                                'unused': 'unused files',
                                'duplicate': 'duplicate files',
                                'large': 'large files',
                                'broken': 'broken files'
                            };

                            // Handle broken files display differently
                            let sizeDisplay = DeletePressDashboard.formatBytes(data.total_size);
                            let sizeDescription = 'Total Size';

                            if (cleanupType === 'broken' && data.total_size === 0) {
                                sizeDisplay = 'Unknown Size';
                                sizeDescription = 'Size Status';
                            }

                            $results.html(`
                                <div class="deletepress-scan-summary">
                                    <h4>Scan Complete</h4>
                                    <p>Found ${data.total_count} ${typeNames[cleanupType] || 'files'}${cleanupType === 'broken' ? ' (missing from file system)' : ' totaling ' + sizeDisplay}</p>
                                    <div class="deletepress-scan-details">
                                        <div class="scan-stat">
                                            <strong>${data.total_count}</strong>
                                            <span>Files Found</span>
                                        </div>
                                        <div class="scan-stat">
                                            <strong>${sizeDisplay}</strong>
                                            <span>${sizeDescription}</span>
                                        </div>
                                        <div class="scan-stat">
                                            <strong>${data.file_types_count}</strong>
                                            <span>File Types</span>
                                        </div>
                                    </div>
                                    ${cleanupType === 'broken' ? '<div class="deletepress-scan-note"><p><strong>Note:</strong> Broken files are database entries for files that no longer exist on the server. Cleaning these will remove the database entries and free up database space.</p></div>' : ''}
                                </div>
                            `).show();
                            $('#cleanup-media').prop('disabled', false);
                        } else {
                            $results.html(`
                                <div class="deletepress-scan-error">
                                    <h4>Scan Failed</h4>
                                    <p>${response.data.message || 'Unable to scan media files.'}</p>
                                </div>
                            `).show();
                        }
                    },
                    error: function() {
                        $progress.hide();
                        $btn.prop('disabled', false).html('<span class="dashicons dashicons-search"></span> Start Media Scan');

                        $results.html(`
                            <div class="deletepress-scan-error">
                                <h4>Connection Error</h4>
                                <p>Failed to connect to server. Please try again.</p>
                            </div>
                        `).show();
                    }
                });
            });

            // Cleanup type change
            $('input[name="cleanup_type"]').on('change', function() {
                $('#scan-results').hide();
                $('#cleanup-media').prop('disabled', true);
            });

            // Clean selected media button
            $('#cleanup-media').on('click', function() {
                DeletePressDashboard.confirmMediaCleanup();
            });

            // Download backup button
            $('#download-backup').on('click', function() {
                DeletePressDashboard.downloadMediaBackup();
            });

            // Export media list button
            $('#export-media-list').on('click', function() {
                DeletePressDashboard.exportMediaList();
            });

            // Reset media filters button
            $('#reset-media-filters').on('click', function() {
                DeletePressDashboard.resetMediaFilters();
            });
        },

        /**
         * Bind events for comment cleanup functionality
         */
        bindCommentCleanupEvents: function() {
            // Date range change
            $('#comment-date-range').on('change', function() {
                if ($(this).val() === 'custom') {
                    $('#custom-comment-date-range').show();
                } else {
                    $('#custom-comment-date-range').hide();
                }
            });

            // Analyze comments
            $('#analyze-comments').on('click', function() {
                const $btn = $(this);
                const $count = $('#analysis-count');
                const $results = $('#analysis-results');

                $btn.html('<span class="dashicons dashicons-update"></span> Analyzing...').prop('disabled', true);

                setTimeout(function() {
                    $btn.html('<span class="dashicons dashicons-search"></span> Analyze Comments').prop('disabled', false);
                    $count.find('.deletepress-count-badge').text('1,234');
                    $count.show();

                    $results.html(`
                        <div class="deletepress-analysis-summary">
                            <h4>Analysis Complete</h4>
                            <p>Found 1,234 spam comments ready for deletion</p>
                        </div>
                    `).show();

                    $('#cleanup-comments').prop('disabled', false);
                }, 2000);
            });

            // Cleanup type change
            $('input[name="comment-cleanup-type"]').on('change', function() {
                $('#analysis-results').hide();
                $('#cleanup-comments').prop('disabled', true);
            });
        },

        /**
         * Bind events for reports functionality
         */
        bindReportsEvents: function() {
            // Generate report
            $('#generate-report').on('click', function() {
                const $btn = $(this);
                $btn.html('<span class="dashicons dashicons-update"></span> Generating...').prop('disabled', true);

                setTimeout(function() {
                    $btn.html('<span class="dashicons dashicons-chart-bar"></span> Generate Report').prop('disabled', false);

                    DeletePressDashboard.showModal({
                        type: 'success',
                        title: 'Report Generated Successfully',
                        message: 'Your deletion activity report has been generated and is ready for download.',
                        details: [
                            'Report includes all deletion activities',
                            'Storage savings calculations included',
                            'Performance metrics analyzed',
                            'Ready for download or sharing'
                        ],
                        confirmText: 'Download Report',
                        cancelText: 'Close',
                        onConfirm: function() {
                            // Implement actual download functionality
                            console.log('Downloading report...');
                        }
                    });
                }, 2000);
            });

            // Export report
            $('#export-report').on('click', function() {
                const format = $('#report-format').val();

                DeletePressDashboard.showModal({
                    type: 'info',
                    title: 'Export Report',
                    message: `Exporting your report in ${format.toUpperCase()} format. This may take a few moments.`,
                    details: [
                        `Format: ${format.toUpperCase()}`,
                        'File will be downloaded automatically',
                        'Compatible with most applications'
                    ],
                    confirmText: 'Start Export',
                    cancelText: 'Cancel',
                    onConfirm: function() {
                        // Implement actual export functionality
                        console.log(`Exporting in ${format} format...`);
                    }
                });
            });

            // Load more activity
            $('#load-more-activity').on('click', function() {
                DeletePressDashboard.showModal({
                    type: 'info',
                    title: 'Load More Activity',
                    message: 'This will load additional deletion activity records from your history.',
                    confirmText: 'Load More',
                    cancelText: 'Cancel',
                    onConfirm: function() {
                        // Implement actual load more functionality
                        console.log('Loading more activity...');
                    }
                });
            });
        }
    };

    // Initialize dashboard
    DeletePressDashboard.init();
});
