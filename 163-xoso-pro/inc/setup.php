<?php
defined( 'ABSPATH' ) || exit;

function generate_xoso_remove_footer_bar() {
	remove_action( 'generate_before_copyright', 'generate_footer_bar', 15 );
}
add_action( 'after_setup_theme', 'generate_xoso_remove_footer_bar', 0 );

add_filter( 'xp_menu_places', fn ( $places ) => array( 'top' => '1. Thanh nhanh (hiện trên điện thoại)' ) + $places );

function generate_xoso_sidebar_layout() {
	return is_active_sidebar( 'sidebar-1' ) || is_active_sidebar( 'sidebar-2' ) ? 'both-sidebars' : 'no-sidebar';
}
add_filter( 'generate_sidebar_layout', 'generate_xoso_sidebar_layout', 30 );

function generate_xoso_own_sidebars( $own ) {
	return array_merge( $own, array( 'sidebar-1', 'sidebar-2' ) );
}
add_filter( 'xp_own_sidebars', 'generate_xoso_own_sidebars' );

function generate_xoso_sidebar_width() {
	return 20;
}
add_filter( 'generate_left_sidebar_width', 'generate_xoso_sidebar_width' );
add_filter( 'generate_right_sidebar_width', 'generate_xoso_sidebar_width' );


function generate_xoso_portable_presentation_settings() {
	return array(
		'hide_title'               => true,
		'logo_width'               => '',
		'hide_tagline'             => true,
		'header_alignment_setting' => 'center',
		'nav_alignment_setting'    => 'center',
		'nav_position_setting'     => 'nav-above-header',
		'footer_widget_setting'    => '0',
		'structure'                => 'flexbox',
		'icons'                    => 'svg',
		'container_width'          => '1200',
		'container_alignment'      => 'text',
		'content_layout_setting'   => 'separate-containers',
		'layout_setting'           => 'both-sidebars',
		'blog_layout_setting'      => 'both-sidebars',
		'single_layout_setting'    => 'both-sidebars',
		'font_body'                => 'System Stack',
		'body_font_size'           => '14',
		'body_line_height'         => '1.55',
		'paragraph_margin'         => '1.1',
		'font_top_bar'             => 'inherit',
		'top_bar_font_size'        => '12',
		'font_site_title'          => 'inherit',
		'site_title_font_size'     => '23',
		'mobile_site_title_font_size' => '20',
		'font_site_tagline'        => 'inherit',
		'site_tagline_font_size'   => '11',
		'font_navigation'          => 'inherit',
		'navigation_font_size'     => '13',
		'font_widget_title'        => 'inherit',
		'widget_title_font_weight' => 'bold',
		'widget_title_font_size'   => '14',
		'widget_content_font_size' => '13',
		'font_buttons'             => 'inherit',
		'buttons_font_size'        => '13',
		'font_heading_1'           => 'inherit',
		'heading_1_weight'         => 'bold',
		'heading_1_font_size'      => '24',
		'mobile_heading_1_font_size' => '21',
		'heading_1_margin_bottom'  => '12',
		'font_heading_2'           => 'inherit',
		'heading_2_weight'         => 'bold',
		'heading_2_font_size'      => '20',
		'mobile_heading_2_font_size' => '18',
		'heading_2_margin_bottom'  => '10',
		'font_heading_3'           => 'inherit',
		'heading_3_weight'         => 'bold',
		'heading_3_font_size'      => '17',
		'mobile_heading_3_font_size' => '16',
		'heading_3_margin_bottom'  => '9',
		'font_heading_4'           => 'inherit',
		'heading_4_weight'         => 'bold',
		'heading_4_font_size'      => '15',
		'mobile_heading_4_font_size' => '15',
		'font_heading_5'           => 'inherit',
		'heading_5_weight'         => 'bold',
		'heading_5_font_size'      => '14',
		'mobile_heading_5_font_size' => '14',
		'font_heading_6'           => 'inherit',
		'heading_6_weight'         => 'bold',
		'heading_6_font_size'      => '13',
		'font_footer'              => 'inherit',
		'footer_font_size'         => '13',
	);
}

