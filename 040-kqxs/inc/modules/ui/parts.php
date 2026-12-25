<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

function kqx_breadcrumbs( array $items ): string {
	$all  = array_merge( array( array( 'Trang chủ', kqx_url() ) ), $items );
	$html = '<nav class="kqx-pathway" aria-label="Đường dẫn"><ol>';
	$last = count( $all ) - 1;
	foreach ( $all as $i => [ $label, $url ] ) {
		$html .= $i === $last || '' === $url
			? '<li aria-current="page">' . esc_html( $label ) . '</li>'
			: '<li><a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a></li>';
	}
	$GLOBALS['kqx_crumbs'] = $all;
	return $html . '</ol></nav>';
}

function kqx_tabs( array $items, string $current, string $label = 'Chọn mục' ): string {
	$html = '<nav class="kqx-segments" aria-label="' . esc_attr( $label ) . '"><ul>';
	foreach ( $items as $key => [ $text, $url ] ) {
		$html .= '<li><a href="' . esc_url( $url ) . '"' . ( (string) $key === $current ? ' aria-current="page"' : '' ) . '>' . esc_html( $text ) . '</a></li>';
	}
	return $html . '</ul></nav>';
}

function kqx_weekday_tabs( string $region, string $current ): string {
	$items = array( '' => array( 'Mới nhất', kqx_url_region( $region ) ) );
	foreach ( array_keys( kqx_weekdays() ) as $wd ) {
		$items[ $wd ] = array( kqx_t_weekday( $wd ), kqx_url_region_weekday( $region, $wd ) );
	}
	return kqx_tabs( $items, $current, 'Xem theo thứ' );
}

function kqx_empty( string $text, string $extra = '' ): string {
	return '<div class="kqx-bare"><p>' . esc_html( $text ) . '</p>' . $extra . '</div>';
}

function kqx_section( string $title ): string {
	return '<h2 class="kqx-titlebar">' . esc_html( $title ) . '</h2>';
}

function kqx_phase_label( string $region, bool $short = false ): string {
	$r     = kqx_regions()[ $region ];
	$phase = kqx_region_phase( $region );
	if ( 'before' === $phase ) {
		$at = kqx_date_obj( kqx_today() )->setTime( ...array_map( 'intval', explode( ':', $r['start'] ) ) )->getTimestamp();
		return '<span class="kqx-phaser kqx-so-before" data-kqx-phase="' . esc_attr( $region ) . '">' . ( $short ? '' : 'Còn ' ) . '<b data-kqx-countdown="' . (int) $at . '">–</b></span>';
	}
	return 'live' === $phase
		? '<span class="kqx-phaser kqx-so-live" data-kqx-phase="' . esc_attr( $region ) . '"><i></i>Đang quay</span>'
		: '<span class="kqx-phaser kqx-so-after" data-kqx-phase="' . esc_attr( $region ) . '">Đã có kết quả</span>';
}

function kqx_links_row( string $label, array $links ): string {
	$html = '<nav class="kqx-jumps" aria-label="' . esc_attr( $label ) . '"><span>' . esc_html( $label ) . '</span>';
	foreach ( $links as [ $text, $url ] ) {
		$html .= '<a href="' . esc_url( $url ) . '">' . esc_html( $text ) . '</a>';
	}
	return $html . '</nav>';
}

function kqx_thead( array $cols ): string {
	return '<thead><tr><th scope="col">' . implode( '</th><th scope="col">', $cols ) . '</th></tr></thead>';
}

function kqx_table( string $mods, array $cols, string $body ): string {
	return '<div class="kqx-ticketbox kqx-glide"><table class="kqx-chart ' . $mods . '">' . kqx_thead( $cols ) . '<tbody>' . $body . '</tbody></table></div>';
}

function kqx_alert( string $html ): string {
	return '<div class="kqx-alarm kqx-so-warn">' . $html . '</div>';
}

function kqx_statrow( string $tabs, string $pickers ): string {
	return '<div class="kqx-statrow">' . $tabs . '<div class="kqx-statbar">' . $pickers . '</div></div>';
}

function kqx_n_select( array $urls, int $current ): string {
	$html = '<form class="kqx-choose kqx-choose-cipher" data-kqx-goto><label><span>Số kỳ</span><select>';
	foreach ( $urls as $n => $url ) {
		$html .= '<option value="' . esc_url( $url ) . '"' . selected( $current, $n, false ) . '>' . (int) $n . ' kỳ</option>';
	}
	return $html . '</select></label></form>';
}

function kqx_sp_mark( string $sp, string $tag = 'b' ): string {
	return esc_html( substr( $sp, 0, -2 ) ) . '<' . $tag . '>' . esc_html( substr( $sp, -2 ) ) . '</' . $tag . '>';
}

function kqx_pair( $pair ): string {
	return '<span class="kqx-couplet">' . esc_html( sprintf( '%02d', $pair ) ) . '</span>';
}

function kqx_bar( int $value, int $max, string $class = '' ): string {
	return '<div class="kqx-plank' . $class . '" style="--w:' . (int) round( 100 * $value / max( 1, $max ) ) . '%"><span>' . $value . '</span></div>';
}
