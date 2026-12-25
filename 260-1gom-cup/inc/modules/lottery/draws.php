<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

const GOCU_LOT_HEAD = 120;

const GOCU_LOT_NORM_VERSION = '1';

function gocu_lot_compiled( string $key, string $path, callable $normalize, bool $all ): array {
	static $memo = array();
	$src = gocu_lot_api_file( $path );
	clearstatcache( true, $src );
	$stamp = '' !== $src ? filemtime( $src ) . ':' . filesize( $src ) . ':' . GOCU_LOT_NORM_VERSION : 'none';
	if ( ( $memo[ $key ][0] ?? '' ) !== $stamp ) {
		$file = gocu_lot_api_cache_dir( 'compiled' ) . '/' . $key;
		$got  = is_file( $file ) ? json_decode( (string) file_get_contents( $file ), true ) : null;
		if ( ! is_array( $got ) || ( $got[0] ?? '' ) !== $stamp || ! is_array( $got[1] ?? null ) ) {
			$json = '' !== $src ? json_decode( (string) file_get_contents( $src ), true ) : null;
			$got  = array( $stamp, is_array( $json ) ? $normalize( $json ) : array() );
			$tmp  = $file . '.' . wp_generate_password( 6, false ) . '.tmp';
			file_put_contents( $tmp, (string) wp_json_encode( $got, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) );
			rename( $tmp, $file );
		}
		$memo[ $key ] = $got;
	}
	return $all ? $memo[ $key ][1] : array_slice( $memo[ $key ][1], 0, GOCU_LOT_HEAD );
}

function gocu_lot_history_behind( string $path, string $channel, string $newest, string $only_weekday_of = '' ): bool {
	$live = gocu_lot_live()[ $channel ] ?? array();
	$done = (string) ( $live['d'] ?? '' );
	if ( 'complete' !== ( $live['state'] ?? '' ) || $done <= $newest ) {
		return false;
	}
	if ( '' !== $only_weekday_of && ! in_array( gocu_lot_date_weekday( $done ), (array) ( gocu_lot_province( $only_weekday_of )['days'] ?? array() ), true ) ) {
		return false;
	}
	$guard = 'gocu_lot_refetch_' . md5( $path );
	if ( get_transient( $guard ) ) {
		return false;
	}
	set_transient( $guard, 1, 90 );
	gocu_lot_api_file( $path, true );
	return true;
}

function gocu_lot_live(): array {
	return gocu_lot_api_get( 'live.json' ) ?? array();
}

function gocu_lot_norm_draw( string $region, array $raw ): ?array {
	$date = (string) ( $raw['d'] ?? '' );
	if ( ! gocu_lot_valid_date( $date ) ) {
		return null;
	}
	$ps = array();
	if ( 'mb' === $region ) {
		$station        = (string) ( $raw['draw_i'] ?? '' );
		$ps[ $station ] = gocu_lot_norm_prizes( (array) ( $raw['pr'] ?? $raw['g'] ?? array() ) );
	} else {
		foreach ( (array) ( $raw['ps'] ?? array() ) as $p ) {
			if ( ! empty( $p['i'] ) ) {
				$ps[ (string) $p['i'] ] = gocu_lot_norm_prizes( (array) ( $p['g'] ?? array() ) );
			}
		}
		$order = gocu_lot_schedule( $region, gocu_lot_date_weekday( $date ) );
		uksort(
			$ps,
			static function ( $a, $b ) use ( $order ) {
				$ia = array_search( $a, $order, true );
				$ib = array_search( $b, $order, true );
				return ( false === $ia ? 99 : $ia ) <=> ( false === $ib ? 99 : $ib );
			}
		);
	}
	return array(
		'd'      => $date,
		'w'      => (string) ( $raw['w'] ?? gocu_lot_date_weekday( $date ) ),
		'region' => $region,
		'state'  => (string) ( $raw['state'] ?? 'complete' ),
		'ps'     => $ps,
	);
}

function gocu_lot_norm_prizes( array $prizes ): array {
	$out = array();
	foreach ( $prizes as $k => $nums ) {
		$out[ (string) $k ] = array_map(
			static fn( $n ) => preg_match( '/^\d+$/', (string) $n ) ? (string) $n : '',
			(array) $nums
		);
	}
	return $out;
}

function gocu_lot_draw_complete( array $draw ): bool {
	if ( empty( $draw['ps'] ) ) {
		return false;
	}
	foreach ( $draw['ps'] as $prizes ) {
		foreach ( gocu_lot_prize_layout( $draw['region'] ) as $k => $count ) {
			$nums = array_filter( (array) ( $prizes[ $k ] ?? array() ), 'strlen' );
			if ( count( $nums ) < $count ) {
				return false;
			}
		}
	}
	return true;
}

function gocu_lot_live_draw( string $region ): ?array {
	$live = gocu_lot_live();
	if ( empty( $live[ $region ] ) || ( $live[ $region ]['d'] ?? '' ) !== gocu_lot_today() ) {
		return null;
	}
	return gocu_lot_norm_draw( $region, (array) $live[ $region ] );
}

