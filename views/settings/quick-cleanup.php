<?php
/**
 * Quick Cleanup Template
 */
use Worzen\DeleteBulk\Helper;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$stats = Helper::get_deletion_stats();
?>

<div class="deletebulk-quick-cleanup">
	<div class="deletebulk-section-header">
		<h2><?php _e( 'Quick Cleanup', 'deletebulk' ); ?></h2>
		<p><?php _e( 'Quickly clean up common WordPress content with one-click actions. These operations will permanently delete the selected content.', 'deletebulk' ); ?></p>
	</div>

	<div class="deletebulk-quick-stats">
		<h3><?php _e( 'Current Statistics', 'deletebulk' ); ?></h3>
		<div class="deletebulk-stats-grid">
			<div class="deletebulk-stat-card">
				<div class="stat-number"><?php echo esc_html( $stats['draft_posts'] ); ?></div>
				<div class="stat-label"><?php _e( 'Draft Posts', 'deletebulk' ); ?></div>
				<?php if ( $stats['draft_posts'] > 0 ): ?>
					<button class="button button-small deletebulk-quick-delete" 
							data-type="posts" 
							data-status="draft"
							data-confirm="<?php esc_attr_e( 'Are you sure you want to delete all draft posts? This action cannot be undone.', 'deletebulk' ); ?>">
						<?php _e( 'Delete All', 'deletebulk' ); ?>
					</button>
				<?php endif; ?>
			</div>

			<div class="deletebulk-stat-card">
				<div class="stat-number"><?php echo esc_html( $stats['pending_posts'] ); ?></div>
				<div class="stat-label"><?php _e( 'Pending Posts', 'deletebulk' ); ?></div>
				<?php if ( $stats['pending_posts'] > 0 ): ?>
					<button class="button button-small deletebulk-quick-delete" 
							data-type="posts" 
							data-status="pending"
							data-confirm="<?php esc_attr_e( 'Are you sure you want to delete all pending posts? This action cannot be undone.', 'deletebulk' ); ?>">
						<?php _e( 'Delete All', 'deletebulk' ); ?>
					</button>
				<?php endif; ?>
			</div>

			<div class="deletebulk-stat-card">
				<div class="stat-number"><?php echo esc_html( $stats['trashed_posts'] ); ?></div>
				<div class="stat-label"><?php _e( 'Trashed Posts', 'deletebulk' ); ?></div>
				<?php if ( $stats['trashed_posts'] > 0 ): ?>
					<button class="button button-small deletebulk-quick-delete" 
							data-type="posts" 
							data-status="trash"
							data-confirm="<?php esc_attr_e( 'Are you sure you want to permanently delete all trashed posts? This action cannot be undone.', 'deletebulk' ); ?>">
						<?php _e( 'Delete All', 'deletebulk' ); ?>
					</button>
				<?php endif; ?>
			</div>

			<div class="deletebulk-stat-card">
				<div class="stat-number"><?php echo esc_html( $stats['trashed_pages'] ); ?></div>
				<div class="stat-label"><?php _e( 'Trashed Pages', 'deletebulk' ); ?></div>
				<?php if ( $stats['trashed_pages'] > 0 ): ?>
					<button class="button button-small deletebulk-quick-delete" 
							data-type="pages" 
							data-status="trash"
							data-confirm="<?php esc_attr_e( 'Are you sure you want to permanently delete all trashed pages? This action cannot be undone.', 'deletebulk' ); ?>">
						<?php _e( 'Delete All', 'deletebulk' ); ?>
					</button>
				<?php endif; ?>
			</div>

			<div class="deletebulk-stat-card">
				<div class="stat-number"><?php echo esc_html( $stats['spam_comments'] ); ?></div>
				<div class="stat-label"><?php _e( 'Spam Comments', 'deletebulk' ); ?></div>
				<?php if ( $stats['spam_comments'] > 0 ): ?>
					<button class="button button-small deletebulk-quick-delete" 
							data-type="comments" 
							data-status="spam"
							data-confirm="<?php esc_attr_e( 'Are you sure you want to delete all spam comments? This action cannot be undone.', 'deletebulk' ); ?>">
						<?php _e( 'Delete All', 'deletebulk' ); ?>
					</button>
				<?php endif; ?>
			</div>

			<div class="deletebulk-stat-card">
				<div class="stat-number"><?php echo esc_html( $stats['unattached_media'] ); ?></div>
				<div class="stat-label"><?php _e( 'Unattached Media', 'deletebulk' ); ?></div>
				<?php if ( $stats['unattached_media'] > 0 ): ?>
					<button class="button button-small deletebulk-quick-delete" 
							data-type="media" 
							data-status="unattached"
							data-confirm="<?php esc_attr_e( 'Are you sure you want to delete all unattached media files? This will permanently remove the files from your server.', 'deletebulk' ); ?>">
						<?php _e( 'Delete All', 'deletebulk' ); ?>
					</button>
				<?php endif; ?>
			</div>

			<div class="deletebulk-stat-card">
				<div class="stat-number"><?php echo esc_html( $stats['auto_draft_posts'] ); ?></div>
				<div class="stat-label"><?php _e( 'Auto-Draft Posts', 'deletebulk' ); ?></div>
				<?php if ( $stats['auto_draft_posts'] > 0 ): ?>
					<button class="button button-small deletebulk-quick-delete" 
							data-type="posts" 
							data-status="auto-draft"
							data-confirm="<?php esc_attr_e( 'Are you sure you want to delete all auto-draft posts? This action cannot be undone.', 'deletebulk' ); ?>">
						<?php _e( 'Delete All', 'deletebulk' ); ?>
					</button>
				<?php endif; ?>
			</div>
		</div>
	</div>

	<div class="deletebulk-bulk-actions">
		<h3><?php _e( 'Bulk Actions', 'deletebulk' ); ?></h3>
		<div class="deletebulk-bulk-actions-grid">
			<div class="deletebulk-action-card">
				<h4><?php _e( 'Clean All Drafts', 'deletebulk' ); ?></h4>
				<p><?php _e( 'Delete all draft and auto-draft posts in one action.', 'deletebulk' ); ?></p>
				<button class="button button-secondary deletebulk-bulk-action" 
						data-action="clean_drafts"
						data-confirm="<?php esc_attr_e( 'Are you sure you want to delete all draft and auto-draft posts? This action cannot be undone.', 'deletebulk' ); ?>">
					<?php _e( 'Clean All Drafts', 'deletebulk' ); ?>
				</button>
			</div>

			<div class="deletebulk-action-card">
				<h4><?php _e( 'Empty Trash', 'deletebulk' ); ?></h4>
				<p><?php _e( 'Permanently delete all trashed posts and pages.', 'deletebulk' ); ?></p>
				<button class="button button-secondary deletebulk-bulk-action" 
						data-action="empty_trash"
						data-confirm="<?php esc_attr_e( 'Are you sure you want to permanently delete all trashed content? This action cannot be undone.', 'deletebulk' ); ?>">
					<?php _e( 'Empty Trash', 'deletebulk' ); ?>
				</button>
			</div>

			<div class="deletebulk-action-card">
				<h4><?php _e( 'Clean Comments', 'deletebulk' ); ?></h4>
				<p><?php _e( 'Delete all spam and unapproved comments.', 'deletebulk' ); ?></p>
				<button class="button button-secondary deletebulk-bulk-action" 
						data-action="clean_comments"
						data-confirm="<?php esc_attr_e( 'Are you sure you want to delete all spam and unapproved comments? This action cannot be undone.', 'deletebulk' ); ?>">
					<?php _e( 'Clean Comments', 'deletebulk' ); ?>
				</button>
			</div>

			<div class="deletebulk-action-card">
				<h4><?php _e( 'Full Cleanup', 'deletebulk' ); ?></h4>
				<p><?php _e( 'Perform a complete cleanup of all unnecessary content.', 'deletebulk' ); ?></p>
				<button class="button button-primary deletebulk-bulk-action" 
						data-action="full_cleanup"
						data-confirm="<?php esc_attr_e( 'Are you sure you want to perform a full cleanup? This will delete drafts, trash, spam comments, and unattached media. This action cannot be undone.', 'deletebulk' ); ?>">
					<?php _e( 'Full Cleanup', 'deletebulk' ); ?>
				</button>
			</div>
		</div>
	</div>

	<div id="deletebulk-quick-results" class="deletebulk-results" style="display: none;">
		<h3><?php _e( 'Cleanup Results', 'deletebulk' ); ?></h3>
		<div id="deletebulk-quick-results-content"></div>
	</div>
