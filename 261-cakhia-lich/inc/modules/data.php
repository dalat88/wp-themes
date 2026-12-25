<?php
defined( 'ABSPATH' ) || exit;

const CKLI_MEDIA = 'https://img.383.im/';
const CKLI_LIVE_CODES = [ '1H', 'HT', '2H', 'ET', 'BT', 'P', 'LIVE', 'INT', 'SUSP' ];
const CKLI_DONE_CODES = [ 'FT', 'AET', 'PEN' ];
const CKLI_OFF_CODES = [ 'PST', 'CANC', 'ABD', 'AWD', 'WO' ];

const CKLI_VIET_TEAMS = [
	'Binh Dinh' => 'Bình Định',
	'Binh Duong' => 'Bình Dương',
	'Da Nang' => 'Đà Nẵng',
	'Dong Thap' => 'Đồng Tháp',
	'Ha Noi' => 'Hà Nội',
	'Hai Phong' => 'Hải Phòng',
	'Ho Chi Minh' => 'Hồ Chí Minh',
	'Hoang Anh Gia Lai' => 'Hoàng Anh Gia Lai',
	'Hung Yen' => 'Hưng Yên',
	'Lam Dong' => 'Lâm Đồng',
	'Nam Dinh' => 'Nam Định',
	'Pho Hien' => 'Phố Hiến',
	'Phu Dong' => 'Phù Đổng',
	'Quang Nam' => 'Quảng Nam',
	'Sanna Khanh Hoa' => 'Sanna Khánh Hòa',
	'Song Lam Nghe An' => 'Sông Lam Nghệ An',
	'Thai Nguyen' => 'Thái Nguyên',
	'Than Quang Ninh' => 'Than Quảng Ninh',
	'Xuan Thien Phu Tho' => 'Xuân Thiện Phú Thọ',
	'England' => 'Anh',
	'Spain' => 'Tây Ban Nha',
	'Italy' => 'Ý',
	'Germany' => 'Đức',
	'France' => 'Pháp',
	'Portugal' => 'Bồ Đào Nha',
	'Netherlands' => 'Hà Lan',
	'Belgium' => 'Bỉ',
	'Denmark' => 'Đan Mạch',
	'Sweden' => 'Thụy Điển',
	'Norway' => 'Na Uy',
	'Finland' => 'Phần Lan',
	'Switzerland' => 'Thụy Sĩ',
	'Austria' => 'Áo',
	'Poland' => 'Ba Lan',
	'Greece' => 'Hy Lạp',
	'Russia' => 'Nga',
	'Czechia' => 'Séc',
	'Czech Republic' => 'Séc',
	'Türkiye' => 'Thổ Nhĩ Kỳ',
	'Cyprus' => 'Síp',
	'Rep. Of Ireland' => 'Ireland',
	'Northern Ireland' => 'Bắc Ireland',
	'FYR Macedonia' => 'Bắc Macedonia',
	'Bosnia & Herzegovina' => 'Bosnia và Herzegovina',
	'Faroe Islands' => 'Quần đảo Faroe',
	'Vietnam' => 'Việt Nam',
	'Thailand' => 'Thái Lan',
	'Cambodia' => 'Campuchia',
	'Laos' => 'Lào',
	'Timor-Leste' => 'Đông Timor',
	'China' => 'Trung Quốc',
	'Chinese Taipei' => 'Đài Bắc Trung Hoa',
	'Hong Kong' => 'Hồng Kông',
	'Macau' => 'Ma Cao',
	'Mongolia' => 'Mông Cổ',
	'Japan' => 'Nhật Bản',
	'South Korea' => 'Hàn Quốc',
	'North Korea' => 'Triều Tiên',
	'India' => 'Ấn Độ',
	'Saudi Arabia' => 'Ả Rập Xê Út',
	'United Arab Emirates' => 'UAE',
	'Australia' => 'Úc',
	'USA' => 'Mỹ',
	'Dominican Republic' => 'Cộng hòa Dominica',
	'Egypt' => 'Ai Cập',
	'Morocco' => 'Ma Rốc',
	'South Africa' => 'Nam Phi',
	'South Sudan' => 'Nam Sudan',
	'Ivory Coast' => 'Bờ Biển Ngà',
	'Cape Verde Islands' => 'Cabo Verde',
	'Congo DR' => 'CHDC Congo',
	'Central African Republic' => 'Cộng hòa Trung Phi',
	'Equatorial Guinea' => 'Guinea Xích Đạo',
];
const CKLI_VIET_LEAGUES = [
	667  => 'Giao hữu câu lạc bộ',
	1039 => 'Cúp quốc tế Ngoại hạng Anh',
];

