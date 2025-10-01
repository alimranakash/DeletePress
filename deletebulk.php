<?php
/**
 * Plugin Name: DeleteBulk Pro
 * Description: WordPress bulk deletion and cleanup tool with filtering options and safety features for managing posts, pages, media, and comments.
 * Plugin URI:  https://worzen.com/
 * Author:      Al Imran Akash
 * Author URI:  https://profiles.wordpress.org/al-imran-akash/
 * Version: 	1.0.0
 * Text Domain: deletebulk
 * Domain Path: /languages
 * Requires at least: 6.0
 * Tested up to: 6.4
 * Requires PHP: 8.0
 * Network: false
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 */

namespace Worzen\DeleteBulk;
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
		 * Initialize DeleteBulk components
		 */
		$this->init_deletebulk();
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
		define( 'DELETEBULK_FILE', __FILE__ );
		define( 'DELETEBULK_DIR', dirname( DELETEBULK_FILE ) );
		define( 'DELETEBULK_URL', plugins_url( '', DELETEBULK_FILE ) );
		define( 'DELETEBULK_ASSET', plugins_url( 'assets', DELETEBULK_FILE ) );
		define( 'DELETEBULK_DEBUG', apply_filters( 'deletebulk_debug', true ) );
		define( 'DELETEBULK_VERSION', '1.0.0' );
		define( 'DELETEBULK_TEXT_DOMAIN', 'deletebulk' );

		/**
		 * The plugin data
		 *
		 * @since 1.0.0
		 * @var $plugin
		 */
		$this->plugin					= get_plugin_data( DELETEBULK_FILE );
		$this->plugin['basename']		= plugin_basename( DELETEBULK_FILE );
		$this->plugin['file']			= DELETEBULK_FILE;
		$this->plugin['server']			= apply_filters( 'deletebulk_server', 'https://codexpert.io/dashboard' );
		$this->plugin['min_php']		= '8.0';
		$this->plugin['min_wp']			= '6.0';
		$this->plugin['icon']			= DELETEBULK_ASSET . '/img/icon.png';
		$this->plugin['text_domain']	= DELETEBULK_TEXT_DOMAIN;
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
	 * Initialize DeleteBulk specific components
	 */
	private function init_deletebulk() {
		if ( deletebulk_fs()->is__premium_only() ) {
			// Initialize the deletion engine
			new \Worzen\DeleteBulk\DeletionEngine();
		}

		// Add any additional initialization here
		do_action( 'deletebulk_initialized', $this );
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