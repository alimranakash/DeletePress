/**
 * DeleteBulk Admin JavaScript
 */

let deletebulk_modal = ( show = true ) => {
	if(show) {
		jQuery('#deletebulk-modal').show();
	}
	else {
		jQuery('#deletebulk-modal').hide();
	}
}

jQuery(function($){
	'use strict';

	// Dashboard widget quick delete functionality
	$(document).on('click', '.deletebulk-quick-delete', function(e) {
		e.preventDefault();

		const button = $(this);
		const type = button.data('type');
		const status = button.data('status');
		const confirmMessage = DELETEBULK.confirm_delete;

		if (!confirm(confirmMessage)) {
			return;
		}

		performQuickDelete(button, type, status);
	});

	// Form validation
	$('.deletebulk-form').on('submit', function(e) {
		const form = $(this);
		const submitButton = form.find('button[type="submit"]');

		if (submitButton.prop('disabled')) {
			e.preventDefault();
			alert(DELETEBULK.preview_first || 'Please preview items first.');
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
	$(document).on('click', '#deletebulk_report-copy', function(e) {
		e.preventDefault();

		const reportTextarea = $('#deletebulk_basic-report');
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
		if (typeof DELETEBULK !== 'undefined' && DELETEBULK.confirmation_required) {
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
			<div class="deletebulk-progress">
				<div class="deletebulk-progress-bar" style="width: ${progress}%"></div>
			</div>
		`;

		if (container.find('.deletebulk-progress').length === 0) {
			container.append(progressHtml);
		} else {
			container.find('.deletebulk-progress-bar').css('width', progress + '%');
		}
	}

	function hideProgress(container) {
		container.find('.deletebulk-progress').remove();
	}

	// Quick delete function
	function performQuickDelete(button, type, status) {
		const originalText = button.text();
		button.prop('disabled', true).text(DELETEBULK.deleting || 'Deleting...');

		$.ajax({
			url: DELETEBULK.ajaxurl || ajaxurl,
			type: 'POST',
			data: {
				action: 'deletebulk_quick_delete',
				type: type,
				status: status,
				_wpnonce: DELETEBULK._wpnonce
			},
			success: function(response) {
				if (response.success) {
					// Update the stat number
					const statCard = button.closest('.deletebulk-stat-card, .stat-item');
					statCard.find('.stat-number, .count').text('0');
					button.hide();

					// Show success message
					showNotification(response.data.message, 'success');

					// Schedule stats refresh
					scheduleStatsRefresh();
				} else {
					showNotification(response.data.message || DELETEBULK.error, 'error');
				}
			},
			error: function() {
				showNotification(DELETEBULK.error || 'An error occurred.', 'error');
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
			<div class="notice ${notificationClass} is-dismissible deletebulk-notification">
				<p>${message}</p>
				<button type="button" class="notice-dismiss">
					<span class="screen-reader-text">Dismiss this notice.</span>
				</button>
			</div>
		`);

		// Remove existing notifications
		$('.deletebulk-notification').remove();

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
		if (settings.url && settings.url.indexOf('deletebulk') !== -1) {
			console.error('DeleteBulk AJAX Error:', thrownError);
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
			deletebulk_modal(false);
		}
	});

	// Form auto-save for settings
	let autoSaveTimeout;
	$('.deletebulk-form input, .deletebulk-form select').on('change', function() {
		clearTimeout(autoSaveTimeout);
		autoSaveTimeout = setTimeout(function() {
			// Auto-save logic can be added here if needed
		}, 1000);
	});

	console.log('DeleteBulk Admin JS loaded successfully');
});