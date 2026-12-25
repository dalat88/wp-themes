<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

function dvs_vl_games(): array {
	static $games = null;
	if ( null !== $games ) {
		return $games;
	}
	$daily = array_keys( dvs_weekdays() );
	$games = array(
		'mega645'  => array(
			'type'  => 'jackpot',
			'extra' => 0,
			'times' => array( '18:00' ),
			'note'  => 'Chọn 6 số từ 01 đến 45',
			'wins'  => array( array( 6, 0, 'Jackpot' ), array( 5, 0, 'Giải nhất' ), array( 4, 0, 'Giải nhì' ), array( 3, 0, 'Giải ba' ) ),
		),
		'power655' => array(
			'type'  => 'jackpot',
			'extra' => 55,
			'times' => array( '18:00' ),
			'note'  => 'Chọn 6 số từ 01 đến 55',
			'wins'  => array( array( 6, 0, 'Jackpot 1' ), array( 5, 1, 'Jackpot 2' ), array( 5, 0, 'Giải nhất' ), array( 4, 0, 'Giải nhì' ), array( 3, 0, 'Giải ba' ) ),
		),
		'lotto535' => array(
			'type'  => 'jackpot',
			'name'  => 'Lotto 5/35',
			'slug'  => 'lotto-5-35',
			'max'   => 35,
			'balls' => 5,
			'extra' => 12,
			'days'  => $daily,
			'times' => array( '13:00', '21:00' ),
			'note'  => 'Chọn 5 số từ 01 đến 35 và 1 số đặc biệt từ 01 đến 12',
			'wins'  => array( array( 5, 1, 'Giải độc đắc' ), array( 5, 0, 'Giải nhất' ), array( 4, 1, 'Giải nhì' ), array( 4, 0, 'Giải ba' ), array( 3, 1, 'Giải tư' ), array( 3, 0, 'Giải năm' ), array( 0, 1, 'Giải khuyến khích' ) ),
		),
		'max3d'    => array(
			'type'  => 'digits',
			'name'  => 'Max 3D',
			'slug'  => 'max-3d',
			'days'  => array( 'mon', 'wed', 'fri' ),
			'times' => array( '18:00' ),
			'note'  => 'Chọn bộ ba số từ 000 đến 999, tính cả Max 3D+',
		),
		'max3dpro' => array(
			'type'  => 'digits',
			'name'  => 'Max 3D Pro',
			'slug'  => 'max-3d-pro',
			'days'  => array( 'tue', 'thu', 'sat' ),
			'times' => array( '18:00' ),
			'note'  => 'Chọn hai bộ ba số từ 000 đến 999',
		),
		'keno'     => array(
			'type'  => 'keno',
			'name'  => 'Keno',
			'slug'  => 'keno',
			'max'   => 80,
			'days'  => $daily,
			'every' => array( '06:08', '21:52', 8 ),
			'note'  => 'Quay 20 số từ 01 đến 80',
		),
		'bingo18'  => array(
			'type'  => 'bingo',
			'name'  => 'Bingo18',
			'slug'  => 'bingo18',
			'max'   => 6,
			'days'  => $daily,
			'every' => array( '06:06', '21:54', 6 ),
			'note'  => 'Quay 3 số từ 1 đến 6',
		),
	);
	foreach ( dvs_vietlott_games() as $game => $base ) {
		$games[ $game ] += $base;
	}
	return $games;
}

function dvs_vl_is( string $game, string ...$types ): bool {
	return in_array( dvs_vl_games()[ $game ]['type'] ?? '', $types, true );
}

function dvs_vl_from_slug( string $slug ): string {
	foreach ( dvs_vl_games() as $game => $g ) {
		if ( $slug === $g['slug'] ) {
			return $game;
		}
	}
	$short = str_replace( '-', '', $slug );
	$alias = array(
		'mega'     => 'mega645',
		'power'    => 'power655',
		'lotto'    => 'lotto535',
		'max3dplus' => 'max3d',
		'bingo'    => 'bingo18',
	);
	return $alias[ $short ] ?? ( isset( dvs_vl_games()[ $short ] ) ? $short : '' );
}

function dvs_vl_when( string $game ): string {
	$g = dvs_vl_games()[ $game ];
	if ( isset( $g['every'] ) ) {
		return 'Hằng ngày ' . $g['every'][0] . ' – ' . $g['every'][1] . ', ' . $g['every'][2] . ' phút một kỳ';
	}
	return ( 7 === count( $g['days'] ) ? 'Hằng ngày' : dvs_t_weekdays( $g['days'] ) ) . ' lúc ' . implode( ' và ', $g['times'] );
}

