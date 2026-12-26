<?php
defined( 'ABSPATH' ) || exit;

const CKLI_LV_LIVE = [ 'LIVE', '1H', '2H', 'HT', 'ET', 'P', 'BT' ];
const CKLI_LV_SPORT = [
	1 => 'Bóng đá',
	2 => 'Bóng rổ',
	3 => 'Bóng bầu dục',
	4 => 'Tennis',
	5 => 'Esports',
	6 => 'Bóng chuyền',
	7 => 'Đua xe F1',
	8 => 'Bóng chày',
	9 => 'Võ thuật',
	10 => 'Rugby'
];
const CKLI_LV_LEAGUE_SPORT = [
	'NHL'      => 'Khúc côn cầu',
	'NFL'      => 'Bóng bầu dục',
	'NCAA'     => 'Bóng bầu dục',
	'PDC'      => 'Phi tiêu',
	'phi tiêu' => 'Phi tiêu',
];

function ckli_lv_sport( int $type, string $league ): string {
	if ( 1 !== $type && 2 !== $type ) {
		foreach ( CKLI_LV_LEAGUE_SPORT as $word => $sport ) {
			if ( false !== mb_stripos( $league, $word ) ) {
				return $sport;
			}
		}
	}
	return CKLI_LV_SPORT[ $type ] ?? 'Thể thao';
}

function ckli_lv_url( $v, $feed ) {
	if ( is_array( $v ) && isset( $v[0], $v[1], $v[2] ) && 'u' === $v[0] ) {
		$host = $feed['hosts'][ (string) $v[1] ] ?? '';
		return $host ? $host . $v[2] : '';
	}
	if ( is_string( $v ) && preg_match( '#^https?://#i', $v ) ) {
		return $v;
	}
	return '';
}

function ckli_lv_img( $v, $kind, $feed ) {
    $url = ckli_lv_image_url( $v, $kind, $feed );
    if ( in_array( basename( (string) wp_parse_url( $url, PHP_URL_PATH ) ), [
        'VOID_Masters_2026.jpg',
        '3800f094b0bb8ac1e4ad737b9adf27f505f2dfc3d7ec49cf373c1bdf48.webp',
    ], true ) ) {
        return '';
    }
    return $url;
}

function ckli_lv_image_url( $v, $kind, $feed ) {
	if ( is_string( $v ) ) {
		return preg_match( '#^https?://#i', $v ) ? $v : '';
	}
	if ( ! is_array( $v ) || count( $v ) < 2 ) {
		return '';
	}
	if ( 'u' === $v[0] ) {
		return ckli_lv_url( $v, $feed );
	}
	$p = $feed['image_paths'][ $kind ][ (string) $v[0] ] ?? null;
	if ( ! $p ) {
		return '';
	}
	$host = $feed['hosts'][ (string) $p[0] ] ?? '';
	if ( ! $host ) {
		return '';
	}
	$file = (string) $v[1];
	return $host . $p[1] . str_replace( ' ', '%20', $file );
}

function ckli_lv_obj( $v, $dict, $defaults ) {
	if ( is_int( $v ) || ( is_string( $v ) && ctype_digit( $v ) ) ) {
		$v = $dict[ (string) $v ] ?? [];
	}
	return is_array( $v ) ? array_merge( (array) $defaults, $v ) : (array) $defaults;
}

function ckli_lv_code( $st ) {
	$st = strtoupper( (string) $st );
	if ( 'PEND' === $st ) {
		return 'PST';
	}
	if ( 'FT' === $st || 'NS' === $st || 'HT' === $st || '1H' === $st || '2H' === $st ) {
		return $st;
	}
	if ( in_array( $st, CKLI_LV_LIVE, true ) ) {
		return 'LIVE';
	}
	return $st ?: 'NS';
}

