<?php
/**
 * All helper functions for DeletePress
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
 * @subpackage Helper
 * @author Al Imran Akash
 */
class Helper {

	/**
	 * Debug function for development
	 */
	public static function pri( $data, $admin_only = true, $hide_adminbar = true ) {
		if( $admin_only && ! current_user_can( 'manage_options' ) ) return;

		echo '<pre>';
		if( is_object( $data ) || is_array( $data ) ) {
			print_r( $data );
		}
		else {
			var_dump( $data );
		}
		echo '</pre>';

		if( is_admin() && $hide_adminbar ) {
			echo '<style>#adminmenumain{display:none;}</style>';
		}
	}

	/**
	 * Get all categories for dropdown
	 *
	 * @return array Categories array
	 */
	public static function get_categories() {
		$categories = get_categories( [
			'hide_empty' => false,
			'orderby' => 'name',
			'order' => 'ASC'
		] );

		$options = [ '' => __( 'All Categories', 'deletepress' ) ];

		foreach ( $categories as $category ) {
			$options[ $category->term_id ] = $category->name . ' (' . $category->count . ')';
		}

		return $options;
	}

	/**
	 * Get all tags for dropdown
	 *
	 * @return array Tags array
	 */
	public static function get_tags() {
		$tags = get_tags( [
			'hide_empty' => false,
			'orderby' => 'name',
			'order' => 'ASC'
		] );

		$options = [ '' => __( 'All Tags', 'deletepress' ) ];

		foreach ( $tags as $tag ) {
			$options[ $tag->term_id ] = $tag->name . ' (' . $tag->count . ')';
		}

		return $options;
	}

	/**
	 * Get all authors for dropdown
	 *
	 * @return array Authors array
	 */
	public static function get_authors() {
		$authors = get_users( [
			'who' => 'authors',
			'orderby' => 'display_name',
			'order' => 'ASC'
		] );

		$options = [ '' => __( 'All Authors', 'deletepress' ) ];

		foreach ( $authors as $author ) {
			$post_count = count_user_posts( $author->ID );
			$options[ $author->ID ] = $author->display_name . ' (' . $post_count . ')';
		}

		return $options;
	}

	/**
	 * Get post statuses for dropdown
	 *
	 * @return array Post statuses array
	 */
	public static function get_post_statuses() {
		$statuses = get_post_stati( [], 'objects' );

		$options = [ 'any' => __( 'Any Status', 'deletepress' ) ];

		foreach ( $statuses as $status => $status_obj ) {
			if ( $status !== 'auto-draft' ) {
				$options[ $status ] = $status_obj->label;
			}
		}

		return $options;
	}

	/**
	 * Get media file types for dropdown
	 *
	 * @return array File types array
	 */
	public static function get_media_types() {
		return [
			'' => __( 'All File Types', 'deletepress' ),
			'image' => __( 'Images', 'deletepress' ),
			'video' => __( 'Videos', 'deletepress' ),
			'audio' => __( 'Audio', 'deletepress' ),
			'application' => __( 'Documents', 'deletepress' ),
			'text' => __( 'Text Files', 'deletepress' )
		];
	}

	/**
	 * Get deletion statistics
	 *
	 * @return array Statistics array
	 */
	public static function get_deletion_stats() {
		global $wpdb;

		$stats = [];

		// Draft posts count
		$stats['draft_posts'] = $wpdb->get_var(
			"SELECT COUNT(*) FROM {$wpdb->posts} WHERE post_type = 'post' AND post_status = 'draft'"
		);

		// Pending posts count
		$stats['pending_posts'] = $wpdb->get_var(
			"SELECT COUNT(*) FROM {$wpdb->posts} WHERE post_type = 'post' AND post_status = 'pending'"
		);

		// Trashed posts count
		$stats['trashed_posts'] = $wpdb->get_var(
			"SELECT COUNT(*) FROM {$wpdb->posts} WHERE post_type = 'post' AND post_status = 'trash'"
		);

		// Trashed pages count
		$stats['trashed_pages'] = $wpdb->get_var(
			"SELECT COUNT(*) FROM {$wpdb->posts} WHERE post_type = 'page' AND post_status = 'trash'"
		);

		// Spam comments count
		$stats['spam_comments'] = $wpdb->get_var(
			"SELECT COUNT(*) FROM {$wpdb->comments} WHERE comment_approved = 'spam'"
		);

		// Unattached media count
		$stats['unattached_media'] = $wpdb->get_var(
			"SELECT COUNT(*) FROM {$wpdb->posts} WHERE post_type = 'attachment' AND post_parent = 0"
		);

		// Auto-draft posts count
		$stats['auto_draft_posts'] = $wpdb->get_var(
			"SELECT COUNT(*) FROM {$wpdb->posts} WHERE post_status = 'auto-draft'"
		);

		return $stats;
	}

	/**
	 * Get recent deletion activity
	 *
	 * @param int $limit Number of activities to retrieve
	 * @return array Recent activities
	 */
	public static function get_recent_activity( $limit = 10 ) {
		$activity_log = get_option( 'deletepress_activity_log', [] );

		// Sort by timestamp descending
		usort( $activity_log, function( $a, $b ) {
			return $b['timestamp'] - $a['timestamp'];
		} );

		return array_slice( $activity_log, 0, $limit );
	}

