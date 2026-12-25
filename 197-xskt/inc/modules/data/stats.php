<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

function skt_stat_draws( string $target, int $need = 0 ): array {
	return isset( skt_regions()[ $target ] ) ? skt_region_draws( $target, $need ) : skt_province_draws( $target );
}

function skt_target_code( string $target ): string {
	return isset( skt_regions()[ $target ] ) ? skt_regions()[ $target ]['short'] : ( skt_province( $target )['code'] ?? '' );
}

function skt_target_region( string $target ): string {
	return isset( skt_regions()[ $target ] ) ? $target : ( skt_province( $target )['region'] ?? 'mb' );
}

function skt_draw_loto( array $draw, string $target ): array {
	$out = array();
	foreach ( $draw['ps'] as $slug => $prizes ) {
		if ( isset( skt_regions()[ $target ] ) || $slug === $target ) {
			$out = array_merge( $out, skt_column_loto( $prizes ) );
		}
	}
	return $out;
}

function skt_stat_complete_draws( string $target, int $need = 0 ): array {
	return array_values( array_filter( skt_stat_draws( $target, $need ), 'skt_draw_complete' ) );
}

function skt_stat_cached( string $name, string $target, int $n, callable $compute ) {
	$head = skt_stat_complete_draws( $target, SKT_HEAD );
	$key  = 'skt_st_' . md5( $name . '|' . $target . '|' . $n . '|' . ( $head[0]['d'] ?? '' ) . '|' . count( $head ) . '|' . SKT_NORM_VERSION );
	$hit  = get_transient( $key );
	if ( false !== $hit ) {
		return $hit;
	}
	$value = $compute( $n > 0 && $n <= count( $head ) ? $head : skt_stat_complete_draws( $target ) );
	set_transient( $key, $value, DAY_IN_SECONDS );
	return $value;
}

function skt_stat_gan( string $target, int $window = 0 ): array {
	return skt_stat_cached(
		'gan',
		$target,
		$window,
		static function ( array $draws ) use ( $target, $window ): array {
			if ( $window > 0 ) {
				$draws = array_slice( $draws, 0, $window );
			}
			$out = array();
			for ( $i = 0; $i < 100; $i++ ) {
				$out[ sprintf( '%02d', $i ) ] = array(
					'gap'      => -1,
					'max'      => 0,
					'last'     => '',
					'max_from' => '',
				);
			}
			$since = array_fill_keys( array_keys( $out ), 0 );
			$start = array_fill_keys( array_keys( $out ), '' );
			foreach ( array_reverse( $draws ) as $draw ) {
				$seen = array_flip( skt_draw_loto( $draw, $target ) );
				foreach ( $out as $l => &$row ) {
					if ( isset( $seen[ $l ] ) ) {
						if ( $since[ $l ] > $row['max'] ) {
							$row['max']      = $since[ $l ];
							$row['max_from'] = $start[ $l ];
						}
						$since[ $l ] = 0;
						$row['last'] = $draw['d'];
					} else {
						if ( 0 === $since[ $l ] ) {
							$start[ $l ] = $draw['d'];
						}
						++$since[ $l ];
					}
				}
				unset( $row );
			}
			foreach ( $out as $l => &$row ) {
				$row['gap'] = $since[ $l ];
				if ( $row['gap'] > $row['max'] ) {
					$row['max']      = $row['gap'];
					$row['max_from'] = $start[ $l ];
				}
			}
			unset( $row );
			uasort( $out, static fn( $a, $b ) => $b['gap'] <=> $a['gap'] );
			return $out;
		}
	);
}

function skt_stat_frequency( string $target, int $n ): array {
	return skt_stat_cached(
		'freq',
		$target,
		$n,
		static function ( array $draws ) use ( $target, $n ): array {
			$counts = array();
			for ( $i = 0; $i < 100; $i++ ) {
				$counts[ sprintf( '%02d', $i ) ] = 0;
			}
			$slice = array_slice( $draws, 0, $n );
			foreach ( $slice as $draw ) {
				foreach ( skt_draw_loto( $draw, $target ) as $l ) {
					if ( isset( $counts[ $l ] ) ) {
						++$counts[ $l ];
					}
				}
			}
			return array(
				'counts' => $counts,
				'from'   => (string) ( end( $slice )['d'] ?? '' ),
				'to'     => (string) ( $slice[0]['d'] ?? '' ),
				'draws'  => count( $slice ),
			);
		}
	);
}

function skt_stat_head_tail( string $target, int $n ): array {
	$freq = skt_stat_frequency( $target, $n );
	$head = array_fill( 0, 10, 0 );
	$tail = array_fill( 0, 10, 0 );
	foreach ( $freq['counts'] as $l => $c ) {
		$l = sprintf( '%02d', $l );
		$head[ (int) $l[0] ] += $c;
		$tail[ (int) $l[1] ] += $c;
	}
	return array(
		'head'  => $head,
		'tail'  => $tail,
		'draws' => $freq['draws'],
	);
}

function skt_stat_specials( string $target, int $need = 0 ): array {
	$out = array();
	foreach ( skt_stat_complete_draws( $target, $need ) as $draw ) {
		foreach ( $draw['ps'] as $slug => $prizes ) {
			if ( isset( skt_regions()[ $target ] ) || $slug === $target ) {
				$sp = skt_column_special( $prizes );
				if ( '' !== $sp ) {
					$out[ $draw['d'] ][ $slug ] = $sp;
				}
			}
		}
	}
	return $out;
}

