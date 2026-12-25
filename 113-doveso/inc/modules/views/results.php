<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

function dvs_view_trial(): string {
	$today  = dvs_today();
	$region = isset( $_GET['mien'] ) ? sanitize_key( wp_unslash( $_GET['mien'] ) ) : dvs_region_order()[0];
	$region = isset( dvs_regions()[ $region ] ) ? $region : 'mb';
	$copy   = dvs_copy(
		'trial',
		array(
			'date'   => $today,
			'region' => $region,
		)
	);
	dvs_seo_from_copy( $copy, array( 'canonical' => dvs_url( 'quay-thu-xo-so' ) ) );
	$items = array();
	foreach ( array( 'mb', 'mt', 'mn' ) as $r ) {
		$items[ $r ] = array( 'Quay thử ' . dvs_t_code( $r ), add_query_arg( 'mien', $r, dvs_url( 'quay-thu-xo-so' ) ) );
	}
	$main  = '<div class="dvs-breadrow">' . dvs_breadcrumbs( array( array( 'Quay thử', '' ) ) ) . dvs_tabs( $items, $region, 'Chọn miền' ) . '</div>';
	$main .= dvs_page_head( $copy['h1'], $copy['lead'] );
	$draw  = dvs_waiting_draw( $region, $today );
	$board = dvs_board(
		$draw,
		array(
			'link'  => false,
			'badge' => false,
			'title' => 'Quay thử ' . dvs_t_code( $region ) . ' ' . dvs_t_weekday( dvs_date_weekday( $today ) ) . ' ' . dvs_t_date( $today ),
		)
	);
	$names = array();
	foreach ( array_keys( $draw['ps'] ) as $slug ) {
		$names[ $slug ] = dvs_t_province( (string) $slug, true );
	}
	$main .= '<div class="dvs-simulate" data-dvs-trial data-region="' . esc_attr( $region ) . '" data-names="' . esc_attr( (string) wp_json_encode( $names ) ) . '"><div class="dvs-simulate-stage">' . $board . '<button type="button" class="dvs-simulate-move" data-dvs-trial-go aria-label="Bắt đầu quay thử"><i aria-hidden="true"></i><span>Quay thử</span></button></div></div>';
	return dvs_layout( $main );
}

function dvs_view_region( string $region ): string {
	$draws = dvs_region_draws( $region, DVS_PER_PAGE + 2 );
	$copy  = dvs_copy(
		'region',
		array(
			'region' => $region,
			'date'   => $draws[0]['d'] ?? dvs_today(),
			'page'   => 1,
		)
	);
	dvs_seo_from_copy(
		$copy,
		array(
			'canonical' => dvs_url_region( $region ),
			'region'    => $region,
		)
	);

	$main  = dvs_breadcrumbs( array( array( dvs_t_code( $region ), '' ) ) );
	$main .= dvs_page_head( $copy['h1'], $copy['lead'] );
	$main .= dvs_weekday_tabs( $region, '' );
	if ( empty( $draws ) ) {
		return dvs_layout( $main . dvs_empty( 'Chưa lấy được dữ liệu, vui lòng thử lại sau ít phút.' ) );
	}
	[ $top, $shown ] = dvs_current_board( $region, array( 'nav' => true ) );
	$main .= $top;
	$main .= dvs_more_section( 'region', $region, dvs_draws_from( $draws, $shown ), '<h2 class="dvs-blockhead" id="so-ket-qua">' . esc_html( 'Sổ kết quả ' . dvs_t_code( $region ) ) . '</h2>' );
	return dvs_layout( $main );
}