</div>

<style>
.deletebulk-quick-cleanup {
	max-width: 1200px;
}

.deletebulk-quick-stats {
	margin-bottom: 40px;
}

.deletebulk-stats-grid {
	display: grid;
	grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
	gap: 20px;
	margin-top: 20px;
}

.deletebulk-stat-card {
	background: #fff;
	border: 1px solid #ddd;
	border-radius: 8px;
	padding: 20px;
	text-align: center;
	transition: box-shadow 0.3s ease;
}

.deletebulk-stat-card:hover {
	box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.deletebulk-stat-card .stat-number {
	font-size: 36px;
	font-weight: bold;
	color: #d63638;
	margin-bottom: 10px;
}

.deletebulk-stat-card .stat-label {
	font-size: 14px;
	color: #666;
	margin-bottom: 15px;
}

.deletebulk-bulk-actions-grid {
	display: grid;
	grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
	gap: 20px;
	margin-top: 20px;
}

.deletebulk-action-card {
	background: #f9f9f9;
	border: 1px solid #ddd;
	border-radius: 8px;
	padding: 25px;
	text-align: center;
}

.deletebulk-action-card h4 {
	margin-top: 0;
	margin-bottom: 10px;
	color: #333;
}

.deletebulk-action-card p {
	color: #666;
	margin-bottom: 20px;
	font-size: 14px;
}

.deletebulk-action-card .button {
	width: 100%;
	padding: 10px 20px;
	font-size: 14px;
}

.deletebulk-results {
	margin-top: 30px;
}

.deletebulk-loading {
	opacity: 0.6;
	pointer-events: none;
}

.deletebulk-progress {
	background: #f0f0f0;
	border-radius: 10px;
	height: 20px;
	margin: 10px 0;
	overflow: hidden;
}

.deletebulk-progress-bar {
	background: #0073aa;
	height: 100%;
	transition: width 0.3s ease;
	border-radius: 10px;
}
</style>

<script>
jQuery(document).ready(function($) {
	// Quick delete actions
	$('.deletebulk-quick-delete').on('click', function() {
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
	$('.deletebulk-bulk-action').on('click', function() {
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
		button.prop('disabled', true).text('<?php _e( 'Deleting...', 'deletebulk' ); ?>');
		
		$.ajax({
			url: ajaxurl,
			type: 'POST',
			data: {
				action: 'deletebulk_quick_delete',
				type: type,
				status: status,
				_wpnonce: '<?php echo wp_create_nonce( 'deletebulk_deletion' ); ?>'
			},
			success: function(response) {
				displayResults(response);
				if (response.success) {
					// Update the stat number
					const statCard = button.closest('.deletebulk-stat-card');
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
					data: { message: '<?php _e( 'Error occurred during deletion.', 'deletebulk' ); ?>' }
				});
			},
			complete: function() {
				button.prop('disabled', false).text(originalText);
			}
		});
	}

	function performBulkAction(button, action) {
		const originalText = button.text();
		button.prop('disabled', true).text('<?php _e( 'Processing...', 'deletebulk' ); ?>');
		
		// Add loading class to the entire section
		$('.deletebulk-quick-cleanup').addClass('deletebulk-loading');
		
		$.ajax({
			url: ajaxurl,
			type: 'POST',
			data: {
				action: 'deletebulk_bulk_cleanup',
				cleanup_action: action,
				_wpnonce: '<?php echo wp_create_nonce( 'deletebulk_deletion' ); ?>'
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
					data: { message: '<?php _e( 'Error occurred during cleanup.', 'deletebulk' ); ?>' }
				});
			},
			complete: function() {
				button.prop('disabled', false).text(originalText);
				$('.deletebulk-quick-cleanup').removeClass('deletebulk-loading');
			}
		});
	}

	function displayResults(response) {
		const resultsDiv = $('#deletebulk-quick-results');
		const resultsContent = $('#deletebulk-quick-results-content');
		
		resultsDiv.removeClass('success error');
		
		if (response.success) {
			resultsDiv.addClass('success');
			let html = '<p><strong>' + response.data.message + '</strong></p>';
			
			if (response.data.details) {
				html += '<div class="deletebulk-cleanup-details">';
				response.data.details.forEach(function(detail) {
					html += '<p>• ' + detail + '</p>';
				});
				html += '</div>';
			}
			
			if (response.data.errors && response.data.errors.length > 0) {
				html += '<h4><?php _e( 'Errors:', 'deletebulk' ); ?></h4><ul>';
				response.data.errors.forEach(function(error) {
					html += '<li>' + error + '</li>';
				});
				html += '</ul>';
			}
			
			resultsContent.html(html);
		} else {
			resultsDiv.addClass('error');
			resultsContent.html('<p><strong>' + (response.data.message || '<?php _e( 'An error occurred.', 'deletebulk' ); ?>') + '</strong></p>');
		}
		
		resultsDiv.show();
		$('html, body').animate({
			scrollTop: resultsDiv.offset().top - 50
		}, 500);
	}
});
</script>
