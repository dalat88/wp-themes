<?php
defined( 'ABSPATH' ) || exit;

const GOKQ_LOT_API_CACHE_CAP = 32 * MB_IN_BYTES;

const GOKQ_LOT_API_KEEP_DAYS = 365;

const GOKQ_LOT_API_GAP_DAYS = 14;

function gokq_lot_api_base(): string {
	return trailingslashit( (string) apply_filters( 'gokq_lot_api_base', 'https://api.383.im/lottery/' ) );
}

function gokq_lot_api_route( string $path ): ?array {
	if ( 'live.json' === $path ) {
		return array( 'live', '' );
	}
	if ( 'index.json' === $path ) {
		return array( 'index', '' );
	}
	if ( preg_match( '#^vietlott/(?:mega645|power655|lotto535|max3d|max3dpro|keno|bingo18)/(\d{3,8})\.json$#', $path, $m ) ) {
		return array( 'vietlott_draw', $m[1] );
	}
	$ok = preg_match( '#^region/(mb|mt|mn|vietlott)\.json$#', $path, $m )
		|| preg_match( '#^province/([a-z0-9-]{2,40})\.json$#', $path, $m )
		|| preg_match( '#^weekday/(mon|tue|wed|thu|fri|sat|sun)\.json$#', $path, $m )
		|| preg_match( '#^vietlott/(mega645|power655|lotto535|max3d|max3dpro|keno|bingo18)\.json$#', $path, $m );
	return $ok ? array( strtok( $path, '/' ), $m[1] ) : null;
}

function gokq_lot_api_kept( string $kind ): bool {
	return in_array( $kind, array( 'live', 'index', 'region', 'vietlott', 'vietlott_draw' ), true );
}

function gokq_lot_api_now(): DateTimeImmutable {
	return new DateTimeImmutable( 'now', new DateTimeZone( 'Asia/Ho_Chi_Minh' ) );
}

function gokq_lot_api_live_windows(): array {
	return apply_filters(
		'gokq_lot_api_live_windows',
		array(
			'mn'       => array( 16 * 60 + 10, 17 * 60 ),
			'mt'       => array( 17 * 60 + 10, 18 * 60 ),
			'mb'       => array( 18 * 60 + 5, 19 * 60 ),
			'vietlott' => array( 18 * 60, 18 * 60 + 45 ),
		)
	);
}

function gokq_lot_api_live_window( string $channel = '' ): bool {
	$now = gokq_lot_api_now();
	$min = (int) $now->format( 'G' ) * 60 + (int) $now->format( 'i' );
	foreach ( gokq_lot_api_live_windows() as $key => [ $start, $end ] ) {
		if ( ( '' === $channel || $key === $channel ) && $min >= $start && $min < $end ) {
			return true;
		}
	}
	return false;
}

function gokq_lot_api_vietlott_hour( string $id ): bool {
	$now = gokq_lot_api_now();
	$min = (int) $now->format( 'G' ) * 60 + (int) $now->format( 'i' );
	if ( in_array( $id, array( '', 'keno', 'bingo18' ), true ) ) {
		return $min >= 365 && $min < 1325;
	}
	foreach ( 'lotto535' === $id ? array( 780, 1260 ) : array( 1080 ) as $start ) {
		if ( $min >= $start && $min < $start + 60 ) {
			return true;
		}
	}
	return false;
}

function gokq_lot_api_ttl( string $path ): int {
	[ $kind, $id ] = gokq_lot_api_route( $path ) ?? array( '', '' );
	switch ( $kind ) {
		case 'live':
			$ttl = gokq_lot_api_live_window() ? 3 : MINUTE_IN_SECONDS;
			break;
		case 'region':
			$ttl = gokq_lot_api_live_window( $id ) ? 15 : 30 * MINUTE_IN_SECONDS;
			break;
		case 'index':
		case 'vietlott':
			$ttl = gokq_lot_api_vietlott_hour( $id ) ? 45 : 30 * MINUTE_IN_SECONDS;
			break;
		case 'vietlott_draw':
			$ttl = 30 * DAY_IN_SECONDS;
			break;
		default:
			$ttl = 30 * MINUTE_IN_SECONDS;
	}
	return max( 1, (int) apply_filters( 'gokq_lot_api_ttl', $ttl, $path ) );
}

