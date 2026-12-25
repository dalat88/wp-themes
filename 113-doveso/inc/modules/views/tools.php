<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

function dvs_ticket_digits( string $ticket, int $matched ): string {
	$html = '<span class="dvs-dgs" aria-label="' . esc_attr( $ticket ) . '">';
	$len  = strlen( $ticket );
	for ( $i = 0; $i < $len; $i++ ) {
		$html .= '<span class="dvs-dg' . ( $i >= $len - $matched ? ' dvs-can-m' : '' ) . '">' . esc_html( $ticket[ $i ] ) . '</span>';
	}
	return $html . '</span>';
}

function dvs_ticket_best( string $ticket, array $col ): array {
	$best = array( 0, '', '' );
	foreach ( $col as $prize => $nums ) {
		foreach ( (array) $nums as $num ) {
			$m = dvs_tail_match( $ticket, (string) $num );
			if ( $m > $best[0] ) {
				$best = array( $m, (string) $prize, (string) $num );
			}
		}
	}
	return $best;
}

function dvs_verdict( bool $win, string $ticket, int $matched, string $title, string $sub, string $note, string $money ): string {
	return '<section class="dvs-outcome ' . ( $win ? 'dvs-can-win' : 'dvs-can-lose' ) . '">' . dvs_ticket_digits( $ticket, $matched )
		. '<div class="dvs-outcome-t"><strong>' . $title . '</strong><span>' . $sub . '</span><span>' . $note . '</span></div>'
		. ( $win ? '<b class="dvs-outcome-m">' . esc_html( $money ) . '</b>' : '' ) . '</section>';
}

function dvs_best_cell( array $b ): string {
	return $b[0] ? '<span class="dvs-m' . (int) $b[0] . '">' . (int) $b[0] . ' số</span> <small>' . esc_html( dvs_res_label( $b[1] ) . ' ' . $b[2] ) . '</small>' : '<small>–</small>';
}

function dvs_ticket_script( string $ticket ): string {
	return '<script type="application/json" id="dvs-ticket-data">' . wp_json_encode( $ticket ) . '</script>';
}

function dvs_check_cols( string $first ): array {
	return array( $first, 'Đặc biệt', 'Trùng nhiều nhất', 'Kết quả', 'Thưởng', '<span class="screen-reader-text">Xem</span>' );
}

function dvs_ticket_form( string $ticket = '', string $dai = 'auto', string $picked = '' ): string {
	$form  = '<form class="dvs-stubcard" method="get" action="' . esc_url( dvs_url( 'do-ve-so' ) ) . '">';
	$form .= '<div class="dvs-stubcard-tear"><span class="dvs-stubcard-k">Vé số kiến thiết</span><label class="dvs-stubcard-num"><span class="screen-reader-text">Số vé</span><input name="ve" inputmode="numeric" pattern="\d{5,6}" maxlength="6" autocomplete="off" placeholder="000000" value="' . esc_attr( $ticket ) . '" required></label><span class="dvs-stubcard-s">Chỉ cần nhập số vé: tự dò tất cả đài trong 365 ngày</span></div>';
	$form .= '<div class="dvs-stubcard-options dvs-fillin"><label><span>Đài <small>(không bắt buộc)</small></span><select name="dai"><option value="auto"' . selected( $dai, 'auto', false ) . '>Tất cả đài (tự nhận diện)</option><option value="mb"' . selected( $dai, 'mb', false ) . '>XSMB – Miền Bắc</option>';
	foreach ( array( 'mn', 'mt' ) as $r ) {
		$form .= '<optgroup label="' . esc_attr( 'Đài ' . dvs_t_region( $r ) ) . '">';
		foreach ( dvs_region_provinces( $r ) as $slug => $p ) {
			$form .= '<option value="' . esc_attr( $slug ) . '"' . selected( $dai, $slug, false ) . '>' . esc_html( $p['name'] ) . '</option>';
		}
		$form .= '</optgroup>';
	}
	$form .= '</select></label><label><span>Ngày <small>(không bắt buộc)</small></span><input type="date" name="ngay" value="' . esc_attr( $picked ) . '" min="' . esc_attr( dvs_min_date() ) . '" max="' . esc_attr( dvs_today() ) . '"></label>';
	$form .= '<button class="dvs-press dvs-press-red" type="submit">Dò vé</button></div></form>';

	$wd    = dvs_date_weekday( dvs_today() );
	$quick = array(
		'auto' => 'Tất cả đài',
		'mb'   => 'XSMB',
	);
	foreach ( array( 'mn', 'mt' ) as $r ) {
		foreach ( dvs_schedule( $r, $wd ) as $slug ) {
			$quick[ $slug ] = dvs_t_province( $slug, true );
		}
	}
	$form .= '<nav class="dvs-quick" aria-label="Đài quay hôm nay"><span>Hôm nay</span>';
	foreach ( $quick as $slug => $label ) {
		$args  = array_filter( array( 'dai' => $slug, 've' => $ticket ) );
		$form .= '<a href="' . esc_url( add_query_arg( $args, dvs_url( 'do-ve-so' ) ) ) . '"' . ( $dai === $slug ? ' aria-current="true"' : '' ) . '>' . esc_html( $label ) . '</a>';
	}
	return '<div class="dvs-slab dvs-slab-stubcard">' . $form . '</nav></div>';
}

