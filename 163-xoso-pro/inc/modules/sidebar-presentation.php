<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function xoso_pro_latest_sidebar_results() {
	static $latest;
	if ( isset( $latest ) ) {
		return $latest;
	}
	$latest = array( 'date' => '', 'provinces' => array() );
	$live = generate_xoso_get_live_data();
	if ( is_wp_error( $live ) ) {
		return $latest;
	}
	$data = $live['data'];
	foreach ( array( 'mb', 'mn', 'mt' ) as $region ) {
		$date = $data[ $region ]['d'] ?? '';
		if ( preg_match( '/^\d{4}-\d{2}-\d{2}$/', $date ) && $date > $latest['date'] ) {
			$latest['date'] = $date;
		}
	}
	foreach ( array( 'mb', 'mn', 'mt' ) as $region ) {
		$item = $data[ $region ] ?? array();
		if ( ! $latest['date'] || ( $item['d'] ?? '' ) !== $latest['date'] ) {
			continue;
		}
		if ( 'mb' === $region ) {
			$slug = generate_xoso_public_province_slug( sanitize_title( $item['draw_i'] ?? '' ) );
			if ( $slug ) {
				$latest['provinces'][] = array(
					'label' => generate_xoso_live_place_label( $slug ),
					'place' => 'xsmb',
					'url' => generate_xoso_page_link( 'xsmb-xo-so-mien-bac' )
				);
			}
		} else {
			foreach ( $item['ps'] ?? array() as $province ) {
				$slug = generate_xoso_public_province_slug( sanitize_title( $province['i'] ?? '' ) );
				$latest['provinces'][] = array(
					'label' => generate_xoso_live_place_label( $slug ),
					'place' => $slug,
					'url' => generate_xoso_province_url( 'mn' === $region ? 'xsmn' : 'xsmt', $slug )
				);
			}
		}
	}
	return $latest;
}

function xoso_pro_date_url( $date, $place = '' ) {
	return Xoso_URLs::date_url( $place, $date );
}

function xoso_pro_sidebar_tree_html( $nodes ) {
	$html = '<ul class="sub-menu">';
	foreach ( $nodes as $node ) {
		$html .= '<li><a href="' . esc_url( $node['url'] ) . '">' . esc_html( $node['label'] ) . '</a>';
		if ( ! empty( $node['children'] ) ) {
			$html .= xoso_pro_sidebar_tree_html( $node['children'] );
		}
		$html .= '</li>';
	}
	return $html . '</ul>';
}

function xoso_pro_sidebar_live_regions( $data, $stale = false, $clock = null ) {
	$clock = $clock instanceof DateTimeImmutable ? $clock : generate_xoso_live_clock();
	$live = array();
	if ( $stale || empty( $data['active'] ) ) {
		return $live;
	}
	foreach ( array( 'mb', 'mn', 'mt' ) as $region ) {
		$item = $data[ $region ] ?? array();
		if (
			generate_xoso_region_is_live_cache_window( $region, $clock )
				&& ( $item['d'] ?? '' ) === $clock->format( 'Y-m-d' )
				&& ! empty( $item['state'] )
				&& 'complete' !== $item['state']
		) {
			$live[] = $region;
		}
	}
	return $live;
}

function xoso_pro_sidebar_live_badge( $region, $active ) {
	return '<span class="xp-sidebar-live" data-sidebar-live="' . esc_attr( $region )
		. '" role="img" aria-label="Đang trực tiếp" title="Đang trực tiếp"'
		. ( in_array( $region, $active, true ) ? '' : ' hidden' ) . '></span>';
}

