<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function generate_xoso_register_province_routes() {
	$regions = generate_xoso_regions();
	$provinces = generate_xoso_provinces();
	$codes = generate_xoso_province_codes();

	foreach ( $provinces as $region => $items ) {
		if ( ! isset( $regions[ $region ] ) ) {
			continue;
		}
		$page = generate_xoso_pillar_page( $regions[ $region ]['page_path'] );
		if ( ! $page ) {
			continue;
		}

		foreach ( $items as $slug => $label ) {
			if ( empty( $codes[ $slug ] ) ) {
				continue;
			}
			$code = $codes[ $slug ];
			$query = 'index.php?page_id=' . (int) $page->ID . '&xoso_region=' . $region . '&xoso_province=' . $slug
				. '&xoso_code=' . $code;

			add_rewrite_rule(
				'^' . $region . '/' . $code . '-xo-so-' . $slug . '/?$',
				$query . '&xoso_view=province',
				'top'
			);
			foreach ( array( 'du-doan', 'quay-thu', 'lo-gan' ) as $view ) {
				add_rewrite_rule( '^' . $view . '-' . $code . '/?$', $query . '&xoso_view=' . $view, 'top' );
			}
		}
	}
}
add_action( 'init', 'generate_xoso_register_province_routes', 21 );

function generate_xoso_legacy_redirects() {
	return array(
		'xsmb-sxmb-xstd-xshn-kqxsmb-ket-qua-xo-so-mien-bac' => 'xsmb-xo-so-mien-bac',
		'xsmn-sxmn-kqxsmn-ket-qua-xo-so-mien-nam' => 'xsmn-xo-so-mien-nam',
		'xsmt-sxmt-kqxsmt-ket-qua-xo-so-mien-trung' => 'xsmt-xo-so-mien-trung',
		'xsmb-30-ngay' => 'so-ket-qua/xsmb-30-ngay',
		'xsmt-30-ngay' => 'so-ket-qua/xsmt-30-ngay',
		'xsmn-30-ngay' => 'so-ket-qua/xsmn-30-ngay',
		'xs-vietlott' => 'vietlott',
		'xs-mega-6-45' => 'vietlott/mega-6-45',
		'xs-power-6-55' => 'vietlott/power-6-55',
		'quay-thu-kqxs' => 'quay-thu',
		'du-doan-ket-qua-xo-so' => 'du-doan',
		'thong-ke-giai-dac-biet-xsmb' => 'thong-ke',
		'lo-gan-mb' => 'thong-ke/lo-gan',
		'thong-ke-tan-suat-lo-to-xo-so-mien-bac-xsmb' => 'thong-ke/tan-suat-lo-to',
		'thong-ke-tan-suat-cap-lo-to' => 'thong-ke/tan-suat-cap-lo-to',
		'thong-ke-dau-duoi-lo-to-mien-bac-xsmb' => 'thong-ke/dau-duoi-lo-to',
		'thong-ke-dau-duoi-dac-biet-xo-so-mien-bac-xsmb' => 'thong-ke/dau-duoi-dac-biet',
		'thong-ke-nhanh-xo-so-mien-bac-xsmb' => 'thong-ke/nhanh',
		'thong-ke-giai-dac-biet-theo-tong' => 'thong-ke/tong-dac-biet',
		'thong-ke-lo-cam' => 'thong-ke/lo-cam',
		'lo-roi' => 'thong-ke/lo-roi',
		'lo-xien' => 'thong-ke/lo-xien',
		'lo-kep-mien-bac-xsmb' => 'thong-ke/lo-kep',
		'thong-ke-ket-qua-vietlott' => 'thong-ke/mega-6-45',
		'thong-ke/vietlott' => 'thong-ke/mega-6-45',
		'thong-ke/so-ket-qua' => 'so-ket-qua',
		'so-mo-lo-de-mien-bac-so-mo-giai-mong' => 'so-mo',
		'soi-cau-bach-thu-lo-to-xsmb-hom-nay' => 'thong-ke-cau/cau-bach-thu',
		'soi-cau-giai-dac-biet-mien-bac' => 'thong-ke-cau/cau-dac-biet',
		'soi-cau-lo-truot-mien-bac' => 'thong-ke-cau/cau-lo-truot',
		'soi-cau-2-nhay-cau-lo-to-2-nhay-xsmb' => 'thong-ke-cau/cau-hai-nhay',
		'soi-cau-lo-to-theo-thu-trong-tuan' => 'thong-ke-cau/cau-theo-thu',
	);
}

