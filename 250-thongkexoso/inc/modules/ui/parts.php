<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

function tkx_breadcrumbs( array $items ): string {
	$all  = array_merge( array( array( 'Trang chủ', tkx_url() ) ), $items );
	$html = '<nav class="tkx-sitepath" aria-label="Đường dẫn"><ol>';
	$last = count( $all ) - 1;
	foreach ( $all as $i => [ $label, $url ] ) {
		$html .= $i === $last || '' === $url
			? '<li aria-current="page">' . esc_html( $label ) . '</li>'
			: '<li><a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a></li>';
	}
	$GLOBALS['tkx_crumbs'] = $all;
	return $html . '</ol></nav>';
}

function tkx_tabs( array $items, string $current, string $label = 'Chọn mục' ): string {
	$html = '<nav class="tkx-tabrow" aria-label="' . esc_attr( $label ) . '"><ul>';
	foreach ( $items as $key => [ $text, $url ] ) {
		$html .= '<li><a href="' . esc_url( $url ) . '"' . ( (string) $key === $current ? ' aria-current="page"' : '' ) . '>' . esc_html( $text ) . '</a></li>';
	}
	return $html . '</ul></nav>';
}

function tkx_weekday_tabs( string $region, string $current ): string {
	$items = array( '' => array( 'Mới nhất', tkx_url_region( $region ) ) );
	foreach ( array_keys( tkx_weekdays() ) as $wd ) {
		$items[ $wd ] = array( tkx_t_weekday( $wd ), tkx_url_region_weekday( $region, $wd ) );
	}
	return tkx_tabs( $items, $current, 'Xem theo thứ' );
}

function tkx_empty( string $text, string $extra = '' ): string {
	return '<div class="tkx-hollow"><p>' . esc_html( $text ) . '</p>' . $extra . '</div>';
}

function tkx_section( string $title ): string {
	return '<h2 class="tkx-blockhead">' . esc_html( $title ) . '</h2>';
}

function tkx_phase_label( string $region, bool $short = false ): string {
	$r     = tkx_regions()[ $region ];
	$phase = tkx_region_phase( $region );
	if ( 'before' === $phase ) {
		$at = tkx_date_obj( tkx_today() )->setTime( ...array_map( 'intval', explode( ':', $r['start'] ) ) )->getTimestamp();
		return '<span class="tkx-countdown tkx-can-before" data-tkx-phase="' . esc_attr( $region ) . '">' . ( $short ? '' : 'Còn ' ) . '<b data-tkx-countdown="' . (int) $at . '">–</b></span>';
	}
	return 'live' === $phase
		? '<span class="tkx-countdown tkx-can-live" data-tkx-phase="' . esc_attr( $region ) . '"><i></i>Đang quay</span>'
		: '<span class="tkx-countdown tkx-can-after" data-tkx-phase="' . esc_attr( $region ) . '">Đã có kết quả</span>';
}

function tkx_links_row( string $label, array $links ): string {
	$html = '<nav class="tkx-pointers" aria-label="' . esc_attr( $label ) . '"><span>' . esc_html( $label ) . '</span>';
	foreach ( $links as [ $text, $url ] ) {
		$html .= '<a href="' . esc_url( $url ) . '">' . esc_html( $text ) . '</a>';
	}
	return $html . '</nav>';
}

function tkx_thead( array $cols ): string {
	return '<thead><tr><th scope="col">' . implode( '</th><th scope="col">', $cols ) . '</th></tr></thead>';
}

function tkx_table( string $mods, array $cols, string $body ): string {
	return '<div class="tkx-slab tkx-overflow"><table class="tkx-chart ' . $mods . '">' . tkx_thead( $cols ) . '<tbody>' . $body . '</tbody></table></div>';
}

function tkx_alert( string $html ): string {
	return '<div class="tkx-alertbox tkx-can-warn">' . $html . '</div>';
}

function tkx_statrow( string $tabs, string $pickers ): string {
	return '<div class="tkx-statrow">' . $tabs . '<div class="tkx-statbar">' . $pickers . '</div></div>';
}

function tkx_n_select( array $urls, int $current ): string {
	$html = '<form class="tkx-chosen tkx-chosen-digit" data-tkx-goto><label><span>Số kỳ</span><select>';
	foreach ( $urls as $n => $url ) {
		$html .= '<option value="' . esc_url( $url ) . '"' . selected( $current, $n, false ) . '>' . (int) $n . ' kỳ</option>';
	}
	return $html . '</select></label></form>';
}

function tkx_sp_mark( string $sp, string $tag = 'b' ): string {
	return esc_html( substr( $sp, 0, -2 ) ) . '<' . $tag . '>' . esc_html( substr( $sp, -2 ) ) . '</' . $tag . '>';
}

function tkx_pair( $pair ): string {
	return '<span class="tkx-twosome">' . esc_html( sprintf( '%02d', $pair ) ) . '</span>';
}

function tkx_bar( int $value, int $max, string $class = '' ): string {
	return '<div class="tkx-track' . $class . '" style="--w:' . (int) round( 100 * $value / max( 1, $max ) ) . '%"><span>' . $value . '</span></div>';
}
