<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

function tkx_page_defs(): array {
	$defs = array(
		'home'     => array( '', 'home', array(), '' ),
		'region:mb' => array( 'xo-so-mien-bac', 'region', array( 'region' => 'mb' ), '' ),
		'region:mt' => array( 'xo-so-mien-trung', 'region', array( 'region' => 'mt' ), '' ),
		'region:mn' => array( 'xo-so-mien-nam', 'region', array( 'region' => 'mn' ), '' ),
	);
	foreach ( array_keys( tkx_provinces() ) as $slug ) {
		$defs[ 'province:' . $slug ] = array( 'xo-so-' . $slug, 'province', array( 'province' => $slug ), '' );
	}
	$defs['vietlott'] = array( 'vietlott', 'vietlott_hub', array(), '' );
	foreach ( tkx_vl_games() as $game => $g ) {
		$defs[ 'vietlott:' . $game ] = array( $g['slug'], 'vietlott', array( 'game' => $game ), 'vietlott' );
	}
	$defs['stats']    = array( 'thong-ke', 'stats_hub', array(), '' );
	foreach ( tkx_regions() as $region => $r ) {
		foreach ( array_keys( tkx_weekdays() ) as $wd ) {
			$defs[ 'weekday:' . $region . ':' . $wd ] = array( basename( untrailingslashit( tkx_url_region_weekday( $region, $wd ) ) ), 'region_weekday', array( 'region' => $region, 'weekday' => $wd ), 'region:' . $region );
		}
	}
	foreach ( array_keys( tkx_stat_types() ) as $type ) {
		foreach ( tkx_stat_targets() as $target ) {
			$defs[ 'stat:' . $type . ':' . $target ] = array( basename( untrailingslashit( tkx_url_stats( $type, $target ) ) ), 'stats', array( 'stat' => $type, 'target' => $target ), 'stats' );
		}
	}
	$defs['check']    = array( 'do-ve-so', 'check', array(), '' );
	$defs['print']    = array( 'in-ve-so', 'print', array( 'scope' => '3 miền' ), '' );
	$defs['dream']    = array( 'so-mo', 'dream', array(), '' );
	$defs['schedule'] = array( 'lich-mo-thuong', 'schedule', array(), '' );
	$defs['trial']    = array( 'quay-thu-xo-so', 'trial', array( 'region' => 'mb' ), '' );
	$defs['book']     = array( 'so-ket-qua', 'book', array(), '' );
	return $defs;
}

function tkx_route_page_key( array $route ): string {
	$plain = empty( $_GET );
	switch ( $route['type'] ) {
		case 'home':
			return 'home';
		case 'region':
			if ( ! empty( $route['weekday'] ) ) {
				return 'weekday:' . $route['region'] . ':' . $route['weekday'];
			}
			return empty( $route['date'] ) ? 'region:' . $route['region'] : '';
		case 'province':
			return empty( $route['date'] ) ? 'province:' . $route['province'] : '';
		case 'vietlott':
			if ( '' === $route['game'] ) {
				return 'vietlott';
			}
			return empty( $route['date'] ) && empty( $route['ky'] ) ? 'vietlott:' . $route['game'] : '';
		case 'stats':
			if ( 'hub' === $route['stat'] ) {
				return 'stats';
			}
			return in_array( $route['target'], tkx_stat_targets(), true ) ? 'stat:' . $route['stat'] . ':' . $route['target'] : '';
		case 'check':
		case 'print':
		case 'trial':
		case 'book':
			return $plain ? $route['type'] : '';
		case 'dream':
		case 'schedule':
			return $route['type'];
	}
	return '';
}

function tkx_route_content_key( array $route ): string {
	$key = tkx_route_page_key( $route );
	if ( '' !== $key ) {
		return $key;
	}
	switch ( $route['type'] ) {
		case 'region':
			return 'region:' . $route['region'];
		case 'province':
			return 'province:' . $route['province'];
		case 'vietlott':
			return '' === $route['game'] ? 'vietlott' : 'vietlott:' . $route['game'];
		case 'stats':
			return 'stat:' . $route['stat'] . ':' . tkx_target_region( (string) $route['target'] );
		case 'date':
			return 'book';
		case 'check':
		case 'print':
		case 'trial':
		case 'book':
			return $route['type'];
	}
	return '';
}

function tkx_page_ids(): array {
	$ids = get_option( 'tkx_page_ids', array() );
	return is_array( $ids ) ? $ids : array();
}

function tkx_wp_page( string $key ): ?WP_Post {
	$id = (int) ( tkx_page_ids()[ $key ] ?? 0 );
	if ( $id < 1 ) {
		return null;
	}
	$post = get_post( $id );
	return $post && 'publish' === $post->post_status ? $post : null;
}

