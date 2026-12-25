<?php
defined( 'ABSPATH' ) || exit;

function tln_price_row( array $m ): string {
	return '<tr><td class="tln-rates-time">' . tln_mk_when( $m ) . '</td><td class="tln-rates-match">' . tln_mk_teams( $m )
		. '</td>' . tln_mk_tds( $m, 'ou' ) . tln_mk_tds( $m, 'mw' ) . tln_mk_tds( $m, 'ah' ) . '</tr>';
}

function tln_price_table( array $rows ): string {
	return tln_mk_table(
		$rows,
		tln_mk_head( array( 'Giờ', 'Trận đấu' ), array( 'ou', 'mw', 'ah' ) ),
		'tln_price_row',
		'',
		11
	);
}

add_filter(
	'tln_odds_board',
	function ( $html, string $date, bool $rest ): string {
		$group = fn ( array $g ) => tln_mk_table(
			array_map( fn ( $m ) => $m + array( 'league_rec' => $g['league'] ), $g['matches'] ),
			'',
			'tln_price_row',
			'',
			11
		);
		return tln_mk_board( $date, $rest, $group, tln_mk_table(
			array(),
			tln_mk_head( array( 'Giờ', 'Trận đấu' ), array( 'ou', 'mw', 'ah' ) ),
			'tln_price_row',
			'tln-so-head',
			11
		) );
	},
	10,
	3
);

function tln_matrix( array $rows ): string {
	$books = array();
	foreach ( $rows as $m ) {
		$books += array_fill_keys(
			array_keys( array_filter( $m['src'], fn ( $s ) => ! empty( $s['mw'][0] ) ) ),
			true
		);
	}
	$books = tln_source_sort( $books );
	$books = array_slice( array_keys( $books ), 0, 5 );
	$head = '<tr><th>Giờ</th><th>Trận đấu</th><th>Cửa</th>';
	foreach ( $books as $book ) {
		$head .= '<th>' . esc_html( (string) $book ) . '</th>';
	}
	$html = '';
	foreach ( $rows as $m ) {
		foreach ( array( 'Chủ', 'Hòa', 'Khách' ) as $i => $side ) {
			$prices = array_map( fn ( $l ) => $m['src'][ $l ]['mw'][0][ $i ] ?? null, $books );
			$known = array_filter( $prices, 'is_numeric' );
			$best = count( $known ) > 1 && max( $known ) > min( $known ) ? max( $known ) : null;
			$html .= '<tr' . ( $i ? '' : ' class="tln-matrix-high"' ) . '>'
				. (
					$i
						? ''
						: '<td rowspan="4" class="tln-rates-time">' . tln_mk_when( $m )
							. '</td><td rowspan="4" class="tln-rates-match">' . tln_mk_teams( $m, 20 ) . '<small>'
							. esc_html( $m['league_rec']['short'] ) . '</small></td>'
				) . '<th scope="row">' . $side . '</th>';
			foreach ( $prices as $k => $price ) {
				$open = $m['src'][ $books[ $k ] ]['mw'][1][ $i ] ?? null;
				$html .= '<td>'
					. (
						$price === null
							? '—'
							: tln_odd( $price, $open, $best !== null && $price === $best ? 'tln-so-best' : '' )
					) . '</td>';
			}
			$html .= '</tr>';
		}
		$margins = array_map(
			fn ( $l ) => empty( $m['src'][ $l ]['mw'][0] ) ? null : tln_mk_margin( $m['src'][ $l ]['mw'][0] ),
			$books
		);
		$known = array_filter( $margins, 'is_numeric' );
		$html .= '<tr class="tln-matrix-margin"><th scope="row">Biên</th>';
		foreach ( $margins as $margin ) {
			$low = count( $known ) > 1 && $margin !== null && $margin === min( $known );
			$html .= '<td>'
				. (
					$margin === null
						? '—'
						: ( $low ? '<b>' : '' ) . esc_html( number_format( $margin, 1, ',', '' ) ) . '%'
							. ( $low ? ' thấp nhất</b>' : '' )
				) . '</td>';
		}
		$html .= '</tr>';
	}
	return '<div class="tln-tableau-outer"><table class="tln-matrix"><thead>' . $head . '</tr></thead><tbody>' . $html
		. '</tbody></table></div><p class="tln-rates-note tln-matrix-footnote">Ô tô nền là giá cao nhất của cửa đó. Tên nguồn ghi đúng như nguồn dữ liệu cung cấp; trang không nhận cược.</p>';
}
