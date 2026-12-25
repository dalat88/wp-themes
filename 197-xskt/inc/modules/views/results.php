<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

function skt_view_trial(): string {
	$today  = skt_today();
	$region = isset( $_GET['mien'] ) ? sanitize_key( wp_unslash( $_GET['mien'] ) ) : skt_region_order()[0];
	$region = isset( skt_regions()[ $region ] ) ? $region : 'mb';
	$copy   = skt_copy(
		'trial',
		array(
			'date'   => $today,
			'region' => $region,
		)
	);
	skt_seo_from_copy( $copy, array( 'canonical' => skt_url( 'quay-thu-xo-so' ) ) );
	$items = array();
	foreach ( array( 'mb', 'mt', 'mn' ) as $r ) {
		$items[ $r ] = array( 'Quay thử ' . skt_t_code( $r ), add_query_arg( 'mien', $r, skt_url( 'quay-thu-xo-so' ) ) );
	}
	$main  = '<div class="skt-whererow">' . skt_breadcrumbs( array( array( 'Quay thử', '' ) ) ) . skt_tabs( $items, $region, 'Chọn miền' ) . '</div>';
	$main .= skt_page_head( $copy['h1'], $copy['lead'] );
	$draw  = skt_waiting_draw( $region, $today );
	$board = skt_board(
		$draw,
		array(
			'link'  => false,
			'badge' => false,
			'title' => 'Quay thử ' . skt_t_code( $region ) . ' ' . skt_t_weekday( skt_date_weekday( $today ) ) . ' ' . skt_t_date( $today ),
		)
	);
	$names = array();
	foreach ( array_keys( $draw['ps'] ) as $slug ) {
		$names[ $slug ] = skt_t_province( (string) $slug, true );
	}
	$main .= '<div class="skt-sample" data-skt-trial data-region="' . esc_attr( $region ) . '" data-names="' . esc_attr( (string) wp_json_encode( $names ) ) . '"><div class="skt-sample-stage">' . $board . '<button type="button" class="skt-sample-onward" data-skt-trial-go aria-label="Bắt đầu quay thử"><i aria-hidden="true"></i><span>Quay thử</span></button></div></div>';
	return skt_layout( $main );
}

function skt_view_region( string $region ): string {
	$draws = skt_region_draws( $region, SKT_PER_PAGE + 2 );
	$copy  = skt_copy(
		'region',
		array(
			'region' => $region,
			'date'   => $draws[0]['d'] ?? skt_today(),
			'page'   => 1,
		)
	);
	skt_seo_from_copy(
		$copy,
		array(
			'canonical' => skt_url_region( $region ),
			'region'    => $region,
		)
	);

	$main  = skt_breadcrumbs( array( array( skt_t_code( $region ), '' ) ) );
	$main .= skt_page_head( $copy['h1'], $copy['lead'] );
	$main .= skt_weekday_tabs( $region, '' );
	if ( empty( $draws ) ) {
		return skt_layout( $main . skt_empty( 'Chưa lấy được dữ liệu, vui lòng thử lại sau ít phút.' ) );
	}
	[ $top, $shown ] = skt_current_board( $region, array( 'nav' => true ) );
	$main .= $top;
	$main .= skt_more_section( 'region', $region, skt_draws_from( $draws, $shown ), '<h2 class="skt-partname" id="so-ket-qua">' . esc_html( 'Sổ kết quả ' . skt_t_code( $region ) ) . '</h2>' );
	return skt_layout( $main );
}

