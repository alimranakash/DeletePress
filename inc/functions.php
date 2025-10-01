<?php
/**
 * if accessed directly, exit.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if( ! function_exists( 'get_plugin_data' ) ) {
	require_once( ABSPATH . 'wp-admin/includes/plugin.php' );
}

/**
 * Gets the site's base URL
 *
 * @uses get_bloginfo()
 *
 * @return string $url the site URL
 */
if( ! function_exists( 'deletebulk_site_url' ) ) :
function deletebulk_site_url() {
	$url = get_bloginfo( 'url' );

	return $url;
}
endif;

if ( ! function_exists( 'deletebulk_fs' ) ) {
    // Create a helper function for easy SDK access.
    function deletebulk_fs() {
        global $deletebulk_fs;

        if ( ! isset( $deletebulk_fs ) ) {
            // Include Freemius SDK.
            // SDK is auto-loaded through composer
            $deletebulk_fs = fs_dynamic_init( array(
                'id'                  => '20979',
                'slug'                => 'deletebulk-pro',
                'type'                => 'plugin',
                'public_key'          => 'pk_9ccc7e1d5d3d492c1928ac1abc3e5',
                'is_premium'          => true,
                'is_premium_only'     => true,
                'has_addons'          => false,
                'has_paid_plans'      => true,
                // Automatically removed in the free version. If you're not using the
                // auto-generated free version, delete this line before uploading to wp.org.
                'wp_org_gatekeeper'   => 'OA7#BoRiBNqdf52FvzEf!!074aRLPs8fspif$7K1#4u4Csys1fQlCecVcUTOs2mcpeVHi#C2j9d09fOTvbC0HloPT7fFee5WdS3G',
                'menu'                => array(
                    'slug'           => 'deletebulk',
                    'first-path'     => 'admin.php?page=deletebulk',
                    'support'        => false,
                ),
            ) );
        }

        return $deletebulk_fs;
    }

    // Init Freemius.
    deletebulk_fs();
    // Signal that SDK was initiated.
    do_action( 'deletebulk_fs_loaded' );
}