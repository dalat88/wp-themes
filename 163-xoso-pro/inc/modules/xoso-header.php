<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function generate_xoso_weekday_label( $weekday ) {
	$labels = array(
		'thu-2' => 'Thứ 2',
		'thu-3' => 'Thứ 3',
		'thu-4' => 'Thứ 4',
		'thu-5' => 'Thứ 5',
		'thu-6' => 'Thứ 6',
		'thu-7' => 'Thứ 7',
		'chu-nhat' => 'Chủ nhật',
	);

	return isset( $labels[ $weekday ] ) ? $labels[ $weekday ] : '';
}

function generate_xoso_current_route_title() {
	$result_book = sanitize_key( get_query_var( 'xoso_result_book' ) );
	if ( in_array( $result_book, array( 'xsmb', 'xsmn', 'xsmt' ), true ) ) {
		return strtoupper( $result_book ) . ' ' . ( get_query_var( 'xu_period' ) ?: 30 ) . ' kỳ';
	}

	$vietlott_game = sanitize_key( get_query_var( 'xoso_vietlott_game' ) );
	if (
		$vietlott_game
			&& function_exists( 'generate_xoso_vietlott_route_configs' )
			&& isset( generate_xoso_vietlott_route_configs()[ $vietlott_game ] )
	) {
		return generate_xoso_vietlott_route_configs()[ $vietlott_game ]['label']
			. ( get_query_var( 'xu_draw' ) ? ' kỳ ' . strtok( (string) get_query_var( 'xu_draw' ), '-' ) : '' );
	}

	$trial = sanitize_key( get_query_var( 'xoso_trial' ) );
	if ( $trial && function_exists( 'generate_xoso_trial_routes' ) && isset( generate_xoso_trial_routes()[ $trial ] ) ) {
		return generate_xoso_trial_routes()[ $trial ]['label'];
	}

	$cau_tool = sanitize_key( get_query_var( 'xoso_cau_tool' ) );
	if (
		$cau_tool
			&& function_exists( 'generate_xoso_cau_tool_types' )
			&& isset( generate_xoso_cau_tool_types()[ $cau_tool ] )
	) {
		return generate_xoso_cau_tool_types()[ $cau_tool ]['label'];
	}

	$stats = sanitize_key( get_query_var( 'xoso_stats' ) );
	if ( $stats && function_exists( 'generate_xoso_stats_types' ) && isset( generate_xoso_stats_types()[ $stats ] ) ) {
		return generate_xoso_stats_types()[ $stats ]['label'];
	}

	$region = get_query_var( 'xoso_region' );
	$weekday = generate_xoso_weekday_label( get_query_var( 'xoso_weekday' ) );
	$regions = generate_xoso_regions();

	if ( $weekday && isset( $regions[ $region ] ) ) {
		return 'Kết quả xổ số ' . $regions[ $region ]['label'] . ' ' . $weekday;
	}

	$view = get_query_var( 'xoso_view' );
	$province = get_query_var( 'xoso_province' );
	$provinces = function_exists( 'generate_xoso_provinces' ) ? generate_xoso_provinces() : array();
	$label = isset( $provinces[ $region ][ $province ] ) ? $provinces[ $region ][ $province ] : '';

	if ( $label ) {
		$titles = array(
			'province' => 'Xổ số ' . $label . ' hôm nay',
			'du-doan' => 'Dự đoán xổ số ' . $label,
			'quay-thu' => 'Quay thử xổ số ' . $label,
			'lo-gan' => 'Lô gan ' . $label,
		);
		return isset( $titles[ $view ] ) ? $titles[ $view ] : '';
	}

	return '';
}

function generate_xoso_weekday_document_title( $parts ) {
	if ( defined( 'RANK_MATH_VERSION' ) || defined( 'WPSEO_VERSION' ) ) {
		return $parts;
	}
	$route_title = generate_xoso_current_route_title();

	if ( $route_title ) {
		$parts['title'] = $route_title;
	}

	return $parts;
}
add_filter( 'document_title_parts', 'generate_xoso_weekday_document_title' );