function gokq_lot_api_cache_dir( string $group = '' ): string {
	$dir = WP_CONTENT_DIR . '/cache/1gom-ketqua/data-lottery' . ( '' !== $group ? '/' . $group : '' );
	if ( ! is_dir( $dir ) ) {
		wp_mkdir_p( $dir );
	}
	return $dir;
}

function gokq_lot_api_path_file( string $path ): string {
	return gokq_lot_api_cache_dir( dirname( $path ) === '.' ? '' : dirname( $path ) ) . '/' . basename( $path );
}

function gokq_lot_api_meta( string $file ): array {
	$meta = is_file( $file . '.meta.json' ) ? json_decode( (string) file_get_contents( $file . '.meta.json' ), true ) : null;
	return is_array( $meta ) ? $meta : array();
}

function gokq_lot_api_write( string $file, string $bytes ): void {
	$tmp = $file . '.' . wp_generate_password( 6, false ) . '.tmp';
	if ( false !== file_put_contents( $tmp, $bytes ) ) {
		rename( $tmp, $file );
	}
}

function gokq_lot_api_due( string $path, string $file ): bool {
	$meta = gokq_lot_api_meta( $file );
	return time() - (int) ( $meta['checked'] ?? 0 ) >= gokq_lot_api_ttl( $path ) && time() >= (int) ( $meta['retry_at'] ?? 0 );
}

function gokq_lot_api_file( string $path, bool $force = false ): string {
	static $checked = array();
	$route = gokq_lot_api_route( $path );
	if ( null === $route || ! gokq_lot_api_kept( $route[0] ) ) {
		return '';
	}
	$file = gokq_lot_api_path_file( $path );
	if ( $force || ! isset( $checked[ $path ] ) ) {
		$checked[ $path ] = true;
		$have             = is_file( $file );
		if ( ! $have && ! $force && time() < (int) ( gokq_lot_api_meta( $file )['retry_at'] ?? 0 ) ) {
			return '';
		}
		if ( ! $have && ! $force && time() - (int) ( gokq_lot_api_meta( $file )['gone'] ?? 0 ) < DAY_IN_SECONDS ) {
			return '';
		}
		if ( $force || ! $have || gokq_lot_api_due( $path, $file ) ) {
			$age    = time() - (int) ( gokq_lot_api_meta( $file )['checked'] ?? 0 );
			$recent = 'live.json' !== $path || $age <= ( gokq_lot_api_live_window() ? 10 : 30 * MINUTE_IN_SECONDS );
			if ( $have && ! $force && $recent ) {
				gokq_lot_api_refresh_later( $path );
			} else {
				gokq_lot_api_refresh( $path, ! $have, $force );
			}
		}
	}
	return is_file( $file ) ? $file : '';
}

function gokq_lot_api_refresh_later( string $path ): void {
	static $queue = array();
	if ( ! $queue ) {
		add_action(
			'shutdown',
			static function () use ( &$queue ) {
				if ( function_exists( 'fastcgi_finish_request' ) ) {
					fastcgi_finish_request();
				} elseif ( function_exists( 'litespeed_finish_request' ) ) {
					litespeed_finish_request();
				} else {
					flush();
				}
				foreach ( array_keys( $queue ) as $p ) {
					gokq_lot_api_refresh( $p, false );
				}
			},
			1000
		);
	}
	$queue[ $path ] = true;
}

function gokq_lot_api_lock( string $file, bool $wait ) {
	$lock = fopen( dirname( $file ) . '/.lock', 'c' );
	if ( ! $lock ) {
		return null;
	}
	if ( flock( $lock, LOCK_EX | LOCK_NB ) ) {
		return $lock;
	}
	if ( $wait && flock( $lock, LOCK_EX ) ) {
		flock( $lock, LOCK_UN );
	}
	fclose( $lock );
	return null;
}

function gokq_lot_api_unlock( $lock ): void {
	flock( $lock, LOCK_UN );
	fclose( $lock );
}

function gokq_lot_api_refresh( string $path, bool $wait, bool $force = false ): void {
	$file = gokq_lot_api_path_file( $path );
	$lock = gokq_lot_api_lock( $file, $wait );
	clearstatcache( true, $file );
	if ( ! $lock ) {
		return;
	}
	$have = is_file( $file );
	if ( ! $force && ! $have && time() < (int) ( gokq_lot_api_meta( $file )['retry_at'] ?? 0 ) ) {
		gokq_lot_api_unlock( $lock );
		return;
	}
	if ( $force || ! $have || gokq_lot_api_due( $path, $file ) ) {
		if ( $have && in_array( gokq_lot_api_route( $path )[0], array( 'region', 'vietlott' ), true ) ) {
			gokq_lot_api_merge( $path, $file );
		} else {
			gokq_lot_api_download( $path, $file );
		}
	}
	gokq_lot_api_unlock( $lock );
	clearstatcache( true, $file );
}

