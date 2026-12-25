<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

function smb_view_trial(): string {
	$today  = smb_today();
	$region = isset( $_GET['mien'] ) ? sanitize_key( wp_unslash( $_GET['mien'] ) ) : smb_region_order()[0];
	$region = isset( smb_regions()[ $region ] ) ? $region : 'mb';
	$copy   = smb_copy(
		'trial',
		array(
			'date'   => $today,
			'region' => $region,
		)
	);
	smb_seo_from_copy( $copy, array( 'canonical' => smb_url( 'quay-thu-xo-so' ) ) );
	$items = array();
	foreach ( array( 'mb', 'mt', 'mn' ) as $r ) {
		$items[ $r ] = array( 'Quay thử ' . smb_t_code( $r ), add_query_arg( 'mien', $r, smb_url( 'quay-thu-xo-so' ) ) );
	}
	$main  = '<div class="smb-breadrow">' . smb_breadcrumbs( array( array( 'Quay thử', '' ) ) ) . smb_tabs( $items, $region, 'Chọn miền' ) . '</div>';
	$main .= smb_page_head( $copy['h1'], $copy['lead'] );
	$draw  = smb_waiting_draw( $region, $today );
	$board = smb_board(
		$draw,
		array(
			'link'  => false,
			'badge' => false,
			'title' => 'Quay thử ' . smb_t_code( $region ) . ' ' . smb_t_weekday( smb_date_weekday( $today ) ) . ' ' . smb_t_date( $today ),
		)
	);
	$names = array();
	foreach ( array_keys( $draw['ps'] ) as $slug ) {
		$names[ $slug ] = smb_t_province( (string) $slug, true );
	}
	$main .= '<div class="smb-sample" data-smb-trial data-region="' . esc_attr( $region ) . '" data-names="' . esc_attr( (string) wp_json_encode( $names ) ) . '"><div class="smb-sample-stage">' . $board . '<button type="button" class="smb-sample-gobtn" data-smb-trial-go aria-label="Bắt đầu quay thử"><i aria-hidden="true"></i><span>Quay thử</span></button></div></div>';
	return smb_layout( $main );
}

function smb_view_region( string $region ): string {
	$draws = smb_region_draws( $region, SMB_PER_PAGE + 2 );
	$copy  = smb_copy(
		'region',
		array(
			'region' => $region,
			'date'   => $draws[0]['d'] ?? smb_today(),
			'page'   => 1,
		)
	);
	smb_seo_from_copy(
		$copy,
		array(
			'canonical' => smb_url_region( $region ),
			'region'    => $region,
		)
	);

	$main  = smb_breadcrumbs( array( array( smb_t_code( $region ), '' ) ) );
	$main .= smb_page_head( $copy['h1'], $copy['lead'] );
	$main .= smb_weekday_tabs( $region, '' );
	if ( empty( $draws ) ) {
		return smb_layout( $main . smb_empty( 'Chưa lấy được dữ liệu, vui lòng thử lại sau ít phút.' ) );
	}
	[ $top, $shown ] = smb_current_board( $region, array( 'nav' => true ) );
	$main .= $top;
	$main .= smb_more_section( 'region', $region, smb_draws_from( $draws, $shown ), '<h2 class="smb-sectionhead" id="so-ket-qua">' . esc_html( 'Sổ kết quả ' . smb_t_code( $region ) ) . '</h2>' );
	return smb_layout( $main );
}

