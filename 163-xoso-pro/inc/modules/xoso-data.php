<?php
defined( 'ABSPATH' ) || exit;

function generate_xoso_live_clock() {
	return new DateTimeImmutable( 'now', new DateTimeZone( 'Asia/Ho_Chi_Minh' ) );
}

function generate_xoso_is_live_window() {
	foreach ( array_keys( generate_xoso_live_poll_windows() ) as $region ) {
		if ( generate_xoso_region_is_live_cache_window( $region ) ) {
			return true;
		}
	}
	return false;
}

function generate_xoso_live_poll_windows() {
	return apply_filters(
		'generate_xoso_live_poll_windows',
		array(
			'mn' => array( 'start' => 16 * 60 + 15, 'end' => 16 * 60 + 40, 'hour_end' => 17 * 60 ),
			'mt' => array( 'start' => 17 * 60 + 15, 'end' => 17 * 60 + 40, 'hour_end' => 18 * 60 ),
			'mb' => array( 'start' => 18 * 60 + 10, 'end' => 18 * 60 + 45, 'hour_end' => 19 * 60 ),
		)
	);
}

function generate_xoso_live_region_key( $region ) {
	$map = array( 'xsmn' => 'mn', 'xsmt' => 'mt', 'xsmb' => 'mb' );
	$key = sanitize_key( (string) $region );
	return $map[ $key ] ?? $key;
}

function generate_xoso_region_is_live_cache_window( $region, $clock = null ) {
	$key     = generate_xoso_live_region_key( $region );
	$windows = generate_xoso_live_poll_windows();
	if ( ! isset( $windows[ $key ] ) ) {
		return false;
	}
	$clock   = $clock instanceof DateTimeImmutable ? $clock->setTimezone( new DateTimeZone( 'Asia/Ho_Chi_Minh' ) ) : generate_xoso_live_clock();
	$minutes = (int) $clock->format( 'G' ) * 60 + (int) $clock->format( 'i' );
	return $minutes >= (int) $windows[ $key ]['start'] && $minutes < (int) $windows[ $key ]['hour_end'];
}

function generate_xoso_seconds_until_live_window( $region = '', $clock = null ) {
	$clock   = $clock instanceof DateTimeImmutable ? $clock->setTimezone( new DateTimeZone( 'Asia/Ho_Chi_Minh' ) ) : generate_xoso_live_clock();
	$windows = generate_xoso_live_poll_windows();
	$key     = generate_xoso_live_region_key( $region );
	if ( $key && isset( $windows[ $key ] ) ) {
		$windows = array( $key => $windows[ $key ] );
	}

	$midnight  = $clock->setTime( 0, 0, 0 );
	$candidates = array();
	foreach ( $windows as $window_key => $window ) {
		if ( generate_xoso_region_is_live_cache_window( $window_key, $clock ) ) {
			return 0;
		}
		$start = $midnight->modify( '+' . (int) $window['start'] . ' minutes' );
		if ( $start > $clock ) {
			$candidates[] = $start->getTimestamp();
		}
	}
	if ( ! $candidates ) {
		$tomorrow = $midnight->modify( '+1 day' );
		foreach ( $windows as $window ) {
			$candidates[] = $tomorrow->modify( '+' . (int) $window['start'] . ' minutes' )->getTimestamp();
		}
	}
	return max( 1, min( $candidates ) - $clock->getTimestamp() );
}

function generate_xoso_should_fast_poll( $data ) {
	$clock   = generate_xoso_live_clock();
	$minutes = (int) $clock->format( 'G' ) * 60 + (int) $clock->format( 'i' );
	return generate_xoso_should_fast_poll_at( $data, $minutes, $clock->format( 'Y-m-d' ) );
}

function generate_xoso_should_fast_poll_at( $data, $minutes, $today ) {
	$minutes = (int) $minutes;

	foreach ( generate_xoso_live_poll_windows() as $region => $window ) {
		if ( $minutes >= $window['start'] && $minutes < $window['end'] ) {
			return true;
		}
		if ( $minutes >= $window['end'] && $minutes < $window['hour_end'] ) {
			$payload = isset( $data[ $region ] ) && is_array( $data[ $region ] ) ? $data[ $region ] : array();
			if ( $today !== ( $payload['d'] ?? '' ) || 'complete' !== ( $payload['state'] ?? '' ) ) {
				return true;
			}
		}
	}
	return false;
}