function dvs_view_region_weekday( string $region, string $weekday ): string {
	$draws = array_slice( dvs_weekday_draws( $region, $weekday ), 0, 8 );
	$copy  = dvs_copy(
		'region_weekday',
		array(
			'region'  => $region,
			'weekday' => $weekday,
		)
	);
	dvs_seo_from_copy(
		$copy,
		array(
			'canonical' => dvs_url_region_weekday( $region, $weekday ),
			'region'    => $region,
		)
	);
	$main  = dvs_breadcrumbs( array( array( dvs_t_code( $region ), dvs_url_region( $region ) ), array( dvs_t_weekday( $weekday ), '' ) ) );
	$main .= dvs_page_head( $copy['h1'], $copy['lead'] );
	$main .= dvs_weekday_tabs( $region, $weekday );
	$main .= empty( $draws ) ? dvs_empty( 'Chưa có dữ liệu cho ngày này.' ) : '';
	foreach ( $draws as $i => $d ) {
		$main .= dvs_board( $d, array( 'heading' => 0 === $i ? 'h2' : 'h3' ) );
	}
	return dvs_layout( $main );
}

function dvs_view_region_date( string $region, string $date ): string {
	$draw = dvs_region_draw_on( $region, $date );
	$copy = dvs_copy(
		'region_date',
		array(
			'region' => $region,
			'date'   => $date,
		)
	);
	$copy['desc'] = dvs_draw_summary( $draw, dvs_t_code( $region ) . ' ' . dvs_t_date_long( $date ) );
	dvs_seo_from_copy(
		$copy,
		array(
			'canonical' => dvs_url_region_date( $region, $date ),
			'noindex'   => ! $draw,
			'region'    => $region,
			'date'      => $date,
		)
	);
	$main  = dvs_breadcrumbs( array( array( dvs_t_code( $region ), dvs_url_region( $region ) ), array( dvs_t_date( $date ), '' ) ) );
	$main .= dvs_page_head( $copy['h1'] );
	if ( $draw ) {
		$main .= dvs_board(
			$draw,
			array(
				'nav'  => true,
				'link' => false,
			)
		);
	} elseif ( dvs_today() === $date ) {
		$main .= dvs_waiting_board( $region, $date );
	} else {
		$main .= dvs_empty( 'Không có kết quả ' . dvs_t_code( $region ) . ' ngày ' . dvs_t_date( $date ) . '.', dvs_board_nav( $region, $date ) );
	}
	$main .= dvs_same_day_links( $date, $region );
	$recent = dvs_region_draws( $region, DVS_HEAD );
	$off    = dvs_draws_from( ( end( $recent )['d'] ?? '' ) < $date ? $recent : dvs_region_draws( $region ), $date );
	$main .= dvs_more_section( 'region', $region, $off, dvs_section( 'Sổ kết quả ' . dvs_t_code( $region ) . ' trước ngày ' . dvs_t_date( $date ) ) );
	return dvs_layout( $main );
}

function dvs_draws_from( array $draws, string $date ): int {
	foreach ( $draws as $i => $d ) {
		if ( $d['d'] < $date ) {
			return (int) $i;
		}
	}
	return count( $draws );
}

function dvs_same_day_links( string $date, string $except = '' ): string {
	$links = array();
	foreach ( array_keys( dvs_regions() ) as $id ) {
		if ( $id !== $except ) {
			$links[] = array( dvs_t_code( $id ) . ' ' . dvs_t_date( $date ), dvs_url_region_date( $id, $date ) );
		}
	}
	$links[] = array( 'Cả 3 miền', dvs_url_date( $date ) );
	return dvs_links_row( 'Cùng ngày:', $links );
}

function dvs_view_date( string $date ): string {
	$copy = dvs_copy( 'date', array( 'date' => $date ) );
	dvs_seo_from_copy(
		$copy,
		array(
			'canonical' => dvs_url_date( $date ),
			'date'      => $date,
		)
	);
	$main  = dvs_breadcrumbs( array( array( 'Ngày ' . dvs_t_date( $date ), '' ) ) );
	$main .= dvs_page_head( $copy['h1'], $copy['lead'] );

	$main .= dvs_daynav( $date, dvs_date_neighbours( $date ), 'dvs_url_date', ' dvs-datestep-leaf' );

	$found = false;
	foreach ( array( 'mb', 'mt', 'mn' ) as $region ) {
		$draw = dvs_region_draw_on( $region, $date );
		if ( $draw ) {
			$found = true;
			$main .= dvs_board( $draw );
		} elseif ( dvs_today() === $date ) {
			$main .= dvs_waiting_board( $region, $date );
		}
	}
	$main .= dvs_vl_cards_on( $date );
	if ( ! $found && dvs_today() !== $date ) {
		$main .= dvs_empty( 'Không có kỳ quay nào ngày ' . dvs_t_date( $date ) . '.' );
		dvs_seo_set( array( 'noindex' => true ) );
	}
	return dvs_layout( $main );
}

