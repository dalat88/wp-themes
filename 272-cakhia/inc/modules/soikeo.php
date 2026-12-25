<?php
defined( 'ABSPATH' ) || exit;

const CK_SK_TYPE = 'post';
const CK_SK_SLUG = 'soi-keo-bong-da';
const CK_SK_META = [
	'_ck_fixture' => 'integer',
	'_ck_ah' => 'string',
	'_ck_ou' => 'string',
	'_ck_1x2' => 'string',
	'_ck_score' => 'string',
	'_ck_pick' => 'string',
	'_ck_auto' => 'integer',
];

function ck_sk_cat() {
	static $id = 0;
	if ( $id ) {
		return $id;
	}
	$t = get_term_by( 'slug', CK_SK_SLUG, 'category' );
	if ( ! $t && get_option( 'theme_switched' ) ) {
		return 0;
	}
	if ( ! $t ) {
		$r = wp_insert_term( 'Soi kèo bóng đá', 'category', [
			'slug' => CK_SK_SLUG,
			'description' => 'Nhận định, soi kèo châu Á, tài xỉu, dự đoán tỉ số dựa trên dữ liệu BXH và phong độ.'
		] );
		if ( is_wp_error( $r ) ) {
			return 0;
		}
		update_term_meta( (int) $r['term_id'], CK_OWNER_META, CK_STORE );
		return $id = (int) $r['term_id'];
	}
	return $id = (int) $t->term_id;
}

function ck_sk_kind( $slot ) {
	return str_ends_with( (string) $slot, '-2' ) ? 'Nhận định' : 'Soi kèo';
}

function ck_sk_url() {
	return home_url( '/' . CK_SK_SLUG . '/' );
}

function ck_is_sk_archive() {
	return is_category( CK_SK_SLUG );
}

function ck_is_sk_post( $post = null ) {
	$post = get_post( $post );
	return $post
		&& 'post' === $post->post_type
		&& ( has_category( ck_sk_cat(), $post ) || get_post_meta( $post->ID, '_ck_fixture', true ) );
}

add_action( 'init', function () {
	ck_sk_cat();
	foreach ( CK_SK_META as $k => $type ) {
		register_post_meta( 'post', $k, [
			'type' => $type,
			'single' => true,
			'show_in_rest' => true,
			'auth_callback' => function () { return current_user_can( 'edit_posts' ); },
		] );
	}
	add_rewrite_rule( '^' . CK_SK_SLUG . '/?$', 'index.php?category_name=' . CK_SK_SLUG, 'top' );
	add_rewrite_rule(
		'^' . CK_SK_SLUG . '/page/(\d+)/?$',
		'index.php?category_name=' . CK_SK_SLUG . '&paged=$matches[1]',
		'top'
	);
	add_rewrite_rule( '^' . CK_SK_SLUG . '/([^/]+)/?$', 'index.php?name=$matches[1]', 'top' );
} );

add_filter(
	'term_link',
	function ( $url, $term, $tax ) { return 'category' === $tax && CK_SK_SLUG === $term->slug ? ck_sk_url() : $url; },
	10,
	3
);
add_action(
	'template_redirect',
	function () {
		$path = trim( (string) wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ), '/' );
		if ( 0 === strpos( $path, 'category/' . CK_SK_SLUG ) ) {
			wp_safe_redirect( ck_sk_url(), 301 );
			exit;
		}
		if ( is_singular( 'post' ) && 0 === strpos( $path, CK_SK_SLUG . '/' ) ) {
			$link = (string) get_permalink( get_queried_object_id() );
			if ( trim( (string) wp_parse_url( $link, PHP_URL_PATH ), '/' ) !== $path ) {
				wp_safe_redirect( $link, 301 );
				exit;
			}
		}
	},
	5
);

function ck_sk_posts( $args = [] ) {
	$q = [
		'post_type' => 'post',
		'post_status' => 'publish',
		'posts_per_page' => $args['per_page'] ?? 12,
		'paged' => $args['page'] ?? 1,
		'no_found_rows' => empty( $args['paged'] ),
	];
	if ( ! empty( $args['fixture'] ) ) {
		$q['meta_query'] = [ [ 'key' => '_ck_fixture', 'value' => (int) $args['fixture'], 'type' => 'NUMERIC' ] ];
	} else {
		$q['cat'] = ck_sk_cat();
	}
	if ( ! empty( $args['exclude'] ) ) {
		$q['post__not_in'] = (array) $args['exclude'];
	}
	return new WP_Query( $q );
}

function ck_sk_match( $post_id ) {
	$fid = (int) get_post_meta( $post_id, '_ck_fixture', true );
	if ( ! $fid ) {
		return null;
	}
	$m = ck_match( $fid );
	if ( $m ) {
		$links = ck_lv_links();
		$m['eid'] = $links['fx'][ $m['id'] ] ?? '';
		$m['streams'] = ck_streams_for( $m );
		return $m;
	}
	$snap = get_post_meta( $post_id, '_ck_snapshot', true );
	return is_array( $snap ) ? $snap : null;
}

function ck_sk_tips( $post_id ) {
	$out = [];
	foreach (
		[ '_ck_ah' => 'Kèo châu Á', '_ck_ou' => 'Tài xỉu', '_ck_1x2' => 'Kèo châu Âu', '_ck_score' => 'Dự đoán tỉ số', '_ck_pick' => 'Lựa chọn' ] as $k => $label
	) {
		$v = trim( (string) get_post_meta( $post_id, $k, true ) );
		if ( '' !== $v ) {
			$out[ $k ] = [ 'label' => $label, 'value' => $v ];
		}
	}
	return $out;
}

function ck_team_matches( $tid, $exclude = 0 ) {
	return array_values( array_filter(
		ck_fx_team_matches( [ $tid ] ),
		function ( $m ) use ( $exclude ) { return $m['id'] !== (int) $exclude; }
	) );
}

function ck_match_table_data( $m ) {
	static $memo = [];
	$key = ( $m['id'] ?? 0 ) . '-' . ( $m['eid'] ?? '' );
	if ( isset( $memo[ $key ] ) ) {
		return $memo[ $key ];
	}
	$lid = (int) ( $m['league']['id'] ?? 0 );
	$out = [ 'st' => null, 'h' => null, 'a' => null, 'hrows' => [], 'arows' => [], 'hhist' => [], 'ahist' => [] ];
	if ( ! $lid || ! ck_has_standings( ck_league( $lid ) ?: [ 'id' => $lid ] ) ) {
		return $memo[ $key ] = $out;
	}
	$st = ck_standings( $lid, (int) ( $m['season'] ?? 0 ) ?: null );
	if ( ! $st ) {
		return $memo[ $key ] = $out;
	}
	$out['st'] = $st;
	$out['h'] = ck_team_row( $st['groups'], $m['home']['id'] );
	$out['a'] = ck_team_row( $st['groups'], $m['away']['id'] );
	$out['hrows'] = ck_team_rows( $st['groups'], $m['home']['id'] );
	$out['arows'] = ck_team_rows( $st['groups'], $m['away']['id'] );
	$out['hhist'] = ck_team_history( $lid, $m['home']['id'] );
	$out['ahist'] = ck_team_history( $lid, $m['away']['id'] );
	return $memo[ $key ] = $out;
}

