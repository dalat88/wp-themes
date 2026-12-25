<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

const SMB_PER_PAGE = 7;

function smb_view( array $route ): string {
	smb_use_page( $route );
	switch ( $route['type'] ) {
		case 'home':
			return smb_view_home();
		case 'trial':
			return smb_view_trial();
		case 'region':
			if ( ! empty( $route['date'] ) ) {
				return smb_view_region_date( $route['region'], $route['date'] );
			}
			if ( ! empty( $route['weekday'] ) ) {
				return smb_view_region_weekday( $route['region'], $route['weekday'] );
			}
			return smb_view_region( $route['region'] );
		case 'date':
			return smb_view_date( $route['date'] );
		case 'province':
			return ! empty( $route['date'] )
				? smb_view_province_date( $route['province'], $route['date'] )
				: smb_view_province( $route['province'] );
		case 'vietlott':
			if ( '' === $route['game'] ) {
				return smb_view_vietlott_hub();
			}
			if ( ! empty( $route['ky'] ) ) {
				return smb_view_vietlott_ky( $route['game'], $route['ky'] );
			}
			return ! empty( $route['date'] )
				? smb_view_vietlott_date( $route['game'], $route['date'] )
				: smb_view_vietlott( $route['game'] );
		case 'stats':
			return 'hub' === $route['stat'] ? smb_view_stats_hub() : smb_view_stats( $route['stat'], $route['target'] );
		case 'check':
			return smb_view_check();
		case 'schedule':
			return smb_view_schedule();
		case 'print':
			return smb_view_print();
		case 'dream':
			return smb_view_dream();
		case 'book':
			return smb_view_book();
		case '404':
			return smb_view_404();
	}
	return '';
}

function smb_seo_from_copy( array $copy, array $extra = array() ): void {
	if ( ! empty( $GLOBALS['smb_page'] ) ) {
		$copy = smb_page_copy( $GLOBALS['smb_page']['case'], $copy, '' );
	}
	$GLOBALS['smb_lead'] = (string) ( $copy['lead'] ?? '' );
	smb_seo_set(
		array_merge(
			array(
				'title' => $copy['title'],
				'desc'  => $copy['desc'],
			),
			$extra
		)
	);
}

function smb_region_order(): array {
	$m = smb_minutes_now();
	if ( $m >= 960 && $m < 1020 ) {
		return array( 'mn', 'mb', 'mt' );
	}
	if ( $m >= 1020 && $m < 1080 ) {
		return array( 'mt', 'mn', 'mb' );
	}
	return array( 'mb', 'mt', 'mn' );
}

function smb_draw_summary( ?array $draw, string $label ): string {
	if ( ! $draw ) {
		return $label . ': chưa có kết quả. Xem lịch mở thưởng, kết quả các kỳ gần nhất và thống kê lô tô.';
	}
	$parts = array();
	foreach ( $draw['ps'] as $slug => $prizes ) {
		$sp = smb_column_special( $prizes );
		if ( '' !== $sp ) {
			$parts[] = ( 'mb' === $draw['region'] ? '' : smb_t_province( (string) $slug ) . ' ' ) . $sp;
		}
	}
	return 'Kết quả ' . $label . ': giải đặc biệt ' . ( $parts ? implode( ', ', $parts ) : 'đang cập nhật' ) . '. Đầy đủ các giải, bảng lô tô đầu đuôi và thống kê.';
}

function smb_waiting_draw( string $region, string $date ): array {
	$slugs = smb_schedule( $region, smb_date_weekday( $date ) );
	return array(
		'd'      => $date,
		'w'      => smb_date_weekday( $date ),
		'region' => $region,
		'state'  => 'waiting',
		'ps'     => array_fill_keys( 'mb' === $region ? array_slice( $slugs, 0, 1 ) : $slugs, array() ),
	);
}

function smb_waiting_board( string $region, string $date, array $opts = array() ): string {
	$draw = smb_waiting_draw( $region, $date );
	if ( empty( $draw['ps'] ) ) {
		return '';
	}
	return smb_board( $draw, $opts ?: array( 'id' => 'smb-kq-' . $region, 'latest' => true ) );
}

function smb_live_mode( string $region ): bool {
	return ! empty( smb_schedule( $region, smb_date_weekday( smb_today() ) ) )
		&& smb_minutes_now() >= smb_hm( smb_regions()[ $region ]['start'] ) - 15;
}

function smb_current_board( string $region, array $opts, string $single = '' ): array {
	$today = smb_today();
	$opts += array( 'latest' => true );
	if ( '' !== $single ) {
		$opts['single'] = $single;
	}
	$drawing = '' === $single || 'mb' === $region || in_array( $single, smb_schedule( $region, smb_date_weekday( $today ) ), true );
	if ( ! $drawing ) {
		$opts['latest'] = false;
	}
	$live = $drawing && smb_live_mode( $region );
	if ( $live ) {
		$draw = smb_region_draw_on( $region, $today );
		if ( $draw && ( '' === $single || isset( $draw['ps'][ $single ] ) || 'mb' === $region ) ) {
			return array( smb_board( $draw, $opts ), $today );
		}
		return array( smb_waiting_board( $region, $today, $opts ), $today );
	}
	$draw = ( '' !== $single ? smb_province_draws( $single ) : smb_region_draws( $region, 1 ) )[0] ?? null;
	return $draw ? array( smb_board( $draw, $opts ), (string) $draw['d'] ) : array( '', '' );
}

