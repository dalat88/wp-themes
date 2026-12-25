<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

function smb_ticket_digits( string $ticket, int $matched ): string {
	$html = '<span class="smb-dgs" aria-label="' . esc_attr( $ticket ) . '">';
	$len  = strlen( $ticket );
	for ( $i = 0; $i < $len; $i++ ) {
		$html .= '<span class="smb-dg' . ( $i >= $len - $matched ? ' smb-has-m' : '' ) . '">' . esc_html( $ticket[ $i ] ) . '</span>';
	}
	return $html . '</span>';
}

function smb_ticket_best( string $ticket, array $col ): array {
	$best = array( 0, '', '' );
	foreach ( $col as $prize => $nums ) {
		foreach ( (array) $nums as $num ) {
			$m = smb_tail_match( $ticket, (string) $num );
			if ( $m > $best[0] ) {
				$best = array( $m, (string) $prize, (string) $num );
			}
		}
	}
	return $best;
}

function smb_verdict( bool $win, string $ticket, int $matched, string $title, string $sub, string $note, string $money ): string {
	return '<section class="smb-conclusion ' . ( $win ? 'smb-has-win' : 'smb-has-lose' ) . '">' . smb_ticket_digits( $ticket, $matched )
		. '<div class="smb-conclusion-t"><strong>' . $title . '</strong><span>' . $sub . '</span><span>' . $note . '</span></div>'
		. ( $win ? '<b class="smb-conclusion-m">' . esc_html( $money ) . '</b>' : '' ) . '</section>';
}

function smb_best_cell( array $b ): string {
	return $b[0] ? '<span class="smb-m' . (int) $b[0] . '">' . (int) $b[0] . ' số</span> <small>' . esc_html( smb_res_label( $b[1] ) . ' ' . $b[2] ) . '</small>' : '<small>–</small>';
}

function smb_ticket_script( string $ticket ): string {
	return '<script type="application/json" id="smb-ticket-data">' . wp_json_encode( $ticket ) . '</script>';
}

function smb_check_cols( string $first ): array {
	return array( $first, 'Đặc biệt', 'Trùng nhiều nhất', 'Kết quả', 'Thưởng', '<span class="screen-reader-text">Xem</span>' );
}

function smb_ticket_form( string $ticket = '', string $dai = 'auto', string $picked = '' ): string {
	$form  = '<form class="smb-voucher" method="get" action="' . esc_url( smb_url( 'do-ve-so' ) ) . '">';
	$form .= '<div class="smb-voucher-token"><span class="smb-voucher-k">Vé số kiến thiết</span><label class="smb-voucher-num"><span class="screen-reader-text">Số vé</span><input name="ve" inputmode="numeric" pattern="\d{5,6}" maxlength="6" autocomplete="off" placeholder="000000" value="' . esc_attr( $ticket ) . '" required></label><span class="smb-voucher-s">Chỉ cần nhập số vé: tự dò tất cả đài trong 365 ngày</span></div>';
	$form .= '<div class="smb-voucher-variants smb-inputs"><label><span>Đài <small>(không bắt buộc)</small></span><select name="dai"><option value="auto"' . selected( $dai, 'auto', false ) . '>Tất cả đài (tự nhận diện)</option><option value="mb"' . selected( $dai, 'mb', false ) . '>XSMB – Miền Bắc</option>';
	foreach ( array( 'mn', 'mt' ) as $r ) {
		$form .= '<optgroup label="' . esc_attr( 'Đài ' . smb_t_region( $r ) ) . '">';
		foreach ( smb_region_provinces( $r ) as $slug => $p ) {
			$form .= '<option value="' . esc_attr( $slug ) . '"' . selected( $dai, $slug, false ) . '>' . esc_html( $p['name'] ) . '</option>';
		}
		$form .= '</optgroup>';
	}
	$form .= '</select></label><label><span>Ngày <small>(không bắt buộc)</small></span><input type="date" name="ngay" value="' . esc_attr( $picked ) . '" min="' . esc_attr( smb_min_date() ) . '" max="' . esc_attr( smb_today() ) . '"></label>';
	$form .= '<button class="smb-trigger smb-trigger-red" type="submit">Dò vé</button></div></form>';

	$wd    = smb_date_weekday( smb_today() );
	$quick = array(
		'auto' => 'Tất cả đài',
		'mb'   => 'XSMB',
	);
	foreach ( array( 'mn', 'mt' ) as $r ) {
		foreach ( smb_schedule( $r, $wd ) as $slug ) {
			$quick[ $slug ] = smb_t_province( $slug, true );
		}
	}
	$form .= '<nav class="smb-quick" aria-label="Đài quay hôm nay"><span>Hôm nay</span>';
	foreach ( $quick as $slug => $label ) {
		$args  = array_filter( array( 'dai' => $slug, 've' => $ticket ) );
		$form .= '<a href="' . esc_url( add_query_arg( $args, smb_url( 'do-ve-so' ) ) ) . '"' . ( $dai === $slug ? ' aria-current="true"' : '' ) . '>' . esc_html( $label ) . '</a>';
	}
	return '<div class="smb-plate smb-plate-voucher">' . $form . '</nav></div>';
}

