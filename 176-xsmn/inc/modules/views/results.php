<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

function smn_view_trial(): string {
	$today  = smn_today();
	$region = isset( $_GET['mien'] ) ? sanitize_key( wp_unslash( $_GET['mien'] ) ) : smn_region_order()[0];
	$region = isset( smn_regions()[ $region ] ) ? $region : 'mb';
	$copy   = smn_copy(
		'trial',
		array(
			'date'   => $today,
			'region' => $region,
		)
	);
	smn_seo_from_copy( $copy, array( 'canonical' => smn_url( 'quay-thu-xo-so' ) ) );
	$items = array();
	foreach ( array( 'mb', 'mt', 'mn' ) as $r ) {
		$items[ $r ] = array( 'Quay thử ' . smn_t_code( $r ), add_query_arg( 'mien', $r, smn_url( 'quay-thu-xo-so' ) ) );
	}
	$main  = '<div class="smn-pathrow">' . smn_breadcrumbs( array( array( 'Quay thử', '' ) ) ) . smn_tabs( $items, $region, 'Chọn miền' ) . '</div>';
	$main .= smn_page_head( $copy['h1'], $copy['lead'] );
	$draw  = smn_waiting_draw( $region, $today );
	$board = smn_board(
		$draw,
		array(
			'link'  => false,
			'badge' => false,
			'title' => 'Quay thử ' . smn_t_code( $region ) . ' ' . smn_t_weekday( smn_date_weekday( $today ) ) . ' ' . smn_t_date( $today ),
		)
	);
	$names = array();
	foreach ( array_keys( $draw['ps'] ) as $slug ) {
		$names[ $slug ] = smn_t_province( (string) $slug, true );
	}
	$main .= '<div class="smn-practice" data-smn-trial data-region="' . esc_attr( $region ) . '" data-names="' . esc_attr( (string) wp_json_encode( $names ) ) . '"><div class="smn-practice-stage">' . $board . '<button type="button" class="smn-practice-gobtn" data-smn-trial-go aria-label="Bắt đầu quay thử"><i aria-hidden="true"></i><span>Quay thử</span></button></div></div>';
	return smn_layout( $main );
}

function smn_view_region( string $region ): string {
	$draws = smn_region_draws( $region, SMN_PER_PAGE + 2 );
	$copy  = smn_copy(
		'region',
		array(
			'region' => $region,
			'date'   => $draws[0]['d'] ?? smn_today(),
			'page'   => 1,
		)
	);
	smn_seo_from_copy(
		$copy,
		array(
			'canonical' => smn_url_region( $region ),
			'region'    => $region,
		)
	);

	$main  = smn_breadcrumbs( array( array( smn_t_code( $region ), '' ) ) );
	$main .= smn_page_head( $copy['h1'], $copy['lead'] );
	$main .= smn_weekday_tabs( $region, '' );
	if ( empty( $draws ) ) {
		return smn_layout( $main . smn_empty( 'Chưa lấy được dữ liệu, vui lòng thử lại sau ít phút.' ) );
	}
	[ $top, $shown ] = smn_current_board( $region, array( 'nav' => true ) );
	$main .= $top;
	$main .= smn_more_section( 'region', $region, smn_draws_from( $draws, $shown ), '<h2 class="smn-chapter" id="so-ket-qua">' . esc_html( 'Sổ kết quả ' . smn_t_code( $region ) ) . '</h2>' );
	return smn_layout( $main );
}

