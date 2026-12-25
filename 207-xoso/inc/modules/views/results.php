<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

function xs_view_trial(): string {
	$today  = xs_today();
	$region = isset( $_GET['mien'] ) ? sanitize_key( wp_unslash( $_GET['mien'] ) ) : xs_region_order()[0];
	$region = isset( xs_regions()[ $region ] ) ? $region : 'mb';
	$copy   = xs_copy(
		'trial',
		array(
			'date'   => $today,
			'region' => $region,
		)
	);
	xs_seo_from_copy( $copy, array( 'canonical' => xs_url( 'quay-thu-xo-so' ) ) );
	$items = array();
	foreach ( array( 'mb', 'mt', 'mn' ) as $r ) {
		$items[ $r ] = array( 'Quay thử ' . xs_t_code( $r ), add_query_arg( 'mien', $r, xs_url( 'quay-thu-xo-so' ) ) );
	}
	$main  = '<div class="xs-crumbrow">' . xs_breadcrumbs( array( array( 'Quay thử', '' ) ) ) . xs_tabs( $items, $region, 'Chọn miền' ) . '</div>';
	$main .= xs_page_head( $copy['h1'], $copy['lead'] );
	$draw  = xs_waiting_draw( $region, $today );
	$board = xs_board(
		$draw,
		array(
			'link'  => false,
			'badge' => false,
			'title' => 'Quay thử ' . xs_t_code( $region ) . ' ' . xs_t_weekday( xs_date_weekday( $today ) ) . ' ' . xs_t_date( $today ),
		)
	);
	$names = array();
	foreach ( array_keys( $draw['ps'] ) as $slug ) {
		$names[ $slug ] = xs_t_province( (string) $slug, true );
	}
	$main .= '<div class="xs-trial" data-xs-trial data-region="' . esc_attr( $region ) . '" data-names="' . esc_attr( (string) wp_json_encode( $names ) ) . '"><div class="xs-trial-stage">' . $board . '<button type="button" class="xs-trial-go" data-xs-trial-go aria-label="Bắt đầu quay thử"><i aria-hidden="true"></i><span>Quay thử</span></button></div></div>';
	return xs_layout( $main );
}

function xs_view_region( string $region ): string {
	$draws = xs_region_draws( $region, XS_PER_PAGE + 2 );
	$copy  = xs_copy(
		'region',
		array(
			'region' => $region,
			'date'   => $draws[0]['d'] ?? xs_today(),
			'page'   => 1,
		)
	);
	xs_seo_from_copy(
		$copy,
		array(
			'canonical' => xs_url_region( $region ),
			'region'    => $region,
		)
	);

	$main  = xs_breadcrumbs( array( array( xs_t_code( $region ), '' ) ) );
	$main .= xs_page_head( $copy['h1'], $copy['lead'] );
	$main .= xs_weekday_tabs( $region, '' );
	if ( empty( $draws ) ) {
		return xs_layout( $main . xs_empty( 'Chưa lấy được dữ liệu, vui lòng thử lại sau ít phút.' ) );
	}
	[ $top, $shown ] = xs_current_board( $region, array( 'nav' => true ) );
	$main .= $top;
	$main .= xs_more_section( 'region', $region, xs_draws_from( $draws, $shown ), '<h2 class="xs-sec" id="so-ket-qua">' . esc_html( 'Sổ kết quả ' . xs_t_code( $region ) ) . '</h2>' );
	return xs_layout( $main );
}