function ck_row_stats( $r ) {
	if ( ! $r ) {
		return null;
	}
	$pl = max( 1, (int) $r['pl'] );
	$form = str_split( strtoupper( (string) $r['form'] ) );
	$fp = 0;
	foreach ( $form as $f ) {
		$fp += 'W' === $f ? 3 : ( 'D' === $f ? 1 : 0 );
	}
	return [
		'rk' => (int) $r['rk'],
		'size' => (int) ( $r['size'] ?? 0 ),
		'pl' => (int) $r['pl'],
		'w' => (int) $r['w'],
		'd' => (int) $r['d'],
		'l' => (int) $r['l'],
		'gf' => (int) $r['gf'],
		'ga' => (int) $r['ga'],
		'gd' => (int) $r['gd'],
		'pts' => (int) $r['pts'],
		'ppg' => round( $r['pts'] / $pl, 2 ),
		'gfpg' => round( $r['gf'] / $pl, 2 ),
		'gapg' => round( $r['ga'] / $pl, 2 ),
		'wpct' => round( 100 * $r['w'] / $pl ),
		'dpct' => round( 100 * $r['d'] / $pl ),
		'lpct' => round( 100 * $r['l'] / $pl ),
		'form' => array_values( array_filter( $form ) ),
		'fpts' => $fp,
		'desc' => (string) $r['desc'],
		'group' => (string) ( $r['group'] ?? '' ),
	];
}

function ck_poisson( $k, $l ) {
	return exp( -$l ) * pow( $l, $k ) / max( 1, array_product( range( 1, max( 1, $k ) ) ) );
}

function ck_predict( $m ) {
	$td = ck_match_table_data( $m );
	$h = ck_row_stats( $td['h'] );
	$a = ck_row_stats( $td['a'] );
	if ( ! $h || ! $a || $h['pl'] < 2 || $a['pl'] < 2 ) {
		return null;
	}
	$goals = 0;
	$games = 0;
	foreach ( $td['st']['groups'] as $rows ) {
		foreach ( $rows as $r ) {
			$goals += (int) $r['gf'];
			$games += (int) $r['pl'];
		}
		break;
	}
	$avg = $games ? max( 0.8, $goals / $games ) : 1.35;
	$fh = 0.9 + 0.2 * ( $h['fpts'] / 15 );
	$fa = 0.9 + 0.2 * ( $a['fpts'] / 15 );
	$lh = max( 0.2, ( $h['gfpg'] / $avg ) * ( $a['gapg'] / $avg ) * $avg * 1.12 * $fh );
	$la = max( 0.2, ( $a['gfpg'] / $avg ) * ( $h['gapg'] / $avg ) * $avg * 0.92 * $fa );
	$p = [ 'h' => 0, 'd' => 0, 'a' => 0, 'over' => 0, 'btts' => 0 ];
	$best = [ 0, 0, 0 ];
	$grid = [];
	for ( $i = 0; $i <= 7; $i++ ) {
		for ( $j = 0; $j <= 7; $j++ ) {
			$pr = ck_poisson( $i, $lh ) * ck_poisson( $j, $la );
			$grid[ $i ][ $j ] = $pr;
			$p[ $i > $j ? 'h' : ( $i === $j ? 'd' : 'a' ) ] += $pr;
			if ( $i + $j > 2 ) {
				$p['over'] += $pr;
			}
			if ( $i && $j ) {
				$p['btts'] += $pr;
			}
			if ( $pr > $best[2] ) {
				$best = [ $i, $j, $pr ];
			}
		}
	}
	$sum = $p['h'] + $p['d'] + $p['a'];
	$pct = function ( $v ) use ( $sum ) { return (int) round( 100 * $v / $sum ); };
	$top = [];
	foreach ( $grid as $i => $row ) {
		foreach ( $row as $j => $pr ) {
			$top[] = [ $i . '-' . $j, $pr ];
		}
	}
	usort( $top, function ( $x, $y ) { return $y[1] <=> $x[1]; } );
	$ph = $pct( $p['h'] );
	$pd = $pct( $p['d'] );
	$pa = 100 - $ph - $pd;
	$diff = $lh - $la;
	$line = round( $diff * 4 ) / 4;
	$line = max( -2.5, min( 2.5, $line ) );
	$fav = $line >= 0 ? $m['home']['name'] : $m['away']['name'];
	$ah = 0.0 === (float) $line
		? 'Đồng banh (0)'
		: $fav . ' chấp ' . rtrim( rtrim( number_format( abs( $line ), 2, '.', '' ), '0' ), '.' );
	$tot = $lh + $la;
	$ouln = $tot >= 3.1 ? 3 : ( $tot >= 2.6 ? 2.75 : ( $tot >= 2.2 ? 2.5 : 2.25 ) );
	return [
		'xg' => [ round( $lh, 2 ), round( $la, 2 ) ],
		'h' => $ph,
		'd' => $pd,
		'a' => $pa,
		'over' => (int) round( 100 * $p['over'] ),
		'btts' => (int) round( 100 * $p['btts'] ),
		'score' => $best[0] . '-' . $best[1],
		'scores' => array_map(
			function ( $x ) { return [ $x[0], round( 100 * $x[1], 1 ) ]; },
			array_slice( $top, 0, 6 )
		),
		'ah' => $ah,
		'ou' => $ouln,
		'ou_pick' => $tot > $ouln ? 'Tài ' . $ouln : 'Xỉu ' . $ouln,
		'pick' => $ph >= 50
			? $m['home']['name'] . ' thắng'
			: (
				$pa >= 50
					? $m['away']['name'] . ' thắng'
					: (
						$ph > $pa + 8
							? $m['home']['name'] . ' không thua'
							: ( $pa > $ph + 8 ? $m['away']['name'] . ' không thua' : 'Hòa / kèo dưới' )
					)
			),
		'avg' => round( $avg, 2 ),
		'hs' => $h,
		'as' => $a,
	];
}

