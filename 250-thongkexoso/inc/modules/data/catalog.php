<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

const TKX_TZ = 'Asia/Ho_Chi_Minh';

function tkx_regions(): array {
	return array(
		'mb' => array(
			'name'  => 'Miền Bắc',
			'short' => 'XSMB',
			'code'  => 'mb',
			'slug'  => 'mien-bac',
			'start' => '18:15',
			'end'   => '18:35',
		),
		'mt' => array(
			'name'  => 'Miền Trung',
			'short' => 'XSMT',
			'code'  => 'mt',
			'slug'  => 'mien-trung',
			'start' => '17:15',
			'end'   => '17:35',
		),
		'mn' => array(
			'name'  => 'Miền Nam',
			'short' => 'XSMN',
			'code'  => 'mn',
			'slug'  => 'mien-nam',
			'start' => '16:15',
			'end'   => '16:35',
		),
	);
}

function tkx_region_from_slug( string $slug ): string {
	foreach ( tkx_regions() as $id => $r ) {
		if ( $r['slug'] === $slug ) {
			return $id;
		}
	}
	return '';
}

function tkx_provinces(): array {
	static $list = null;
	if ( null !== $list ) {
		return $list;
	}
	$rows = array(
		array( 'tp-hcm', 'TP. Hồ Chí Minh', 'XSHCM', 'mn', 'mon,sat', 'TP.HCM' ),
		array( 'dong-thap', 'Đồng Tháp', 'XSDT', 'mn', 'mon' ),
		array( 'ca-mau', 'Cà Mau', 'XSCM', 'mn', 'mon' ),
		array( 'ben-tre', 'Bến Tre', 'XSBT', 'mn', 'tue' ),
		array( 'vung-tau', 'Vũng Tàu', 'XSVT', 'mn', 'tue' ),
		array( 'bac-lieu', 'Bạc Liêu', 'XSBL', 'mn', 'tue' ),
		array( 'dong-nai', 'Đồng Nai', 'XSDN', 'mn', 'wed' ),
		array( 'can-tho', 'Cần Thơ', 'XSCT', 'mn', 'wed' ),
		array( 'soc-trang', 'Sóc Trăng', 'XSST', 'mn', 'wed' ),
		array( 'tay-ninh', 'Tây Ninh', 'XSTN', 'mn', 'thu' ),
		array( 'an-giang', 'An Giang', 'XSAG', 'mn', 'thu' ),
		array( 'binh-thuan', 'Bình Thuận', 'XSBTH', 'mn', 'thu' ),
		array( 'vinh-long', 'Vĩnh Long', 'XSVL', 'mn', 'fri' ),
		array( 'binh-duong', 'Bình Dương', 'XSBD', 'mn', 'fri' ),
		array( 'tra-vinh', 'Trà Vinh', 'XSTV', 'mn', 'fri' ),
		array( 'long-an', 'Long An', 'XSLA', 'mn', 'sat' ),
		array( 'binh-phuoc', 'Bình Phước', 'XSBP', 'mn', 'sat' ),
		array( 'hau-giang', 'Hậu Giang', 'XSHG', 'mn', 'sat' ),
		array( 'tien-giang', 'Tiền Giang', 'XSTG', 'mn', 'sun' ),
		array( 'kien-giang', 'Kiên Giang', 'XSKG', 'mn', 'sun' ),
		array( 'lam-dong', 'Lâm Đồng', 'XSLD', 'mn', 'sun' ),
		array( 'thua-thien-hue', 'Thừa Thiên Huế', 'XSTTH', 'mt', 'mon,sun', 'Huế' ),
		array( 'phu-yen', 'Phú Yên', 'XSPY', 'mt', 'mon' ),
		array( 'dak-lak', 'Đắk Lắk', 'XSDLK', 'mt', 'tue' ),
		array( 'quang-nam', 'Quảng Nam', 'XSQNM', 'mt', 'tue' ),
		array( 'da-nang', 'Đà Nẵng', 'XSDNA', 'mt', 'wed,sat' ),
		array( 'khanh-hoa', 'Khánh Hòa', 'XSKH', 'mt', 'wed,sun' ),
		array( 'binh-dinh', 'Bình Định', 'XSBDI', 'mt', 'thu' ),
		array( 'quang-tri', 'Quảng Trị', 'XSQT', 'mt', 'thu' ),
		array( 'quang-binh', 'Quảng Bình', 'XSQB', 'mt', 'thu' ),
		array( 'gia-lai', 'Gia Lai', 'XSGL', 'mt', 'fri' ),
		array( 'ninh-thuan', 'Ninh Thuận', 'XSNT', 'mt', 'fri' ),
		array( 'quang-ngai', 'Quảng Ngãi', 'XSQNG', 'mt', 'sat' ),
		array( 'dak-nong', 'Đắk Nông', 'XSDNO', 'mt', 'sat' ),
		array( 'kon-tum', 'Kon Tum', 'XSKT', 'mt', 'sun' ),
		array( 'ha-noi', 'Hà Nội', 'XSHN', 'mb', 'mon,thu' ),
		array( 'quang-ninh', 'Quảng Ninh', 'XSQN', 'mb', 'tue' ),
		array( 'bac-ninh', 'Bắc Ninh', 'XSBN', 'mb', 'wed' ),
		array( 'hai-phong', 'Hải Phòng', 'XSHP', 'mb', 'fri' ),
		array( 'nam-dinh', 'Nam Định', 'XSND', 'mb', 'sat' ),
		array( 'thai-binh', 'Thái Bình', 'XSTB', 'mb', 'sun' ),
	);
	$list = array();
	foreach ( $rows as $r ) {
		$list[ $r[0] ] = array(
			'name'   => $r[1],
			'short'  => $r[5] ?? $r[1],
			'code'   => $r[2],
			'region' => $r[3],
			'days'   => explode( ',', $r[4] ),
		);
	}
	return $list;
}