function ckli_team_name( $name ) {
	if ( isset( CKLI_VIET_TEAMS[ $name ] ) ) {
		return CKLI_VIET_TEAMS[ $name ];
	}
	return preg_match( '/^(.+) (U\d\d)$/', $name, $m ) && isset( CKLI_VIET_TEAMS[ $m[1] ] ) ? $m[2] . ' ' . CKLI_VIET_TEAMS[ $m[1] ] : $name;
}

function ckli_league_name( $l ) {
	return CKLI_VIET_LEAGUES[ (int) $l['id'] ] ?? ( $l['name_vi'] ?: $l['name'] );
}

function ckli_fetch( $path ) {
	$res = CKLI_API::get( $path );
	if ( is_wp_error( $res ) ) {
		if ( 404 !== ( $res->get_error_data()['status'] ?? 0 ) ) {
			$GLOBALS['ckli_api_down'] = true;
		}
		return [];
	}
	return $res['json'];
}

function ckli_prefetch( $paths ) {
	CKLI_API::prefetch( array_values( $paths ) );
}

function ckli_fx_path( $date ) {
	return 'fixtures/' . str_replace( '-', '', $date ) . '.json';
}

function ckli_date_range( $from, $to ) {
	$out = [];
	$t = strtotime( wp_date( 'Y-m-d' ) . ' 12:00:00' );
	for ( $i = $from; $i <= $to; $i++ ) {
		$out[] = gmdate( 'Y-m-d', $t + $i * DAY_IN_SECONDS );
	}
	return $out;
}

function ckli_fx_warm( $dates ) {
	ckli_prefetch( array_map( 'ckli_fx_path', $dates ) );
}

function ckli_fx_index( $date ) {
	static $memo = [];
	if ( ! isset( $memo[ $date ] ) ) {
		$raw = ckli_fetch( ckli_fx_path( $date ) );
		$idx = [];
		if ( ! empty( $raw['matches'] ) && ! empty( $raw['schema']['matches'] ) ) {
			$sm = array_flip( $raw['schema']['matches'] );
			foreach ( $raw['matches'] as $r ) {
				$idx[ (int) $r[ $sm['id'] ] ] = [ (int) $r[ $sm['h'] ], (int) $r[ $sm['a'] ], (int) $r[ $sm['lg'] ] ];
			}
		}
		$memo[ $date ] = $idx;
	}
	return $memo[ $date ];
}

function ckli_fixtures_on( $date ) {
	static $memo = [];
	if ( isset( $memo[ $date ] ) ) {
		return $memo[ $date ];
	}
	$list = ckli_normalize_feed( ckli_fetch( ckli_fx_path( $date ) ), 'fx' );
	foreach ( ckli_normalize_feed( ckli_fetch( 'live.json' ), 'live' ) as $id => $m ) {
		if ( $m['date'] !== $date ) {
			continue;
		}
		$m['league']['prio'] = isset( $list[ $id ] ) ? $list[ $id ]['league']['prio'] : 500 + $m['league']['prio'];
		$list[ $id ] = $m;
	}
	if ( count( $memo ) > 6 ) {
		$memo = [];
	}
	return $memo[ $date ] = $list;
}

function ckli_fx_rows( $date, $ids ) {
	$ids = array_flip( array_map( 'intval', (array) $ids ) );
	$raw = ckli_fetch( ckli_fx_path( $date ) );
	if ( empty( $raw['matches'] ) || empty( $raw['schema']['matches'] ) ) {
		return [];
	}
	$ki = array_search( 'id', $raw['schema']['matches'], true );
	$raw['matches'] = array_values( array_filter(
		$raw['matches'],
		function ( $r ) use ( $ids, $ki ) { return isset( $ids[ (int) $r[ $ki ] ] ); }
	) );
	$out = ckli_normalize_feed( $raw, 'fx' );
	$live = ckli_all_matches();
	foreach ( $out as $id => $m ) {
		if ( isset( $live[ $id ] ) && 'live' === ( $live[ $id ]['src'] ?? '' ) ) {
			$out[ $id ] = $live[ $id ];
		}
	}
	return $out;
}

