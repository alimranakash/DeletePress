<?php
/**
 * All admin facing functions for DeletePress
 */
namespace Worzen\DeletePress\App;
use Codexpert\Plugin\Base;
use Codexpert\Plugin\Metabox;
use Worzen\DeletePress\Helper;

/**
 * if accessed directly, exit.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * @package DeletePress
 * @subpackage Admin
 * @author Al Imran Akash
 */
class Admin extends Base {

	public $plugin;

	/**
	 * Constructor function
	 */
	public function __construct( $plugin ) {
		$this->plugin	= $plugin;
		$this->slug		= $this->plugin['text_domain'] ?? 'deletepress';
		$this->name		= $this->plugin['Name'];
		$this->server	= $this->plugin['server'];
		$this->version	= $this->plugin['Version'];

		// Add dashboard widget
		add_action( 'wp_dashboard_setup', [ $this, 'add_dashboard_widget' ] );
	}

	/**
	 * Internationalization
	 */
	public function i18n() {
		load_plugin_textdomain( 'deletepress', false, DELETEPRESS_DIR . '/languages/' );
	}

	/**
	 * Installer. Runs once when the plugin in activated.
	 *
	 * @since 1.0.0
	 */
	public function install() {
		if( ! get_option( 'deletepress_version' ) ){
			update_option( 'deletepress_version', $this->version );
		}

		if( ! get_option( 'deletepress_install_time' ) ){
			update_option( 'deletepress_install_time', time() );
		}

		// Initialize default settings
		$default_settings = [
			'deletepress_basic' => [
				'confirmation_required' => true,
				'backup_before_delete' => false,
				'delete_limit' => 100
			]
		];

		foreach ( $default_settings as $option_name => $settings ) {
			if ( ! get_option( $option_name ) ) {
				update_option( $option_name, $settings );
			}
		}
	}

	/**
	 * Enqueue JavaScripts and stylesheets
	 */
	public function enqueue_scripts() {
		$min = defined( 'DELETEPRESS_DEBUG' ) && DELETEPRESS_DEBUG ? '' : '.min';

		wp_enqueue_style( $this->slug, plugins_url( "/assets/css/admin{$min}.css", DELETEPRESS_FILE ), '', $this->version, 'all' );

		wp_enqueue_script( $this->slug, plugins_url( "/assets/js/admin{$min}.js", DELETEPRESS_FILE ), [ 'jquery' ], $this->version, true );

		// Localize script for AJAX
		$localized = [
			'ajaxurl' => admin_url( 'admin-ajax.php' ),
			'_wpnonce' => wp_create_nonce( 'deletepress_deletion' ),
			'confirm_delete' => __( 'Are you sure you want to delete these items? This action cannot be undone.', 'deletepress' ),
			'deleting' => __( 'Deleting...', 'deletepress' ),
			'deleted' => __( 'Deleted', 'deletepress' ),
			'error' => __( 'Error occurred during deletion.', 'deletepress' )
		];
		wp_localize_script( $this->slug, 'DELETEPRESS', apply_filters( 'deletepress_localized', $localized ) );
	}

	public function footer_text( $text ) {
		if( get_current_screen()->parent_base != $this->slug ) return $text;

		return sprintf( __( 'Built with %1$s by the folks at <a href="%2$s" target="_blank">Worzen</a>.' ), '&hearts;', 'https://worzen.com/' );
	}

	/**
	 * Add dashboard widget
	 */
	public function add_dashboard_widget() {
		if ( current_user_can( 'manage_options' ) ) {
			wp_add_dashboard_widget(
				'deletepress_dashboard_widget',
				__( 'DeletePress - Quick Cleanup', 'deletepress' ),
				[ $this, 'dashboard_widget_content' ]
			);
		}
	}