	/**
	 * Format activity for display
	 *
	 * @param array $activity Activity data
	 * @return string Formatted activity string
	 */
	public static function format_activity( $activity ) {
		$user = get_user_by( 'id', $activity['user_id'] );
		$user_name = $user ? $user->display_name : __( 'Unknown User', 'deletepress' );

		$type_labels = [
			'post' => __( 'post', 'deletepress' ),
			'page' => __( 'page', 'deletepress' ),
			'media' => __( 'media file', 'deletepress' ),
			'comment' => __( 'comment', 'deletepress' )
		];

		$type_label = $type_labels[ $activity['type'] ] ?? $activity['type'];

		return sprintf(
			__( '%s deleted %s (ID: %d) on %s', 'deletepress' ),
			$user_name,
			$type_label,
			$activity['item_id'],
			date_i18n( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), $activity['timestamp'] )
		);
	}

	/**
	 * Get posts by criteria for preview
	 *
	 * @param array $args Query arguments
	 * @param bool $count_only Return count only
	 * @return mixed Posts array or count
	 */
	public static function get_posts( $args = [], $count_only = false, $with_title = false ) {
		$defaults = [
			'post_type' => 'post',
			'post_status' => 'any',
			'posts_per_page' => $count_only ? -1 : 10,
			'fields' => $count_only ? 'ids' : 'all'
		];

		$args = wp_parse_args( $args, $defaults );

		if ( $count_only ) {
			$posts = get_posts( $args );
			return count( $posts );
		}

		$posts = get_posts( $args );

		if ( $with_title ) {
			$options = [];
			foreach ( $posts as $post ) {
				$options[ $post->ID ] = $post->post_title;
			}
			return $options;
		}

		return $posts;
	}

	/**
	 * Sanitize deletion arguments
	 *
	 * @param array $args Raw arguments
	 * @return array Sanitized arguments
	 */
	public static function sanitize_deletion_args( $args ) {
		$sanitized = [];

		$sanitized['post_type'] = sanitize_text_field( $args['post_type'] ?? 'post' );
		$sanitized['post_status'] = sanitize_text_field( $args['post_status'] ?? 'any' );
		$sanitized['category'] = absint( $args['category'] ?? 0 );
		$sanitized['tag'] = absint( $args['tag'] ?? 0 );
		$sanitized['author'] = absint( $args['author'] ?? 0 );
		$sanitized['limit'] = absint( $args['limit'] ?? 100 );
		$sanitized['force_delete'] = (bool) ( $args['force_delete'] ?? false );

		// Sanitize dates
		if ( ! empty( $args['date_from'] ) ) {
			$sanitized['date_from'] = sanitize_text_field( $args['date_from'] );
		}

		if ( ! empty( $args['date_to'] ) ) {
			$sanitized['date_to'] = sanitize_text_field( $args['date_to'] );
		}

		// Sanitize file types for media
		if ( ! empty( $args['file_types'] ) ) {
			if ( is_array( $args['file_types'] ) ) {
				$sanitized['file_types'] = array_map( 'sanitize_text_field', $args['file_types'] );
			} else {
				$sanitized['file_types'] = [ sanitize_text_field( $args['file_types'] ) ];
			}
		}

		$sanitized['unattached_only'] = (bool) ( $args['unattached_only'] ?? false );

		return $sanitized;
	}

	/**
	 * Get plugin option value
	 *
	 * @param string $key Option key
	 * @param string $section Option section
	 * @param mixed $default Default value
	 * @return mixed Option value
	 */
	public static function get_option( $key, $section, $default = '' ) {
		$options = get_option( $key );

		if ( isset( $options[ $section ] ) ) {
			return $options[ $section ];
		}

		return $default;
	}

	/**
	 * Get template file
	 *
	 * @param string $slug Template slug
	 * @param string $base Base directory
	 * @param array $args Template arguments
	 * @return string Template content
	 */
	public static function get_template( $slug, $base = 'views', $args = null ) {
		// templates can be placed in this directory
		$overwrite_template_dir = apply_filters(
			'deletepress_template_overwrite_dir',
			get_stylesheet_directory() . '/deletepress/',
			$slug,
			$base,
			$args
		);

		// default template directory
		$plugin_template_dir = DELETEPRESS_DIR . "/{$base}/";

		// full path of a template file in plugin directory
		$plugin_template_path = $plugin_template_dir . $slug . '.php';

		// full path of a template file in overwrite directory
		$overwrite_template_path = $overwrite_template_dir . $slug . '.php';

		// if template is found in overwrite directory
		if( file_exists( $overwrite_template_path ) ) {
			ob_start();
			include $overwrite_template_path;
			return ob_get_clean();
		}
		// otherwise use default one
		elseif ( file_exists( $plugin_template_path ) ) {
			ob_start();
			include $plugin_template_path;
			return ob_get_clean();
		}
		else {
			return __( 'Template not found!', 'deletepress' );
		}
	}
}