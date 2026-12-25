<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

function xtt_breadcrumbs( array $items ): string {
	$all  = array_merge( array( array( 'Trang chủ', xtt_url() ) ), $items );
	$html = '<nav class="xtt-pathway" aria-label="Đường dẫn"><ol>';
	$last = count( $all ) - 1;
	foreach ( $all as $i => [ $label, $url ] ) {
		$html .= $i === $last || '' === $url
			? '<li aria-current="page">' . esc_html( $label ) . '</li>'
			: '<li><a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a></li>';
	}
	$GLOBALS['xtt_crumbs'] = $all;
	return $html . '</ol></nav>';
}

function xtt_tabs( array $items, string $current, string $label = 'Chọn mục' ): string {
	$html = '<nav class="xtt-tabline" aria-label="' . esc_attr( $label ) . '"><ul>';
	foreach ( $items as $key => [ $text, $url ] ) {
		$html .= '<li><a href="' . esc_url( $url ) . '"' . ( (string) $key === $current ? ' aria-current="page"' : '' ) . '>' . esc_html( $text ) . '</a></li>';
	}
	return $html . '</ul></nav>';
}

function xtt_weekday_tabs( string $region, string $current ): string {
	$items = array( '' => array( 'Mới nhất', xtt_url_region( $region ) ) );
	foreach ( array_keys( xtt_weekdays() ) as $wd ) {
		$items[ $wd ] = array( xtt_t_weekday( $wd ), xtt_url_region_weekday( $region, $wd ) );
	}
	return xtt_tabs( $items, $current, 'Xem theo thứ' );
}

function xtt_empty( string $text, string $extra = '' ): string {
	return '<div class="xtt-hollow"><p>' . esc_html( $text ) . '</p>' . $extra . '</div>';
}

function xtt_section( string $title ): string {
	return '<h2 class="xtt-heading">' . esc_html( $title ) . '</h2>';
}

function xtt_phase_label( string $region, bool $short = false ): string {
	$r     = xtt_regions()[ $region ];
	$phase = xtt_region_phase( $region );
	if ( 'before' === $phase ) {
		$at = xtt_date_obj( xtt_today() )->setTime( ...array_map( 'intval', explode( ':', $r['start'] ) ) )->getTimestamp();
		return '<span class="xtt-ticker xtt-can-before" data-xtt-phase="' . esc_attr( $region ) . '">' . ( $short ? '' : 'Còn ' ) . '<b data-xtt-countdown="' . (int) $at . '">–</b></span>';
	}
	return 'live' === $phase
		? '<span class="xtt-ticker xtt-can-live" data-xtt-phase="' . esc_attr( $region ) . '"><i></i>Đang quay</span>'
		: '<span class="xtt-ticker xtt-can-after" data-xtt-phase="' . esc_attr( $region ) . '">Đã có kết quả</span>';
}

function xtt_links_row( string $label, array $links ): string {
	$html = '<nav class="xtt-pointers" aria-label="' . esc_attr( $label ) . '"><span>' . esc_html( $label ) . '</span>';
	foreach ( $links as [ $text, $url ] ) {
		$html .= '<a href="' . esc_url( $url ) . '">' . esc_html( $text ) . '</a>';
	}
	return $html . '</nav>';
}

function xtt_thead( array $cols ): string {
	return '<thead><tr><th scope="col">' . implode( '</th><th scope="col">', $cols ) . '</th></tr></thead>';
}

function xtt_table( string $mods, array $cols, string $body ): string {
	return '<div class="xtt-tile xtt-swipe"><table class="xtt-datagrid ' . $mods . '">' . xtt_thead( $cols ) . '<tbody>' . $body . '</tbody></table></div>';
}

function xtt_alert( string $html ): string {
	return '<div class="xtt-flare xtt-can-warn">' . $html . '</div>';
}

function xtt_statrow( string $tabs, string $pickers ): string {
	return '<div class="xtt-statrow">' . $tabs . '<div class="xtt-statbar">' . $pickers . '</div></div>';
}

function xtt_n_select( array $urls, int $current ): string {
	$html = '<form class="xtt-chosen xtt-chosen-cipher" data-xtt-goto><label><span>Số kỳ</span><select>';
	foreach ( $urls as $n => $url ) {
		$html .= '<option value="' . esc_url( $url ) . '"' . selected( $current, $n, false ) . '>' . (int) $n . ' kỳ</option>';
	}
	return $html . '</select></label></form>';
}

function xtt_sp_mark( string $sp, string $tag = 'b' ): string {
	return esc_html( substr( $sp, 0, -2 ) ) . '<' . $tag . '>' . esc_html( substr( $sp, -2 ) ) . '</' . $tag . '>';
}

function xtt_pair( $pair ): string {
	return '<span class="xtt-twosome">' . esc_html( sprintf( '%02d', $pair ) ) . '</span>';
}

function xtt_bar( int $value, int $max, string $class = '' ): string {
	return '<div class="xtt-beam' . $class . '" style="--w:' . (int) round( 100 * $value / max( 1, $max ) ) . '%"><span>' . $value . '</span></div>';
}