function gokq_lot_api_wait_left( float $spent = 0 ): float {
	static $left = null;
	$left ??= wp_doing_cron() || 'cli' === PHP_SAPI ? 240.0 : 4.0;
	return $left -= $spent;
}

function gokq_lot_api_http( string $path, array $headers = array() ) {
	$args = array(
		'timeout'             => in_array( strtok( $path, '/' ), array( 'live.json', 'date' ), true ) ? 6 : 15,
		'redirection'         => 2,
		'headers'             => array( 'Accept' => 'application/json' ) + $headers,
		'user-agent'          => 'LotteryTheme/1.0 (+WordPress)',
		'reject_unsafe_urls'  => true,
		'limit_response_size' => 16 * MB_IN_BYTES,
	);
	$url = (string) apply_filters( 'gokq_lot_api_url', gokq_lot_api_base() . $path, $path );
	$res = null;
	$attempts = wp_doing_cron() || 'cli' === PHP_SAPI ? 2 : 1;
	for ( $try = 0; $try < $attempts; $try++ ) {
		$left = gokq_lot_api_wait_left();
		if ( $left < 1 ) {
			break;
		}
		$start = microtime( true );
		$res   = wp_remote_get( $url, array( 'timeout' => min( $args['timeout'], $left ) ) + $args );
		gokq_lot_api_wait_left( microtime( true ) - $start );
		$code = is_wp_error( $res ) ? 0 : (int) wp_remote_retrieve_response_code( $res );
		if ( 0 !== $code && $code < 500 ) {
			break;
		}
		if ( $try + 1 < $attempts ) {
			usleep( 300000 );
		}
	}
	return $res;
}

function gokq_lot_api_download( string $path, string $file ): void {
	$meta    = gokq_lot_api_meta( $file );
	$headers = array();
	if ( is_file( $file ) && ! empty( $meta['etag'] ) ) {
		$headers['If-None-Match'] = $meta['etag'];
	}
	if ( is_file( $file ) && ! empty( $meta['modified'] ) ) {
		$headers['If-Modified-Since'] = $meta['modified'];
	}
	$res = gokq_lot_api_http( $path, $headers );
	if ( null !== $res ) {
		gokq_lot_api_store( $path, $file, $res );
	}
}

function gokq_lot_api_store( string $path, string $file, $res ): void {
	[ $kind, $id ]   = gokq_lot_api_route( $path );
	$meta            = gokq_lot_api_meta( $file );
	$code            = is_wp_error( $res ) ? 0 : (int) wp_remote_retrieve_response_code( $res );
	$meta['checked'] = time();
	if ( ( 304 === $code && is_file( $file ) ) || 404 === $code ) {
		unset( $meta['fails'], $meta['retry_at'] );
		if ( 404 === $code && ! is_file( $file ) ) {
			$meta['gone'] = time();
		}
	} else {
		$data = 200 === $code ? json_decode( (string) wp_remote_retrieve_body( $res ), true ) : null;
		$name = $data['schema'] ?? '';
		$ok   = ( 'lottery_' . $kind . '_v1' === $name || ( 'lottery' === $name && $kind === ( $data['type'] ?? '' ) ) )
			&& ( '' === $id || ( $data['id'] ?? $id ) === $id );
		if ( $ok ) {
			gokq_lot_api_write( $file, (string) wp_remote_retrieve_body( $res ) );
			$meta = array_filter(
				array(
					'checked'  => time(),
					'etag'     => in_array( $kind, array( 'live', 'index' ), true ) ? (string) wp_remote_retrieve_header( $res, 'etag' ) : '',
					'modified' => in_array( $kind, array( 'live', 'index' ), true ) ? (string) wp_remote_retrieve_header( $res, 'last-modified' ) : '',
				)
			);
			gokq_lot_api_forget( $path );
			do_action( 'gokq_lot_api_updated', $path );
		} else {
			gokq_lot_api_fail( $meta );
		}
	}
	gokq_lot_api_write( $file . '.meta.json', (string) wp_json_encode( $meta ) );
}

