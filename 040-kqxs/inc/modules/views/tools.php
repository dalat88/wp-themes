<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

function kqx_ticket_digits( string $ticket, int $matched ): string {
	$html = '<span class="kqx-dgs" aria-label="' . esc_attr( $ticket ) . '">';
	$len  = strlen( $ticket );
	for ( $i = 0; $i < $len; $i++ ) {
		$html .= '<span class="kqx-dg' . ( $i >= $len - $matched ? ' kqx-so-m' : '' ) . '">' . esc_html( $ticket[ $i ] ) . '</span>';
	}
	return $html . '</span>';
}

function kqx_ticket_best( string $ticket, array $col ): array {
	$best = array( 0, '', '' );
	foreach ( $col as $prize => $nums ) {
		foreach ( (array) $nums as $num ) {
			$m = kqx_tail_match( $ticket, (string) $num );
			if ( $m > $best[0] ) {
				$best = array( $m, (string) $prize, (string) $num );
			}
		}
	}
	return $best;
}

function kqx_verdict( bool $win, string $ticket, int $matched, string $title, string $sub, string $note, string $money ): string {
	return '<section class="kqx-finding ' . ( $win ? 'kqx-so-win' : 'kqx-so-lose' ) . '">' . kqx_ticket_digits( $ticket, $matched )
		. '<div class="kqx-finding-t"><strong>' . $title . '</strong><span>' . $sub . '</span><span>' . $note . '</span></div>'
		. ( $win ? '<b class="kqx-finding-m">' . esc_html( $money ) . '</b>' : '' ) . '</section>';
}

function kqx_best_cell( array $b ): string {
	return $b[0] ? '<span class="kqx-m' . (int) $b[0] . '">' . (int) $b[0] . ' số</span> <small>' . esc_html( kqx_res_label( $b[1] ) . ' ' . $b[2] ) . '</small>' : '<small>–</small>';
}

function kqx_ticket_script( string $ticket ): string {
	return '<script type="application/json" id="kqx-ticket-data">' . wp_json_encode( $ticket ) . '</script>';
}

function kqx_check_cols( string $first ): array {
	return array( $first, 'Đặc biệt', 'Trùng nhiều nhất', 'Kết quả', 'Thưởng', '<span class="screen-reader-text">Xem</span>' );
}

function kqx_ticket_form( string $ticket = '', string $dai = 'auto', string $picked = '' ): string {
	$form  = '<form class="kqx-stubcard" method="get" action="' . esc_url( kqx_url( 'do-ve-so' ) ) . '">';
	$form .= '<div class="kqx-stubcard-part"><span class="kqx-stubcard-k">Vé số kiến thiết</span><label class="kqx-stubcard-num"><span class="screen-reader-text">Số vé</span><input name="ve" inputmode="numeric" pattern="\d{5,6}" maxlength="6" autocomplete="off" placeholder="000000" value="' . esc_attr( $ticket ) . '" required></label><span class="kqx-stubcard-s">Chỉ cần nhập số vé: tự dò tất cả đài trong 365 ngày</span></div>';
	$form .= '<div class="kqx-stubcard-settings kqx-formbox"><label><span>Đài <small>(không bắt buộc)</small></span><select name="dai"><option value="auto"' . selected( $dai, 'auto', false ) . '>Tất cả đài (tự nhận diện)</option><option value="mb"' . selected( $dai, 'mb', false ) . '>XSMB – Miền Bắc</option>';
	foreach ( array( 'mn', 'mt' ) as $r ) {
		$form .= '<optgroup label="' . esc_attr( 'Đài ' . kqx_t_region( $r ) ) . '">';
		foreach ( kqx_region_provinces( $r ) as $slug => $p ) {
			$form .= '<option value="' . esc_attr( $slug ) . '"' . selected( $dai, $slug, false ) . '>' . esc_html( $p['name'] ) . '</option>';
		}
		$form .= '</optgroup>';
	}
	$form .= '</select></label><label><span>Ngày <small>(không bắt buộc)</small></span><input type="date" name="ngay" value="' . esc_attr( $picked ) . '" min="' . esc_attr( kqx_min_date() ) . '" max="' . esc_attr( kqx_today() ) . '"></label>';
	$form .= '<button class="kqx-action kqx-action-red" type="submit">Dò vé</button></div></form>';

	$wd    = kqx_date_weekday( kqx_today() );
	$quick = array(
		'auto' => 'Tất cả đài',
		'mb'   => 'XSMB',
	);
	foreach ( array( 'mn', 'mt' ) as $r ) {
		foreach ( kqx_schedule( $r, $wd ) as $slug ) {
			$quick[ $slug ] = kqx_t_province( $slug, true );
		}
	}
	$form .= '<nav class="kqx-quick" aria-label="Đài quay hôm nay"><span>Hôm nay</span>';
	foreach ( $quick as $slug => $label ) {
		$args  = array_filter( array( 'dai' => $slug, 've' => $ticket ) );
		$form .= '<a href="' . esc_url( add_query_arg( $args, kqx_url( 'do-ve-so' ) ) ) . '"' . ( $dai === $slug ? ' aria-current="true"' : '' ) . '>' . esc_html( $label ) . '</a>';
	}
	return '<div class="kqx-ticketbox kqx-ticketbox-stubcard">' . $form . '</nav></div>';
}

