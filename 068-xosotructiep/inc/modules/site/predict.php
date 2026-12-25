<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

const XTT_PREDICT_DAYS = 60;
const XTT_PREDICT_DRAWS = 30;
const XTT_PREDICT_CAT   = 'du-doan-xo-so';
const XTT_PREDICT_HOURS = array(
	'mn' => '06:00',
	'mt' => '06:30',
	'mb' => '07:00',
);

function xtt_predict_targets( string $region, string $date ): array {
	return 'mb' === $region ? array( 'mb' ) : xtt_schedule( $region, xtt_date_weekday( $date ) );
}

function xtt_predict_name( string $target ): string {
	return 'mb' === $target ? 'miền Bắc' : xtt_t_province( $target );
}

function xtt_predict_figures( string $target, string $date ): ?array {
	$draws = array_filter( xtt_stat_complete_draws( $target, XTT_HEAD ), static fn( $d ) => $d['d'] < $date );
	$draws = array_slice( array_values( $draws ), 0, XTT_PREDICT_DRAWS );
	if ( ! $draws ) {
		return null;
	}
	$zero  = array_fill_keys( array_map( static fn( $i ) => sprintf( 'n%02d', $i ), range( 0, 99 ) ), 0 );
	$count = $zero;
	$score = $zero;
	$gap   = array_map( static fn() => count( $draws ), $zero );
	$head  = array_fill( 0, 10, 0 );
	$tail  = array_fill( 0, 10, 0 );
	foreach ( $draws as $i => $draw ) {
		foreach ( xtt_draw_loto( $draw, $target ) as $pair ) {
			$pair = sprintf( '%02d', $pair );
			++$count[ 'n' . $pair ];
			$score[ 'n' . $pair ] += XTT_PREDICT_DRAWS - $i;
			$gap[ 'n' . $pair ]    = min( $gap[ 'n' . $pair ], $i );
			++$head[ (int) $pair[0] ];
			++$tail[ (int) $pair[1] ];
		}
	}
	foreach ( array( &$count, &$score, &$gap, &$head, &$tail ) as &$list ) {
		arsort( $list );
	}
	unset( $list );
	$top     = static function ( array $list, int $n ): array {
		$out = array();
		foreach ( array_slice( $list, 0, $n, true ) as $k => $v ) {
			$out[] = array( ltrim( (string) $k, 'n' ), $v );
		}
		return $out;
	};
	$special = '';
	foreach ( $draws[0]['ps'] as $slug => $prizes ) {
		$special = 'mb' === $target || $slug === $target ? xtt_column_special( $prizes ) : $special;
	}
	return array(
		'draws' => count( $draws ),
		'last'  => $draws[0]['d'],
		'sp'    => $special,
		'hot'   => $top( $count, 10 ),
		'gan'   => $top( $gap, 10 ),
		'head'  => $top( $head, 3 ),
		'tail'  => $top( $tail, 3 ),
		'pick'  => array_column( $top( $score, 10 ), 0 ),
	);
}

function xtt_predict_pick( string $region, string $date ): array {
	$out = array();
	foreach ( xtt_predict_targets( $region, $date ) as $target ) {
		$f = xtt_predict_figures( $target, $date );
		if ( $f ) {
			$out[ $target ] = $f;
		}
	}
	return $out;
}

function xtt_predict_say( string $region, string $date, string $place, array $variants ): string {
	return $variants[ crc32( home_url() . $region . $date . $place ) % count( $variants ) ];
}

function xtt_predict_list( array $items ): string {
	$last = array_pop( $items );
	return $items ? implode( ', ', $items ) . ' và ' . $last : (string) $last;
}

function xtt_predict_counts( array $pairs, int $n, string $unit ): string {
	return xtt_predict_list( array_map( static fn( $p ) => $p[0] . ' (' . $p[1] . ' ' . $unit . ')', array_slice( $pairs, 0, $n ) ) );
}