function dvs_view_check(): string {
	$ticket = isset( $_GET['ve'] ) ? substr( (string) preg_replace( '/\D/', '', (string) wp_unslash( $_GET['ve'] ) ), 0, 6 ) : '';
	$dai    = isset( $_GET['dai'] ) ? sanitize_title( wp_unslash( $_GET['dai'] ) ) : 'auto';
	$date   = isset( $_GET['ngay'] ) ? sanitize_text_field( wp_unslash( $_GET['ngay'] ) ) : '';
	$has    = '' !== $ticket || isset( $_GET['ngay'] );
	$auto   = 'auto' === $dai || ! ( 'mb' === $dai || ( dvs_province( $dai ) && 'mb' !== dvs_province( $dai )['region'] ) );
	$all    = $auto && 5 !== strlen( $ticket );
	$range  = $auto && '' !== $ticket && ! dvs_valid_date( $date );
	$picked = dvs_valid_date( $date ) ? $date : '';
	$dai    = $auto ? 'mb' : $dai;
	$region = 'mb' === $dai ? 'mb' : dvs_province( $dai )['region'];
	$draws  = array_values( array_filter( 'mb' === $dai ? dvs_region_draws( 'mb' ) : dvs_province_draws( $dai ), 'dvs_draw_complete' ) );
	if ( ! dvs_valid_date( $date ) ) {
		$latest = $all ? array_values( array_filter( dvs_region_draws( 'mn' ), 'dvs_draw_complete' ) ) : $draws;
		$date   = (string) ( $latest[0]['d'] ?? dvs_today() );
	}
	$name   = 'mb' === $dai ? 'XSMB' : dvs_province( $dai )['name'];
	$len    = 'mb' === $region ? 5 : 6;
	$base   = dvs_url( 'do-ve-so' );
	$column = static fn( array $draw ): array => 'mb' === $dai ? (array) reset( $draw['ps'] ) : (array) ( $draw['ps'][ $dai ] ?? array() );

	$scope = $range
		? ( 5 === strlen( $ticket ) ? 'XSMB 365 ngày' : 'tất cả đài 365 ngày' )
		: ( $all ? 'tất cả đài ngày ' . dvs_t_date( $date ) : $name . ' ngày ' . dvs_t_date( $date ) );
	$copy  = dvs_copy(
		'check',
		array(
			'ticket' => in_array( strlen( $ticket ), array( 5, 6 ), true ) ? $ticket : '',
			'scope'  => $scope,
		)
	);
	dvs_seo_from_copy(
		$copy,
		array(
			'canonical' => $base,
			'noindex'   => $has,
		)
	);
	$main  = dvs_breadcrumbs( array( array( 'Dò vé số', '' ) ) );
	$main .= dvs_page_head( $copy['h1'], $copy['lead'] );

	$main .= dvs_ticket_form( $ticket, $auto ? 'auto' : $dai, $picked );

	$bad_len = dvs_alert( 'Vé miền Nam, miền Trung có 6 chữ số, miền Bắc có 5 chữ số; số đã nhập có ' . strlen( $ticket ) . ' chữ số.' );
	if ( $range ) {
		$main .= in_array( strlen( $ticket ), array( 5, 6 ), true ) ? dvs_check_year( $ticket, $base ) : $bad_len;
	} elseif ( $all && '' !== $ticket ) {
		$main .= 6 === strlen( $ticket ) ? dvs_check_all_stations( $ticket, $date, $base ) : $bad_len;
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
			$main .= dvs_alert( 'Vé ' . esc_html( 'mb' === $region ? 'miền Bắc có 5 chữ số' : 'miền Nam, miền Trung có 6 chữ số' ) . '; số đã nhập có ' . strlen( $ticket ) . ' chữ số.' );
		} elseif ( empty( $col ) ) {
			$main .= dvs_alert( esc_html( $name ) . ' không mở thưởng ngày ' . esc_html( dvs_t_date( $date ) ) . '. Chọn ngày khác hoặc xem bảng 10 kỳ bên dưới.' );
		} else {
			$wins  = dvs_check_ticket( $ticket, $region, $col );
			$best  = dvs_ticket_best( $ticket, $col );
			$total = array_sum( array_column( $wins, 'value' ) );
			$main .= dvs_verdict(
				(bool) $wins,
				$ticket,
				$best[0],
				$wins ? 'Trúng ' . esc_html( $wins[0]['label'] ) : 'Không trúng thưởng',
				esc_html( $name . ' · ' . dvs_t_date_long( $date ) ),
				$best[0] ? 'Trùng ' . (int) $best[0] . ' số cuối với ' . esc_html( dvs_res_label( $best[1] ) ) . ' ' . esc_html( $best[2] ) : 'Không trùng số cuối nào',
				dvs_t_money( $total )
			);
			if ( count( $wins ) > 1 ) {
				$main .= '<div class="dvs-slab"><table class="dvs-chart"><tbody>';
				foreach ( $wins as $w ) {
					$main .= '<tr><th scope="row">' . esc_html( $w['label'] ) . '</th><td>Trùng ' . esc_html( $w['number'] ) . '</td><td class="dvs-can-money">' . esc_html( dvs_t_money( $w['value'] ) ) . '</td></tr>';
				}
				$main .= '</tbody></table></div>';
			}
			$main .= dvs_board(
				$draw,
				array(
					'single' => 'mb' === $dai ? '' : $dai,
					'loto'   => false,
					'heading' => 'h3',
				)
			);
			$main .= dvs_ticket_script( $ticket );
		}

		if ( strlen( $ticket ) === $len && $draws ) {
			$rows = '';
			foreach ( array_slice( $draws, 0, 10 ) as $d ) {
				$c     = $column( $d );
				$w     = dvs_check_ticket( $ticket, $region, $c );
				$b     = dvs_ticket_best( $ticket, $c );
				$url   = add_query_arg( array( 've' => $ticket, 'dai' => $dai, 'ngay' => $d['d'] ), $base );
				$rows .= '<tr' . ( $d['d'] === $date ? ' class="dvs-can-cur"' : '' ) . '>' . dvs_stat_date_cell( $d['d'] )
					. '<td>' . dvs_row_specials( array( dvs_column_special( $c ) ) ) . '</td>'
					. '<td>' . dvs_best_cell( $b ) . '</td>'
					. '<td>' . ( $w ? '<strong class="dvs-win">' . esc_html( $w[0]['label'] ) . '</strong>' : '<small>Không trúng</small>' ) . '</td>'
					. '<td class="dvs-can-money">' . ( $w ? esc_html( dvs_t_money( array_sum( array_column( $w, 'value' ) ) ) ) : '' ) . '</td>'
					. '<td><a href="' . esc_url( $url ) . '">Dò</a></td></tr>';
			}
			$main .= dvs_section( 'Vé ' . $ticket . ' với 10 kỳ gần nhất ' . $name ) . dvs_table( 'dvs-chart-rows dvs-chart-check', dvs_check_cols( 'Ngày' ), $rows );
		}
	}

	$tables = '';
	foreach ( array( 'mn' => array( 'Miền Nam, miền Trung', '6 chữ số' ), 'mb' => array( 'Miền Bắc', '5 chữ số' ) ) as $r => [ $label, $digits ] ) {
		$layout  = dvs_prize_layout( $r );
		$tables .= '<section class="dvs-slab"><h2 class="dvs-slab-hx">' . esc_html( $label ) . ' <small>' . esc_html( $digits ) . ' · vé 10.000đ</small></h2><table class="dvs-chart dvs-chart-prize">' . dvs_thead( array( 'Giải', 'SL', 'Trùng', 'Giá trị' ) ) . '<tbody>';
		foreach ( dvs_ticket_prizes( $r ) as $key => $p ) {
			$tables .= '<tr class="dvs-degree-' . esc_attr( $key ) . '"><th scope="row">' . esc_html( $p['label'] ) . '</th><td class="dvs-can-num">' . (int) ( $layout[ $key ] ?? 1 ) . '</td><td>' . (int) $p['digits'] . ' số cuối</td><td class="dvs-can-money">' . esc_html( dvs_t_money( $p['value'] ) ) . '</td></tr>';
		}
		if ( 'mb' === $r ) {
			$tables .= '<tr><th scope="row">Khuyến khích</th><td class="dvs-can-num">–</td><td>2 số cuối ĐB</td><td class="dvs-can-money">40.000đ</td></tr>';
		} else {
			$tables .= '<tr><th scope="row">Phụ đặc biệt</th><td class="dvs-can-num">9</td><td>Sai số đầu ĐB</td><td class="dvs-can-money">50.000.000đ</td></tr><tr><th scope="row">Khuyến khích</th><td class="dvs-can-num">45</td><td>Sai 1 số ĐB</td><td class="dvs-can-money">6.000.000đ</td></tr>';
		}
		$tables .= '</tbody></table></section>';
	}
	$main .= dvs_section( 'Cơ cấu giải thưởng' ) . '<div class="dvs-lattice-2">' . $tables . '</div>';
	return dvs_layout( $main );
}