function ckli_lv_events( $file ) {
	static $memo = [];
	if ( isset( $memo[ $file ] ) ) {
		return $memo[ $file ];
	}
	$feed = ckli_fetch( 'video/' . $file );
	$out = [];
	if ( empty( $feed['events'] ) ) {
		return $memo[ $file ] = $out;
	}
	$def = (array) ( $feed['defaults'] ?? [] );
	$odef = (array) ( $feed['object_defaults'] ?? [] );
	foreach ( $feed['events'] as $raw ) {
		$e = array_merge( $def, (array) $raw );
		$lg = ckli_lv_obj( $e['lg'] ?? null, $feed['leagues'] ?? [], $odef['league'] ?? [] );
		$tm = (array) ( $e['tm'] ?? [] );
		$h = ckli_lv_obj( $tm['h'] ?? null, $feed['teams'] ?? [], $odef['team'] ?? [] );
		$a = ckli_lv_obj( $tm['a'] ?? null, $feed['teams'] ?? [], $odef['team'] ?? [] );
		if ( 1 !== (int) ( $e['ty'] ?? 1 ) && preg_match( '~phi tiêu|\bPDC\b~iu', implode( ' ', [ $h['name'] ?? '', $a['name'] ?? '', $lg['name'] ?? '' ] ) ) ) {
			continue;
		}
		$code = ckli_lv_code( $e['st'] ?? 'NS' );
		$sc = (array) ( $e['sc'] ?? [] );
		$show = in_array( $code, [ 'LIVE', '1H', '2H', 'HT', 'FT' ], true ) && isset( $sc['ft'][0] ) && array_filter( $sc['ft'] );

		$streams = [];
		$seen = [];
		foreach ( (array) ( $e['bl'] ?? [] ) as $b ) {
			$b = ckli_lv_obj( $b, $feed['commentators'] ?? [], $odef['blv'] ?? [] );
			$name = trim( (string) ( $b['name'] ?? '' ) );
			foreach ( [ 'hd' => 'HD', 'pc' => 'HD', 'sd' => 'SD', 'mb' => 'SD' ] as $k => $q ) {
				$u = ckli_lv_url( $b[ $k ] ?? '', $feed );
				if ( ! $u || isset( $seen[ $u ] ) ) {
					continue;
				}
				$seen[ $u ] = 1;
				$streams[] = [
					'label' => ( $name ? 'BLV ' . $name : 'Server ' . ( count( $streams ) + 1 ) ),
					'q' => $q,
					'url' => $u,
					'type' => preg_match( '/\.m3u8(\?|$)/i', $u )
						? 'hls'
						: ( preg_match( '/\.(mp4|webm)(\?|$)/i', $u ) ? 'mp4' : 'iframe' ),
				];
			}
		}
		$cnt = array_count_values( array_column( $streams, 'label' ) );
		foreach ( $streams as &$s ) {
			if ( $cnt[ $s['label'] ] > 1 ) {
				$s['label'] .= ' · ' . $s['q'];
			}
		}
		unset( $s );

		$ty = (int) ( $e['ty'] ?? 1 );
		$ts = (int) ( $e['ts'] ?? 0 );
		$lid = (string) ( $lg['id'] ?? '' );
		$out[ (string) $e['id'] ] = [
			'id' => 0,
			'eid' => (string) $e['id'],
			'ty' => $ty,
			'sport' => ckli_lv_sport( $ty, (string) ( $lg['name'] ?? '' ) ),
			'ts' => $ts,
			'date' => wp_date( 'Y-m-d', $ts ),
			'time' => wp_date( 'H:i', $ts ),
			'code' => $code,
			'status' => $feed['statuses'][ $e['st'] ?? '' ] ?? '',
			'el' => ! empty( $e['lt'] ) && in_array( $code, [ 'LIVE', '1H', '2H' ], true ) ? (string) $e['lt'] : '',
			'ex' => '',
			'gh' => $show ? (string) $sc['ft'][0] : '',
			'ga' => $show ? (string) $sc['ft'][1] : '',
			'hth' => isset( $sc['ht'][0] ) && $show ? (string) $sc['ht'][0] : '',
			'hta' => isset( $sc['ht'][1] ) && $show ? (string) $sc['ht'][1] : '',
			'pnh' => '',
			'pna' => '',
			'corners' => (array) ( $e['cs'] ?? [] ),
			'votes' => (array) ( $e['vt'] ?? [] ),
			'views' => (int) ( $e['vw'] ?? 0 ),
			'hs' => (int) ( $e['vw'] ?? 0 ),
			'hot' => ! empty( $e['ht'] ) || ! empty( $e['hp'] ),
			'order' => (int) ( $e['or'] ?? 0 ),
			'banner' => ckli_lv_img( $e['hb'] ?? '', 'banner', $feed ),
			'desc' => (string) ( $e['ds'] ?? '' ),
			'odds' => (array) ( $e['od'] ?? [] ),
			'winner' => (array) ( $e['wn'] ?? [] ),
			'coaches' => [ trim( (string) ( $h['coach'] ?? '' ) ), trim( (string) ( $a['coach'] ?? '' ) ) ],
			'lcode' => (string) ( $lg['code'] ?? '' ),
			'lt' => (string) ( $e['lt'] ?? '' ),
			'round' => '',
			'season' => '',
			'ref' => '',
			'venue' => '',
			'city' => '',
			'tags' => '',
			'league' => [
				'id' => 0,
				'lid' => $lid,
				'name' => trim( (string) ( $lg['name'] ?? '' ) ) ?: ( CKLI_LV_SPORT[ $ty ] ?? '' ),
				'name_en' => trim( (string) ( $lg['name'] ?? '' ) ),
				'country' => (string) ( $lg['country'] ?? '' ),
				'logo' => ckli_lv_img( $lg['logo'] ?? '', 'league', $feed ),
				'flag' => '',
				'color' => (string) ( $lg['color'] ?? '' ),
				'prio' => 900,
			],
			'home' => [
				'id' => 0,
				'name' => trim( (string) ( $h['name'] ?? '' ) ) ?: 'Đội nhà',
				'logo' => ckli_lv_img( $h['logo'] ?? '', 'team', $feed )
			],
			'away' => [
				'id' => 0,
				'name' => trim( (string) ( $a['name'] ?? '' ) ) ?: 'Đội khách',
				'logo' => ckli_lv_img( $a['logo'] ?? '', 'team', $feed )
			],
			'streams' => $streams,
			'src' => 'video',
		];
	}
	return $memo[ $file ] = $out;
}

