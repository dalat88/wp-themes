<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

const SKT_PER_PAGE = 7;

function skt_view( array $route ): string {
	skt_use_page( $route );
	switch ( $route['type'] ) {
		case 'home':
			return skt_view_home();
		case 'trial':
			return skt_view_trial();
		case 'region':
			if ( ! empty( $route['date'] ) ) {
				return skt_view_region_date( $route['region'], $route['date'] );
			}
			if ( ! empty( $route['weekday'] ) ) {
				return skt_view_region_weekday( $route['region'], $route['weekday'] );
			}
			return skt_view_region( $route['region'] );
		case 'date':
			return skt_view_date( $route['date'] );
		case 'province':
			return ! empty( $route['date'] )
				? skt_view_province_date( $route['province'], $route['date'] )
				: skt_view_province( $route['province'] );
		case 'vietlott':
			if ( '' === $route['game'] ) {
				return skt_view_vietlott_hub();
			}
			if ( ! empty( $route['ky'] ) ) {
				return skt_view_vietlott_ky( $route['game'], $route['ky'] );
			}
			return ! empty( $route['date'] )
				? skt_view_vietlott_date( $route['game'], $route['date'] )
				: skt_view_vietlott( $route['game'] );
		case 'stats':
			return 'hub' === $route['stat'] ? skt_view_stats_hub() : skt_view_stats( $route['stat'], $route['target'] );
		case 'check':
			return skt_view_check();
		case 'schedule':
			return skt_view_schedule();
		case 'print':
			return skt_view_print();
		case 'dream':
			return skt_view_dream();
		case 'book':
			return skt_view_book();
		case '404':
			return skt_view_404();
	}
	return '';
}

function skt_seo_from_copy( array $copy, array $extra = array() ): void {
	if ( ! empty( $GLOBALS['skt_page'] ) ) {
		$copy = skt_page_copy( $GLOBALS['skt_page']['case'], $copy, '' );
	}
	$GLOBALS['skt_lead'] = (string) ( $copy['lead'] ?? '' );
	skt_seo_set(
		array_merge(
			array(
				'title' => $copy['title'],
				'desc'  => $copy['desc'],
			),
			$extra
		)
	);
}

function skt_region_order(): array {
	$m = skt_minutes_now();
	if ( $m >= 960 && $m < 1020 ) {
		return array( 'mn', 'mb', 'mt' );
	}
	if ( $m >= 1020 && $m < 1080 ) {
		return array( 'mt', 'mn', 'mb' );
	}
	return array( 'mb', 'mt', 'mn' );
}

function skt_draw_summary( ?array $draw, string $label ): string {
	if ( ! $draw ) {
		return $label . ': chưa có kết quả. Xem lịch mở thưởng, kết quả các kỳ gần nhất và thống kê lô tô.';
	}
	$parts = array();
	foreach ( $draw['ps'] as $slug => $prizes ) {
		$sp = skt_column_special( $prizes );
		if ( '' !== $sp ) {
			$parts[] = ( 'mb' === $draw['region'] ? '' : skt_t_province( (string) $slug ) . ' ' ) . $sp;
		}
	}
	return 'Kết quả ' . $label . ': giải đặc biệt ' . ( $parts ? implode( ', ', $parts ) : 'đang cập nhật' ) . '. Đầy đủ các giải, bảng lô tô đầu đuôi và thống kê.';
}

function skt_waiting_draw( string $region, string $date ): array {
	$slugs = skt_schedule( $region, skt_date_weekday( $date ) );
	return array(
		'd'      => $date,
		'w'      => skt_date_weekday( $date ),
		'region' => $region,
		'state'  => 'waiting',
		'ps'     => array_fill_keys( 'mb' === $region ? array_slice( $slugs, 0, 1 ) : $slugs, array() ),
	);
}

function skt_waiting_board( string $region, string $date, array $opts = array() ): string {
	$draw = skt_waiting_draw( $region, $date );
	if ( empty( $draw['ps'] ) ) {
		return '';
	}
	return skt_board( $draw, $opts ?: array( 'id' => 'skt-kq-' . $region, 'latest' => true ) );
}

function skt_live_mode( string $region ): bool {
	return ! empty( skt_schedule( $region, skt_date_weekday( skt_today() ) ) )
		&& skt_minutes_now() >= skt_hm( skt_regions()[ $region ]['start'] ) - 15;
}

function skt_current_board( string $region, array $opts, string $single = '' ): array {
	$today = skt_today();
	$opts += array( 'latest' => true );
	if ( '' !== $single ) {
		$opts['single'] = $single;
	}
	$drawing = '' === $single || 'mb' === $region || in_array( $single, skt_schedule( $region, skt_date_weekday( $today ) ), true );
	if ( ! $drawing ) {
		$opts['latest'] = false;
	}
	$live = $drawing && skt_live_mode( $region );
	if ( $live ) {
		$draw = skt_region_draw_on( $region, $today );
		if ( $draw && ( '' === $single || isset( $draw['ps'][ $single ] ) || 'mb' === $region ) ) {
			return array( skt_board( $draw, $opts ), $today );
		}
		return array( skt_waiting_board( $region, $today, $opts ), $today );
	}
	$draw = ( '' !== $single ? skt_province_draws( $single ) : skt_region_draws( $region, 1 ) )[0] ?? null;
	return $draw ? array( skt_board( $draw, $opts ), (string) $draw['d'] ) : array( '', '' );
}

