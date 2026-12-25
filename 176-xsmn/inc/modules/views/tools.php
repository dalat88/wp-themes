<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

function smn_ticket_digits( string $ticket, int $matched ): string {
	$html = '<span class="smn-dgs" aria-label="' . esc_attr( $ticket ) . '">';
	$len  = strlen( $ticket );
	for ( $i = 0; $i < $len; $i++ ) {
		$html .= '<span class="smn-dg' . ( $i >= $len - $matched ? ' smn-can-m' : '' ) . '">' . esc_html( $ticket[ $i ] ) . '</span>';
	}
	return $html . '</span>';
}

function smn_ticket_best( string $ticket, array $col ): array {
	$best = array( 0, '', '' );
	foreach ( $col as $prize => $nums ) {
		foreach ( (array) $nums as $num ) {
			$m = smn_tail_match( $ticket, (string) $num );
			if ( $m > $best[0] ) {
				$best = array( $m, (string) $prize, (string) $num );
			}
		}
	}
	return $best;
}

function smn_verdict( bool $win, string $ticket, int $matched, string $title, string $sub, string $note, string $money ): string {
	return '<section class="smn-ruling ' . ( $win ? 'smn-can-win' : 'smn-can-lose' ) . '">' . smn_ticket_digits( $ticket, $matched )
		. '<div class="smn-ruling-t"><strong>' . $title . '</strong><span>' . $sub . '</span><span>' . $note . '</span></div>'
		. ( $win ? '<b class="smn-ruling-m">' . esc_html( $money ) . '</b>' : '' ) . '</section>';
}

function smn_best_cell( array $b ): string {
	return $b[0] ? '<span class="smn-m' . (int) $b[0] . '">' . (int) $b[0] . ' số</span> <small>' . esc_html( smn_res_label( $b[1] ) . ' ' . $b[2] ) . '</small>' : '<small>–</small>';
}

function smn_ticket_script( string $ticket ): string {
	return '<script type="application/json" id="smn-ticket-data">' . wp_json_encode( $ticket ) . '</script>';
}

function smn_check_cols( string $first ): array {
	return array( $first, 'Đặc biệt', 'Trùng nhiều nhất', 'Kết quả', 'Thưởng', '<span class="screen-reader-text">Xem</span>' );
}

function smn_ticket_form( string $ticket = '', string $dai = 'auto', string $picked = '' ): string {
	$form  = '<form class="smn-coupon" method="get" action="' . esc_url( smn_url( 'do-ve-so' ) ) . '">';
	$form .= '<div class="smn-coupon-tear"><span class="smn-coupon-k">Vé số kiến thiết</span><label class="smn-coupon-num"><span class="screen-reader-text">Số vé</span><input name="ve" inputmode="numeric" pattern="\d{5,6}" maxlength="6" autocomplete="off" placeholder="000000" value="' . esc_attr( $ticket ) . '" required></label><span class="smn-coupon-s">Chỉ cần nhập số vé: tự dò tất cả đài trong 365 ngày</span></div>';
	$form .= '<div class="smn-coupon-picks smn-formbox"><label><span>Đài <small>(không bắt buộc)</small></span><select name="dai"><option value="auto"' . selected( $dai, 'auto', false ) . '>Tất cả đài (tự nhận diện)</option><option value="mb"' . selected( $dai, 'mb', false ) . '>XSMB – Miền Bắc</option>';
	foreach ( array( 'mn', 'mt' ) as $r ) {
		$form .= '<optgroup label="' . esc_attr( 'Đài ' . smn_t_region( $r ) ) . '">';
		foreach ( smn_region_provinces( $r ) as $slug => $p ) {
			$form .= '<option value="' . esc_attr( $slug ) . '"' . selected( $dai, $slug, false ) . '>' . esc_html( $p['name'] ) . '</option>';
		}
		$form .= '</optgroup>';
	}
	$form .= '</select></label><label><span>Ngày <small>(không bắt buộc)</small></span><input type="date" name="ngay" value="' . esc_attr( $picked ) . '" min="' . esc_attr( smn_min_date() ) . '" max="' . esc_attr( smn_today() ) . '"></label>';
	$form .= '<button class="smn-push smn-push-red" type="submit">Dò vé</button></div></form>';

	$wd    = smn_date_weekday( smn_today() );
	$quick = array(
		'auto' => 'Tất cả đài',
		'mb'   => 'XSMB',
	);
	foreach ( array( 'mn', 'mt' ) as $r ) {
		foreach ( smn_schedule( $r, $wd ) as $slug ) {
			$quick[ $slug ] = smn_t_province( $slug, true );
		}
	}
	$form .= '<nav class="smn-quick" aria-label="Đài quay hôm nay"><span>Hôm nay</span>';
	foreach ( $quick as $slug => $label ) {
		$args  = array_filter( array( 'dai' => $slug, 've' => $ticket ) );
		$form .= '<a href="' . esc_url( add_query_arg( $args, smn_url( 'do-ve-so' ) ) ) . '"' . ( $dai === $slug ? ' aria-current="true"' : '' ) . '>' . esc_html( $label ) . '</a>';
	}
	return '<div class="smn-tile smn-tile-coupon">' . $form . '</nav></div>';
}

