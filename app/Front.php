<?php
/**
 * All public facing functions
 */
namespace Worzen\DeleteBulk\App;
use Codexpert\Plugin\Base;
use Worzen\DeleteBulk\Helper;
/**
 * if accessed directly, exit.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * @package Plugin
 * @subpackage Front
 * @author Worzen <https://worzen.com/>
 */
class Front extends Base {

	public $plugin;

	/**
	 * Constructor function
	 */
	public function __construct( $plugin ) {
		$this->plugin	= $plugin;
		$this->slug		= $this->plugin['TextDomain'];
		$this->name		= $this->plugin['Name'];
		$this->version	= $this->plugin['Version'];
	}

	public function head() {}
	
	/**
	 * Enqueue JavaScripts and stylesheets
	 */
	public function enqueue_scripts() {
		// Always load non-minified files since we don't have minified versions
		wp_enqueue_style( $this->slug, plugins_url( "/assets/css/front.css", DELETEBULK_FILE ), '', $this->version, 'all' );

		wp_enqueue_script( $this->slug, plugins_url( "/assets/js/front.js", DELETEBULK_FILE ), [ 'jquery' ], $this->version, true );

		$localized = [
			'ajaxurl'	=> admin_url( 'admin-ajax.php' ),
			'_wpnonce'	=> wp_create_nonce( 'deletebulk_nonce' ),
		];
		wp_localize_script( $this->slug, 'DELETEBULK', apply_filters( "{$this->slug}-localized", $localized ) );
	}

	public function modal() {
		echo '
		<div id="deletebulk-modal" style="display: none">
			<img id="deletebulk-modal-loader" src="' . esc_attr( DELETEBULK_ASSET . '/img/loader.gif' ) . '" />
		</div>';
	}
}