<?php
/**
 * Bulk Delete Posts Template
 */
use Worzen\DeleteBulk\Helper;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<div class="deletebulk-bulk-posts">
	<div class="deletebulk-section-header">
		<h2><?php _e( 'Bulk Delete Posts', 'deletebulk' ); ?></h2>
		<p><?php _e( 'Delete multiple posts at once based on various criteria. Use with caution as this action cannot be undone.', 'deletebulk' ); ?></p>
	</div>

	<form id="deletebulk-bulk-posts-form" class="deletebulk-form">
		<?php wp_nonce_field( 'deletebulk_deletion', 'deletebulk_nonce' ); ?>
		
		<div class="deletebulk-form-grid">
			<div class="deletebulk-form-section">
				<h3><?php _e( 'Filter Options', 'deletebulk' ); ?></h3>
				
				<div class="deletebulk-field">
					<label for="post_status"><?php _e( 'Post Status', 'deletebulk' ); ?></label>
					<select name="post_status" id="post_status">
						<?php foreach ( Helper::get_post_statuses() as $value => $label ): ?>
							<option value="<?php echo esc_attr( $value ); ?>"><?php echo esc_html( $label ); ?></option>
						<?php endforeach; ?>
					</select>
				</div>

				<div class="deletebulk-field">
					<label for="category"><?php _e( 'Category', 'deletebulk' ); ?></label>
					<select name="category" id="category">
						<?php foreach ( Helper::get_categories() as $value => $label ): ?>
							<option value="<?php echo esc_attr( $value ); ?>"><?php echo esc_html( $label ); ?></option>
						<?php endforeach; ?>
					</select>
				</div>

				<div class="deletebulk-field">
					<label for="tag"><?php _e( 'Tag', 'deletebulk' ); ?></label>
					<select name="tag" id="tag">
						<?php foreach ( Helper::get_tags() as $value => $label ): ?>
							<option value="<?php echo esc_attr( $value ); ?>"><?php echo esc_html( $label ); ?></option>
						<?php endforeach; ?>
					</select>
				</div>

				<div class="deletebulk-field">
					<label for="author"><?php _e( 'Author', 'deletebulk' ); ?></label>
					<select name="author" id="author">
						<?php foreach ( Helper::get_authors() as $value => $label ): ?>
							<option value="<?php echo esc_attr( $value ); ?>"><?php echo esc_html( $label ); ?></option>
						<?php endforeach; ?>
					</select>
				</div>
			</div>

			<div class="deletebulk-form-section">
				<h3><?php _e( 'Date Range', 'deletebulk' ); ?></h3>
				
				<div class="deletebulk-field">
					<label for="date_from"><?php _e( 'From Date', 'deletebulk' ); ?></label>
					<input type="date" name="date_from" id="date_from">
				</div>

				<div class="deletebulk-field">
					<label for="date_to"><?php _e( 'To Date', 'deletebulk' ); ?></label>
					<input type="date" name="date_to" id="date_to">
				</div>
			</div>

			<div class="deletebulk-form-section">
				<h3><?php _e( 'Options', 'deletebulk' ); ?></h3>

				<div class="deletebulk-field">
					<label for="limit"><?php _e( 'Limit', 'deletebulk' ); ?></label>
					<input type="number" name="limit" id="limit" value="100" min="1" max="1000">
					<p class="description"><?php _e( 'Maximum number of posts to delete in this operation.', 'deletebulk' ); ?></p>
				</div>

				<div class="deletebulk-field">
					<label>
						<input type="checkbox" name="force_delete" id="force_delete" value="1">
						<?php _e( 'Force Delete (Skip Trash)', 'deletebulk' ); ?>
					</label>
					<p class="description"><?php _e( 'Permanently delete posts instead of moving to trash.', 'deletebulk' ); ?></p>
				</div>
			</div>
		</div>

		<div class="deletebulk-preview-section">
			<h3><?php _e( 'Preview', 'deletebulk' ); ?></h3>
			<div id="deletebulk-posts-preview">
				<p><?php _e( 'Click "Preview" to see which posts will be deleted.', 'deletebulk' ); ?></p>
			</div>
		</div>

		<div class="deletebulk-actions">
			<button type="button" id="deletebulk-preview-posts" class="button button-secondary">
				<?php _e( 'Preview Posts', 'deletebulk' ); ?>
			</button>
			<button type="submit" id="deletebulk-delete-posts" class="button button-primary" disabled>
				<?php _e( 'Delete Posts', 'deletebulk' ); ?>
			</button>
		</div>
	</form>

	<div id="deletebulk-results" class="deletebulk-results" style="display: none;">
		<h3><?php _e( 'Deletion Results', 'deletebulk' ); ?></h3>
		<div id="deletebulk-results-content"></div>
	</div>
</div>

<style>
.deletebulk-bulk-posts {
	max-width: 1200px;
}

.deletebulk-section-header {
	margin-bottom: 30px;
}

.deletebulk-section-header h2 {
	margin-bottom: 10px;
}

.deletebulk-form-grid {
	display: grid;
	grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
	gap: 30px;
	margin-bottom: 30px;
}

.deletebulk-form-section {
	background: #f9f9f9;
	padding: 20px;
	border-radius: 5px;
}

.deletebulk-form-section h3 {
	margin-top: 0;
	margin-bottom: 20px;
	color: #333;
}

.deletebulk-field {
	margin-bottom: 20px;
}

.deletebulk-field label {
	display: block;
	margin-bottom: 5px;
	font-weight: 600;
}