function smb_view_region_weekday( string $region, string $weekday ): string {
	$draws = array_slice( smb_weekday_draws( $region, $weekday ), 0, 8 );
	$copy  = smb_copy(
		'region_weekday',
		array(
			'region'  => $region,
			'weekday' => $weekday,
		)
	);
	smb_seo_from_copy(
		$copy,
		array(
			'canonical' => smb_url_region_weekday( $region, $weekday ),
			'region'    => $region,
		)
	);
	$main  = smb_breadcrumbs( array( array( smb_t_code( $region ), smb_url_region( $region ) ), array( smb_t_weekday( $weekday ), '' ) ) );
	$main .= smb_page_head( $copy['h1'], $copy['lead'] );
	$main .= smb_weekday_tabs( $region, $weekday );
	$main .= empty( $draws ) ? smb_empty( 'Chưa có dữ liệu cho ngày này.' ) : '';
	foreach ( $draws as $i => $d ) {
		$main .= smb_board( $d, array( 'heading' => 0 === $i ? 'h2' : 'h3' ) );
	}
	return smb_layout( $main );
}

function smb_view_region_date( string $region, string $date ): string {
	$draw = smb_region_draw_on( $region, $date );
	$copy = smb_copy(
		'region_date',
		array(
			'region' => $region,
			'date'   => $date,
		)
	);
	$copy['desc'] = smb_draw_summary( $draw, smb_t_code( $region ) . ' ' . smb_t_date_long( $date ) );
	smb_seo_from_copy(
		$copy,
		array(
			'canonical' => smb_url_region_date( $region, $date ),
			'noindex'   => ! $draw,
			'region'    => $region,
			'date'      => $date,
		)
	);
	$main  = smb_breadcrumbs( array( array( smb_t_code( $region ), smb_url_region( $region ) ), array( smb_t_date( $date ), '' ) ) );
	$main .= smb_page_head( $copy['h1'] );
	if ( $draw ) {
		$main .= smb_board(
			$draw,
			array(
				'nav'  => true,
				'link' => false,
			)
		);
	} elseif ( smb_today() === $date ) {
		$main .= smb_waiting_board( $region, $date );
	} else {
		$main .= smb_empty( 'Không có kết quả ' . smb_t_code( $region ) . ' ngày ' . smb_t_date( $date ) . '.', smb_board_nav( $region, $date ) );
	}
	$main .= smb_same_day_links( $date, $region );
	$recent = smb_region_draws( $region, SMB_HEAD );
	$off    = smb_draws_from( ( end( $recent )['d'] ?? '' ) < $date ? $recent : smb_region_draws( $region ), $date );
	$main .= smb_more_section( 'region', $region, $off, smb_section( 'Sổ kết quả ' . smb_t_code( $region ) . ' trước ngày ' . smb_t_date( $date ) ) );
	return smb_layout( $main );
}

function smb_draws_from( array $draws, string $date ): int {
	foreach ( $draws as $i => $d ) {
		if ( $d['d'] < $date ) {
			return (int) $i;
		}
	}
	return count( $draws );
}

function smb_same_day_links( string $date, string $except = '' ): string {
	$links = array();
	foreach ( array_keys( smb_regions() ) as $id ) {
		if ( $id !== $except ) {
			$links[] = array( smb_t_code( $id ) . ' ' . smb_t_date( $date ), smb_url_region_date( $id, $date ) );
		}
	}
	$links[] = array( 'Cả 3 miền', smb_url_date( $date ) );
	return smb_links_row( 'Cùng ngày:', $links );
}

function smb_view_date( string $date ): string {
	$copy = smb_copy( 'date', array( 'date' => $date ) );
	smb_seo_from_copy(
		$copy,
		array(
			'canonical' => smb_url_date( $date ),
			'date'      => $date,
		)
	);
	$main  = smb_breadcrumbs( array( array( 'Ngày ' . smb_t_date( $date ), '' ) ) );
	$main .= smb_page_head( $copy['h1'], $copy['lead'] );

	$main .= smb_daynav( $date, smb_date_neighbours( $date ), 'smb_url_date', ' smb-datewalk-sheetpage' );

	$found = false;
	foreach ( array( 'mb', 'mt', 'mn' ) as $region ) {
		$draw = smb_region_draw_on( $region, $date );
		if ( $draw ) {
			$found = true;
			$main .= smb_board( $draw );
		} elseif ( smb_today() === $date ) {
			$main .= smb_waiting_board( $region, $date );
		}
	}
	$main .= smb_vl_cards_on( $date );
	if ( ! $found && smb_today() !== $date ) {
		$main .= smb_empty( 'Không có kỳ quay nào ngày ' . smb_t_date( $date ) . '.' );
		smb_seo_set( array( 'noindex' => true ) );
	}
	return smb_layout( $main );
}

