<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Xoso_Statistics_Engine {
	const VERSION = '40.3';

	public static function normalize( $items, $product = false, $north = false, $until = null ) {
		$out = [];
		$excluded = 0;
		$conflicts = [];
		$counts = $north
			? [ 'db' => 1, 'g1' => 1, 'g2' => 2, 'g3' => 6, 'g4' => 4, 'g5' => 6, 'g6' => 3, 'g7' => 4 ]
			: [ 'db' => 1, 'g1' => 1, 'g2' => 1, 'g3' => 2, 'g4' => 7, 'g5' => 1, 'g6' => 3, 'g7' => 1, 'g8' => 1 ];
		foreach ( $items as $item ) {
			$date = $item['d'] ?? '';
			$complete = ! ! Xoso_URLs::valid_date( $date ) && ( ! $until || $date <= $until );
			if (
				( $item['complete'] ?? true ) === false
					|| ( $item['is_complete'] ?? true ) === false
					|| ! empty( $item['is_live'] )
					|| in_array( $item['status'] ?? '', [ 'live', 'pending', 'drawing' ], true )
			) {
				$complete = false;
			}
			if ( $product ) {
				$numbers = array_map( 'strval', $item['numbers'] ?? [] );
				$max = $product === 'power-655' ? 55 : 45;
				$ints = array_map( 'intval', $numbers );
				$complete = $complete && count( $numbers ) === 6 && count( array_unique( $ints ) ) === 6;
				foreach ( $ints as $n ) {
					if ( $n < 1 || $n > $max ) {
						$complete = false;
					}
				}
				if (
					$product === 'power-655'
						&& (
							! isset( $item['special'] )
								|| ! preg_match( '/^\d{1,2}$/D', (string) $item['special'] )
								|| (int) $item['special'] < 1
								|| (int) $item['special'] > 55
								|| in_array( (int) $item['special'], $ints, true )
						)
				) {
					$complete = false;
				}
				$item['numbers'] = array_map(
					static function ( $n ) { return str_pad( (string) (int) $n, 2, '0', STR_PAD_LEFT ); },
					$numbers
				);
			} else {
				$g = ! empty( $item['g'] ) ? $item['g'] : ( $item['pr'] ?? [] );
				$clean = [];
				foreach ( $counts as $prize => $count ) {
					$values = array_values( (array) ( $g[ $prize ] ?? [] ) );
					if ( count( $values ) !== $count ) {
						$complete = false;
					}
					foreach ( $values as $value ) {
						if ( ! is_scalar( $value ) || ! preg_match( '/^\d{2,6}$/D', (string) $value ) ) {
							$complete = false;
						}
					}
					$clean[ $prize ] = array_map( 'strval', array_filter( $values, 'is_scalar' ) );
				}
				$item['g'] = $clean;
			}
			if ( ! $complete ) {
				++$excluded;
				continue;
			}
			if ( isset( $out[ $date ] ) ) {
				if (
					(
						$product ? $out[ $date ]['numbers'] : $out[ $date ]['g']
					) !== ( $product ? $item['numbers'] : $item['g'] )
				) {
					$conflicts[ $date ] = true;
				}
				continue;
			}
			$out[ $date ] = $item;
		}
		foreach ( $conflicts as $date => $_ ) {
			unset( $out[ $date ] );
			++$excluded;
		}
		krsort( $out );
		$out = array_values( $out );
		foreach ( $out as $i => &$draw ) {
			$draw['_draw_index'] = $i;
		}
		unset( $draw );
		return [ 'items' => $out, 'excluded' => $excluded, 'conflicts' => array_keys( $conflicts ) ];
	}

	public static function values( $item, $mode = 'all', $product = false ) {
		if ( $product ) {
			return array_values( $item['numbers'] ?? [] );
		}
		$g = $item['g'] ?? [];
		$values = $mode === 'special'
			? ( $g['db'] ?? [] )
			: ( $mode === 'first' ? ( $g['g1'] ?? [] ) : array_merge( [], ...array_values( $g ) ) );
		return array_map(
			static function ( $n ) { return substr( str_pad( (string) $n, 2, '0', STR_PAD_LEFT ), -2 ); },
			$values
		);
	}

	public static function frequency( $items, $mode = 'all', $product = false ) {
		$rows = [];
		$max = $product ? ( $product === 'power-655' ? 55 : 45 ) : 99;
		$min = $product ? 1 : 0;
		for ( $n = $min; $n <= $max; ++$n ) {
			$s = str_pad( (string) $n, 2, '0', STR_PAD_LEFT );
			$rows[ $s ] = [
				'number' => $s,
				'occurrences' => 0,
				'draws' => 0,
				'gap' => count( $items ),
				'last' => '',
				'max_gap' => 0,
				'max_gap_lower_bound' => false,
				'max_repeat' => 0,
				'repeated_draws' => 0,
				'streak' => 0,
				'max_streak' => 0
			];
		}
		foreach ( $rows as $number => &$row ) {
			$number = (string) $row['number'];
			$positions = [];
			$run = 0;
			$currentRun = true;
			foreach ( array_values( $items ) as $i => $item ) {
				if (
					$i > 0
						&& isset( $item['_draw_index'], $items[ $i - 1 ]['_draw_index'] )
						&& $item['_draw_index'] !== $items[ $i - 1 ]['_draw_index'] + 1
				) {
					$run = 0;
					$currentRun = false;
				}
				$count = 0;
				foreach ( self::values( $item, $mode, $product ) as $v ) {
					if ( $v === $number ) {
						++$count;
					}
				}
				if ( $count ) {
					$positions[] = $i;
					$row['occurrences'] += $count;
					++$row['draws'];
					$row['max_repeat'] = max( $row['max_repeat'], $count );
					if ( $count > 1 ) {
						++$row['repeated_draws'];
					}
					if ( ! $row['last'] ) {
						$row['gap'] = $i;
						$row['last'] = $item['d'];
					}
					++$run;
					$row['max_streak'] = max( $row['max_streak'], $run );
					if ( $currentRun ) {
						++$row['streak'];
					}
				} else {
					$run = 0;
					$currentRun = false;
				}
			}
			$gaps = [];
			for ( $j = 1; $j < count( $positions ); ++$j ) {
				$gaps[] = $positions[ $j ] - $positions[ $j - 1 ] - 1;
			}
			$row['max_gap'] = $gaps ? max( $gaps ) : null;
			$row['max_gap_lower_bound'] = $row['gap'] > ( $row['max_gap'] ?? -1 );
		}
		unset( $row );
		return array_values( $rows );
	}

	public static function pairs( $items, $product = false, $group = [] ) {
		$counts = [];
		foreach ( $items as $item ) {
			$set = array_values( array_unique( self::values( $item, 'all', $product ) ) );
			sort( $set, SORT_STRING );
			if ( $group ) {
				if ( ! array_diff( $group, $set ) ) {
					$counts[ implode( ' - ', $group ) ] = ( $counts[ implode( ' - ', $group ) ] ?? 0 ) + 1;
				}
				continue;
			}
			for ( $i = 0; $i < count( $set ); ++$i ) {
				for ( $j = $i + 1; $j < count( $set ); ++$j ) {
					$key = $set[ $i ] . ' - ' . $set[ $j ];
					$counts[ $key ] = ( $counts[ $key ] ?? 0 ) + 1;
				}
			}
		}
		if ( $group && ! $counts ) {
			$counts[ implode( ' - ', $group ) ] = 0;
		}
		arsort( $counts, SORT_NUMERIC );
		$out = [];
		foreach ( $counts as $pair => $n ) {
			$out[] = [ 'Nhóm số' => $pair, 'Số kỳ cùng xuất hiện' => $n, 'Tổng kỳ thực' => count( $items ) ];
		}
		return $out;
	}

	public static function digits( $items, $special = false ) {
		$rows = [];
		for ( $n = 0; $n < 10; ++$n ) {
			$rows[ $n ] = [ 'Chữ số' => (string) $n, 'Đầu' => 0, 'Đuôi' => 0 ];
		}
		foreach ( $items as $item ) {
			foreach ( self::values( $item, $special ? 'special' : 'all' ) as $number ) {
				++$rows[ (int) $number[0] ]['Đầu'];
				++$rows[ (int) $number[1] ]['Đuôi'];
			}
		}
		return array_values( $rows );
	}

	public static function parity( $items ) {
		$counts = [ 'Số chẵn' => 0, 'Số lẻ' => 0, 'Chẵn–chẵn' => 0, 'Chẵn–lẻ' => 0, 'Lẻ–chẵn' => 0, 'Lẻ–lẻ' => 0 ];
		foreach ( $items as $item ) {
			foreach ( self::values( $item ) as $number ) {
				++$counts[ (int) $number % 2 ? 'Số lẻ' : 'Số chẵn' ];
				$key = ( (int) $number[0] % 2 ? 'Lẻ' : 'Chẵn' ) . '–' . ( (int) $number[1] % 2 ? 'lẻ' : 'chẵn' );
				++$counts[ $key ];
			}
		}
		$rows = [];
		foreach ( $counts as $key => $n ) {
			$rows[] = [ 'Phân bố' => $key, 'Số lần' => $n ];
		}
		return $rows;
	}

	public static function sums( $items, $modulo = true ) {
		$counts = array_fill( 0, $modulo ? 10 : 19, 0 );
		foreach ( $items as $item ) {
			foreach ( self::values( $item, 'special' ) as $number ) {
				$sum = (int) $number[0] + (int) $number[1];
				++$counts[ $modulo ? $sum % 10 : $sum ];
			}
		}
		$out = [];
		foreach ( $counts as $sum => $n ) {
			$out[] = [ 'Tổng' . ( $modulo ? ' modulo 10' : ' 0–18' ) => (string) $sum, 'Số kỳ' => $n ];
		}
		return $out;
	}

	public static function falling( $items ) {
		$counts = [];
		$pairs = 0;
		for ( $i = 0; $i + 1 < count( $items ); ++$i ) {
			if (
				isset( $items[ $i ]['_draw_index'], $items[ $i + 1 ]['_draw_index'] )
					&& $items[ $i + 1 ]['_draw_index'] !== $items[ $i ]['_draw_index'] + 1
			) {
				continue;
			}
			++$pairs;
			$shared = array_intersect( array_unique( self::values( $items[ $i ] ) ), array_unique(
				self::values( $items[ $i + 1 ] )
			) );
			foreach ( $shared as $s ) {
				$counts[ $s ] = ( $counts[ $s ] ?? 0 ) + 1;
			}
		}
		arsort( $counts );
		$out = [];
		foreach ( $counts as $s => $n ) {
			$out[] = [
				'Số' => str_pad( (string) $s, 2, '0', STR_PAD_LEFT ),
				'Số cặp kỳ liên tiếp cùng xuất hiện' => $n,
				'Mẫu số cặp kỳ thực' => $pairs
			];
		}
		return $out;
	}

	public static function history( $items, $number, $mode = 'special' ) {
		$out = [];
		foreach ( array_values( $items ) as $i => $item ) {
			$prizes = [];
			$hits = 0;
			foreach ( $item['g'] ?? [] as $prize => $values ) {
				if ( $mode === 'special' && $prize !== 'db' ) {
					continue;
				}
				foreach ( $values as $value ) {
					if ( substr( $value, -2 ) === $number ) {
						$prizes[] = $prize . ': ' . $value;
						++$hits;
					}
				}
			}
			if ( $hits ) {
				$out[] = [
					'Ngày' => $item['d'],
					'Vị trí kỳ (0 = mới nhất)' => ( $item['_draw_index'] ?? $i ),
					'Số lần' => $hits,
					'Giải / số gốc' => implode( '; ', $prizes )
				];
			}
		}
		return $out;
	}

	public static function cycle( $history ) {
		$rows = [];
		for ( $i = 1; $i < count( $history ); ++$i ) {
			$rows[] = [
				'Từ' => $history[ $i ]['Ngày'],
				'Đến' => $history[ $i - 1 ]['Ngày'],
				'Khoảng cách theo kỳ' => $history[ $i ][
					'Vị trí kỳ (0 = mới nhất)'
				] - $history[ $i - 1 ]['Vị trí kỳ (0 = mới nhất)'],
				'Số kỳ vắng giữa hai lần' => $history[ $i ][
					'Vị trí kỳ (0 = mới nhất)'
				] - $history[ $i - 1 ]['Vị trí kỳ (0 = mới nhất)'] - 1
			];
		}
		return $rows;
	}

	public static function compare( $a, $b, $product = false ) {
		$aa = self::frequency( $a, 'all', $product );
		$bb = self::frequency( $b, 'all', $product );
		$out = [];
		foreach ( $aa as $i => $r ) {
			$s = $bb[ $i ];
			$out[] = [
				'Số' => $r['number'],
				'Lần A' => $r['occurrences'],
				'Kỳ A có số' => $r['draws'],
				'Tổng kỳ A' => count( $a ),
				'Tỷ lệ kỳ A (%)' => count( $a ) ? round( 100 * $r['draws'] / count( $a ), 2 ) : '—',
				'Lần B' => $s['occurrences'],
				'Kỳ B có số' => $s['draws'],
				'Tổng kỳ B' => count( $b ),
				'Tỷ lệ kỳ B (%)' => count( $b ) ? round( 100 * $s['draws'] / count( $b ), 2 ) : '—'
			];
		}
		return $out;
	}

	public static function product_features( $items, $product ) {
		$out = [];
		$max = $product === 'power-655' ? 55 : 45;
		foreach ( array_values( $items ) as $i => $item ) {
			$numbers = array_map( 'intval', $item['numbers'] );
			sort( $numbers );
			$consecutive = [];
			for ( $j = 1; $j < 6; ++$j ) {
				if ( $numbers[ $j ] === $numbers[ $j - 1 ] + 1 ) {
					$consecutive[] = str_pad( (string) $numbers[ $j - 1 ], 2, '0', STR_PAD_LEFT ) . '–'
						. str_pad( (string) $numbers[ $j ], 2, '0', STR_PAD_LEFT );
				}
			}
			$even = count( array_filter( $numbers, static function ( $n ) { return $n % 2 === 0; } ) );
			$bins = [];
			for ( $n = 1; $n <= $max; $n += 10 ) {
				$end = min( $n + 9, $max );
				$bins[ $n . '–' . $end ] = count( array_filter(
					$numbers,
					static function ( $v ) use ( $n, $end ) { return $v >= $n && $v <= $end; }
				) );
			}
			$prev = $items[ $i + 1 ]['numbers'] ?? null;
			$shared = $prev === null ? null : array_values( array_intersect( $item['numbers'], $prev ) );
			$row = [
				'Ngày' => $item['d'],
				'Số chính' => implode( ' - ', $item['numbers'] ),
				'Cặp chính liên tiếp' => implode( ', ', $consecutive ) ?: '—',
				'Tổng 6 số chính' => array_sum( $numbers ),
				'Chẵn / lẻ' => $even . ' / ' . ( 6 - $even ),
				'Số chính trùng kỳ trước' => $shared === null
					? 'Chưa có kỳ đối chiếu'
					: ( implode( ' - ', $shared ) ?: 'Không trùng' ),
				'Phân bố khoảng' => implode( '; ', array_map(
					static function ( $k, $v ) { return $k . ': ' . $v; },
					array_keys( $bins ),
					$bins
				) )
			];
			if ( $product === 'power-655' ) {
				$row['Số đặc biệt (riêng)'] = str_pad( (string) $item['special'], 2, '0', STR_PAD_LEFT );
			}
			$out[] = $row;
		}
		return $out;
	}
}
