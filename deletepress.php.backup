<?php
/**
 * Plugin Name: DeletePress – Smart Bulk Delete & Cleanup
 * Description: Advanced WordPress bulk deletion and cleanup tool with smart filtering, safety features, and comprehensive content management capabilities.
 * Plugin URI:  https://wpplugines.com/
 * Author:      Al Imran Akash
 * Author URI:  https://alimranakash.com/
 * Version: 1.0.0
 * Text Domain: deletepress
 * Domain Path: /languages
 * Requires at least: 6.0
 * Tested up to: 6.4
 * Requires PHP: 8.0
 * Network: false
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 */

namespace Worzen\DeletePress;
use Codexpert\Plugin\Notice;

/**
 * if accessed directly, exit.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Main class for the plugin
 * @package Plugin
 * @author Worzen <https://worzen.com/>
 */
final class Plugin {
	
	/**
	 * Plugin instance
	 * 
	 * @access private
	 * 
	 * @var Plugin
	 */
	private static $_instance;

	/**
	 * The constructor method
	 * 
	 * @access private
	 * 
	 * @since 0.9
	 */
	private function __construct() {
		/**
		 * Includes required files
		 */
		$this->include();

		/**
		 * Defines contants
		 */
		$this->define();

		/**
		 * Runs actual hooks
		 */
		$this->hook();

		/**
		 * Initialize DeletePress components
		 */
		$this->init_deletepress();
	}

	/**
	 * Includes files
	 * 
	 * @access private
	 * 
	 * @uses composer
	 * @uses psr-4
	 */
	private function include() {
		require_once( dirname( __FILE__ ) . '/vendor/autoload.php' );
	}

	/**
	 * Define variables and constants
	 *
	 * @access private
	 *
	 * @uses get_plugin_data
	 * @uses plugin_basename
	 */
	private function define() {

		/**
		 * Define some constants
		 *
		 * @since 1.0.0
		 */
		define( 'DELETEPRESS_FILE', __FILE__ );
		define( 'DELETEPRESS_DIR', dirname( DELETEPRESS_FILE ) );
		define( 'DELETEPRESS_URL', plugins_url( '', DELETEPRESS_FILE ) );
		define( 'DELETEPRESS_ASSET', plugins_url( 'assets', DELETEPRESS_FILE ) );
		define( 'DELETEPRESS_DEBUG', apply_filters( 'deletepress_debug', true ) );
		define( 'DELETEPRESS_VERSION', '1.0.0' );
		define( 'DELETEPRESS_TEXT_DOMAIN', 'deletepress' );

		/**
		 * The plugin data
		 *
		 * @since 1.0.0
		 * @var $plugin
		 */
		$this->plugin					= get_plugin_data( DELETEPRESS_FILE );
		$this->plugin['basename']		= plugin_basename( DELETEPRESS_FILE );
		$this->plugin['file']			= DELETEPRESS_FILE;
		$this->plugin['server']			= apply_filters( 'deletepress_server', 'https://codexpert.io/dashboard' );
		$this->plugin['min_php']		= '8.0';
		$this->plugin['min_wp']			= '6.0';
		$this->plugin['icon']			= DELETEPRESS_ASSET . '/img/icon.png';
		$this->plugin['text_domain']	= DELETEPRESS_TEXT_DOMAIN;
		$this->plugin['depends']		= []; // Remove WooCommerce dependency

	}

	/**
	 * Hooks
	 * 
	 * @access private
	 * 
	 * Executes main plugin features
	 *
	 * To add an action, use $instance->action()
	 * To apply a filter, use $instance->filter()
	 * To register a shortcode, use $instance->register()
	 * To add a hook for logged in users, use $instance->priv()
	 * To add a hook for non-logged in users, use $instance->nopriv()
	 * 
	 * @return void
	 */
	private function hook() {

		if( is_admin() ) :

			/**
			 * Admin facing hooks
			 */
			$admin = new App\Admin( $this->plugin );
			$admin->activate( 'install' );
			$admin->action( 'admin_footer', 'modal' );
			$admin->action( 'plugins_loaded', 'i18n' );
			$admin->action( 'admin_enqueue_scripts', 'enqueue_scripts' );
			$admin->action( 'admin_footer_text', 'footer_text' );

			/**
			 * Settings related hooks
			 */
			$settings = new App\Settings( $this->plugin );
			$settings->action( 'plugins_loaded', 'init_menu' );

			/**
			 * Renders different notices
			 * 
			 * @package Codexpert\Plugin
			 * 
			 * @author Worzen <https://worzen.com/>
			 */
			$notice = new Notice( $this->plugin );

		else : // ! is_admin() ?

			/**
			 * Front facing hooks
			 */
			$front = new App\Front( $this->plugin );
			$front->action( 'wp_head', 'head' );
			$front->action( 'wp_footer', 'modal' );
			$front->action( 'wp_enqueue_scripts', 'enqueue_scripts' );

			/**
			 * Shortcode related hooks
			 */
			$shortcode = new App\Shortcode( $this->plugin );
			$shortcode->register( 'my_shortcode', 'my_shortcode' );

		endif;

		/**
		 * Cron facing hooks
		 */
		$cron = new App\Cron( $this->plugin );
		$cron->activate( 'install' );
		$cron->deactivate( 'uninstall' );

		/**
		 * Common hooks
		 *
		 * Executes on both the admin area and front area
		 */
		$common = new App\Common( $this->plugin );

		/**
		 * AJAX related hooks
		 */
		$ajax = new App\AJAX( $this->plugin );
	}

	/**
	 * Cloning is forbidden.
	 * 
	 * @access public
	 */
	public function __clone() { }

	/**
	 * Unserializing instances of this class is forbidden.
	 * 
	 * @access public
	 */
	public function __wakeup() { }

	/**
	 * Initialize DeletePress specific components
	 */
	private function init_deletepress() {
		// Initialize the deletion engine
		new DeletionEngine();

		// Add any additional initialization here
		do_action( 'deletepress_initialized', $this );
	}

	/**
	 * Instantiate the plugin
	 *
	 * @access public
	 *
	 * @return $_instance
	 */
	public static function instance() {
		if ( is_null( self::$_instance ) ) {
			self::$_instance = new self();
		}
		return self::$_instance;
	}
}

Plugin::instance();