function dvs_province_crumbs( string $slug, array $extra = array() ): string {
	$p = dvs_province( $slug );
	return dvs_breadcrumbs(
		array_merge(
			array(
				array( dvs_t_code( $p['region'] ), dvs_url_region( $p['region'] ) ),
				array( $p['name'], empty( $extra ) ? '' : dvs_url_province( $slug ) ),
			),
			$extra
		)
	);
}

function dvs_view_province( string $slug ): string {
	$draws  = dvs_province_draws( $slug );
	$latest = $draws[0] ?? null;
	$p      = dvs_province( $slug );
	$copy   = dvs_copy(
		'province',
		array(
			'province' => $slug,
			'date'     => $latest['d'] ?? '',
			'page'     => 1,
		)
	);
	if ( $latest ) {
		$sp = dvs_column_special( $latest['ps'][ $slug ] ?? array() );
		if ( '' !== $sp ) {
			$copy['desc'] = rtrim( $copy['desc'], '.' ) . '. Giải đặc biệt kỳ ' . dvs_t_date( $latest['d'] ) . ': ' . $sp . '.';
		}
	}
	dvs_seo_from_copy(
		$copy,
		array(
			'canonical' => dvs_url_province( $slug ),
			'region'    => $p['region'],
		)
	);
	$main  = dvs_province_crumbs( $slug );
	$main .= dvs_page_head( $copy['h1'], $copy['lead'] );
	if ( ! $latest ) {
		return dvs_layout( $main . dvs_empty( 'Chưa có dữ liệu cho đài này.' ) );
	}
	[ $top, $shown ] = dvs_current_board( $p['region'], array( 'nav' => true ), $slug );
	$main .= $top . dvs_province_links( $slug );
	$main .= dvs_more_section( 'province', $slug, dvs_draws_from( $draws, $shown ), dvs_section( 'Sổ kết quả ' . $p['code'] ) );
	return dvs_layout( $main );
}

function dvs_province_row( string $slug, array $d ): string {
	$prizes    = $d['ps'][ $slug ] ?? array();
	[ $lotos ] = dvs_loto_list( $prizes );
	return '<tr><th scope="row"><a href="' . esc_url( dvs_url_province( $slug, $d['d'] ) ) . '">' . esc_html( dvs_t_date( $d['d'] ) ) . '</a><small>' . esc_html( dvs_t_weekday( $d['w'] ) ) . '</small></th>'
		. '<td class="dvs-can-db">' . esc_html( dvs_column_special( $prizes ) ) . '</td>'
		. '<td class="dvs-can-num">' . esc_html( (string) ( $prizes['g1'][0] ?? '' ) ) . '</td>'
		. '<td class="dvs-can-loto">' . dvs_pair_chips( $lotos, substr( dvs_column_special( $prizes ), -2 ), 2 ) . '</td></tr>';
}

function dvs_more_items( string $kind, string $key, int $offset, int $n = 30 ): array {
	$html  = '';
	switch ( $kind ) {
		case 'region':
			$draws = dvs_region_draws( $key, $offset + $n + 1 );
			foreach ( array_slice( $draws, $offset, $n ) as $d ) {
				$html .= dvs_board( $d, array( 'heading' => 'h3' ) );
			}
			break;
		case 'province':
			$draws = array_values( array_filter( dvs_province_draws( $key ), 'dvs_draw_complete' ) );
			foreach ( array_slice( $draws, $offset, $n ) as $d ) {
				$html .= dvs_province_row( $key, $d );
			}
			break;
		case 'vietlott':
			$draws = dvs_vl_draws( $key, $offset + $n + 1 );
			foreach ( array_slice( $draws, $offset, $n ) as $v ) {
				$html .= dvs_vl_row( $v );
			}
			break;
		default:
			$draws = array();
	}
	return array( $html, $offset + $n < count( $draws ) ? $offset + $n : 0 );
}

