<?php
/**
 * Quick Cleanup Template
 */
use Worzen\DeletePress\Helper;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$stats = Helper::get_deletion_stats();
?>

<div class="deletepress-quick-cleanup">
	<div class="deletepress-section-header">
		<h2><?php _e( 'Quick Cleanup', 'deletepress' ); ?></h2>
		<p><?php _e( 'Quickly clean up common WordPress content with one-click actions. These operations will permanently delete the selected content.', 'deletepress' ); ?></p>
	</div>

	<div class="deletepress-quick-stats">
		<h3><?php _e( 'Current Statistics', 'deletepress' ); ?></h3>
		<div class="deletepress-stats-grid">
			<div class="deletepress-stat-card">
				<div class="stat-number"><?php echo esc_html( $stats['draft_posts'] ); ?></div>
				<div class="stat-label"><?php _e( 'Draft Posts', 'deletepress' ); ?></div>
				<?php if ( $stats['draft_posts'] > 0 ): ?>
					<button class="button button-small deletepress-quick-delete" 
							data-type="posts" 
							data-status="draft"
							data-confirm="<?php esc_attr_e( 'Are you sure you want to delete all draft posts? This action cannot be undone.', 'deletepress' ); ?>">
						<?php _e( 'Delete All', 'deletepress' ); ?>
					</button>
				<?php endif; ?>
			</div>

			<div class="deletepress-stat-card">
				<div class="stat-number"><?php echo esc_html( $stats['pending_posts'] ); ?></div>
				<div class="stat-label"><?php _e( 'Pending Posts', 'deletepress' ); ?></div>
				<?php if ( $stats['pending_posts'] > 0 ): ?>
					<button class="button button-small deletepress-quick-delete" 
							data-type="posts" 
							data-status="pending"
							data-confirm="<?php esc_attr_e( 'Are you sure you want to delete all pending posts? This action cannot be undone.', 'deletepress' ); ?>">
						<?php _e( 'Delete All', 'deletepress' ); ?>
					</button>
				<?php endif; ?>
			</div>

			<div class="deletepress-stat-card">
				<div class="stat-number"><?php echo esc_html( $stats['trashed_posts'] ); ?></div>
				<div class="stat-label"><?php _e( 'Trashed Posts', 'deletepress' ); ?></div>
				<?php if ( $stats['trashed_posts'] > 0 ): ?>
					<button class="button button-small deletepress-quick-delete" 
							data-type="posts" 
							data-status="trash"
							data-confirm="<?php esc_attr_e( 'Are you sure you want to permanently delete all trashed posts? This action cannot be undone.', 'deletepress' ); ?>">
						<?php _e( 'Delete All', 'deletepress' ); ?>
					</button>
				<?php endif; ?>
			</div>

			<div class="deletepress-stat-card">
				<div class="stat-number"><?php echo esc_html( $stats['trashed_pages'] ); ?></div>
				<div class="stat-label"><?php _e( 'Trashed Pages', 'deletepress' ); ?></div>
				<?php if ( $stats['trashed_pages'] > 0 ): ?>
					<button class="button button-small deletepress-quick-delete" 
							data-type="pages" 
							data-status="trash"
							data-confirm="<?php esc_attr_e( 'Are you sure you want to permanently delete all trashed pages? This action cannot be undone.', 'deletepress' ); ?>">
						<?php _e( 'Delete All', 'deletepress' ); ?>
					</button>
				<?php endif; ?>
			</div>

			<div class="deletepress-stat-card">
				<div class="stat-number"><?php echo esc_html( $stats['spam_comments'] ); ?></div>
				<div class="stat-label"><?php _e( 'Spam Comments', 'deletepress' ); ?></div>
				<?php if ( $stats['spam_comments'] > 0 ): ?>
					<button class="button button-small deletepress-quick-delete" 
							data-type="comments" 
							data-status="spam"
							data-confirm="<?php esc_attr_e( 'Are you sure you want to delete all spam comments? This action cannot be undone.', 'deletepress' ); ?>">
						<?php _e( 'Delete All', 'deletepress' ); ?>
					</button>
				<?php endif; ?>
			</div>

			<div class="deletepress-stat-card">
				<div class="stat-number"><?php echo esc_html( $stats['unattached_media'] ); ?></div>
				<div class="stat-label"><?php _e( 'Unattached Media', 'deletepress' ); ?></div>
				<?php if ( $stats['unattached_media'] > 0 ): ?>
					<button class="button button-small deletepress-quick-delete" 
							data-type="media" 
							data-status="unattached"
							data-confirm="<?php esc_attr_e( 'Are you sure you want to delete all unattached media files? This will permanently remove the files from your server.', 'deletepress' ); ?>">
						<?php _e( 'Delete All', 'deletepress' ); ?>
					</button>
				<?php endif; ?>
			</div>

			<div class="deletepress-stat-card">
				<div class="stat-number"><?php echo esc_html( $stats['auto_draft_posts'] ); ?></div>
				<div class="stat-label"><?php _e( 'Auto-Draft Posts', 'deletepress' ); ?></div>
				<?php if ( $stats['auto_draft_posts'] > 0 ): ?>
					<button class="button button-small deletepress-quick-delete" 
							data-type="posts" 
							data-status="auto-draft"
							data-confirm="<?php esc_attr_e( 'Are you sure you want to delete all auto-draft posts? This action cannot be undone.', 'deletepress' ); ?>">
						<?php _e( 'Delete All', 'deletepress' ); ?>
					</button>
				<?php endif; ?>
			</div>
		</div>
	</div>

	<div class="deletepress-bulk-actions">
		<h3><?php _e( 'Bulk Actions', 'deletepress' ); ?></h3>
		<div class="deletepress-bulk-actions-grid">
			<div class="deletepress-action-card">
				<h4><?php _e( 'Clean All Drafts', 'deletepress' ); ?></h4>
				<p><?php _e( 'Delete all draft and auto-draft posts in one action.', 'deletepress' ); ?></p>
				<button class="button button-secondary deletepress-bulk-action" 
						data-action="clean_drafts"
						data-confirm="<?php esc_attr_e( 'Are you sure you want to delete all draft and auto-draft posts? This action cannot be undone.', 'deletepress' ); ?>">
					<?php _e( 'Clean All Drafts', 'deletepress' ); ?>
				</button>
			</div>

			<div class="deletepress-action-card">
				<h4><?php _e( 'Empty Trash', 'deletepress' ); ?></h4>
				<p><?php _e( 'Permanently delete all trashed posts and pages.', 'deletepress' ); ?></p>
				<button class="button button-secondary deletepress-bulk-action" 
						data-action="empty_trash"
						data-confirm="<?php esc_attr_e( 'Are you sure you want to permanently delete all trashed content? This action cannot be undone.', 'deletepress' ); ?>">
					<?php _e( 'Empty Trash', 'deletepress' ); ?>
				</button>
			</div>

			<div class="deletepress-action-card">
				<h4><?php _e( 'Clean Comments', 'deletepress' ); ?></h4>
				<p><?php _e( 'Delete all spam and unapproved comments.', 'deletepress' ); ?></p>
				<button class="button button-secondary deletepress-bulk-action" 
						data-action="clean_comments"
						data-confirm="<?php esc_attr_e( 'Are you sure you want to delete all spam and unapproved comments? This action cannot be undone.', 'deletepress' ); ?>">
					<?php _e( 'Clean Comments', 'deletepress' ); ?>
				</button>
			</div>

			<div class="deletepress-action-card">
				<h4><?php _e( 'Full Cleanup', 'deletepress' ); ?></h4>
				<p><?php _e( 'Perform a complete cleanup of all unnecessary content.', 'deletepress' ); ?></p>
				<button class="button button-primary deletepress-bulk-action" 
						data-action="full_cleanup"
						data-confirm="<?php esc_attr_e( 'Are you sure you want to perform a full cleanup? This will delete drafts, trash, spam comments, and unattached media. This action cannot be undone.', 'deletepress' ); ?>">
					<?php _e( 'Full Cleanup', 'deletepress' ); ?>
				</button>
			</div>
		</div>
	</div>

	<div id="deletepress-quick-results" class="deletepress-results" style="display: none;">
		<h3><?php _e( 'Cleanup Results', 'deletepress' ); ?></h3>
		<div id="deletepress-quick-results-content"></div>
	</div>