function xs_view_region_weekday( string $region, string $weekday ): string {
	$draws = array_slice( xs_weekday_draws( $region, $weekday ), 0, 8 );
	$copy  = xs_copy(
		'region_weekday',
		array(
			'region'  => $region,
			'weekday' => $weekday,
		)
	);
	xs_seo_from_copy(
		$copy,
		array(
			'canonical' => xs_url_region_weekday( $region, $weekday ),
			'region'    => $region,
		)
	);
	$main  = xs_breadcrumbs( array( array( xs_t_code( $region ), xs_url_region( $region ) ), array( xs_t_weekday( $weekday ), '' ) ) );
	$main .= xs_page_head( $copy['h1'], $copy['lead'] );
	$main .= xs_weekday_tabs( $region, $weekday );
	$main .= empty( $draws ) ? xs_empty( 'Chưa có dữ liệu cho ngày này.' ) : '';
	foreach ( $draws as $i => $d ) {
		$main .= xs_board( $d, array( 'heading' => 0 === $i ? 'h2' : 'h3' ) );
	}
	return xs_layout( $main );
}

function xs_view_region_date( string $region, string $date ): string {
	$draw = xs_region_draw_on( $region, $date );
	$copy = xs_copy(
		'region_date',
		array(
			'region' => $region,
			'date'   => $date,
		)
	);
	$copy['desc'] = xs_draw_summary( $draw, xs_t_code( $region ) . ' ' . xs_t_date_long( $date ) );
	xs_seo_from_copy(
		$copy,
		array(
			'canonical' => xs_url_region_date( $region, $date ),
			'noindex'   => ! $draw,
			'region'    => $region,
			'date'      => $date,
		)
	);
	$main  = xs_breadcrumbs( array( array( xs_t_code( $region ), xs_url_region( $region ) ), array( xs_t_date( $date ), '' ) ) );
	$main .= xs_page_head( $copy['h1'] );
	if ( $draw ) {
		$main .= xs_board(
			$draw,
			array(
				'nav'  => true,
				'link' => false,
			)
		);
	} elseif ( xs_today() === $date ) {
		$main .= xs_waiting_board( $region, $date );
	} else {
		$main .= xs_empty( 'Không có kết quả ' . xs_t_code( $region ) . ' ngày ' . xs_t_date( $date ) . '.', xs_board_nav( $region, $date ) );
	}
	$main .= xs_same_day_links( $date, $region );
	$recent = xs_region_draws( $region, XS_HEAD );
	$off    = xs_draws_from( ( end( $recent )['d'] ?? '' ) < $date ? $recent : xs_region_draws( $region ), $date );
	$main .= xs_more_section( 'region', $region, $off, xs_section( 'Sổ kết quả ' . xs_t_code( $region ) . ' trước ngày ' . xs_t_date( $date ) ) );
	return xs_layout( $main );
}

function xs_draws_from( array $draws, string $date ): int {
	foreach ( $draws as $i => $d ) {
		if ( $d['d'] < $date ) {
			return (int) $i;
		}
	}
	return count( $draws );
}

function xs_same_day_links( string $date, string $except = '' ): string {
	$links = array();
	foreach ( array_keys( xs_regions() ) as $id ) {
		if ( $id !== $except ) {
			$links[] = array( xs_t_code( $id ) . ' ' . xs_t_date( $date ), xs_url_region_date( $id, $date ) );
		}
	}
	$links[] = array( 'Cả 3 miền', xs_url_date( $date ) );
	return xs_links_row( 'Cùng ngày:', $links );
}

function xs_view_date( string $date ): string {
	$copy = xs_copy( 'date', array( 'date' => $date ) );
	xs_seo_from_copy(
		$copy,
		array(
			'canonical' => xs_url_date( $date ),
			'date'      => $date,
		)
	);
	$main  = xs_breadcrumbs( array( array( 'Ngày ' . xs_t_date( $date ), '' ) ) );
	$main .= xs_page_head( $copy['h1'], $copy['lead'] );

	$main .= xs_daynav( $date, xs_date_neighbours( $date ), 'xs_url_date', ' xs-daynav-page' );

	$found = false;
	foreach ( array( 'mb', 'mt', 'mn' ) as $region ) {
		$draw = xs_region_draw_on( $region, $date );
		if ( $draw ) {
			$found = true;
			$main .= xs_board( $draw );
		} elseif ( xs_today() === $date ) {
			$main .= xs_waiting_board( $region, $date );
		}
	}
	$main .= xs_vl_cards_on( $date );
	if ( ! $found && xs_today() !== $date ) {
		$main .= xs_empty( 'Không có kỳ quay nào ngày ' . xs_t_date( $date ) . '.' );
		xs_seo_set( array( 'noindex' => true ) );
	}
	return xs_layout( $main );
}

