<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

function tkx_view_trial(): string {
	$today  = tkx_today();
	$region = isset( $_GET['mien'] ) ? sanitize_key( wp_unslash( $_GET['mien'] ) ) : tkx_region_order()[0];
	$region = isset( tkx_regions()[ $region ] ) ? $region : 'mb';
	$copy   = tkx_copy(
		'trial',
		array(
			'date'   => $today,
			'region' => $region,
		)
	);
	tkx_seo_from_copy( $copy, array( 'canonical' => tkx_url( 'quay-thu-xo-so' ) ) );
	$items = array();
	foreach ( array( 'mb', 'mt', 'mn' ) as $r ) {
		$items[ $r ] = array( 'Quay thử ' . tkx_t_code( $r ), add_query_arg( 'mien', $r, tkx_url( 'quay-thu-xo-so' ) ) );
	}
	$main  = '<div class="tkx-siterow">' . tkx_breadcrumbs( array( array( 'Quay thử', '' ) ) ) . tkx_tabs( $items, $region, 'Chọn miền' ) . '</div>';
	$main .= tkx_page_head( $copy['h1'], $copy['lead'] );
	$draw  = tkx_waiting_draw( $region, $today );
	$board = tkx_board(
		$draw,
		array(
			'link'  => false,
			'badge' => false,
			'title' => 'Quay thử ' . tkx_t_code( $region ) . ' ' . tkx_t_weekday( tkx_date_weekday( $today ) ) . ' ' . tkx_t_date( $today ),
		)
	);
	$names = array();
	foreach ( array_keys( $draw['ps'] ) as $slug ) {
		$names[ $slug ] = tkx_t_province( (string) $slug, true );
	}
	$main .= '<div class="tkx-mockdraw" data-tkx-trial data-region="' . esc_attr( $region ) . '" data-names="' . esc_attr( (string) wp_json_encode( $names ) ) . '"><div class="tkx-mockdraw-stage">' . $board . '<button type="button" class="tkx-mockdraw-proceed" data-tkx-trial-go aria-label="Bắt đầu quay thử"><i aria-hidden="true"></i><span>Quay thử</span></button></div></div>';
	return tkx_layout( $main );
}

function tkx_view_region( string $region ): string {
	$draws = tkx_region_draws( $region, TKX_PER_PAGE + 2 );
	$copy  = tkx_copy(
		'region',
		array(
			'region' => $region,
			'date'   => $draws[0]['d'] ?? tkx_today(),
			'page'   => 1,
		)
	);
	tkx_seo_from_copy(
		$copy,
		array(
			'canonical' => tkx_url_region( $region ),
			'region'    => $region,
		)
	);

	$main  = tkx_breadcrumbs( array( array( tkx_t_code( $region ), '' ) ) );
	$main .= tkx_page_head( $copy['h1'], $copy['lead'] );
	$main .= tkx_weekday_tabs( $region, '' );
	if ( empty( $draws ) ) {
		return tkx_layout( $main . tkx_empty( 'Chưa lấy được dữ liệu, vui lòng thử lại sau ít phút.' ) );
	}
	[ $top, $shown ] = tkx_current_board( $region, array( 'nav' => true ) );
	$main .= $top;
	$main .= tkx_more_section( 'region', $region, tkx_draws_from( $draws, $shown ), '<h2 class="tkx-blockhead" id="so-ket-qua">' . esc_html( 'Sổ kết quả ' . tkx_t_code( $region ) ) . '</h2>' );
	return tkx_layout( $main );
}

