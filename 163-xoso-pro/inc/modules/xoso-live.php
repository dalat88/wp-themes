<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function generate_xoso_live_date( $date ) {
	$parsed = DateTimeImmutable::createFromFormat( 'Y-m-d', (string) $date, wp_timezone() );
	return $parsed ? $parsed->format( 'd/m/Y' ) : (string) $date;
}

function generate_xoso_live_weekday( $date ) {
	$parsed = DateTimeImmutable::createFromFormat( '!Y-m-d', (string) $date, new DateTimeZone( 'Asia/Ho_Chi_Minh' ) );
	$days = array(
		0 => array( 'label' => 'Chủ nhật', 'slug' => 'chu-nhat' ),
		1 => array( 'label' => 'Thứ 2', 'slug' => 'thu-2' ),
		2 => array( 'label' => 'Thứ 3', 'slug' => 'thu-3' ),
		3 => array( 'label' => 'Thứ 4', 'slug' => 'thu-4' ),
		4 => array( 'label' => 'Thứ 5', 'slug' => 'thu-5' ),
		5 => array( 'label' => 'Thứ 6', 'slug' => 'thu-6' ),
		6 => array( 'label' => 'Thứ 7', 'slug' => 'thu-7' ),
	);

	return $parsed ? $days[ (int) $parsed->format( 'w' ) ] : array( 'label' => '', 'slug' => '' );
}

function generate_xoso_region_cutoff_minutes( $region ) {
	$cutoffs = array(
		'xsmn' => 16 * 60,
		'mn' => 16 * 60,
		'xsmt' => 17 * 60,
		'mt' => 17 * 60,
		'xsmb' => 18 * 60,
		'mb' => 18 * 60,
	);
	return (int) ( $cutoffs[ sanitize_key( $region ) ] ?? $cutoffs['xsmn'] );
}

function generate_xoso_schedule_target_clock( $clock = null, $region = 'xsmn' ) {
	$clock = $clock instanceof DateTimeImmutable
		? $clock->setTimezone( new DateTimeZone( 'Asia/Ho_Chi_Minh' ) )
		: generate_xoso_live_clock();
	$minutes = (int) $clock->format( 'G' ) * 60 + (int) $clock->format( 'i' );
	return $minutes >= 16 * 60 ? $clock->modify( '+1 day' ) : $clock;
}

function generate_xoso_schedule_target_dates( $clock = null ) {
	$clock = $clock instanceof DateTimeImmutable ? $clock : generate_xoso_live_clock();
	$date = generate_xoso_schedule_target_clock( $clock )->format( 'Y-m-d' );
	return array( 'xsmn' => $date, 'xsmt' => $date, 'xsmb' => $date, );
}

function generate_xoso_today_province_schedule( $clock = null ) {
	$clock = $clock instanceof DateTimeImmutable ? $clock : generate_xoso_live_clock();
	$weekday = (int) generate_xoso_schedule_target_clock( $clock )->format( 'w' );
	$mn = array(
		0 => array( 'tien-giang', 'kien-giang', 'da-lat' ),
		1 => array( 'tp-ho-chi-minh', 'dong-thap', 'ca-mau' ),
		2 => array( 'ben-tre', 'vung-tau', 'bac-lieu' ),
		3 => array( 'dong-nai', 'can-tho', 'soc-trang' ),
		4 => array( 'tay-ninh', 'an-giang', 'binh-thuan' ),
		5 => array( 'vinh-long', 'binh-duong', 'tra-vinh' ),
		6 => array( 'tp-ho-chi-minh', 'long-an', 'binh-phuoc', 'hau-giang' ),
	);
	$mt = array(
		0 => array( 'khanh-hoa', 'kon-tum', 'thua-thien-hue' ),
		1 => array( 'phu-yen', 'thua-thien-hue' ),
		2 => array( 'dak-lak', 'quang-nam' ),
		3 => array( 'da-nang', 'khanh-hoa' ),
		4 => array( 'binh-dinh', 'quang-binh', 'quang-tri' ),
		5 => array( 'gia-lai', 'ninh-thuan' ),
		6 => array( 'da-nang', 'quang-ngai', 'dak-nong' ),
	);

	return array( 'xsmn' => $mn[ $weekday ], 'xsmt' => $mt[ $weekday ] );
}