function generate_xoso_redirect_legacy_urls() {
	if ( get_query_var( 'xu_route' ) ) {
		return;
	}
	if ( is_admin() || wp_doing_ajax() ) {
		return;
	}

	$path = isset( $_SERVER['REQUEST_URI'] )
		? trim( (string) wp_parse_url( wp_unslash( $_SERVER['REQUEST_URI'] ), PHP_URL_PATH ), '/' )
		: '';
	$province = isset( $_GET['tinh'] ) ? sanitize_title( generate_xoso_scalar_input( $_GET['tinh'] ) ) : '';
	if ( $province && 0 !== strpos( $path, 'thong-ke' ) ) {
		foreach ( generate_xoso_provinces() as $region => $items ) {
			if ( ! isset( $items[ $province ] ) ) {
				continue;
			}
			$view = 'result';
			if ( false !== strpos( $path, 'du-doan' ) ) {
				$view = 'du-doan';
			} elseif ( false !== strpos( $path, 'quay-thu' ) ) {
				$view = 'quay-thu';
			} elseif ( false !== strpos( $path, 'lo-gan' ) ) {
				$view = 'lo-gan';
			}
			wp_safe_redirect( generate_xoso_province_url( $region, $province, $view ), 301 );
			exit;
		}
	}

	$map = generate_xoso_legacy_redirects();
	if ( isset( $map[ $path ] ) ) {
		wp_safe_redirect( home_url( '/' . $map[ $path ] . '/' ), 301 );
		exit;
	}

	if ( preg_match( '#^tien-ich-xo-so/in-ve-do(?:-\d+)?$#', $path ) ) {
		$page = is_page() ? get_queried_object() : null;
		$has_editorial_content = $page instanceof WP_Post
			&& (
				'' !== trim( (string) $page->post_content )
					|| '' !== trim( (string) $page->post_excerpt )
					|| has_post_thumbnail( $page->ID )
			);
		if ( ! $has_editorial_content ) {
			wp_safe_redirect( home_url( '/in-ve-do/' ), 301 );
			exit;
		}
	}

	if ( preg_match( '#^(xsmb|xsmn|xsmt)-(thu-[2-7]|chu-nhat)$#', $path, $matches ) ) {
		wp_safe_redirect( home_url( '/' . $matches[1] . '/xo-so-' . $matches[2] . '/' ), 301 );
		exit;
	}
}
add_action( 'template_redirect', 'generate_xoso_redirect_legacy_urls', 1 );
function generate_xoso_regions() {
	return array(
		'xsmb' => array( 'label' => 'miền Bắc', 'shortcode' => 'XSMB', 'page_path' => 'xsmb-xo-so-mien-bac', ),
		'xsmn' => array( 'label' => 'miền Nam', 'shortcode' => 'XSMN', 'page_path' => 'xsmn-xo-so-mien-nam', ),
		'xsmt' => array( 'label' => 'miền Trung', 'shortcode' => 'XSMT', 'page_path' => 'xsmt-xo-so-mien-trung', ),
	);
}

function generate_xoso_register_weekday_routes() {
	foreach ( generate_xoso_regions() as $region => $config ) {
		$page = generate_xoso_pillar_page( $config['page_path'] );

		if ( $page ) {
			add_rewrite_rule(
				'^' . $region . '/xo-so-(thu-[2-7]|chu-nhat)/?$',
				'index.php?page_id=' . (int) $page->ID . '&xoso_region=' . $region . '&xoso_weekday=$matches[1]',
				'top'
			);
		}
	}
}
add_action( 'init', 'generate_xoso_register_weekday_routes', 20 );

function generate_xoso_register_query_vars( $vars ) {
	$vars[] = 'xoso_region';
	$vars[] = 'xoso_weekday';
	$vars[] = 'xoso_view';
	$vars[] = 'xoso_province';
	$vars[] = 'xoso_code';
	return $vars;
}
add_filter( 'query_vars', 'generate_xoso_register_query_vars' );

function generate_xoso_disable_route_canonical_redirect( $redirect_url ) {
	if ( function_exists( 'generate_xoso_has_active_seo_plugin' ) && generate_xoso_has_active_seo_plugin() ) {
		return $redirect_url;
	}
	return get_query_var( 'xoso_weekday' ) || get_query_var( 'xoso_view' ) ? false : $redirect_url;
}
add_filter( 'redirect_canonical', 'generate_xoso_disable_route_canonical_redirect' );

function generate_xoso_weekday_template( $template ) {
	if ( get_query_var( 'xoso_region' ) && get_query_var( 'xoso_weekday' ) ) {
		$route_template = get_stylesheet_directory() . '/templates/xoso-weekday.php';
		if ( file_exists( $route_template ) ) {
			return $route_template;
		}
	}

	if ( get_query_var( 'xoso_view' ) && get_query_var( 'xoso_province' ) ) {
		$route_template = get_stylesheet_directory() . '/templates/xoso-dynamic.php';
		if ( file_exists( $route_template ) ) {
			return $route_template;
		}
	}

	return $template;
}
add_filter( 'template_include', 'generate_xoso_weekday_template', 50 );

