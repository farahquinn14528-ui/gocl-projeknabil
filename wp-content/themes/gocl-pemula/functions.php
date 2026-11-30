<?php
/**
 * Fungsi tema GOCL Pemula.
 *
 * @package gocl-pemula
 */

function gocl_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	register_nav_menus(
		array(
			'utama'    => 'Menu Utama',
			'utama-en' => 'Menu Utama (EN)',
			'utama-id' => 'Menu Utama (ID)',
		)
	);
}
add_action( 'after_setup_theme', 'gocl_setup' );

function gocl_assets() {
	$file = get_stylesheet_directory() . '/style.css';
	wp_enqueue_style( 'gocl-style', get_stylesheet_uri(), array(), filemtime( $file ) );
}
add_action( 'wp_enqueue_scripts', 'gocl_assets' );

function gocl_gallery_size( $atts ) {
	$atts['size'] = 'large';
	return $atts;
}
add_filter( 'shortcode_atts_gallery', 'gocl_gallery_size' );

// Elementor menyimpan HTML galeri lama; paksa src ukuran penuh saat render.
function gocl_gallery_cached_src( $html ) {
	return preg_replace( '/(src="[^"]+\/wp-content\/uploads\/[^"]*?(?:klien|proyek)-[^"]+?)-\d+x\d+(?=\.(?:jpe?g|png|webp))/i', '$1', $html );
}
add_filter( 'the_content', 'gocl_gallery_cached_src' );

function gocl_language_rules() {
	add_rewrite_rule( '^lang/(id|en)/?$', 'index.php?gocl_lang=$matches[1]', 'top' );
}
add_action( 'init', 'gocl_language_rules' );

function gocl_language_query_vars( $vars ) {
	$vars[] = 'gocl_lang';
	return $vars;
}
add_filter( 'query_vars', 'gocl_language_query_vars' );

function gocl_language_redirect() {
	$lang = get_query_var( 'gocl_lang' );
	if ( $lang ) {
		wp_safe_redirect( 'id' === $lang ? home_url( '/id/beranda/' ) : home_url( '/' ), 301 );
		exit;
	}
	$path = (string) parse_url( $_SERVER['REQUEST_URI'], PHP_URL_PATH );
	if ( preg_match( '#/id/$#', $path ) ) {
		wp_safe_redirect( home_url( '/id/beranda/' ), 301 );
		exit;
	}
}
add_action( 'template_redirect', 'gocl_language_redirect' );

function gocl_language_links() {
	if ( ! is_page() ) {
		return;
	}
	$pairs = get_option( 'gocl_page_pairs' );
	if ( ! is_array( $pairs ) ) {
		return;
	}
	$current = get_the_ID();
	$key = 0;
	foreach ( $pairs as $en_id => $pair ) {
		if ( absint( $current ) === absint( $en_id ) || absint( $current ) === absint( isset( $pair['id_id'] ) ? $pair['id_id'] : 0 ) ) {
			$key = $en_id;
			break;
		}
	}
	if ( ! $key ) {
		return;
	}
	$en_url = home_url( $pairs[ $key ]['en'] );
	$id_url = home_url( $pairs[ $key ]['id'] );
	$path = (string) parse_url( $_SERVER['REQUEST_URI'], PHP_URL_PATH );
	$canonical = preg_match( '#/id/#', $path ) ? $id_url : $en_url;
	remove_action( 'wp_head', 'rel_canonical' );
	printf( '<link rel="canonical" href="%s">' . "\n", esc_url( $canonical ) );
	printf( '<link rel="alternate" hreflang="en" href="%s">' . "\n", esc_url( $en_url ) );
	printf( '<link rel="alternate" hreflang="id-ID" href="%s">' . "\n", esc_url( $id_url ) );
	printf( '<link rel="alternate" hreflang="x-default" href="%s">' . "\n", esc_url( $en_url ) );
}
add_action( 'wp_head', 'gocl_language_links', 5 );

function gocl_is_id() {
	if ( ! is_page() ) {
		return false;
	}
	$parent = absint( get_option( 'gocl_id_parent' ) );
	return $parent && absint( get_post_field( 'post_parent', get_the_ID() ) ) === $parent;
}

function gocl_pair_url() {
	if ( ! is_page() ) {
		return home_url( '/' );
	}
	$pairs = get_option( 'gocl_page_pairs' );
	if ( ! is_array( $pairs ) ) {
		return home_url( '/' );
	}
	$current = get_the_ID();
	foreach ( $pairs as $pair ) {
		if ( absint( $current ) === absint( isset( $pair['en_id'] ) ? $pair['en_id'] : 0 ) ) {
			return home_url( $pair['id'] );
		}
		if ( absint( $current ) === absint( isset( $pair['id_id'] ) ? $pair['id_id'] : 0 ) ) {
			return home_url( $pair['en'] );
		}
	}
	return home_url( '/' );
}

function gocl_body_classes( $classes ) {
	if ( is_page() && in_array( get_post_field( 'post_name' ), array( 'home', 'beranda' ), true ) ) {
		$classes[] = 'gocl-home';
	}
	return $classes;
}
add_filter( 'body_class', 'gocl_body_classes' );

function gocl_product_filter_script() {
	if ( ! is_page() ) {
		return;
	}
	wp_register_script( 'gocl-product-filter', false, array(), null, true );
	wp_enqueue_script( 'gocl-product-filter' );
	wp_add_inline_script(
		'gocl-product-filter',
		"document.addEventListener('click', function (e) {\n" .
		"\tvar control = e.target && e.target.closest ? e.target.closest('[data-category]') : null;\n" .
		"\tif (!control) { return; }\n" .
		"\tvar category = control.getAttribute('data-category');\n" .
		"\tdocument.querySelectorAll('.gocl-product').forEach(function (product) {\n" .
		"\t\tproduct.style.display = ('all' === category || product.classList.contains('gocl-category-' + category)) ? '' : 'none';\n" .
		"\t});\n" .
		'});'
	);
}
add_action( 'wp_enqueue_scripts', 'gocl_product_filter_script' );