function xs_province_crumbs( string $slug, array $extra = array() ): string {
	$p = xs_province( $slug );
	return xs_breadcrumbs(
		array_merge(
			array(
				array( xs_t_code( $p['region'] ), xs_url_region( $p['region'] ) ),
				array( $p['name'], empty( $extra ) ? '' : xs_url_province( $slug ) ),
			),
			$extra
		)
	);
}

function xs_view_province( string $slug ): string {
	$draws  = xs_province_draws( $slug );
	$latest = $draws[0] ?? null;
	$p      = xs_province( $slug );
	$copy   = xs_copy(
		'province',
		array(
			'province' => $slug,
			'date'     => $latest['d'] ?? '',
			'page'     => 1,
		)
	);
	if ( $latest ) {
		$sp = xs_column_special( $latest['ps'][ $slug ] ?? array() );
		if ( '' !== $sp ) {
			$copy['desc'] = rtrim( $copy['desc'], '.' ) . '. Giải đặc biệt kỳ ' . xs_t_date( $latest['d'] ) . ': ' . $sp . '.';
		}
	}
	xs_seo_from_copy(
		$copy,
		array(
			'canonical' => xs_url_province( $slug ),
			'region'    => $p['region'],
		)
	);
	$main  = xs_province_crumbs( $slug );
	$main .= xs_page_head( $copy['h1'], $copy['lead'] );
	if ( ! $latest ) {
		return xs_layout( $main . xs_empty( 'Chưa có dữ liệu cho đài này.' ) );
	}
	[ $top, $shown ] = xs_current_board( $p['region'], array( 'nav' => true ), $slug );
	$main .= $top . xs_province_links( $slug );
	$main .= xs_more_section( 'province', $slug, xs_draws_from( $draws, $shown ), xs_section( 'Sổ kết quả ' . $p['code'] ) );
	return xs_layout( $main );
}

function xs_province_row( string $slug, array $d ): string {
	$prizes    = $d['ps'][ $slug ] ?? array();
	[ $lotos ] = xs_loto_list( $prizes );
	return '<tr><th scope="row"><a href="' . esc_url( xs_url_province( $slug, $d['d'] ) ) . '">' . esc_html( xs_t_date( $d['d'] ) ) . '</a><small>' . esc_html( xs_t_weekday( $d['w'] ) ) . '</small></th>'
		. '<td class="xs-is-db">' . esc_html( xs_column_special( $prizes ) ) . '</td>'
		. '<td class="xs-is-num">' . esc_html( (string) ( $prizes['g1'][0] ?? '' ) ) . '</td>'
		. '<td class="xs-is-loto">' . xs_pair_chips( $lotos, substr( xs_column_special( $prizes ), -2 ), 2 ) . '</td></tr>';
}

function xs_more_items( string $kind, string $key, int $offset, int $n = 30 ): array {
	$html  = '';
	switch ( $kind ) {
		case 'region':
			$draws = xs_region_draws( $key, $offset + $n + 1 );
			foreach ( array_slice( $draws, $offset, $n ) as $d ) {
				$html .= xs_board( $d, array( 'heading' => 'h3' ) );
			}
			break;
		case 'province':
			$draws = array_values( array_filter( xs_province_draws( $key ), 'xs_draw_complete' ) );
			foreach ( array_slice( $draws, $offset, $n ) as $d ) {
				$html .= xs_province_row( $key, $d );
			}
			break;
		case 'vietlott':
			$draws = xs_vl_draws( $key, $offset + $n + 1 );
			foreach ( array_slice( $draws, $offset, $n ) as $v ) {
				$html .= xs_vl_row( $v );
			}
			break;
		default:
			$draws = array();
	}
	return array( $html, $offset + $n < count( $draws ) ? $offset + $n : 0 );
}

