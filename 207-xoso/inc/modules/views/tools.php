<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

function xs_ticket_digits( string $ticket, int $matched ): string {
	$html = '<span class="xs-dgs" aria-label="' . esc_attr( $ticket ) . '">';
	$len  = strlen( $ticket );
	for ( $i = 0; $i < $len; $i++ ) {
		$html .= '<span class="xs-dg' . ( $i >= $len - $matched ? ' xs-is-m' : '' ) . '">' . esc_html( $ticket[ $i ] ) . '</span>';
	}
	return $html . '</span>';
}

function xs_ticket_best( string $ticket, array $col ): array {
	$best = array( 0, '', '' );
	foreach ( $col as $prize => $nums ) {
		foreach ( (array) $nums as $num ) {
			$m = xs_tail_match( $ticket, (string) $num );
			if ( $m > $best[0] ) {
				$best = array( $m, (string) $prize, (string) $num );
			}
		}
	}
	return $best;
}

function xs_verdict( bool $win, string $ticket, int $matched, string $title, string $sub, string $note, string $money ): string {
	return '<section class="xs-verdict ' . ( $win ? 'xs-is-win' : 'xs-is-lose' ) . '">' . xs_ticket_digits( $ticket, $matched )
		. '<div class="xs-verdict-t"><strong>' . $title . '</strong><span>' . $sub . '</span><span>' . $note . '</span></div>'
		. ( $win ? '<b class="xs-verdict-m">' . esc_html( $money ) . '</b>' : '' ) . '</section>';
}

function xs_best_cell( array $b ): string {
	return $b[0] ? '<span class="xs-m' . (int) $b[0] . '">' . (int) $b[0] . ' số</span> <small>' . esc_html( xs_res_label( $b[1] ) . ' ' . $b[2] ) . '</small>' : '<small>–</small>';
}

function xs_ticket_script( string $ticket ): string {
	return '<script type="application/json" id="xs-ticket-data">' . wp_json_encode( $ticket ) . '</script>';
}

function xs_check_cols( string $first ): array {
	return array( $first, 'Đặc biệt', 'Trùng nhiều nhất', 'Kết quả', 'Thưởng', '<span class="screen-reader-text">Xem</span>' );
}

function xs_ticket_form( string $ticket = '', string $dai = 'auto', string $picked = '' ): string {
	$form  = '<form class="xs-ticket" method="get" action="' . esc_url( xs_url( 'do-ve-so' ) ) . '">';
	$form .= '<div class="xs-ticket-stub"><span class="xs-ticket-k">Vé số kiến thiết</span><label class="xs-ticket-num"><span class="screen-reader-text">Số vé</span><input name="ve" inputmode="numeric" pattern="\d{5,6}" maxlength="6" autocomplete="off" placeholder="000000" value="' . esc_attr( $ticket ) . '" required></label><span class="xs-ticket-s">Chỉ cần nhập số vé: tự dò tất cả đài trong 365 ngày</span></div>';
	$form .= '<div class="xs-ticket-opts xs-form"><label><span>Đài <small>(không bắt buộc)</small></span><select name="dai"><option value="auto"' . selected( $dai, 'auto', false ) . '>Tất cả đài (tự nhận diện)</option><option value="mb"' . selected( $dai, 'mb', false ) . '>XSMB – Miền Bắc</option>';
	foreach ( array( 'mn', 'mt' ) as $r ) {
		$form .= '<optgroup label="' . esc_attr( 'Đài ' . xs_t_region( $r ) ) . '">';
		foreach ( xs_region_provinces( $r ) as $slug => $p ) {
			$form .= '<option value="' . esc_attr( $slug ) . '"' . selected( $dai, $slug, false ) . '>' . esc_html( $p['name'] ) . '</option>';
		}
		$form .= '</optgroup>';
	}
	$form .= '</select></label><label><span>Ngày <small>(không bắt buộc)</small></span><input type="date" name="ngay" value="' . esc_attr( $picked ) . '" min="' . esc_attr( xs_min_date() ) . '" max="' . esc_attr( xs_today() ) . '"></label>';
	$form .= '<button class="xs-btn xs-btn-red" type="submit">Dò vé</button></div></form>';

	$wd    = xs_date_weekday( xs_today() );
	$quick = array(
		'auto' => 'Tất cả đài',
		'mb'   => 'XSMB',
	);
	foreach ( array( 'mn', 'mt' ) as $r ) {
		foreach ( xs_schedule( $r, $wd ) as $slug ) {
			$quick[ $slug ] = xs_t_province( $slug, true );
		}
	}
	$form .= '<nav class="xs-quick" aria-label="Đài quay hôm nay"><span>Hôm nay</span>';
	foreach ( $quick as $slug => $label ) {
		$args  = array_filter( array( 'dai' => $slug, 've' => $ticket ) );
		$form .= '<a href="' . esc_url( add_query_arg( $args, xs_url( 'do-ve-so' ) ) ) . '"' . ( $dai === $slug ? ' aria-current="true"' : '' ) . '>' . esc_html( $label ) . '</a>';
	}
	return '<div class="xs-card xs-card-ticket">' . $form . '</nav></div>';
}

