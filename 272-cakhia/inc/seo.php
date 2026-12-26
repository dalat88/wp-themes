<?php
defined( 'ABSPATH' ) || exit;

function ck_brand() {
	return get_theme_mod( 'ck_brand_full', 'CaKhia TV' );
}

function ck_seo() {
	$ctx   = ck_ctx();
	$brand = ck_brand();
	$t     = '';
	$d     = '';
	switch ( $ctx['view'] ) {
		case 'match':
			$m = $ctx['match'];
			if ( $m ) {
				$vs = $m['home']['name'] . ' vs ' . $m['away']['name'];
				$t  = 'Trực tiếp ' . $vs . ' ' . $m['time'] . ' ' . gmdate( 'd/m', $m['ts'] + 7 * 3600 ) . ' – ' . $m['league']['name'] . ' | ' . $brand;
				$d  = 'Xem trực tiếp ' . $vs . ' lúc ' . $m['time'] . ' ngày ' . gmdate( 'd/m/Y', $m['ts'] + 7 * 3600 ) . ' (' . $m['league']['name'] . '). Kiểm tra lịch và trạng thái trận trên ' . $brand . '.';
			}
			break;
		case 'live':
			$t = 'Phòng có bình luận viên và trận đang đá' . ' | ' . $brand;
			$d = 'Đọc riêng hai con số trước khi chọn phòng cho nhóm bạn.';
			break;
		case 'schedule':
			$t = 'Lịch bóng đá theo giờ Việt Nam' . ' | ' . $brand;
			$d = 'Giữ cả ngày và giờ khi hẹn bạn ở xa xem trận khuya.';
			break;
		case 'results':
			$t = 'Kết quả bóng đá theo ngày' . ' | ' . $brand;
			$d = 'Xem trạng thái và tỷ số khi bạn rời phòng trước giờ kết thúc.';
			break;
		case 'standings':
			$l = $ctx['league'] ?? null;
			$t = $l ? 'Bảng xếp hạng ' . $l['name'] . ' mới nhất | ' . $brand : 'Bảng xếp hạng bóng đá các giải hàng đầu | ' . $brand;
			$d = $l ? 'BXH ' . $l['name'] . ' mùa giải ' . CK_API::season( (int) $l['id'], (int) $l['season'] ) . ' cập nhật sau mỗi vòng đấu.' : 'Bảng xếp hạng Ngoại hạng Anh, La Liga, Serie A, Bundesliga, Ligue 1, Cúp C1, V-League mới nhất.';
			break;
		case 'league':
			$l = $ctx['league'];
			$t = $l['name'] . ' – Trực tiếp, lịch thi đấu, BXH | ' . $brand;
			$d = 'Xem trực tiếp ' . $l['name'] . ', lịch thi đấu, kết quả và bảng xếp hạng ' . $l['name'] . ' mới nhất tại ' . $brand . '.';
			break;
		case 'video':
			$t = 'Video trận đấu và bản tin' . ' | ' . $brand;
			$d = 'Chọn đoạn phim theo tên đội và thời lượng.';
			break;
		case 'leagues':
			$t = 'Chọn trận từ danh sách giải' . ' | ' . $brand;
			$d = 'Mở cùng một giải để tìm cặp đấu cả nhóm muốn xem.';
			break;
		default:
			if ( ck_is_sk_archive() ) {
				$t = 'Soi kèo bóng đá hôm nay – Nhận định, dự đoán tỉ số | ' . $brand;
				$d = 'Soi kèo bóng đá hôm nay: nhận định, kèo châu Á, tài xỉu, dự đoán tỉ số các trận Ngoại hạng Anh, La Liga, Serie A, Cúp C1… dựa trên dữ liệu phong độ và bảng xếp hạng.';
			} elseif ( ( is_singular( 'post' ) && ck_is_sk_post() ) ) {
				$pid = get_queried_object_id();
				$t   = get_the_title( $pid ) . ' | ' . $brand;
				$d   = wp_strip_all_tags( get_the_excerpt( $pid ) );
			} elseif ( is_front_page() ) {
				$t = 'CaKhia TV và các phòng trực tiếp trong ngày';
				$d = 'Tìm đúng trận bóng đá khi phòng bình luận đang mở môn khác.';
			}
	}
	return [ $t, $d ];
}

add_filter( 'pre_get_document_title', function ( $title ) {
	if ( defined( 'RANK_MATH_VERSION' ) ) {
		return $title;
	}
	list( $t ) = ck_seo();
	return $t ?: $title;
}, 99 );

function ck_canonical() {
	if ( ck_seo_virtual() ) {
		return ck_seo_canonical();
	}
	if ( is_404() || is_search() ) {
		return '';
	}
	if ( is_front_page() ) {
		return home_url( '/' );
	}
	if ( is_singular() ) {
		return (string) get_permalink();
	}
	return (string) strtok( home_url( add_query_arg( [] ) ), '?' );
}