function tkx_view_region_weekday( string $region, string $weekday ): string {
	$draws = array_slice( tkx_weekday_draws( $region, $weekday ), 0, 8 );
	$copy  = tkx_copy(
		'region_weekday',
		array(
			'region'  => $region,
			'weekday' => $weekday,
		)
	);
	tkx_seo_from_copy(
		$copy,
		array(
			'canonical' => tkx_url_region_weekday( $region, $weekday ),
			'region'    => $region,
		)
	);
	$main  = tkx_breadcrumbs( array( array( tkx_t_code( $region ), tkx_url_region( $region ) ), array( tkx_t_weekday( $weekday ), '' ) ) );
	$main .= tkx_page_head( $copy['h1'], $copy['lead'] );
	$main .= tkx_weekday_tabs( $region, $weekday );
	$main .= empty( $draws ) ? tkx_empty( 'Chưa có dữ liệu cho ngày này.' ) : '';
	foreach ( $draws as $i => $d ) {
		$main .= tkx_board( $d, array( 'heading' => 0 === $i ? 'h2' : 'h3' ) );
	}
	return tkx_layout( $main );
}

function tkx_view_region_date( string $region, string $date ): string {
	$draw = tkx_region_draw_on( $region, $date );
	$copy = tkx_copy(
		'region_date',
		array(
			'region' => $region,
			'date'   => $date,
		)
	);
	$copy['desc'] = tkx_draw_summary( $draw, tkx_t_code( $region ) . ' ' . tkx_t_date_long( $date ) );
	tkx_seo_from_copy(
		$copy,
		array(
			'canonical' => tkx_url_region_date( $region, $date ),
			'noindex'   => ! $draw,
			'region'    => $region,
			'date'      => $date,
		)
	);
	$main  = tkx_breadcrumbs( array( array( tkx_t_code( $region ), tkx_url_region( $region ) ), array( tkx_t_date( $date ), '' ) ) );
	$main .= tkx_page_head( $copy['h1'] );
	if ( $draw ) {
		$main .= tkx_board(
			$draw,
			array(
				'nav'  => true,
				'link' => false,
			)
		);
	} elseif ( tkx_today() === $date ) {
		$main .= tkx_waiting_board( $region, $date );
	} else {
		$main .= tkx_empty( 'Không có kết quả ' . tkx_t_code( $region ) . ' ngày ' . tkx_t_date( $date ) . '.', tkx_board_nav( $region, $date ) );
	}
	$main .= tkx_same_day_links( $date, $region );
	$recent = tkx_region_draws( $region, TKX_HEAD );
	$off    = tkx_draws_from( ( end( $recent )['d'] ?? '' ) < $date ? $recent : tkx_region_draws( $region ), $date );
	$main .= tkx_more_section( 'region', $region, $off, tkx_section( 'Sổ kết quả ' . tkx_t_code( $region ) . ' trước ngày ' . tkx_t_date( $date ) ) );
	return tkx_layout( $main );
}

function tkx_draws_from( array $draws, string $date ): int {
	foreach ( $draws as $i => $d ) {
		if ( $d['d'] < $date ) {
			return (int) $i;
		}
	}
	return count( $draws );
}

function tkx_same_day_links( string $date, string $except = '' ): string {
	$links = array();
	foreach ( array_keys( tkx_regions() ) as $id ) {
		if ( $id !== $except ) {
			$links[] = array( tkx_t_code( $id ) . ' ' . tkx_t_date( $date ), tkx_url_region_date( $id, $date ) );
		}
	}
	$links[] = array( 'Cả 3 miền', tkx_url_date( $date ) );
	return tkx_links_row( 'Cùng ngày:', $links );
}

function tkx_view_date( string $date ): string {
	$copy = tkx_copy( 'date', array( 'date' => $date ) );
	tkx_seo_from_copy(
		$copy,
		array(
			'canonical' => tkx_url_date( $date ),
			'date'      => $date,
		)
	);
	$main  = tkx_breadcrumbs( array( array( 'Ngày ' . tkx_t_date( $date ), '' ) ) );
	$main .= tkx_page_head( $copy['h1'], $copy['lead'] );

	$main .= tkx_daynav( $date, tkx_date_neighbours( $date ), 'tkx_url_date', ' tkx-daywalk-folio' );

	$found = false;
	foreach ( array( 'mb', 'mt', 'mn' ) as $region ) {
		$draw = tkx_region_draw_on( $region, $date );
		if ( $draw ) {
			$found = true;
			$main .= tkx_board( $draw );
		} elseif ( tkx_today() === $date ) {
			$main .= tkx_waiting_board( $region, $date );
		}
	}
	$main .= tkx_vl_cards_on( $date );
	if ( ! $found && tkx_today() !== $date ) {
		$main .= tkx_empty( 'Không có kỳ quay nào ngày ' . tkx_t_date( $date ) . '.' );
		tkx_seo_set( array( 'noindex' => true ) );
	}
	return tkx_layout( $main );
}

