<?php
/**
 * All admin facing functions for DeleteBulk
 */
namespace Worzen\DeleteBulk\App;
use Codexpert\Plugin\Base;
use Codexpert\Plugin\Metabox;
use Worzen\DeleteBulk\Helper;

/**
 * if accessed directly, exit.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * @package DeleteBulk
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
		$this->slug		= $this->plugin['text_domain'] ?? 'deletebulk';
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
		load_plugin_textdomain( 'deletebulk', false, DELETEBULK_DIR . '/languages/' );
	}

	/**
	 * Installer. Runs once when the plugin in activated.
	 *
	 * @since 1.0.0
	 */
	public function install() {
		if( ! get_option( 'deletebulk_version' ) ){
			update_option( 'deletebulk_version', sanitize_text_field( $this->version ) );
		}

		if( ! get_option( 'deletebulk_install_time' ) ){
			update_option( 'deletebulk_install_time', absint( time() ) );
		}

		// Initialize default settings
		$default_settings = [
			'deletebulk_basic' => [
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
		// Always load non-minified files since we don't have minified versions
		wp_enqueue_style( $this->slug, plugins_url( "/assets/css/admin.css", DELETEBULK_FILE ), '', $this->version . '-' . time(), 'all' );

		wp_enqueue_script( $this->slug, plugins_url( "/assets/js/admin.js", DELETEBULK_FILE ), [ 'jquery' ], $this->version . '-' . time(), true );

		// Localize script for AJAX
		$localized = [
			'ajaxurl' => admin_url( 'admin-ajax.php' ),
			'_wpnonce' => wp_create_nonce( 'deletebulk_deletion' ),
			'confirm_delete' => esc_html__( 'Are you sure you want to delete these items? This action cannot be undone.', 'deletebulk' ),
			'deleting' => esc_html__( 'Deleting...', 'deletebulk' ),
			'deleted' => esc_html__( 'Deleted', 'deletebulk' ),
			'error' => esc_html__( 'Error occurred during deletion.', 'deletebulk' )
		];
		wp_localize_script( $this->slug, 'DELETEBULK', apply_filters( 'deletebulk_localized', $localized ) );
	}

	public function footer_text( $text ) {
		if( get_current_screen()->parent_base != $this->slug ) return $text;

		return sprintf( esc_html__( 'Built with %1$s by the folks at %2$s.', 'deletebulk' ), '&hearts;', '<a href="' . esc_url( 'https://worzen.com/' ) . '" target="_blank">Worzen</a>' );
	}

	/**
	 * Add dashboard widget
	 */
	public function add_dashboard_widget() {
		if ( current_user_can( 'manage_options' ) ) {
			wp_add_dashboard_widget(
				'deletebulk_dashboard_widget',
				esc_html__( 'DeleteBulk - Quick Cleanup', 'deletebulk' ),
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
		<div class="deletebulk-dashboard-widget">
			<div class="deletebulk-stats">
				<h4><?php esc_html_e( 'Cleanup Statistics', 'deletebulk' ); ?></h4>
				<div class="deletebulk-stats-grid">
					<div class="stat-item">
						<span class="count"><?php echo esc_html( $stats['draft_posts'] ); ?></span>
						<span class="label"><?php esc_html_e( 'Draft Posts', 'deletebulk' ); ?></span>
						<?php if ( $stats['draft_posts'] > 0 ): ?>
							<button class="button button-small deletebulk-quick-delete"
									data-type="posts"
									data-status="draft">
								<?php esc_html_e( 'Delete All', 'deletebulk' ); ?>
							</button>
						<?php endif; ?>
					</div>
					<div class="stat-item">
						<span class="count"><?php echo esc_html( $stats['pending_posts'] ); ?></span>
						<span class="label"><?php esc_html_e( 'Pending Posts', 'deletebulk' ); ?></span>
						<?php if ( $stats['pending_posts'] > 0 ): ?>
							<button class="button button-small deletebulk-quick-delete"
									data-type="posts"
									data-status="pending">
								<?php esc_html_e( 'Delete All', 'deletebulk' ); ?>
							</button>
						<?php endif; ?>
					</div>
					<div class="stat-item">
						<span class="count"><?php echo esc_html( $stats['trashed_posts'] ); ?></span>
						<span class="label"><?php esc_html_e( 'Trashed Posts', 'deletebulk' ); ?></span>
						<?php if ( $stats['trashed_posts'] > 0 ): ?>
							<button class="button button-small deletebulk-quick-delete"
									data-type="posts"
									data-status="trash">
								<?php esc_html_e( 'Delete All', 'deletebulk' ); ?>
							</button>
						<?php endif; ?>
					</div>
					<div class="stat-item">
						<span class="count"><?php echo esc_html( $stats['spam_comments'] ); ?></span>
						<span class="label"><?php esc_html_e( 'Spam Comments', 'deletebulk' ); ?></span>
						<?php if ( $stats['spam_comments'] > 0 ): ?>
							<button class="button button-small deletebulk-quick-delete"
									data-type="comments"
									data-status="spam">
								<?php esc_html_e( 'Delete All', 'deletebulk' ); ?>
							</button>
						<?php endif; ?>
					</div>
					<div class="stat-item">
						<span class="count"><?php echo esc_html( $stats['unattached_media'] ); ?></span>
						<span class="label"><?php esc_html_e( 'Unattached Media', 'deletebulk' ); ?></span>
						<?php if ( $stats['unattached_media'] > 0 ): ?>
							<button class="button button-small deletebulk-quick-delete"
									data-type="media"
									data-status="unattached">
								<?php esc_html_e( 'Delete All', 'deletebulk' ); ?>
							</button>
						<?php endif; ?>
					</div>
				</div>
			</div>

			<?php if ( ! empty( $recent_activity ) ): ?>
			<div class="deletebulk-recent-activity">
				<h4><?php esc_html_e( 'Recent Activity', 'deletebulk' ); ?></h4>
				<ul class="deletebulk-activity-list">
					<?php foreach ( $recent_activity as $activity ): ?>
						<li><?php echo esc_html( Helper::format_activity( $activity ) ); ?></li>
					<?php endforeach; ?>
				</ul>
			</div>
			<?php endif; ?>

			<div class="deletebulk-actions">
				<a href="<?php echo esc_url( admin_url( 'tools.php?page=deletebulk' ) ); ?>" class="button button-primary">
					<?php esc_html_e( 'Open DeleteBulk', 'deletebulk' ); ?>
				</a>
			</div>
		</div>
		<?php
	}

	public function modal() {
		echo '
		<div id="deletebulk-modal" style="display: none">
			<img id="deletebulk-modal-loader" src="' . esc_attr( DELETEBULK_ASSET . '/img/loader.gif' ) . '" />
		</div>';
	}
}