function ck_form_vi( $form ) {
	return implode( '', array_map(
		function ( $f ) { return [ 'W' => 'T', 'D' => 'H', 'L' => 'B' ][ $f ] ?? $f; },
		(array) $form
	) );
}

function ck_vn_num( $n, $dec = 2 ) {
	return rtrim( rtrim( number_format( (float) $n, $dec, ',', '' ), '0' ), ',' );
}

function ck_pick_variant( $m, $salt, $list ) {
	return $list[ abs( crc32( ( $m['id'] ?? 0 ) . $salt ) ) % count( $list ) ];
}

function ck_sk_recent( $tid, $m, $n = 5 ) {
	$list = array_filter( ck_team_matches( $tid, $m['id'] ?? 0 ), function ( $x ) use ( $m ) {
		return ck_is_done( $x ) && $x['ts'] < $m['ts'];
	} );
	usort( $list, function ( $a, $b ) { return $b['ts'] <=> $a['ts']; } );
	return array_slice( $list, 0, $n );
}

function ck_sk_result_text( $x, $tid ) {
	$home = (int) $x['home']['id'] === (int) $tid;
	$gf = (int) ( $home ? $x['gh'] : $x['ga'] );
	$ga = (int) ( $home ? $x['ga'] : $x['gh'] );
	$opp = $home ? $x['away']['name'] : $x['home']['name'];
	$res = $gf > $ga ? 'thắng' : ( $gf < $ga ? 'thua' : 'hòa' );
	return $res . ' ' . $gf . '-' . $ga . ' ' . ( 'hòa' === $res ? 'với' : 'trước' ) . ' ' . $opp . ' ('
		. ( $home ? 'sân nhà' : 'sân khách' ) . ', ' . wp_date( 'd/m', $x['ts'] ) . ')';
}

