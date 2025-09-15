<?php
/**
 * All AJAX related functions for DeleteBulk
 */
namespace Worzen\DeleteBulk\App;
use Codexpert\Plugin\Base;

/**
 * if accessed directly, exit.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * @package DeleteBulk
 * @subpackage AJAX
 * @author Al Imran Akash
 */
class AJAX extends Base {

	public $plugin;

	/**
	 * Constructor function
	 */
	public function __construct( $plugin ) {
		$this->plugin	= $plugin;
		$this->slug		= $this->plugin['text_domain'] ?? 'deletebulk';
		$this->name		= $this->plugin['Name'];
		$this->version	= $this->plugin['Version'];

		// Register AJAX handlers
		$this->register_ajax_handlers();
	}

	/**
	 * Register all AJAX handlers
	 */
	private function register_ajax_handlers() {
		// Preview handlers
		add_action( 'wp_ajax_deletebulk_preview_posts', [ $this, 'preview_posts' ] );
		add_action( 'wp_ajax_deletebulk_preview_pages', [ $this, 'preview_pages' ] );
		add_action( 'wp_ajax_deletebulk_preview_media', [ $this, 'preview_media' ] );

		// Deletion handlers
		add_action( 'wp_ajax_deletebulk_bulk_delete_posts', [ $this, 'bulk_delete_posts' ] );
		add_action( 'wp_ajax_deletebulk_bulk_delete_pages', [ $this, 'bulk_delete_pages' ] );
		add_action( 'wp_ajax_deletebulk_bulk_delete_media', [ $this, 'bulk_delete_media' ] );

		// Media cleanup handlers
		add_action( 'wp_ajax_deletebulk_scan_media', [ $this, 'scan_media' ] );
		add_action( 'wp_ajax_deletebulk_cleanup_media', [ $this, 'cleanup_media' ] );
		add_action( 'wp_ajax_deletebulk_download_media_backup', [ $this, 'download_media_backup' ] );

		// Settings handlers
		add_action( 'wp_ajax_deletebulk_save_settings', [ $this, 'save_settings' ] );
		add_action( 'wp_ajax_deletebulk_get_settings', [ $this, 'get_settings' ] );

		// Quick actions
		add_action( 'wp_ajax_deletebulk_quick_action', [ $this, 'handle_quick_action' ] );
		add_action( 'wp_ajax_deletebulk_quick_delete', [ $this, 'quick_delete' ] );
		add_action( 'wp_ajax_deletebulk_bulk_cleanup', [ $this, 'bulk_cleanup' ] );

		// Dashboard widget actions
		add_action( 'wp_ajax_deletebulk_dashboard_quick_delete', [ $this, 'dashboard_quick_delete' ] );
		add_action( 'wp_ajax_deletebulk_get_stats', [ $this, 'get_stats' ] );
		add_action( 'wp_ajax_deletebulk_get_dashboard_data', [ $this, 'get_dashboard_data' ] );
		add_action( 'wp_ajax_deletebulk_get_real_stats', [ $this, 'get_real_stats' ] );
		add_action( 'wp_ajax_deletebulk_get_activity_history', [ $this, 'get_activity_history' ] );
	}

	/**
	 * Preview posts for deletion
	 */
	public function preview_posts() {
		if ( ! $this->verify_request() ) {
			wp_die( esc_html__( 'Security verification failed.', 'deletebulk' ) );
		}

		$args = $this->sanitize_deletion_args( $_POST );
		$args['post_type'] = 'post';

		// Get posts for preview (limit to 10 for display)
		$preview_args = $args;
		$preview_args['limit'] = 10;

		// Build query arguments
		$query_args = [
			'post_type' => sanitize_text_field( $args['post_type'] ),
			'posts_per_page' => absint( $preview_args['limit'] ),
			'cat' => $args['category'] ? absint( $args['category'] ) : null,
			'tag_id' => $args['tag'] ? absint( $args['tag'] ) : null,
			'author' => $args['author'] ? absint( $args['author'] ) : null,
			'date_query' => $this->build_date_query( $args ),
		];

		// Handle post status - only add if not "any"
		if ( $args['post_status'] && $args['post_status'] !== 'any' ) {
			$query_args['post_status'] = sanitize_text_field( $args['post_status'] );
		} else {
			// For "any" status, include all common statuses
			$query_args['post_status'] = ['publish', 'draft', 'private', 'pending', 'trash'];
		}

		$posts = get_posts( $query_args );

		// Get total count
		$total_count = $this->get_posts_count( $args );

		$preview_posts = [];
		foreach ( $posts as $post ) {
			$preview_posts[] = [
				'id' => absint( $post->ID ),
				'title' => $post->post_title ?: esc_html__( '(No Title)', 'deletebulk' ),
				'status' => get_post_status( $post->ID ),
				'date' => get_the_date( '', $post->ID ),
			];
		}

		wp_send_json_success( [
			'posts' => $preview_posts,
			'total_count' => $total_count,
			'showing' => count( $preview_posts ),
		] );
	}

	/**
	 * Preview pages for deletion
	 */
	public function preview_pages() {
		if ( ! $this->verify_request() ) {
			wp_die( __( 'Security verification failed.', 'deletepress' ) );
		}

		$args = $this->sanitize_deletion_args( $_POST );
		$args['post_type'] = 'page';

		// Get pages for preview (limit to 10 for display)
		$preview_args = $args;
		$preview_args['limit'] = 10;

		$query_args = [
			'post_type' => $args['post_type'],
			'posts_per_page' => $preview_args['limit'],
			'author' => $args['author'] ?: null,
			'date_query' => $this->build_date_query( $args ),
		];

		// Handle post status - only add if not "any"
		if ( $args['post_status'] && $args['post_status'] !== 'any' ) {
			$query_args['post_status'] = $args['post_status'];
		} else {
			// For "any" status, include all common statuses
			$query_args['post_status'] = ['publish', 'draft', 'private', 'pending', 'trash'];
		}

		// Add page template filter
		if ( ! empty( $args['page_template'] ) && $args['page_template'] !== 'any' ) {
			$query_args['meta_query'] = [
				[
					'key' => '_wp_page_template',
					'value' => $args['page_template'],
					'compare' => '='
				]
			];
		}

		$pages = get_posts( $query_args );

		// Get total count
		$total_count = $this->get_posts_count( $args );

		$preview_pages = [];
		foreach ( $pages as $page ) {
			$template = get_page_template_slug( $page->ID );
			$preview_pages[] = [
				'id' => $page->ID,
				'title' => $page->post_title ?: __( '(No Title)', 'deletepress' ),
				'status' => get_post_status( $page->ID ),
				'date' => get_the_date( '', $page->ID ),
				'template' => $template ?: 'default',
			];
		}

		wp_send_json_success( [
			'pages' => $preview_pages,
			'total_count' => $total_count,
			'showing' => count( $preview_pages ),
		] );
	}

