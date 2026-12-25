<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function generate_xoso_prediction_visual_font( $bold = false ) {
	$path = get_theme_file_path( '/assets/fonts/BeVietnamPro-' . ( $bold ? 'ExtraBold' : 'SemiBold' ) . '.ttf' );
	return is_readable( $path ) ? $path : '';
}

function generate_xoso_prediction_visual_resize( $image, $target_width = 768 ) {
	$width = imagesx( $image );
	$height = imagesy( $image );
	if ( $width === $target_width || $width < 1 || $height < 1 ) {
		return $image;
	}
	$target_height = max( 1, (int) round( $height * $target_width / $width ) );
	$resized = imagecreatetruecolor( $target_width, $target_height );
	if ( function_exists( 'imageantialias' ) ) {
		imageantialias( $resized, true );
	}
	imagecopyresampled( $resized, $image, 0, 0, 0, 0, $target_width, $target_height, $width, $height );
	return $resized;
}

function generate_xoso_prediction_visual_color( $image, $hex ) {
	$hex = ltrim( (string) $hex, '#' );
	if ( 3 === strlen( $hex ) ) {
		$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
	}
	return imagecolorallocate(
		$image,
		hexdec( substr( $hex, 0, 2 ) ),
		hexdec( substr( $hex, 2, 2 ) ),
		hexdec( substr( $hex, 4, 2 ) )
	);
}

function generate_xoso_prediction_visual_text_width( $text, $size, $bold = false ) {
	$font = generate_xoso_prediction_visual_font( $bold );
	if ( $font && function_exists( 'imagettfbbox' ) ) {
		$box = imagettfbbox( $size, 0, $font, (string) $text );
		return is_array( $box ) ? abs( $box[2] - $box[0] ) : 0;
	}
	return strlen( remove_accents( (string) $text ) ) * imagefontwidth( 5 );
}

function generate_xoso_prediction_visual_text(
	$image,
	$text,
	$size,
	$x,
	$baseline,
	$color,
	$bold = false,
	$align = 'left'
) {
	$text = (string) $text;
	$width = generate_xoso_prediction_visual_text_width( $text, $size, $bold );
	if ( 'center' === $align ) {
		$x -= (int) round( $width / 2 );
	}
	if ( 'right' === $align ) {
		$x -= $width;
	}
	$font = generate_xoso_prediction_visual_font( $bold );
	if ( $font && function_exists( 'imagettftext' ) ) {
		imagettftext( $image, $size, 0, (int) $x, (int) $baseline, $color, $font, $text );
		return;
	}
	imagestring(
		$image,
		5,
		(int) $x,
		max( 0, (int) $baseline - imagefontheight( 5 ) ),
		remove_accents( $text ),
		$color
	);
}

function generate_xoso_prediction_visual_fit_text(
	$image,
	$text,
	$size,
	$min_size,
	$x,
	$baseline,
	$max_width,
	$color,
	$bold = false,
	$align = 'left'
) {
	while ( $size > $min_size && generate_xoso_prediction_visual_text_width( $text, $size, $bold ) > $max_width ) {
		--$size;
	}
	generate_xoso_prediction_visual_text( $image, $text, $size, $x, $baseline, $color, $bold, $align );
}

function generate_xoso_prediction_visual_canvas( $region, $title, $subtitle, $height = 720 ) {
	if ( ! function_exists( 'imagecreatetruecolor' ) ) {
		return new WP_Error( 'xoso_prediction_gd_missing', 'Máy chủ chưa bật thư viện GD.' );
	}
	$height = max( 560, (int) $height );
	$image = imagecreatetruecolor( 960, $height );
	if ( function_exists( 'imageantialias' ) ) {
		imageantialias( $image, true );
	}
	$white = generate_xoso_prediction_visual_color( $image, '#ffffff' );
	$dark = generate_xoso_prediction_visual_color( $image, '#111827' );
	$muted = generate_xoso_prediction_visual_color( $image, '#475569' );
	$yellow = generate_xoso_prediction_visual_color( $image, '#fff3c4' );
	$line = generate_xoso_prediction_visual_color( $image, '#cbd5e1' );
	imagefill( $image, 0, 0, $white );
	imagefilledrectangle( $image, 0, 0, 959, 74, $yellow );
	imageline( $image, 0, 74, 959, 74, $line );
	generate_xoso_prediction_visual_fit_text( $image, $title, 25, 19, 480, 31, 900, $dark, true, 'center' );
	generate_xoso_prediction_visual_fit_text( $image, $subtitle, 14, 11, 480, 57, 900, $muted, false, 'center' );
	return $image;
}

function generate_xoso_prediction_visual_data( $region, $archive, $target_date ) {
	$raw = array_values( array_filter(
		(array) ( $archive['items'] ?? array() ),
		static function ( $item ) use ( $target_date ) {
			$date = (string) ( $item['d'] ?? '' );
			return preg_match( '/^\d{4}-\d{2}-\d{2}$/', $date ) && $date < $target_date;
		}
	) );
	usort( $raw, static function ( $a, $b ) {
		return strcmp( (string) ( $b['d'] ?? '' ), (string) ( $a['d'] ?? '' ) );
	} );
	$normalized = generate_xoso_prediction_region_items( $region, array( 'items' => $raw ), $target_date );
	usort( $normalized, static function ( $a, $b ) {
		return strcmp( (string) ( $b['d'] ?? '' ), (string) ( $a['d'] ?? '' ) );
	} );
	return array( 'latest' => $raw[0] ?? array(), 'items' => array_slice( $normalized, 0, 30 ) );
}

