<?php
/**
 * All settings related functions for DeleteBulk
 */
namespace Worzen\DeleteBulk\App;
use Worzen\DeleteBulk\Helper;
use Codexpert\Plugin\Base;
use Codexpert\Plugin\Settings as Settings_API;

/**
 * if accessed directly, exit.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * @package DeleteBulk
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
		$this->slug		= $this->plugin['text_domain'] ?? 'deletebulk';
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
			esc_html__( 'DeleteBulk', 'deletebulk' ),                    // Menu title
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
			'deletebulk-dashboard',
			DELETEBULK_ASSET . '/css/dashboard.css',
			[],
			$this->version
		);

		wp_enqueue_script(
			'deletebulk-dashboard',
			DELETEBULK_ASSET . '/js/dashboard.js',
			[ 'jquery' ],
			$this->version,
			true
		);

		// Localize script for AJAX with proper security
		wp_localize_script( 'deletebulk-dashboard', 'DELETEBULK', [
			'ajaxurl' => admin_url( 'admin-ajax.php' ),
			'_wpnonce' => wp_create_nonce( 'deletebulk_nonce' ),
		] );
	}

	/**
	 * Render dashboard page
	 */
	public function render_dashboard() {
		// Security check
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have sufficient permissions to access this page.', 'deletebulk' ) );
		}

		// Include dashboard template
		$template_path = DELETEBULK_DIR . '/templates/dashboard.php';
		if ( file_exists( $template_path ) ) {
			include $template_path;
		} else {
			echo '<div class="notice notice-error"><p>' .
				 esc_html__( 'Dashboard template not found.', 'deletebulk' ) .
				 '</p></div>';
		}
	}
}