function generate_xoso_route_canonical( $canonical ) {
	$region = get_query_var( 'xoso_region' );
	$weekday = get_query_var( 'xoso_weekday' );

	if ( isset( generate_xoso_regions()[ $region ] ) && generate_xoso_weekday_label( $weekday ) ) {
		return home_url( '/' . $region . '/xo-so-' . $weekday . '/' );
	}

	$view = get_query_var( 'xoso_view' );
	$province = get_query_var( 'xoso_province' );
	if ( $view && $province && function_exists( 'generate_xoso_province_url' ) ) {
		return generate_xoso_province_url( $region, $province, 'province' === $view ? 'result' : $view );
	}

	return $canonical;
}

function generate_xoso_quick_route_link_attributes( $atts, $item, $args ) {
	if (
		get_query_var( 'xoso_weekday' )
			&& isset( $args->theme_location )
			&& xp_menu_location( 'top' ) === $args->theme_location
	) {
		unset( $atts['aria-current'] );
	}

	return $atts;
}
add_filter( 'nav_menu_link_attributes', 'generate_xoso_quick_route_link_attributes', 20, 3 );

function generate_xoso_today_label() {
	$days = array( 'Chủ nhật', 'Thứ 2', 'Thứ 3', 'Thứ 4', 'Thứ 5', 'Thứ 6', 'Thứ 7' );
	$now = current_datetime();

	return sprintf( 'Hôm nay %1$s, ngày %2$s', $days[ (int) $now->format( 'w' ) ], $now->format( 'd/m/Y' ) );
}

function generate_xoso_header_title() {
	if ( xp_is_account_page() ) {
		return 'Tài khoản của tôi';
	}
	if ( class_exists( 'Xoso_URLs' ) && Xoso_URLs::route_title() ) {
		return Xoso_URLs::route_title();
	}
	if ( is_front_page() && function_exists( 'xoso_pro_selected_day' ) && ( $date = xoso_pro_selected_day() ) ) {
		return 'Kết quả xổ số ngày ' . generate_xoso_live_date( $date );
	}
	$route_title = generate_xoso_current_route_title();

	if ( $route_title ) {
		return $route_title;
	}

	if ( is_front_page() ) {
		return 'KQXS 3 miền - Trực tiếp kết quả xổ số hôm nay';
	}

	if ( function_exists( 'generate_xoso_current_utility' ) && ( $utility = generate_xoso_current_utility() ) ) {
		$routes = generate_xoso_utility_routes();
		if ( isset( $routes[ $utility ]['label'] ) ) {
			return $routes[ $utility ]['label'];
		}
	}

	if ( is_singular() ) {
		return get_the_title();
	}

	if ( is_author() ) {
		$author = get_queried_object();
		$name = $author instanceof WP_User ? $author->display_name : get_the_author();
		return $name ? 'Tác giả: ' . $name : 'Tác giả';
	}

	if ( is_category() || is_tag() || is_tax() ) {
		$term = get_queried_object();
		if ( $term instanceof WP_Term && 'thong-ke-cau' === $term->slug ) {
			return 'Thống kê cầu';
		}
		return wp_strip_all_tags( get_the_archive_title() );
	}

	if ( is_search() ) {
		return sprintf( 'Kết quả tìm kiếm: %s', get_search_query() );
	}

	if ( is_404() ) {
		return 'Không tìm thấy trang';
	}

	return 'Kết quả xổ số hôm nay';
}

function generate_xoso_headline_heading_tag() {
	if (
		get_query_var( 'xu_list' )
			|| get_query_var( 'xu_archive' )
			|| get_query_var( 'xu_directory' )
			|| get_query_var( 'xu_editor' )
			|| get_query_var( 'xs40_kind' )
			|| generate_xoso_current_cau_tool()
	) {
		return 'p';
	}
	if ( function_exists( 'generate_xoso_is_dream_archive' ) && generate_xoso_is_dream_archive() ) {
		return 'div';
	}

	if ( is_singular() || is_front_page() ) {
		$content = (string) get_post_field( 'post_content', get_queried_object_id() );
		if (
			preg_match( '/<h1\b/i', $content ) || preg_match( '/<!--\s+wp:heading\s+[^>]*"level"\s*:\s*1/i', $content )
		) {
			return 'div';
		}
	}

	return 'h1';
}