function dvs_more_section( string $kind, string $key, int $offset, string $heading ): string {
	[ $items, $next ] = dvs_more_items( $kind, $key, $offset, 'region' === $kind ? DVS_PER_PAGE : 30 );
	if ( '' === $items ) {
		return '';
	}
	$id   = 'dvs-others-' . $kind;
	$cols = 'province' === $kind ? array( 'Ngày', 'Giải đặc biệt', 'Giải nhất', 'Lô tô' ) : ( 'vietlott' === $kind ? dvs_vl_cols( $key ) : array() );
	$list = 'region' === $kind
		? '<div class="dvs-stack-series" id="' . $id . '">' . $items . '</div>'
		: '<div class="dvs-slab dvs-scroller"><table class="dvs-chart dvs-chart-hist' . ( 'vietlott' === $kind ? ' dvs-chart-vlh' : '' ) . '">' . dvs_thead( $cols ) . '<tbody id="' . $id . '">' . $items . '</tbody></table></div>';
	return $heading . $list . dvs_more_button( $kind, $key, $next, $id );
}

function dvs_more_button( string $kind, string $key, int $next, string $target ): string {
	if ( $next < 1 ) {
		return '';
	}
	$url = add_query_arg(
		array(
			'kind' => $kind,
			'key'  => $key,
		),
		rest_url( 'doveso/v1/more' )
	);
	return '<div class="dvs-others"><button type="button" class="dvs-press dvs-press-others" data-dvs-more="' . esc_url( $url ) . '" data-next="' . (int) $next . '" data-target="' . esc_attr( $target ) . '">Xem thêm</button></div>';
}

function dvs_province_links( string $slug ): string {
	$code  = dvs_province( $slug )['code'];
	$links = array();
	foreach ( dvs_stat_types() as $type => $t ) {
		$links[] = array( $t['name'] . ' ' . $code, dvs_url_stats( $type, $slug ) );
	}
	$links[] = array( 'Dò vé ' . $code, add_query_arg( 'dai', $slug, dvs_url( 'do-ve-so' ) ) );
	return dvs_links_row( 'Xem thêm:', $links );
}

function dvs_view_province_date( string $slug, string $date ): string {
	$p    = dvs_province( $slug );
	$draw = null;
	foreach ( dvs_province_draws( $slug ) as $d ) {
		if ( $d['d'] === $date ) {
			$draw = $d;
			break;
		}
		if ( $d['d'] < $date ) {
			break;
		}
	}
	if ( ! $draw ) {
		foreach ( dvs_province_draws( $slug ) as $d ) {
			if ( $d['d'] < $date ) {
				wp_safe_redirect( dvs_url_province( $slug, $d['d'] ), 302, 'Xoso' );
				exit;
			}
		}
	}
	$copy = dvs_copy(
		'province',
		array(
			'province' => $slug,
			'date'     => $date,
			'dated'    => true,
		)
	);
	$copy['desc'] = dvs_draw_summary( $draw, $p['code'] . ' ' . dvs_t_date_long( $date ) );
	dvs_seo_from_copy(
		$copy,
		array(
			'canonical' => dvs_url_province( $slug, $date ),
			'noindex'   => ! $draw,
			'region'    => $p['region'],
			'date'      => $date,
		)
	);
	$main  = dvs_province_crumbs( $slug, array( array( dvs_t_date( $date ), '' ) ) );
	$main .= dvs_page_head( $copy['h1'] );
	if ( $draw ) {
		$main .= dvs_board(
			$draw,
			array(
				'single' => $slug,
				'link'   => false,
				'nav'    => true,
			)
		);
	} else {
		$near  = dvs_province_draws( $slug )[0] ?? null;
		$extra = $near ? '<p><a class="dvs-press" href="' . esc_url( dvs_url_province( $slug, $near['d'] ) ) . '">Xem kỳ gần nhất ' . esc_html( dvs_t_date( $near['d'] ) ) . '</a></p>' : '';
		$main .= dvs_empty( $p['name'] . ' không mở thưởng ngày ' . dvs_t_date( $date ) . '. Lịch mở thưởng: ' . dvs_t_weekdays( $p['days'] ) . '.', $extra );
	}
	$main .= dvs_province_links( $slug );
	$main .= dvs_more_section( 'province', $slug, dvs_draws_from( dvs_province_draws( $slug ), $date ), dvs_section( 'Sổ kết quả ' . $p['code'] . ' trước ngày ' . dvs_t_date( $date ) ) );
	return dvs_layout( $main );
}


