<?php
/**
 * Plugin Name: WC Central Stock Manager
 * Plugin URI:  https://example.com/wccsm
 * Description: Lichtgewicht centraal voorraadbeheer voor WooCommerce. Beheer voorraad voor eenvoudige, variabele en samengestelde producten vanuit één overzichtspagina.
 * Version:     2.1.0
 * Author:      Custom
 * Author URI:  https://example.com
 * License:     GPL-2.0-or-later
 * Text Domain: wccsm
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * WC requires at least: 7.0
 * WC tested up to: 10.5
 */

defined( 'ABSPATH' ) || exit;

define( 'WCCSM_VERSION', '2.1.0' );
define( 'WCCSM_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'WCCSM_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'WCCSM_PLUGIN_BASENAME', plugin_basename( __FILE__ ) );

// GitHub repo used by the self-updater (owner/repo). Override via wp-config if needed.
if ( ! defined( 'WCCSM_GITHUB_REPO' ) ) {
	define( 'WCCSM_GITHUB_REPO', 'Ecomscene/wccsm' );
}

/**
 * GitHub self-updater (checks releases/latest, 12h cache, public repo no token).
 */
require_once WCCSM_PLUGIN_DIR . 'includes/class-wccsm-updater.php';

if ( is_admin() ) {
	new WCCSM_Updater( __FILE__, WCCSM_GITHUB_REPO, WCCSM_VERSION );
}

/**
 * Check if WooCommerce is active before loading.
 */
function wccsm_init() {
    if ( ! class_exists( 'WooCommerce' ) ) {
        add_action( 'admin_notices', function () {
            echo '<div class="notice notice-error"><p>';
            esc_html_e( 'WC Central Stock Manager vereist dat WooCommerce is geïnstalleerd en actief is.', 'wccsm' );
            echo '</p></div>';
        } );
        return;
    }

    require_once WCCSM_PLUGIN_DIR . 'includes/class-wccsm-core.php';
    WCCSM_Core::instance();
}
add_action( 'plugins_loaded', 'wccsm_init', 20 );

/**
 * Declare HPOS compatibility.
 */
add_action( 'before_woocommerce_init', function () {
    if ( class_exists( '\Automattic\WooCommerce\Utilities\FeaturesUtil' ) ) {
        \Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', __FILE__, true );
    }
} );