function generate_xoso_current_live_region() {
	return generate_xoso_live_region_for_hour( (int) generate_xoso_live_clock()->format( 'G' ) );
}

function generate_xoso_live_region_for_hour( $hour ) {
	$regions = array( 16 => 'mn', 17 => 'mt', 18 => 'mb' );
	return $regions[ (int) $hour ] ?? '';
}

function generate_xoso_live_region_order() {
	return generate_xoso_live_region_order_for_hour( (int) generate_xoso_live_clock()->format( 'G' ) );
}

function generate_xoso_live_region_order_for_hour( $hour ) {
	$hour = (int) $hour;
	if ( 16 === $hour ) {
		return array( 'mn', 'mb', 'mt' );
	}
	if ( 17 === $hour ) {
		return array( 'mt', 'mn', 'mb' );
	}
	return array( 'mb', 'mn', 'mt' );
}

function generate_xoso_maybe_migrate_data_cache() {
	if ( '6' === get_option( 'generate_xoso_data_cache_schema' ) || ! xp_is_active() ) {
		return;
	}
	global $wpdb;
	$wpdb->query(
		$wpdb->prepare(
			"DELETE FROM {$wpdb->options} WHERE option_name LIKE %s OR option_name LIKE %s OR option_name LIKE %s",
			$wpdb->esc_like( '_transient_generate_xoso_' ) . '%',
			$wpdb->esc_like( '_transient_timeout_generate_xoso_' ) . '%',
			$wpdb->esc_like( 'generate_xoso_data_lock_' ) . '%'
		)
	);
	wp_unschedule_hook( 'generate_xoso_refresh_remote_cache' );
	update_option( 'generate_xoso_data_cache_schema', '6', false );
}
add_action( 'init', 'generate_xoso_maybe_migrate_data_cache', 2 );

add_action(
	'xp_api_updated',
	static function ( $path ) {
		$regions = array(
			'region/mb.json' => array( 'xsmb' ),
			'region/mn.json' => array( 'xsmn' ),
			'region/mt.json' => array( 'xsmt' ),
		)[ $path ] ?? array();
		foreach ( $regions as $region ) {
			delete_transient( 'generate_xoso_weekday_fill_' . $region );
		}
	}
);

function generate_xoso_api_result( $path, $message ) {
	$got = xp_api_fetch( $path );
	if ( null === $got['data'] ) {
		return new WP_Error( 'xoso_data_unavailable', $message );
	}
	return array(
		'data'  => $got['data'],
		'stale' => $got['stale'],
	);
}

function generate_xoso_get_live_data() {
	return generate_xoso_api_result( 'live.json', 'Chưa thể tải dữ liệu xổ số.' );
}

function generate_xoso_get_region_archive( $region ) {
	static $views = array();
	if ( array_key_exists( $region, $views ) ) {
		return $views[ $region ];
	}
	$configs = generate_xoso_region_archive_configs();
	if ( ! isset( $configs[ $region ] ) ) {
		return new WP_Error( 'xoso_region_invalid', 'Miền xổ số không hợp lệ.' );
	}
	$result = generate_xoso_api_result( 'region/' . $configs[ $region ]['api'] . '.json', 'Chưa thể tải kho kết quả xổ số miền.' );
	if ( 'vietlott' === $region ) {
		return $views[ $region ] = Xoso_URLs::merge_vietlott( $result );
	}
	if ( is_wp_error( $result ) ) {
		return $views[ $region ] = $result;
	}
	$items                = $result['data']['items'];
	$result['raw_items']  = $items;
	$fill                 = Xoso_Master::weekday_fill( $region, $items );
	$raw_dates            = array_fill_keys( array_column( $items, 'd' ), true );
	$filled               = array_values(
		array_filter(
			$fill['items'],
			static function ( $i ) use ( $raw_dates ) {
				return ! isset( $raw_dates[ $i['d'] ] );
			}
		)
	);
	$items = array_merge( $items, $filled );
	if ( $fill['partial_failure'] ) {
		$result['partial_failure'] = true;
	}
	if ( $fill['stale'] ) {
		$result['stale'] = true;
	}
	$GLOBALS['xoso_master_weekday_filled_dates'][ $region ] = count( $filled );
	$live = generate_xoso_get_live_data();
	$key  = array( 'xsmb' => 'mb', 'xsmn' => 'mn', 'xsmt' => 'mt' )[ $region ] ?? '';
	if ( ! is_wp_error( $live ) && ! empty( $live['data'][ $key ]['d'] ) && ! in_array( $live['data'][ $key ]['d'], array_column( $items, 'd' ), true ) ) {
		$items[] = $live['data'][ $key ];
	}
	usort(
		$items,
		static function ( $a, $b ) {
			return strcmp( $b['d'], $a['d'] );
		}
	);
	$result['data']['items'] = $items;
	return $views[ $region ] = $result;
}