function dvs_vl_next( string $game ): int {
	$g   = dvs_vl_games()[ $game ];
	$now = dvs_now()->getTimestamp();
	$day = $g['times'] ?? array();
	if ( isset( $g['every'] ) ) {
		[ $first, $last, $step ] = $g['every'];
		for ( $m = dvs_hm( $first ); $m <= dvs_hm( $last ); $m += $step ) {
			$day[] = sprintf( '%02d:%02d', intdiv( $m, 60 ), $m % 60 );
		}
	}
	for ( $i = 0; $i < 8; $i++ ) {
		$date = dvs_date_shift( dvs_today(), $i );
		if ( ! in_array( dvs_date_weekday( $date ), $g['days'], true ) ) {
			continue;
		}
		foreach ( $day as $time ) {
			$at = dvs_date_obj( $date )->setTime( ...array_map( 'intval', explode( ':', $time ) ) )->getTimestamp();
			if ( $at > $now ) {
				return $at;
			}
		}
	}
	return 0;
}

function dvs_vl_paths(): array {
	$paths = array( 'index.json' );
	foreach ( dvs_vl_games() as $game => $g ) {
		if ( ! isset( dvs_vietlott_games()[ $game ] ) ) {
			$paths[] = 'vietlott/' . $game . '.json';
		}
	}
	return $paths;
}
add_action( 'template_redirect', static fn() => dvs_api_prefetch( dvs_vl_paths() ), 0 );

function dvs_vl_norm( string $game, array $raw ): ?array {
	$date = (string) ( $raw['d'] ?? '' );
	if ( ! dvs_valid_date( $date ) ) {
		return null;
	}
	$groups = (array) ( $raw['prizes'] ?? array() );
	if ( $groups && ! isset( $groups[0]['tiers'] ) ) {
		$groups = array( array( 'name' => dvs_vl_games()[ $game ]['name'], 'tiers' => $groups ) );
	}
	return array(
		'd'        => $date,
		'game'     => $game,
		'ky'       => (string) ( $raw['ky'] ?? '' ),
		'numbers'  => array_map( 'strval', (array) ( $raw['numbers'] ?? array() ) ),
		'special'  => (string) ( $raw['special'] ?? '' ),
		'jackpot'  => (string) ( $raw['jackpot'] ?? $raw['jackpot_1'] ?? '' ),
		'jackpot2' => (string) ( $raw['jackpot2'] ?? $raw['jackpot_2'] ?? '' ),
		'pr'       => array_map( static fn( $nums ) => array_map( 'strval', (array) $nums ), (array) ( $raw['pr'] ?? array() ) ),
		'stats'    => array_map( 'intval', (array) ( $raw['stats'] ?? array() ) ),
		'total'    => (int) ( $raw['total'] ?? 0 ),
		'size'     => (string) ( $raw['size'] ?? '' ),
		'groups'   => $groups,
	);
}

function dvs_vl_latest(): array {
	static $memo = null;
	if ( null === $memo ) {
		$memo = array();
		foreach ( (array) ( dvs_api_get( 'index.json' )['items'] ?? array() ) as $raw ) {
			$game = (string) ( $raw['r'] ?? '' );
			$v    = isset( dvs_vl_games()[ $game ] ) ? dvs_vl_norm( $game, (array) $raw ) : null;
			if ( $v ) {
				$memo[ $game ] = $v;
			}
		}
	}
	return $memo;
}

function dvs_vl_draws( string $game, int $need = 0 ): array {
	static $memo = array();
	$all = 0 === $need || $need > DVS_HEAD;
	$key = $game . ( $all ? ':all' : ':head' );
	if ( isset( $memo[ $key ] ) ) {
		return $memo[ $key ];
	}
	if ( isset( dvs_vietlott_games()[ $game ] ) ) {
		$out = array_map( static fn( $v ) => dvs_vl_norm( $game, $v ), dvs_vietlott_draws( $game, $need ) );
	} else {
		$out = dvs_compiled(
			'vl_' . $game,
			'vietlott/' . $game . '.json',
			static fn( array $json ): array => array_values( array_filter( array_map( static fn( $raw ) => dvs_vl_norm( $game, (array) $raw ), (array) ( $json['items'] ?? array() ) ) ) ),
			$all
		);
	}
	$new = dvs_vl_latest()[ $game ] ?? null;
	if ( $new ) {
		if ( $out && $new['d'] === $out[0]['d'] && in_array( $out[0]['ky'], array( '', $new['ky'] ), true ) ) {
			$out[0] = $new;
		} elseif ( ! $out || (int) $new['ky'] > (int) $out[0]['ky'] ) {
			array_unshift( $out, $new );
		}
	}
	return $memo[ $key ] = $out;
}

function dvs_vl_day( string $game, string $date ): array {
	return array_values( array_filter( dvs_vl_draws( $game ), static fn( $v ) => $v['d'] === $date ) );
}