function dvs_check_year( string $ticket, string $base ): string {
	$from    = dvs_date_shift( dvs_today(), -365 );
	$regions = 5 === strlen( $ticket ) ? array( 'mb' ) : array( 'mn', 'mt' );
	$wins    = array();
	$near    = array();
	$draws   = 0;
	foreach ( $regions as $r ) {
		foreach ( dvs_region_draws( $r ) as $draw ) {
			if ( $draw['d'] < $from ) {
				break;
			}
			if ( ! dvs_draw_complete( $draw ) ) {
				continue;
			}
			foreach ( $draw['ps'] as $slug => $col ) {
				$col = (array) $col;
				++$draws;
				$slug = 'mb' === $r ? 'mb' : (string) $slug;
				foreach ( dvs_check_ticket( $ticket, $r, $col ) as $w ) {
					$wins[] = $w + array(
						'd'    => (string) $draw['d'],
						'slug' => $slug,
						'r'    => $r,
					);
				}
				$b = dvs_ticket_best( $ticket, $col );
				if ( $b[0] >= 2 ) {
					$near[] = array( 'd' => (string) $draw['d'], 'slug' => $slug, 'r' => $r, 'best' => $b );
				}
			}
		}
	}
	if ( ! $draws ) {
		return dvs_alert( 'Chưa có dữ liệu để dò.' );
	}
	$name  = static fn( string $slug ): string => 'mb' === $slug ? 'XSMB' : ( dvs_province( $slug )['name'] ?? dvs_t_province( $slug ) );
	$link  = static fn( string $slug, string $d ): string => 'mb' === $slug ? dvs_url_region_date( 'mb', $d ) : dvs_url_province( $slug, $d );
	$more  = static fn( string $slug, string $d ): string => add_query_arg( array( 've' => $ticket, 'dai' => $slug, 'ngay' => $d ), $base );
	$scope = 'mb' === $regions[0] ? 'XSMB' : 'tất cả đài miền Nam, miền Trung';
	usort( $wins, static fn( $a, $b ) => array( $b['value'], $b['d'] ) <=> array( $a['value'], $a['d'] ) );
	usort( $near, static fn( $a, $b ) => array( $b['best'][0], $b['d'] ) <=> array( $a['best'][0], $a['d'] ) );
	$sum   = array_sum( array_column( $wins, 'value' ) );
	$top   = $wins[0] ?? null;
	$best  = $near[0]['best'] ?? array( 0, '', '' );

	$html = dvs_verdict(
		(bool) $top,
		$ticket,
		$top ? strlen( $ticket ) : (int) $best[0],
		$top ? 'Trúng ' . count( $wins ) . ' lần trong 365 ngày' : 'Không trúng trong 365 ngày qua',
		'Dò ' . esc_html( $scope ) . ' · ' . $draws . ' lượt mở thưởng từ ' . esc_html( dvs_t_date( $from ) ),
		$top
			? 'Cao nhất: ' . esc_html( $top['label'] . ' – ' . $name( $top['slug'] ) . ' ' . dvs_t_date( $top['d'] ) )
			: ( $best[0] ? 'Gần nhất: trùng ' . (int) $best[0] . ' số cuối với ' . esc_html( dvs_res_label( $best[1] ) . ' ' . $best[2] . ' (' . $name( $near[0]['slug'] ) . ' ' . dvs_t_date( $near[0]['d'] ) . ')' ) : 'Không trùng số cuối nào' ),
		dvs_t_money( $sum )
	);

	$cols = array( 'Ngày', 'Đài', 'Giải', 'Số', 'Thưởng', '<span class="screen-reader-text">Xem</span>' );
	$row  = static function ( array $x, string $label, string $num, string $money, bool $win ) use ( $name, $link, $more ): string {
		return '<tr' . ( $win ? ' class="dvs-can-cur"' : '' ) . '><td>' . esc_html( dvs_t_weekday( dvs_date_weekday( $x['d'] ), true ) . ' ' . dvs_t_date( $x['d'] ) ) . '</td>'
			. '<th scope="row"><a href="' . esc_url( $link( $x['slug'], $x['d'] ) ) . '">' . esc_html( $name( $x['slug'] ) ) . '</a></th>'
			. '<td>' . ( $win ? '<strong class="dvs-win">' . esc_html( $label ) . '</strong>' : '<small>' . esc_html( $label ) . '</small>' ) . '</td>'
			. '<td class="dvs-can-db">' . esc_html( $num ) . '</td><td class="dvs-can-money">' . esc_html( $money ) . '</td>'
			. '<td><a href="' . esc_url( $more( $x['slug'], $x['d'] ) ) . '">Chi tiết</a></td></tr>';
	};
	if ( $wins ) {
		$body = '';
		foreach ( $wins as $w ) {
			$body .= $row( $w, $w['label'], (string) $w['number'], dvs_t_money( $w['value'] ), true );
		}
		$html .= dvs_section( 'Các lần trúng của vé ' . $ticket ) . dvs_table( 'dvs-chart-rows dvs-chart-check', $cols, $body );
	}
	$near = array_slice( array_filter( $near, static fn( $x ) => ! $wins || $x['best'][0] >= 3 ), 0, 10 );
	if ( $near ) {
		$body = '';
		foreach ( $near as $x ) {
			$body .= $row( $x, 'Trùng ' . (int) $x['best'][0] . ' số – ' . dvs_res_label( $x['best'][1] ), $x['best'][2], '', false );
		}
		$html .= dvs_section( 'Các lần trùng gần nhất' ) . dvs_table( 'dvs-chart-rows dvs-chart-check', $cols, $body );
	}
	$html .= '<p class="dvs-footnote">Muốn dò một ngày hoặc một đài cụ thể, chọn ở ô Đài và Ngày mở thưởng phía trên.</p>';
	return $html . dvs_ticket_script( $ticket );
}