function kqx_view_check(): string {
	$ticket = isset( $_GET['ve'] ) ? substr( (string) preg_replace( '/\D/', '', (string) wp_unslash( $_GET['ve'] ) ), 0, 6 ) : '';
	$dai    = isset( $_GET['dai'] ) ? sanitize_title( wp_unslash( $_GET['dai'] ) ) : 'auto';
	$date   = isset( $_GET['ngay'] ) ? sanitize_text_field( wp_unslash( $_GET['ngay'] ) ) : '';
	$has    = '' !== $ticket || isset( $_GET['ngay'] );
	$auto   = 'auto' === $dai || ! ( 'mb' === $dai || ( kqx_province( $dai ) && 'mb' !== kqx_province( $dai )['region'] ) );
	$all    = $auto && 5 !== strlen( $ticket );
	$range  = $auto && '' !== $ticket && ! kqx_valid_date( $date );
	$picked = kqx_valid_date( $date ) ? $date : '';
	$dai    = $auto ? 'mb' : $dai;
	$region = 'mb' === $dai ? 'mb' : kqx_province( $dai )['region'];
	$draws  = array_values( array_filter( 'mb' === $dai ? kqx_region_draws( 'mb' ) : kqx_province_draws( $dai ), 'kqx_draw_complete' ) );
	if ( ! kqx_valid_date( $date ) ) {
		$latest = $all ? array_values( array_filter( kqx_region_draws( 'mn' ), 'kqx_draw_complete' ) ) : $draws;
		$date   = (string) ( $latest[0]['d'] ?? kqx_today() );
	}
	$name   = 'mb' === $dai ? 'XSMB' : kqx_province( $dai )['name'];
	$len    = 'mb' === $region ? 5 : 6;
	$base   = kqx_url( 'do-ve-so' );
	$column = static fn( array $draw ): array => 'mb' === $dai ? (array) reset( $draw['ps'] ) : (array) ( $draw['ps'][ $dai ] ?? array() );

	$scope = $range
		? ( 5 === strlen( $ticket ) ? 'XSMB 365 ngày' : 'tất cả đài 365 ngày' )
		: ( $all ? 'tất cả đài ngày ' . kqx_t_date( $date ) : $name . ' ngày ' . kqx_t_date( $date ) );
	$copy  = kqx_copy(
		'check',
		array(
			'ticket' => in_array( strlen( $ticket ), array( 5, 6 ), true ) ? $ticket : '',
			'scope'  => $scope,
		)
	);
	kqx_seo_from_copy(
		$copy,
		array(
			'canonical' => $base,
			'noindex'   => $has,
		)
	);
	$main  = kqx_breadcrumbs( array( array( 'Dò vé số', '' ) ) );
	$main .= kqx_page_head( $copy['h1'], $copy['lead'] );

	$main .= kqx_ticket_form( $ticket, $auto ? 'auto' : $dai, $picked );

	$bad_len = kqx_alert( 'Vé miền Nam, miền Trung có 6 chữ số, miền Bắc có 5 chữ số; số đã nhập có ' . strlen( $ticket ) . ' chữ số.' );
	if ( $range ) {
		$main .= in_array( strlen( $ticket ), array( 5, 6 ), true ) ? kqx_check_year( $ticket, $base ) : $bad_len;
	} elseif ( $all && '' !== $ticket ) {
		$main .= 6 === strlen( $ticket ) ? kqx_check_all_stations( $ticket, $date, $base ) : $bad_len;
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
			$main .= kqx_alert( 'Vé ' . esc_html( 'mb' === $region ? 'miền Bắc có 5 chữ số' : 'miền Nam, miền Trung có 6 chữ số' ) . '; số đã nhập có ' . strlen( $ticket ) . ' chữ số.' );
		} elseif ( empty( $col ) ) {
			$main .= kqx_alert( esc_html( $name ) . ' không mở thưởng ngày ' . esc_html( kqx_t_date( $date ) ) . '. Chọn ngày khác hoặc xem bảng 10 kỳ bên dưới.' );
		} else {
			$wins  = kqx_check_ticket( $ticket, $region, $col );
			$best  = kqx_ticket_best( $ticket, $col );
			$total = array_sum( array_column( $wins, 'value' ) );
			$main .= kqx_verdict(
				(bool) $wins,
				$ticket,
				$best[0],
				$wins ? 'Trúng ' . esc_html( $wins[0]['label'] ) : 'Không trúng thưởng',
				esc_html( $name . ' · ' . kqx_t_date_long( $date ) ),
				$best[0] ? 'Trùng ' . (int) $best[0] . ' số cuối với ' . esc_html( kqx_res_label( $best[1] ) ) . ' ' . esc_html( $best[2] ) : 'Không trùng số cuối nào',
				kqx_t_money( $total )
			);
			if ( count( $wins ) > 1 ) {
				$main .= '<div class="kqx-ticketbox"><table class="kqx-chart"><tbody>';
				foreach ( $wins as $w ) {
					$main .= '<tr><th scope="row">' . esc_html( $w['label'] ) . '</th><td>Trùng ' . esc_html( $w['number'] ) . '</td><td class="kqx-so-money">' . esc_html( kqx_t_money( $w['value'] ) ) . '</td></tr>';
				}
				$main .= '</tbody></table></div>';
			}
			$main .= kqx_board(
				$draw,
				array(
					'single' => 'mb' === $dai ? '' : $dai,
					'loto'   => false,
					'heading' => 'h3',
				)
			);
			$main .= kqx_ticket_script( $ticket );
		}

		if ( strlen( $ticket ) === $len && $draws ) {
			$rows = '';
			foreach ( array_slice( $draws, 0, 10 ) as $d ) {
				$c     = $column( $d );
				$w     = kqx_check_ticket( $ticket, $region, $c );
				$b     = kqx_ticket_best( $ticket, $c );
				$url   = add_query_arg( array( 've' => $ticket, 'dai' => $dai, 'ngay' => $d['d'] ), $base );
				$rows .= '<tr' . ( $d['d'] === $date ? ' class="kqx-so-cur"' : '' ) . '>' . kqx_stat_date_cell( $d['d'] )
					. '<td>' . kqx_row_specials( array( kqx_column_special( $c ) ) ) . '</td>'
					. '<td>' . kqx_best_cell( $b ) . '</td>'
					. '<td>' . ( $w ? '<strong class="kqx-win">' . esc_html( $w[0]['label'] ) . '</strong>' : '<small>Không trúng</small>' ) . '</td>'
					. '<td class="kqx-so-money">' . ( $w ? esc_html( kqx_t_money( array_sum( array_column( $w, 'value' ) ) ) ) : '' ) . '</td>'
					. '<td><a href="' . esc_url( $url ) . '">Dò</a></td></tr>';
			}
			$main .= kqx_section( 'Vé ' . $ticket . ' với 10 kỳ gần nhất ' . $name ) . kqx_table( 'kqx-chart-rows kqx-chart-check', kqx_check_cols( 'Ngày' ), $rows );
		}
	}

	$tables = '';
	foreach ( array( 'mn' => array( 'Miền Nam, miền Trung', '6 chữ số' ), 'mb' => array( 'Miền Bắc', '5 chữ số' ) ) as $r => [ $label, $digits ] ) {
		$layout  = kqx_prize_layout( $r );
		$tables .= '<section class="kqx-ticketbox"><h2 class="kqx-ticketbox-hdg">' . esc_html( $label ) . ' <small>' . esc_html( $digits ) . ' · vé 10.000đ</small></h2><table class="kqx-chart kqx-chart-prize">' . kqx_thead( array( 'Giải', 'SL', 'Trùng', 'Giá trị' ) ) . '<tbody>';
		foreach ( kqx_ticket_prizes( $r ) as $key => $p ) {
			$tables .= '<tr class="kqx-level-' . esc_attr( $key ) . '"><th scope="row">' . esc_html( $p['label'] ) . '</th><td class="kqx-so-num">' . (int) ( $layout[ $key ] ?? 1 ) . '</td><td>' . (int) $p['digits'] . ' số cuối</td><td class="kqx-so-money">' . esc_html( kqx_t_money( $p['value'] ) ) . '</td></tr>';
		}
		if ( 'mb' === $r ) {
			$tables .= '<tr><th scope="row">Khuyến khích</th><td class="kqx-so-num">–</td><td>2 số cuối ĐB</td><td class="kqx-so-money">40.000đ</td></tr>';
		} else {
			$tables .= '<tr><th scope="row">Phụ đặc biệt</th><td class="kqx-so-num">9</td><td>Sai số đầu ĐB</td><td class="kqx-so-money">50.000.000đ</td></tr><tr><th scope="row">Khuyến khích</th><td class="kqx-so-num">45</td><td>Sai 1 số ĐB</td><td class="kqx-so-money">6.000.000đ</td></tr>';
		}
		$tables .= '</tbody></table></section>';
	}
	$main .= kqx_section( 'Cơ cấu giải thưởng' ) . '<div class="kqx-mosaic-2">' . $tables . '</div>';
	return kqx_layout( $main );
}