function generate_xoso_headline_image_id() {
	if ( is_singular() || is_front_page() ) {
		return (int) get_post_thumbnail_id( get_queried_object_id() );
	}
	if ( is_category() || is_tag() || is_tax() ) {
		$term_id = get_queried_object_id();
		$image_id = get_term_meta( $term_id, 'xoso_featured_image_id', true );
		return (int) ( $image_id ?: get_term_meta( $term_id, 'thumbnail_id', true ) );
	}
	return 0;
}

function generate_xoso_hide_duplicate_title( $show ) {
	return is_singular() ? false : $show;
}
add_filter( 'generate_show_title', 'generate_xoso_hide_duplicate_title', 30 );

function generate_xoso_setup_header() {
	remove_action( 'generate_header', 'generate_construct_header' );
	remove_action( 'generate_after_header', 'generate_add_navigation_after_header', 5 );
	remove_action( 'generate_before_header', 'generate_add_navigation_before_header', 5 );
	remove_action( 'generate_before_right_sidebar_content', 'generate_add_navigation_before_right_sidebar', 5 );
	remove_action( 'generate_before_left_sidebar_content', 'generate_add_navigation_before_left_sidebar', 5 );
	remove_action( 'generate_archive_title', 'generate_archive_title' );
	remove_action( 'generate_after_header', 'generate_featured_page_header', 10 );
	remove_action( 'generate_before_content', 'generate_featured_page_header_inside_single', 10 );
	add_action( 'generate_header', 'generate_xoso_render_header' );
}
generate_xoso_add_after_parent( 'wp', 'generate_xoso_setup_header' );

function generate_xoso_menu_icon( $label ) {
	$icons = array(
		'Trang chủ' => '<path d="M3 11.5 12 4l9 7.5"/><path d="M5.5 10.5V20h13v-9.5M9.5 20v-6h5v6"/>',
		'XSMB' => '<circle cx="12" cy="12" r="8"/><path d="M8.5 15.5v-7l7 7v-7"/>',
		'XSMN' => '<circle cx="12" cy="12" r="8"/><path d="m15 8-6 3 3 2 3-5Z"/><path d="m9 16 3-3"/>',
		'XSMT' => '<path d="m3 18 6-10 3.2 5L15 9l6 9H3Z"/><path d="m7.5 18 4.5-7 4.5 7"/>',
		'Sổ kết quả' => '<rect x="5" y="4" width="14" height="16" rx="2"/><path d="M9 4V2m6 2V2M8 9h8M8 13h3m2 0h3M8 17h3m2 0h3"/>',
		'Vietlott' => '<circle cx="8" cy="12" r="4"/><circle cx="16" cy="12" r="4"/><path d="M12 7.5a4 4 0 1 1 0 9"/>',
		'Dự đoán' => '<circle cx="12" cy="12" r="7"/><circle cx="12" cy="12" r="3"/><path d="M12 2v3m0 14v3M2 12h3m14 0h3"/>',
		'Quay thử' => '<path d="M20 7v5h-5"/><path d="M18.5 16a8 8 0 1 1 .8-8.7L20 12"/>',
		'Thống kê' => '<path d="M4 20V10h4v10M10 20V4h4v16M16 20v-7h4v7M2 20h20"/>',
		'Sổ mơ' => '<path d="M3 5.5A3.5 3.5 0 0 1 6.5 2H11v17H6.5A3.5 3.5 0 0 0 3 22V5.5Z"/><path d="M21 5.5A3.5 3.5 0 0 0 17.5 2H13v17h4.5A3.5 3.5 0 0 1 21 22V5.5Z"/>',
		'TK cầu' => '<path d="M3 18h18M5 15l4-4 3 2 6-7"/><path d="M15 6h3v3"/>',
	);

	if ( ! isset( $icons[ $label ] ) ) {
		return '';
	}

	return '<svg class="xp-menu-icon" viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">'
		. $icons[ $label ] . '</svg>';
}