function gokq_lot_api_fail( array &$meta ): void {
	$meta['fails']    = (int) ( $meta['fails'] ?? 0 ) + 1;
	$meta['retry_at'] = time() + min( gokq_lot_api_live_window() ? 10 : 300, 2 ** min( 8, $meta['fails'] ) );
	$meta['checked']  = 0;
}

function gokq_lot_api_fresh( string $path ): array {
	$file = gokq_lot_api_path_file( $path );
	if ( ! is_file( $file ) || gokq_lot_api_due( $path, $file ) ) {
		gokq_lot_api_refresh( $path, ! is_file( $file ) );
		gokq_lot_api_forget( $path );
	}
	return gokq_lot_api_fetch( $path )['data'] ?? array();
}

function gokq_lot_api_merge( string $path, string $file ): void {
	[ $kind, $id ] = gokq_lot_api_route( $path );
	$data          = json_decode( (string) file_get_contents( $file ), true );
	if ( ! is_array( $data['items'] ?? null ) ) {
		gokq_lot_api_write( $file . '.meta.json', '{}' );
		gokq_lot_api_download( $path, $file );
		return;
	}
	$index = gokq_lot_api_fresh( 'index.json' );
	$games = 'vietlott' === $id && 'region' === $kind ? array( 'mega645', 'power655' ) : array( $id );
	$fresh = array();
	foreach ( (array) ( $index['items'] ?? array() ) as $raw ) {
		if ( 'complete' === ( $raw['state'] ?? '' ) && in_array( $raw['r'] ?? '', $games, true ) && preg_match( '/^\d{4}-\d{2}-\d{2}$/', (string) ( $raw['d'] ?? '' ) ) ) {
			$fresh[] = $raw;
		}
	}
	if ( 'region' === $kind && 'vietlott' !== $id ) {
		$items = gokq_lot_api_join_region( $id, $data['items'], $fresh );
	} elseif ( 'region' === $kind ) {
		$items = gokq_lot_api_join_draws( $data['items'], $fresh );
	} else {
		$items = gokq_lot_api_join_game( $id, $data['items'], $fresh );
	}
	if ( null === $items ) {
		gokq_lot_api_write( $file . '.meta.json', '{}' );
		gokq_lot_api_download( $path, $file );
		return;
	}
	$meta = array( 'checked' => time() );
	if ( false === $items ) {
		gokq_lot_api_fail( $meta );
	} elseif ( $items !== $data['items'] ) {
		$cut           = isset( $items[0]['d'] ) ? gmdate( 'Y-m-d', strtotime( $items[0]['d'] . ' 12:00 UTC' ) - GOKQ_LOT_API_KEEP_DAYS * DAY_IN_SECONDS ) : '';
		$data['items'] = array_values( array_filter( $items, static fn( $item ) => (string) ( $item['d'] ?? '' ) > $cut ) );
		if ( ! empty( $index['updated_at'] ) ) {
			$data['updated_at'] = $index['updated_at'];
		}
		gokq_lot_api_write( $file, (string) wp_json_encode( $data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) );
		gokq_lot_api_forget( $path );
		do_action( 'gokq_lot_api_updated', $path );
	}
	gokq_lot_api_write( $file . '.meta.json', (string) wp_json_encode( $meta ) );
}

function gokq_lot_api_gap( string $from, string $to ): array {
	$out = array();
	if ( '' === $from ) {
		return $out;
	}
	$day = new DateTimeImmutable( $from . ' 12:00', new DateTimeZone( 'UTC' ) );
	while ( count( $out ) <= GOKQ_LOT_API_GAP_DAYS ) {
		$day  = $day->modify( '+1 day' );
		$next = $day->format( 'Y-m-d' );
		if ( $next >= $to ) {
			break;
		}
		$out[] = $next;
	}
	return $out;
}

function gokq_lot_api_day( string $date ) {
	static $days = array();
	if ( ! isset( $days[ $date ] ) ) {
		$res  = gokq_lot_api_http( 'date/' . $date . '.json' );
		$code = null === $res || is_wp_error( $res ) ? 0 : (int) wp_remote_retrieve_response_code( $res );
		$data = 200 === $code ? json_decode( (string) wp_remote_retrieve_body( $res ), true ) : null;
		if ( 404 === $code ) {
			$days[ $date ] = array();
		} elseif ( is_array( $data['items'] ?? null ) ) {
			$days[ $date ] = (array) ( $data['items'][0]['regions'] ?? array() );
		} else {
			return false;
		}
	}
	return $days[ $date ];
}