function skt_view_region_weekday( string $region, string $weekday ): string {
	$draws = array_slice( skt_weekday_draws( $region, $weekday ), 0, 8 );
	$copy  = skt_copy(
		'region_weekday',
		array(
			'region'  => $region,
			'weekday' => $weekday,
		)
	);
	skt_seo_from_copy(
		$copy,
		array(
			'canonical' => skt_url_region_weekday( $region, $weekday ),
			'region'    => $region,
		)
	);
	$main  = skt_breadcrumbs( array( array( skt_t_code( $region ), skt_url_region( $region ) ), array( skt_t_weekday( $weekday ), '' ) ) );
	$main .= skt_page_head( $copy['h1'], $copy['lead'] );
	$main .= skt_weekday_tabs( $region, $weekday );
	$main .= empty( $draws ) ? skt_empty( 'Chưa có dữ liệu cho ngày này.' ) : '';
	foreach ( $draws as $i => $d ) {
		$main .= skt_board( $d, array( 'heading' => 0 === $i ? 'h2' : 'h3' ) );
	}
	return skt_layout( $main );
}

function skt_view_region_date( string $region, string $date ): string {
	$draw = skt_region_draw_on( $region, $date );
	$copy = skt_copy(
		'region_date',
		array(
			'region' => $region,
			'date'   => $date,
		)
	);
	$copy['desc'] = skt_draw_summary( $draw, skt_t_code( $region ) . ' ' . skt_t_date_long( $date ) );
	skt_seo_from_copy(
		$copy,
		array(
			'canonical' => skt_url_region_date( $region, $date ),
			'noindex'   => ! $draw,
			'region'    => $region,
			'date'      => $date,
		)
	);
	$main  = skt_breadcrumbs( array( array( skt_t_code( $region ), skt_url_region( $region ) ), array( skt_t_date( $date ), '' ) ) );
	$main .= skt_page_head( $copy['h1'] );
	if ( $draw ) {
		$main .= skt_board(
			$draw,
			array(
				'nav'  => true,
				'link' => false,
			)
		);
	} elseif ( skt_today() === $date ) {
		$main .= skt_waiting_board( $region, $date );
	} else {
		$main .= skt_empty( 'Không có kết quả ' . skt_t_code( $region ) . ' ngày ' . skt_t_date( $date ) . '.', skt_board_nav( $region, $date ) );
	}
	$main .= skt_same_day_links( $date, $region );
	$recent = skt_region_draws( $region, SKT_HEAD );
	$off    = skt_draws_from( ( end( $recent )['d'] ?? '' ) < $date ? $recent : skt_region_draws( $region ), $date );
	$main .= skt_more_section( 'region', $region, $off, skt_section( 'Sổ kết quả ' . skt_t_code( $region ) . ' trước ngày ' . skt_t_date( $date ) ) );
	return skt_layout( $main );
}

function skt_draws_from( array $draws, string $date ): int {
	foreach ( $draws as $i => $d ) {
		if ( $d['d'] < $date ) {
			return (int) $i;
		}
	}
	return count( $draws );
}

function skt_same_day_links( string $date, string $except = '' ): string {
	$links = array();
	foreach ( array_keys( skt_regions() ) as $id ) {
		if ( $id !== $except ) {
			$links[] = array( skt_t_code( $id ) . ' ' . skt_t_date( $date ), skt_url_region_date( $id, $date ) );
		}
	}
	$links[] = array( 'Cả 3 miền', skt_url_date( $date ) );
	return skt_links_row( 'Cùng ngày:', $links );
}

function skt_view_date( string $date ): string {
	$copy = skt_copy( 'date', array( 'date' => $date ) );
	skt_seo_from_copy(
		$copy,
		array(
			'canonical' => skt_url_date( $date ),
			'date'      => $date,
		)
	);
	$main  = skt_breadcrumbs( array( array( 'Ngày ' . skt_t_date( $date ), '' ) ) );
	$main .= skt_page_head( $copy['h1'], $copy['lead'] );

	$main .= skt_daynav( $date, skt_date_neighbours( $date ), 'skt_url_date', ' skt-dayshift-folio' );

	$found = false;
	foreach ( array( 'mb', 'mt', 'mn' ) as $region ) {
		$draw = skt_region_draw_on( $region, $date );
		if ( $draw ) {
			$found = true;
			$main .= skt_board( $draw );
		} elseif ( skt_today() === $date ) {
			$main .= skt_waiting_board( $region, $date );
		}
	}
	$main .= skt_vl_cards_on( $date );
	if ( ! $found && skt_today() !== $date ) {
		$main .= skt_empty( 'Không có kỳ quay nào ngày ' . skt_t_date( $date ) . '.' );
		skt_seo_set( array( 'noindex' => true ) );
	}
	return skt_layout( $main );
}

