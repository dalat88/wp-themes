<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

const DVS_PER_PAGE = 7;

function dvs_view( array $route ): string {
	dvs_use_page( $route );
	switch ( $route['type'] ) {
		case 'home':
			return dvs_view_home();
		case 'trial':
			return dvs_view_trial();
		case 'region':
			if ( ! empty( $route['date'] ) ) {
				return dvs_view_region_date( $route['region'], $route['date'] );
			}
			if ( ! empty( $route['weekday'] ) ) {
				return dvs_view_region_weekday( $route['region'], $route['weekday'] );
			}
			return dvs_view_region( $route['region'] );
		case 'date':
			return dvs_view_date( $route['date'] );
		case 'province':
			return ! empty( $route['date'] )
				? dvs_view_province_date( $route['province'], $route['date'] )
				: dvs_view_province( $route['province'] );
		case 'vietlott':
			if ( '' === $route['game'] ) {
				return dvs_view_vietlott_hub();
			}
			if ( ! empty( $route['ky'] ) ) {
				return dvs_view_vietlott_ky( $route['game'], $route['ky'] );
			}
			return ! empty( $route['date'] )
				? dvs_view_vietlott_date( $route['game'], $route['date'] )
				: dvs_view_vietlott( $route['game'] );
		case 'stats':
			return 'hub' === $route['stat'] ? dvs_view_stats_hub() : dvs_view_stats( $route['stat'], $route['target'] );
		case 'check':
			return dvs_view_check();
		case 'schedule':
			return dvs_view_schedule();
		case 'print':
			return dvs_view_print();
		case 'dream':
			return dvs_view_dream();
		case 'book':
			return dvs_view_book();
		case '404':
			return dvs_view_404();
	}
	return '';
}

function dvs_seo_from_copy( array $copy, array $extra = array() ): void {
	if ( ! empty( $GLOBALS['dvs_page'] ) ) {
		$copy = dvs_page_copy( $GLOBALS['dvs_page']['case'], $copy, '' );
	}
	$GLOBALS['dvs_lead'] = (string) ( $copy['lead'] ?? '' );
	dvs_seo_set(
		array_merge(
			array(
				'title' => $copy['title'],
				'desc'  => $copy['desc'],
			),
			$extra
		)
	);
}

function dvs_region_order(): array {
	$m = dvs_minutes_now();
	if ( $m >= 960 && $m < 1020 ) {
		return array( 'mn', 'mb', 'mt' );
	}
	if ( $m >= 1020 && $m < 1080 ) {
		return array( 'mt', 'mn', 'mb' );
	}
	return array( 'mb', 'mt', 'mn' );
}

function dvs_draw_summary( ?array $draw, string $label ): string {
	if ( ! $draw ) {
		return $label . ': chưa có kết quả. Xem lịch mở thưởng, kết quả các kỳ gần nhất và thống kê lô tô.';
	}
	$parts = array();
	foreach ( $draw['ps'] as $slug => $prizes ) {
		$sp = dvs_column_special( $prizes );
		if ( '' !== $sp ) {
			$parts[] = ( 'mb' === $draw['region'] ? '' : dvs_t_province( (string) $slug ) . ' ' ) . $sp;
		}
	}
	return 'Kết quả ' . $label . ': giải đặc biệt ' . ( $parts ? implode( ', ', $parts ) : 'đang cập nhật' ) . '. Đầy đủ các giải, bảng lô tô đầu đuôi và thống kê.';
}

function dvs_waiting_draw( string $region, string $date ): array {
	$slugs = dvs_schedule( $region, dvs_date_weekday( $date ) );
	return array(
		'd'      => $date,
		'w'      => dvs_date_weekday( $date ),
		'region' => $region,
		'state'  => 'waiting',
		'ps'     => array_fill_keys( 'mb' === $region ? array_slice( $slugs, 0, 1 ) : $slugs, array() ),
	);
}

function dvs_waiting_board( string $region, string $date, array $opts = array() ): string {
	$draw = dvs_waiting_draw( $region, $date );
	if ( empty( $draw['ps'] ) ) {
		return '';
	}
	return dvs_board( $draw, $opts ?: array( 'id' => 'dvs-kq-' . $region, 'latest' => true ) );
}

function dvs_live_mode( string $region ): bool {
	return ! empty( dvs_schedule( $region, dvs_date_weekday( dvs_today() ) ) )
		&& dvs_minutes_now() >= dvs_hm( dvs_regions()[ $region ]['start'] ) - 15;
}

function dvs_current_board( string $region, array $opts, string $single = '' ): array {
	$today = dvs_today();
	$opts += array( 'latest' => true );
	if ( '' !== $single ) {
		$opts['single'] = $single;
	}
	$drawing = '' === $single || 'mb' === $region || in_array( $single, dvs_schedule( $region, dvs_date_weekday( $today ) ), true );
	if ( ! $drawing ) {
		$opts['latest'] = false;
	}
	$live = $drawing && dvs_live_mode( $region );
	if ( $live ) {
		$draw = dvs_region_draw_on( $region, $today );
		if ( $draw && ( '' === $single || isset( $draw['ps'][ $single ] ) || 'mb' === $region ) ) {
			return array( dvs_board( $draw, $opts ), $today );
		}
		return array( dvs_waiting_board( $region, $today, $opts ), $today );
	}
	$draw = ( '' !== $single ? dvs_province_draws( $single ) : dvs_region_draws( $region, 1 ) )[0] ?? null;
	return $draw ? array( dvs_board( $draw, $opts ), (string) $draw['d'] ) : array( '', '' );
}

