<?php
defined( 'ABSPATH' ) || exit;

function xlc_price_row( array $m ): string {
	return '<tr><td class="xlc-figures-time">' . xlc_mk_when( $m ) . '</td><td class="xlc-figures-match">' . xlc_mk_teams( $m )
		. '</td>' . xlc_mk_tds( $m, 'ou' ) . xlc_mk_tds( $m, 'mw' ) . xlc_mk_tds( $m, 'ah' ) . '</tr>';
}

function xlc_price_table( array $rows ): string {
	return xlc_mk_table(
		$rows,
		xlc_mk_head( array( 'Giờ', 'Trận đấu' ), array( 'ou', 'mw', 'ah' ) ),
		'xlc_price_row',
		'',
		11
	);
}

add_filter(
	'xlc_odds_board',
	function ( $html, string $date, bool $rest ): string {
		$group = fn ( array $g ) => xlc_mk_table(
			array_map( fn ( $m ) => $m + array( 'league_rec' => $g['league'] ), $g['matches'] ),
			'',
			'xlc_price_row',
			'',
			11
		);
		return xlc_mk_board( $date, $rest, $group, xlc_mk_table(
			array(),
			xlc_mk_head( array( 'Giờ', 'Trận đấu' ), array( 'ou', 'mw', 'ah' ) ),
			'xlc_price_row',
			'xlc-so-head',
			11
		) );
	},
	10,
	3
);

function xlc_stage( array $e, bool $live ): string {
	$team = fn ( array $t ) => '<span>' . xlc_stream_img( $t['logo'], 'Logo ' . $t['name'], 96 ) . '<b>'
		. esc_html( $t['name'] ) . '</b></span>';
	$rooms = array_slice( array_filter( array_column( $e['streams'], 'name' ) ), 0, 4 );
	$html = '';
	foreach ( $rooms as $name ) {
		$html .= '<li>' . xlc_icon( 'live' ) . esc_html( (string) $name ) . '</li>';
	}
	return '<article class="xlc-stage"><p class="xlc-stage-upper">'
		. (
			$live
				? '<em><i class="xlc-speck"></i>Đang phát</em>'
				: '<em>' . esc_html( xlc_time( $e['ts'], 'H:i, d/m' ) ) . '</em>'
		) . '<span>' . esc_html( $e['sport_label'] . ' · ' . $e['league']['name'] ) . '</span></p>'
		. '<div class="xlc-stage-clash">' . $team( $e['home'] ) . '<strong>VS</strong>' . $team( $e['away'] ) . '</div>'
		. ( $html === '' ? '' : '<ul class="xlc-stage-rooms">' . $html . '</ul>' ) . '<a class="xlc-stage-onward" href="'
		. esc_url( xlc_stream_url( $e ) ) . '">' . xlc_icon( 'play' ) . ( $live ? 'Vào xem ngay' : 'Mở trang trận' )
		. '</a></article>';
}

function xlc_airing( array $e, bool $live ): string {
	return '<li><a href="' . esc_url( xlc_stream_url( $e ) ) . '"><time' . ( $live ? ' class="xlc-so-live"' : '' ) . '>'
		. ( $live ? 'LIVE' : esc_html( xlc_time( $e['ts'] ) ) )
		. ( $live || xlc_time( $e['ts'], 'Ymd' ) === xlc_time( time(), 'Ymd' ) ? '' : '<small>' . esc_html( xlc_time( $e['ts'], 'd/m' ) ) . '</small>' ) . '</time>' . '<span class="xlc-airing-clash"><span>'
		. xlc_stream_img( $e['home']['logo'], 'Logo ' . $e['home']['name'], 20 ) . esc_html( $e['home']['name'] )
		. '</span><span>' . xlc_stream_img( $e['away']['logo'], 'Logo ' . $e['away']['name'], 20 )
		. esc_html( $e['away']['name'] ) . '</span></span>' . '<small>' . esc_html( $e['league']['name'] ) . '</small>'
		. xlc_icon( 'play' ) . '</a></li>';
}

function xlc_programme( array $events ): string {
	$sports = array();
	foreach ( $events as $e ) {
		$sports[ $e['sport'] ][] = $e;
	}
	uksort(
		$sports,
		fn ( $a, $b ) => array(
			$a !== 'football',
			-count( $sports[ $a ] )
		) <=> array( $b !== 'football', -count( $sports[ $b ] ) )
	);
	$tabs = $panels = '';
	foreach ( array_slice( $sports, 0, 6, true ) as $sport => $list ) {
		$id = 'xlc-mon-' . sanitize_key( $sport );
		$on = $tabs === '';
		$tabs .= '<button type="button" role="tab" id="' . $id . '-tab" aria-controls="' . $id . '" aria-selected="'
			. ( $on ? 'true' : 'false' ) . '"' . ( $on ? '' : ' tabindex="-1"' ) . '>'
			. esc_html( $list[0]['sport_label'] ) . ' <small>' . count( $list ) . '</small></button>';
		$panels .= '<div role="tabpanel" id="' . $id . '" aria-labelledby="' . $id . '-tab"' . ( $on ? '' : ' hidden' )
			. '><ul class="xlc-airings">'
			. implode( '', array_map( fn ( $e ) => xlc_airing( $e, false ), array_slice( $list, 0, 16 ) ) )
			. '</ul></div>';
	}
	return '<section class="xlc-compartment"><header class="xlc-compartment-caption"><h2>Lịch phát sắp tới</h2><a href="'
		. esc_url( xlc_url( 'stream' ) )
		. '">Cả ngày <span aria-hidden="true">→</span></a></header><div data-tabs><div class="xlc-tabkit" role="tablist" aria-label="Môn thể thao">'
		. $tabs . '</div>' . $panels . '</div></section>';
}
