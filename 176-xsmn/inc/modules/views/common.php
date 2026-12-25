<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

const SMN_PER_PAGE = 7;

function smn_view( array $route ): string {
	smn_use_page( $route );
	switch ( $route['type'] ) {
		case 'home':
			return smn_view_home();
		case 'trial':
			return smn_view_trial();
		case 'region':
			if ( ! empty( $route['date'] ) ) {
				return smn_view_region_date( $route['region'], $route['date'] );
			}
			if ( ! empty( $route['weekday'] ) ) {
				return smn_view_region_weekday( $route['region'], $route['weekday'] );
			}
			return smn_view_region( $route['region'] );
		case 'date':
			return smn_view_date( $route['date'] );
		case 'province':
			return ! empty( $route['date'] )
				? smn_view_province_date( $route['province'], $route['date'] )
				: smn_view_province( $route['province'] );
		case 'vietlott':
			if ( '' === $route['game'] ) {
				return smn_view_vietlott_hub();
			}
			if ( ! empty( $route['ky'] ) ) {
				return smn_view_vietlott_ky( $route['game'], $route['ky'] );
			}
			return ! empty( $route['date'] )
				? smn_view_vietlott_date( $route['game'], $route['date'] )
				: smn_view_vietlott( $route['game'] );
		case 'stats':
			return 'hub' === $route['stat'] ? smn_view_stats_hub() : smn_view_stats( $route['stat'], $route['target'] );
		case 'check':
			return smn_view_check();
		case 'schedule':
			return smn_view_schedule();
		case 'print':
			return smn_view_print();
		case 'dream':
			return smn_view_dream();
		case 'book':
			return smn_view_book();
		case '404':
			return smn_view_404();
	}
	return '';
}

function smn_seo_from_copy( array $copy, array $extra = array() ): void {
	if ( ! empty( $GLOBALS['smn_page'] ) ) {
		$copy = smn_page_copy( $GLOBALS['smn_page']['case'], $copy, '' );
	}
	$GLOBALS['smn_lead'] = (string) ( $copy['lead'] ?? '' );
	smn_seo_set(
		array_merge(
			array(
				'title' => $copy['title'],
				'desc'  => $copy['desc'],
			),
			$extra
		)
	);
}

function smn_region_order(): array {
	$m = smn_minutes_now();
	if ( $m >= 960 && $m < 1020 ) {
		return array( 'mn', 'mb', 'mt' );
	}
	if ( $m >= 1020 && $m < 1080 ) {
		return array( 'mt', 'mn', 'mb' );
	}
	return array( 'mb', 'mt', 'mn' );
}

function smn_draw_summary( ?array $draw, string $label ): string {
	if ( ! $draw ) {
		return $label . ': chưa có kết quả. Xem lịch mở thưởng, kết quả các kỳ gần nhất và thống kê lô tô.';
	}
	$parts = array();
	foreach ( $draw['ps'] as $slug => $prizes ) {
		$sp = smn_column_special( $prizes );
		if ( '' !== $sp ) {
			$parts[] = ( 'mb' === $draw['region'] ? '' : smn_t_province( (string) $slug ) . ' ' ) . $sp;
		}
	}
	return 'Kết quả ' . $label . ': giải đặc biệt ' . ( $parts ? implode( ', ', $parts ) : 'đang cập nhật' ) . '. Đầy đủ các giải, bảng lô tô đầu đuôi và thống kê.';
}

function smn_waiting_draw( string $region, string $date ): array {
	$slugs = smn_schedule( $region, smn_date_weekday( $date ) );
	return array(
		'd'      => $date,
		'w'      => smn_date_weekday( $date ),
		'region' => $region,
		'state'  => 'waiting',
		'ps'     => array_fill_keys( 'mb' === $region ? array_slice( $slugs, 0, 1 ) : $slugs, array() ),
	);
}

function smn_waiting_board( string $region, string $date, array $opts = array() ): string {
	$draw = smn_waiting_draw( $region, $date );
	if ( empty( $draw['ps'] ) ) {
		return '';
	}
	return smn_board( $draw, $opts ?: array( 'id' => 'smn-kq-' . $region, 'latest' => true ) );
}

function smn_live_mode( string $region ): bool {
	return ! empty( smn_schedule( $region, smn_date_weekday( smn_today() ) ) )
		&& smn_minutes_now() >= smn_hm( smn_regions()[ $region ]['start'] ) - 15;
}

function smn_current_board( string $region, array $opts, string $single = '' ): array {
	$today = smn_today();
	$opts += array( 'latest' => true );
	if ( '' !== $single ) {
		$opts['single'] = $single;
	}
	$drawing = '' === $single || 'mb' === $region || in_array( $single, smn_schedule( $region, smn_date_weekday( $today ) ), true );
	if ( ! $drawing ) {
		$opts['latest'] = false;
	}
	$live = $drawing && smn_live_mode( $region );
	if ( $live ) {
		$draw = smn_region_draw_on( $region, $today );
		if ( $draw && ( '' === $single || isset( $draw['ps'][ $single ] ) || 'mb' === $region ) ) {
			return array( smn_board( $draw, $opts ), $today );
		}
		return array( smn_waiting_board( $region, $today, $opts ), $today );
	}
	$draw = ( '' !== $single ? smn_province_draws( $single ) : smn_region_draws( $region, 1 ) )[0] ?? null;
	return $draw ? array( smn_board( $draw, $opts ), (string) $draw['d'] ) : array( '', '' );
}

function smn_region_jump_tabs( bool $vietlott = true ): string {
	$items = array();
	foreach ( smn_region_order() as $r ) {
		$items[ $r ] = array( smn_t_code( $r ), '#smn-kq-' . $r );
	}
	if ( $vietlott ) {
		$items['vl'] = array( 'Vietlott', '#smn-kq-vl' );
	}
	return smn_tabs( $items, '', 'Chuyển nhanh' );
}