function smb_view_check(): string {
	$ticket = isset( $_GET['ve'] ) ? substr( (string) preg_replace( '/\D/', '', (string) wp_unslash( $_GET['ve'] ) ), 0, 6 ) : '';
	$dai    = isset( $_GET['dai'] ) ? sanitize_title( wp_unslash( $_GET['dai'] ) ) : 'auto';
	$date   = isset( $_GET['ngay'] ) ? sanitize_text_field( wp_unslash( $_GET['ngay'] ) ) : '';
	$has    = '' !== $ticket || isset( $_GET['ngay'] );
	$auto   = 'auto' === $dai || ! ( 'mb' === $dai || ( smb_province( $dai ) && 'mb' !== smb_province( $dai )['region'] ) );
	$all    = $auto && 5 !== strlen( $ticket );
	$range  = $auto && '' !== $ticket && ! smb_valid_date( $date );
	$picked = smb_valid_date( $date ) ? $date : '';
	$dai    = $auto ? 'mb' : $dai;
	$region = 'mb' === $dai ? 'mb' : smb_province( $dai )['region'];
	$draws  = array_values( array_filter( 'mb' === $dai ? smb_region_draws( 'mb' ) : smb_province_draws( $dai ), 'smb_draw_complete' ) );
	if ( ! smb_valid_date( $date ) ) {
		$latest = $all ? array_values( array_filter( smb_region_draws( 'mn' ), 'smb_draw_complete' ) ) : $draws;
		$date   = (string) ( $latest[0]['d'] ?? smb_today() );
	}
	$name   = 'mb' === $dai ? 'XSMB' : smb_province( $dai )['name'];
	$len    = 'mb' === $region ? 5 : 6;
	$base   = smb_url( 'do-ve-so' );
	$column = static fn( array $draw ): array => 'mb' === $dai ? (array) reset( $draw['ps'] ) : (array) ( $draw['ps'][ $dai ] ?? array() );

	$scope = $range
		? ( 5 === strlen( $ticket ) ? 'XSMB 365 ngày' : 'tất cả đài 365 ngày' )
		: ( $all ? 'tất cả đài ngày ' . smb_t_date( $date ) : $name . ' ngày ' . smb_t_date( $date ) );
	$copy  = smb_copy(
		'check',
		array(
			'ticket' => in_array( strlen( $ticket ), array( 5, 6 ), true ) ? $ticket : '',
			'scope'  => $scope,
		)
	);
	smb_seo_from_copy(
		$copy,
		array(
			'canonical' => $base,
			'noindex'   => $has,
		)
	);
	$main  = smb_breadcrumbs( array( array( 'Dò vé số', '' ) ) );
	$main .= smb_page_head( $copy['h1'], $copy['lead'] );

	$main .= smb_ticket_form( $ticket, $auto ? 'auto' : $dai, $picked );

	$bad_len = smb_alert( 'Vé miền Nam, miền Trung có 6 chữ số, miền Bắc có 5 chữ số; số đã nhập có ' . strlen( $ticket ) . ' chữ số.' );
	if ( $range ) {
		$main .= in_array( strlen( $ticket ), array( 5, 6 ), true ) ? smb_check_year( $ticket, $base ) : $bad_len;
	} elseif ( $all && '' !== $ticket ) {
		$main .= 6 === strlen( $ticket ) ? smb_check_all_stations( $ticket, $date, $base ) : $bad_len;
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
			$main .= smb_alert( 'Vé ' . esc_html( 'mb' === $region ? 'miền Bắc có 5 chữ số' : 'miền Nam, miền Trung có 6 chữ số' ) . '; số đã nhập có ' . strlen( $ticket ) . ' chữ số.' );
		} elseif ( empty( $col ) ) {
			$main .= smb_alert( esc_html( $name ) . ' không mở thưởng ngày ' . esc_html( smb_t_date( $date ) ) . '. Chọn ngày khác hoặc xem bảng 10 kỳ bên dưới.' );
		} else {
			$wins  = smb_check_ticket( $ticket, $region, $col );
			$best  = smb_ticket_best( $ticket, $col );
			$total = array_sum( array_column( $wins, 'value' ) );
			$main .= smb_verdict(
				(bool) $wins,
				$ticket,
				$best[0],
				$wins ? 'Trúng ' . esc_html( $wins[0]['label'] ) : 'Không trúng thưởng',
				esc_html( $name . ' · ' . smb_t_date_long( $date ) ),
				$best[0] ? 'Trùng ' . (int) $best[0] . ' số cuối với ' . esc_html( smb_res_label( $best[1] ) ) . ' ' . esc_html( $best[2] ) : 'Không trùng số cuối nào',
				smb_t_money( $total )
			);
			if ( count( $wins ) > 1 ) {
				$main .= '<div class="smb-plate"><table class="smb-table"><tbody>';
				foreach ( $wins as $w ) {
					$main .= '<tr><th scope="row">' . esc_html( $w['label'] ) . '</th><td>Trùng ' . esc_html( $w['number'] ) . '</td><td class="smb-has-money">' . esc_html( smb_t_money( $w['value'] ) ) . '</td></tr>';
				}
				$main .= '</tbody></table></div>';
			}
			$main .= smb_board(
				$draw,
				array(
					'single' => 'mb' === $dai ? '' : $dai,
					'loto'   => false,
					'heading' => 'h3',
				)
			);
			$main .= smb_ticket_script( $ticket );
		}

		if ( strlen( $ticket ) === $len && $draws ) {
			$rows = '';
			foreach ( array_slice( $draws, 0, 10 ) as $d ) {
				$c     = $column( $d );
				$w     = smb_check_ticket( $ticket, $region, $c );
				$b     = smb_ticket_best( $ticket, $c );
				$url   = add_query_arg( array( 've' => $ticket, 'dai' => $dai, 'ngay' => $d['d'] ), $base );
				$rows .= '<tr' . ( $d['d'] === $date ? ' class="smb-has-cur"' : '' ) . '>' . smb_stat_date_cell( $d['d'] )
					. '<td>' . smb_row_specials( array( smb_column_special( $c ) ) ) . '</td>'
					. '<td>' . smb_best_cell( $b ) . '</td>'
					. '<td>' . ( $w ? '<strong class="smb-win">' . esc_html( $w[0]['label'] ) . '</strong>' : '<small>Không trúng</small>' ) . '</td>'
					. '<td class="smb-has-money">' . ( $w ? esc_html( smb_t_money( array_sum( array_column( $w, 'value' ) ) ) ) : '' ) . '</td>'
					. '<td><a href="' . esc_url( $url ) . '">Dò</a></td></tr>';
			}
			$main .= smb_section( 'Vé ' . $ticket . ' với 10 kỳ gần nhất ' . $name ) . smb_table( 'smb-table-rows smb-table-check', smb_check_cols( 'Ngày' ), $rows );
		}
	}

	$tables = '';
	foreach ( array( 'mn' => array( 'Miền Nam, miền Trung', '6 chữ số' ), 'mb' => array( 'Miền Bắc', '5 chữ số' ) ) as $r => [ $label, $digits ] ) {
		$layout  = smb_prize_layout( $r );
		$tables .= '<section class="smb-plate"><h2 class="smb-plate-hdr">' . esc_html( $label ) . ' <small>' . esc_html( $digits ) . ' · vé 10.000đ</small></h2><table class="smb-table smb-table-prize">' . smb_thead( array( 'Giải', 'SL', 'Trùng', 'Giá trị' ) ) . '<tbody>';
		foreach ( smb_ticket_prizes( $r ) as $key => $p ) {
			$tables .= '<tr class="smb-class-' . esc_attr( $key ) . '"><th scope="row">' . esc_html( $p['label'] ) . '</th><td class="smb-has-num">' . (int) ( $layout[ $key ] ?? 1 ) . '</td><td>' . (int) $p['digits'] . ' số cuối</td><td class="smb-has-money">' . esc_html( smb_t_money( $p['value'] ) ) . '</td></tr>';
		}
		if ( 'mb' === $r ) {
			$tables .= '<tr><th scope="row">Khuyến khích</th><td class="smb-has-num">–</td><td>2 số cuối ĐB</td><td class="smb-has-money">40.000đ</td></tr>';
		} else {
			$tables .= '<tr><th scope="row">Phụ đặc biệt</th><td class="smb-has-num">9</td><td>Sai số đầu ĐB</td><td class="smb-has-money">50.000.000đ</td></tr><tr><th scope="row">Khuyến khích</th><td class="smb-has-num">45</td><td>Sai 1 số ĐB</td><td class="smb-has-money">6.000.000đ</td></tr>';
		}
		$tables .= '</tbody></table></section>';
	}
	$main .= smb_section( 'Cơ cấu giải thưởng' ) . '<div class="smb-mesh-2">' . $tables . '</div>';
	return smb_layout( $main );
}

