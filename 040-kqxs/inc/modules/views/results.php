<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

function kqx_view_trial(): string {
	$today  = kqx_today();
	$region = isset( $_GET['mien'] ) ? sanitize_key( wp_unslash( $_GET['mien'] ) ) : kqx_region_order()[0];
	$region = isset( kqx_regions()[ $region ] ) ? $region : 'mb';
	$copy   = kqx_copy(
		'trial',
		array(
			'date'   => $today,
			'region' => $region,
		)
	);
	kqx_seo_from_copy( $copy, array( 'canonical' => kqx_url( 'quay-thu-xo-so' ) ) );
	$items = array();
	foreach ( array( 'mb', 'mt', 'mn' ) as $r ) {
		$items[ $r ] = array( 'Quay thử ' . kqx_t_code( $r ), add_query_arg( 'mien', $r, kqx_url( 'quay-thu-xo-so' ) ) );
	}
	$main  = '<div class="kqx-navrow">' . kqx_breadcrumbs( array( array( 'Quay thử', '' ) ) ) . kqx_tabs( $items, $region, 'Chọn miền' ) . '</div>';
	$main .= kqx_page_head( $copy['h1'], $copy['lead'] );
	$draw  = kqx_waiting_draw( $region, $today );
	$board = kqx_board(
		$draw,
		array(
			'link'  => false,
			'badge' => false,
			'title' => 'Quay thử ' . kqx_t_code( $region ) . ' ' . kqx_t_weekday( kqx_date_weekday( $today ) ) . ' ' . kqx_t_date( $today ),
		)
	);
	$names = array();
	foreach ( array_keys( $draw['ps'] ) as $slug ) {
		$names[ $slug ] = kqx_t_province( (string) $slug, true );
	}
	$main .= '<div class="kqx-simulate" data-kqx-trial data-region="' . esc_attr( $region ) . '" data-names="' . esc_attr( (string) wp_json_encode( $names ) ) . '"><div class="kqx-simulate-stage">' . $board . '<button type="button" class="kqx-simulate-gobtn" data-kqx-trial-go aria-label="Bắt đầu quay thử"><i aria-hidden="true"></i><span>Quay thử</span></button></div></div>';
	return kqx_layout( $main );
}

function kqx_view_region( string $region ): string {
	$draws = kqx_region_draws( $region, KQX_PER_PAGE + 2 );
	$copy  = kqx_copy(
		'region',
		array(
			'region' => $region,
			'date'   => $draws[0]['d'] ?? kqx_today(),
			'page'   => 1,
		)
	);
	kqx_seo_from_copy(
		$copy,
		array(
			'canonical' => kqx_url_region( $region ),
			'region'    => $region,
		)
	);

	$main  = kqx_breadcrumbs( array( array( kqx_t_code( $region ), '' ) ) );
	$main .= kqx_page_head( $copy['h1'], $copy['lead'] );
	$main .= kqx_weekday_tabs( $region, '' );
	if ( empty( $draws ) ) {
		return kqx_layout( $main . kqx_empty( 'Chưa lấy được dữ liệu, vui lòng thử lại sau ít phút.' ) );
	}
	[ $top, $shown ] = kqx_current_board( $region, array( 'nav' => true ) );
	$main .= $top;
	$main .= kqx_more_section( 'region', $region, kqx_draws_from( $draws, $shown ), '<h2 class="kqx-titlebar" id="so-ket-qua">' . esc_html( 'Sổ kết quả ' . kqx_t_code( $region ) ) . '</h2>' );
	return kqx_layout( $main );
}

