<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function generate_xoso_prediction_category_slugs() {
	return array( 'du-doan', 'du-doan-xsmb', 'du-doan-xsmt', 'du-doan-xsmn' );
}

function generate_xoso_prediction_category_ids() {
	$ids = array();
	foreach ( generate_xoso_prediction_category_slugs() as $slug ) {
		$term = get_term_by( 'slug', $slug, 'category' );
		if ( $term instanceof WP_Term ) {
			$ids[] = (int) $term->term_id;
		}
	}
	return array_values( array_unique( $ids ) );
}

function generate_xoso_is_prediction_post( $post_id ) {
	$post_id = absint( $post_id );
	return $post_id
		&& 'post' === get_post_type( $post_id )
		&& has_category( generate_xoso_prediction_category_slugs(), $post_id );
}

function generate_xoso_is_prediction_content() {
	if ( 'du-doan' === sanitize_key( get_query_var( 'xoso_view' ) ) ) {
		return true;
	}
	if ( is_category() ) {
		$term = get_queried_object();
		$parent = get_term_by( 'slug', 'du-doan', 'category' );
		if (
			$term instanceof WP_Term
				&& (
					in_array( $term->slug, generate_xoso_prediction_category_slugs(), true )
						|| ( $parent instanceof WP_Term && term_is_ancestor_of( $parent, $term, 'category' ) )
				)
		) {
			return true;
		}
	}
	return is_singular( 'post' ) && generate_xoso_is_prediction_post( get_queried_object_id() );
}

function generate_xoso_prediction_hub_query( $query ) {
	if (
		is_admin()
			|| ! $query instanceof WP_Query
			|| ! $query->is_main_query()
			|| $query->is_feed()
			|| ! $query->is_category( 'du-doan' )
	) {
		return;
	}
	$ids = generate_xoso_prediction_category_ids();
	$hub = get_term_by( 'slug', 'du-doan', 'category' );
	if ( 2 > count( $ids ) || ! $hub instanceof WP_Term ) {
		return;
	}
	$query->set( 'category_name', '' );
	$query->set( 'cat', implode( ',', $ids ) );
	$query->set( 'ignore_sticky_posts', true );
	$query->queried_object = $hub;
	$query->queried_object_id = (int) $hub->term_id;
}
add_action( 'pre_get_posts', 'generate_xoso_prediction_hub_query', 10 );

function generate_xoso_prediction_image_html( $post_id, $size = 'thumbnail', $class = '', $loading = 'lazy' ) {
	$post_id = absint( $post_id );
	if ( $post_id && has_post_thumbnail( $post_id ) ) {
		return get_the_post_thumbnail( $post_id, $size, array(
			'class' => trim( (string) $class ),
			'loading' => 'eager' === $loading ? 'eager' : 'lazy',
			'decoding' => 'async',
		) );
	}

	$fallback = function_exists( 'generate_xoso_theme_image_url' )
		? generate_xoso_theme_image_url( 'favicon-512.png' )
		: get_theme_file_uri( '/assets/img/favicon-512.png' );
	if ( ! $fallback ) {
		return '';
	}
	$alt = $post_id ? get_the_title( $post_id ) : 'Kết quả xổ số';
	return '<img class="' . esc_attr( trim( (string) $class ) ) . '" src="' . esc_url( $fallback )
		. '" width="512" height="512" alt="' . esc_attr( wp_strip_all_tags( $alt ) ) . '" loading="'
		. esc_attr( 'eager' === $loading ? 'eager' : 'lazy' ) . '" decoding="async">';
}

function generate_xoso_apply_prediction_post_defaults( $post_id ) {
	if ( ! generate_xoso_is_prediction_post( $post_id ) || 'trash' === get_post_status( $post_id ) ) {
		return;
	}
	$region = sanitize_key( get_post_meta( $post_id, '_generate_xoso_prediction_region', true ) );
	if ( ! $region && function_exists( 'generate_xoso_prediction_region_from_categories' ) ) {
		$region = generate_xoso_prediction_region_from_categories( wp_get_post_categories( $post_id ) );
	}
	$codes = array( 'xsmn' => 'XSMN', 'xsmt' => 'XSMT', 'xsmb' => 'XSMB' );
	$code = $codes[ $region ] ?? 'KQXS';
	wp_set_post_tags( $post_id, array( 'Dự đoán xổ số', 'Dự đoán ' . $code, 'Soi cầu ' . $code ), true );
}

function generate_xoso_prediction_banner_data( $post_id ) {
	$regions = array(
		'xsmn' => array( 'file' => 'du-doan-kqxs-xsmn.webp', 'label' => 'miền Nam' ),
		'xsmt' => array( 'file' => 'du-doan-kqxs-xsmt.webp', 'label' => 'miền Trung' ),
		'xsmb' => array( 'file' => 'du-doan-kqxs-xsmb.webp', 'label' => 'miền Bắc' ),
	);
	$region = sanitize_key( get_post_meta( $post_id, '_generate_xoso_prediction_region', true ) );
	if ( ! isset( $regions[ $region ] ) && function_exists( 'generate_xoso_prediction_region_from_categories' ) ) {
		$region = generate_xoso_prediction_region_from_categories( wp_get_post_categories( $post_id ) );
	}
	$data = $regions[ $region ] ?? $regions['xsmn'];
	if ( ! is_readable( get_theme_file_path( '/assets/img/' . $data['file'] ) ) ) {
		$data['file'] = 'favicon-512.png';
	}
	$data['region'] = $region ?: 'xsmn';
	$data['url'] = get_theme_file_uri( '/assets/img/' . $data['file'] );
	$data['heading'] = 'Phân tích dữ liệu và bộ số ' . $data['label'];
	return $data;
}

function generate_xoso_prediction_regional_lead( $content ) {
	if (
		! is_singular( 'post' )
			|| ! generate_xoso_is_prediction_post( get_the_ID() )
			|| ! in_the_loop()
			|| ! is_main_query()
			|| false !== strpos( $content, 'xp-prediction-banner' )
	) {
		return $content;
	}
	$data = generate_xoso_prediction_banner_data( get_the_ID() );
	$visuals = (array) get_post_meta( get_the_ID(), '_generate_xoso_prediction_visuals', true );
	$image_id = absint( $visuals['featured'] ?? 0 );
	$target_date = (string) get_post_meta( get_the_ID(), '_generate_xoso_prediction_target_date', true );
	$target_text = preg_match( '/^\d{4}-\d{2}-\d{2}$/', $target_date )
		? ' ngày ' . generate_xoso_live_date( $target_date )
		: '';
	$image = $image_id
		? wp_get_attachment_image( $image_id, 'full', false, array(
			'class' => 'xp-prediction-banner-image',
			'loading' => 'eager',
			'fetchpriority' => 'high',
			'decoding' => 'async',
		) )
		: '';
	if ( ! $image ) {
		$image = '<img class="xp-prediction-banner-image" src="' . esc_url( $data['url'] )
			. '" width="1200" height="600" alt="' . esc_attr( 'Dự đoán xổ số ' . $data['label'] . $target_text )
			. '" loading="eager" fetchpriority="high" decoding="async">';
	}
	$banner = '<figure class="xp-prediction-banner">' . $image . '</figure>';
	$pattern = '/<section\b([^>]*class=(?:"[^"]*xp-kqxs-du-doan-section-lead[^"]*"|\'[^\']*xp-kqxs-du-doan-section-lead[^\']*\')[^>]*)>(.*?)<h2\b([^>]*)>.*?<\/h2>/is';
	$updated = preg_replace_callback(
		$pattern,
		static function ( $matches ) use ( $data ) {
			return '<section' . $matches[1] . '>' . $matches[2] . '<h2' . $matches[3] . '>' . esc_html( $data['heading'] )
				. '</h2>';
		},
		$content,
		1
	);
	if ( $updated && $updated !== $content ) {
		return $banner . $updated;
	}
	$updated = preg_replace(
		'/<h2\b([^>]*)>.*?<\/h2>/is',
		'<h2$1>' . esc_html( $data['heading'] ) . '</h2>',
		$content,
		1
	);
	return $banner . ( $updated ?: $content );
}
add_filter( 'the_content', 'generate_xoso_prediction_regional_lead', 20 );

