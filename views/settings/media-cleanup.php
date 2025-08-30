<?php
/**
 * Media Cleanup Template
 */
use Worzen\DeletePress\Helper;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<div class="deletepress-media-cleanup">
	<div class="deletepress-section-header">
		<h2><?php _e( 'Media Library Cleanup', 'deletepress' ); ?></h2>
		<p><?php _e( 'Clean up your media library by removing unused files, organizing by file type, or deleting files from specific date ranges.', 'deletepress' ); ?></p>
	</div>

	<form id="deletepress-media-cleanup-form" class="deletepress-form">
		<?php wp_nonce_field( 'deletepress_deletion', 'deletepress_nonce' ); ?>
		
		<div class="deletepress-form-grid">
			<div class="deletepress-form-section">
				<h3><?php _e( 'Filter Options', 'deletepress' ); ?></h3>
				
				<div class="deletepress-field">
					<label>
						<input type="checkbox" name="unattached_only" id="unattached_only" value="1" checked>
						<?php _e( 'Unattached Media Only', 'deletepress' ); ?>
					</label>
					<p class="description"><?php _e( 'Only delete media files that are not attached to any posts or pages.', 'deletepress' ); ?></p>
				</div>

				<div class="deletepress-field">
					<label for="file_types"><?php _e( 'File Types', 'deletepress' ); ?></label>
					<select name="file_types[]" id="file_types" multiple>
						<?php foreach ( Helper::get_media_types() as $value => $label ): ?>
							<?php if ( $value ): ?>
								<option value="<?php echo esc_attr( $value ); ?>"><?php echo esc_html( $label ); ?></option>
							<?php endif; ?>
						<?php endforeach; ?>
					</select>
					<p class="description"><?php _e( 'Select specific file types to delete. Leave empty to include all types.', 'deletepress' ); ?></p>
				</div>

				<div class="deletepress-field">
					<label for="file_size_min"><?php _e( 'Minimum File Size (KB)', 'deletepress' ); ?></label>
					<input type="number" name="file_size_min" id="file_size_min" min="0">
					<p class="description"><?php _e( 'Only delete files larger than this size.', 'deletepress' ); ?></p>
				</div>

				<div class="deletepress-field">
					<label for="file_size_max"><?php _e( 'Maximum File Size (KB)', 'deletepress' ); ?></label>
					<input type="number" name="file_size_max" id="file_size_max" min="0">
					<p class="description"><?php _e( 'Only delete files smaller than this size.', 'deletepress' ); ?></p>
				</div>
			</div>

			<div class="deletepress-form-section">
				<h3><?php _e( 'Date Range', 'deletepress' ); ?></h3>
				
				<div class="deletepress-field">
					<label for="media_date_from"><?php _e( 'From Date', 'deletepress' ); ?></label>
					<input type="date" name="date_from" id="media_date_from">
				</div>

				<div class="deletepress-field">
					<label for="media_date_to"><?php _e( 'To Date', 'deletepress' ); ?></label>
					<input type="date" name="date_to" id="media_date_to">
				</div>

				<div class="deletepress-field">
					<label for="media_limit"><?php _e( 'Limit', 'deletepress' ); ?></label>
					<input type="number" name="limit" id="media_limit" value="100" min="1" max="1000">
					<p class="description"><?php _e( 'Maximum number of media files to delete in this operation.', 'deletepress' ); ?></p>
				</div>
			</div>

			<div class="deletepress-form-section">
				<h3><?php _e( 'Quick Actions', 'deletepress' ); ?></h3>
				
				<div class="deletepress-quick-actions">
					<button type="button" class="button button-secondary deletepress-quick-action" data-action="unused_images">
						<?php _e( 'Delete Unused Images', 'deletepress' ); ?>
					</button>
					
					<button type="button" class="button button-secondary deletepress-quick-action" data-action="old_media">
						<?php _e( 'Delete Media Older Than 1 Year', 'deletepress' ); ?>
					</button>
					
					<button type="button" class="button button-secondary deletepress-quick-action" data-action="large_files">
						<?php _e( 'Delete Files Larger Than 10MB', 'deletepress' ); ?>
					</button>
				</div>
			</div>
		</div>

		<div class="deletepress-preview-section">
			<h3><?php _e( 'Preview', 'deletepress' ); ?></h3>
			<div id="deletepress-media-preview">
				<p><?php _e( 'Click "Preview" to see which media files will be deleted.', 'deletepress' ); ?></p>
			</div>
		</div>

		<div class="deletepress-actions">
			<button type="button" id="deletepress-preview-media" class="button button-secondary">
				<?php _e( 'Preview Media', 'deletepress' ); ?>
			</button>
			<button type="submit" id="deletepress-delete-media" class="button button-primary" disabled>
				<?php _e( 'Delete Media', 'deletepress' ); ?>
			</button>
		</div>
	</form>

	<div id="deletepress-media-results" class="deletepress-results" style="display: none;">
		<h3><?php _e( 'Deletion Results', 'deletepress' ); ?></h3>
		<div id="deletepress-media-results-content"></div>
	</div>
