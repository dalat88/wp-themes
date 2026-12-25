<?php
defined( 'ABSPATH' ) || exit;

function kql_price_row( array $m ): string {
	return '<tr><td class="kql-bazaar-time">' . kql_mk_when( $m ) . '</td><td class="kql-bazaar-match">' . kql_mk_teams( $m )
		. '</td>' . kql_mk_tds( $m, 'ou' ) . kql_mk_tds( $m, 'mw' ) . kql_mk_tds( $m, 'ah' ) . '</tr>';
}

add_filter(
	'kql_odds_board',
	function ( $html, string $date, bool $rest ): string {
		$group = fn ( array $g ) => kql_mk_table(
			array_map( fn ( $m ) => $m + array( 'league_rec' => $g['league'] ), $g['matches'] ),
			'',
			'kql_price_row',
			'',
			11
		);
		return kql_mk_board( $date, $rest, $group, kql_mk_table(
			array(),
			kql_mk_head( array( 'Giờ', 'Trận đấu' ), array( 'ou', 'mw', 'ah' ) ),
			'kql_price_row',
			'kql-with-head',
			11
		) );
	},
	10,
	3
);

function kql_wall( array $matches ): string {
	$tabs = $panels = '';
	foreach ( array( 'live' => 'Đang đá', 'done' => 'Đã xong', 'ns' => 'Sắp đá' ) as $state => $label ) {
		$list = array_values( array_filter(
			$matches,
			fn ( $m ) => kql_state( $m ) === $state || ( $state === 'live' && kql_state( $m ) === 'ht' )
		) );
		usort(
			$list,
			fn ( $a, $b ) => array(
				kql_mk_rank( $a ),
				$state === 'done' ? -$a['ts'] : $a['ts'],
				$a['id']
			) <=> array( kql_mk_rank( $b ), $state === 'done' ? -$b['ts'] : $b['ts'], $b['id'] )
		);
		$groups[ $state ] = array( $label, $list );
	}
	$first = $groups['live'][1] ? 'live' : ( $groups['done'][1] ? 'done' : 'ns' );
	foreach ( $groups as $state => [ $label, $list ] ) {
		$id = 'kql-wall-' . $state;
		$on = $state === $first;
		$tabs .= '<button type="button" role="tab" id="' . $id . '-tab" aria-controls="' . $id . '" aria-selected="'
			. ( $on ? 'true' : 'false' ) . '"' . ( $on ? '' : ' tabindex="-1"' ) . '>' . $label . ' <small>'
			. count( $list ) . '</small></button>';
		$panels .= '<div role="tabpanel" id="' . $id . '" aria-labelledby="' . $id . '-tab"' . ( $on ? '' : ' hidden' )
			. '>'
			. (
				$list
					? '<div class="kql-wall">'
						. implode( '', array_map( 'kql_match_html', array_slice( $list, 0, 48 ) ) ) . '</div>'
					: kql_empty( 'Lúc này chưa có trận nào ở mục này.' )
			) . '</div>';
	}
	return '<div data-tabs><div class="kql-tabgroup" role="tablist" aria-label="Trạng thái trận đấu">' . $tabs . '</div>'
		. $panels . '</div>';
}

function kql_score_map( array $matches ): string {
	$count = array();
	foreach ( $matches as $m ) {
		if ( kql_state( $m ) === 'done' && $m['gh'] !== null ) {
			$h = min( 5, (int) $m['gh'] );
			$a = min( 5, (int) $m['ga'] );
			$count[ $h ][ $a ] = ( $count[ $h ][ $a ] ?? 0 ) + 1;
		}
	}
	if ( ! $count ) {
		return '';
	}
	$total = array_sum( array_map( 'array_sum', $count ) );
	$most = max( array_map( 'max', $count ) );
	$name = fn ( int $n ) => $n === 5 ? '5+' : (string) $n;
	$head = $body = '';
	for ( $h = 0; $h <= 5; $h++ ) {
		$head .= '<th scope="col">' . $name( $h ) . '</th>';
		$body .= '<tr><th scope="row">' . $name( $h ) . '</th>';
		for ( $a = 0; $a <= 5; $a++ ) {
			$n = $count[ $h ][ $a ] ?? 0;
			$body .= '<td style="--kql-v:' . round( $n * 100 / $most ) . '%" title="' . $name( $h ) . '-' . $name( $a )
				. ': ' . $n . ' trận">' . ( $n ?: '' ) . '</td>';
		}
		$body .= '</tr>';
	}
	return kql_card(
		'Bản đồ tỷ số',
		'<p class="kql-map-memo">' . $total
			. ' trận đã xong hôm qua và hôm nay. Hàng là bàn đội nhà, cột là bàn đội khách, ô càng đậm tỷ số càng gặp nhiều.</p><div class="kql-map"><table><thead><tr><td></td>'
			. $head . '</tr></thead><tbody>' . $body . '</tbody></table></div>'
	);
}