function tkx_page_slug( string $key ): string {
	$path = tkx_page_defs()[ $key ][0] ?? null;
	if ( null === $path ) {
		return '';
	}
	return '' !== $path ? basename( $path ) : 'trang-chu-xo-so';
}

add_action(
	'tkx_content_imported',
	static function ( array $state, string $mode ): void {
		$defs = tkx_page_defs();
		$ids  = tkx_page_ids();
		foreach ( (array) ( $state['pages'] ?? array() ) as $id ) {
			$id   = (int) $id;
			$key  = $id ? (string) get_post_meta( $id, '_tkx_key', true ) : '';
			$post = $id ? get_post( $id ) : null;
			if ( '' === $key || ! isset( $defs[ $key ] ) || ! $post || 'trash' === $post->post_status ) {
				continue;
			}
			$cur  = (int) ( $ids[ $key ] ?? 0 );
			$bound = $cur && $cur !== $id ? get_post( $cur ) : null;
			if ( $bound && 'publish' === $bound->post_status && get_post_meta( $cur, '_tkx_key', true ) === $key && ! tkx_is_foreign( $cur ) ) {
				continue;
			}
			$ids[ $key ] = $id;
		}
		update_option( 'tkx_page_ids', $ids, true );
		tkx_seed_widgets();
	},
	10,
	2
);

add_filter(
	'tkx_content_state_init',
	static function ( array $state ): array {
		foreach ( tkx_page_ids() as $key => $id ) {
			$slug = tkx_page_slug( (string) $key );
			if ( '' !== $slug && empty( $state['pages'][ $slug ] ) ) {
				$state['pages'][ $slug ] = (int) $id;
			}
		}
		return $state;
	}
);

function tkx_use_page( array $route ): void {
	$key = tkx_route_page_key( $route );
	$def = tkx_page_defs()[ $key ] ?? null;
	$GLOBALS['tkx_page']    = null;
	$GLOBALS['tkx_article'] = tkx_wp_page( tkx_route_content_key( $route ) );
	if ( $def ) {
		$post = tkx_wp_page( $key );
		if ( $post ) {
			$GLOBALS['tkx_page'] = array(
				'post' => $post,
				'case' => $def[1],
			);
		}
	}
}

function tkx_page_copy( string $case, array $copy, string $date ): array {
	$page = $GLOBALS['tkx_page'] ?? null;
	if ( ! $page || $page['case'] !== $case ) {
		return $copy;
	}
	$post  = $page['post'];
	$date  = '' !== $date ? $date : (string) ( $page['date'] ?? tkx_today() );
	$GLOBALS['tkx_page']['date'] = $date;
	$fill  = static fn( string $s ): string => trim( str_replace( array( '{ngay}', '{thu}', '{thang}' ), array( tkx_t_date( $date ), tkx_t_weekday( tkx_date_weekday( $date ) ), substr( $date, 5, 2 ) . '/' . substr( $date, 0, 4 ) ), $s ) );
	$title = (string) $post->post_title;
	if ( '' !== trim( $title ) && $title !== get_post_meta( $post->ID, '_tkx_h1_default', true ) ) {
		$copy['h1'] = $fill( $title );
	}
	foreach ( array( 'title' => '_tkx_title', 'desc' => '_tkx_desc', 'lead' => '_tkx_lead' ) as $field => $meta ) {
		$v = (string) get_post_meta( $post->ID, $meta, true );
		if ( '' === trim( $v ) && 'lead' !== $field ) {
			$v = tkx_rank_math_meta( $post, 'title' === $field ? 'rank_math_title' : 'rank_math_description' );
		}
		if ( '' !== trim( $v ) ) {
			$copy[ $field ] = $fill( $v );
		}
	}
	return $copy;
}

function tkx_rank_math_meta( WP_Post $post, string $meta ): string {
	$v = trim( (string) get_post_meta( $post->ID, $meta, true ) );
	if ( '' !== $v && str_contains( $v, '%' ) && class_exists( '\\RankMath\\Helper' ) ) {
		$v = (string) \RankMath\Helper::replace_vars( $v, $post );
	}
	return $v;
}

function tkx_page_intro(): string {
	$post = $GLOBALS['tkx_article'] ?? null;
	if ( ! $post || '' === trim( (string) $post->post_content ) ) {
		return '';
	}
	$html = (string) apply_filters( 'the_content', $post->post_content );
	$long = str_word_count( wp_strip_all_tags( $html ) ) > 250 || mb_strlen( wp_strip_all_tags( $html ) ) > 1800;
	return '<section class="tkx-slab tkx-textblock' . ( $long ? ' tkx-can-folded' : '' ) . '" data-tkx-intro>' . $html . ( $long ? '<button type="button" class="tkx-textblock-expand" data-tkx-intro-more aria-expanded="false">Xem toàn bộ bài viết</button>' : '' ) . '</section>';
}

