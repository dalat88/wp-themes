<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

function dvs_breadcrumbs( array $items ): string {
	$all  = array_merge( array( array( 'Trang chủ', dvs_url() ) ), $items );
	$html = '<nav class="dvs-breadline" aria-label="Đường dẫn"><ol>';
	$last = count( $all ) - 1;
	foreach ( $all as $i => [ $label, $url ] ) {
		$html .= $i === $last || '' === $url
			? '<li aria-current="page">' . esc_html( $label ) . '</li>'
			: '<li><a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a></li>';
	}
	$GLOBALS['dvs_crumbs'] = $all;
	return $html . '</ol></nav>';
}

function dvs_tabs( array $items, string $current, string $label = 'Chọn mục' ): string {
	$html = '<nav class="dvs-tabset" aria-label="' . esc_attr( $label ) . '"><ul>';
	foreach ( $items as $key => [ $text, $url ] ) {
		$html .= '<li><a href="' . esc_url( $url ) . '"' . ( (string) $key === $current ? ' aria-current="page"' : '' ) . '>' . esc_html( $text ) . '</a></li>';
	}
	return $html . '</ul></nav>';
}

function dvs_weekday_tabs( string $region, string $current ): string {
	$items = array( '' => array( 'Mới nhất', dvs_url_region( $region ) ) );
	foreach ( array_keys( dvs_weekdays() ) as $wd ) {
		$items[ $wd ] = array( dvs_t_weekday( $wd ), dvs_url_region_weekday( $region, $wd ) );
	}
	return dvs_tabs( $items, $current, 'Xem theo thứ' );
}

function dvs_empty( string $text, string $extra = '' ): string {
	return '<div class="dvs-vacant"><p>' . esc_html( $text ) . '</p>' . $extra . '</div>';
}

function dvs_section( string $title ): string {
	return '<h2 class="dvs-blockhead">' . esc_html( $title ) . '</h2>';
}

function dvs_phase_label( string $region, bool $short = false ): string {
	$r     = dvs_regions()[ $region ];
	$phase = dvs_region_phase( $region );
	if ( 'before' === $phase ) {
		$at = dvs_date_obj( dvs_today() )->setTime( ...array_map( 'intval', explode( ':', $r['start'] ) ) )->getTimestamp();
		return '<span class="dvs-timer dvs-can-before" data-dvs-phase="' . esc_attr( $region ) . '">' . ( $short ? '' : 'Còn ' ) . '<b data-dvs-countdown="' . (int) $at . '">–</b></span>';
	}
	return 'live' === $phase
		? '<span class="dvs-timer dvs-can-live" data-dvs-phase="' . esc_attr( $region ) . '"><i></i>Đang quay</span>'
		: '<span class="dvs-timer dvs-can-after" data-dvs-phase="' . esc_attr( $region ) . '">Đã có kết quả</span>';
}

function dvs_links_row( string $label, array $links ): string {
	$html = '<nav class="dvs-shortcuts" aria-label="' . esc_attr( $label ) . '"><span>' . esc_html( $label ) . '</span>';
	foreach ( $links as [ $text, $url ] ) {
		$html .= '<a href="' . esc_url( $url ) . '">' . esc_html( $text ) . '</a>';
	}
	return $html . '</nav>';
}

function dvs_thead( array $cols ): string {
	return '<thead><tr><th scope="col">' . implode( '</th><th scope="col">', $cols ) . '</th></tr></thead>';
}

function dvs_table( string $mods, array $cols, string $body ): string {
	return '<div class="dvs-slab dvs-scroller"><table class="dvs-chart ' . $mods . '">' . dvs_thead( $cols ) . '<tbody>' . $body . '</tbody></table></div>';
}

function dvs_alert( string $html ): string {
	return '<div class="dvs-warning dvs-can-warn">' . $html . '</div>';
}

function dvs_statrow( string $tabs, string $pickers ): string {
	return '<div class="dvs-statrow">' . $tabs . '<div class="dvs-statbar">' . $pickers . '</div></div>';
}

function dvs_n_select( array $urls, int $current ): string {
	$html = '<form class="dvs-chosen dvs-chosen-numeral" data-dvs-goto><label><span>Số kỳ</span><select>';
	foreach ( $urls as $n => $url ) {
		$html .= '<option value="' . esc_url( $url ) . '"' . selected( $current, $n, false ) . '>' . (int) $n . ' kỳ</option>';
	}
	return $html . '</select></label></form>';
}

function dvs_sp_mark( string $sp, string $tag = 'b' ): string {
	return esc_html( substr( $sp, 0, -2 ) ) . '<' . $tag . '>' . esc_html( substr( $sp, -2 ) ) . '</' . $tag . '>';
}

function dvs_pair( $pair ): string {
	return '<span class="dvs-twosome">' . esc_html( sprintf( '%02d', $pair ) ) . '</span>';
}

function dvs_bar( int $value, int $max, string $class = '' ): string {
	return '<div class="dvs-plank' . $class . '" style="--w:' . (int) round( 100 * $value / max( 1, $max ) ) . '%"><span>' . $value . '</span></div>';
}
