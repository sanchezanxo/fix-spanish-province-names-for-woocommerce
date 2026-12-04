<?php
/**
 * Plugin Name: Fix Spanish Province Names for WooCommerce
 * Plugin URI: https://github.com/sanchezanxo/fix-spanish-province-names-for-woocommerce
 * Description: Restores official Galician and Catalan province names in WooCommerce.
 * Version: 1.0.1
 * Author: Anxo Sánchez García
 * Author URI: https://www.anxosanchez.com/
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: fix-spanish-province-names-for-woocommerce
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * Requires Plugins: woocommerce
 * WC requires at least: 8.0
 * WC tested up to: 11.3
 *
 * @package Fix_Spanish_Province_Names_For_WooCommerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Declare compatibility with HPOS and the Cart & Checkout blocks.
 */
function fspn_declare_hpos_compatibility() {
	if ( class_exists( \Automattic\WooCommerce\Utilities\FeaturesUtil::class ) ) {
		\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', __FILE__, true );
		\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'cart_checkout_blocks', __FILE__, true );
	}
}
add_action( 'before_woocommerce_init', 'fspn_declare_hpos_compatibility' );

/**
 * Corrects Spanish province names in WooCommerce states.
 *
 * @param array $states Array of states by country code.
 * @return array Modified states array.
 */
function fspn_correct_spanish_provinces( $states ) {
	if ( ! isset( $states['ES'] ) ) {
		return $states;
	}

	// Province names are official toponyms and must not be translated.
	$corrections = array(
		'C'  => 'A Coruña',
		'OR' => 'Ourense',
		'L'  => 'Lleida',
		'GI' => 'Girona',
	);

	foreach ( $corrections as $code => $name ) {
		if ( isset( $states['ES'][ $code ] ) ) {
			$states['ES'][ $code ] = $name;
		}
	}

	return $states;
}
add_filter( 'woocommerce_states', 'fspn_correct_spanish_provinces' );