function xs_view_check(): string {
	$ticket = isset( $_GET['ve'] ) ? substr( (string) preg_replace( '/\D/', '', (string) wp_unslash( $_GET['ve'] ) ), 0, 6 ) : '';
	$dai    = isset( $_GET['dai'] ) ? sanitize_title( wp_unslash( $_GET['dai'] ) ) : 'auto';
	$date   = isset( $_GET['ngay'] ) ? sanitize_text_field( wp_unslash( $_GET['ngay'] ) ) : '';
	$has    = '' !== $ticket || isset( $_GET['ngay'] );
	$auto   = 'auto' === $dai || ! ( 'mb' === $dai || ( xs_province( $dai ) && 'mb' !== xs_province( $dai )['region'] ) );
	$all    = $auto && 5 !== strlen( $ticket );
	$range  = $auto && '' !== $ticket && ! xs_valid_date( $date );
	$picked = xs_valid_date( $date ) ? $date : '';
	$dai    = $auto ? 'mb' : $dai;
	$region = 'mb' === $dai ? 'mb' : xs_province( $dai )['region'];
	$draws  = array_values( array_filter( 'mb' === $dai ? xs_region_draws( 'mb' ) : xs_province_draws( $dai ), 'xs_draw_complete' ) );
	if ( ! xs_valid_date( $date ) ) {
		$latest = $all ? array_values( array_filter( xs_region_draws( 'mn' ), 'xs_draw_complete' ) ) : $draws;
		$date   = (string) ( $latest[0]['d'] ?? xs_today() );
	}
	$name   = 'mb' === $dai ? 'XSMB' : xs_province( $dai )['name'];
	$len    = 'mb' === $region ? 5 : 6;
	$base   = xs_url( 'do-ve-so' );
	$column = static fn( array $draw ): array => 'mb' === $dai ? (array) reset( $draw['ps'] ) : (array) ( $draw['ps'][ $dai ] ?? array() );

	$scope = $range
		? ( 5 === strlen( $ticket ) ? 'XSMB 365 ngày' : 'tất cả đài 365 ngày' )
		: ( $all ? 'tất cả đài ngày ' . xs_t_date( $date ) : $name . ' ngày ' . xs_t_date( $date ) );
	$copy  = xs_copy(
		'check',
		array(
			'ticket' => in_array( strlen( $ticket ), array( 5, 6 ), true ) ? $ticket : '',
			'scope'  => $scope,
		)
	);
	xs_seo_from_copy(
		$copy,
		array(
			'canonical' => $base,
			'noindex'   => $has,
		)
	);
	$main  = xs_breadcrumbs( array( array( 'Dò vé số', '' ) ) );
	$main .= xs_page_head( $copy['h1'], $copy['lead'] );

	$main .= xs_ticket_form( $ticket, $auto ? 'auto' : $dai, $picked );

	$bad_len = xs_alert( 'Vé miền Nam, miền Trung có 6 chữ số, miền Bắc có 5 chữ số; số đã nhập có ' . strlen( $ticket ) . ' chữ số.' );
	if ( $range ) {
		$main .= in_array( strlen( $ticket ), array( 5, 6 ), true ) ? xs_check_year( $ticket, $base ) : $bad_len;
	} elseif ( $all && '' !== $ticket ) {
		$main .= 6 === strlen( $ticket ) ? xs_check_all_stations( $ticket, $date, $base ) : $bad_len;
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
			$main .= xs_alert( 'Vé ' . esc_html( 'mb' === $region ? 'miền Bắc có 5 chữ số' : 'miền Nam, miền Trung có 6 chữ số' ) . '; số đã nhập có ' . strlen( $ticket ) . ' chữ số.' );
		} elseif ( empty( $col ) ) {
			$main .= xs_alert( esc_html( $name ) . ' không mở thưởng ngày ' . esc_html( xs_t_date( $date ) ) . '. Chọn ngày khác hoặc xem bảng 10 kỳ bên dưới.' );
		} else {
			$wins  = xs_check_ticket( $ticket, $region, $col );
			$best  = xs_ticket_best( $ticket, $col );
			$total = array_sum( array_column( $wins, 'value' ) );
			$main .= xs_verdict(
				(bool) $wins,
				$ticket,
				$best[0],
				$wins ? 'Trúng ' . esc_html( $wins[0]['label'] ) : 'Không trúng thưởng',
				esc_html( $name . ' · ' . xs_t_date_long( $date ) ),
				$best[0] ? 'Trùng ' . (int) $best[0] . ' số cuối với ' . esc_html( xs_res_label( $best[1] ) ) . ' ' . esc_html( $best[2] ) : 'Không trùng số cuối nào',
				xs_t_money( $total )
			);
			if ( count( $wins ) > 1 ) {
				$main .= '<div class="xs-card"><table class="xs-tbl"><tbody>';
				foreach ( $wins as $w ) {
					$main .= '<tr><th scope="row">' . esc_html( $w['label'] ) . '</th><td>Trùng ' . esc_html( $w['number'] ) . '</td><td class="xs-is-money">' . esc_html( xs_t_money( $w['value'] ) ) . '</td></tr>';
				}
				$main .= '</tbody></table></div>';
			}
			$main .= xs_board(
				$draw,
				array(
					'single' => 'mb' === $dai ? '' : $dai,
					'loto'   => false,
					'heading' => 'h3',
				)
			);
			$main .= xs_ticket_script( $ticket );
		}

		if ( strlen( $ticket ) === $len && $draws ) {
			$rows = '';
			foreach ( array_slice( $draws, 0, 10 ) as $d ) {
				$c     = $column( $d );
				$w     = xs_check_ticket( $ticket, $region, $c );
				$b     = xs_ticket_best( $ticket, $c );
				$url   = add_query_arg( array( 've' => $ticket, 'dai' => $dai, 'ngay' => $d['d'] ), $base );
				$rows .= '<tr' . ( $d['d'] === $date ? ' class="xs-is-cur"' : '' ) . '>' . xs_stat_date_cell( $d['d'] )
					. '<td>' . xs_row_specials( array( xs_column_special( $c ) ) ) . '</td>'
					. '<td>' . xs_best_cell( $b ) . '</td>'
					. '<td>' . ( $w ? '<strong class="xs-win">' . esc_html( $w[0]['label'] ) . '</strong>' : '<small>Không trúng</small>' ) . '</td>'
					. '<td class="xs-is-money">' . ( $w ? esc_html( xs_t_money( array_sum( array_column( $w, 'value' ) ) ) ) : '' ) . '</td>'
					. '<td><a href="' . esc_url( $url ) . '">Dò</a></td></tr>';
			}
			$main .= xs_section( 'Vé ' . $ticket . ' với 10 kỳ gần nhất ' . $name ) . xs_table( 'xs-tbl-rows xs-tbl-check', xs_check_cols( 'Ngày' ), $rows );
		}
	}

	$tables = '';
	foreach ( array( 'mn' => array( 'Miền Nam, miền Trung', '6 chữ số' ), 'mb' => array( 'Miền Bắc', '5 chữ số' ) ) as $r => [ $label, $digits ] ) {
		$layout  = xs_prize_layout( $r );
		$tables .= '<section class="xs-card"><h2 class="xs-card-h">' . esc_html( $label ) . ' <small>' . esc_html( $digits ) . ' · vé 10.000đ</small></h2><table class="xs-tbl xs-tbl-prize">' . xs_thead( array( 'Giải', 'SL', 'Trùng', 'Giá trị' ) ) . '<tbody>';
		foreach ( xs_ticket_prizes( $r ) as $key => $p ) {
			$tables .= '<tr class="xs-r-' . esc_attr( $key ) . '"><th scope="row">' . esc_html( $p['label'] ) . '</th><td class="xs-is-num">' . (int) ( $layout[ $key ] ?? 1 ) . '</td><td>' . (int) $p['digits'] . ' số cuối</td><td class="xs-is-money">' . esc_html( xs_t_money( $p['value'] ) ) . '</td></tr>';
		}
		if ( 'mb' === $r ) {
			$tables .= '<tr><th scope="row">Khuyến khích</th><td class="xs-is-num">–</td><td>2 số cuối ĐB</td><td class="xs-is-money">40.000đ</td></tr>';
		} else {
			$tables .= '<tr><th scope="row">Phụ đặc biệt</th><td class="xs-is-num">9</td><td>Sai số đầu ĐB</td><td class="xs-is-money">50.000.000đ</td></tr><tr><th scope="row">Khuyến khích</th><td class="xs-is-num">45</td><td>Sai 1 số ĐB</td><td class="xs-is-money">6.000.000đ</td></tr>';
		}
		$tables .= '</tbody></table></section>';
	}
	$main .= xs_section( 'Cơ cấu giải thưởng' ) . '<div class="xs-grid-2">' . $tables . '</div>';
	return xs_layout( $main );
}