function skt_province_crumbs( string $slug, array $extra = array() ): string {
	$p = skt_province( $slug );
	return skt_breadcrumbs(
		array_merge(
			array(
				array( skt_t_code( $p['region'] ), skt_url_region( $p['region'] ) ),
				array( $p['name'], empty( $extra ) ? '' : skt_url_province( $slug ) ),
			),
			$extra
		)
	);
}

function skt_view_province( string $slug ): string {
	$draws  = skt_province_draws( $slug );
	$latest = $draws[0] ?? null;
	$p      = skt_province( $slug );
	$copy   = skt_copy(
		'province',
		array(
			'province' => $slug,
			'date'     => $latest['d'] ?? '',
			'page'     => 1,
		)
	);
	if ( $latest ) {
		$sp = skt_column_special( $latest['ps'][ $slug ] ?? array() );
		if ( '' !== $sp ) {
			$copy['desc'] = rtrim( $copy['desc'], '.' ) . '. Giải đặc biệt kỳ ' . skt_t_date( $latest['d'] ) . ': ' . $sp . '.';
		}
	}
	skt_seo_from_copy(
		$copy,
		array(
			'canonical' => skt_url_province( $slug ),
			'region'    => $p['region'],
		)
	);
	$main  = skt_province_crumbs( $slug );
	$main .= skt_page_head( $copy['h1'], $copy['lead'] );
	if ( ! $latest ) {
		return skt_layout( $main . skt_empty( 'Chưa có dữ liệu cho đài này.' ) );
	}
	[ $top, $shown ] = skt_current_board( $p['region'], array( 'nav' => true ), $slug );
	$main .= $top . skt_province_links( $slug );
	$main .= skt_more_section( 'province', $slug, skt_draws_from( $draws, $shown ), skt_section( 'Sổ kết quả ' . $p['code'] ) );
	return skt_layout( $main );
}

function skt_province_row( string $slug, array $d ): string {
	$prizes    = $d['ps'][ $slug ] ?? array();
	[ $lotos ] = skt_loto_list( $prizes );
	return '<tr><th scope="row"><a href="' . esc_url( skt_url_province( $slug, $d['d'] ) ) . '">' . esc_html( skt_t_date( $d['d'] ) ) . '</a><small>' . esc_html( skt_t_weekday( $d['w'] ) ) . '</small></th>'
		. '<td class="skt-has-db">' . esc_html( skt_column_special( $prizes ) ) . '</td>'
		. '<td class="skt-has-num">' . esc_html( (string) ( $prizes['g1'][0] ?? '' ) ) . '</td>'
		. '<td class="skt-has-loto">' . skt_pair_chips( $lotos, substr( skt_column_special( $prizes ), -2 ), 2 ) . '</td></tr>';
}

function skt_more_items( string $kind, string $key, int $offset, int $n = 30 ): array {
	$html  = '';
	switch ( $kind ) {
		case 'region':
			$draws = skt_region_draws( $key, $offset + $n + 1 );
			foreach ( array_slice( $draws, $offset, $n ) as $d ) {
				$html .= skt_board( $d, array( 'heading' => 'h3' ) );
			}
			break;
		case 'province':
			$draws = array_values( array_filter( skt_province_draws( $key ), 'skt_draw_complete' ) );
			foreach ( array_slice( $draws, $offset, $n ) as $d ) {
				$html .= skt_province_row( $key, $d );
			}
			break;
		case 'vietlott':
			$draws = skt_vl_draws( $key, $offset + $n + 1 );
			foreach ( array_slice( $draws, $offset, $n ) as $v ) {
				$html .= skt_vl_row( $v );
			}
			break;
		default:
			$draws = array();
	}
	return array( $html, $offset + $n < count( $draws ) ? $offset + $n : 0 );
}

