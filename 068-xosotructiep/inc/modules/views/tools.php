<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

function xtt_ticket_digits( string $ticket, int $matched ): string {
	$html = '<span class="xtt-dgs" aria-label="' . esc_attr( $ticket ) . '">';
	$len  = strlen( $ticket );
	for ( $i = 0; $i < $len; $i++ ) {
		$html .= '<span class="xtt-dg' . ( $i >= $len - $matched ? ' xtt-can-m' : '' ) . '">' . esc_html( $ticket[ $i ] ) . '</span>';
	}
	return $html . '</span>';
}

function xtt_ticket_best( string $ticket, array $col ): array {
	$best = array( 0, '', '' );
	foreach ( $col as $prize => $nums ) {
		foreach ( (array) $nums as $num ) {
			$m = xtt_tail_match( $ticket, (string) $num );
			if ( $m > $best[0] ) {
				$best = array( $m, (string) $prize, (string) $num );
			}
		}
	}
	return $best;
}

function xtt_verdict( bool $win, string $ticket, int $matched, string $title, string $sub, string $note, string $money ): string {
	return '<section class="xtt-finding ' . ( $win ? 'xtt-can-win' : 'xtt-can-lose' ) . '">' . xtt_ticket_digits( $ticket, $matched )
		. '<div class="xtt-finding-t"><strong>' . $title . '</strong><span>' . $sub . '</span><span>' . $note . '</span></div>'
		. ( $win ? '<b class="xtt-finding-m">' . esc_html( $money ) . '</b>' : '' ) . '</section>';
}

function xtt_best_cell( array $b ): string {
	return $b[0] ? '<span class="xtt-m' . (int) $b[0] . '">' . (int) $b[0] . ' số</span> <small>' . esc_html( xtt_res_label( $b[1] ) . ' ' . $b[2] ) . '</small>' : '<small>–</small>';
}

function xtt_ticket_script( string $ticket ): string {
	return '<script type="application/json" id="xtt-ticket-data">' . wp_json_encode( $ticket ) . '</script>';
}

function xtt_check_cols( string $first ): array {
	return array( $first, 'Đặc biệt', 'Trùng nhiều nhất', 'Kết quả', 'Thưởng', '<span class="screen-reader-text">Xem</span>' );
}

function xtt_ticket_form( string $ticket = '', string $dai = 'auto', string $picked = '' ): string {
	$form  = '<form class="xtt-paperlot" method="get" action="' . esc_url( xtt_url( 'do-ve-so' ) ) . '">';
	$form .= '<div class="xtt-paperlot-slip"><span class="xtt-paperlot-k">Vé số kiến thiết</span><label class="xtt-paperlot-num"><span class="screen-reader-text">Số vé</span><input name="ve" inputmode="numeric" pattern="\d{5,6}" maxlength="6" autocomplete="off" placeholder="000000" value="' . esc_attr( $ticket ) . '" required></label><span class="xtt-paperlot-s">Chỉ cần nhập số vé: tự dò tất cả đài trong 365 ngày</span></div>';
	$form .= '<div class="xtt-paperlot-prefs xtt-inputs"><label><span>Đài <small>(không bắt buộc)</small></span><select name="dai"><option value="auto"' . selected( $dai, 'auto', false ) . '>Tất cả đài (tự nhận diện)</option><option value="mb"' . selected( $dai, 'mb', false ) . '>XSMB – Miền Bắc</option>';
	foreach ( array( 'mn', 'mt' ) as $r ) {
		$form .= '<optgroup label="' . esc_attr( 'Đài ' . xtt_t_region( $r ) ) . '">';
		foreach ( xtt_region_provinces( $r ) as $slug => $p ) {
			$form .= '<option value="' . esc_attr( $slug ) . '"' . selected( $dai, $slug, false ) . '>' . esc_html( $p['name'] ) . '</option>';
		}
		$form .= '</optgroup>';
	}
	$form .= '</select></label><label><span>Ngày <small>(không bắt buộc)</small></span><input type="date" name="ngay" value="' . esc_attr( $picked ) . '" min="' . esc_attr( xtt_min_date() ) . '" max="' . esc_attr( xtt_today() ) . '"></label>';
	$form .= '<button class="xtt-push xtt-push-red" type="submit">Dò vé</button></div></form>';

	$wd    = xtt_date_weekday( xtt_today() );
	$quick = array(
		'auto' => 'Tất cả đài',
		'mb'   => 'XSMB',
	);
	foreach ( array( 'mn', 'mt' ) as $r ) {
		foreach ( xtt_schedule( $r, $wd ) as $slug ) {
			$quick[ $slug ] = xtt_t_province( $slug, true );
		}
	}
	$form .= '<nav class="xtt-quick" aria-label="Đài quay hôm nay"><span>Hôm nay</span>';
	foreach ( $quick as $slug => $label ) {
		$args  = array_filter( array( 'dai' => $slug, 've' => $ticket ) );
		$form .= '<a href="' . esc_url( add_query_arg( $args, xtt_url( 'do-ve-so' ) ) ) . '"' . ( $dai === $slug ? ' aria-current="true"' : '' ) . '>' . esc_html( $label ) . '</a>';
	}
	return '<div class="xtt-tile xtt-tile-paperlot">' . $form . '</nav></div>';
}