function ck_head_meta() {
	list( $t, $d ) = ck_seo();
	$t = $t ?: wp_get_document_title();
	if ( '' === $d ) {
		if ( is_singular() ) {
			$d = wp_strip_all_tags( get_the_excerpt( get_queried_object_id() ) );
		} elseif ( is_category() || is_tag() || is_tax() ) {
			$d = wp_strip_all_tags( term_description() );
		}
		$d = $d ?: get_bloginfo( 'description' );
	}
	return [ $t, trim( preg_replace( '/\s+/', ' ', $d ) ) ];
}

add_filter( 'language_attributes', function ( $out ) {
	return is_admin() ? $out : 'lang="vi"';
} );

add_action( 'wp_head', function () {
	if ( defined( 'RANK_MATH_VERSION' ) ) {
		return;
	}
	list( $t, $d ) = ck_head_meta();
	$canon         = ck_canonical();
	$tags          = [
		[ 'name', 'description', $d ],
		[ 'property', 'og:locale', 'vi_VN' ],
		[ 'property', 'og:type', is_singular( 'post' ) ? 'article' : 'website' ],
		[ 'property', 'og:site_name', ck_brand() ],
		[ 'property', 'og:title', $t ],
		[ 'property', 'og:description', $d ],
		[ 'property', 'og:url', $canon ],
	];
	foreach ( $tags as list( $attr, $key, $value ) ) {
		if ( '' !== $value ) {
			echo '<meta ' . $attr . '="' . esc_attr( $key ) . '" content="' . esc_attr( $value ) . '">' . "\n";
		}
	}
	ck_share_tags( $t, $d );
	if ( $canon ) {
		echo '<link rel="canonical" href="' . esc_url( $canon ) . '">' . "\n";
	}
	$ctx = ck_ctx();
	if ( 'match' === $ctx['view'] && ! empty( $ctx['match'] ) ) {
		$ev = ck_schema_event( $ctx['match'], $canon, $d );
		unset( $ev['mainEntityOfPage'] );
		ck_ld( $ev );
	}
}, 2 );

add_action( 'wp', function () {
	if ( ! defined( 'RANK_MATH_VERSION' ) ) {
		remove_action( 'wp_head', 'rel_canonical' );
	}
} );

