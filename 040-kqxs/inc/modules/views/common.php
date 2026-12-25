<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

const KQX_PER_PAGE = 7;

function kqx_view( array $route ): string {
	kqx_use_page( $route );
	switch ( $route['type'] ) {
		case 'home':
			return kqx_view_home();
		case 'trial':
			return kqx_view_trial();
		case 'region':
			if ( ! empty( $route['date'] ) ) {
				return kqx_view_region_date( $route['region'], $route['date'] );
			}
			if ( ! empty( $route['weekday'] ) ) {
				return kqx_view_region_weekday( $route['region'], $route['weekday'] );
			}
			return kqx_view_region( $route['region'] );
		case 'date':
			return kqx_view_date( $route['date'] );
		case 'province':
			return ! empty( $route['date'] )
				? kqx_view_province_date( $route['province'], $route['date'] )
				: kqx_view_province( $route['province'] );
		case 'vietlott':
			if ( '' === $route['game'] ) {
				return kqx_view_vietlott_hub();
			}
			if ( ! empty( $route['ky'] ) ) {
				return kqx_view_vietlott_ky( $route['game'], $route['ky'] );
			}
			return ! empty( $route['date'] )
				? kqx_view_vietlott_date( $route['game'], $route['date'] )
				: kqx_view_vietlott( $route['game'] );
		case 'stats':
			return 'hub' === $route['stat'] ? kqx_view_stats_hub() : kqx_view_stats( $route['stat'], $route['target'] );
		case 'check':
			return kqx_view_check();
		case 'schedule':
			return kqx_view_schedule();
		case 'print':
			return kqx_view_print();
		case 'dream':
			return kqx_view_dream();
		case 'book':
			return kqx_view_book();
		case '404':
			return kqx_view_404();
	}
	return '';
}

function kqx_seo_from_copy( array $copy, array $extra = array() ): void {
	if ( ! empty( $GLOBALS['kqx_page'] ) ) {
		$copy = kqx_page_copy( $GLOBALS['kqx_page']['case'], $copy, '' );
	}
	$GLOBALS['kqx_lead'] = (string) ( $copy['lead'] ?? '' );
	kqx_seo_set(
		array_merge(
			array(
				'title' => $copy['title'],
				'desc'  => $copy['desc'],
			),
			$extra
		)
	);
}

function kqx_region_order(): array {
	$m = kqx_minutes_now();
	if ( $m >= 960 && $m < 1020 ) {
		return array( 'mn', 'mb', 'mt' );
	}
	if ( $m >= 1020 && $m < 1080 ) {
		return array( 'mt', 'mn', 'mb' );
	}
	return array( 'mb', 'mt', 'mn' );
}

function kqx_draw_summary( ?array $draw, string $label ): string {
	if ( ! $draw ) {
		return $label . ': chưa có kết quả. Xem lịch mở thưởng, kết quả các kỳ gần nhất và thống kê lô tô.';
	}
	$parts = array();
	foreach ( $draw['ps'] as $slug => $prizes ) {
		$sp = kqx_column_special( $prizes );
		if ( '' !== $sp ) {
			$parts[] = ( 'mb' === $draw['region'] ? '' : kqx_t_province( (string) $slug ) . ' ' ) . $sp;
		}
	}
	return 'Kết quả ' . $label . ': giải đặc biệt ' . ( $parts ? implode( ', ', $parts ) : 'đang cập nhật' ) . '. Đầy đủ các giải, bảng lô tô đầu đuôi và thống kê.';
}

function kqx_waiting_draw( string $region, string $date ): array {
	$slugs = kqx_schedule( $region, kqx_date_weekday( $date ) );
	return array(
		'd'      => $date,
		'w'      => kqx_date_weekday( $date ),
		'region' => $region,
		'state'  => 'waiting',
		'ps'     => array_fill_keys( 'mb' === $region ? array_slice( $slugs, 0, 1 ) : $slugs, array() ),
	);
}

function kqx_waiting_board( string $region, string $date, array $opts = array() ): string {
	$draw = kqx_waiting_draw( $region, $date );
	if ( empty( $draw['ps'] ) ) {
		return '';
	}
	return kqx_board( $draw, $opts ?: array( 'id' => 'kqx-kq-' . $region, 'latest' => true ) );
}

function kqx_live_mode( string $region ): bool {
	return ! empty( kqx_schedule( $region, kqx_date_weekday( kqx_today() ) ) )
		&& kqx_minutes_now() >= kqx_hm( kqx_regions()[ $region ]['start'] ) - 15;
}

function kqx_current_board( string $region, array $opts, string $single = '' ): array {
	$today = kqx_today();
	$opts += array( 'latest' => true );
	if ( '' !== $single ) {
		$opts['single'] = $single;
	}
	$drawing = '' === $single || 'mb' === $region || in_array( $single, kqx_schedule( $region, kqx_date_weekday( $today ) ), true );
	if ( ! $drawing ) {
		$opts['latest'] = false;
	}
	$live = $drawing && kqx_live_mode( $region );
	if ( $live ) {
		$draw = kqx_region_draw_on( $region, $today );
		if ( $draw && ( '' === $single || isset( $draw['ps'][ $single ] ) || 'mb' === $region ) ) {
			return array( kqx_board( $draw, $opts ), $today );
		}
		return array( kqx_waiting_board( $region, $today, $opts ), $today );
	}
	$draw = ( '' !== $single ? kqx_province_draws( $single ) : kqx_region_draws( $region, 1 ) )[0] ?? null;
	return $draw ? array( kqx_board( $draw, $opts ), (string) $draw['d'] ) : array( '', '' );
}

function kqx_region_jump_tabs( bool $vietlott = true ): string {
	$items = array();
	foreach ( kqx_region_order() as $r ) {
		$items[ $r ] = array( kqx_t_code( $r ), '#kqx-kq-' . $r );
	}
	if ( $vietlott ) {
		$items['vl'] = array( 'Vietlott', '#kqx-kq-vl' );
	}
	return kqx_tabs( $items, '', 'Chuyển nhanh' );
}