function kqx_check_year( string $ticket, string $base ): string {
	$from    = kqx_date_shift( kqx_today(), -365 );
	$regions = 5 === strlen( $ticket ) ? array( 'mb' ) : array( 'mn', 'mt' );
	$wins    = array();
	$near    = array();
	$draws   = 0;
	foreach ( $regions as $r ) {
		foreach ( kqx_region_draws( $r ) as $draw ) {
			if ( $draw['d'] < $from ) {
				break;
			}
			if ( ! kqx_draw_complete( $draw ) ) {
				continue;
			}
			foreach ( $draw['ps'] as $slug => $col ) {
				$col = (array) $col;
				++$draws;
				$slug = 'mb' === $r ? 'mb' : (string) $slug;
				foreach ( kqx_check_ticket( $ticket, $r, $col ) as $w ) {
					$wins[] = $w + array(
						'd'    => (string) $draw['d'],
						'slug' => $slug,
						'r'    => $r,
					);
				}
				$b = kqx_ticket_best( $ticket, $col );
				if ( $b[0] >= 2 ) {
					$near[] = array( 'd' => (string) $draw['d'], 'slug' => $slug, 'r' => $r, 'best' => $b );
				}
			}
		}
	}
	if ( ! $draws ) {
		return kqx_alert( 'Chưa có dữ liệu để dò.' );
	}
	$name  = static fn( string $slug ): string => 'mb' === $slug ? 'XSMB' : ( kqx_province( $slug )['name'] ?? kqx_t_province( $slug ) );
	$link  = static fn( string $slug, string $d ): string => 'mb' === $slug ? kqx_url_region_date( 'mb', $d ) : kqx_url_province( $slug, $d );
	$more  = static fn( string $slug, string $d ): string => add_query_arg( array( 've' => $ticket, 'dai' => $slug, 'ngay' => $d ), $base );
	$scope = 'mb' === $regions[0] ? 'XSMB' : 'tất cả đài miền Nam, miền Trung';
	usort( $wins, static fn( $a, $b ) => array( $b['value'], $b['d'] ) <=> array( $a['value'], $a['d'] ) );
	usort( $near, static fn( $a, $b ) => array( $b['best'][0], $b['d'] ) <=> array( $a['best'][0], $a['d'] ) );
	$sum   = array_sum( array_column( $wins, 'value' ) );
	$top   = $wins[0] ?? null;
	$best  = $near[0]['best'] ?? array( 0, '', '' );

	$html = kqx_verdict(
		(bool) $top,
		$ticket,
		$top ? strlen( $ticket ) : (int) $best[0],
		$top ? 'Trúng ' . count( $wins ) . ' lần trong 365 ngày' : 'Không trúng trong 365 ngày qua',
		'Dò ' . esc_html( $scope ) . ' · ' . $draws . ' lượt mở thưởng từ ' . esc_html( kqx_t_date( $from ) ),
		$top
			? 'Cao nhất: ' . esc_html( $top['label'] . ' – ' . $name( $top['slug'] ) . ' ' . kqx_t_date( $top['d'] ) )
			: ( $best[0] ? 'Gần nhất: trùng ' . (int) $best[0] . ' số cuối với ' . esc_html( kqx_res_label( $best[1] ) . ' ' . $best[2] . ' (' . $name( $near[0]['slug'] ) . ' ' . kqx_t_date( $near[0]['d'] ) . ')' ) : 'Không trùng số cuối nào' ),
		kqx_t_money( $sum )
	);

	$cols = array( 'Ngày', 'Đài', 'Giải', 'Số', 'Thưởng', '<span class="screen-reader-text">Xem</span>' );
	$row  = static function ( array $x, string $label, string $num, string $money, bool $win ) use ( $name, $link, $more ): string {
		return '<tr' . ( $win ? ' class="kqx-so-cur"' : '' ) . '><td>' . esc_html( kqx_t_weekday( kqx_date_weekday( $x['d'] ), true ) . ' ' . kqx_t_date( $x['d'] ) ) . '</td>'
			. '<th scope="row"><a href="' . esc_url( $link( $x['slug'], $x['d'] ) ) . '">' . esc_html( $name( $x['slug'] ) ) . '</a></th>'
			. '<td>' . ( $win ? '<strong class="kqx-win">' . esc_html( $label ) . '</strong>' : '<small>' . esc_html( $label ) . '</small>' ) . '</td>'
			. '<td class="kqx-so-db">' . esc_html( $num ) . '</td><td class="kqx-so-money">' . esc_html( $money ) . '</td>'
			. '<td><a href="' . esc_url( $more( $x['slug'], $x['d'] ) ) . '">Chi tiết</a></td></tr>';
	};
	if ( $wins ) {
		$body = '';
		foreach ( $wins as $w ) {
			$body .= $row( $w, $w['label'], (string) $w['number'], kqx_t_money( $w['value'] ), true );
		}
		$html .= kqx_section( 'Các lần trúng của vé ' . $ticket ) . kqx_table( 'kqx-chart-rows kqx-chart-check', $cols, $body );
	}
	$near = array_slice( array_filter( $near, static fn( $x ) => ! $wins || $x['best'][0] >= 3 ), 0, 10 );
	if ( $near ) {
		$body = '';
		foreach ( $near as $x ) {
			$body .= $row( $x, 'Trùng ' . (int) $x['best'][0] . ' số – ' . kqx_res_label( $x['best'][1] ), $x['best'][2], '', false );
		}
		$html .= kqx_section( 'Các lần trùng gần nhất' ) . kqx_table( 'kqx-chart-rows kqx-chart-check', $cols, $body );
	}
	$html .= '<p class="kqx-annotation">Muốn dò một ngày hoặc một đài cụ thể, chọn ở ô Đài và Ngày mở thưởng phía trên.</p>';
	return $html . kqx_ticket_script( $ticket );
}

