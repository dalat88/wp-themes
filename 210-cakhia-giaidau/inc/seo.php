<?php
defined( 'ABSPATH' ) || exit;

function ckgd_brand() {
	return get_theme_mod( 'ckgd_brand_full', 'CaKhia Giải Đấu' );
}

function ckgd_seo() {
	$ctx   = ckgd_ctx();
	$brand = ckgd_brand();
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
			$t = 'Phòng trực tiếp và trận bóng đá đang diễn ra' . ' | ' . $brand;
			$d = 'Kiểm tên môn và cặp đấu trước khi chọn phòng bình luận.';
			break;
		case 'schedule':
			$t = 'Lịch bóng đá từng ngày theo giải' . ' | ' . $brand;
			$d = 'Xem lịch các cặp cùng vòng khi trận trải qua nhiều ngày.';
			break;
		case 'results':
			$t = 'Kết quả bóng đá theo nhóm giải' . ' | ' . $brand;
			$d = 'Tìm tỷ số đúng lượt gặp ở cúp hoặc giải quốc nội.';
			break;
		case 'standings':
			$l = $ctx['league'] ?? null;
			$t = $l ? 'Bảng xếp hạng ' . $l['name'] . ' mới nhất | ' . $brand : 'Bảng xếp hạng bóng đá các giải hàng đầu | ' . $brand;
			$d = $l ? 'BXH ' . $l['name'] . ' mùa giải ' . CKGD_API::season( (int) $l['id'], (int) $l['season'] ) . ' cập nhật sau mỗi vòng đấu.' : 'Bảng xếp hạng Ngoại hạng Anh, La Liga, Serie A, Bundesliga, Ligue 1, Cúp C1, V-League mới nhất.';
			break;
		case 'league':
			$l = $ctx['league'];
			$t = $l['name'] . ' – Trực tiếp, lịch thi đấu, BXH | ' . $brand;
			$d = 'Xem trực tiếp ' . $l['name'] . ', lịch thi đấu, kết quả và bảng xếp hạng ' . $l['name'] . ' mới nhất tại ' . $brand . '.';
			break;
		case 'video':
			$t = 'Video bàn thắng và bản tin các giải' . ' | ' . $brand;
			$d = 'Tìm đoạn tổng hợp theo đối thủ và kiểm kết quả sau pha ghi bàn.';
			break;
		case 'leagues':
			$t = 'Danh mục giải bóng đá trong nước và quốc tế' . ' | ' . $brand;
			$d = 'Phân biệt giải trẻ và giải đội một bằng tên đầy đủ và quốc gia.';
			break;
		default:
			if ( is_front_page() ) {
				$t = 'CaKhia Giải Đấu theo quốc gia và ngày thi đấu';
				$d = 'Tìm nhóm trận theo tên nước, phân biệt các hạng đấu và mở lịch riêng của giải.';
			}
	}
	return [ $t, $d ];
}

add_filter( 'pre_get_document_title', function ( $title ) {
	if ( defined( 'RANK_MATH_VERSION' ) ) {
		return $title;
	}
	list( $t ) = ckgd_seo();
	return $t ?: $title;
}, 99 );