function ckli_lv_rooms() {
	return ckli_lv_events( 'livestream.json' );
}

function ckli_lv_schedule() {
	return ckli_lv_events( 'all.json' );
}

function ckli_lv_event( $eid ) {
	$eid = (string) $eid;
	$rooms = ckli_lv_rooms();
	if ( isset( $rooms[ $eid ] ) ) {
		return $rooms[ $eid ];
	}
	$all = ckli_lv_schedule();
	return $all[ $eid ] ?? null;
}

function ckli_name_tokens( $s ) {
	$s = strtolower( remove_accents( (string) $s ) );
	$s = preg_replace( '/[^a-z0-9]+/', ' ', $s );
	$stop = [
		'fc', 'cf', 'sc', 'ac', 'club', 'fk', 'afc', 'cd', 'ud', 'the', 'de', 'cs', 'sk', 'if', 'bk', 'sv', 'vfb', 'as',
		'ss', 'us', 'clb', 'nu', 'women', 'w'
	];
	return array_values( array_diff( array_filter( explode( ' ', $s ) ), $stop ) );
}

function ckli_name_sim( $a, $b ) {
	$x = ckli_name_tokens( $a );
	$y = ckli_name_tokens( $b );
	if ( ! $x || ! $y ) {
		return 0;
	}
	$hit = 0;
	foreach ( $x as $t ) {
		foreach ( $y as $u ) {
			if ( $t === $u || ( strlen( $t ) >= 4 && strlen( $u ) >= 4 && 0 === strncmp( $t, $u, 4 ) ) ) {
				$hit++;
				break;
			}
		}
	}
	return $hit / min( count( $x ), count( $y ) );
}

