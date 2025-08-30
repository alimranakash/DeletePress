<?php
/**
 * Core Deletion Engine for DeletePress
 * 
 * Handles all bulk deletion operations with proper WordPress hooks,
 * capability checks, and safety measures.
 */
namespace Worzen\DeletePress;

/**
 * if accessed directly, exit.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * @package DeletePress
 * @subpackage DeletionEngine
 * @author Al Imran Akash
 */
class DeletionEngine {

	/**
	 * Constructor function
	 */
	public function __construct() {
		// Initialize hooks
		add_action( 'init', [ $this, 'init' ] );
	}

	/**
	 * Initialize the deletion engine
	 */
	public function init() {
		// Verify user capabilities before any deletion operation
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
	}

	/**
	 * Bulk delete posts with filtering options
	 * 
	 * @param array $args Deletion arguments
	 * @return array Results of deletion operation
	 */
	public function bulk_delete_posts( $args = [] ) {
		// Verify nonce and capabilities
		if ( ! $this->verify_deletion_request() ) {
			return [
				'success' => false,
				'message' => __( 'Security verification failed.', 'deletepress' ),
				'deleted_count' => 0
			];
		}

		$defaults = [
			'post_type' => 'post',
			'post_status' => 'any',
			'category' => '',
			'tag' => '',
			'author' => '',
			'date_from' => '',
			'date_to' => '',
			'limit' => 100,
			'force_delete' => false
		];

		$args = wp_parse_args( $args, $defaults );
		
		// Build query arguments
		$query_args = [
			'post_type' => $args['post_type'],
			'post_status' => $args['post_status'],
			'posts_per_page' => $args['limit'],
			'fields' => 'ids',
			'no_found_rows' => true,
			'update_post_meta_cache' => false,
			'update_post_term_cache' => false
		];

		// Add category filter
		if ( ! empty( $args['category'] ) ) {
			$query_args['cat'] = $args['category'];
		}

		// Add tag filter
		if ( ! empty( $args['tag'] ) ) {
			$query_args['tag_id'] = $args['tag'];
		}

		// Add author filter
		if ( ! empty( $args['author'] ) ) {
			$query_args['author'] = $args['author'];
		}

		// Add date range filter
		if ( ! empty( $args['date_from'] ) || ! empty( $args['date_to'] ) ) {
			$date_query = [];
			
			if ( ! empty( $args['date_from'] ) ) {
				$date_query['after'] = $args['date_from'];
			}
			
			if ( ! empty( $args['date_to'] ) ) {
				$date_query['before'] = $args['date_to'];
			}
			
			$query_args['date_query'] = [ $date_query ];
		}

		// Execute query
		$posts = get_posts( $query_args );
		$deleted_count = 0;
		$errors = [];

		foreach ( $posts as $post_id ) {
			// Check if user can delete this specific post
			if ( ! current_user_can( 'delete_post', $post_id ) ) {
				$errors[] = sprintf( 
					__( 'Insufficient permissions to delete post ID: %d', 'deletepress' ), 
					$post_id 
				);
				continue;
			}

			// Perform deletion
			$result = $args['force_delete'] 
				? wp_delete_post( $post_id, true ) 
				: wp_trash_post( $post_id );

			if ( $result ) {
				$deleted_count++;
				
				// Log deletion activity
				$this->log_deletion_activity( 'post', $post_id, $args );
			} else {
				$errors[] = sprintf( 
					__( 'Failed to delete post ID: %d', 'deletepress' ), 
					$post_id 
				);
			}
		}

		return [
			'success' => true,
			'message' => sprintf( 
				_n( 
					'Successfully deleted %d post.', 
					'Successfully deleted %d posts.', 
					$deleted_count, 
					'deletepress' 
				), 
				$deleted_count 
			),
			'deleted_count' => $deleted_count,
			'errors' => $errors,
			'total_found' => count( $posts )
		];
	}

	/**
	 * Bulk delete pages with filtering options
	 * 
	 * @param array $args Deletion arguments
	 * @return array Results of deletion operation
	 */
	public function bulk_delete_pages( $args = [] ) {
		$args['post_type'] = 'page';
		return $this->bulk_delete_posts( $args );
	}