function smn_view_check(): string {
	$ticket = isset( $_GET['ve'] ) ? substr( (string) preg_replace( '/\D/', '', (string) wp_unslash( $_GET['ve'] ) ), 0, 6 ) : '';
	$dai    = isset( $_GET['dai'] ) ? sanitize_title( wp_unslash( $_GET['dai'] ) ) : 'auto';
	$date   = isset( $_GET['ngay'] ) ? sanitize_text_field( wp_unslash( $_GET['ngay'] ) ) : '';
	$has    = '' !== $ticket || isset( $_GET['ngay'] );
	$auto   = 'auto' === $dai || ! ( 'mb' === $dai || ( smn_province( $dai ) && 'mb' !== smn_province( $dai )['region'] ) );
	$all    = $auto && 5 !== strlen( $ticket );
	$range  = $auto && '' !== $ticket && ! smn_valid_date( $date );
	$picked = smn_valid_date( $date ) ? $date : '';
	$dai    = $auto ? 'mb' : $dai;
	$region = 'mb' === $dai ? 'mb' : smn_province( $dai )['region'];
	$draws  = array_values( array_filter( 'mb' === $dai ? smn_region_draws( 'mb' ) : smn_province_draws( $dai ), 'smn_draw_complete' ) );
	if ( ! smn_valid_date( $date ) ) {
		$latest = $all ? array_values( array_filter( smn_region_draws( 'mn' ), 'smn_draw_complete' ) ) : $draws;
		$date   = (string) ( $latest[0]['d'] ?? smn_today() );
	}
	$name   = 'mb' === $dai ? 'XSMB' : smn_province( $dai )['name'];
	$len    = 'mb' === $region ? 5 : 6;
	$base   = smn_url( 'do-ve-so' );
	$column = static fn( array $draw ): array => 'mb' === $dai ? (array) reset( $draw['ps'] ) : (array) ( $draw['ps'][ $dai ] ?? array() );

	$scope = $range
		? ( 5 === strlen( $ticket ) ? 'XSMB 365 ngày' : 'tất cả đài 365 ngày' )
		: ( $all ? 'tất cả đài ngày ' . smn_t_date( $date ) : $name . ' ngày ' . smn_t_date( $date ) );
	$copy  = smn_copy(
		'check',
		array(
			'ticket' => in_array( strlen( $ticket ), array( 5, 6 ), true ) ? $ticket : '',
			'scope'  => $scope,
		)
	);
	smn_seo_from_copy(
		$copy,
		array(
			'canonical' => $base,
			'noindex'   => $has,
		)
	);
	$main  = smn_breadcrumbs( array( array( 'Dò vé số', '' ) ) );
	$main .= smn_page_head( $copy['h1'], $copy['lead'] );

	$main .= smn_ticket_form( $ticket, $auto ? 'auto' : $dai, $picked );

	$bad_len = smn_alert( 'Vé miền Nam, miền Trung có 6 chữ số, miền Bắc có 5 chữ số; số đã nhập có ' . strlen( $ticket ) . ' chữ số.' );
	if ( $range ) {
		$main .= in_array( strlen( $ticket ), array( 5, 6 ), true ) ? smn_check_year( $ticket, $base ) : $bad_len;
	} elseif ( $all && '' !== $ticket ) {
		$main .= 6 === strlen( $ticket ) ? smn_check_all_stations( $ticket, $date, $base ) : $bad_len;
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
			$main .= smn_alert( 'Vé ' . esc_html( 'mb' === $region ? 'miền Bắc có 5 chữ số' : 'miền Nam, miền Trung có 6 chữ số' ) . '; số đã nhập có ' . strlen( $ticket ) . ' chữ số.' );
		} elseif ( empty( $col ) ) {
			$main .= smn_alert( esc_html( $name ) . ' không mở thưởng ngày ' . esc_html( smn_t_date( $date ) ) . '. Chọn ngày khác hoặc xem bảng 10 kỳ bên dưới.' );
		} else {
			$wins  = smn_check_ticket( $ticket, $region, $col );
			$best  = smn_ticket_best( $ticket, $col );
			$total = array_sum( array_column( $wins, 'value' ) );
			$main .= smn_verdict(
				(bool) $wins,
				$ticket,
				$best[0],
				$wins ? 'Trúng ' . esc_html( $wins[0]['label'] ) : 'Không trúng thưởng',
				esc_html( $name . ' · ' . smn_t_date_long( $date ) ),
				$best[0] ? 'Trùng ' . (int) $best[0] . ' số cuối với ' . esc_html( smn_res_label( $best[1] ) ) . ' ' . esc_html( $best[2] ) : 'Không trùng số cuối nào',
				smn_t_money( $total )
			);
			if ( count( $wins ) > 1 ) {
				$main .= '<div class="smn-tile"><table class="smn-ledger"><tbody>';
				foreach ( $wins as $w ) {
					$main .= '<tr><th scope="row">' . esc_html( $w['label'] ) . '</th><td>Trùng ' . esc_html( $w['number'] ) . '</td><td class="smn-can-money">' . esc_html( smn_t_money( $w['value'] ) ) . '</td></tr>';
				}
				$main .= '</tbody></table></div>';
			}
			$main .= smn_board(
				$draw,
				array(
					'single' => 'mb' === $dai ? '' : $dai,
					'loto'   => false,
					'heading' => 'h3',
				)
			);
			$main .= smn_ticket_script( $ticket );
		}

		if ( strlen( $ticket ) === $len && $draws ) {
			$rows = '';
			foreach ( array_slice( $draws, 0, 10 ) as $d ) {
				$c     = $column( $d );
				$w     = smn_check_ticket( $ticket, $region, $c );
				$b     = smn_ticket_best( $ticket, $c );
				$url   = add_query_arg( array( 've' => $ticket, 'dai' => $dai, 'ngay' => $d['d'] ), $base );
				$rows .= '<tr' . ( $d['d'] === $date ? ' class="smn-can-cur"' : '' ) . '>' . smn_stat_date_cell( $d['d'] )
					. '<td>' . smn_row_specials( array( smn_column_special( $c ) ) ) . '</td>'
					. '<td>' . smn_best_cell( $b ) . '</td>'
					. '<td>' . ( $w ? '<strong class="smn-win">' . esc_html( $w[0]['label'] ) . '</strong>' : '<small>Không trúng</small>' ) . '</td>'
					. '<td class="smn-can-money">' . ( $w ? esc_html( smn_t_money( array_sum( array_column( $w, 'value' ) ) ) ) : '' ) . '</td>'
					. '<td><a href="' . esc_url( $url ) . '">Dò</a></td></tr>';
			}
			$main .= smn_section( 'Vé ' . $ticket . ' với 10 kỳ gần nhất ' . $name ) . smn_table( 'smn-ledger-rows smn-ledger-check', smn_check_cols( 'Ngày' ), $rows );
		}
	}

	$tables = '';
	foreach ( array( 'mn' => array( 'Miền Nam, miền Trung', '6 chữ số' ), 'mb' => array( 'Miền Bắc', '5 chữ số' ) ) as $r => [ $label, $digits ] ) {
		$layout  = smn_prize_layout( $r );
		$tables .= '<section class="smn-tile"><h2 class="smn-tile-hh">' . esc_html( $label ) . ' <small>' . esc_html( $digits ) . ' · vé 10.000đ</small></h2><table class="smn-ledger smn-ledger-prize">' . smn_thead( array( 'Giải', 'SL', 'Trùng', 'Giá trị' ) ) . '<tbody>';
		foreach ( smn_ticket_prizes( $r ) as $key => $p ) {
			$tables .= '<tr class="smn-class-' . esc_attr( $key ) . '"><th scope="row">' . esc_html( $p['label'] ) . '</th><td class="smn-can-num">' . (int) ( $layout[ $key ] ?? 1 ) . '</td><td>' . (int) $p['digits'] . ' số cuối</td><td class="smn-can-money">' . esc_html( smn_t_money( $p['value'] ) ) . '</td></tr>';
		}
		if ( 'mb' === $r ) {
			$tables .= '<tr><th scope="row">Khuyến khích</th><td class="smn-can-num">–</td><td>2 số cuối ĐB</td><td class="smn-can-money">40.000đ</td></tr>';
		} else {
			$tables .= '<tr><th scope="row">Phụ đặc biệt</th><td class="smn-can-num">9</td><td>Sai số đầu ĐB</td><td class="smn-can-money">50.000.000đ</td></tr><tr><th scope="row">Khuyến khích</th><td class="smn-can-num">45</td><td>Sai 1 số ĐB</td><td class="smn-can-money">6.000.000đ</td></tr>';
		}
		$tables .= '</tbody></table></section>';
	}
	$main .= smn_section( 'Cơ cấu giải thưởng' ) . '<div class="smn-gridbox-2">' . $tables . '</div>';
	return smn_layout( $main );
}