function gokq_lot_api_join_region( string $id, array $items, array $fresh ) {
	foreach ( $fresh as $raw ) {
		unset( $raw['r'], $raw['state'] );
		$head = (string) ( $items[0]['d'] ?? '' );
		if ( $raw['d'] < $head ) {
			continue;
		}
		if ( $raw['d'] === $head ) {
			$items[0] = $raw;
			continue;
		}
		$gap = gokq_lot_api_gap( $head, $raw['d'] );
		if ( count( $gap ) > GOKQ_LOT_API_GAP_DAYS ) {
			return null;
		}
		$add = array( $raw );
		foreach ( array_reverse( $gap ) as $date ) {
			$regions = gokq_lot_api_day( $date );
			if ( false === $regions ) {
				return false;
			}
			if ( ! empty( $regions[ $id ] ) ) {
				$add[] = array( 'd' => $date ) + (array) $regions[ $id ];
			}
		}
		$items = array_merge( $add, $items );
	}
	return $items;
}

function gokq_lot_api_join_game( string $id, array $items, array $fresh ): ?array {
	$daily = in_array( $id, array( 'keno', 'bingo18' ), true );
	foreach ( $fresh as $raw ) {
		$head = $items[0] ?? null;
		$item = $head ? array_intersect_key( $raw, $head + array( 'special' => 1 ) ) : array_diff_key( $raw, array_flip( array( 'r', 'state', 'prizes' ) ) );
		if ( ! $head ) {
			$items = array( $item );
			continue;
		}
		$ky  = (int) ( $raw['ky'] ?? 0 );
		$was = (int) ( $head['ky'] ?? 0 );
		if ( $ky <= $was ) {
			if ( $ky === $was ) {
				$items[0] = $item;
			}
			continue;
		}
		if ( $daily && $raw['d'] === $head['d'] ) {
			$items[0] = $item;
		} elseif ( $daily ? $raw['d'] > $head['d'] && ! gokq_lot_api_gap( (string) $head['d'], $raw['d'] ) : $ky === $was + 1 ) {
			array_unshift( $items, $item );
		} else {
			return null;
		}
	}
	return $items;
}

function gokq_lot_api_join_draws( array $items, array $fresh ): ?array {
	foreach ( $fresh as $raw ) {
		$game = (string) $raw['r'];
		$was  = null;
		foreach ( $items as $item ) {
			if ( isset( $item[ $game ] ) ) {
				$was = (int) ( $item[ $game ]['ky'] ?? 0 );
				break;
			}
		}
		$ky = (int) ( $raw['ky'] ?? 0 );
		if ( null !== $was && ( $ky < $was || $ky > $was + 1 ) ) {
			if ( $ky < $was ) {
				continue;
			}
			return null;
		}
		$at = array_search( $raw['d'], array_column( $items, 'd' ), true );
		if ( false === $at ) {
			$items[] = array(
				'd' => $raw['d'],
				'w' => (string) ( $raw['w'] ?? '' ),
			);
			$at      = array_key_last( $items );
		}
		$items[ $at ][ $game ] = gokq_lot_api_draw_row( $raw );
	}
	usort( $items, static fn( $a, $b ) => strcmp( (string) $b['d'], (string) $a['d'] ) );
	return $items;
}

function gokq_lot_api_draw_row( array $raw ): array {
	$money = static fn( $n ) => number_format( (float) $n, 0, ',', '.' );
	$names = array(
		'jackpot'   => 'Jackpot',
		'jackpot_1' => 'Jackpot 1',
		'jackpot_2' => 'Jackpot 2',
		'g1'        => 'Giải 1',
		'g2'        => 'Giải 2',
		'g3'        => 'Giải 3',
	);
	$row   = array(
		'r'       => (string) $raw['r'],
		'd'       => (string) $raw['d'],
		'state'   => 'complete',
		'ky'      => (string) ( $raw['ky'] ?? '' ),
		'numbers' => array_values( (array) ( $raw['numbers'] ?? array() ) ),
	);
	if ( isset( $raw['special'] ) ) {
		$row['special'] = (string) $raw['special'];
	}
	foreach ( array( 'jackpot', 'jackpot_1', 'jackpot_2' ) as $k ) {
		if ( isset( $raw[ $k ] ) ) {
			$row[ $k ] = $money( $raw[ $k ] );
		}
	}
	$row['prizes'] = array();
	foreach ( (array) ( $raw['prizes'][0]['tiers'] ?? array() ) as $tier ) {
		$row['prizes'][] = array(
			'name'    => $names[ $tier['i'] ?? '' ] ?? (string) ( $tier['name'] ?? '' ),
			'winners' => $money( $tier['winners'] ?? 0 ),
			'value'   => $money( $tier['value'] ?? 0 ),
		);
	}
	return $row;
}