function kqx_check_all_stations( string $ticket, string $date, string $base ): string {
	$rows = array();
	foreach ( array( 'mn', 'mt' ) as $r ) {
		$draw = kqx_region_draw_on( $r, $date );
		if ( ! $draw || ! kqx_draw_complete( $draw ) ) {
			continue;
		}
		foreach ( $draw['ps'] as $slug => $col ) {
			$col    = (array) $col;
			$wins   = kqx_check_ticket( $ticket, $r, $col );
			$rows[] = array(
				'slug'  => (string) $slug,
				'r'     => $r,
				'col'   => $col,
				'wins'  => $wins,
				'total' => array_sum( array_column( $wins, 'value' ) ),
				'best'  => kqx_ticket_best( $ticket, $col ),
			);
		}
	}
	if ( empty( $rows ) ) {
		return kqx_alert( 'Chưa có kết quả miền Nam, miền Trung ngày ' . esc_html( kqx_t_date( $date ) ) . '. Chọn ngày khác để dò.' );
	}
	usort( $rows, static fn( $a, $b ) => array( $b['total'], $b['best'][0] ) <=> array( $a['total'], $a['best'][0] ) );
	$top   = $rows[0];
	$won   = array_filter( $rows, static fn( $x ) => $x['wins'] );
	$sum   = array_sum( array_column( $rows, 'total' ) );
	$name  = static fn( string $slug ): string => kqx_province( $slug )['name'] ?? kqx_t_province( $slug );
	$html  = kqx_verdict(
		(bool) $won,
		$ticket,
		$top['best'][0],
		$won ? 'Trúng ' . esc_html( $top['wins'][0]['label'] ) . ' – ' . esc_html( $name( $top['slug'] ) ) : 'Không trúng đài nào',
		'Tự nhận diện vé 6 số · ' . count( $rows ) . ' đài miền Nam, miền Trung · ' . esc_html( kqx_t_date_long( $date ) ),
		$won ? 'Trúng ở ' . count( $won ) . ' đài' : ( $top['best'][0] ? 'Gần nhất: trùng ' . (int) $top['best'][0] . ' số cuối với ' . esc_html( kqx_res_label( $top['best'][1] ) . ' ' . $top['best'][2] ) . ' (' . $name( $top['slug'] ) . ')' : 'Không trùng số cuối nào' ),
		kqx_t_money( $sum )
	);

	$body = '';
	foreach ( $rows as $x ) {
		$b     = $x['best'];
		$url   = add_query_arg( array( 've' => $ticket, 'dai' => $x['slug'], 'ngay' => $date ), $base );
		$body .= '<tr' . ( $x['wins'] ? ' class="kqx-so-cur"' : '' ) . '><th scope="row"><a href="' . esc_url( kqx_url_province( $x['slug'], $date ) ) . '">' . esc_html( $name( $x['slug'] ) ) . '</a><small>' . esc_html( kqx_t_code( $x['r'] ) ) . '</small></th>'
			. '<td>' . kqx_row_specials( array( kqx_column_special( $x['col'] ) ) ) . '</td>'
			. '<td>' . kqx_best_cell( $b ) . '</td>'
			. '<td>' . ( $x['wins'] ? '<strong class="kqx-win">' . esc_html( implode( ', ', array_column( $x['wins'], 'label' ) ) ) . '</strong>' : '<small>Không trúng</small>' ) . '</td>'
			. '<td class="kqx-so-money">' . ( $x['wins'] ? esc_html( kqx_t_money( $x['total'] ) ) : '' ) . '</td>'
			. '<td><a href="' . esc_url( $url ) . '">Chi tiết</a></td></tr>';
	}
	$html .= kqx_section( 'Vé ' . $ticket . ' với tất cả đài ngày ' . kqx_t_date( $date ) ) . kqx_table( 'kqx-chart-rows kqx-chart-check', kqx_check_cols( 'Đài' ), $body );
	return $html . kqx_ticket_script( $ticket );
}