class Generate_Xoso_Menu_Walker extends Walker_Nav_Menu {
	private $submenu_ids = array();

	public function start_lvl( &$output, $depth = 0, $args = null ) {
		$submenu_id = isset( $this->submenu_ids[ $depth ] ) ? $this->submenu_ids[ $depth ] : 'xp-submenu';
		$output .= '<ul class="xp-submenu" id="' . esc_attr( $submenu_id ) . '">';
	}

	public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
		$classes = array_map(
			'generate_xoso_legacy_class_names',
			empty( $item->classes ) ? array() : (array) $item->classes
		);
		$has_children = in_array( 'menu-item-has-children', $classes, true );
		$is_home = in_array( 'xp-home-item', $classes, true );
		$is_quick = isset( $args->theme_location ) && xp_menu_location( 'top' ) === $args->theme_location;
		$class_names = implode( ' ', array_filter( array_map( 'sanitize_html_class', $classes ) ) );
		$submenu_id = 'xp-submenu-' . (int) $item->ID;

		if ( $has_children ) {
			$this->submenu_ids[ $depth ] = $submenu_id;
		}

		$output .= '<li class="' . esc_attr( $class_names ) . '">';

		if ( 0 === $depth && ! $is_quick ) {
			$output .= '<div class="xp-menu-row">';
		}

		$atts = array( 'href' => ! empty( $item->url ) ? $item->url : '', );

		$is_virtual_parent = get_query_var( 'xoso_weekday' ) && 'post_type' === $item->type && 'page' === $item->object;

		if ( ! empty( $item->current ) && ! $is_virtual_parent ) {
			$atts['aria-current'] = 'page';
		}

		if ( $is_home ) {
			$atts['aria-label'] = 'Trang chủ';
		}

		$atts = apply_filters( 'nav_menu_link_attributes', $atts, $item, $args, $depth );
		$attributes = '';

		foreach ( $atts as $attr => $value ) {
			if ( '' !== (string) $value ) {
				$value = 'href' === $attr ? esc_url( $value ) : esc_attr( $value );
				$attributes .= ' ' . $attr . '="' . $value . '"';
			}
		}

		$title = apply_filters( 'nav_menu_item_title', $item->title, $item, $args, $depth );
		$output .= '<a' . $attributes . '>';
		if ( 0 === $depth ) {
			$output .= generate_xoso_menu_icon( $is_home ? 'Trang chủ' : $item->title );
		}
		$output .= $is_home ? '<span class="screen-reader-text">Trang chủ</span>' : esc_html( $title );
		$output .= '</a>';

		if ( 0 === $depth && $has_children && ! $is_quick ) {
			$output .= '<button class="xp-submenu-toggle" type="button" aria-expanded="false" aria-controls="'
				. esc_attr( $submenu_id ) . '">';
			$output .= '<span class="screen-reader-text">Mở menu ' . esc_html( $item->title ) . '</span>';
			$output .= '</button>';
		}

		if ( 0 === $depth && ! $is_quick ) {
			$output .= '</div>';
		}
	}
}

function generate_xoso_theme_image_url( $filename ) {
	$filename = sanitize_file_name( $filename );
	$path = get_theme_file_path( '/assets/img/' . $filename );
	return $filename && is_readable( $path ) ? get_theme_file_uri( '/assets/img/' . $filename ) : '';
}

function generate_xoso_site_identity() {
	$settings = wp_parse_args( get_option( 'generate_settings', array() ), generate_get_defaults() );
	$name = trim( wp_strip_all_tags( (string) get_bloginfo( 'name', 'display' ) ) );
	$description = trim( wp_strip_all_tags( (string) get_bloginfo( 'description', 'display' ) ) );

	return array(
		'name' => $name,
		'description' => $description,
		'show_title' => '' !== $name && '1' !== (string) ( $settings['hide_title'] ?? '' ),
		'show_description' => '' !== $description && '1' !== (string) ( $settings['hide_tagline'] ?? '' ),
	);
}