function tkx_province_crumbs( string $slug, array $extra = array() ): string {
	$p = tkx_province( $slug );
	return tkx_breadcrumbs(
		array_merge(
			array(
				array( tkx_t_code( $p['region'] ), tkx_url_region( $p['region'] ) ),
				array( $p['name'], empty( $extra ) ? '' : tkx_url_province( $slug ) ),
			),
			$extra
		)
	);
}

function tkx_view_province( string $slug ): string {
	$draws  = tkx_province_draws( $slug );
	$latest = $draws[0] ?? null;
	$p      = tkx_province( $slug );
	$copy   = tkx_copy(
		'province',
		array(
			'province' => $slug,
			'date'     => $latest['d'] ?? '',
			'page'     => 1,
		)
	);
	if ( $latest ) {
		$sp = tkx_column_special( $latest['ps'][ $slug ] ?? array() );
		if ( '' !== $sp ) {
			$copy['desc'] = rtrim( $copy['desc'], '.' ) . '. Giải đặc biệt kỳ ' . tkx_t_date( $latest['d'] ) . ': ' . $sp . '.';
		}
	}
	tkx_seo_from_copy(
		$copy,
		array(
			'canonical' => tkx_url_province( $slug ),
			'region'    => $p['region'],
		)
	);
	$main  = tkx_province_crumbs( $slug );
	$main .= tkx_page_head( $copy['h1'], $copy['lead'] );
	if ( ! $latest ) {
		return tkx_layout( $main . tkx_empty( 'Chưa có dữ liệu cho đài này.' ) );
	}
	[ $top, $shown ] = tkx_current_board( $p['region'], array( 'nav' => true ), $slug );
	$main .= $top . tkx_province_links( $slug );
	$main .= tkx_more_section( 'province', $slug, tkx_draws_from( $draws, $shown ), tkx_section( 'Sổ kết quả ' . $p['code'] ) );
	return tkx_layout( $main );
}

function tkx_province_row( string $slug, array $d ): string {
	$prizes    = $d['ps'][ $slug ] ?? array();
	[ $lotos ] = tkx_loto_list( $prizes );
	return '<tr><th scope="row"><a href="' . esc_url( tkx_url_province( $slug, $d['d'] ) ) . '">' . esc_html( tkx_t_date( $d['d'] ) ) . '</a><small>' . esc_html( tkx_t_weekday( $d['w'] ) ) . '</small></th>'
		. '<td class="tkx-can-db">' . esc_html( tkx_column_special( $prizes ) ) . '</td>'
		. '<td class="tkx-can-num">' . esc_html( (string) ( $prizes['g1'][0] ?? '' ) ) . '</td>'
		. '<td class="tkx-can-loto">' . tkx_pair_chips( $lotos, substr( tkx_column_special( $prizes ), -2 ), 2 ) . '</td></tr>';
}

function tkx_more_items( string $kind, string $key, int $offset, int $n = 30 ): array {
	$html  = '';
	switch ( $kind ) {
		case 'region':
			$draws = tkx_region_draws( $key, $offset + $n + 1 );
			foreach ( array_slice( $draws, $offset, $n ) as $d ) {
				$html .= tkx_board( $d, array( 'heading' => 'h3' ) );
			}
			break;
		case 'province':
			$draws = array_values( array_filter( tkx_province_draws( $key ), 'tkx_draw_complete' ) );
			foreach ( array_slice( $draws, $offset, $n ) as $d ) {
				$html .= tkx_province_row( $key, $d );
			}
			break;
		case 'vietlott':
			$draws = tkx_vl_draws( $key, $offset + $n + 1 );
			foreach ( array_slice( $draws, $offset, $n ) as $v ) {
				$html .= tkx_vl_row( $v );
			}
			break;
		default:
			$draws = array();
	}
	return array( $html, $offset + $n < count( $draws ) ? $offset + $n : 0 );
}

