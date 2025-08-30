<?php
/**
 * Bulk Delete Pages Template
 */
use Worzen\DeletePress\Helper;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<div class="deletepress-bulk-pages">
	<div class="deletepress-section-header">
		<h2><?php _e( 'Bulk Delete Pages', 'deletepress' ); ?></h2>
		<p><?php _e( 'Delete multiple pages at once based on various criteria. Use with caution as this action cannot be undone.', 'deletepress' ); ?></p>
	</div>

	<form id="deletepress-bulk-pages-form" class="deletepress-form">
		<?php wp_nonce_field( 'deletepress_deletion', 'deletepress_nonce' ); ?>
		
		<div class="deletepress-form-grid">
			<div class="deletepress-form-section">
				<h3><?php _e( 'Filter Options', 'deletepress' ); ?></h3>
				
				<div class="deletepress-field">
					<label for="page_status"><?php _e( 'Page Status', 'deletepress' ); ?></label>
					<select name="post_status" id="page_status">
						<?php foreach ( Helper::get_post_statuses() as $value => $label ): ?>
							<option value="<?php echo esc_attr( $value ); ?>"><?php echo esc_html( $label ); ?></option>
						<?php endforeach; ?>
					</select>
				</div>

				<div class="deletepress-field">
					<label for="page_author"><?php _e( 'Author', 'deletepress' ); ?></label>
					<select name="author" id="page_author">
						<?php foreach ( Helper::get_authors() as $value => $label ): ?>
							<option value="<?php echo esc_attr( $value ); ?>"><?php echo esc_html( $label ); ?></option>
						<?php endforeach; ?>
					</select>
				</div>

				<div class="deletepress-field">
					<label for="page_template"><?php _e( 'Page Template', 'deletepress' ); ?></label>
					<select name="page_template" id="page_template">
						<option value=""><?php _e( 'All Templates', 'deletepress' ); ?></option>
						<option value="default"><?php _e( 'Default Template', 'deletepress' ); ?></option>
						<?php
						$templates = get_page_templates();
						foreach ( $templates as $template_name => $template_file ):
						?>
							<option value="<?php echo esc_attr( $template_file ); ?>"><?php echo esc_html( $template_name ); ?></option>
						<?php endforeach; ?>
					</select>
				</div>
			</div>

			<div class="deletepress-form-section">
				<h3><?php _e( 'Date Range', 'deletepress' ); ?></h3>
				
				<div class="deletepress-field">
					<label for="page_date_from"><?php _e( 'From Date', 'deletepress' ); ?></label>
					<input type="date" name="date_from" id="page_date_from">
				</div>

				<div class="deletepress-field">
					<label for="page_date_to"><?php _e( 'To Date', 'deletepress' ); ?></label>
					<input type="date" name="date_to" id="page_date_to">
				</div>
			</div>

			<div class="deletepress-form-section">
				<h3><?php _e( 'Options', 'deletepress' ); ?></h3>
				
				<div class="deletepress-field">
					<label for="page_limit"><?php _e( 'Limit', 'deletepress' ); ?></label>
					<input type="number" name="limit" id="page_limit" value="100" min="1" max="1000">
					<p class="description"><?php _e( 'Maximum number of pages to delete in this operation.', 'deletepress' ); ?></p>
				</div>

				<div class="deletepress-field">
					<label>
						<input type="checkbox" name="force_delete" id="page_force_delete" value="1">
						<?php _e( 'Force Delete (Skip Trash)', 'deletepress' ); ?>
					</label>
					<p class="description"><?php _e( 'Permanently delete pages instead of moving to trash.', 'deletepress' ); ?></p>
				</div>

				<div class="deletepress-field">
					<label>
						<input type="checkbox" name="exclude_parent_pages" id="exclude_parent_pages" value="1">
						<?php _e( 'Exclude Parent Pages', 'deletepress' ); ?>
					</label>
					<p class="description"><?php _e( 'Skip pages that have child pages.', 'deletepress' ); ?></p>
				</div>
			</div>
		</div>

		<div class="deletepress-preview-section">
			<h3><?php _e( 'Preview', 'deletepress' ); ?></h3>
			<div id="deletepress-pages-preview">
				<p><?php _e( 'Click "Preview" to see which pages will be deleted.', 'deletepress' ); ?></p>
			</div>
		</div>

		<div class="deletepress-actions">
			<button type="button" id="deletepress-preview-pages" class="button button-secondary">
				<?php _e( 'Preview Pages', 'deletepress' ); ?>
			</button>
			<button type="submit" id="deletepress-delete-pages" class="button button-primary" disabled>
				<?php _e( 'Delete Pages', 'deletepress' ); ?>
			</button>
		</div>
	</form>

	<div id="deletepress-pages-results" class="deletepress-results" style="display: none;">
		<h3><?php _e( 'Deletion Results', 'deletepress' ); ?></h3>
		<div id="deletepress-pages-results-content"></div>
	</div>