	/**
	 * Preview media for deletion
	 */
	public function preview_media() {
		if ( ! $this->verify_request() ) {
			wp_die( __( 'Security verification failed.', 'deletepress' ) );
		}

		$args = $this->sanitize_deletion_args( $_POST );

		// Build query for media
		$query_args = [
			'post_type' => 'attachment',
			'post_status' => 'inherit',
			'posts_per_page' => 10, // Limit for preview
			'date_query' => $this->build_date_query( $args ),
		];

		// Filter for unattached media
		if ( ! empty( $_POST['unattached_only'] ) ) {
			$query_args['post_parent'] = 0;
		}

		// Filter by file types
		if ( ! empty( $_POST['file_types'] ) ) {
			$file_types = array_map( 'sanitize_text_field', (array) $_POST['file_types'] );
			$query_args['post_mime_type'] = $file_types;
		}

		$media = get_posts( $query_args );

		// Get total count
		$count_args = $query_args;
		$count_args['posts_per_page'] = -1;
		$count_args['fields'] = 'ids';
		$total_count = count( get_posts( $count_args ) );

		$preview_media = [];
		foreach ( $media as $attachment ) {
			$file_size = filesize( get_attached_file( $attachment->ID ) );
			$preview_media[] = [
				'id' => $attachment->ID,
				'title' => $attachment->post_title ?: __( '(No Title)', 'deletepress' ),
				'type' => get_post_mime_type( $attachment->ID ),
				'date' => get_the_date( '', $attachment->ID ),
				'size' => $file_size,
				'thumbnail' => wp_get_attachment_thumb_url( $attachment->ID ),
			];
		}

		wp_send_json_success( [
			'media' => $preview_media,
			'total_count' => $total_count,
			'showing' => count( $preview_media ),
		] );
	}

	/**
	 * Bulk delete posts
	 */
	public function bulk_delete_posts() {
		if ( ! $this->verify_request() ) {
			wp_die( __( 'Security verification failed.', 'deletepress' ) );
		}

		$args = $this->sanitize_deletion_args( $_POST );
		$args['post_type'] = 'post';

		$result = $this->perform_bulk_delete_posts( $args );

		if ( $result['success'] ) {
			wp_send_json_success( $result );
		} else {
			wp_send_json_error( $result );
		}
	}

	/**
	 * Bulk delete pages
	 */
	public function bulk_delete_pages() {
		if ( ! $this->verify_request() ) {
			wp_die( __( 'Security verification failed.', 'deletepress' ) );
		}

		$args = $this->sanitize_deletion_args( $_POST );
		$args['post_type'] = 'page';

		$result = $this->perform_bulk_delete_posts( $args ); // Same logic for pages

		if ( $result['success'] ) {
			wp_send_json_success( $result );
		} else {
			wp_send_json_error( $result );
		}
	}

	/**
	 * Bulk delete media
	 */
	public function bulk_delete_media() {
		if ( ! $this->verify_request() ) {
			wp_die( __( 'Security verification failed.', 'deletepress' ) );
		}

		$args = $this->sanitize_deletion_args( $_POST );

		$result = $this->perform_bulk_delete_media( $args );

		if ( $result['success'] ) {
			wp_send_json_success( $result );
		} else {
			wp_send_json_error( $result );
		}
	}

	/**
	 * Quick delete by status
	 */
	public function quick_delete() {
		if ( ! $this->verify_request() ) {
			wp_die( __( 'Security verification failed.', 'deletepress' ) );
		}

		$type = sanitize_text_field( $_POST['type'] ?? '' );
		$status = sanitize_text_field( $_POST['status'] ?? '' );

		if ( empty( $type ) || empty( $status ) ) {
			wp_send_json_error( [ 'message' => __( 'Invalid parameters.', 'deletepress' ) ] );
		}

		$result = $this->perform_quick_delete_by_status( $type, $status );

		if ( $result['success'] ) {
			wp_send_json_success( $result );
		} else {
			wp_send_json_error( $result );
		}
	}

	/**
	 * Bulk cleanup actions
	 */
	public function bulk_cleanup() {
		if ( ! $this->verify_request() ) {
			wp_die( __( 'Security verification failed.', 'deletepress' ) );
		}

		$action = sanitize_text_field( $_POST['cleanup_action'] ?? '' );

		if ( empty( $action ) ) {
			wp_send_json_error( [ 'message' => __( 'Invalid action.', 'deletepress' ) ] );
		}

		$results = [];
		$total_deleted = 0;
		$errors = [];

		switch ( $action ) {
			case 'clean_drafts':
				// Delete draft posts
				$draft_result = $this->perform_quick_delete_by_status( 'posts', 'draft' );
				$results[] = sprintf( __( 'Draft posts: %d deleted', 'deletepress' ), $draft_result['deleted_count'] );
				$total_deleted += $draft_result['deleted_count'];

				// Delete auto-draft posts
				$auto_draft_result = $this->perform_quick_delete_by_status( 'posts', 'auto-draft' );
				$results[] = sprintf( __( 'Auto-draft posts: %d deleted', 'deletepress' ), $auto_draft_result['deleted_count'] );
				$total_deleted += $auto_draft_result['deleted_count'];
				break;

			case 'empty_trash':
				// Delete trashed posts
				$trash_posts_result = $this->perform_quick_delete_by_status( 'posts', 'trash' );
				$results[] = sprintf( __( 'Trashed posts: %d deleted', 'deletepress' ), $trash_posts_result['deleted_count'] );
				$total_deleted += $trash_posts_result['deleted_count'];

				// Delete trashed pages
				$trash_pages_result = $this->perform_quick_delete_by_status( 'pages', 'trash' );
				$results[] = sprintf( __( 'Trashed pages: %d deleted', 'deletepress' ), $trash_pages_result['deleted_count'] );
				$total_deleted += $trash_pages_result['deleted_count'];
				break;

			case 'clean_comments':
				// Delete spam comments
				$spam_result = $this->perform_quick_delete_by_status( 'comments', 'spam' );
				$results[] = sprintf( __( 'Spam comments: %d deleted', 'deletepress' ), $spam_result['deleted_count'] );
				$total_deleted += $spam_result['deleted_count'];
				break;

			case 'full_cleanup':
				// Perform all cleanup actions
				$actions = [ 'clean_drafts', 'empty_trash', 'clean_comments' ];
				foreach ( $actions as $sub_action ) {
					$_POST['cleanup_action'] = $sub_action;
					$sub_result = $this->bulk_cleanup_internal( $sub_action );
					$results = array_merge( $results, $sub_result['details'] );
					$total_deleted += $sub_result['total_deleted'];
				}

				// Also delete unattached media
				$media_result = $this->perform_bulk_delete_media( [ 'unattached_only' => true, 'limit' => 100 ] );
				$results[] = sprintf( __( 'Unattached media: %d deleted', 'deletepress' ), $media_result['deleted_count'] );
				$total_deleted += $media_result['deleted_count'];
				break;

			default:
				wp_send_json_error( [ 'message' => __( 'Unknown cleanup action.', 'deletepress' ) ] );
		}

		wp_send_json_success( [
			'message' => sprintf(
				_n(
					'Cleanup completed! %d item deleted.',
					'Cleanup completed! %d items deleted.',
					$total_deleted,
					'deletepress'
				),
				$total_deleted
			),
			'details' => $results,
			'total_deleted' => $total_deleted,
			'errors' => $errors,
		] );
	}

	/**
	 * Dashboard widget quick delete
	 */
	public function dashboard_quick_delete() {
		// Reuse the quick_delete method
		$this->quick_delete();
	}