function generate_xoso_is_starter_install() {
	$pages = get_posts(
		array(
			'post_type'      => 'page',
			'post_status'    => array( 'publish', 'draft', 'private', 'pending' ),
			'posts_per_page' => 100,
			'no_found_rows'  => true,
		)
	);
	foreach ( $pages as $page ) {
		$managed = (string) get_post_meta( $page->ID, '_generate_xoso_managed', true );
		if ( in_array( $managed, array( '1', 'preserved' ), true ) || in_array( $page->post_name, array( 'sample-page', 'privacy-policy' ), true ) ) {
			continue;
		}
		return false;
	}

	$posts = get_posts(
		array(
			'post_type'      => 'post',
			'post_status'    => array( 'publish', 'draft', 'private', 'pending', 'future' ),
			'posts_per_page' => 100,
			'no_found_rows'  => true,
		)
	);
	foreach ( $posts as $post ) {
		if ( 'hello-world' === $post->post_name || ( function_exists( 'generate_xoso_is_prediction_post' ) && generate_xoso_is_prediction_post( $post->ID ) ) ) {
			continue;
		}
		return false;
	}
	return true;
}

function generate_xoso_presentation_defaults( $defaults ) {
	return array_merge( (array) $defaults, generate_xoso_portable_presentation_settings() );
}
add_filter( 'generate_option_defaults', 'generate_xoso_presentation_defaults' );
add_filter( 'generate_font_option_defaults', 'generate_xoso_presentation_defaults' );

function generate_xoso_ensure_portable_presentation() {
	if ( ! xp_is_active() || ( function_exists( 'generate_xoso_is_rest_request' ) && generate_xoso_is_rest_request() ) ) {
		return;
	}

	if ( false === get_option( 'generate_db_version', false ) && generate_xoso_is_starter_install() ) {
		update_option( 'generate_db_version', GENERATE_VERSION, false );
	}
	if ( '4' === get_option( 'generate_xoso_presentation_schema' ) ) {
		return;
	}
	delete_option( 'generate_xoso_previous_generate_settings' );

	$permalink = (string) get_option( 'permalink_structure' );
	if ( generate_xoso_is_starter_install() && '/%category%/%postname%/' !== $permalink ) {
		if ( false === get_option( 'generate_xoso_previous_permalink_structure', false ) ) {
			update_option( 'generate_xoso_previous_permalink_structure', $permalink, false );
		}
		update_option( 'permalink_structure', '/%category%/%postname%/' );
		update_option( 'generate_xoso_pending_rewrite_flush', '1', false );
	}
	update_option( 'generate_xoso_presentation_schema', '4', false );
}
add_action( 'after_setup_theme', 'generate_xoso_ensure_portable_presentation', 1 );

function generate_xoso_maybe_complete_portable_deployment() {
	if ( ! xp_is_active() || ( function_exists( 'generate_xoso_is_rest_request' ) && generate_xoso_is_rest_request() ) ) {
		return;
	}
	if ( '2' === get_option( 'generate_xoso_deployment_schema' ) ) {
		return;
	}
	generate_xoso_ensure_portable_presentation();
	generate_xoso_sync_wordpress_sidebars( true );
	generate_xoso_replace_core_starter_sidebars();
	update_option( 'generate_xoso_pending_rewrite_flush', '1', false );
	update_option( 'generate_xoso_deployment_schema', '2', false );
}
add_action( 'init', 'generate_xoso_maybe_complete_portable_deployment', 90 );

function generate_xoso_activate_portable_theme() {
	generate_xoso_ensure_portable_presentation();
	generate_xoso_sync_wordpress_sidebars( true );
	generate_xoso_replace_core_starter_sidebars();
	delete_option( 'generate_xoso_prediction_sidebar_schema' );
	generate_xoso_cleanup_legacy_prediction_menu_links();
	delete_option( 'generate_xoso_sidebar_repair_version' );
	delete_option( 'generate_xoso_sidebar_schedule_date' );
	update_option( 'generate_xoso_pending_rewrite_flush', '1', false );
	update_option( 'generate_xoso_deployment_schema', '2', false );
}
add_action( 'after_switch_theme', 'generate_xoso_activate_portable_theme', 13 );