function smb_check_year( string $ticket, string $base ): string {
	$from    = smb_date_shift( smb_today(), -365 );
	$regions = 5 === strlen( $ticket ) ? array( 'mb' ) : array( 'mn', 'mt' );
	$wins    = array();
	$near    = array();
	$draws   = 0;
	foreach ( $regions as $r ) {
		foreach ( smb_region_draws( $r ) as $draw ) {
			if ( $draw['d'] < $from ) {
				break;
			}
			if ( ! smb_draw_complete( $draw ) ) {
				continue;
			}
			foreach ( $draw['ps'] as $slug => $col ) {
				$col = (array) $col;
				++$draws;
				$slug = 'mb' === $r ? 'mb' : (string) $slug;
				foreach ( smb_check_ticket( $ticket, $r, $col ) as $w ) {
					$wins[] = $w + array(
						'd'    => (string) $draw['d'],
						'slug' => $slug,
						'r'    => $r,
					);
				}
				$b = smb_ticket_best( $ticket, $col );
				if ( $b[0] >= 2 ) {
					$near[] = array( 'd' => (string) $draw['d'], 'slug' => $slug, 'r' => $r, 'best' => $b );
				}
			}
		}
	}
	if ( ! $draws ) {
		return smb_alert( 'Chưa có dữ liệu để dò.' );
	}
	$name  = static fn( string $slug ): string => 'mb' === $slug ? 'XSMB' : ( smb_province( $slug )['name'] ?? smb_t_province( $slug ) );
	$link  = static fn( string $slug, string $d ): string => 'mb' === $slug ? smb_url_region_date( 'mb', $d ) : smb_url_province( $slug, $d );
	$more  = static fn( string $slug, string $d ): string => add_query_arg( array( 've' => $ticket, 'dai' => $slug, 'ngay' => $d ), $base );
	$scope = 'mb' === $regions[0] ? 'XSMB' : 'tất cả đài miền Nam, miền Trung';
	usort( $wins, static fn( $a, $b ) => array( $b['value'], $b['d'] ) <=> array( $a['value'], $a['d'] ) );
	usort( $near, static fn( $a, $b ) => array( $b['best'][0], $b['d'] ) <=> array( $a['best'][0], $a['d'] ) );
	$sum   = array_sum( array_column( $wins, 'value' ) );
	$top   = $wins[0] ?? null;
	$best  = $near[0]['best'] ?? array( 0, '', '' );

	$html = smb_verdict(
		(bool) $top,
		$ticket,
		$top ? strlen( $ticket ) : (int) $best[0],
		$top ? 'Trúng ' . count( $wins ) . ' lần trong 365 ngày' : 'Không trúng trong 365 ngày qua',
		'Dò ' . esc_html( $scope ) . ' · ' . $draws . ' lượt mở thưởng từ ' . esc_html( smb_t_date( $from ) ),
		$top
			? 'Cao nhất: ' . esc_html( $top['label'] . ' – ' . $name( $top['slug'] ) . ' ' . smb_t_date( $top['d'] ) )
			: ( $best[0] ? 'Gần nhất: trùng ' . (int) $best[0] . ' số cuối với ' . esc_html( smb_res_label( $best[1] ) . ' ' . $best[2] . ' (' . $name( $near[0]['slug'] ) . ' ' . smb_t_date( $near[0]['d'] ) . ')' ) : 'Không trùng số cuối nào' ),
		smb_t_money( $sum )
	);

	$cols = array( 'Ngày', 'Đài', 'Giải', 'Số', 'Thưởng', '<span class="screen-reader-text">Xem</span>' );
	$row  = static function ( array $x, string $label, string $num, string $money, bool $win ) use ( $name, $link, $more ): string {
		return '<tr' . ( $win ? ' class="smb-has-cur"' : '' ) . '><td>' . esc_html( smb_t_weekday( smb_date_weekday( $x['d'] ), true ) . ' ' . smb_t_date( $x['d'] ) ) . '</td>'
			. '<th scope="row"><a href="' . esc_url( $link( $x['slug'], $x['d'] ) ) . '">' . esc_html( $name( $x['slug'] ) ) . '</a></th>'
			. '<td>' . ( $win ? '<strong class="smb-win">' . esc_html( $label ) . '</strong>' : '<small>' . esc_html( $label ) . '</small>' ) . '</td>'
			. '<td class="smb-has-db">' . esc_html( $num ) . '</td><td class="smb-has-money">' . esc_html( $money ) . '</td>'
			. '<td><a href="' . esc_url( $more( $x['slug'], $x['d'] ) ) . '">Chi tiết</a></td></tr>';
	};
	if ( $wins ) {
		$body = '';
		foreach ( $wins as $w ) {
			$body .= $row( $w, $w['label'], (string) $w['number'], smb_t_money( $w['value'] ), true );
		}
		$html .= smb_section( 'Các lần trúng của vé ' . $ticket ) . smb_table( 'smb-table-rows smb-table-check', $cols, $body );
	}
	$near = array_slice( array_filter( $near, static fn( $x ) => ! $wins || $x['best'][0] >= 3 ), 0, 10 );
	if ( $near ) {
		$body = '';
		foreach ( $near as $x ) {
			$body .= $row( $x, 'Trùng ' . (int) $x['best'][0] . ' số – ' . smb_res_label( $x['best'][1] ), $x['best'][2], '', false );
		}
		$html .= smb_section( 'Các lần trùng gần nhất' ) . smb_table( 'smb-table-rows smb-table-check', $cols, $body );
	}
	$html .= '<p class="smb-sidenote">Muốn dò một ngày hoặc một đài cụ thể, chọn ở ô Đài và Ngày mở thưởng phía trên.</p>';
	return $html . smb_ticket_script( $ticket );
}