function smn_view_region_weekday( string $region, string $weekday ): string {
	$draws = array_slice( smn_weekday_draws( $region, $weekday ), 0, 8 );
	$copy  = smn_copy(
		'region_weekday',
		array(
			'region'  => $region,
			'weekday' => $weekday,
		)
	);
	smn_seo_from_copy(
		$copy,
		array(
			'canonical' => smn_url_region_weekday( $region, $weekday ),
			'region'    => $region,
		)
	);
	$main  = smn_breadcrumbs( array( array( smn_t_code( $region ), smn_url_region( $region ) ), array( smn_t_weekday( $weekday ), '' ) ) );
	$main .= smn_page_head( $copy['h1'], $copy['lead'] );
	$main .= smn_weekday_tabs( $region, $weekday );
	$main .= empty( $draws ) ? smn_empty( 'Chưa có dữ liệu cho ngày này.' ) : '';
	foreach ( $draws as $i => $d ) {
		$main .= smn_board( $d, array( 'heading' => 0 === $i ? 'h2' : 'h3' ) );
	}
	return smn_layout( $main );
}

function smn_view_region_date( string $region, string $date ): string {
	$draw = smn_region_draw_on( $region, $date );
	$copy = smn_copy(
		'region_date',
		array(
			'region' => $region,
			'date'   => $date,
		)
	);
	$copy['desc'] = smn_draw_summary( $draw, smn_t_code( $region ) . ' ' . smn_t_date_long( $date ) );
	smn_seo_from_copy(
		$copy,
		array(
			'canonical' => smn_url_region_date( $region, $date ),
			'noindex'   => ! $draw,
			'region'    => $region,
			'date'      => $date,
		)
	);
	$main  = smn_breadcrumbs( array( array( smn_t_code( $region ), smn_url_region( $region ) ), array( smn_t_date( $date ), '' ) ) );
	$main .= smn_page_head( $copy['h1'] );
	if ( $draw ) {
		$main .= smn_board(
			$draw,
			array(
				'nav'  => true,
				'link' => false,
			)
		);
	} elseif ( smn_today() === $date ) {
		$main .= smn_waiting_board( $region, $date );
	} else {
		$main .= smn_empty( 'Không có kết quả ' . smn_t_code( $region ) . ' ngày ' . smn_t_date( $date ) . '.', smn_board_nav( $region, $date ) );
	}
	$main .= smn_same_day_links( $date, $region );
	$recent = smn_region_draws( $region, SMN_HEAD );
	$off    = smn_draws_from( ( end( $recent )['d'] ?? '' ) < $date ? $recent : smn_region_draws( $region ), $date );
	$main .= smn_more_section( 'region', $region, $off, smn_section( 'Sổ kết quả ' . smn_t_code( $region ) . ' trước ngày ' . smn_t_date( $date ) ) );
	return smn_layout( $main );
}

function smn_draws_from( array $draws, string $date ): int {
	foreach ( $draws as $i => $d ) {
		if ( $d['d'] < $date ) {
			return (int) $i;
		}
	}
	return count( $draws );
}

function smn_same_day_links( string $date, string $except = '' ): string {
	$links = array();
	foreach ( array_keys( smn_regions() ) as $id ) {
		if ( $id !== $except ) {
			$links[] = array( smn_t_code( $id ) . ' ' . smn_t_date( $date ), smn_url_region_date( $id, $date ) );
		}
	}
	$links[] = array( 'Cả 3 miền', smn_url_date( $date ) );
	return smn_links_row( 'Cùng ngày:', $links );
}

function smn_view_date( string $date ): string {
	$copy = smn_copy( 'date', array( 'date' => $date ) );
	smn_seo_from_copy(
		$copy,
		array(
			'canonical' => smn_url_date( $date ),
			'date'      => $date,
		)
	);
	$main  = smn_breadcrumbs( array( array( 'Ngày ' . smn_t_date( $date ), '' ) ) );
	$main .= smn_page_head( $copy['h1'], $copy['lead'] );

	$main .= smn_daynav( $date, smn_date_neighbours( $date ), 'smn_url_date', ' smn-dayshift-leaf' );

	$found = false;
	foreach ( array( 'mb', 'mt', 'mn' ) as $region ) {
		$draw = smn_region_draw_on( $region, $date );
		if ( $draw ) {
			$found = true;
			$main .= smn_board( $draw );
		} elseif ( smn_today() === $date ) {
			$main .= smn_waiting_board( $region, $date );
		}
	}
	$main .= smn_vl_cards_on( $date );
	if ( ! $found && smn_today() !== $date ) {
		$main .= smn_empty( 'Không có kỳ quay nào ngày ' . smn_t_date( $date ) . '.' );
		smn_seo_set( array( 'noindex' => true ) );
	}
	return smn_layout( $main );
}

