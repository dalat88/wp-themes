<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

const TKX_PER_PAGE = 7;

function tkx_view( array $route ): string {
	tkx_use_page( $route );
	switch ( $route['type'] ) {
		case 'home':
			return tkx_view_home();
		case 'trial':
			return tkx_view_trial();
		case 'region':
			if ( ! empty( $route['date'] ) ) {
				return tkx_view_region_date( $route['region'], $route['date'] );
			}
			if ( ! empty( $route['weekday'] ) ) {
				return tkx_view_region_weekday( $route['region'], $route['weekday'] );
			}
			return tkx_view_region( $route['region'] );
		case 'date':
			return tkx_view_date( $route['date'] );
		case 'province':
			return ! empty( $route['date'] )
				? tkx_view_province_date( $route['province'], $route['date'] )
				: tkx_view_province( $route['province'] );
		case 'vietlott':
			if ( '' === $route['game'] ) {
				return tkx_view_vietlott_hub();
			}
			if ( ! empty( $route['ky'] ) ) {
				return tkx_view_vietlott_ky( $route['game'], $route['ky'] );
			}
			return ! empty( $route['date'] )
				? tkx_view_vietlott_date( $route['game'], $route['date'] )
				: tkx_view_vietlott( $route['game'] );
		case 'stats':
			return 'hub' === $route['stat'] ? tkx_view_stats_hub() : tkx_view_stats( $route['stat'], $route['target'] );
		case 'check':
			return tkx_view_check();
		case 'schedule':
			return tkx_view_schedule();
		case 'print':
			return tkx_view_print();
		case 'dream':
			return tkx_view_dream();
		case 'book':
			return tkx_view_book();
		case '404':
			return tkx_view_404();
	}
	return '';
}

function tkx_seo_from_copy( array $copy, array $extra = array() ): void {
	if ( ! empty( $GLOBALS['tkx_page'] ) ) {
		$copy = tkx_page_copy( $GLOBALS['tkx_page']['case'], $copy, '' );
	}
	$GLOBALS['tkx_lead'] = (string) ( $copy['lead'] ?? '' );
	tkx_seo_set(
		array_merge(
			array(
				'title' => $copy['title'],
				'desc'  => $copy['desc'],
			),
			$extra
		)
	);
}

function tkx_region_order(): array {
	$m = tkx_minutes_now();
	if ( $m >= 960 && $m < 1020 ) {
		return array( 'mn', 'mb', 'mt' );
	}
	if ( $m >= 1020 && $m < 1080 ) {
		return array( 'mt', 'mn', 'mb' );
	}
	return array( 'mb', 'mt', 'mn' );
}

function tkx_draw_summary( ?array $draw, string $label ): string {
	if ( ! $draw ) {
		return $label . ': chưa có kết quả. Xem lịch mở thưởng, kết quả các kỳ gần nhất và thống kê lô tô.';
	}
	$parts = array();
	foreach ( $draw['ps'] as $slug => $prizes ) {
		$sp = tkx_column_special( $prizes );
		if ( '' !== $sp ) {
			$parts[] = ( 'mb' === $draw['region'] ? '' : tkx_t_province( (string) $slug ) . ' ' ) . $sp;
		}
	}
	return 'Kết quả ' . $label . ': giải đặc biệt ' . ( $parts ? implode( ', ', $parts ) : 'đang cập nhật' ) . '. Đầy đủ các giải, bảng lô tô đầu đuôi và thống kê.';
}

function tkx_waiting_draw( string $region, string $date ): array {
	$slugs = tkx_schedule( $region, tkx_date_weekday( $date ) );
	return array(
		'd'      => $date,
		'w'      => tkx_date_weekday( $date ),
		'region' => $region,
		'state'  => 'waiting',
		'ps'     => array_fill_keys( 'mb' === $region ? array_slice( $slugs, 0, 1 ) : $slugs, array() ),
	);
}

function tkx_waiting_board( string $region, string $date, array $opts = array() ): string {
	$draw = tkx_waiting_draw( $region, $date );
	if ( empty( $draw['ps'] ) ) {
		return '';
	}
	return tkx_board( $draw, $opts ?: array( 'id' => 'tkx-kq-' . $region, 'latest' => true ) );
}

function tkx_live_mode( string $region ): bool {
	return ! empty( tkx_schedule( $region, tkx_date_weekday( tkx_today() ) ) )
		&& tkx_minutes_now() >= tkx_hm( tkx_regions()[ $region ]['start'] ) - 15;
}

function tkx_current_board( string $region, array $opts, string $single = '' ): array {
	$today = tkx_today();
	$opts += array( 'latest' => true );
	if ( '' !== $single ) {
		$opts['single'] = $single;
	}
	$drawing = '' === $single || 'mb' === $region || in_array( $single, tkx_schedule( $region, tkx_date_weekday( $today ) ), true );
	if ( ! $drawing ) {
		$opts['latest'] = false;
	}
	$live = $drawing && tkx_live_mode( $region );
	if ( $live ) {
		$draw = tkx_region_draw_on( $region, $today );
		if ( $draw && ( '' === $single || isset( $draw['ps'][ $single ] ) || 'mb' === $region ) ) {
			return array( tkx_board( $draw, $opts ), $today );
		}
		return array( tkx_waiting_board( $region, $today, $opts ), $today );
	}
	$draw = ( '' !== $single ? tkx_province_draws( $single ) : tkx_region_draws( $region, 1 ) )[0] ?? null;
	return $draw ? array( tkx_board( $draw, $opts ), (string) $draw['d'] ) : array( '', '' );
}