function dvs_vl_full( array $v ): array {
	if ( $v['groups'] || '' === $v['ky'] ) {
		return $v;
	}
	$raw  = (array) ( dvs_api_get( 'vietlott/' . $v['game'] . '/' . $v['ky'] . '.json' )['items'][0] ?? array() );
	$full = $raw ? dvs_vl_norm( $v['game'], $raw ) : null;
	return $full && $full['ky'] === $v['ky'] ? $full : $v;
}

function dvs_vl_draw( string $game, string $ky ): array {
	$draws = dvs_vl_draws( $game );
	foreach ( $draws as $i => $v ) {
		if ( $v['ky'] === $ky ) {
			return array( dvs_vl_full( $v ), $draws[ $i + 1 ] ?? null, $draws[ $i - 1 ] ?? null );
		}
	}
	$top = $draws[0]['ky'] ?? '';
	if ( '' === $top || strlen( $ky ) !== strlen( $top ) || $ky > $top ) {
		return array( null, null, null );
	}
	$v = dvs_vl_full( dvs_vl_norm( $game, array( 'd' => $draws[0]['d'], 'ky' => $ky ) ) );
	return array( $v['groups'] ? $v : null, null, null );
}

function dvs_vl_numbers( array $v ): array {
	if ( dvs_vl_is( $v['game'], 'digits' ) ) {
		return array_map( 'strval', str_split( implode( '', array_merge( ...array_values( $v['pr'] ?: array( array() ) ) ) ) ) );
	}
	return dvs_vl_is( $v['game'], 'bingo' ) ? array( (string) $v['total'] ) : $v['numbers'];
}

function dvs_vl_tally( string $game, int $n ): array {
	$draws = array_slice( dvs_vl_draws( $game, $n ), 0, $n );
	$head  = $draws[0]['ky'] ?? '';
	$key   = 'dvs_vl_' . md5( $game . '|' . $n . '|' . $head );
	$hit   = get_transient( $key );
	if ( is_array( $hit ) ) {
		return $hit;
	}
	$range = match ( dvs_vl_games()[ $game ]['type'] ) {
		'digits' => range( 0, 9 ),
		'bingo'  => range( 3, 18 ),
		default  => array_map( static fn( $i ) => sprintf( '%02d', $i ), range( 1, dvs_vl_games()[ $game ]['max'] ) ),
	};
	$count = array();
	foreach ( $range as $i ) {
		$count[ 'n' . $i ] = array( 'n' => (string) $i, 'hits' => 0, 'gap' => count( $draws ) );
	}
	foreach ( $draws as $i => $v ) {
		foreach ( dvs_vl_numbers( $v ) as $num ) {
			if ( isset( $count[ 'n' . $num ] ) ) {
				++$count[ 'n' . $num ]['hits'];
				$count[ 'n' . $num ]['gap'] = min( $count[ 'n' . $num ]['gap'], $i );
			}
		}
	}
	$out = array( 'draws' => count( $draws ), 'rows' => array_values( $count ) );
	set_transient( $key, $out, HOUR_IN_SECONDS );
	return $out;
}

function dvs_vl_ticket( string $game, string $input ): array {
	$g = dvs_vl_games()[ $game ];
	if ( 'digits' === $g['type'] ) {
		preg_match_all( '/(?<!\d)\d{3}(?!\d)/', $input, $m );
		return array( array_slice( array_unique( $m[0] ), 0, 2 ), '' );
	}
	preg_match_all( '/\d{1,2}/', $input, $m );
	$nums  = array_map( static fn( $n ) => sprintf( '%02d', $n ), $m[0] );
	$extra = $g['extra'] && 'power655' !== $game ? (string) ( $nums[ $g['balls'] ] ?? '' ) : '';
	$nums  = array_values( array_unique( array_slice( $nums, 0, $g['balls'] ) ) );
	$ok    = count( $nums ) === $g['balls'] && ! array_filter( $nums, static fn( $n ) => (int) $n < 1 || (int) $n > $g['max'] );
	sort( $nums );
	return array( $ok ? $nums : array(), $extra );
}

function dvs_vl_match( array $v, array $nums, string $extra ): array {
	if ( dvs_vl_is( $v['game'], 'digits' ) ) {
		$hits = array();
		foreach ( $v['pr'] as $prize => $list ) {
			foreach ( array_intersect( $nums, $list ) as $n ) {
				$hits[] = $n . ' – ' . dvs_prize_label( (string) $prize, false );
			}
		}
		return array( count( $hits ), implode( ', ', $hits ) );
	}
	$same = count( array_intersect( $nums, $v['numbers'] ) );
	$plus = '' !== $v['special'] && ( 'power655' === $v['game'] ? in_array( $v['special'], $nums, true ) : $extra === $v['special'] );
	foreach ( dvs_vl_games()[ $v['game'] ]['wins'] as [ $need, $special, $name ] ) {
		if ( ( $same === $need || ( 0 === $need && $same < 3 ) ) && ( ! $special || $plus ) ) {
			return array( $same, $name );
		}
	}
	return array( $same, '' );
}