function xtt_view_check(): string {
	$ticket = isset( $_GET['ve'] ) ? substr( (string) preg_replace( '/\D/', '', (string) wp_unslash( $_GET['ve'] ) ), 0, 6 ) : '';
	$dai    = isset( $_GET['dai'] ) ? sanitize_title( wp_unslash( $_GET['dai'] ) ) : 'auto';
	$date   = isset( $_GET['ngay'] ) ? sanitize_text_field( wp_unslash( $_GET['ngay'] ) ) : '';
	$has    = '' !== $ticket || isset( $_GET['ngay'] );
	$auto   = 'auto' === $dai || ! ( 'mb' === $dai || ( xtt_province( $dai ) && 'mb' !== xtt_province( $dai )['region'] ) );
	$all    = $auto && 5 !== strlen( $ticket );
	$range  = $auto && '' !== $ticket && ! xtt_valid_date( $date );
	$picked = xtt_valid_date( $date ) ? $date : '';
	$dai    = $auto ? 'mb' : $dai;
	$region = 'mb' === $dai ? 'mb' : xtt_province( $dai )['region'];
	$draws  = array_values( array_filter( 'mb' === $dai ? xtt_region_draws( 'mb' ) : xtt_province_draws( $dai ), 'xtt_draw_complete' ) );
	if ( ! xtt_valid_date( $date ) ) {
		$latest = $all ? array_values( array_filter( xtt_region_draws( 'mn' ), 'xtt_draw_complete' ) ) : $draws;
		$date   = (string) ( $latest[0]['d'] ?? xtt_today() );
	}
	$name   = 'mb' === $dai ? 'XSMB' : xtt_province( $dai )['name'];
	$len    = 'mb' === $region ? 5 : 6;
	$base   = xtt_url( 'do-ve-so' );
	$column = static fn( array $draw ): array => 'mb' === $dai ? (array) reset( $draw['ps'] ) : (array) ( $draw['ps'][ $dai ] ?? array() );

	$scope = $range
		? ( 5 === strlen( $ticket ) ? 'XSMB 365 ngày' : 'tất cả đài 365 ngày' )
		: ( $all ? 'tất cả đài ngày ' . xtt_t_date( $date ) : $name . ' ngày ' . xtt_t_date( $date ) );
	$copy  = xtt_copy(
		'check',
		array(
			'ticket' => in_array( strlen( $ticket ), array( 5, 6 ), true ) ? $ticket : '',
			'scope'  => $scope,
		)
	);
	xtt_seo_from_copy(
		$copy,
		array(
			'canonical' => $base,
			'noindex'   => $has,
		)
	);
	$main  = xtt_breadcrumbs( array( array( 'Dò vé số', '' ) ) );
	$main .= xtt_page_head( $copy['h1'], $copy['lead'] );

	$main .= xtt_ticket_form( $ticket, $auto ? 'auto' : $dai, $picked );

	$bad_len = xtt_alert( 'Vé miền Nam, miền Trung có 6 chữ số, miền Bắc có 5 chữ số; số đã nhập có ' . strlen( $ticket ) . ' chữ số.' );
	if ( $range ) {
		$main .= in_array( strlen( $ticket ), array( 5, 6 ), true ) ? xtt_check_year( $ticket, $base ) : $bad_len;
	} elseif ( $all && '' !== $ticket ) {
		$main .= 6 === strlen( $ticket ) ? xtt_check_all_stations( $ticket, $date, $base ) : $bad_len;
	} elseif ( '' !== $ticket ) {
		$draw = null;
		foreach ( $draws as $d ) {
			if ( $d['d'] === $date ) {
				$draw = $d;
				break;
			}
		}
		$col = $draw ? $column( $draw ) : array();
		if ( strlen( $ticket ) !== $len ) {
			$main .= xtt_alert( 'Vé ' . esc_html( 'mb' === $region ? 'miền Bắc có 5 chữ số' : 'miền Nam, miền Trung có 6 chữ số' ) . '; số đã nhập có ' . strlen( $ticket ) . ' chữ số.' );
		} elseif ( empty( $col ) ) {
			$main .= xtt_alert( esc_html( $name ) . ' không mở thưởng ngày ' . esc_html( xtt_t_date( $date ) ) . '. Chọn ngày khác hoặc xem bảng 10 kỳ bên dưới.' );
		} else {
			$wins  = xtt_check_ticket( $ticket, $region, $col );
			$best  = xtt_ticket_best( $ticket, $col );
			$total = array_sum( array_column( $wins, 'value' ) );
			$main .= xtt_verdict(
				(bool) $wins,
				$ticket,
				$best[0],
				$wins ? 'Trúng ' . esc_html( $wins[0]['label'] ) : 'Không trúng thưởng',
				esc_html( $name . ' · ' . xtt_t_date_long( $date ) ),
				$best[0] ? 'Trùng ' . (int) $best[0] . ' số cuối với ' . esc_html( xtt_res_label( $best[1] ) ) . ' ' . esc_html( $best[2] ) : 'Không trùng số cuối nào',
				xtt_t_money( $total )
			);
			if ( count( $wins ) > 1 ) {
				$main .= '<div class="xtt-tile"><table class="xtt-datagrid"><tbody>';
				foreach ( $wins as $w ) {
					$main .= '<tr><th scope="row">' . esc_html( $w['label'] ) . '</th><td>Trùng ' . esc_html( $w['number'] ) . '</td><td class="xtt-can-money">' . esc_html( xtt_t_money( $w['value'] ) ) . '</td></tr>';
				}
				$main .= '</tbody></table></div>';
			}
			$main .= xtt_board(
				$draw,
				array(
					'single' => 'mb' === $dai ? '' : $dai,
					'loto'   => false,
					'heading' => 'h3',
				)
			);
			$main .= xtt_ticket_script( $ticket );
		}

		if ( strlen( $ticket ) === $len && $draws ) {
			$rows = '';
			foreach ( array_slice( $draws, 0, 10 ) as $d ) {
				$c     = $column( $d );
				$w     = xtt_check_ticket( $ticket, $region, $c );
				$b     = xtt_ticket_best( $ticket, $c );
				$url   = add_query_arg( array( 've' => $ticket, 'dai' => $dai, 'ngay' => $d['d'] ), $base );
				$rows .= '<tr' . ( $d['d'] === $date ? ' class="xtt-can-cur"' : '' ) . '>' . xtt_stat_date_cell( $d['d'] )
					. '<td>' . xtt_row_specials( array( xtt_column_special( $c ) ) ) . '</td>'
					. '<td>' . xtt_best_cell( $b ) . '</td>'
					. '<td>' . ( $w ? '<strong class="xtt-win">' . esc_html( $w[0]['label'] ) . '</strong>' : '<small>Không trúng</small>' ) . '</td>'
					. '<td class="xtt-can-money">' . ( $w ? esc_html( xtt_t_money( array_sum( array_column( $w, 'value' ) ) ) ) : '' ) . '</td>'
					. '<td><a href="' . esc_url( $url ) . '">Dò</a></td></tr>';
			}
			$main .= xtt_section( 'Vé ' . $ticket . ' với 10 kỳ gần nhất ' . $name ) . xtt_table( 'xtt-datagrid-rows xtt-datagrid-check', xtt_check_cols( 'Ngày' ), $rows );
		}
	}

	$tables = '';
	foreach ( array( 'mn' => array( 'Miền Nam, miền Trung', '6 chữ số' ), 'mb' => array( 'Miền Bắc', '5 chữ số' ) ) as $r => [ $label, $digits ] ) {
		$layout  = xtt_prize_layout( $r );
		$tables .= '<section class="xtt-tile"><h2 class="xtt-tile-hh">' . esc_html( $label ) . ' <small>' . esc_html( $digits ) . ' · vé 10.000đ</small></h2><table class="xtt-datagrid xtt-datagrid-prize">' . xtt_thead( array( 'Giải', 'SL', 'Trùng', 'Giá trị' ) ) . '<tbody>';
		foreach ( xtt_ticket_prizes( $r ) as $key => $p ) {
			$tables .= '<tr class="xtt-degree-' . esc_attr( $key ) . '"><th scope="row">' . esc_html( $p['label'] ) . '</th><td class="xtt-can-num">' . (int) ( $layout[ $key ] ?? 1 ) . '</td><td>' . (int) $p['digits'] . ' số cuối</td><td class="xtt-can-money">' . esc_html( xtt_t_money( $p['value'] ) ) . '</td></tr>';
		}
		if ( 'mb' === $r ) {
			$tables .= '<tr><th scope="row">Khuyến khích</th><td class="xtt-can-num">–</td><td>2 số cuối ĐB</td><td class="xtt-can-money">40.000đ</td></tr>';
		} else {
			$tables .= '<tr><th scope="row">Phụ đặc biệt</th><td class="xtt-can-num">9</td><td>Sai số đầu ĐB</td><td class="xtt-can-money">50.000.000đ</td></tr><tr><th scope="row">Khuyến khích</th><td class="xtt-can-num">45</td><td>Sai 1 số ĐB</td><td class="xtt-can-money">6.000.000đ</td></tr>';
		}
		$tables .= '</tbody></table></section>';
	}
	$main .= xtt_section( 'Cơ cấu giải thưởng' ) . '<div class="xtt-mosaic-2">' . $tables . '</div>';
	return xtt_layout( $main );
}