function kqx_view_region_weekday( string $region, string $weekday ): string {
	$draws = array_slice( kqx_weekday_draws( $region, $weekday ), 0, 8 );
	$copy  = kqx_copy(
		'region_weekday',
		array(
			'region'  => $region,
			'weekday' => $weekday,
		)
	);
	kqx_seo_from_copy(
		$copy,
		array(
			'canonical' => kqx_url_region_weekday( $region, $weekday ),
			'region'    => $region,
		)
	);
	$main  = kqx_breadcrumbs( array( array( kqx_t_code( $region ), kqx_url_region( $region ) ), array( kqx_t_weekday( $weekday ), '' ) ) );
	$main .= kqx_page_head( $copy['h1'], $copy['lead'] );
	$main .= kqx_weekday_tabs( $region, $weekday );
	$main .= empty( $draws ) ? kqx_empty( 'Chưa có dữ liệu cho ngày này.' ) : '';
	foreach ( $draws as $i => $d ) {
		$main .= kqx_board( $d, array( 'heading' => 0 === $i ? 'h2' : 'h3' ) );
	}
	return kqx_layout( $main );
}

function kqx_view_region_date( string $region, string $date ): string {
	$draw = kqx_region_draw_on( $region, $date );
	$copy = kqx_copy(
		'region_date',
		array(
			'region' => $region,
			'date'   => $date,
		)
	);
	$copy['desc'] = kqx_draw_summary( $draw, kqx_t_code( $region ) . ' ' . kqx_t_date_long( $date ) );
	kqx_seo_from_copy(
		$copy,
		array(
			'canonical' => kqx_url_region_date( $region, $date ),
			'noindex'   => ! $draw,
			'region'    => $region,
			'date'      => $date,
		)
	);
	$main  = kqx_breadcrumbs( array( array( kqx_t_code( $region ), kqx_url_region( $region ) ), array( kqx_t_date( $date ), '' ) ) );
	$main .= kqx_page_head( $copy['h1'] );
	if ( $draw ) {
		$main .= kqx_board(
			$draw,
			array(
				'nav'  => true,
				'link' => false,
			)
		);
	} elseif ( kqx_today() === $date ) {
		$main .= kqx_waiting_board( $region, $date );
	} else {
		$main .= kqx_empty( 'Không có kết quả ' . kqx_t_code( $region ) . ' ngày ' . kqx_t_date( $date ) . '.', kqx_board_nav( $region, $date ) );
	}
	$main .= kqx_same_day_links( $date, $region );
	$recent = kqx_region_draws( $region, KQX_HEAD );
	$off    = kqx_draws_from( ( end( $recent )['d'] ?? '' ) < $date ? $recent : kqx_region_draws( $region ), $date );
	$main .= kqx_more_section( 'region', $region, $off, kqx_section( 'Sổ kết quả ' . kqx_t_code( $region ) . ' trước ngày ' . kqx_t_date( $date ) ) );
	return kqx_layout( $main );
}

function kqx_draws_from( array $draws, string $date ): int {
	foreach ( $draws as $i => $d ) {
		if ( $d['d'] < $date ) {
			return (int) $i;
		}
	}
	return count( $draws );
}

function kqx_same_day_links( string $date, string $except = '' ): string {
	$links = array();
	foreach ( array_keys( kqx_regions() ) as $id ) {
		if ( $id !== $except ) {
			$links[] = array( kqx_t_code( $id ) . ' ' . kqx_t_date( $date ), kqx_url_region_date( $id, $date ) );
		}
	}
	$links[] = array( 'Cả 3 miền', kqx_url_date( $date ) );
	return kqx_links_row( 'Cùng ngày:', $links );
}

function kqx_view_date( string $date ): string {
	$copy = kqx_copy( 'date', array( 'date' => $date ) );
	kqx_seo_from_copy(
		$copy,
		array(
			'canonical' => kqx_url_date( $date ),
			'date'      => $date,
		)
	);
	$main  = kqx_breadcrumbs( array( array( 'Ngày ' . kqx_t_date( $date ), '' ) ) );
	$main .= kqx_page_head( $copy['h1'], $copy['lead'] );

	$main .= kqx_daynav( $date, kqx_date_neighbours( $date ), 'kqx_url_date', ' kqx-dayturn-folio' );

	$found = false;
	foreach ( array( 'mb', 'mt', 'mn' ) as $region ) {
		$draw = kqx_region_draw_on( $region, $date );
		if ( $draw ) {
			$found = true;
			$main .= kqx_board( $draw );
		} elseif ( kqx_today() === $date ) {
			$main .= kqx_waiting_board( $region, $date );
		}
	}
	$main .= kqx_vl_cards_on( $date );
	if ( ! $found && kqx_today() !== $date ) {
		$main .= kqx_empty( 'Không có kỳ quay nào ngày ' . kqx_t_date( $date ) . '.' );
		kqx_seo_set( array( 'noindex' => true ) );
	}
	return kqx_layout( $main );
}

