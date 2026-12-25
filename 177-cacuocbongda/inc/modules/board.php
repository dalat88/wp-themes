<?php
defined( 'ABSPATH' ) || exit;

function ccb_price_row( array $m ): string {
	return '<tr><td class="ccb-figures-time">' . ccb_mk_when( $m ) . '</td><td class="ccb-figures-match">' . ccb_mk_teams( $m )
		. '</td>' . ccb_mk_tds( $m, 'ou' ) . ccb_mk_tds( $m, 'mw' ) . ccb_mk_tds( $m, 'ah' ) . '</tr>';
}

function ccb_price_table( array $rows ): string {
	return ccb_mk_table(
		$rows,
		ccb_mk_head( array( 'Giờ', 'Trận đấu' ), array( 'ou', 'mw', 'ah' ) ),
		'ccb_price_row',
		'',
		11
	);
}

add_filter(
	'ccb_odds_board',
	function ( $html, string $date, bool $rest ): string {
		$group = fn ( array $g ) => ccb_mk_table(
			array_map( fn ( $m ) => $m + array( 'league_rec' => $g['league'] ), $g['matches'] ),
			'',
			'ccb_price_row',
			'',
			11
		);
		return ccb_mk_board( $date, $rest, $group, ccb_mk_table(
			array(),
			ccb_mk_head( array( 'Giờ', 'Trận đấu' ), array( 'ou', 'mw', 'ah' ) ),
			'ccb_price_row',
			'ccb-at-head',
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
			wp_enqueue_script( 'ccb-settle', ccb_asset_url( 'js/settle.js' ), array(), null, array(
				'in_footer' => true,
				'strategy' => 'defer'
			) );
		}
	},
	30
);

function ccb_lessons( string $slug, int $limit ): string {
	$cat = get_category_by_slug( $slug );
	$posts = $cat
		? get_posts( array( 'category' => $cat->term_id, 'numberposts' => $limit, 'order' => 'ASC' ) )
		: array();
	$html = '';
	foreach ( $posts as $post ) {
		$html .= '<li><a href="' . esc_url( get_permalink( $post ) ) . '"><b>' . esc_html( get_the_title( $post ) )
			. '</b><span>' . esc_html( wp_trim_words( get_the_excerpt( $post ), 20 ) ) . '</span></a></li>';
	}
	return $html === ''
		? ''
		: '<section class="ccb-course"><header><h2>' . esc_html( $cat->name ) . '</h2><a href="'
			. esc_url( get_category_link( $cat ) ) . '">Mục lục đầy đủ</a></header><ol>' . $html . '</ol></section>';
}

function ccb_trial(): string {
	$field = fn ( string $label, string $input ) => '<label><span>' . $label . '</span>' . $input . '</label>';
	$kinds = '';
	foreach (
		array( 'home' => 'Kèo chấp: chọn đội nhà', 'away' => 'Kèo chấp: chọn đội khách', 'over' => 'Tài (trên)', 'under' => 'Xỉu (dưới)' ) as $value => $label
	) {
		$kinds .= '<option value="' . $value . '">' . $label . '</option>';
	}
	return '<section class="ccb-settle" data-settle><h2>Máy tính kèo</h2><p>Chọn loại kèo, mức kèo và giá, rồi nhập tỷ số 90 phút. Kết quả tính trên 100 điểm bài tập, không phải tiền.</p><div class="ccb-settle-fillin">'
		. $field( 'Loại kèo', '<select name="kind">' . $kinds . '</select>' )
		. $field( 'Mức kèo', '<select name="line" data-handicap="-0.75" data-total="2.5"></select>' )
		. $field( 'Bàn đội nhà', '<input type="number" name="home" min="0" max="20" value="1" inputmode="numeric">' )
		. $field( 'Bàn đội khách', '<input type="number" name="away" min="0" max="20" value="0" inputmode="numeric">' )
		. $field(
			'Giá thập phân',
			'<input type="number" name="price" min="1.01" max="50" step="0.01" value="1.92" inputmode="decimal">'
		) . '</div><output data-settle-out>Thắng nửa: 100 điểm nhận về 146.</output></section>';
}

function ccb_market_glossary( array $example ): string {
	$notes = array(
		'ah' => array( 'Kèo chấp', 'Cộng mức chấp vào tỷ số rồi mới so. Mức có ,25 hoặc ,75 tách làm hai nửa.' ),
		'ou' => array( 'Tài xỉu', 'Chỉ đếm tổng bàn của hai đội, không cần biết đội nào thắng.' ),
		'mw' => array( '1X2', 'Ba cửa: chủ thắng, hòa, khách thắng trong 90 phút và bù giờ.' ),
		'btts' => array( 'Hai đội ghi bàn', 'Có khi cả hai đội đều ghi ít nhất một bàn.' ),
		'oe' => array( 'Lẻ chẵn', 'Tổng bàn là số lẻ hay chẵn. Trận 0-0 tính là chẵn.' ),
	);
	$html = '';
	foreach ( $notes as $mk => [ $name, $how ] ) {
		$cells = $example ? ccb_mk_cells( $example, $mk ) : array();
		$html .= '<tr><th scope="row">' . esc_html( $name ) . '</th><td>' . esc_html( $how ) . '</td><td>'
			. ( $cells ? implode( ' ', $cells ) : '—' ) . '</td></tr>';
	}
	$note = $example
		? '<p class="ccb-figures-note">Giá ví dụ lấy từ trận '
			. esc_html( $example['home']['name'] . ' – ' . $example['away']['name'] ) . '.</p>'
		: '';
	return ccb_card(
		'Năm loại kèo trong một bảng',
		'<div class="ccb-tableau-container"><table class="ccb-gloss"><thead><tr><th>Loại</th><th>Cách tính</th><th>Giá ví dụ</th></tr></thead><tbody>'
			. $html . '</tbody></table></div>' . $note
	);
}