const GOKQ_LOT_API_MAIN = array( 'live.json', 'index.json', 'region/mb.json', 'region/mt.json', 'region/mn.json', 'region/vietlott.json' );

function gokq_lot_api_prefetch( array $paths ): void {
	$requests = array();
	$locks    = array();
	$busy     = array();
	foreach ( array_unique( $paths ) as $path ) {
		$route = gokq_lot_api_route( $path );
		$file  = null !== $route && gokq_lot_api_kept( $route[0] ) ? gokq_lot_api_path_file( $path ) : '';
		if ( '' === $file || is_file( $file ) || time() < (int) ( gokq_lot_api_meta( $file )['retry_at'] ?? 0 ) || isset( $busy[ dirname( $file ) ] ) ) {
			continue;
		}
		if ( ! isset( $locks[ dirname( $file ) ] ) ) {
			$lock = gokq_lot_api_lock( $file, false );
			if ( ! $lock ) {
				$busy[ dirname( $file ) ] = true;
				continue;
			}
			$locks[ dirname( $file ) ] = $lock;
		}
		$requests[ $path ] = array(
			'url'     => (string) apply_filters( 'gokq_lot_api_url', gokq_lot_api_base() . $path, $path ),
			'headers' => array(
				'Accept'     => 'application/json',
				'User-Agent' => 'LotteryTheme/1.0 (+WordPress)',
			),
		);
	}
	if ( ! $requests || gokq_lot_api_wait_left() < 1 ) {
		array_map( 'gokq_lot_api_unlock', $locks );
		return;
	}
	try {
		_wp_http_get_object();
		$hooks = new \WpOrg\Requests\Hooks();
		if ( defined( 'CURL_IPRESOLVE_V4' ) ) {
			$hooks->register( 'curl.before_multi_add', static fn ( $handle ) => curl_setopt( $handle, CURLOPT_IPRESOLVE, CURL_IPRESOLVE_V4 ) );
		}
		$started = microtime( true );
		$responses = \WpOrg\Requests\Requests::request_multiple(
			$requests,
			array(
				'timeout' => min( 8, gokq_lot_api_wait_left() ),
				'hooks'   => $hooks,
				'verify'  => ABSPATH . WPINC . '/certificates/ca-bundle.crt',
			)
		);
		gokq_lot_api_wait_left( microtime( true ) - $started );
		foreach ( array_keys( $requests ) as $path ) {
			if ( ( $responses[ $path ] ?? null ) instanceof \WpOrg\Requests\Response && 200 === (int) $responses[ $path ]->status_code ) {
				$res = array(
					'response' => array( 'code' => 200 ),
					'body'     => (string) $responses[ $path ]->body,
					'headers'  => $responses[ $path ]->headers,
				);
				unset( $responses[ $path ] );
				gokq_lot_api_store( $path, gokq_lot_api_path_file( $path ), $res );
			} else {
				// Avoid fetching a failed prefetch again in this request.
				$file = gokq_lot_api_path_file( $path );
				$meta = gokq_lot_api_meta( $file );
				gokq_lot_api_fail( $meta );
				gokq_lot_api_write( $file . '.meta.json', (string) wp_json_encode( $meta ) );
			}
		}
	} catch ( \Throwable $e ) {
		unset( $e );
	} finally {
		array_map( 'gokq_lot_api_unlock', $locks );
		clearstatcache();
	}
}

add_action( 'template_redirect', static fn () => gokq_lot_api_prefetch( GOKQ_LOT_API_MAIN ), 0 );

function &gokq_lot_api_memo(): array {
	static $memo = array();
	return $memo;
}