function ckli_lv_links() {
	static $map = null;
	if ( null !== $map ) {
		return $map;
	}
	$map = [ 'fx' => [], 'ev' => [] ];
	$fx = ckli_all_matches();
	$evts = ckli_lv_rooms() + ckli_lv_schedule();
	foreach ( $evts as $eid => $e ) {
		if ( 1 !== $e['ty'] ) {
			continue;
		}
		$best = 0;
		$bid = 0;
		foreach ( $fx as $m ) {
			if ( abs( $m['ts'] - $e['ts'] ) > 1800 ) {
				continue;
			}
			$sh = ckli_name_sim( $m['home']['name'], $e['home']['name'] );
			$sa = ckli_name_sim( $m['away']['name'], $e['away']['name'] );
			$sc = $sh + $sa;
			$ok = ( $sh >= 0.5 && $sa >= 0.5 ) || ( max( $sh, $sa ) >= 1 && min( $sh, $sa ) >= 0.34 );
			if ( $ok && $sc > $best ) {
				$best = $sc;
				$bid = $m['id'];
			}
		}
		if ( $bid && ( ! isset( $map['fx'][ $bid ] ) || ! empty( $e['streams'] ) ) ) {
			$map['fx'][ $bid ] = $eid;
			$map['ev'][ $eid ] = $bid;
		}
	}
	return $map;
}

function ckli_streams_for( $m ) {
	if ( ! empty( $m['streams'] ) ) {
		return $m['streams'];
	}
	if ( ! empty( $m['id'] ) ) {
		$links = ckli_lv_links();
		$eid = $links['fx'][ $m['id'] ] ?? '';
		$rooms = ckli_lv_rooms();
		if ( $eid && isset( $rooms[ $eid ] ) ) {
			return $rooms[ $eid ]['streams'];
		}
	}
	return [];
}

function ckli_live_rooms() {
	static $list = null;
	if ( null !== $list ) {
		return $list;
	}
	$list = [];
	$links = ckli_lv_links();
	foreach ( ckli_lv_rooms() as $eid => $e ) {
		if ( empty( $e['streams'] ) ) {
			continue;
		}
		$fid = $links['ev'][ $eid ] ?? 0;
		if ( $fid && ( $m = ckli_match( $fid ) ) ) {
			$m['streams'] = $e['streams'];
			$m['eid'] = $eid;
			$m['views'] = $e['views'];
			$m['hot'] = $e['hot'];
			$m['sport'] = $e['sport'];
			$m['ty'] = 1;
			$list[] = $m;
		} else {
			$list[] = $e;
		}
	}
	usort( $list, function ( $x, $y ) {
		$fx = ( 1 === ( $x['ty'] ?? 1 ) ) ? 0 : 1;
		$fy = ( 1 === ( $y['ty'] ?? 1 ) ) ? 0 : 1;
		return [
			$fx,
			empty( $x['hot'] ) ? 1 : 0,
			-( $x['views'] ?? 0 ),
			$x['ts']
		] <=> [ $fy, empty( $y['hot'] ) ? 1 : 0, -( $y['views'] ?? 0 ), $y['ts'] ];
	} );
	return $list;
}

function ckli_broadcast_upcoming( $limit = 60 ) {
	$now = time();
	$list = array_values( array_filter(
		ckli_lv_schedule(),
		function ( $e ) use ( $now ) { return 'NS' === $e['code'] && $e['ts'] > $now - 900; }
	) );
	usort( $list, function ( $a, $b ) { return $a['ts'] <=> $b['ts']; } );
	$links = ckli_lv_links();
	foreach ( $list as &$e ) {
		$e['fid'] = $links['ev'][ $e['eid'] ] ?? 0;
	}
	unset( $e );
	return array_slice( $list, 0, $limit );
}