function xoso_pro_render_draw_notice() {
	$clock = generate_xoso_live_clock();
	$target = generate_xoso_schedule_target_clock( $clock );
	$label = $target->format( 'Y-m-d' ) === $clock->format( 'Y-m-d' )
		? 'Đài mở thưởng hôm nay:'
		: 'Đài mở thưởng ngày mai:';
	echo '<span class="xp-notice-track"><strong>' . esc_html( $label ) . '</strong> <a href="'
		. esc_url( generate_xoso_page_link( 'xsmb-xo-so-mien-bac' ) ) . '">Miền Bắc</a>';
	foreach ( generate_xoso_today_province_schedule( $clock ) as $region => $provinces ) {
		foreach ( $provinces as $province ) {
			echo ' · <a href="' . esc_url( generate_xoso_province_url( $region, $province ) ) . '">'
				. esc_html( generate_xoso_live_place_label( $province ) ) . '</a>';
		}
	}
	echo '</span>';
}

function generate_xoso_render_result_heading( $region, $date ) {
	$regions = array(
		'mb' => array( 'short' => 'XSMB', 'path' => 'xsmb-xo-so-mien-bac', 'route' => 'xsmb' ),
		'mn' => array( 'short' => 'XSMN', 'path' => 'xsmn-xo-so-mien-nam', 'route' => 'xsmn' ),
		'mt' => array( 'short' => 'XSMT', 'path' => 'xsmt-xo-so-mien-trung', 'route' => 'xsmt' ),
	);
	$item = $regions[ $region ];
	$weekday = generate_xoso_live_weekday( $date );
	printf(
		'<a href="%1$s">%2$s</a><span class="xp-heading-separator" aria-hidden="true">»</span><a href="%3$s">%2$s %4$s</a><span class="xp-heading-date">Ngày %5$s</span>',
		esc_url( generate_xoso_page_link( $item['path'] ) ),
		esc_html( $item['short'] ),
		esc_url( home_url( '/' . $item['route'] . '/xo-so-' . $weekday['slug'] . '/' ) ),
		esc_html( $weekday['label'] ),
		esc_html( generate_xoso_live_date( $date ) )
	);
}

function generate_xoso_live_place_label( $slug ) {
	$slug = generate_xoso_public_province_slug( $slug );
	foreach ( generate_xoso_provinces() as $items ) {
		if ( isset( $items[ $slug ] ) ) {
			return $items[ $slug ];
		}
	}

	$draws = array(
		'bac-ninh' => 'Bắc Ninh',
		'ha-noi' => 'Hà Nội',
		'hai-phong' => 'Hải Phòng',
		'nam-dinh' => 'Nam Định',
		'quang-ninh' => 'Quảng Ninh',
		'thai-binh' => 'Thái Bình',
	);
	return $draws[ $slug ] ?? ucwords( str_replace( '-', ' ', $slug ) );
}

function generate_xoso_public_province_slug( $slug ) {
	$aliases = array( 'tp-hcm' => 'tp-ho-chi-minh', 'lam-dong' => 'da-lat' );
	return $aliases[ $slug ] ?? $slug;
}

function generate_xoso_render_prize_numbers( $numbers, $prize, $structure = 'multi' ) {
	$multi_counts = array(
		'g8' => 1,
		'g7' => 1,
		'g6' => 3,
		'g5' => 1,
		'g4' => 7,
		'g3' => 2,
		'g2' => 1,
		'g1' => 1,
		'db' => 1,
	);
	$north_counts = array( 'db' => 1, 'g1' => 1, 'g2' => 2, 'g3' => 6, 'g4' => 4, 'g5' => 6, 'g6' => 3, 'g7' => 4 );
	$numbers = is_array( $numbers )
		? array_values( array_filter(
			$numbers,
			static function ( $number ) {
				return '' !== trim( (string) $number ) && preg_match( '/\d/', (string) $number );
			}
		) )
		: array();

	foreach ( $numbers as $number ) {
		printf(
			'<strong class="xp-result-number %1$s" data-number="%2$s">%2$s</strong>',
			esc_attr( 'db' === $prize ? 'xp-result-number-db' : '' ),
			esc_html( (string) $number )
		);
	}

	$counts = 'north' === $structure ? $north_counts : $multi_counts;
	$expected = $counts[ $prize ] ?? 1;

	for ( $slot = count( $numbers ); $slot < $expected; ++$slot ) {
		printf(
			'<span class="xp-number-pending" role="status" aria-label="Đang chờ kết quả số %1$d trên %2$d"><i aria-hidden="true"></i></span>',
			(int) ( $slot + 1 ),
			(int) $expected
		);
	}
}