function generate_xoso_prediction_visual_stacked_numbers(
	$image,
	$numbers,
	$x,
	$y,
	$width,
	$height,
	$color,
	$preferred_size = 17
) {
	$numbers = array_values( array_filter(
		array_map( 'strval', (array) $numbers ),
		static function ( $number ) { return '' !== trim( $number ); }
	) );
	if ( ! $numbers ) {
		$numbers = array( '—' );
	}
	$size = count( $numbers ) >= 6 ? min( 16, $preferred_size ) : $preferred_size;
	$line_height = max( 33, $size + 15 );
	$baseline = $y + ( $height - count( $numbers ) * $line_height ) / 2 + $size;
	foreach ( $numbers as $index => $number ) {
		generate_xoso_prediction_visual_fit_text(
			$image,
			$number,
			$size,
			12,
			$x + $width / 2,
			$baseline + $index * $line_height,
			$width - 18,
			$color,
			true,
			'center'
		);
	}
}

function generate_xoso_prediction_visual_north_numbers( $image, $numbers, $prize, $x, $y, $width, $height, $color ) {
	$numbers = array_values( array_filter(
		array_map( 'strval', (array) $numbers ),
		static function ( $number ) { return '' !== trim( $number ); }
	) );
	if ( ! $numbers ) {
		$numbers = array( '—' );
	}
	$columns_by_prize = array( 'db' => 1, 'g1' => 1, 'g2' => 2, 'g3' => 3, 'g4' => 4, 'g5' => 3, 'g6' => 3, 'g7' => 4 );
	$columns = min( max( 1, (int) ( $columns_by_prize[ $prize ] ?? count( $numbers ) ) ), max( 1, count( $numbers ) ) );
	$rows = (int) ceil( count( $numbers ) / $columns );
	$cell_width = $width / $columns;
	$cell_height = $height / max( 1, $rows );
	$size = 'db' === $prize ? 28 : ( in_array( $prize, array( 'g1', 'g2' ), true ) ? 22 : 20 );
	foreach ( $numbers as $index => $number ) {
		$row = (int) floor( $index / $columns );
		$col = $index % $columns;
		generate_xoso_prediction_visual_fit_text(
			$image,
			$number,
			$size,
			14,
			$x + $cell_width * $col + $cell_width / 2,
			$y + $cell_height * $row + $cell_height / 2 + $size / 2 - 1,
			$cell_width - 18,
			$color,
			true,
			'center'
		);
	}
}

function generate_xoso_prediction_render_latest_visual( $region, $data ) {
	$latest = (array) ( $data['latest'] ?? array() );
	if ( ! $latest ) {
		return new WP_Error( 'xoso_prediction_latest_missing', 'Chưa có kỳ quay gần nhất.' );
	}
	$date = generate_xoso_live_date( $latest['d'] ?? '' );
	if ( 'xsmb' === $region ) {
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
		$provinces = array( array(
			'i' => (string) ( $latest['draw_i'] ?? 'mien-bac' ),
			'g' => (array) ( $latest['pr'] ?? array() )
		) );
	} else {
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
		$provinces = array_values( (array) ( $latest['ps'] ?? array() ) );
	}
	if ( ! $provinces ) {
		return new WP_Error( 'xoso_prediction_provinces_missing', 'Kỳ gần nhất chưa có bảng giải.' );
	}
	$row_heights = array();
	foreach ( $prizes as $key => $label ) {
		$maximum = 1;
		foreach ( $provinces as $province ) {
			$maximum = max( $maximum, count( (array) ( $province['g'][ $key ] ?? array() ) ) );
		}
		if ( 'xsmb' === $region ) {
			$columns = array( 'db' => 1, 'g1' => 1, 'g2' => 2, 'g3' => 3, 'g4' => 4, 'g5' => 3, 'g6' => 3, 'g7' => 4 );
			$row_heights[ $key ] = (int) ceil( $maximum / max( 1, $columns[ $key ] ?? 1 ) ) * 42 + 8;
		} else {
			$row_heights[ $key ] = max( 52, $maximum * 33 + 14 );
		}
	}
	$height = 75 + 44 + array_sum( $row_heights ) + 1;
	$image = generate_xoso_prediction_visual_canvas(
		$region,
		'KẾT QUẢ ' . strtoupper( $region ) . ' KỲ GẦN NHẤT',
		'Bảng giải đã công bố ngày ' . $date,
		$height
	);
	if ( is_wp_error( $image ) ) {
		return $image;
	}
	$line = generate_xoso_prediction_visual_color( $image, '#cbd5e1' );
	$text = generate_xoso_prediction_visual_color( $image, '#334155' );
	$dark = generate_xoso_prediction_visual_color( $image, '#172554' );
	$red = generate_xoso_prediction_visual_color( $image, '#b91c1c' );
	$head_bg = generate_xoso_prediction_visual_color( $image, '#e2e8f0' );
	$alt_bg = generate_xoso_prediction_visual_color( $image, '#f1f5f9' );
	$table_x = 1;
	$table_y = 75;
	$table_w = 958;
	$table_h = $height - 76;
	$label_w = 68;
	$head_h = 44;
	$value_w = ( $table_w - $label_w ) / count( $provinces );
	imagefilledrectangle( $image, $table_x, $table_y, $table_x + $table_w, $table_y + $head_h, $head_bg );
	generate_xoso_prediction_visual_text(
		$image,
		'Giải',
		14,
		$table_x + $label_w / 2,
		$table_y + 28,
		$dark,
		true,
		'center'
	);
	foreach ( $provinces as $index => $province ) {
		$slug = sanitize_title( $province['i'] ?? '' );
		$label = generate_xoso_live_place_label( $slug );
		generate_xoso_prediction_visual_fit_text(
			$image,
			$label,
			15,
			11,
			$table_x + $label_w + $value_w * $index + $value_w / 2,
			$table_y + 28,
			$value_w - 14,
			$dark,
			true,
			'center'
		);
	}
	$row_index = 0;
	$row_y = $table_y + $head_h;
	$row_edges = array( $row_y );
	foreach ( $prizes as $key => $label ) {
		$y = $row_y;
		$row_h = $row_heights[ $key ];
		if ( 1 === $row_index % 2 ) {
			imagefilledrectangle( $image, $table_x, (int) $y, $table_x + $table_w, (int) ( $y + $row_h ), $alt_bg );
		}
		generate_xoso_prediction_visual_text(
			$image,
			$label,
			14,
			$table_x + $label_w / 2,
			$y + $row_h / 2 + 5,
			'db' === $key ? $red : $text,
			true,
			'center'
		);
		foreach ( $provinces as $index => $province ) {
			if ( 'xsmb' === $region ) {
				generate_xoso_prediction_visual_north_numbers(
					$image,
					$province['g'][ $key ] ?? array(),
					$key,
					$table_x + $label_w + $value_w * $index,
					$y,
					$value_w,
					$row_h,
					'db' === $key ? $red : $dark
				);
			} else {
				generate_xoso_prediction_visual_stacked_numbers(
					$image,
					$province['g'][ $key ] ?? array(),
					$table_x + $label_w + $value_w * $index,
					$y,
					$value_w,
					$row_h,
					'db' === $key ? $red : $dark,
					'db' === $key ? 21 : 17
				);
			}
		}
		$row_y += $row_h;
		$row_edges[] = $row_y;
		++$row_index;
	}
	for ( $index = 0; $index <= count( $provinces ); ++$index ) {
		$x = $table_x + ( 0 === $index ? 0 : $label_w + $value_w * ( $index - 1 ) );
		imageline( $image, (int) $x, $table_y, (int) $x, $table_y + $table_h, $line );
	}
	imageline( $image, $table_x + $table_w, $table_y, $table_x + $table_w, $table_y + $table_h, $line );
	foreach ( $row_edges as $y ) {
		imageline( $image, $table_x, (int) $y, $table_x + $table_w, (int) $y, $line );
	}
	imageline( $image, $table_x, $table_y, $table_x + $table_w, $table_y, $line );
	return $image;
}