function kqx_next_draw( array $days, string $region ): string {
	for ( $i = 0; $i < 8; $i++ ) {
		$d = kqx_date_shift( kqx_today(), $i );
		if ( in_array( kqx_date_weekday( $d ), $days, true ) && ( $i > 0 || 'after' !== kqx_region_phase( $region ) ) ) {
			return $d;
		}
	}
	return '';
}

function kqx_view_schedule(): string {
	$copy = kqx_copy( 'schedule' );
	kqx_seo_from_copy( $copy, array( 'canonical' => kqx_url( 'lich-mo-thuong' ) ) );
	$today   = kqx_today();
	$wd      = kqx_date_weekday( $today );
	$order   = array( 'mn', 'mt', 'mb' );
	$main    = kqx_breadcrumbs( array( array( 'Lịch mở thưởng', '' ) ) );
	$main   .= kqx_page_head( $copy['h1'], $copy['lead'] );
	$day_lbl = static fn( string $d ): string => $d === $today ? 'Hôm nay' : ( kqx_date_shift( $today, 1 ) === $d ? 'Ngày mai' : kqx_t_weekday( kqx_date_weekday( $d ), true ) . ' ' . kqx_t_date( $d, false ) );

	$main .= kqx_section( 'Hôm nay, ' . kqx_t_date_long( $today ) ) . '<div class="kqx-drawplan">';
	foreach ( $order as $r ) {
		$info  = kqx_regions()[ $r ];
		$main .= '<section class="kqx-drawplan-c kqx-drawplan-c-' . esc_attr( $r ) . '"><header><a href="' . esc_url( kqx_url_region( $r ) ) . '">' . esc_html( kqx_t_code( $r ) ) . '</a><time>' . esc_html( $info['start'] . ' – ' . $info['end'] ) . '</time></header>' . kqx_phase_label( $r ) . '<ul>';
		foreach ( kqx_schedule( $r, $wd ) as $slug ) {
			$p     = kqx_province( $slug );
			$main .= '<li><a href="' . esc_url( kqx_url_province( $slug ) ) . '">' . esc_html( $p['name'] ) . '</a><small>' . esc_html( $p['code'] ) . '</small></li>';
		}
		$main .= '</ul></section>';
	}
	$main .= '</div>';

	$cols = array( 'Thứ' );
	foreach ( $order as $r ) {
		$cols[] = esc_html( kqx_t_code( $r ) ) . ' <small>' . esc_html( kqx_regions()[ $r ]['start'] ) . '</small>';
	}
	$cols[] = 'Vietlott';
	$body   = '';
	foreach ( array_keys( kqx_weekdays() ) as $d ) {
		$body .= '<tr' . ( $d === $wd ? ' class="kqx-so-today"' : '' ) . '><th scope="row"><a href="' . esc_url( kqx_url_region_weekday( 'mn', $d ) ) . '">' . esc_html( kqx_t_weekday( $d ) ) . '</a>' . ( $d === $wd ? '<small>Hôm nay</small>' : '' ) . '</th>';
		foreach ( $order as $r ) {
			$links = array_map( static fn( $s ) => '<a href="' . esc_url( kqx_url_province( $s ) ) . '">' . esc_html( kqx_t_province( $s ) ) . '<small>' . esc_html( kqx_province( $s )['code'] ?? '' ) . '</small></a>', kqx_schedule( $r, $d ) );
			$body .= '<td>' . implode( '', $links ) . '</td>';
		}
		$games = array();
		foreach ( kqx_vl_games() as $game => $g ) {
			if ( in_array( $d, $g['days'], true ) ) {
				$games[] = '<a href="' . esc_url( kqx_url_vietlott( $game ) ) . '">' . esc_html( $g['name'] ) . ( isset( $g['times'] ) ? '<small>' . esc_html( implode( ', ', $g['times'] ) ) . '</small>' : '' ) . '</a>';
			}
		}
		$body .= '<td>' . implode( '', $games ) . '</td></tr>';
	}
	$main .= kqx_section( 'Lịch quay trong tuần' ) . kqx_table( 'kqx-chart-week', $cols, $body );

	$body = '';
	foreach ( $order as $r ) {
		$info  = kqx_regions()[ $r ];
		$slots = 0;
		foreach ( array_keys( kqx_weekdays() ) as $d ) {
			$slots += count( kqx_schedule( $r, $d ) );
		}
		$prizes = array_sum( kqx_prize_layout( $r ) );
		$db     = kqx_ticket_prizes( $r )['db']['value'];
		$next   = kqx_next_draw( array_keys( kqx_weekdays() ), $r );
		$body  .= '<tr><th scope="row"><a href="' . esc_url( kqx_url_region( $r ) ) . '">' . esc_html( kqx_t_code( $r ) ) . '</a><small>' . esc_html( kqx_t_region( $r, true ) ) . '</small></th><td>' . esc_html( $info['start'] . ' – ' . $info['end'] ) . '</td><td class="kqx-so-num">' . (int) $slots . '</td><td class="kqx-so-num">' . (int) $prizes . '</td><td>' . ( 'mb' === $r ? '5 số' : '6 số' ) . '</td><td class="kqx-so-money">' . esc_html( kqx_t_money( $db ) ) . '</td><td>' . esc_html( $day_lbl( $next ) ) . '</td></tr>';
	}
	$main .= kqx_section( 'Giờ quay và cơ cấu từng miền' ) . kqx_table( 'kqx-chart-rows', array( 'Miền', 'Giờ quay', 'Đài / tuần', 'Số giải', 'Vé', 'Giải đặc biệt', 'Kỳ tới' ), $body );

	foreach ( $order as $r ) {
		$body = '';
		foreach ( kqx_region_provinces( $r ) as $slug => $p ) {
			$next  = kqx_next_draw( $p['days'], $r );
			$body .= '<tr' . ( in_array( $wd, $p['days'], true ) ? ' class="kqx-so-today"' : '' ) . '><th scope="row"><a href="' . esc_url( kqx_url_province( $slug ) ) . '">' . esc_html( $p['name'] ) . '</a></th><td><span class="kqx-passcode">' . esc_html( $p['code'] ) . '</span></td><td>' . esc_html( kqx_t_weekdays( $p['days'] ) ) . '</td><td>' . esc_html( $day_lbl( $next ) ) . '</td><td class="kqx-acts"><a href="' . esc_url( kqx_url_province( $slug ) ) . '">Kết quả</a>' . ( 'mb' !== $r ? '<a href="' . esc_url( kqx_url_stats( 'lo-gan', $slug ) ) . '">Lô gan</a>' : '' ) . '</td></tr>';
		}
		$main .= kqx_section( 'Lịch quay từng đài ' . kqx_t_region( $r ) ) . kqx_table( 'kqx-chart-rows kqx-chart-sta', array( 'Đài', 'Mã', 'Ngày quay', 'Kỳ tới', 'Xem' ), $body );
	}

	$body = '';
	foreach ( kqx_vl_games() as $game => $g ) {
		$v     = kqx_vl_draws( $game, 1 )[0] ?? null;
		$next  = kqx_vl_next( $game );
		$body .= '<tr><th scope="row"><a href="' . esc_url( kqx_url_vietlott( $game ) ) . '">' . esc_html( $g['name'] ) . '</a></th><td>' . esc_html( kqx_vl_when( $game ) ) . '</td><td>' . esc_html( $next ? $day_lbl( wp_date( 'Y-m-d', $next, kqx_tz() ) ) . ' ' . wp_date( 'H:i', $next, kqx_tz() ) : '–' ) . '</td><td class="kqx-so-money">' . ( $v && '' !== $v['jackpot'] ? esc_html( kqx_t_money( $v['jackpot'] ) ) : '–' ) . '</td></tr>';
	}
	return kqx_layout( $main . kqx_section( 'Lịch quay Vietlott' ) . kqx_table( 'kqx-chart-rows', array( 'Trò chơi', 'Giờ quay', 'Kỳ tới', 'Jackpot hiện tại' ), $body ) );
}