function skt_more_section( string $kind, string $key, int $offset, string $heading ): string {
	[ $items, $next ] = skt_more_items( $kind, $key, $offset, 'region' === $kind ? SKT_PER_PAGE : 30 );
	if ( '' === $items ) {
		return '';
	}
	$id   = 'skt-showall-' . $kind;
	$cols = 'province' === $kind ? array( 'Ngày', 'Giải đặc biệt', 'Giải nhất', 'Lô tô' ) : ( 'vietlott' === $kind ? skt_vl_cols( $key ) : array() );
	$list = 'region' === $kind
		? '<div class="skt-stack-catalog" id="' . $id . '">' . $items . '</div>'
		: '<div class="skt-tablet skt-roll"><table class="skt-tableau skt-tableau-hist' . ( 'vietlott' === $kind ? ' skt-tableau-vlh' : '' ) . '">' . skt_thead( $cols ) . '<tbody id="' . $id . '">' . $items . '</tbody></table></div>';
	return $heading . $list . skt_more_button( $kind, $key, $next, $id );
}

function skt_more_button( string $kind, string $key, int $next, string $target ): string {
	if ( $next < 1 ) {
		return '';
	}
	$url = add_query_arg(
		array(
			'kind' => $kind,
			'key'  => $key,
		),
		rest_url( 'xskt/v1/more' )
	);
	return '<div class="skt-showall"><button type="button" class="skt-push skt-push-showall" data-skt-more="' . esc_url( $url ) . '" data-next="' . (int) $next . '" data-target="' . esc_attr( $target ) . '">Xem thêm</button></div>';
}

function skt_province_links( string $slug ): string {
	$code  = skt_province( $slug )['code'];
	$links = array();
	foreach ( skt_stat_types() as $type => $t ) {
		$links[] = array( $t['name'] . ' ' . $code, skt_url_stats( $type, $slug ) );
	}
	$links[] = array( 'Dò vé ' . $code, add_query_arg( 'dai', $slug, skt_url( 'do-ve-so' ) ) );
	return skt_links_row( 'Xem thêm:', $links );
}

function skt_view_province_date( string $slug, string $date ): string {
	$p    = skt_province( $slug );
	$draw = null;
	foreach ( skt_province_draws( $slug ) as $d ) {
		if ( $d['d'] === $date ) {
			$draw = $d;
			break;
		}
		if ( $d['d'] < $date ) {
			break;
		}
	}
	if ( ! $draw ) {
		foreach ( skt_province_draws( $slug ) as $d ) {
			if ( $d['d'] < $date ) {
				wp_safe_redirect( skt_url_province( $slug, $d['d'] ), 302, 'Xoso' );
				exit;
			}
		}
	}
	$copy = skt_copy(
		'province',
		array(
			'province' => $slug,
			'date'     => $date,
			'dated'    => true,
		)
	);
	$copy['desc'] = skt_draw_summary( $draw, $p['code'] . ' ' . skt_t_date_long( $date ) );
	skt_seo_from_copy(
		$copy,
		array(
			'canonical' => skt_url_province( $slug, $date ),
			'noindex'   => ! $draw,
			'region'    => $p['region'],
			'date'      => $date,
		)
	);
	$main  = skt_province_crumbs( $slug, array( array( skt_t_date( $date ), '' ) ) );
	$main .= skt_page_head( $copy['h1'] );
	if ( $draw ) {
		$main .= skt_board(
			$draw,
			array(
				'single' => $slug,
				'link'   => false,
				'nav'    => true,
			)
		);
	} else {
		$near  = skt_province_draws( $slug )[0] ?? null;
		$extra = $near ? '<p><a class="skt-push" href="' . esc_url( skt_url_province( $slug, $near['d'] ) ) . '">Xem kỳ gần nhất ' . esc_html( skt_t_date( $near['d'] ) ) . '</a></p>' : '';
		$main .= skt_empty( $p['name'] . ' không mở thưởng ngày ' . skt_t_date( $date ) . '. Lịch mở thưởng: ' . skt_t_weekdays( $p['days'] ) . '.', $extra );
	}
	$main .= skt_province_links( $slug );
	$main .= skt_more_section( 'province', $slug, skt_draws_from( skt_province_draws( $slug ), $date ), skt_section( 'Sổ kết quả ' . $p['code'] . ' trước ngày ' . skt_t_date( $date ) ) );
	return skt_layout( $main );
}