function generate_xoso_prediction_publication_slots() {
	return array(
		'xsmn' => array( 'category' => 'du-doan-xsmn', 'minutes' => generate_xoso_region_cutoff_minutes( 'xsmn' ) ),
		'xsmt' => array( 'category' => 'du-doan-xsmt', 'minutes' => generate_xoso_region_cutoff_minutes( 'xsmt' ) ),
		'xsmb' => array( 'category' => 'du-doan-xsmb', 'minutes' => generate_xoso_region_cutoff_minutes( 'xsmb' ) ),
	);
}

function generate_xoso_ensure_vietnam_timezone() {
	if ( '1' === get_option( 'generate_xoso_timezone_schema' ) ) {
		return;
	}
	$timezone = trim( (string) get_option( 'timezone_string', '' ) );
	$offset = (float) get_option( 'gmt_offset', 0 );
	$changed = false;
	if ( '' === $timezone && 0.0 === $offset ) {
		update_option( 'timezone_string', 'Asia/Ho_Chi_Minh' );
		$changed = true;
	}
	if ( $changed ) {
		$ids = get_posts( array(
			'post_type' => 'post',
			'post_status' => array( 'publish', 'future' ),
			'posts_per_page' => 100,
			'fields' => 'ids',
			'no_found_rows' => true,
			'meta_key' => '_generate_xoso_prediction_managed',
			'meta_value' => '1',
		) );
		foreach ( $ids as $post_id ) {
			$gmt = (string) get_post_field( 'post_date_gmt', $post_id );
			$utc = DateTimeImmutable::createFromFormat( '!Y-m-d H:i:s', $gmt, new DateTimeZone( 'UTC' ) );
			if ( ! $utc ) {
				continue;
			}
			wp_update_post( array(
				'ID' => (int) $post_id,
				'post_date' => $utc->setTimezone( wp_timezone() )->format( 'Y-m-d H:i:s' ),
				'post_date_gmt' => $gmt,
				'edit_date' => true,
			) );
		}
	}
	update_option( 'generate_xoso_timezone_schema', '1', false );
}
add_action( 'init', 'generate_xoso_ensure_vietnam_timezone', 5 );

function generate_xoso_prediction_region_from_categories( $category_ids ) {
	$slugs = array();
	foreach ( generate_xoso_prediction_publication_slots() as $region => $slot ) {
		$slugs[ $slot['category'] ] = $region;
	}

	foreach ( array_unique( array_map( 'absint', (array) $category_ids ) ) as $term_id ) {
		$depth = 0;
		while ( $term_id && $depth < 10 ) {
			$term = get_term( $term_id, 'category' );
			if ( ! $term || is_wp_error( $term ) ) {
				break;
			}
			if ( isset( $slugs[ $term->slug ] ) ) {
				return $slugs[ $term->slug ];
			}
			$term_id = (int) $term->parent;
			++$depth;
		}
	}

	return '';
}

function generate_xoso_prediction_region_from_post_data( $postarr ) {
	$category_ids = isset( $postarr['post_category'] ) ? (array) $postarr['post_category'] : array();
	$post_id = isset( $postarr['ID'] ) ? absint( $postarr['ID'] ) : 0;
	if ( ! $category_ids && $post_id ) {
		$category_ids = wp_get_post_categories( $post_id );
	}
	return generate_xoso_prediction_region_from_categories( $category_ids );
}

function generate_xoso_prediction_publication_slot( $region, $requested_date = '', $clock = null ) {
	$slots = generate_xoso_prediction_publication_slots();
	if ( ! isset( $slots[ $region ] ) ) {
		return null;
	}

	$timezone = new DateTimeZone( 'Asia/Ho_Chi_Minh' );
	$clock = $clock instanceof DateTimeImmutable
		? $clock->setTimezone( $timezone )
		: new DateTimeImmutable( 'now', $timezone );
	$date = preg_match( '/^\d{4}-\d{2}-\d{2}/', (string) $requested_date, $matches )
		? $matches[0]
		: $clock->format( 'Y-m-d' );
	$minutes = (int) $slots[ $region ]['minutes'];
	$slot = DateTimeImmutable::createFromFormat(
		'!Y-m-d H:i',
		$date . ' ' . sprintf( '%02d:%02d', (int) floor( $minutes / 60 ), $minutes % 60 ),
		$timezone
	);
	if ( ! $slot ) {
		return null;
	}
	if ( $slot <= $clock ) {
		$slot = $slot->modify( '+1 day' );
	}
	return $slot;
}

function generate_xoso_prediction_apply_publication_slot( $data, $slot ) {
	if ( ! $slot instanceof DateTimeImmutable ) {
		return $data;
	}
	$local = $slot->setTimezone( wp_timezone() );
	$data['post_status'] = 'future';
	$data['post_date'] = $local->format( 'Y-m-d H:i:s' );
	$data['post_date_gmt'] = $slot->setTimezone( new DateTimeZone( 'UTC' ) )->format( 'Y-m-d H:i:s' );
	return $data;
}

function generate_xoso_schedule_prediction_post_data( $data, $postarr ) {
	if ( function_exists( 'generate_xoso_is_rest_request' ) && generate_xoso_is_rest_request() ) {
		return $data;
	}
	$action = isset( $_POST['action'] ) && is_scalar( $_POST['action'] )
		? sanitize_key( wp_unslash( (string) $_POST['action'] ) )
		: '';
	if ( ! is_admin() || 'editpost' !== $action ) {
		return $data;
	}
	if (
		'post' !== ( $data['post_type'] ?? '' )
			|| ! in_array( $data['post_status'] ?? '', array( 'publish', 'future' ), true )
	) {
		return $data;
	}
	$post_id = isset( $postarr['ID'] ) ? absint( $postarr['ID'] ) : 0;
	$old_status = $post_id ? get_post_status( $post_id ) : 'new';
	if ( in_array( $old_status, array( 'publish', 'future' ), true ) ) {
		return $data;
	}
	$region = generate_xoso_prediction_region_from_post_data( $postarr );
	if ( ! $region ) {
		return $data;
	}
	$requested_date = 'future' === $data['post_status'] ? ( $data['post_date'] ?? '' ) : '';
	return generate_xoso_prediction_apply_publication_slot( $data, generate_xoso_prediction_publication_slot(
		$region,
		$requested_date
	) );
}
add_filter( 'wp_insert_post_data', 'generate_xoso_schedule_prediction_post_data', 25, 2 );