function kqx_view_print(): string {
	$mien = isset( $_GET['mien'] ) ? sanitize_key( wp_unslash( $_GET['mien'] ) ) : 'all';
	$date = isset( $_GET['ngay'] ) ? sanitize_text_field( wp_unslash( $_GET['ngay'] ) ) : '';
	$loto = ! isset( $_GET['loto'] ) || '1' === $_GET['loto'];
	$mien = in_array( $mien, array( 'all', 'mb', 'mt', 'mn' ), true ) ? $mien : 'all';
	if ( ! kqx_valid_date( $date ) || $date > kqx_today() ) {
		$date = kqx_today();
		$done = false;
		foreach ( array( 'mn', 'mt', 'mb' ) as $r ) {
			$d    = kqx_region_draw_on( $r, $date );
			$done = $done || ( $d && kqx_draw_complete( $d ) );
		}
		$date = $done ? $date : kqx_date_shift( $date, -1 );
	}
	$copy = kqx_copy(
		'print',
		array(
			'date'  => $date,
			'scope' => 'all' === $mien ? '3 miền' : kqx_t_code( $mien ),
		)
	);
	kqx_seo_from_copy(
		$copy,
		array(
			'canonical' => kqx_url( 'in-ve-so' ),
			'noindex'   => isset( $_GET['ngay'] ) || isset( $_GET['mien'] ),
		)
	);
	$main  = kqx_breadcrumbs( array( array( 'In vé số', '' ) ) );
	$main .= kqx_page_head( $copy['h1'], $copy['lead'] );

	$form  = '<form class="kqx-formbox kqx-printbar" method="get" action="' . esc_url( kqx_url( 'in-ve-so' ) ) . '"><label><span>Miền</span><select name="mien">';
	foreach ( array( 'all' => 'Cả 3 miền', 'mn' => 'XSMN – Miền Nam', 'mt' => 'XSMT – Miền Trung', 'mb' => 'XSMB – Miền Bắc' ) as $k => $label ) {
		$form .= '<option value="' . esc_attr( $k ) . '"' . selected( $mien, $k, false ) . '>' . esc_html( $label ) . '</option>';
	}
	$form .= '</select></label><label><span>Ngày</span><input type="date" name="ngay" value="' . esc_attr( $date ) . '" min="' . esc_attr( kqx_min_date() ) . '" max="' . esc_attr( kqx_today() ) . '"></label>';
	$form .= '<label><span>Lô tô</span><select name="loto"><option value="1"' . selected( $loto, true, false ) . '>Kèm lô tô</option><option value="0"' . selected( $loto, false, false ) . '>Chỉ kết quả</option></select></label>';
	$form .= '<button class="kqx-action" type="submit">Xem bản in</button><button class="kqx-action kqx-action-red" type="button" data-kqx-print>In ngay</button></form>';
	$main .= $form;

	$boards = '';
	foreach ( 'all' === $mien ? array( 'mn', 'mt', 'mb' ) : array( $mien ) as $r ) {
		$d = kqx_region_draw_on( $r, $date );
		if ( $d ) {
			$boards .= kqx_board(
				$d,
				array(
					'link' => false,
					'loto' => $loto,
				)
			);
		}
	}
	$main .= '<article class="kqx-sheet' . ( 'all' === $mien ? ' kqx-sheet-all' : '' ) . '"><header class="kqx-sheet-hdg"><span class="kqx-sheet-maker">' . kqx_logo( 34 ) . '</span><strong>Kết quả xổ số ' . esc_html( 'all' === $mien ? '3 miền' : kqx_t_region( $mien ) ) . '</strong><time>' . esc_html( kqx_t_date_long( $date ) ) . '</time></header>';
	$main .= '' !== $boards ? '<div class="kqx-sheet-b">' . $boards . '</div>' : kqx_empty( 'Không có kết quả ngày ' . kqx_t_date( $date ) . '.' );
	$main .= '<footer class="kqx-sheet-f"><span>' . esc_html( wp_parse_url( home_url(), PHP_URL_HOST ) ) . '</span><span>Bản in kết quả, chỉ dùng để dò. Kết quả chính thức theo công ty xổ số.</span></footer></article>';
	return kqx_layout( $main );
}