function skt_book_target(): string {
	$t = isset( $_GET['mien'] ) ? sanitize_key( wp_unslash( $_GET['mien'] ) ) : 'mb';
	$p = skt_province( $t );
	return isset( skt_regions()[ $t ] ) || ( $p && 'mb' !== $p['region'] ) ? $t : 'mb';
}

function skt_book_choices(): array {
	return array( 7, 15, 30, 60, 100 );
}

function skt_book_n(): int {
	$n = isset( $_GET['ky'] ) ? absint( wp_unslash( $_GET['ky'] ) ) : 15;
	return in_array( $n, skt_book_choices(), true ) ? $n : 15;
}

function skt_book_url( string $target, int $n = 15 ): string {
	$args = array();
	if ( 'mb' !== $target ) {
		$args['mien'] = $target;
	}
	if ( 15 !== $n ) {
		$args['ky'] = $n;
	}
	return add_query_arg( $args, skt_url( 'so-ket-qua' ) );
}

function skt_book_name( string $target ): string {
	return isset( skt_regions()[ $target ] ) ? skt_t_code( $target ) : skt_t_province( $target ) . ' (' . skt_province( $target )['code'] . ')';
}

function skt_book_draws( string $target, int $n ): array {
	$draws = isset( skt_regions()[ $target ] ) ? skt_region_draws( $target, $n + 2 ) : skt_province_draws( $target );
	return array_slice( array_values( array_filter( $draws, 'skt_draw_complete' ) ), 0, $n );
}

function skt_book_bar( string $target, int $n ): string {
	$region = isset( skt_regions()[ $target ] ) ? $target : skt_province( $target )['region'];
	$items  = array();
	foreach ( array( 'mb', 'mt', 'mn' ) as $r ) {
		$items[ $r ] = array( skt_t_code( $r ), skt_book_url( $r, $n ) );
	}
	$pick = '';
	if ( 'mb' !== $region ) {
		$pick = '<form class="skt-picked" data-skt-goto><label><span class="screen-reader-text">Đài</span><select><option value="' . esc_url( skt_book_url( $region, $n ) ) . '">' . esc_html( 'Tất cả đài ' . skt_t_region( $region ) ) . '</option>';
		foreach ( skt_region_provinces( $region ) as $slug => $p ) {
			$pick .= '<option value="' . esc_url( skt_book_url( (string) $slug, $n ) ) . '"' . selected( $target, $slug, false ) . '>' . esc_html( $p['name'] ) . '</option>';
		}
		$pick .= '</select></label></form>';
	}
	$ky = array();
	foreach ( skt_book_choices() as $c ) {
		$ky[ $c ] = skt_book_url( $target, $c );
	}
	return skt_statrow( skt_tabs( $items, $region, 'Chọn miền' ), $pick . skt_n_select( $ky, $n ) );
}