function ck_auto_preview( $m, $with_title = false, $kind = 'Soi kèo' ) {
	$p = ck_predict( $m );
	$td = ck_match_table_data( $m );
	$hn = $m['home']['name'];
	$an = $m['away']['name'];
	$vs = $hn . ' vs ' . $an;
	$ln = $m['league']['name'];
	$brand = ck_brand();
	$time = wp_date( 'H:i', $m['ts'] );
	$date = wp_date( 'd/m/Y', $m['ts'] );
	$rnd = ! empty( $m['round'] ) ? ck_round_vi( $m['round'] ) : '';
	$murl = ck_url_match( $m );
	$e = 'esc_html';
	ob_start();
	if ( $with_title ) {
		echo '<h2>Soi kèo ' . $e( $vs ) . '</h2>';
	}

	echo '<p><strong>' . $kind . ' ' . $e( $vs ) . '</strong> lúc ' . $e( $time ) . ' ngày ' . $e( $date )
		. ' thuộc khuôn khổ ' . $e( $ln ) . ( $rnd ? ' (' . $e( $rnd ) . ')' : '' ) . '. '
		. $e( ck_pick_variant(
			$m,
			'intro',
			[
				"Dưới đây, {$brand} tổng hợp phong độ, vị trí trên bảng xếp hạng, thống kê ghi bàn của hai đội và đưa ra nhận định kèo châu Á, tài xỉu, dự đoán tỉ số dựa trên mô hình dữ liệu.",
				"Bài viết phân tích chi tiết phong độ gần đây, chỉ số tấn công – phòng ngự mùa này và gợi ý kèo châu Á, tài xỉu, tỉ số khả dĩ nhất từ mô hình thống kê của {$brand}.",
				"{$brand} cung cấp đầy đủ dữ liệu trước trận: thứ hạng, chuỗi kết quả, hiệu suất ghi bàn cùng dự đoán kèo và tỉ số được tính từ mô hình xác suất.",
			]
		) ) . '</p>';

	echo '<h2>Thông tin trận đấu ' . $e( $vs ) . '</h2><ul>';
	echo '<li>Trận đấu: <strong>' . $e( $vs ) . '</strong></li>';
	echo '<li>Giải đấu: ' . $e( $ln . ( $rnd ? ' – ' . $rnd : '' ) ) . '</li>';
	echo '<li>Thời gian: ' . $e( $time ) . ' ngày ' . $e( $date ) . ' (giờ Việt Nam)</li>';
	if ( ! empty( $m['venue'] ) ) {
		echo '<li>Sân vận động: ' . $e( $m['venue'] . ( ! empty( $m['city'] ) ? ' (' . $m['city'] . ')' : '' ) )
			. '</li>';
	}
	if ( ! empty( $m['ref'] ) ) {
		echo '<li>Trọng tài: ' . $e( $m['ref'] ) . '</li>';
	}
	echo '<li>Xem trực tiếp: <a href="' . esc_url( $murl ) . '">link xem ' . $e( $vs ) . '</a></li></ul>';

	if ( ! $p ) {
		echo '<p>Dữ liệu bảng xếp hạng của hai đội chưa đủ để chạy mô hình dự đoán. Bài nhận định chi tiết sẽ được cập nhật trước giờ bóng lăn.</p>';
		return ob_get_clean();
	}
	$h = $p['hs'];
	$a = $p['as'];

	echo '<h2>Phong độ và vị trí trên BXH của ' . $e( $hn ) . ' và ' . $e( $an ) . '</h2>';
	foreach ( [ [ $m['home'], $h, $td['hhist'] ], [ $m['away'], $a, $td['ahist'] ] ] as $x ) {
		list( $t, $s, $hist ) = $x;
		echo '<h3>' . $e( $t['name'] ) . '</h3>';
		echo '<p>' . $e( $t['name'] ) . ' hiện đứng <strong>thứ ' . (int) $s['rk'] . '</strong>'
			. (
				$s['group'] && count( (array) ( $td['st']['groups'] ?? [] ) ) > 1
					? ' (' . $e( ck_group_vi( $s['group'] ) ) . ')'
					: ''
			) . ' với ' . (int) $s['pts'] . ' điểm sau ' . (int) $s['pl'] . ' trận: ' . (int) $s['w'] . ' thắng, '
			. (int) $s['d'] . ' hòa, ' . (int) $s['l'] . ' thua. Đội ghi ' . (int) $s['gf'] . ' bàn và để thủng lưới '
			. (int) $s['ga'] . ' bàn, trung bình <strong>' . $e( ck_vn_num( $s['gfpg'] ) )
			. '</strong> bàn thắng và <strong>' . $e( ck_vn_num( $s['gapg'] ) ) . '</strong> bàn thua mỗi trận.';
		if ( ck_form_vi( $s['form'] ) ) {
			echo ' Chuỗi 5 trận gần nhất: <strong>' . $e( ck_form_vi( $s['form'] ) ) . '</strong> (' . (int) $s['fpts']
				. '/15 điểm).';
		}
		$hist = array_values( (array) $hist );
		if ( count( $hist ) > 1 && ! empty( $hist[1]['rk'] ) && (int) $hist[1]['pl'] >= (int) $hist[0]['pl'] ) {
			echo ' Mùa trước, ' . $e( $t['name'] ) . ' kết thúc ở vị trí thứ ' . (int) $hist[1]['rk'] . ' với '
				. (int) $hist[1]['pts'] . ' điểm.';
		}
		echo '</p>';
		$rec = ck_sk_recent( $t['id'], $m );
		if ( $rec ) {
			echo '<p>Kết quả gần đây: '
				. $e( implode(
					'; ',
					array_map( function ( $r ) use ( $t ) { return ck_sk_result_text( $r, $t['id'] ); }, $rec )
				) ) . '.</p>';
		}
	}

	$h2h = array_filter( ck_sk_recent( $m['home']['id'], $m, 30 ), function ( $x ) use ( $m ) {
		return in_array( (int) $m['away']['id'], [ (int) $x['home']['id'], (int) $x['away']['id'] ], true );
	} );
	if ( $h2h ) {
		echo '<h2>Lịch sử đối đầu ' . $e( $vs ) . '</h2><ul>';
		foreach ( $h2h as $x ) {
			echo '<li>'
				. $e(
					wp_date( 'd/m/Y', $x['ts'] ) . ': ' . $x['home']['name'] . ' ' . $x['gh'] . '-' . $x['ga'] . ' '
						. $x['away']['name'] . ' (' . $x['league']['name'] . ')'
				) . '</li>';
		}
		echo '</ul>';
	}

	$gap = $h['rk'] - $a['rk'];
	echo '<h2>Nhận định ' . $e( $vs ) . '</h2><p>';
	if ( abs( $gap ) <= 2 ) {
		echo $e( ck_pick_variant(
			$m,
			'gap',
			[
				'Hai đội đang ở các vị trí sát nhau trên bảng xếp hạng nên đây được dự báo là cuộc đối đầu cân bằng. ',
				'Khoảng cách thứ hạng giữa hai đội rất nhỏ, vì vậy chi tiết nhỏ như lợi thế sân bãi hay phong độ hiện tại sẽ quyết định trận đấu. '
			]
		) );
	} else {
		echo $e(
			( $gap < 0 ? $hn : $an ) . ' xếp trên ' . abs( $gap ) . ' bậc và được đánh giá cao hơn về chuyên môn. '
		);
	}
	if ( $h['fpts'] - $a['fpts'] >= 4 ) {
		echo $e( $hn . ' có phong độ tốt hơn rõ rệt trong 5 vòng gần nhất. ' );
	} elseif ( $a['fpts'] - $h['fpts'] >= 4 ) {
		echo $e( $an . ' đang có phong độ cao hơn trong 5 vòng gần nhất. ' );
	}
	if ( $h['gfpg'] - $a['gfpg'] >= 0.3 ) {
		echo $e(
			'Về tấn công, ' . $hn . ' nhỉnh hơn với ' . ck_vn_num( $h['gfpg'] ) . ' bàn/trận so với '
				. ck_vn_num( $a['gfpg'] ) . ' của đối thủ. '
		);
	} elseif ( $a['gfpg'] - $h['gfpg'] >= 0.3 ) {
		echo $e(
			'Về tấn công, ' . $an . ' nhỉnh hơn với ' . ck_vn_num( $a['gfpg'] ) . ' bàn/trận so với '
				. ck_vn_num( $h['gfpg'] ) . ' của chủ nhà. '
		);
	}
	if ( $h['gapg'] + 0.3 <= $a['gapg'] ) {
		echo $e( 'Hàng thủ ' . $hn . ' chắc chắn hơn (' . ck_vn_num( $h['gapg'] ) . ' bàn thua/trận). ' );
	} elseif ( $a['gapg'] + 0.3 <= $h['gapg'] ) {
		echo $e( 'Hàng thủ ' . $an . ' chắc chắn hơn (' . ck_vn_num( $a['gapg'] ) . ' bàn thua/trận). ' );
	}
	echo 'Mô hình thống kê của ' . $e( $brand )
		. ' (phân phối Poisson theo hiệu suất tấn công – phòng ngự mùa này, có tính lợi thế sân nhà và phong độ) cho ra số bàn kỳ vọng <strong>'
		. $e( ck_vn_num( $p['xg'][0] ) . ' – ' . ck_vn_num( $p['xg'][1] ) ) . '</strong>, tương ứng xác suất '
		. $e( $hn ) . ' thắng <strong>' . (int) $p['h'] . '%</strong>, hòa <strong>' . (int) $p['d'] . '%</strong>, '
		. $e( $an ) . ' thắng <strong>' . (int) $p['a'] . '%</strong>.</p>';

	$fav = $p['h'] >= $p['a'] ? $hn : $an;
	$tot = $p['xg'][0] + $p['xg'][1];
	echo '<h2>Soi kèo ' . $e( $vs ) . '</h2>';
	echo '<h3>Kèo châu Á</h3><p>Mức chấp tham khảo theo mô hình: <strong>' . $e( $p['ah'] ) . '</strong>. '
		. $e(
			abs( $p['h'] - $p['a'] ) < 10
				? 'Xác suất thắng của hai đội khá gần nhau, kèo chấp nhẹ hoặc đồng banh là hợp lý; nên ưu tiên cửa dưới nếu nhà cái ra mức chấp sâu.'
				: $fav . ' có xác suất thắng vượt trội (' . max( $p['h'], $p['a'] )
					. '%), có thể cân nhắc cửa trên ở mức chấp tương ứng.'
		) . '</p>';
	echo '<h3>Kèo tài xỉu</h3><p>Tổng số bàn kỳ vọng của trận là ' . $e( ck_vn_num( $tot ) )
		. ', xác suất có từ 3 bàn trở lên đạt ' . (int) $p['over'] . '% và khả năng cả hai đội cùng ghi bàn là '
		. (int) $p['btts'] . '%. Lựa chọn tài xỉu: <strong>' . $e( $p['ou_pick'] ) . '</strong>.</p>';
	echo '<h3>Kèo châu Âu (1X2)</h3><p>Tỷ lệ 1X2 theo mô hình: ' . $e( $hn ) . ' ' . (int) $p['h'] . '% – Hòa '
		. (int) $p['d'] . '% – ' . $e( $an ) . ' ' . (int) $p['a'] . '%. Lựa chọn: <strong>' . $e( $p['pick'] )
		. '</strong>.</p>';

	echo '<h2>Dự đoán tỉ số ' . $e( $vs ) . '</h2><p>Tỉ số khả dĩ nhất theo mô hình là <strong>'
		. $e( $hn . ' ' . $p['score'] . ' ' . $an ) . '</strong>. Các kịch bản tiếp theo:</p><ul>';
	foreach ( array_slice( $p['scores'], 0, 4 ) as $sc ) {
		echo '<li>' . $e( $hn . ' ' . $sc[0] . ' ' . $an ) . ': ' . $e( ck_vn_num( $sc[1], 1 ) ) . '%</li>';
	}
	echo '</ul>';
	$pol = ck_page_id( 'responsible' ) ? get_permalink( ck_page_id( 'responsible' ) ) : '';
	echo '<p>Theo dõi <a href="' . esc_url( $murl ) . '">trực tiếp ' . $e( $vs ) . '</a> trên ' . $e( $brand )
		. ', xem thêm <a href="' . esc_url( ck_url_standings( $m['league'] ) ) . '">bảng xếp hạng ' . $e( $ln )
		. '</a> và <a href="' . esc_url( home_url( 'lich-thi-dau/' ) ) . '">lịch thi đấu bóng đá</a> mới nhất.</p>';
	echo '<p><em>Nhận định mang tính tham khảo, được tính từ dữ liệu thống kê công khai. '
		. ( $pol ? '<a href="' . esc_url( $pol ) . '">Chơi có trách nhiệm</a>' : 'Chơi có trách nhiệm' )
		. ', không dành cho người dưới 18 tuổi.</em></p>';
	return ob_get_clean();
}