function generate_xoso_collect_loto_numbers( $prize_groups ) {
	$loto = array();
	foreach ( (array) $prize_groups as $numbers ) {
		if ( ! is_array( $numbers ) ) {
			continue;
		}
		foreach ( $numbers as $number ) {
			$digits = preg_replace( '/\D+/', '', (string) $number );
			if ( '' !== $digits ) {
				$loto[] = substr( str_pad( $digits, 2, '0', STR_PAD_LEFT ), -2 );
			}
		}
	}
	return $loto;
}

function generate_xoso_render_digit_filters() {
	?>
	<div class="xp-digit-filters" role="group" aria-label="Chọn dạng hiển thị số">
		<button type="button" data-xoso-digits="all" aria-pressed="true">Tất cả</button>
		<button type="button" data-xoso-digits="2" aria-pressed="false">2 số</button>
		<button type="button" data-xoso-digits="3" aria-pressed="false">3 số</button>
	</div>
	<?php
}

function generate_xoso_render_loto_table( $numbers, $label ) {
	$heads = array_fill( 0, 10, array() );
	$tails = array_fill( 0, 10, array() );
	foreach ( $numbers as $number ) {
		$head = (int) substr( $number, 0, 1 );
		$tail = (int) substr( $number, -1 );
		$heads[ $head ][] = $number;
		$tails[ $tail ][] = $number;
	}
	?>
	<table class="xp-loto-table">
		<colgroup><col class="xp-loto-digit-col"><col><col class="xp-loto-digit-col"><col></colgroup>
		<thead><tr><th colspan="2">Đầu loto <?php echo esc_html( $label ); ?></th><th colspan="2">Đuôi loto <?php echo esc_html( $label ); ?></th></tr></thead>
		<tbody>
		<?php for ( $digit = 0; $digit <= 9; ++$digit ) : ?>
			<tr>
				<th scope="row"><?php echo esc_html( $digit ); ?></th>
				<td><?php generate_xoso_render_loto_values( $heads[ $digit ] ); ?></td>
				<th scope="row"><?php echo esc_html( $digit ); ?></th>
				<td><?php generate_xoso_render_loto_values( $tails[ $digit ] ); ?></td>
			</tr>
		<?php endfor; ?>
		</tbody>
	</table>
	<?php
}

function generate_xoso_render_stacked_loto_tables( $numbers, $label ) {
	$groups = array( 'Đầu' => array_fill( 0, 10, array() ), 'Đuôi' => array_fill( 0, 10, array() ) );
	foreach ( $numbers as $number ) {
		$groups['Đầu'][ (int) substr( $number, 0, 1 ) ][] = $number;
		$groups['Đuôi'][ (int) substr( $number, -1 ) ][] = $number;
	}
	?>
	<div class="xp-loto-stacked">
	<?php foreach ( $groups as $heading => $rows ) : ?>
		<table class="xp-loto-table xp-loto-table-single">
			<colgroup><col class="xp-loto-digit-col"><col></colgroup>
			<thead><tr><th colspan="2"><?php echo esc_html( $heading ); ?> loto <?php echo esc_html( $label ); ?></th></tr></thead>
			<tbody>
			<?php for ( $digit = 0; $digit <= 9; ++$digit ) : ?>
				<tr><th scope="row"><?php echo esc_html( $digit ); ?></th><td><?php generate_xoso_render_loto_values( $rows[ $digit ] ); ?></td></tr>
			<?php endfor; ?>
			</tbody>
		</table>
	<?php endforeach; ?>
	</div>
	<?php
}

function generate_xoso_render_loto_values( $numbers ) {
	if ( ! $numbers ) {
		echo '<span class="xp-loto-empty">—</span>';
		return;
	}

	$counts = array_count_values( $numbers );
	foreach ( array_keys( $counts ) as $number ) {
		printf(
			'<span class="xp-loto-number">%1$s%2$s</span>',
			esc_html( $number ),
			$counts[ $number ] > 1 ? '<sup>' . esc_html( $counts[ $number ] ) . '</sup>' : ''
		);
	}
}

function generate_xoso_render_result_navigation( $region, $date = '', $show_stats = false, $stats_items = array() ) {
	$region = generate_xoso_live_region_key( $region );
	echo '<div class="xp-result-print-actions"><button type="button" class="xp-print-ticket" data-xoso-print><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 9V3h12v6M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2M6 14h12v7H6zM18 12h.01"/></svg>IN VÉ DÒ</button></div>';
	if ( 'mb' === $region && $show_stats && ! is_front_page() ) {
		echo '<nav class="xp-result-navigation" aria-label="Tra cứu kết quả liên quan">'
			. generate_xoso_result_navigation_markup( $region ) . '</nav>';
		xoso_pro_render_north_archive_footer( $stats_items );
		return;
	}
	echo '<nav class="xp-result-navigation" aria-label="Tra cứu kết quả liên quan">'
		. generate_xoso_result_navigation_markup( $region ) . '</nav>';
	if ( in_array( $region, array( 'mb', 'mn', 'mt' ), true ) ) {
		xoso_pro_render_regional_posts( $region );
	}
}