function xs_check_year( string $ticket, string $base ): string {
	$from    = xs_date_shift( xs_today(), -365 );
	$regions = 5 === strlen( $ticket ) ? array( 'mb' ) : array( 'mn', 'mt' );
	$wins    = array();
	$near    = array();
	$draws   = 0;
	foreach ( $regions as $r ) {
		foreach ( xs_region_draws( $r ) as $draw ) {
			if ( $draw['d'] < $from ) {
				break;
			}
			if ( ! xs_draw_complete( $draw ) ) {
				continue;
			}
			foreach ( $draw['ps'] as $slug => $col ) {
				$col = (array) $col;
				++$draws;
				$slug = 'mb' === $r ? 'mb' : (string) $slug;
				foreach ( xs_check_ticket( $ticket, $r, $col ) as $w ) {
					$wins[] = $w + array(
						'd'    => (string) $draw['d'],
						'slug' => $slug,
						'r'    => $r,
					);
				}
				$b = xs_ticket_best( $ticket, $col );
				if ( $b[0] >= 2 ) {
					$near[] = array( 'd' => (string) $draw['d'], 'slug' => $slug, 'r' => $r, 'best' => $b );
				}
			}
		}
	}
	if ( ! $draws ) {
		return xs_alert( 'Chưa có dữ liệu để dò.' );
	}
	$name  = static fn( string $slug ): string => 'mb' === $slug ? 'XSMB' : ( xs_province( $slug )['name'] ?? xs_t_province( $slug ) );
	$link  = static fn( string $slug, string $d ): string => 'mb' === $slug ? xs_url_region_date( 'mb', $d ) : xs_url_province( $slug, $d );
	$more  = static fn( string $slug, string $d ): string => add_query_arg( array( 've' => $ticket, 'dai' => $slug, 'ngay' => $d ), $base );
	$scope = 'mb' === $regions[0] ? 'XSMB' : 'tất cả đài miền Nam, miền Trung';
	usort( $wins, static fn( $a, $b ) => array( $b['value'], $b['d'] ) <=> array( $a['value'], $a['d'] ) );
	usort( $near, static fn( $a, $b ) => array( $b['best'][0], $b['d'] ) <=> array( $a['best'][0], $a['d'] ) );
	$sum   = array_sum( array_column( $wins, 'value' ) );
	$top   = $wins[0] ?? null;
	$best  = $near[0]['best'] ?? array( 0, '', '' );

	$html = xs_verdict(
		(bool) $top,
		$ticket,
		$top ? strlen( $ticket ) : (int) $best[0],
		$top ? 'Trúng ' . count( $wins ) . ' lần trong 365 ngày' : 'Không trúng trong 365 ngày qua',
		'Dò ' . esc_html( $scope ) . ' · ' . $draws . ' lượt mở thưởng từ ' . esc_html( xs_t_date( $from ) ),
		$top
			? 'Cao nhất: ' . esc_html( $top['label'] . ' – ' . $name( $top['slug'] ) . ' ' . xs_t_date( $top['d'] ) )
			: ( $best[0] ? 'Gần nhất: trùng ' . (int) $best[0] . ' số cuối với ' . esc_html( xs_res_label( $best[1] ) . ' ' . $best[2] . ' (' . $name( $near[0]['slug'] ) . ' ' . xs_t_date( $near[0]['d'] ) . ')' ) : 'Không trùng số cuối nào' ),
		xs_t_money( $sum )
	);

	$cols = array( 'Ngày', 'Đài', 'Giải', 'Số', 'Thưởng', '<span class="screen-reader-text">Xem</span>' );
	$row  = static function ( array $x, string $label, string $num, string $money, bool $win ) use ( $name, $link, $more ): string {
		return '<tr' . ( $win ? ' class="xs-is-cur"' : '' ) . '><td>' . esc_html( xs_t_weekday( xs_date_weekday( $x['d'] ), true ) . ' ' . xs_t_date( $x['d'] ) ) . '</td>'
			. '<th scope="row"><a href="' . esc_url( $link( $x['slug'], $x['d'] ) ) . '">' . esc_html( $name( $x['slug'] ) ) . '</a></th>'
			. '<td>' . ( $win ? '<strong class="xs-win">' . esc_html( $label ) . '</strong>' : '<small>' . esc_html( $label ) . '</small>' ) . '</td>'
			. '<td class="xs-is-db">' . esc_html( $num ) . '</td><td class="xs-is-money">' . esc_html( $money ) . '</td>'
			. '<td><a href="' . esc_url( $more( $x['slug'], $x['d'] ) ) . '">Chi tiết</a></td></tr>';
	};
	if ( $wins ) {
		$body = '';
		foreach ( $wins as $w ) {
			$body .= $row( $w, $w['label'], (string) $w['number'], xs_t_money( $w['value'] ), true );
		}
		$html .= xs_section( 'Các lần trúng của vé ' . $ticket ) . xs_table( 'xs-tbl-rows xs-tbl-check', $cols, $body );
	}
	$near = array_slice( array_filter( $near, static fn( $x ) => ! $wins || $x['best'][0] >= 3 ), 0, 10 );
	if ( $near ) {
		$body = '';
		foreach ( $near as $x ) {
			$body .= $row( $x, 'Trùng ' . (int) $x['best'][0] . ' số – ' . xs_res_label( $x['best'][1] ), $x['best'][2], '', false );
		}
		$html .= xs_section( 'Các lần trùng gần nhất' ) . xs_table( 'xs-tbl-rows xs-tbl-check', $cols, $body );
	}
	$html .= '<p class="xs-note">Muốn dò một ngày hoặc một đài cụ thể, chọn ở ô Đài và Ngày mở thưởng phía trên.</p>';
	return $html . xs_ticket_script( $ticket );
}