function ck_predict_box( $m, $p = null ) {
	$p = $p ?: ck_predict( $m );
	if ( ! $p ) {
		return '';
	}
	ob_start();
	?>
	<div class="ck-pbox">
		<div class="ck-pbox-1x2">
			<div class="ck-pbar"><i class="ck-h" style="--w:<?php echo (int) $p['h']; ?>%"></i><i class="ck-d" style="--w:<?php echo (int) $p['d']; ?>%"></i><i class="ck-a" style="--w:<?php echo (int) $p['a']; ?>%"></i></div>
			<div class="ck-pbar-l"><span><b><?php echo (int) $p['h']; ?>%</b><?php echo esc_html( $m['home']['name'] ); ?></span><span><b><?php echo (int) $p['d']; ?>%</b>Hòa</span><span><b><?php echo (int) $p['a']; ?>%</b><?php echo esc_html( $m['away']['name'] ); ?></span></div>
		</div>
		<div class="ck-pbox-g">
			<div><small>Bàn kỳ vọng</small><b><?php echo esc_html( $p['xg'][0] . ' – ' . $p['xg'][1] ); ?></b></div>
			<div><small>Kèo châu Á</small><b><?php echo esc_html( $p['ah'] ); ?></b></div>
			<div><small>Tài xỉu</small><b><?php echo esc_html( $p['ou_pick'] ); ?></b></div>
			<div><small>Trên 2,5 bàn</small><b><?php echo (int) $p['over']; ?>%</b></div>
			<div><small>Hai đội ghi bàn</small><b><?php echo (int) $p['btts']; ?>%</b></div>
			<div><small>Lựa chọn</small><b class="ck-grad"><?php echo esc_html( $p['pick'] ); ?></b></div>
		</div>
		<div class="ck-pbox-sc"><small>Tỉ số khả dĩ</small><?php foreach ( $p['scores'] as $i => $s ) : ?><span class="<?php echo 0 === $i ? 'ck-on' : ''; ?>"><b><?php echo esc_html( $s[0] ); ?></b><i><?php echo esc_html( number_format( $s[1], 1, ',', '' ) ); ?>%</i></span><?php endforeach; ?></div>
	</div>
	<?php
	return ob_get_clean();
}

function ck_sk_card( $post, $m = null ) {
	$post = get_post( $post );
	$m = $m ?: ck_sk_match( $post->ID );
	$img = get_the_post_thumbnail( $post, 'medium_large', [ 'alt' => get_the_title( $post ), 'sizes' => '(max-width: 600px) 100vw, 380px' ] );
	ob_start();
	?>
	<a class="ck-skcard" href="<?php echo esc_url( get_permalink( $post ) ); ?>">
		<span class="ck-skcard-v">
			<?php if ( $img ) : ?>
				<?php echo $img; ?>
			<?php elseif ( $m ) : ?>
				<span class="ck-skcard-vs" style="--h:<?php echo (int) ( ( $m['home']['id'] * 47 ) % 360 ); ?>;--a:<?php echo (int) ( ( $m['away']['id'] * 47 ) % 360 ); ?>"><?php echo ck_img( $m['home']['logo'], $m['home']['name'], 'ck-tl', 56 ); ?><em>VS</em><?php echo ck_img( $m['away']['logo'], $m['away']['name'], 'ck-tl', 56 ); ?></span>
			<?php
			else :
				?>
				<span class="ck-skcard-vs ck-skcard-ph" style="--h:<?php echo (int) ( ( $post->ID * 47 ) % 360 ); ?>;--a:<?php echo (int) ( ( $post->ID * 89 + 120 ) % 360 ); ?>"><em><?php echo esc_html( ck_brand() ); ?></em></span>
				<span class="ck-skcard-lg">Kiến thức soi kèo</span>
			<?php endif; ?>
			<?php if ( $m && ! $img ) : ?><span class="ck-skcard-lg"><?php echo esc_html( $m['league']['name'] ); ?></span><?php endif; ?>
		</span>
		<span class="ck-skcard-b">
			<h3 class="ck-skcard-t"><?php echo esc_html( get_the_title( $post ) ); ?></h3>
			<small><?php echo $m ? esc_html( $m['time'] . ' · ' . ck_date_label( $m['date'] ) ) : esc_html( get_the_date( 'd/m/Y', $post ) ); ?></small>
		</span>
	</a>
	<?php
	return ob_get_clean();
}

add_action( 'add_meta_boxes', function () {
	add_meta_box( 'ck_sk_box', 'Trận đấu & kèo', 'ck_sk_metabox', CK_SK_TYPE, 'normal', 'high' );
} );