function kqx_province_crumbs( string $slug, array $extra = array() ): string {
	$p = kqx_province( $slug );
	return kqx_breadcrumbs(
		array_merge(
			array(
				array( kqx_t_code( $p['region'] ), kqx_url_region( $p['region'] ) ),
				array( $p['name'], empty( $extra ) ? '' : kqx_url_province( $slug ) ),
			),
			$extra
		)
	);
}

function kqx_view_province( string $slug ): string {
	$draws  = kqx_province_draws( $slug );
	$latest = $draws[0] ?? null;
	$p      = kqx_province( $slug );
	$copy   = kqx_copy(
		'province',
		array(
			'province' => $slug,
			'date'     => $latest['d'] ?? '',
			'page'     => 1,
		)
	);
	if ( $latest ) {
		$sp = kqx_column_special( $latest['ps'][ $slug ] ?? array() );
		if ( '' !== $sp ) {
			$copy['desc'] = rtrim( $copy['desc'], '.' ) . '. Giải đặc biệt kỳ ' . kqx_t_date( $latest['d'] ) . ': ' . $sp . '.';
		}
	}
	kqx_seo_from_copy(
		$copy,
		array(
			'canonical' => kqx_url_province( $slug ),
			'region'    => $p['region'],
		)
	);
	$main  = kqx_province_crumbs( $slug );
	$main .= kqx_page_head( $copy['h1'], $copy['lead'] );
	if ( ! $latest ) {
		return kqx_layout( $main . kqx_empty( 'Chưa có dữ liệu cho đài này.' ) );
	}
	[ $top, $shown ] = kqx_current_board( $p['region'], array( 'nav' => true ), $slug );
	$main .= $top . kqx_province_links( $slug );
	$main .= kqx_more_section( 'province', $slug, kqx_draws_from( $draws, $shown ), kqx_section( 'Sổ kết quả ' . $p['code'] ) );
	return kqx_layout( $main );
}

function kqx_province_row( string $slug, array $d ): string {
	$prizes    = $d['ps'][ $slug ] ?? array();
	[ $lotos ] = kqx_loto_list( $prizes );
	return '<tr><th scope="row"><a href="' . esc_url( kqx_url_province( $slug, $d['d'] ) ) . '">' . esc_html( kqx_t_date( $d['d'] ) ) . '</a><small>' . esc_html( kqx_t_weekday( $d['w'] ) ) . '</small></th>'
		. '<td class="kqx-so-db">' . esc_html( kqx_column_special( $prizes ) ) . '</td>'
		. '<td class="kqx-so-num">' . esc_html( (string) ( $prizes['g1'][0] ?? '' ) ) . '</td>'
		. '<td class="kqx-so-loto">' . kqx_pair_chips( $lotos, substr( kqx_column_special( $prizes ), -2 ), 2 ) . '</td></tr>';
}

function kqx_more_items( string $kind, string $key, int $offset, int $n = 30 ): array {
	$html  = '';
	switch ( $kind ) {
		case 'region':
			$draws = kqx_region_draws( $key, $offset + $n + 1 );
			foreach ( array_slice( $draws, $offset, $n ) as $d ) {
				$html .= kqx_board( $d, array( 'heading' => 'h3' ) );
			}
			break;
		case 'province':
			$draws = array_values( array_filter( kqx_province_draws( $key ), 'kqx_draw_complete' ) );
			foreach ( array_slice( $draws, $offset, $n ) as $d ) {
				$html .= kqx_province_row( $key, $d );
			}
			break;
		case 'vietlott':
			$draws = kqx_vl_draws( $key, $offset + $n + 1 );
			foreach ( array_slice( $draws, $offset, $n ) as $v ) {
				$html .= kqx_vl_row( $v );
			}
			break;
		default:
			$draws = array();
	}
	return array( $html, $offset + $n < count( $draws ) ? $offset + $n : 0 );
}