function smb_check_all_stations( string $ticket, string $date, string $base ): string {
	$rows = array();
	foreach ( array( 'mn', 'mt' ) as $r ) {
		$draw = smb_region_draw_on( $r, $date );
		if ( ! $draw || ! smb_draw_complete( $draw ) ) {
			continue;
		}
		foreach ( $draw['ps'] as $slug => $col ) {
			$col    = (array) $col;
			$wins   = smb_check_ticket( $ticket, $r, $col );
			$rows[] = array(
				'slug'  => (string) $slug,
				'r'     => $r,
				'col'   => $col,
				'wins'  => $wins,
				'total' => array_sum( array_column( $wins, 'value' ) ),
				'best'  => smb_ticket_best( $ticket, $col ),
			);
		}
	}
	if ( empty( $rows ) ) {
		return smb_alert( 'Chưa có kết quả miền Nam, miền Trung ngày ' . esc_html( smb_t_date( $date ) ) . '. Chọn ngày khác để dò.' );
	}
	usort( $rows, static fn( $a, $b ) => array( $b['total'], $b['best'][0] ) <=> array( $a['total'], $a['best'][0] ) );
	$top   = $rows[0];
	$won   = array_filter( $rows, static fn( $x ) => $x['wins'] );
	$sum   = array_sum( array_column( $rows, 'total' ) );
	$name  = static fn( string $slug ): string => smb_province( $slug )['name'] ?? smb_t_province( $slug );
	$html  = smb_verdict(
		(bool) $won,
		$ticket,
		$top['best'][0],
		$won ? 'Trúng ' . esc_html( $top['wins'][0]['label'] ) . ' – ' . esc_html( $name( $top['slug'] ) ) : 'Không trúng đài nào',
		'Tự nhận diện vé 6 số · ' . count( $rows ) . ' đài miền Nam, miền Trung · ' . esc_html( smb_t_date_long( $date ) ),
		$won ? 'Trúng ở ' . count( $won ) . ' đài' : ( $top['best'][0] ? 'Gần nhất: trùng ' . (int) $top['best'][0] . ' số cuối với ' . esc_html( smb_res_label( $top['best'][1] ) . ' ' . $top['best'][2] ) . ' (' . $name( $top['slug'] ) . ')' : 'Không trùng số cuối nào' ),
		smb_t_money( $sum )
	);

	$body = '';
	foreach ( $rows as $x ) {
		$b     = $x['best'];
		$url   = add_query_arg( array( 've' => $ticket, 'dai' => $x['slug'], 'ngay' => $date ), $base );
		$body .= '<tr' . ( $x['wins'] ? ' class="smb-has-cur"' : '' ) . '><th scope="row"><a href="' . esc_url( smb_url_province( $x['slug'], $date ) ) . '">' . esc_html( $name( $x['slug'] ) ) . '</a><small>' . esc_html( smb_t_code( $x['r'] ) ) . '</small></th>'
			. '<td>' . smb_row_specials( array( smb_column_special( $x['col'] ) ) ) . '</td>'
			. '<td>' . smb_best_cell( $b ) . '</td>'
			. '<td>' . ( $x['wins'] ? '<strong class="smb-win">' . esc_html( implode( ', ', array_column( $x['wins'], 'label' ) ) ) . '</strong>' : '<small>Không trúng</small>' ) . '</td>'
			. '<td class="smb-has-money">' . ( $x['wins'] ? esc_html( smb_t_money( $x['total'] ) ) : '' ) . '</td>'
			. '<td><a href="' . esc_url( $url ) . '">Chi tiết</a></td></tr>';
	}
	$html .= smb_section( 'Vé ' . $ticket . ' với tất cả đài ngày ' . smb_t_date( $date ) ) . smb_table( 'smb-table-rows smb-table-check', smb_check_cols( 'Đài' ), $body );
	return $html . smb_ticket_script( $ticket );
}