function xtt_predict_write( string $region, string $date, array $pick ): array {
	$code = xtt_t_code( $region );
	$day  = xtt_t_date( $date );
	$name = xtt_t_region( $region );
	$wd   = mb_strtolower( xtt_t_weekday( xtt_date_weekday( $date ) ) );
	$time = xtt_regions()[ $region ]['start'];
	$say  = static fn( string $place, array $variants ): string => xtt_predict_say( $region, $date, $place, $variants );
	$link = static fn( string $url, string $text ): string => '<a href="' . esc_url( $url ) . '">' . esc_html( $text ) . '</a>';
	$p    = static fn( string $html ): string => "<!-- wp:paragraph -->\n<p>" . $html . "</p>\n<!-- /wp:paragraph -->\n\n";
	$h    = static fn( string $text, int $level = 2 ): string => '<!-- wp:heading' . ( 2 === $level ? '' : ' {"level":' . $level . '}' ) . " -->\n<h" . $level . ' class="wp-block-heading">' . esc_html( $text ) . '</h' . $level . ">\n<!-- /wp:heading -->\n\n";
	$part = static fn( string $key ): string => "<!-- wp:shortcode -->\n[xtt_du_doan phan=\"" . $key . "\"]\n<!-- /wp:shortcode -->\n\n";

	$stations = array_map( static fn( $slug ) => $link( xtt_url_province( $slug ), xtt_t_province( $slug ) ), xtt_schedule( $region, xtt_date_weekday( $date ) ) );
	$title    = 'Dự đoán ' . $code . ' ' . $day . ' – Soi cầu ' . $name . ' ' . $wd;
	$excerpt  = 'Dự đoán ' . $code . ' ngày ' . $day . ': thống kê lô tô, lô gan, đầu đuôi ' . XTT_PREDICT_DRAWS . ' kỳ gần nhất và bộ số tham khảo trước giờ quay ' . $time . '.';

	$out = $p(
		'<strong>Dự đoán ' . esc_html( $code . ' ngày ' . $day ) . '</strong>: ' . esc_html( $name . ' quay thưởng lúc ' . $time . ' ' . $wd ) . ', '
		. ( 'mb' === $region ? 'đài mở thưởng là ' : 'gồm các đài ' ) . xtt_predict_list( $stations ) . '. '
		. esc_html( $say( 'open', array( 'Bài viết tổng hợp số liệu các kỳ gần nhất, từ đó rút ra bộ số tham khảo.', 'Dưới đây là số liệu các kỳ đã quay và bộ số tham khảo rút ra từ đó.' ) ) )
	);
	$out .= $part( 'nhanh' );

	$out .= $h( 'Kết quả kỳ trước' )
		. $p( ( 'mb' === $region ? 'Bảng dưới là kỳ quay gần nhất trước ngày ' . esc_html( $day ) . '.' : 'Các đài này quay mỗi tuần một lần, nên bảng dưới là kết quả tuần trước của chính các đài đó.' ) . ' Xem thêm ' . $link( xtt_url_region( $region ), 'kết quả ' . $code . ' mới nhất' ) . '.' )
		. $part( 'ky-truoc' );

	$out .= $h( 'Tần suất lô tô ' . XTT_PREDICT_DRAWS . ' kỳ gần nhất' );
	if ( $pick ) {
		foreach ( $pick as $target => $f ) {
			$out .= $p(
				esc_html(
					xtt_ucfirst( xtt_predict_name( $target ) ) . ': trong ' . $f['draws'] . ' kỳ, các cặp số về nhiều nhất là ' . xtt_predict_counts( $f['hot'], 3, 'lần' )
					. '. Đầu số xuất hiện nhiều là ' . xtt_predict_list( array_column( $f['head'], 0 ) ) . ', đuôi số là ' . xtt_predict_list( array_column( $f['tail'], 0 ) ) . '.'
				)
			);
		}
	} else {
		$out .= $p( 'Tần suất cho biết mỗi cặp số từ 00 đến 99 đã về bao nhiêu lần. Cặp số về nhiều trong một giai đoạn không có nghĩa là sẽ tiếp tục về, vì mỗi kỳ quay là độc lập.' );
	}
	$out .= $part( 'tan-suat' );

	$out .= $h( 'Lô gan: cặp số lâu chưa về' );
	if ( $pick ) {
		$first = (string) array_key_first( $pick );
		$g     = $pick[ $first ]['gan'][0];
		$out  .= $p(
			esc_html(
				'Lô gan là cặp số nhiều kỳ liên tiếp chưa xuất hiện. Tính đến ngày ' . xtt_t_date( $pick[ $first ]['last'] ) . ', cặp ' . $g[0] . ' của ' . xtt_predict_name( $first )
				. ( $g[1] >= $pick[ $first ]['draws'] ? ' chưa về trong cả ' . $pick[ $first ]['draws'] . ' kỳ được thống kê.' : ' đã ' . $g[1] . ' kỳ chưa về.' )
			)
		);
	} else {
		$out .= $p( 'Lô gan là cặp số nhiều kỳ liên tiếp chưa xuất hiện. Con số này chỉ mô tả quá khứ: một cặp số vắng lâu không có thêm cơ hội ở kỳ sau.' );
	}
	$out .= $part( 'lo-gan' )
		. $p( 'Xem đủ 100 cặp số tại ' . $link( xtt_url_stats( 'lo-gan', $region ), 'thống kê lô gan ' . $name ) . ' và ' . $link( xtt_url_stats( 'tan-suat-loto', $region ), 'tần suất lô tô ' . $name ) . '.' );

	$out .= $h( 'Bộ số tham khảo ' . $code . ' ngày ' . $day )
		. $p( esc_html( 'Mỗi lần một cặp số về được cộng điểm, kỳ càng gần điểm càng cao. Bạch thủ là cặp đứng đầu, song thủ là hai cặp kế tiếp, dàn 10 số là mười cặp điểm cao nhất.' ) )
		. $part( 'bo-so' )
		. $p( esc_html( $say( 'note', array( 'Đây là cách sắp xếp số liệu quá khứ, không phải dự báo chắc chắn: xổ số là trò chơi ngẫu nhiên, không cách tính nào làm tăng cơ hội trúng.', 'Bộ số này chỉ để tham khảo. Kết quả xổ số là ngẫu nhiên, mọi cặp số đều có cơ hội như nhau ở mỗi kỳ quay.' ) ) ) );

	$out .= $h( 'Kết quả và đối chiếu' ) . $part( 'ket-qua' );

	$out .= $h( 'Câu hỏi thường gặp' )
		. $h( $code . ' ngày ' . $day . ' quay lúc mấy giờ?', 3 )
		. $p( esc_html( xtt_ucfirst( $name ) . ' bắt đầu quay lúc ' . $time . ', kết quả đủ giải vào khoảng ' . xtt_regions()[ $region ]['end'] . ' cùng ngày.' ) )
		. $h( 'Dò vé ở đâu?', 3 )
		. $p( 'Nhập số vé tại trang ' . $link( xtt_url( 'do-ve-so' ), 'dò vé số' ) . ' để so với kết quả từng đài.' )
		. $h( 'Có nên chơi theo bộ số dự đoán?', 3 )
		. $p( 'Chỉ nên xem như thông tin tham khảo. Chơi vé số kiến thiết trong khả năng của mình, không vay mượn, không tăng tiền để gỡ. Vé số chỉ dành cho người từ 18 tuổi trở lên.' );

	$title = (string) apply_filters( 'xtt_predict_title', $title, $region, $date );
	return array(
		'title'   => $title,
		'slug'    => sanitize_title( 'du-doan-' . $code . '-' . xtt_date_slug( $date ) ),
		'excerpt' => $excerpt,
		'content' => trim( $out ),
		'kw'      => 'dự đoán ' . strtolower( $code ) . ', dự đoán ' . strtolower( $code ) . ' ' . $day . ', soi cầu ' . $name,
	);
}

