<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function generate_xoso_vietlott_listed( $game ) {
	return isset( generate_xoso_vietlott_route_configs()[ $game ] ) && ! in_array( $game, Xoso_URLs::products(), true );
}

function generate_xoso_vietlott_list( $game ) {
	static $memo = array();
	if ( isset( $memo[ $game ] ) ) {
		return $memo[ $game ];
	}
	$items = array_values( array_filter(
		(array) ( xp_api_fetch( 'vietlott/' . $game . '.json' )['data']['items'] ?? array() ),
		static function ( $item ) {
			return ! empty( $item['ky'] ) && ! empty( $item['d'] );
		}
	) );
	foreach ( (array) ( xp_api_fetch( 'index.json' )['data']['items'] ?? array() ) as $latest ) {
		if ( $game !== ( $latest['r'] ?? '' ) || empty( $latest['ky'] ) || empty( $latest['d'] ) ) {
			continue;
		}
		if ( $items && (string) $items[0]['ky'] === (string) $latest['ky'] ) {
			$items[0] = $latest;
		} elseif ( ! $items || (int) $latest['ky'] > (int) $items[0]['ky'] ) {
			array_unshift( $items, $latest );
		}
	}
	return $memo[ $game ] = $items;
}

function generate_xoso_vietlott_full( $game, $draw ) {
	$ky = (string) ( $draw['ky'] ?? '' );
	if ( ! empty( $draw['prizes'] ) || ! preg_match( '/^[0-9]{3,8}$/D', $ky ) ) {
		return $draw;
	}
	$full = xp_api_fetch( 'vietlott/' . $game . '/' . $ky . '.json' )['data']['items'][0] ?? null;
	return is_array( $full ) && (string) ( $full['ky'] ?? '' ) === $ky ? $full : $draw;
}

function generate_xoso_vietlott_draw( $game, $ky ) {
	static $memo = array();
	$key = $game . ':' . $ky;
	if ( array_key_exists( $key, $memo ) ) {
		return $memo[ $key ];
	}
	$list = generate_xoso_vietlott_list( $game );
	$top = (string) ( $list[0]['ky'] ?? '' );
	if ( ! preg_match( '/^[0-9]{3,8}$/D', $ky ) || '' === $top || strlen( $ky ) !== strlen( $top ) || (int) $ky > (int) $top ) {
		return $memo[ $key ] = null;
	}
	$draw = null;
	foreach ( $list as $item ) {
		if ( (string) $item['ky'] === $ky ) {
			$draw = $item;
			break;
		}
	}
	$draw = generate_xoso_vietlott_full( $game, $draw ?? array( 'ky' => $ky ) );
	if ( empty( $draw['d'] ) ) {
		return $memo[ $key ] = null;
	}
	$width = strlen( $ky );
	return $memo[ $key ] = array(
		'draw' => $draw,
		'prev' => (int) $ky > 1 ? str_pad( (string) ( (int) $ky - 1 ), $width, '0', STR_PAD_LEFT ) : '',
		'next' => (int) $ky < (int) $top ? str_pad( (string) ( (int) $ky + 1 ), $width, '0', STR_PAD_LEFT ) : ''
	);
}

function generate_xoso_vietlott_draw_url( $game, $ky ) {
	return Xoso_URLs::url( 'vietlott/' . generate_xoso_vietlott_route_configs()[ $game ]['slug'] . '/ky-' . $ky );
}

function generate_xoso_vietlott_money( $value ) {
	return is_numeric( $value ) ? number_format( (float) $value, 0, ',', '.' ) . 'đ' : '–';
}

function generate_xoso_vietlott_rule( $rule ) {
	$rule = trim( (string) $rule );
	if ( preg_match( '/^O[O +|\/]*$/D', $rule ) ) {
		if ( false !== strpos( $rule, '/' ) ) {
			return 'Trùng số đặc biệt';
		}
		$parts = preg_split( '/[+|]/', $rule );
		return substr_count( $parts[0], 'O' ) . ' số' . ( isset( $parts[1] ) ? ' + số đặc biệt' : '' );
	}
	return $rule;
}