function xs_check_all_stations( string $ticket, string $date, string $base ): string {
	$rows = array();
	foreach ( array( 'mn', 'mt' ) as $r ) {
		$draw = xs_region_draw_on( $r, $date );
		if ( ! $draw || ! xs_draw_complete( $draw ) ) {
			continue;
		}
		foreach ( $draw['ps'] as $slug => $col ) {
			$col    = (array) $col;
			$wins   = xs_check_ticket( $ticket, $r, $col );
			$rows[] = array(
				'slug'  => (string) $slug,
				'r'     => $r,
				'col'   => $col,
				'wins'  => $wins,
				'total' => array_sum( array_column( $wins, 'value' ) ),
				'best'  => xs_ticket_best( $ticket, $col ),
			);
		}
	}
	if ( empty( $rows ) ) {
		return xs_alert( 'Chưa có kết quả miền Nam, miền Trung ngày ' . esc_html( xs_t_date( $date ) ) . '. Chọn ngày khác để dò.' );
	}
	usort( $rows, static fn( $a, $b ) => array( $b['total'], $b['best'][0] ) <=> array( $a['total'], $a['best'][0] ) );
	$top   = $rows[0];
	$won   = array_filter( $rows, static fn( $x ) => $x['wins'] );
	$sum   = array_sum( array_column( $rows, 'total' ) );
	$name  = static fn( string $slug ): string => xs_province( $slug )['name'] ?? xs_t_province( $slug );
	$html  = xs_verdict(
		(bool) $won,
		$ticket,
		$top['best'][0],
		$won ? 'Trúng ' . esc_html( $top['wins'][0]['label'] ) . ' – ' . esc_html( $name( $top['slug'] ) ) : 'Không trúng đài nào',
		'Tự nhận diện vé 6 số · ' . count( $rows ) . ' đài miền Nam, miền Trung · ' . esc_html( xs_t_date_long( $date ) ),
		$won ? 'Trúng ở ' . count( $won ) . ' đài' : ( $top['best'][0] ? 'Gần nhất: trùng ' . (int) $top['best'][0] . ' số cuối với ' . esc_html( xs_res_label( $top['best'][1] ) . ' ' . $top['best'][2] ) . ' (' . $name( $top['slug'] ) . ')' : 'Không trùng số cuối nào' ),
		xs_t_money( $sum )
	);

	$body = '';
	foreach ( $rows as $x ) {
		$b     = $x['best'];
		$url   = add_query_arg( array( 've' => $ticket, 'dai' => $x['slug'], 'ngay' => $date ), $base );
		$body .= '<tr' . ( $x['wins'] ? ' class="xs-is-cur"' : '' ) . '><th scope="row"><a href="' . esc_url( xs_url_province( $x['slug'], $date ) ) . '">' . esc_html( $name( $x['slug'] ) ) . '</a><small>' . esc_html( xs_t_code( $x['r'] ) ) . '</small></th>'
			. '<td>' . xs_row_specials( array( xs_column_special( $x['col'] ) ) ) . '</td>'
			. '<td>' . xs_best_cell( $b ) . '</td>'
			. '<td>' . ( $x['wins'] ? '<strong class="xs-win">' . esc_html( implode( ', ', array_column( $x['wins'], 'label' ) ) ) . '</strong>' : '<small>Không trúng</small>' ) . '</td>'
			. '<td class="xs-is-money">' . ( $x['wins'] ? esc_html( xs_t_money( $x['total'] ) ) : '' ) . '</td>'
			. '<td><a href="' . esc_url( $url ) . '">Chi tiết</a></td></tr>';
	}
	$html .= xs_section( 'Vé ' . $ticket . ' với tất cả đài ngày ' . xs_t_date( $date ) ) . xs_table( 'xs-tbl-rows xs-tbl-check', xs_check_cols( 'Đài' ), $body );
	return $html . xs_ticket_script( $ticket );
}