function smb_province_crumbs( string $slug, array $extra = array() ): string {
	$p = smb_province( $slug );
	return smb_breadcrumbs(
		array_merge(
			array(
				array( smb_t_code( $p['region'] ), smb_url_region( $p['region'] ) ),
				array( $p['name'], empty( $extra ) ? '' : smb_url_province( $slug ) ),
			),
			$extra
		)
	);
}

function smb_view_province( string $slug ): string {
	$draws  = smb_province_draws( $slug );
	$latest = $draws[0] ?? null;
	$p      = smb_province( $slug );
	$copy   = smb_copy(
		'province',
		array(
			'province' => $slug,
			'date'     => $latest['d'] ?? '',
			'page'     => 1,
		)
	);
	if ( $latest ) {
		$sp = smb_column_special( $latest['ps'][ $slug ] ?? array() );
		if ( '' !== $sp ) {
			$copy['desc'] = rtrim( $copy['desc'], '.' ) . '. Giải đặc biệt kỳ ' . smb_t_date( $latest['d'] ) . ': ' . $sp . '.';
		}
	}
	smb_seo_from_copy(
		$copy,
		array(
			'canonical' => smb_url_province( $slug ),
			'region'    => $p['region'],
		)
	);
	$main  = smb_province_crumbs( $slug );
	$main .= smb_page_head( $copy['h1'], $copy['lead'] );
	if ( ! $latest ) {
		return smb_layout( $main . smb_empty( 'Chưa có dữ liệu cho đài này.' ) );
	}
	[ $top, $shown ] = smb_current_board( $p['region'], array( 'nav' => true ), $slug );
	$main .= $top . smb_province_links( $slug );
	$main .= smb_more_section( 'province', $slug, smb_draws_from( $draws, $shown ), smb_section( 'Sổ kết quả ' . $p['code'] ) );
	return smb_layout( $main );
}

function smb_province_row( string $slug, array $d ): string {
	$prizes    = $d['ps'][ $slug ] ?? array();
	[ $lotos ] = smb_loto_list( $prizes );
	return '<tr><th scope="row"><a href="' . esc_url( smb_url_province( $slug, $d['d'] ) ) . '">' . esc_html( smb_t_date( $d['d'] ) ) . '</a><small>' . esc_html( smb_t_weekday( $d['w'] ) ) . '</small></th>'
		. '<td class="smb-has-db">' . esc_html( smb_column_special( $prizes ) ) . '</td>'
		. '<td class="smb-has-num">' . esc_html( (string) ( $prizes['g1'][0] ?? '' ) ) . '</td>'
		. '<td class="smb-has-loto">' . smb_pair_chips( $lotos, substr( smb_column_special( $prizes ), -2 ), 2 ) . '</td></tr>';
}

function smb_more_items( string $kind, string $key, int $offset, int $n = 30 ): array {
	$html  = '';
	switch ( $kind ) {
		case 'region':
			$draws = smb_region_draws( $key, $offset + $n + 1 );
			foreach ( array_slice( $draws, $offset, $n ) as $d ) {
				$html .= smb_board( $d, array( 'heading' => 'h3' ) );
			}
			break;
		case 'province':
			$draws = array_values( array_filter( smb_province_draws( $key ), 'smb_draw_complete' ) );
			foreach ( array_slice( $draws, $offset, $n ) as $d ) {
				$html .= smb_province_row( $key, $d );
			}
			break;
		case 'vietlott':
			$draws = smb_vl_draws( $key, $offset + $n + 1 );
			foreach ( array_slice( $draws, $offset, $n ) as $v ) {
				$html .= smb_vl_row( $v );
			}
			break;
		default:
			$draws = array();
	}
	return array( $html, $offset + $n < count( $draws ) ? $offset + $n : 0 );
}