function generate_xoso_vietlott_lookup( $code ) {
	$found = array();
	foreach ( generate_xoso_vietlott_route_configs() as $game => $config ) {
		if ( generate_xoso_vietlott_listed( $game ) ) {
			if ( '' === ltrim( $code, '0' ) ) {
				continue;
			}
			$top = (string) ( generate_xoso_vietlott_list( $game )[0]['ky'] ?? '' );
			$ky = str_pad( ltrim( $code, '0' ), strlen( $top ), '0', STR_PAD_LEFT );
			$draw = '' !== $top && strlen( $ky ) === strlen( $top ) ? generate_xoso_vietlott_draw( $game, $ky ) : null;
			if ( $draw ) {
				$found[] = array( $config['label'], $draw['draw'], generate_xoso_vietlott_draw_url( $game, $ky ) );
			}
			continue;
		}
		$archive = generate_xoso_get_province_archive( $game );
		$items = is_wp_error( $archive ) ? array() : (array) $archive['data']['items'];
		foreach ( $items as $item ) {
			if ( ! empty( $item['ky'] ) && ltrim( (string) $item['ky'], '0' ) === ltrim( $code, '0' ) ) {
				$found[] = array( $config['label'], $item, Xoso_URLs::draw_url( $game, $item, $items ) );
			}
		}
	}
	return array_values( array_filter(
		$found,
		static function ( $match ) {
			return '' !== $match[2];
		}
	) );
}

function generate_xoso_vietlott_lookup_code() {
	return 'POST' === strtoupper( $_SERVER['REQUEST_METHOD'] ?? 'GET' ) && isset( $_POST['ma_ky'] )
		? substr( preg_replace( '/[^0-9]/', '', generate_xoso_scalar_input( $_POST['ma_ky'] ) ), 0, 8 )
		: '';
}

function generate_xoso_vietlott_lookup_redirect() {
	$code = generate_xoso_vietlott_lookup_code();
	if ( '' === $code || 'vietlott' !== generate_xoso_current_region_archive_key() ) {
		return;
	}
	$found = generate_xoso_vietlott_lookup( $code );
	if ( 1 === count( $found ) ) {
		wp_safe_redirect( $found[0][2], 303 );
		exit;
	}
}
add_action( 'template_redirect', 'generate_xoso_vietlott_lookup_redirect', 5 );

function generate_xoso_render_vietlott_lookup() {
	$code = generate_xoso_vietlott_lookup_code();
	echo '<section id="xp-lich-mo-thuong-vietlott" class="xp-vietlott-schedule"><h2>Lịch mở thưởng Vietlott</h2><ul class="xp-vietlott-when">';
	foreach ( generate_xoso_vietlott_route_configs() as $game => $config ) {
		echo '<li><a href="' . esc_url( generate_xoso_vietlott_game_url( $game ) ) . '">' . esc_html( $config['label'] ) . '</a>: '
			. esc_html( $config['when'] ) . '</li>';
	}
	echo '</ul></section><h2 id="xp-tra-cuu-vietlott">Tra cứu kết quả Vietlott theo kỳ</h2><form method="post" action="'
		. esc_url( generate_xoso_page_link( 'vietlott' ) )
		. '#xp-tra-cuu-vietlott"><label>Mã kỳ <input name="ma_ky" inputmode="numeric" pattern="[0-9]+" maxlength="8" required value="'
		. esc_attr( $code )
		. '"></label><button type="submit">Tra cứu</button></form>';
	if ( '' === $code ) {
		return;
	}
	$found = generate_xoso_vietlott_lookup( $code );
	if ( ! $found ) {
		echo '<p class="xp-live-error">Không tìm thấy kỳ ' . esc_html( $code ) . ' trong dữ liệu Vietlott hiện có.</p>';
		return;
	}
	echo '<ul class="xp-vietlott-found">';
	foreach ( $found as $match ) {
		echo '<li><a href="' . esc_url( $match[2] ) . '">' . esc_html( $match[0] . ' kỳ ' . $match[1]['ky'] ) . '</a> – '
			. esc_html( generate_xoso_live_date( $match[1]['d'] ?? '' ) ) . '</li>';
	}
	echo '</ul>';
}