function ckgd_canonical() {
	if ( ckgd_seo_virtual() ) {
		return ckgd_seo_canonical();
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

function ckgd_head_meta() {
	list( $t, $d ) = ckgd_seo();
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
	list( $t, $d ) = ckgd_head_meta();
	$canon         = ckgd_canonical();
	$tags          = [
		[ 'name', 'description', $d ],
		[ 'property', 'og:locale', 'vi_VN' ],
		[ 'property', 'og:type', is_singular( 'post' ) ? 'article' : 'website' ],
		[ 'property', 'og:site_name', ckgd_brand() ],
		[ 'property', 'og:title', $t ],
		[ 'property', 'og:description', $d ],
		[ 'property', 'og:url', $canon ],
	];
	foreach ( $tags as list( $attr, $key, $value ) ) {
		if ( '' !== $value ) {
			echo '<meta ' . $attr . '="' . esc_attr( $key ) . '" content="' . esc_attr( $value ) . '">' . "\n";
		}
	}
	ckgd_share_tags( $t, $d );
	if ( $canon ) {
		echo '<link rel="canonical" href="' . esc_url( $canon ) . '">' . "\n";
	}
	$ctx = ckgd_ctx();
	if ( 'match' === $ctx['view'] && ! empty( $ctx['match'] ) ) {
		$ev = ckgd_schema_event( $ctx['match'], $canon, $d );
		unset( $ev['mainEntityOfPage'] );
		ckgd_ld( $ev );
	}
}, 2 );

add_action( 'wp', function () {
	if ( ! defined( 'RANK_MATH_VERSION' ) ) {
		remove_action( 'wp_head', 'rel_canonical' );
	}
} );

function ckgd_ld( $node = null ) {
	static $nodes = [];
	if ( $node ) {
		unset( $node['@context'] );
		$nodes[] = $node;
	}
	return $nodes;
}
add_action( 'wp_footer', function () {
	$nodes = ckgd_ld();
	if ( is_front_page() && ! defined( 'RANK_MATH_VERSION' ) && ! defined( 'WPSEO_VERSION' ) && ! defined( 'AIOSEO_VERSION' ) ) {
		$url     = home_url( '/' );
		$nodes[] = [
			'@type'      => 'WebSite',
			'@id'        => $url . '#website',
			'name'       => ckgd_brand(),
			'url'        => $url,
			'inLanguage' => get_bloginfo( 'language' ),
		];
		$nodes[] = [
			'@type'    => 'WebPage',
			'name'     => wp_get_document_title(),
			'url'      => $url,
			'isPartOf' => [ '@id' => $url . '#website' ],
		];
	}
	if ( defined( 'RANK_MATH_VERSION' ) ) {
		$nodes = array_values( array_filter( $nodes, fn ( $n ) => 'BreadcrumbList' !== ( $n['@type'] ?? '' ) ) );
	}
	if ( $nodes ) {
		echo '<script type="application/ld+json">' . wp_json_encode( [ '@context' => 'https://schema.org', '@graph' => $nodes ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP ) . '</script>' . "\n";
	}
}, 5 );

function ckgd_seo_virtual() {
	$ctx = ckgd_ctx();
	return ( 'match' === $ctx['view'] && ! empty( $ctx['match'] ) )
		|| ( 'league' === $ctx['view'] && ! empty( $ctx['league'] ) )
		|| ( 'standings' === $ctx['view'] && ! empty( $ctx['league'] ) );
}
function ckgd_seo_canonical() {
	$ctx = ckgd_ctx();
	switch ( $ctx['view'] ) {
		case 'match':
			return ckgd_url_match( $ctx['match'] );
		case 'league':
			return ckgd_url_league( $ctx['league'] );
		case 'standings':
			return ckgd_url_standings( $ctx['league'] );
	}
	return '';
}
function ckgd_seo_image() {
	return CKGD_URI . '/assets/img/og.jpg';
}

add_filter( 'rank_math/frontend/title', function ( $t ) {
	return ckgd_seo_virtual() ? ckgd_seo()[0] : $t;
}, 99 );
add_filter( 'rank_math/frontend/description', function ( $d ) {
	return ckgd_seo_virtual() ? ckgd_seo()[1] : $d;
}, 99 );
add_filter( 'rank_math/frontend/canonical', function ( $c ) {
	return ckgd_seo_virtual() ? ckgd_seo_canonical() : $c;
}, 99 );
add_filter( 'rank_math/frontend/robots', function ( $r ) {
	if ( ! ckgd_seo_virtual() ) {
		return $r;
	}
	return [ 'index' => 'index', 'follow' => 'follow', 'max-snippet' => 'max-snippet:-1', 'max-video-preview' => 'max-video-preview:-1', 'max-image-preview' => 'max-image-preview:large' ];
}, 99 );
add_filter( 'rank_math/opengraph/url', function ( $u ) {
	return ckgd_seo_virtual() ? ckgd_seo_canonical() : $u;
}, 99 );
add_filter( 'rank_math/opengraph/type', function ( $t ) {
	return ckgd_seo_virtual() ? ( 'match' === ckgd_ctx()['view'] ? 'video.other' : 'website' ) : $t;
}, 99 );
foreach ( [ 'facebook/og_title' => 0, 'twitter/twitter_title' => 0, 'facebook/og_description' => 1, 'twitter/twitter_description' => 1 ] as $tag => $i ) {
	add_filter( 'rank_math/opengraph/' . $tag, function ( $v ) use ( $i ) {
		return ckgd_seo_virtual() ? ckgd_seo()[ $i ] : $v;
	}, 99 );
}
foreach ( [ 'facebook', 'twitter' ] as $net ) {
	add_filter( 'rank_math/opengraph/' . $net . '/image', function ( $img ) {
		return ckgd_seo_virtual() || ! $img ? ckgd_seo_image() : $img;
	}, 99 );
}

function ckgd_schema_event( $m, $canon, $desc ) {
	$lurl   = ! empty( $m['league']['id'] ) ? ckgd_url_league( $m['league'] ) : '';
	$status = [ 'PST' => 'EventPostponed', 'CANC' => 'EventCancelled', 'ABD' => 'EventCancelled' ][ $m['code'] ?? '' ] ?? 'EventScheduled';
	return array_filter( [
		'@type'               => 'SportsEvent',
		'@id'                 => ckgd_url_match( $m ) . '#event',
		'name'                => $m['home']['name'] . ' vs ' . $m['away']['name'] . ' – ' . $m['league']['name'],
		'description'         => $desc,
		'url'                 => ckgd_url_match( $m ),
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
		'mainEntityOfPage'    => [ '@id' => ckgd_url_match( $m ) . '#webpage' ],
	] );
}


add_filter( 'rank_math/json_ld', function ( $data ) {
	if ( ! ckgd_seo_virtual() ) {
		return $data;
	}
	$ctx   = ckgd_ctx();
	$canon = ckgd_seo_canonical();
	list( $title, $desc ) = ckgd_seo();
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
		$lurl   = ! empty( $m['league']['id'] ) ? ckgd_url_league( $m['league'] ) : '';
		$crumbs = array_merge( $crumbs, [ [ 'Trực tiếp bóng đá', home_url( 'truc-tiep/' ) ] ], $lurl ? [ [ $m['league']['name'], $lurl ] ] : [], [ [ $m['home']['name'] . ' vs ' . $m['away']['name'], $canon ] ] );
		$data['CkSportsEvent'] = ckgd_schema_event( $m, $canon, $desc );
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
	require_once CKGD_DIR . '/inc/modules/rm-sitemap.php';
	$providers[] = new CKGD_RM_Sitemap();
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