function xtt_check_year( string $ticket, string $base ): string {
	$from    = xtt_date_shift( xtt_today(), -365 );
	$regions = 5 === strlen( $ticket ) ? array( 'mb' ) : array( 'mn', 'mt' );
	$wins    = array();
	$near    = array();
	$draws   = 0;
	foreach ( $regions as $r ) {
		foreach ( xtt_region_draws( $r ) as $draw ) {
			if ( $draw['d'] < $from ) {
				break;
			}
			if ( ! xtt_draw_complete( $draw ) ) {
				continue;
			}
			foreach ( $draw['ps'] as $slug => $col ) {
				$col = (array) $col;
				++$draws;
				$slug = 'mb' === $r ? 'mb' : (string) $slug;
				foreach ( xtt_check_ticket( $ticket, $r, $col ) as $w ) {
					$wins[] = $w + array(
						'd'    => (string) $draw['d'],
						'slug' => $slug,
						'r'    => $r,
					);
				}
				$b = xtt_ticket_best( $ticket, $col );
				if ( $b[0] >= 2 ) {
					$near[] = array( 'd' => (string) $draw['d'], 'slug' => $slug, 'r' => $r, 'best' => $b );
				}
			}
		}
	}
	if ( ! $draws ) {
		return xtt_alert( 'Chưa có dữ liệu để dò.' );
	}
	$name  = static fn( string $slug ): string => 'mb' === $slug ? 'XSMB' : ( xtt_province( $slug )['name'] ?? xtt_t_province( $slug ) );
	$link  = static fn( string $slug, string $d ): string => 'mb' === $slug ? xtt_url_region_date( 'mb', $d ) : xtt_url_province( $slug, $d );
	$more  = static fn( string $slug, string $d ): string => add_query_arg( array( 've' => $ticket, 'dai' => $slug, 'ngay' => $d ), $base );
	$scope = 'mb' === $regions[0] ? 'XSMB' : 'tất cả đài miền Nam, miền Trung';
	usort( $wins, static fn( $a, $b ) => array( $b['value'], $b['d'] ) <=> array( $a['value'], $a['d'] ) );
	usort( $near, static fn( $a, $b ) => array( $b['best'][0], $b['d'] ) <=> array( $a['best'][0], $a['d'] ) );
	$sum   = array_sum( array_column( $wins, 'value' ) );
	$top   = $wins[0] ?? null;
	$best  = $near[0]['best'] ?? array( 0, '', '' );

	$html = xtt_verdict(
		(bool) $top,
		$ticket,
		$top ? strlen( $ticket ) : (int) $best[0],
		$top ? 'Trúng ' . count( $wins ) . ' lần trong 365 ngày' : 'Không trúng trong 365 ngày qua',
		'Dò ' . esc_html( $scope ) . ' · ' . $draws . ' lượt mở thưởng từ ' . esc_html( xtt_t_date( $from ) ),
		$top
			? 'Cao nhất: ' . esc_html( $top['label'] . ' – ' . $name( $top['slug'] ) . ' ' . xtt_t_date( $top['d'] ) )
			: ( $best[0] ? 'Gần nhất: trùng ' . (int) $best[0] . ' số cuối với ' . esc_html( xtt_res_label( $best[1] ) . ' ' . $best[2] . ' (' . $name( $near[0]['slug'] ) . ' ' . xtt_t_date( $near[0]['d'] ) . ')' ) : 'Không trùng số cuối nào' ),
		xtt_t_money( $sum )
	);

	$cols = array( 'Ngày', 'Đài', 'Giải', 'Số', 'Thưởng', '<span class="screen-reader-text">Xem</span>' );
	$row  = static function ( array $x, string $label, string $num, string $money, bool $win ) use ( $name, $link, $more ): string {
		return '<tr' . ( $win ? ' class="xtt-can-cur"' : '' ) . '><td>' . esc_html( xtt_t_weekday( xtt_date_weekday( $x['d'] ), true ) . ' ' . xtt_t_date( $x['d'] ) ) . '</td>'
			. '<th scope="row"><a href="' . esc_url( $link( $x['slug'], $x['d'] ) ) . '">' . esc_html( $name( $x['slug'] ) ) . '</a></th>'
			. '<td>' . ( $win ? '<strong class="xtt-win">' . esc_html( $label ) . '</strong>' : '<small>' . esc_html( $label ) . '</small>' ) . '</td>'
			. '<td class="xtt-can-db">' . esc_html( $num ) . '</td><td class="xtt-can-money">' . esc_html( $money ) . '</td>'
			. '<td><a href="' . esc_url( $more( $x['slug'], $x['d'] ) ) . '">Chi tiết</a></td></tr>';
	};
	if ( $wins ) {
		$body = '';
		foreach ( $wins as $w ) {
			$body .= $row( $w, $w['label'], (string) $w['number'], xtt_t_money( $w['value'] ), true );
		}
		$html .= xtt_section( 'Các lần trúng của vé ' . $ticket ) . xtt_table( 'xtt-datagrid-rows xtt-datagrid-check', $cols, $body );
	}
	$near = array_slice( array_filter( $near, static fn( $x ) => ! $wins || $x['best'][0] >= 3 ), 0, 10 );
	if ( $near ) {
		$body = '';
		foreach ( $near as $x ) {
			$body .= $row( $x, 'Trùng ' . (int) $x['best'][0] . ' số – ' . xtt_res_label( $x['best'][1] ), $x['best'][2], '', false );
		}
		$html .= xtt_section( 'Các lần trùng gần nhất' ) . xtt_table( 'xtt-datagrid-rows xtt-datagrid-check', $cols, $body );
	}
	$html .= '<p class="xtt-annotation">Muốn dò một ngày hoặc một đài cụ thể, chọn ở ô Đài và Ngày mở thưởng phía trên.</p>';
	return $html . xtt_ticket_script( $ticket );
}