function gokq_lot_api_fetch( string $path, bool $force = false ): array {
	$memo = &gokq_lot_api_memo();
	if ( ! $force && isset( $memo[ $path ] ) ) {
		return $memo[ $path ];
	}
	$route = gokq_lot_api_route( $path );
	if ( null !== $route && ! gokq_lot_api_kept( $route[0] ) ) {
		return $memo[ $path ] = gokq_lot_api_derive( $route[0], $route[1] );
	}
	$file = gokq_lot_api_file( $path, $force );
	$data = '' !== $file ? json_decode( (string) file_get_contents( $file ), true ) : null;
	if ( is_array( $data ) && ! isset( $data['items'] ) && 'live.json' !== $path ) {
		$data['items'] = array();
	}
	return $memo[ $path ] = array(
		'data'  => is_array( $data ) ? $data : null,
		'stale' => '' !== $file && (int) ( gokq_lot_api_meta( $file )['fails'] ?? 0 ) > 1,
		'at'    => '' !== $file ? (int) filemtime( $file ) : 0,
	);
}

function gokq_lot_api_derive( string $kind, string $id ): array {
	$items = array();
	$stale = false;
	$at    = 0;
	$found = false;
	$games = array( 'mega645', 'power655' );
	$from  = 'province' === $kind ? ( in_array( $id, $games, true ) ? array( 'vietlott' ) : array( 'mn', 'mt' ) ) : array( 'mb', 'mt', 'mn' );
	foreach ( $from as $region ) {
		$got   = gokq_lot_api_fetch( 'region/' . $region . '.json' );
		$found = $found || null !== $got['data'];
		$stale = $stale || $got['stale'];
		$at    = max( $at, $got['at'] );
		foreach ( (array) ( $got['data']['items'] ?? array() ) as $raw ) {
			$day = (string) ( $raw['d'] ?? '' );
			if ( 'weekday' === $kind && ( $raw['w'] ?? '' ) === $id ) {
				$items[ $day ]['d']                  = $day;
				$items[ $day ]['w']                  = $id;
				$items[ $day ]['regions'][ $region ] = $raw;
			}
			if ( 'vietlott' === $region && ! empty( $raw[ $id ] ) ) {
				$items[ $day ] = (array) $raw[ $id ];
			}
			foreach ( 'province' === $kind ? (array) ( $raw['ps'] ?? array() ) : array() as $p ) {
				if ( ( $p['i'] ?? '' ) === $id ) {
					$items[ $day ] = array(
						'd' => $day,
						'w' => (string) ( $raw['w'] ?? '' ),
						'r' => $region,
						'g' => (array) ( $p['g'] ?? array() ),
					);
				}
			}
		}
	}
	krsort( $items );
	$data = array(
		'schema' => 'lottery',
		'type'   => $kind,
		'id'     => $id,
		'items'  => array_values( $items ),
	);
	return array(
		'data'  => $found && ( $items || 'weekday' === $kind ) ? $data : null,
		'stale' => $stale,
		'at'    => $at,
	);
}

function gokq_lot_api_get( string $path, bool $force = false ): ?array {
	return gokq_lot_api_fetch( $path, $force )['data'];
}

function gokq_lot_api_forget( string $prefix = '' ): void {
	$memo = &gokq_lot_api_memo();
	foreach ( array_keys( $memo ) as $path ) {
		if ( '' === $prefix || str_starts_with( $path, $prefix ) ) {
			unset( $memo[ $path ] );
		}
	}
}

add_action(
	'http_api_curl',
	static function ( $handle, $args, $url ) {
		if ( wp_parse_url( $url, PHP_URL_HOST ) === wp_parse_url( gokq_lot_api_base(), PHP_URL_HOST ) && defined( 'CURL_IPRESOLVE_V4' ) ) {
			curl_setopt( $handle, CURLOPT_IPRESOLVE, CURL_IPRESOLVE_V4 );
		}
	},
	10,
	3
);

function gokq_lot_api_files(): array {
	$root = gokq_lot_api_cache_dir();
	$out  = array();
	foreach ( new RecursiveIteratorIterator( new RecursiveDirectoryIterator( $root, FilesystemIterator::SKIP_DOTS ) ) as $f ) {
		if ( $f->isFile() ) {
			$out[ $f->getPathname() ] = array( $f->getMTime(), $f->getSize() );
		}
	}
	return $out;
}

function gokq_lot_api_flush(): int {
	$n = 0;
	foreach ( array_keys( gokq_lot_api_files() ) as $f ) {
		$n += (int) @unlink( $f );
	}
	return $n;
}