function xs_next_draw( array $days, string $region ): string {
	for ( $i = 0; $i < 8; $i++ ) {
		$d = xs_date_shift( xs_today(), $i );
		if ( in_array( xs_date_weekday( $d ), $days, true ) && ( $i > 0 || 'after' !== xs_region_phase( $region ) ) ) {
			return $d;
		}
	}
	return '';
}

function xs_view_schedule(): string {
	$copy = xs_copy( 'schedule' );
	xs_seo_from_copy( $copy, array( 'canonical' => xs_url( 'lich-mo-thuong' ) ) );
	$today   = xs_today();
	$wd      = xs_date_weekday( $today );
	$order   = array( 'mn', 'mt', 'mb' );
	$main    = xs_breadcrumbs( array( array( 'Lịch mở thưởng', '' ) ) );
	$main   .= xs_page_head( $copy['h1'], $copy['lead'] );
	$day_lbl = static fn( string $d ): string => $d === $today ? 'Hôm nay' : ( xs_date_shift( $today, 1 ) === $d ? 'Ngày mai' : xs_t_weekday( xs_date_weekday( $d ), true ) . ' ' . xs_t_date( $d, false ) );

	$main .= xs_section( 'Hôm nay, ' . xs_t_date_long( $today ) ) . '<div class="xs-sched">';
	foreach ( $order as $r ) {
		$info  = xs_regions()[ $r ];
		$main .= '<section class="xs-sched-c xs-sched-c-' . esc_attr( $r ) . '"><header><a href="' . esc_url( xs_url_region( $r ) ) . '">' . esc_html( xs_t_code( $r ) ) . '</a><time>' . esc_html( $info['start'] . ' – ' . $info['end'] ) . '</time></header>' . xs_phase_label( $r ) . '<ul>';
		foreach ( xs_schedule( $r, $wd ) as $slug ) {
			$p     = xs_province( $slug );
			$main .= '<li><a href="' . esc_url( xs_url_province( $slug ) ) . '">' . esc_html( $p['name'] ) . '</a><small>' . esc_html( $p['code'] ) . '</small></li>';
		}
		$main .= '</ul></section>';
	}
	$main .= '</div>';

	$cols = array( 'Thứ' );
	foreach ( $order as $r ) {
		$cols[] = esc_html( xs_t_code( $r ) ) . ' <small>' . esc_html( xs_regions()[ $r ]['start'] ) . '</small>';
	}
	$cols[] = 'Vietlott';
	$body   = '';
	foreach ( array_keys( xs_weekdays() ) as $d ) {
		$body .= '<tr' . ( $d === $wd ? ' class="xs-is-today"' : '' ) . '><th scope="row"><a href="' . esc_url( xs_url_region_weekday( 'mn', $d ) ) . '">' . esc_html( xs_t_weekday( $d ) ) . '</a>' . ( $d === $wd ? '<small>Hôm nay</small>' : '' ) . '</th>';
		foreach ( $order as $r ) {
			$links = array_map( static fn( $s ) => '<a href="' . esc_url( xs_url_province( $s ) ) . '">' . esc_html( xs_t_province( $s ) ) . '<small>' . esc_html( xs_province( $s )['code'] ?? '' ) . '</small></a>', xs_schedule( $r, $d ) );
			$body .= '<td>' . implode( '', $links ) . '</td>';
		}
		$games = array();
		foreach ( xs_vl_games() as $game => $g ) {
			if ( in_array( $d, $g['days'], true ) ) {
				$games[] = '<a href="' . esc_url( xs_url_vietlott( $game ) ) . '">' . esc_html( $g['name'] ) . ( isset( $g['times'] ) ? '<small>' . esc_html( implode( ', ', $g['times'] ) ) . '</small>' : '' ) . '</a>';
			}
		}
		$body .= '<td>' . implode( '', $games ) . '</td></tr>';
	}
	$main .= xs_section( 'Lịch quay trong tuần' ) . xs_table( 'xs-tbl-week', $cols, $body );

	$body = '';
	foreach ( $order as $r ) {
		$info  = xs_regions()[ $r ];
		$slots = 0;
		foreach ( array_keys( xs_weekdays() ) as $d ) {
			$slots += count( xs_schedule( $r, $d ) );
		}
		$prizes = array_sum( xs_prize_layout( $r ) );
		$db     = xs_ticket_prizes( $r )['db']['value'];
		$next   = xs_next_draw( array_keys( xs_weekdays() ), $r );
		$body  .= '<tr><th scope="row"><a href="' . esc_url( xs_url_region( $r ) ) . '">' . esc_html( xs_t_code( $r ) ) . '</a><small>' . esc_html( xs_t_region( $r, true ) ) . '</small></th><td>' . esc_html( $info['start'] . ' – ' . $info['end'] ) . '</td><td class="xs-is-num">' . (int) $slots . '</td><td class="xs-is-num">' . (int) $prizes . '</td><td>' . ( 'mb' === $r ? '5 số' : '6 số' ) . '</td><td class="xs-is-money">' . esc_html( xs_t_money( $db ) ) . '</td><td>' . esc_html( $day_lbl( $next ) ) . '</td></tr>';
	}
	$main .= xs_section( 'Giờ quay và cơ cấu từng miền' ) . xs_table( 'xs-tbl-rows', array( 'Miền', 'Giờ quay', 'Đài / tuần', 'Số giải', 'Vé', 'Giải đặc biệt', 'Kỳ tới' ), $body );

	foreach ( $order as $r ) {
		$body = '';
		foreach ( xs_region_provinces( $r ) as $slug => $p ) {
			$next  = xs_next_draw( $p['days'], $r );
			$body .= '<tr' . ( in_array( $wd, $p['days'], true ) ? ' class="xs-is-today"' : '' ) . '><th scope="row"><a href="' . esc_url( xs_url_province( $slug ) ) . '">' . esc_html( $p['name'] ) . '</a></th><td><span class="xs-code">' . esc_html( $p['code'] ) . '</span></td><td>' . esc_html( xs_t_weekdays( $p['days'] ) ) . '</td><td>' . esc_html( $day_lbl( $next ) ) . '</td><td class="xs-acts"><a href="' . esc_url( xs_url_province( $slug ) ) . '">Kết quả</a>' . ( 'mb' !== $r ? '<a href="' . esc_url( xs_url_stats( 'lo-gan', $slug ) ) . '">Lô gan</a>' : '' ) . '</td></tr>';
		}
		$main .= xs_section( 'Lịch quay từng đài ' . xs_t_region( $r ) ) . xs_table( 'xs-tbl-rows xs-tbl-sta', array( 'Đài', 'Mã', 'Ngày quay', 'Kỳ tới', 'Xem' ), $body );
	}

	$body = '';
	foreach ( xs_vl_games() as $game => $g ) {
		$v     = xs_vl_draws( $game, 1 )[0] ?? null;
		$next  = xs_vl_next( $game );
		$body .= '<tr><th scope="row"><a href="' . esc_url( xs_url_vietlott( $game ) ) . '">' . esc_html( $g['name'] ) . '</a></th><td>' . esc_html( xs_vl_when( $game ) ) . '</td><td>' . esc_html( $next ? $day_lbl( wp_date( 'Y-m-d', $next, xs_tz() ) ) . ' ' . wp_date( 'H:i', $next, xs_tz() ) : '–' ) . '</td><td class="xs-is-money">' . ( $v && '' !== $v['jackpot'] ? esc_html( xs_t_money( $v['jackpot'] ) ) : '–' ) . '</td></tr>';
	}
	return xs_layout( $main . xs_section( 'Lịch quay Vietlott' ) . xs_table( 'xs-tbl-rows', array( 'Trò chơi', 'Giờ quay', 'Kỳ tới', 'Jackpot hiện tại' ), $body ) );
}