function dvs_book_target(): string {
	$t = isset( $_GET['mien'] ) ? sanitize_key( wp_unslash( $_GET['mien'] ) ) : 'mb';
	$p = dvs_province( $t );
	return isset( dvs_regions()[ $t ] ) || ( $p && 'mb' !== $p['region'] ) ? $t : 'mb';
}

function dvs_book_choices(): array {
	return array( 7, 15, 30, 60, 100 );
}

function dvs_book_n(): int {
	$n = isset( $_GET['ky'] ) ? absint( wp_unslash( $_GET['ky'] ) ) : 15;
	return in_array( $n, dvs_book_choices(), true ) ? $n : 15;
}

function dvs_book_url( string $target, int $n = 15 ): string {
	$args = array();
	if ( 'mb' !== $target ) {
		$args['mien'] = $target;
	}
	if ( 15 !== $n ) {
		$args['ky'] = $n;
	}
	return add_query_arg( $args, dvs_url( 'so-ket-qua' ) );
}

function dvs_book_name( string $target ): string {
	return isset( dvs_regions()[ $target ] ) ? dvs_t_code( $target ) : dvs_t_province( $target ) . ' (' . dvs_province( $target )['code'] . ')';
}

function dvs_book_draws( string $target, int $n ): array {
	$draws = isset( dvs_regions()[ $target ] ) ? dvs_region_draws( $target, $n + 2 ) : dvs_province_draws( $target );
	return array_slice( array_values( array_filter( $draws, 'dvs_draw_complete' ) ), 0, $n );
}

function dvs_book_bar( string $target, int $n ): string {
	$region = isset( dvs_regions()[ $target ] ) ? $target : dvs_province( $target )['region'];
	$items  = array();
	foreach ( array( 'mb', 'mt', 'mn' ) as $r ) {
		$items[ $r ] = array( dvs_t_code( $r ), dvs_book_url( $r, $n ) );
	}
	$pick = '';
	if ( 'mb' !== $region ) {
		$pick = '<form class="dvs-chosen" data-dvs-goto><label><span class="screen-reader-text">Đài</span><select><option value="' . esc_url( dvs_book_url( $region, $n ) ) . '">' . esc_html( 'Tất cả đài ' . dvs_t_region( $region ) ) . '</option>';
		foreach ( dvs_region_provinces( $region ) as $slug => $p ) {
			$pick .= '<option value="' . esc_url( dvs_book_url( (string) $slug, $n ) ) . '"' . selected( $target, $slug, false ) . '>' . esc_html( $p['name'] ) . '</option>';
		}
		$pick .= '</select></label></form>';
	}
	$ky = array();
	foreach ( dvs_book_choices() as $c ) {
		$ky[ $c ] = dvs_book_url( $target, $c );
	}
	return dvs_statrow( dvs_tabs( $items, $region, 'Chọn miền' ), $pick . dvs_n_select( $ky, $n ) );
}

