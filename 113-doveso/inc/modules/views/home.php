<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

function dvs_view_home(): string {
	$copy = dvs_copy( 'home', array( 'date' => dvs_today() ) );
	dvs_seo_from_copy( $copy, array( 'canonical' => dvs_url() ) );

	$main  = '<section class="dvs-counter"><div class="dvs-counter-within">' . dvs_page_head( $copy['h1'], $copy['lead'] ) . dvs_ticket_form()
		. '<ul class="dvs-assure"><li>So đủ mọi giải</li><li>Có giải phụ và khuyến khích</li><li>Không lưu số vé của bạn</li></ul></div></section>';
	$main .= dvs_home_tabs();
	$main .= dvs_home_vietlott();
	$main .= '<div class="dvs-marks"><h2>Dò một tờ vé trong ba bước</h2><ol>'
		. '<li><b>Nhập số</b><p>Vé miền Bắc có 5 chữ số, miền Trung và miền Nam có 6 chữ số.</p></li>'
		. '<li><b>Chọn đài và ngày</b><p>Xem tên tỉnh và ngày mở thưởng in trên vé. Bỏ trống thì trang dò mọi đài.</p></li>'
		. '<li><b>Đọc kết quả</b><p>Trang báo trúng giải nào, trùng mấy số cuối và giá trị giải.</p></li></ol></div>';
	$main .= dvs_cached_fragment( 'tray', 'dvs_home_tray' );
	$main .= dvs_posts_block( 'Số liệu trước giờ quay', 3 );
	$main .= '<div class="dvs-finish">' . dvs_page_intro() . dvs_chat_section() . '</div>';
	return dvs_wide( $main );
}

function dvs_home_tabs(): string {
	$tabs   = '';
	$panels = '';
	$order  = array( 'mn', 'mt', 'mb' );
	foreach ( $order as $i => $region ) {
		$tabs   .= '<li><a href="#bang-' . esc_attr( $region ) . '"' . ( 0 === $i ? ' aria-current="page"' : '' ) . '>' . esc_html( dvs_ucfirst( dvs_t_region( $region ) ) ) . '</a></li>';
		$panels .= '<div class="dvs-bay" data-dvs-panel="bang-' . esc_attr( $region ) . '"' . ( 0 === $i ? '' : ' hidden' ) . '>' . dvs_current_board( $region, array( 'id' => 'dvs-kq-' . $region ) )[0] . '</div>';
	}
	return '<section class="dvs-panels dvs-results" data-dvs-panels data-default="bang-mn"><header class="dvs-results-hx"><h2 class="dvs-blockhead">Kết quả mới nhất</h2><nav class="dvs-tabset" aria-label="Chọn miền"><ul>' . $tabs . '</ul></nav></header>' . $panels . '</section>';
}

function dvs_home_vietlott(): string {
	$html = '';
	foreach ( dvs_vl_games() as $game => $g ) {
		$v = dvs_vl_draws( $game, 1 )[0] ?? null;
		if ( $v ) {
			$html .= '<li>' . dvs_vl_card( $v, array( 'live' => true ) ) . ( dvs_vl_is( $game, 'jackpot', 'digits' ) ? '<a class="dvs-press" href="' . esc_url( dvs_url_vietlott( $game ) ) . '">Dò vé ' . esc_html( $g['name'] ) . '</a>' : '' ) . '</li>';
		}
	}
	return '<section id="dvs-kq-vl">' . dvs_section( 'Vé Vietlott' ) . '<ul class="dvs-shelf">' . $html . '</ul></section>';
}

function dvs_home_tray(): string {
	return '<div class="dvs-tray">' . dvs_box_render( 'dvs_today' ) . dvs_box_render( 'dvs_calendar' ) . dvs_box_render( 'dvs_specials' ) . '</div>';
}