function smn_province_crumbs( string $slug, array $extra = array() ): string {
	$p = smn_province( $slug );
	return smn_breadcrumbs(
		array_merge(
			array(
				array( smn_t_code( $p['region'] ), smn_url_region( $p['region'] ) ),
				array( $p['name'], empty( $extra ) ? '' : smn_url_province( $slug ) ),
			),
			$extra
		)
	);
}

function smn_view_province( string $slug ): string {
	$draws  = smn_province_draws( $slug );
	$latest = $draws[0] ?? null;
	$p      = smn_province( $slug );
	$copy   = smn_copy(
		'province',
		array(
			'province' => $slug,
			'date'     => $latest['d'] ?? '',
			'page'     => 1,
		)
	);
	if ( $latest ) {
		$sp = smn_column_special( $latest['ps'][ $slug ] ?? array() );
		if ( '' !== $sp ) {
			$copy['desc'] = rtrim( $copy['desc'], '.' ) . '. Giải đặc biệt kỳ ' . smn_t_date( $latest['d'] ) . ': ' . $sp . '.';
		}
	}
	smn_seo_from_copy(
		$copy,
		array(
			'canonical' => smn_url_province( $slug ),
			'region'    => $p['region'],
		)
	);
	$main  = smn_province_crumbs( $slug );
	$main .= smn_page_head( $copy['h1'], $copy['lead'] );
	if ( ! $latest ) {
		return smn_layout( $main . smn_empty( 'Chưa có dữ liệu cho đài này.' ) );
	}
	[ $top, $shown ] = smn_current_board( $p['region'], array( 'nav' => true ), $slug );
	$main .= $top . smn_province_links( $slug );
	$main .= smn_more_section( 'province', $slug, smn_draws_from( $draws, $shown ), smn_section( 'Sổ kết quả ' . $p['code'] ) );
	return smn_layout( $main );
}

function smn_province_row( string $slug, array $d ): string {
	$prizes    = $d['ps'][ $slug ] ?? array();
	[ $lotos ] = smn_loto_list( $prizes );
	return '<tr><th scope="row"><a href="' . esc_url( smn_url_province( $slug, $d['d'] ) ) . '">' . esc_html( smn_t_date( $d['d'] ) ) . '</a><small>' . esc_html( smn_t_weekday( $d['w'] ) ) . '</small></th>'
		. '<td class="smn-can-db">' . esc_html( smn_column_special( $prizes ) ) . '</td>'
		. '<td class="smn-can-num">' . esc_html( (string) ( $prizes['g1'][0] ?? '' ) ) . '</td>'
		. '<td class="smn-can-loto">' . smn_pair_chips( $lotos, substr( smn_column_special( $prizes ), -2 ), 2 ) . '</td></tr>';
}

function smn_more_items( string $kind, string $key, int $offset, int $n = 30 ): array {
	$html  = '';
	switch ( $kind ) {
		case 'region':
			$draws = smn_region_draws( $key, $offset + $n + 1 );
			foreach ( array_slice( $draws, $offset, $n ) as $d ) {
				$html .= smn_board( $d, array( 'heading' => 'h3' ) );
			}
			break;
		case 'province':
			$draws = array_values( array_filter( smn_province_draws( $key ), 'smn_draw_complete' ) );
			foreach ( array_slice( $draws, $offset, $n ) as $d ) {
				$html .= smn_province_row( $key, $d );
			}
			break;
		case 'vietlott':
			$draws = smn_vl_draws( $key, $offset + $n + 1 );
			foreach ( array_slice( $draws, $offset, $n ) as $v ) {
				$html .= smn_vl_row( $v );
			}
			break;
		default:
			$draws = array();
	}
	return array( $html, $offset + $n < count( $draws ) ? $offset + $n : 0 );
}