function ckli_fx_find( $id, $from = -10, $to = 10 ) {
	$dates = ckli_date_range( $from, $to );
	ckli_fx_warm( $dates );
	foreach ( $dates as $d ) {
		if ( isset( ckli_fx_index( $d )[ (int) $id ] ) ) {
			return ckli_fx_rows( $d, [ $id ] )[ (int) $id ] ?? null;
		}
	}
	return null;
}

function ckli_fx_team_matches( $tids, $from = -14, $to = 7 ) {
	$tids = array_map( 'intval', (array) $tids );
	$dates = ckli_date_range( $from, $to );
	ckli_fx_warm( $dates );
	$out = [];
	foreach ( $dates as $d ) {
		$hit = array_filter( ckli_fx_index( $d ), function ( $x ) use ( $tids ) {
			return in_array( $x[0], $tids, true ) || in_array( $x[1], $tids, true );
		} );
		if ( ! $hit ) {
			continue;
		}
		$day = ckli_fx_rows( $d, array_keys( $hit ) );
		foreach ( array_keys( $hit ) as $id ) {
			if ( isset( $day[ $id ] ) ) {
				$out[ $id ] = $day[ $id ];
			}
		}
	}
	uasort( $out, function ( $a, $b ) { return $a['ts'] <=> $b['ts']; } );
	return $out;
}

function ckli_fx_league_matches( $lid, $from = -7, $to = 7 ) {
	$dates = ckli_date_range( $from, $to );
	ckli_fx_warm( $dates );
	$out = [];
	foreach ( $dates as $d ) {
		$hit = array_filter( ckli_fx_index( $d ), function ( $x ) use ( $lid ) { return $x[2] === (int) $lid; } );
		if ( ! $hit ) {
			continue;
		}
		$day = ckli_fx_rows( $d, array_keys( $hit ) );
		foreach ( array_keys( $hit ) as $id ) {
			if ( isset( $day[ $id ] ) ) {
				$out[ $id ] = $day[ $id ];
			}
		}
	}
	uasort( $out, function ( $a, $b ) { return $a['ts'] <=> $b['ts']; } );
	return array_values( $out );
}

function ckli_zip( $schema, $row ) {
	$out = [];
	foreach ( $schema as $i => $k ) {
		$out[ $k ] = $row[ $i ] ?? '';
	}
	return $out;
}

function ckli_media( $kind, $file ) {
	$name = pathinfo( (string) $file, PATHINFO_FILENAME );
	return '' === $name ? '' : CKLI_MEDIA . $kind . '/' . rawurlencode( $name ) . '.webp';
}

function ckli_venue_img( $id ) {
	return $id ? CKLI_MEDIA . 'venues/' . (int) $id . '.webp' : '';
}

function ckli_team_logo( $file ) {
	return ckli_media( 'teams', $file );
}

function ckli_league_logo( $file ) {
	return ckli_media( 'leagues', $file );
}

function ckli_flag( $file ) {
	return ckli_media( 'flags', $file );
}