function kqx_dream_toggle( string $name, string $note ): string {
	return '<button type="button" class="kqx-slumber-action" data-kqx-tip="' . esc_attr( $note ) . '" aria-label="' . esc_attr( 'Giải nghĩa ' . $name . ': ' . $note ) . '">!</button>';
}

function kqx_dream_q( string $name, array $nums ): string {
	return $name . ' ' . implode( ' ', array_map( static fn( $x ) => sprintf( '%02d', $x ), $nums ) );
}

function kqx_view_dream(): string {
	$copy = kqx_copy( 'dream' );
	kqx_seo_from_copy( $copy, array( 'canonical' => kqx_url( 'so-mo' ) ) );
	$main  = kqx_breadcrumbs( array( array( 'Sổ mơ', '' ) ) );
	$main .= kqx_page_head( $copy['h1'], $copy['lead'] );

	$book    = kqx_dream_book();
	$letters = array();
	foreach ( $book as [ $dream ] ) {
		$letters[ kqx_dream_letter( $dream ) ] = true;
	}
	$main .= '<div class="kqx-ticketbox kqx-dreambar"><label class="kqx-dreamq"><span class="screen-reader-text">Tìm giấc mơ hoặc con số</span><input type="search" data-kqx-dream placeholder="Tìm giấc mơ hoặc con số, ví dụ: rắn, 32" autocomplete="off"></label><nav class="kqx-az" aria-label="Theo chữ cái">';
	foreach ( array_keys( $letters ) as $l ) {
		$main .= '<a href="#kqx-mover-' . esc_attr( strtolower( $l ) ) . '">' . esc_html( $l ) . '</a>';
	}
	$main .= '</nav><p class="kqx-dreamn" data-kqx-dream-count>' . count( $book ) . ' giấc mơ</p></div>';

	$main .= kqx_section( 'Bảng 36 con vật' ) . '<ol class="kqx-critters">';
	foreach ( kqx_dream_animals() as $i => [ $name, $nums, $note ] ) {
		$main .= '<li data-kqx-dream-item data-q="' . esc_attr( kqx_dream_q( $name, $nums ) ) . '"><span class="kqx-critters-i">' . (int) $i . '</span><b>' . esc_html( $name ) . '</b>' . kqx_dream_toggle( $name, $note ) . kqx_pair_chips( $nums ) . '</li>';
	}
	$main .= '</ol>';

	$main .= kqx_section( 'Giải mã giấc mơ' ) . '<div class="kqx-ticketbox"><table class="kqx-chart kqx-chart-slumber">' . kqx_thead( array( 'Giấc mơ', 'Con số', '<span class="screen-reader-text">Giải nghĩa</span>' ) );
	$cur   = '';
	foreach ( $book as [ $dream, $nums, $note ] ) {
		$l = kqx_dream_letter( $dream );
		if ( $l !== $cur ) {
			$main .= ( '' !== $cur ? '</tbody>' : '' ) . '<tbody id="kqx-mover-' . esc_attr( strtolower( $l ) ) . '" data-kqx-dream-group><tr class="kqx-slumber-l"><th colspan="3">' . esc_html( $l ) . '</th></tr>';
			$cur   = $l;
		}
		$main .= '<tr data-kqx-dream-item data-q="' . esc_attr( kqx_dream_q( $dream, $nums ) ) . '"><th scope="row">' . esc_html( $dream ) . '</th><td>' . kqx_pair_chips( $nums ) . '</td><td class="kqx-slumber-t">' . kqx_dream_toggle( $dream, $note ) . '</td></tr>';
	}
	$main .= '</tbody></table><p class="kqx-bare" data-kqx-dream-none hidden>Không tìm thấy giấc mơ phù hợp.</p></div>';
	return kqx_layout( $main );
}

function kqx_view_404(): string {
	global $wp_query;
	$wp_query->set_404();
	status_header( 404 );
	$copy = kqx_copy( '404' );
	kqx_seo_set(
		array(
			'title'   => $copy['title'],
			'noindex' => true,
		)
	);
	return kqx_layout( kqx_page_head( $copy['h1'] ) . kqx_empty( 'Trang không tồn tại hoặc chưa có dữ liệu.', '<p><a class="kqx-action" href="' . esc_url( kqx_url() ) . '">Về trang chủ</a></p>' ) );
}
