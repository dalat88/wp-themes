<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

function skt_ucfirst( string $s ): string {
	return mb_strtoupper( mb_substr( $s, 0, 1 ) ) . mb_substr( $s, 1 );
}

function skt_t_region( string $region, bool $standalone = false ): string {
	$names = array(
		'mb' => 'miền Bắc',
		'mt' => 'miền Trung',
		'mn' => 'miền Nam',
	);
	$name = $names[ $region ] ?? '';
	return $standalone ? skt_ucfirst( $name ) : $name;
}

function skt_t_code( string $region ): string {
	return skt_regions()[ $region ]['short'] ?? strtoupper( $region );
}

function skt_t_weekday( string $weekday, bool $short = false ): string {
	$w = skt_weekdays()[ $weekday ] ?? null;
	return $w ? ( $short ? $w['short'] : $w['name'] ) : '';
}

function skt_t_weekdays( array $weekdays ): string {
	return implode( ', ', array_map( 'skt_t_weekday', $weekdays ) );
}

function skt_t_date( string $date, bool $year = true ): string {
	if ( ! preg_match( '/^(\d{4})-(\d{2})-(\d{2})$/', $date, $m ) ) {
		return $date;
	}
	return $m[3] . '/' . $m[2] . ( $year ? '/' . $m[1] : '' );
}

function skt_t_date_long( string $date ): string {
	return skt_t_weekday( skt_date_weekday( $date ) ) . ', ' . skt_t_date( $date );
}

function skt_t_province( string $slug, bool $short = false ): string {
	$p = skt_province( $slug );
	if ( ! $p ) {
		return skt_ucfirst( str_replace( '-', ' ', $slug ) );
	}
	return $short ? $p['short'] : $p['name'];
}

function skt_t_money( $value ): string {
	$digits = preg_replace( '/\D/', '', (string) $value );
	if ( '' === $digits ) {
		return '';
	}
	return number_format( (float) $digits, 0, ',', '.' ) . 'đ';
}

function skt_t_count( $value ): string {
	$digits = preg_replace( '/\D/', '', (string) $value );
	return '' === $digits ? '–' : number_format( (float) $digits, 0, ',', '.' );
}

function skt_t_vietlott_prize( string $name ): string {
	$key = sanitize_title( $name );
	$map = array(
		'giai-1'       => 'Giải nhất',
		'giai-2'       => 'Giải nhì',
		'giai-3'       => 'Giải ba',
		'giai-4'       => 'Giải tư',
		'giai-kk'      => 'Giải khuyến khích',
		'khuyen-khich' => 'Giải khuyến khích',
	);
	return $map[ $key ] ?? skt_ucfirst( mb_strtolower( trim( $name ) ) );
}

function skt_copy( string $type, array $a = array() ): array {
	$copy = apply_filters( 'skt_copy', skt_copy_default( $type, $a ), $type, $a );
	return skt_page_copy( $type, $copy, (string) ( $a['date'] ?? '' ) );
}