</div>

<script>
jQuery(document).ready(function($) {
	let previewData = null;

	// Preview pages
	$('#deletepress-preview-pages').on('click', function() {
		const formData = $('#deletepress-bulk-pages-form').serialize();
		const button = $(this);
		
		button.prop('disabled', true).text('<?php _e( 'Loading...', 'deletepress' ); ?>');
		
		$.ajax({
			url: ajaxurl,
			type: 'POST',
			data: formData + '&action=deletepress_preview_pages',
			success: function(response) {
				if (response.success) {
					previewData = response.data;
					displayPreview(response.data);
					$('#deletepress-delete-pages').prop('disabled', false);
				} else {
					alert(response.data.message || '<?php _e( 'Error occurred while previewing pages.', 'deletepress' ); ?>');
				}
			},
			error: function() {
				alert('<?php _e( 'Error occurred while previewing pages.', 'deletepress' ); ?>');
			},
			complete: function() {
				button.prop('disabled', false).text('<?php _e( 'Preview Pages', 'deletepress' ); ?>');
			}
		});
	});

	// Delete pages
	$('#deletepress-bulk-pages-form').on('submit', function(e) {
		e.preventDefault();
		
		if (!previewData || previewData.pages.length === 0) {
			alert('<?php _e( 'Please preview pages first.', 'deletepress' ); ?>');
			return;
		}

		if (!confirm('<?php _e( 'Are you sure you want to delete these pages? This action cannot be undone.', 'deletepress' ); ?>')) {
			return;
		}

		const formData = $(this).serialize();
		const button = $('#deletepress-delete-pages');
		
		button.prop('disabled', true).text('<?php _e( 'Deleting...', 'deletepress' ); ?>');
		
		$.ajax({
			url: ajaxurl,
			type: 'POST',
			data: formData + '&action=deletepress_bulk_delete_pages',
			success: function(response) {
				displayResults(response);
				if (response.success) {
					// Reset form and preview
					previewData = null;
					$('#deletepress-pages-preview').html('<p><?php _e( 'Click "Preview" to see which pages will be deleted.', 'deletepress' ); ?></p>');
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
				button.prop('disabled', false).text('<?php _e( 'Delete Pages', 'deletepress' ); ?>');
			}
		});
	});

	function displayPreview(data) {
		let html = '<h4>' + data.total_count + ' <?php _e( 'pages found', 'deletepress' ); ?></h4>';
		
		if (data.pages.length > 0) {
			html += '<div class="deletepress-pages-list">';
			data.pages.forEach(function(page) {
				html += '<div class="deletepress-post-item">';
				html += '<div>';
				html += '<div class="deletepress-post-title">' + page.title + '</div>';
				html += '<div class="deletepress-post-meta">' + page.status + ' | ' + page.date;
				if (page.template && page.template !== 'default') {
					html += ' | ' + page.template;
				}
				html += '</div>';
				html += '</div>';
				html += '<div class="deletepress-post-id">#' + page.id + '</div>';
				html += '</div>';
			});
			html += '</div>';
		} else {
			html += '<p><?php _e( 'No pages found matching the criteria.', 'deletepress' ); ?></p>';
		}
		
		$('#deletepress-pages-preview').html(html);
	}

	function displayResults(response) {
		const resultsDiv = $('#deletepress-pages-results');
		const resultsContent = $('#deletepress-pages-results-content');
		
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