function generate_xoso_schedule_prediction_rest_post( $prepared_post, $request ) {
	if (
		is_wp_error( $prepared_post )
			|| empty( $prepared_post->post_status )
			|| ! in_array( $prepared_post->post_status, array( 'publish', 'future' ), true )
	) {
		return $prepared_post;
	}
	$post_id = absint( $request->get_param( 'id' ) );
	$old_status = $post_id ? get_post_status( $post_id ) : 'new';
	if ( in_array( $old_status, array( 'publish', 'future' ), true ) ) {
		return $prepared_post;
	}
	$category_ids = (array) $request->get_param( 'categories' );
	if ( ! $category_ids && $post_id ) {
		$category_ids = wp_get_post_categories( $post_id );
	}
	$region = generate_xoso_prediction_region_from_categories( $category_ids );
	if ( ! $region ) {
		return $prepared_post;
	}
	$requested_date = 'future' === $prepared_post->post_status ? ( $prepared_post->post_date ?? '' ) : '';
	$data = generate_xoso_prediction_apply_publication_slot( array(), generate_xoso_prediction_publication_slot(
		$region,
		$requested_date
	) );
	foreach ( $data as $key => $value ) {
		$prepared_post->{$key} = $value;
	}
	return $prepared_post;
}
add_filter( 'rest_pre_insert_post', 'generate_xoso_schedule_prediction_rest_post', 25, 2 );

function generate_xoso_update_prediction_target_date( $post_id ) {
	$post = get_post( $post_id );
	if (
		! $post || 'post' !== $post->post_type || ! in_array( $post->post_status, array( 'publish', 'future' ), true )
	) {
		return;
	}
	$region = generate_xoso_prediction_region_from_categories( wp_get_post_categories( $post_id ) );
	if ( ! $region ) {
		return;
	}
	$timezone = new DateTimeZone( 'Asia/Ho_Chi_Minh' );
	$publication = '0000-00-00 00:00:00' !== $post->post_date_gmt
		? DateTimeImmutable::createFromFormat( '!Y-m-d H:i:s', $post->post_date_gmt, new DateTimeZone( 'UTC' ) )
		: false;
	if ( ! $publication ) {
		$publication = DateTimeImmutable::createFromFormat( '!Y-m-d H:i:s', $post->post_date, wp_timezone() );
	}
	if ( $publication ) {
		update_post_meta( $post_id, '_generate_xoso_prediction_region', $region );
		update_post_meta(
			$post_id,
			'_generate_xoso_prediction_target_date',
			$publication->setTimezone( $timezone )->modify( '+1 day' )->format( 'Y-m-d' )
		);
	}
}

function generate_xoso_prediction_after_insert( $post_id, $post ) {
	if ( ! wp_is_post_revision( $post_id ) && ! wp_is_post_autosave( $post_id ) && $post instanceof WP_Post ) {
		generate_xoso_update_prediction_target_date( $post_id );
		generate_xoso_apply_prediction_post_defaults( $post_id );
	}
}
add_action( 'wp_after_insert_post', 'generate_xoso_prediction_after_insert', 30, 2 );

function generate_xoso_prediction_after_rest_insert( $post ) {
	if ( $post instanceof WP_Post ) {
		generate_xoso_update_prediction_target_date( $post->ID );
		generate_xoso_apply_prediction_post_defaults( $post->ID );
	}
}
add_action( 'rest_after_insert_post', 'generate_xoso_prediction_after_rest_insert', 30, 1 );

function generate_xoso_prediction_author_id() {
	$author_id = absint( get_option( 'generate_xoso_prediction_author_id', 0 ) );
	if ( $author_id && get_user_by( 'id', $author_id ) ) {
		return $author_id;
	}
	$users = get_users( array(
		'role' => 'administrator',
		'number' => 1,
		'fields' => 'ID',
		'orderby' => 'ID',
		'order' => 'ASC'
	) );
	$author_id = $users ? absint( reset( $users ) ) : 0;
	if ( $author_id ) {
		update_option( 'generate_xoso_prediction_author_id', $author_id, false );
	}
	return $author_id;
}

function generate_xoso_prediction_post_copy( $region, $target_date ) {
	$labels = array(
		'xsmn' => array( 'code' => 'XSMN', 'region' => 'miền Nam' ),
		'xsmt' => array( 'code' => 'XSMT', 'region' => 'miền Trung' ),
		'xsmb' => array( 'code' => 'XSMB', 'region' => 'miền Bắc' ),
	);
	$label = $labels[ $region ] ?? $labels['xsmn'];
	$date = generate_xoso_live_date( $target_date );
	return array(
		'title' => 'Dự đoán ' . $label['code'] . ' ngày ' . $date . ' - Soi cầu ' . $label['region'],
		'excerpt' => 'Dự đoán ' . $label['code'] . ' ngày ' . $date
			. ' từ dữ liệu các kỳ gần nhất, gồm bạch thủ, song thủ, dàn số nổi bật và lưu ý tham khảo có trách nhiệm.',
		'code' => $label['code'],
		'region' => $label['region'],
	);
}

function generate_xoso_prediction_existing_targets( $target_dates ) {
	$index = array();
	$ids = get_posts( array(
		'post_type' => 'post',
		'post_status' => array( 'publish', 'future', 'draft', 'pending', 'private' ),
		'posts_per_page' => -1,
		'fields' => 'ids',
		'no_found_rows' => true,
		'orderby' => 'ID',
		'order' => 'DESC',
		'update_post_meta_cache' => true,
		'update_post_term_cache' => true,
		'meta_query' => array( array(
			'key' => '_generate_xoso_prediction_target_date',
			'value' => array_values( array_unique( $target_dates ) ),
			'compare' => 'IN',
		) ),
	) );
	foreach ( $ids as $post_id ) {
		$target = (string) get_post_meta( $post_id, '_generate_xoso_prediction_target_date', true );
		$region = sanitize_key( get_post_meta( $post_id, '_generate_xoso_prediction_region', true ) );
		if ( ! isset( generate_xoso_prediction_publication_slots()[ $region ] ) ) {
			$region = generate_xoso_prediction_region_from_categories( wp_get_post_categories( $post_id ) );
		}
		if ( $region && $target ) {
			$index[ $region . '|' . $target ] = (int) $post_id;
		}
	}
	return $index;
}

const XP_PREDICTION_DAYS = 60;
const XP_PREDICTION_SECONDS = 8;