	/**
	 * Verify AJAX request
	 */
	private function verify_request() {
		// Check nonce - try both possible nonce names with proper sanitization
		$nonce = isset( $_POST['_wpnonce'] ) ? sanitize_text_field( wp_unslash( $_POST['_wpnonce'] ) ) : '';
		if ( empty( $nonce ) && isset( $_POST['nonce'] ) ) {
			$nonce = sanitize_text_field( wp_unslash( $_POST['nonce'] ) );
		}

		if ( ! wp_verify_nonce( $nonce, 'deletebulk_deletion' ) && ! wp_verify_nonce( $nonce, 'deletebulk_nonce' ) ) {
			return false;
		}

		// Check capabilities
		if ( ! current_user_can( 'manage_options' ) ) {
			return false;
		}

		return true;
	}

	/**
	 * Build date query array
	 */
	private function build_date_query( $args ) {
		$date_query = [];

		if ( ! empty( $args['date_from'] ) || ! empty( $args['date_to'] ) ) {
			$query = [];

			if ( ! empty( $args['date_from'] ) ) {
				$query['after'] = $args['date_from'];
			}

			if ( ! empty( $args['date_to'] ) ) {
				$query['before'] = $args['date_to'];
			}

			$date_query = [ $query ];
		}

		return $date_query;
	}

	/**
	 * Internal bulk cleanup method
	 */
	private function bulk_cleanup_internal( $action ) {
		$results = [];
		$total_deleted = 0;

		switch ( $action ) {
			case 'clean_drafts':
				$draft_result = $this->perform_quick_delete_by_status( 'posts', 'draft' );
				$results[] = sprintf( __( 'Draft posts: %d deleted', 'deletepress' ), $draft_result['deleted_count'] );
				$total_deleted += $draft_result['deleted_count'];

				$auto_draft_result = $this->perform_quick_delete_by_status( 'posts', 'auto-draft' );
				$results[] = sprintf( __( 'Auto-draft posts: %d deleted', 'deletepress' ), $auto_draft_result['deleted_count'] );
				$total_deleted += $auto_draft_result['deleted_count'];
				break;

			case 'empty_trash':
				$trash_posts_result = $this->perform_quick_delete_by_status( 'posts', 'trash' );
				$results[] = sprintf( __( 'Trashed posts: %d deleted', 'deletepress' ), $trash_posts_result['deleted_count'] );
				$total_deleted += $trash_posts_result['deleted_count'];

				$trash_pages_result = $this->perform_quick_delete_by_status( 'pages', 'trash' );
				$results[] = sprintf( __( 'Trashed pages: %d deleted', 'deletepress' ), $trash_pages_result['deleted_count'] );
				$total_deleted += $trash_pages_result['deleted_count'];
				break;

			case 'clean_comments':
				$spam_result = $this->perform_quick_delete_by_status( 'comments', 'spam' );
				$results[] = sprintf( __( 'Spam comments: %d deleted', 'deletepress' ), $spam_result['deleted_count'] );
				$total_deleted += $spam_result['deleted_count'];
				break;
		}

		return [
			'details' => $results,
			'total_deleted' => $total_deleted,
		];
	}

	/**
	 * Get dashboard statistics
	 */
	public function get_stats() {
		// Verify nonce
		if ( ! wp_verify_nonce( $_POST['nonce'] ?? '', 'deletepress_nonce' ) ) {
			wp_send_json_error( __( 'Security check failed.', 'deletepress' ) );
		}

		// Check user capabilities
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( __( 'You do not have sufficient permissions.', 'deletepress' ) );
		}

		// Get statistics
		$stats = [
			'total_posts' => $this->get_total_posts(),
			'total_pages' => $this->get_total_pages(),
			'total_media' => $this->get_total_media(),
			'total_comments' => $this->get_total_comments(),
			'recent_deletions' => $this->get_recent_deletions(),
			'storage_saved' => $this->get_storage_saved(),
			'deletion_history' => $this->get_deletion_history(),
		];