function smb_next_draw( array $days, string $region ): string {
	for ( $i = 0; $i < 8; $i++ ) {
		$d = smb_date_shift( smb_today(), $i );
		if ( in_array( smb_date_weekday( $d ), $days, true ) && ( $i > 0 || 'after' !== smb_region_phase( $region ) ) ) {
			return $d;
		}
	}
	return '';
}

function smb_view_schedule(): string {
	$copy = smb_copy( 'schedule' );
	smb_seo_from_copy( $copy, array( 'canonical' => smb_url( 'lich-mo-thuong' ) ) );
	$today   = smb_today();
	$wd      = smb_date_weekday( $today );
	$order   = array( 'mn', 'mt', 'mb' );
	$main    = smb_breadcrumbs( array( array( 'Lịch mở thưởng', '' ) ) );
	$main   .= smb_page_head( $copy['h1'], $copy['lead'] );
	$day_lbl = static fn( string $d ): string => $d === $today ? 'Hôm nay' : ( smb_date_shift( $today, 1 ) === $d ? 'Ngày mai' : smb_t_weekday( smb_date_weekday( $d ), true ) . ' ' . smb_t_date( $d, false ) );

	$main .= smb_section( 'Hôm nay, ' . smb_t_date_long( $today ) ) . '<div class="smb-roster">';
	foreach ( $order as $r ) {
		$info  = smb_regions()[ $r ];
		$main .= '<section class="smb-roster-c smb-roster-c-' . esc_attr( $r ) . '"><header><a href="' . esc_url( smb_url_region( $r ) ) . '">' . esc_html( smb_t_code( $r ) ) . '</a><time>' . esc_html( $info['start'] . ' – ' . $info['end'] ) . '</time></header>' . smb_phase_label( $r ) . '<ul>';
		foreach ( smb_schedule( $r, $wd ) as $slug ) {
			$p     = smb_province( $slug );
			$main .= '<li><a href="' . esc_url( smb_url_province( $slug ) ) . '">' . esc_html( $p['name'] ) . '</a><small>' . esc_html( $p['code'] ) . '</small></li>';
		}
		$main .= '</ul></section>';
	}
	$main .= '</div>';

	$cols = array( 'Thứ' );
	foreach ( $order as $r ) {
		$cols[] = esc_html( smb_t_code( $r ) ) . ' <small>' . esc_html( smb_regions()[ $r ]['start'] ) . '</small>';
	}
	$cols[] = 'Vietlott';
	$body   = '';
	foreach ( array_keys( smb_weekdays() ) as $d ) {
		$body .= '<tr' . ( $d === $wd ? ' class="smb-has-today"' : '' ) . '><th scope="row"><a href="' . esc_url( smb_url_region_weekday( 'mn', $d ) ) . '">' . esc_html( smb_t_weekday( $d ) ) . '</a>' . ( $d === $wd ? '<small>Hôm nay</small>' : '' ) . '</th>';
		foreach ( $order as $r ) {
			$links = array_map( static fn( $s ) => '<a href="' . esc_url( smb_url_province( $s ) ) . '">' . esc_html( smb_t_province( $s ) ) . '<small>' . esc_html( smb_province( $s )['code'] ?? '' ) . '</small></a>', smb_schedule( $r, $d ) );
			$body .= '<td>' . implode( '', $links ) . '</td>';
		}
		$games = array();
		foreach ( smb_vl_games() as $game => $g ) {
			if ( in_array( $d, $g['days'], true ) ) {
				$games[] = '<a href="' . esc_url( smb_url_vietlott( $game ) ) . '">' . esc_html( $g['name'] ) . ( isset( $g['times'] ) ? '<small>' . esc_html( implode( ', ', $g['times'] ) ) . '</small>' : '' ) . '</a>';
			}
		}
		$body .= '<td>' . implode( '', $games ) . '</td></tr>';
	}
	$main .= smb_section( 'Lịch quay trong tuần' ) . smb_table( 'smb-table-week', $cols, $body );

	$body = '';
	foreach ( $order as $r ) {
		$info  = smb_regions()[ $r ];
		$slots = 0;
		foreach ( array_keys( smb_weekdays() ) as $d ) {
			$slots += count( smb_schedule( $r, $d ) );
		}
		$prizes = array_sum( smb_prize_layout( $r ) );
		$db     = smb_ticket_prizes( $r )['db']['value'];
		$next   = smb_next_draw( array_keys( smb_weekdays() ), $r );
		$body  .= '<tr><th scope="row"><a href="' . esc_url( smb_url_region( $r ) ) . '">' . esc_html( smb_t_code( $r ) ) . '</a><small>' . esc_html( smb_t_region( $r, true ) ) . '</small></th><td>' . esc_html( $info['start'] . ' – ' . $info['end'] ) . '</td><td class="smb-has-num">' . (int) $slots . '</td><td class="smb-has-num">' . (int) $prizes . '</td><td>' . ( 'mb' === $r ? '5 số' : '6 số' ) . '</td><td class="smb-has-money">' . esc_html( smb_t_money( $db ) ) . '</td><td>' . esc_html( $day_lbl( $next ) ) . '</td></tr>';
	}
	$main .= smb_section( 'Giờ quay và cơ cấu từng miền' ) . smb_table( 'smb-table-rows', array( 'Miền', 'Giờ quay', 'Đài / tuần', 'Số giải', 'Vé', 'Giải đặc biệt', 'Kỳ tới' ), $body );

	foreach ( $order as $r ) {
		$body = '';
		foreach ( smb_region_provinces( $r ) as $slug => $p ) {
			$next  = smb_next_draw( $p['days'], $r );
			$body .= '<tr' . ( in_array( $wd, $p['days'], true ) ? ' class="smb-has-today"' : '' ) . '><th scope="row"><a href="' . esc_url( smb_url_province( $slug ) ) . '">' . esc_html( $p['name'] ) . '</a></th><td><span class="smb-passcode">' . esc_html( $p['code'] ) . '</span></td><td>' . esc_html( smb_t_weekdays( $p['days'] ) ) . '</td><td>' . esc_html( $day_lbl( $next ) ) . '</td><td class="smb-acts"><a href="' . esc_url( smb_url_province( $slug ) ) . '">Kết quả</a>' . ( 'mb' !== $r ? '<a href="' . esc_url( smb_url_stats( 'lo-gan', $slug ) ) . '">Lô gan</a>' : '' ) . '</td></tr>';
		}
		$main .= smb_section( 'Lịch quay từng đài ' . smb_t_region( $r ) ) . smb_table( 'smb-table-rows smb-table-sta', array( 'Đài', 'Mã', 'Ngày quay', 'Kỳ tới', 'Xem' ), $body );
	}

	$body = '';
	foreach ( smb_vl_games() as $game => $g ) {
		$v     = smb_vl_draws( $game, 1 )[0] ?? null;
		$next  = smb_vl_next( $game );
		$body .= '<tr><th scope="row"><a href="' . esc_url( smb_url_vietlott( $game ) ) . '">' . esc_html( $g['name'] ) . '</a></th><td>' . esc_html( smb_vl_when( $game ) ) . '</td><td>' . esc_html( $next ? $day_lbl( wp_date( 'Y-m-d', $next, smb_tz() ) ) . ' ' . wp_date( 'H:i', $next, smb_tz() ) : '–' ) . '</td><td class="smb-has-money">' . ( $v && '' !== $v['jackpot'] ? esc_html( smb_t_money( $v['jackpot'] ) ) : '–' ) . '</td></tr>';
	}
	return smb_layout( $main . smb_section( 'Lịch quay Vietlott' ) . smb_table( 'smb-table-rows', array( 'Trò chơi', 'Giờ quay', 'Kỳ tới', 'Jackpot hiện tại' ), $body ) );
}