function generate_xoso_prediction_drop_expired( $post_id ) {
	$target = (string) get_post_meta( $post_id, '_generate_xoso_prediction_target_date', true );
	if (
		'future' === get_post_status( $post_id )
			&& '1' === get_post_meta( $post_id, '_generate_xoso_prediction_managed', true )
			&& $target
			&& $target < generate_xoso_live_clock()->format( 'Y-m-d' )
	) {
		wp_trash_post( $post_id );
	}
}
add_action( 'publish_future_post', 'generate_xoso_prediction_drop_expired', 5 );

function generate_xoso_maybe_backfill_prediction_defaults() {
	if ( '2' === get_option( 'generate_xoso_prediction_defaults_schema' ) ) {
		return;
	}
	$terms = generate_xoso_prediction_category_ids();
	$ids = $terms
		? get_posts( array(
			'post_type' => 'post',
			'post_status' => array( 'publish', 'future', 'draft', 'pending', 'private' ),
			'posts_per_page' => 200,
			'fields' => 'ids',
			'no_found_rows' => true,
			'category__in' => array_values( array_unique( $terms ) ),
		) )
		: array();
	foreach ( $ids as $post_id ) {
		generate_xoso_apply_prediction_post_defaults( $post_id );
	}
	update_option( 'generate_xoso_prediction_defaults_schema', '2', false );
}
add_action( 'init', 'generate_xoso_maybe_backfill_prediction_defaults', 85 );

function generate_xoso_enqueue_prediction_assets() {
	if ( ! generate_xoso_is_prediction_content() ) {
		return;
	}
	wp_enqueue_style(
		'xp-prediction',
		get_stylesheet_directory_uri() . '/assets/css/xoso-prediction.css',
		array( 'xp-layout' ),
		null
	);
}
add_action( 'wp_enqueue_scripts', 'generate_xoso_enqueue_prediction_assets', 40 );

function generate_xoso_prediction_entry_header( $show ) {
	return is_singular( 'post' ) && generate_xoso_is_prediction_content() ? false : $show;
}
add_filter( 'generate_show_entry_header', 'generate_xoso_prediction_entry_header', 40 );

function generate_xoso_prediction_editor_in_lead( $content ) {
	if (
		! is_singular( 'post' )
			|| ! generate_xoso_is_prediction_content()
			|| ! in_the_loop()
			|| ! is_main_query()
			|| false !== strpos( $content, 'xp-kqxs-du-doan-editor' )
	) {
		return $content;
	}
	$author_id = (int) get_post_field( 'post_author', get_the_ID() );
	$author = get_the_author_meta( 'display_name', $author_id );
	if ( ! $author ) {
		return $content;
	}
	$editor = '<span class="xp-kqxs-du-doan-editor"><small>Biên tập</small><strong>' . esc_html( $author )
		. '</strong></span>';
	return preg_replace_callback(
		'/<section\b([^>]*class=(?:"[^"]*xp-kqxs-du-doan-section-lead[^"]*"|\'[^\']*xp-kqxs-du-doan-section-lead[^\']*\')[^>]*)>(.*?)<h2\b([^>]*)>(.*?)<\/h2>/is',
		static function ( $matches ) use ( $editor ) {
			return '<section' . $matches[1] . '>' . $matches[2] . '<h2' . $matches[3]
				. '><span class="xp-kqxs-du-doan-heading-text">' . $matches[4] . '</span></h2>' . $editor;
		},
		$content,
		1
	);
}
add_filter( 'the_content', 'generate_xoso_prediction_editor_in_lead', 25 );

function generate_xoso_prediction_legacy_classes( $content ) {
	if ( false === strpos( $content, 'kqxs-du-doan-' ) ) {
		return $content;
	}
	return preg_replace_callback(
		'/(?<![\w-])kqxs-du-doan-[a-z0-9_-]+/',
		static function ( $m ) { return 'xp-' . preg_replace( '/[-_]+/', '-', $m[0] ); },
		$content
	);
}
add_filter( 'the_content', 'generate_xoso_prediction_legacy_classes', 1 );

function generate_xoso_prediction_unified_sections( $content ) {
	if (
		! is_singular( 'post' )
			|| ! generate_xoso_is_prediction_content()
			|| ! in_the_loop()
			|| ! is_main_query()
			|| false === strpos( $content, 'xp-kqxs-du-doan-article' )
	) {
		return $content;
	}
	$slots = array(
		'lead' => array( 'tag' => 'h2', 'title' => '' ),
		'picks' => array( 'tag' => 'h3', 'title' => 'Bộ số tham khảo hôm nay' ),
		'history' => array( 'tag' => 'h3', 'title' => 'Kết quả kỳ gần nhất' ),
		'stats' => array( 'tag' => 'h3', 'title' => 'Thống kê tần suất 30 kỳ' ),
		'stations' => array( 'tag' => 'h3', 'title' => '' ),
		'trends' => array( 'tag' => 'h3', 'title' => 'Xu hướng đầu – đuôi' ),
		'responsible' => array( 'tag' => 'h3', 'title' => 'Nguyên tắc tham khảo có trách nhiệm' ),
	);
	$index = 0;
	$content = preg_replace_callback(
		'/<section\b([^>]*)>(.*?)<\/section>/is',
		static function ( $matches ) use ( $slots, &$index ) {
			$keys = array_keys( $slots );
			if ( ! isset( $keys[ $index ] ) || false === strpos( $matches[1], 'xp-kqxs-du-doan-section' ) ) {
				return $matches[0];
			}
			$slot = $keys[ $index++ ];
			$attributes = $matches[1];
			$slot_class = 'xp-kqxs-du-doan-section-' . $slot;
			if ( preg_match( '/\bclass=(["\'])(.*?)\1/is', $attributes ) ) {
				$attributes = preg_replace_callback(
					'/\bclass=(["\'])(.*?)\1/is',
					static function ( $class_match ) use ( $slot_class ) {
						$classes = array_values( array_unique( preg_split( '/\s+/', trim( $class_match[2] . ' ' . $slot_class ) ) ) );
						return 'class=' . $class_match[1] . implode( ' ', $classes ) . $class_match[1];
					},
					$attributes,
					1
				);
			} else {
				$attributes .= ' class="xp-kqxs-du-doan-section ' . $slot_class . '"';
			}
			$body = $matches[2];
			$config = $slots[ $slot ];
			if ( $config['title'] ) {
				$tag = $config['tag'];
				$body = preg_replace(
					'/<' . $tag . '\b([^>]*)>.*?<\/' . $tag . '>/is',
					'<' . $tag . '$1>' . esc_html( $config['title'] ) . '</' . $tag . '>',
					$body,
					1
				);
			}
			return '<section' . $attributes . '>' . $body . '</section>';
		},
		$content
	);
	return preg_replace(
		'/<div\b([^>]*class=(["\'])[^"\']*xp-kqxs-du-doan-article[^"\']*\2[^>]*)>/i',
		'<div$1 data-prediction-template="unified">',
		$content,
		1
	);
}
add_filter( 'the_content', 'generate_xoso_prediction_unified_sections', 30 );

