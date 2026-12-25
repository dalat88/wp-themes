<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

function xtt_view_trial(): string {
	$today  = xtt_today();
	$region = isset( $_GET['mien'] ) ? sanitize_key( wp_unslash( $_GET['mien'] ) ) : xtt_region_order()[0];
	$region = isset( xtt_regions()[ $region ] ) ? $region : 'mb';
	$copy   = xtt_copy(
		'trial',
		array(
			'date'   => $today,
			'region' => $region,
		)
	);
	xtt_seo_from_copy( $copy, array( 'canonical' => xtt_url( 'quay-thu-xo-so' ) ) );
	$items = array();
	foreach ( array( 'mb', 'mt', 'mn' ) as $r ) {
		$items[ $r ] = array( 'Quay thử ' . xtt_t_code( $r ), add_query_arg( 'mien', $r, xtt_url( 'quay-thu-xo-so' ) ) );
	}
	$main  = '<div class="xtt-navrow">' . xtt_breadcrumbs( array( array( 'Quay thử', '' ) ) ) . xtt_tabs( $items, $region, 'Chọn miền' ) . '</div>';
	$main .= xtt_page_head( $copy['h1'], $copy['lead'] );
	$draw  = xtt_waiting_draw( $region, $today );
	$board = xtt_board(
		$draw,
		array(
			'link'  => false,
			'badge' => false,
			'title' => 'Quay thử ' . xtt_t_code( $region ) . ' ' . xtt_t_weekday( xtt_date_weekday( $today ) ) . ' ' . xtt_t_date( $today ),
		)
	);
	$names = array();
	foreach ( array_keys( $draw['ps'] ) as $slug ) {
		$names[ $slug ] = xtt_t_province( (string) $slug, true );
	}
	$main .= '<div class="xtt-mockdraw" data-xtt-trial data-region="' . esc_attr( $region ) . '" data-names="' . esc_attr( (string) wp_json_encode( $names ) ) . '"><div class="xtt-mockdraw-stage">' . $board . '<button type="button" class="xtt-mockdraw-move" data-xtt-trial-go aria-label="Bắt đầu quay thử"><i aria-hidden="true"></i><span>Quay thử</span></button></div></div>';
	return xtt_layout( $main );
}

function xtt_view_region( string $region ): string {
	$draws = xtt_region_draws( $region, XTT_PER_PAGE + 2 );
	$copy  = xtt_copy(
		'region',
		array(
			'region' => $region,
			'date'   => $draws[0]['d'] ?? xtt_today(),
			'page'   => 1,
		)
	);
	xtt_seo_from_copy(
		$copy,
		array(
			'canonical' => xtt_url_region( $region ),
			'region'    => $region,
		)
	);

	$main  = xtt_breadcrumbs( array( array( xtt_t_code( $region ), '' ) ) );
	$main .= xtt_page_head( $copy['h1'], $copy['lead'] );
	$main .= xtt_weekday_tabs( $region, '' );
	if ( empty( $draws ) ) {
		return xtt_layout( $main . xtt_empty( 'Chưa lấy được dữ liệu, vui lòng thử lại sau ít phút.' ) );
	}
	[ $top, $shown ] = xtt_current_board( $region, array( 'nav' => true ) );
	$main .= $top;
	$main .= xtt_more_section( 'region', $region, xtt_draws_from( $draws, $shown ), '<h2 class="xtt-heading" id="so-ket-qua">' . esc_html( 'Sổ kết quả ' . xtt_t_code( $region ) ) . '</h2>' );
	return xtt_layout( $main );
}