function xoso_pro_left_sidebar_html() {
	$groups = generate_xoso_provinces();
	$result = generate_xoso_get_live_data();
	$live_regions = is_wp_error( $result )
		? array()
		: xoso_pro_sidebar_live_regions( $result['data'], $result['stale'] );
	$html = '<nav aria-label="Tra cứu kết quả xổ số"><ul class="menu xp-sidebar-menu"><li><h2 class="xp-sidebar-heading">Kết quả xổ số</h2><ul class="sub-menu"><li><a class="xp-sidebar-north-link" href="'
		. esc_url( generate_xoso_page_link( 'xsmb-xo-so-mien-bac' ) ) . '"><span>Xổ số miền Bắc</span>'
		. xoso_pro_sidebar_live_badge( 'mb', $live_regions ) . '</a></li>';
	foreach ( array( 'xsmn' => 'Xổ số miền Nam', 'xsmt' => 'Xổ số miền Trung' ) as $region => $label ) {
		$active = get_query_var( 'xoso_region' ) === $region || generate_xoso_current_region_archive_key() === $region;
		$html .= '<li><details name="xp-sidebar-region" class="xp-region-disclosure"' . ( $active ? ' open' : '' )
			. '><summary><span>' . esc_html( $label ) . '</span>'
			. xoso_pro_sidebar_live_badge( 'xsmn' === $region ? 'mn' : 'mt', $live_regions )
			. '</summary><ul class="sub-menu">';
		foreach ( $groups[ $region ] as $slug => $province ) {
			$html .= '<li><a href="' . esc_url( generate_xoso_province_url( $region, $slug ) ) . '">Xổ số '
				. esc_html( $province ) . '</a></li>';
		}
		$html .= '</ul></details></li>';
	}
	$latest = xoso_pro_latest_sidebar_results();
	$heading = 'Kết quả xổ số hôm nay';
	$html .= '</ul></li><li><h2 class="xp-sidebar-heading">' . esc_html( $heading ) . '</h2><ul class="sub-menu">';
	foreach ( $latest['provinces'] as $province ) {
		$html .= '<li><a href="' . esc_url( $province['url'] ) . '">Xổ số ' . esc_html( $province['label'] )
			. '</a></li>';
	}
	if ( ! $latest['provinces'] ) {
		$html .= '<li class="xp-sidebar-empty">Chưa tải được danh sách kết quả mới nhất.</li>';
	}
	$tools = generate_xoso_daily_tools_sidebar_node();
	$html .= '</ul></li><li class="xp-sidebar-tabs-source">' . xoso_pro_sidebar_tree_html( $tools['children'] )
		. '</li><li id="xp-lich-xo-so" class="xp-sidebar-schedule"><h2 class="xp-sidebar-heading">Lịch xổ số</h2>'
		. xoso_pro_weekly_schedule_html() . '</li></ul></nav>';
	return $html;
}

function xoso_pro_weekly_schedule_html() {
	$today = generate_xoso_live_clock();
	$monday = $today->modify( 'monday this week' )->setTime( 12, 0 );
	$groups = generate_xoso_provinces();
	$html = '<ul class="sub-menu">';
	foreach ( array( 'Thứ 2', 'Thứ 3', 'Thứ 4', 'Thứ 5', 'Thứ 6', 'Thứ 7', 'Chủ nhật' ) as $index => $label ) {
		$date = $monday->modify( '+' . $index . ' days' );
		$schedule = generate_xoso_today_province_schedule( $date );
		$weekday_path = 6 === $index ? 'xo-so-chu-nhat' : 'xo-so-thu-' . ( $index + 2 );
		$icon = '<svg class="xp-schedule-icon" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="3"/><path d="M7 3v4m10-4v4M3 11h18m-13 4h2m4 0h2m-8 3h2"/></svg>';
		$html .= '<li class="xp-schedule-row"><details class="xp-schedule-day" name="xp-weekly-schedule"'
			. ( $date->format( 'Y-m-d' ) === $today->format( 'Y-m-d' ) ? ' open' : '' ) . '><summary>' . $icon
			. '<span>' . esc_html( $label ) . '</span></summary>';
		$html .= '<div class="xp-schedule-region"><strong>Đài miền Bắc</strong><a href="'
			. esc_url( generate_xoso_page_link( 'xsmb-xo-so-mien-bac' ) ) . '">Xổ số miền Bắc</a></div>';
		foreach ( array( 'xsmn' => 'Miền Nam', 'xsmt' => 'Miền Trung' ) as $region => $region_label ) {
			$html .= '<div class="xp-schedule-region"><strong>' . esc_html( 'Đài ' . lcfirst( $region_label ) )
				. '</strong>';
			foreach ( $schedule[ $region ] as $slug ) {
				$html .= '<a href="' . esc_url( generate_xoso_province_url( $region, $slug ) ) . '">'
					. esc_html( $groups[ $region ][ $slug ] ?? generate_xoso_live_place_label( $slug ) ) . '</a>';
			}
			$html .= '</div>';
		}
		$html .= '</details><a class="xp-schedule-weekday-link" href="'
			. esc_url( generate_xoso_page_link( $weekday_path ) ) . '" aria-label="'
			. esc_attr( 'Xem kết quả xổ số ' . $label ) . '" title="' . esc_attr( 'Xem kết quả xổ số ' . $label )
			. '"><span aria-hidden="true">›</span></a></li>';
	}
	return $html . '</ul>';
}