function kqx_more_section( string $kind, string $key, int $offset, string $heading ): string {
	[ $items, $next ] = kqx_more_items( $kind, $key, $offset, 'region' === $kind ? KQX_PER_PAGE : 30 );
	if ( '' === $items ) {
		return '';
	}
	$id   = 'kqx-expand-' . $kind;
	$cols = 'province' === $kind ? array( 'Ngày', 'Giải đặc biệt', 'Giải nhất', 'Lô tô' ) : ( 'vietlott' === $kind ? kqx_vl_cols( $key ) : array() );
	$list = 'region' === $kind
		? '<div class="kqx-stack-catalog" id="' . $id . '">' . $items . '</div>'
		: '<div class="kqx-ticketbox kqx-glide"><table class="kqx-chart kqx-chart-hist' . ( 'vietlott' === $kind ? ' kqx-chart-vlh' : '' ) . '">' . kqx_thead( $cols ) . '<tbody id="' . $id . '">' . $items . '</tbody></table></div>';
	return $heading . $list . kqx_more_button( $kind, $key, $next, $id );
}

function kqx_more_button( string $kind, string $key, int $next, string $target ): string {
	if ( $next < 1 ) {
		return '';
	}
	$url = add_query_arg(
		array(
			'kind' => $kind,
			'key'  => $key,
		),
		rest_url( 'kqxs/v1/more' )
	);
	return '<div class="kqx-expand"><button type="button" class="kqx-action kqx-action-expand" data-kqx-more="' . esc_url( $url ) . '" data-next="' . (int) $next . '" data-target="' . esc_attr( $target ) . '">Xem thêm</button></div>';
}

function kqx_province_links( string $slug ): string {
	$code  = kqx_province( $slug )['code'];
	$links = array();
	foreach ( kqx_stat_types() as $type => $t ) {
		$links[] = array( $t['name'] . ' ' . $code, kqx_url_stats( $type, $slug ) );
	}
	$links[] = array( 'Dò vé ' . $code, add_query_arg( 'dai', $slug, kqx_url( 'do-ve-so' ) ) );
	return kqx_links_row( 'Xem thêm:', $links );
}

function kqx_view_province_date( string $slug, string $date ): string {
	$p    = kqx_province( $slug );
	$draw = null;
	foreach ( kqx_province_draws( $slug ) as $d ) {
		if ( $d['d'] === $date ) {
			$draw = $d;
			break;
		}
		if ( $d['d'] < $date ) {
			break;
		}
	}
	if ( ! $draw ) {
		foreach ( kqx_province_draws( $slug ) as $d ) {
			if ( $d['d'] < $date ) {
				wp_safe_redirect( kqx_url_province( $slug, $d['d'] ), 302, 'Xoso' );
				exit;
			}
		}
	}
	$copy = kqx_copy(
		'province',
		array(
			'province' => $slug,
			'date'     => $date,
			'dated'    => true,
		)
	);
	$copy['desc'] = kqx_draw_summary( $draw, $p['code'] . ' ' . kqx_t_date_long( $date ) );
	kqx_seo_from_copy(
		$copy,
		array(
			'canonical' => kqx_url_province( $slug, $date ),
			'noindex'   => ! $draw,
			'region'    => $p['region'],
			'date'      => $date,
		)
	);
	$main  = kqx_province_crumbs( $slug, array( array( kqx_t_date( $date ), '' ) ) );
	$main .= kqx_page_head( $copy['h1'] );
	if ( $draw ) {
		$main .= kqx_board(
			$draw,
			array(
				'single' => $slug,
				'link'   => false,
				'nav'    => true,
			)
		);
	} else {
		$near  = kqx_province_draws( $slug )[0] ?? null;
		$extra = $near ? '<p><a class="kqx-action" href="' . esc_url( kqx_url_province( $slug, $near['d'] ) ) . '">Xem kỳ gần nhất ' . esc_html( kqx_t_date( $near['d'] ) ) . '</a></p>' : '';
		$main .= kqx_empty( $p['name'] . ' không mở thưởng ngày ' . kqx_t_date( $date ) . '. Lịch mở thưởng: ' . kqx_t_weekdays( $p['days'] ) . '.', $extra );
	}
	$main .= kqx_province_links( $slug );
	$main .= kqx_more_section( 'province', $slug, kqx_draws_from( kqx_province_draws( $slug ), $date ), kqx_section( 'Sổ kết quả ' . $p['code'] . ' trước ngày ' . kqx_t_date( $date ) ) );
	return kqx_layout( $main );
}