function generate_xoso_get_province_archive( $province ) {
	static $views = array();
	if ( array_key_exists( $province, $views ) ) {
		return $views[ $province ];
	}
	$slug   = sanitize_key( $province );
	$api    = xp_api_province_slug( $slug );
	$region = '';
	foreach ( generate_xoso_provinces() as $region_key => $provinces ) {
		if ( isset( $provinces[ $slug ] ) ) {
			$region = $region_key;
			break;
		}
	}
	$result = generate_xoso_api_result( 'province/' . $api . '.json', 'Chưa thể tải kho kết quả tỉnh.' );
	if ( is_wp_error( $result ) ) {
		return $views[ $province ] = $result;
	}
	$result['raw_items'] = $result['data']['items'];
	$regional            = $region ? generate_xoso_get_region_archive( $region ) : null;
	if ( $regional && ! is_wp_error( $regional ) ) {
		$days  = array_column( $result['data']['items'], null, 'd' );
		$added = 0;
		foreach ( $regional['data']['items'] as $day ) {
			if ( isset( $days[ $day['d'] ] ) ) {
				continue;
			}
			foreach ( $day['ps'] ?? array() as $station ) {
				if ( generate_xoso_public_province_slug( $station['i'] ?? '' ) !== $province || ! Xoso_Master::numbers( $station ) ) {
					continue;
				}
				$days[ $day['d'] ] = array(
					'd' => $day['d'],
					'w' => $day['w'] ?? '',
					'r' => $day['r'] ?? generate_xoso_region_archive_configs()[ $region ]['api'],
					'g' => $station['g'] ?? array(),
				);
				++$added;
				break;
			}
		}
		krsort( $days );
		$result['data']['items']                       = array_values( $days );
		$GLOBALS['xoso_master_filled_dates'][ $province ] = $added;
	}
	return $views[ $province ] = $result;
}

function generate_xoso_get_weekday_archive( $weekday ) {
	$configs = generate_xoso_weekday_archive_configs();
	if ( ! isset( $configs[ $weekday ] ) ) {
		return new WP_Error( 'xoso_weekday_invalid', 'Thứ xổ số không hợp lệ.' );
	}
	$result = generate_xoso_api_result( 'weekday/' . $configs[ $weekday ]['api'] . '.json', 'Chưa thể tải kho xổ số theo thứ.' );
	if ( is_wp_error( $result ) ) {
		return $result;
	}
	$result['raw_items']     = $result['data']['items'];
	$number                  = generate_xoso_region_weekday_number( $weekday );
	$result['data']['items'] = array_values(
		array_filter(
			$result['data']['items'],
			static function ( $row ) use ( $number ) {
				if ( ! Xoso_URLs::valid_date( $row['d'] ?? '' ) || (int) date( 'N', strtotime( $row['d'] ) ) !== $number ) {
					return false;
				}
				foreach ( $row['regions'] ?? array() as $part ) {
					if ( is_array( $part ) && Xoso_Master::numbers( $part ) ) {
						return true;
					}
				}
				return false;
			}
		)
	);
	return $result;
}