function gocu_lot_region_draws( string $region, int $need = 0 ): array {
	static $memo = array();
	$all = 0 === $need || $need > GOCU_LOT_HEAD;
	$key = $region . ( $all ? ':all' : ':head' );
	if ( isset( $memo[ $key ] ) ) {
		return $memo[ $key ];
	}
	$path  = 'region/' . $region . '.json';
	$build = static function ( array $json ) use ( $region ): array {
		$out = array();
		foreach ( (array) ( $json['items'] ?? array() ) as $raw ) {
			$d = gocu_lot_norm_draw( $region, (array) $raw );
			if ( $d ) {
				$out[] = $d;
			}
		}
		return $out;
	};
	$draws = gocu_lot_compiled( 'region_' . $region, $path, $build, $all );
	if ( gocu_lot_history_behind( $path, $region, (string) ( $draws[0]['d'] ?? '' ) ) ) {
		$draws = gocu_lot_compiled( 'region_' . $region, $path, $build, $all );
	}
	$live = gocu_lot_live_draw( $region );
	if ( $live ) {
		if ( ! empty( $draws ) && $draws[0]['d'] === $live['d'] ) {
			$draws[0] = $live;
		} elseif ( empty( $draws ) || $live['d'] > $draws[0]['d'] ) {
			array_unshift( $draws, $live );
		}
	}
	return $memo[ $key ] = $draws;
}

function gocu_lot_region_draw_on( string $region, string $date ): ?array {
	if ( gocu_lot_today() === $date ) {
		$live = gocu_lot_live_draw( $region );
		if ( $live ) {
			return $live;
		}
	}
	foreach ( gocu_lot_region_draws( $region ) as $d ) {
		if ( $d['d'] === $date ) {
			return $d;
		}
		if ( $d['d'] < $date ) {
			break;
		}
	}
	return null;
}

function gocu_lot_province_draws( string $slug ): array {
	static $memo = array();
	if ( isset( $memo[ $slug ] ) ) {
		return $memo[ $slug ];
	}
	$p = gocu_lot_province( $slug );
	if ( ! $p ) {
		return array();
	}
	$out = array();
	foreach ( gocu_lot_region_draws( $p['region'] ) as $d ) {
		if ( isset( $d['ps'][ $slug ] ) ) {
			$d['ps'] = array( $slug => $d['ps'][ $slug ] );
			$out[]   = $d;
		}
	}
	return $memo[ $slug ] = $out;
}

function gocu_lot_norm_vietlott( string $game, array $raw ): ?array {
	$date = (string) ( $raw['d'] ?? '' );
	if ( ! gocu_lot_valid_date( $date ) ) {
		return null;
	}
	return array(
		'd'        => $date,
		'game'     => $game,
		'state'    => (string) ( $raw['state'] ?? 'complete' ),
		'ky'       => (string) ( $raw['ky'] ?? '' ),
		'numbers'  => array_values( array_map( 'strval', (array) ( $raw['numbers'] ?? array() ) ) ),
		'special'  => (string) ( $raw['special'] ?? '' ),
		'jackpot'  => (string) ( $raw['jackpot'] ?? $raw['jackpot_1'] ?? '' ),
		'jackpot2' => (string) ( $raw['jackpot_2'] ?? '' ),
		'prizes'   => array_values( (array) ( $raw['prizes'] ?? array() ) ),
	);
}

function gocu_lot_vietlott_draws( string $game, int $need = 0 ): array {
	static $memo = array();
	$all = 0 === $need || $need > GOCU_LOT_HEAD;
	$key = $game . ( $all ? ':all' : ':head' );
	if ( isset( $memo[ $key ] ) ) {
		return $memo[ $key ];
	}
	$path  = 'region/vietlott.json';
	$build = static function ( array $json ) use ( $game ): array {
		$list = array();
		foreach ( (array) ( $json['items'] ?? array() ) as $item ) {
			if ( ! empty( $item[ $game ] ) ) {
				$v = gocu_lot_norm_vietlott( $game, (array) $item[ $game ] + array( 'd' => $item['d'] ?? '' ) );
				if ( $v ) {
					$list[] = $v;
				}
			}
		}
		return $list;
	};
	$out = gocu_lot_compiled( 'vietlott_' . $game, $path, $build, $all );
	if ( gocu_lot_history_behind( $path, $game, (string) ( $out[0]['d'] ?? '' ) ) ) {
		$out = gocu_lot_compiled( 'vietlott_' . $game, $path, $build, $all );
	}
	$live = gocu_lot_live()[ $game ] ?? null;
	if ( is_array( $live ) ) {
		$v = gocu_lot_norm_vietlott( $game, $live );
		if ( $v && ( empty( $out ) || $v['d'] > $out[0]['d'] ) ) {
			array_unshift( $out, $v );
		} elseif ( $v && $out[0]['d'] === $v['d'] ) {
			$out[0] = $v;
		}
	}
	return $memo[ $key ] = $out;
}

function gocu_lot_column_numbers( array $prizes ): array {
	$out = array();
	foreach ( $prizes as $nums ) {
		foreach ( (array) $nums as $n ) {
			if ( '' !== $n ) {
				$out[] = $n;
			}
		}
	}
	return $out;
}

function gocu_lot_column_loto( array $prizes ): array {
	return array_map( static fn( $n ) => substr( $n, -2 ), gocu_lot_column_numbers( $prizes ) );
}

function gocu_lot_column_special( array $prizes ): string {
	return (string) ( $prizes['db'][0] ?? '' );
}