.deletebulk-field input,
.deletebulk-field select {
	width: 100%;
	max-width: 300px;
}

.deletebulk-preview-section {
	background: #fff;
	border: 1px solid #ddd;
	padding: 20px;
	border-radius: 5px;
	margin-bottom: 20px;
}

.deletebulk-preview-section h3 {
	margin-top: 0;
}

#deletebulk-posts-preview {
	max-height: 300px;
	overflow-y: auto;
	border: 1px solid #eee;
	padding: 15px;
	background: #fafafa;
}

.deletebulk-actions {
	text-align: center;
	padding: 20px 0;
}

.deletebulk-actions .button {
	margin: 0 10px;
	padding: 10px 20px;
	font-size: 14px;
}

.deletebulk-results {
	background: #fff;
	border: 1px solid #ddd;
	padding: 20px;
	border-radius: 5px;
	margin-top: 20px;
}

.deletebulk-results.success {
	border-color: #46b450;
	background: #f7fcf0;
}

.deletebulk-results.error {
	border-color: #dc3232;
	background: #fbeaea;
}

.deletebulk-post-item {
	padding: 10px;
	border-bottom: 1px solid #eee;
	display: flex;
	justify-content: space-between;
	align-items: center;
}

.deletebulk-post-item:last-child {
	border-bottom: none;
}

.deletebulk-post-title {
	font-weight: 600;
}

.deletebulk-post-meta {
	font-size: 12px;
	color: #666;
}
</style>

<script>
jQuery(document).ready(function($) {
	let previewData = null;

	// Preview posts
	$('#deletebulk-preview-posts').on('click', function() {
		const formData = $('#deletebulk-bulk-posts-form').serialize();
		const button = $(this);
		
		button.prop('disabled', true).text('<?php _e( 'Loading...', 'deletebulk' ); ?>');
		
		$.ajax({
			url: ajaxurl,
			type: 'POST',
			data: formData + '&action=deletebulk_preview_posts',
			success: function(response) {
				if (response.success) {
					previewData = response.data;
					displayPreview(response.data);
					$('#deletebulk-delete-posts').prop('disabled', false);
				} else {
					alert(response.data.message || '<?php _e( 'Error occurred while previewing posts.', 'deletebulk' ); ?>');
				}
			},
			error: function() {
				alert('<?php _e( 'Error occurred while previewing posts.', 'deletebulk' ); ?>');
			},
			complete: function() {
				button.prop('disabled', false).text('<?php _e( 'Preview Posts', 'deletebulk' ); ?>');
			}
		});
	});

	// Delete posts
	$('#deletebulk-bulk-posts-form').on('submit', function(e) {
		e.preventDefault();

		if (!previewData || previewData.posts.length === 0) {
			alert('<?php _e( 'Please preview posts first.', 'deletebulk' ); ?>');
			return;
		}

		if (!confirm('<?php _e( 'Are you sure you want to delete these posts? This action cannot be undone.', 'deletebulk' ); ?>')) {
			return;
		}

		const formData = $(this).serialize();
		const button = $('#deletebulk-delete-posts');

		button.prop('disabled', true).text('<?php _e( 'Deleting...', 'deletebulk' ); ?>');

		$.ajax({
			url: ajaxurl,
			type: 'POST',
			data: formData + '&action=deletebulk_bulk_delete_posts',
			success: function(response) {
				displayResults(response);
				if (response.success) {
					// Reset form and preview
					previewData = null;
					$('#deletebulk-posts-preview').html('<p><?php _e( 'Click "Preview" to see which posts will be deleted.', 'deletebulk' ); ?></p>');
					button.prop('disabled', true);
				}
			},
			error: function() {
				displayResults({
					success: false,
					data: { message: '<?php _e( 'Error occurred during deletion.', 'deletebulk' ); ?>' }
				});
			},
			complete: function() {
				button.prop('disabled', false).text('<?php _e( 'Delete Posts', 'deletebulk' ); ?>');
			}
		});
	});

	function displayPreview(data) {
		let html = '<h4>' + data.total_count + ' <?php _e( 'posts found', 'deletebulk' ); ?></h4>';
		
		if (data.posts.length > 0) {
			html += '<div class="deletebulk-posts-list">';
			data.posts.forEach(function(post) {
				html += '<div class="deletebulk-post-item">';
				html += '<div>';
				html += '<div class="deletebulk-post-title">' + post.title + '</div>';
				html += '<div class="deletebulk-post-meta">' + post.status + ' | ' + post.date + '</div>';
				html += '</div>';
				html += '<div class="deletebulk-post-id">#' + post.id + '</div>';
				html += '</div>';
			});
			html += '</div>';
		} else {
			html += '<p><?php _e( 'No posts found matching the criteria.', 'deletebulk' ); ?></p>';
		}
		
		$('#deletebulk-posts-preview').html(html);
	}

	function displayResults(response) {
		const resultsDiv = $('#deletebulk-results');
		const resultsContent = $('#deletebulk-results-content');
		
		resultsDiv.removeClass('success error');
		
		if (response.success) {
			resultsDiv.addClass('success');
			resultsContent.html('<p><strong>' + response.data.message + '</strong></p>');
			
			if (response.data.errors && response.data.errors.length > 0) {
				let errorHtml = '<h4><?php _e( 'Errors:', 'deletebulk' ); ?></h4><ul>';
				response.data.errors.forEach(function(error) {
					errorHtml += '<li>' + error + '</li>';
				});
				errorHtml += '</ul>';
				resultsContent.append(errorHtml);
			}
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