function xoso_pro_render_regional_posts( $region ) {
	static $cache = array();
	if ( ! isset( $cache[ $region ] ) ) {
		$ids = array();
		foreach ( array( 'du-doan-xs' . $region, 'soi-cau-xs' . $region ) as $slug ) {
			$term = get_term_by( 'slug', $slug, 'category' );
			if ( $term ) {
				$ids[] = (int) $term->term_id;
			}
		}
		$cache[ $region ] = $ids
			? get_posts( array(
				'category__in' => $ids,
				'posts_per_page' => 7,
				'post_status' => 'publish',
				'orderby' => 'date',
				'order' => 'DESC',
				'ignore_sticky_posts' => true,
				'no_found_rows' => true
			) )
			: array();
	}
	$posts = $cache[ $region ];
	$label = array( 'mb' => 'miền Bắc', 'mn' => 'miền Nam', 'mt' => 'miền Trung' )[ $region ];
	echo '<section class="xp-regional-posts"><h3>Dự đoán và soi cầu ' . esc_html( $label )
		. '</h3><div class="xp-regional-post-grid">';
	foreach ( $posts as $index => $post ) {
		echo '<article class="xp-regional-post' . ( 0 === $index ? ' xp-regional-post-featured' : '' ) . '"><a href="'
			. esc_url( get_permalink( $post ) ) . '">';
		if ( 0 === $index ) {
			echo function_exists( 'generate_xoso_prediction_image_html' )
				? generate_xoso_prediction_image_html( $post->ID, 'medium', 'xp-regional-post-image' )
				: get_the_post_thumbnail( $post, 'medium' );
		}
		echo '<div><h4>' . esc_html( get_the_title( $post ) ) . '</h4></div></a></article>';
	}
	if ( ! $posts ) {
		echo '<p>Chưa có bài dự đoán hoặc soi cầu ' . esc_html( $label ) . '.</p>';
	}
	echo '</div></section>';
}

function xoso_pro_prize_label_html( $key ) {
	$names = array(
		'db' => 'Đặc biệt',
		'g1' => 'Giải nhất',
		'g2' => 'Giải nhì',
		'g3' => 'Giải ba',
		'g4' => 'Giải tư',
		'g5' => 'Giải năm',
		'g6' => 'Giải sáu',
		'g7' => 'Giải bảy',
		'g8' => 'Giải tám'
	);
	$short = 'db' === $key ? 'ĐB' : strtoupper( $key );
	return '<span class="xp-prize-desktop">' . esc_html( $names[ $key ] ?? $short )
		. '</span><span class="xp-prize-mobile">' . esc_html( $short ) . '</span>';
}

function xoso_pro_home_default_tab( $clock = null ) {
	$clock = $clock instanceof DateTimeImmutable
		? $clock->setTimezone( new DateTimeZone( 'Asia/Ho_Chi_Minh' ) )
		: generate_xoso_live_clock();
	$hour = (int) $clock->format( 'G' );
	return 16 === $hour ? 'mn' : ( 17 === $hour ? 'mt' : 'mb' );
}

