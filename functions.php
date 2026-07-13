<?php
/**
 * Rynar Hardware theme setup.
 */

defined( 'ABSPATH' ) || exit;

define( 'RYNAR_VERSION', '1.0.0' );

/* ------------------------------------------------------------------
 * Theme supports
 * ---------------------------------------------------------------- */
add_action( 'after_setup_theme', function () {
	add_theme_support( 'woocommerce' );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );
	add_theme_support( 'editor-styles' );
	add_editor_style( [ 'assets/css/icons.css', 'assets/css/theme.css' ] );
} );

/* ------------------------------------------------------------------
 * Styles
 * ---------------------------------------------------------------- */
add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style(
		'rynar-icons',
		get_theme_file_uri( 'assets/css/icons.css' ),
		[],
		RYNAR_VERSION
	);
	wp_enqueue_style(
		'rynar-theme',
		get_theme_file_uri( 'assets/css/theme.css' ),
		[ 'rynar-icons' ],
		RYNAR_VERSION
	);
} );

/* ------------------------------------------------------------------
 * Pattern category
 * ---------------------------------------------------------------- */
add_action( 'init', function () {
	register_block_pattern_category( 'rynar', [
		'label' => __( 'Rynar Hardware', 'rynar-hardware' ),
	] );
} );

/* ------------------------------------------------------------------
 * WooCommerce loop tweaks (classic templates)
 * ---------------------------------------------------------------- */
add_filter( 'loop_shop_columns', fn () => 3 );
add_filter( 'loop_shop_per_page', fn () => 12 );

/* Templates render their own banner title; avoid a duplicate h1 from Woo */
add_filter( 'woocommerce_show_page_title', '__return_false' );

/* Wrap classic Woo pages in the theme's content width */
add_action( 'woocommerce_before_main_content', function () {
	echo '<div class="rynar-woo-wrap">';
}, 5 );
add_action( 'woocommerce_after_main_content', function () {
	echo '</div>';
}, 50 );

/* The WhatsApp quotes plugin removes loop prices unconditionally; restore
   them when "Hide All Prices" is switched off in its settings. */
add_action( 'init', function () {
	if ( ! class_exists( 'HWQ_Settings' ) ) {
		return;
	}
	if ( HWQ_Settings::get( 'hide_prices', '1' ) !== '1' ) {
		add_action( 'woocommerce_after_shop_loop_item_title', 'woocommerce_template_loop_price', 10 );
	}
}, 20 );

/* Server-rendered filter widgets for the shop sidebar (the JS-hydrated
   filter blocks fail to initialise on some archive pages) */
function rynar_filter_widget_box( string $widget, string $title ): string {
	if ( ! class_exists( $widget ) ) {
		return '';
	}
	ob_start();
	the_widget( $widget, [ 'title' => '' ] );
	$html = trim( ob_get_clean() );
	// Widgets self-hide when not applicable (single price, no active filters)
	if ( '' === $html ) {
		return '';
	}
	return '<div class="rynar-filter-box"><h3 class="rynar-filter-title">' . esc_html( $title ) . '</h3>' . $html . '</div>';
}

add_shortcode( 'rynar_price_filter', fn () => rynar_filter_widget_box( 'WC_Widget_Price_Filter', __( 'Price Filter', 'rynar-hardware' ) ) );
add_shortcode( 'rynar_active_filters', fn () => rynar_filter_widget_box( 'WC_Widget_Layered_Nav_Filters', __( 'Active Filters', 'rynar-hardware' ) ) );

/* "Add to Quote" wording on catalogue + product buttons */
add_filter( 'woocommerce_product_add_to_cart_text', 'rynar_quote_button_text' );
add_filter( 'woocommerce_product_single_add_to_cart_text', 'rynar_quote_button_text' );
function rynar_quote_button_text( $text ) {
	// Only relabel when the WhatsApp quotes plugin is driving checkout.
	if ( class_exists( 'HWQ_Cart' ) ) {
		return __( 'Add to Quote', 'rynar-hardware' );
	}
	return $text;
}