function ckli_normalize_feed( $feed, $source ) {
	if ( empty( $feed['matches'] ) || empty( $feed['schema']['matches'] ) ) {
		return [];
	}
	$sm = $feed['schema']['matches'];
	$sl = $feed['schema']['leagues'];
	$st = $feed['schema']['teams'];
	$out = [];
	$order = [];
	foreach ( $feed['matches'] as $row ) {
		$m = ckli_zip( $sm, $row );
		$lg = isset( $feed['leagues'][ $m['lg'] ] )
			? ckli_zip( $sl, $feed['leagues'][ $m['lg'] ] )
			: [ 'id' => $m['lg'], 'name' => '', 'name_vi' => '', 'country_vi' => '', 'logo' => '', 'flag' => '' ];
		$h = isset( $feed['teams'][ $m['h'] ] )
			? ckli_zip( $st, $feed['teams'][ $m['h'] ] )
			: [ 'id' => $m['h'], 'name' => 'Đội nhà', 'logo' => '' ];
		$a = isset( $feed['teams'][ $m['a'] ] )
			? ckli_zip( $st, $feed['teams'][ $m['a'] ] )
			: [ 'id' => $m['a'], 'name' => 'Đội khách', 'logo' => '' ];
		if ( ! isset( $order[ $m['lg'] ] ) ) {
			$order[ $m['lg'] ] = count( $order );
		}
		$venue = $m['vid'] ? explode( '|', $m['vid'] ) : [];
		$out[ (int) $m['id'] ] = [
			'id' => (int) $m['id'],
			'ts' => (int) $m['ts'],
			'date' => $m['dt'],
			'time' => $m['tm'],
			'ref' => $m['rf'],
			'season' => $m['ss'],
			'round' => $m['rd'],
			'code' => $m['sts'],
			'status' => $m['stl'],
			'el' => $m['el'],
			'ex' => $m['ex'],
			'gh' => $m['gh'],
			'ga' => $m['ga'],
			'hth' => $m['hth'],
			'hta' => $m['hta'],
			'pnh' => $m['pnh'],
			'pna' => $m['pna'],
			'hs' => (int) $m['hs'],
			'tags' => $m['hr'],
			'p1' => (int) ( $m['p1'] ?? 0 ),
			'p2' => (int) ( $m['p2'] ?? 0 ),
			'std' => (int) ( $m['std'] ?? 0 ),
			'hw' => $m['hw'] ?? '',
			'aw' => $m['aw'] ?? '',
			'fth' => $m['fth'] ?? '',
			'fta' => $m['fta'] ?? '',
			'eth' => $m['eth'] ?? '',
			'eta' => $m['eta'] ?? '',
			'hot' => (int) ( $m['hot'] ?? 0 ),
			'vid_id' => isset( $feed['venues'][ $m['vid'] ][0] ) ? (int) $feed['venues'][ $m['vid'] ][0] : 0,
			'venue' => $venue[0] ?? '',
			'city' => $venue[1] ?? '',
			'league' => [
				'id' => (int) $lg['id'],
				'name' => ckli_league_name( $lg ),
				'name_en' => $lg['name'],
				'country' => $lg['country_vi'] ?? '',
				'logo' => ckli_league_logo( $lg['logo'] ?? '' ),
				'flag' => ckli_flag( $lg['flag'] ?? '' ),
				'prio' => $order[ $m['lg'] ],
			],
			'home' => [ 'id' => (int) $h['id'], 'name' => ckli_team_name( $h['name'] ), 'logo' => ckli_team_logo( $h['logo'] ) ],
			'away' => [ 'id' => (int) $a['id'], 'name' => ckli_team_name( $a['name'] ), 'logo' => ckli_team_logo( $a['logo'] ) ],
			'src' => $source,
		];
	}
	return $out;
}

function ckli_all_matches() {
	static $all = null;
	if ( null !== $all ) {
		return $all;
	}
	$hot = ckli_normalize_feed( ckli_fetch( 'hot.json' ), 'hot' );
	$live = ckli_normalize_feed( ckli_fetch( 'live.json' ), 'live' );
	$all = $hot;
	foreach ( $live as $id => $m ) {
		if ( isset( $all[ $id ] ) ) {
			$m['league']['prio'] = $all[ $id ]['league']['prio'];
		} else {
			$m['league']['prio'] = 500 + $m['league']['prio'];
		}
		$all[ $id ] = $m;
	}
	return $all;
}

function ckli_match( $id ) {
	static $memo = [];
	$id = (int) $id;
	$all = ckli_all_matches();
	if ( isset( $all[ $id ] ) ) {
		return $all[ $id ];
	}
	if ( ! array_key_exists( $id, $memo ) ) {
		$memo[ $id ] = ckli_fx_find( $id );
	}
	return $memo[ $id ];
}

function ckli_is_live( $m ) {
	return in_array( $m['code'], CKLI_LIVE_CODES, true );
}

function ckli_is_done( $m ) {
	return in_array( $m['code'], CKLI_DONE_CODES, true );
}

function ckli_is_off( $m ) {
	return in_array( $m['code'], CKLI_OFF_CODES, true );
}

function ckli_live_matches() {
	$list = array_values( array_filter( ckli_all_matches(), 'ckli_is_live' ) );
	usort( $list, function ( $x, $y ) {
		return [ $x['league']['prio'], -$x['hs'], $x['ts'] ] <=> [ $y['league']['prio'], -$y['hs'], $y['ts'] ];
	} );
	return $list;
}

function ckli_hot_on( $date, $filter = null ) {
	return array_values( array_filter(
		ckli_all_matches(),
		function ( $m ) use ( $date, $filter ) { return $m['date'] === $date && ( ! $filter || $filter( $m ) ); }
	) );
}

function ckli_matches_on( $date, $filter = null ) {
	$list = array_filter( ckli_fixtures_on( $date ), function ( $m ) use ( $date, $filter ) {
		return $m['date'] === $date && ( ! $filter || $filter( $m ) );
	} );
	return array_values( $list );
}

