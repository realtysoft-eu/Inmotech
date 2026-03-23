<?php
/**
 * Plugin Name: Inmotech (OLD)
 * Plugin URI: https://innotech.com.es
 * Description: Last update: Property found counter works with location and type
 * Version: 3.13
 * Author: inmotech
 * Author URI: https://innotech.com.es
 */

defined( 'ABSPATH' ) or die();
 
add_action( 'plugins_loaded', 'inmolink_load_textdomain' );
function inmolink_load_textdomain() {
	load_plugin_textdomain( 'inmolink', false, plugin_basename( dirname( __FILE__ ) ) . '/languages' );
}

// Make sure we don't expose any info if called directly
if ( !function_exists( 'add_action' ) ) {
    echo 'Hi there!  I\'m just a plugin, not much I can do when called directly.';
    exit;
}

define( 'INMO_VERSION', '4.1.3' );
define( 'INMO__MINIMUM_WP_VERSION', '1.0' );
define( 'INMO__PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'INMO_DELETE_LIMIT', 100000 );

require_once(INMO__PLUGIN_DIR . 'inmo-mgt.php');

require_once(INMO__PLUGIN_DIR . 'fetchlocation.php');
require_once(INMO__PLUGIN_DIR . 'fetchtype.php');
require_once(INMO__PLUGIN_DIR . 'fetchfeatures.php');
require_once(INMO__PLUGIN_DIR . 'fetchlabels.php');

require_once(INMO__PLUGIN_DIR . 'inmo-custom-map-search.php');
require_once(INMO__PLUGIN_DIR . 'view-pdf-function.php');