<?php
defined( 'ABSPATH' ) || exit;

function lde_lode_tabs(): string {
	$tabs = $panels = '';
	foreach ( lde_lot_regions() as $region => $r ) {
		$draw = lde_lot_region_draws( $region, 1 )[0] ?? null;
		if ( ! $draw ) {
			continue;
		}
		$id = 'lde-mien-' . $region;
		$on = $tabs === '';
		$tabs .= '<button type="button" role="tab" id="' . $id . '-tab" aria-controls="' . $id . '" aria-selected="'
			. ( $on ? 'true' : 'false' ) . '"' . ( $on ? '' : ' tabindex="-1"' ) . '>' . esc_html( $r['name'] )
			. ' <small>' . esc_html( $r['start'] ) . '</small></button>';
		$panels .= '<div role="tabpanel" id="' . $id . '" aria-labelledby="' . $id . '-tab"' . ( $on ? '' : ' hidden' )
			. '>' . lde_lot_card( $draw, true ) . '</div>';
	}
	return $tabs === ''
		? ''
		: '<section class="lde-regions" data-tabs><div class="lde-tabgroup" role="tablist" aria-label="Chọn miền">'
			. $tabs . '</div>' . $panels . '</section>';
}

function lde_lode_absent( string $target, int $limit ): string {
	$html = '';
	foreach ( array_slice( lde_lot_stat_gan( $target ), 0, $limit, true ) as $pair => $row ) {
		$html .= '<li><b>' . esc_html( sprintf( '%02d', $pair ) ) . '</b><span>' . (int) $row['gap']
			. ' kỳ</span><small>lâu nhất ' . (int) $row['max'] . '</small></li>';
	}
	return $html === ''
		? ''
		: lde_card(
			'Lô gan miền Bắc',
			'<ol class="lde-absent">' . $html
				. '</ol><p class="lde-lode-footnote">Vắng lâu không có nghĩa là sắp về: mỗi kỳ quay độc lập với kỳ trước.</p>',
			lde_url( 'lotstats' )
		);
}

function lde_lode_frequency( string $target ): string {
	$freq = lde_lot_stat_frequency( $target, 30 );
	$max = max( array( 1, ...array_values( $freq['counts'] ) ) );
	$html = '';
	foreach ( $freq['counts'] as $pair => $n ) {
		$html .= '<li data-level="' . (int) ceil( $n / $max * 5 ) . '"><b>' . esc_html( sprintf( '%02d', $pair ) )
			. '</b><span>' . (int) $n . '</span></li>';
	}
	return lde_card(
		'Tần suất 00–99 trong ' . (int) $freq['draws'] . ' kỳ',
		'<ol class="lde-lot-heat">' . $html . '</ol>',
		lde_url( 'lotstats' )
	);
}

function lde_lode_ends( string $target ): string {
	$ends = lde_lot_stat_head_tail( $target, 30 );
	$max = max( array( 1, ...array_values( $ends['head'] ), ...array_values( $ends['tail'] ) ) );
	$html = '';
	foreach ( $ends['head'] as $digit => $n ) {
		$tail = (int) $ends['tail'][ $digit ];
		$html .= '<li><span style="--lde-v:' . round( $n * 100 / $max ) . '%"><i></i>' . (int) $n . '</span><b>'
			. (int) $digit . '</b><span style="--lde-v:' . round( $tail * 100 / $max ) . '%"><i></i>' . $tail
			. '</span></li>';
	}
	return lde_card(
		'Đầu và đuôi',
		'<ol class="lde-ends"><li><span>Đứng đầu</span><b>Số</b><span>Đứng cuối</span></li>' . $html . '</ol>'
	);
}