function generate_xoso_prediction_render_stats_visual( $region, $data ) {
	$items = array_slice( (array) ( $data['items'] ?? array() ), 0, 30 );
	if ( ! $items ) {
		return new WP_Error( 'xoso_prediction_stats_missing', 'Chưa có dữ liệu 30 kỳ.' );
	}
	$newest = generate_xoso_live_date( $items[0]['d'] ?? '' );
	$oldest = generate_xoso_live_date( $items[ count( $items ) - 1 ]['d'] ?? '' );
	$image = generate_xoso_prediction_visual_canvas(
		$region,
		'TẦN SUẤT LOTO ' . strtoupper( $region ) . ' TRONG 30 KỲ',
		'Dữ liệu từ ' . $oldest . ' đến ' . $newest . ' · số nhỏ là số lần xuất hiện',
		730
	);
	if ( is_wp_error( $image ) ) {
		return $image;
	}
	$counts = array_fill_keys(
		array_map(
			static function ( $number ) { return str_pad( (string) $number, 2, '0', STR_PAD_LEFT ); },
			range( 0, 99 )
		),
		0
	);
	foreach ( $items as $item ) {
		foreach ( generate_xoso_prediction_loto( $item['g'] ?? array() ) as $number ) {
			++$counts[ $number ];
		}
	}
	$maximum = max( array_merge( array_values( $counts ), array( 1 ) ) );
	$line = generate_xoso_prediction_visual_color( $image, '#cbd5e1' );
	$dark = generate_xoso_prediction_visual_color( $image, '#172554' );
	$muted = generate_xoso_prediction_visual_color( $image, '#64748b' );
	$red = generate_xoso_prediction_visual_color( $image, '#dc2626' );
	$empty = generate_xoso_prediction_visual_color( $image, '#f8fafc' );
	$low = generate_xoso_prediction_visual_color( $image, '#fff7ed' );
	$medium = generate_xoso_prediction_visual_color( $image, '#ffedd5' );
	$high = generate_xoso_prediction_visual_color( $image, '#fee2e2' );
	$grid_x = 1;
	$grid_y = 75;
	$grid_w = 958;
	$grid_h = 654;
	$cell_w = $grid_w / 10;
	$cell_h = $grid_h / 10;
	for ( $index = 0; $index < 100; ++$index ) {
		$row = (int) floor( $index / 10 );
		$col = $index % 10;
		$x = $grid_x + $col * $cell_w;
		$y = $grid_y + $row * $cell_h;
		$number = str_pad( (string) $index, 2, '0', STR_PAD_LEFT );
		$count = (int) $counts[ $number ];
		$ratio = $count / $maximum;
		$fill = 0 === $count ? $empty : ( $ratio >= .8 ? $high : ( $ratio >= .55 ? $medium : $low ) );
		imagefilledrectangle( $image, (int) $x, (int) $y, (int) ( $x + $cell_w ), (int) ( $y + $cell_h ), $fill );
		generate_xoso_prediction_visual_text(
			$image,
			$number,
			18,
			$x + $cell_w / 2,
			$y + 28,
			$ratio >= .8 ? $red : $dark,
			true,
			'center'
		);
		generate_xoso_prediction_visual_text(
			$image,
			$count . ' lần',
			10,
			$x + $cell_w / 2,
			$y + 49,
			$muted,
			false,
			'center'
		);
	}
	for ( $col = 0; $col <= 10; ++$col ) {
		$x = $grid_x + $cell_w * $col;
		imageline( $image, (int) $x, $grid_y, (int) $x, $grid_y + $grid_h, $line );
	}
	for ( $row = 0; $row <= 10; ++$row ) {
		$y = $grid_y + $cell_h * $row;
		imageline( $image, $grid_x, (int) $y, $grid_x + $grid_w, (int) $y, $line );
	}
	return $image;
}