function generate_xoso_prediction_native_toc( $content ) {
	if ( false !== strpos( $content, 'xp-prediction-toc' ) ) {
		return $content;
	}
	if (
		! preg_match(
			'/<div\b[^>]*class=(["\'])[^"\']*\bxp-kqxs-du-doan-article\b[^"\']*\1[^>]*>/i',
			$content,
			$article_match,
			PREG_OFFSET_CAPTURE
		)
	) {
		return $content;
	}

	$article_offset = (int) $article_match[0][1];
	$before = substr( $content, 0, $article_offset );
	$article = substr( $content, $article_offset );
	$entries = array();
	$used_ids = array();
	$counter = 0;
	$article = preg_replace_callback(
		'/<h([23])\b([^>]*)>(.*?)<\/h\1>/is',
		static function ( $matches ) use ( &$entries, &$used_ids, &$counter ) {
			$label = trim( preg_replace(
				'/\s+/u',
				' ',
				wp_strip_all_tags( html_entity_decode( $matches[3], ENT_QUOTES, get_bloginfo( 'charset' ) ) )
			) );
			if ( '' === $label ) {
				return $matches[0];
			}

			++$counter;
			$attributes = $matches[2];
			$id = '';
			if ( preg_match( '/\bid=(["\'])(.*?)\1/i', $attributes, $id_match ) ) {
				$id = sanitize_title( $id_match[2] );
			}
			$base = $id ?: 'du-doan-' . sanitize_title( $label );
			if ( 'du-doan-' === $base ) {
				$base .= $counter;
			}
			$id = $base;
			$suffix = 2;
			while ( isset( $used_ids[ $id ] ) ) {
				$id = $base . '-' . $suffix++;
			}
			$used_ids[ $id ] = true;
			if ( preg_match( '/\bid=(["\'])(.*?)\1/i', $attributes ) ) {
				$attributes = preg_replace( '/\bid=(["\'])(.*?)\1/i', 'id="' . esc_attr( $id ) . '"', $attributes, 1 );
			} else {
				$attributes = rtrim( $attributes ) . ' id="' . esc_attr( $id ) . '"';
			}
			$entries[] = array( 'level' => (int) $matches[1], 'id' => $id, 'label' => $label );
			return '<h' . $matches[1] . $attributes . '>' . $matches[3] . '</h' . $matches[1] . '>';
		},
		$article
	);
	if ( ! is_string( $article ) || count( $entries ) < 2 ) {
		return $content;
	}

	$toc = '<nav class="xp-prediction-toc" aria-label="Mục lục bài viết"><strong class="xp-prediction-toc-title">Mục lục bài viết</strong><ol>';
	foreach ( $entries as $entry ) {
		$toc .= '<li class="xp-prediction-toc-level-' . (int) $entry['level'] . '"><a href="#'
			. esc_attr( $entry['id'] ) . '">' . esc_html( $entry['label'] ) . '</a></li>';
	}
	$toc .= '</ol></nav>';
	return $before . $toc . $article;
}

function generate_xoso_prediction_move_toc_outside_article( $content ) {
	if (
		! is_singular( 'post' )
			|| ! generate_xoso_is_prediction_content()
			|| ! in_the_loop()
			|| ! is_main_query()
			|| false === strpos( $content, 'xp-kqxs-du-doan-article' )
	) {
		return $content;
	}
	if ( false === strpos( $content, 'ez-toc-container' ) ) {
		return generate_xoso_prediction_native_toc( $content );
	}

	if (
		! preg_match(
			'/<div\b[^>]*id=(["\'])ez-toc-container\1[^>]*>.*?<\/nav>\s*<\/div>/is',
			$content,
			$match,
			PREG_OFFSET_CAPTURE
		)
	) {
		return $content;
	}
	$toc = $match[0][0];
	$content = substr_replace( $content, '', $match[0][1], strlen( $toc ) );
	$updated = preg_replace(
		'/(<div\b[^>]*class=(["\'])[^"\']*xp-kqxs-du-doan-article[^"\']*\2[^>]*>)/i',
		$toc . '$1',
		$content,
		1
	);
	return $updated ?: $content;
}
add_filter( 'the_content', 'generate_xoso_prediction_move_toc_outside_article', 999 );

function generate_xoso_prediction_loto( $groups ) {
	$numbers = array();
	foreach ( (array) $groups as $values ) {
		foreach ( (array) $values as $value ) {
			$digits = preg_replace( '/\D+/', '', (string) $value );
			if ( '' !== $digits ) {
				$numbers[] = substr( str_pad( $digits, 2, '0', STR_PAD_LEFT ), -2 );
			}
		}
	}
	return $numbers;
}

function generate_xoso_prediction_analysis( $items, $limit = 15 ) {
	$items = array_values( array_filter( (array) $items, 'is_array' ) );
	usort( $items, static function ( $a, $b ) {
		return strcmp( (string) ( $b['d'] ?? '' ), (string) ( $a['d'] ?? '' ) );
	} );
	$items = array_slice( $items, 0, $limit );
	$score = array_fill_keys(
		array_map(
			static function ( $number ) { return str_pad( (string) $number, 2, '0', STR_PAD_LEFT ); },
			range( 0, 99 )
		),
		0
	);
	$last_seen = array();
	$db_tails = array();
	foreach ( $items as $index => $item ) {
		$weight = max( 1, $limit - $index );
		foreach ( generate_xoso_prediction_loto( $item['g'] ?? array() ) as $number ) {
			$score[ $number ] += $weight;
			if ( ! isset( $last_seen[ $number ] ) ) {
				$last_seen[ $number ] = $index;
			}
		}
		$db = (array) ( $item['g']['db'] ?? array() );
		if ( $db ) {
			$db_tails[] = substr(
				str_pad( preg_replace( '/\D+/', '', (string) reset( $db ) ), 2, '0', STR_PAD_LEFT ),
				-2
			);
		}
	}
	arsort( $score );
	$ranked = array_keys( array_filter( $score ) );
	arsort( $last_seen );
	return array(
		'items' => $items,
		'bach_thu' => $ranked[0] ?? '--',
		'song_thu' => array_slice( $ranked, 1, 2 ),
		'dan_noi' => array_slice( $ranked, 0, 10 ),
		'lo_gan' => array_slice( array_keys( $last_seen ), 0, 10 ),
		'db_tails' => $db_tails,
	);
}

function generate_xoso_prediction_number_list( $numbers, $featured = false ) {
	echo '<div class="xp-prediction-numbers' . ( $featured ? ' xp-is-featured' : '' ) . '">';
	foreach ( (array) $numbers as $number ) {
		echo '<strong>' . esc_html( $number ) . '</strong>';
	}
	echo '</div>';
}

function generate_xoso_prediction_region_items( $region, $archive, $target_date ) {
	$normalized = array();
	foreach ( (array) ( $archive['items'] ?? array() ) as $item ) {
		$date = (string) ( $item['d'] ?? '' );
		if ( ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $date ) || $date >= $target_date ) {
			continue;
		}
		if ( 'xsmb' === $region ) {
			$groups = isset( $item['pr'] ) && is_array( $item['pr'] ) ? $item['pr'] : array();
		} else {
			$groups = array();
			foreach ( (array) ( $item['ps'] ?? array() ) as $province ) {
				foreach ( (array) ( $province['g'] ?? array() ) as $prize => $numbers ) {
					$groups[ $prize ] = array_merge( (array) ( $groups[ $prize ] ?? array() ), (array) $numbers );
				}
			}
		}
		if ( $groups ) {
			$normalized[] = array( 'd' => $date, 'g' => $groups );
		}
	}
	return $normalized;
}

