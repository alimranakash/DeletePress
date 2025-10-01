<?php
/**
 * Bulk Delete Pages Template
 */
use Worzen\DeleteBulk\Helper;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<div class="deletebulk-bulk-pages">
	<div class="deletebulk-section-header">
		<h2><?php _e( 'Bulk Delete Pages', 'deletebulk' ); ?></h2>
		<p><?php _e( 'Delete multiple pages at once based on various criteria. Use with caution as this action cannot be undone.', 'deletebulk' ); ?></p>
	</div>

	<form id="deletebulk-bulk-pages-form" class="deletebulk-form">
		<?php wp_nonce_field( 'deletebulk_deletion', 'deletebulk_nonce' ); ?>
		
		<div class="deletebulk-form-grid">
			<div class="deletebulk-form-section">
				<h3><?php _e( 'Filter Options', 'deletebulk' ); ?></h3>
				
				<div class="deletebulk-field">
					<label for="page_status"><?php _e( 'Page Status', 'deletebulk' ); ?></label>
					<select name="post_status" id="page_status">
						<?php foreach ( Helper::get_post_statuses() as $value => $label ): ?>
							<option value="<?php echo esc_attr( $value ); ?>"><?php echo esc_html( $label ); ?></option>
						<?php endforeach; ?>
					</select>
				</div>

				<div class="deletebulk-field">
					<label for="page_author"><?php _e( 'Author', 'deletebulk' ); ?></label>
					<select name="author" id="page_author">
						<?php foreach ( Helper::get_authors() as $value => $label ): ?>
							<option value="<?php echo esc_attr( $value ); ?>"><?php echo esc_html( $label ); ?></option>
						<?php endforeach; ?>
					</select>
				</div>

				<div class="deletebulk-field">
					<label for="page_template"><?php _e( 'Page Template', 'deletebulk' ); ?></label>
					<select name="page_template" id="page_template">
						<option value=""><?php _e( 'All Templates', 'deletebulk' ); ?></option>
						<option value="default"><?php _e( 'Default Template', 'deletebulk' ); ?></option>
						<?php
						$templates = get_page_templates();
						foreach ( $templates as $template_name => $template_file ):
						?>
							<option value="<?php echo esc_attr( $template_file ); ?>"><?php echo esc_html( $template_name ); ?></option>
						<?php endforeach; ?>
					</select>
				</div>
			</div>

			<div class="deletebulk-form-section">
				<h3><?php _e( 'Date Range', 'deletebulk' ); ?></h3>
				
				<div class="deletebulk-field">
					<label for="page_date_from"><?php _e( 'From Date', 'deletebulk' ); ?></label>
					<input type="date" name="date_from" id="page_date_from">
				</div>

				<div class="deletebulk-field">
					<label for="page_date_to"><?php _e( 'To Date', 'deletebulk' ); ?></label>
					<input type="date" name="date_to" id="page_date_to">
				</div>
			</div>

			<div class="deletebulk-form-section">
				<h3><?php _e( 'Options', 'deletebulk' ); ?></h3>

				<div class="deletebulk-field">
					<label for="page_limit"><?php _e( 'Limit', 'deletebulk' ); ?></label>
					<input type="number" name="limit" id="page_limit" value="100" min="1" max="1000">
					<p class="description"><?php _e( 'Maximum number of pages to delete in this operation.', 'deletebulk' ); ?></p>
				</div>

				<div class="deletebulk-field">
					<label>
						<input type="checkbox" name="force_delete" id="page_force_delete" value="1">
						<?php _e( 'Force Delete (Skip Trash)', 'deletebulk' ); ?>
					</label>
					<p class="description"><?php _e( 'Permanently delete pages instead of moving to trash.', 'deletebulk' ); ?></p>
				</div>

				<div class="deletebulk-field">
					<label>
						<input type="checkbox" name="exclude_parent_pages" id="exclude_parent_pages" value="1">
						<?php _e( 'Exclude Parent Pages', 'deletebulk' ); ?>
					</label>
					<p class="description"><?php _e( 'Skip pages that have child pages.', 'deletebulk' ); ?></p>
				</div>
			</div>
		</div>

		<div class="deletebulk-preview-section">
			<h3><?php _e( 'Preview', 'deletebulk' ); ?></h3>
			<div id="deletebulk-pages-preview">
				<p><?php _e( 'Click "Preview" to see which pages will be deleted.', 'deletebulk' ); ?></p>
			</div>
		</div>

		<div class="deletebulk-actions">
			<button type="button" id="deletebulk-preview-pages" class="button button-secondary">
				<?php _e( 'Preview Pages', 'deletebulk' ); ?>
			</button>
			<button type="submit" id="deletebulk-delete-pages" class="button button-primary" disabled>
				<?php _e( 'Delete Pages', 'deletebulk' ); ?>
			</button>
		</div>
	</form>

	<div id="deletebulk-pages-results" class="deletebulk-results" style="display: none;">
		<h3><?php _e( 'Deletion Results', 'deletebulk' ); ?></h3>
		<div id="deletebulk-pages-results-content"></div>
	</div>
