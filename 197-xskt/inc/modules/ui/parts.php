<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

function skt_breadcrumbs( array $items ): string {
	$all  = array_merge( array( array( 'Trang chủ', skt_url() ) ), $items );
	$html = '<nav class="skt-sitepath" aria-label="Đường dẫn"><ol>';
	$last = count( $all ) - 1;
	foreach ( $all as $i => [ $label, $url ] ) {
		$html .= $i === $last || '' === $url
			? '<li aria-current="page">' . esc_html( $label ) . '</li>'
			: '<li><a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a></li>';
	}
	$GLOBALS['skt_crumbs'] = $all;
	return $html . '</ol></nav>';
}

function skt_tabs( array $items, string $current, string $label = 'Chọn mục' ): string {
	$html = '<nav class="skt-tabrow" aria-label="' . esc_attr( $label ) . '"><ul>';
	foreach ( $items as $key => [ $text, $url ] ) {
		$html .= '<li><a href="' . esc_url( $url ) . '"' . ( (string) $key === $current ? ' aria-current="page"' : '' ) . '>' . esc_html( $text ) . '</a></li>';
	}
	return $html . '</ul></nav>';
}

function skt_weekday_tabs( string $region, string $current ): string {
	$items = array( '' => array( 'Mới nhất', skt_url_region( $region ) ) );
	foreach ( array_keys( skt_weekdays() ) as $wd ) {
		$items[ $wd ] = array( skt_t_weekday( $wd ), skt_url_region_weekday( $region, $wd ) );
	}
	return skt_tabs( $items, $current, 'Xem theo thứ' );
}

function skt_empty( string $text, string $extra = '' ): string {
	return '<div class="skt-nothing"><p>' . esc_html( $text ) . '</p>' . $extra . '</div>';
}

function skt_section( string $title ): string {
	return '<h2 class="skt-partname">' . esc_html( $title ) . '</h2>';
}

function skt_phase_label( string $region, bool $short = false ): string {
	$r     = skt_regions()[ $region ];
	$phase = skt_region_phase( $region );
	if ( 'before' === $phase ) {
		$at = skt_date_obj( skt_today() )->setTime( ...array_map( 'intval', explode( ':', $r['start'] ) ) )->getTimestamp();
		return '<span class="skt-remaining skt-has-before" data-skt-phase="' . esc_attr( $region ) . '">' . ( $short ? '' : 'Còn ' ) . '<b data-skt-countdown="' . (int) $at . '">–</b></span>';
	}
	return 'live' === $phase
		? '<span class="skt-remaining skt-has-live" data-skt-phase="' . esc_attr( $region ) . '"><i></i>Đang quay</span>'
		: '<span class="skt-remaining skt-has-after" data-skt-phase="' . esc_attr( $region ) . '">Đã có kết quả</span>';
}

function skt_links_row( string $label, array $links ): string {
	$html = '<nav class="skt-urls" aria-label="' . esc_attr( $label ) . '"><span>' . esc_html( $label ) . '</span>';
	foreach ( $links as [ $text, $url ] ) {
		$html .= '<a href="' . esc_url( $url ) . '">' . esc_html( $text ) . '</a>';
	}
	return $html . '</nav>';
}

function skt_thead( array $cols ): string {
	return '<thead><tr><th scope="col">' . implode( '</th><th scope="col">', $cols ) . '</th></tr></thead>';
}

function skt_table( string $mods, array $cols, string $body ): string {
	return '<div class="skt-tablet skt-roll"><table class="skt-tableau ' . $mods . '">' . skt_thead( $cols ) . '<tbody>' . $body . '</tbody></table></div>';
}

function skt_alert( string $html ): string {
	return '<div class="skt-caution skt-has-warn">' . $html . '</div>';
}

function skt_statrow( string $tabs, string $pickers ): string {
	return '<div class="skt-statrow">' . $tabs . '<div class="skt-statbar">' . $pickers . '</div></div>';
}

function skt_n_select( array $urls, int $current ): string {
	$html = '<form class="skt-picked skt-picked-cipher" data-skt-goto><label><span>Số kỳ</span><select>';
	foreach ( $urls as $n => $url ) {
		$html .= '<option value="' . esc_url( $url ) . '"' . selected( $current, $n, false ) . '>' . (int) $n . ' kỳ</option>';
	}
	return $html . '</select></label></form>';
}

function skt_sp_mark( string $sp, string $tag = 'b' ): string {
	return esc_html( substr( $sp, 0, -2 ) ) . '<' . $tag . '>' . esc_html( substr( $sp, -2 ) ) . '</' . $tag . '>';
}

function skt_pair( $pair ): string {
	return '<span class="skt-partner">' . esc_html( sprintf( '%02d', $pair ) ) . '</span>';
}

function skt_bar( int $value, int $max, string $class = '' ): string {
	return '<div class="skt-rod' . $class . '" style="--w:' . (int) round( 100 * $value / max( 1, $max ) ) . '%"><span>' . $value . '</span></div>';
}