function generate_xoso_prediction_inline_numbers_html( $numbers, $featured = false ) {
	$numbers = array_values( array_filter(
		(array) $numbers,
		static function ( $number ) { return '' !== trim( (string) $number ); }
	) );
	if ( ! $numbers ) {
		$numbers = array( '--' );
	}
	$html = '';
	foreach ( $numbers as $number ) {
		$html .= '<strong class="xp-prediction-pick-number' . ( $featured ? ' xp-is-featured' : '' ) . '">'
			. esc_html( $number ) . '</strong>';
	}
	return $html;
}

function generate_xoso_prediction_stat_summary( $items, $limit = 30 ) {
	$items = array_slice( array_values( array_filter( (array) $items, 'is_array' ) ), 0, $limit );
	$counts = array_fill_keys(
		array_map(
			static function ( $number ) { return str_pad( (string) $number, 2, '0', STR_PAD_LEFT ); },
			range( 0, 99 )
		),
		0
	);
	$gaps = array_fill_keys( array_keys( $counts ), count( $items ) );
	$head_counts = array_fill( 0, 10, 0 );
	$tail_counts = array_fill( 0, 10, 0 );
	foreach ( $items as $index => $item ) {
		foreach ( generate_xoso_prediction_loto( $item['g'] ?? array() ) as $number ) {
			$number = str_pad( (string) $number, 2, '0', STR_PAD_LEFT );
			++$counts[ $number ];
			++$head_counts[ (int) substr( $number, 0, 1 ) ];
			++$tail_counts[ (int) substr( $number, -1 ) ];
			if ( count( $items ) === $gaps[ $number ] ) {
				$gaps[ $number ] = $index;
			}
		}
	}
	$frequency = $counts;
	arsort( $frequency );
	arsort( $gaps );
	$heads = $head_counts;
	$tails = $tail_counts;
	arsort( $heads );
	arsort( $tails );
	return array(
		'counts' => $counts,
		'hot' => array_slice( array_keys( $frequency ), 0, 10 ),
		'gan' => array_slice( array_keys( $gaps ), 0, 10 ),
		'gaps' => $gaps,
		'head_counts' => $head_counts,
		'tail_counts' => $tail_counts,
		'top_heads' => array_slice( array_keys( $heads ), 0, 3 ),
		'top_tails' => array_slice( array_keys( $tails ), 0, 3 ),
	);
}

function generate_xoso_prediction_province_analyses( $region, $archive, $target_date ) {
	if ( 'xsmb' === $region ) {
		return array();
	}
	$target = DateTimeImmutable::createFromFormat( '!Y-m-d', $target_date, new DateTimeZone( 'Asia/Ho_Chi_Minh' ) );
	if ( ! $target ) {
		return array();
	}
	$raw = array_values( array_filter(
		(array) ( $archive['items'] ?? array() ),
		static function ( $item ) use ( $target_date ) {
			return ! empty( $item['ps'] ) && (string) ( $item['d'] ?? '' ) < $target_date;
		}
	) );
	usort( $raw, static function ( $a, $b ) {
		return strcmp( (string) ( $b['d'] ?? '' ), (string) ( $a['d'] ?? '' ) );
	} );
	$wanted = array();
	foreach ( $raw as $item ) {
		$date = DateTimeImmutable::createFromFormat(
			'!Y-m-d',
			(string) ( $item['d'] ?? '' ),
			new DateTimeZone( 'Asia/Ho_Chi_Minh' )
		);
		if ( $date && $date->format( 'N' ) === $target->format( 'N' ) ) {
			foreach ( (array) $item['ps'] as $province ) {
				$slug = sanitize_title( $province['i'] ?? '' );
				if ( $slug ) {
					$wanted[ $slug ] = true;
				}
			}
			break;
		}
	}
	$output = array();
	foreach ( array_keys( $wanted ) as $slug ) {
		$items = array();
		foreach ( $raw as $item ) {
			foreach ( (array) $item['ps'] as $province ) {
				if ( $slug === sanitize_title( $province['i'] ?? '' ) && ! empty( $province['g'] ) ) {
					$items[] = array( 'd' => (string) $item['d'], 'g' => (array) $province['g'] );
					break;
				}
			}
			if ( count( $items ) >= 30 ) {
				break;
			}
		}
		if ( $items ) {
			$output[] = array(
				'slug' => $slug,
				'label' => generate_xoso_live_place_label( $slug ),
				'analysis' => generate_xoso_prediction_analysis( $items, 30 ),
				'summary' => generate_xoso_prediction_stat_summary( $items, 30 ),
			);
		}
	}
	return $output;
}

function generate_xoso_prediction_ranked_labels( $numbers, $values, $suffix ) {
	$labels = array();
	foreach ( (array) $numbers as $number ) {
		$labels[] = $number . ' (' . (int) ( $values[ $number ] ?? 0 ) . ' ' . $suffix . ')';
	}
	return $labels;
}