function dvs_check_all_stations( string $ticket, string $date, string $base ): string {
	$rows = array();
	foreach ( array( 'mn', 'mt' ) as $r ) {
		$draw = dvs_region_draw_on( $r, $date );
		if ( ! $draw || ! dvs_draw_complete( $draw ) ) {
			continue;
		}
		foreach ( $draw['ps'] as $slug => $col ) {
			$col    = (array) $col;
			$wins   = dvs_check_ticket( $ticket, $r, $col );
			$rows[] = array(
				'slug'  => (string) $slug,
				'r'     => $r,
				'col'   => $col,
				'wins'  => $wins,
				'total' => array_sum( array_column( $wins, 'value' ) ),
				'best'  => dvs_ticket_best( $ticket, $col ),
			);
		}
	}
	if ( empty( $rows ) ) {
		return dvs_alert( 'Chưa có kết quả miền Nam, miền Trung ngày ' . esc_html( dvs_t_date( $date ) ) . '. Chọn ngày khác để dò.' );
	}
	usort( $rows, static fn( $a, $b ) => array( $b['total'], $b['best'][0] ) <=> array( $a['total'], $a['best'][0] ) );
	$top   = $rows[0];
	$won   = array_filter( $rows, static fn( $x ) => $x['wins'] );
	$sum   = array_sum( array_column( $rows, 'total' ) );
	$name  = static fn( string $slug ): string => dvs_province( $slug )['name'] ?? dvs_t_province( $slug );
	$html  = dvs_verdict(
		(bool) $won,
		$ticket,
		$top['best'][0],
		$won ? 'Trúng ' . esc_html( $top['wins'][0]['label'] ) . ' – ' . esc_html( $name( $top['slug'] ) ) : 'Không trúng đài nào',
		'Tự nhận diện vé 6 số · ' . count( $rows ) . ' đài miền Nam, miền Trung · ' . esc_html( dvs_t_date_long( $date ) ),
		$won ? 'Trúng ở ' . count( $won ) . ' đài' : ( $top['best'][0] ? 'Gần nhất: trùng ' . (int) $top['best'][0] . ' số cuối với ' . esc_html( dvs_res_label( $top['best'][1] ) . ' ' . $top['best'][2] ) . ' (' . $name( $top['slug'] ) . ')' : 'Không trùng số cuối nào' ),
		dvs_t_money( $sum )
	);

	$body = '';
	foreach ( $rows as $x ) {
		$b     = $x['best'];
		$url   = add_query_arg( array( 've' => $ticket, 'dai' => $x['slug'], 'ngay' => $date ), $base );
		$body .= '<tr' . ( $x['wins'] ? ' class="dvs-can-cur"' : '' ) . '><th scope="row"><a href="' . esc_url( dvs_url_province( $x['slug'], $date ) ) . '">' . esc_html( $name( $x['slug'] ) ) . '</a><small>' . esc_html( dvs_t_code( $x['r'] ) ) . '</small></th>'
			. '<td>' . dvs_row_specials( array( dvs_column_special( $x['col'] ) ) ) . '</td>'
			. '<td>' . dvs_best_cell( $b ) . '</td>'
			. '<td>' . ( $x['wins'] ? '<strong class="dvs-win">' . esc_html( implode( ', ', array_column( $x['wins'], 'label' ) ) ) . '</strong>' : '<small>Không trúng</small>' ) . '</td>'
			. '<td class="dvs-can-money">' . ( $x['wins'] ? esc_html( dvs_t_money( $x['total'] ) ) : '' ) . '</td>'
			. '<td><a href="' . esc_url( $url ) . '">Chi tiết</a></td></tr>';
	}
	$html .= dvs_section( 'Vé ' . $ticket . ' với tất cả đài ngày ' . dvs_t_date( $date ) ) . dvs_table( 'dvs-chart-rows dvs-chart-check', dvs_check_cols( 'Đài' ), $body );
	return $html . dvs_ticket_script( $ticket );
}