function smn_check_year( string $ticket, string $base ): string {
	$from    = smn_date_shift( smn_today(), -365 );
	$regions = 5 === strlen( $ticket ) ? array( 'mb' ) : array( 'mn', 'mt' );
	$wins    = array();
	$near    = array();
	$draws   = 0;
	foreach ( $regions as $r ) {
		foreach ( smn_region_draws( $r ) as $draw ) {
			if ( $draw['d'] < $from ) {
				break;
			}
			if ( ! smn_draw_complete( $draw ) ) {
				continue;
			}
			foreach ( $draw['ps'] as $slug => $col ) {
				$col = (array) $col;
				++$draws;
				$slug = 'mb' === $r ? 'mb' : (string) $slug;
				foreach ( smn_check_ticket( $ticket, $r, $col ) as $w ) {
					$wins[] = $w + array(
						'd'    => (string) $draw['d'],
						'slug' => $slug,
						'r'    => $r,
					);
				}
				$b = smn_ticket_best( $ticket, $col );
				if ( $b[0] >= 2 ) {
					$near[] = array( 'd' => (string) $draw['d'], 'slug' => $slug, 'r' => $r, 'best' => $b );
				}
			}
		}
	}
	if ( ! $draws ) {
		return smn_alert( 'Chưa có dữ liệu để dò.' );
	}
	$name  = static fn( string $slug ): string => 'mb' === $slug ? 'XSMB' : ( smn_province( $slug )['name'] ?? smn_t_province( $slug ) );
	$link  = static fn( string $slug, string $d ): string => 'mb' === $slug ? smn_url_region_date( 'mb', $d ) : smn_url_province( $slug, $d );
	$more  = static fn( string $slug, string $d ): string => add_query_arg( array( 've' => $ticket, 'dai' => $slug, 'ngay' => $d ), $base );
	$scope = 'mb' === $regions[0] ? 'XSMB' : 'tất cả đài miền Nam, miền Trung';
	usort( $wins, static fn( $a, $b ) => array( $b['value'], $b['d'] ) <=> array( $a['value'], $a['d'] ) );
	usort( $near, static fn( $a, $b ) => array( $b['best'][0], $b['d'] ) <=> array( $a['best'][0], $a['d'] ) );
	$sum   = array_sum( array_column( $wins, 'value' ) );
	$top   = $wins[0] ?? null;
	$best  = $near[0]['best'] ?? array( 0, '', '' );

	$html = smn_verdict(
		(bool) $top,
		$ticket,
		$top ? strlen( $ticket ) : (int) $best[0],
		$top ? 'Trúng ' . count( $wins ) . ' lần trong 365 ngày' : 'Không trúng trong 365 ngày qua',
		'Dò ' . esc_html( $scope ) . ' · ' . $draws . ' lượt mở thưởng từ ' . esc_html( smn_t_date( $from ) ),
		$top
			? 'Cao nhất: ' . esc_html( $top['label'] . ' – ' . $name( $top['slug'] ) . ' ' . smn_t_date( $top['d'] ) )
			: ( $best[0] ? 'Gần nhất: trùng ' . (int) $best[0] . ' số cuối với ' . esc_html( smn_res_label( $best[1] ) . ' ' . $best[2] . ' (' . $name( $near[0]['slug'] ) . ' ' . smn_t_date( $near[0]['d'] ) . ')' ) : 'Không trùng số cuối nào' ),
		smn_t_money( $sum )
	);

	$cols = array( 'Ngày', 'Đài', 'Giải', 'Số', 'Thưởng', '<span class="screen-reader-text">Xem</span>' );
	$row  = static function ( array $x, string $label, string $num, string $money, bool $win ) use ( $name, $link, $more ): string {
		return '<tr' . ( $win ? ' class="smn-can-cur"' : '' ) . '><td>' . esc_html( smn_t_weekday( smn_date_weekday( $x['d'] ), true ) . ' ' . smn_t_date( $x['d'] ) ) . '</td>'
			. '<th scope="row"><a href="' . esc_url( $link( $x['slug'], $x['d'] ) ) . '">' . esc_html( $name( $x['slug'] ) ) . '</a></th>'
			. '<td>' . ( $win ? '<strong class="smn-win">' . esc_html( $label ) . '</strong>' : '<small>' . esc_html( $label ) . '</small>' ) . '</td>'
			. '<td class="smn-can-db">' . esc_html( $num ) . '</td><td class="smn-can-money">' . esc_html( $money ) . '</td>'
			. '<td><a href="' . esc_url( $more( $x['slug'], $x['d'] ) ) . '">Chi tiết</a></td></tr>';
	};
	if ( $wins ) {
		$body = '';
		foreach ( $wins as $w ) {
			$body .= $row( $w, $w['label'], (string) $w['number'], smn_t_money( $w['value'] ), true );
		}
		$html .= smn_section( 'Các lần trúng của vé ' . $ticket ) . smn_table( 'smn-ledger-rows smn-ledger-check', $cols, $body );
	}
	$near = array_slice( array_filter( $near, static fn( $x ) => ! $wins || $x['best'][0] >= 3 ), 0, 10 );
	if ( $near ) {
		$body = '';
		foreach ( $near as $x ) {
			$body .= $row( $x, 'Trùng ' . (int) $x['best'][0] . ' số – ' . smn_res_label( $x['best'][1] ), $x['best'][2], '', false );
		}
		$html .= smn_section( 'Các lần trùng gần nhất' ) . smn_table( 'smn-ledger-rows smn-ledger-check', $cols, $body );
	}
	$html .= '<p class="smn-memo">Muốn dò một ngày hoặc một đài cụ thể, chọn ở ô Đài và Ngày mở thưởng phía trên.</p>';
	return $html . smn_ticket_script( $ticket );
}