function xs_more_section( string $kind, string $key, int $offset, string $heading ): string {
	[ $items, $next ] = xs_more_items( $kind, $key, $offset, 'region' === $kind ? XS_PER_PAGE : 30 );
	if ( '' === $items ) {
		return '';
	}
	$id   = 'xs-more-' . $kind;
	$cols = 'province' === $kind ? array( 'Ngày', 'Giải đặc biệt', 'Giải nhất', 'Lô tô' ) : ( 'vietlott' === $kind ? xs_vl_cols( $key ) : array() );
	$list = 'region' === $kind
		? '<div class="xs-stack-list" id="' . $id . '">' . $items . '</div>'
		: '<div class="xs-card xs-scroll"><table class="xs-tbl xs-tbl-hist' . ( 'vietlott' === $kind ? ' xs-tbl-vlh' : '' ) . '">' . xs_thead( $cols ) . '<tbody id="' . $id . '">' . $items . '</tbody></table></div>';
	return $heading . $list . xs_more_button( $kind, $key, $next, $id );
}

function xs_more_button( string $kind, string $key, int $next, string $target ): string {
	if ( $next < 1 ) {
		return '';
	}
	$url = add_query_arg(
		array(
			'kind' => $kind,
			'key'  => $key,
		),
		rest_url( 'xoso/v1/more' )
	);
	return '<div class="xs-more"><button type="button" class="xs-btn xs-btn-more" data-xs-more="' . esc_url( $url ) . '" data-next="' . (int) $next . '" data-target="' . esc_attr( $target ) . '">Xem thêm</button></div>';
}

function xs_province_links( string $slug ): string {
	$code  = xs_province( $slug )['code'];
	$links = array();
	foreach ( xs_stat_types() as $type => $t ) {
		$links[] = array( $t['name'] . ' ' . $code, xs_url_stats( $type, $slug ) );
	}
	$links[] = array( 'Dò vé ' . $code, add_query_arg( 'dai', $slug, xs_url( 'do-ve-so' ) ) );
	return xs_links_row( 'Xem thêm:', $links );
}

function xs_view_province_date( string $slug, string $date ): string {
	$p    = xs_province( $slug );
	$draw = null;
	foreach ( xs_province_draws( $slug ) as $d ) {
		if ( $d['d'] === $date ) {
			$draw = $d;
			break;
		}
		if ( $d['d'] < $date ) {
			break;
		}
	}
	if ( ! $draw ) {
		foreach ( xs_province_draws( $slug ) as $d ) {
			if ( $d['d'] < $date ) {
				wp_safe_redirect( xs_url_province( $slug, $d['d'] ), 302, 'Xoso' );
				exit;
			}
		}
	}
	$copy = xs_copy(
		'province',
		array(
			'province' => $slug,
			'date'     => $date,
			'dated'    => true,
		)
	);
	$copy['desc'] = xs_draw_summary( $draw, $p['code'] . ' ' . xs_t_date_long( $date ) );
	xs_seo_from_copy(
		$copy,
		array(
			'canonical' => xs_url_province( $slug, $date ),
			'noindex'   => ! $draw,
			'region'    => $p['region'],
			'date'      => $date,
		)
	);
	$main  = xs_province_crumbs( $slug, array( array( xs_t_date( $date ), '' ) ) );
	$main .= xs_page_head( $copy['h1'] );
	if ( $draw ) {
		$main .= xs_board(
			$draw,
			array(
				'single' => $slug,
				'link'   => false,
				'nav'    => true,
			)
		);
	} else {
		$near  = xs_province_draws( $slug )[0] ?? null;
		$extra = $near ? '<p><a class="xs-btn" href="' . esc_url( xs_url_province( $slug, $near['d'] ) ) . '">Xem kỳ gần nhất ' . esc_html( xs_t_date( $near['d'] ) ) . '</a></p>' : '';
		$main .= xs_empty( $p['name'] . ' không mở thưởng ngày ' . xs_t_date( $date ) . '. Lịch mở thưởng: ' . xs_t_weekdays( $p['days'] ) . '.', $extra );
	}
	$main .= xs_province_links( $slug );
	$main .= xs_more_section( 'province', $slug, xs_draws_from( xs_province_draws( $slug ), $date ), xs_section( 'Sổ kết quả ' . $p['code'] . ' trước ngày ' . xs_t_date( $date ) ) );
	return xs_layout( $main );
}