function xoso_pro_sidebar_widget( $instance, $widget, $args ) {
	if ( 'nav_menu' !== $widget->id_base ) {
		return $instance;
	}
	$menu = wp_get_nav_menu_object( $instance['nav_menu'] ?? 0 );
	if ( ! $menu || is_wp_error( $menu ) ) {
		return $instance;
	}
	if ( 'Sidebar Xổ Số Trái' === $menu->name ) {
		echo $args['before_widget'];
		echo xoso_pro_left_sidebar_html();
		echo $args['after_widget'];
		return false;
	}
	if ( 'Sidebar Xổ Số Phải' === $menu->name ) {
		xoso_pro_render_sidebar_calendar();
	}
	return $instance;
}
add_filter( 'widget_display_callback', 'xoso_pro_sidebar_widget', 20, 3 );

function xoso_pro_right_sidebar_items( $items, $args ) {
	$menu = wp_get_nav_menu_object( $args->menu ?? 0 );
	if ( ! $menu || is_wp_error( $menu ) || 'Sidebar Xổ Số Phải' !== $menu->name ) {
		return $items;
	}
	$removed = array();
	foreach ( $items as $item ) {
		if ( 'daily_tools_tabs' === get_post_meta( $item->ID, '_generate_xoso_sidebar_managed', true ) ) {
			$removed[] = (int) $item->ID;
		}
		if ( 0 === (int) $item->menu_item_parent && 'Thống kê' === $item->title ) {
			$item->title = 'Thống kê xổ số';
		}
		if (
			generate_xoso_is_sidebar_news_item( $item )
				|| 'Sổ mơ' === $item->title
				|| untrailingslashit( $item->url ) === untrailingslashit( generate_xoso_category_link( 'so-mo' ) )
		) {
			$removed[] = (int) $item->ID;
		}
	}
	do {
		$count = count( $removed );
		foreach ( $items as $item ) {
			if (
				in_array( (int) $item->menu_item_parent, $removed, true )
					&& ! in_array( (int) $item->ID, $removed, true )
			) {
				$removed[] = (int) $item->ID;
			}
		}
	} while ( count( $removed ) > $count );
	return array_values( array_filter(
		$items,
		static function ( $item ) use ( $removed ) { return ! in_array( (int) $item->ID, $removed, true ); }
	) );
}
add_filter( 'wp_nav_menu_objects', 'xoso_pro_right_sidebar_items', 40, 2 );

function xoso_pro_selected_day() {
	if ( class_exists( 'Xoso_URLs' ) && get_query_var( 'xu_date' ) ) {
		return Xoso_URLs::selected_date();
	}
	$relative = get_query_var( 'xoso_calendar_relative' );
	if ( in_array( $relative, array( 'hom-nay', 'hom-qua' ), true ) ) {
		$clock = generate_xoso_live_clock();
		return ( 'hom-qua' === $relative ? $clock->modify( '-1 day' ) : $clock )->format( 'Y-m-d' );
	}
	$raw = (string) get_query_var( 'xoso_calendar_date' );
	$date = $raw
		? substr( $raw, 0, 4 ) . '-' . substr( $raw, 4, 2 ) . '-' . substr( $raw, 6, 2 )
		: sanitize_text_field( generate_xoso_scalar_input( $_GET['xoso_day'] ?? '' ) );
	$parsed = DateTimeImmutable::createFromFormat( '!Y-m-d', $date, new DateTimeZone( 'Asia/Ho_Chi_Minh' ) );
	return $parsed && $parsed->format( 'Y-m-d' ) === $date && $date <= generate_xoso_live_clock()->format( 'Y-m-d' )
		? $date
		: '';
}