function tkx_province( string $slug ): ?array {
	return tkx_provinces()[ $slug ] ?? null;
}

function tkx_province_from_code( string $code ): string {
	$code = strtoupper( $code );
	foreach ( tkx_provinces() as $slug => $p ) {
		if ( $p['code'] === $code ) {
			return $slug;
		}
	}
	return '';
}

function tkx_region_provinces( string $region ): array {
	return array_filter( tkx_provinces(), static fn( $p ) => $p['region'] === $region );
}

function tkx_weekdays(): array {
	return array(
		'mon' => array( 'name' => 'Thứ 2', 'short' => 'T2', 'slug' => 'thu-2', 'iso' => 1 ),
		'tue' => array( 'name' => 'Thứ 3', 'short' => 'T3', 'slug' => 'thu-3', 'iso' => 2 ),
		'wed' => array( 'name' => 'Thứ 4', 'short' => 'T4', 'slug' => 'thu-4', 'iso' => 3 ),
		'thu' => array( 'name' => 'Thứ 5', 'short' => 'T5', 'slug' => 'thu-5', 'iso' => 4 ),
		'fri' => array( 'name' => 'Thứ 6', 'short' => 'T6', 'slug' => 'thu-6', 'iso' => 5 ),
		'sat' => array( 'name' => 'Thứ 7', 'short' => 'T7', 'slug' => 'thu-7', 'iso' => 6 ),
		'sun' => array( 'name' => 'Chủ nhật', 'short' => 'CN', 'slug' => 'chu-nhat', 'iso' => 7 ),
	);
}

function tkx_weekday_from_slug( string $slug ): string {
	foreach ( tkx_weekdays() as $id => $w ) {
		if ( $w['slug'] === $slug ) {
			return $id;
		}
	}
	return '';
}

function tkx_schedule( string $region, string $weekday ): array {
	$out = array();
	foreach ( tkx_region_provinces( $region ) as $slug => $p ) {
		if ( in_array( $weekday, $p['days'], true ) ) {
			$out[] = $slug;
		}
	}
	return $out;
}

function tkx_prize_layout( string $region ): array {
	if ( 'mb' === $region ) {
		return array( 'db' => 1, 'g1' => 1, 'g2' => 2, 'g3' => 6, 'g4' => 4, 'g5' => 6, 'g6' => 3, 'g7' => 4 );
	}
	return array( 'g8' => 1, 'g7' => 1, 'g6' => 3, 'g5' => 1, 'g4' => 7, 'g3' => 2, 'g2' => 1, 'g1' => 1, 'db' => 1 );
}

function tkx_prize_digits( string $region, string $prize ): int {
	$mb = array( 'db' => 5, 'g1' => 5, 'g2' => 5, 'g3' => 5, 'g4' => 4, 'g5' => 4, 'g6' => 3, 'g7' => 2 );
	$sn = array( 'db' => 6, 'g1' => 5, 'g2' => 5, 'g3' => 5, 'g4' => 5, 'g5' => 4, 'g6' => 4, 'g7' => 3, 'g8' => 2 );
	return ( 'mb' === $region ? $mb : $sn )[ $prize ] ?? 5;
}

