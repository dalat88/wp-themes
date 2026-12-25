<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

const XS_PER_PAGE = 7;

function xs_view( array $route ): string {
	xs_use_page( $route );
	switch ( $route['type'] ) {
		case 'home':
			return xs_view_home();
		case 'trial':
			return xs_view_trial();
		case 'region':
			if ( ! empty( $route['date'] ) ) {
				return xs_view_region_date( $route['region'], $route['date'] );
			}
			if ( ! empty( $route['weekday'] ) ) {
				return xs_view_region_weekday( $route['region'], $route['weekday'] );
			}
			return xs_view_region( $route['region'] );
		case 'date':
			return xs_view_date( $route['date'] );
		case 'province':
			return ! empty( $route['date'] )
				? xs_view_province_date( $route['province'], $route['date'] )
				: xs_view_province( $route['province'] );
		case 'vietlott':
			if ( '' === $route['game'] ) {
				return xs_view_vietlott_hub();
			}
			if ( ! empty( $route['ky'] ) ) {
				return xs_view_vietlott_ky( $route['game'], $route['ky'] );
			}
			return ! empty( $route['date'] )
				? xs_view_vietlott_date( $route['game'], $route['date'] )
				: xs_view_vietlott( $route['game'] );
		case 'stats':
			return 'hub' === $route['stat'] ? xs_view_stats_hub() : xs_view_stats( $route['stat'], $route['target'] );
		case 'check':
			return xs_view_check();
		case 'schedule':
			return xs_view_schedule();
		case 'print':
			return xs_view_print();
		case 'dream':
			return xs_view_dream();
		case 'book':
			return xs_view_book();
		case '404':
			return xs_view_404();
	}
	return '';
}

function xs_seo_from_copy( array $copy, array $extra = array() ): void {
	if ( ! empty( $GLOBALS['xs_page'] ) ) {
		$copy = xs_page_copy( $GLOBALS['xs_page']['case'], $copy, '' );
	}
	$GLOBALS['xs_lead'] = (string) ( $copy['lead'] ?? '' );
	xs_seo_set(
		array_merge(
			array(
				'title' => $copy['title'],
				'desc'  => $copy['desc'],
			),
			$extra
		)
	);
}

function xs_region_order(): array {
	$m = xs_minutes_now();
	if ( $m >= 960 && $m < 1020 ) {
		return array( 'mn', 'mb', 'mt' );
	}
	if ( $m >= 1020 && $m < 1080 ) {
		return array( 'mt', 'mn', 'mb' );
	}
	return array( 'mb', 'mt', 'mn' );
}

function xs_draw_summary( ?array $draw, string $label ): string {
	if ( ! $draw ) {
		return $label . ': chưa có kết quả. Xem lịch mở thưởng, kết quả các kỳ gần nhất và thống kê lô tô.';
	}
	$parts = array();
	foreach ( $draw['ps'] as $slug => $prizes ) {
		$sp = xs_column_special( $prizes );
		if ( '' !== $sp ) {
			$parts[] = ( 'mb' === $draw['region'] ? '' : xs_t_province( (string) $slug ) . ' ' ) . $sp;
		}
	}
	return 'Kết quả ' . $label . ': giải đặc biệt ' . ( $parts ? implode( ', ', $parts ) : 'đang cập nhật' ) . '. Đầy đủ các giải, bảng lô tô đầu đuôi và thống kê.';
}

function xs_waiting_draw( string $region, string $date ): array {
	$slugs = xs_schedule( $region, xs_date_weekday( $date ) );
	return array(
		'd'      => $date,
		'w'      => xs_date_weekday( $date ),
		'region' => $region,
		'state'  => 'waiting',
		'ps'     => array_fill_keys( 'mb' === $region ? array_slice( $slugs, 0, 1 ) : $slugs, array() ),
	);
}

function xs_waiting_board( string $region, string $date, array $opts = array() ): string {
	$draw = xs_waiting_draw( $region, $date );
	if ( empty( $draw['ps'] ) ) {
		return '';
	}
	return xs_board( $draw, $opts ?: array( 'id' => 'xs-kq-' . $region, 'latest' => true ) );
}

function xs_live_mode( string $region ): bool {
	return ! empty( xs_schedule( $region, xs_date_weekday( xs_today() ) ) )
		&& xs_minutes_now() >= xs_hm( xs_regions()[ $region ]['start'] ) - 15;
}

function xs_current_board( string $region, array $opts, string $single = '' ): array {
	$today = xs_today();
	$opts += array( 'latest' => true );
	if ( '' !== $single ) {
		$opts['single'] = $single;
	}
	$drawing = '' === $single || 'mb' === $region || in_array( $single, xs_schedule( $region, xs_date_weekday( $today ) ), true );
	if ( ! $drawing ) {
		$opts['latest'] = false;
	}
	$live = $drawing && xs_live_mode( $region );
	if ( $live ) {
		$draw = xs_region_draw_on( $region, $today );
		if ( $draw && ( '' === $single || isset( $draw['ps'][ $single ] ) || 'mb' === $region ) ) {
			return array( xs_board( $draw, $opts ), $today );
		}
		return array( xs_waiting_board( $region, $today, $opts ), $today );
	}
	$draw = ( '' !== $single ? xs_province_draws( $single ) : xs_region_draws( $region, 1 ) )[0] ?? null;
	return $draw ? array( xs_board( $draw, $opts ), (string) $draw['d'] ) : array( '', '' );
}

function xs_region_jump_tabs( bool $vietlott = true ): string {
	$items = array();
	foreach ( xs_region_order() as $r ) {
		$items[ $r ] = array( xs_t_code( $r ), '#xs-kq-' . $r );
	}
	if ( $vietlott ) {
		$items['vl'] = array( 'Vietlott', '#xs-kq-vl' );
	}
	return xs_tabs( $items, '', 'Chuyển nhanh' );
}