function generate_xoso_prediction_auto_shortcode( $atts ) {
	$atts = shortcode_atts( array( 'region' => '', 'date' => '' ), $atts, 'xoso_prediction_auto' );
	$region = sanitize_key( $atts['region'] );
	$date = sanitize_text_field( $atts['date'] );
	if (
		! isset( generate_xoso_prediction_publication_slots()[ $region ] )
			|| ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $date )
	) {
		return '';
	}
	$copy = generate_xoso_prediction_post_copy( $region, $date );
	if ( ! is_singular( 'post' ) ) {
		return '<p>' . esc_html( $copy['excerpt'] ) . '</p>';
	}
	$result = generate_xoso_get_region_archive( $region );
	$archive = is_wp_error( $result ) ? array() : $result['data'];
	$analysis = generate_xoso_prediction_analysis(
		generate_xoso_prediction_region_items( $region, $archive, $date ),
		30
	);
	$items = $analysis['items'];
	$latest = $items[0] ?? array();
	$summary = generate_xoso_prediction_stat_summary( $items, 30 );
	$province_analyses = generate_xoso_prediction_province_analyses( $region, $archive, $date );
	$numbers = array_merge( array( $analysis['bach_thu'] ), $analysis['song_thu'] );
	$slot = generate_xoso_prediction_publication_slots()[ $region ];
	$hour = sprintf( '%02d:00', (int) floor( $slot['minutes'] / 60 ) );
	$region_url = generate_xoso_page_link( generate_xoso_region_archive_configs()[ $region ]['page_path'] );
	$category_url = generate_xoso_category_link( $slot['category'] );
	$latest_date = ! empty( $latest['d'] ) ? generate_xoso_live_date( $latest['d'] ) : 'đang cập nhật';
	$latest_db = implode( ', ', (array) ( $latest['g']['db'] ?? array() ) );
	$latest_db = $latest_db ?: '—';
	$latest_loto = array_count_values( generate_xoso_prediction_loto( $latest['g'] ?? array() ) );
	arsort( $latest_loto );
	$repeated = array();
	foreach ( $latest_loto as $number => $count ) {
		if ( $count > 1 ) {
			$repeated[] = $number . ' (' . $count . ' nháy)';
		}
		if ( count( $repeated ) >= 8 ) {
			break;
		}
	}
	$hot_labels = generate_xoso_prediction_ranked_labels(
		array_slice( $summary['hot'], 0, 5 ),
		$summary['counts'],
		'lần'
	);
	$gan_labels = generate_xoso_prediction_ranked_labels( array_slice( $summary['gan'], 0, 5 ), $summary['gaps'], 'kỳ' );
	$head_labels = generate_xoso_prediction_ranked_labels( $summary['top_heads'], $summary['head_counts'], 'lần' );
	$tail_labels = generate_xoso_prediction_ranked_labels( $summary['top_tails'], $summary['tail_counts'], 'lần' );
	$province_links = array();
	foreach ( $province_analyses as $province ) {
		$province_label = trim( (string) ( $province['label'] ?? '' ) );
		$province_slug = sanitize_key( $province['slug'] ?? '' );
		if ( ! $province_label || ! $province_slug ) {
			continue;
		}
		$province_links[] = '<a href="' . esc_url( generate_xoso_province_url( $region, $province_slug ) ) . '" title="'
			. esc_attr( 'Kết quả xổ số ' . $province_label . ' ngày ' . generate_xoso_live_date( $date ) ) . '">xổ số '
			. esc_html( $province_label ) . '</a>';
	}
	if ( count( $province_links ) > 1 ) {
		$last_province_link = array_pop( $province_links );
		$province_links_text = implode( ', ', $province_links ) . ' và ' . $last_province_link;
	} else {
		$province_links_text = $province_links[0] ?? '';
	}
	$ranked = array_values( array_filter(
		(array) $analysis['dan_noi'],
		static function ( $number ) { return preg_match( '/^\d{2}$/', (string) $number ); }
	) );
	$even_count = 0;
	foreach ( $ranked as $number ) {
		$number = str_pad( (string) $number, 2, '0', STR_PAD_LEFT );
		if ( 0 === ( (int) $number % 2 ) ) {
			++$even_count;
		}
	}
	$odd_count = count( $ranked ) - $even_count;
	ob_start();
	?>
	<div class="xp-kqxs-du-doan-article">
		<section class="xp-kqxs-du-doan-section xp-kqxs-du-doan-section-lead">
			<h2><?php echo esc_html( $copy['title'] ); ?></h2>
			<p>Dự đoán <?php echo esc_html( $copy['code'] ); ?> ngày <?php echo esc_html( generate_xoso_live_date( $date ) ); ?> được lập lúc <?php echo esc_html( $hour ); ?> (GMT+7) từ <?php echo esc_html( count( $items ) ); ?> kỳ đã công bố; dữ liệu mới nhất là ngày <strong><?php echo esc_html( $latest_date ); ?></strong>. Bài viết đối chiếu bảng giải, tần suất loto, khoảng cách chưa về và nhịp đầu – đuôi. Xem <a href="<?php echo esc_url( $region_url ); ?>">kết quả <?php echo esc_html( $copy['code'] ); ?></a>.</p>
			<?php if ( $province_links_text ) : ?><p class="xp-prediction-station-intro">Lịch xổ số <?php echo esc_html( $copy['region'] ); ?> ngày <?php echo esc_html( generate_xoso_live_date( $date ) ); ?> gồm <?php echo $province_links_text; ?>.</p><?php endif; ?>
		</section>
		<section class="xp-kqxs-du-doan-section">
			<h3>Bộ số tham khảo hôm nay</h3>
			<ul class="xp-prediction-picks">
				<li class="xp-is-primary"><small>Bạch thủ</small><?php echo generate_xoso_prediction_inline_numbers_html( array( $analysis['bach_thu'] ), true ); ?></li>
				<li><small>Song thủ</small><?php echo generate_xoso_prediction_inline_numbers_html( $analysis['song_thu'], true ); ?></li>
				<li class="xp-is-wide"><small>Dàn 10 số tham khảo</small><?php echo generate_xoso_prediction_inline_numbers_html( $analysis['dan_noi'] ); ?></li>
			</ul>
		</section>
		<section class="xp-kqxs-du-doan-section">
			<h3>Kết quả kỳ gần nhất</h3>
			<p>Kỳ ngày <strong><?php echo esc_html( $latest_date ); ?></strong> có giải đặc biệt <strong><?php echo esc_html( $latest_db ); ?></strong>. Những loto xuất hiện từ hai lần trong cùng bảng là <strong><?php echo esc_html( $repeated ? implode( ' · ', $repeated ) : 'không có số lặp đáng kể' ); ?></strong>.</p>
			<p>Mười đuôi đặc biệt gần nhất: <?php echo esc_html( $analysis['db_tails'] ? implode( ' · ', array_slice( $analysis['db_tails'], 0, 10 ) ) : 'đang cập nhật' ); ?>.</p>
		</section>
		<section class="xp-kqxs-du-doan-section">
			<h3>Thống kê tần suất 30 kỳ</h3>
			<ul class="xp-prediction-stat-lines">
				<li><span>Xuất hiện nhiều</span><strong><?php echo esc_html( implode( ' · ', $hot_labels ) ); ?></strong></li>
				<li><span>Lâu chưa xuất hiện</span><strong><?php echo esc_html( implode( ' · ', $gan_labels ) ); ?></strong></li>
			</ul>
		</section>
		<section class="xp-kqxs-du-doan-section">
			<h3><?php echo esc_html( $province_analyses ? 'Phân tích theo từng đài' : 'Nhận định theo dữ liệu' ); ?></h3>
			<?php if ( $province_analyses ) : ?>
			<ul class="xp-prediction-stations">
				<?php foreach ( $province_analyses as $province ) : ?>
					<li>
						<h4><small>Đài xổ số</small><?php echo esc_html( $province['label'] ); ?></h4>
						<dl>
							<dt>Bạch thủ</dt><dd><?php echo generate_xoso_prediction_inline_numbers_html( array( $province['analysis']['bach_thu'] ?? '—' ), true ); ?></dd>
							<dt>Song thủ</dt><dd><?php echo generate_xoso_prediction_inline_numbers_html( $province['analysis']['song_thu'] ?? array() ); ?></dd>
							<dt>Top 5 tần suất</dt><dd><?php echo generate_xoso_prediction_inline_numbers_html( array_slice( (array) ( $province['summary']['hot'] ?? array() ), 0, 5 ) ); ?></dd>
						</dl>
					</li>
				<?php endforeach; ?>
			</ul>
			<?php else : ?>
			<p>Nhóm có điểm tổng hợp tốt là <strong><?php echo esc_html( implode( ' – ', array_filter( $numbers, static function ( $number ) { return '--' !== $number; } ) ) ?: 'đang cập nhật' ); ?></strong>. Bạch thủ là số đứng đầu điểm trọng số; song thủ là hai số kế tiếp sau khi đối chiếu tần suất và độ mới của dữ liệu.</p>
			<?php endif; ?>
		</section>
		<section class="xp-kqxs-du-doan-section">
			<h3>Xu hướng đầu – đuôi</h3>
			<p>Trong <?php echo esc_html( count( $items ) ); ?> kỳ, ba đầu có tần suất cao nhất là <strong><?php echo esc_html( implode( ' · ', $head_labels ) ); ?></strong>; ba đuôi nổi bật là <strong><?php echo esc_html( implode( ' · ', $tail_labels ) ); ?></strong>. Dàn 10 số gồm <strong><?php echo esc_html( $even_count ); ?> số chẵn</strong> và <strong><?php echo esc_html( $odd_count ); ?> số lẻ</strong>, giúp nhìn nhanh độ cân bằng trước khi đối chiếu biểu đồ.</p>
		</section>
		<section class="xp-kqxs-du-doan-section">
			<h3>Nguyên tắc tham khảo có trách nhiệm</h3>
			<p>Mỗi lần xuất hiện được cộng điểm, kỳ mới có trọng số cao hơn kỳ cũ; khoảng cách chưa về, nhịp giải đặc biệt và độ phân tán đầu – đuôi được dùng để tránh chọn số một chiều. Xem thêm bài cùng miền tại <a href="<?php echo esc_url( $category_url ); ?>"><?php echo esc_html( $copy['code'] ); ?></a>.</p>
			<p>Chỉ nên xem dự đoán như một bản tổng hợp dữ liệu. Không vay mượn, không tăng mức tham gia để bù kết quả trước đó và nên đặt giới hạn ngân sách cố định.</p>
		</section>
	</div>
	<?php
	return (string) ob_get_clean();
}
add_shortcode( 'xoso_prediction_auto', 'generate_xoso_prediction_auto_shortcode' );