</div>

<style>
.deletepress-quick-cleanup {
	max-width: 1200px;
}

.deletepress-quick-stats {
	margin-bottom: 40px;
}

.deletepress-stats-grid {
	display: grid;
	grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
	gap: 20px;
	margin-top: 20px;
}

.deletepress-stat-card {
	background: #fff;
	border: 1px solid #ddd;
	border-radius: 8px;
	padding: 20px;
	text-align: center;
	transition: box-shadow 0.3s ease;
}

.deletepress-stat-card:hover {
	box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.deletepress-stat-card .stat-number {
	font-size: 36px;
	font-weight: bold;
	color: #d63638;
	margin-bottom: 10px;
}

.deletepress-stat-card .stat-label {
	font-size: 14px;
	color: #666;
	margin-bottom: 15px;
}

.deletepress-bulk-actions-grid {
	display: grid;
	grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
	gap: 20px;
	margin-top: 20px;
}

.deletepress-action-card {
	background: #f9f9f9;
	border: 1px solid #ddd;
	border-radius: 8px;
	padding: 25px;
	text-align: center;
}

.deletepress-action-card h4 {
	margin-top: 0;
	margin-bottom: 10px;
	color: #333;
}

.deletepress-action-card p {
	color: #666;
	margin-bottom: 20px;
	font-size: 14px;
}

.deletepress-action-card .button {
	width: 100%;
	padding: 10px 20px;
	font-size: 14px;
}

.deletepress-results {
	margin-top: 30px;
}

.deletepress-loading {
	opacity: 0.6;
	pointer-events: none;
}

.deletepress-progress {
	background: #f0f0f0;
	border-radius: 10px;
	height: 20px;
	margin: 10px 0;
	overflow: hidden;
}

.deletepress-progress-bar {
	background: #0073aa;
	height: 100%;
	transition: width 0.3s ease;
	border-radius: 10px;
}
</style>

<script>
jQuery(document).ready(function($) {
	// Quick delete actions
	$('.deletepress-quick-delete').on('click', function() {
		const button = $(this);
		const type = button.data('type');
		const status = button.data('status');
		const confirmMessage = button.data('confirm');
		
		if (!confirm(confirmMessage)) {
			return;
		}
		
		performQuickDelete(button, type, status);
	});

	// Bulk actions
	$('.deletepress-bulk-action').on('click', function() {
		const button = $(this);
		const action = button.data('action');
		const confirmMessage = button.data('confirm');
		
		if (!confirm(confirmMessage)) {
			return;
		}
		
		performBulkAction(button, action);
	});

	function performQuickDelete(button, type, status) {
		const originalText = button.text();
		button.prop('disabled', true).text('<?php _e( 'Deleting...', 'deletepress' ); ?>');
		
		$.ajax({
			url: ajaxurl,
			type: 'POST',
			data: {
				action: 'deletepress_quick_delete',
				type: type,
				status: status,
				_wpnonce: '<?php echo wp_create_nonce( 'deletepress_deletion' ); ?>'
			},
			success: function(response) {
				displayResults(response);
				if (response.success) {
					// Update the stat number
					const statCard = button.closest('.deletepress-stat-card');
					statCard.find('.stat-number').text('0');
					button.hide();
					
					// Refresh page after 2 seconds to update all stats
					setTimeout(function() {
						location.reload();
					}, 2000);
				}
			},
			error: function() {
				displayResults({
					success: false,
					data: { message: '<?php _e( 'Error occurred during deletion.', 'deletepress' ); ?>' }
				});
			},
			complete: function() {
				button.prop('disabled', false).text(originalText);
			}
		});
	}

	function performBulkAction(button, action) {
		const originalText = button.text();
		button.prop('disabled', true).text('<?php _e( 'Processing...', 'deletepress' ); ?>');
		
		// Add loading class to the entire section
		$('.deletepress-quick-cleanup').addClass('deletepress-loading');
		
		$.ajax({
			url: ajaxurl,
			type: 'POST',
			data: {
				action: 'deletepress_bulk_cleanup',
				cleanup_action: action,
				_wpnonce: '<?php echo wp_create_nonce( 'deletepress_deletion' ); ?>'
			},
			success: function(response) {
				displayResults(response);
				if (response.success) {
					// Refresh page after 3 seconds to update all stats
					setTimeout(function() {
						location.reload();
					}, 3000);
				}
			},
			error: function() {
				displayResults({
					success: false,
					data: { message: '<?php _e( 'Error occurred during cleanup.', 'deletepress' ); ?>' }
				});
			},
			complete: function() {
				button.prop('disabled', false).text(originalText);
				$('.deletepress-quick-cleanup').removeClass('deletepress-loading');
			}
		});
	}

	function displayResults(response) {
		const resultsDiv = $('#deletepress-quick-results');
		const resultsContent = $('#deletepress-quick-results-content');
		
		resultsDiv.removeClass('success error');
		
		if (response.success) {
			resultsDiv.addClass('success');
			let html = '<p><strong>' + response.data.message + '</strong></p>';
			
			if (response.data.details) {
				html += '<div class="deletepress-cleanup-details">';
				response.data.details.forEach(function(detail) {
					html += '<p>• ' + detail + '</p>';
				});
				html += '</div>';
			}
			
			if (response.data.errors && response.data.errors.length > 0) {
				html += '<h4><?php _e( 'Errors:', 'deletepress' ); ?></h4><ul>';
				response.data.errors.forEach(function(error) {
					html += '<li>' + error + '</li>';
				});
				html += '</ul>';
			}
			
			resultsContent.html(html);
		} else {
			resultsDiv.addClass('error');
			resultsContent.html('<p><strong>' + (response.data.message || '<?php _e( 'An error occurred.', 'deletepress' ); ?>') + '</strong></p>');
		}
		
		resultsDiv.show();
		$('html, body').animate({
			scrollTop: resultsDiv.offset().top - 50
		}, 500);
	}
});
</script>