function smn_more_section( string $kind, string $key, int $offset, string $heading ): string {
	[ $items, $next ] = smn_more_items( $kind, $key, $offset, 'region' === $kind ? SMN_PER_PAGE : 30 );
	if ( '' === $items ) {
		return '';
	}
	$id   = 'smn-extra-' . $kind;
	$cols = 'province' === $kind ? array( 'Ngày', 'Giải đặc biệt', 'Giải nhất', 'Lô tô' ) : ( 'vietlott' === $kind ? smn_vl_cols( $key ) : array() );
	$list = 'region' === $kind
		? '<div class="smn-stack-roster" id="' . $id . '">' . $items . '</div>'
		: '<div class="smn-tile smn-roll"><table class="smn-ledger smn-ledger-hist' . ( 'vietlott' === $kind ? ' smn-ledger-vlh' : '' ) . '">' . smn_thead( $cols ) . '<tbody id="' . $id . '">' . $items . '</tbody></table></div>';
	return $heading . $list . smn_more_button( $kind, $key, $next, $id );
}

function smn_more_button( string $kind, string $key, int $next, string $target ): string {
	if ( $next < 1 ) {
		return '';
	}
	$url = add_query_arg(
		array(
			'kind' => $kind,
			'key'  => $key,
		),
		rest_url( 'xsmn/v1/more' )
	);
	return '<div class="smn-extra"><button type="button" class="smn-push smn-push-extra" data-smn-more="' . esc_url( $url ) . '" data-next="' . (int) $next . '" data-target="' . esc_attr( $target ) . '">Xem thêm</button></div>';
}

function smn_province_links( string $slug ): string {
	$code  = smn_province( $slug )['code'];
	$links = array();
	foreach ( smn_stat_types() as $type => $t ) {
		$links[] = array( $t['name'] . ' ' . $code, smn_url_stats( $type, $slug ) );
	}
	$links[] = array( 'Dò vé ' . $code, add_query_arg( 'dai', $slug, smn_url( 'do-ve-so' ) ) );
	return smn_links_row( 'Xem thêm:', $links );
}

function smn_view_province_date( string $slug, string $date ): string {
	$p    = smn_province( $slug );
	$draw = null;
	foreach ( smn_province_draws( $slug ) as $d ) {
		if ( $d['d'] === $date ) {
			$draw = $d;
			break;
		}
		if ( $d['d'] < $date ) {
			break;
		}
	}
	if ( ! $draw ) {
		foreach ( smn_province_draws( $slug ) as $d ) {
			if ( $d['d'] < $date ) {
				wp_safe_redirect( smn_url_province( $slug, $d['d'] ), 302, 'Xoso' );
				exit;
			}
		}
	}
	$copy = smn_copy(
		'province',
		array(
			'province' => $slug,
			'date'     => $date,
			'dated'    => true,
		)
	);
	$copy['desc'] = smn_draw_summary( $draw, $p['code'] . ' ' . smn_t_date_long( $date ) );
	smn_seo_from_copy(
		$copy,
		array(
			'canonical' => smn_url_province( $slug, $date ),
			'noindex'   => ! $draw,
			'region'    => $p['region'],
			'date'      => $date,
		)
	);
	$main  = smn_province_crumbs( $slug, array( array( smn_t_date( $date ), '' ) ) );
	$main .= smn_page_head( $copy['h1'] );
	if ( $draw ) {
		$main .= smn_board(
			$draw,
			array(
				'single' => $slug,
				'link'   => false,
				'nav'    => true,
			)
		);
	} else {
		$near  = smn_province_draws( $slug )[0] ?? null;
		$extra = $near ? '<p><a class="smn-push" href="' . esc_url( smn_url_province( $slug, $near['d'] ) ) . '">Xem kỳ gần nhất ' . esc_html( smn_t_date( $near['d'] ) ) . '</a></p>' : '';
		$main .= smn_empty( $p['name'] . ' không mở thưởng ngày ' . smn_t_date( $date ) . '. Lịch mở thưởng: ' . smn_t_weekdays( $p['days'] ) . '.', $extra );
	}
	$main .= smn_province_links( $slug );
	$main .= smn_more_section( 'province', $slug, smn_draws_from( smn_province_draws( $slug ), $date ), smn_section( 'Sổ kết quả ' . $p['code'] . ' trước ngày ' . smn_t_date( $date ) ) );
	return smn_layout( $main );
}