function smn_check_all_stations( string $ticket, string $date, string $base ): string {
	$rows = array();
	foreach ( array( 'mn', 'mt' ) as $r ) {
		$draw = smn_region_draw_on( $r, $date );
		if ( ! $draw || ! smn_draw_complete( $draw ) ) {
			continue;
		}
		foreach ( $draw['ps'] as $slug => $col ) {
			$col    = (array) $col;
			$wins   = smn_check_ticket( $ticket, $r, $col );
			$rows[] = array(
				'slug'  => (string) $slug,
				'r'     => $r,
				'col'   => $col,
				'wins'  => $wins,
				'total' => array_sum( array_column( $wins, 'value' ) ),
				'best'  => smn_ticket_best( $ticket, $col ),
			);
		}
	}
	if ( empty( $rows ) ) {
		return smn_alert( 'Chưa có kết quả miền Nam, miền Trung ngày ' . esc_html( smn_t_date( $date ) ) . '. Chọn ngày khác để dò.' );
	}
	usort( $rows, static fn( $a, $b ) => array( $b['total'], $b['best'][0] ) <=> array( $a['total'], $a['best'][0] ) );
	$top   = $rows[0];
	$won   = array_filter( $rows, static fn( $x ) => $x['wins'] );
	$sum   = array_sum( array_column( $rows, 'total' ) );
	$name  = static fn( string $slug ): string => smn_province( $slug )['name'] ?? smn_t_province( $slug );
	$html  = smn_verdict(
		(bool) $won,
		$ticket,
		$top['best'][0],
		$won ? 'Trúng ' . esc_html( $top['wins'][0]['label'] ) . ' – ' . esc_html( $name( $top['slug'] ) ) : 'Không trúng đài nào',
		'Tự nhận diện vé 6 số · ' . count( $rows ) . ' đài miền Nam, miền Trung · ' . esc_html( smn_t_date_long( $date ) ),
		$won ? 'Trúng ở ' . count( $won ) . ' đài' : ( $top['best'][0] ? 'Gần nhất: trùng ' . (int) $top['best'][0] . ' số cuối với ' . esc_html( smn_res_label( $top['best'][1] ) . ' ' . $top['best'][2] ) . ' (' . $name( $top['slug'] ) . ')' : 'Không trùng số cuối nào' ),
		smn_t_money( $sum )
	);

	$body = '';
	foreach ( $rows as $x ) {
		$b     = $x['best'];
		$url   = add_query_arg( array( 've' => $ticket, 'dai' => $x['slug'], 'ngay' => $date ), $base );
		$body .= '<tr' . ( $x['wins'] ? ' class="smn-can-cur"' : '' ) . '><th scope="row"><a href="' . esc_url( smn_url_province( $x['slug'], $date ) ) . '">' . esc_html( $name( $x['slug'] ) ) . '</a><small>' . esc_html( smn_t_code( $x['r'] ) ) . '</small></th>'
			. '<td>' . smn_row_specials( array( smn_column_special( $x['col'] ) ) ) . '</td>'
			. '<td>' . smn_best_cell( $b ) . '</td>'
			. '<td>' . ( $x['wins'] ? '<strong class="smn-win">' . esc_html( implode( ', ', array_column( $x['wins'], 'label' ) ) ) . '</strong>' : '<small>Không trúng</small>' ) . '</td>'
			. '<td class="smn-can-money">' . ( $x['wins'] ? esc_html( smn_t_money( $x['total'] ) ) : '' ) . '</td>'
			. '<td><a href="' . esc_url( $url ) . '">Chi tiết</a></td></tr>';
	}
	$html .= smn_section( 'Vé ' . $ticket . ' với tất cả đài ngày ' . smn_t_date( $date ) ) . smn_table( 'smn-ledger-rows smn-ledger-check', smn_check_cols( 'Đài' ), $body );
	return $html . smn_ticket_script( $ticket );
}

