<?php
defined( 'ABSPATH' ) || exit;

const TNU_CRITERIA = array(
	array( 'Giấy phép', 'Ai cấp, còn hiệu lực không? Số giấy phép phải mở ra đúng tên đơn vị trên trang của nơi cấp.' ),
	array( 'Đơn vị vận hành', 'Công ty nào đứng tên, đăng ký ở đâu, có địa chỉ liên hệ thật hay không?' ),
	array( 'Rút tiền', 'Thời hạn, mức tối thiểu và giấy tờ cần nộp có viết thành văn bản trước khi đăng ký?' ),
	array( 'Biên của giá', 'Cộng 1 chia cho từng giá rồi trừ 100%. Phần dư càng nhỏ, giá càng sát.' ),
	array( 'Luật tính kết quả', 'Trận hoãn, trận huỷ, kết quả sửa sau trận được xử lý ra sao?' ),
	array( 'Khuyến mãi', 'Điều kiện kèm theo có nằm ngay cạnh lời mời, đọc một lần là hiểu?' ),
	array( 'Giới hạn', 'Có nút tự đặt mức chi, thời gian và tự loại trừ mà không phải xin phép?' ),
	array( 'Dữ liệu cá nhân', 'Giữ gì, giữ bao lâu và yêu cầu xoá bằng cách nào?' ),
	array( 'Hỗ trợ', 'Có trả lời bằng chữ để bạn lưu lại, hay chỉ gọi điện?' ),
	array( 'Khiếu nại', 'Có bên thứ ba phân xử và thời hạn trả lời hay không?' ),
);

function tnu_price_row( array $m ): string {
	return '<tr><td class="tnu-bazaar-time">' . tnu_mk_when( $m ) . '</td><td class="tnu-bazaar-match">' . tnu_mk_teams( $m )
		. '</td>' . tnu_mk_tds( $m, 'ou' ) . tnu_mk_tds( $m, 'mw' ) . tnu_mk_tds( $m, 'ah' ) . '</tr>';
}

function tnu_price_table( array $rows ): string {
	return tnu_mk_table(
		$rows,
		tnu_mk_head( array( 'Giờ', 'Trận đấu' ), array( 'ou', 'mw', 'ah' ) ),
		'tnu_price_row',
		'',
		11
	);
}

add_filter(
	'tnu_odds_board',
	function ( $html, string $date, bool $rest ): string {
		$group = fn ( array $g ) => tnu_mk_table(
			array_map( fn ( $m ) => $m + array( 'league_rec' => $g['league'] ), $g['matches'] ),
			'',
			'tnu_price_row',
			'',
			11
		);
		return tnu_mk_board( $date, $rest, $group, tnu_mk_table(
			array(),
			tnu_mk_head( array( 'Giờ', 'Trận đấu' ), array( 'ou', 'mw', 'ah' ) ),
			'tnu_price_row',
			'tnu-as-head',
			11
		) );
	},
	10,
	3
);

function tnu_criteria(): string {
	$html = '';
	foreach ( TNU_CRITERIA as [ $name, $how ] ) {
		$html .= '<li><h3>' . esc_html( $name ) . '</h3><p>' . esc_html( $how ) . '</p></li>';
	}
	return '<ol class="tnu-ten">' . $html . '</ol>';
}

function tnu_margin_table( array $rows ): string {
	$sources = tnu_mk_sources( $rows );
	uasort( $sources, fn ( $a, $b ) => $a['margin'] <=> $b['margin'] );
	$html = '';
	foreach ( $sources as $book => $s ) {
		$html .= '<tr><th scope="row">' . esc_html( (string) $book ) . '</th><td>' . (int) $s['n']
			. '</td><td><b>' . esc_html( number_format( $s['margin'], 1, ',', '' ) ) . '%</b></td><td>'
			. (int) round( $s['best'] ) . '%</td></tr>';
	}
	return $html === ''
		? tnu_empty( 'Chưa đủ giá để so.' )
		: '<div class="tnu-sheet-container"><table class="tnu-jumbo tnu-margins"><thead><tr><th>Nguồn giá</th><th>Số trận</th><th>Biên</th><th>Giá cao nhất</th></tr></thead><tbody>'
			. $html
			. '</tbody></table></div><p class="tnu-bazaar-note">Nguồn được ẩn tên. Bảng đo giá 1X2 của các trận sắp đá, không phải xếp hạng uy tín.</p>';
}