function xtt_view_region_weekday( string $region, string $weekday ): string {
	$draws = array_slice( xtt_weekday_draws( $region, $weekday ), 0, 8 );
	$copy  = xtt_copy(
		'region_weekday',
		array(
			'region'  => $region,
			'weekday' => $weekday,
		)
	);
	xtt_seo_from_copy(
		$copy,
		array(
			'canonical' => xtt_url_region_weekday( $region, $weekday ),
			'region'    => $region,
		)
	);
	$main  = xtt_breadcrumbs( array( array( xtt_t_code( $region ), xtt_url_region( $region ) ), array( xtt_t_weekday( $weekday ), '' ) ) );
	$main .= xtt_page_head( $copy['h1'], $copy['lead'] );
	$main .= xtt_weekday_tabs( $region, $weekday );
	$main .= empty( $draws ) ? xtt_empty( 'Chưa có dữ liệu cho ngày này.' ) : '';
	foreach ( $draws as $i => $d ) {
		$main .= xtt_board( $d, array( 'heading' => 0 === $i ? 'h2' : 'h3' ) );
	}
	return xtt_layout( $main );
}

function xtt_view_region_date( string $region, string $date ): string {
	$draw = xtt_region_draw_on( $region, $date );
	$copy = xtt_copy(
		'region_date',
		array(
			'region' => $region,
			'date'   => $date,
		)
	);
	$copy['desc'] = xtt_draw_summary( $draw, xtt_t_code( $region ) . ' ' . xtt_t_date_long( $date ) );
	xtt_seo_from_copy(
		$copy,
		array(
			'canonical' => xtt_url_region_date( $region, $date ),
			'noindex'   => ! $draw,
			'region'    => $region,
			'date'      => $date,
		)
	);
	$main  = xtt_breadcrumbs( array( array( xtt_t_code( $region ), xtt_url_region( $region ) ), array( xtt_t_date( $date ), '' ) ) );
	$main .= xtt_page_head( $copy['h1'] );
	if ( $draw ) {
		$main .= xtt_board(
			$draw,
			array(
				'nav'  => true,
				'link' => false,
			)
		);
	} elseif ( xtt_today() === $date ) {
		$main .= xtt_waiting_board( $region, $date );
	} else {
		$main .= xtt_empty( 'Không có kết quả ' . xtt_t_code( $region ) . ' ngày ' . xtt_t_date( $date ) . '.', xtt_board_nav( $region, $date ) );
	}
	$main .= xtt_same_day_links( $date, $region );
	$recent = xtt_region_draws( $region, XTT_HEAD );
	$off    = xtt_draws_from( ( end( $recent )['d'] ?? '' ) < $date ? $recent : xtt_region_draws( $region ), $date );
	$main .= xtt_more_section( 'region', $region, $off, xtt_section( 'Sổ kết quả ' . xtt_t_code( $region ) . ' trước ngày ' . xtt_t_date( $date ) ) );
	return xtt_layout( $main );
}

function xtt_draws_from( array $draws, string $date ): int {
	foreach ( $draws as $i => $d ) {
		if ( $d['d'] < $date ) {
			return (int) $i;
		}
	}
	return count( $draws );
}

function xtt_same_day_links( string $date, string $except = '' ): string {
	$links = array();
	foreach ( array_keys( xtt_regions() ) as $id ) {
		if ( $id !== $except ) {
			$links[] = array( xtt_t_code( $id ) . ' ' . xtt_t_date( $date ), xtt_url_region_date( $id, $date ) );
		}
	}
	$links[] = array( 'Cả 3 miền', xtt_url_date( $date ) );
	return xtt_links_row( 'Cùng ngày:', $links );
}

function xtt_view_date( string $date ): string {
	$copy = xtt_copy( 'date', array( 'date' => $date ) );
	xtt_seo_from_copy(
		$copy,
		array(
			'canonical' => xtt_url_date( $date ),
			'date'      => $date,
		)
	);
	$main  = xtt_breadcrumbs( array( array( 'Ngày ' . xtt_t_date( $date ), '' ) ) );
	$main .= xtt_page_head( $copy['h1'], $copy['lead'] );

	$main .= xtt_daynav( $date, xtt_date_neighbours( $date ), 'xtt_url_date', ' xtt-dayshift-document' );

	$found = false;
	foreach ( array( 'mb', 'mt', 'mn' ) as $region ) {
		$draw = xtt_region_draw_on( $region, $date );
		if ( $draw ) {
			$found = true;
			$main .= xtt_board( $draw );
		} elseif ( xtt_today() === $date ) {
			$main .= xtt_waiting_board( $region, $date );
		}
	}
	$main .= xtt_vl_cards_on( $date );
	if ( ! $found && xtt_today() !== $date ) {
		$main .= xtt_empty( 'Không có kỳ quay nào ngày ' . xtt_t_date( $date ) . '.' );
		xtt_seo_set( array( 'noindex' => true ) );
	}
	return xtt_layout( $main );
}