function tkx_more_section( string $kind, string $key, int $offset, string $heading ): string {
	[ $items, $next ] = tkx_more_items( $kind, $key, $offset, 'region' === $kind ? TKX_PER_PAGE : 30 );
	if ( '' === $items ) {
		return '';
	}
	$id   = 'tkx-expand-' . $kind;
	$cols = 'province' === $kind ? array( 'Ngày', 'Giải đặc biệt', 'Giải nhất', 'Lô tô' ) : ( 'vietlott' === $kind ? tkx_vl_cols( $key ) : array() );
	$list = 'region' === $kind
		? '<div class="tkx-stack-lineup" id="' . $id . '">' . $items . '</div>'
		: '<div class="tkx-slab tkx-overflow"><table class="tkx-chart tkx-chart-hist' . ( 'vietlott' === $kind ? ' tkx-chart-vlh' : '' ) . '">' . tkx_thead( $cols ) . '<tbody id="' . $id . '">' . $items . '</tbody></table></div>';
	return $heading . $list . tkx_more_button( $kind, $key, $next, $id );
}

function tkx_more_button( string $kind, string $key, int $next, string $target ): string {
	if ( $next < 1 ) {
		return '';
	}
	$url = add_query_arg(
		array(
			'kind' => $kind,
			'key'  => $key,
		),
		rest_url( 'thongkexoso/v1/more' )
	);
	return '<div class="tkx-expand"><button type="button" class="tkx-push tkx-push-expand" data-tkx-more="' . esc_url( $url ) . '" data-next="' . (int) $next . '" data-target="' . esc_attr( $target ) . '">Xem thêm</button></div>';
}

function tkx_province_links( string $slug ): string {
	$code  = tkx_province( $slug )['code'];
	$links = array();
	foreach ( tkx_stat_types() as $type => $t ) {
		$links[] = array( $t['name'] . ' ' . $code, tkx_url_stats( $type, $slug ) );
	}
	$links[] = array( 'Dò vé ' . $code, add_query_arg( 'dai', $slug, tkx_url( 'do-ve-so' ) ) );
	return tkx_links_row( 'Xem thêm:', $links );
}

function tkx_view_province_date( string $slug, string $date ): string {
	$p    = tkx_province( $slug );
	$draw = null;
	foreach ( tkx_province_draws( $slug ) as $d ) {
		if ( $d['d'] === $date ) {
			$draw = $d;
			break;
		}
		if ( $d['d'] < $date ) {
			break;
		}
	}
	if ( ! $draw ) {
		foreach ( tkx_province_draws( $slug ) as $d ) {
			if ( $d['d'] < $date ) {
				wp_safe_redirect( tkx_url_province( $slug, $d['d'] ), 302, 'Xoso' );
				exit;
			}
		}
	}
	$copy = tkx_copy(
		'province',
		array(
			'province' => $slug,
			'date'     => $date,
			'dated'    => true,
		)
	);
	$copy['desc'] = tkx_draw_summary( $draw, $p['code'] . ' ' . tkx_t_date_long( $date ) );
	tkx_seo_from_copy(
		$copy,
		array(
			'canonical' => tkx_url_province( $slug, $date ),
			'noindex'   => ! $draw,
			'region'    => $p['region'],
			'date'      => $date,
		)
	);
	$main  = tkx_province_crumbs( $slug, array( array( tkx_t_date( $date ), '' ) ) );
	$main .= tkx_page_head( $copy['h1'] );
	if ( $draw ) {
		$main .= tkx_board(
			$draw,
			array(
				'single' => $slug,
				'link'   => false,
				'nav'    => true,
			)
		);
	} else {
		$near  = tkx_province_draws( $slug )[0] ?? null;
		$extra = $near ? '<p><a class="tkx-push" href="' . esc_url( tkx_url_province( $slug, $near['d'] ) ) . '">Xem kỳ gần nhất ' . esc_html( tkx_t_date( $near['d'] ) ) . '</a></p>' : '';
		$main .= tkx_empty( $p['name'] . ' không mở thưởng ngày ' . tkx_t_date( $date ) . '. Lịch mở thưởng: ' . tkx_t_weekdays( $p['days'] ) . '.', $extra );
	}
	$main .= tkx_province_links( $slug );
	$main .= tkx_more_section( 'province', $slug, tkx_draws_from( tkx_province_draws( $slug ), $date ), tkx_section( 'Sổ kết quả ' . $p['code'] . ' trước ngày ' . tkx_t_date( $date ) ) );
	return tkx_layout( $main );
}