function xoso_pro_render_sidebar_calendar() {
	$latest = xoso_pro_latest_sidebar_results();
	$date = xoso_pro_selected_day() ?: ( $latest['date'] ?: generate_xoso_live_clock()->format( 'Y-m-d' ) );
	$place = xoso_pro_calendar_place();
	if ( ! xoso_pro_selected_day() && $place ) {
		$source = 'xsmb' === $place
			? generate_xoso_get_region_archive( 'xsmb' )
			: (
				isset( xoso_pro_calendar_places()[ $place ] ) && ! in_array( $place, array( 'xsmn', 'xsmt' ), true )
					? generate_xoso_get_province_archive( $place )
					: null
			);
		$dates = array();
		if ( is_array( $source ) ) {
			foreach ( $source['data']['items'] ?? array() as $item ) {
				if (
					! empty( $item['d'] )
						&& $item['d'] <= generate_xoso_live_clock()->format( 'Y-m-d' )
						&& xoso_pro_calendar_item_has_results( $item )
				) {
					$dates[] = $item['d'];
				}
			}
		}
		if ( $dates ) {
			$date = max( $dates );
		}
	}
	?>
    <section class="xp-overview-calendar" aria-labelledby="xp-calendar-title" data-selected="<?php echo esc_attr( $date ); ?>" data-today="<?php echo esc_attr( generate_xoso_live_clock()->format( 'Y-m-d' ) ); ?>">
        <h2 id="xp-calendar-title" class="xp-sidebar-heading">Kết quả xổ số theo ngày</h2>
        <form method="post" action="<?php echo esc_url( home_url( '/' ) ); ?>">
            <div class="xp-calendar-month"><button type="button" data-step="-1" aria-label="Tháng trước">‹</button><strong aria-live="polite"></strong><button type="button" data-step="1" aria-label="Tháng sau">›</button></div>
            <select name="xoso_place" aria-label="Miền hoặc đài">
                <?php foreach ( array( '' => 'Tất cả các tỉnh', 'xsmb' => 'Xổ số miền Bắc' ) as $key => $label ) : ?>
                    <option value="<?php echo esc_attr( $key ); ?>" <?php selected( $place, $key ); ?>><?php echo esc_html( $label ); ?></option>
                <?php endforeach; ?>
                <?php
				foreach ( generate_xoso_provinces() as $provinces ) :
					foreach ( $provinces as $slug => $label ) :
						?>
                    <option value="<?php echo esc_attr( $slug ); ?>" <?php selected( $place, $slug ); ?>>Xổ số <?php echo esc_html( $label ); ?></option>
                <?php
				endforeach;
			endforeach;
			?>
            </select>
            <table><caption class="screen-reader-text">Lịch tra cứu</caption><thead><tr><?php
			foreach ( array( 'T2', 'T3', 'T4', 'T5', 'T6', 'T7', 'CN' ) as $day ) {
				echo '<th scope="col">' . esc_html( $day ) . '</th>';
			}
			?></tr></thead><tbody></tbody></table>
            <input type="hidden" name="xoso_day" value="<?php echo esc_attr( $date ); ?>">
        </form>
    </section>
    <?php
}

function xoso_pro_sidebar_assets() {
	if ( function_exists( 'generate_xoso_current_embed' ) && generate_xoso_current_embed() ) {
		return;
	}
	$uri = get_stylesheet_directory_uri();
	wp_enqueue_style(
		'xp-sidebar-presentation',
		$uri . '/assets/css/sidebar-presentation.css',
		array( 'xp-layout' ),
		null
	);
	if ( is_front_page() && xoso_pro_selected_day() ) {
		wp_enqueue_style( 'xp-region', $uri . '/assets/css/xoso-region.css', array( 'xp-live' ), null );
		wp_enqueue_script(
			'xp-region',
			$uri . '/assets/js/xoso-region.js',
			array( 'xp-result-zoom' ),
			null,
			array( 'in_footer' => true, 'strategy' => 'defer' )
		);
	}
	wp_enqueue_script(
		'xp-sidebar-calendar',
		$uri . '/assets/js/sidebar-calendar.js',
		array(),
		null,
		array( 'in_footer' => true, 'strategy' => 'defer' )
	);
	$date_patterns = array();
	foreach ( array_keys( xoso_pro_calendar_places() ) as $scope ) {
		$date_patterns[ $scope ] = str_replace( '01-01-2000', '__DATE__', Xoso_URLs::date_url( $scope, '2000-01-01' ) );
	}
	wp_localize_script( 'xp-sidebar-calendar', 'xpCalendarRoutes', array(
		'patterns' => $date_patterns,
		'availability' => rest_url( 'xoso/v1/calendar-days' )
	) );
	wp_localize_script( 'xp-sidebar-calendar', 'xpSidebarLive', array(
		'endpoint' => rest_url( 'xoso/v1/live' ),
		'windows' => generate_xoso_live_poll_windows()
	) );
}
add_action( 'wp_enqueue_scripts', 'xoso_pro_sidebar_assets', 40 );