add_action(
	'admin_bar_menu',
	static function ( WP_Admin_Bar $bar ): void {
		$post = $GLOBALS['tkx_page']['post'] ?? $GLOBALS['tkx_article'] ?? null;
		if ( $post && ! is_admin() && current_user_can( 'edit_post', $post->ID ) ) {
			$bar->add_node(
				array(
					'id'    => 'edit',
					'title' => 'Sửa trang',
					'href'  => get_edit_post_link( $post->ID ),
				)
			);
		}
	},
	80
);

add_filter(
	'display_post_states',
	static function ( array $states, WP_Post $post ): array {
		if ( 'page' === $post->post_type && get_post_meta( $post->ID, '_tkx_key', true ) ) {
			$states['tkx'] = 'Trang Xổ số';
		}
		return $states;
	},
	10,
	2
);

add_action(
	'add_meta_boxes_page',
	static function ( WP_Post $post ): void {
		if ( ! get_post_meta( $post->ID, '_tkx_key', true ) ) {
			return;
		}
		add_meta_box( 'tkx-seo', 'Xổ số – SEO và dòng phụ', 'tkx_page_box', 'page', 'normal', 'high' );
	}
);

function tkx_page_box( WP_Post $post ): void {
	$key  = (string) get_post_meta( $post->ID, '_tkx_key', true );
	$def  = tkx_page_defs()[ $key ] ?? null;
	$auto = $def ? tkx_copy_default( $def[1], $def[2] + array( 'date' => tkx_today() ) ) : array();
	wp_nonce_field( 'tkx_page_box', 'tkx_page_nonce' );
	echo '<p>Tiêu đề trang là <strong>H1</strong>. Nội dung trang hiện <strong>dưới bảng kết quả</strong>. Tiêu đề SEO và mô tả SEO lấy từ ô <strong>Rank Math</strong> bên dưới; hai ô ở đây chỉ để ghi đè (thường để trống). Để trống tất cả thì theme tự sinh. Dùng <code>{ngay}</code>, <code>{thu}</code>, <code>{thang}</code> cho ngày, thứ, tháng của kỳ đang xem.</p>';
	foreach (
		array(
			'_tkx_title' => array( 'Tiêu đề SEO (thẻ title)', 'title', false ),
			'_tkx_desc'  => array( 'Mô tả SEO (meta description)', 'desc', true ),
			'_tkx_lead'  => array( 'Dòng phụ cạnh H1', 'lead', false ),
		) as $meta => [ $label, $field, $long ]
	) {
		$v  = (string) get_post_meta( $post->ID, $meta, true );
		$ph = (string) ( $auto[ $field ] ?? '' );
		echo '<p><label for="' . esc_attr( $meta ) . '"><strong>' . esc_html( $label ) . '</strong></label><br>';
		if ( $long ) {
			echo '<textarea class="large-text" rows="2" id="' . esc_attr( $meta ) . '" name="' . esc_attr( $meta ) . '" placeholder="' . esc_attr( $ph ) . '">' . esc_textarea( $v ) . '</textarea>';
		} else {
			echo '<input class="large-text" type="text" id="' . esc_attr( $meta ) . '" name="' . esc_attr( $meta ) . '" value="' . esc_attr( $v ) . '" placeholder="' . esc_attr( $ph ) . '">';
		}
		echo '</p>';
	}
	echo '<p>Đường dẫn: <a href="' . esc_url( get_permalink( $post ) ) . '" target="_blank">' . esc_html( get_permalink( $post ) ) . '</a> (do theme quản lý, không đổi).</p>';
}

add_action(
	'save_post_page',
	static function ( int $post_id ): void {
		if ( ! isset( $_POST['tkx_page_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['tkx_page_nonce'] ) ), 'tkx_page_box' ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		foreach ( array( '_tkx_title', '_tkx_desc', '_tkx_lead' ) as $meta ) {
			$v = isset( $_POST[ $meta ] ) ? sanitize_text_field( wp_unslash( $_POST[ $meta ] ) ) : '';
			if ( '' === $v ) {
				delete_post_meta( $post_id, $meta );
			} else {
				update_post_meta( $post_id, $meta, $v );
			}
		}
	}
);

add_filter(
	'wp_insert_post_data',
	static function ( array $data, array $postarr ): array {
		$id = (int) ( $postarr['ID'] ?? 0 );
		if ( $id && 'page' === $data['post_type'] ) {
			$key  = (string) get_post_meta( $id, '_tkx_key', true );
			$path = tkx_page_defs()[ $key ][0] ?? null;
			if ( null !== $path && 'trash' !== $data['post_status'] ) {
				$data['post_name'] = '' !== $path ? $path : 'trang-chu-xo-so';
			}
		}
		return $data;
	},
	10,
	2
);