function tkx_book_target(): string {
	$t = isset( $_GET['mien'] ) ? sanitize_key( wp_unslash( $_GET['mien'] ) ) : 'mb';
	$p = tkx_province( $t );
	return isset( tkx_regions()[ $t ] ) || ( $p && 'mb' !== $p['region'] ) ? $t : 'mb';
}

function tkx_book_choices(): array {
	return array( 7, 15, 30, 60, 100 );
}

function tkx_book_n(): int {
	$n = isset( $_GET['ky'] ) ? absint( wp_unslash( $_GET['ky'] ) ) : 15;
	return in_array( $n, tkx_book_choices(), true ) ? $n : 15;
}

function tkx_book_url( string $target, int $n = 15 ): string {
	$args = array();
	if ( 'mb' !== $target ) {
		$args['mien'] = $target;
	}
	if ( 15 !== $n ) {
		$args['ky'] = $n;
	}
	return add_query_arg( $args, tkx_url( 'so-ket-qua' ) );
}

function tkx_book_name( string $target ): string {
	return isset( tkx_regions()[ $target ] ) ? tkx_t_code( $target ) : tkx_t_province( $target ) . ' (' . tkx_province( $target )['code'] . ')';
}

function tkx_book_draws( string $target, int $n ): array {
	$draws = isset( tkx_regions()[ $target ] ) ? tkx_region_draws( $target, $n + 2 ) : tkx_province_draws( $target );
	return array_slice( array_values( array_filter( $draws, 'tkx_draw_complete' ) ), 0, $n );
}

function tkx_book_bar( string $target, int $n ): string {
	$region = isset( tkx_regions()[ $target ] ) ? $target : tkx_province( $target )['region'];
	$items  = array();
	foreach ( array( 'mb', 'mt', 'mn' ) as $r ) {
		$items[ $r ] = array( tkx_t_code( $r ), tkx_book_url( $r, $n ) );
	}
	$pick = '';
	if ( 'mb' !== $region ) {
		$pick = '<form class="tkx-chosen" data-tkx-goto><label><span class="screen-reader-text">Đài</span><select><option value="' . esc_url( tkx_book_url( $region, $n ) ) . '">' . esc_html( 'Tất cả đài ' . tkx_t_region( $region ) ) . '</option>';
		foreach ( tkx_region_provinces( $region ) as $slug => $p ) {
			$pick .= '<option value="' . esc_url( tkx_book_url( (string) $slug, $n ) ) . '"' . selected( $target, $slug, false ) . '>' . esc_html( $p['name'] ) . '</option>';
		}
		$pick .= '</select></label></form>';
	}
	$ky = array();
	foreach ( tkx_book_choices() as $c ) {
		$ky[ $c ] = tkx_book_url( $target, $c );
	}
	return tkx_statrow( tkx_tabs( $items, $region, 'Chọn miền' ), $pick . tkx_n_select( $ky, $n ) );
}