function xtt_check_all_stations( string $ticket, string $date, string $base ): string {
	$rows = array();
	foreach ( array( 'mn', 'mt' ) as $r ) {
		$draw = xtt_region_draw_on( $r, $date );
		if ( ! $draw || ! xtt_draw_complete( $draw ) ) {
			continue;
		}
		foreach ( $draw['ps'] as $slug => $col ) {
			$col    = (array) $col;
			$wins   = xtt_check_ticket( $ticket, $r, $col );
			$rows[] = array(
				'slug'  => (string) $slug,
				'r'     => $r,
				'col'   => $col,
				'wins'  => $wins,
				'total' => array_sum( array_column( $wins, 'value' ) ),
				'best'  => xtt_ticket_best( $ticket, $col ),
			);
		}
	}
	if ( empty( $rows ) ) {
		return xtt_alert( 'Chưa có kết quả miền Nam, miền Trung ngày ' . esc_html( xtt_t_date( $date ) ) . '. Chọn ngày khác để dò.' );
	}
	usort( $rows, static fn( $a, $b ) => array( $b['total'], $b['best'][0] ) <=> array( $a['total'], $a['best'][0] ) );
	$top   = $rows[0];
	$won   = array_filter( $rows, static fn( $x ) => $x['wins'] );
	$sum   = array_sum( array_column( $rows, 'total' ) );
	$name  = static fn( string $slug ): string => xtt_province( $slug )['name'] ?? xtt_t_province( $slug );
	$html  = xtt_verdict(
		(bool) $won,
		$ticket,
		$top['best'][0],
		$won ? 'Trúng ' . esc_html( $top['wins'][0]['label'] ) . ' – ' . esc_html( $name( $top['slug'] ) ) : 'Không trúng đài nào',
		'Tự nhận diện vé 6 số · ' . count( $rows ) . ' đài miền Nam, miền Trung · ' . esc_html( xtt_t_date_long( $date ) ),
		$won ? 'Trúng ở ' . count( $won ) . ' đài' : ( $top['best'][0] ? 'Gần nhất: trùng ' . (int) $top['best'][0] . ' số cuối với ' . esc_html( xtt_res_label( $top['best'][1] ) . ' ' . $top['best'][2] ) . ' (' . $name( $top['slug'] ) . ')' : 'Không trùng số cuối nào' ),
		xtt_t_money( $sum )
	);

	$body = '';
	foreach ( $rows as $x ) {
		$b     = $x['best'];
		$url   = add_query_arg( array( 've' => $ticket, 'dai' => $x['slug'], 'ngay' => $date ), $base );
		$body .= '<tr' . ( $x['wins'] ? ' class="xtt-can-cur"' : '' ) . '><th scope="row"><a href="' . esc_url( xtt_url_province( $x['slug'], $date ) ) . '">' . esc_html( $name( $x['slug'] ) ) . '</a><small>' . esc_html( xtt_t_code( $x['r'] ) ) . '</small></th>'
			. '<td>' . xtt_row_specials( array( xtt_column_special( $x['col'] ) ) ) . '</td>'
			. '<td>' . xtt_best_cell( $b ) . '</td>'
			. '<td>' . ( $x['wins'] ? '<strong class="xtt-win">' . esc_html( implode( ', ', array_column( $x['wins'], 'label' ) ) ) . '</strong>' : '<small>Không trúng</small>' ) . '</td>'
			. '<td class="xtt-can-money">' . ( $x['wins'] ? esc_html( xtt_t_money( $x['total'] ) ) : '' ) . '</td>'
			. '<td><a href="' . esc_url( $url ) . '">Chi tiết</a></td></tr>';
	}
	$html .= xtt_section( 'Vé ' . $ticket . ' với tất cả đài ngày ' . xtt_t_date( $date ) ) . xtt_table( 'xtt-datagrid-rows xtt-datagrid-check', xtt_check_cols( 'Đài' ), $body );
	return $html . xtt_ticket_script( $ticket );
}