function generate_xoso_render_vietlott_prize_groups( $groups ) {
	foreach ( $groups as $group ) {
		$tiers = (array) ( $group['tiers'] ?? array() );
		$ruled = (bool) array_filter( array_column( $tiers, 'rule' ) );
		if ( count( $groups ) > 1 ) {
			echo '<h3 class="xp-vietlott-group">' . esc_html( (string) ( $group['name'] ?? '' ) ) . '</h3>';
		}
		echo '<div class="xp-vietlott-scroll"><table class="xp-vietlott-prizes"><thead><tr><th scope="col">Giải thưởng</th>'
			. ( $ruled ? '<th scope="col">Điều kiện</th>' : '' )
			. '<th scope="col">Trúng giải</th><th scope="col">Giá trị giải</th></tr></thead><tbody>';
		foreach ( $tiers as $tier ) {
			echo '<tr><th scope="row">' . esc_html( (string) ( $tier['name'] ?? '' ) ) . '</th>'
				. ( $ruled ? '<td>' . esc_html( generate_xoso_vietlott_rule( $tier['rule'] ?? '' ) ) . '</td>' : '' )
				. '<td>' . esc_html( is_numeric( $tier['winners'] ?? null ) ? number_format( (float) $tier['winners'], 0, ',', '.' ) : '–' ) . '</td>'
				. '<td>' . esc_html( generate_xoso_vietlott_money( $tier['value'] ?? null ) ) . '</td></tr>';
		}
		echo '</tbody></table></div>';
	}
}

function generate_xoso_render_vietlott_draw_nav( $game, $prev, $next ) {
	echo '<nav class="xp-date-navigation" aria-label="Kỳ trước và kỳ sau">';
	echo $prev ? '<a rel="prev" href="' . esc_url( $prev[1] ) . '">← Kỳ ' . esc_html( $prev[0] ) . '</a>' : '<span></span>';
	echo '<a href="' . esc_url( generate_xoso_vietlott_game_url( $game ) ) . '">Các kỳ '
		. esc_html( generate_xoso_vietlott_route_configs()[ $game ]['label'] ) . '</a>';
	echo $next ? '<a rel="next" href="' . esc_url( $next[1] ) . '">Kỳ ' . esc_html( $next[0] ) . ' →</a>' : '<span></span>';
	echo '</nav>';
}

function generate_xoso_vietlott_numbers( $draw ) {
	$out = '';
	foreach ( (array) ( $draw['numbers'] ?? array() ) as $number ) {
		$out .= '<strong>' . esc_html( (string) $number ) . '</strong>';
	}
	if ( ! empty( $draw['special'] ) ) {
		$out .= '<strong class="xp-lottery-ball-special">' . esc_html( (string) $draw['special'] ) . '</strong>';
	}
	return $out;
}

function generate_xoso_vietlott_digit_rows() {
	return array( 'db' => 'Giải Đặc biệt', 'g1' => 'Giải Nhất', 'g2' => 'Giải Nhì', 'g3' => 'Giải Ba' );
}

function generate_xoso_vietlott_trios( $numbers ) {
	$out = '';
	foreach ( (array) $numbers as $number ) {
		$out .= '<b>' . esc_html( (string) $number ) . '</b>';
	}
	return '<span class="xp-vietlott-trios">' . $out . '</span>';
}

function generate_xoso_render_vietlott_draw_body( $game, $draw ) {
	$type = generate_xoso_vietlott_route_configs()[ $game ]['type'];
	if ( 'digits' === $type ) {
		echo '<div class="xp-vietlott-scroll"><table class="xp-vietlott-prizes xp-vietlott-digits"><tbody>';
		foreach ( generate_xoso_vietlott_digit_rows() as $key => $label ) {
			echo '<tr><th scope="row">' . esc_html( $label ) . '</th><td>'
				. generate_xoso_vietlott_trios( $draw['pr'][ $key ] ?? array() ) . '</td></tr>';
		}
		echo '</tbody></table></div>';
		return;
	}
	echo '<div class="xp-lottery-balls' . ( 'keno' === $type ? ' xp-lottery-balls-keno' : '' ) . '">'
		. generate_xoso_vietlott_numbers( $draw ) . '</div>';
	$facts = array();
	if ( 'keno' === $type ) {
		foreach ( array( 'even' => 'Chẵn', 'odd' => 'Lẻ', 'big' => 'Lớn', 'small' => 'Nhỏ' ) as $key => $label ) {
			$facts[ $label ] = (string) ( $draw['stats'][ $key ] ?? 0 );
		}
	} elseif ( 'bingo' === $type ) {
		$facts = array( 'Tổng' => (string) ( $draw['total'] ?? '' ), 'Kết quả' => (string) ( $draw['size'] ?? '' ) );
	} elseif ( isset( $draw['jackpot'] ) ) {
		$facts = array( 'Jackpot' => generate_xoso_vietlott_money( $draw['jackpot'] ) );
	}
	if ( $facts ) {
		echo '<div class="xp-vietlott-jackpots">';
		foreach ( $facts as $label => $value ) {
			echo '<p><span>' . esc_html( $label ) . '</span><b>' . esc_html( $value ) . '</b></p>';
		}
		echo '</div>';
	}
}