function generate_xoso_prediction_visual_digit_counts( $items ) {
	$heads = array_fill( 0, 10, 0 );
	$tails = array_fill( 0, 10, 0 );
	foreach ( (array) $items as $item ) {
		foreach ( generate_xoso_prediction_loto( $item['g'] ?? array() ) as $number ) {
			$number = str_pad( preg_replace( '/\D+/', '', (string) $number ), 2, '0', STR_PAD_LEFT );
			++$heads[ (int) substr( $number, 0, 1 ) ];
			++$tails[ (int) substr( $number, -1 ) ];
		}
	}
	return array( 'heads' => $heads, 'tails' => $tails );
}

function generate_xoso_prediction_render_chart_visual( $region, $data ) {
	$items = array_slice( (array) ( $data['items'] ?? array() ), 0, 30 );
	$counts = generate_xoso_prediction_visual_digit_counts( $items );
	$image = generate_xoso_prediction_visual_canvas(
		$region,
		'BIỂU ĐỒ ĐẦU · ĐUÔI ' . strtoupper( $region ),
		'Tần suất loto theo mốc số 0–9 trong ' . count( $items ) . ' kỳ gần nhất',
		600
	);
	if ( is_wp_error( $image ) ) {
		return $image;
	}
	$dark = generate_xoso_prediction_visual_color( $image, '#172554' );
	$muted = generate_xoso_prediction_visual_color( $image, '#64748b' );
	$grid = generate_xoso_prediction_visual_color( $image, '#dbe3ee' );
	$head_color = generate_xoso_prediction_visual_color( $image, '#dc2626' );
	$tail_color = generate_xoso_prediction_visual_color( $image, '#1d4ed8' );
	$plot_x = 70;
	$plot_y = 110;
	$plot_w = 870;
	$plot_h = 380;
	$maximum = max( array_merge( $counts['heads'], $counts['tails'], array( 1 ) ) );
	$scale_max = max( 5, (int) ceil( $maximum / 5 ) * 5 );
	for ( $step = 0; $step <= 5; ++$step ) {
		$value = (int) round( $scale_max * $step / 5 );
		$y = $plot_y + $plot_h - $plot_h * $step / 5;
		imageline( $image, $plot_x, (int) $y, $plot_x + $plot_w, (int) $y, $grid );
		generate_xoso_prediction_visual_text(
			$image,
			(string) $value,
			11,
			$plot_x - 13,
			$y + 4,
			$muted,
			false,
			'right'
		);
	}
	$slot_w = $plot_w / 10;
	$bar_w = 24;
	for ( $digit = 0; $digit <= 9; ++$digit ) {
		$center = $plot_x + $slot_w * $digit + $slot_w / 2;
		$head_height = $plot_h * $counts['heads'][ $digit ] / $scale_max;
		$tail_height = $plot_h * $counts['tails'][ $digit ] / $scale_max;
		$head_x = $center - $bar_w - 3;
		$tail_x = $center + 3;
		imagefilledrectangle(
			$image,
			(int) $head_x,
			(int) ( $plot_y + $plot_h - $head_height ),
			(int) ( $head_x + $bar_w ),
			$plot_y + $plot_h,
			$head_color
		);
		imagefilledrectangle(
			$image,
			(int) $tail_x,
			(int) ( $plot_y + $plot_h - $tail_height ),
			(int) ( $tail_x + $bar_w ),
			$plot_y + $plot_h,
			$tail_color
		);
		$head_at_top = $head_height > $plot_h - 24;
		$tail_at_top = $tail_height > $plot_h - 24;
		generate_xoso_prediction_visual_text(
			$image,
			(string) $counts['heads'][ $digit ],
			10,
			$head_x + $bar_w / 2,
			$head_at_top ? $plot_y + 18 : $plot_y + $plot_h - $head_height - 7,
			$head_at_top ? generate_xoso_prediction_visual_color( $image, '#ffffff' ) : $head_color,
			true,
			'center'
		);
		generate_xoso_prediction_visual_text(
			$image,
			(string) $counts['tails'][ $digit ],
			10,
			$tail_x + $bar_w / 2,
			$tail_at_top ? $plot_y + 18 : $plot_y + $plot_h - $tail_height - 7,
			$tail_at_top ? generate_xoso_prediction_visual_color( $image, '#ffffff' ) : $tail_color,
			true,
			'center'
		);
		generate_xoso_prediction_visual_text(
			$image,
			(string) $digit,
			15,
			$center,
			$plot_y + $plot_h + 27,
			$dark,
			true,
			'center'
		);
	}
	imagefilledrectangle( $image, 342, 548, 360, 564, $head_color );
	generate_xoso_prediction_visual_text( $image, 'Đầu số', 13, 370, 562, $dark, true );
	imagefilledrectangle( $image, 520, 548, 538, 564, $tail_color );
	generate_xoso_prediction_visual_text( $image, 'Đuôi số', 13, 548, 562, $dark, true );
	return $image;
}