function smn_next_draw( array $days, string $region ): string {
	for ( $i = 0; $i < 8; $i++ ) {
		$d = smn_date_shift( smn_today(), $i );
		if ( in_array( smn_date_weekday( $d ), $days, true ) && ( $i > 0 || 'after' !== smn_region_phase( $region ) ) ) {
			return $d;
		}
	}
	return '';
}

function smn_view_schedule(): string {
	$copy = smn_copy( 'schedule' );
	smn_seo_from_copy( $copy, array( 'canonical' => smn_url( 'lich-mo-thuong' ) ) );
	$today   = smn_today();
	$wd      = smn_date_weekday( $today );
	$order   = array( 'mn', 'mt', 'mb' );
	$main    = smn_breadcrumbs( array( array( 'Lịch mở thưởng', '' ) ) );
	$main   .= smn_page_head( $copy['h1'], $copy['lead'] );
	$day_lbl = static fn( string $d ): string => $d === $today ? 'Hôm nay' : ( smn_date_shift( $today, 1 ) === $d ? 'Ngày mai' : smn_t_weekday( smn_date_weekday( $d ), true ) . ' ' . smn_t_date( $d, false ) );

	$main .= smn_section( 'Hôm nay, ' . smn_t_date_long( $today ) ) . '<div class="smn-planner">';
	foreach ( $order as $r ) {
		$info  = smn_regions()[ $r ];
		$main .= '<section class="smn-planner-c smn-planner-c-' . esc_attr( $r ) . '"><header><a href="' . esc_url( smn_url_region( $r ) ) . '">' . esc_html( smn_t_code( $r ) ) . '</a><time>' . esc_html( $info['start'] . ' – ' . $info['end'] ) . '</time></header>' . smn_phase_label( $r ) . '<ul>';
		foreach ( smn_schedule( $r, $wd ) as $slug ) {
			$p     = smn_province( $slug );
			$main .= '<li><a href="' . esc_url( smn_url_province( $slug ) ) . '">' . esc_html( $p['name'] ) . '</a><small>' . esc_html( $p['code'] ) . '</small></li>';
		}
		$main .= '</ul></section>';
	}
	$main .= '</div>';

	$cols = array( 'Thứ' );
	foreach ( $order as $r ) {
		$cols[] = esc_html( smn_t_code( $r ) ) . ' <small>' . esc_html( smn_regions()[ $r ]['start'] ) . '</small>';
	}
	$cols[] = 'Vietlott';
	$body   = '';
	foreach ( array_keys( smn_weekdays() ) as $d ) {
		$body .= '<tr' . ( $d === $wd ? ' class="smn-can-today"' : '' ) . '><th scope="row"><a href="' . esc_url( smn_url_region_weekday( 'mn', $d ) ) . '">' . esc_html( smn_t_weekday( $d ) ) . '</a>' . ( $d === $wd ? '<small>Hôm nay</small>' : '' ) . '</th>';
		foreach ( $order as $r ) {
			$links = array_map( static fn( $s ) => '<a href="' . esc_url( smn_url_province( $s ) ) . '">' . esc_html( smn_t_province( $s ) ) . '<small>' . esc_html( smn_province( $s )['code'] ?? '' ) . '</small></a>', smn_schedule( $r, $d ) );
			$body .= '<td>' . implode( '', $links ) . '</td>';
		}
		$games = array();
		foreach ( smn_vl_games() as $game => $g ) {
			if ( in_array( $d, $g['days'], true ) ) {
				$games[] = '<a href="' . esc_url( smn_url_vietlott( $game ) ) . '">' . esc_html( $g['name'] ) . ( isset( $g['times'] ) ? '<small>' . esc_html( implode( ', ', $g['times'] ) ) . '</small>' : '' ) . '</a>';
			}
		}
		$body .= '<td>' . implode( '', $games ) . '</td></tr>';
	}
	$main .= smn_section( 'Lịch quay trong tuần' ) . smn_table( 'smn-ledger-week', $cols, $body );

	$body = '';
	foreach ( $order as $r ) {
		$info  = smn_regions()[ $r ];
		$slots = 0;
		foreach ( array_keys( smn_weekdays() ) as $d ) {
			$slots += count( smn_schedule( $r, $d ) );
		}
		$prizes = array_sum( smn_prize_layout( $r ) );
		$db     = smn_ticket_prizes( $r )['db']['value'];
		$next   = smn_next_draw( array_keys( smn_weekdays() ), $r );
		$body  .= '<tr><th scope="row"><a href="' . esc_url( smn_url_region( $r ) ) . '">' . esc_html( smn_t_code( $r ) ) . '</a><small>' . esc_html( smn_t_region( $r, true ) ) . '</small></th><td>' . esc_html( $info['start'] . ' – ' . $info['end'] ) . '</td><td class="smn-can-num">' . (int) $slots . '</td><td class="smn-can-num">' . (int) $prizes . '</td><td>' . ( 'mb' === $r ? '5 số' : '6 số' ) . '</td><td class="smn-can-money">' . esc_html( smn_t_money( $db ) ) . '</td><td>' . esc_html( $day_lbl( $next ) ) . '</td></tr>';
	}
	$main .= smn_section( 'Giờ quay và cơ cấu từng miền' ) . smn_table( 'smn-ledger-rows', array( 'Miền', 'Giờ quay', 'Đài / tuần', 'Số giải', 'Vé', 'Giải đặc biệt', 'Kỳ tới' ), $body );

	foreach ( $order as $r ) {
		$body = '';
		foreach ( smn_region_provinces( $r ) as $slug => $p ) {
			$next  = smn_next_draw( $p['days'], $r );
			$body .= '<tr' . ( in_array( $wd, $p['days'], true ) ? ' class="smn-can-today"' : '' ) . '><th scope="row"><a href="' . esc_url( smn_url_province( $slug ) ) . '">' . esc_html( $p['name'] ) . '</a></th><td><span class="smn-passcode">' . esc_html( $p['code'] ) . '</span></td><td>' . esc_html( smn_t_weekdays( $p['days'] ) ) . '</td><td>' . esc_html( $day_lbl( $next ) ) . '</td><td class="smn-acts"><a href="' . esc_url( smn_url_province( $slug ) ) . '">Kết quả</a>' . ( 'mb' !== $r ? '<a href="' . esc_url( smn_url_stats( 'lo-gan', $slug ) ) . '">Lô gan</a>' : '' ) . '</td></tr>';
		}
		$main .= smn_section( 'Lịch quay từng đài ' . smn_t_region( $r ) ) . smn_table( 'smn-ledger-rows smn-ledger-sta', array( 'Đài', 'Mã', 'Ngày quay', 'Kỳ tới', 'Xem' ), $body );
	}

	$body = '';
	foreach ( smn_vl_games() as $game => $g ) {
		$v     = smn_vl_draws( $game, 1 )[0] ?? null;
		$next  = smn_vl_next( $game );
		$body .= '<tr><th scope="row"><a href="' . esc_url( smn_url_vietlott( $game ) ) . '">' . esc_html( $g['name'] ) . '</a></th><td>' . esc_html( smn_vl_when( $game ) ) . '</td><td>' . esc_html( $next ? $day_lbl( wp_date( 'Y-m-d', $next, smn_tz() ) ) . ' ' . wp_date( 'H:i', $next, smn_tz() ) : '–' ) . '</td><td class="smn-can-money">' . ( $v && '' !== $v['jackpot'] ? esc_html( smn_t_money( $v['jackpot'] ) ) : '–' ) . '</td></tr>';
	}
	return smn_layout( $main . smn_section( 'Lịch quay Vietlott' ) . smn_table( 'smn-ledger-rows', array( 'Trò chơi', 'Giờ quay', 'Kỳ tới', 'Jackpot hiện tại' ), $body ) );
}

