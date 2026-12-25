<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

function smn_breadcrumbs( array $items ): string {
	$all  = array_merge( array( array( 'Trang chủ', smn_url() ) ), $items );
	$html = '<nav class="smn-breadline" aria-label="Đường dẫn"><ol>';
	$last = count( $all ) - 1;
	foreach ( $all as $i => [ $label, $url ] ) {
		$html .= $i === $last || '' === $url
			? '<li aria-current="page">' . esc_html( $label ) . '</li>'
			: '<li><a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a></li>';
	}
	$GLOBALS['smn_crumbs'] = $all;
	return $html . '</ol></nav>';
}

function smn_tabs( array $items, string $current, string $label = 'Chọn mục' ): string {
	$html = '<nav class="smn-segments" aria-label="' . esc_attr( $label ) . '"><ul>';
	foreach ( $items as $key => [ $text, $url ] ) {
		$html .= '<li><a href="' . esc_url( $url ) . '"' . ( (string) $key === $current ? ' aria-current="page"' : '' ) . '>' . esc_html( $text ) . '</a></li>';
	}
	return $html . '</ul></nav>';
}

function smn_weekday_tabs( string $region, string $current ): string {
	$items = array( '' => array( 'Mới nhất', smn_url_region( $region ) ) );
	foreach ( array_keys( smn_weekdays() ) as $wd ) {
		$items[ $wd ] = array( smn_t_weekday( $wd ), smn_url_region_weekday( $region, $wd ) );
	}
	return smn_tabs( $items, $current, 'Xem theo thứ' );
}

function smn_empty( string $text, string $extra = '' ): string {
	return '<div class="smn-unfilled"><p>' . esc_html( $text ) . '</p>' . $extra . '</div>';
}

function smn_section( string $title ): string {
	return '<h2 class="smn-chapter">' . esc_html( $title ) . '</h2>';
}

function smn_phase_label( string $region, bool $short = false ): string {
	$r     = smn_regions()[ $region ];
	$phase = smn_region_phase( $region );
	if ( 'before' === $phase ) {
		$at = smn_date_obj( smn_today() )->setTime( ...array_map( 'intval', explode( ':', $r['start'] ) ) )->getTimestamp();
		return '<span class="smn-clockface smn-can-before" data-smn-phase="' . esc_attr( $region ) . '">' . ( $short ? '' : 'Còn ' ) . '<b data-smn-countdown="' . (int) $at . '">–</b></span>';
	}
	return 'live' === $phase
		? '<span class="smn-clockface smn-can-live" data-smn-phase="' . esc_attr( $region ) . '"><i></i>Đang quay</span>'
		: '<span class="smn-clockface smn-can-after" data-smn-phase="' . esc_attr( $region ) . '">Đã có kết quả</span>';
}

function smn_links_row( string $label, array $links ): string {
	$html = '<nav class="smn-pointers" aria-label="' . esc_attr( $label ) . '"><span>' . esc_html( $label ) . '</span>';
	foreach ( $links as [ $text, $url ] ) {
		$html .= '<a href="' . esc_url( $url ) . '">' . esc_html( $text ) . '</a>';
	}
	return $html . '</nav>';
}

function smn_thead( array $cols ): string {
	return '<thead><tr><th scope="col">' . implode( '</th><th scope="col">', $cols ) . '</th></tr></thead>';
}

function smn_table( string $mods, array $cols, string $body ): string {
	return '<div class="smn-tile smn-roll"><table class="smn-ledger ' . $mods . '">' . smn_thead( $cols ) . '<tbody>' . $body . '</tbody></table></div>';
}

function smn_alert( string $html ): string {
	return '<div class="smn-alarm smn-can-warn">' . $html . '</div>';
}

function smn_statrow( string $tabs, string $pickers ): string {
	return '<div class="smn-statrow">' . $tabs . '<div class="smn-statbar">' . $pickers . '</div></div>';
}

function smn_n_select( array $urls, int $current ): string {
	$html = '<form class="smn-choose smn-choose-numeral" data-smn-goto><label><span>Số kỳ</span><select>';
	foreach ( $urls as $n => $url ) {
		$html .= '<option value="' . esc_url( $url ) . '"' . selected( $current, $n, false ) . '>' . (int) $n . ' kỳ</option>';
	}
	return $html . '</select></label></form>';
}

function smn_sp_mark( string $sp, string $tag = 'b' ): string {
	return esc_html( substr( $sp, 0, -2 ) ) . '<' . $tag . '>' . esc_html( substr( $sp, -2 ) ) . '</' . $tag . '>';
}

function smn_pair( $pair ): string {
	return '<span class="smn-partner">' . esc_html( sprintf( '%02d', $pair ) ) . '</span>';
}

function smn_bar( int $value, int $max, string $class = '' ): string {
	return '<div class="smn-plank' . $class . '" style="--w:' . (int) round( 100 * $value / max( 1, $max ) ) . '%"><span>' . $value . '</span></div>';
}