function generate_xoso_render_multi_region(
	$region,
	$payload,
	$instance = '',
	$show_navigation = true,
	$show_insights = true
) {
	$site_region = 'mn' === $region ? 'xsmn' : 'xsmt';
	$card_key = $region . '-' . sanitize_html_class( $instance ?: 'current' );
	$provinces = isset( $payload['ps'] ) && is_array( $payload['ps'] ) ? $payload['ps'] : array();
	$prizes = array(
		'g8' => 'G.8',
		'g7' => 'G.7',
		'g6' => 'G.6',
		'g5' => 'G.5',
		'g4' => 'G.4',
		'g3' => 'G.3',
		'g2' => 'G.2',
		'g1' => 'G.1',
		'db' => 'ĐB'
	);
	?>
	<section class="xp-result-card" data-xoso-region="<?php echo esc_attr( $card_key ); ?>" aria-labelledby="xp-<?php echo esc_attr( $card_key ); ?>-title">
		<header class="xp-result-card-header">
			<h2 id="xp-<?php echo esc_attr( $card_key ); ?>-title"><?php generate_xoso_render_result_heading( $region, $payload['d'] ?? '' ); ?></h2>
		</header>
		<div class="xp-result-scroll">
			<table class="xp-result-table xp-result-table-multi">
				<thead><tr><th scope="col">Giải</th>
					<?php
					foreach ( $provinces as $province ) :
						$slug = generate_xoso_public_province_slug( sanitize_title( $province['i'] ?? '' ) );
						?>
						<th scope="col"><a href="<?php echo esc_url( generate_xoso_province_url( $site_region, $slug ) ); ?>"><?php echo esc_html( generate_xoso_live_place_label( $slug ) ); ?></a></th>
					<?php endforeach; ?>
				</tr></thead>
				<tbody>
				<?php foreach ( $prizes as $key => $label ) : ?>
					<tr class="xp-prize-row xp-prize-row-<?php echo esc_attr( $key ); ?>">
						<th scope="row"><?php echo xoso_pro_prize_label_html( $key ); ?></th>
						<?php foreach ( $provinces as $province ) : ?>
							<td><?php generate_xoso_render_prize_numbers( $province['g'][ $key ] ?? array(), $key ); ?></td>
						<?php endforeach; ?>
					</tr>
				<?php endforeach; ?>
				</tbody>
			</table>
		</div>
		<div class="xp-result-tools">
			<?php generate_xoso_render_digit_filters(); ?>
			<div class="xp-province-tabs" role="tablist" aria-label="Chọn tỉnh xem lô tô">
				<?php
				foreach ( $provinces as $index => $province ) :
					$slug = generate_xoso_public_province_slug( sanitize_title( $province['i'] ?? '' ) );
					$panel_id = 'xp-loto-' . $card_key . '-' . $slug;
					?>
					<button type="button" role="tab" data-xoso-loto-tab="<?php echo esc_attr( $panel_id ); ?>" aria-controls="<?php echo esc_attr( $panel_id ); ?>" aria-selected="<?php echo 0 === $index ? 'true' : 'false'; ?>"><?php echo esc_html( generate_xoso_live_place_label( $slug ) ); ?></button>
				<?php endforeach; ?>
			</div>
		</div>
		<div class="xp-loto-panels">
			<?php
			foreach ( $provinces as $index => $province ) :
				$slug = generate_xoso_public_province_slug( sanitize_title( $province['i'] ?? '' ) );
				$panel_id = 'xp-loto-' . $card_key . '-' . $slug;
				?>
				<div id="<?php echo esc_attr( $panel_id ); ?>" class="xp-loto-panel" role="tabpanel" <?php echo 0 === $index ? '' : 'hidden'; ?>>
					<?php generate_xoso_render_loto_table( generate_xoso_collect_loto_numbers( $province['g'] ?? array() ), generate_xoso_live_place_label( $slug ) ); ?>
				</div>
			<?php endforeach; ?>
		</div>
		<?php
		if ( $show_navigation ) {
			if ( $show_insights ) {
				$multi_archive = function_exists( 'generate_xoso_get_region_archive' )
					? generate_xoso_get_region_archive( 'mn' === $region ? 'xsmn' : 'xsmt' )
					: null;
				$multi_items = array();
				if (
					is_array( $multi_archive )
						&& isset( $multi_archive['data']['items'] )
						&& is_array( $multi_archive['data']['items'] )
				) {
					$multi_items = $multi_archive['data']['items'];
				} elseif ( isset( $payload['items'] ) && is_array( $payload['items'] ) ) {
					$multi_items = $payload['items'];
				}
				if ( $multi_items ) {
					generate_xoso_render_result_stats_block(
						generate_xoso_result_stats_title( $region ),
						$multi_items,
						$region
					);
				}
			}
			generate_xoso_render_result_navigation( $region, '', false, array() );
		}
		?>
	</section>
	<?php
}