function kqx_book_target(): string {
	$t = isset( $_GET['mien'] ) ? sanitize_key( wp_unslash( $_GET['mien'] ) ) : 'mb';
	$p = kqx_province( $t );
	return isset( kqx_regions()[ $t ] ) || ( $p && 'mb' !== $p['region'] ) ? $t : 'mb';
}

function kqx_book_choices(): array {
	return array( 7, 15, 30, 60, 100 );
}

function kqx_book_n(): int {
	$n = isset( $_GET['ky'] ) ? absint( wp_unslash( $_GET['ky'] ) ) : 15;
	return in_array( $n, kqx_book_choices(), true ) ? $n : 15;
}

function kqx_book_url( string $target, int $n = 15 ): string {
	$args = array();
	if ( 'mb' !== $target ) {
		$args['mien'] = $target;
	}
	if ( 15 !== $n ) {
		$args['ky'] = $n;
	}
	return add_query_arg( $args, kqx_url( 'so-ket-qua' ) );
}

function kqx_book_name( string $target ): string {
	return isset( kqx_regions()[ $target ] ) ? kqx_t_code( $target ) : kqx_t_province( $target ) . ' (' . kqx_province( $target )['code'] . ')';
}

function kqx_book_draws( string $target, int $n ): array {
	$draws = isset( kqx_regions()[ $target ] ) ? kqx_region_draws( $target, $n + 2 ) : kqx_province_draws( $target );
	return array_slice( array_values( array_filter( $draws, 'kqx_draw_complete' ) ), 0, $n );
}

function kqx_book_bar( string $target, int $n ): string {
	$region = isset( kqx_regions()[ $target ] ) ? $target : kqx_province( $target )['region'];
	$items  = array();
	foreach ( array( 'mb', 'mt', 'mn' ) as $r ) {
		$items[ $r ] = array( kqx_t_code( $r ), kqx_book_url( $r, $n ) );
	}
	$pick = '';
	if ( 'mb' !== $region ) {
		$pick = '<form class="kqx-choose" data-kqx-goto><label><span class="screen-reader-text">Đài</span><select><option value="' . esc_url( kqx_book_url( $region, $n ) ) . '">' . esc_html( 'Tất cả đài ' . kqx_t_region( $region ) ) . '</option>';
		foreach ( kqx_region_provinces( $region ) as $slug => $p ) {
			$pick .= '<option value="' . esc_url( kqx_book_url( (string) $slug, $n ) ) . '"' . selected( $target, $slug, false ) . '>' . esc_html( $p['name'] ) . '</option>';
		}
		$pick .= '</select></label></form>';
	}
	$ky = array();
	foreach ( kqx_book_choices() as $c ) {
		$ky[ $c ] = kqx_book_url( $target, $c );
	}
	return kqx_statrow( kqx_tabs( $items, $region, 'Chọn miền' ), $pick . kqx_n_select( $ky, $n ) );
}