function xs_book_target(): string {
	$t = isset( $_GET['mien'] ) ? sanitize_key( wp_unslash( $_GET['mien'] ) ) : 'mb';
	$p = xs_province( $t );
	return isset( xs_regions()[ $t ] ) || ( $p && 'mb' !== $p['region'] ) ? $t : 'mb';
}

function xs_book_choices(): array {
	return array( 7, 15, 30, 60, 100 );
}

function xs_book_n(): int {
	$n = isset( $_GET['ky'] ) ? absint( wp_unslash( $_GET['ky'] ) ) : 15;
	return in_array( $n, xs_book_choices(), true ) ? $n : 15;
}

function xs_book_url( string $target, int $n = 15 ): string {
	$args = array();
	if ( 'mb' !== $target ) {
		$args['mien'] = $target;
	}
	if ( 15 !== $n ) {
		$args['ky'] = $n;
	}
	return add_query_arg( $args, xs_url( 'so-ket-qua' ) );
}

function xs_book_name( string $target ): string {
	return isset( xs_regions()[ $target ] ) ? xs_t_code( $target ) : xs_t_province( $target ) . ' (' . xs_province( $target )['code'] . ')';
}

function xs_book_draws( string $target, int $n ): array {
	$draws = isset( xs_regions()[ $target ] ) ? xs_region_draws( $target, $n + 2 ) : xs_province_draws( $target );
	return array_slice( array_values( array_filter( $draws, 'xs_draw_complete' ) ), 0, $n );
}

function xs_book_bar( string $target, int $n ): string {
	$region = isset( xs_regions()[ $target ] ) ? $target : xs_province( $target )['region'];
	$items  = array();
	foreach ( array( 'mb', 'mt', 'mn' ) as $r ) {
		$items[ $r ] = array( xs_t_code( $r ), xs_book_url( $r, $n ) );
	}
	$pick = '';
	if ( 'mb' !== $region ) {
		$pick = '<form class="xs-pick" data-xs-goto><label><span class="screen-reader-text">Đài</span><select><option value="' . esc_url( xs_book_url( $region, $n ) ) . '">' . esc_html( 'Tất cả đài ' . xs_t_region( $region ) ) . '</option>';
		foreach ( xs_region_provinces( $region ) as $slug => $p ) {
			$pick .= '<option value="' . esc_url( xs_book_url( (string) $slug, $n ) ) . '"' . selected( $target, $slug, false ) . '>' . esc_html( $p['name'] ) . '</option>';
		}
		$pick .= '</select></label></form>';
	}
	$ky = array();
	foreach ( xs_book_choices() as $c ) {
		$ky[ $c ] = xs_book_url( $target, $c );
	}
	return xs_statrow( xs_tabs( $items, $region, 'Chọn miền' ), $pick . xs_n_select( $ky, $n ) );
}