function smb_more_section( string $kind, string $key, int $offset, string $heading ): string {
	[ $items, $next ] = smb_more_items( $kind, $key, $offset, 'region' === $kind ? SMB_PER_PAGE : 30 );
	if ( '' === $items ) {
		return '';
	}
	$id   = 'smb-further-' . $kind;
	$cols = 'province' === $kind ? array( 'Ngày', 'Giải đặc biệt', 'Giải nhất', 'Lô tô' ) : ( 'vietlott' === $kind ? smb_vl_cols( $key ) : array() );
	$list = 'region' === $kind
		? '<div class="smb-stack-series" id="' . $id . '">' . $items . '</div>'
		: '<div class="smb-plate smb-scroller"><table class="smb-table smb-table-hist' . ( 'vietlott' === $kind ? ' smb-table-vlh' : '' ) . '">' . smb_thead( $cols ) . '<tbody id="' . $id . '">' . $items . '</tbody></table></div>';
	return $heading . $list . smb_more_button( $kind, $key, $next, $id );
}

function smb_more_button( string $kind, string $key, int $next, string $target ): string {
	if ( $next < 1 ) {
		return '';
	}
	$url = add_query_arg(
		array(
			'kind' => $kind,
			'key'  => $key,
		),
		rest_url( 'xsmb/v1/more' )
	);
	return '<div class="smb-further"><button type="button" class="smb-trigger smb-trigger-further" data-smb-more="' . esc_url( $url ) . '" data-next="' . (int) $next . '" data-target="' . esc_attr( $target ) . '">Xem thêm</button></div>';
}

function smb_province_links( string $slug ): string {
	$code  = smb_province( $slug )['code'];
	$links = array();
	foreach ( smb_stat_types() as $type => $t ) {
		$links[] = array( $t['name'] . ' ' . $code, smb_url_stats( $type, $slug ) );
	}
	$links[] = array( 'Dò vé ' . $code, add_query_arg( 'dai', $slug, smb_url( 'do-ve-so' ) ) );
	return smb_links_row( 'Xem thêm:', $links );
}

function smb_view_province_date( string $slug, string $date ): string {
	$p    = smb_province( $slug );
	$draw = null;
	foreach ( smb_province_draws( $slug ) as $d ) {
		if ( $d['d'] === $date ) {
			$draw = $d;
			break;
		}
		if ( $d['d'] < $date ) {
			break;
		}
	}
	if ( ! $draw ) {
		foreach ( smb_province_draws( $slug ) as $d ) {
			if ( $d['d'] < $date ) {
				wp_safe_redirect( smb_url_province( $slug, $d['d'] ), 302, 'Xoso' );
				exit;
			}
		}
	}
	$copy = smb_copy(
		'province',
		array(
			'province' => $slug,
			'date'     => $date,
			'dated'    => true,
		)
	);
	$copy['desc'] = smb_draw_summary( $draw, $p['code'] . ' ' . smb_t_date_long( $date ) );
	smb_seo_from_copy(
		$copy,
		array(
			'canonical' => smb_url_province( $slug, $date ),
			'noindex'   => ! $draw,
			'region'    => $p['region'],
			'date'      => $date,
		)
	);
	$main  = smb_province_crumbs( $slug, array( array( smb_t_date( $date ), '' ) ) );
	$main .= smb_page_head( $copy['h1'] );
	if ( $draw ) {
		$main .= smb_board(
			$draw,
			array(
				'single' => $slug,
				'link'   => false,
				'nav'    => true,
			)
		);
	} else {
		$near  = smb_province_draws( $slug )[0] ?? null;
		$extra = $near ? '<p><a class="smb-trigger" href="' . esc_url( smb_url_province( $slug, $near['d'] ) ) . '">Xem kỳ gần nhất ' . esc_html( smb_t_date( $near['d'] ) ) . '</a></p>' : '';
		$main .= smb_empty( $p['name'] . ' không mở thưởng ngày ' . smb_t_date( $date ) . '. Lịch mở thưởng: ' . smb_t_weekdays( $p['days'] ) . '.', $extra );
	}
	$main .= smb_province_links( $slug );
	$main .= smb_more_section( 'province', $slug, smb_draws_from( smb_province_draws( $slug ), $date ), smb_section( 'Sổ kết quả ' . $p['code'] . ' trước ngày ' . smb_t_date( $date ) ) );
	return smb_layout( $main );
}


