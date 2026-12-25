<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

function smb_breadcrumbs( array $items ): string {
	$all  = array_merge( array( array( 'Trang chủ', smb_url() ) ), $items );
	$html = '<nav class="smb-pathway" aria-label="Đường dẫn"><ol>';
	$last = count( $all ) - 1;
	foreach ( $all as $i => [ $label, $url ] ) {
		$html .= $i === $last || '' === $url
			? '<li aria-current="page">' . esc_html( $label ) . '</li>'
			: '<li><a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a></li>';
	}
	$GLOBALS['smb_crumbs'] = $all;
	return $html . '</ol></nav>';
}

function smb_tabs( array $items, string $current, string $label = 'Chọn mục' ): string {
	$html = '<nav class="smb-switches" aria-label="' . esc_attr( $label ) . '"><ul>';
	foreach ( $items as $key => [ $text, $url ] ) {
		$html .= '<li><a href="' . esc_url( $url ) . '"' . ( (string) $key === $current ? ' aria-current="page"' : '' ) . '>' . esc_html( $text ) . '</a></li>';
	}
	return $html . '</ul></nav>';
}

function smb_weekday_tabs( string $region, string $current ): string {
	$items = array( '' => array( 'Mới nhất', smb_url_region( $region ) ) );
	foreach ( array_keys( smb_weekdays() ) as $wd ) {
		$items[ $wd ] = array( smb_t_weekday( $wd ), smb_url_region_weekday( $region, $wd ) );
	}
	return smb_tabs( $items, $current, 'Xem theo thứ' );
}

function smb_empty( string $text, string $extra = '' ): string {
	return '<div class="smb-hollow"><p>' . esc_html( $text ) . '</p>' . $extra . '</div>';
}

function smb_section( string $title ): string {
	return '<h2 class="smb-sectionhead">' . esc_html( $title ) . '</h2>';
}

function smb_phase_label( string $region, bool $short = false ): string {
	$r     = smb_regions()[ $region ];
	$phase = smb_region_phase( $region );
	if ( 'before' === $phase ) {
		$at = smb_date_obj( smb_today() )->setTime( ...array_map( 'intval', explode( ':', $r['start'] ) ) )->getTimestamp();
		return '<span class="smb-ticker smb-has-before" data-smb-phase="' . esc_attr( $region ) . '">' . ( $short ? '' : 'Còn ' ) . '<b data-smb-countdown="' . (int) $at . '">–</b></span>';
	}
	return 'live' === $phase
		? '<span class="smb-ticker smb-has-live" data-smb-phase="' . esc_attr( $region ) . '"><i></i>Đang quay</span>'
		: '<span class="smb-ticker smb-has-after" data-smb-phase="' . esc_attr( $region ) . '">Đã có kết quả</span>';
}

function smb_links_row( string $label, array $links ): string {
	$html = '<nav class="smb-shortcuts" aria-label="' . esc_attr( $label ) . '"><span>' . esc_html( $label ) . '</span>';
	foreach ( $links as [ $text, $url ] ) {
		$html .= '<a href="' . esc_url( $url ) . '">' . esc_html( $text ) . '</a>';
	}
	return $html . '</nav>';
}

function smb_thead( array $cols ): string {
	return '<thead><tr><th scope="col">' . implode( '</th><th scope="col">', $cols ) . '</th></tr></thead>';
}

function smb_table( string $mods, array $cols, string $body ): string {
	return '<div class="smb-plate smb-scroller"><table class="smb-table ' . $mods . '">' . smb_thead( $cols ) . '<tbody>' . $body . '</tbody></table></div>';
}

function smb_alert( string $html ): string {
	return '<div class="smb-signal smb-has-warn">' . $html . '</div>';
}

function smb_statrow( string $tabs, string $pickers ): string {
	return '<div class="smb-statrow">' . $tabs . '<div class="smb-statbar">' . $pickers . '</div></div>';
}

function smb_n_select( array $urls, int $current ): string {
	$html = '<form class="smb-picked smb-picked-figure" data-smb-goto><label><span>Số kỳ</span><select>';
	foreach ( $urls as $n => $url ) {
		$html .= '<option value="' . esc_url( $url ) . '"' . selected( $current, $n, false ) . '>' . (int) $n . ' kỳ</option>';
	}
	return $html . '</select></label></form>';
}

function smb_sp_mark( string $sp, string $tag = 'b' ): string {
	return esc_html( substr( $sp, 0, -2 ) ) . '<' . $tag . '>' . esc_html( substr( $sp, -2 ) ) . '</' . $tag . '>';
}

function smb_pair( $pair ): string {
	return '<span class="smb-couplet">' . esc_html( sprintf( '%02d', $pair ) ) . '</span>';
}

function smb_bar( int $value, int $max, string $class = '' ): string {
	return '<div class="smb-rod' . $class . '" style="--w:' . (int) round( 100 * $value / max( 1, $max ) ) . '%"><span>' . $value . '</span></div>';
}