	/**
	 * Dashboard widget content
	 */
	public function dashboard_widget_content() {
		$stats = Helper::get_deletion_stats();
		$recent_activity = Helper::get_recent_activity( 5 );
		?>
		<div class="deletepress-dashboard-widget">
			<div class="deletepress-stats">
				<h4><?php _e( 'Cleanup Statistics', 'deletepress' ); ?></h4>
				<div class="deletepress-stats-grid">
					<div class="stat-item">
						<span class="count"><?php echo esc_html( $stats['draft_posts'] ); ?></span>
						<span class="label"><?php _e( 'Draft Posts', 'deletepress' ); ?></span>
						<?php if ( $stats['draft_posts'] > 0 ): ?>
							<button class="button button-small deletepress-quick-delete"
									data-type="posts"
									data-status="draft">
								<?php _e( 'Delete All', 'deletepress' ); ?>
							</button>
						<?php endif; ?>
					</div>
					<div class="stat-item">
						<span class="count"><?php echo esc_html( $stats['pending_posts'] ); ?></span>
						<span class="label"><?php _e( 'Pending Posts', 'deletepress' ); ?></span>
						<?php if ( $stats['pending_posts'] > 0 ): ?>
							<button class="button button-small deletepress-quick-delete"
									data-type="posts"
									data-status="pending">
								<?php _e( 'Delete All', 'deletepress' ); ?>
							</button>
						<?php endif; ?>
					</div>
					<div class="stat-item">
						<span class="count"><?php echo esc_html( $stats['trashed_posts'] ); ?></span>
						<span class="label"><?php _e( 'Trashed Posts', 'deletepress' ); ?></span>
						<?php if ( $stats['trashed_posts'] > 0 ): ?>
							<button class="button button-small deletepress-quick-delete"
									data-type="posts"
									data-status="trash">
								<?php _e( 'Delete All', 'deletepress' ); ?>
							</button>
						<?php endif; ?>
					</div>
					<div class="stat-item">
						<span class="count"><?php echo esc_html( $stats['spam_comments'] ); ?></span>
						<span class="label"><?php _e( 'Spam Comments', 'deletepress' ); ?></span>
						<?php if ( $stats['spam_comments'] > 0 ): ?>
							<button class="button button-small deletepress-quick-delete"
									data-type="comments"
									data-status="spam">
								<?php _e( 'Delete All', 'deletepress' ); ?>
							</button>
						<?php endif; ?>
					</div>
					<div class="stat-item">
						<span class="count"><?php echo esc_html( $stats['unattached_media'] ); ?></span>
						<span class="label"><?php _e( 'Unattached Media', 'deletepress' ); ?></span>
						<?php if ( $stats['unattached_media'] > 0 ): ?>
							<button class="button button-small deletepress-quick-delete"
									data-type="media"
									data-status="unattached">
								<?php _e( 'Delete All', 'deletepress' ); ?>
							</button>
						<?php endif; ?>
					</div>
				</div>
			</div>

			<?php if ( ! empty( $recent_activity ) ): ?>
			<div class="deletepress-recent-activity">
				<h4><?php _e( 'Recent Activity', 'deletepress' ); ?></h4>
				<ul class="deletepress-activity-list">
					<?php foreach ( $recent_activity as $activity ): ?>
						<li><?php echo esc_html( Helper::format_activity( $activity ) ); ?></li>
					<?php endforeach; ?>
				</ul>
			</div>
			<?php endif; ?>

			<div class="deletepress-actions">
				<a href="<?php echo admin_url( 'tools.php?page=deletepress' ); ?>" class="button button-primary">
					<?php _e( 'Open DeletePress', 'deletepress' ); ?>
				</a>
			</div>
		</div>

		<style>
		.deletepress-dashboard-widget .deletepress-stats-grid {
			display: grid;
			grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
			gap: 10px;
			margin-bottom: 15px;
		}
		.deletepress-dashboard-widget .stat-item {
			text-align: center;
			padding: 10px;
			background: #f9f9f9;
			border-radius: 4px;
		}
		.deletepress-dashboard-widget .stat-item .count {
			display: block;
			font-size: 24px;
			font-weight: bold;
			color: #d63638;
		}
		.deletepress-dashboard-widget .stat-item .label {
			display: block;
			font-size: 12px;
			color: #666;
			margin-bottom: 5px;
		}
		.deletepress-dashboard-widget .deletepress-activity-list {
			margin: 0;
			padding: 0;
			list-style: none;
		}
		.deletepress-dashboard-widget .deletepress-activity-list li {
			padding: 5px 0;
			border-bottom: 1px solid #eee;
			font-size: 12px;
		}
		.deletepress-dashboard-widget .deletepress-actions {
			text-align: center;
			margin-top: 15px;
		}
		</style>
		<?php
	}

	public function modal() {
		echo '
		<div id="deletepress-modal" style="display: none">
			<img id="deletepress-modal-loader" src="' . esc_attr( DELETEPRESS_ASSET . '/img/loader.gif' ) . '" />
		</div>';
	}
}