		wp_send_json_success( $stats );
	}

	/**
	 * Get total posts count
	 */
	private function get_total_posts() {
		$counts = wp_count_posts();
		return $counts->publish ?? 0;
	}

	/**
	 * Get total pages count
	 */
	private function get_total_pages() {
		$counts = wp_count_posts( 'page' );
		return $counts->publish ?? 0;
	}

	/**
	 * Get total media count
	 */
	private function get_total_media() {
		$counts = wp_count_posts( 'attachment' );
		return $counts->inherit ?? 0;
	}

	/**
	 * Get total comments count
	 */
	private function get_total_comments() {
		$counts = wp_count_comments();
		return $counts->approved ?? 0;
	}

	/**
	 * Get recent deletions
	 */
	private function get_recent_deletions() {
		return get_option( 'deletepress_recent_deletions', [] );
	}

	/**
	 * Get storage saved
	 */
	private function get_storage_saved() {
		return get_option( 'deletepress_storage_saved', 0 );
	}

	/**
	 * Get deletion history
	 */
	private function get_deletion_history() {
		return get_option( 'deletepress_deletion_history', [] );
	}

	/**
	 * Handle quick actions from dashboard
	 */
	public function handle_quick_action() {
		if ( ! $this->verify_request() ) {
			wp_die( __( 'Security verification failed.', 'deletepress' ) );
		}

		$action_type = sanitize_text_field( $_POST['action_type'] ?? '' );

		if ( empty( $action_type ) ) {
			wp_send_json_error( [ 'message' => __( 'Invalid action type.', 'deletepress' ) ] );
		}

		$result = [];

		switch ( $action_type ) {
			case 'delete-old-posts':
				$result = $this->delete_old_posts();
				break;
			case 'clean-spam-comments':
				$result = $this->clean_spam_comments();
				break;
			case 'cleanup-media':
				$result = $this->cleanup_unused_media();
				break;
			case 'empty-trash':
				$result = $this->empty_all_trash();
				break;
			default:
				wp_send_json_error( [ 'message' => __( 'Unknown action type.', 'deletepress' ) ] );
		}

		if ( $result['success'] ) {
			// Log the activity
			$this->log_deletion_activity( $action_type, $result );
			wp_send_json_success( $result );
		} else {
			wp_send_json_error( $result );
		}
	}

	/**
	 * Delete old posts (older than 1 year)
	 */
	private function delete_old_posts() {
		$old_posts = get_posts([
			'post_type' => 'post',
			'post_status' => 'publish',
			'date_query' => [
				[
					'before' => '1 year ago',
				]
			],
			'fields' => 'ids',
			'posts_per_page' => 50, // Limit for safety
			'meta_query' => [
				[
					'key' => '_deletepress_protected',
					'compare' => 'NOT EXISTS'
				]
			]
		]);

		$deleted_count = 0;
		$storage_freed = 0;

		foreach ( $old_posts as $post_id ) {
			// Skip posts with comments
			$comment_count = get_comments_number( $post_id );
			if ( $comment_count > 0 ) {
				continue;
			}

			// Skip featured posts
			if ( get_post_meta( $post_id, '_featured', true ) ) {
				continue;
			}

			// Calculate storage before deletion
			$post_data = get_post( $post_id );
			$post_size = strlen( serialize( $post_data ) );

			if ( wp_delete_post( $post_id, true ) ) {
				$deleted_count++;
				$storage_freed += $post_size;
			}
		}

		// Update storage saved
		$current_saved = get_option( 'deletepress_storage_saved', 0 );
		update_option( 'deletepress_storage_saved', $current_saved + $storage_freed );

		return [
			'success' => true,
			'deleted_count' => $deleted_count,
			'storage_freed' => $storage_freed,
			'message' => sprintf(
				_n(
					'%d old post deleted successfully.',
					'%d old posts deleted successfully.',
					$deleted_count,
					'deletepress'
				),
				$deleted_count
			)
		];
	}

	/**
	 * Clean spam comments
	 */
	private function clean_spam_comments() {
		global $wpdb;

		// Get spam comments
		$spam_comments = $wpdb->get_results(
			"SELECT comment_ID FROM {$wpdb->comments} WHERE comment_approved = 'spam' LIMIT 200"
		);

		$deleted_count = 0;
		$storage_freed = 0;

		foreach ( $spam_comments as $comment ) {
			$comment_data = get_comment( $comment->comment_ID );
			$comment_size = strlen( serialize( $comment_data ) );

			if ( wp_delete_comment( $comment->comment_ID, true ) ) {
				$deleted_count++;
				$storage_freed += $comment_size;
			}
		}

		// Update storage saved
		$current_saved = get_option( 'deletepress_storage_saved', 0 );
		update_option( 'deletepress_storage_saved', $current_saved + $storage_freed );

		return [
			'success' => true,
			'deleted_count' => $deleted_count,
			'storage_freed' => $storage_freed,
			'message' => sprintf(
				_n(
					'%d spam comment deleted successfully.',
					'%d spam comments deleted successfully.',
					$deleted_count,
					'deletepress'
				),
				$deleted_count
			)
		];
	}

	/**
	 * Cleanup unused media
	 */
	private function cleanup_unused_media() {
		global $wpdb;

		// Get unattached media (safer approach)
		$unused_media = $wpdb->get_results(
			"SELECT ID FROM {$wpdb->posts}
			WHERE post_type = 'attachment'
			AND post_parent = 0
			AND post_status = 'inherit'
			LIMIT 50"
		);

		$deleted_count = 0;
		$storage_freed = 0;

		foreach ( $unused_media as $media ) {
			$file_path = get_attached_file( $media->ID );
			$file_size = file_exists( $file_path ) ? filesize( $file_path ) : 0;

			// Additional safety check - ensure it's not used in content
			$usage_check = $wpdb->get_var(
				$wpdb->prepare(
					"SELECT COUNT(*) FROM {$wpdb->posts}
					WHERE post_content LIKE %s
					AND post_status = 'publish'",
					'%wp-image-' . $media->ID . '%'
				)
			);

			if ( $usage_check == 0 && wp_delete_attachment( $media->ID, true ) ) {
				$deleted_count++;
				$storage_freed += $file_size;
			}
		}

		// Update storage saved
		$current_saved = get_option( 'deletepress_storage_saved', 0 );
		update_option( 'deletepress_storage_saved', $current_saved + $storage_freed );

		return [
			'success' => true,
			'deleted_count' => $deleted_count,
			'storage_freed' => $storage_freed,
			'message' => sprintf(
				_n(
					'%d unused media file deleted successfully.',
					'%d unused media files deleted successfully.',
					$deleted_count,
					'deletepress'
				),
				$deleted_count
			)
		];
	}

	/**
	 * Empty all trash
	 */
	private function empty_all_trash() {
		$deleted_count = 0;
		$storage_freed = 0;

		// Delete trashed posts
		$trash_posts = get_posts([
			'post_status' => 'trash',
			'post_type' => 'any',
			'posts_per_page' => 100,
			'fields' => 'ids'
		]);

		foreach ( $trash_posts as $post_id ) {
			$post_data = get_post( $post_id );
			$post_size = strlen( serialize( $post_data ) );
			if ( wp_delete_post( $post_id, true ) ) {
				$deleted_count++;
				$storage_freed += $post_size;
			}
		}

		// Delete trashed comments
		global $wpdb;
		$trash_comments = $wpdb->get_results(
			"SELECT comment_ID FROM {$wpdb->comments} WHERE comment_approved = 'trash' LIMIT 100"
		);

		foreach ( $trash_comments as $comment ) {
			$comment_data = get_comment( $comment->comment_ID );
			$comment_size = strlen( serialize( $comment_data ) );

			if ( wp_delete_comment( $comment->comment_ID, true ) ) {
				$deleted_count++;
				$storage_freed += $comment_size;
			}
		}

		// Update storage saved
		$current_saved = get_option( 'deletepress_storage_saved', 0 );
		update_option( 'deletepress_storage_saved', $current_saved + $storage_freed );

		return [
			'success' => true,
			'deleted_count' => $deleted_count,
			'storage_freed' => $storage_freed,
			'message' => sprintf(
				_n(
					'%d item permanently deleted from trash.',
					'%d items permanently deleted from trash.',
					$deleted_count,
					'deletepress'
				),
				$deleted_count
			)
		];
	}

	/**
	 * Log deletion activity
	 */
	private function log_deletion_activity( $action_type, $result ) {
		$history = get_option( 'deletepress_deletion_history', [] );

		$activity = [
			'action' => $action_type,
			'count' => $result['deleted_count'],
			'storage_freed' => $result['storage_freed'] ?? 0,
			'timestamp' => time(),
			'user_id' => get_current_user_id()
		];

		array_unshift( $history, $activity );

		// Keep only last 50 activities
		$history = array_slice( $history, 0, 50 );

		update_option( 'deletepress_deletion_history', $history );
	}

	/**
	 * Get real comprehensive statistics
	 */
	public function get_real_stats() {
		// Check nonce - try both possible nonce names
		$nonce = $_POST['_wpnonce'] ?? $_POST['nonce'] ?? '';
		if ( ! wp_verify_nonce( $nonce, 'deletepress_deletion' ) && ! wp_verify_nonce( $nonce, 'deletepress_nonce' ) ) {
			wp_send_json_error( __( 'Security check failed.', 'deletepress' ) );
		}

		// Check user capabilities
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( __( 'You do not have sufficient permissions.', 'deletepress' ) );
		}

		$stats = $this->get_comprehensive_stats();
		wp_send_json_success( $stats );
	}

	/**
	 * Get comprehensive statistics from WordPress database
	 */
	private function get_comprehensive_stats() {
		// Posts
		$post_counts = wp_count_posts();
		$total_posts = $post_counts->publish ?? 0;
		$draft_posts = $post_counts->draft ?? 0;
		$trash_posts = $post_counts->trash ?? 0;

		// Pages
		$page_counts = wp_count_posts( 'page' );
		$total_pages = $page_counts->publish ?? 0;
		$draft_pages = $page_counts->draft ?? 0;
		$trash_pages = $page_counts->trash ?? 0;

		// Media
		$media_counts = wp_count_posts( 'attachment' );
		$total_media = $media_counts->inherit ?? 0;

		// Comments
		$comment_counts = wp_count_comments();
		$total_comments = $comment_counts->approved ?? 0;
		$spam_comments = $comment_counts->spam ?? 0;
		$pending_comments = $comment_counts->moderated ?? 0;
		$trash_comments = $comment_counts->trash ?? 0;

		// Calculate old posts (older than 1 year)
		$old_posts_query = new \WP_Query([
			'post_type' => 'post',
			'post_status' => 'publish',
			'date_query' => [
				[
					'before' => '1 year ago',
				]
			],
			'fields' => 'ids',
			'posts_per_page' => -1
		]);
		$old_posts_count = $old_posts_query->found_posts;

		// Get unused media count
		$unused_media = $this->get_unused_media_count();

		// Get deletion history
		$deletion_history = get_option( 'deletepress_deletion_history', [] );
		$total_deletions = array_sum( array_column( $deletion_history, 'count' ) );
		$storage_saved = get_option( 'deletepress_storage_saved', 0 );

		return [
			'posts' => [
				'total' => (int) $total_posts,
				'draft' => (int) $draft_posts,
				'trash' => (int) $trash_posts,
				'old' => (int) $old_posts_count
			],
			'pages' => [
				'total' => (int) $total_pages,
				'draft' => (int) $draft_pages,
				'trash' => (int) $trash_pages
			],
			'media' => [
				'total' => (int) $total_media,
				'unused' => (int) $unused_media
			],
			'comments' => [
				'total' => (int) $total_comments,
				'spam' => (int) $spam_comments,
				'pending' => (int) $pending_comments,
				'trash' => (int) $trash_comments
			],
			'deletions' => [
				'total' => (int) $total_deletions,
				'storage_saved' => (int) $storage_saved
			]
		];
	}

	/**
	 * Get unused media count
	 */
	private function get_unused_media_count() {
		global $wpdb;

		// Get all attachment IDs
		$all_attachments = $wpdb->get_col(
			"SELECT ID FROM {$wpdb->posts} WHERE post_type = 'attachment' AND post_status = 'inherit'"
		);

		if ( empty( $all_attachments ) ) {
			return 0;
		}

		$attachment_ids = implode( ',', array_map( 'intval', $all_attachments ) );

		// Find attachments used in post content
		$used_in_content = $wpdb->get_col(
			$wpdb->prepare(
				"SELECT DISTINCT ID FROM {$wpdb->posts}
				WHERE ID IN ($attachment_ids)
				AND ID IN (
					SELECT DISTINCT CAST(SUBSTRING_INDEX(SUBSTRING_INDEX(post_content, 'wp-image-', -1), '\"', 1) AS UNSIGNED) as attachment_id
					FROM {$wpdb->posts}
					WHERE post_content LIKE %s
					AND post_status = 'publish'
				)",
				'%wp-image-%'
			)
		);

		// Find attachments used as featured images
		$used_as_featured = $wpdb->get_col(
			"SELECT DISTINCT meta_value FROM {$wpdb->postmeta}
			WHERE meta_key = '_thumbnail_id'
			AND meta_value IN ($attachment_ids)"
		);

		// Combine all used attachments
		$used_attachments = array_unique( array_merge( $used_in_content, $used_as_featured ) );
		$used_attachments = array_filter( $used_attachments );

		// Calculate unused
		$unused_count = count( $all_attachments ) - count( $used_attachments );
		return max( 0, $unused_count );
	}

	/**
	 * Export list functionality
	 */
	public function export_list() {
		// Check nonce - try both possible nonce names
		$nonce = $_POST['_wpnonce'] ?? $_POST['nonce'] ?? '';
		if ( ! wp_verify_nonce( $nonce, 'deletepress_deletion' ) && ! wp_verify_nonce( $nonce, 'deletepress_nonce' ) ) {
			wp_die( __( 'Security check failed.', 'deletepress' ) );
		}

		// Check user capabilities
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( __( 'You do not have sufficient permissions.', 'deletepress' ) );
		}

		$export_type = sanitize_text_field( $_POST['export_type'] ?? 'posts' );
		$args = $this->sanitize_deletion_args( $_POST );

		// Set content type based on export type
		$args['post_type'] = $export_type === 'pages' ? 'page' : 'post';

		// Get items to export
		$items = get_posts([
			'post_type' => $args['post_type'],
			'post_status' => $args['post_status'] ?? 'publish',
			'posts_per_page' => -1,
			'cat' => $args['category'] ?? null,
			'tag_id' => $args['tag'] ?? null,
			'author' => $args['author'] ?? null,
			'date_query' => $this->build_date_query( $args ),
		]);

		// Generate CSV content
		$csv_content = $this->generate_csv_export( $items, $export_type );

		// Set headers for download
		$filename = $export_type . '_export_' . date( 'Y-m-d_H-i-s' ) . '.csv';

		header( 'Content-Type: text/csv' );
		header( 'Content-Disposition: attachment; filename="' . $filename . '"' );
		header( 'Cache-Control: must-revalidate, post-check=0, pre-check=0' );
		header( 'Expires: 0' );

		// Output CSV content
		echo $csv_content;
		exit;
	}

	/**
	 * Generate CSV export content
	 */
	private function generate_csv_export( $items, $type ) {
		$csv_lines = [];

		// Add header row
		if ( $type === 'pages' ) {
			$csv_lines[] = 'ID,Title,URL,Status,Date Created,Last Modified,Template,Parent';
		} else {
			$csv_lines[] = 'ID,Title,URL,Status,Date Created,Last Modified,Category,Tags,Author';
		}

		// Add data rows
		foreach ( $items as $item ) {
			$row = [];
			$row[] = $item->ID;
			$row[] = '"' . str_replace( '"', '""', $item->post_title ) . '"';
			$row[] = get_permalink( $item->ID );
			$row[] = $item->post_status;
			$row[] = $item->post_date;
			$row[] = $item->post_modified;

			if ( $type === 'pages' ) {
				$template = get_page_template_slug( $item->ID );
				$parent = $item->post_parent ? get_the_title( $item->post_parent ) : '';
				$row[] = $template ?: 'default';
				$row[] = '"' . str_replace( '"', '""', $parent ) . '"';
			} else {
				$categories = wp_get_post_categories( $item->ID, [ 'fields' => 'names' ] );
				$tags = wp_get_post_tags( $item->ID, [ 'fields' => 'names' ] );
				$author = get_the_author_meta( 'display_name', $item->post_author );

				$row[] = '"' . implode( ', ', $categories ) . '"';
				$row[] = '"' . implode( ', ', $tags ) . '"';
				$row[] = '"' . str_replace( '"', '""', $author ) . '"';
			}

			$csv_lines[] = implode( ',', $row );
		}

		return implode( "\n", $csv_lines );
	}

	/**
	 * Get activity history
	 */
	public function get_activity_history() {
		// Check nonce - try both possible nonce names
		$nonce = $_POST['_wpnonce'] ?? $_POST['nonce'] ?? '';
		if ( ! wp_verify_nonce( $nonce, 'deletepress_deletion' ) && ! wp_verify_nonce( $nonce, 'deletepress_nonce' ) ) {
			wp_send_json_error( __( 'Security check failed.', 'deletepress' ) );
		}

		// Check user capabilities
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( __( 'You do not have sufficient permissions.', 'deletepress' ) );
		}

		$history = get_option( 'deletepress_deletion_history', [] );

		// Sort by timestamp, most recent first
		usort( $history, function( $a, $b ) {
			return ( $b['timestamp'] ?? 0 ) - ( $a['timestamp'] ?? 0 );
		});

		wp_send_json_success( $history );
	}

	/**
	 * Perform bulk delete posts/pages
	 */
	private function perform_bulk_delete_posts( $args ) {
		$post_type = $args['post_type'] ?? 'post';
		$limit = (int) ( $args['limit'] ?? 100 );

		// Build query arguments
		$query_args = [
			'post_type' => $post_type,
			'posts_per_page' => $limit,
			'fields' => 'ids',
		];

		// Handle post status - only add if not "any"
		$post_status = $args['post_status'] ?? 'any';
		if ( $post_status && $post_status !== 'any' ) {
			$query_args['post_status'] = $post_status;
		} else {
			// For "any" status, include all common statuses
			$query_args['post_status'] = ['publish', 'draft', 'private', 'pending', 'trash'];
		}

		// Add filters
		if ( ! empty( $args['category'] ) ) {
			$query_args['cat'] = $args['category'];
		}

		if ( ! empty( $args['tag'] ) ) {
			$query_args['tag_id'] = $args['tag'];
		}

		if ( ! empty( $args['author'] ) ) {
			$query_args['author'] = $args['author'];
		}

		// Add date query
		if ( ! empty( $args['date_from'] ) || ! empty( $args['date_to'] ) ) {
			$query_args['date_query'] = $this->build_date_query( $args );
		}

		// Get posts to delete
		$posts = get_posts( $query_args );

		$deleted_count = 0;
		$storage_freed = 0;
		$errors = [];

		foreach ( $posts as $post_id ) {
			// Calculate storage before deletion
			$post_data = get_post( $post_id );
			$post_size = strlen( serialize( $post_data ) );

			if ( wp_delete_post( $post_id, true ) ) {
				$deleted_count++;
				$storage_freed += $post_size;
			} else {
				$errors[] = sprintf( __( 'Failed to delete %s (ID: %d)', 'deletepress' ), $post_type, $post_id );
			}
		}

		// Update storage saved
		if ( $storage_freed > 0 ) {
			$current_saved = get_option( 'deletepress_storage_saved', 0 );
			update_option( 'deletepress_storage_saved', $current_saved + $storage_freed );
		}

		// Log activity
		if ( $deleted_count > 0 ) {
			$result = [
				'deleted_count' => $deleted_count,
				'storage_freed' => $storage_freed
			];
			$this->log_deletion_activity( 'bulk-delete-' . $post_type, $result );
		}

		return [
			'success' => true,
			'deleted_count' => $deleted_count,
			'storage_freed' => $storage_freed,
			'errors' => $errors,
			'message' => sprintf(
				_n(
					'%d %s deleted successfully.',
					'%d %s deleted successfully.',
					$deleted_count,
					'deletepress'
				),
				$deleted_count,
				$post_type
			)
		];
	}

	/**
	 * Perform bulk delete media
	 */
	private function perform_bulk_delete_media( $args ) {
		$limit = (int) ( $args['limit'] ?? 50 );

		// Build query arguments
		$query_args = [
			'post_type' => 'attachment',
			'post_status' => 'inherit',
			'posts_per_page' => $limit,
			'fields' => 'ids',
		];

		// Filter for unattached media
		if ( ! empty( $args['unattached_only'] ) ) {
			$query_args['post_parent'] = 0;
		}

		// Filter by file types
		if ( ! empty( $args['file_types'] ) ) {
			$query_args['post_mime_type'] = $args['file_types'];
		}

		// Add date query
		if ( ! empty( $args['date_from'] ) || ! empty( $args['date_to'] ) ) {
			$query_args['date_query'] = $this->build_date_query( $args );
		}

		// Get media to delete
		$media = get_posts( $query_args );

		$deleted_count = 0;
		$storage_freed = 0;
		$errors = [];

		foreach ( $media as $media_id ) {
			$file_path = get_attached_file( $media_id );
			$file_size = file_exists( $file_path ) ? filesize( $file_path ) : 0;

			if ( wp_delete_attachment( $media_id, true ) ) {
				$deleted_count++;
				$storage_freed += $file_size;
			} else {
				$errors[] = sprintf( __( 'Failed to delete media (ID: %d)', 'deletepress' ), $media_id );
			}
		}

		// Update storage saved
		if ( $storage_freed > 0 ) {
			$current_saved = get_option( 'deletepress_storage_saved', 0 );
			update_option( 'deletepress_storage_saved', $current_saved + $storage_freed );
		}

		// Log activity
		if ( $deleted_count > 0 ) {
			$result = [
				'deleted_count' => $deleted_count,
				'storage_freed' => $storage_freed
			];
			$this->log_deletion_activity( 'cleanup-media', $result );
		}

		return [
			'success' => true,
			'deleted_count' => $deleted_count,
			'storage_freed' => $storage_freed,
			'errors' => $errors,
			'message' => sprintf(
				_n(
					'%d media file deleted successfully.',
					'%d media files deleted successfully.',
					$deleted_count,
					'deletepress'
				),
				$deleted_count
			)
		];
	}

	/**
	 * Perform quick delete by status
	 */
	private function perform_quick_delete_by_status( $type, $status ) {
		$deleted_count = 0;
		$storage_freed = 0;
		$errors = [];

		if ( $type === 'comments' ) {
			// Handle comment deletion
			global $wpdb;

			$comments = $wpdb->get_results(
				$wpdb->prepare(
					"SELECT comment_ID FROM {$wpdb->comments} WHERE comment_approved = %s LIMIT 200",
					$status
				)
			);

			foreach ( $comments as $comment ) {
				$comment_data = get_comment( $comment->comment_ID );
				$comment_size = strlen( serialize( $comment_data ) );

				if ( wp_delete_comment( $comment->comment_ID, true ) ) {
					$deleted_count++;
					$storage_freed += $comment_size;
				} else {
					$errors[] = sprintf( __( 'Failed to delete comment (ID: %d)', 'deletepress' ), $comment->comment_ID );
				}
			}
		} else {
			// Handle post/page deletion
			$post_type = $type === 'pages' ? 'page' : 'post';

			$posts = get_posts([
				'post_type' => $post_type,
				'post_status' => $status,
				'posts_per_page' => 100,
				'fields' => 'ids'
			]);

			foreach ( $posts as $post_id ) {
				$post_data = get_post( $post_id );
				$post_size = strlen( serialize( $post_data ) );

				if ( wp_delete_post( $post_id, true ) ) {
					$deleted_count++;
					$storage_freed += $post_size;
				} else {
					$errors[] = sprintf( __( 'Failed to delete %s (ID: %d)', 'deletepress' ), $post_type, $post_id );
				}
			}
		}

		// Update storage saved
		if ( $storage_freed > 0 ) {
			$current_saved = get_option( 'deletepress_storage_saved', 0 );
			update_option( 'deletepress_storage_saved', $current_saved + $storage_freed );
		}

		// Log activity
		if ( $deleted_count > 0 ) {
			$action_name = $type === 'comments' ? 'clean-spam-comments' : 'delete-old-posts';
			$result = [
				'deleted_count' => $deleted_count,
				'storage_freed' => $storage_freed
			];
			$this->log_deletion_activity( $action_name, $result );
		}

		return [
			'success' => true,
			'deleted_count' => $deleted_count,
			'storage_freed' => $storage_freed,
			'errors' => $errors,
			'message' => sprintf(
				_n(
					'%d item deleted successfully.',
					'%d items deleted successfully.',
					$deleted_count,
					'deletepress'
				),
				$deleted_count
			)
		];
	}

	/**
	 * Sanitize deletion arguments
	 */
	private function sanitize_deletion_args( $args ) {
		return [
			'post_type' => sanitize_text_field( $args['post_type'] ?? 'post' ),
			'post_status' => sanitize_text_field( $args['post_status'] ?? 'any' ),
			'category' => (int) ( $args['category'] ?? 0 ),
			'tag' => (int) ( $args['tag'] ?? 0 ),
			'author' => (int) ( $args['author'] ?? 0 ),
			'date_from' => sanitize_text_field( $args['date_from'] ?? '' ),
			'date_to' => sanitize_text_field( $args['date_to'] ?? '' ),
			'limit' => (int) ( $args['limit'] ?? 100 ),
			'file_types' => array_map( 'sanitize_text_field', (array) ( $args['file_types'] ?? [] ) ),
			'unattached_only' => (bool) ( $args['unattached_only'] ?? false ),
			'page_template' => sanitize_text_field( $args['page_template'] ?? '' ),
			'cleanup_type' => sanitize_text_field( $args['cleanup_type'] ?? 'unused' ),
			'min_file_size' => (int) ( $args['min_file_size'] ?? 0 ),
			'date_filter' => sanitize_text_field( $args['date_filter'] ?? 'all' ),
			'backup_before_delete' => (bool) ( $args['backup_before_delete'] ?? false ),
			'exclude_featured_images' => (bool) ( $args['exclude_featured_images'] ?? false ),
			'exclude_widget_media' => (bool) ( $args['exclude_widget_media'] ?? false ),
		];
	}

	/**
	 * Get posts count
	 */
	private function get_posts_count( $args ) {
		$query_args = [
			'post_type' => $args['post_type'] ?? 'post',
			'posts_per_page' => -1,
			'fields' => 'ids',
		];

		// Handle post status - only add if not "any"
		$post_status = $args['post_status'] ?? 'any';
		if ( $post_status && $post_status !== 'any' ) {
			$query_args['post_status'] = $post_status;
		} else {
			// For "any" status, include all common statuses
			$query_args['post_status'] = ['publish', 'draft', 'private', 'pending', 'trash'];
		}

		// Add filters
		if ( ! empty( $args['category'] ) ) {
			$query_args['cat'] = $args['category'];
		}

		if ( ! empty( $args['tag'] ) ) {
			$query_args['tag_id'] = $args['tag'];
		}

		if ( ! empty( $args['author'] ) ) {
			$query_args['author'] = $args['author'];
		}

		// Add date query
		if ( ! empty( $args['date_from'] ) || ! empty( $args['date_to'] ) ) {
			$query_args['date_query'] = $this->build_date_query( $args );
		}

		$posts = get_posts( $query_args );
		return count( $posts );
	}

	/**
	 * Scan media files
	 */
	public function scan_media() {
		if ( ! $this->verify_request() ) {
			wp_die( __( 'Security verification failed.', 'deletepress' ) );
		}

		$args = $this->sanitize_deletion_args( $_POST );
		$cleanup_type = sanitize_text_field( $_POST['cleanup_type'] ?? 'unused' );
		$file_types = array_map( 'sanitize_text_field', (array) ( $_POST['file_types'] ?? [] ) );

		// Get media files based on cleanup type
		$media_files = $this->get_media_files_by_type( $cleanup_type, $file_types, $args );

		// Calculate total size
		$total_size = 0;
		$file_types_count = [];

		foreach ( $media_files as $file ) {
			$total_size += $file['size'];
			$ext = pathinfo( $file['filename'], PATHINFO_EXTENSION );
			$file_types_count[$ext] = ( $file_types_count[$ext] ?? 0 ) + 1;
		}

		wp_send_json_success( [
			'total_count' => count( $media_files ),
			'total_size' => $total_size,
			'file_types_count' => count( $file_types_count ),
			'files' => array_slice( $media_files, 0, 10 ), // First 10 for preview
			'cleanup_type' => $cleanup_type
		] );
	}

	/**
	 * Cleanup media files
	 */
	public function cleanup_media() {
		if ( ! $this->verify_request() ) {
			wp_die( __( 'Security verification failed.', 'deletepress' ) );
		}

		$args = $this->sanitize_deletion_args( $_POST );
		$cleanup_type = sanitize_text_field( $_POST['cleanup_type'] ?? 'unused' );
		$file_types = array_map( 'sanitize_text_field', (array) ( $_POST['file_types'] ?? [] ) );

		// Get media files to delete
		$media_files = $this->get_media_files_by_type( $cleanup_type, $file_types, $args );

		$deleted_count = 0;
		$storage_freed = 0;
		$errors = [];

		foreach ( $media_files as $file ) {
			try {
				// Delete from WordPress media library
				if ( wp_delete_attachment( $file['id'], true ) ) {
					$deleted_count++;
					$storage_freed += $file['size'];
				} else {
					$errors[] = "Failed to delete: " . $file['filename'];
				}
			} catch ( Exception $e ) {
				$errors[] = "Error deleting " . $file['filename'] . ": " . $e->getMessage();
			}
		}

		wp_send_json_success( [
			'deleted_count' => $deleted_count,
			'storage_freed' => $storage_freed,
			'errors' => $errors,
			'message' => sprintf(
				_n(
					'%d media file deleted successfully.',
					'%d media files deleted successfully.',
					$deleted_count,
					'deletepress'
				),
				$deleted_count
			)
		] );
	}

	/**
	 * Download media backup
	 */
	public function download_media_backup() {
		if ( ! $this->verify_request() ) {
			wp_die( __( 'Security verification failed.', 'deletepress' ) );
		}

		// This would create a backup ZIP file and trigger download
		// For now, we'll just send a success response
		wp_send_json_success( [
			'message' => 'Backup feature will be implemented in a future version.',
			'download_url' => '#'
		] );
	}

	/**
	 * Get media files by cleanup type
	 */
	private function get_media_files_by_type( $cleanup_type, $file_types = [], $args = [] ) {
		$media_files = [];

		switch ( $cleanup_type ) {
			case 'unused':
				$media_files = $this->get_unused_media_files( $file_types, $args );
				break;
			case 'duplicate':
				$media_files = $this->get_duplicate_media_files( $file_types, $args );
				break;
			case 'large':
				$media_files = $this->get_large_media_files( $file_types, $args );
				break;
			case 'broken':
				$media_files = $this->get_broken_media_files( $file_types, $args );
				break;
			default:
				$media_files = $this->get_unused_media_files( $file_types, $args );
		}

		return $media_files;
	}

	/**
	 * Get unused media files
	 */
	private function get_unused_media_files( $file_types = [], $args = [] ) {
		global $wpdb;

		// Build file type filter
		$mime_types = [];
		if ( ! empty( $file_types ) ) {
			$mime_map = [
				'jpg' => 'image/jpeg',
				'jpeg' => 'image/jpeg',
				'png' => 'image/png',
				'gif' => 'image/gif',
				'webp' => 'image/webp',
				'mp4' => 'video/mp4',
				'avi' => 'video/avi',
				'mov' => 'video/quicktime',
				'mp3' => 'audio/mpeg',
				'wav' => 'audio/wav',
				'ogg' => 'audio/ogg',
				'pdf' => 'application/pdf',
				'doc' => 'application/msword',
				'txt' => 'text/plain'
			];

			foreach ( $file_types as $type ) {
				if ( isset( $mime_map[$type] ) ) {
					$mime_types[] = $mime_map[$type];
				}
			}
		}

		// Get all attachments
		$query_args = [
			'post_type' => 'attachment',
			'post_status' => 'inherit',
			'posts_per_page' => -1,
			'fields' => 'ids'
		];

		if ( ! empty( $mime_types ) ) {
			$query_args['post_mime_type'] = $mime_types;
		}

		$attachments = get_posts( $query_args );
		$unused_files = [];

		foreach ( $attachments as $attachment_id ) {
			// Check if attachment is used in posts, pages, or widgets
			$is_used = $wpdb->get_var( $wpdb->prepare(
				"SELECT COUNT(*) FROM {$wpdb->posts}
				WHERE post_content LIKE %s
				AND post_status = 'publish'
				AND post_type IN ('post', 'page')",
				'%wp-image-' . $attachment_id . '%'
			) );

			// Check if it's a featured image
			$is_featured = $wpdb->get_var( $wpdb->prepare(
				"SELECT COUNT(*) FROM {$wpdb->postmeta}
				WHERE meta_key = '_thumbnail_id'
				AND meta_value = %d",
				$attachment_id
			) );

			if ( ! $is_used && ! $is_featured ) {
				$file_path = get_attached_file( $attachment_id );
				$file_size = file_exists( $file_path ) ? filesize( $file_path ) : 0;

				$unused_files[] = [
					'id' => $attachment_id,
					'filename' => basename( $file_path ),
					'size' => $file_size,
					'path' => $file_path,
					'url' => wp_get_attachment_url( $attachment_id )
				];
			}
		}

		return $unused_files;
	}

	/**
	 * Get duplicate media files (simplified implementation)
	 */
	private function get_duplicate_media_files( $file_types = [], $args = [] ) {
		// This would implement duplicate detection logic
		// For now, return empty array
		return [];
	}

	/**
	 * Get large media files
	 */
	private function get_large_media_files( $file_types = [], $args = [] ) {
		$min_size = ( $args['min_file_size'] ?? 5000 ) * 1024; // Convert KB to bytes
		$large_files = [];

		$query_args = [
			'post_type' => 'attachment',
			'post_status' => 'inherit',
			'posts_per_page' => -1,
			'fields' => 'ids'
		];

		$attachments = get_posts( $query_args );

		foreach ( $attachments as $attachment_id ) {
			$file_path = get_attached_file( $attachment_id );
			if ( file_exists( $file_path ) ) {
				$file_size = filesize( $file_path );
				if ( $file_size > $min_size ) {
					$large_files[] = [
						'id' => $attachment_id,
						'filename' => basename( $file_path ),
						'size' => $file_size,
						'path' => $file_path,
						'url' => wp_get_attachment_url( $attachment_id )
					];
				}
			}
		}

		return $large_files;
	}

	/**
	 * Get broken media files
	 */
	private function get_broken_media_files( $file_types = [], $args = [] ) {
		$broken_files = [];

		// Build file type filter for MIME types
		$mime_types = [];
		if ( ! empty( $file_types ) ) {
			$mime_map = [
				'jpg' => 'image/jpeg',
				'jpeg' => 'image/jpeg',
				'png' => 'image/png',
				'gif' => 'image/gif',
				'webp' => 'image/webp',
				'mp4' => 'video/mp4',
				'avi' => 'video/avi',
				'mov' => 'video/quicktime',
				'mp3' => 'audio/mpeg',
				'wav' => 'audio/wav',
				'ogg' => 'audio/ogg',
				'pdf' => 'application/pdf',
				'doc' => 'application/msword',
				'txt' => 'text/plain'
			];

			foreach ( $file_types as $type ) {
				if ( isset( $mime_map[$type] ) ) {
					$mime_types[] = $mime_map[$type];
				}
			}
		}

		$query_args = [
			'post_type' => 'attachment',
			'post_status' => 'inherit',
			'posts_per_page' => -1,
			'fields' => 'ids'
		];

		// Add MIME type filter if specified
		if ( ! empty( $mime_types ) ) {
			$query_args['post_mime_type'] = $mime_types;
		}

		$attachments = get_posts( $query_args );

		foreach ( $attachments as $attachment_id ) {
			$file_path = get_attached_file( $attachment_id );

			// Skip if no file path is set
			if ( empty( $file_path ) ) {
				continue;
			}

			// Check if file exists and is readable
			if ( ! file_exists( $file_path ) || ! is_readable( $file_path ) ) {
				// Try to get original file size from metadata
				$metadata = wp_get_attachment_metadata( $attachment_id );
				$original_size = 0;

				// For images, try to get size from metadata
				if ( isset( $metadata['filesize'] ) ) {
					$original_size = $metadata['filesize'];
				} else {
					// Try to get size from post meta
					$size_meta = get_post_meta( $attachment_id, '_wp_attachment_file_size', true );
					if ( $size_meta ) {
						$original_size = (int) $size_meta;
					} else {
						// Estimate size based on file type (fallback)
						$mime_type = get_post_mime_type( $attachment_id );
						if ( strpos( $mime_type, 'image/' ) === 0 ) {
							$original_size = 50000; // Estimate 50KB for images
						} elseif ( strpos( $mime_type, 'video/' ) === 0 ) {
							$original_size = 5000000; // Estimate 5MB for videos
						} elseif ( strpos( $mime_type, 'audio/' ) === 0 ) {
							$original_size = 3000000; // Estimate 3MB for audio
						} else {
							$original_size = 100000; // Estimate 100KB for documents
						}
					}
				}

				$broken_files[] = [
					'id' => $attachment_id,
					'filename' => basename( $file_path ),
					'size' => $original_size,
					'path' => $file_path,
					'url' => wp_get_attachment_url( $attachment_id ),
					'title' => get_the_title( $attachment_id ),
					'mime_type' => get_post_mime_type( $attachment_id ),
					'upload_date' => get_the_date( 'Y-m-d H:i:s', $attachment_id )
				];
			}
		}

		return $broken_files;
	}

	/**
	 * Save settings
	 */
	public function save_settings() {
		if ( ! $this->verify_request() ) {
			wp_die( __( 'Security verification failed.', 'deletepress' ) );
		}

		// Get settings from request
		$settings = $_POST['settings'] ?? [];

		// Sanitize settings
		$sanitized_settings = [
			'require_confirmation' => (bool) ( $settings['require_confirmation'] ?? true ),
			'backup_before_delete' => (bool) ( $settings['backup_before_delete'] ?? false ),
			'deletion_limit' => max( 1, min( 1000, (int) ( $settings['deletion_limit'] ?? 100 ) ) )
		];

		// Save settings to WordPress options
		$saved = update_option( 'deletepress_settings', $sanitized_settings );

		if ( $saved !== false ) {
			wp_send_json_success( [
				'message' => __( 'Settings saved successfully.', 'deletepress' ),
				'settings' => $sanitized_settings
			] );
		} else {
			wp_send_json_error( [
				'message' => __( 'Failed to save settings. Please try again.', 'deletepress' )
			] );
		}
	}

	/**
	 * Get settings
	 */
	public function get_settings() {
		if ( ! $this->verify_request() ) {
			wp_die( __( 'Security verification failed.', 'deletepress' ) );
		}

		// Get settings from WordPress options
		$default_settings = [
			'require_confirmation' => true,
			'backup_before_delete' => false,
			'deletion_limit' => 100
		];

		$settings = get_option( 'deletepress_settings', $default_settings );

		// Ensure settings have all required keys with defaults
		$settings = wp_parse_args( $settings, $default_settings );

		wp_send_json_success( $settings );
	}
}