function smb_book_target(): string {
	$t = isset( $_GET['mien'] ) ? sanitize_key( wp_unslash( $_GET['mien'] ) ) : 'mb';
	$p = smb_province( $t );
	return isset( smb_regions()[ $t ] ) || ( $p && 'mb' !== $p['region'] ) ? $t : 'mb';
}

function smb_book_choices(): array {
	return array( 7, 15, 30, 60, 100 );
}

function smb_book_n(): int {
	$n = isset( $_GET['ky'] ) ? absint( wp_unslash( $_GET['ky'] ) ) : 15;
	return in_array( $n, smb_book_choices(), true ) ? $n : 15;
}

function smb_book_url( string $target, int $n = 15 ): string {
	$args = array();
	if ( 'mb' !== $target ) {
		$args['mien'] = $target;
	}
	if ( 15 !== $n ) {
		$args['ky'] = $n;
	}
	return add_query_arg( $args, smb_url( 'so-ket-qua' ) );
}

function smb_book_name( string $target ): string {
	return isset( smb_regions()[ $target ] ) ? smb_t_code( $target ) : smb_t_province( $target ) . ' (' . smb_province( $target )['code'] . ')';
}

function smb_book_draws( string $target, int $n ): array {
	$draws = isset( smb_regions()[ $target ] ) ? smb_region_draws( $target, $n + 2 ) : smb_province_draws( $target );
	return array_slice( array_values( array_filter( $draws, 'smb_draw_complete' ) ), 0, $n );
}

function smb_book_bar( string $target, int $n ): string {
	$region = isset( smb_regions()[ $target ] ) ? $target : smb_province( $target )['region'];
	$items  = array();
	foreach ( array( 'mb', 'mt', 'mn' ) as $r ) {
		$items[ $r ] = array( smb_t_code( $r ), smb_book_url( $r, $n ) );
	}
	$pick = '';
	if ( 'mb' !== $region ) {
		$pick = '<form class="smb-picked" data-smb-goto><label><span class="screen-reader-text">Đài</span><select><option value="' . esc_url( smb_book_url( $region, $n ) ) . '">' . esc_html( 'Tất cả đài ' . smb_t_region( $region ) ) . '</option>';
		foreach ( smb_region_provinces( $region ) as $slug => $p ) {
			$pick .= '<option value="' . esc_url( smb_book_url( (string) $slug, $n ) ) . '"' . selected( $target, $slug, false ) . '>' . esc_html( $p['name'] ) . '</option>';
		}
		$pick .= '</select></label></form>';
	}
	$ky = array();
	foreach ( smb_book_choices() as $c ) {
		$ky[ $c ] = smb_book_url( $target, $c );
	}
	return smb_statrow( smb_tabs( $items, $region, 'Chọn miền' ), $pick . smb_n_select( $ky, $n ) );
}