function generate_xoso_prediction_render_featured_visual( $region, $target_date ) {
	$source = get_theme_file_path( '/assets/img/du-doan-kqxs-' . $region . '.webp' );
	if ( ! is_readable( $source ) || ! function_exists( 'imagecreatefromwebp' ) ) {
		return new WP_Error( 'xoso_prediction_featured_source', 'Không đọc được ảnh nền dự đoán của miền.' );
	}
	$original = imagecreatefromwebp( $source );
	if ( ! $original ) {
		return new WP_Error( 'xoso_prediction_featured_decode', 'Không giải mã được ảnh nền dự đoán.' );
	}
	$image = imagecreatetruecolor( 1200, 600 );
	if ( function_exists( 'imageantialias' ) ) {
		imageantialias( $image, true );
	}
	imagecopyresampled( $image, $original, 0, 0, 0, 0, 1200, 600, imagesx( $original ), imagesy( $original ) );
	imagealphablending( $image, true );
	$date = DateTimeImmutable::createFromFormat(
		'!Y-m-d',
		(string) $target_date,
		new DateTimeZone( 'Asia/Ho_Chi_Minh' )
	);
	$label = 'NGÀY ' . ( $date ? $date->format( 'd/m/Y' ) : generate_xoso_live_date( $target_date ) );
	$label_width = generate_xoso_prediction_visual_text_width( $label, 24, true );
	$left = (int) round( ( 1200 - $label_width ) / 2 ) - 30;
	$right = 1200 - $left;
	$top = 530;
	$bottom = 581;
	$radius = 24;
	$shade = imagecolorallocatealpha( $image, 10, 18, 38, 34 );
	$gold = generate_xoso_prediction_visual_color( $image, '#f9d66f' );
	$white = generate_xoso_prediction_visual_color( $image, '#ffffff' );
	$shadow = imagecolorallocatealpha( $image, 0, 0, 0, 45 );
	imagefilledrectangle( $image, $left + $radius, $top, $right - $radius, $bottom, $shade );
	imagefilledrectangle( $image, $left, $top + $radius, $right, $bottom - $radius, $shade );
	imagefilledellipse( $image, $left + $radius, $top + $radius, $radius * 2, $radius * 2, $shade );
	imagefilledellipse( $image, $right - $radius, $top + $radius, $radius * 2, $radius * 2, $shade );
	imagefilledellipse( $image, $left + $radius, $bottom - $radius, $radius * 2, $radius * 2, $shade );
	imagefilledellipse( $image, $right - $radius, $bottom - $radius, $radius * 2, $radius * 2, $shade );
	generate_xoso_prediction_visual_text( $image, $label, 24, 602, 566, $shadow, true, 'center' );
	generate_xoso_prediction_visual_text(
		$image,
		$label,
		24,
		600,
		564,
		'xsmb' === $region ? $white : $gold,
		true,
		'center'
	);
	return $image;
}

function generate_xoso_prediction_visual_seo( $kind, $region, $target_date, $data = array() ) {
	$regions = array( 'xsmb' => 'miền Bắc', 'xsmt' => 'miền Trung', 'xsmn' => 'miền Nam' );
	$label = $regions[ $region ] ?? strtoupper( $region );
	$code = strtoupper( $region );
	$target = generate_xoso_live_date( $target_date );
	$latest = generate_xoso_live_date( $data['latest']['d'] ?? '' );
	$slug = str_replace( '/', '-', $target );
	$items = array(
		'featured' => array(
			'filename' => 'du-doan-' . $region . '-ngay-' . $slug . '.webp',
			'text' => 'Dự đoán ' . $code . ' ngày ' . $target . '.',
		),
		'latest' => array(
			'filename' => 'bang-ket-qua-' . $region . '-ngay-' . str_replace( '/', '-', $latest ) . '-du-doan-' . $slug
				. '.png',
			'text' => 'Bảng kết quả ' . $code . ' kỳ gần nhất ngày ' . $latest . ' dùng cho dự đoán ngày ' . $target
				. '.',
		),
		'stats' => array(
			'filename' => 'bang-tan-suat-loto-00-99-' . $region . '-30-ky-ngay-' . $slug . '.png',
			'text' => 'Bảng tần suất loto 00–99 trong 30 kỳ gần nhất của ' . $label . ' ngày ' . $target . '.',
		),
		'chart' => array(
			'filename' => 'bieu-do-dau-duoi-' . $region . '-30-ky-ngay-' . $slug . '.png',
			'text' => 'Biểu đồ tần suất đầu số và đuôi số ' . $code . ' trong 30 kỳ gần nhất ngày ' . $target . '.',
		),
	);
	return $items[ $kind ]
		?? array(
			'filename' => 'du-lieu-' . $region . '-ngay-' . $slug . '.png',
			'text' => 'Dữ liệu ' . $code . ' ngày ' . $target . '.'
		);
}

