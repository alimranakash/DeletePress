<?php
/**
 * Bulk Delete Posts Template
 */
use Worzen\DeletePress\Helper;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<div class="deletepress-bulk-posts">
	<div class="deletepress-section-header">
		<h2><?php _e( 'Bulk Delete Posts', 'deletepress' ); ?></h2>
		<p><?php _e( 'Delete multiple posts at once based on various criteria. Use with caution as this action cannot be undone.', 'deletepress' ); ?></p>
	</div>

	<form id="deletepress-bulk-posts-form" class="deletepress-form">
		<?php wp_nonce_field( 'deletepress_deletion', 'deletepress_nonce' ); ?>
		
		<div class="deletepress-form-grid">
			<div class="deletepress-form-section">
				<h3><?php _e( 'Filter Options', 'deletepress' ); ?></h3>
				
				<div class="deletepress-field">
					<label for="post_status"><?php _e( 'Post Status', 'deletepress' ); ?></label>
					<select name="post_status" id="post_status">
						<?php foreach ( Helper::get_post_statuses() as $value => $label ): ?>
							<option value="<?php echo esc_attr( $value ); ?>"><?php echo esc_html( $label ); ?></option>
						<?php endforeach; ?>
					</select>
				</div>

				<div class="deletepress-field">
					<label for="category"><?php _e( 'Category', 'deletepress' ); ?></label>
					<select name="category" id="category">
						<?php foreach ( Helper::get_categories() as $value => $label ): ?>
							<option value="<?php echo esc_attr( $value ); ?>"><?php echo esc_html( $label ); ?></option>
						<?php endforeach; ?>
					</select>
				</div>

				<div class="deletepress-field">
					<label for="tag"><?php _e( 'Tag', 'deletepress' ); ?></label>
					<select name="tag" id="tag">
						<?php foreach ( Helper::get_tags() as $value => $label ): ?>
							<option value="<?php echo esc_attr( $value ); ?>"><?php echo esc_html( $label ); ?></option>
						<?php endforeach; ?>
					</select>
				</div>

				<div class="deletepress-field">
					<label for="author"><?php _e( 'Author', 'deletepress' ); ?></label>
					<select name="author" id="author">
						<?php foreach ( Helper::get_authors() as $value => $label ): ?>
							<option value="<?php echo esc_attr( $value ); ?>"><?php echo esc_html( $label ); ?></option>
						<?php endforeach; ?>
					</select>
				</div>
			</div>

			<div class="deletepress-form-section">
				<h3><?php _e( 'Date Range', 'deletepress' ); ?></h3>
				
				<div class="deletepress-field">
					<label for="date_from"><?php _e( 'From Date', 'deletepress' ); ?></label>
					<input type="date" name="date_from" id="date_from">
				</div>

				<div class="deletepress-field">
					<label for="date_to"><?php _e( 'To Date', 'deletepress' ); ?></label>
					<input type="date" name="date_to" id="date_to">
				</div>
			</div>

			<div class="deletepress-form-section">
				<h3><?php _e( 'Options', 'deletepress' ); ?></h3>
				
				<div class="deletepress-field">
					<label for="limit"><?php _e( 'Limit', 'deletepress' ); ?></label>
					<input type="number" name="limit" id="limit" value="100" min="1" max="1000">
					<p class="description"><?php _e( 'Maximum number of posts to delete in this operation.', 'deletepress' ); ?></p>
				</div>

				<div class="deletepress-field">
					<label>
						<input type="checkbox" name="force_delete" id="force_delete" value="1">
						<?php _e( 'Force Delete (Skip Trash)', 'deletepress' ); ?>
					</label>
					<p class="description"><?php _e( 'Permanently delete posts instead of moving to trash.', 'deletepress' ); ?></p>
				</div>
			</div>
		</div>

		<div class="deletepress-preview-section">
			<h3><?php _e( 'Preview', 'deletepress' ); ?></h3>
			<div id="deletepress-posts-preview">
				<p><?php _e( 'Click "Preview" to see which posts will be deleted.', 'deletepress' ); ?></p>
			</div>
		</div>

		<div class="deletepress-actions">
			<button type="button" id="deletepress-preview-posts" class="button button-secondary">
				<?php _e( 'Preview Posts', 'deletepress' ); ?>
			</button>
			<button type="submit" id="deletepress-delete-posts" class="button button-primary" disabled>
				<?php _e( 'Delete Posts', 'deletepress' ); ?>
			</button>
		</div>
	</form>

	<div id="deletepress-results" class="deletepress-results" style="display: none;">
		<h3><?php _e( 'Deletion Results', 'deletepress' ); ?></h3>
		<div id="deletepress-results-content"></div>
	</div>
</div>

<style>
.deletepress-bulk-posts {
	max-width: 1200px;
}

.deletepress-section-header {
	margin-bottom: 30px;
}

.deletepress-section-header h2 {
	margin-bottom: 10px;
}

.deletepress-form-grid {
	display: grid;
	grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
	gap: 30px;
	margin-bottom: 30px;
}

