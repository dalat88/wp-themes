<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function generate_xoso_dream_categories() {
	return array(
		'all'       => 'Tất cả',
		'animals'   => 'Con vật',
		'people'    => 'Con người',
		'body'      => 'Cơ thể & sức khỏe',
		'nature'    => 'Thiên nhiên',
		'home'      => 'Nhà cửa & đồ vật',
		'travel'    => 'Đi lại',
		'money'     => 'Công việc & tiền bạc',
		'events'    => 'Sự kiện & cảm xúc',
		'food'      => 'Đồ ăn',
		'spiritual' => 'Tâm linh',
	);
}

function generate_xoso_dream_entries() {
	static $entries = null;
	if ( null === $entries ) {
		$file    = __DIR__ . '/xoso-dream-data.php';
		$entries = file_exists( $file ) ? require $file : array();
	}
	return is_array( $entries ) ? $entries : array();
}

function generate_xoso_ensure_dream_category() {
	$root = get_term_by( 'slug', 'so-mo', 'category' );
	return $root instanceof WP_Term ? $root : new WP_Error( 'xoso_dream_category_missing', 'Chưa có chuyên mục Sổ mơ.' );
}

function generate_xoso_is_dream_term( $term ) {
	$root = get_term_by( 'slug', 'so-mo', 'category' );
	if ( ! $term instanceof WP_Term || ! $root instanceof WP_Term ) {
		return false;
	}

	return (int) $term->term_id === (int) $root->term_id || term_is_ancestor_of( $root->term_id, $term->term_id, 'category' );
}

function generate_xoso_is_dream_archive() {
	return is_category() && generate_xoso_is_dream_term( get_queried_object() );
}

function generate_xoso_post_in_dream_category( $post_id ) {
	foreach ( (array) get_the_category( $post_id ) as $term ) {
		if ( generate_xoso_is_dream_term( $term ) ) {
			return true;
		}
	}
	return false;
}

function generate_xoso_dream_initial( $title ) {
	$title = (string) $title;
	if ( function_exists( 'mb_substr' ) ) {
		return mb_substr( $title, 0, 1, 'UTF-8' );
	}
	return preg_match( '/^./u', $title, $match ) ? $match[0] : substr( $title, 0, 1 );
}

function generate_xoso_convert_dream_menu_items( $term_id, $legacy_page_id = 0 ) {
	$target = untrailingslashit( home_url( '/so-mo/' ) );

	foreach ( (array) wp_get_nav_menus() as $menu ) {
		foreach ( (wp_get_nav_menu_items( $menu->term_id, array( 'post_status' => 'any' ) ) ?: array()) as $item ) {
			$matches_page = $legacy_page_id && 'page' === $item->object && (int) $item->object_id === (int) $legacy_page_id;
			$matches_url  = untrailingslashit( (string) $item->url ) === $target && 'Sổ mơ' === trim( wp_strip_all_tags( (string) $item->title ) );
			if ( ! $matches_page && ! $matches_url ) {
				continue;
			}

			wp_update_nav_menu_item(
				$menu->term_id,
				$item->ID,
				array(
					'menu-item-title'       => $item->title,
					'menu-item-description' => $item->description,
					'menu-item-attr-title'  => $item->attr_title,
					'menu-item-target'      => $item->target,
					'menu-item-classes'     => implode( ' ', array_filter( (array) $item->classes ) ),
					'menu-item-xfn'         => $item->xfn,
					'menu-item-position'    => (int) $item->menu_order,
					'menu-item-parent-id'   => (int) $item->menu_item_parent,
					'menu-item-object-id'   => (int) $term_id,
					'menu-item-object'      => 'category',
					'menu-item-type'        => 'taxonomy',
					'menu-item-status'      => 'publish',
				)
			);
		}
		if ( function_exists( 'generate_xoso_dedupe_required_menu_urls' ) ) {
			generate_xoso_dedupe_required_menu_urls( (int) $menu->term_id );
		}
	}
}