function smn_view_print(): string {
	$mien = isset( $_GET['mien'] ) ? sanitize_key( wp_unslash( $_GET['mien'] ) ) : 'all';
	$date = isset( $_GET['ngay'] ) ? sanitize_text_field( wp_unslash( $_GET['ngay'] ) ) : '';
	$loto = ! isset( $_GET['loto'] ) || '1' === $_GET['loto'];
	$mien = in_array( $mien, array( 'all', 'mb', 'mt', 'mn' ), true ) ? $mien : 'all';
	if ( ! smn_valid_date( $date ) || $date > smn_today() ) {
		$date = smn_today();
		$done = false;
		foreach ( array( 'mn', 'mt', 'mb' ) as $r ) {
			$d    = smn_region_draw_on( $r, $date );
			$done = $done || ( $d && smn_draw_complete( $d ) );
		}
		$date = $done ? $date : smn_date_shift( $date, -1 );
	}
	$copy = smn_copy(
		'print',
		array(
			'date'  => $date,
			'scope' => 'all' === $mien ? '3 miền' : smn_t_code( $mien ),
		)
	);
	smn_seo_from_copy(
		$copy,
		array(
			'canonical' => smn_url( 'in-ve-so' ),
			'noindex'   => isset( $_GET['ngay'] ) || isset( $_GET['mien'] ),
		)
	);
	$main  = smn_breadcrumbs( array( array( 'In vé số', '' ) ) );
	$main .= smn_page_head( $copy['h1'], $copy['lead'] );

	$form  = '<form class="smn-formbox smn-printbar" method="get" action="' . esc_url( smn_url( 'in-ve-so' ) ) . '"><label><span>Miền</span><select name="mien">';
	foreach ( array( 'all' => 'Cả 3 miền', 'mn' => 'XSMN – Miền Nam', 'mt' => 'XSMT – Miền Trung', 'mb' => 'XSMB – Miền Bắc' ) as $k => $label ) {
		$form .= '<option value="' . esc_attr( $k ) . '"' . selected( $mien, $k, false ) . '>' . esc_html( $label ) . '</option>';
	}
	$form .= '</select></label><label><span>Ngày</span><input type="date" name="ngay" value="' . esc_attr( $date ) . '" min="' . esc_attr( smn_min_date() ) . '" max="' . esc_attr( smn_today() ) . '"></label>';
	$form .= '<label><span>Lô tô</span><select name="loto"><option value="1"' . selected( $loto, true, false ) . '>Kèm lô tô</option><option value="0"' . selected( $loto, false, false ) . '>Chỉ kết quả</option></select></label>';
	$form .= '<button class="smn-push" type="submit">Xem bản in</button><button class="smn-push smn-push-red" type="button" data-smn-print>In ngay</button></form>';
	$main .= $form;

	$boards = '';
	foreach ( 'all' === $mien ? array( 'mn', 'mt', 'mb' ) : array( $mien ) as $r ) {
		$d = smn_region_draw_on( $r, $date );
		if ( $d ) {
			$boards .= smn_board(
				$d,
				array(
					'link' => false,
					'loto' => $loto,
				)
			);
		}
	}
	$main .= '<article class="smn-sheet' . ( 'all' === $mien ? ' smn-sheet-all' : '' ) . '"><header class="smn-sheet-hh"><span class="smn-sheet-sign">' . smn_logo( 34 ) . '</span><strong>Kết quả xổ số ' . esc_html( 'all' === $mien ? '3 miền' : smn_t_region( $mien ) ) . '</strong><time>' . esc_html( smn_t_date_long( $date ) ) . '</time></header>';
	$main .= '' !== $boards ? '<div class="smn-sheet-b">' . $boards . '</div>' : smn_empty( 'Không có kết quả ngày ' . smn_t_date( $date ) . '.' );
	$main .= '<footer class="smn-sheet-f"><span>' . esc_html( wp_parse_url( home_url(), PHP_URL_HOST ) ) . '</span><span>Bản in kết quả, chỉ dùng để dò. Kết quả chính thức theo công ty xổ số.</span></footer></article>';
	return smn_layout( $main );
}

