<?php
/**
 * All settings related functions for DeletePress
 */
namespace Worzen\DeletePress\App;
use Worzen\DeletePress\Helper;
use Codexpert\Plugin\Base;
use Codexpert\Plugin\Settings as Settings_API;

/**
 * @package DeletePress
 * @subpackage Settings
 * @author Al Imran Akash
 */
class Settings extends Base {

	public $plugin;

	/**
	 * Constructor function
	 */
	public function __construct( $plugin ) {
		$this->plugin	= $plugin;
		$this->slug		= $this->plugin['text_domain'] ?? 'deletepress';
		$this->name		= $this->plugin['Name'];
		$this->version	= $this->plugin['Version'];
	}
	
	public function init_menu() {
		add_action( 'admin_menu', [ $this, 'add_admin_menu' ] );
		add_action( 'admin_enqueue_scripts', [ $this, 'enqueue_dashboard_assets' ] );
	}

	/**
	 * Add admin menu
	 */
	public function add_admin_menu() {
		add_menu_page(
			$this->name,                    // Page title
			__( 'DeletePress', 'deletepress' ),                    // Menu title
			'manage_options',               // Capability
			$this->slug,                    // Menu slug
			[ $this, 'render_dashboard' ],  // Callback function
			'dashicons-trash',              // Icon
			25                              // Position
		);
	}

	/**
	 * Enqueue dashboard assets
	 */
	public function enqueue_dashboard_assets( $hook ) {
		// Only load on our dashboard page
		if ( 'toplevel_page_' . $this->slug !== $hook ) {
			return;
		}

		// Enqueue custom dashboard styles
		wp_enqueue_style(
			'deletepress-dashboard',
			DELETEPRESS_ASSET . '/css/dashboard.css',
			[],
			$this->version
		);

		wp_enqueue_script(
			'deletepress-dashboard',
			DELETEPRESS_ASSET . '/js/dashboard.js',
			[ 'jquery' ],
			$this->version,
			true
		);

		// Localize script for AJAX
		wp_localize_script( 'deletepress-dashboard', 'deletepress_ajax', [
			'ajax_url' => admin_url( 'admin-ajax.php' ),
			'nonce'    => wp_create_nonce( 'deletepress_nonce' ),
		] );
	}

	/**
	 * Render dashboard page
	 */
	public function render_dashboard() {
		// Security check
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( __( 'You do not have sufficient permissions to access this page.', 'deletepress' ) );
		}

		// Include dashboard template
		$template_path = DELETEPRESS_DIR . '/templates/dashboard.php';
		if ( file_exists( $template_path ) ) {
			include $template_path;
		} else {
			echo '<div class="notice notice-error"><p>' .
				 esc_html__( 'Dashboard template not found.', 'deletepress' ) .
				 '</p></div>';
		}
	}
}
