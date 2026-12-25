<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

function xs_breadcrumbs( array $items ): string {
	$all  = array_merge( array( array( 'Trang chủ', xs_url() ) ), $items );
	$html = '<nav class="xs-crumbs" aria-label="Đường dẫn"><ol>';
	$last = count( $all ) - 1;
	foreach ( $all as $i => [ $label, $url ] ) {
		$html .= $i === $last || '' === $url
			? '<li aria-current="page">' . esc_html( $label ) . '</li>'
			: '<li><a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a></li>';
	}
	$GLOBALS['xs_crumbs'] = $all;
	return $html . '</ol></nav>';
}

function xs_page_head( string $title, string $lead = '' ): string {
	$GLOBALS['xs_h1'] = array( $title, '' !== $lead ? $lead : (string) ( $GLOBALS['xs_lead'] ?? '' ) );
	return '';
}

function xs_tabs( array $items, string $current, string $label = 'Chọn mục' ): string {
	$html = '<nav class="xs-tabs" aria-label="' . esc_attr( $label ) . '"><ul>';
	foreach ( $items as $key => [ $text, $url ] ) {
		$html .= '<li><a href="' . esc_url( $url ) . '"' . ( (string) $key === $current ? ' aria-current="page"' : '' ) . '>' . esc_html( $text ) . '</a></li>';
	}
	return $html . '</ul></nav>';
}

function xs_weekday_tabs( string $region, string $current ): string {
	$items = array( '' => array( 'Mới nhất', xs_url_region( $region ) ) );
	foreach ( array_keys( xs_weekdays() ) as $wd ) {
		$items[ $wd ] = array( xs_t_weekday( $wd ), xs_url_region_weekday( $region, $wd ) );
	}
	return xs_tabs( $items, $current, 'Xem theo thứ' );
}

function xs_empty( string $text, string $extra = '' ): string {
	return '<div class="xs-empty"><p>' . esc_html( $text ) . '</p>' . $extra . '</div>';
}

function xs_section( string $title ): string {
	return '<h2 class="xs-sec">' . esc_html( $title ) . '</h2>';
}

function xs_phase_label( string $region, bool $short = false ): string {
	$r     = xs_regions()[ $region ];
	$phase = xs_region_phase( $region );
	if ( 'before' === $phase ) {
		$at = xs_date_obj( xs_today() )->setTime( ...array_map( 'intval', explode( ':', $r['start'] ) ) )->getTimestamp();
		return '<span class="xs-ph xs-is-before" data-xs-phase="' . esc_attr( $region ) . '">' . ( $short ? '' : 'Còn ' ) . '<b data-xs-countdown="' . (int) $at . '">–</b></span>';
	}
	return 'live' === $phase
		? '<span class="xs-ph xs-is-live" data-xs-phase="' . esc_attr( $region ) . '"><i></i>Đang quay</span>'
		: '<span class="xs-ph xs-is-after" data-xs-phase="' . esc_attr( $region ) . '">Đã có kết quả</span>';
}

function xs_links_row( string $label, array $links ): string {
	$html = '<nav class="xs-links" aria-label="' . esc_attr( $label ) . '"><span>' . esc_html( $label ) . '</span>';
	foreach ( $links as [ $text, $url ] ) {
		$html .= '<a href="' . esc_url( $url ) . '">' . esc_html( $text ) . '</a>';
	}
	return $html . '</nav>';
}

function xs_thead( array $cols ): string {
	return '<thead><tr><th scope="col">' . implode( '</th><th scope="col">', $cols ) . '</th></tr></thead>';
}

function xs_table( string $mods, array $cols, string $body ): string {
	return '<div class="xs-card xs-scroll"><table class="xs-tbl ' . $mods . '">' . xs_thead( $cols ) . '<tbody>' . $body . '</tbody></table></div>';
}

function xs_alert( string $html ): string {
	return '<div class="xs-alert xs-is-warn">' . $html . '</div>';
}

function xs_statrow( string $tabs, string $pickers ): string {
	return '<div class="xs-statrow">' . $tabs . '<div class="xs-statbar">' . $pickers . '</div></div>';
}

function xs_n_select( array $urls, int $current ): string {
	$html = '<form class="xs-pick xs-pick-n" data-xs-goto><label><span>Số kỳ</span><select>';
	foreach ( $urls as $n => $url ) {
		$html .= '<option value="' . esc_url( $url ) . '"' . selected( $current, $n, false ) . '>' . (int) $n . ' kỳ</option>';
	}
	return $html . '</select></label></form>';
}

function xs_sp_mark( string $sp, string $tag = 'b' ): string {
	return esc_html( substr( $sp, 0, -2 ) ) . '<' . $tag . '>' . esc_html( substr( $sp, -2 ) ) . '</' . $tag . '>';
}

function xs_pair( $pair ): string {
	return '<span class="xs-pair">' . esc_html( sprintf( '%02d', $pair ) ) . '</span>';
}

function xs_bar( int $value, int $max, string $class = '' ): string {
	return '<div class="xs-bar' . $class . '" style="--w:' . (int) round( 100 * $value / max( 1, $max ) ) . '%"><span>' . $value . '</span></div>';
}