function xoso_pro_render_selected_results( $date ) {
	$place = xoso_pro_calendar_place();
	echo '<h2>Kết quả xổ số ngày ' . esc_html( generate_xoso_live_date( $date ) ) . '</h2>';
	$regions = array( 'xsmb', 'xsmn', 'xsmt' );
	if ( in_array( $place, $regions, true ) ) {
		$regions = array( $place );
	}
	foreach ( generate_xoso_provinces() as $region => $provinces ) {
		if ( ! isset( $provinces[ $place ] ) ) {
			continue;
		}
		$result = generate_xoso_get_province_archive( $place );
		if ( is_wp_error( $result ) ) {
			echo '<p class="xp-live-error">Chưa tải được dữ liệu. Vui lòng thử lại.</p>';
			return;
		}
		if ( ! empty( $result['stale'] ) ) {
			echo '<p>Đang hiển thị bản dữ liệu lưu gần nhất.</p>';
		}
		generate_xoso_render_province_results( $region, $place, $provinces[ $place ], $result['data'], 1, $date );
		return;
	}
	foreach ( $regions as $region ) {
		$result = generate_xoso_get_region_archive( $region );
		if ( is_wp_error( $result ) ) {
			echo '<p class="xp-live-error">Chưa tải được dữ liệu. Vui lòng thử lại.</p>';
			continue;
		}
		if (
			'xsmb' === $region
				&& preg_match( '/^mb-(?!mien-bac$)(.+)$/', get_query_var( 'xoso_calendar_key' ), $station )
		) {
			$result['data']['items'] = array_values( array_filter(
				$result['data']['items'],
				static function ( $item ) use ( $station ) { return ( $item['draw_i'] ?? '' ) === $station[1]; }
			) );
		}
		if (
			$date < generate_xoso_live_clock()->format( 'Y-m-d' )
				&& ! in_array( $date, array_column( $result['data']['items'], 'd' ), true )
		) {
			continue;
		}
		echo '<h2>' . esc_html( array( 'xsmb' => 'Miền Bắc', 'xsmn' => 'Miền Nam', 'xsmt' => 'Miền Trung' )[ $region ] )
			. '</h2>';
		if ( ! empty( $result['stale'] ) ) {
			echo '<p>Đang hiển thị bản dữ liệu lưu gần nhất.</p>';
		}
		generate_xoso_render_region_results( $region, $result['data'], '', '', 1, $date );
	}
}

add_filter( 'wp_robots', function ( $robots ) {
	if ( (
		isset( $_GET['xoso_day'] )
			|| ( get_query_var( 'xoso_calendar_date' ) || get_query_var( 'xoso_calendar_relative' ) )
	) ) {
		$robots['noindex'] = true;
		unset( $robots['index'] );
	}
	return $robots;
} );

add_filter(
	'rank_math/frontend/robots',
	function ( $robots ) {
		if (
			is_front_page()
				&& (
					isset( $_GET['xoso_day'] )
						|| ( get_query_var( 'xoso_calendar_date' ) || get_query_var( 'xoso_calendar_relative' ) )
				)
		) {
			$robots['index'] = 'noindex';
		}
		return $robots;
	},
	100
);
add_filter(
	'wpseo_robots',
	function ( $robots ) {
		return is_front_page()
			&& (
				isset( $_GET['xoso_day'] )
					|| ( get_query_var( 'xoso_calendar_date' ) || get_query_var( 'xoso_calendar_relative' ) )
			)
			? 'noindex, follow'
			: $robots;
	},
	100
);

function xoso_pro_calendar_document_title( $title ) {
	$date = is_front_page() ? xoso_pro_selected_day() : '';
	return $date ? 'Kết quả xổ số ngày ' . generate_xoso_live_date( $date ) . ' | ' . get_bloginfo( 'name' ) : $title;
}
add_filter( 'pre_get_document_title', 'xoso_pro_calendar_document_title', 110 );
add_filter( 'rank_math/frontend/title', 'xoso_pro_calendar_document_title', 110 );
add_filter( 'wpseo_title', 'xoso_pro_calendar_document_title', 110 );