function xs_view_print(): string {
	$mien = isset( $_GET['mien'] ) ? sanitize_key( wp_unslash( $_GET['mien'] ) ) : 'all';
	$date = isset( $_GET['ngay'] ) ? sanitize_text_field( wp_unslash( $_GET['ngay'] ) ) : '';
	$loto = ! isset( $_GET['loto'] ) || '1' === $_GET['loto'];
	$mien = in_array( $mien, array( 'all', 'mb', 'mt', 'mn' ), true ) ? $mien : 'all';
	if ( ! xs_valid_date( $date ) || $date > xs_today() ) {
		$date = xs_today();
		$done = false;
		foreach ( array( 'mn', 'mt', 'mb' ) as $r ) {
			$d    = xs_region_draw_on( $r, $date );
			$done = $done || ( $d && xs_draw_complete( $d ) );
		}
		$date = $done ? $date : xs_date_shift( $date, -1 );
	}
	$copy = xs_copy(
		'print',
		array(
			'date'  => $date,
			'scope' => 'all' === $mien ? '3 miền' : xs_t_code( $mien ),
		)
	);
	xs_seo_from_copy(
		$copy,
		array(
			'canonical' => xs_url( 'in-ve-so' ),
			'noindex'   => isset( $_GET['ngay'] ) || isset( $_GET['mien'] ),
		)
	);
	$main  = xs_breadcrumbs( array( array( 'In vé số', '' ) ) );
	$main .= xs_page_head( $copy['h1'], $copy['lead'] );

	$form  = '<form class="xs-form xs-printbar" method="get" action="' . esc_url( xs_url( 'in-ve-so' ) ) . '"><label><span>Miền</span><select name="mien">';
	foreach ( array( 'all' => 'Cả 3 miền', 'mn' => 'XSMN – Miền Nam', 'mt' => 'XSMT – Miền Trung', 'mb' => 'XSMB – Miền Bắc' ) as $k => $label ) {
		$form .= '<option value="' . esc_attr( $k ) . '"' . selected( $mien, $k, false ) . '>' . esc_html( $label ) . '</option>';
	}
	$form .= '</select></label><label><span>Ngày</span><input type="date" name="ngay" value="' . esc_attr( $date ) . '" min="' . esc_attr( xs_min_date() ) . '" max="' . esc_attr( xs_today() ) . '"></label>';
	$form .= '<label><span>Lô tô</span><select name="loto"><option value="1"' . selected( $loto, true, false ) . '>Kèm lô tô</option><option value="0"' . selected( $loto, false, false ) . '>Chỉ kết quả</option></select></label>';
	$form .= '<button class="xs-btn" type="submit">Xem bản in</button><button class="xs-btn xs-btn-red" type="button" data-xs-print>In ngay</button></form>';
	$main .= $form;

	$boards = '';
	foreach ( 'all' === $mien ? array( 'mn', 'mt', 'mb' ) : array( $mien ) as $r ) {
		$d = xs_region_draw_on( $r, $date );
		if ( $d ) {
			$boards .= xs_board(
				$d,
				array(
					'link' => false,
					'loto' => $loto,
				)
			);
		}
	}
	$main .= '<article class="xs-sheet' . ( 'all' === $mien ? ' xs-sheet-all' : '' ) . '"><header class="xs-sheet-h"><span class="xs-sheet-brand">' . xs_logo( 34 ) . '</span><strong>Kết quả xổ số ' . esc_html( 'all' === $mien ? '3 miền' : xs_t_region( $mien ) ) . '</strong><time>' . esc_html( xs_t_date_long( $date ) ) . '</time></header>';
	$main .= '' !== $boards ? '<div class="xs-sheet-b">' . $boards . '</div>' : xs_empty( 'Không có kết quả ngày ' . xs_t_date( $date ) . '.' );
	$main .= '<footer class="xs-sheet-f"><span>' . esc_html( wp_parse_url( home_url(), PHP_URL_HOST ) ) . '</span><span>Bản in kết quả, chỉ dùng để dò. Kết quả chính thức theo công ty xổ số.</span></footer></article>';
	return xs_layout( $main );
}