function xtt_next_draw( array $days, string $region ): string {
	for ( $i = 0; $i < 8; $i++ ) {
		$d = xtt_date_shift( xtt_today(), $i );
		if ( in_array( xtt_date_weekday( $d ), $days, true ) && ( $i > 0 || 'after' !== xtt_region_phase( $region ) ) ) {
			return $d;
		}
	}
	return '';
}

function xtt_view_schedule(): string {
	$copy = xtt_copy( 'schedule' );
	xtt_seo_from_copy( $copy, array( 'canonical' => xtt_url( 'lich-mo-thuong' ) ) );
	$today   = xtt_today();
	$wd      = xtt_date_weekday( $today );
	$order   = array( 'mn', 'mt', 'mb' );
	$main    = xtt_breadcrumbs( array( array( 'Lịch mở thưởng', '' ) ) );
	$main   .= xtt_page_head( $copy['h1'], $copy['lead'] );
	$day_lbl = static fn( string $d ): string => $d === $today ? 'Hôm nay' : ( xtt_date_shift( $today, 1 ) === $d ? 'Ngày mai' : xtt_t_weekday( xtt_date_weekday( $d ), true ) . ' ' . xtt_t_date( $d, false ) );

	$main .= xtt_section( 'Hôm nay, ' . xtt_t_date_long( $today ) ) . '<div class="xtt-roster">';
	foreach ( $order as $r ) {
		$info  = xtt_regions()[ $r ];
		$main .= '<section class="xtt-roster-c xtt-roster-c-' . esc_attr( $r ) . '"><header><a href="' . esc_url( xtt_url_region( $r ) ) . '">' . esc_html( xtt_t_code( $r ) ) . '</a><time>' . esc_html( $info['start'] . ' – ' . $info['end'] ) . '</time></header>' . xtt_phase_label( $r ) . '<ul>';
		foreach ( xtt_schedule( $r, $wd ) as $slug ) {
			$p     = xtt_province( $slug );
			$main .= '<li><a href="' . esc_url( xtt_url_province( $slug ) ) . '">' . esc_html( $p['name'] ) . '</a><small>' . esc_html( $p['code'] ) . '</small></li>';
		}
		$main .= '</ul></section>';
	}
	$main .= '</div>';

	$cols = array( 'Thứ' );
	foreach ( $order as $r ) {
		$cols[] = esc_html( xtt_t_code( $r ) ) . ' <small>' . esc_html( xtt_regions()[ $r ]['start'] ) . '</small>';
	}
	$cols[] = 'Vietlott';
	$body   = '';
	foreach ( array_keys( xtt_weekdays() ) as $d ) {
		$body .= '<tr' . ( $d === $wd ? ' class="xtt-can-today"' : '' ) . '><th scope="row"><a href="' . esc_url( xtt_url_region_weekday( 'mn', $d ) ) . '">' . esc_html( xtt_t_weekday( $d ) ) . '</a>' . ( $d === $wd ? '<small>Hôm nay</small>' : '' ) . '</th>';
		foreach ( $order as $r ) {
			$links = array_map( static fn( $s ) => '<a href="' . esc_url( xtt_url_province( $s ) ) . '">' . esc_html( xtt_t_province( $s ) ) . '<small>' . esc_html( xtt_province( $s )['code'] ?? '' ) . '</small></a>', xtt_schedule( $r, $d ) );
			$body .= '<td>' . implode( '', $links ) . '</td>';
		}
		$games = array();
		foreach ( xtt_vl_games() as $game => $g ) {
			if ( in_array( $d, $g['days'], true ) ) {
				$games[] = '<a href="' . esc_url( xtt_url_vietlott( $game ) ) . '">' . esc_html( $g['name'] ) . ( isset( $g['times'] ) ? '<small>' . esc_html( implode( ', ', $g['times'] ) ) . '</small>' : '' ) . '</a>';
			}
		}
		$body .= '<td>' . implode( '', $games ) . '</td></tr>';
	}
	$main .= xtt_section( 'Lịch quay trong tuần' ) . xtt_table( 'xtt-datagrid-week', $cols, $body );

	$body = '';
	foreach ( $order as $r ) {
		$info  = xtt_regions()[ $r ];
		$slots = 0;
		foreach ( array_keys( xtt_weekdays() ) as $d ) {
			$slots += count( xtt_schedule( $r, $d ) );
		}
		$prizes = array_sum( xtt_prize_layout( $r ) );
		$db     = xtt_ticket_prizes( $r )['db']['value'];
		$next   = xtt_next_draw( array_keys( xtt_weekdays() ), $r );
		$body  .= '<tr><th scope="row"><a href="' . esc_url( xtt_url_region( $r ) ) . '">' . esc_html( xtt_t_code( $r ) ) . '</a><small>' . esc_html( xtt_t_region( $r, true ) ) . '</small></th><td>' . esc_html( $info['start'] . ' – ' . $info['end'] ) . '</td><td class="xtt-can-num">' . (int) $slots . '</td><td class="xtt-can-num">' . (int) $prizes . '</td><td>' . ( 'mb' === $r ? '5 số' : '6 số' ) . '</td><td class="xtt-can-money">' . esc_html( xtt_t_money( $db ) ) . '</td><td>' . esc_html( $day_lbl( $next ) ) . '</td></tr>';
	}
	$main .= xtt_section( 'Giờ quay và cơ cấu từng miền' ) . xtt_table( 'xtt-datagrid-rows', array( 'Miền', 'Giờ quay', 'Đài / tuần', 'Số giải', 'Vé', 'Giải đặc biệt', 'Kỳ tới' ), $body );

	foreach ( $order as $r ) {
		$body = '';
		foreach ( xtt_region_provinces( $r ) as $slug => $p ) {
			$next  = xtt_next_draw( $p['days'], $r );
			$body .= '<tr' . ( in_array( $wd, $p['days'], true ) ? ' class="xtt-can-today"' : '' ) . '><th scope="row"><a href="' . esc_url( xtt_url_province( $slug ) ) . '">' . esc_html( $p['name'] ) . '</a></th><td><span class="xtt-figure">' . esc_html( $p['code'] ) . '</span></td><td>' . esc_html( xtt_t_weekdays( $p['days'] ) ) . '</td><td>' . esc_html( $day_lbl( $next ) ) . '</td><td class="xtt-acts"><a href="' . esc_url( xtt_url_province( $slug ) ) . '">Kết quả</a>' . ( 'mb' !== $r ? '<a href="' . esc_url( xtt_url_stats( 'lo-gan', $slug ) ) . '">Lô gan</a>' : '' ) . '</td></tr>';
		}
		$main .= xtt_section( 'Lịch quay từng đài ' . xtt_t_region( $r ) ) . xtt_table( 'xtt-datagrid-rows xtt-datagrid-sta', array( 'Đài', 'Mã', 'Ngày quay', 'Kỳ tới', 'Xem' ), $body );
	}

	$body = '';
	foreach ( xtt_vl_games() as $game => $g ) {
		$v     = xtt_vl_draws( $game, 1 )[0] ?? null;
		$next  = xtt_vl_next( $game );
		$body .= '<tr><th scope="row"><a href="' . esc_url( xtt_url_vietlott( $game ) ) . '">' . esc_html( $g['name'] ) . '</a></th><td>' . esc_html( xtt_vl_when( $game ) ) . '</td><td>' . esc_html( $next ? $day_lbl( wp_date( 'Y-m-d', $next, xtt_tz() ) ) . ' ' . wp_date( 'H:i', $next, xtt_tz() ) : '–' ) . '</td><td class="xtt-can-money">' . ( $v && '' !== $v['jackpot'] ? esc_html( xtt_t_money( $v['jackpot'] ) ) : '–' ) . '</td></tr>';
	}
	return xtt_layout( $main . xtt_section( 'Lịch quay Vietlott' ) . xtt_table( 'xtt-datagrid-rows', array( 'Trò chơi', 'Giờ quay', 'Kỳ tới', 'Jackpot hiện tại' ), $body ) );
}