function xoso_pro_calendar_places() {
	$places = array( '' => '3mien-kqxs', 'xsmb' => 'mb-mien-bac', 'xsmn' => 'mn', 'xsmt' => 'mt' );
	foreach ( generate_xoso_provinces() as $region => $provinces ) {
		foreach ( $provinces as $slug => $label ) {
			$places[ $slug ] = ( 'xsmn' === $region ? 'mn-' : 'mt-' ) . $slug;
		}
	}
	return $places;
}

function xoso_pro_calendar_place() {
	$key = get_query_var( 'xoso_calendar_key' );
	if ( $key ) {
		if ( 'tat-ca' === $key ) {
			return '';
		}
		$place = array_search( $key, xoso_pro_calendar_places(), true );
		if ( false !== $place ) {
			return $place;
		}
		if ( preg_match( '/^mb-(ha-noi|hai-phong|nam-dinh|quang-ninh|thai-binh|bac-ninh)$/', $key ) ) {
			return 'xsmb';
		}
		return '';
	}
	if ( isset( $_GET['xoso_place'] ) ) {
		return sanitize_key( generate_xoso_scalar_input( $_GET['xoso_place'] ) );
	}
	$province = sanitize_key( get_query_var( 'xoso_province' ) );
	$scope = (string) ( get_query_var( 'xu_scope' ) ?: get_query_var( 'xu_archive' ) );
	if ( ! $province && $scope ) {
		$slug = Xoso_URLs::station_slug( preg_replace( '/^xs-/', '', $scope ) );
		if ( $slug ) {
			$province = Xoso_URLs::stations()[ $slug ]['source'];
		} elseif ( $scope === 'xsmb' ) {
			return 'xsmb';
		}
	}
	foreach ( generate_xoso_provinces() as $provinces ) {
		if ( isset( $provinces[ $province ] ) ) {
			return $province;
		}
	}
	return 'xsmb' === generate_xoso_current_region_archive_key() ? 'xsmb' : '';
}

function xoso_pro_register_calendar_routes() {
	$front = (int) get_option( 'page_on_front' );
	$query = $front ? 'index.php?page_id=' . $front : 'index.php';
	add_rewrite_rule(
		'^ket-qua-xo-so-kqxs-3mien-kqxs-(hom-nay|hom-qua)/?$',
		$query . '&xoso_calendar_key=3mien-kqxs&xoso_calendar_relative=$matches[1]',
		'top'
	);
	add_rewrite_rule(
		'^ket-qua-xo-so-kqxs-([a-z0-9-]+)-ngay-([0-9]{8})/?$',
		$query . '&xoso_calendar_key=$matches[1]&xoso_calendar_date=$matches[2]',
		'top'
	);
}
add_action( 'init', 'xoso_pro_register_calendar_routes', 25 );
add_filter( 'query_vars', function ( $vars ) {
	$vars[] = 'xoso_calendar_key';
	$vars[] = 'xoso_calendar_date';
	$vars[] = 'xoso_calendar_relative';
	return $vars;
} );
add_filter(
	'redirect_canonical',
	function ( $url ) { return get_query_var( 'xoso_calendar_key' ) ? false : $url; },
	PHP_INT_MAX
);
add_action(
	'template_redirect',
	function () {
		if ( get_query_var( 'xoso_calendar_key' ) ) {
			$key = get_query_var( 'xoso_calendar_key' );
			$known = 'tat-ca' === $key
				|| in_array( $key, xoso_pro_calendar_places(), true )
				|| preg_match( '/^mb-(ha-noi|hai-phong|nam-dinh|quang-ninh|thai-binh|bac-ninh)$/', $key );
			if ( ! $known || ! xoso_pro_selected_day() ) {
				global $wp_query;
				$wp_query->set_404();
				status_header( 404 );
				nocache_headers();
				return;
			}
			if ( in_array( $key, array( 'tat-ca', '3mien-kqxs' ), true ) ) {
				$target = xoso_pro_date_url( xoso_pro_selected_day(), '' );
				$path = (string) wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH );
				if ( untrailingslashit( $path ) !== untrailingslashit( (string) wp_parse_url( $target, PHP_URL_PATH ) ) ) {
					wp_safe_redirect( $target, 302 );
					exit;
				}
			}
			return;
		}
		if ( is_front_page() && xoso_pro_selected_day() && isset( $_GET['xoso_day'] ) ) {
			wp_safe_redirect( xoso_pro_date_url( xoso_pro_selected_day(), xoso_pro_calendar_place() ), 301 );
			exit;
		}
	},
	1
);