function generate_xoso_brand_html( $loading = 'eager' ) {
	$identity = generate_xoso_site_identity();
	$label = $identity['name'] ?: (string) wp_parse_url( home_url( '/' ), PHP_URL_HOST );
	$attr = array( 'class' => 'xp-brand-logo', 'alt' => $label, 'loading' => $loading, 'decoding' => 'async' );
	if ( 'eager' === $loading ) {
		$attr['fetchpriority'] = 'high';
	}
	$image = wp_get_attachment_image( absint( get_theme_mod( 'custom_logo', 0 ) ), 'full', false, $attr );
	if ( ! $image ) {
		$identity['show_title'] = false;
		$attr['alt'] = XP_SITE['brand'];
		$size = wp_getimagesize( get_theme_file_path( '/assets/img/logo.webp' ) ) ?: array( 4, 1 );
		$image = '<img src="' . esc_url( generate_xoso_theme_image_url( 'logo.webp' ) ) . '" width="' . (int) $size[0] . '" height="' . (int) $size[1] . '"';
		foreach ( $attr as $key => $value ) {
			$image .= ' ' . $key . '="' . esc_attr( $value ) . '"';
		}
		$image .= '>';
	}
	$copy = $identity['show_title'] ? '<strong>' . esc_html( $identity['name'] ) . '</strong>' : '';
	$copy .= $identity['show_description'] ? '<small>' . esc_html( $identity['description'] ) . '</small>' : '';
	return '<a class="xp-brand" href="' . esc_url( home_url( '/' ) ) . '" rel="home" aria-label="' . esc_attr( $label )
		. '"><span class="xp-brand-media">' . $image . '</span>'
		. ( $copy ? '<span class="xp-brand-copy">' . $copy . '</span>' : '' ) . '</a>';
}

function generate_xoso_footer_topic_links() {
	$topics = array(
		array( 'Dự đoán xổ số', 'du-doan-xo-so', '/du-doan/' ),
		array( 'Dự đoán XSMB', 'du-doan-xsmb', '/du-doan-xsmb/' ),
		array( 'Dự đoán XSMN', 'du-doan-xsmn', '/du-doan-xsmn/' ),
		array( 'Dự đoán XSMT', 'du-doan-xsmt', '/du-doan-xsmt/' ),
		array( 'Soi cầu XSMB', 'soi-cau-xsmb', '/thong-ke-cau/cau-bach-thu/' ),
		array( 'Soi cầu XSMN', 'soi-cau-xsmn', '/thong-ke-cau/' ),
		array( 'Soi cầu XSMT', 'soi-cau-xsmt', '/thong-ke-cau/' ),
		array( 'Dự đoán KQXS', 'du-doan-kqxs', '/du-doan/' ),
		array( 'Soi cầu KQXS', 'soi-cau-kqxs', '/thong-ke-cau/' ),
	);
	$links = array();
	foreach ( $topics as $topic ) {
		$term = get_term_by( 'slug', $topic[1], 'post_tag' );
		$url = $term instanceof WP_Term ? get_term_link( $term ) : home_url( $topic[2] );
		$links[] = array(
			'label' => $topic[0],
			'url' => is_wp_error( $url ) ? home_url( $topic[2] ) : $url,
			'tag' => $term instanceof WP_Term,
		);
	}
	$links[] = array( 'label' => 'Thống kê xổ số', 'url' => home_url( '/thong-ke/' ), 'tag' => false );
	return $links;
}