function generate_xoso_cleanup_legacy_dream_seed() {
	$root = generate_xoso_ensure_dream_category();
	if ( is_wp_error( $root ) || ! $root instanceof WP_Term ) {
		return $root;
	}
	if ( '1' === get_option( 'generate_xoso_dream_category_only_schema' ) ) {
		return (int) $root->term_id;
	}

	$legacy_page = get_page_by_path( 'so-mo', OBJECT, 'page' );
	generate_xoso_convert_dream_menu_items( $root->term_id, $legacy_page instanceof WP_Post ? $legacy_page->ID : 0 );

	$seeded_posts = get_posts(
		array(
			'post_type'        => 'post',
			'post_status'      => array( 'publish', 'draft', 'private', 'pending', 'future', 'trash' ),
			'posts_per_page'   => -1,
			'fields'           => 'ids',
			'meta_key'         => '_generate_xoso_dream_managed',
			'meta_value'       => '1',
			'no_found_rows'    => true,
			'suppress_filters' => true,
		)
	);
	foreach ( $seeded_posts as $post_id ) {
		wp_delete_post( (int) $post_id, true );
	}

	$children = get_terms(
		array(
			'taxonomy'   => 'category',
			'parent'     => (int) $root->term_id,
			'hide_empty' => false,
		)
	);
	if ( ! is_wp_error( $children ) ) {
		foreach ( $children as $child ) {
			if ( get_term_meta( $child->term_id, '_generate_xoso_dream_key', true ) ) {
				wp_delete_term( $child->term_id, 'category' );
			}
		}
	}

	if (
		$legacy_page instanceof WP_Post
		&& '' === trim( (string) $legacy_page->post_content )
		&& (
			(int) get_post_meta( $legacy_page->ID, '_generate_xoso_replaced_by_category', true ) === (int) $root->term_id
			|| in_array( get_post_meta( $legacy_page->ID, '_generate_xoso_managed', true ), array( '1', 'preserved' ), true )
		)
	) {
		wp_delete_post( $legacy_page->ID, true );
	}

	delete_option( 'generate_xoso_dream_content_schema' );
	update_option( 'generate_xoso_dream_category_only_schema', '1', false );
	update_option( 'generate_xoso_pending_rewrite_flush', '1', false );
	return (int) $root->term_id;
}
add_action( 'admin_init', 'generate_xoso_cleanup_legacy_dream_seed', 36 );
add_action( 'after_switch_theme', 'generate_xoso_cleanup_legacy_dream_seed', 40 );

function generate_xoso_register_dream_category_routes() {
	$root = get_term_by( 'slug', 'so-mo', 'category' );
	if ( ! $root instanceof WP_Term ) {
		return;
	}
	add_rewrite_rule( '^so-mo/page/([0-9]+)/?$', 'index.php?cat=' . (int) $root->term_id . '&paged=$matches[1]', 'top' );
	add_rewrite_rule( '^so-mo/?$', 'index.php?cat=' . (int) $root->term_id, 'top' );
}
add_action( 'init', 'generate_xoso_register_dream_category_routes', 18 );

function generate_xoso_dream_category_link( $link, $term_id ) {
	$term = get_term( $term_id, 'category' );
	return $term instanceof WP_Term && 'so-mo' === $term->slug ? home_url( '/so-mo/' ) : $link;
}
add_filter( 'category_link', 'generate_xoso_dream_category_link', 20, 2 );

function generate_xoso_dream_archive_query( $query ) {
	if ( is_admin() || ! $query->is_main_query() || ! $query->is_category() ) {
		return;
	}
	$term_id = absint( $query->get( 'cat' ) );
	$term    = $term_id ? get_term( $term_id, 'category' ) : get_term_by( 'slug', sanitize_title( (string) $query->get( 'category_name' ) ), 'category' );
	if ( generate_xoso_is_dream_term( $term ) ) {
		$query->set( 'posts_per_page', 12 );
		$query->set( 'orderby', 'date' );
		$query->set( 'order', 'DESC' );
	}
}
add_action( 'pre_get_posts', 'generate_xoso_dream_archive_query' );

function generate_xoso_enqueue_dream_assets() {
	$is_post = is_singular( 'post' ) && generate_xoso_post_in_dream_category( get_queried_object_id() );
	if ( ! generate_xoso_is_dream_archive() && ! $is_post ) {
		return;
	}
	wp_enqueue_style( 'xp-dream', get_stylesheet_directory_uri() . '/assets/css/xoso-dream.css', array( 'xp-layout' ), null );
	if ( generate_xoso_is_dream_archive() ) {
		wp_enqueue_script( 'xp-dream', get_stylesheet_directory_uri() . '/assets/js/xoso-dream.js', array(), null, array( 'in_footer' => true, 'strategy' => 'defer' ) );
	}
}
add_action( 'wp_enqueue_scripts', 'generate_xoso_enqueue_dream_assets', 41 );

function generate_xoso_dream_post_content( $content ) {
	if ( ! is_singular( 'post' ) || ! in_the_loop() || ! is_main_query() || ! generate_xoso_post_in_dream_category( get_the_ID() ) ) {
		return $content;
	}
	$back = '<p class="xp-dream-back"><a href="' . esc_url( home_url( '/so-mo/' ) ) . '">← Trở lại chuyên mục Sổ mơ</a></p>';
	return $back . $content;
}
add_filter( 'the_content', 'generate_xoso_dream_post_content', 8 );

function generate_xoso_dream_body_classes( $classes ) {
	if ( is_singular( 'post' ) && generate_xoso_post_in_dream_category( get_queried_object_id() ) ) {
		$classes[] = 'xp-dream-single';
	}
	return $classes;
}
generate_xoso_add_after_parent( 'body_class', 'generate_xoso_dream_body_classes' );
