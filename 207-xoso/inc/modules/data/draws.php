<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

const XS_HEAD = 120;

const XS_NORM_VERSION = '1';

function xs_compiled( string $key, string $path, callable $normalize, bool $all ): array {
	static $memo = array();
	$src = xs_api_file( $path );
	clearstatcache( true, $src );
	$stamp = '' !== $src ? filemtime( $src ) . ':' . filesize( $src ) . ':' . XS_NORM_VERSION : 'none';
	if ( ( $memo[ $key ][0] ?? '' ) !== $stamp ) {
		$file = xs_api_cache_dir( 'compiled' ) . '/' . $key;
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
	return $all ? $memo[ $key ][1] : array_slice( $memo[ $key ][1], 0, XS_HEAD );
}

function xs_history_behind( string $path, string $channel, string $newest, string $only_weekday_of = '' ): bool {
	$live = xs_live()[ $channel ] ?? array();
	$done = (string) ( $live['d'] ?? '' );
	if ( 'complete' !== ( $live['state'] ?? '' ) || $done <= $newest ) {
		return false;
	}
	if ( '' !== $only_weekday_of && ! in_array( xs_date_weekday( $done ), (array) ( xs_province( $only_weekday_of )['days'] ?? array() ), true ) ) {
		return false;
	}
	$guard = 'xs_refetch_' . md5( $path );
	if ( get_transient( $guard ) ) {
		return false;
	}
	set_transient( $guard, 1, 90 );
	xs_api_file( $path, true );
	return true;
}

function xs_live(): array {
	return xs_api_get( 'live.json' ) ?? array();
}

function xs_norm_draw( string $region, array $raw ): ?array {
	$date = (string) ( $raw['d'] ?? '' );
	if ( ! xs_valid_date( $date ) ) {
		return null;
	}
	$ps = array();
	if ( 'mb' === $region ) {
		$station        = (string) ( $raw['draw_i'] ?? '' );
		$ps[ $station ] = xs_norm_prizes( (array) ( $raw['pr'] ?? $raw['g'] ?? array() ) );
	} else {
		foreach ( (array) ( $raw['ps'] ?? array() ) as $p ) {
			if ( ! empty( $p['i'] ) ) {
				$ps[ (string) $p['i'] ] = xs_norm_prizes( (array) ( $p['g'] ?? array() ) );
			}
		}
		$order = xs_schedule( $region, xs_date_weekday( $date ) );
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
		'w'      => (string) ( $raw['w'] ?? xs_date_weekday( $date ) ),
		'region' => $region,
		'state'  => (string) ( $raw['state'] ?? 'complete' ),
		'ps'     => $ps,
	);
}

function xs_norm_prizes( array $prizes ): array {
	$out = array();
	foreach ( $prizes as $k => $nums ) {
		$out[ (string) $k ] = array_map(
			static fn( $n ) => preg_match( '/^\d+$/', (string) $n ) ? (string) $n : '',
			(array) $nums
		);
	}
	return $out;
}

function xs_draw_complete( array $draw ): bool {
	if ( empty( $draw['ps'] ) ) {
		return false;
	}
	foreach ( $draw['ps'] as $prizes ) {
		foreach ( xs_prize_layout( $draw['region'] ) as $k => $count ) {
			$nums = array_filter( (array) ( $prizes[ $k ] ?? array() ), 'strlen' );
			if ( count( $nums ) < $count ) {
				return false;
			}
		}
	}
	return true;
}

function xs_live_draw( string $region ): ?array {
	$live = xs_live();
	if ( empty( $live[ $region ] ) || ( $live[ $region ]['d'] ?? '' ) !== xs_today() ) {
		return null;
	}
	return xs_norm_draw( $region, (array) $live[ $region ] );
}

function xs_region_draws( string $region, int $need = 0 ): array {
	static $memo = array();
	$all = 0 === $need || $need > XS_HEAD;
	$key = $region . ( $all ? ':all' : ':head' );
	if ( isset( $memo[ $key ] ) ) {
		return $memo[ $key ];
	}
	$path  = 'region/' . $region . '.json';
	$build = static function ( array $json ) use ( $region ): array {
		$out = array();
		foreach ( (array) ( $json['items'] ?? array() ) as $raw ) {
			$d = xs_norm_draw( $region, (array) $raw );
			if ( $d ) {
				$out[] = $d;
			}
		}
		return $out;
	};
	$draws = xs_compiled( 'region_' . $region, $path, $build, $all );
	if ( xs_history_behind( $path, $region, (string) ( $draws[0]['d'] ?? '' ) ) ) {
		$draws = xs_compiled( 'region_' . $region, $path, $build, $all );
	}
	$live = xs_live_draw( $region );
	if ( $live ) {
		if ( ! empty( $draws ) && $draws[0]['d'] === $live['d'] ) {
			$draws[0] = $live;
		} elseif ( empty( $draws ) || $live['d'] > $draws[0]['d'] ) {
			array_unshift( $draws, $live );
		}
	}
	return $memo[ $key ] = $draws;
}

function xs_region_draw_on( string $region, string $date ): ?array {
	if ( xs_today() === $date ) {
		$live = xs_live_draw( $region );
		if ( $live ) {
			return $live;
		}
	}
	foreach ( xs_region_draws( $region ) as $d ) {
		if ( $d['d'] === $date ) {
			return $d;
		}
		if ( $d['d'] < $date ) {
			break;
		}
	}
	return null;
}

function xs_province_draws( string $slug ): array {
	static $memo = array();
	if ( isset( $memo[ $slug ] ) ) {
		return $memo[ $slug ];
	}
	$p = xs_province( $slug );
	if ( ! $p ) {
		return array();
	}
	$out = array();
	foreach ( xs_region_draws( $p['region'] ) as $d ) {
		if ( isset( $d['ps'][ $slug ] ) ) {
			$d['ps'] = array( $slug => $d['ps'][ $slug ] );
			$out[]   = $d;
		}
	}
	return $memo[ $slug ] = $out;
}

function xs_weekday_draws( string $region, string $weekday ): array {
	return array_values( array_filter( xs_region_draws( $region ), static fn( $d ) => xs_date_weekday( $d['d'] ) === $weekday ) );
}

function xs_norm_vietlott( string $game, array $raw ): ?array {
	$date = (string) ( $raw['d'] ?? '' );
	if ( ! xs_valid_date( $date ) ) {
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

function xs_vietlott_draws( string $game, int $need = 0 ): array {
	static $memo = array();
	$all = 0 === $need || $need > XS_HEAD;
	$key = $game . ( $all ? ':all' : ':head' );
	if ( isset( $memo[ $key ] ) ) {
		return $memo[ $key ];
	}
	$path  = 'region/vietlott.json';
	$build = static function ( array $json ) use ( $game ): array {
		$list = array();
		foreach ( (array) ( $json['items'] ?? array() ) as $item ) {
			if ( ! empty( $item[ $game ] ) ) {
				$v = xs_norm_vietlott( $game, (array) $item[ $game ] + array( 'd' => $item['d'] ?? '' ) );
				if ( $v ) {
					$list[] = $v;
				}
			}
		}
		return $list;
	};
	$out = xs_compiled( 'vietlott_' . $game, $path, $build, $all );
	if ( xs_history_behind( $path, $game, (string) ( $out[0]['d'] ?? '' ) ) ) {
		$out = xs_compiled( 'vietlott_' . $game, $path, $build, $all );
	}
	$live = xs_live()[ $game ] ?? null;
	if ( is_array( $live ) ) {
		$v = xs_norm_vietlott( $game, $live );
		if ( $v && ( empty( $out ) || $v['d'] > $out[0]['d'] ) ) {
			array_unshift( $out, $v );
		} elseif ( $v && $out[0]['d'] === $v['d'] ) {
			$out[0] = $v;
		}
	}
	return $memo[ $key ] = $out;
}

function xs_column_numbers( array $prizes ): array {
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

function xs_column_loto( array $prizes ): array {
	return array_map( static fn( $n ) => substr( $n, -2 ), xs_column_numbers( $prizes ) );
}

function xs_column_special( array $prizes ): string {
	return (string) ( $prizes['db'][0] ?? '' );
}

function xs_region_last_complete( string $region ): ?array {
	foreach ( xs_region_draws( $region, 10 ) as $d ) {
		if ( xs_draw_complete( $d ) ) {
			return $d;
		}
	}
	return null;
}

function xs_region_latest_date( string $region ): string {
	return (string) ( xs_region_draws( $region, 1 )[0]['d'] ?? '' );
}