function xtt_view_print(): string {
	$mien = isset( $_GET['mien'] ) ? sanitize_key( wp_unslash( $_GET['mien'] ) ) : 'all';
	$date = isset( $_GET['ngay'] ) ? sanitize_text_field( wp_unslash( $_GET['ngay'] ) ) : '';
	$loto = ! isset( $_GET['loto'] ) || '1' === $_GET['loto'];
	$mien = in_array( $mien, array( 'all', 'mb', 'mt', 'mn' ), true ) ? $mien : 'all';
	if ( ! xtt_valid_date( $date ) || $date > xtt_today() ) {
		$date = xtt_today();
		$done = false;
		foreach ( array( 'mn', 'mt', 'mb' ) as $r ) {
			$d    = xtt_region_draw_on( $r, $date );
			$done = $done || ( $d && xtt_draw_complete( $d ) );
		}
		$date = $done ? $date : xtt_date_shift( $date, -1 );
	}
	$copy = xtt_copy(
		'print',
		array(
			'date'  => $date,
			'scope' => 'all' === $mien ? '3 miền' : xtt_t_code( $mien ),
		)
	);
	xtt_seo_from_copy(
		$copy,
		array(
			'canonical' => xtt_url( 'in-ve-so' ),
			'noindex'   => isset( $_GET['ngay'] ) || isset( $_GET['mien'] ),
		)
	);
	$main  = xtt_breadcrumbs( array( array( 'In vé số', '' ) ) );
	$main .= xtt_page_head( $copy['h1'], $copy['lead'] );

	$form  = '<form class="xtt-inputs xtt-printbar" method="get" action="' . esc_url( xtt_url( 'in-ve-so' ) ) . '"><label><span>Miền</span><select name="mien">';
	foreach ( array( 'all' => 'Cả 3 miền', 'mn' => 'XSMN – Miền Nam', 'mt' => 'XSMT – Miền Trung', 'mb' => 'XSMB – Miền Bắc' ) as $k => $label ) {
		$form .= '<option value="' . esc_attr( $k ) . '"' . selected( $mien, $k, false ) . '>' . esc_html( $label ) . '</option>';
	}
	$form .= '</select></label><label><span>Ngày</span><input type="date" name="ngay" value="' . esc_attr( $date ) . '" min="' . esc_attr( xtt_min_date() ) . '" max="' . esc_attr( xtt_today() ) . '"></label>';
	$form .= '<label><span>Lô tô</span><select name="loto"><option value="1"' . selected( $loto, true, false ) . '>Kèm lô tô</option><option value="0"' . selected( $loto, false, false ) . '>Chỉ kết quả</option></select></label>';
	$form .= '<button class="xtt-push" type="submit">Xem bản in</button><button class="xtt-push xtt-push-red" type="button" data-xtt-print>In ngay</button></form>';
	$main .= $form;

	$boards = '';
	foreach ( 'all' === $mien ? array( 'mn', 'mt', 'mb' ) : array( $mien ) as $r ) {
		$d = xtt_region_draw_on( $r, $date );
		if ( $d ) {
			$boards .= xtt_board(
				$d,
				array(
					'link' => false,
					'loto' => $loto,
				)
			);
		}
	}
	$main .= '<article class="xtt-sheet' . ( 'all' === $mien ? ' xtt-sheet-all' : '' ) . '"><header class="xtt-sheet-hh"><span class="xtt-sheet-mark">' . xtt_logo( 34 ) . '</span><strong>Kết quả xổ số ' . esc_html( 'all' === $mien ? '3 miền' : xtt_t_region( $mien ) ) . '</strong><time>' . esc_html( xtt_t_date_long( $date ) ) . '</time></header>';
	$main .= '' !== $boards ? '<div class="xtt-sheet-b">' . $boards . '</div>' : xtt_empty( 'Không có kết quả ngày ' . xtt_t_date( $date ) . '.' );
	$main .= '<footer class="xtt-sheet-f"><span>' . esc_html( wp_parse_url( home_url(), PHP_URL_HOST ) ) . '</span><span>Bản in kết quả, chỉ dùng để dò. Kết quả chính thức theo công ty xổ số.</span></footer></article>';
	return xtt_layout( $main );
}

