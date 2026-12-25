<?php
defined( 'ABSPATH' ) || exit;

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', [ 'search-form', 'gallery', 'caption', 'style', 'script' ] );
	add_theme_support( 'custom-logo' );
} );

add_filter( 'ckar_menu_section', function ( $urls ) {
	$view = get_query_var( 'ckar_view' );
	$to   = [ 'match' => 'truc-tiep/', 'live' => 'truc-tiep/', 'league' => 'bang-xep-hang/', 'standings' => 'bang-xep-hang/', 'schedule' => 'lich-thi-dau/', 'results' => 'ket-qua-bong-da/', 'video' => 'video/' ];
	if ( isset( $to[ $view ] ) ) {
		return [ home_url( $to[ $view ] ) ];
	}
	return is_singular( 'post' ) ? array_map( fn( $c ) => (string) get_category_link( $c ), get_the_category() ) : $urls;
} );

function ckar_tabbar_items() {
	return [
		[ 'Trang chủ', home_url( '/' ), '<path d="M3 11.5 12 4l9 7.5V20a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z"/>' ],
		[ 'Trực tiếp', home_url( 'truc-tiep/' ), '<rect x="2" y="6" width="14" height="12" rx="2"/><path d="m16 10 6-3v10l-6-3"/>' ],
		[ 'Lịch', home_url( 'lich-thi-dau/' ), '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/>' ],
		[ 'BXH', home_url( 'bang-xep-hang/' ), '<path d="M4 20V10M10 20V4M16 20v-7M22 20H2"/>' ],
		[ 'Kết quả', home_url( 'ket-qua-bong-da/' ), '<path d="M3 3v18h18"/><path d="m7 14 4-4 3 3 5-6"/>' ],
	];
}

const CKAR_GP_STYLES  = [ 'generate-style', 'generate-style-grid', 'generate-mobile-style', 'generate-main', 'generate-child', 'generate-rtl', 'generate-comments', 'generate-widget-areas', 'generate-font-icons', 'generate-fonts', 'generate-google-fonts' ];
const CKAR_GP_SCRIPTS = [ 'generate-menu', 'generate-dropdown-click', 'generate-navigation-search', 'generate-back-to-top', 'generate-modal', 'generate-classlist', 'generate-a11y' ];

add_action( 'after_setup_theme', function () {
	if ( ! defined( 'GENERATE_VERSION' ) ) {
		return;
	}
	$off = [
		[ 'wp_enqueue_scripts', 'generate_scripts', 10 ],
		[ 'wp_enqueue_scripts', 'generate_enqueue_google_fonts', 0 ],
		[ 'wp_enqueue_scripts', 'generate_enqueue_dynamic_css', 50 ],
		[ 'wp_enqueue_scripts', 'generate_do_third_party_plugin_css', 50 ],
		[ 'wp_enqueue_scripts', 'generate_do_pro_compatibility', 50 ],
		[ 'wp_enqueue_scripts', 'generate_woocommerce_css', 100 ],
		[ 'wp_enqueue_scripts', 'generate_bbpress_css', 100 ],
		[ 'wp_enqueue_scripts', 'generate_buddypress_css', 100 ],
		[ 'wp_enqueue_scripts', 'generate_beaver_builder_css', 100 ],
		[ 'wp_resource_hints', 'generate_resource_hints', 10 ],
		[ 'wp_head', 'generate_add_viewport', 1 ],
		[ 'wp_head', 'generate_pingback_header', 10 ],
		[ 'wp_footer', 'generate_do_a11y_scripts', 10 ],
		[ 'wp_footer', 'generate_do_search_modal', 10 ],
		[ 'wp_footer', 'generate_clone_sidebar_navigation', 10 ],
		[ 'body_class', 'generate_body_classes', 10 ],
		[ 'post_class', 'generate_post_classes', 10 ],
		[ 'get_the_archive_title', 'generate_filter_the_archive_title', 10 ],
		[ 'navigation_markup_template', 'generate_modify_posts_pagination_template', 10 ],
		[ 'excerpt_more', 'generate_excerpt_more', 10 ],
		[ 'the_content_more_link', 'generate_content_more', 10 ],
		[ 'comment_form_defaults', 'generate_set_comment_form_defaults', 10 ],
		[ 'comment_form_default_fields', 'generate_filter_comment_fields', 10 ],
		[ 'nav_menu_item_title', 'generate_dropdown_icon_to_menu_link', 10 ],
		[ 'nav_menu_link_attributes', 'generate_set_menu_item_link_attributes', 10 ],
		[ 'wp_nav_menu_items', 'generate_menu_search_icon', 10 ],
		[ 'wp_page_menu_args', 'generate_page_menu_args', 10 ],
		[ 'wp_headers', 'generate_set_wp_headers', 10 ],
		[ 'widgets_init', 'generate_widgets_init', 10 ],
		[ 'wp', 'generate_smart_content_width', 10 ],
	];
	foreach ( $off as $h ) {
		remove_filter( $h[0], $h[1], $h[2] );
	}
	if ( class_exists( 'GeneratePress_Typography' ) ) {
		remove_action( 'wp_enqueue_scripts', [ GeneratePress_Typography::get_instance(), 'enqueue_google_fonts' ] );
	}

	foreach ( [ 'automatic-feed-links', 'responsive-embeds', 'post-formats', 'woocommerce' ] as $f ) {
		remove_theme_support( $f );
	}
	unset( $GLOBALS['content_width'] );
}, 20 );

add_action( 'wp_enqueue_scripts', function () {
	if ( ! defined( 'GENERATE_VERSION' ) ) {
		return;
	}
	array_map( 'wp_dequeue_style', CKAR_GP_STYLES );
	array_map( 'wp_dequeue_script', CKAR_GP_SCRIPTS );
	$parent = trailingslashit( get_template_directory_uri() );
	if ( trailingslashit( get_stylesheet_directory_uri() ) === $parent ) {
		return;
	}
	foreach ( [ wp_styles(), wp_scripts() ] as $deps ) {
		foreach ( $deps->queue as $handle ) {
			$src = (string) ( $deps->registered[ $handle ]->src ?? '' );
			if ( '' !== $src && 0 === strpos( set_url_scheme( $src ), set_url_scheme( $parent ) ) ) {
				$deps instanceof WP_Styles ? wp_dequeue_style( $handle ) : wp_dequeue_script( $handle );
			}
		}
	}
}, 999 );

function ckar_child_template_only( $template ) {
	if ( '' === $template || get_template_directory() === get_stylesheet_directory() ) {
		return $template;
	}
	$parent = trailingslashit( wp_normalize_path( get_template_directory() ) );
	return 0 === strpos( wp_normalize_path( $template ), $parent ) ? '' : $template;
}
foreach ( [ 'index', '404', 'archive', 'author', 'category', 'tag', 'taxonomy', 'date', 'embed', 'home', 'frontpage', 'privacypolicy', 'page', 'paged', 'search', 'single', 'singular', 'attachment' ] as $ckar_type ) {
	add_filter( $ckar_type . '_template', 'ckar_child_template_only' );
}
unset( $ckar_type );