function generate_xoso_flat_editorial_category_link( $url, $term, $taxonomy ) {
	if (
		'category' !== $taxonomy
			|| ! in_array(
				$term->slug,
				array( 'du-doan', 'du-doan-xsmb', 'du-doan-xsmt', 'du-doan-xsmn', 'tin-xo-so' ),
				true
			)
	) {
		return $url;
	}
	return home_url( '/' . $term->slug . '/' );
}
add_filter( 'term_link', 'generate_xoso_flat_editorial_category_link', 20, 3 );

function generate_xoso_register_editorial_category_routes() {
	$slugs = 'du-doan|du-doan-xsmb|du-doan-xsmt|du-doan-xsmn|tin-xo-so';
	add_rewrite_rule( '^(' . $slugs . ')/?$', 'index.php?category_name=$matches[1]', 'top' );
	add_rewrite_rule(
		'^(' . $slugs . ')/page/([0-9]+)/?$',
		'index.php?category_name=$matches[1]&paged=$matches[2]',
		'top'
	);
}
add_action( 'init', 'generate_xoso_register_editorial_category_routes', 19 );

function generate_xoso_region_archive_template( $template ) {
	if ( generate_xoso_current_weekday_archive_key() ) {
		$file = get_stylesheet_directory() . '/templates/xoso-weekday-all.php';
		return file_exists( $file ) ? $file : $template;
	}
	if (
		generate_xoso_current_region_archive_key()
			&& ! get_query_var( 'xoso_weekday' )
			&& ! get_query_var( 'xoso_view' )
	) {
		$file = get_stylesheet_directory() . '/templates/xoso-region.php';
		return file_exists( $file ) ? $file : $template;
	}
	return $template;
}
add_filter( 'template_include', 'generate_xoso_region_archive_template', 60 );

function generate_xoso_stats_template( $template ) {
	if ( ! generate_xoso_current_stats_key() ) {
		return $template;
	}
	$file = get_stylesheet_directory() . '/templates/xoso-stats.php';
	return file_exists( $file ) ? $file : $template;
}
add_filter( 'template_include', 'generate_xoso_stats_template', 60 );

function generate_xoso_result_book_template( $template ) {
	if ( ! generate_xoso_current_result_book_region() ) {
		return $template;
	}
	$file = get_stylesheet_directory() . '/templates/xoso-result-book.php';
	return file_exists( $file ) ? $file : $template;
}
add_filter( 'template_include', 'generate_xoso_result_book_template', 65 );

function generate_xoso_trial_template( $template ) {
	if ( ! generate_xoso_current_trial_page() ) {
		return $template;
	}
	$file = get_stylesheet_directory() . '/templates/xoso-trial.php';
	return file_exists( $file ) ? $file : $template;
}
add_filter( 'template_include', 'generate_xoso_trial_template', 76 );

function generate_xoso_utility_template( $template ) {
	if ( generate_xoso_current_embed() ) {
		return get_stylesheet_directory() . '/templates/xoso-embed.php';
	}
	if ( generate_xoso_current_utility() ) {
		return get_stylesheet_directory() . '/templates/xoso-utilities.php';
	}
	return $template;
}
add_filter( 'template_include', 'generate_xoso_utility_template', 90 );

function generate_xoso_dream_template( $template ) {
	if ( ! generate_xoso_is_dream_archive() ) {
		return $template;
	}
	$file = get_stylesheet_directory() . '/templates/xoso-dream.php';
	return file_exists( $file ) ? $file : $template;
}
add_filter( 'template_include', 'generate_xoso_dream_template', 70 );

function generate_xoso_cau_template( $template ) {
	if ( ! generate_xoso_is_cau_archive() ) {
		return $template;
	}
	$file = get_stylesheet_directory() . '/templates/xoso-cau.php';
	return file_exists( $file ) ? $file : $template;
}
add_filter( 'template_include', 'generate_xoso_cau_template', 70 );

function generate_xoso_cau_tool_template( $template ) {
	if ( ! generate_xoso_current_cau_tool() ) {
		return $template;
	}
	$file = get_stylesheet_directory() . '/templates/xoso-cau-tool.php';
	return file_exists( $file ) ? $file : $template;
}
add_filter( 'template_include', 'generate_xoso_cau_tool_template', 75 );

function generate_xoso_in_ve_do_template_hierarchy( $templates ) {
	return array_map(
		static function ( $template ) {
			return 'page-in-ve-do.php' === $template ? 'templates/in-ve-do.php' : $template;
		},
		(array) $templates
	);
}
add_filter( 'page_template_hierarchy', 'generate_xoso_in_ve_do_template_hierarchy' );

add_filter(
	'theme_page_templates',
	static function ( $list ) {
		return $list + array( 'templates/in-ve-do.php' => 'In vé dò xổ số' );
	}
);