function dvs_next_draw( array $days, string $region ): string {
	for ( $i = 0; $i < 8; $i++ ) {
		$d = dvs_date_shift( dvs_today(), $i );
		if ( in_array( dvs_date_weekday( $d ), $days, true ) && ( $i > 0 || 'after' !== dvs_region_phase( $region ) ) ) {
			return $d;
		}
	}
	return '';
}

function dvs_view_schedule(): string {
	$copy = dvs_copy( 'schedule' );
	dvs_seo_from_copy( $copy, array( 'canonical' => dvs_url( 'lich-mo-thuong' ) ) );
	$today   = dvs_today();
	$wd      = dvs_date_weekday( $today );
	$order   = array( 'mn', 'mt', 'mb' );
	$main    = dvs_breadcrumbs( array( array( 'Lịch mở thưởng', '' ) ) );
	$main   .= dvs_page_head( $copy['h1'], $copy['lead'] );
	$day_lbl = static fn( string $d ): string => $d === $today ? 'Hôm nay' : ( dvs_date_shift( $today, 1 ) === $d ? 'Ngày mai' : dvs_t_weekday( dvs_date_weekday( $d ), true ) . ' ' . dvs_t_date( $d, false ) );

	$main .= dvs_section( 'Hôm nay, ' . dvs_t_date_long( $today ) ) . '<div class="dvs-roster">';
	foreach ( $order as $r ) {
		$info  = dvs_regions()[ $r ];
		$main .= '<section class="dvs-roster-c dvs-roster-c-' . esc_attr( $r ) . '"><header><a href="' . esc_url( dvs_url_region( $r ) ) . '">' . esc_html( dvs_t_code( $r ) ) . '</a><time>' . esc_html( $info['start'] . ' – ' . $info['end'] ) . '</time></header>' . dvs_phase_label( $r ) . '<ul>';
		foreach ( dvs_schedule( $r, $wd ) as $slug ) {
			$p     = dvs_province( $slug );
			$main .= '<li><a href="' . esc_url( dvs_url_province( $slug ) ) . '">' . esc_html( $p['name'] ) . '</a><small>' . esc_html( $p['code'] ) . '</small></li>';
		}
		$main .= '</ul></section>';
	}
	$main .= '</div>';

	$cols = array( 'Thứ' );
	foreach ( $order as $r ) {
		$cols[] = esc_html( dvs_t_code( $r ) ) . ' <small>' . esc_html( dvs_regions()[ $r ]['start'] ) . '</small>';
	}
	$cols[] = 'Vietlott';
	$body   = '';
	foreach ( array_keys( dvs_weekdays() ) as $d ) {
		$body .= '<tr' . ( $d === $wd ? ' class="dvs-can-today"' : '' ) . '><th scope="row"><a href="' . esc_url( dvs_url_region_weekday( 'mn', $d ) ) . '">' . esc_html( dvs_t_weekday( $d ) ) . '</a>' . ( $d === $wd ? '<small>Hôm nay</small>' : '' ) . '</th>';
		foreach ( $order as $r ) {
			$links = array_map( static fn( $s ) => '<a href="' . esc_url( dvs_url_province( $s ) ) . '">' . esc_html( dvs_t_province( $s ) ) . '<small>' . esc_html( dvs_province( $s )['code'] ?? '' ) . '</small></a>', dvs_schedule( $r, $d ) );
			$body .= '<td>' . implode( '', $links ) . '</td>';
		}
		$games = array();
		foreach ( dvs_vl_games() as $game => $g ) {
			if ( in_array( $d, $g['days'], true ) ) {
				$games[] = '<a href="' . esc_url( dvs_url_vietlott( $game ) ) . '">' . esc_html( $g['name'] ) . ( isset( $g['times'] ) ? '<small>' . esc_html( implode( ', ', $g['times'] ) ) . '</small>' : '' ) . '</a>';
			}
		}
		$body .= '<td>' . implode( '', $games ) . '</td></tr>';
	}
	$main .= dvs_section( 'Lịch quay trong tuần' ) . dvs_table( 'dvs-chart-week', $cols, $body );

	$body = '';
	foreach ( $order as $r ) {
		$info  = dvs_regions()[ $r ];
		$slots = 0;
		foreach ( array_keys( dvs_weekdays() ) as $d ) {
			$slots += count( dvs_schedule( $r, $d ) );
		}
		$prizes = array_sum( dvs_prize_layout( $r ) );
		$db     = dvs_ticket_prizes( $r )['db']['value'];
		$next   = dvs_next_draw( array_keys( dvs_weekdays() ), $r );
		$body  .= '<tr><th scope="row"><a href="' . esc_url( dvs_url_region( $r ) ) . '">' . esc_html( dvs_t_code( $r ) ) . '</a><small>' . esc_html( dvs_t_region( $r, true ) ) . '</small></th><td>' . esc_html( $info['start'] . ' – ' . $info['end'] ) . '</td><td class="dvs-can-num">' . (int) $slots . '</td><td class="dvs-can-num">' . (int) $prizes . '</td><td>' . ( 'mb' === $r ? '5 số' : '6 số' ) . '</td><td class="dvs-can-money">' . esc_html( dvs_t_money( $db ) ) . '</td><td>' . esc_html( $day_lbl( $next ) ) . '</td></tr>';
	}
	$main .= dvs_section( 'Giờ quay và cơ cấu từng miền' ) . dvs_table( 'dvs-chart-rows', array( 'Miền', 'Giờ quay', 'Đài / tuần', 'Số giải', 'Vé', 'Giải đặc biệt', 'Kỳ tới' ), $body );

	foreach ( $order as $r ) {
		$body = '';
		foreach ( dvs_region_provinces( $r ) as $slug => $p ) {
			$next  = dvs_next_draw( $p['days'], $r );
			$body .= '<tr' . ( in_array( $wd, $p['days'], true ) ? ' class="dvs-can-today"' : '' ) . '><th scope="row"><a href="' . esc_url( dvs_url_province( $slug ) ) . '">' . esc_html( $p['name'] ) . '</a></th><td><span class="dvs-passcode">' . esc_html( $p['code'] ) . '</span></td><td>' . esc_html( dvs_t_weekdays( $p['days'] ) ) . '</td><td>' . esc_html( $day_lbl( $next ) ) . '</td><td class="dvs-acts"><a href="' . esc_url( dvs_url_province( $slug ) ) . '">Kết quả</a>' . ( 'mb' !== $r ? '<a href="' . esc_url( dvs_url_stats( 'lo-gan', $slug ) ) . '">Lô gan</a>' : '' ) . '</td></tr>';
		}
		$main .= dvs_section( 'Lịch quay từng đài ' . dvs_t_region( $r ) ) . dvs_table( 'dvs-chart-rows dvs-chart-sta', array( 'Đài', 'Mã', 'Ngày quay', 'Kỳ tới', 'Xem' ), $body );
	}

	$body = '';
	foreach ( dvs_vl_games() as $game => $g ) {
		$v     = dvs_vl_draws( $game, 1 )[0] ?? null;
		$next  = dvs_vl_next( $game );
		$body .= '<tr><th scope="row"><a href="' . esc_url( dvs_url_vietlott( $game ) ) . '">' . esc_html( $g['name'] ) . '</a></th><td>' . esc_html( dvs_vl_when( $game ) ) . '</td><td>' . esc_html( $next ? $day_lbl( wp_date( 'Y-m-d', $next, dvs_tz() ) ) . ' ' . wp_date( 'H:i', $next, dvs_tz() ) : '–' ) . '</td><td class="dvs-can-money">' . ( $v && '' !== $v['jackpot'] ? esc_html( dvs_t_money( $v['jackpot'] ) ) : '–' ) . '</td></tr>';
	}
	return dvs_layout( $main . dvs_section( 'Lịch quay Vietlott' ) . dvs_table( 'dvs-chart-rows', array( 'Trò chơi', 'Giờ quay', 'Kỳ tới', 'Jackpot hiện tại' ), $body ) );
}