function generate_xoso_render_vietlott_draw_card( $game, $draw, $full ) {
	$config = generate_xoso_vietlott_route_configs()[ $game ];
	$day = generate_xoso_live_weekday( $draw['d'] ?? '' );
	$ky = (string) ( $draw['ky'] ?? '' );
	?>
	<section class="xp-vietlott-card">
		<header>
			<h2><a href="<?php echo esc_url( generate_xoso_vietlott_game_url( $game ) ); ?>">Xổ số <?php echo esc_html( $config['label'] ); ?></a> <span class="xp-heading-separator" aria-hidden="true">»</span> <?php echo esc_html( $day['label'] ); ?> Ngày <?php echo esc_html( generate_xoso_live_date( $draw['d'] ?? '' ) ); ?></h2>
			<?php if ( '' !== $ky ) : ?><span><a href="<?php echo esc_url( generate_xoso_vietlott_draw_url( $game, $ky ) ); ?>">Kỳ <?php echo esc_html( $ky ); ?></a></span><?php endif; ?>
		</header>
		<?php generate_xoso_render_vietlott_draw_body( $game, $draw ); ?>
		<?php if ( $full ) : ?>
			<?php generate_xoso_render_vietlott_prize_groups( (array) ( $draw['prizes'] ?? array() ) ); ?>
			<?php generate_xoso_render_result_navigation( 'vietlott' ); ?>
		<?php endif; ?>
	</section>
	<?php
}

function generate_xoso_vietlott_history_cells( $game, $draw ) {
	$type = generate_xoso_vietlott_route_configs()[ $game ]['type'];
	if ( 'digits' === $type ) {
		return array(
			generate_xoso_vietlott_trios( $draw['pr']['db'] ?? array() ),
			generate_xoso_vietlott_trios( $draw['pr']['g1'] ?? array() )
		);
	}
	$balls = '<span class="xp-vietlott-trios">' . generate_xoso_vietlott_numbers( $draw ) . '</span>';
	if ( 'keno' === $type ) {
		return array(
			$balls,
			esc_html( ( $draw['stats']['even'] ?? 0 ) . ' / ' . ( $draw['stats']['odd'] ?? 0 ) ),
			esc_html( ( $draw['stats']['big'] ?? 0 ) . ' / ' . ( $draw['stats']['small'] ?? 0 ) )
		);
	}
	if ( 'bingo' === $type ) {
		return array( $balls, esc_html( (string) ( $draw['total'] ?? '' ) ), esc_html( (string) ( $draw['size'] ?? '' ) ) );
	}
	return array( $balls, esc_html( generate_xoso_vietlott_money( $draw['jackpot'] ?? null ) ) );
}

function generate_xoso_vietlott_history_heads( $game ) {
	return array(
		'digits' => array( 'Giải Đặc biệt', 'Giải Nhất' ),
		'keno' => array( '20 số trúng', 'Chẵn / Lẻ', 'Lớn / Nhỏ' ),
		'bingo' => array( 'Bộ số', 'Tổng', 'Kết quả' ),
		'jackpot' => array( 'Bộ số', 'Jackpot' )
	)[ generate_xoso_vietlott_route_configs()[ $game ]['type'] ];
}