function smn_dream_toggle( string $name, string $note ): string {
	return '<button type="button" class="smn-vision-push" data-smn-tip="' . esc_attr( $note ) . '" aria-label="' . esc_attr( 'Giải nghĩa ' . $name . ': ' . $note ) . '">!</button>';
}

function smn_dream_q( string $name, array $nums ): string {
	return $name . ' ' . implode( ' ', array_map( static fn( $x ) => sprintf( '%02d', $x ), $nums ) );
}

function smn_view_dream(): string {
	$copy = smn_copy( 'dream' );
	smn_seo_from_copy( $copy, array( 'canonical' => smn_url( 'so-mo' ) ) );
	$main  = smn_breadcrumbs( array( array( 'Sổ mơ', '' ) ) );
	$main .= smn_page_head( $copy['h1'], $copy['lead'] );

	$book    = smn_dream_book();
	$letters = array();
	foreach ( $book as [ $dream ] ) {
		$letters[ smn_dream_letter( $dream ) ] = true;
	}
	$main .= '<div class="smn-tile smn-dreambar"><label class="smn-dreamq"><span class="screen-reader-text">Tìm giấc mơ hoặc con số</span><input type="search" data-smn-dream placeholder="Tìm giấc mơ hoặc con số, ví dụ: rắn, 32" autocomplete="off"></label><nav class="smn-az" aria-label="Theo chữ cái">';
	foreach ( array_keys( $letters ) as $l ) {
		$main .= '<a href="#smn-mover-' . esc_attr( strtolower( $l ) ) . '">' . esc_html( $l ) . '</a>';
	}
	$main .= '</nav><p class="smn-dreamn" data-smn-dream-count>' . count( $book ) . ' giấc mơ</p></div>';

	$main .= smn_section( 'Bảng 36 con vật' ) . '<ol class="smn-creatures">';
	foreach ( smn_dream_animals() as $i => [ $name, $nums, $note ] ) {
		$main .= '<li data-smn-dream-item data-q="' . esc_attr( smn_dream_q( $name, $nums ) ) . '"><span class="smn-creatures-i">' . (int) $i . '</span><b>' . esc_html( $name ) . '</b>' . smn_dream_toggle( $name, $note ) . smn_pair_chips( $nums ) . '</li>';
	}
	$main .= '</ol>';

	$main .= smn_section( 'Giải mã giấc mơ' ) . '<div class="smn-tile"><table class="smn-ledger smn-ledger-vision">' . smn_thead( array( 'Giấc mơ', 'Con số', '<span class="screen-reader-text">Giải nghĩa</span>' ) );
	$cur   = '';
	foreach ( $book as [ $dream, $nums, $note ] ) {
		$l = smn_dream_letter( $dream );
		if ( $l !== $cur ) {
			$main .= ( '' !== $cur ? '</tbody>' : '' ) . '<tbody id="smn-mover-' . esc_attr( strtolower( $l ) ) . '" data-smn-dream-group><tr class="smn-vision-l"><th colspan="3">' . esc_html( $l ) . '</th></tr>';
			$cur   = $l;
		}
		$main .= '<tr data-smn-dream-item data-q="' . esc_attr( smn_dream_q( $dream, $nums ) ) . '"><th scope="row">' . esc_html( $dream ) . '</th><td>' . smn_pair_chips( $nums ) . '</td><td class="smn-vision-t">' . smn_dream_toggle( $dream, $note ) . '</td></tr>';
	}
	$main .= '</tbody></table><p class="smn-unfilled" data-smn-dream-none hidden>Không tìm thấy giấc mơ phù hợp.</p></div>';
	return smn_layout( $main );
}

function smn_view_404(): string {
	global $wp_query;
	$wp_query->set_404();
	status_header( 404 );
	$copy = smn_copy( '404' );
	smn_seo_set(
		array(
			'title'   => $copy['title'],
			'noindex' => true,
		)
	);
	return smn_layout( smn_page_head( $copy['h1'] ) . smn_empty( 'Trang không tồn tại hoặc chưa có dữ liệu.', '<p><a class="smn-push" href="' . esc_url( smn_url() ) . '">Về trang chủ</a></p>' ) );
}