function ckli_yt_items( $file ) {
	$feed = ckli_fetch( 'video/' . $file );
	$items = [];
	foreach ( (array) ( $feed['items'] ?? [] ) as $v ) {
		$id = $v['id'] ?? ( $v['video_id'] ?? '' );
		if ( ! $id || ( isset( $v['embeddable'] ) && ! $v['embeddable'] ) ) {
			continue;
		}
		$items[] = ckli_yt_norm( $v, $id );
	}
	return $items;
}

function ckli_yt_norm( $v, $id ) {
	return [
		'id' => $id,
		'title' => (string) ( $v['title'] ?? '' ),
		'dur' => ckli_iso_dur( $v['duration'] ?? '' ),
		'pub' => isset( $v['published_at'] ) ? strtotime( $v['published_at'] ) : 0,
		'thumb' => 'https://i.ytimg.com/vi/' . rawurlencode( $id ) . '/sddefault.jpg',
		'thumb_sm' => 'https://i.ytimg.com/vi/' . rawurlencode( $id ) . '/mqdefault.jpg',
		'thumb_hq' => 'https://i.ytimg.com/vi/' . rawurlencode( $id ) . '/hq720.jpg',
		'thumb_fb' => 'https://i.ytimg.com/vi/' . rawurlencode( $id ) . '/hqdefault.jpg',
		'live' => ( $v['live_status'] ?? ( $v['status'] ?? '' ) ) === 'live',
	];
}

function ckli_yt_playlists( $limit = 10, $per = 12 ) {
	$feed = ckli_fetch( 'video/playlists.json' );
	$out = [];
	foreach ( (array) ( $feed['items'] ?? [] ) as $p ) {
		$vids = [];
		foreach ( (array) ( $p['videos'] ?? [] ) as $v ) {
			if ( ! empty( $v['video_id'] ) && ( ! isset( $v['embeddable'] ) || $v['embeddable'] ) ) {
				$vids[] = ckli_yt_norm( $v, $v['video_id'] );
			}
		}
		if ( count( $vids ) < 3 ) {
			continue;
		}
		usort( $vids, function ( $a, $b ) { return $b['pub'] <=> $a['pub']; } );
		$out[] = [
			'id' => $p['id'],
			'title' => trim( $p['title'] ),
			'count' => (int) ( $p['video_count'] ?? count( $vids ) ),
			'latest' => $vids[0]['pub'],
			'videos' => array_slice( $vids, 0, $per )
		];
	}
	usort( $out, function ( $a, $b ) { return $b['latest'] <=> $a['latest']; } );
	return array_slice( $out, 0, $limit );
}

function ckli_iso_dur( $d ) {
	if ( ! preg_match( '/^PT(?:(\d+)H)?(?:(\d+)M)?(?:(\d+)S)?$/', (string) $d, $m ) ) {
		return '';
	}
	$h = (int) ( $m[1] ?? 0 );
	$i = (int) ( $m[2] ?? 0 );
	$s = (int) ( $m[3] ?? 0 );
	return $h ? sprintf( '%d:%02d:%02d', $h, $i, $s ) : sprintf( '%d:%02d', $i, $s );
}

function ckli_ago( $ts ) {
	$d = time() - $ts;
	if ( $d < 3600 ) {
		return max( 1, (int) floor( $d / 60 ) ) . ' phút trước';
	}
	if ( $d < 86400 ) {
		return (int) floor( $d / 3600 ) . ' giờ trước';
	}
	if ( $d < 86400 * 30 ) {
		return (int) floor( $d / 86400 ) . ' ngày trước';
	}
	return wp_date( 'd/m/Y', $ts );
}