function ck_sk_metabox( $post ) {
	wp_nonce_field( 'ck_sk_save', 'ck_sk_nonce' );
	$fid = (int) get_post_meta( $post->ID, '_ck_fixture', true );
	$next = array_filter( ck_all_matches(), function ( $m ) { return $m['ts'] > time() - 3 * HOUR_IN_SECONDS; } );
	usort( $next, function ( $a, $b ) {
		return [ $a['league']['prio'], $a['ts'] ] <=> [ $b['league']['prio'], $b['ts'] ];
	} );
	echo '<p><label><b>Trận đấu</b> (chọn hoặc nhập ID trận)</label><br><select name="ck_fixture_sel" style="width:100%"><option value="">— Chọn trận —</option>';
	foreach ( array_slice( $next, 0, 400 ) as $m ) {
		printf(
			'<option value="%d" %s>%s · %s %s – %s vs %s</option>',
			(int) $m['id'],
			selected( $fid, $m['id'], false ),
			esc_html( $m['league']['name'] ),
			esc_html( $m['time'] ),
			esc_html( wp_date( 'd/m', $m['ts'] ) ),
			esc_html( $m['home']['name'] ),
			esc_html( $m['away']['name'] )
		);
	}
	echo '</select></p><p><input type="number" name="ck_fixture" value="' . ( $fid ?: '' )
		. '" placeholder="ID trận (vd 1647403)" style="width:200px"></p>';
	foreach (
		[ '_ck_ah' => 'Kèo châu Á', '_ck_ou' => 'Tài xỉu', '_ck_1x2' => 'Kèo châu Âu (1X2)', '_ck_score' => 'Dự đoán tỉ số', '_ck_pick' => 'Lựa chọn' ] as $k => $label
	) {
		printf(
			'<p><label><b>%s</b><br><input type="text" name="%s" value="%s" style="width:100%%"></label></p>',
			esc_html( $label ),
			esc_attr( $k ),
			esc_attr( get_post_meta( $post->ID, $k, true ) )
		);
	}
	echo '<p class="description">Để trống nội dung bài viết → hệ thống tự sinh nhận định từ dữ liệu BXH &amp; phong độ. Để trống các ô kèo → dùng gợi ý của mô hình.</p>';
}

add_action( 'save_post_' . CK_SK_TYPE, function ( $post_id ) {
	if (
		! isset( $_POST['ck_sk_nonce'] )
			|| ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['ck_sk_nonce'] ) ), 'ck_sk_save' )
			|| ! current_user_can( 'edit_post', $post_id )
	) {
		return;
	}
	$fid = (int) ( $_POST['ck_fixture'] ?? 0 ) ?: (int) ( $_POST['ck_fixture_sel'] ?? 0 );
	update_post_meta( $post_id, '_ck_fixture', $fid );
	if ( $fid ) {
		wp_set_post_categories( $post_id, [ ck_sk_cat() ], true );
	}
	foreach ( [ '_ck_ah', '_ck_ou', '_ck_1x2', '_ck_score', '_ck_pick' ] as $k ) {
		update_post_meta( $post_id, $k, sanitize_text_field( wp_unslash( $_POST[ $k ] ?? '' ) ) );
	}
	ck_sk_snapshot( $post_id );
} );

function ck_sk_snapshot( $post_id ) {
	$fid = (int) get_post_meta( $post_id, '_ck_fixture', true );
	$m = $fid ? ck_match( $fid ) : null;
	if ( $m ) {
		update_post_meta( $post_id, '_ck_snapshot', $m );
		update_post_meta( $post_id, '_ck_kickoff', (int) $m['ts'] );
	}
}

function ck_sk_existing() {
	$fx = [];
	$days = [];
	foreach (
		get_posts( [
			'post_type' => 'post',
			'post_status' => [ 'publish', 'future', 'draft', 'pending' ],
			'numberposts' => -1,
			'fields' => 'ids',
			'meta_key' => '_ck_fixture'
		] ) as $id
	) {
		$fx[] = (int) get_post_meta( $id, '_ck_fixture', true );
		if ( get_post_meta( $id, '_ck_daily', true ) ) {
			$days[ (string) get_post_meta( $id, '_ck_daily', true ) ] = $id;
		}
	}
	return [ $fx, $days ];
}

function ck_sk_minor( $m ) {
	return (bool) preg_match(
		'/\bU\s?-?\d{2}\b|\bW\b|\bnữ\b|\btrẻ\b|women|youth|reserve|\bII\b|\bB\b$|^Jong\b|\bJong /iu',
		$m['league']['name'] . ' ' . $m['league']['name_en'] . ' ' . $m['home']['name'] . ' ' . $m['away']['name']
	);
}

const CK_SK_LEAGUES = [
	2, 39, 140, 135, 78, 61, 3, 848, 1, 4, 9, 45, 143, 137, 81, 66, 48, 94, 88, 307, 203, 144, 179, 253, 71, 128,
	98, 292, 340, 17, 169, 262, 188, 40
];

function ck_sk_warm( $dates ) {
	ck_fx_warm( $dates );
	$count = [];
	foreach ( $dates as $d ) {
		foreach ( ck_fx_index( $d ) as $row ) {
			$count[ $row[2] ] = ( $count[ $row[2] ] ?? 0 ) + 1;
		}
	}
	arsort( $count );
	$ids = array_merge( array_intersect( CK_SK_LEAGUES, array_keys( $count ) ), array_slice( array_keys( $count ), 0, 12 ) );
	ck_prefetch( array_map( function ( $id ) { return 'standings/' . $id . '.json'; }, array_unique( $ids ) ) );
}

function ck_sk_pick_day( $date, $done = [], $recent = [], $after = 0 ) {
	$now = max( time(), $after );
	$from = ( new DateTime( $date . ' 06:00:00', wp_timezone() ) )->getTimestamp();
	$to = $from + DAY_IN_SECONDS;
	$next = gmdate( 'Y-m-d', strtotime( $date . ' 12:00:00' ) + DAY_IN_SECONDS );
	$pool = ck_fixtures_on( $date ) + ck_fixtures_on( $next );
	$list = array_values( array_filter(
		$pool,
		function ( $m ) use ( $now, $done, $from, $to ) {
			return $m['ts'] >= $from
				&& $m['ts'] < $to
				&& 'ns' === ck_state( $m )
				&& $m['ts'] > $now + HOUR_IN_SECONDS
				&& ! in_array( $m['id'], $done, true );
		}
	) );
	$tier = array_flip( CK_SK_LEAGUES );
	$key = function ( $m ) use ( $recent, $tier ) {
		$t = $tier[ $m['league']['id'] ] ?? ( ! empty( $m['hot'] ) ? 60 : 100 );
		return [
			$t + ( in_array( $m['league']['id'], $recent, true ) ? 3 : 0 ) + ( ck_sk_minor( $m ) ? 200 : 0 ),
			-$m['hs'],
			$m['ts']
		];
	};
	usort( $list, function ( $x, $y ) use ( $key ) { return $key( $x ) <=> $key( $y ); } );
	foreach ( array_slice( $list, 0, 30 ) as $m ) {
		$p = ck_predict( $m );
		if ( $p ) {
			return [ $m, $p ];
		}
	}
	return null;
}