	/**
	 * Delete media files with filtering options
	 * 
	 * @param array $args Deletion arguments
	 * @return array Results of deletion operation
	 */
	public function bulk_delete_media( $args = [] ) {
		if ( ! $this->verify_deletion_request() ) {
			return [
				'success' => false,
				'message' => __( 'Security verification failed.', 'deletepress' ),
				'deleted_count' => 0
			];
		}

		$defaults = [
			'unattached_only' => false,
			'file_types' => [],
			'date_from' => '',
			'date_to' => '',
			'limit' => 100
		];

		$args = wp_parse_args( $args, $defaults );

		$query_args = [
			'post_type' => 'attachment',
			'post_status' => 'inherit',
			'posts_per_page' => $args['limit'],
			'fields' => 'ids',
			'no_found_rows' => true
		];

		// Filter for unattached media only
		if ( $args['unattached_only'] ) {
			$query_args['post_parent'] = 0;
		}

		// Filter by file types
		if ( ! empty( $args['file_types'] ) ) {
			$query_args['post_mime_type'] = $args['file_types'];
		}

		// Add date range filter
		if ( ! empty( $args['date_from'] ) || ! empty( $args['date_to'] ) ) {
			$date_query = [];
			
			if ( ! empty( $args['date_from'] ) ) {
				$date_query['after'] = $args['date_from'];
			}
			
			if ( ! empty( $args['date_to'] ) ) {
				$date_query['before'] = $args['date_to'];
			}
			
			$query_args['date_query'] = [ $date_query ];
		}

		$attachments = get_posts( $query_args );
		$deleted_count = 0;
		$errors = [];

		foreach ( $attachments as $attachment_id ) {
			if ( ! current_user_can( 'delete_post', $attachment_id ) ) {
				$errors[] = sprintf( 
					__( 'Insufficient permissions to delete media ID: %d', 'deletepress' ), 
					$attachment_id 
				);
				continue;
			}

			$result = wp_delete_attachment( $attachment_id, true );

			if ( $result ) {
				$deleted_count++;
				$this->log_deletion_activity( 'media', $attachment_id, $args );
			} else {
				$errors[] = sprintf( 
					__( 'Failed to delete media ID: %d', 'deletepress' ), 
					$attachment_id 
				);
			}
		}

		return [
			'success' => true,
			'message' => sprintf( 
				_n( 
					'Successfully deleted %d media file.', 
					'Successfully deleted %d media files.', 
					$deleted_count, 
					'deletepress' 
				), 
				$deleted_count 
			),
			'deleted_count' => $deleted_count,
			'errors' => $errors,
			'total_found' => count( $attachments )
		];
	}

	/**
	 * Quick deletion by status
	 * 
	 * @param string $type Type of content (posts, pages, comments)
	 * @param string $status Status to delete
	 * @return array Results of deletion operation
	 */
	public function quick_delete_by_status( $type, $status ) {
		if ( ! $this->verify_deletion_request() ) {
			return [
				'success' => false,
				'message' => __( 'Security verification failed.', 'deletepress' ),
				'deleted_count' => 0
			];
		}

		switch ( $type ) {
			case 'posts':
				return $this->bulk_delete_posts( [ 'post_status' => $status, 'force_delete' => true ] );
			
			case 'pages':
				return $this->bulk_delete_pages( [ 'post_status' => $status, 'force_delete' => true ] );
			
			case 'comments':
				return $this->delete_comments_by_status( $status );
			
			default:
				return [
					'success' => false,
					'message' => __( 'Invalid deletion type specified.', 'deletepress' ),
					'deleted_count' => 0
				];
		}
	}

	/**
	 * Delete comments by status
	 * 
	 * @param string $status Comment status
	 * @return array Results of deletion operation
	 */
	private function delete_comments_by_status( $status ) {
		if ( ! current_user_can( 'moderate_comments' ) ) {
			return [
				'success' => false,
				'message' => __( 'Insufficient permissions to delete comments.', 'deletepress' ),
				'deleted_count' => 0
			];
		}

		$comments = get_comments( [
			'status' => $status,
			'number' => 100,
			'fields' => 'ids'
		] );

		$deleted_count = 0;
		$errors = [];

		foreach ( $comments as $comment_id ) {
			$result = wp_delete_comment( $comment_id, true );

			if ( $result ) {
				$deleted_count++;
				$this->log_deletion_activity( 'comment', $comment_id, [ 'status' => $status ] );
			} else {
				$errors[] = sprintf( 
					__( 'Failed to delete comment ID: %d', 'deletepress' ), 
					$comment_id 
				);
			}
		}

		return [
			'success' => true,
			'message' => sprintf( 
				_n( 
					'Successfully deleted %d comment.', 
					'Successfully deleted %d comments.', 
					$deleted_count, 
					'deletepress' 
				), 
				$deleted_count 
			),
			'deleted_count' => $deleted_count,
			'errors' => $errors,
			'total_found' => count( $comments )
		];
	}

	/**
	 * Verify deletion request security
	 * 
	 * @return bool True if request is valid
	 */
	private function verify_deletion_request() {
		// Check nonce if this is an AJAX request
		if ( defined( 'DOING_AJAX' ) && DOING_AJAX ) {
			return wp_verify_nonce( $_POST['_wpnonce'] ?? '', 'deletepress_deletion' );
		}

		// Check capabilities
		return current_user_can( 'manage_options' );
	}

	/**
	 * Log deletion activity
	 * 
	 * @param string $type Type of content deleted
	 * @param int $item_id ID of deleted item
	 * @param array $args Deletion arguments
	 */
	private function log_deletion_activity( $type, $item_id, $args ) {
		$activity_log = get_option( 'deletepress_activity_log', [] );
		
		$activity_log[] = [
			'type' => $type,
			'item_id' => $item_id,
			'user_id' => get_current_user_id(),
			'timestamp' => current_time( 'timestamp' ),
			'args' => $args
		];

		// Keep only last 100 activities
		if ( count( $activity_log ) > 100 ) {
			$activity_log = array_slice( $activity_log, -100 );
		}

		update_option( 'deletepress_activity_log', $activity_log );
	}
}