function tkx_book_table( string $target, array $draws ): string {
	$region = $draws[0]['region'];
	$multi  = 'mb' !== $region && isset( tkx_regions()[ $target ] );
	$order  = array_keys( tkx_prize_layout( $region ) );
	if ( 'mb' !== $region ) {
		$order = array_reverse( $order );
	}
	$cols  = array();
	$head  = '';
	$sub   = '';
	foreach ( $draws as $d ) {
		$ps    = 'mb' === $region ? array_slice( $d['ps'], 0, 1, true ) : ( $multi ? $d['ps'] : array( $target => $d['ps'][ $target ] ?? array() ) );
		$href  = $multi || 'mb' === $region ? tkx_url_region_date( $region, $d['d'] ) : tkx_url_province( $target, $d['d'] );
		$head .= '<th scope="colgroup" colspan="' . count( $ps ) . '" class="tkx-resultbook-day"><a href="' . esc_url( $href ) . '"><b>' . esc_html( tkx_t_date( $d['d'], false ) ) . '</b><span>' . esc_html( tkx_t_weekday( $d['w'], true ) ) . '</span></a></th>';
		$first = true;
		foreach ( array_keys( $ps ) as $slug ) {
			$cols[] = array( $d, (string) $slug, $first );
			if ( $multi ) {
				$sub .= '<th scope="col" class="tkx-resultbook-st' . ( $first ? ' tkx-can-first' : '' ) . '"><a href="' . esc_url( tkx_url_province( (string) $slug, $d['d'] ) ) . '" title="' . esc_attr( tkx_t_province( (string) $slug ) ) . '">' . esc_html( tkx_province( (string) $slug )['code'] ?? $slug ) . '</a></th>';
			}
			$first = false;
		}
	}
	$html  = '<div class="tkx-overflow tkx-resultbook-wrap"><table class="tkx-resultbook tkx-resultbook-' . esc_attr( $region ) . '"><caption class="screen-reader-text">' . esc_html( 'Sổ kết quả ' . tkx_book_name( $target ) ) . '</caption><thead>';
	$html .= '<tr><th scope="col" class="tkx-resultbook-p"' . ( $multi ? ' rowspan="2"' : '' ) . '>Giải</th>' . $head . '</tr>' . ( $multi ? '<tr>' . $sub . '</tr>' : '' ) . '</thead><tbody>';
	foreach ( $order as $prize ) {
		$html .= '<tr class="tkx-resultbook-' . esc_attr( $prize ) . '"><th scope="row" class="tkx-resultbook-p">' . esc_html( tkx_prize_label( $prize ) ) . '</th>';
		foreach ( $cols as [ $d, $slug, $first ] ) {
			$html .= '<td' . ( $first ? ' class="tkx-can-first"' : '' ) . '>';
			foreach ( (array) ( $d['ps'][ $slug ][ $prize ] ?? array() ) as $i => $num ) {
				$html .= tkx_num( (string) $num, $region, $prize, $slug . '|' . $prize . '|' . $i );
			}
			$html .= '</td>';
		}
		$html .= '</tr>';
	}
	return $html . '</tbody></table></div>';
}

function tkx_view_book(): string {
	$target = tkx_book_target();
	$n      = tkx_book_n();
	$name   = tkx_book_name( $target );
	$copy   = tkx_copy(
		'book',
		array(
			'name' => $name,
			'n'    => $n,
		)
	);
	tkx_seo_from_copy( $copy, array( 'canonical' => tkx_book_url( $target, $n ) ) );
	$main  = tkx_breadcrumbs( array( array( 'Sổ kết quả', 'mb' === $target && 15 === $n ? '' : tkx_url( 'so-ket-qua' ) ), array( $name, '' ) ) );
	$main .= tkx_page_head( $copy['h1'], $copy['lead'] );
	$main .= tkx_book_bar( $target, $n );
	$draws = tkx_book_draws( $target, $n );
	if ( ! $draws ) {
		return tkx_layout( $main . tkx_empty( 'Chưa có dữ liệu ' . $name . '.' ) );
	}
	$region = $draws[0]['region'];
	$main  .= '<section class="tkx-result tkx-sobook" data-region="' . esc_attr( $region ) . '"><header class="tkx-result-head"><h2 class="tkx-result-title">' . tkx_chip( $region ) . '<span>' . esc_html( 'Sổ kết quả ' . $name . ' ' . count( $draws ) . ' kỳ gần nhất' ) . '</span></h2>' . tkx_digit_switch() . '</header>' . tkx_book_table( $target, $draws ) . '</section>';
	return tkx_layout( $main );
}