function ck_sk_title( $m, $kind = 'Soi kèo' ) {
	return sprintf(
		'%s %s vs %s, %s ngày %s',
		$kind,
		$m['home']['name'],
		$m['away']['name'],
		str_replace( ':', 'h', wp_date( 'H:i', $m['ts'] ) ),
		wp_date( 'd/m', $m['ts'] )
	);
}

function ck_sk_excerpt( $m, $p, $kind = 'Soi kèo' ) {
	$d = sprintf(
		'%s %s vs %s %s %s (%s): phân tích phong độ, BXH, kèo châu Á %s, %s và dự đoán tỉ số %s.',
		$kind,
		$m['home']['name'],
		$m['away']['name'],
		wp_date( 'H:i', $m['ts'] ),
		wp_date( 'd/m', $m['ts'] ),
		$m['league']['name'],
		$p['ah'],
		mb_strtolower( $p['ou_pick'] ),
		$p['score']
	);
	return mb_strlen( $d ) > 170
		? sprintf(
			'%s %s vs %s %s: phong độ, kèo châu Á, tài xỉu và dự đoán tỉ số %s.',
			$kind,
			$m['home']['name'],
			$m['away']['name'],
			wp_date( 'd/m', $m['ts'] ),
			$p['score']
		)
		: $d;
}

function ck_sk_seo_meta( $id, $m, $p, $kind = 'Soi kèo' ) {
	$vs = $m['home']['name'] . ' vs ' . $m['away']['name'];
	$other = 'Soi kèo' === $kind ? 'nhận định' : 'soi kèo';
	update_post_meta( $id, 'rank_math_focus_keyword', mb_strtolower( $kind . ' ' . $vs . ',' . $other . ' ' . $vs ) );
	update_post_meta( $id, 'rank_math_description', ck_sk_excerpt( $m, $p, $kind ) );
	update_post_meta( $id, 'rank_math_title', '%title% %sep% ' . $m['league']['name'] );
}


add_filter( 'manage_' . CK_SK_TYPE . '_posts_columns', function ( $c ) {
	return array_slice( $c, 0, 2, true ) + [ 'ck_fx' => 'Trận đấu' ] + array_slice( $c, 2, null, true );
} );
add_action(
	'manage_' . CK_SK_TYPE . '_posts_custom_column',
	function ( $col, $id ) {
		if ( 'ck_fx' === $col ) {
			$m = ck_sk_match( $id );
			echo $m
				? esc_html(
					$m['home']['name'] . ' vs ' . $m['away']['name'] . ' · ' . $m['time'] . ' ' . wp_date( 'd/m', $m['ts'] )
				)
				: '—';
		}
	},
	10,
	2
);

function ck_sk_json( $post ) {
	$post = get_post( $post );
	$m = ck_sk_match( $post->ID );
	$p = $m ? ck_predict( $m ) : null;
	$tips = ck_sk_tips( $post->ID );
	return [
		'id' => $post->ID,
		'title' => get_the_title( $post ),
		'link' => get_permalink( $post ),
		'date' => get_post_time( 'c', true, $post ),
		'excerpt' => wp_strip_all_tags( get_the_excerpt( $post ) ),
		'thumb' => get_the_post_thumbnail_url( $post, 'large' ) ?: null,
		'auto' => (bool) get_post_meta( $post->ID, '_ck_auto', true ),
		'tips' => array_values( $tips ),
		'match' => $m ? ck_match_arr( $m ) + [ 'url' => ck_url_match( $m ) ] : null,
		'predict' => $p ? array_diff_key( $p, [ 'hs' => 1, 'as' => 1 ] ) : null,
	];
}

function ck_match_full( $m ) {
	$td = ck_match_table_data( $m );
	$p = ck_predict( $m );
	$q = ! empty( $m['id'] ) ? ck_sk_posts( [ 'fixture' => $m['id'], 'per_page' => 10 ] ) : null;
	$arts = $q ? array_map( 'ck_sk_json', $q->posts ) : [];
	return [
		'match' => ck_match_arr( $m ) + [
			'url' => ck_url_match( $m ),
			'referee' => $m['ref'] ?? '',
			'venue' => $m['venue'] ?? '',
			'city' => $m['city'] ?? '',
			'round' => $m['round'] ?? '',
			'season' => $m['season'] ?? '',
			'periods' => [ 'first' => $m['p1'] ?? 0, 'second' => $m['p2'] ?? 0 ],
			'score' => [
				'ht' => [ $m['hth'] ?? '', $m['hta'] ?? '' ],
				'ft' => [ $m['fth'] ?? '', $m['fta'] ?? '' ],
				'et' => [ $m['eth'] ?? '', $m['eta'] ?? '' ],
				'pen' => [ $m['pnh'] ?? '', $m['pna'] ?? '' ],
			],
			'corners' => $m['corners'] ?? [],
			'votes' => $m['votes'] ?? [],
			'views' => $m['views'] ?? 0,
			'coaches' => $m['coaches'] ?? [],
		],
		'standings' => $td['st']
			? [
				'season' => $td['st']['season'],
				'home' => array_values( $td['hrows'] ),
				'away' => array_values( $td['arows'] ),
			]
			: null,
		'history' => [ 'home' => $td['hhist'], 'away' => $td['ahist'] ],
		'predict' => $p ? array_diff_key( $p, [ 'hs' => 1, 'as' => 1 ] ) : null,
		'articles' => $arts,
	];
}