.deletepress-form-section {
	background: #f9f9f9;
	padding: 20px;
	border-radius: 5px;
}

.deletepress-form-section h3 {
	margin-top: 0;
	margin-bottom: 20px;
	color: #333;
}

.deletepress-field {
	margin-bottom: 20px;
}

.deletepress-field label {
	display: block;
	margin-bottom: 5px;
	font-weight: 600;
}

.deletepress-field input,
.deletepress-field select {
	width: 100%;
	max-width: 300px;
}

.deletepress-preview-section {
	background: #fff;
	border: 1px solid #ddd;
	padding: 20px;
	border-radius: 5px;
	margin-bottom: 20px;
}

.deletepress-preview-section h3 {
	margin-top: 0;
}

#deletepress-posts-preview {
	max-height: 300px;
	overflow-y: auto;
	border: 1px solid #eee;
	padding: 15px;
	background: #fafafa;
}

.deletepress-actions {
	text-align: center;
	padding: 20px 0;
}

.deletepress-actions .button {
	margin: 0 10px;
	padding: 10px 20px;
	font-size: 14px;
}

.deletepress-results {
	background: #fff;
	border: 1px solid #ddd;
	padding: 20px;
	border-radius: 5px;
	margin-top: 20px;
}

.deletepress-results.success {
	border-color: #46b450;
	background: #f7fcf0;
}

.deletepress-results.error {
	border-color: #dc3232;
	background: #fbeaea;
}

.deletepress-post-item {
	padding: 10px;
	border-bottom: 1px solid #eee;
	display: flex;
	justify-content: space-between;
	align-items: center;
}

.deletepress-post-item:last-child {
	border-bottom: none;
}

.deletepress-post-title {
	font-weight: 600;
}

.deletepress-post-meta {
	font-size: 12px;
	color: #666;
}
</style>

<script>
jQuery(document).ready(function($) {
	let previewData = null;

	// Preview posts
	$('#deletepress-preview-posts').on('click', function() {
		const formData = $('#deletepress-bulk-posts-form').serialize();
		const button = $(this);
		
		button.prop('disabled', true).text('<?php _e( 'Loading...', 'deletepress' ); ?>');
		
		$.ajax({
			url: ajaxurl,
			type: 'POST',
			data: formData + '&action=deletepress_preview_posts',
			success: function(response) {
				if (response.success) {
					previewData = response.data;
					displayPreview(response.data);
					$('#deletepress-delete-posts').prop('disabled', false);
				} else {
					alert(response.data.message || '<?php _e( 'Error occurred while previewing posts.', 'deletepress' ); ?>');
				}
			},
			error: function() {
				alert('<?php _e( 'Error occurred while previewing posts.', 'deletepress' ); ?>');
			},
			complete: function() {
				button.prop('disabled', false).text('<?php _e( 'Preview Posts', 'deletepress' ); ?>');
			}
		});
	});

	// Delete posts
	$('#deletepress-bulk-posts-form').on('submit', function(e) {
		e.preventDefault();
		
		if (!previewData || previewData.posts.length === 0) {
			alert('<?php _e( 'Please preview posts first.', 'deletepress' ); ?>');
			return;
		}

		if (!confirm('<?php _e( 'Are you sure you want to delete these posts? This action cannot be undone.', 'deletepress' ); ?>')) {
			return;
		}

		const formData = $(this).serialize();
		const button = $('#deletepress-delete-posts');
		
		button.prop('disabled', true).text('<?php _e( 'Deleting...', 'deletepress' ); ?>');
		
		$.ajax({
			url: ajaxurl,
			type: 'POST',
			data: formData + '&action=deletepress_bulk_delete_posts',
			success: function(response) {
				displayResults(response);
				if (response.success) {
					// Reset form and preview
					previewData = null;
					$('#deletepress-posts-preview').html('<p><?php _e( 'Click "Preview" to see which posts will be deleted.', 'deletepress' ); ?></p>');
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
				button.prop('disabled', false).text('<?php _e( 'Delete Posts', 'deletepress' ); ?>');
			}
		});
	});

	function displayPreview(data) {
		let html = '<h4>' + data.total_count + ' <?php _e( 'posts found', 'deletepress' ); ?></h4>';
		
		if (data.posts.length > 0) {
			html += '<div class="deletepress-posts-list">';
			data.posts.forEach(function(post) {
				html += '<div class="deletepress-post-item">';
				html += '<div>';
				html += '<div class="deletepress-post-title">' + post.title + '</div>';
				html += '<div class="deletepress-post-meta">' + post.status + ' | ' + post.date + '</div>';
				html += '</div>';
				html += '<div class="deletepress-post-id">#' + post.id + '</div>';
				html += '</div>';
			});
			html += '</div>';
		} else {
			html += '<p><?php _e( 'No posts found matching the criteria.', 'deletepress' ); ?></p>';
		}
		
		$('#deletepress-posts-preview').html(html);
	}

	function displayResults(response) {
		const resultsDiv = $('#deletepress-results');
		const resultsContent = $('#deletepress-results-content');
		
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
});
</script>