function xtt_predict_ref( int $id ): ?array {
	$ref = explode( '|', (string) get_post_meta( $id, '_xtt_draw', true ) );
	return 2 === count( $ref ) && isset( xtt_regions()[ $ref[0] ] ) && xtt_valid_date( $ref[1] ) ? $ref : null;
}

function xtt_predict_drawn( string $region, string $date ): bool {
	return $date < xtt_today() || ( xtt_today() === $date && 'before' !== xtt_region_phase( $region ) );
}

function xtt_predict_untouched( WP_Post $p ): bool {
	return get_post_meta( $p->ID, '_xtt_auto', true ) === xtt_content_sum( $p->post_title, $p->post_content, $p->post_excerpt );
}

add_filter(
	'xtt_cover_face',
	static function ( $face, $post_id ) {
		$ref = xtt_predict_ref( (int) $post_id );
		if ( ! $ref ) {
			return $face;
		}
		return array( 'Dự đoán ' . xtt_t_region( $ref[0] ), 'Thống kê ' . XTT_PREDICT_DRAWS . ' kỳ gần nhất · Chỉ để tham khảo', '', array( xtt_t_code( $ref[0] ), xtt_t_date( $ref[1] ) ) );
	},
	10,
	2
);
add_action(
	'xtt_content_imported',
	static function (): void {
		$cat  = get_category_by_slug( XTT_PREDICT_CAT );
		$menu = xtt_own_menu( xtt_menu_location( 'main' ) );
		if ( ! $cat || ! $menu || get_option( 'xtt_predict_menu' ) ) {
			return;
		}
		update_option( 'xtt_predict_menu', 1, false );
		$items = (wp_get_nav_menu_items( $menu ) ?: array());
		if ( in_array( (int) $cat->term_id, array_map( static fn( $i ) => 'category' === $i->object ? (int) $i->object_id : 0, $items ), true ) ) {
			return;
		}
		$tops = array_values( array_filter( $items, static fn( $i ) => ! (int) $i->menu_item_parent ) );
		$at   = array_search( 'Thống kê', array_column( $tops, 'title' ), true );
		$next = false === $at ? null : ( $tops[ $at + 1 ] ?? null );
		$pos  = $next ? (int) $next->menu_order : count( $items ) + 1;
		foreach ( $items as $i ) {
			if ( (int) $i->menu_order >= $pos ) {
				wp_update_post(
					array(
						'ID'         => $i->ID,
						'menu_order' => (int) $i->menu_order + 1,
					)
				);
			}
		}
		wp_update_nav_menu_item(
			$menu,
			0,
			array(
				'menu-item-type'      => 'taxonomy',
				'menu-item-object'    => 'category',
				'menu-item-object-id' => $cat->term_id,
				'menu-item-title'     => 'Dự đoán',
				'menu-item-position'  => $pos,
				'menu-item-status'    => 'publish',
			)
		);
	},
	20,
	0
);

