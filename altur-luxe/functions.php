<?php
/**
 * AL TUR Luxe theme bootstrap.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ALTUR_VER', '1.0.1' );
define( 'ALTUR_DIR', get_template_directory() );
define( 'ALTUR_URI', get_template_directory_uri() );

require_once ALTUR_DIR . '/inc/lang.php';
require_once ALTUR_DIR . '/inc/customizer.php';
require_once ALTUR_DIR . '/inc/woocommerce.php';
require_once ALTUR_DIR . '/inc/arabic-fields.php';

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'custom-logo', array( 'height' => 120, 'width' => 120, 'flex-height' => true, 'flex-width' => true ) );
	add_theme_support( 'woocommerce' );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );
	register_nav_menus( array(
		'primary' => __( 'Primary menu', 'altur-luxe' ),
		'footer'  => __( 'Footer menu', 'altur-luxe' ),
	) );
} );

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style(
		'altur-fonts',
		'https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&family=Cormorant+Garamond:wght@500;600;700&family=Inter:wght@400;500;600&family=Reem+Kufi:wght@500;600;700&display=swap',
		array(),
		null
	);
	wp_enqueue_style( 'altur-main', ALTUR_URI . '/assets/css/main.css', array( 'altur-fonts' ), ALTUR_VER );
	wp_enqueue_script( 'altur-main', ALTUR_URI . '/assets/js/main.js', array(), ALTUR_VER, array( 'in_footer' => true, 'strategy' => 'defer' ) );
	wp_localize_script( 'altur-main', 'ALTUR', array(
		'lang'     => altur_lang(),
		'whatsapp' => altur_opt( 'altur_whatsapp' ),
		'ga4'      => altur_opt( 'altur_ga4' ),
		'gtm'      => altur_opt( 'altur_gtm' ),
		'pixel'    => altur_opt( 'altur_pixel' ),
		'i18n'     => array(
			'accept' => altur_t( 'Accept', 'موافق' ),
			'decline' => altur_t( 'Decline', 'رفض' ),
		),
	) );
} );

/* Page title fallback and site icon fallback. */
add_action( 'wp_head', function () {
	if ( ! has_site_icon() ) {
		echo '<link rel="icon" href="' . esc_url( ALTUR_URI . '/assets/img/icon.png' ) . '" type="image/png">' . "\n";
	}
	echo '<meta name="theme-color" content="#0e0706">' . "\n";
}, 1 );

add_filter( 'body_class', function ( $classes ) {
	$classes[] = 'altur-' . altur_lang();
	return $classes;
} );

/* Hide admin bar gap on the sticky header. */
add_action( 'wp_head', function () {
	if ( is_admin_bar_showing() ) {
		echo '<style>.alt-header{top:32px}@media(max-width:782px){.alt-header{top:46px}}</style>';
	}
}, 20 );

/* Cart count fragment. */
add_filter( 'woocommerce_add_to_cart_fragments', function ( $fragments ) {
	$fragments['span.alt-cart-count'] = '<span class="alt-cart-count">' . (int) WC()->cart->get_cart_contents_count() . '</span>';
	return $fragments;
} );

/* Helper: WhatsApp link. */
function altur_wa_link( $text = '' ) {
	$num = preg_replace( '/\D+/', '', altur_opt( 'altur_whatsapp' ) );
	$url = 'https://wa.me/' . $num;
	if ( $text ) {
		$url .= '?text=' . rawurlencode( $text );
	}
	return $url;
}
