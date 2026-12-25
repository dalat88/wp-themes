<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

function skt_view_home(): string {
	$copy = skt_copy( 'home', array( 'date' => skt_today() ) );
	skt_seo_from_copy( $copy, array( 'canonical' => skt_url() ) );

	$main = skt_page_head( $copy['h1'], $copy['lead'] ) . skt_cached_fragment( 'giant', 'skt_home_giant' );
	foreach ( array( 'mb', 'mt', 'mn' ) as $region ) {
		$main .= skt_home_row( skt_ucfirst( skt_t_region( $region ) ), 'Quay lúc ' . skt_regions()[ $region ]['start'], skt_phase_label( $region ), array( array( 'Các kỳ trước', skt_url_region( $region ) ), array( 'Lô gan', skt_url_stats( 'lo-gan', $region ) ), array( 'Giải đặc biệt theo tháng', skt_url_stats( 'giai-dac-biet', $region ) ) ), skt_current_board( $region, array( 'id' => 'skt-kq-' . $region ) )[0] );
	}
	$main .= skt_home_row( 'Vietlott', 'Bảy trò chơi', '', array( array( 'Cơ cấu giải', skt_url_vietlott() ), array( 'Dò vé Mega 6/45', skt_url_vietlott( 'mega645' ) ), array( 'Dò vé Power 6/55', skt_url_vietlott( 'power655' ) ) ), skt_vl_cards( array_keys( skt_vl_games() ), 'skt-kq-vl' ) );
	$main .= skt_posts_block( 'Dự đoán', 3 );
	$main .= '<div class="skt-pairing">' . skt_page_intro() . skt_chat_section() . '</div>';
	return skt_wide( $main );
}

function skt_home_row( string $name, string $note, string $phase, array $links, string $body ): string {
	$html = '<section class="skt-spread"><div class="skt-spread-cap"><h2>' . esc_html( $name ) . '</h2><p>' . esc_html( $note ) . '</p>' . ( '' !== $phase ? '<p>' . $phase . '</p>' : '' ) . '<ul>';
	foreach ( $links as [ $label, $url ] ) {
		$html .= '<li><a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a></li>';
	}
	return $html . '</ul></div><div class="skt-spread-column">' . $body . '</div></section>';
}

function skt_home_giant(): string {
	$north = skt_region_last_complete( 'mb' );
	$html  = '';
	if ( $north ) {
		$html = '<a class="skt-giant" href="' . esc_url( skt_url_region_date( 'mb', $north['d'] ) ) . '"><b>' . esc_html( skt_column_special( (array) reset( $north['ps'] ) ) ) . '</b><span>Giải đặc biệt miền Bắc</span><span>' . esc_html( skt_t_province( (string) array_key_first( $north['ps'] ) ) ) . '</span><time>' . esc_html( skt_t_date( $north['d'] ) ) . '</time></a>';
	}
	$rows = '';
	foreach ( array( 'mn', 'mt' ) as $region ) {
		$draw = skt_region_last_complete( $region );
		foreach ( $draw['ps'] ?? array() as $slug => $prizes ) {
			$rows .= '<li><a href="' . esc_url( skt_url_province( (string) $slug, $draw['d'] ) ) . '"><span>' . esc_html( skt_t_province( (string) $slug ) ) . '</span><b>' . esc_html( skt_column_special( (array) $prizes ) ) . '</b></a></li>';
		}
	}
	return $html . ( '' === $rows ? '' : '<ul class="skt-giants">' . $rows . '</ul>' );
}