function xtt_province_crumbs( string $slug, array $extra = array() ): string {
	$p = xtt_province( $slug );
	return xtt_breadcrumbs(
		array_merge(
			array(
				array( xtt_t_code( $p['region'] ), xtt_url_region( $p['region'] ) ),
				array( $p['name'], empty( $extra ) ? '' : xtt_url_province( $slug ) ),
			),
			$extra
		)
	);
}

function xtt_view_province( string $slug ): string {
	$draws  = xtt_province_draws( $slug );
	$latest = $draws[0] ?? null;
	$p      = xtt_province( $slug );
	$copy   = xtt_copy(
		'province',
		array(
			'province' => $slug,
			'date'     => $latest['d'] ?? '',
			'page'     => 1,
		)
	);
	if ( $latest ) {
		$sp = xtt_column_special( $latest['ps'][ $slug ] ?? array() );
		if ( '' !== $sp ) {
			$copy['desc'] = rtrim( $copy['desc'], '.' ) . '. Giải đặc biệt kỳ ' . xtt_t_date( $latest['d'] ) . ': ' . $sp . '.';
		}
	}
	xtt_seo_from_copy(
		$copy,
		array(
			'canonical' => xtt_url_province( $slug ),
			'region'    => $p['region'],
		)
	);
	$main  = xtt_province_crumbs( $slug );
	$main .= xtt_page_head( $copy['h1'], $copy['lead'] );
	if ( ! $latest ) {
		return xtt_layout( $main . xtt_empty( 'Chưa có dữ liệu cho đài này.' ) );
	}
	[ $top, $shown ] = xtt_current_board( $p['region'], array( 'nav' => true ), $slug );
	$main .= $top . xtt_province_links( $slug );
	$main .= xtt_more_section( 'province', $slug, xtt_draws_from( $draws, $shown ), xtt_section( 'Sổ kết quả ' . $p['code'] ) );
	return xtt_layout( $main );
}

function xtt_province_row( string $slug, array $d ): string {
	$prizes    = $d['ps'][ $slug ] ?? array();
	[ $lotos ] = xtt_loto_list( $prizes );
	return '<tr><th scope="row"><a href="' . esc_url( xtt_url_province( $slug, $d['d'] ) ) . '">' . esc_html( xtt_t_date( $d['d'] ) ) . '</a><small>' . esc_html( xtt_t_weekday( $d['w'] ) ) . '</small></th>'
		. '<td class="xtt-can-db">' . esc_html( xtt_column_special( $prizes ) ) . '</td>'
		. '<td class="xtt-can-num">' . esc_html( (string) ( $prizes['g1'][0] ?? '' ) ) . '</td>'
		. '<td class="xtt-can-loto">' . xtt_pair_chips( $lotos, substr( xtt_column_special( $prizes ), -2 ), 2 ) . '</td></tr>';
}

function xtt_more_items( string $kind, string $key, int $offset, int $n = 30 ): array {
	$html  = '';
	switch ( $kind ) {
		case 'region':
			$draws = xtt_region_draws( $key, $offset + $n + 1 );
			foreach ( array_slice( $draws, $offset, $n ) as $d ) {
				$html .= xtt_board( $d, array( 'heading' => 'h3' ) );
			}
			break;
		case 'province':
			$draws = array_values( array_filter( xtt_province_draws( $key ), 'xtt_draw_complete' ) );
			foreach ( array_slice( $draws, $offset, $n ) as $d ) {
				$html .= xtt_province_row( $key, $d );
			}
			break;
		case 'vietlott':
			$draws = xtt_vl_draws( $key, $offset + $n + 1 );
			foreach ( array_slice( $draws, $offset, $n ) as $v ) {
				$html .= xtt_vl_row( $v );
			}
			break;
		default:
			$draws = array();
	}
	return array( $html, $offset + $n < count( $draws ) ? $offset + $n : 0 );
}