function smb_view_print(): string {
	$mien = isset( $_GET['mien'] ) ? sanitize_key( wp_unslash( $_GET['mien'] ) ) : 'all';
	$date = isset( $_GET['ngay'] ) ? sanitize_text_field( wp_unslash( $_GET['ngay'] ) ) : '';
	$loto = ! isset( $_GET['loto'] ) || '1' === $_GET['loto'];
	$mien = in_array( $mien, array( 'all', 'mb', 'mt', 'mn' ), true ) ? $mien : 'all';
	if ( ! smb_valid_date( $date ) || $date > smb_today() ) {
		$date = smb_today();
		$done = false;
		foreach ( array( 'mn', 'mt', 'mb' ) as $r ) {
			$d    = smb_region_draw_on( $r, $date );
			$done = $done || ( $d && smb_draw_complete( $d ) );
		}
		$date = $done ? $date : smb_date_shift( $date, -1 );
	}
	$copy = smb_copy(
		'print',
		array(
			'date'  => $date,
			'scope' => 'all' === $mien ? '3 miền' : smb_t_code( $mien ),
		)
	);
	smb_seo_from_copy(
		$copy,
		array(
			'canonical' => smb_url( 'in-ve-so' ),
			'noindex'   => isset( $_GET['ngay'] ) || isset( $_GET['mien'] ),
		)
	);
	$main  = smb_breadcrumbs( array( array( 'In vé số', '' ) ) );
	$main .= smb_page_head( $copy['h1'], $copy['lead'] );

	$form  = '<form class="smb-inputs smb-printbar" method="get" action="' . esc_url( smb_url( 'in-ve-so' ) ) . '"><label><span>Miền</span><select name="mien">';
	foreach ( array( 'all' => 'Cả 3 miền', 'mn' => 'XSMN – Miền Nam', 'mt' => 'XSMT – Miền Trung', 'mb' => 'XSMB – Miền Bắc' ) as $k => $label ) {
		$form .= '<option value="' . esc_attr( $k ) . '"' . selected( $mien, $k, false ) . '>' . esc_html( $label ) . '</option>';
	}
	$form .= '</select></label><label><span>Ngày</span><input type="date" name="ngay" value="' . esc_attr( $date ) . '" min="' . esc_attr( smb_min_date() ) . '" max="' . esc_attr( smb_today() ) . '"></label>';
	$form .= '<label><span>Lô tô</span><select name="loto"><option value="1"' . selected( $loto, true, false ) . '>Kèm lô tô</option><option value="0"' . selected( $loto, false, false ) . '>Chỉ kết quả</option></select></label>';
	$form .= '<button class="smb-trigger" type="submit">Xem bản in</button><button class="smb-trigger smb-trigger-red" type="button" data-smb-print>In ngay</button></form>';
	$main .= $form;

	$boards = '';
	foreach ( 'all' === $mien ? array( 'mn', 'mt', 'mb' ) : array( $mien ) as $r ) {
		$d = smb_region_draw_on( $r, $date );
		if ( $d ) {
			$boards .= smb_board(
				$d,
				array(
					'link' => false,
					'loto' => $loto,
				)
			);
		}
	}
	$main .= '<article class="smb-sheet' . ( 'all' === $mien ? ' smb-sheet-all' : '' ) . '"><header class="smb-sheet-hdr"><span class="smb-sheet-identity">' . smb_logo( 34 ) . '</span><strong>Kết quả xổ số ' . esc_html( 'all' === $mien ? '3 miền' : smb_t_region( $mien ) ) . '</strong><time>' . esc_html( smb_t_date_long( $date ) ) . '</time></header>';
	$main .= '' !== $boards ? '<div class="smb-sheet-b">' . $boards . '</div>' : smb_empty( 'Không có kết quả ngày ' . smb_t_date( $date ) . '.' );
	$main .= '<footer class="smb-sheet-f"><span>' . esc_html( wp_parse_url( home_url(), PHP_URL_HOST ) ) . '</span><span>Bản in kết quả, chỉ dùng để dò. Kết quả chính thức theo công ty xổ số.</span></footer></article>';
	return smb_layout( $main );
}