function ckli_video_card( $v ) {
	ob_start();
	?>
	<button type="button" class="ckli-vcard" data-yt="<?php echo esc_attr( $v['id'] ); ?>" data-title="<?php echo esc_attr( $v['title'] ); ?>">
		<span class="ckli-vcard-thumb">
			<img src="<?php echo esc_url( $v['thumb'] ); ?>" srcset="<?php echo esc_url( $v['thumb_sm'] ); ?> 320w, <?php echo esc_url( $v['thumb'] ); ?> 640w, <?php echo esc_url( $v['thumb_hq'] ); ?> 1280w" sizes="(max-width:600px) 70vw, 340px" data-ytfb="<?php echo esc_url( $v['thumb_fb'] ); ?>" alt="<?php echo esc_attr( $v['title'] ); ?>" loading="lazy" decoding="async" width="640" height="360">
			<?php if ( $v['dur'] ) : ?><em class="ckli-vcard-dur"><?php echo esc_html( $v['dur'] ); ?></em><?php endif; ?>
			<span class="ckli-vcard-play"><svg viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg></span>
		</span>
		<span class="ckli-vcard-t"><?php echo esc_html( $v['title'] ); ?></span>
		<?php if ( $v['pub'] ) : ?><small><?php echo esc_html( ckli_ago( $v['pub'] ) ); ?></small><?php endif; ?>
	</button>
	<?php
	return ob_get_clean();
}

function ckli_broadcast_row( $e ) {
	$url = $e['fid'] && ( $m = ckli_match( $e['fid'] ) ) ? ckli_url_match( $m ) : ckli_url_room( $e );
	ob_start();
	?>
	<a class="ckli-brow" href="<?php echo esc_url( $url ); ?>">
		<span class="ckli-brow-time"><b><?php echo esc_html( $e['time'] ); ?></b><small><?php echo esc_html( ckli_date_label( $e['date'] ) ); ?></small></span>
		<span class="ckli-brow-sport ckli-s<?php echo (int) $e['ty']; ?>"><?php echo esc_html( $e['sport'] ); ?></span>
		<span class="ckli-brow-teams">
			<span><?php echo ckli_img( $e['home']['logo'], $e['home']['name'], 'ckli-tl', 22 ); ?><b><?php echo esc_html( $e['home']['name'] ); ?></b></span>
			<span><?php echo ckli_img( $e['away']['logo'], $e['away']['name'], 'ckli-tl', 22 ); ?><b><?php echo esc_html( $e['away']['name'] ); ?></b></span>
		</span>
		<span class="ckli-brow-lg"><?php echo esc_html( $e['league']['name'] ); ?></span>
		<span class="ckli-brow-cta"><span class="ckli-btn-mini">Đặt lịch xem</span></span>
	</a>
	<?php
	return ob_get_clean();
}

function ckli_url_room( $e ) {
	return ckli_url_match( $e );
}

add_action( 'rest_api_init', function () {
	register_rest_route( 'ckli/v1', '/streams', [
		'methods' => 'GET',
		'permission_callback' => '__return_true',
		'callback' => function ( $req ) {
			$mid = (int) $req->get_param( 'mid' );
			$eid = preg_replace( '/[^a-zA-Z0-9]/', '', (string) $req->get_param( 'ev' ) );
			$streams = [];
			$ev = null;
			ckli_prefetch( [ 'video/livestream.json', 'video/all.json', 'hot.json', 'live.json' ] );
			if ( $eid ) {
				$ev = ckli_lv_event( $eid );
				$streams = $ev ? $ev['streams'] : [];
			}
			if ( ! $streams && $mid ) {
				$m = ckli_match( $mid );
				if ( $m ) {
					$streams = ckli_streams_for( $m );
				}
			}
			$res = new WP_REST_Response( [ 'streams' => array_values( $streams ), 'code' => $ev['code'] ?? null ] );
			$res->header( 'Cache-Control', 'public, max-age=20' );
			return $res;
		},
	] );
} );

function ckli_live_feed() {
	static $feed = null;
	if ( null !== $feed ) {
		return $feed;
	}
	$feed = ckli_live_rooms();
	$ids = array_filter( array_column( $feed, 'id' ) );
	$fx = ckli_lv_links()['fx'];
	foreach ( ckli_live_matches() as $m ) {
		if ( ! in_array( $m['id'], $ids, true ) ) {
			$m['eid'] = $fx[ $m['id'] ] ?? '';
			$feed[] = $m;
		}
	}
	return $feed;
}