function skt_stat_rows( string $target, int $n ): array {
	return skt_stat_cached(
		'rows',
		$target,
		$n,
		static function ( array $draws ) use ( $target, $n ): array {
			$out = array();
			foreach ( array_slice( $draws, 0, $n + 1 ) as $draw ) {
				$sp = array();
				foreach ( $draw['ps'] as $slug => $prizes ) {
					if ( isset( skt_regions()[ $target ] ) || $slug === $target ) {
						$x = skt_column_special( (array) $prizes );
						if ( '' !== $x ) {
							$sp[ (string) $slug ] = $x;
						}
					}
				}
				$out[] = array(
					'd'    => $draw['d'],
					'loto' => array_map( static fn( $l ) => sprintf( '%02d', $l ), skt_draw_loto( $draw, $target ) ),
					'sp'   => $sp,
				);
			}
			return $out;
		}
	);
}

function skt_tail_match( string $a, string $b ): int {
	$n = 0;
	for ( $i = 1, $m = min( strlen( $a ), strlen( $b ) ); $i <= $m && $a[ strlen( $a ) - $i ] === $b[ strlen( $b ) - $i ]; $i++ ) {
		++$n;
	}
	return $n;
}

function skt_ticket_prizes( string $region ): array {
	if ( 'mb' === $region ) {
		return array(
			'db' => array( 'label' => 'Giải đặc biệt', 'value' => 1000000000, 'digits' => 5 ),
			'g1' => array( 'label' => 'Giải nhất', 'value' => 10000000, 'digits' => 5 ),
			'g2' => array( 'label' => 'Giải nhì', 'value' => 5000000, 'digits' => 5 ),
			'g3' => array( 'label' => 'Giải ba', 'value' => 1000000, 'digits' => 5 ),
			'g4' => array( 'label' => 'Giải tư', 'value' => 400000, 'digits' => 4 ),
			'g5' => array( 'label' => 'Giải năm', 'value' => 200000, 'digits' => 4 ),
			'g6' => array( 'label' => 'Giải sáu', 'value' => 100000, 'digits' => 3 ),
			'g7' => array( 'label' => 'Giải bảy', 'value' => 40000, 'digits' => 2 ),
		);
	}
	return array(
		'db' => array( 'label' => 'Giải đặc biệt', 'value' => 2000000000, 'digits' => 6 ),
		'g1' => array( 'label' => 'Giải nhất', 'value' => 30000000, 'digits' => 5 ),
		'g2' => array( 'label' => 'Giải nhì', 'value' => 15000000, 'digits' => 5 ),
		'g3' => array( 'label' => 'Giải ba', 'value' => 10000000, 'digits' => 5 ),
		'g4' => array( 'label' => 'Giải tư', 'value' => 3000000, 'digits' => 5 ),
		'g5' => array( 'label' => 'Giải năm', 'value' => 1000000, 'digits' => 4 ),
		'g6' => array( 'label' => 'Giải sáu', 'value' => 400000, 'digits' => 4 ),
		'g7' => array( 'label' => 'Giải bảy', 'value' => 200000, 'digits' => 3 ),
		'g8' => array( 'label' => 'Giải tám', 'value' => 100000, 'digits' => 2 ),
	);
}

function skt_check_ticket( string $ticket, string $region, array $prizes ): array {
	$wins  = array();
	$table = skt_ticket_prizes( $region );
	$len   = 'mb' === $region ? 5 : 6;
	if ( strlen( $ticket ) !== $len ) {
		return $wins;
	}
	foreach ( $table as $key => $p ) {
		foreach ( (array) ( $prizes[ $key ] ?? array() ) as $n ) {
			if ( '' !== $n && substr( $ticket, -$p['digits'] ) === substr( $n, -$p['digits'] ) && strlen( $n ) >= $p['digits'] ) {
				$wins[] = array(
					'label'  => $p['label'],
					'value'  => $p['value'],
					'number' => $n,
				);
			}
		}
	}
	$db = (string) ( $prizes['db'][0] ?? '' );
	if ( '' !== $db && $ticket !== $db ) {
		if ( 'mb' === $region ) {
			if ( substr( $ticket, -2 ) === substr( $db, -2 ) && empty( $wins ) ) {
				$wins[] = array(
					'label'  => 'Giải khuyến khích (trùng 2 số cuối ĐB)',
					'value'  => 40000,
					'number' => $db,
				);
			}
		} elseif ( strlen( $db ) === 6 ) {
			if ( substr( $ticket, 1 ) === substr( $db, 1 ) ) {
				$wins[] = array(
					'label'  => 'Giải phụ đặc biệt (sai số đầu)',
					'value'  => 50000000,
					'number' => $db,
				);
			} elseif ( $ticket[0] === $db[0] ) {
				$diff = 0;
				for ( $i = 1; $i < 6; $i++ ) {
					$diff += (int) ( $ticket[ $i ] !== $db[ $i ] );
				}
				if ( 1 === $diff ) {
					$wins[] = array(
						'label'  => 'Giải khuyến khích (sai 1 số)',
						'value'  => 6000000,
						'number' => $db,
					);
				}
			}
		}
	}
	return $wins;
}