function smn_book_target(): string {
	$t = isset( $_GET['mien'] ) ? sanitize_key( wp_unslash( $_GET['mien'] ) ) : 'mb';
	$p = smn_province( $t );
	return isset( smn_regions()[ $t ] ) || ( $p && 'mb' !== $p['region'] ) ? $t : 'mb';
}

function smn_book_choices(): array {
	return array( 7, 15, 30, 60, 100 );
}

function smn_book_n(): int {
	$n = isset( $_GET['ky'] ) ? absint( wp_unslash( $_GET['ky'] ) ) : 15;
	return in_array( $n, smn_book_choices(), true ) ? $n : 15;
}

function smn_book_url( string $target, int $n = 15 ): string {
	$args = array();
	if ( 'mb' !== $target ) {
		$args['mien'] = $target;
	}
	if ( 15 !== $n ) {
		$args['ky'] = $n;
	}
	return add_query_arg( $args, smn_url( 'so-ket-qua' ) );
}

function smn_book_name( string $target ): string {
	return isset( smn_regions()[ $target ] ) ? smn_t_code( $target ) : smn_t_province( $target ) . ' (' . smn_province( $target )['code'] . ')';
}

function smn_book_draws( string $target, int $n ): array {
	$draws = isset( smn_regions()[ $target ] ) ? smn_region_draws( $target, $n + 2 ) : smn_province_draws( $target );
	return array_slice( array_values( array_filter( $draws, 'smn_draw_complete' ) ), 0, $n );
}

function smn_book_bar( string $target, int $n ): string {
	$region = isset( smn_regions()[ $target ] ) ? $target : smn_province( $target )['region'];
	$items  = array();
	foreach ( array( 'mb', 'mt', 'mn' ) as $r ) {
		$items[ $r ] = array( smn_t_code( $r ), smn_book_url( $r, $n ) );
	}
	$pick = '';
	if ( 'mb' !== $region ) {
		$pick = '<form class="smn-choose" data-smn-goto><label><span class="screen-reader-text">Đài</span><select><option value="' . esc_url( smn_book_url( $region, $n ) ) . '">' . esc_html( 'Tất cả đài ' . smn_t_region( $region ) ) . '</option>';
		foreach ( smn_region_provinces( $region ) as $slug => $p ) {
			$pick .= '<option value="' . esc_url( smn_book_url( (string) $slug, $n ) ) . '"' . selected( $target, $slug, false ) . '>' . esc_html( $p['name'] ) . '</option>';
		}
		$pick .= '</select></label></form>';
	}
	$ky = array();
	foreach ( smn_book_choices() as $c ) {
		$ky[ $c ] = smn_book_url( $target, $c );
	}
	return smn_statrow( smn_tabs( $items, $region, 'Chọn miền' ), $pick . smn_n_select( $ky, $n ) );
}