function kqx_book_table( string $target, array $draws ): string {
	$region = $draws[0]['region'];
	$multi  = 'mb' !== $region && isset( kqx_regions()[ $target ] );
	$order  = array_keys( kqx_prize_layout( $region ) );
	if ( 'mb' !== $region ) {
		$order = array_reverse( $order );
	}
	$cols  = array();
	$head  = '';
	$sub   = '';
	foreach ( $draws as $d ) {
		$ps    = 'mb' === $region ? array_slice( $d['ps'], 0, 1, true ) : ( $multi ? $d['ps'] : array( $target => $d['ps'][ $target ] ?? array() ) );
		$href  = $multi || 'mb' === $region ? kqx_url_region_date( $region, $d['d'] ) : kqx_url_province( $target, $d['d'] );
		$head .= '<th scope="colgroup" colspan="' . count( $ps ) . '" class="kqx-archivebook-day"><a href="' . esc_url( $href ) . '"><b>' . esc_html( kqx_t_date( $d['d'], false ) ) . '</b><span>' . esc_html( kqx_t_weekday( $d['w'], true ) ) . '</span></a></th>';
		$first = true;
		foreach ( array_keys( $ps ) as $slug ) {
			$cols[] = array( $d, (string) $slug, $first );
			if ( $multi ) {
				$sub .= '<th scope="col" class="kqx-archivebook-st' . ( $first ? ' kqx-so-first' : '' ) . '"><a href="' . esc_url( kqx_url_province( (string) $slug, $d['d'] ) ) . '" title="' . esc_attr( kqx_t_province( (string) $slug ) ) . '">' . esc_html( kqx_province( (string) $slug )['code'] ?? $slug ) . '</a></th>';
			}
			$first = false;
		}
	}
	$html  = '<div class="kqx-glide kqx-archivebook-wrap"><table class="kqx-archivebook kqx-archivebook-' . esc_attr( $region ) . '"><caption class="screen-reader-text">' . esc_html( 'Sổ kết quả ' . kqx_book_name( $target ) ) . '</caption><thead>';
	$html .= '<tr><th scope="col" class="kqx-archivebook-p"' . ( $multi ? ' rowspan="2"' : '' ) . '>Giải</th>' . $head . '</tr>' . ( $multi ? '<tr>' . $sub . '</tr>' : '' ) . '</thead><tbody>';
	foreach ( $order as $prize ) {
		$html .= '<tr class="kqx-archivebook-' . esc_attr( $prize ) . '"><th scope="row" class="kqx-archivebook-p">' . esc_html( kqx_prize_label( $prize ) ) . '</th>';
		foreach ( $cols as [ $d, $slug, $first ] ) {
			$html .= '<td' . ( $first ? ' class="kqx-so-first"' : '' ) . '>';
			foreach ( (array) ( $d['ps'][ $slug ][ $prize ] ?? array() ) as $i => $num ) {
				$html .= kqx_num( (string) $num, $region, $prize, $slug . '|' . $prize . '|' . $i );
			}
			$html .= '</td>';
		}
		$html .= '</tr>';
	}
	return $html . '</tbody></table></div>';
}

function kqx_view_book(): string {
	$target = kqx_book_target();
	$n      = kqx_book_n();
	$name   = kqx_book_name( $target );
	$copy   = kqx_copy(
		'book',
		array(
			'name' => $name,
			'n'    => $n,
		)
	);
	kqx_seo_from_copy( $copy, array( 'canonical' => kqx_book_url( $target, $n ) ) );
	$main  = kqx_breadcrumbs( array( array( 'Sổ kết quả', 'mb' === $target && 15 === $n ? '' : kqx_url( 'so-ket-qua' ) ), array( $name, '' ) ) );
	$main .= kqx_page_head( $copy['h1'], $copy['lead'] );
	$main .= kqx_book_bar( $target, $n );
	$draws = kqx_book_draws( $target, $n );
	if ( ! $draws ) {
		return kqx_layout( $main . kqx_empty( 'Chưa có dữ liệu ' . $name . '.' ) );
	}
	$region = $draws[0]['region'];
	$main  .= '<section class="kqx-slate kqx-sobook" data-region="' . esc_attr( $region ) . '"><header class="kqx-slate-head"><h2 class="kqx-slate-title">' . kqx_chip( $region ) . '<span>' . esc_html( 'Sổ kết quả ' . $name . ' ' . count( $draws ) . ' kỳ gần nhất' ) . '</span></h2>' . kqx_digit_switch() . '</header>' . kqx_book_table( $target, $draws ) . '</section>';
	return kqx_layout( $main );
}