function generate_xoso_prediction_upsert_visual_attachment(
	$post_id,
	$kind,
	$image,
	$region,
	$target_date,
	$existing_id = 0,
	$data = array()
) {
	$upload = wp_upload_dir( $target_date . ' 12:00:00' );
	if ( ! empty( $upload['error'] ) ) {
		return new WP_Error( 'xoso_prediction_upload_error', $upload['error'] );
	}
	$image = generate_xoso_prediction_visual_resize( $image, 'featured' === $kind ? 1200 : 768 );
	$seo = generate_xoso_prediction_visual_seo( $kind, $region, $target_date, $data );
	$filename = sanitize_file_name( $seo['filename'] );
	$attachment_id = absint( $existing_id );
	if ( ! $attachment_id ) {
		$matches = get_posts( array(
			'post_type' => 'attachment',
			'post_status' => 'inherit',
			'posts_per_page' => 1,
			'fields' => 'ids',
			'no_found_rows' => true,
			'meta_query' => array(
				array( 'key' => '_generate_xoso_prediction_post_id', 'value' => $post_id ),
				array( 'key' => '_generate_xoso_prediction_visual_kind', 'value' => $kind ),
			),
		) );
		$attachment_id = absint( $matches[0] ?? 0 );
	}
	$existing_path = $attachment_id && 'attachment' === get_post_type( $attachment_id )
		? (string) get_attached_file( $attachment_id )
		: '';
	$previous_meta = $attachment_id && $existing_path ? (array) wp_get_attachment_metadata( $attachment_id ) : array();
	$managed_old = $attachment_id
		&& $kind === get_post_meta( $attachment_id, '_generate_xoso_prediction_visual_kind', true )
		&& (int) $post_id === (int) get_post_meta( $attachment_id, '_generate_xoso_prediction_post_id', true );
	$basedir = trailingslashit( wp_normalize_path( $upload['basedir'] ) );
	$dir = $upload['path'];
	if ( ! wp_mkdir_p( $dir ) ) {
		return new WP_Error( 'xoso_prediction_upload_dir', 'Không tạo được thư mục ảnh dự đoán.' );
	}
	$path = trailingslashit( $dir ) . $filename;
	$written = 'featured' === $kind
		? ( function_exists( 'imagewebp' ) && imagewebp( $image, $path, 88 ) )
		: imagepng( $image, $path, 8 );
	if ( ! $written ) {
		return new WP_Error( 'xoso_prediction_image_error', 'Không ghi được ảnh dự đoán.' );
	}
	$title = rtrim( $seo['text'], '.' );
	$filetype = wp_check_filetype( $filename, null );
	$attachment = array(
		'post_mime_type' => $filetype['type'] ?: 'image/png',
		'post_title' => $title,
		'post_excerpt' => $seo['text'],
		'post_content' => '',
		'post_status' => 'inherit',
		'post_parent' => $post_id,
	);
	if ( $attachment_id && 'attachment' === get_post_type( $attachment_id ) ) {
		$attachment['ID'] = $attachment_id;
		wp_update_post( $attachment );
		update_attached_file( $attachment_id, $path );
	} else {
		$attachment_id = wp_insert_attachment( $attachment, $path, $post_id, true );
		if ( is_wp_error( $attachment_id ) ) {
			return $attachment_id;
		}
	}
	update_post_meta( $attachment_id, '_generate_xoso_prediction_visual_kind', $kind );
	update_post_meta( $attachment_id, '_generate_xoso_prediction_post_id', $post_id );
	require_once ABSPATH . 'wp-admin/includes/image.php';
	$metadata = wp_generate_attachment_metadata( $attachment_id, $path );
	if ( is_array( $metadata ) ) {
		wp_update_attachment_metadata( $attachment_id, $metadata );
	}
	if ( $managed_old && $existing_path ) {
		$old_files = array( $existing_path );
		foreach ( (array) ( $previous_meta['sizes'] ?? array() ) as $size ) {
			if ( ! empty( $size['file'] ) ) {
				$old_files[] = trailingslashit( dirname( $existing_path ) ) . wp_basename( $size['file'] );
			}
		}
		$keep_files = array( wp_normalize_path( $path ) );
		foreach ( (array) ( $metadata['sizes'] ?? array() ) as $size ) {
			if ( ! empty( $size['file'] ) ) {
				$keep_files[] = wp_normalize_path( trailingslashit( dirname( $path ) ) . wp_basename( $size['file'] ) );
			}
		}
		foreach ( array_unique( $old_files ) as $old_file ) {
			$old_normalized = wp_normalize_path( $old_file );
			if (
				! in_array( $old_normalized, $keep_files, true )
					&& 0 === strpos( $old_normalized, $basedir )
					&& is_file( $old_file )
			) {
				wp_delete_file( $old_file );
			}
		}
	}
	update_post_meta( $attachment_id, '_wp_attachment_image_alt', $seo['text'] );
	return $attachment_id;
}

function generate_xoso_prediction_disable_subsizes( $sizes, $metadata, $attachment_id ) {
	$kind = (string) get_post_meta( $attachment_id, '_generate_xoso_prediction_visual_kind', true );
	return '' === $kind || 'featured' === $kind ? $sizes : array();
}
add_filter( 'intermediate_image_sizes_advanced', 'generate_xoso_prediction_disable_subsizes', 10, 3 );