function gokq_lot_api_probe(): array {
	$known = get_transient( 'gokq_lot_api_probe' );
	if ( is_array( $known ) ) {
		return $known;
	}
	$res  = wp_safe_remote_get( gokq_lot_api_base() . 'live.json', array( 'timeout' => 8, 'redirection' => 0 ) );
	$code = is_wp_error( $res ) ? 0 : (int) wp_remote_retrieve_response_code( $res );
	$ok   = 200 === $code && is_array( json_decode( wp_remote_retrieve_body( $res ), true ) );
	$out  = array( $ok, $ok ? 'Kết nối tốt, nguồn trả về kết quả xổ số hợp lệ.' : 'Không đọc được (' . ( is_wp_error( $res ) ? $res->get_error_message() : 'HTTP ' . $code ) . ').' );
	set_transient( 'gokq_lot_api_probe', $out, 5 * MINUTE_IN_SECONDS );
	return $out;
}

add_filter( 'gokq_lot_admin_source', static fn() => array( 'url' => gokq_lot_api_base(), 'probe' => 'gokq_lot_api_probe', 'flush' => 'gokq_lot_api_flush' ) );

function gokq_lot_api_gc(): void {
	foreach ( (array) glob( dirname( gokq_lot_api_cache_dir() ) . '/{*__*,live.json*}', GLOB_BRACE ) as $old ) {
		@unlink( $old );
	}
	$root  = gokq_lot_api_cache_dir();
	$files = gokq_lot_api_files();
	foreach ( $files as $f => [ $mtime ] ) {
		$rel   = substr( $f, strlen( $root ) + 1 );
		$route = gokq_lot_api_route( preg_replace( '/\.meta\.json$/', '', $rel ) );
		$known = '.lock' === basename( $f ) || str_ends_with( $f, '.tmp' ) || ( str_starts_with( $rel, 'compiled/' ) && ! str_contains( basename( $f ), '.' ) && $mtime > time() - WEEK_IN_SECONDS ) || ( null !== $route && gokq_lot_api_kept( $route[0] ) );
		$meta  = str_ends_with( $f, '.json' ) && ! str_ends_with( $f, '.meta.json' ) ? gokq_lot_api_meta( $f ) : array();
		$used  = max( $mtime, (int) ( $meta['checked'] ?? 0 ) );
		if ( ! $known || ( str_ends_with( $f, '.tmp' ) && $mtime < time() - HOUR_IN_SECONDS ) || $used < time() - 30 * DAY_IN_SECONDS ) {
			@unlink( $f );
			unset( $files[ $f ] );
		}
	}
	foreach ( (array) glob( $root . '/*', GLOB_ONLYDIR ) as $dir ) {
		if ( ! array_diff( (array) scandir( $dir ), array( '.', '..' ) ) ) {
			@rmdir( $dir );
		}
	}
	uasort( $files, static fn( $a, $b ) => $a[0] <=> $b[0] );
	$total = array_sum( array_column( $files, 1 ) );
	foreach ( $files as $f => [ , $size ] ) {
		if ( $total <= GOKQ_LOT_API_CACHE_CAP ) {
			break;
		}
		if ( @unlink( $f ) ) {
			$total -= $size;
		}
	}
}
add_action( 'gokq_lot_api_gc', 'gokq_lot_api_gc' );

add_filter(
	'cron_schedules',
	static function ( $s ) {
		$s['gokq_lot_six_hours'] = array(
			'interval' => 6 * HOUR_IN_SECONDS,
			'display'  => 'Every 6 hours',
		);
		return $s;
	}
);

add_action(
	'after_switch_theme',
	static function () {
		add_action(
			'shutdown',
			static function () {
				if ( function_exists( 'fastcgi_finish_request' ) ) {
					fastcgi_finish_request();
				} elseif ( function_exists( 'litespeed_finish_request' ) ) {
					litespeed_finish_request();
				}
				ignore_user_abort( true );
				gokq_lot_api_prefetch( GOKQ_LOT_API_MAIN );
			},
			1000
		);
	}
);

add_action(
	'init',
	static function () {
		if ( gokq_is_active() && ! wp_next_scheduled( 'gokq_lot_api_gc' ) ) {
			wp_schedule_event( time() + HOUR_IN_SECONDS, 'gokq_lot_six_hours', 'gokq_lot_api_gc' );
		}
	}
);