function xoso_pro_calendar_item_has_results( $item ) {
	$prizes = $item['pr'] ?? $item['g'] ?? array();
	foreach ( $item['ps'] ?? array() as $province ) {
		$prizes[] = $province['g'] ?? array();
	}
	$found = false;
	array_walk_recursive( $prizes, static function ( $number ) use ( &$found ) {
		if ( is_scalar( $number ) && preg_match( '/^\d{2,6}$/', (string) $number ) ) {
			$found = true;
		}
	} );
	return $found;
}

function xoso_pro_calendar_available_days( $place, $month ) {
	$regions = array( 'xsmb', 'xsmn', 'xsmt' );
	$province = '';
	if ( in_array( $place, $regions, true ) ) {
		$regions = array( $place );
	} elseif ( '' !== $place ) {
		foreach ( generate_xoso_provinces() as $group ) {
			if ( isset( $group[ $place ] ) ) {
				$province = $place;
				break;
			}
		}
		if ( ! $province ) {
			return new WP_Error( 'invalid_place', 'Đài không hợp lệ.', array( 'status' => 400 ) );
		}
	}
	$sources = array();
	if ( $province ) {
		$sources[] = generate_xoso_get_province_archive( $province );
	} else {
		foreach ( $regions as $region ) {
			$sources[] = generate_xoso_get_region_archive( $region );
		}
	}
	$days = array();
	$loaded = false;
	$today = generate_xoso_live_clock()->format( 'Y-m-d' );
	foreach ( $sources as $source ) {
		if ( is_wp_error( $source ) ) {
			continue;
		}
		$loaded = true;
		foreach ( $source['data']['items'] ?? array() as $item ) {
			$date = $item['d'] ?? '';
			if ( substr( $date, 0, 7 ) === $month && $date <= $today && xoso_pro_calendar_item_has_results( $item ) ) {
				$days[ $date ] = true;
			}
		}
	}
	if ( ! $loaded ) {
		return new WP_Error( 'calendar_unavailable', 'Chưa tải được ngày có kết quả.', array( 'status' => 503 ) );
	}
	$days = array_keys( $days );
	sort( $days );
	return $days;
}
add_action( 'rest_api_init', function () {
	register_rest_route( 'xoso/v1', '/calendar-days', array(
		'methods' => 'GET',
		'permission_callback' => '__return_true',
		'callback' => function ( $request ) {
			$month = generate_xoso_scalar_input( $request->get_param( 'month' ) );
			$date = DateTimeImmutable::createFromFormat( '!Y-m', $month );
			if ( ! $date || $date->format( 'Y-m' ) !== $month ) {
				return new WP_Error( 'invalid_month', 'Tháng không hợp lệ.', array( 'status' => 400 ) );
			}
			$days = xoso_pro_calendar_available_days(
				sanitize_key( generate_xoso_scalar_input( $request->get_param( 'place' ) ) ),
				$month
			);
			if ( is_wp_error( $days ) ) {
				return $days;
			}
			$response = new WP_REST_Response( array( 'days' => $days ), 200 );
			$response->header( 'Cache-Control', 'no-store' );
			return $response;
		},
	) );
} );

add_filter(
	'wp_nav_menu_items',
	function ( $html, $args ) {
		$menu = wp_get_nav_menu_object( $args->menu ?? 0 );
		if ( ! $menu || is_wp_error( $menu ) || 'Sidebar Xổ Số Phải' !== $menu->name ) {
			return $html;
		}
		$nodes = array();
		foreach (
			array( 'giai-ma-giac-mo' => 'Giải mã giấc mơ', 'so-mo-con-so' => 'Sổ mơ con số', 'tra-nguoc-con-so' => 'Tra ngược con số', 'giac-mo-pho-bien' => 'Giấc mơ phổ biến' ) as $anchor => $label
		) {
			$nodes[] = array( 'label' => $label, 'url' => generate_xoso_category_link( 'so-mo' ) . '#' . $anchor );
		}
		return $html . '<li class="xp-sidebar-dream"><h2 class="xp-sidebar-heading">Sổ mơ</h2>'
			. xoso_pro_sidebar_tree_html( $nodes ) . '</li>';
	},
	30,
	2
);