add_action( 'rest_api_init', function () {
	register_rest_route( 'ck/v1', '/soikeo', [
		'methods' => 'GET',
		'permission_callback' => '__return_true',
		'args' => [
			'fixture' => [ 'type' => 'integer' ],
			'per_page' => [ 'type' => 'integer', 'default' => 12, 'maximum' => 50 ],
			'page' => [ 'type' => 'integer', 'default' => 1 ],
		],
		'callback' => function ( WP_REST_Request $r ) {
			$q = ck_sk_posts( [
				'fixture' => (int) $r['fixture'],
				'per_page' => min( 50, (int) $r['per_page'] ),
				'page' => max( 1, (int) $r['page'] ),
				'paged' => true
			] );
			$res = rest_ensure_response( [
				'total' => (int) $q->found_posts,
				'pages' => (int) $q->max_num_pages,
				'items' => array_map( 'ck_sk_json', $q->posts )
			] );
			$res->header( 'Cache-Control', 'public, max-age=120' );
			return $res;
		},
	] );
	register_rest_route( 'ck/v1', '/match/(?P<code>[a-zA-Z0-9]+)', [
		'methods' => 'GET',
		'permission_callback' => '__return_true',
		'callback' => function ( WP_REST_Request $r ) {
			$m = ck_resolve_code( (string) $r['code'] );
			if ( ! $m ) {
				return new WP_Error( 'not_found', 'Không tìm thấy trận.', [ 'status' => 404 ] );
			}
			$res = rest_ensure_response( ck_match_full( $m ) );
			$res->header( 'Cache-Control', 'public, max-age=30' );
			return $res;
		},
	] );
	register_rest_route( 'ck/v1', '/predict/(?P<id>\d+)', [
		'methods' => 'GET',
		'permission_callback' => '__return_true',
		'callback' => function ( WP_REST_Request $r ) {
			$m = ck_match( (int) $r['id'] );
			$p = $m ? ck_predict( $m ) : null;
			if ( ! $p ) {
				return new WP_Error( 'no_data', 'Chưa đủ dữ liệu dự đoán.', [ 'status' => 404 ] );
			}
			return rest_ensure_response( [
				'match' => ck_match_arr( $m ),
				'predict' => array_diff_key( $p, [ 'hs' => 1, 'as' => 1 ] ),
				'html' => ck_auto_preview( $m )
			] );
		},
	] );
} );

add_filter( 'ck_cover_match', function ( $x, $post_id ) {
	$m = get_post_meta( $post_id, '_ck_snapshot', true );
	if ( ! is_array( $m ) || empty( $m['home']['name'] ) ) {
		return $x;
	}
	$side = function ( $t ) { return [ 'name' => $t['name'], 'crest' => (string) ( $t['logo'] ?? '' ) ]; };
	return [
		'kind' => ck_sk_kind( get_post_meta( $post_id, '_ck_daily', true ) ),
		'league' => $m['league']['name'] . ( ! empty( $m['round'] ) ? ' · ' . ck_round_vi( $m['round'] ) : '' ),
		'time' => wp_date( 'H:i', $m['ts'] ),
		'date' => wp_date( 'd/m/Y', $m['ts'] ),
		'day' => wp_date( 'd/m/Y', $m['ts'] ),
		'home' => $side( $m['home'] ),
		'away' => $side( $m['away'] ),
	];
}, 10, 2 );

add_filter( 'the_author', function ( $name ) {
	$p = get_post();
	return $p && 'post' === $p->post_type && get_post_meta( $p->ID, '_ck_auto', true )
		? 'Ban biên tập ' . ck_brand()
		: $name;
} );
add_filter(
	'get_the_author_display_name',
	function ( $name, $uid ) {
		$p = get_post();
		return ! is_admin() && $p && 'post' === $p->post_type && get_post_meta( $p->ID, '_ck_auto', true )
			? 'Ban biên tập ' . ck_brand()
			: $name;
	},
	10,
	2
);

const CK_SK_SECTIONS = [
	'phong-do' => 'phong do|form|doi dau|lich su',
	'bxh' => 'bang xep hang|bxh|vi tri',
	'du-doan' => 'du doan|xac suat|keo|ty le|ti le',
];

function ck_sk_form_html( $m ) {
	$out = '';
	foreach ( [ 'home', 'away' ] as $s ) {
		$list = ck_sk_recent( $m[ $s ]['id'], $m );
		if ( ! $list ) {
			continue;
		}
		$form = '';
		foreach ( $list as $x ) {
			$home = (int) $x['home']['id'] === (int) $m[ $s ]['id'];
			$gf = (int) ( $home ? $x['gh'] : $x['ga'] );
			$ga = (int) ( $home ? $x['ga'] : $x['gh'] );
			$form .= $gf > $ga ? 'W' : ( $gf < $ga ? 'L' : 'D' );
		}
		$out .= '<div class="ck-lgroup"><div class="ck-lgroup-h"><span class="ck-lgroup-name">'
			. ck_img( $m[ $s ]['logo'], $m[ $s ]['name'], 'ck-tl', 22 ) . '<span><b>' . esc_html( $m[ $s ]['name'] )
			. '</b><small>5 trận gần nhất</small></span></span>' . '<span class="ck-fl">' . ck_form_html( $form )
			. '</span></div>' . '<div class="ck-lgroup-b">' . implode( '', array_map( 'ck_match_row', $list ) )
			. '</div></div>';
	}
	return $out;
}

function ck_sk_table_html( $m, $td ) {
	if ( ! $td || ( ! $td['h'] && ! $td['a'] ) ) {
		return '';
	}
	$rows = array_filter( [ $td['h'], $td['a'] ] );
	usort( $rows, function ( $a, $b ) { return $a['rk'] <=> $b['rk']; } );
	return ck_standings_table( [ 'groups' => [ trim( $rows[0]['group'] ) => $rows ] ], [
		$m['home']['id'],
		$m['away']['id']
	] ) . '<p><a href="' . esc_url( ck_url_standings( $m['league'] ) ) . '">Xem BXH ' . esc_html( $m['league']['name'] )
		. ' đầy đủ →</a></p>';
}

function ck_sk_sections( $m, $p, $td ) {
	return array_filter( [
		'phong-do' => ck_sk_form_html( $m ),
		'bxh' => ck_sk_table_html( $m, $td ),
		'du-doan' => $p ? ck_predict_box( $m, $p ) : '',
	] );
}

function ck_sk_insert( $html, $sections ) {
	$used = [];
	if ( ! $sections || '' === $html ) {
		return [ $html, $used ];
	}
	$html = preg_replace_callback(
		'~<h2\b[^>]*>(.*?)</h2\s*>~is',
		function ( $h ) use ( $sections, &$used ) {
			$title = strtolower( remove_accents(
				wp_strip_all_tags( html_entity_decode( $h[1], ENT_QUOTES | ENT_HTML5, 'UTF-8' ) )
			) );
			$out = $h[0];
			foreach ( CK_SK_SECTIONS as $key => $pattern ) {
				if ( ! isset( $used[ $key ] ) && isset( $sections[ $key ] ) && preg_match( '/' . $pattern . '/', $title ) ) {
					$used[ $key ] = true;
					$out .= '<div class="ck-sk-ebox ck-is-' . esc_attr( $key ) . '">' . $sections[ $key ] . '</div>';
				}
			}
			return $out;
		},
		$html
	);
	return [ $html, $used ];
}