function generate_xoso_prediction_ensure_visuals( $post_id, $force = false ) {
	$post_id = absint( $post_id );
	$post = get_post( $post_id );
	if (
		! $post
			|| 'post' !== $post->post_type
			|| ! generate_xoso_is_prediction_post( $post_id )
			|| 'trash' === $post->post_status
	) {
		return new WP_Error( 'xoso_prediction_visual_post', 'Bài dự đoán không hợp lệ.' );
	}
	$visuals = (array) get_post_meta( $post_id, '_generate_xoso_prediction_visuals', true );
	$schema = (string) get_post_meta( $post_id, '_generate_xoso_prediction_visual_schema', true );
	if (
		! $force
			&& '4' === $schema
			&& ! empty( $visuals['featured'] )
			&& ! empty( $visuals['latest'] )
			&& ! empty( $visuals['stats'] )
			&& ! empty( $visuals['chart'] )
	) {
		return $visuals;
	}
	$lock_key = 'generate_xoso_prediction_visual_lock_' . $post_id;
	$locked = (int) get_option( $lock_key, 0 );
	if ( $locked && $locked > time() - 600 ) {
		return new WP_Error( 'xoso_prediction_visual_locked', 'Ảnh dự đoán đang được tạo.' );
	}
	if ( $locked ) {
		delete_option( $lock_key );
	}
	if ( ! add_option( $lock_key, (string) time(), '', false ) ) {
		return new WP_Error( 'xoso_prediction_visual_locked', 'Ảnh dự đoán đang được tạo.' );
	}
	try {
		$region = sanitize_key( get_post_meta( $post_id, '_generate_xoso_prediction_region', true ) );
		if ( ! isset( generate_xoso_prediction_publication_slots()[ $region ] ) ) {
			$region = generate_xoso_prediction_region_from_categories( wp_get_post_categories( $post_id ) );
		}
		$target_date = (string) get_post_meta( $post_id, '_generate_xoso_prediction_target_date', true );
		if ( ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $target_date ) ) {
			$publication = DateTimeImmutable::createFromFormat(
				'!Y-m-d H:i:s',
				$post->post_date_gmt,
				new DateTimeZone( 'UTC' )
			);
			$target_date = $publication
				? $publication->setTimezone(
					new DateTimeZone( 'Asia/Ho_Chi_Minh' )
				)->modify( '+1 day' )->format( 'Y-m-d' )
				: '';
		}
		if ( ! $region || ! $target_date ) {
			return new WP_Error( 'xoso_prediction_visual_context', 'Thiếu miền hoặc ngày dự đoán.' );
		}
		$result = generate_xoso_get_region_archive( $region );
		if ( is_wp_error( $result ) ) {
			return $result;
		}
		$data = generate_xoso_prediction_visual_data( $region, $result['data'], $target_date );
		$featured = generate_xoso_prediction_render_featured_visual( $region, $target_date );
		if ( is_wp_error( $featured ) ) {
			return $featured;
		}
		$featured_id = generate_xoso_prediction_upsert_visual_attachment(
			$post_id,
			'featured',
			$featured,
			$region,
			$target_date,
			$visuals['featured'] ?? 0,
			$data
		);
		if ( is_wp_error( $featured_id ) ) {
			return $featured_id;
		}
		$visuals['featured'] = (int) $featured_id;
		$renderers = array(
			'latest' => 'generate_xoso_prediction_render_latest_visual',
			'stats' => 'generate_xoso_prediction_render_stats_visual',
			'chart' => 'generate_xoso_prediction_render_chart_visual',
		);
		foreach ( $renderers as $kind => $renderer ) {
			$image = call_user_func( $renderer, $region, $data );
			if ( is_wp_error( $image ) ) {
				return $image;
			}
			$attachment_id = generate_xoso_prediction_upsert_visual_attachment(
				$post_id,
				$kind,
				$image,
				$region,
				$target_date,
				$visuals[ $kind ] ?? 0,
				$data
			);
			if ( is_wp_error( $attachment_id ) ) {
				return $attachment_id;
			}
			$visuals[ $kind ] = (int) $attachment_id;
		}
		update_post_meta( $post_id, '_generate_xoso_prediction_visuals', $visuals );
		update_post_meta( $post_id, '_generate_xoso_prediction_visual_schema', '4' );
		set_post_thumbnail( $post_id, $visuals['featured'] );
		return $visuals;
	} finally {
		delete_option( $lock_key );
	}
}

function generate_xoso_prediction_draw_featured( $id, $post_id ) {
	$region = sanitize_key( get_post_meta( $post_id, '_generate_xoso_prediction_region', true ) );
	$target = (string) get_post_meta( $post_id, '_generate_xoso_prediction_target_date', true );
	if ( $id || ! $region || ! $target ) {
		return $id;
	}
	$image = generate_xoso_prediction_render_featured_visual( $region, $target );
	$made = is_wp_error( $image )
		? $image
		: generate_xoso_prediction_upsert_visual_attachment( $post_id, 'featured', $image, $region, $target );
	if ( is_wp_error( $made ) ) {
		return $id;
	}
	$visuals = array_filter( (array) get_post_meta( $post_id, '_generate_xoso_prediction_visuals', true ) );
	update_post_meta( $post_id, '_generate_xoso_prediction_visuals', array( 'featured' => (int) $made ) + $visuals );
	set_post_thumbnail( $post_id, $made );
	return (int) $made;
}
add_filter( 'xp_draw_picture', 'generate_xoso_prediction_draw_featured', 5, 2 );

function generate_xoso_prediction_build_visuals_event( $post_id, $force = false ) {
	generate_xoso_prediction_ensure_visuals( $post_id, (bool) $force );
}
add_action( 'generate_xoso_prediction_build_visuals', 'generate_xoso_prediction_build_visuals_event', 10, 2 );