function skt_book_table( string $target, array $draws ): string {
	$region = $draws[0]['region'];
	$multi  = 'mb' !== $region && isset( skt_regions()[ $target ] );
	$order  = array_keys( skt_prize_layout( $region ) );
	if ( 'mb' !== $region ) {
		$order = array_reverse( $order );
	}
	$cols  = array();
	$head  = '';
	$sub   = '';
	foreach ( $draws as $d ) {
		$ps    = 'mb' === $region ? array_slice( $d['ps'], 0, 1, true ) : ( $multi ? $d['ps'] : array( $target => $d['ps'][ $target ] ?? array() ) );
		$href  = $multi || 'mb' === $region ? skt_url_region_date( $region, $d['d'] ) : skt_url_province( $target, $d['d'] );
		$head .= '<th scope="colgroup" colspan="' . count( $ps ) . '" class="skt-logbook-day"><a href="' . esc_url( $href ) . '"><b>' . esc_html( skt_t_date( $d['d'], false ) ) . '</b><span>' . esc_html( skt_t_weekday( $d['w'], true ) ) . '</span></a></th>';
		$first = true;
		foreach ( array_keys( $ps ) as $slug ) {
			$cols[] = array( $d, (string) $slug, $first );
			if ( $multi ) {
				$sub .= '<th scope="col" class="skt-logbook-st' . ( $first ? ' skt-has-first' : '' ) . '"><a href="' . esc_url( skt_url_province( (string) $slug, $d['d'] ) ) . '" title="' . esc_attr( skt_t_province( (string) $slug ) ) . '">' . esc_html( skt_province( (string) $slug )['code'] ?? $slug ) . '</a></th>';
			}
			$first = false;
		}
	}
	$html  = '<div class="skt-roll skt-logbook-wrap"><table class="skt-logbook skt-logbook-' . esc_attr( $region ) . '"><caption class="screen-reader-text">' . esc_html( 'Sổ kết quả ' . skt_book_name( $target ) ) . '</caption><thead>';
	$html .= '<tr><th scope="col" class="skt-logbook-p"' . ( $multi ? ' rowspan="2"' : '' ) . '>Giải</th>' . $head . '</tr>' . ( $multi ? '<tr>' . $sub . '</tr>' : '' ) . '</thead><tbody>';
	foreach ( $order as $prize ) {
		$html .= '<tr class="skt-logbook-' . esc_attr( $prize ) . '"><th scope="row" class="skt-logbook-p">' . esc_html( skt_prize_label( $prize ) ) . '</th>';
		foreach ( $cols as [ $d, $slug, $first ] ) {
			$html .= '<td' . ( $first ? ' class="skt-has-first"' : '' ) . '>';
			foreach ( (array) ( $d['ps'][ $slug ][ $prize ] ?? array() ) as $i => $num ) {
				$html .= skt_num( (string) $num, $region, $prize, $slug . '|' . $prize . '|' . $i );
			}
			$html .= '</td>';
		}
		$html .= '</tr>';
	}
	return $html . '</tbody></table></div>';
}

function skt_view_book(): string {
	$target = skt_book_target();
	$n      = skt_book_n();
	$name   = skt_book_name( $target );
	$copy   = skt_copy(
		'book',
		array(
			'name' => $name,
			'n'    => $n,
		)
	);
	skt_seo_from_copy( $copy, array( 'canonical' => skt_book_url( $target, $n ) ) );
	$main  = skt_breadcrumbs( array( array( 'Sổ kết quả', 'mb' === $target && 15 === $n ? '' : skt_url( 'so-ket-qua' ) ), array( $name, '' ) ) );
	$main .= skt_page_head( $copy['h1'], $copy['lead'] );
	$main .= skt_book_bar( $target, $n );
	$draws = skt_book_draws( $target, $n );
	if ( ! $draws ) {
		return skt_layout( $main . skt_empty( 'Chưa có dữ liệu ' . $name . '.' ) );
	}
	$region = $draws[0]['region'];
	$main  .= '<section class="skt-ledger skt-sobook" data-region="' . esc_attr( $region ) . '"><header class="skt-ledger-head"><h2 class="skt-ledger-title">' . skt_chip( $region ) . '<span>' . esc_html( 'Sổ kết quả ' . $name . ' ' . count( $draws ) . ' kỳ gần nhất' ) . '</span></h2>' . skt_digit_switch() . '</header>' . skt_book_table( $target, $draws ) . '</section>';
	return skt_layout( $main );
}
