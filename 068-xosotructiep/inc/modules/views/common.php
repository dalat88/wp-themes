<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

const XTT_PER_PAGE = 7;

function xtt_view( array $route ): string {
	xtt_use_page( $route );
	switch ( $route['type'] ) {
		case 'home':
			return xtt_view_home();
		case 'trial':
			return xtt_view_trial();
		case 'region':
			if ( ! empty( $route['date'] ) ) {
				return xtt_view_region_date( $route['region'], $route['date'] );
			}
			if ( ! empty( $route['weekday'] ) ) {
				return xtt_view_region_weekday( $route['region'], $route['weekday'] );
			}
			return xtt_view_region( $route['region'] );
		case 'date':
			return xtt_view_date( $route['date'] );
		case 'province':
			return ! empty( $route['date'] )
				? xtt_view_province_date( $route['province'], $route['date'] )
				: xtt_view_province( $route['province'] );
		case 'vietlott':
			if ( '' === $route['game'] ) {
				return xtt_view_vietlott_hub();
			}
			if ( ! empty( $route['ky'] ) ) {
				return xtt_view_vietlott_ky( $route['game'], $route['ky'] );
			}
			return ! empty( $route['date'] )
				? xtt_view_vietlott_date( $route['game'], $route['date'] )
				: xtt_view_vietlott( $route['game'] );
		case 'stats':
			return 'hub' === $route['stat'] ? xtt_view_stats_hub() : xtt_view_stats( $route['stat'], $route['target'] );
		case 'check':
			return xtt_view_check();
		case 'schedule':
			return xtt_view_schedule();
		case 'print':
			return xtt_view_print();
		case 'dream':
			return xtt_view_dream();
		case 'book':
			return xtt_view_book();
		case '404':
			return xtt_view_404();
	}
	return '';
}

function xtt_seo_from_copy( array $copy, array $extra = array() ): void {
	if ( ! empty( $GLOBALS['xtt_page'] ) ) {
		$copy = xtt_page_copy( $GLOBALS['xtt_page']['case'], $copy, '' );
	}
	$GLOBALS['xtt_lead'] = (string) ( $copy['lead'] ?? '' );
	xtt_seo_set(
		array_merge(
			array(
				'title' => $copy['title'],
				'desc'  => $copy['desc'],
			),
			$extra
		)
	);
}

function xtt_region_order(): array {
	$m = xtt_minutes_now();
	if ( $m >= 960 && $m < 1020 ) {
		return array( 'mn', 'mb', 'mt' );
	}
	if ( $m >= 1020 && $m < 1080 ) {
		return array( 'mt', 'mn', 'mb' );
	}
	return array( 'mb', 'mt', 'mn' );
}

function xtt_draw_summary( ?array $draw, string $label ): string {
	if ( ! $draw ) {
		return $label . ': chưa có kết quả. Xem lịch mở thưởng, kết quả các kỳ gần nhất và thống kê lô tô.';
	}
	$parts = array();
	foreach ( $draw['ps'] as $slug => $prizes ) {
		$sp = xtt_column_special( $prizes );
		if ( '' !== $sp ) {
			$parts[] = ( 'mb' === $draw['region'] ? '' : xtt_t_province( (string) $slug ) . ' ' ) . $sp;
		}
	}
	return 'Kết quả ' . $label . ': giải đặc biệt ' . ( $parts ? implode( ', ', $parts ) : 'đang cập nhật' ) . '. Đầy đủ các giải, bảng lô tô đầu đuôi và thống kê.';
}

function xtt_waiting_draw( string $region, string $date ): array {
	$slugs = xtt_schedule( $region, xtt_date_weekday( $date ) );
	return array(
		'd'      => $date,
		'w'      => xtt_date_weekday( $date ),
		'region' => $region,
		'state'  => 'waiting',
		'ps'     => array_fill_keys( 'mb' === $region ? array_slice( $slugs, 0, 1 ) : $slugs, array() ),
	);
}

function xtt_waiting_board( string $region, string $date, array $opts = array() ): string {
	$draw = xtt_waiting_draw( $region, $date );
	if ( empty( $draw['ps'] ) ) {
		return '';
	}
	return xtt_board( $draw, $opts ?: array( 'id' => 'xtt-kq-' . $region, 'latest' => true ) );
}

function xtt_live_mode( string $region ): bool {
	return ! empty( xtt_schedule( $region, xtt_date_weekday( xtt_today() ) ) )
		&& xtt_minutes_now() >= xtt_hm( xtt_regions()[ $region ]['start'] ) - 15;
}

function xtt_current_board( string $region, array $opts, string $single = '' ): array {
	$today = xtt_today();
	$opts += array( 'latest' => true );
	if ( '' !== $single ) {
		$opts['single'] = $single;
	}
	$drawing = '' === $single || 'mb' === $region || in_array( $single, xtt_schedule( $region, xtt_date_weekday( $today ) ), true );
	if ( ! $drawing ) {
		$opts['latest'] = false;
	}
	$live = $drawing && xtt_live_mode( $region );
	if ( $live ) {
		$draw = xtt_region_draw_on( $region, $today );
		if ( $draw && ( '' === $single || isset( $draw['ps'][ $single ] ) || 'mb' === $region ) ) {
			return array( xtt_board( $draw, $opts ), $today );
		}
		return array( xtt_waiting_board( $region, $today, $opts ), $today );
	}
	$draw = ( '' !== $single ? xtt_province_draws( $single ) : xtt_region_draws( $region, 1 ) )[0] ?? null;
	return $draw ? array( xtt_board( $draw, $opts ), (string) $draw['d'] ) : array( '', '' );
}