function dvs_view_print(): string {
	$mien = isset( $_GET['mien'] ) ? sanitize_key( wp_unslash( $_GET['mien'] ) ) : 'all';
	$date = isset( $_GET['ngay'] ) ? sanitize_text_field( wp_unslash( $_GET['ngay'] ) ) : '';
	$loto = ! isset( $_GET['loto'] ) || '1' === $_GET['loto'];
	$mien = in_array( $mien, array( 'all', 'mb', 'mt', 'mn' ), true ) ? $mien : 'all';
	if ( ! dvs_valid_date( $date ) || $date > dvs_today() ) {
		$date = dvs_today();
		$done = false;
		foreach ( array( 'mn', 'mt', 'mb' ) as $r ) {
			$d    = dvs_region_draw_on( $r, $date );
			$done = $done || ( $d && dvs_draw_complete( $d ) );
		}
		$date = $done ? $date : dvs_date_shift( $date, -1 );
	}
	$copy = dvs_copy(
		'print',
		array(
			'date'  => $date,
			'scope' => 'all' === $mien ? '3 miền' : dvs_t_code( $mien ),
		)
	);
	dvs_seo_from_copy(
		$copy,
		array(
			'canonical' => dvs_url( 'in-ve-so' ),
			'noindex'   => isset( $_GET['ngay'] ) || isset( $_GET['mien'] ),
		)
	);
	$main  = dvs_breadcrumbs( array( array( 'In vé số', '' ) ) );
	$main .= dvs_page_head( $copy['h1'], $copy['lead'] );

	$form  = '<form class="dvs-fillin dvs-printbar" method="get" action="' . esc_url( dvs_url( 'in-ve-so' ) ) . '"><label><span>Miền</span><select name="mien">';
	foreach ( array( 'all' => 'Cả 3 miền', 'mn' => 'XSMN – Miền Nam', 'mt' => 'XSMT – Miền Trung', 'mb' => 'XSMB – Miền Bắc' ) as $k => $label ) {
		$form .= '<option value="' . esc_attr( $k ) . '"' . selected( $mien, $k, false ) . '>' . esc_html( $label ) . '</option>';
	}
	$form .= '</select></label><label><span>Ngày</span><input type="date" name="ngay" value="' . esc_attr( $date ) . '" min="' . esc_attr( dvs_min_date() ) . '" max="' . esc_attr( dvs_today() ) . '"></label>';
	$form .= '<label><span>Lô tô</span><select name="loto"><option value="1"' . selected( $loto, true, false ) . '>Kèm lô tô</option><option value="0"' . selected( $loto, false, false ) . '>Chỉ kết quả</option></select></label>';
	$form .= '<button class="dvs-press" type="submit">Xem bản in</button><button class="dvs-press dvs-press-red" type="button" data-dvs-print>In ngay</button></form>';
	$main .= $form;

	$boards = '';
	foreach ( 'all' === $mien ? array( 'mn', 'mt', 'mb' ) : array( $mien ) as $r ) {
		$d = dvs_region_draw_on( $r, $date );
		if ( $d ) {
			$boards .= dvs_board(
				$d,
				array(
					'link' => false,
					'loto' => $loto,
				)
			);
		}
	}
	$main .= '<article class="dvs-sheet' . ( 'all' === $mien ? ' dvs-sheet-all' : '' ) . '"><header class="dvs-sheet-hx"><span class="dvs-sheet-identity">' . dvs_logo( 34 ) . '</span><strong>Kết quả xổ số ' . esc_html( 'all' === $mien ? '3 miền' : dvs_t_region( $mien ) ) . '</strong><time>' . esc_html( dvs_t_date_long( $date ) ) . '</time></header>';
	$main .= '' !== $boards ? '<div class="dvs-sheet-b">' . $boards . '</div>' : dvs_empty( 'Không có kết quả ngày ' . dvs_t_date( $date ) . '.' );
	$main .= '<footer class="dvs-sheet-f"><span>' . esc_html( wp_parse_url( home_url(), PHP_URL_HOST ) ) . '</span><span>Bản in kết quả, chỉ dùng để dò. Kết quả chính thức theo công ty xổ số.</span></footer></article>';
	return dvs_layout( $main );
}