function xtt_predict_table( array $cols, array $rows ): string {
	$body = '';
	foreach ( $rows as $target => $cells ) {
		$body .= '<tr><th scope="row">' . esc_html( xtt_ucfirst( xtt_predict_name( (string) $target ) ) ) . '</th><td>' . implode( '</td><td>', $cells ) . '</td></tr>';
	}
	return $body ? xtt_table( '', array_merge( array( 'Đài' ), $cols ), $body ) : '';
}

function xtt_predict_pairs( array $numbers ): string {
	return '<span class="xtt-pred-amounts">' . implode( '', array_map( 'xtt_pair', $numbers ) ) . '</span>';
}

add_shortcode(
	'xtt_du_doan',
	static function ( $atts ): string {
		$id  = (int) get_the_ID();
		$ref = xtt_predict_ref( $id );
		if ( ! $ref ) {
			return '';
		}
		[ $region, $date ] = $ref;
		static $memo       = array();
		$pick              = get_post_meta( $id, '_xtt_pick', true );
		$pick              = $pick ? (array) $pick : ( $memo[ $id ] ??= xtt_predict_pick( $region, $date ) );
		$rows              = static fn( callable $cells ): array => array_map( $cells, $pick );
		switch ( (string) ( $atts['phan'] ?? '' ) ) {
			case 'nhanh':
				return xtt_predict_table(
					array( 'Kỳ gần nhất', 'Giải đặc biệt', 'Về nhiều nhất', 'Lâu chưa về' ),
					$rows( static fn( $f ) => array( esc_html( xtt_t_date( $f['last'] ) ), '' !== $f['sp'] ? xtt_sp_mark( $f['sp'] ) : '—', xtt_pair( $f['hot'][0][0] ) . ' ' . (int) $f['hot'][0][1] . ' lần', xtt_pair( $f['gan'][0][0] ) . ' ' . xtt_predict_gap( $f['gan'][0][1], $f['draws'] ) . ' kỳ' ) )
				);
			case 'ky-truoc':
				$last = $pick ? max( array_column( $pick, 'last' ) ) : '';
				$draw = '' !== $last ? xtt_region_draw_on( $region, $last ) : null;
				return $draw ? xtt_board( $draw, array( 'heading' => 'h3' ) ) : '';
			case 'tan-suat':
				return xtt_predict_table( array( 'Mười cặp số về nhiều nhất (số lần)' ), $rows( static fn( $f ) => array( xtt_predict_marks( $f['hot'] ) ) ) );
			case 'lo-gan':
				return xtt_predict_table( array( 'Mười cặp số lâu chưa về (số kỳ)' ), $rows( static fn( $f ) => array( xtt_predict_marks( array_map( static fn( $g ) => array( $g[0], xtt_predict_gap( $g[1], $f['draws'] ) ), $f['gan'] ) ) ) ) );
			case 'bo-so':
				return xtt_predict_table(
					array( 'Bạch thủ', 'Song thủ', 'Dàn 10 số' ),
					$rows( static fn( $f ) => array( xtt_predict_pairs( array_slice( $f['pick'], 0, 1 ) ), xtt_predict_pairs( array_slice( $f['pick'], 1, 2 ) ), xtt_predict_pairs( $f['pick'] ) ) )
				);
			case 'ket-qua':
				return xtt_predict_result( $region, $date, $pick );
		}
		return '';
	}
);

