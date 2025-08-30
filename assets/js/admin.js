/**
 * DeletePress Admin JavaScript
 */

let deletepress_modal = ( show = true ) => {
	if(show) {
		jQuery('#deletepress-modal').show();
	}
	else {
		jQuery('#deletepress-modal').hide();
	}
}

jQuery(function($){
	'use strict';

	// Dashboard widget quick delete functionality
	$(document).on('click', '.deletepress-quick-delete', function(e) {
		e.preventDefault();

		const button = $(this);
		const type = button.data('type');
		const status = button.data('status');
		const confirmMessage = DELETEPRESS.confirm_delete;

		if (!confirm(confirmMessage)) {
			return;
		}

		performQuickDelete(button, type, status);
	});

	// Form validation
	$('.deletepress-form').on('submit', function(e) {
		const form = $(this);
		const submitButton = form.find('button[type="submit"]');

		if (submitButton.prop('disabled')) {
			e.preventDefault();
			alert(DELETEPRESS.preview_first || 'Please preview items first.');
			return false;
		}
	});

	// Auto-refresh stats after deletion
	let refreshStatsTimeout;
	function scheduleStatsRefresh() {
		clearTimeout(refreshStatsTimeout);
		refreshStatsTimeout = setTimeout(function() {
			if (typeof refreshDashboardStats === 'function') {
				refreshDashboardStats();
			}
		}, 2000);
	}

	// Copy system report functionality
	$(document).on('click', '#deletepress_report-copy', function(e) {
		e.preventDefault();

		const reportTextarea = $('#deletepress_basic-report');
		if (reportTextarea.length) {
			reportTextarea.select();
			document.execCommand('copy');

			const button = $(this);
			const originalHtml = button.html();
			button.html('<span class="dashicons dashicons-yes"></span>');

			setTimeout(function() {
				button.html(originalHtml);
			}, 2000);
		}
	});

	// Enhanced confirmation dialogs
	function showConfirmationDialog(message, callback) {
		if (typeof DELETEPRESS !== 'undefined' && DELETEPRESS.confirmation_required) {
			const confirmed = confirm(message);
			if (confirmed && typeof callback === 'function') {
				callback();
			}
			return confirmed;
		} else {
			if (typeof callback === 'function') {
				callback();
			}
			return true;
		}
	}

	// Progress indicator
	function showProgress(container, progress = 0) {
		const progressHtml = `
			<div class="deletepress-progress">
				<div class="deletepress-progress-bar" style="width: ${progress}%"></div>
			</div>
		`;

		if (container.find('.deletepress-progress').length === 0) {
			container.append(progressHtml);
		} else {
			container.find('.deletepress-progress-bar').css('width', progress + '%');
		}
	}

	function hideProgress(container) {
		container.find('.deletepress-progress').remove();
	}

	// Quick delete function
	function performQuickDelete(button, type, status) {
		const originalText = button.text();
		button.prop('disabled', true).text(DELETEPRESS.deleting || 'Deleting...');

		$.ajax({
			url: DELETEPRESS.ajaxurl || ajaxurl,
			type: 'POST',
			data: {
				action: 'deletepress_quick_delete',
				type: type,
				status: status,
				_wpnonce: DELETEPRESS._wpnonce
			},
			success: function(response) {
				if (response.success) {
					// Update the stat number
					const statCard = button.closest('.deletepress-stat-card, .stat-item');
					statCard.find('.stat-number, .count').text('0');
					button.hide();

					// Show success message
					showNotification(response.data.message, 'success');

					// Schedule stats refresh
					scheduleStatsRefresh();
				} else {
					showNotification(response.data.message || DELETEPRESS.error, 'error');
				}
			},
			error: function() {
				showNotification(DELETEPRESS.error || 'An error occurred.', 'error');
			},
			complete: function() {
				button.prop('disabled', false).text(originalText);
			}
		});
	}

	// Notification system
	function showNotification(message, type = 'info') {
		const notificationClass = type === 'success' ? 'notice-success' :
								 type === 'error' ? 'notice-error' : 'notice-info';

		const notification = $(`
			<div class="notice ${notificationClass} is-dismissible deletepress-notification">
				<p>${message}</p>
				<button type="button" class="notice-dismiss">
					<span class="screen-reader-text">Dismiss this notice.</span>
				</button>
			</div>
		`);

		// Remove existing notifications
		$('.deletepress-notification').remove();

		// Add new notification
		if ($('.wrap h1').length) {
			$('.wrap h1').after(notification);
		} else {
			$('.wrap').prepend(notification);
		}

		// Auto-dismiss after 5 seconds
		setTimeout(function() {
			notification.fadeOut(function() {
				$(this).remove();
			});
		}, 5000);

		// Manual dismiss
		notification.on('click', '.notice-dismiss', function() {
			notification.fadeOut(function() {
				$(this).remove();
			});
		});
	}

	// File size formatter
	window.formatFileSize = function(bytes) {
		if (bytes === 0) return '0 Bytes';
		const k = 1024;
		const sizes = ['Bytes', 'KB', 'MB', 'GB'];
		const i = Math.floor(Math.log(bytes) / Math.log(k));
		return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
	};

	// Smooth scrolling for result sections
	function scrollToResults(resultsElement) {
		if (resultsElement.length) {
			$('html, body').animate({
				scrollTop: resultsElement.offset().top - 50
			}, 500);
		}
	}

	// Enhanced AJAX error handling
	$(document).ajaxError(function(event, xhr, settings, thrownError) {
		if (settings.url && settings.url.indexOf('deletepress') !== -1) {
			console.error('DeletePress AJAX Error:', thrownError);
			showNotification('An unexpected error occurred. Please try again.', 'error');
		}
	});

	// Initialize tooltips if available
	if (typeof $.fn.tooltip === 'function') {
		$('[data-tooltip]').tooltip();
	}

	// Keyboard shortcuts
	$(document).on('keydown', function(e) {
		// Escape key to close modals
		if (e.keyCode === 27) {
			deletepress_modal(false);
		}
	});

	// Form auto-save for settings
	let autoSaveTimeout;
	$('.deletepress-form input, .deletepress-form select').on('change', function() {
		clearTimeout(autoSaveTimeout);
		autoSaveTimeout = setTimeout(function() {
			// Auto-save logic can be added here if needed
		}, 1000);
	});

	console.log('DeletePress Admin JS loaded successfully');
});