function ckli_group_by_league( $list ) {
	$groups = [];
	foreach ( $list as $m ) {
		$lid = $m['league']['id'];
		if ( ! isset( $groups[ $lid ] ) ) {
			$groups[ $lid ] = [ 'league' => $m['league'], 'matches' => [] ];
		}
		$groups[ $lid ]['matches'][] = $m;
	}
	uasort( $groups, function ( $a, $b ) { return $a['league']['prio'] <=> $b['league']['prio']; } );
	foreach ( $groups as &$g ) {
		usort( $g['matches'], function ( $x, $y ) { return [ $x['ts'], $x['id'] ] <=> [ $y['ts'], $y['id'] ]; } );
	}
	return $groups;
}

function ckli_featured( $limit = 10, $hours = 48 ) {
	$now = time();
	$list = array_filter( ckli_all_matches(), function ( $m ) use ( $now, $hours ) {
		return ( ckli_is_live( $m ) || ( 'NS' === $m['code'] && $m['ts'] > $now - 600 ) ) && $m['ts'] < $now + $hours * 3600;
	} );
	$list = array_values( $list );
	usort( $list, function ( $x, $y ) {
		return [ $x['league']['prio'], $x['ts'] ] <=> [ $y['league']['prio'], $y['ts'] ];
	} );
	return array_slice( $list, 0, $limit );
}

function ckli_leagues() {
	static $map = null;
	if ( null !== $map ) {
		return $map;
	}
	$raw = ckli_fetch( 'leagues.json' );
	$map = [];
	$sch = $raw['_l'] ?? [];
	foreach ( (array) ( $raw['d'] ?? [] ) as $row ) {
		if ( ! is_array( $row ) ) {
			continue;
		}
		$l = ckli_zip( $sch, $row );
		$map[ (int) $l['id'] ] = [
			'id' => (int) $l['id'],
			'name' => ckli_league_name( $l ),
			'name_en' => $l['name'],
			'type' => $l['type'],
			'country' => $l['country_vi'],
			'logo' => ckli_league_logo( $l['logo'] ),
			'flag' => ckli_flag( $l['flag'] ),
			'season' => (int) $l['season'],
			'cap' => $l['cap'],
		];
	}
	return $map;
}

function ckli_league( $id ) {
	$all = ckli_leagues();
	if ( isset( $all[ $id ] ) ) {
		return $all[ $id ];
	}
	foreach ( ckli_all_matches() as $m ) {
		if ( $m['league']['id'] === (int) $id ) {
			return $m['league'] + [ 'season' => (int) $m['season'], 'cap' => '' ];
		}
	}
	return ckli_standings_map()[ (int) $id ] ?? null;
}

function ckli_top_league_ids() {
	return apply_filters( 'ckli_top_leagues', [ 39, 140, 135, 78, 61, 2, 3, 848, 340, 17, 94, 88, 253, 98 ] );
}

function ckli_has_standings( $league ) {
	if ( ! empty( $league['cap'] ) && false !== strpos( $league['cap'], 'B' ) ) {
		return true;
	}
	return ! empty( $league['id'] ) && isset( ckli_standings_map()[ (int) $league['id'] ] );
}

function ckli_season_from_letter( $c ) {
	return 2000 + (int) base_convert( strtolower( $c ), 36, 10 );
}

function ckli_standings_map() {
	static $map = null;
	if ( null !== $map ) {
		return $map;
	}
	$raw = ckli_fetch( 'standings/map.json' );
	$sch = $raw['_l'] ?? [ 'id', 'name', 'country', 'logo', 'flag', 'y', 'name_vi', 'country_vi' ];
	$map = [];
	foreach ( (array) ( $raw['d'] ?? [] ) as $row ) {
		if ( ! is_array( $row ) ) {
			continue;
		}
		$l = ckli_zip( $sch, $row );
		$years = array_map( 'ckli_season_from_letter', str_split( (string) $l['y'] ) );
		rsort( $years );
		$map[ (int) $l['id'] ] = [
			'id' => (int) $l['id'],
			'name' => ckli_league_name( $l ),
			'name_en' => $l['name'],
			'country' => $l['country_vi'] ?: $l['country'],
			'country_en' => $l['country'],
			'logo' => ckli_league_logo( $l['logo'] ),
			'flag' => ckli_flag( $l['flag'] ),
			'years' => array_values( array_filter( $years ) ),
			'season' => $years[0] ?? 0,
			'cap' => 'B',
		];
	}
	return $map;
}