function xtt_more_section( string $kind, string $key, int $offset, string $heading ): string {
	[ $items, $next ] = xtt_more_items( $kind, $key, $offset, 'region' === $kind ? XTT_PER_PAGE : 30 );
	if ( '' === $items ) {
		return '';
	}
	$id   = 'xtt-rest-' . $kind;
	$cols = 'province' === $kind ? array( 'Ngày', 'Giải đặc biệt', 'Giải nhất', 'Lô tô' ) : ( 'vietlott' === $kind ? xtt_vl_cols( $key ) : array() );
	$list = 'region' === $kind
		? '<div class="xtt-stack-items" id="' . $id . '">' . $items . '</div>'
		: '<div class="xtt-tile xtt-swipe"><table class="xtt-datagrid xtt-datagrid-hist' . ( 'vietlott' === $kind ? ' xtt-datagrid-vlh' : '' ) . '">' . xtt_thead( $cols ) . '<tbody id="' . $id . '">' . $items . '</tbody></table></div>';
	return $heading . $list . xtt_more_button( $kind, $key, $next, $id );
}

function xtt_more_button( string $kind, string $key, int $next, string $target ): string {
	if ( $next < 1 ) {
		return '';
	}
	$url = add_query_arg(
		array(
			'kind' => $kind,
			'key'  => $key,
		),
		rest_url( 'xosotructiep/v1/more' )
	);
	return '<div class="xtt-rest"><button type="button" class="xtt-push xtt-push-rest" data-xtt-more="' . esc_url( $url ) . '" data-next="' . (int) $next . '" data-target="' . esc_attr( $target ) . '">Xem thêm</button></div>';
}

function xtt_province_links( string $slug ): string {
	$code  = xtt_province( $slug )['code'];
	$links = array();
	foreach ( xtt_stat_types() as $type => $t ) {
		$links[] = array( $t['name'] . ' ' . $code, xtt_url_stats( $type, $slug ) );
	}
	$links[] = array( 'Dò vé ' . $code, add_query_arg( 'dai', $slug, xtt_url( 'do-ve-so' ) ) );
	return xtt_links_row( 'Xem thêm:', $links );
}

function xtt_view_province_date( string $slug, string $date ): string {
	$p    = xtt_province( $slug );
	$draw = null;
	foreach ( xtt_province_draws( $slug ) as $d ) {
		if ( $d['d'] === $date ) {
			$draw = $d;
			break;
		}
		if ( $d['d'] < $date ) {
			break;
		}
	}
	if ( ! $draw ) {
		foreach ( xtt_province_draws( $slug ) as $d ) {
			if ( $d['d'] < $date ) {
				wp_safe_redirect( xtt_url_province( $slug, $d['d'] ), 302, 'Xoso' );
				exit;
			}
		}
	}
	$copy = xtt_copy(
		'province',
		array(
			'province' => $slug,
			'date'     => $date,
			'dated'    => true,
		)
	);
	$copy['desc'] = xtt_draw_summary( $draw, $p['code'] . ' ' . xtt_t_date_long( $date ) );
	xtt_seo_from_copy(
		$copy,
		array(
			'canonical' => xtt_url_province( $slug, $date ),
			'noindex'   => ! $draw,
			'region'    => $p['region'],
			'date'      => $date,
		)
	);
	$main  = xtt_province_crumbs( $slug, array( array( xtt_t_date( $date ), '' ) ) );
	$main .= xtt_page_head( $copy['h1'] );
	if ( $draw ) {
		$main .= xtt_board(
			$draw,
			array(
				'single' => $slug,
				'link'   => false,
				'nav'    => true,
			)
		);
	} else {
		$near  = xtt_province_draws( $slug )[0] ?? null;
		$extra = $near ? '<p><a class="xtt-push" href="' . esc_url( xtt_url_province( $slug, $near['d'] ) ) . '">Xem kỳ gần nhất ' . esc_html( xtt_t_date( $near['d'] ) ) . '</a></p>' : '';
		$main .= xtt_empty( $p['name'] . ' không mở thưởng ngày ' . xtt_t_date( $date ) . '. Lịch mở thưởng: ' . xtt_t_weekdays( $p['days'] ) . '.', $extra );
	}
	$main .= xtt_province_links( $slug );
	$main .= xtt_more_section( 'province', $slug, xtt_draws_from( xtt_province_draws( $slug ), $date ), xtt_section( 'Sổ kết quả ' . $p['code'] . ' trước ngày ' . xtt_t_date( $date ) ) );
	return xtt_layout( $main );
}