function skt_copy_default( string $type, array $a = array() ): array {
	$region  = (string) ( $a['region'] ?? '' );
	$code    = '' !== $region ? skt_t_code( $region ) : '';
	$rname   = '' !== $region ? skt_t_region( $region ) : '';
	$date    = (string) ( $a['date'] ?? '' );
	$time    = '' !== $region ? skt_regions()[ $region ]['start'] : '';
	$bname   = (string) ( $a['name'] ?? 'XSMB' );
	$bn      = (int) ( $a['n'] ?? 15 );

	$wdn = '' !== $date ? skt_t_weekday( skt_date_weekday( $date ) ) : '';
	$dd  = '' !== $date ? skt_t_date( $date ) : '';
	$kq  = static fn( string $c ): string => 'KQ' . $c;
	switch ( $type ) {
		case 'home':
			return array(
				'h1'    => 'Kết quả xổ số hôm nay ' . $dd . ' – KQXS 3 miền trực tiếp',
				'title' => 'KQXS hôm nay ' . $dd . ' – Kết quả xổ số 3 miền XSMB, XSMT, XSMN',
				'desc'  => 'Kết quả xổ số hôm nay ' . skt_t_date_long( $date ) . ': XSMB, XSMT, XSMN trực tiếp, Vietlott Mega 6/45, Power 6/55, bảng lô tô, thống kê và dò vé số.',
				'lead'  => 'Miền Nam 16:15 · Miền Trung 17:15 · Miền Bắc 18:15',
			);

		case 'trial':
			return array(
				'h1'    => 'Quay thử ' . $code . ' hôm nay ' . $dd . ' – Quay thử xổ số ' . $rname,
				'title' => 'Quay thử ' . $code . ' ' . $dd . ' – Quay thử xổ số ' . $rname . ' ' . $wdn,
				'desc'  => 'Quay thử ' . $code . ' ngày ' . $dd . ': quay ngẫu nhiên đủ các giải của các đài ' . $rname . ' mở thưởng hôm nay, kèm bảng lô tô đầu đuôi.',
				'lead'  => 'Kết quả ngẫu nhiên, chỉ để tham khảo',
			);

		case 'region':
			return array(
				'h1'    => $code . ' – Kết quả xổ số ' . $rname . ' hôm nay',
				'title' => $code . ' hôm nay – ' . $kq( $code ) . ' trực tiếp lúc ' . $time . ', kỳ ' . $dd,
				'desc'  => $code . ' hôm nay: kết quả xổ số ' . $rname . ' trực tiếp lúc ' . $time . ', kỳ mới nhất ' . skt_t_date_long( $date ) . ', bảng lô tô, sổ kết quả và thống kê.',
				'lead'  => 'Quay ' . $time . ' hằng ngày',
			);

		case 'region_weekday':
			$wd    = skt_t_weekday( (string) $a['weekday'] );
			$provs = implode( ', ', array_map( 'skt_t_province', skt_schedule( $region, (string) $a['weekday'] ) ) );
			return array(
				'h1'    => $code . ' ' . $wd . ' – Kết quả xổ số ' . $rname . ' ' . $wd . ' hàng tuần',
				'title' => $code . ' ' . $wd . ' – ' . $kq( $code ) . ' ' . $wd . ' hàng tuần',
				'desc'  => $code . ' ' . $wd . ': kết quả xổ số ' . $rname . ' các ' . $wd . ' gần nhất. Đài mở thưởng: ' . $provs . '.',
				'lead'  => $provs,
			);

		case 'region_date':
			return array(
				'h1'    => $code . ' ' . $dd . ' – Kết quả xổ số ' . $rname . ' ' . $wdn,
				'title' => $code . ' ' . $dd . ' – ' . $kq( $code ) . ' ' . $wdn . ' ngày ' . $dd,
				'desc'  => '',
				'lead'  => 'Quay ' . $time,
			);

		case 'date':
			return array(
				'h1'    => 'Kết quả xổ số ngày ' . $dd . ' – KQXS 3 miền ' . $wdn,
				'title' => 'KQXS ngày ' . $dd . ' – Kết quả xổ số ' . $wdn . ' XSMB, XSMT, XSMN',
				'desc'  => 'Kết quả xổ số ' . skt_t_date_long( $date ) . ': XSMB, XSMT, XSMN và Vietlott đầy đủ các giải, bảng lô tô.',
				'lead'  => 'XSMB, XSMT, XSMN và Vietlott',
			);

		case 'province':
			$slug = (string) $a['province'];
			$p    = skt_province( $slug );
			$pn   = $p['name'];
			$when = skt_t_weekdays( $p['days'] ) . ' lúc ' . skt_regions()[ $p['region'] ]['start'];
			if ( '' !== $date && ! empty( $a['dated'] ) ) {
				return array(
					'h1'    => $p['code'] . ' ' . $dd . ' – Kết quả xổ số ' . $pn . ' ' . $wdn,
					'title' => $p['code'] . ' ' . $dd . ' – ' . $kq( $p['code'] ) . ' ' . $pn . ' ' . $wdn,
					'desc'  => '',
					'lead'  => 'Đài ' . skt_t_region( $p['region'] ),
				);
			}
			return array(
				'h1'    => $p['code'] . ' – Kết quả xổ số ' . $pn . ' hôm nay',
				'title' => $p['code'] . ' hôm nay – ' . $kq( $p['code'] ) . ' ' . $pn . ( '' !== $dd ? ', kỳ ' . $dd : '' ),
				'desc'  => $p['code'] . ': kết quả xổ số ' . $pn . ' mở thưởng ' . $when . ( '' !== $date ? ', kỳ mới nhất ' . $dd : '' ) . '. Sổ kết quả, lô gan, tần suất lô tô.',
				'lead'  => 'Đài ' . skt_t_region( $p['region'] ) . ' · ' . $when,
			);

		case 'vietlott_hub':
			return array(
				'h1'    => 'Vietlott – Kết quả xổ số Mega 6/45, Power 6/55 hôm nay',
				'title' => 'Vietlott hôm nay – Kết quả Mega 6/45, Power 6/55, Max 3D, Keno',
				'desc'  => 'Kết quả xổ số Vietlott mới nhất: Mega 6/45, Power 6/55, Lotto 5/35, Max 3D, Max 3D Pro, Keno và Bingo18, giá trị Jackpot và số giải trúng.',
				'lead'  => 'Bảy trò chơi, cập nhật sau từng kỳ quay',
			);

		case 'vietlott':
			$g = skt_vl_games()[ (string) $a['game'] ];
			if ( '' !== $date && ! empty( $a['dated'] ) ) {
				return array(
					'h1'    => $g['name'] . ' ' . $dd . ' – Kết quả Vietlott ' . $g['name'] . ' ' . $wdn,
					'title' => 'Vietlott ' . $g['name'] . ' ' . $dd . ' – Kết quả ' . $g['name'] . ' ' . $wdn,
					'desc'  => '',
					'lead'  => $g['note'],
				);
			}
			return array(
				'h1'    => 'Vietlott ' . $g['name'] . ' – Kết quả xổ số ' . $g['name'] . ' hôm nay',
				'title' => $g['name'] . ' hôm nay – Kết quả Vietlott ' . $g['name'] . ' mới nhất',
				'desc'  => 'Kết quả xổ số Vietlott ' . $g['name'] . ' mới nhất, ' . skt_lcfirst( skt_vl_when( (string) $a['game'] ) ) . ': bộ số trúng, thống kê và các kỳ trước.',
				'lead'  => skt_vl_when( (string) $a['game'] ),
			);

		case 'stats_hub':
			return array(
				'h1'    => 'Thống kê xổ số – Lô gan, tần suất lô tô, giải đặc biệt 3 miền',
				'title' => 'Thống kê xổ số 3 miền – Lô gan, tần suất, giải đặc biệt',
				'desc'  => 'Thống kê xổ số 3 miền trong một năm gần nhất: lô gan, tần suất lô tô 00–99, bảng giải đặc biệt, đầu đuôi, lô rơi, tổng, chẵn lẻ cho XSMB, XSMT, XSMN và từng đài.',
				'lead'  => 'Từ kết quả chính thức trong 365 ngày gần nhất',
			);

		case 'stats':
			$t      = skt_stat_types()[ (string) $a['stat'] ];
			$target = (string) $a['target'];
			$tcode  = skt_target_code( $target );
			$region_t = isset( skt_regions()[ $target ] );
			$tname  = 'xổ số ' . ( $region_t ? skt_t_region( $target ) : skt_t_province( $target ) );
			$seo    = 'giai-dac-biet' === (string) $a['stat'] && ! $region_t ? 'Bảng giải đặc biệt 15, 30, 60 kỳ' : $t['seo'];
			return array(
				'h1'    => $t['name'] . ' ' . $tcode . ' – ' . $seo . ' ' . $tname,
				'title' => $t['name'] . ' ' . $tcode . ' – ' . $seo . ' ' . $tname,
				'desc'  => $t['name'] . ' ' . $tcode . ' (' . $tname . '): ' . skt_lcfirst( $t['desc'] ) . ' Cập nhật sau mỗi kỳ quay.',
				'lead'  => 'Cập nhật sau mỗi kỳ quay',
			);

		case 'check':
			$ticket = (string) ( $a['ticket'] ?? '' );
			$scope  = (string) ( $a['scope'] ?? '' );
			if ( '' !== $ticket ) {
				return array(
					'h1'    => 'Dò vé số ' . $ticket . ' – Kết quả dò ' . $scope,
					'title' => 'Dò vé số ' . $ticket . ' – ' . skt_ucfirst( $scope ),
					'desc'  => 'Kết quả dò vé số ' . $ticket . ' (' . $scope . ').',
					'lead'  => 'Vé miền Nam, miền Trung 6 số · miền Bắc 5 số',
				);
			}
			return array(
				'h1'    => 'Dò vé số online – Kiểm tra vé số trúng thưởng 3 miền',
				'title' => 'Dò vé số online – Kiểm tra vé trúng thưởng XSMB, XSMT, XSMN',
				'desc'  => 'Dò vé số online: nhập số vé để dò tất cả đài trong 365 ngày, hoặc chọn đài và ngày mở thưởng, gồm cả giải phụ đặc biệt và khuyến khích.',
				'lead'  => 'Vé miền Nam, miền Trung 6 số · miền Bắc 5 số',
			);

		case 'print':
			$scope = (string) ( $a['scope'] ?? '3 miền' );
			return array(
				'h1'    => 'In vé số ' . $scope . ' ' . $dd . ' – In kết quả xổ số khổ A4',
				'title' => 'In vé số ' . $scope . ' ' . $dd . ' – In kết quả xổ số khổ A4',
				'desc'  => 'In kết quả xổ số miền Nam, miền Trung, miền Bắc theo ngày: bảng kết quả đầy đủ kèm lô tô đầu đuôi, mỗi miền một trang A4 để dò vé.',
				'lead'  => 'Mỗi miền một trang A4',
			);

		case 'dream':
			return array(
				'h1'    => 'Sổ mơ – Giải mã giấc mơ ra con số lô đề',
				'title' => 'Sổ mơ lô đề – Giải mã giấc mơ, bảng 36 con vật',
				'desc'  => 'Sổ mơ: tra cứu giấc mơ ra con số theo dân gian, bảng 36 con vật (Cá trắng 01, 41, 81 … Bà vải 36, 76), tìm nhanh theo chữ cái hoặc con số.',
				'lead'  => 'Theo dân gian, chỉ để tham khảo',
			);

		case 'book':
			return array(
				'h1'    => 'Sổ kết quả ' . $bname . ' ' . $bn . ' kỳ gần nhất – Bảng đủ các giải',
				'title' => 'Sổ kết quả ' . $bname . ' ' . $bn . ' kỳ – KQXS đủ giải theo từng kỳ',
				'desc'  => 'Sổ kết quả ' . $bname . ' ' . $bn . ' kỳ gần nhất: bảng tổng hợp giải đặc biệt, giải nhất đến giải cuối, mỗi cột một kỳ quay, xem 2 số, 3 số cuối.',
				'lead'  => 'Chọn miền, đài và số kỳ để xem',
			);

		case 'schedule':
			return array(
				'h1'    => 'Lịch mở thưởng xổ số 3 miền – Lịch quay XSMB, XSMT, XSMN',
				'title' => 'Lịch mở thưởng xổ số 3 miền – Lịch quay theo thứ',
				'desc'  => 'Lịch mở thưởng xổ số 3 miền theo thứ: miền Nam 16:15, miền Trung 17:15, miền Bắc 18:15 và bảy trò chơi Vietlott. Xem đài nào quay hôm nay.',
				'lead'  => 'MN 16:15 · MT 17:15 · MB 18:15 · Vietlott 18:00',
			);

		case '404':
			return array(
				'h1'    => 'Không tìm thấy trang – Lỗi 404',
				'title' => 'Không tìm thấy trang',
				'desc'  => '',
				'lead'  => '',
			);
	}
	return array(
		'h1'    => '',
		'title' => '',
		'desc'  => '',
		'lead'  => '',
	);
}