function smb_book_table( string $target, array $draws ): string {
	$region = $draws[0]['region'];
	$multi  = 'mb' !== $region && isset( smb_regions()[ $target ] );
	$order  = array_keys( smb_prize_layout( $region ) );
	if ( 'mb' !== $region ) {
		$order = array_reverse( $order );
	}
	$cols  = array();
	$head  = '';
	$sub   = '';
	foreach ( $draws as $d ) {
		$ps    = 'mb' === $region ? array_slice( $d['ps'], 0, 1, true ) : ( $multi ? $d['ps'] : array( $target => $d['ps'][ $target ] ?? array() ) );
		$href  = $multi || 'mb' === $region ? smb_url_region_date( $region, $d['d'] ) : smb_url_province( $target, $d['d'] );
		$head .= '<th scope="colgroup" colspan="' . count( $ps ) . '" class="smb-yearbook-day"><a href="' . esc_url( $href ) . '"><b>' . esc_html( smb_t_date( $d['d'], false ) ) . '</b><span>' . esc_html( smb_t_weekday( $d['w'], true ) ) . '</span></a></th>';
		$first = true;
		foreach ( array_keys( $ps ) as $slug ) {
			$cols[] = array( $d, (string) $slug, $first );
			if ( $multi ) {
				$sub .= '<th scope="col" class="smb-yearbook-st' . ( $first ? ' smb-has-first' : '' ) . '"><a href="' . esc_url( smb_url_province( (string) $slug, $d['d'] ) ) . '" title="' . esc_attr( smb_t_province( (string) $slug ) ) . '">' . esc_html( smb_province( (string) $slug )['code'] ?? $slug ) . '</a></th>';
			}
			$first = false;
		}
	}
	$html  = '<div class="smb-scroller smb-yearbook-wrap"><table class="smb-yearbook smb-yearbook-' . esc_attr( $region ) . '"><caption class="screen-reader-text">' . esc_html( 'Sổ kết quả ' . smb_book_name( $target ) ) . '</caption><thead>';
	$html .= '<tr><th scope="col" class="smb-yearbook-p"' . ( $multi ? ' rowspan="2"' : '' ) . '>Giải</th>' . $head . '</tr>' . ( $multi ? '<tr>' . $sub . '</tr>' : '' ) . '</thead><tbody>';
	foreach ( $order as $prize ) {
		$html .= '<tr class="smb-yearbook-' . esc_attr( $prize ) . '"><th scope="row" class="smb-yearbook-p">' . esc_html( smb_prize_label( $prize ) ) . '</th>';
		foreach ( $cols as [ $d, $slug, $first ] ) {
			$html .= '<td' . ( $first ? ' class="smb-has-first"' : '' ) . '>';
			foreach ( (array) ( $d['ps'][ $slug ][ $prize ] ?? array() ) as $i => $num ) {
				$html .= smb_num( (string) $num, $region, $prize, $slug . '|' . $prize . '|' . $i );
			}
			$html .= '</td>';
		}
		$html .= '</tr>';
	}
	return $html . '</tbody></table></div>';
}

function smb_view_book(): string {
	$target = smb_book_target();
	$n      = smb_book_n();
	$name   = smb_book_name( $target );
	$copy   = smb_copy(
		'book',
		array(
			'name' => $name,
			'n'    => $n,
		)
	);
	smb_seo_from_copy( $copy, array( 'canonical' => smb_book_url( $target, $n ) ) );
	$main  = smb_breadcrumbs( array( array( 'Sổ kết quả', 'mb' === $target && 15 === $n ? '' : smb_url( 'so-ket-qua' ) ), array( $name, '' ) ) );
	$main .= smb_page_head( $copy['h1'], $copy['lead'] );
	$main .= smb_book_bar( $target, $n );
	$draws = smb_book_draws( $target, $n );
	if ( ! $draws ) {
		return smb_layout( $main . smb_empty( 'Chưa có dữ liệu ' . $name . '.' ) );
	}
	$region = $draws[0]['region'];
	$main  .= '<section class="smb-slate smb-sobook" data-region="' . esc_attr( $region ) . '"><header class="smb-slate-head"><h2 class="smb-slate-title">' . smb_chip( $region ) . '<span>' . esc_html( 'Sổ kết quả ' . $name . ' ' . count( $draws ) . ' kỳ gần nhất' ) . '</span></h2>' . smb_digit_switch() . '</header>' . smb_book_table( $target, $draws ) . '</section>';
	return smb_layout( $main );
}
