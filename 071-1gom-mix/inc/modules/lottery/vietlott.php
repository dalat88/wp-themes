<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

function gomx_lot_vl_games(): array {
	static $games = null;
	if ( null !== $games ) {
		return $games;
	}
	$daily = array_keys( gomx_lot_weekdays() );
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
	foreach ( gomx_lot_vietlott_games() as $game => $base ) {
		$games[ $game ] += $base;
	}
	return $games;
}

function gomx_lot_vl_is( string $game, string ...$types ): bool {
	return in_array( gomx_lot_vl_games()[ $game ]['type'] ?? '', $types, true );
}

function gomx_lot_vl_from_slug( string $slug ): string {
	foreach ( gomx_lot_vl_games() as $game => $g ) {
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
	return $alias[ $short ] ?? ( isset( gomx_lot_vl_games()[ $short ] ) ? $short : '' );
}

function gomx_lot_vl_paths(): array {
	$paths = array( 'index.json' );
	foreach ( gomx_lot_vl_games() as $game => $g ) {
		if ( ! isset( gomx_lot_vietlott_games()[ $game ] ) ) {
			$paths[] = 'vietlott/' . $game . '.json';
		}
	}
	return $paths;
}
add_action( 'template_redirect', static fn() => gomx_lot_api_prefetch( gomx_lot_vl_paths() ), 0 );

function gomx_lot_vl_norm( string $game, array $raw ): ?array {
	$date = (string) ( $raw['d'] ?? '' );
	if ( ! gomx_lot_valid_date( $date ) ) {
		return null;
	}
	$groups = (array) ( $raw['prizes'] ?? array() );
	if ( $groups && ! isset( $groups[0]['tiers'] ) ) {
		$groups = array( array( 'name' => gomx_lot_vl_games()[ $game ]['name'], 'tiers' => $groups ) );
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

function gomx_lot_vl_latest(): array {
	static $memo = null;
	if ( null === $memo ) {
		$memo = array();
		foreach ( (array) ( gomx_lot_api_get( 'index.json' )['items'] ?? array() ) as $raw ) {
			$game = (string) ( $raw['r'] ?? '' );
			$v    = isset( gomx_lot_vl_games()[ $game ] ) ? gomx_lot_vl_norm( $game, (array) $raw ) : null;
			if ( $v ) {
				$memo[ $game ] = $v;
			}
		}
	}
	return $memo;
}

function gomx_lot_vl_draws( string $game, int $need = 0 ): array {
	static $memo = array();
	$all = 0 === $need || $need > GOMX_LOT_HEAD;
	$key = $game . ( $all ? ':all' : ':head' );
	if ( isset( $memo[ $key ] ) ) {
		return $memo[ $key ];
	}
	if ( isset( gomx_lot_vietlott_games()[ $game ] ) ) {
		$out = array_map( static fn( $v ) => gomx_lot_vl_norm( $game, $v ), gomx_lot_vietlott_draws( $game, $need ) );
	} else {
		$out = gomx_lot_compiled(
			'vl_' . $game,
			'vietlott/' . $game . '.json',
			static fn( array $json ): array => array_values( array_filter( array_map( static fn( $raw ) => gomx_lot_vl_norm( $game, (array) $raw ), (array) ( $json['items'] ?? array() ) ) ) ),
			$all
		);
	}
	$new = gomx_lot_vl_latest()[ $game ] ?? null;
	if ( $new ) {
		if ( $out && $new['d'] === $out[0]['d'] && in_array( $out[0]['ky'], array( '', $new['ky'] ), true ) ) {
			$out[0] = $new;
		} elseif ( ! $out || (int) $new['ky'] > (int) $out[0]['ky'] ) {
			array_unshift( $out, $new );
		}
	}
	return $memo[ $key ] = $out;
}

function gomx_lot_vl_full( array $v ): array {
	if ( $v['groups'] || '' === $v['ky'] ) {
		return $v;
	}
	$raw  = (array) ( gomx_lot_api_get( 'vietlott/' . $v['game'] . '/' . $v['ky'] . '.json' )['items'][0] ?? array() );
	$full = $raw ? gomx_lot_vl_norm( $v['game'], $raw ) : null;
	return $full && $full['ky'] === $v['ky'] ? $full : $v;
}

function gomx_lot_vl_draw( string $game, string $ky ): array {
	$draws = gomx_lot_vl_draws( $game );
	foreach ( $draws as $i => $v ) {
		if ( $v['ky'] === $ky ) {
			return array( gomx_lot_vl_full( $v ), $draws[ $i + 1 ] ?? null, $draws[ $i - 1 ] ?? null );
		}
	}
	$top = $draws[0]['ky'] ?? '';
	if ( '' === $top || strlen( $ky ) !== strlen( $top ) || $ky > $top ) {
		return array( null, null, null );
	}
	$v = gomx_lot_vl_full( gomx_lot_vl_norm( $game, array( 'd' => $draws[0]['d'], 'ky' => $ky ) ) );
	return array( $v['groups'] ? $v : null, null, null );
}