function generate_xoso_prediction_schedule_visuals( $post_id ) {
	$post_id = absint( $post_id );
	$post = get_post( $post_id );
	if ( ! $post || 'post' !== $post->post_type || ! generate_xoso_is_prediction_post( $post_id ) ) {
		return;
	}
	$publication = DateTimeImmutable::createFromFormat(
		'!Y-m-d H:i:s',
		$post->post_date_gmt,
		new DateTimeZone( 'UTC' )
	);
	$published_at = $publication ? $publication->getTimestamp() : time();
	$first = max( time() + 5, $published_at );
	$refresh = max( time() + 60, $published_at + 45 * MINUTE_IN_SECONDS );
	$initial_args = array( $post_id, false );
	$refresh_args = array( $post_id, true );
	if ( ! wp_next_scheduled( 'generate_xoso_prediction_build_visuals', $initial_args ) ) {
		wp_schedule_single_event( $first, 'generate_xoso_prediction_build_visuals', $initial_args );
	}
	if ( $refresh > $first + 30 && ! wp_next_scheduled( 'generate_xoso_prediction_build_visuals', $refresh_args ) ) {
		wp_schedule_single_event( $refresh, 'generate_xoso_prediction_build_visuals', $refresh_args );
	}
}

function generate_xoso_prediction_visuals_on_transition( $new_status, $old_status, $post ) {
	if (
		'publish' !== $new_status
			|| 'publish' === $old_status
			|| ! $post instanceof WP_Post
			|| ! generate_xoso_is_prediction_post( $post->ID )
	) {
		return;
	}
	generate_xoso_prediction_ensure_visuals( $post->ID, false );
	generate_xoso_prediction_schedule_visuals( $post->ID );
}
add_action( 'transition_post_status', 'generate_xoso_prediction_visuals_on_transition', 40, 3 );

function generate_xoso_prediction_visuals_after_insert( $post_id, $post ) {
	if (
		$post instanceof WP_Post
			&& 'publish' === $post->post_status
			&& ! wp_is_post_revision( $post_id )
			&& generate_xoso_is_prediction_post( $post_id )
	) {
		generate_xoso_prediction_schedule_visuals( $post_id );
	}
}
add_action( 'wp_after_insert_post', 'generate_xoso_prediction_visuals_after_insert', 60, 2 );

function generate_xoso_prediction_maybe_schedule_visual_backfill() {
	if ( ! is_admin() && ! wp_doing_cron() ) {
		return;
	}
	if ( '4' === get_option( 'generate_xoso_prediction_visual_backfill_schema' ) ) {
		return;
	}
	$ids = get_posts( array(
		'post_type' => 'post',
		'post_status' => 'publish',
		'posts_per_page' => 18,
		'fields' => 'ids',
		'no_found_rows' => true,
		'meta_key' => '_generate_xoso_prediction_managed',
		'meta_value' => '1',
	) );
	foreach ( $ids as $post_id ) {
		generate_xoso_prediction_schedule_visuals( $post_id );
	}
	update_option( 'generate_xoso_prediction_visual_backfill_schema', '4', false );
}
add_action( 'init', 'generate_xoso_prediction_maybe_schedule_visual_backfill', 86 );

function generate_xoso_prediction_visual_backfill_again() {
	delete_option( 'generate_xoso_prediction_visual_backfill_schema' );
}
add_action( 'after_switch_theme', 'generate_xoso_prediction_visual_backfill_again', 30 );

function generate_xoso_prediction_hide_duplicate_singular_thumbnail() {
	if ( ! is_singular( 'post' ) || ! generate_xoso_is_prediction_post( get_queried_object_id() ) ) {
		return;
	}
	$visuals = (array) get_post_meta( get_queried_object_id(), '_generate_xoso_prediction_visuals', true );
	if ( ! empty( $visuals['featured'] ) ) {
		remove_action( 'generate_before_content', 'generate_featured_page_header_inside_single', 10 );
	}
}
add_action( 'wp', 'generate_xoso_prediction_hide_duplicate_singular_thumbnail', 30 );

function generate_xoso_prediction_visual_html( $kind, $post_id = 0 ) {
	$post_id = $post_id ? absint( $post_id ) : get_the_ID();
	$visuals = (array) get_post_meta( $post_id, '_generate_xoso_prediction_visuals', true );
	$image_id = absint( $visuals[ $kind ] ?? 0 );
	if ( ! $image_id || 'attachment' !== get_post_type( $image_id ) ) {
		return '';
	}
	$caption = wp_get_attachment_caption( $image_id );
	$image = wp_get_attachment_image( $image_id, 'full', false, array(
		'class' => 'xp-prediction-visual-image',
		'loading' => 'lazy',
		'decoding' => 'async',
	) );
	if ( ! $image ) {
		return '';
	}
	return '<figure class="xp-prediction-visual xp-prediction-visual-' . esc_attr( $kind ) . '">' . $image
		. ( $caption ? '<figcaption>' . esc_html( $caption ) . '</figcaption>' : '' ) . '</figure>';
}

function generate_xoso_prediction_inject_visuals( $content ) {
	if (
		! is_singular( 'post' )
			|| ! generate_xoso_is_prediction_post( get_the_ID() )
			|| ! in_the_loop()
			|| ! is_main_query()
	) {
		return $content;
	}
	$positions = array( 'latest' => 'history', 'stats' => 'stats', 'chart' => 'trends' );
	foreach ( $positions as $kind => $slot ) {
		if ( false !== strpos( $content, 'xp-prediction-visual-' . $kind ) ) {
			continue;
		}
		$visual = generate_xoso_prediction_visual_html( $kind );
		if ( ! $visual ) {
			continue;
		}
		$pattern = '/(<section\b[^>]*class=(["\'])[^"\']*xp-kqxs-du-doan-section-' . preg_quote( $slot, '/' )
			. '[^"\']*\2[^>]*>.*?<\/section>)/is';
		$content = preg_replace( $pattern, '$1' . $visual, $content, 1 );
	}
	return $content;
}
add_filter( 'the_content', 'generate_xoso_prediction_inject_visuals', 35 );