function dvs_book_table( string $target, array $draws ): string {
	$region = $draws[0]['region'];
	$multi  = 'mb' !== $region && isset( dvs_regions()[ $target ] );
	$order  = array_keys( dvs_prize_layout( $region ) );
	if ( 'mb' !== $region ) {
		$order = array_reverse( $order );
	}
	$cols  = array();
	$head  = '';
	$sub   = '';
	foreach ( $draws as $d ) {
		$ps    = 'mb' === $region ? array_slice( $d['ps'], 0, 1, true ) : ( $multi ? $d['ps'] : array( $target => $d['ps'][ $target ] ?? array() ) );
		$href  = $multi || 'mb' === $region ? dvs_url_region_date( $region, $d['d'] ) : dvs_url_province( $target, $d['d'] );
		$head .= '<th scope="colgroup" colspan="' . count( $ps ) . '" class="dvs-logbook-day"><a href="' . esc_url( $href ) . '"><b>' . esc_html( dvs_t_date( $d['d'], false ) ) . '</b><span>' . esc_html( dvs_t_weekday( $d['w'], true ) ) . '</span></a></th>';
		$first = true;
		foreach ( array_keys( $ps ) as $slug ) {
			$cols[] = array( $d, (string) $slug, $first );
			if ( $multi ) {
				$sub .= '<th scope="col" class="dvs-logbook-st' . ( $first ? ' dvs-can-first' : '' ) . '"><a href="' . esc_url( dvs_url_province( (string) $slug, $d['d'] ) ) . '" title="' . esc_attr( dvs_t_province( (string) $slug ) ) . '">' . esc_html( dvs_province( (string) $slug )['code'] ?? $slug ) . '</a></th>';
			}
			$first = false;
		}
	}
	$html  = '<div class="dvs-scroller dvs-logbook-wrap"><table class="dvs-logbook dvs-logbook-' . esc_attr( $region ) . '"><caption class="screen-reader-text">' . esc_html( 'Sổ kết quả ' . dvs_book_name( $target ) ) . '</caption><thead>';
	$html .= '<tr><th scope="col" class="dvs-logbook-p"' . ( $multi ? ' rowspan="2"' : '' ) . '>Giải</th>' . $head . '</tr>' . ( $multi ? '<tr>' . $sub . '</tr>' : '' ) . '</thead><tbody>';
	foreach ( $order as $prize ) {
		$html .= '<tr class="dvs-logbook-' . esc_attr( $prize ) . '"><th scope="row" class="dvs-logbook-p">' . esc_html( dvs_prize_label( $prize ) ) . '</th>';
		foreach ( $cols as [ $d, $slug, $first ] ) {
			$html .= '<td' . ( $first ? ' class="dvs-can-first"' : '' ) . '>';
			foreach ( (array) ( $d['ps'][ $slug ][ $prize ] ?? array() ) as $i => $num ) {
				$html .= dvs_num( (string) $num, $region, $prize, $slug . '|' . $prize . '|' . $i );
			}
			$html .= '</td>';
		}
		$html .= '</tr>';
	}
	return $html . '</tbody></table></div>';
}

function dvs_view_book(): string {
	$target = dvs_book_target();
	$n      = dvs_book_n();
	$name   = dvs_book_name( $target );
	$copy   = dvs_copy(
		'book',
		array(
			'name' => $name,
			'n'    => $n,
		)
	);
	dvs_seo_from_copy( $copy, array( 'canonical' => dvs_book_url( $target, $n ) ) );
	$main  = dvs_breadcrumbs( array( array( 'Sổ kết quả', 'mb' === $target && 15 === $n ? '' : dvs_url( 'so-ket-qua' ) ), array( $name, '' ) ) );
	$main .= dvs_page_head( $copy['h1'], $copy['lead'] );
	$main .= dvs_book_bar( $target, $n );
	$draws = dvs_book_draws( $target, $n );
	if ( ! $draws ) {
		return dvs_layout( $main . dvs_empty( 'Chưa có dữ liệu ' . $name . '.' ) );
	}
	$region = $draws[0]['region'];
	$main  .= '<section class="dvs-tablet dvs-sobook" data-region="' . esc_attr( $region ) . '"><header class="dvs-tablet-head"><h2 class="dvs-tablet-title">' . dvs_chip( $region ) . '<span>' . esc_html( 'Sổ kết quả ' . $name . ' ' . count( $draws ) . ' kỳ gần nhất' ) . '</span></h2>' . dvs_digit_switch() . '</header>' . dvs_book_table( $target, $draws ) . '</section>';
	return dvs_layout( $main );
}