function generate_xoso_prediction_target_date( $region, $province, $clock = null ) {
	$clock = $clock instanceof DateTimeImmutable
		? $clock->setTimezone( new DateTimeZone( 'Asia/Ho_Chi_Minh' ) )
		: generate_xoso_live_clock();
	$active = function_exists( 'generate_xoso_schedule_target_clock' )
		? generate_xoso_schedule_target_clock( $clock )
		: $clock;
	$schedule = function_exists( 'generate_xoso_trial_schedule' ) ? generate_xoso_trial_schedule() : array();
	if ( empty( $schedule[ $region ] ) ) {
		return $clock->format( 'Y-m-d' );
	}
	for ( $offset = 0; $offset <= 7; ++$offset ) {
		$candidate = $active->modify( '+' . $offset . ' days' );
		$weekday = (int) $candidate->format( 'w' );
		if ( ! in_array( $province, (array) ( $schedule[ $region ][ $weekday ] ?? array() ), true ) ) {
			continue;
		}
		return $candidate->format( 'Y-m-d' );
	}
	return $active->modify( '+7 days' )->format( 'Y-m-d' );
}

function generate_xoso_render_province_prediction( $region, $province, $label, $archive ) {
	$analysis = generate_xoso_prediction_analysis( $archive['items'] ?? array() );
	$code = strtoupper( generate_xoso_province_codes()[ $province ] ?? 'XS' );
	$latest = $analysis['items'][0] ?? array();
	$song_thu = $analysis['song_thu'] ?: array( '--', '--' );
	$target_date = generate_xoso_prediction_target_date( $region, $province );
	$target_weekday = generate_xoso_live_weekday( $target_date );
	?>
	<section class="xp-prediction-dashboard">
		<header class="xp-prediction-hero">
			<div><small>PHÂN TÍCH <?php echo esc_html( count( $analysis['items'] ) ); ?> KỲ GẦN NHẤT</small><h2>Dự đoán <?php echo esc_html( $code ); ?> - <?php echo esc_html( $label ); ?></h2><p>Tổng hợp tần suất loto, khoảng cách xuất hiện và kết quả gần nhất. Dữ liệu chỉ dùng để tham khảo.</p></div>
			<time><small><?php echo esc_html( $target_weekday['label'] ); ?></small><?php echo esc_html( generate_xoso_live_date( $target_date ) ); ?></time>
		</header>
		<div class="xp-prediction-primary">
			<article><span>Bạch thủ tham khảo</span><?php generate_xoso_prediction_number_list( array( $analysis['bach_thu'] ), true ); ?></article>
			<article><span>Song thủ nổi bật</span><?php generate_xoso_prediction_number_list( $song_thu, true ); ?></article>
			<article><span>Kỳ dữ liệu mới nhất</span><strong class="xp-prediction-latest"><?php echo esc_html( generate_xoso_live_date( $latest['d'] ?? '' ) ); ?></strong><small>ĐB: <?php echo esc_html( implode( ', ', (array) ( $latest['g']['db'] ?? array() ) ) ); ?></small></article>
		</div>
		<div class="xp-prediction-groups">
			<section><h3>Dàn 10 số có điểm cao</h3><p>Ưu tiên theo tần suất có trọng số, kỳ mới được tính điểm cao hơn.</p><?php generate_xoso_prediction_number_list( $analysis['dan_noi'] ); ?></section>
			<section><h3>Nhóm lâu chưa xuất hiện</h3><p>Sắp xếp theo khoảng cách kỳ trong chính dữ liệu của tỉnh.</p><?php generate_xoso_prediction_number_list( $analysis['lo_gan'] ); ?></section>
			<section><h3>Đuôi đặc biệt gần đây</h3><p>Chuỗi hai số cuối giải đặc biệt để đối chiếu nhịp.</p><?php generate_xoso_prediction_number_list( array_slice( $analysis['db_tails'], 0, 10 ) ); ?></section>
		</div>
		<section class="xp-prediction-history"><h3>Đối chiếu kết quả <?php echo esc_html( $label ); ?> gần nhất</h3><div class="xp-prediction-table-wrap"><table><thead><tr><th>Kỳ</th><th>Giải đặc biệt</th><th>Giải nhất</th><th>Đuôi ĐB</th><th>Loto mẫu</th></tr></thead><tbody>
		<?php
		foreach ( array_slice( $analysis['items'], 0, 10 ) as $item ) :
			$db = implode( ', ', (array) ( $item['g']['db'] ?? array() ) );
			?>
			<tr><td><?php echo esc_html( generate_xoso_live_date( $item['d'] ?? '' ) ); ?></td><td><strong><?php echo esc_html( $db ); ?></strong></td><td><?php echo esc_html( implode( ', ', (array) ( $item['g']['g1'] ?? array() ) ) ); ?></td><td><?php echo esc_html( substr( preg_replace( '/\D+/', '', $db ), -2 ) ); ?></td><td><?php echo esc_html( implode( ', ', array_slice( generate_xoso_prediction_loto( $item['g'] ?? array() ), 0, 8 ) ) ); ?></td></tr>
		<?php endforeach; ?>
		</tbody></table></div></section>
		<footer class="xp-prediction-note"><strong>Lưu ý:</strong> Các bộ số được tính tự động từ dữ liệu quá khứ, không phải cam kết kết quả trúng thưởng.</footer>
	</section>
	<?php
}