function generate_xoso_render_north( $payload, $instance = '', $show_navigation = true, $show_insights = true ) {
	$prizes = array(
		'db' => 'ĐB',
		'g1' => 'G.1',
		'g2' => 'G.2',
		'g3' => 'G.3',
		'g4' => 'G.4',
		'g5' => 'G.5',
		'g6' => 'G.6',
		'g7' => 'G.7'
	);
	$card_key = 'mb-' . sanitize_html_class( $instance ?: 'current' );
	?>
	<section class="xp-result-card" data-xoso-region="<?php echo esc_attr( $card_key ); ?>" aria-labelledby="xp-<?php echo esc_attr( $card_key ); ?>-title">
		<header class="xp-result-card-header">
			<h2 id="xp-<?php echo esc_attr( $card_key ); ?>-title"><?php generate_xoso_render_result_heading( 'mb', $payload['d'] ?? '' ); ?></h2>
			<span class="xp-result-draw"><?php echo esc_html( generate_xoso_live_place_label( $payload['draw_i'] ?? '' ) ); ?></span>
		</header>
		<table class="xp-result-table xp-result-table-north"><tbody>
		<?php foreach ( $prizes as $key => $label ) : ?>
			<tr class="xp-prize-row xp-prize-row-<?php echo esc_attr( $key ); ?>">
				<th scope="row"><?php echo xoso_pro_prize_label_html( $key ); ?></th>
				<td><?php generate_xoso_render_prize_numbers( $payload['pr'][ $key ] ?? array(), $key, 'north' ); ?></td>
			</tr>
		<?php endforeach; ?>
		</tbody></table>
		<div class="xp-result-tools">
			<?php generate_xoso_render_digit_filters(); ?>
		</div>
		<?php
		$north_items = array();
		if ( $show_navigation && $show_insights ) {
			$north_archive = function_exists( 'generate_xoso_get_region_archive' )
				? generate_xoso_get_region_archive( 'xsmb' )
				: null;
			if (
				is_array( $north_archive )
					&& isset( $north_archive['data']['items'] )
					&& is_array( $north_archive['data']['items'] )
			) {
				$north_items = $north_archive['data']['items'];
			} elseif ( isset( $payload['items'] ) && is_array( $payload['items'] ) ) {
				$north_items = $payload['items'];
			}
		}
		?>
		<div class="xp-loto-panels">
			<div class="xp-loto-panel">
				<?php
				$north_loto = generate_xoso_collect_loto_numbers( $payload['pr'] ?? array() );
				generate_xoso_render_loto_table( $north_loto, 'miền Bắc' );
				?>
			</div>
		</div>
		<?php
		if ( $show_navigation ) {
			generate_xoso_render_result_navigation( 'mb', $payload['d'] ?? '', $show_insights, $north_items );
		}
		?>
	</section>
	<?php
}

function generate_xoso_render_vietlott( $key, $payload ) {
	$name = 'mega645' === $key ? 'Xổ số Mega 6/45' : 'Xổ số Power 6/55';
	$path = 'mega645' === $key ? 'vietlott/mega-6-45' : 'vietlott/power-6-55';
	$day = generate_xoso_live_weekday( $payload['d'] ?? '' );
	$prizes = isset( $payload['prizes'] ) && is_array( $payload['prizes'] ) ? $payload['prizes'] : array();
	$single = get_query_var( 'xu_draw' ) && ! empty( $payload['ky'] );
	$groups = $single ? (array) ( generate_xoso_vietlott_full( $key, array( 'ky' => (string) $payload['ky'] ) )['prizes'] ?? array() ) : array();
	?>
	<section class="xp-vietlott-card">
		<header>
			<h2><a href="<?php echo esc_url( generate_xoso_page_link( $path ) ); ?>"><?php echo esc_html( $name ); ?></a> <span class="xp-heading-separator" aria-hidden="true">»</span> <?php echo esc_html( $day['label'] ); ?> Ngày <?php echo esc_html( generate_xoso_live_date( $payload['d'] ?? '' ) ); ?></h2>
			<?php if ( ! empty( $payload['ky'] ) ) : ?><span>Kỳ <?php echo esc_html( $payload['ky'] ); ?></span><?php endif; ?>
		</header>
		<div class="xp-lottery-balls">
			<?php foreach ( (array) ( $payload['numbers'] ?? array() ) as $number ) : ?><strong><?php echo esc_html( (string) $number ); ?></strong><?php endforeach; ?>
			<?php if ( ! empty( $payload['special'] ) ) : ?><strong class="xp-lottery-ball-special"><?php echo esc_html( (string) $payload['special'] ); ?></strong><?php endif; ?>
		</div>
		<div class="xp-vietlott-jackpots">
			<?php if ( ! empty( $payload['jackpot'] ) ) : ?><p><span>Jackpot</span><b><?php echo esc_html( $payload['jackpot'] ); ?>đ</b></p><?php endif; ?>
			<?php if ( ! empty( $payload['jackpot_1'] ) ) : ?><p><span>Jackpot 1</span><b><?php echo esc_html( $payload['jackpot_1'] ); ?>đ</b></p><?php endif; ?>
			<?php if ( ! empty( $payload['jackpot_2'] ) ) : ?><p><span>Jackpot 2</span><b><?php echo esc_html( $payload['jackpot_2'] ); ?>đ</b></p><?php endif; ?>
		</div>
		<?php if ( $groups ) : ?>
			<?php generate_xoso_render_vietlott_prize_groups( $groups ); ?>
		<?php elseif ( $prizes ) : ?>
			<table class="xp-vietlott-prizes">
				<thead><tr><th scope="col">Giải thưởng</th><th scope="col">Trúng giải</th><th scope="col">Giá trị giải</th></tr></thead>
				<tbody>
				<?php foreach ( $prizes as $prize ) : ?>
					<tr>
						<th scope="row"><?php echo esc_html( $prize['name'] ?? '' ); ?></th>
						<td><?php echo esc_html( $prize['winners'] ?? '0' ); ?></td>
						<td><?php echo esc_html( $prize['value'] ?? '' ); ?>đ</td>
					</tr>
				<?php endforeach; ?>
				</tbody>
			</table>
		<?php endif; ?>
    <?php generate_xoso_render_result_navigation( 'vietlott' ); ?>
	</section>
	<?php
	if ( $single ) {
		$around = generate_xoso_vietlott_product_neighbours( $key, (string) $payload['ky'] );
		generate_xoso_render_vietlott_draw_nav( $key, $around[0], $around[1] );
	}
}