function generate_xoso_dynamic_copyright( $copyright ) {
	$output = '<div class="xp-footer-brand">' . generate_xoso_brand_html( 'lazy' );
	$output .= '<p class="xp-footer-copyright">Copyright &copy; ' . esc_html( wp_date( 'Y' ) ) . ' by <a href="'
		. esc_url( home_url( '/' ) ) . '" rel="home">'
		. esc_html( preg_replace( '/^www\./', '', (string) wp_parse_url( home_url( '/' ), PHP_URL_HOST ) ) )
		. '</a> · 18+</p><nav class="xp-footer-legal" aria-label="Chính sách">' . xp_menu_links( 'legal' ) . '</nav>';
	$output .= '<nav class="xp-footer-tags" aria-label="Chủ đề nổi bật">';
	foreach ( generate_xoso_footer_topic_links() as $topic ) {
		$output .= '<a class="xp-footer-tag" href="' . esc_url( $topic['url'] ) . '"'
			. ( $topic['tag'] ? ' rel="tag"' : '' ) . '>#' . esc_html( ltrim( $topic['label'], '#' ) ) . '</a>';
	}
	$output .= '</nav></div>';
	return $output;
}
add_filter( 'generate_copyright', 'generate_xoso_dynamic_copyright', 999 );

function generate_xoso_render_header() {
	$headline_image_id = generate_xoso_headline_image_id();
	$headline_tag = generate_xoso_headline_heading_tag();
	$headline_image = $headline_image_id
		? wp_get_attachment_image( $headline_image_id, array( 32, 32 ), false, array(
			'class' => 'xp-headline-image',
			'loading' => 'eager',
			'decoding' => 'async'
		) )
		: '';
	if ( is_author() ) {
		$author = get_queried_object();
		if ( $author instanceof WP_User ) {
			$headline_image = get_avatar( $author->ID, 32, '', $author->display_name, array(
				'class' => 'xp-headline-image xp-headline-image-author',
				'loading' => 'eager'
			) );
		}
	}
	if ( ! $headline_image ) {
		$fallback = generate_xoso_theme_image_url( 'favicon-512.png' );
		if ( $fallback ) {
			$headline_image = '<img class="xp-headline-image xp-headline-image-default" src="' . esc_url( $fallback )
				. '" width="512" height="512" alt="' . esc_attr( XP_SITE['brand'] ) . '" loading="eager" decoding="async">';
		}
	}
	?>
	<header class="xp-header" id="xp-header">
		<div class="xp-headline">
			<div class="xp-headline-inner xp-container">
				<div class="xp-headline-heading">
					<?php if ( $headline_image ) : ?>
						<?php echo $headline_image; ?>
					<?php endif; ?>
					<<?php echo esc_attr( $headline_tag ); ?> class="xp-headline-title"><?php echo esc_html( generate_xoso_header_title() ); ?></<?php echo esc_attr( $headline_tag ); ?>>
				</div>
				<div class="xp-data-notice" role="navigation" aria-label="Lịch các đài mở thưởng">
					<?php xoso_pro_render_draw_notice(); ?>
				</div>
				<p class="xp-date"><?php echo esc_html( generate_xoso_today_label() ); ?></p>
			</div>
		</div>
		<div class="xp-brandbar xp-container">
			<?php echo generate_xoso_brand_html(); ?>
			<?php echo xp_member_button(); ?>
			<button class="xp-menu-toggle" type="button" aria-expanded="false" aria-controls="xp-primary-menu">
				<span class="screen-reader-text">Mở menu chính</span>
				<span aria-hidden="true"></span><span aria-hidden="true"></span><span aria-hidden="true"></span>
			</button>
		</div>

		<nav class="xp-quick-nav" aria-label="Menu xổ số nhanh">
			<?php
			wp_nav_menu( array(
				'theme_location' => xp_menu_location( 'top' ),
				'container' => false,
				'menu_class' => 'xp-container',
				'depth' => 1,
				'fallback_cb' => false,
				'walker' => new Generate_Xoso_Menu_Walker(),
			) );
			?>
		</nav>

		<nav class="xp-main-nav" id="xp-primary-menu" aria-label="Menu chính">
			<?php
			wp_nav_menu( array(
				'theme_location' => xp_menu_location( 'main' ),
				'container' => false,
				'menu_class' => 'xp-menu xp-container',
				'depth' => 2,
				'fallback_cb' => false,
				'walker' => new Generate_Xoso_Menu_Walker(),
			) );
			?>
		</nav>
	</header>
	<?php
}