function smn_book_table( string $target, array $draws ): string {
	$region = $draws[0]['region'];
	$multi  = 'mb' !== $region && isset( smn_regions()[ $target ] );
	$order  = array_keys( smn_prize_layout( $region ) );
	if ( 'mb' !== $region ) {
		$order = array_reverse( $order );
	}
	$cols  = array();
	$head  = '';
	$sub   = '';
	foreach ( $draws as $d ) {
		$ps    = 'mb' === $region ? array_slice( $d['ps'], 0, 1, true ) : ( $multi ? $d['ps'] : array( $target => $d['ps'][ $target ] ?? array() ) );
		$href  = $multi || 'mb' === $region ? smn_url_region_date( $region, $d['d'] ) : smn_url_province( $target, $d['d'] );
		$head .= '<th scope="colgroup" colspan="' . count( $ps ) . '" class="smn-archivebook-day"><a href="' . esc_url( $href ) . '"><b>' . esc_html( smn_t_date( $d['d'], false ) ) . '</b><span>' . esc_html( smn_t_weekday( $d['w'], true ) ) . '</span></a></th>';
		$first = true;
		foreach ( array_keys( $ps ) as $slug ) {
			$cols[] = array( $d, (string) $slug, $first );
			if ( $multi ) {
				$sub .= '<th scope="col" class="smn-archivebook-st' . ( $first ? ' smn-can-first' : '' ) . '"><a href="' . esc_url( smn_url_province( (string) $slug, $d['d'] ) ) . '" title="' . esc_attr( smn_t_province( (string) $slug ) ) . '">' . esc_html( smn_province( (string) $slug )['code'] ?? $slug ) . '</a></th>';
			}
			$first = false;
		}
	}
	$html  = '<div class="smn-roll smn-archivebook-wrap"><table class="smn-archivebook smn-archivebook-' . esc_attr( $region ) . '"><caption class="screen-reader-text">' . esc_html( 'Sổ kết quả ' . smn_book_name( $target ) ) . '</caption><thead>';
	$html .= '<tr><th scope="col" class="smn-archivebook-p"' . ( $multi ? ' rowspan="2"' : '' ) . '>Giải</th>' . $head . '</tr>' . ( $multi ? '<tr>' . $sub . '</tr>' : '' ) . '</thead><tbody>';
	foreach ( $order as $prize ) {
		$html .= '<tr class="smn-archivebook-' . esc_attr( $prize ) . '"><th scope="row" class="smn-archivebook-p">' . esc_html( smn_prize_label( $prize ) ) . '</th>';
		foreach ( $cols as [ $d, $slug, $first ] ) {
			$html .= '<td' . ( $first ? ' class="smn-can-first"' : '' ) . '>';
			foreach ( (array) ( $d['ps'][ $slug ][ $prize ] ?? array() ) as $i => $num ) {
				$html .= smn_num( (string) $num, $region, $prize, $slug . '|' . $prize . '|' . $i );
			}
			$html .= '</td>';
		}
		$html .= '</tr>';
	}
	return $html . '</tbody></table></div>';
}

function smn_view_book(): string {
	$target = smn_book_target();
	$n      = smn_book_n();
	$name   = smn_book_name( $target );
	$copy   = smn_copy(
		'book',
		array(
			'name' => $name,
			'n'    => $n,
		)
	);
	smn_seo_from_copy( $copy, array( 'canonical' => smn_book_url( $target, $n ) ) );
	$main  = smn_breadcrumbs( array( array( 'Sổ kết quả', 'mb' === $target && 15 === $n ? '' : smn_url( 'so-ket-qua' ) ), array( $name, '' ) ) );
	$main .= smn_page_head( $copy['h1'], $copy['lead'] );
	$main .= smn_book_bar( $target, $n );
	$draws = smn_book_draws( $target, $n );
	if ( ! $draws ) {
		return smn_layout( $main . smn_empty( 'Chưa có dữ liệu ' . $name . '.' ) );
	}
	$region = $draws[0]['region'];
	$main  .= '<section class="smn-board smn-sobook" data-region="' . esc_attr( $region ) . '"><header class="smn-board-head"><h2 class="smn-board-title">' . smn_chip( $region ) . '<span>' . esc_html( 'Sổ kết quả ' . $name . ' ' . count( $draws ) . ' kỳ gần nhất' ) . '</span></h2>' . smn_digit_switch() . '</header>' . smn_book_table( $target, $draws ) . '</section>';
	return smn_layout( $main );
}