function generate_xoso_live_home_html( $data, $stale = false ) {
	$fragment_key = 'tabs-v5-' . generate_xoso_live_render_key( $data, $stale );
	$cache_html = ! generate_xoso_is_live_window();
	if ( $cache_html ) {
		$fragment = get_transient( 'generate_xoso_live_home_fragment' );
		if (
			is_array( $fragment )
				&& hash_equals( (string) ( $fragment['key'] ?? '' ), $fragment_key )
				&& is_string( $fragment['html'] ?? null )
		) {
			return $fragment['html'];
		}
	}
	ob_start();
	$live_region = generate_xoso_current_live_region();
	if ( $live_region ) {
		$region_names = array( 'mn' => 'miền Nam', 'mt' => 'miền Trung', 'mb' => 'miền Bắc' );
		$today = generate_xoso_live_clock()->format( 'Y-m-d' );
		$region_data = isset( $data[ $live_region ] ) && is_array( $data[ $live_region ] )
			? $data[ $live_region ]
			: array();
		$is_complete = $today === ( $region_data['d'] ?? '' ) && 'complete' === ( $region_data['state'] ?? '' );
		$status_text = $is_complete
			? 'Đã có kết quả xổ số ' . $region_names[ $live_region ] . ' ngày ' . generate_xoso_live_date( $today )
			: 'Trực tiếp KQXS ' . $region_names[ $live_region ] . ' ngày ' . generate_xoso_live_date( $today );
		?>
		<div class="xp-live-summary <?php echo $is_complete ? 'is-complete' : 'xp-is-live'; ?>">
			<span class="xp-live-dot" aria-hidden="true"></span>
			<strong><?php echo esc_html( $status_text ); ?></strong>
			<span>Cập nhật <?php echo esc_html( isset( $data['updated_at'] ) ? wp_date( 'H:i:s d/m/Y', strtotime( $data['updated_at'] ) ) : '' ); ?></span>
			<?php if ( $stale ) : ?><em>Đang hiển thị bản lưu gần nhất</em><?php endif; ?>
		</div>
		<?php
	}

	$active_tab = xoso_pro_home_default_tab();
	$tabs = array( 'mb' => 'Miền Bắc', 'mn' => 'Miền Nam', 'mt' => 'Miền Trung' );
	echo '<div class="xp-home-tabs" role="tablist" aria-label="Kết quả theo miền">';
	foreach ( $tabs as $key => $label ) {
		$active = $active_tab === $key;
		echo '<button type="button" role="tab" id="xp-home-tab-' . esc_attr( $key ) . '" data-home-tab="'
			. esc_attr( $key ) . '" aria-controls="xp-home-panel-' . esc_attr( $key ) . '" aria-selected="'
			. ( $active ? 'true' : 'false' ) . '" tabindex="' . ( $active ? '0' : '-1' ) . '">' . esc_html( $label )
			. '</button>';
	}
	echo '</div>';
	foreach ( $tabs as $region => $label ) {
		echo '<div role="tabpanel" id="xp-home-panel-' . esc_attr( $region ) . '" data-home-panel="'
			. esc_attr( $region ) . '" aria-labelledby="xp-home-tab-' . esc_attr( $region ) . '"'
			. ( $region === $active_tab ? '' : ' hidden' ) . '>';
		if ( empty( $data[ $region ] ) ) {
			echo '<p>Chưa có dữ liệu ' . esc_html( $label ) . '.</p>';
		} elseif ( 'mb' === $region ) {
			generate_xoso_render_north( $data[ $region ], '', true, false );
		} else {
			generate_xoso_render_multi_region( $region, $data[ $region ], '', true, false );
		}
		echo '</div>';
	}
	$html = (string) ob_get_clean();
	if ( $cache_html ) {
		set_transient(
			'generate_xoso_live_home_fragment',
			array( 'key' => $fragment_key, 'html' => $html ),
			10 * MINUTE_IN_SECONDS
		);
	}
	return $html;
}