function xs_dream_toggle( string $name, string $note ): string {
	return '<button type="button" class="xs-dream-btn" data-xs-tip="' . esc_attr( $note ) . '" aria-label="' . esc_attr( 'Giải nghĩa ' . $name . ': ' . $note ) . '">!</button>';
}

function xs_dream_q( string $name, array $nums ): string {
	return $name . ' ' . implode( ' ', array_map( static fn( $x ) => sprintf( '%02d', $x ), $nums ) );
}

function xs_view_dream(): string {
	$copy = xs_copy( 'dream' );
	xs_seo_from_copy( $copy, array( 'canonical' => xs_url( 'so-mo' ) ) );
	$main  = xs_breadcrumbs( array( array( 'Sổ mơ', '' ) ) );
	$main .= xs_page_head( $copy['h1'], $copy['lead'] );

	$book    = xs_dream_book();
	$letters = array();
	foreach ( $book as [ $dream ] ) {
		$letters[ xs_dream_letter( $dream ) ] = true;
	}
	$main .= '<div class="xs-card xs-dreambar"><label class="xs-dreamq"><span class="screen-reader-text">Tìm giấc mơ hoặc con số</span><input type="search" data-xs-dream placeholder="Tìm giấc mơ hoặc con số, ví dụ: rắn, 32" autocomplete="off"></label><nav class="xs-az" aria-label="Theo chữ cái">';
	foreach ( array_keys( $letters ) as $l ) {
		$main .= '<a href="#xs-mo-' . esc_attr( strtolower( $l ) ) . '">' . esc_html( $l ) . '</a>';
	}
	$main .= '</nav><p class="xs-dreamn" data-xs-dream-count>' . count( $book ) . ' giấc mơ</p></div>';

	$main .= xs_section( 'Bảng 36 con vật' ) . '<ol class="xs-animals">';
	foreach ( xs_dream_animals() as $i => [ $name, $nums, $note ] ) {
		$main .= '<li data-xs-dream-item data-q="' . esc_attr( xs_dream_q( $name, $nums ) ) . '"><span class="xs-animals-i">' . (int) $i . '</span><b>' . esc_html( $name ) . '</b>' . xs_dream_toggle( $name, $note ) . xs_pair_chips( $nums ) . '</li>';
	}
	$main .= '</ol>';

	$main .= xs_section( 'Giải mã giấc mơ' ) . '<div class="xs-card"><table class="xs-tbl xs-tbl-dream">' . xs_thead( array( 'Giấc mơ', 'Con số', '<span class="screen-reader-text">Giải nghĩa</span>' ) );
	$cur   = '';
	foreach ( $book as [ $dream, $nums, $note ] ) {
		$l = xs_dream_letter( $dream );
		if ( $l !== $cur ) {
			$main .= ( '' !== $cur ? '</tbody>' : '' ) . '<tbody id="xs-mo-' . esc_attr( strtolower( $l ) ) . '" data-xs-dream-group><tr class="xs-dream-l"><th colspan="3">' . esc_html( $l ) . '</th></tr>';
			$cur   = $l;
		}
		$main .= '<tr data-xs-dream-item data-q="' . esc_attr( xs_dream_q( $dream, $nums ) ) . '"><th scope="row">' . esc_html( $dream ) . '</th><td>' . xs_pair_chips( $nums ) . '</td><td class="xs-dream-t">' . xs_dream_toggle( $dream, $note ) . '</td></tr>';
	}
	$main .= '</tbody></table><p class="xs-empty" data-xs-dream-none hidden>Không tìm thấy giấc mơ phù hợp.</p></div>';
	return xs_layout( $main );
}

function xs_view_404(): string {
	global $wp_query;
	$wp_query->set_404();
	status_header( 404 );
	$copy = xs_copy( '404' );
	xs_seo_set(
		array(
			'title'   => $copy['title'],
			'noindex' => true,
		)
	);
	return xs_layout( xs_page_head( $copy['h1'] ) . xs_empty( 'Trang không tồn tại hoặc chưa có dữ liệu.', '<p><a class="xs-btn" href="' . esc_url( xs_url() ) . '">Về trang chủ</a></p>' ) );
}