function xtt_dream_toggle( string $name, string $note ): string {
	return '<button type="button" class="xtt-vision-push" data-xtt-tip="' . esc_attr( $note ) . '" aria-label="' . esc_attr( 'Giải nghĩa ' . $name . ': ' . $note ) . '">!</button>';
}

function xtt_dream_q( string $name, array $nums ): string {
	return $name . ' ' . implode( ' ', array_map( static fn( $x ) => sprintf( '%02d', $x ), $nums ) );
}

function xtt_view_dream(): string {
	$copy = xtt_copy( 'dream' );
	xtt_seo_from_copy( $copy, array( 'canonical' => xtt_url( 'so-mo' ) ) );
	$main  = xtt_breadcrumbs( array( array( 'Sổ mơ', '' ) ) );
	$main .= xtt_page_head( $copy['h1'], $copy['lead'] );

	$book    = xtt_dream_book();
	$letters = array();
	foreach ( $book as [ $dream ] ) {
		$letters[ xtt_dream_letter( $dream ) ] = true;
	}
	$main .= '<div class="xtt-tile xtt-dreambar"><label class="xtt-dreamq"><span class="screen-reader-text">Tìm giấc mơ hoặc con số</span><input type="search" data-xtt-dream placeholder="Tìm giấc mơ hoặc con số, ví dụ: rắn, 32" autocomplete="off"></label><nav class="xtt-az" aria-label="Theo chữ cái">';
	foreach ( array_keys( $letters ) as $l ) {
		$main .= '<a href="#xtt-moverow-' . esc_attr( strtolower( $l ) ) . '">' . esc_html( $l ) . '</a>';
	}
	$main .= '</nav><p class="xtt-dreamn" data-xtt-dream-count>' . count( $book ) . ' giấc mơ</p></div>';

	$main .= xtt_section( 'Bảng 36 con vật' ) . '<ol class="xtt-beasts">';
	foreach ( xtt_dream_animals() as $i => [ $name, $nums, $note ] ) {
		$main .= '<li data-xtt-dream-item data-q="' . esc_attr( xtt_dream_q( $name, $nums ) ) . '"><span class="xtt-beasts-i">' . (int) $i . '</span><b>' . esc_html( $name ) . '</b>' . xtt_dream_toggle( $name, $note ) . xtt_pair_chips( $nums ) . '</li>';
	}
	$main .= '</ol>';

	$main .= xtt_section( 'Giải mã giấc mơ' ) . '<div class="xtt-tile"><table class="xtt-datagrid xtt-datagrid-vision">' . xtt_thead( array( 'Giấc mơ', 'Con số', '<span class="screen-reader-text">Giải nghĩa</span>' ) );
	$cur   = '';
	foreach ( $book as [ $dream, $nums, $note ] ) {
		$l = xtt_dream_letter( $dream );
		if ( $l !== $cur ) {
			$main .= ( '' !== $cur ? '</tbody>' : '' ) . '<tbody id="xtt-moverow-' . esc_attr( strtolower( $l ) ) . '" data-xtt-dream-group><tr class="xtt-vision-l"><th colspan="3">' . esc_html( $l ) . '</th></tr>';
			$cur   = $l;
		}
		$main .= '<tr data-xtt-dream-item data-q="' . esc_attr( xtt_dream_q( $dream, $nums ) ) . '"><th scope="row">' . esc_html( $dream ) . '</th><td>' . xtt_pair_chips( $nums ) . '</td><td class="xtt-vision-t">' . xtt_dream_toggle( $dream, $note ) . '</td></tr>';
	}
	$main .= '</tbody></table><p class="xtt-hollow" data-xtt-dream-none hidden>Không tìm thấy giấc mơ phù hợp.</p></div>';
	return xtt_layout( $main );
}

function xtt_view_404(): string {
	global $wp_query;
	$wp_query->set_404();
	status_header( 404 );
	$copy = xtt_copy( '404' );
	xtt_seo_set(
		array(
			'title'   => $copy['title'],
			'noindex' => true,
		)
	);
	return xtt_layout( xtt_page_head( $copy['h1'] ) . xtt_empty( 'Trang không tồn tại hoặc chưa có dữ liệu.', '<p><a class="xtt-push" href="' . esc_url( xtt_url() ) . '">Về trang chủ</a></p>' ) );
}