function generate_xoso_live_render_key( $data, $stale = false ) {
	$visible = array(
		'date' => generate_xoso_live_clock()->format( 'Y-m-d' ),
		'region' => generate_xoso_current_live_region(),
		'order' => generate_xoso_live_region_order(),
		'stale' => (bool) $stale,
	);
	foreach ( array( 'mb', 'mn', 'mt', 'mega645', 'power655' ) as $key ) {
		$visible[ $key ] = $data[ $key ] ?? null;
	}
	return md5( wp_json_encode( $visible ) );
}

function generate_xoso_live_rest_response( $request = null ) {
	$result = generate_xoso_get_live_data();
	if ( is_wp_error( $result ) ) {
		return new WP_REST_Response( array( 'success' => false, 'message' => $result->get_error_message() ), 503 );
	}

	$data = $result['data'];
	$render_key = generate_xoso_live_render_key( $data, $result['stale'] );
	$client_key = $request instanceof WP_REST_Request
		? sanitize_text_field( generate_xoso_scalar_input( $request->get_param( 'render_key' ) ) )
		: '';
	$has_changed = ! hash_equals( $render_key, $client_key );
	$payload = array(
		'success' => true,
		'changed' => $has_changed,
		'active' => ! empty( $data['active'] ),
		'live_window' => generate_xoso_is_live_window(),
		'sidebar_live' => function_exists( 'xoso_pro_sidebar_live_regions' )
			? xoso_pro_sidebar_live_regions( $data, $result['stale'] )
			: array(),
		'fast_poll' => generate_xoso_should_fast_poll( $data ),
		'updated_at' => $data['updated_at'] ?? '',
		'render_key' => $render_key,
		'stale' => $result['stale'],
	);
	if ( $has_changed ) {
		$payload['html'] = generate_xoso_live_home_html( $data, $result['stale'] );
	}
	return new WP_REST_Response( $payload, 200 );
}

function generate_xoso_register_live_rest_route() {
	register_rest_route( 'xoso/v1', '/live', array(
		'methods' => WP_REST_Server::READABLE,
		'callback' => 'generate_xoso_live_rest_response',
		'permission_callback' => '__return_true',
		'args' => array(
			'render_key' => array(
				'default' => '',
				'sanitize_callback' => 'sanitize_text_field',
				'validate_callback' => static function ( $value ) {
					return is_scalar( $value ) && strlen( (string) $value ) <= 64;
				},
			),
		),
	) );
}
add_action( 'rest_api_init', 'generate_xoso_register_live_rest_route' );

function generate_xoso_enqueue_result_zoom_asset() {
	wp_enqueue_script(
		'xp-result-zoom',
		get_stylesheet_directory_uri() . '/assets/js/xoso-result-zoom.js',
		array(),
		null,
		array( 'in_footer' => true, 'strategy' => 'defer' )
	);
}

function generate_xoso_enqueue_live_assets() {
	if ( ! is_front_page() ) {
		return;
	}

	wp_enqueue_style(
		'xp-live',
		get_stylesheet_directory_uri() . '/assets/css/xoso-live.css',
		array( 'xp-layout' ),
		null
	);
	generate_xoso_enqueue_result_zoom_asset();
	wp_enqueue_script(
		'xp-live',
		get_stylesheet_directory_uri() . '/assets/js/xoso-live.js',
		array( 'xp-result-zoom' ),
		null,
		array( 'in_footer' => true, 'strategy' => 'defer' )
	);
	wp_localize_script( 'xp-live', 'xpLive', array(
		'endpoint' => esc_url_raw( rest_url( 'xoso/v1/live' ) ),
		'liveInterval' => 3000,
		'idleInterval' => 300000,
		'timeZone' => 'Asia/Ho_Chi_Minh',
		'liveWindows' => array_values( generate_xoso_live_poll_windows() ),
	) );
}
add_action( 'wp_enqueue_scripts', 'generate_xoso_enqueue_live_assets', 30 );
