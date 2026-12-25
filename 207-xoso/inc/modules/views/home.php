<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

function xs_view_home(): string {
	$today = xs_today();
	$copy  = xs_copy( 'home', array( 'date' => $today ) );
	xs_seo_from_copy( $copy, array( 'canonical' => xs_url() ) );

	$main  = xs_page_head( $copy['h1'], $copy['lead'] );
	$main .= '<div class="xs-crumbrow">' . xs_breadcrumbs( array( array( 'Kết quả hôm nay', '' ) ) ) . xs_region_jump_tabs() . '</div>';
	$order = xs_region_order();
	$main .= '<div class="xs-home-boards" data-xs-order>';
	foreach ( $order as $region ) {
		$main .= xs_current_board( $region, array( 'id' => 'xs-kq-' . $region ) )[0];
	}
	$main .= '</div>';
	$main .= xs_vl_cards( array( 'mega645', 'power655' ), 'xs-kq-vl' );
	return xs_layout( $main );
}