function xtt_book_target(): string {
	$t = isset( $_GET['mien'] ) ? sanitize_key( wp_unslash( $_GET['mien'] ) ) : 'mb';
	$p = xtt_province( $t );
	return isset( xtt_regions()[ $t ] ) || ( $p && 'mb' !== $p['region'] ) ? $t : 'mb';
}

function xtt_book_choices(): array {
	return array( 7, 15, 30, 60, 100 );
}

function xtt_book_n(): int {
	$n = isset( $_GET['ky'] ) ? absint( wp_unslash( $_GET['ky'] ) ) : 15;
	return in_array( $n, xtt_book_choices(), true ) ? $n : 15;
}

function xtt_book_url( string $target, int $n = 15 ): string {
	$args = array();
	if ( 'mb' !== $target ) {
		$args['mien'] = $target;
	}
	if ( 15 !== $n ) {
		$args['ky'] = $n;
	}
	return add_query_arg( $args, xtt_url( 'so-ket-qua' ) );
}

function xtt_book_name( string $target ): string {
	return isset( xtt_regions()[ $target ] ) ? xtt_t_code( $target ) : xtt_t_province( $target ) . ' (' . xtt_province( $target )['code'] . ')';
}

function xtt_book_draws( string $target, int $n ): array {
	$draws = isset( xtt_regions()[ $target ] ) ? xtt_region_draws( $target, $n + 2 ) : xtt_province_draws( $target );
	return array_slice( array_values( array_filter( $draws, 'xtt_draw_complete' ) ), 0, $n );
}

function xtt_book_bar( string $target, int $n ): string {
	$region = isset( xtt_regions()[ $target ] ) ? $target : xtt_province( $target )['region'];
	$items  = array();
	foreach ( array( 'mb', 'mt', 'mn' ) as $r ) {
		$items[ $r ] = array( xtt_t_code( $r ), xtt_book_url( $r, $n ) );
	}
	$pick = '';
	if ( 'mb' !== $region ) {
		$pick = '<form class="xtt-chosen" data-xtt-goto><label><span class="screen-reader-text">Đài</span><select><option value="' . esc_url( xtt_book_url( $region, $n ) ) . '">' . esc_html( 'Tất cả đài ' . xtt_t_region( $region ) ) . '</option>';
		foreach ( xtt_region_provinces( $region ) as $slug => $p ) {
			$pick .= '<option value="' . esc_url( xtt_book_url( (string) $slug, $n ) ) . '"' . selected( $target, $slug, false ) . '>' . esc_html( $p['name'] ) . '</option>';
		}
		$pick .= '</select></label></form>';
	}
	$ky = array();
	foreach ( xtt_book_choices() as $c ) {
		$ky[ $c ] = xtt_book_url( $target, $c );
	}
	return xtt_statrow( xtt_tabs( $items, $region, 'Chọn miền' ), $pick . xtt_n_select( $ky, $n ) );
}