</div>

<style>
.deletepress-quick-actions {
	display: flex;
	flex-direction: column;
	gap: 10px;
}

.deletepress-quick-actions .button {
	text-align: left;
	padding: 10px 15px;
}

.deletepress-media-item {
	display: flex;
	align-items: center;
	padding: 10px;
	border-bottom: 1px solid #eee;
}

.deletepress-media-item:last-child {
	border-bottom: none;
}

.deletepress-media-thumbnail {
	width: 50px;
	height: 50px;
	margin-right: 15px;
	background: #f0f0f0;
	display: flex;
	align-items: center;
	justify-content: center;
	border-radius: 3px;
}

.deletepress-media-thumbnail img {
	max-width: 100%;
	max-height: 100%;
	border-radius: 3px;
}

.deletepress-media-info {
	flex: 1;
}

.deletepress-media-title {
	font-weight: 600;
	margin-bottom: 5px;
}

.deletepress-media-meta {
	font-size: 12px;
	color: #666;
}

.deletepress-media-size {
	font-size: 12px;
	color: #999;
	margin-left: 15px;
}

#file_types {
	height: 120px;
}
</style>

<script>
jQuery(document).ready(function($) {
	let previewData = null;

	// Quick actions
	$('.deletepress-quick-action').on('click', function() {
		const action = $(this).data('action');
		
		// Reset form
		$('#deletepress-media-cleanup-form')[0].reset();
		$('#unattached_only').prop('checked', true);
		
		switch(action) {
			case 'unused_images':
				$('#file_types').val(['image']);
				break;
			case 'old_media':
				const oneYearAgo = new Date();
				oneYearAgo.setFullYear(oneYearAgo.getFullYear() - 1);
				$('#media_date_to').val(oneYearAgo.toISOString().split('T')[0]);
				break;
			case 'large_files':
				$('#file_size_min').val(10240); // 10MB in KB
				break;
		}
		
		// Trigger preview
		$('#deletepress-preview-media').click();
	});

	// Preview media
	$('#deletepress-preview-media').on('click', function() {
		const formData = $('#deletepress-media-cleanup-form').serialize();
		const button = $(this);
		
		button.prop('disabled', true).text('<?php _e( 'Loading...', 'deletepress' ); ?>');
		
		$.ajax({
			url: ajaxurl,
			type: 'POST',
			data: formData + '&action=deletepress_preview_media',
			success: function(response) {
				if (response.success) {
					previewData = response.data;
					displayPreview(response.data);
					$('#deletepress-delete-media').prop('disabled', false);
				} else {
					alert(response.data.message || '<?php _e( 'Error occurred while previewing media.', 'deletepress' ); ?>');
				}
			},
			error: function() {
				alert('<?php _e( 'Error occurred while previewing media.', 'deletepress' ); ?>');
			},
			complete: function() {
				button.prop('disabled', false).text('<?php _e( 'Preview Media', 'deletepress' ); ?>');
			}
		});
	});

	// Delete media
	$('#deletepress-media-cleanup-form').on('submit', function(e) {
		e.preventDefault();
		
		if (!previewData || previewData.media.length === 0) {
			alert('<?php _e( 'Please preview media first.', 'deletepress' ); ?>');
			return;
		}

		if (!confirm('<?php _e( 'Are you sure you want to delete these media files? This action cannot be undone and will permanently remove the files from your server.', 'deletepress' ); ?>')) {
			return;
		}

		const formData = $(this).serialize();
		const button = $('#deletepress-delete-media');
		
		button.prop('disabled', true).text('<?php _e( 'Deleting...', 'deletepress' ); ?>');
		
		$.ajax({
			url: ajaxurl,
			type: 'POST',
			data: formData + '&action=deletepress_bulk_delete_media',
			success: function(response) {
				displayResults(response);
				if (response.success) {
					// Reset form and preview
					previewData = null;
					$('#deletepress-media-preview').html('<p><?php _e( 'Click "Preview" to see which media files will be deleted.', 'deletepress' ); ?></p>');
					button.prop('disabled', true);
				}
			},
			error: function() {
				displayResults({
					success: false,
					data: { message: '<?php _e( 'Error occurred during deletion.', 'deletepress' ); ?>' }
				});
			},
			complete: function() {
				button.prop('disabled', false).text('<?php _e( 'Delete Media', 'deletepress' ); ?>');
			}
		});
	});

	function displayPreview(data) {
		let html = '<h4>' + data.total_count + ' <?php _e( 'media files found', 'deletepress' ); ?></h4>';
		
		if (data.media.length > 0) {
			let totalSize = 0;
			html += '<div class="deletepress-media-list">';
			data.media.forEach(function(media) {
				totalSize += parseInt(media.size) || 0;
				html += '<div class="deletepress-media-item">';
				html += '<div class="deletepress-media-thumbnail">';
				if (media.thumbnail) {
					html += '<img src="' + media.thumbnail + '" alt="' + media.title + '">';
				} else {
					html += '<span class="dashicons dashicons-media-default"></span>';
				}
				html += '</div>';
				html += '<div class="deletepress-media-info">';
				html += '<div class="deletepress-media-title">' + media.title + '</div>';
				html += '<div class="deletepress-media-meta">' + media.type + ' | ' + media.date + '</div>';
				html += '</div>';
				html += '<div class="deletepress-media-size">' + formatFileSize(media.size) + '</div>';
				html += '</div>';
			});
			html += '</div>';
			html += '<p><strong><?php _e( 'Total size:', 'deletepress' ); ?> ' + formatFileSize(totalSize) + '</strong></p>';
		} else {
			html += '<p><?php _e( 'No media files found matching the criteria.', 'deletepress' ); ?></p>';
		}
		
		$('#deletepress-media-preview').html(html);
	}

	function displayResults(response) {
		const resultsDiv = $('#deletepress-media-results');
		const resultsContent = $('#deletepress-media-results-content');
		
		resultsDiv.removeClass('success error');
		
		if (response.success) {
			resultsDiv.addClass('success');
			resultsContent.html('<p><strong>' + response.data.message + '</strong></p>');
			
			if (response.data.errors && response.data.errors.length > 0) {
				let errorHtml = '<h4><?php _e( 'Errors:', 'deletepress' ); ?></h4><ul>';
				response.data.errors.forEach(function(error) {
					errorHtml += '<li>' + error + '</li>';
				});
				errorHtml += '</ul>';
				resultsContent.append(errorHtml);
			}
		} else {
			resultsDiv.addClass('error');
			resultsContent.html('<p><strong>' + (response.data.message || '<?php _e( 'An error occurred.', 'deletepress' ); ?>') + '</strong></p>');
		}
		
		resultsDiv.show();
		$('html, body').animate({
			scrollTop: resultsDiv.offset().top - 50
		}, 500);
	}

	function formatFileSize(bytes) {
		if (bytes === 0) return '0 Bytes';
		const k = 1024;
		const sizes = ['Bytes', 'KB', 'MB', 'GB'];
		const i = Math.floor(Math.log(bytes) / Math.log(k));
		return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
	}
});
</script>