function xs_book_table( string $target, array $draws ): string {
	$region = $draws[0]['region'];
	$multi  = 'mb' !== $region && isset( xs_regions()[ $target ] );
	$order  = array_keys( xs_prize_layout( $region ) );
	if ( 'mb' !== $region ) {
		$order = array_reverse( $order );
	}
	$cols  = array();
	$head  = '';
	$sub   = '';
	foreach ( $draws as $d ) {
		$ps    = 'mb' === $region ? array_slice( $d['ps'], 0, 1, true ) : ( $multi ? $d['ps'] : array( $target => $d['ps'][ $target ] ?? array() ) );
		$href  = $multi || 'mb' === $region ? xs_url_region_date( $region, $d['d'] ) : xs_url_province( $target, $d['d'] );
		$head .= '<th scope="colgroup" colspan="' . count( $ps ) . '" class="xs-sbk-day"><a href="' . esc_url( $href ) . '"><b>' . esc_html( xs_t_date( $d['d'], false ) ) . '</b><span>' . esc_html( xs_t_weekday( $d['w'], true ) ) . '</span></a></th>';
		$first = true;
		foreach ( array_keys( $ps ) as $slug ) {
			$cols[] = array( $d, (string) $slug, $first );
			if ( $multi ) {
				$sub .= '<th scope="col" class="xs-sbk-st' . ( $first ? ' xs-is-first' : '' ) . '"><a href="' . esc_url( xs_url_province( (string) $slug, $d['d'] ) ) . '" title="' . esc_attr( xs_t_province( (string) $slug ) ) . '">' . esc_html( xs_province( (string) $slug )['code'] ?? $slug ) . '</a></th>';
			}
			$first = false;
		}
	}
	$html  = '<div class="xs-scroll xs-sbk-wrap"><table class="xs-sbk xs-sbk-' . esc_attr( $region ) . '"><caption class="screen-reader-text">' . esc_html( 'Sổ kết quả ' . xs_book_name( $target ) ) . '</caption><thead>';
	$html .= '<tr><th scope="col" class="xs-sbk-p"' . ( $multi ? ' rowspan="2"' : '' ) . '>Giải</th>' . $head . '</tr>' . ( $multi ? '<tr>' . $sub . '</tr>' : '' ) . '</thead><tbody>';
	foreach ( $order as $prize ) {
		$html .= '<tr class="xs-sbk-' . esc_attr( $prize ) . '"><th scope="row" class="xs-sbk-p">' . esc_html( xs_prize_label( $prize ) ) . '</th>';
		foreach ( $cols as [ $d, $slug, $first ] ) {
			$html .= '<td' . ( $first ? ' class="xs-is-first"' : '' ) . '>';
			foreach ( (array) ( $d['ps'][ $slug ][ $prize ] ?? array() ) as $i => $num ) {
				$html .= xs_num( (string) $num, $region, $prize, $slug . '|' . $prize . '|' . $i );
			}
			$html .= '</td>';
		}
		$html .= '</tr>';
	}
	return $html . '</tbody></table></div>';
}

function xs_view_book(): string {
	$target = xs_book_target();
	$n      = xs_book_n();
	$name   = xs_book_name( $target );
	$copy   = xs_copy(
		'book',
		array(
			'name' => $name,
			'n'    => $n,
		)
	);
	xs_seo_from_copy( $copy, array( 'canonical' => xs_book_url( $target, $n ) ) );
	$main  = xs_breadcrumbs( array( array( 'Sổ kết quả', 'mb' === $target && 15 === $n ? '' : xs_url( 'so-ket-qua' ) ), array( $name, '' ) ) );
	$main .= xs_page_head( $copy['h1'], $copy['lead'] );
	$main .= xs_book_bar( $target, $n );
	$draws = xs_book_draws( $target, $n );
	if ( ! $draws ) {
		return xs_layout( $main . xs_empty( 'Chưa có dữ liệu ' . $name . '.' ) );
	}
	$region = $draws[0]['region'];
	$main  .= '<section class="xs-bd xs-sobook" data-region="' . esc_attr( $region ) . '"><header class="xs-bd-head"><h2 class="xs-bd-title">' . xs_chip( $region ) . '<span>' . esc_html( 'Sổ kết quả ' . $name . ' ' . count( $draws ) . ' kỳ gần nhất' ) . '</span></h2>' . xs_digit_switch() . '</header>' . xs_book_table( $target, $draws ) . '</section>';
	return xs_layout( $main );
}