function xtt_book_table( string $target, array $draws ): string {
	$region = $draws[0]['region'];
	$multi  = 'mb' !== $region && isset( xtt_regions()[ $target ] );
	$order  = array_keys( xtt_prize_layout( $region ) );
	if ( 'mb' !== $region ) {
		$order = array_reverse( $order );
	}
	$cols  = array();
	$head  = '';
	$sub   = '';
	foreach ( $draws as $d ) {
		$ps    = 'mb' === $region ? array_slice( $d['ps'], 0, 1, true ) : ( $multi ? $d['ps'] : array( $target => $d['ps'][ $target ] ?? array() ) );
		$href  = $multi || 'mb' === $region ? xtt_url_region_date( $region, $d['d'] ) : xtt_url_province( $target, $d['d'] );
		$head .= '<th scope="colgroup" colspan="' . count( $ps ) . '" class="xtt-logbook-day"><a href="' . esc_url( $href ) . '"><b>' . esc_html( xtt_t_date( $d['d'], false ) ) . '</b><span>' . esc_html( xtt_t_weekday( $d['w'], true ) ) . '</span></a></th>';
		$first = true;
		foreach ( array_keys( $ps ) as $slug ) {
			$cols[] = array( $d, (string) $slug, $first );
			if ( $multi ) {
				$sub .= '<th scope="col" class="xtt-logbook-st' . ( $first ? ' xtt-can-first' : '' ) . '"><a href="' . esc_url( xtt_url_province( (string) $slug, $d['d'] ) ) . '" title="' . esc_attr( xtt_t_province( (string) $slug ) ) . '">' . esc_html( xtt_province( (string) $slug )['code'] ?? $slug ) . '</a></th>';
			}
			$first = false;
		}
	}
	$html  = '<div class="xtt-swipe xtt-logbook-wrap"><table class="xtt-logbook xtt-logbook-' . esc_attr( $region ) . '"><caption class="screen-reader-text">' . esc_html( 'Sổ kết quả ' . xtt_book_name( $target ) ) . '</caption><thead>';
	$html .= '<tr><th scope="col" class="xtt-logbook-p"' . ( $multi ? ' rowspan="2"' : '' ) . '>Giải</th>' . $head . '</tr>' . ( $multi ? '<tr>' . $sub . '</tr>' : '' ) . '</thead><tbody>';
	foreach ( $order as $prize ) {
		$html .= '<tr class="xtt-logbook-' . esc_attr( $prize ) . '"><th scope="row" class="xtt-logbook-p">' . esc_html( xtt_prize_label( $prize ) ) . '</th>';
		foreach ( $cols as [ $d, $slug, $first ] ) {
			$html .= '<td' . ( $first ? ' class="xtt-can-first"' : '' ) . '>';
			foreach ( (array) ( $d['ps'][ $slug ][ $prize ] ?? array() ) as $i => $num ) {
				$html .= xtt_num( (string) $num, $region, $prize, $slug . '|' . $prize . '|' . $i );
			}
			$html .= '</td>';
		}
		$html .= '</tr>';
	}
	return $html . '</tbody></table></div>';
}

function xtt_view_book(): string {
	$target = xtt_book_target();
	$n      = xtt_book_n();
	$name   = xtt_book_name( $target );
	$copy   = xtt_copy(
		'book',
		array(
			'name' => $name,
			'n'    => $n,
		)
	);
	xtt_seo_from_copy( $copy, array( 'canonical' => xtt_book_url( $target, $n ) ) );
	$main  = xtt_breadcrumbs( array( array( 'Sổ kết quả', 'mb' === $target && 15 === $n ? '' : xtt_url( 'so-ket-qua' ) ), array( $name, '' ) ) );
	$main .= xtt_page_head( $copy['h1'], $copy['lead'] );
	$main .= xtt_book_bar( $target, $n );
	$draws = xtt_book_draws( $target, $n );
	if ( ! $draws ) {
		return xtt_layout( $main . xtt_empty( 'Chưa có dữ liệu ' . $name . '.' ) );
	}
	$region = $draws[0]['region'];
	$main  .= '<section class="xtt-draw xtt-sobook" data-region="' . esc_attr( $region ) . '"><header class="xtt-draw-head"><h2 class="xtt-draw-title">' . xtt_chip( $region ) . '<span>' . esc_html( 'Sổ kết quả ' . $name . ' ' . count( $draws ) . ' kỳ gần nhất' ) . '</span></h2>' . xtt_digit_switch() . '</header>' . xtt_book_table( $target, $draws ) . '</section>';
	return xtt_layout( $main );
}