function smb_dream_toggle( string $name, string $note ): string {
	return '<button type="button" class="smb-reverie-trigger" data-smb-tip="' . esc_attr( $note ) . '" aria-label="' . esc_attr( 'Giải nghĩa ' . $name . ': ' . $note ) . '">!</button>';
}

function smb_dream_q( string $name, array $nums ): string {
	return $name . ' ' . implode( ' ', array_map( static fn( $x ) => sprintf( '%02d', $x ), $nums ) );
}

function smb_view_dream(): string {
	$copy = smb_copy( 'dream' );
	smb_seo_from_copy( $copy, array( 'canonical' => smb_url( 'so-mo' ) ) );
	$main  = smb_breadcrumbs( array( array( 'Sổ mơ', '' ) ) );
	$main .= smb_page_head( $copy['h1'], $copy['lead'] );

	$book    = smb_dream_book();
	$letters = array();
	foreach ( $book as [ $dream ] ) {
		$letters[ smb_dream_letter( $dream ) ] = true;
	}
	$main .= '<div class="smb-plate smb-dreambar"><label class="smb-dreamq"><span class="screen-reader-text">Tìm giấc mơ hoặc con số</span><input type="search" data-smb-dream placeholder="Tìm giấc mơ hoặc con số, ví dụ: rắn, 32" autocomplete="off"></label><nav class="smb-az" aria-label="Theo chữ cái">';
	foreach ( array_keys( $letters ) as $l ) {
		$main .= '<a href="#smb-swingitem-' . esc_attr( strtolower( $l ) ) . '">' . esc_html( $l ) . '</a>';
	}
	$main .= '</nav><p class="smb-dreamn" data-smb-dream-count>' . count( $book ) . ' giấc mơ</p></div>';

	$main .= smb_section( 'Bảng 36 con vật' ) . '<ol class="smb-zoo">';
	foreach ( smb_dream_animals() as $i => [ $name, $nums, $note ] ) {
		$main .= '<li data-smb-dream-item data-q="' . esc_attr( smb_dream_q( $name, $nums ) ) . '"><span class="smb-zoo-i">' . (int) $i . '</span><b>' . esc_html( $name ) . '</b>' . smb_dream_toggle( $name, $note ) . smb_pair_chips( $nums ) . '</li>';
	}
	$main .= '</ol>';

	$main .= smb_section( 'Giải mã giấc mơ' ) . '<div class="smb-plate"><table class="smb-table smb-table-reverie">' . smb_thead( array( 'Giấc mơ', 'Con số', '<span class="screen-reader-text">Giải nghĩa</span>' ) );
	$cur   = '';
	foreach ( $book as [ $dream, $nums, $note ] ) {
		$l = smb_dream_letter( $dream );
		if ( $l !== $cur ) {
			$main .= ( '' !== $cur ? '</tbody>' : '' ) . '<tbody id="smb-swingitem-' . esc_attr( strtolower( $l ) ) . '" data-smb-dream-group><tr class="smb-reverie-l"><th colspan="3">' . esc_html( $l ) . '</th></tr>';
			$cur   = $l;
		}
		$main .= '<tr data-smb-dream-item data-q="' . esc_attr( smb_dream_q( $dream, $nums ) ) . '"><th scope="row">' . esc_html( $dream ) . '</th><td>' . smb_pair_chips( $nums ) . '</td><td class="smb-reverie-t">' . smb_dream_toggle( $dream, $note ) . '</td></tr>';
	}
	$main .= '</tbody></table><p class="smb-hollow" data-smb-dream-none hidden>Không tìm thấy giấc mơ phù hợp.</p></div>';
	return smb_layout( $main );
}

function smb_view_404(): string {
	global $wp_query;
	$wp_query->set_404();
	status_header( 404 );
	$copy = smb_copy( '404' );
	smb_seo_set(
		array(
			'title'   => $copy['title'],
			'noindex' => true,
		)
	);
	return smb_layout( smb_page_head( $copy['h1'] ) . smb_empty( 'Trang không tồn tại hoặc chưa có dữ liệu.', '<p><a class="smb-trigger" href="' . esc_url( smb_url() ) . '">Về trang chủ</a></p>' ) );
}