function tkx_prize_label( string $prize, bool $short = true ): string {
	$short_labels = array( 'db' => 'ĐB', 'g1' => 'G1', 'g2' => 'G2', 'g3' => 'G3', 'g4' => 'G4', 'g5' => 'G5', 'g6' => 'G6', 'g7' => 'G7', 'g8' => 'G8' );
	$long_labels  = array( 'db' => 'Giải đặc biệt', 'g1' => 'Giải nhất', 'g2' => 'Giải nhì', 'g3' => 'Giải ba', 'g4' => 'Giải tư', 'g5' => 'Giải năm', 'g6' => 'Giải sáu', 'g7' => 'Giải bảy', 'g8' => 'Giải tám' );
	return ( $short ? $short_labels : $long_labels )[ $prize ] ?? strtoupper( $prize );
}

function tkx_vietlott_games(): array {
	return array(
		'mega645'  => array(
			'name'  => 'Mega 6/45',
			'slug'  => 'mega-6-45',
			'max'   => 45,
			'balls' => 6,
			'days'  => array( 'wed', 'fri', 'sun' ),
		),
		'power655' => array(
			'name'  => 'Power 6/55',
			'slug'  => 'power-6-55',
			'max'   => 55,
			'balls' => 6,
			'days'  => array( 'tue', 'thu', 'sat' ),
		),
	);
}

function tkx_tz(): DateTimeZone {
	static $tz = null;
	return $tz ??= new DateTimeZone( TKX_TZ );
}

function tkx_now(): DateTimeImmutable {
	return new DateTimeImmutable( 'now', tkx_tz() );
}

function tkx_today(): string {
	return tkx_now()->format( 'Y-m-d' );
}

function tkx_valid_date( string $date ): bool {
	if ( ! preg_match( '/^(\d{4})-(\d{2})-(\d{2})$/', $date, $m ) ) {
		return false;
	}
	return checkdate( (int) $m[2], (int) $m[3], (int) $m[1] );
}

function tkx_date_obj( string $date ): DateTimeImmutable {
	return new DateTimeImmutable( $date . ' 12:00:00', tkx_tz() );
}

function tkx_date_shift( string $date, int $days ): string {
	return tkx_date_obj( $date )->modify( ( $days >= 0 ? '+' : '' ) . $days . ' day' )->format( 'Y-m-d' );
}

function tkx_date_weekday( string $date ): string {
	$keys = array_keys( tkx_weekdays() );
	return $keys[ (int) tkx_date_obj( $date )->format( 'N' ) - 1 ];
}

function tkx_date_slug( string $date ): string {
	return implode( '-', array_reverse( explode( '-', $date ) ) );
}

function tkx_date_from_slug( string $slug ): string {
	if ( ! preg_match( '/^(\d{2})-(\d{2})-(\d{4})$/', $slug, $m ) ) {
		return '';
	}
	$date = $m[3] . '-' . $m[2] . '-' . $m[1];
	return tkx_valid_date( $date ) ? $date : '';
}

function tkx_hm( string $hm ): int {
	[ $h, $m ] = array_map( 'intval', explode( ':', $hm ) + array( 0, 0 ) );
	return $h * 60 + $m;
}

function tkx_minutes_now(): int {
	$n = tkx_now();
	return (int) $n->format( 'G' ) * 60 + (int) $n->format( 'i' );
}

function tkx_region_phase( string $region ): string {
	$r = tkx_regions()[ $region ] ?? null;
	if ( ! $r ) {
		return 'after';
	}
	$now = tkx_minutes_now();
	if ( $now < tkx_hm( $r['start'] ) ) {
		return 'before';
	}
	return $now < tkx_hm( $r['end'] ) ? 'live' : 'after';
}

function tkx_region_phases(): array {
	$out = array();
	foreach ( array_keys( tkx_regions() ) as $r ) {
		$out[ $r ] = tkx_region_phase( $r );
	}
	return $out;
}

function tkx_any_live_window( int $margin = 5 ): bool {
	$now = tkx_minutes_now();
	foreach ( tkx_regions() as $r ) {
		if ( $now >= tkx_hm( $r['start'] ) - $margin && $now < tkx_hm( $r['end'] ) + $margin ) {
			return true;
		}
	}
	return $now >= 18 * 60 && $now < 18 * 60 + 45;
}

function tkx_min_date(): string {
	return tkx_date_shift( tkx_today(), -364 );
}