function ckli_standings_raw( $league_id ) {
	static $memo = [];
	$league_id = (int) $league_id;
	if ( isset( $memo[ $league_id ] ) ) {
		return $memo[ $league_id ];
	}
	$raw = ckli_fetch( 'standings/' . $league_id . '.json' );
	if ( empty( $raw['seasons'] ) ) {
		return $memo[ $league_id ] = null;
	}
	$sch = $raw['schema']['standings'];
	$teams = [];
	foreach ( (array) $raw['teams'] as $t ) {
		$t = ckli_zip( $raw['schema']['teams'], $t );
		$teams[ (int) $t['id'] ] = [
			'id' => (int) $t['id'],
			'name' => ckli_team_name( $t['name'] ),
			'logo' => ckli_team_logo( $t['logo'] )
		];
	}
	$seasons = [];
	foreach ( $raw['seasons'] as $year => $groups ) {
		$out = [];
		foreach ( (array) $groups as $gi => $grp ) {
			$name = '';
			$rows = [];
			foreach ( (array) $grp as $row ) {
				$r = ckli_zip( $sch, $row );
				$r['tid'] = (int) $r['tid'];
				$r['team'] = $teams[ $r['tid'] ] ?? [ 'id' => $r['tid'], 'name' => '#' . $r['tid'], 'logo' => '' ];
				$name = $name ?: (string) $r['grp'];
				$rows[] = $r;
			}
			$name = ckli_group_vi( $name ?: 'Bảng ' . ( $gi + 1 ) );
			while ( isset( $out[ $name ] ) ) {
				$name .= ' ';
			}
			$out[ $name ] = $rows;
		}
		$seasons[ (int) $year ] = $out;
	}
	krsort( $seasons );
	return $memo[ $league_id ] = [ 'teams' => $teams, 'seasons' => $seasons, 'meta' => $raw['meta'] ?? [] ];
}

function ckli_group_vi( $g ) {
	$g = trim( (string) $g );
	if ( preg_match( '/regular season/i', $g ) ) {
		return 'Giai đoạn chính';
	}
	if ( preg_match( '/championship (round|group)/i', $g ) ) {
		return 'Nhóm tranh vô địch';
	}
	if ( preg_match( '/relegation (round|group)/i', $g ) ) {
		return 'Nhóm trụ hạng';
	}
	if ( preg_match( '/^(?:.*:\s*)?group\s+([a-z0-9]+)$/i', $g, $m ) ) {
		return 'Bảng ' . strtoupper( $m[1] );
	}
	if ( preg_match( '/league stage|league phase/i', $g ) ) {
		return 'Vòng phân hạng';
	}
	return $g;
}

function ckli_standings( $league_id, $season = null ) {
	$raw = ckli_standings_raw( $league_id );
	if ( ! $raw ) {
		return null;
	}
	$years = array_keys( $raw['seasons'] );
	$cur = $season && isset( $raw['seasons'][ (int) $season ] ) ? (int) $season : $years[0];
	return [
		'season' => $cur,
		'seasons' => $years,
		'groups' => $raw['seasons'][ $cur ],
		'meta' => $raw['meta'],
		'teams' => $raw['teams'],
	];
}

function ckli_team_row( $groups, $tid ) {
	$best = null;
	foreach ( ckli_team_rows( $groups, $tid ) as $r ) {
		if ( ! $best || [ (int) $r['pl'], $r['size'] ] > [ (int) $best['pl'], $best['size'] ] ) {
			$best = $r;
		}
	}
	return $best;
}

function ckli_team_rows( $groups, $tid ) {
	$out = [];
	foreach ( (array) $groups as $g => $rows ) {
		foreach ( $rows as $r ) {
			if ( $r['tid'] === (int) $tid ) {
				$out[ trim( $g ) ] = $r + [ 'group' => trim( $g ), 'size' => count( $rows ) ];
			}
		}
	}
	return $out;
}

function ckli_team_history( $league_id, $tid ) {
	$raw = ckli_standings_raw( $league_id );
	$out = [];
	if ( ! $raw ) {
		return $out;
	}
	foreach ( $raw['seasons'] as $y => $groups ) {
		$r = ckli_team_row( $groups, $tid );
		if ( $r ) {
			$out[ $y ] = $r;
		}
	}
	return $out;
}