function generate_xoso_maybe_flush_portable_routes() {
	if ( '1' !== get_option( 'generate_xoso_pending_rewrite_flush' ) || ! xp_is_active() ) {
		return;
	}
	flush_rewrite_rules( false );
	delete_option( 'generate_xoso_pending_rewrite_flush' );
}
add_action( 'init', 'generate_xoso_maybe_flush_portable_routes', PHP_INT_MAX );

function generate_xoso_bind_pillar_pages( $state, $mode = '' ) {
	$old   = (array) get_option( 'generate_xoso_page_bindings', array() );
	$bound = $old;
	foreach ( (array) ( $state['pages'] ?? array() ) as $id ) {
		$id   = (int) $id;
		$path = $id ? (string) get_post_meta( $id, '_generate_xoso_page', true ) : '';
		if ( '' === $path || 'publish' !== get_post_status( $id ) ) {
			continue;
		}
		$current = (int) ( $bound[ $path ] ?? 0 );
		if ( $current && $current !== $id && 'publish' === get_post_status( $current ) && ! xp_is_foreign( $current ) ) {
			continue;
		}
		$bound[ $path ] = $id;
	}
	if ( $bound !== $old ) {
		update_option( 'generate_xoso_page_bindings', $bound, true );
		update_option( 'generate_xoso_pending_rewrite_flush', '1', false );
	}
}
add_action( 'xp_content_imported', 'generate_xoso_bind_pillar_pages', 10, 2 );


function generate_xoso_adopt_seeded_content( $state ) {
	global $wpdb;
	$ids = $wpdb->get_col( "SELECT m.post_id FROM {$wpdb->postmeta} m JOIN {$wpdb->posts} p ON p.ID = m.post_id WHERE m.meta_key = '_generate_xoso_managed' AND m.meta_value = '1' AND p.post_type = 'page' AND p.post_status NOT IN ('trash', 'auto-draft', 'inherit')" );
	$shipped = xp_content_files()['pages'];
	foreach ( array_map( 'intval', $ids ) as $id ) {
		$slug = (string) get_post_field( 'post_name', $id );
		if ( ! isset( $shipped[ $slug ] ) ) {
			continue;
		}
		if ( '' === (string) get_post_meta( $id, XP_OWNER_META, true ) ) {
			update_post_meta( $id, XP_OWNER_META, XP_STORE );
		}
		$state['pages'][ $slug ] ??= $id;
	}
	foreach ( (array) get_terms( array( 'taxonomy' => 'category', 'hide_empty' => false, 'fields' => 'ids', 'meta_key' => '_generate_xoso_managed', 'meta_value' => '1' ) ) as $term_id ) {
		if ( '' === (string) get_term_meta( (int) $term_id, XP_OWNER_META, true ) ) {
			update_term_meta( (int) $term_id, XP_OWNER_META, XP_STORE );
		}
	}
	return $state;
}
add_filter( 'xp_content_state_init', 'generate_xoso_adopt_seeded_content' );


add_filter( 'xp_cron_prefixes', fn ( $prefixes ) => array_merge( (array) $prefixes, array( 'generate_xoso_' ) ) );

function generate_xoso_legacy_class_names( $html ) {
	return is_string( $html ) && false !== strpos( $html, 'xoso-' )
		? preg_replace( '/(?<![\w\/.-])xoso-(?=[a-z])/', 'xp-', $html )
		: $html;
}
add_filter( 'widget_block_content', 'generate_xoso_legacy_class_names' );
add_filter(
	'nav_menu_css_class',
	static function ( $classes ) {
		return array_map( 'generate_xoso_legacy_class_names', (array) $classes );
	}
);

