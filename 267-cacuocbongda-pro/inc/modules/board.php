<?php
defined( 'ABSPATH' ) || exit;

function ccp_price_row( array $m ): string {
	return '<tr><td class="ccp-tariff-time">' . ccp_mk_when( $m ) . '</td><td class="ccp-tariff-match">' . ccp_mk_teams( $m )
		. '</td>' . ccp_mk_tds( $m, 'ou' ) . ccp_mk_tds( $m, 'mw' ) . ccp_mk_tds( $m, 'ah' ) . '</tr>';
}

add_filter(
	'ccp_odds_board',
	function ( $html, string $date, bool $rest ): string {
		$group = fn ( array $g ) => ccp_mk_table(
			array_map( fn ( $m ) => $m + array( 'league_rec' => $g['league'] ), $g['matches'] ),
			'',
			'ccp_price_row',
			'',
			11
		);
		return ccp_mk_board( $date, $rest, $group, ccp_mk_table(
			array(),
			ccp_mk_head( array( 'Giờ', 'Trận đấu' ), array( 'ou', 'mw', 'ah' ) ),
			'ccp_price_row',
			'ccp-sta-head',
			11
		) );
	},
	10,
	3
);

add_action(
	'wp_enqueue_scripts',
	function () {
		if ( is_front_page() ) {
			wp_enqueue_script( 'ccp-margin', ccp_asset_url( 'js/margin.js' ), array(), null, array(
				'in_footer' => true,
				'strategy' => 'defer'
			) );
		}
	},
	30
);

function ccp_win_prices( array $m ): array {
	$prices = array_values( array_map( 'floatval', (array) ( $m['odds']['mw'] ?? array() ) ) );
	return count( $prices ) === 3 && min( $prices ) > 1 ? $prices : array();
}

function ccp_styles_of( float $price ): array {
	$hk = round( $price - 1, 2 );
	return array( number_format( $hk, 2 ), number_format( $hk <= 1 ? $hk : -1 / $hk, 2 ), number_format(
		$hk >= 1 ? $hk : -1 / $hk,
		2
	) );
}

function ccp_chalkboard( array $m ): string {
	$prices = $m ? ccp_win_prices( $m ) : array( 2.10, 3.40, 3.50 );
	$fair = ccp_fair( $prices );
	$names = $m ? array( $m['home']['name'], 'Hòa', $m['away']['name'] ) : array( 'Đội nhà', 'Hòa', 'Đội khách' );
	$html = '';
	foreach ( $prices as $i => $price ) {
		[ $hk, $my, $id ] = ccp_styles_of( $price );
		$html .= '<tr><th scope="row">' . esc_html( $names[ $i ] )
			. '</th><td><input type="number" min="1.01" max="200" step="0.01" inputmode="decimal" value="'
			. esc_attr( number_format( $price, 2 ) ) . '" aria-label="Giá thập phân: ' . esc_attr( $names[ $i ] )
			. '"></td>' . '<td>' . $hk . '</td><td>' . $my . '</td><td>' . $id . '</td><td>'
			. number_format( 100 / $price, 1, ',', '' ) . '%</td><td><b>'
			. number_format( $fair[ $i ] * 100, 1, ',', '' ) . '%</b></td></tr>';
	}
	$margin = ccp_mk_margin( $prices );
	return '<section class="ccp-chalk" data-margin><header><h2>Bảng phấn: giá nói gì?</h2><p>'
		. ( $m ? 'Giá 1X2 thật của trận ' . esc_html( $names[0] . ' – ' . $names[2] ) . '. ' : '' )
		. 'Sửa ba ô giá để tự tính với trận khác.</p></header>'
		. '<div class="ccp-tableau-container"><table><thead><tr><th>Cửa</th><th>Thập phân</th><th>Hồng Kông</th><th>Malaysia</th><th>Indonesia</th><th>1 ÷ giá</th><th>Xác suất sau khi bỏ biên</th></tr></thead><tbody>'
		. $html . '</tbody></table></div>' . '<output data-margin-out>Biên lời <b>'
		. number_format( $margin, 1, ',', '' )
		. '%</b>. Nếu giá phản ánh đúng khả năng, cứ 100 điểm đặt đều ba cửa thì về dài hạn nhận lại khoảng <b>'
		. number_format( 100 / ( 1 + $margin / 100 ), 1, ',', '' ) . '</b> điểm.</output></section>';
}

function ccp_odds_to_chance( array $rows ): string {
	$html = '';
	foreach ( $rows as $m ) {
		$prices = ccp_win_prices( $m );
		$html .= '<tr><td class="ccp-tariff-time">' . ccp_mk_when( $m ) . '</td><td class="ccp-tariff-match">'
			. ccp_mk_teams( $m ) . '</td><td class="ccp-odds3">' . implode( '', ccp_mk_cells( $m, 'mw' ) )
			. '</td><td class="ccp-share">' . ccp_mk_chance( $m ) . '</td><td class="ccp-margin">'
			. number_format( ccp_mk_margin( $prices ), 1, ',', '' ) . '%</td></tr>';
	}
	return '<div class="ccp-tableau-container"><table class="ccp-reading"><thead><tr><th>Giờ</th><th>Trận đấu</th><th>Giá 1X2</th><th>Khả năng chủ · hòa · khách</th><th>Biên</th></tr></thead><tbody>'
		. $html . '</tbody></table></div>';
}

function ccp_short_list( string $title, string $note, array $rows, callable $value ): string {
	$html = '';
	foreach ( $rows as $m ) {
		$html .= '<li><a href="' . esc_url( ccp_match_url( $m ) ) . '"><span>'
			. esc_html( $m['home']['name'] . ' – ' . $m['away']['name'] ) . '</span><b>' . esc_html( $value( $m ) )
			. '</b></a></li>';
	}
	return ccp_card(
		$title,
		'<p class="ccp-short-annotation">' . esc_html( $note ) . '</p><ol class="ccp-short">' . $html . '</ol>'
	);
}