function ck_ld( $node = null ) {
	static $nodes = [];
	if ( $node ) {
		unset( $node['@context'] );
		$nodes[] = $node;
	}
	return $nodes;
}
add_action( 'wp_footer', function () {
	$nodes = ck_ld();
	if ( ! defined( 'RANK_MATH_VERSION' ) && ! defined( 'WPSEO_VERSION' ) && ! defined( 'AIOSEO_VERSION' ) ) {
		if ( is_front_page() ) {
			$nodes[] = [
				'@type'      => 'WebSite',
				'url'        => home_url( '/' ),
				'name'       => ck_brand(),
				'inLanguage' => get_bloginfo( 'language' ),
			];
		} elseif ( is_category() ) {
			$url = is_paged() ? get_pagenum_link( get_query_var( 'paged' ), false ) : get_category_link( get_queried_object_id() );
			if ( $url && ! is_wp_error( $url ) ) {
				$nodes[] = [
					'@type'      => 'CollectionPage',
					'name'       => wp_get_document_title(),
					'url'        => $url,
					'inLanguage' => get_bloginfo( 'language' ),
				];
			}
		}
	}
	if ( defined( 'RANK_MATH_VERSION' ) ) {
		$nodes = array_values( array_filter( $nodes, fn ( $n ) => 'BreadcrumbList' !== ( $n['@type'] ?? '' ) ) );
	}
	if ( $nodes ) {
		echo '<script type="application/ld+json">' . wp_json_encode( [ '@context' => 'https://schema.org', '@graph' => $nodes ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP ) . '</script>' . "\n";
	}
}, 5 );

function ck_seo_virtual() {
	$ctx = ck_ctx();
	return ( 'match' === $ctx['view'] && ! empty( $ctx['match'] ) )
		|| ( 'league' === $ctx['view'] && ! empty( $ctx['league'] ) )
		|| ( 'standings' === $ctx['view'] && ! empty( $ctx['league'] ) );
}
function ck_seo_canonical() {
	$ctx = ck_ctx();
	switch ( $ctx['view'] ) {
		case 'match':
			return ck_url_match( $ctx['match'] );
		case 'league':
			return ck_url_league( $ctx['league'] );
		case 'standings':
			return ck_url_standings( $ctx['league'] );
	}
	return '';
}
function ck_seo_image() {
	return CK_URI . '/assets/img/og.jpg';
}

add_filter( 'rank_math/frontend/title', function ( $t ) {
	return ck_seo_virtual() ? ck_seo()[0] : $t;
}, 99 );
add_filter( 'rank_math/frontend/description', function ( $d ) {
	return ck_seo_virtual() ? ck_seo()[1] : $d;
}, 99 );
add_filter( 'rank_math/frontend/canonical', function ( $c ) {
	return ck_seo_virtual() ? ck_seo_canonical() : $c;
}, 99 );
add_filter( 'rank_math/frontend/robots', function ( $r ) {
	if ( ! ck_seo_virtual() ) {
		return $r;
	}
	return [ 'index' => 'index', 'follow' => 'follow', 'max-snippet' => 'max-snippet:-1', 'max-video-preview' => 'max-video-preview:-1', 'max-image-preview' => 'max-image-preview:large' ];
}, 99 );
add_filter( 'rank_math/opengraph/url', function ( $u ) {
	return ck_seo_virtual() ? ck_seo_canonical() : $u;
}, 99 );
add_filter( 'rank_math/opengraph/type', function ( $t ) {
	return ck_seo_virtual() ? ( 'match' === ck_ctx()['view'] ? 'video.other' : 'website' ) : $t;
}, 99 );
foreach ( [ 'facebook/og_title' => 0, 'twitter/twitter_title' => 0, 'facebook/og_description' => 1, 'twitter/twitter_description' => 1 ] as $tag => $i ) {
	add_filter( 'rank_math/opengraph/' . $tag, function ( $v ) use ( $i ) {
		return ck_seo_virtual() ? ck_seo()[ $i ] : $v;
	}, 99 );
}
foreach ( [ 'facebook', 'twitter' ] as $net ) {
	add_filter( 'rank_math/opengraph/' . $net . '/image', function ( $img ) {
		return ck_seo_virtual() || ! $img ? ck_seo_image() : $img;
	}, 99 );
}

function ck_schema_event( $m, $canon, $desc ) {
	$lurl   = ! empty( $m['league']['id'] ) ? ck_url_league( $m['league'] ) : '';
	$status = [ 'PST' => 'EventPostponed', 'CANC' => 'EventCancelled', 'ABD' => 'EventCancelled' ][ $m['code'] ?? '' ] ?? 'EventScheduled';
	return array_filter( [
		'@type'               => 'SportsEvent',
		'@id'                 => ck_url_match( $m ) . '#event',
		'name'                => $m['home']['name'] . ' vs ' . $m['away']['name'] . ' – ' . $m['league']['name'],
		'description'         => $desc,
		'url'                 => ck_url_match( $m ),
		'startDate'           => gmdate( 'c', $m['ts'] ),
		'eventStatus'         => 'https://schema.org/' . $status,
		'eventAttendanceMode' => 'https://schema.org/OfflineEventAttendanceMode',
		'sport'               => ( $m['ty'] ?? 1 ) === 1 ? 'Soccer' : ( $m['sport'] ?? 'Sports' ),
		'image'               => array_values( array_filter( [ $m['home']['logo'], $m['away']['logo'], $m['league']['logo'] ] ) ),
		'homeTeam'            => [ '@type' => 'SportsTeam', 'name' => $m['home']['name'], 'logo' => $m['home']['logo'] ],
		'awayTeam'            => [ '@type' => 'SportsTeam', 'name' => $m['away']['name'], 'logo' => $m['away']['logo'] ],
		'competitor'          => [ [ '@type' => 'SportsTeam', 'name' => $m['home']['name'] ], [ '@type' => 'SportsTeam', 'name' => $m['away']['name'] ] ],
		'location'            => ! empty( $m['venue'] ) ? [ '@type' => 'StadiumOrArena', 'name' => $m['venue'], 'address' => ( $m['city'] ?? '' ) ?: $m['venue'] ] : null,
		'organizer'           => [ '@type' => 'SportsOrganization', 'name' => $m['league']['name'], 'url' => $lurl ?: null ],
		'mainEntityOfPage'    => [ '@id' => ck_url_match( $m ) . '#webpage' ],
	] );
}

add_filter( 'rank_math/json_ld', function ( $data ) {
	if ( ! is_singular( 'post' ) || ! ck_is_sk_post() ) {
		return $data;
	}
	$m = ck_sk_match( get_queried_object_id() );
	if ( ! $m || empty( $m['home']['name'] ) ) {
		return $data;
	}
	$ev = ck_schema_event( $m, ck_url_match( $m ), wp_strip_all_tags( get_the_excerpt() ) );
	unset( $ev['mainEntityOfPage'] );
	$data['CkSportsEvent'] = $ev;
	foreach ( $data as $k => $e ) {
		if ( is_array( $e ) && array_intersect( (array) ( $e['@type'] ?? [] ), [ 'BlogPosting', 'Article', 'NewsArticle' ] ) ) {
			$data[ $k ]['about']          = [ '@id' => $ev['@id'] ];
			$data[ $k ]['articleSection'] = 'Soi kèo bóng đá';
			$data[ $k ]['keywords']       = 'soi kèo ' . $m['home']['name'] . ' vs ' . $m['away']['name'] . ', nhận định ' . $m['league']['name'] . ', dự đoán tỉ số';
		}
	}
	return $data;
}, 99 );

add_filter( 'rank_math/json_ld', function ( $data ) {
	if ( ! ck_seo_virtual() ) {
		return $data;
	}
	$ctx   = ck_ctx();
	$canon = ck_seo_canonical();
	list( $title, $desc ) = ck_seo();
	$crumbs = [ [ 'Trang chủ', home_url( '/' ) ] ];
	foreach ( $data as $k => $e ) {
		$type = is_array( $e ) ? (array) ( $e['@type'] ?? [] ) : [];
		if ( array_intersect( $type, [ 'WebPage', 'CollectionPage', 'ItemPage', 'SearchResultsPage', 'AboutPage' ] ) ) {
			$data[ $k ]['@type']      = 'WebPage';
			$data[ $k ]['@id']        = $canon . '#webpage';
			$data[ $k ]['url']        = $canon;
			$data[ $k ]['name']       = $title;
			$data[ $k ]['description'] = $desc;
			$data[ $k ]['breadcrumb'] = [ '@id' => $canon . '#breadcrumb' ];
		} elseif ( array_intersect( $type, [ 'Article', 'BlogPosting', 'NewsArticle', 'BreadcrumbList' ] ) ) {
			unset( $data[ $k ] );
		}
	}
	if ( 'match' === $ctx['view'] ) {
		$m      = $ctx['match'];
		$lurl   = ! empty( $m['league']['id'] ) ? ck_url_league( $m['league'] ) : '';
		$crumbs = array_merge( $crumbs, [ [ 'Trực tiếp bóng đá', home_url( 'truc-tiep/' ) ] ], $lurl ? [ [ $m['league']['name'], $lurl ] ] : [], [ [ $m['home']['name'] . ' vs ' . $m['away']['name'], $canon ] ] );
		$data['CkSportsEvent'] = ck_schema_event( $m, $canon, $desc );
	} elseif ( 'league' === $ctx['view'] ) {
		$crumbs[] = [ 'Giải đấu', home_url( 'giai-dau/' ) ];
		$crumbs[] = [ $ctx['league']['name'], $canon ];
	} else {
		$crumbs[] = [ 'Bảng xếp hạng', home_url( 'bang-xep-hang/' ) ];
		$crumbs[] = [ $ctx['league']['name'], $canon ];
	}
	$data['CkBreadcrumb'] = [
		'@type'           => 'BreadcrumbList',
		'@id'             => $canon . '#breadcrumb',
		'itemListElement' => array_map( function ( $c, $i ) {
			return [ '@type' => 'ListItem', 'position' => $i + 1, 'item' => [ '@id' => $c[1], 'name' => $c[0] ] ];
		}, $crumbs, array_keys( $crumbs ) ),
	];
	return $data;
}, 99 );

add_filter( 'rank_math/sitemap/providers', function ( $providers ) {
	require_once CK_DIR . '/inc/modules/rm-sitemap.php';
	$providers[] = new CK_RM_Sitemap();
	return $providers;
} );

// Supply Article metadata only when an SEO plugin is not managing it.
add_action('wp_head', static function () {
    if (!is_singular('post') || defined('RANK_MATH_VERSION') || defined('WPSEO_VERSION')
        || defined('AIOSEO_VERSION') || defined('SEOPRESS_VERSION')) {
        return;
    }
    $post = get_queried_object();
    if (!$post instanceof WP_Post || post_password_required($post) || !is_post_publicly_viewable($post)) {
        return;
    }
    $url = get_permalink($post);
    $data = [
        '@context' => 'https://schema.org',
        '@type' => 'Article',
        '@id' => $url . '#article',
        'mainEntityOfPage' => $url,
        'headline' => wp_strip_all_tags(get_the_title($post)),
        'datePublished' => get_the_date(DATE_W3C, $post),
        'dateModified' => get_the_modified_date(DATE_W3C, $post),
    ];
    $author = get_the_author_meta('display_name', $post->post_author);
    if ($author) {
        $data['author'] = ['@type' => 'Person', 'name' => $author];
    }
    $image = get_the_post_thumbnail_url($post, 'full');
    if ($image) {
        $data['image'] = $image;
    }
    $json = wp_json_encode($data, JSON_HEX_TAG | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    if ($json) {
        echo '<script type="application/ld+json">' . $json . '</script>' . "\n";
    }
}, 20);