function dvs_dream_toggle( string $name, string $note ): string {
	return '<button type="button" class="dvs-oneiric-press" data-dvs-tip="' . esc_attr( $note ) . '" aria-label="' . esc_attr( 'Giải nghĩa ' . $name . ': ' . $note ) . '">!</button>';
}

function dvs_dream_q( string $name, array $nums ): string {
	return $name . ' ' . implode( ' ', array_map( static fn( $x ) => sprintf( '%02d', $x ), $nums ) );
}

function dvs_view_dream(): string {
	$copy = dvs_copy( 'dream' );
	dvs_seo_from_copy( $copy, array( 'canonical' => dvs_url( 'so-mo' ) ) );
	$main  = dvs_breadcrumbs( array( array( 'Sổ mơ', '' ) ) );
	$main .= dvs_page_head( $copy['h1'], $copy['lead'] );

	$book    = dvs_dream_book();
	$letters = array();
	foreach ( $book as [ $dream ] ) {
		$letters[ dvs_dream_letter( $dream ) ] = true;
	}
	$main .= '<div class="dvs-slab dvs-dreambar"><label class="dvs-dreamq"><span class="screen-reader-text">Tìm giấc mơ hoặc con số</span><input type="search" data-dvs-dream placeholder="Tìm giấc mơ hoặc con số, ví dụ: rắn, 32" autocomplete="off"></label><nav class="dvs-az" aria-label="Theo chữ cái">';
	foreach ( array_keys( $letters ) as $l ) {
		$main .= '<a href="#dvs-moveitem-' . esc_attr( strtolower( $l ) ) . '">' . esc_html( $l ) . '</a>';
	}
	$main .= '</nav><p class="dvs-dreamn" data-dvs-dream-count>' . count( $book ) . ' giấc mơ</p></div>';

	$main .= dvs_section( 'Bảng 36 con vật' ) . '<ol class="dvs-beasts">';
	foreach ( dvs_dream_animals() as $i => [ $name, $nums, $note ] ) {
		$main .= '<li data-dvs-dream-item data-q="' . esc_attr( dvs_dream_q( $name, $nums ) ) . '"><span class="dvs-beasts-i">' . (int) $i . '</span><b>' . esc_html( $name ) . '</b>' . dvs_dream_toggle( $name, $note ) . dvs_pair_chips( $nums ) . '</li>';
	}
	$main .= '</ol>';

	$main .= dvs_section( 'Giải mã giấc mơ' ) . '<div class="dvs-slab"><table class="dvs-chart dvs-chart-oneiric">' . dvs_thead( array( 'Giấc mơ', 'Con số', '<span class="screen-reader-text">Giải nghĩa</span>' ) );
	$cur   = '';
	foreach ( $book as [ $dream, $nums, $note ] ) {
		$l = dvs_dream_letter( $dream );
		if ( $l !== $cur ) {
			$main .= ( '' !== $cur ? '</tbody>' : '' ) . '<tbody id="dvs-moveitem-' . esc_attr( strtolower( $l ) ) . '" data-dvs-dream-group><tr class="dvs-oneiric-l"><th colspan="3">' . esc_html( $l ) . '</th></tr>';
			$cur   = $l;
		}
		$main .= '<tr data-dvs-dream-item data-q="' . esc_attr( dvs_dream_q( $dream, $nums ) ) . '"><th scope="row">' . esc_html( $dream ) . '</th><td>' . dvs_pair_chips( $nums ) . '</td><td class="dvs-oneiric-t">' . dvs_dream_toggle( $dream, $note ) . '</td></tr>';
	}
	$main .= '</tbody></table><p class="dvs-vacant" data-dvs-dream-none hidden>Không tìm thấy giấc mơ phù hợp.</p></div>';
	return dvs_layout( $main );
}

function dvs_view_404(): string {
	global $wp_query;
	$wp_query->set_404();
	status_header( 404 );
	$copy = dvs_copy( '404' );
	dvs_seo_set(
		array(
			'title'   => $copy['title'],
			'noindex' => true,
		)
	);
	return dvs_layout( dvs_page_head( $copy['h1'] ) . dvs_empty( 'Trang không tồn tại hoặc chưa có dữ liệu.', '<p><a class="dvs-press" href="' . esc_url( dvs_url() ) . '">Về trang chủ</a></p>' ) );
}