function xtt_predict_gap( int $gap, int $draws ): string {
	return $gap >= $draws ? $draws . '+' : (string) $gap;
}

function xtt_predict_marks( array $pairs ): string {
	return '<span class="xtt-pred-amounts">' . implode( '', array_map( static fn( $p ) => '<span class="xtt-pred-cipher">' . xtt_pair( $p[0] ) . '<small>' . esc_html( (string) $p[1] ) . '</small></span>', $pairs ) ) . '</span>';
}

function xtt_predict_result( string $region, string $date, array $pick ): string {
	$draw = xtt_predict_drawn( $region, $date ) ? xtt_region_draw_on( $region, $date ) : null;
	if ( ! $draw || ! xtt_draw_complete( $draw ) ) {
		return '<p>' . esc_html( xtt_t_code( $region ) . ' ngày ' . xtt_t_date( $date ) . ' quay lúc ' . xtt_regions()[ $region ]['start'] . '. Khi có đủ giải, kết quả và phần đối chiếu với bộ số ở trên tự hiện tại đây.' ) . '</p>';
	}
	$rows = array();
	foreach ( $pick as $target => $f ) {
		$loto            = array_map( static fn( $l ) => sprintf( '%02d', $l ), xtt_draw_loto( $draw, $target ) );
		$hit             = array_values( array_intersect( $f['pick'], $loto ) );
		$rows[ $target ] = array( in_array( $f['pick'][0], $loto, true ) ? 'Có về' : 'Không về', count( $hit ) . '/' . count( $f['pick'] ), $hit ? xtt_predict_pairs( $hit ) : '—' );
	}
	return xtt_predict_table( array( 'Bạch thủ', 'Dàn 10 số', 'Các cặp đã về' ), $rows ) . xtt_board( $draw, array( 'heading' => 'h3' ) );
}