</div>

<script>
jQuery(document).ready(function($) {
	let previewData = null;

	// Preview pages
	$('#deletebulk-preview-pages').on('click', function() {
		const formData = $('#deletebulk-bulk-pages-form').serialize();
		const button = $(this);
		
		button.prop('disabled', true).text('<?php _e( 'Loading...', 'deletebulk' ); ?>');
		
		$.ajax({
			url: ajaxurl,
			type: 'POST',
			data: formData + '&action=deletebulk_preview_pages',
			success: function(response) {
				if (response.success) {
					previewData = response.data;
					displayPreview(response.data);
					$('#deletebulk-delete-pages').prop('disabled', false);
				} else {
					alert(response.data.message || '<?php _e( 'Error occurred while previewing pages.', 'deletebulk' ); ?>');
				}
			},
			error: function() {
				alert('<?php _e( 'Error occurred while previewing pages.', 'deletebulk' ); ?>');
			},
			complete: function() {
				button.prop('disabled', false).text('<?php _e( 'Preview Pages', 'deletebulk' ); ?>');
			}
		});
	});

	// Delete pages
	$('#deletebulk-bulk-pages-form').on('submit', function(e) {
		e.preventDefault();
		
		if (!previewData || previewData.pages.length === 0) {
			alert('<?php _e( 'Please preview pages first.', 'deletebulk' ); ?>');
			return;
		}

		if (!confirm('<?php _e( 'Are you sure you want to delete these pages? This action cannot be undone.', 'deletebulk' ); ?>')) {
			return;
		}

		const formData = $(this).serialize();
		const button = $('#deletebulk-delete-pages');
		
		button.prop('disabled', true).text('<?php _e( 'Deleting...', 'deletebulk' ); ?>');
		
		$.ajax({
			url: ajaxurl,
			type: 'POST',
			data: formData + '&action=deletebulk_bulk_delete_pages',
			success: function(response) {
				displayResults(response);
				if (response.success) {
					// Reset form and preview
					previewData = null;
					$('#deletebulk-pages-preview').html('<p><?php _e( 'Click "Preview" to see which pages will be deleted.', 'deletebulk' ); ?></p>');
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
				button.prop('disabled', false).text('<?php _e( 'Delete Pages', 'deletebulk' ); ?>');
			}
		});
	});

	function displayPreview(data) {
		let html = '<h4>' + data.total_count + ' <?php _e( 'pages found', 'deletebulk' ); ?></h4>';
		
		if (data.pages.length > 0) {
			html += '<div class="deletebulk-pages-list">';
			data.pages.forEach(function(page) {
				html += '<div class="deletebulk-post-item">';
				html += '<div>';
				html += '<div class="deletebulk-post-title">' + page.title + '</div>';
				html += '<div class="deletebulk-post-meta">' + page.status + ' | ' + page.date;
				if (page.template && page.template !== 'default') {
					html += ' | ' + page.template;
				}
				html += '</div>';
				html += '</div>';
				html += '<div class="deletebulk-post-id">#' + page.id + '</div>';
				html += '</div>';
			});
			html += '</div>';
		} else {
			html += '<p><?php _e( 'No pages found matching the criteria.', 'deletebulk' ); ?></p>';
		}
		
		$('#deletebulk-pages-preview').html(html);
	}

	function displayResults(response) {
		const resultsDiv = $('#deletebulk-pages-results');
		const resultsContent = $('#deletebulk-pages-results-content');
		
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