function generate_xoso_render_vietlott_history( $game, $draws ) {
	if ( ! $draws ) {
		return;
	}
	echo '<section class="xp-vietlott-history"><h2>Các kỳ ' . esc_html( generate_xoso_vietlott_route_configs()[ $game ]['label'] )
		. ' gần đây</h2><div class="xp-vietlott-scroll"><table class="xp-vietlott-prizes"><thead><tr><th scope="col">Kỳ</th><th scope="col">Ngày</th>';
	foreach ( generate_xoso_vietlott_history_heads( $game ) as $head ) {
		echo '<th scope="col">' . esc_html( $head ) . '</th>';
	}
	echo '</tr></thead><tbody>';
	foreach ( $draws as $draw ) {
		echo '<tr><th scope="row"><a href="' . esc_url( generate_xoso_vietlott_draw_url( $game, (string) $draw['ky'] ) ) . '">'
			. esc_html( (string) $draw['ky'] ) . '</a></th><td>' . esc_html( generate_xoso_live_date( $draw['d'] ) ) . '</td><td>'
			. implode( '</td><td>', generate_xoso_vietlott_history_cells( $game, $draw ) ) . '</td></tr>';
	}
	echo '</tbody></table></div></section>';
}

function generate_xoso_render_vietlott_game( $game ) {
	$ky = (string) get_query_var( 'xu_draw' );
	if ( '' !== $ky ) {
		$found = generate_xoso_vietlott_draw( $game, $ky );
		if ( ! $found ) {
			return;
		}
		generate_xoso_render_vietlott_draw_nav(
			$game,
			$found['prev'] ? array( $found['prev'], generate_xoso_vietlott_draw_url( $game, $found['prev'] ) ) : null,
			$found['next'] ? array( $found['next'], generate_xoso_vietlott_draw_url( $game, $found['next'] ) ) : null
		);
		generate_xoso_render_vietlott_draw_card( $game, $found['draw'], true );
		return;
	}
	$list = generate_xoso_vietlott_list( $game );
	if ( ! $list ) {
		echo '<p class="xp-live-error">Chưa tải được kết quả ' . esc_html( generate_xoso_vietlott_route_configs()[ $game ]['label'] ) . ', vui lòng thử lại sau ít phút.</p>';
		return;
	}
	generate_xoso_render_vietlott_draw_card( $game, generate_xoso_vietlott_full( $game, $list[0] ), true );
	generate_xoso_render_vietlott_history(
		$game,
		array_slice( $list, 1, in_array( generate_xoso_vietlott_route_configs()[ $game ]['type'], array( 'keno', 'bingo' ), true ) ? 60 : 30 )
	);
}

function generate_xoso_render_vietlott_others() {
	$cards = array();
	foreach ( array_keys( generate_xoso_vietlott_route_configs() ) as $game ) {
		$latest = generate_xoso_vietlott_listed( $game ) ? ( generate_xoso_vietlott_list( $game )[0] ?? null ) : null;
		if ( $latest ) {
			$cards[ $game ] = $latest;
		}
	}
	if ( ! $cards ) {
		return;
	}
	echo '<section class="xp-vietlott-others"><h2>Kết quả các sản phẩm Vietlott khác</h2><div class="xp-vietlott-grid">';
	foreach ( $cards as $game => $draw ) {
		generate_xoso_render_vietlott_draw_card( $game, $draw, false );
	}
	echo '</div></section>';
}

function generate_xoso_vietlott_product_neighbours( $game, $ky ) {
	$archive = generate_xoso_get_province_archive( $game );
	$items = is_wp_error( $archive ) ? array() : (array) $archive['data']['items'];
	$prev = $next = null;
	foreach ( $items as $item ) {
		$id = (string) ( $item['ky'] ?? '' );
		if ( '' === $id ) {
			continue;
		}
		if ( (int) $id < (int) $ky && ( ! $prev || (int) $id > (int) $prev['ky'] ) ) {
			$prev = $item;
		}
		if ( (int) $id > (int) $ky && ( ! $next || (int) $id < (int) $next['ky'] ) ) {
			$next = $item;
		}
	}
	$link = static function ( $item ) use ( $game, $items ) {
		$url = $item ? Xoso_URLs::draw_url( $game, $item, $items ) : '';
		return $url ? array( (string) $item['ky'], $url ) : null;
	};
	return array( $link( $prev ), $link( $next ) );
}
