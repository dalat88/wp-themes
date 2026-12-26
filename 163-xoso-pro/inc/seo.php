<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function generate_xoso_seo_trim( $text, $limit, $ellipsis = true ) {
	$text = trim( preg_replace( '/\s+/u', ' ', wp_strip_all_tags( (string) $text ) ) );
	$length = function_exists( 'mb_strlen' ) ? mb_strlen( $text, 'UTF-8' ) : strlen( $text );
	if ( $length <= $limit ) {
		return $text;
	}
	$cut = function_exists( 'mb_substr' )
		? mb_substr( $text, 0, $limit - ( $ellipsis ? 1 : 0 ), 'UTF-8' )
		: substr( $text, 0, $limit - ( $ellipsis ? 1 : 0 ) );
	$cut = preg_replace( '/\s+\S*$/u', '', $cut );
	return rtrim( $cut, " \t\n\r\0\x0B,;:-" ) . ( $ellipsis ? '…' : '' );
}

function generate_xoso_has_active_seo_plugin() {
	return class_exists( 'RankMath' )
		|| function_exists( 'rank_math' )
		|| defined( 'RANK_MATH_VERSION' )
		|| defined( 'WPSEO_VERSION' )
		|| class_exists( 'WPSEO_Options' );
}

function generate_xoso_schema_type_compatibility( $type ) {
	return generate_xoso_has_active_seo_plugin() ? '' : $type;
}
add_filter( 'generate_schema_type', 'generate_xoso_schema_type_compatibility', 100 );

function generate_xoso_seo_title_with_brand( $title ) {
	$brand = generate_xoso_seo_trim( get_bloginfo( 'name' ), 20, false );
	$suffix = $brand ? ' | ' . $brand : '';
	$budget = max( 20, 60 - ( function_exists( 'mb_strlen' ) ? mb_strlen( $suffix, 'UTF-8' ) : strlen( $suffix ) ) );
	return generate_xoso_seo_trim( $title, $budget, false ) . $suffix;
}

function generate_xoso_seo_page_catalog() {
	return array(
		'xsmb-xo-so-mien-bac' => array(
			'XSMB hôm nay - Kết quả xổ số miền Bắc trực tiếp',
			'XSMB hôm nay cập nhật trực tiếp kết quả xổ số miền Bắc nhanh, chính xác từng giải, kèm bảng loto đầu đuôi, lịch mở thưởng và tra cứu các kỳ trước.'
		),
		'xsmn-xo-so-mien-nam' => array(
			'XSMN hôm nay - Kết quả xổ số miền Nam trực tiếp',
			'XSMN hôm nay cập nhật kết quả xổ số miền Nam trực tiếp theo từng tỉnh, đầy đủ các giải, bảng loto đầu đuôi và kho kết quả những kỳ mở thưởng trước.'
		),
		'xsmt-xo-so-mien-trung' => array(
			'XSMT hôm nay - Kết quả xổ số miền Trung trực tiếp',
			'XSMT hôm nay cập nhật kết quả xổ số miền Trung trực tiếp theo từng tỉnh, đầy đủ các giải, bảng loto đầu đuôi và dữ liệu kết quả các kỳ trước.'
		),
		'vietlott' => array(
			'Kết quả Vietlott hôm nay - Xổ số điện toán mới nhất',
			'Kết quả Vietlott hôm nay gồm Mega 6/45, Power 6/55, Lotto 5/35, Max 3D, Max 3D Pro, Keno và Bingo18; bộ số trúng, mã kỳ và cơ cấu giải mới nhất.'
		),
		'vietlott/mega-6-45' => array(
			'Kết quả Mega 6/45 hôm nay - Vietlott mới nhất',
			'Xem kết quả Mega 6/45 hôm nay, bộ sáu số trúng thưởng, giá trị Jackpot, số người trúng và lịch sử các kỳ quay Vietlott Mega mới nhất.'
		),
		'vietlott/power-6-55' => array(
			'Kết quả Power 6/55 hôm nay - Vietlott mới nhất',
			'Xem kết quả Power 6/55 hôm nay, bộ số trúng, số đặc biệt, Jackpot 1, Jackpot 2, cơ cấu giải thưởng và lịch sử kỳ quay Vietlott mới nhất.'
		),
		'vietlott/lotto-5-35' => array(
			'Kết quả Lotto 5/35 hôm nay - Vietlott mới nhất',
			'Xem kết quả Lotto 5/35 hôm nay gồm kỳ 13:00 và 21:00, năm số trúng, số đặc biệt, giải Độc đắc, cơ cấu giải thưởng và các kỳ quay gần đây.'
		),
		'vietlott/max-3d' => array(
			'Kết quả Max 3D hôm nay - Vietlott chính xác',
			'Cập nhật kết quả xổ số Max 3D hôm nay, dãy số trúng từng giải, cơ cấu tiền thưởng, kỳ quay mới nhất và dữ liệu tra cứu Max 3D các ngày trước.'
		),
		'vietlott/max-3d-pro' => array(
			'Kết quả Max 3D Pro hôm nay - Vietlott mới nhất',
			'Cập nhật kết quả Max 3D Pro hôm nay, đầy đủ bộ số trúng, cơ cấu giải thưởng, kỳ quay mới nhất và lịch sử kết quả Vietlott Max 3D Pro.'
		),
		'vietlott/keno' => array(
			'Kết quả Keno hôm nay - Vietlott Keno trực tiếp',
			'Theo dõi kết quả Keno hôm nay theo từng kỳ quay, đầy đủ 20 số trúng, giờ quay, kỳ mở thưởng và dữ liệu Vietlott Keno mới nhất trong ngày.'
		),
		'vietlott/bingo18' => array(
			'Kết quả Bingo18 hôm nay - Vietlott Bingo18 trực tiếp',
			'Theo dõi kết quả Bingo18 hôm nay theo từng kỳ quay 6 phút, bộ ba số, tổng điểm, kết quả lớn nhỏ và cơ cấu giải thưởng của từng mã kỳ.'
		),
		'so-ket-qua' => array(
			'Sổ kết quả xổ số 3 miền - Tra cứu KQXS',
			'Sổ kết quả xổ số giúp tra cứu KQXS miền Bắc, miền Trung, miền Nam theo ngày và theo tỉnh, dữ liệu rõ ràng, đầy đủ giải và thuận tiện dò vé.'
		),
		'so-ket-qua/xsmb-30-ngay' => array(
			'XSMB 30 ngày - Sổ kết quả xổ số miền Bắc',
			'Tra cứu XSMB 30 ngày gần nhất với đầy đủ kết quả xổ số miền Bắc từng giải, ngày mở thưởng, bảng loto và dữ liệu phục vụ thống kê nhanh.'
		),
		'so-ket-qua/xsmn-30-ngay' => array(
			'XSMN 30 ngày - Sổ kết quả xổ số miền Nam',
			'Tra cứu XSMN 30 ngày gần nhất theo từng tỉnh miền Nam, đầy đủ các giải, ngày quay, bảng loto và dữ liệu kết quả thuận tiện đối chiếu.'
		),
		'so-ket-qua/xsmt-30-ngay' => array(
			'XSMT 30 ngày - Sổ kết quả xổ số miền Trung',
			'Tra cứu XSMT 30 ngày gần nhất theo từng tỉnh miền Trung, đầy đủ các giải, ngày quay, bảng loto và dữ liệu kết quả thuận tiện đối chiếu.'
		),
		'quay-thu' => array(
			'Quay thử xổ số hôm nay - Thử vận may 3 miền',
			'Quay thử xổ số miền Bắc, miền Trung và miền Nam mô phỏng cơ cấu giải thưởng, giúp bạn thử vận may miễn phí với các bộ số ngẫu nhiên mỗi ngày.'
		),
		'quay-thu-xsmb' => array(
			'Quay thử XSMB hôm nay - Xổ số miền Bắc',
			'Quay thử XSMB hôm nay mô phỏng đầy đủ các giải xổ số miền Bắc, tạo bộ số ngẫu nhiên nhanh và miễn phí để bạn tham khảo, thử vận may.'
		),
		'quay-thu-xsmn' => array(
			'Quay thử XSMN hôm nay - Xổ số miền Nam',
			'Quay thử XSMN hôm nay theo cơ cấu giải xổ số miền Nam, chọn đài mở thưởng và tạo bộ số ngẫu nhiên miễn phí để tham khảo, thử vận may.'
		),
		'quay-thu-xsmt' => array(
			'Quay thử XSMT hôm nay - Xổ số miền Trung',
			'Quay thử XSMT hôm nay theo cơ cấu giải xổ số miền Trung, chọn tỉnh mở thưởng và tạo bộ số ngẫu nhiên miễn phí để tham khảo, thử vận may.'
		),
		'quay-thu-vietlott' => array(
			'Quay thử Vietlott hôm nay - Mega và Power',
			'Quay thử Vietlott Mega 6/45, Power 6/55 miễn phí, tạo bộ số ngẫu nhiên theo đúng thể lệ để tham khảo và thử vận may trước kỳ quay.'
		),
		'in-ve-do' => array(
			'In vé dò xổ số - In bảng kết quả KQXS',
			'Công cụ in vé dò và bảng kết quả xổ số theo ngày, hỗ trợ thông tin đại lý cùng tùy chọn in 1, 4 hoặc 6 bảng trên mỗi khổ giấy A4.'
		),
		'thong-ke' => array(
			'Thống kê xổ số - Phân tích KQXS theo tỉnh',
			'Thống kê xổ số theo miền và từng tỉnh từ dữ liệu nhiều kỳ, gồm giải đặc biệt, giải nhất, lô gan, tần suất, đầu đuôi, lô rơi, lô xiên và sổ kết quả.'
		),
		'thong-ke/de-ve' => array(
			'Đề về 00–99 - Tra lịch sử giải đặc biệt',
			'Tra cứu đề về từ 00 đến 99 theo miền hoặc tỉnh, xem số lần xuất hiện, gan hiện tại, ngày về gần nhất và lịch sử hai số cuối giải đặc biệt.'
		),
		'thong-ke-cau' => array(
			'Thống kê cầu xổ số - Công cụ soi cầu 3 miền',
			'Bộ công cụ thống kê cầu xổ số tự động theo miền và tỉnh, gồm cầu bạch thủ, cầu đặc biệt, lô trượt, hai nháy và cầu theo thứ từ dữ liệu nhiều kỳ.'
		),
		'thong-ke-cau/cau-bach-thu' => array(
			'Cầu bạch thủ hôm nay - Thống kê loto nổi bật',
			'Công cụ cầu bạch thủ hôm nay xếp hạng cặp loto nổi bật theo tỉnh, ngày, tần suất xuất hiện, số kỳ gan và lịch sử kết quả gần nhất.'
		),
		'thong-ke-cau/cau-dac-biet' => array(
			'Cầu đặc biệt hôm nay - Thống kê đầu đuôi tổng',
			'Công cụ cầu đặc biệt phân tích hai số cuối giải đặc biệt theo đầu, đuôi, tổng, chạm và lịch sử nhiều kỳ của từng miền hoặc tỉnh.'
		),
		'thong-ke-cau/cau-lo-truot' => array(
			'Cầu lô trượt hôm nay - Thống kê số chưa về',
			'Công cụ cầu lô trượt thống kê các cặp số chưa xuất hiện liên tiếp theo tỉnh, ngày xem và số ngày trượt để đối chiếu dữ liệu nhanh.'
		),
		'thong-ke-cau/cau-hai-nhay' => array(
			'Cầu hai nháy hôm nay - Thống kê loto về lặp',
			'Công cụ cầu hai nháy thống kê những cặp loto từng xuất hiện từ hai lần trong một kỳ, số kỳ về lặp, mức lặp cao nhất và lần gần nhất.'
		),
		'thong-ke-cau/cau-theo-thu' => array(
			'Cầu loto theo thứ - Thống kê kết quả cùng tuần',
			'Công cụ cầu loto theo thứ đối chiếu kết quả cùng ngày trong tuần theo tỉnh, số tuần và loại giải để tìm các cặp xuất hiện nổi bật.'
		),
	);
}

function generate_xoso_seo_category_catalog() {
	return array(
		'du-doan' => array(
			'Dự đoán xổ số hôm nay - Soi cầu 3 miền',
			'Dự đoán xổ số hôm nay từ dữ liệu KQXS, tổng hợp nhận định XSMB, XSMT, XSMN, cầu loto và bộ số tham khảo trước giờ mở thưởng.'
		),
		'du-doan-xsmb' => array(
			'Dự đoán XSMB hôm nay - Soi cầu miền Bắc',
			'Dự đoán XSMB hôm nay với phân tích cầu loto, bạch thủ, giải đặc biệt và bộ số miền Bắc tham khảo dựa trên dữ liệu kết quả các kỳ gần nhất.'
		),
		'du-doan-xsmn' => array(
			'Dự đoán XSMN hôm nay - Soi cầu miền Nam',
			'Dự đoán XSMN hôm nay theo từng tỉnh mở thưởng, phân tích cầu loto, lô gan và bộ số miền Nam tham khảo từ dữ liệu kết quả gần nhất.'
		),
		'du-doan-xsmt' => array(
			'Dự đoán XSMT hôm nay - Soi cầu miền Trung',
			'Dự đoán XSMT hôm nay theo từng tỉnh mở thưởng, phân tích cầu loto, lô gan và bộ số miền Trung tham khảo từ dữ liệu kết quả gần nhất.'
		),
		'huong-dan-soi-cau' => array(
			'Hướng dẫn soi cầu xổ số - Cách xem thống kê',
			'Tổng hợp bài hướng dẫn sử dụng công cụ thống kê cầu, cách đọc cầu bạch thủ, cầu đặc biệt, lô trượt, hai nháy và dữ liệu cùng thứ.'
		),
		'cau-bach-thu' => array(
			'Hướng dẫn xem cầu bạch thủ loto',
			'Bài viết giải thích cầu bạch thủ là gì, cách đọc bảng tần suất, nhịp gan và sử dụng công cụ cầu bạch thủ đúng cách để tham khảo.'
		),
		'cau-dac-biet' => array(
			'Hướng dẫn xem cầu giải đặc biệt',
			'Bài viết hướng dẫn đọc cầu giải đặc biệt theo hai số cuối, đầu, đuôi, tổng, chạm và cách đối chiếu dữ liệu nhiều kỳ.'
		),
		'cau-lo-truot' => array(
			'Hướng dẫn xem thống kê lô trượt',
			'Bài viết giải thích lô trượt, số kỳ chưa xuất hiện, cách chọn số ngày trượt và đọc bảng dữ liệu theo từng miền hoặc tỉnh.'
		),
		'cau-hai-nhay' => array(
			'Hướng dẫn xem cầu loto hai nháy',
			'Bài viết giải thích cách tính một cặp loto xuất hiện từ hai lần trong kỳ và cách đọc tần suất, khoảng cách giữa các lần về lặp.'
		),
		'cau-theo-thu' => array(
			'Hướng dẫn thống kê cầu loto theo thứ',
			'Bài viết hướng dẫn đối chiếu kết quả cùng thứ trong nhiều tuần, chọn tỉnh, loại giải và số tuần phù hợp khi xem thống kê.'
		),
		'so-mo' => array(
			'Sổ Mơ - Giải Mã Giấc Mơ Liên Quan Đến Con Số',
			'Sổ Mơ là nơi bạn có thể tìm kiếm thông tin ý nghĩa từ những giấc mơ hàng ngày và lựa chọn con số chính xác của mình.'
		),
		'tin-xo-so' => array(
			'Tin xổ số mới nhất - Thông tin KQXS hôm nay',
			'Tin xổ số mới nhất cập nhật lịch mở thưởng, thay đổi cơ cấu giải, thông báo trả thưởng, câu chuyện trúng số và thông tin KQXS đáng chú ý.'
		),
	);
}

function generate_xoso_seo_tag_catalog() {
	return array(
		'du-doan-xo-so' => array(
			'Dự đoán xổ số hôm nay - Phân tích KQXS',
			'Tổng hợp dự đoán xổ số hôm nay từ dữ liệu KQXS ba miền, gồm nhận định, cầu loto, bộ số nổi bật và hướng dẫn tham khảo có trách nhiệm.'
		),
		'du-doan-xsmb' => array(
			'Dự đoán XSMB hôm nay - Soi cầu miền Bắc',
			'Xem các bài dự đoán XSMB hôm nay, phân tích cầu loto miền Bắc, bạch thủ, song thủ, giải đặc biệt và bộ số tham khảo từ dữ liệu gần nhất.'
		),
		'du-doan-xsmn' => array(
			'Dự đoán XSMN hôm nay - Soi cầu miền Nam',
			'Xem các bài dự đoán XSMN hôm nay theo lịch quay từng tỉnh, phân tích cầu loto, lô gan và bộ số miền Nam tham khảo từ dữ liệu gần nhất.'
		),
		'du-doan-xsmt' => array(
			'Dự đoán XSMT hôm nay - Soi cầu miền Trung',
			'Xem các bài dự đoán XSMT hôm nay theo lịch quay từng tỉnh, phân tích cầu loto, lô gan và bộ số miền Trung tham khảo từ dữ liệu gần nhất.'
		),
		'soi-cau-xsmb' => array(
			'Soi cầu XSMB hôm nay - Thống kê miền Bắc',
			'Tổng hợp bài soi cầu XSMB hôm nay dựa trên kết quả miền Bắc nhiều kỳ, gồm nhịp loto, bạch thủ, song thủ và dữ liệu giải đặc biệt để tham khảo.'
		),
		'soi-cau-xsmn' => array(
			'Soi cầu XSMN hôm nay - Thống kê miền Nam',
			'Tổng hợp bài soi cầu XSMN hôm nay theo từng tỉnh mở thưởng, đối chiếu nhịp loto, tần suất, lô gan và dữ liệu kết quả miền Nam gần nhất.'
		),
		'soi-cau-xsmt' => array(
			'Soi cầu XSMT hôm nay - Thống kê miền Trung',
			'Tổng hợp bài soi cầu XSMT hôm nay theo từng tỉnh mở thưởng, đối chiếu nhịp loto, tần suất, lô gan và dữ liệu kết quả miền Trung gần nhất.'
		),
	);
}

function generate_xoso_normalize_virtual_route_key( $path ) {
	$path = trim( (string) $path, "/ \t\n\r\0\x0B" );
	$path = preg_replace( '#/+#', '/', $path );
	if ( '' === $path || preg_match( '#(?:^|/)\.\.(?:/|$)#', $path ) ) {
		return '';
	}
	return implode( '/', array_map( 'sanitize_title', explode( '/', $path ) ) );
}

function generate_xoso_resolve_current_virtual_route_key( $route_values = null ) {
	$get = is_array( $route_values )
		? static function ( $key ) use ( $route_values ) { return $route_values[ $key ] ?? ''; }
		: 'get_query_var';
	if (
		null === $route_values
			&& (
				is_admin()
					|| wp_doing_ajax()
					|| ( function_exists( 'generate_xoso_current_embed' ) && generate_xoso_current_embed() )
			)
	) {
		return '';
	}
	$route_vars = array(
		'xoso_region', 'xoso_weekday', 'xoso_view', 'xoso_province', 'xoso_result_book', 'xoso_vietlott_game',
		'xoso_weekday_archive', 'xoso_stats', 'xoso_trial', 'xoso_cau_tool', 'xoso_utility'
	);
	$has_route = false;
	foreach ( $route_vars as $route_var ) {
		if ( $get( $route_var ) ) {
			$has_route = true;
			break;
		}
	}
	if ( ! $has_route ) {
		return '';
	}

	$region = sanitize_key( $get( 'xoso_region' ) );
	$weekday = sanitize_key( $get( 'xoso_weekday' ) );
	$view = sanitize_key( $get( 'xoso_view' ) );
	$province = sanitize_key( $get( 'xoso_province' ) );
	$regions = generate_xoso_regions();

	if ( isset( $regions[ $region ] ) && generate_xoso_weekday_label( $weekday ) ) {
		return $region . '/xo-so-' . $weekday;
	}

	$provinces = generate_xoso_provinces();
	$codes = generate_xoso_province_codes();
	if (
		isset( $provinces[ $region ][ $province ], $codes[ $province ] )
			&& in_array( $view, array( 'province', 'du-doan', 'quay-thu', 'lo-gan' ), true )
	) {
		return 'province' === $view
			? $region . '/' . $codes[ $province ] . '-xo-so-' . $province
			: $view . '-' . $codes[ $province ];
	}

	$result_book = sanitize_key( $get( 'xoso_result_book' ) );
	if ( in_array( $result_book, array( 'xsmb', 'xsmn', 'xsmt' ), true ) ) {
		return 'so-ket-qua/' . $result_book . '-30-ngay';
	}

	$game = sanitize_key( $get( 'xoso_vietlott_game' ) );
	$games = function_exists( 'generate_xoso_vietlott_route_configs' )
		? generate_xoso_vietlott_route_configs()
		: array();
	if ( isset( $games[ $game ] ) ) {
		return 'vietlott/' . $games[ $game ]['slug'];
	}

	$weekday_archive = sanitize_key( $get( 'xoso_weekday_archive' ) );
	$weekday_configs = function_exists( 'generate_xoso_weekday_archive_configs' )
		? generate_xoso_weekday_archive_configs()
		: array();
	if ( isset( $weekday_configs[ $weekday_archive ] ) ) {
		return $weekday_configs[ $weekday_archive ]['page_path'];
	}

	$route_maps = array(
		'xoso_stats' => function_exists( 'generate_xoso_stats_types' ) ? generate_xoso_stats_types() : array(),
		'xoso_trial' => function_exists( 'generate_xoso_trial_routes' ) ? generate_xoso_trial_routes() : array(),
		'xoso_cau_tool' => function_exists( 'generate_xoso_cau_tool_types' ) ? generate_xoso_cau_tool_types() : array(),
		'xoso_utility' => function_exists( 'generate_xoso_utility_routes' ) ? generate_xoso_utility_routes() : array(),
	);
	foreach ( $route_maps as $query_var => $routes ) {
		$key = sanitize_key( $get( $query_var ) );
		if ( isset( $routes[ $key ]['path'] ) ) {
			return generate_xoso_normalize_virtual_route_key( $routes[ $key ]['path'] );
		}
	}

	return '';
}

function generate_xoso_current_virtual_route_key() {
	static $cache = array();
	$vars = array(
		'xoso_region', 'xoso_weekday', 'xoso_view', 'xoso_province', 'xoso_result_book', 'xoso_vietlott_game',
		'xoso_weekday_archive', 'xoso_stats', 'xoso_trial', 'xoso_cau_tool', 'xoso_utility', 'xoso_embed'
	);
	$key = md5( wp_json_encode( array_map( 'get_query_var', $vars ) ) . '|' . ( is_admin() ? '1' : '0' ) );
	if ( ! array_key_exists( $key, $cache ) ) {
		$cache[ $key ] = generate_xoso_resolve_current_virtual_route_key();
	}
	return $cache[ $key ];
}

function generate_xoso_current_virtual_route_url() {
	$key = generate_xoso_current_virtual_route_key();
	return $key ? home_url( '/' . $key . '/' ) : '';
}

function generate_xoso_current_virtual_seo_override() {
	$key = generate_xoso_current_virtual_route_key();
	if ( ! $key ) {
		return array();
	}
	$all = get_option( 'generate_xoso_virtual_seo_overrides', array() );
	return is_array( $all ) && isset( $all[ $key ] ) && is_array( $all[ $key ] ) ? $all[ $key ] : array();
}

function generate_xoso_utility_seo_defaults( $key ) {
	$defaults = array(
		'index' => array(
			'Tiện ích xổ số trực tuyến - Bộ công cụ KQXS',
			'Bộ tiện ích xổ số trực tuyến gồm lịch mở thưởng, dò kết quả, in vé dò và mã nhúng KQXS; thao tác nhanh, dữ liệu rõ ràng và thuận tiện trên mọi thiết bị.'
		),
		'calendar' => array(
			'Lịch xổ số hôm nay - Lịch mở thưởng 3 miền',
			'Lịch xổ số hôm nay theo từng miền và tỉnh, cho biết ngày mở thưởng XSMB, XSMT, XSMN cùng các kỳ Vietlott để bạn tra cứu nhanh và chính xác.'
		),
		'print' => generate_xoso_seo_page_catalog()['in-ve-do'],
		'checker' => array(
			'Dò kết quả xổ số - Kiểm tra vé số trực tuyến',
			'Dò kết quả xổ số theo tỉnh, ngày quay và dãy số trên vé; công cụ đối chiếu từng giải nhanh, rõ ràng, hỗ trợ kiểm tra vé số ba miền trực tuyến.'
		),
		'embed' => array(
			'Mã nhúng xổ số - Chèn bảng KQXS vào website',
			'Tạo mã nhúng xổ số cho bảng kết quả miền Bắc, miền Trung, miền Nam hoặc từng tỉnh; dễ chèn vào website và tự động cập nhật dữ liệu mới.'
		),
	);
	return $defaults[ $key ] ?? array( '', '' );
}

function generate_xoso_virtual_seo_registry() {
	$items = array();
	$add = static function ( $path, $group, $label, $data ) use ( &$items ) {
		$path = generate_xoso_normalize_virtual_route_key( $path );
		if ( ! $path ) {
			return;
		}
		$title = isset( $data[0] ) ? (string) $data[0] : (string) $label;
		$description = isset( $data[1] ) ? (string) $data[1] : '';
		$items[ $path ] = array(
			'path' => $path,
			'url' => home_url( '/' . $path . '/' ),
			'group' => $group,
			'label' => $label,
			'default_title' => generate_xoso_seo_title_with_brand( $title ),
			'default_description' => generate_xoso_seo_format_description( $description ),
		);
	};

	$weekdays = array( 'thu-2', 'thu-3', 'thu-4', 'thu-5', 'thu-6', 'thu-7', 'chu-nhat' );
	foreach ( generate_xoso_regions() as $region => $config ) {
		foreach ( $weekdays as $weekday ) {
			$day = generate_xoso_weekday_label( $weekday );
			$data = array(
				strtoupper( $region ) . ' ' . $day . ' - Kết quả xổ số ' . $config['label'],
				'Xem ' . strtoupper( $region ) . ' ' . $day . ', kết quả xổ số ' . $config['label']
					. ' đúng ngày trong tuần, cập nhật đầy đủ các giải, bảng loto đầu đuôi và dữ liệu những kỳ trước.',
			);
			$add( $region . '/xo-so-' . $weekday, 'Xổ số theo thứ', strtoupper( $region ) . ' ' . $day, $data );
		}
	}

	$codes = generate_xoso_province_codes();
	$view_labels = array(
		'province' => 'Kết quả',
		'du-doan' => 'Dự đoán',
		'quay-thu' => 'Quay thử',
		'lo-gan' => 'Lô gan'
	);
	foreach ( generate_xoso_provinces() as $region => $provinces ) {
		foreach ( $provinces as $province => $label ) {
			if ( empty( $codes[ $province ] ) ) {
				continue;
			}
			$code = strtoupper( $codes[ $province ] );
			$copy = array(
				'province' => array(
					'Xổ số ' . $label . ' hôm nay - ' . $code . ' trực tiếp',
					'Xem xổ số ' . $label . ' hôm nay, cập nhật ' . $code
						. ' trực tiếp đầy đủ các giải, bảng loto đầu đuôi, lịch mở thưởng và kết quả các kỳ quay trước.'
				),
				'du-doan' => array(
					'Dự đoán ' . $code . ' hôm nay - Soi cầu ' . $label,
					'Dự đoán xổ số ' . $label . ' hôm nay, phân tích cầu loto, lô gan, giải đặc biệt và bộ số ' . $code
						. ' tham khảo từ dữ liệu các kỳ gần nhất.'
				),
				'quay-thu' => array(
					'Quay thử ' . $code . ' hôm nay - Xổ số ' . $label,
					'Quay thử xổ số ' . $label . ' hôm nay theo đúng cơ cấu giải, tạo bộ số ' . $code
						. ' ngẫu nhiên nhanh và miễn phí để tham khảo, thử vận may.'
				),
				'lo-gan' => array(
					'Lô gan ' . $code . ' - Thống kê xổ số ' . $label,
					'Thống kê lô gan ' . $label
						. ' từ dữ liệu nhiều kỳ, xem số ngày chưa về, lần xuất hiện gần nhất và các cặp số ' . $code
						. ' gan lâu để tham khảo.'
				),
			);
			foreach ( $copy as $view => $data ) {
				$path = 'province' === $view
					? $region . '/' . $codes[ $province ] . '-xo-so-' . $province
					: $view . '-' . $codes[ $province ];
				$add( $path, 'Tỉnh/thành', $label . ' – ' . $view_labels[ $view ], $data );
			}
		}
	}

	foreach ( array( 'xsmb', 'xsmn', 'xsmt' ) as $region ) {
		$path = 'so-ket-qua/' . $region . '-30-ngay';
		$add(
			$path,
			'Sổ kết quả',
			strtoupper( $region ) . ' 30 ngày',
			generate_xoso_seo_page_catalog()[ $path ] ?? array()
		);
	}
	foreach ( generate_xoso_vietlott_route_configs() as $config ) {
		$path = 'vietlott/' . $config['slug'];
		$add( $path, 'Vietlott', $config['label'], generate_xoso_seo_page_catalog()[ $path ] ?? array() );
	}
	foreach ( generate_xoso_weekday_archive_configs() as $config ) {
		$data = array(
			'Xổ số ' . $config['label'] . ' - Kết quả XSMB, XSMT, XSMN',
			'Xem xổ số ' . $config['label']
				. ' với kết quả đầy đủ ba miền Bắc, Trung, Nam theo đúng lịch mở thưởng, kèm bảng loto và dữ liệu các kỳ cùng thứ trước đó.',
		);
		$add( $config['page_path'], 'Xổ số toàn quốc theo thứ', $config['label'], $data );
	}
	foreach ( generate_xoso_stats_types() as $config ) {
		$data = generate_xoso_seo_page_catalog()[ $config['path'] ]
			?? array(
				$config['label'] . ' - Phân tích kết quả xổ số',
				$config['label']
					. ' theo miền và từng tỉnh, sử dụng dữ liệu kết quả xổ số nhiều kỳ; tùy chọn số kỳ hoặc năm để tra cứu, đối chiếu và tham khảo chính xác.'
			);
		$add( $config['path'], 'Thống kê', $config['label'], $data );
	}
	foreach ( generate_xoso_trial_routes() as $config ) {
		$add(
			$config['path'],
			'Quay thử',
			$config['label'],
			generate_xoso_seo_page_catalog()[ $config['path'] ] ?? array()
		);
	}
	foreach ( generate_xoso_cau_tool_types() as $config ) {
		$add(
			$config['path'],
			'Thống kê cầu',
			$config['label'],
			generate_xoso_seo_page_catalog()[ $config['path'] ]
				?? array( $config['label'], $config['description'] ?? '' )
		);
	}
	foreach ( generate_xoso_utility_routes() as $key => $config ) {
		$add( $config['path'], 'Tiện ích', $config['label'], generate_xoso_utility_seo_defaults( $key ) );
	}

	$items = apply_filters( 'generate_xoso_virtual_seo_registry', $items );
	if ( is_array( $items ) ) {
		uasort( $items, static function ( $a, $b ) {
			return strnatcasecmp(
				( $a['group'] ?? '' ) . '/' . ( $a['path'] ?? '' ),
				( $b['group'] ?? '' ) . '/' . ( $b['path'] ?? '' )
			);
		} );
	}
	return is_array( $items ) ? $items : array();
}

function generate_xoso_current_seo_data() {
	$brandless = array( '', '' );
	if ( is_admin() || wp_doing_ajax() ) {
		return $brandless;
	}

	$region = sanitize_key( get_query_var( 'xoso_region' ) );
	$weekday = sanitize_key( get_query_var( 'xoso_weekday' ) );
	$view = sanitize_key( get_query_var( 'xoso_view' ) );
	$province = sanitize_key( get_query_var( 'xoso_province' ) );
	$cau_tool = sanitize_key( get_query_var( 'xoso_cau_tool' ) );
	if (
		$cau_tool
			&& function_exists( 'generate_xoso_cau_tool_types' )
			&& isset( generate_xoso_cau_tool_types()[ $cau_tool ] )
	) {
		$path = generate_xoso_cau_tool_types()[ $cau_tool ]['path'];
		return generate_xoso_seo_page_catalog()[ $path ] ?? $brandless;
	}
	$result_book = sanitize_key( get_query_var( 'xoso_result_book' ) );
	if ( in_array( $result_book, array( 'xsmb', 'xsmn', 'xsmt' ), true ) ) {
		return generate_xoso_seo_page_catalog()[ 'so-ket-qua/' . $result_book . '-30-ngay' ] ?? $brandless;
	}
	$vietlott_game = sanitize_key( get_query_var( 'xoso_vietlott_game' ) );
	if (
		$vietlott_game
			&& function_exists( 'generate_xoso_vietlott_route_configs' )
			&& isset( generate_xoso_vietlott_route_configs()[ $vietlott_game ] )
	) {
		return generate_xoso_seo_page_catalog()[
			'vietlott/' . generate_xoso_vietlott_route_configs()[ $vietlott_game ]['slug']
		]
			?? $brandless;
	}
	$trial = sanitize_key( get_query_var( 'xoso_trial' ) );
	if ( $trial && function_exists( 'generate_xoso_trial_routes' ) && isset( generate_xoso_trial_routes()[ $trial ] ) ) {
		return generate_xoso_seo_page_catalog()[ generate_xoso_trial_routes()[ $trial ]['path'] ] ?? $brandless;
	}
	$utility = sanitize_key( get_query_var( 'xoso_utility' ) );
	if (
		$utility
			&& function_exists( 'generate_xoso_utility_routes' )
			&& isset( generate_xoso_utility_routes()[ $utility ] )
	) {
		return generate_xoso_utility_seo_defaults( $utility );
	}

	if ( $province && $view ) {
		$groups = generate_xoso_provinces();
		$label = $groups[ $region ][ $province ] ?? ucwords( str_replace( '-', ' ', $province ) );
		$code = strtoupper( generate_xoso_province_codes()[ $province ] ?? 'KQXS' );
		$copy = array(
			'province' => array(
				'Xổ số ' . $label . ' hôm nay - ' . $code . ' trực tiếp',
				'Xem xổ số ' . $label . ' hôm nay, cập nhật ' . $code
					. ' trực tiếp đầy đủ các giải, bảng loto đầu đuôi, lịch mở thưởng và kết quả các kỳ quay trước.'
			),
			'du-doan' => array(
				'Dự đoán ' . $code . ' hôm nay - Soi cầu ' . $label,
				'Dự đoán xổ số ' . $label . ' hôm nay, phân tích cầu loto, lô gan, giải đặc biệt và bộ số ' . $code
					. ' tham khảo từ dữ liệu các kỳ gần nhất.'
			),
			'quay-thu' => array(
				'Quay thử ' . $code . ' hôm nay - Xổ số ' . $label,
				'Quay thử xổ số ' . $label . ' hôm nay theo đúng cơ cấu giải, tạo bộ số ' . $code
					. ' ngẫu nhiên nhanh và miễn phí để tham khảo, thử vận may.'
			),
			'lo-gan' => array(
				'Lô gan ' . $code . ' - Thống kê xổ số ' . $label,
				'Thống kê lô gan ' . $label
					. ' từ dữ liệu nhiều kỳ, xem số ngày chưa về, lần xuất hiện gần nhất và các cặp số ' . $code
					. ' gan lâu để tham khảo.'
			),
		);
		return $copy[ $view ] ?? $copy['province'];
	}

	if ( $region && $weekday ) {
		$config = generate_xoso_regions()[ $region ] ?? array();
		$day = generate_xoso_weekday_label( $weekday );
		$code = strtoupper( $region );
		$label = $config['label'] ?? str_replace( 'xs', 'miền ', $region );
		return array(
			$code . ' ' . $day . ' - Kết quả xổ số ' . $label,
			'Xem ' . $code . ' ' . $day . ', kết quả xổ số ' . $label
				. ' đúng ngày trong tuần, cập nhật đầy đủ các giải, bảng loto đầu đuôi và dữ liệu những kỳ trước.'
		);
	}

	$weekday_all = function_exists( 'generate_xoso_current_weekday_archive_key' )
		? generate_xoso_current_weekday_archive_key()
		: '';
	if ( $weekday_all ) {
		$day = generate_xoso_weekday_archive_configs()[ $weekday_all ]['label'];
		return array(
			'Xổ số ' . $day . ' - Kết quả XSMB, XSMT, XSMN',
			'Xem xổ số ' . $day
				. ' với kết quả đầy đủ ba miền Bắc, Trung, Nam theo đúng lịch mở thưởng, kèm bảng loto và dữ liệu các kỳ cùng thứ trước đó.'
		);
	}

	if ( function_exists( 'generate_xoso_current_stats_key' ) && ( $stats = generate_xoso_current_stats_key() ) ) {
		if (
			! get_query_var( 'xoso_stats' )
				&& is_page()
				&& 'thong-ke' === trim( (string) get_page_uri( get_queried_object_id() ), '/' )
		) {
			return generate_xoso_seo_page_catalog()['thong-ke'];
		}
		$config = generate_xoso_stats_types()[ $stats ];
		return generate_xoso_seo_page_catalog()[ $config['path'] ]
			?? array(
				$config['label'] . ' - Phân tích kết quả xổ số',
				$config['label']
					. ' theo miền và từng tỉnh, sử dụng dữ liệu kết quả xổ số nhiều kỳ; tùy chọn số kỳ hoặc năm để tra cứu, đối chiếu và tham khảo chính xác.'
			);
	}

	if ( is_front_page() ) {
		return array(
			'Kết quả xổ số hôm nay - KQXS 3 miền trực tiếp',
			'Kết quả xổ số hôm nay cập nhật trực tiếp XSMB, XSMT, XSMN và Vietlott nhanh, chính xác; đầy đủ bảng số, loto đầu đuôi, lịch quay và thống kê KQXS.'
		);
	}

	if ( is_author() ) {
		$author = get_queried_object();
		$name = $author instanceof WP_User && trim( (string) $author->display_name )
			? trim( (string) $author->display_name )
			: 'Ban biên tập';
		$raw = $author instanceof WP_User
			? trim( wp_strip_all_tags( (string) get_user_meta( $author->ID, 'description', true ) ) )
			: '';
		$paged = max( 1, absint( get_query_var( 'paged' ) ) );
		$title = 'Tác giả ' . $name . ' - Bài viết xổ số';
		if ( 1 < $paged ) {
			$title .= ' - Trang ' . $paged;
		}
		return array(
			$title,
			$raw
				?: 'Theo dõi các bài viết của ' . $name . ' tại ' . get_bloginfo( 'name' )
					. ', gồm nội dung xổ số, dự đoán, thống kê và hướng dẫn tra cứu được biên tập, kiểm tra thường xuyên.'
		);
	}

	if ( is_tag() ) {
		$term = get_queried_object();
		$data = $term instanceof WP_Term ? ( generate_xoso_seo_tag_catalog()[ $term->slug ] ?? null ) : null;
		if ( ! $data && $term instanceof WP_Term ) {
			$raw = trim( wp_strip_all_tags( term_description( $term ) ) );
			$data = array(
				$term->name . ' - Bài viết xổ số mới nhất',
				$raw
					?: 'Tổng hợp bài viết ' . $term->name
						. ' mới nhất, cập nhật dữ liệu, nhận định, hướng dẫn tra cứu và những thông tin xổ số liên quan theo thời gian.'
			);
		}
		$paged = max( 1, absint( get_query_var( 'paged' ) ) );
		if ( $data && 1 < $paged ) {
			$data[0] .= ' - Trang ' . $paged;
		}
		return $data ?: $brandless;
	}

	if ( is_category() ) {
		$term = get_queried_object();
		$data = generate_xoso_seo_category_catalog()[ $term->slug ] ?? null;
		if ( $data ) {
			return $data;
		}
		return array(
			$term->name . ' - Tin xổ số mới nhất',
			'Cập nhật ' . $term->name
				. ' mới nhất, tổng hợp bài viết, dữ liệu kết quả xổ số và thông tin tham khảo được sắp xếp rõ ràng, thuận tiện tra cứu.'
		);
	}

	if ( is_singular( 'post' ) ) {
		$post = get_queried_object();
		$raw = has_excerpt( $post ) ? $post->post_excerpt : strip_shortcodes( $post->post_content );
		return array( get_the_title( $post ), generate_xoso_seo_trim(
			$raw
				?: get_the_title( $post )
					. ' - cập nhật thông tin xổ số mới nhất, dữ liệu tham khảo và nội dung liên quan.',
			155
		) );
	}

	if ( is_page() ) {
		$path = trim( (string) get_page_uri( get_queried_object_id() ), '/' );
		$data = generate_xoso_seo_page_catalog()[ $path ] ?? null;
		if ( $data ) {
			return $data;
		}
		$post = get_queried_object();
		$raw = strip_shortcodes( $post->post_excerpt ?: $post->post_content );
		return array( get_the_title( $post ) . ' - Xổ số hôm nay', generate_xoso_seo_trim(
			$raw
				?: 'Thông tin ' . get_the_title( $post )
					. ', cập nhật dữ liệu xổ số mới nhất, hướng dẫn tra cứu kết quả và nội dung tham khảo rõ ràng, thuận tiện.',
			155
		) );
	}

	return $brandless;
}

function xp_reader_meta() {
    global $wp;
    $path = trim((string) $wp->request, '/');
    return [
        'tin-tuc/chuyen-muc/du-doan' => ['Đọc lại dự đoán xổ số', 'Kiểm tra ngày đăng, các lần sửa và phạm vi của nhận định trước giờ quay.'],
        'tin-tuc/chuyen-muc/du-doan-xsmb' => ['Đối chiếu dự đoán miền Bắc', 'Phân biệt cách dò hai số cuối giải đặc biệt với dò toàn bảng XSMB.'],
        'tin-tuc/chuyen-muc/du-doan-xsmt' => ['Dự đoán miền Trung theo từng đài', 'Xác định cột cần đối chiếu trên bảng miền Trung khi đọc nhận định cũ.'],
        'tin-tuc/chuyen-muc/du-doan-xsmn' => ['Cách kiểm tra dự đoán miền Nam', 'Đếm số buổi quay của cùng một tỉnh và nhận diện tuần thiếu kết quả.'],
        'so-mo' => ['Sổ mơ và liên tưởng dân gian', 'Tra hình ảnh trong giấc mơ và tìm hiểu giới hạn của cách ghép số dân gian.'],
        'tin-tuc' => ['Tin xổ số và lịch mở thưởng', 'Đọc ngày áp dụng của thông báo và đối chiếu với kỳ mở thưởng trên vé.'],
        'gioi-thieu' => ['Giới thiệu Xổ Số Pro', 'Tìm lại bảng kết quả từ vé cũ, in bảng theo đài và kiểm tra ngày của bản lưu.'],
        'lien-he' => ['Gửi phản hồi về bảng số', 'Cách báo nhầm đài hoặc sai hạng giải mà vẫn giữ kín số vé.'],
        'chinh-sach-bao-mat' => ['Bảo mật thông tin khi dò vé', 'Kiểm tra địa chỉ trang, lệnh in và tệp đính kèm khi dùng máy chung.'],
        'dieu-khoan-su-dung' => ['Điều khoản sử dụng bảng kết quả', 'Phạm vi tham khảo của dữ liệu, bản in, mã nhúng và công cụ quay thử.'],
        'choi-co-trach-nhiem' => ['Chơi có trách nhiệm', 'Đặt giới hạn chi tiêu và nhận biết lúc cần tạm dừng việc dò số.'],
        'quay-thu' => ['Quay thử xổ số', 'Xem một lượt quay mô phỏng và tra lại năm lượt gần nhất.'],
    ][$path] ?? null;
}

function generate_xoso_seo_title() {
    if ($reader = xp_reader_meta()) return $reader[0] . ' | Xổ Số Pro';
	$override = generate_xoso_current_virtual_seo_override();
	if ( ! empty( $override['title'] ) ) {
		return generate_xoso_seo_trim( $override['title'], 200, false );
	}
	$data = generate_xoso_current_seo_data();
	return ! empty( $data[0] ) ? generate_xoso_seo_title_with_brand( $data[0] ) : '';
}

function generate_xoso_seo_description() {
    if ($reader = xp_reader_meta()) return $reader[1];
	$override = generate_xoso_current_virtual_seo_override();
	if ( ! empty( $override['description'] ) ) {
		return generate_xoso_seo_trim( $override['description'], 320, false );
	}
	$data = generate_xoso_current_seo_data();
	return generate_xoso_seo_format_description( $data[1] ?? '' );
}

function generate_xoso_current_object_seo_meta( $meta_key ) {
	$object = get_queried_object();
	$value = '';
	if ( $object instanceof WP_Post ) {
		$value = get_post_meta( $object->ID, $meta_key, true );
	} elseif ( $object instanceof WP_Term ) {
		$value = get_term_meta( $object->term_id, $meta_key, true );
	} elseif ( $object instanceof WP_User ) {
		$value = get_user_meta( $object->ID, $meta_key, true );
	} elseif ( is_home() && get_option( 'page_for_posts' ) ) {
		$value = get_post_meta( (int) get_option( 'page_for_posts' ), $meta_key, true );
	}
	return trim( wp_strip_all_tags( (string) $value ) );
}

function generate_xoso_has_explicit_rank_math_meta( $field ) {
	return '' !== generate_xoso_current_object_seo_meta( 'rank_math_' . sanitize_key( $field ) );
}

function generate_xoso_rank_math_title( $title ) {
	if ( generate_xoso_current_virtual_route_key() ) {
		$custom = generate_xoso_seo_title();
		return $custom ?: $title;
	}
	if ( generate_xoso_has_explicit_rank_math_meta( 'title' ) ) {
		return $title;
	}
	$custom = generate_xoso_seo_title();
	return $custom ? $custom : $title;
}
add_filter( 'rank_math/frontend/title', 'generate_xoso_rank_math_title', 20 );

function generate_xoso_rank_math_description( $description ) {
	if ( generate_xoso_current_virtual_route_key() ) {
		$custom = generate_xoso_seo_description();
		return $custom ?: $description;
	}
	if ( generate_xoso_has_explicit_rank_math_meta( 'description' ) ) {
		return $description;
	}
	$custom = generate_xoso_seo_description();
	return $custom ? $custom : $description;
}
add_filter( 'rank_math/frontend/description', 'generate_xoso_rank_math_description', 20 );

function generate_xoso_rank_math_canonical( $canonical ) {
	if ( function_exists( 'generate_xoso_current_embed' ) && generate_xoso_current_embed() ) {
		return '';
	}
	$custom = generate_xoso_current_virtual_route_url();
	if ( $custom ) {
		return $custom;
	}
	if ( is_category() ) {
		$term = get_queried_object();
		if ( $term instanceof WP_Term && in_array( $term->slug, generate_xoso_editorial_category_slugs(), true ) ) {
			$archive = generate_xoso_archive_canonical_url();
			return $archive ?: $canonical;
		}
	}
	return $canonical;
}
add_filter( 'rank_math/frontend/canonical', 'generate_xoso_rank_math_canonical', 20 );

function generate_xoso_yoast_title( $title ) {
	if ( generate_xoso_current_virtual_route_key() ) {
		$custom = generate_xoso_seo_title();
		return $custom ?: $title;
	}
	if ( '' !== generate_xoso_current_object_seo_meta( '_yoast_wpseo_title' ) ) {
		return $title;
	}
	$custom = generate_xoso_seo_title();
	return $custom ?: $title;
}

function generate_xoso_yoast_description( $description ) {
	if ( generate_xoso_current_virtual_route_key() ) {
		$custom = generate_xoso_seo_description();
		return $custom ?: $description;
	}
	if ( '' !== generate_xoso_current_object_seo_meta( '_yoast_wpseo_metadesc' ) ) {
		return $description;
	}
	$custom = generate_xoso_seo_description();
	return $custom ?: $description;
}
add_filter( 'wpseo_title', 'generate_xoso_yoast_title', 20 );
add_filter( 'wpseo_metadesc', 'generate_xoso_yoast_description', 20 );
add_filter( 'wpseo_canonical', 'generate_xoso_rank_math_canonical', 20 );

function generate_xoso_disable_virtual_route_redirect( $redirect_url ) {
	return generate_xoso_current_virtual_route_key() ? false : $redirect_url;
}
add_filter( 'redirect_canonical', 'generate_xoso_disable_virtual_route_redirect', PHP_INT_MAX );

function generate_xoso_editorial_category_slugs() {
	return array( 'du-doan', 'du-doan-xsmb', 'du-doan-xsmt', 'du-doan-xsmn', 'tin-xo-so', 'so-mo' );
}

function generate_xoso_redirect_noncanonical_public_url() {
	if (
		is_admin()
			|| wp_doing_ajax()
			|| is_feed()
			|| is_preview()
			|| ( function_exists( 'generate_xoso_is_rest_request' ) && generate_xoso_is_rest_request() )
	) {
		return;
	}
	$method = strtoupper( (string) ( $_SERVER['REQUEST_METHOD'] ?? 'GET' ) );
	if ( ! in_array( $method, array( 'GET', 'HEAD' ), true ) ) {
		return;
	}

	$target = '';
	if ( generate_xoso_current_virtual_route_key() ) {
		$target = generate_xoso_current_virtual_route_url();
	} elseif ( is_category() ) {
		$term = get_queried_object();
		if ( $term instanceof WP_Term && in_array( $term->slug, generate_xoso_editorial_category_slugs(), true ) ) {
			$target = get_term_link( $term );
			if ( ! is_wp_error( $target ) && 1 < max( 1, absint( get_query_var( 'paged' ) ) ) ) {
				$target = trailingslashit( $target )
					. user_trailingslashit( 'page/' . max( 1, absint( get_query_var( 'paged' ) ) ), 'paged' );
			}
		}
	} elseif (
		is_singular( 'post' )
			&& function_exists( 'generate_xoso_is_prediction_content' )
			&& generate_xoso_is_prediction_content()
	) {
		$target = get_permalink( get_queried_object_id() );
	}

	if ( ! $target || is_wp_error( $target ) ) {
		return;
	}
	$request_slug = trim( (string) wp_parse_url( wp_unslash( $_SERVER['REQUEST_URI'] ?? '/' ), PHP_URL_PATH ), '/' );
	$target_slug = trim( (string) wp_parse_url( $target, PHP_URL_PATH ), '/' );
	$request_path = $request_slug ? '/' . $request_slug . '/' : '/';
	$target_path = $target_slug ? '/' . $target_slug . '/' : '/';
	$route_args = array(
		'xoso_region', 'xoso_weekday', 'xoso_view', 'xoso_province', 'xoso_code', 'tinh', 'category_name', 'cat',
		'paged', 'page', 'date', 'game'
	);
	$has_raw_route_args = (bool) array_intersect( $route_args, array_keys( $_GET ) );
	foreach ( array_keys( $_GET ) as $query_key ) {
		if ( 0 === strpos( (string) $query_key, 'xoso_' ) ) {
			$has_raw_route_args = true;
			break;
		}
	}
	if (
		strtolower( rawurldecode( $request_path ) ) === strtolower( rawurldecode( $target_path ) )
			&& ! $has_raw_route_args
	) {
		return;
	}

	wp_safe_redirect( $target, 301, 'Xoso canonical route' );
	exit;
}
add_action( 'template_redirect', 'generate_xoso_redirect_noncanonical_public_url', 0 );

function generate_xoso_rank_math_robots( $robots ) {
	if ( function_exists( 'generate_xoso_current_embed' ) && generate_xoso_current_embed() ) {
		return array( 'index' => 'noindex', 'follow' => 'nofollow' );
	}
	if ( is_page() && 'sample-page' === get_post_field( 'post_name', get_queried_object_id() ) ) {
		return array( 'index' => 'noindex', 'follow' => 'follow' );
	}
	if ( generate_xoso_current_virtual_route_key() ) {
		$override = generate_xoso_current_virtual_seo_override();
		$index = 'noindex' === ( $override['robots'] ?? 'index' ) ? 'noindex' : 'index';
		$robots = is_array( $robots ) ? $robots : array();
		$robots['index'] = $index;
		$robots['follow'] = 'follow';
	} elseif ( is_category() ) {
		$term = get_queried_object();
		$saved = $term instanceof WP_Term ? get_term_meta( $term->term_id, 'rank_math_robots', true ) : '';
		if (
			$term instanceof WP_Term
				&& in_array( $term->slug, generate_xoso_editorial_category_slugs(), true )
				&& empty( $saved )
		) {
			$robots = is_array( $robots ) ? $robots : array();
			$robots['index'] = 'index';
			$robots['follow'] = 'follow';
		}
	}
	return $robots;
}
add_filter( 'rank_math/frontend/robots', 'generate_xoso_rank_math_robots', 20 );

function generate_xoso_rank_math_schema_graph( $data, $jsonld = null ) {
	if ( ! is_array( $data ) || ( function_exists( 'generate_xoso_current_embed' ) && generate_xoso_current_embed() ) ) {
		return $data;
	}

	$canonical = generate_xoso_current_virtual_route_url();
	if ( $canonical ) {
		foreach ( $data as $entity_key => $entity ) {
			$types = is_array( $entity ) && isset( $entity['@type'] ) ? (array) $entity['@type'] : array();
			if ( array_intersect( $types, array( 'Article', 'BlogPosting', 'NewsArticle' ) ) ) {
				unset( $data[ $entity_key ] );
			}
		}
		$type = get_query_var( 'xoso_utility' ) || get_query_var( 'xoso_trial' ) ? 'WebPage' : 'CollectionPage';
		$webpage = isset( $data['WebPage'] ) && is_array( $data['WebPage'] ) ? $data['WebPage'] : array();
		$title = generate_xoso_seo_title();
		$description = generate_xoso_seo_description();
		$webpage = array_merge( $webpage, array(
			'@type' => $type,
			'@id' => $canonical . '#webpage',
			'url' => $canonical,
			'name' => $title,
			'description' => $description,
			'inLanguage' => get_bloginfo( 'language' ) ?: 'vi',
		) );

		$data['BreadcrumbList'] = array(
			'@type' => 'BreadcrumbList',
			'@id' => $canonical . '#breadcrumb',
			'itemListElement' => array(
				array(
					'@type' => 'ListItem',
					'position' => 1,
					'item' => array( '@id' => home_url( '/' ), 'name' => 'Trang chủ' ),
				),
				array(
					'@type' => 'ListItem',
					'position' => 2,
					'item' => array( '@id' => $canonical, 'name' => $title ),
				),
			),
		);
		$webpage['breadcrumb'] = array( '@id' => $canonical . '#breadcrumb' );
		$data['WebPage'] = array_filter( $webpage );
	}

	$item_list = generate_xoso_tag_itemlist_schema_data();
	if ( $item_list ) {
		$data['XosoItemList'] = $item_list;
	}
	return $data;
}
add_filter( 'rank_math/json_ld', 'generate_xoso_rank_math_schema_graph', 95, 2 );

function generate_xoso_rank_math_virtual_og_type( $type ) {
	return generate_xoso_current_virtual_route_key() ? 'website' : $type;
}
add_filter( 'rank_math/opengraph/type', 'generate_xoso_rank_math_virtual_og_type', 20 );

function generate_xoso_rank_math_virtual_article_meta( $value ) {
	return generate_xoso_current_virtual_route_key() ? '' : $value;
}
foreach (
	array(
		'article_author',
		'article_tag',
		'article_section',
		'article_published_time',
		'article_modified_time',
		'og_updated_time'
	) as $social_property
) {
	add_filter( 'rank_math/opengraph/facebook/' . $social_property, 'generate_xoso_rank_math_virtual_article_meta', 20 );
}

function generate_xoso_rank_math_virtual_slack_data( $data ) {
	return generate_xoso_current_virtual_route_key() ? array() : $data;
}
add_filter( 'rank_math/opengraph/slack_enhanced_data', 'generate_xoso_rank_math_virtual_slack_data', 20 );

function generate_xoso_exclude_starter_page_from_sitemap( $where, $post_type ) {
	return 'page' === $post_type ? $where . " AND p.post_name <> 'sample-page'" : $where;
}
add_filter( 'rank_math/sitemap/post_count/where', 'generate_xoso_exclude_starter_page_from_sitemap', 20, 2 );
add_filter( 'rank_math/sitemap/get_posts/where', 'generate_xoso_exclude_starter_page_from_sitemap', 20, 2 );

function generate_xoso_render_auxiliary_schema() {
	if ( is_admin() || is_feed() || generate_xoso_has_active_seo_plugin() ) {
		return;
	}

	$site_name = get_bloginfo( 'name' );
	$home_url = home_url( '/' );
	$canonical = generate_xoso_current_virtual_route_url();
	if ( ! $canonical && is_singular() ) {
		$canonical = get_permalink();
	}
	if ( ! $canonical ) {
		$canonical = generate_xoso_archive_canonical_url() ?: $home_url;
	}
	$title = generate_xoso_seo_title() ?: wp_get_document_title();
	$description = generate_xoso_seo_description();
	$schema = array( '@context' => 'https://schema.org', '@graph' => array(), );

	$schema['@graph'][] = array(
		'@type' => 'Organization',
		'@id' => $home_url . '#organization',
		'name' => $site_name,
		'url' => $home_url,
	);

	$schema['@graph'][] = array(
		'@type' => 'WebSite',
		'@id' => $home_url . '#website',
		'url' => $home_url,
		'name' => $site_name,
		'publisher' => array( '@id' => $home_url . '#organization' ),
		'inLanguage' => 'vi',
		'potentialAction' => array(
			'@type' => 'SearchAction',
			'target' => $home_url . '?s={search_term_string}',
			'query-input' => 'required name=search_term_string',
		),
	);
	$schema['@graph'][] = array_filter( array(
		'@type' => generate_xoso_current_virtual_route_key()
			&& ! get_query_var( 'xoso_utility' )
			&& ! get_query_var( 'xoso_trial' )
			? 'CollectionPage'
			: 'WebPage',
		'@id' => $canonical . '#webpage',
		'url' => $canonical,
		'name' => $title,
		'description' => $description,
		'isPartOf' => array( '@id' => $home_url . '#website' ),
		'inLanguage' => get_bloginfo( 'language' ) ?: 'vi',
	) );

	if ( is_singular( 'post' ) ) {
		$post = get_queried_object();
		if ( $post instanceof WP_Post ) {
			$schema['@graph'][] = array(
				'@type' => 'Article',
				'@id' => get_permalink( $post ) . '#article',
				'headline' => wp_strip_all_tags( get_the_title( $post ) ),
				'author' => array( '@id' => $home_url . '#organization' ),
				'publisher' => array( '@id' => $home_url . '#organization' ),
				'datePublished' => get_the_date( DATE_W3C, $post ),
				'dateModified' => get_the_modified_date( DATE_W3C, $post ),
				'description' => wp_trim_words( wp_strip_all_tags( $post->post_excerpt ?: $post->post_content ), 30 ),
				'mainEntityOfPage' => array( '@id' => $canonical . '#webpage' ),
			);
		}
	}

	if ( is_singular() || is_archive() || is_home() || is_front_page() ) {
		$items = array();
		$items[] = array( '@type' => 'ListItem', 'position' => 1, 'name' => 'Trang chủ', 'item' => $home_url );
		if ( generate_xoso_current_virtual_route_key() ) {
			$items[] = array( '@type' => 'ListItem', 'position' => 2, 'name' => $title, 'item' => $canonical );
		} elseif ( is_singular() ) {
			$post = get_queried_object();
			if ( $post instanceof WP_Post ) {
				$items[] = array(
					'@type' => 'ListItem',
					'position' => 2,
					'name' => wp_strip_all_tags( get_the_title( $post ) ),
					'item' => get_permalink( $post )
				);
			}
		}
		if ( $items ) {
			$schema['@graph'][] = array(
				'@type' => 'BreadcrumbList',
				'@id' => $canonical . '#breadcrumb',
				'itemListElement' => $items,
			);
		}
	}
	$item_list = generate_xoso_tag_itemlist_schema_data();
	if ( $item_list ) {
		$schema['@graph'][] = $item_list;
	}

	echo '<script type="application/ld+json" class="xp-auxiliary-schema">'
		. wp_json_encode( $schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP ) . '</script>' . "\n";
}
add_action( 'wp_head', 'generate_xoso_render_auxiliary_schema', 60 );

function generate_xoso_seo_format_description( $raw ) {
	if ( ! $raw ) {
		return '';
	}
	$description = trim( $raw );
	$length = function_exists( 'mb_strlen' ) ? mb_strlen( $description, 'UTF-8' ) : strlen( $description );
	if ( $length < 135 ) {
		$description .= ' Cập nhật mỗi ngày.';
	}
	return generate_xoso_seo_trim( $description, 160 );
}

function generate_xoso_filter_seo_title( $existing = '' ) {
	if ( generate_xoso_has_active_seo_plugin() ) {
		return $existing;
	}
	$title = generate_xoso_seo_title();
	return $title ?: $existing;
}
add_filter( 'pre_get_document_title', 'generate_xoso_filter_seo_title', 99 );

function generate_xoso_stats_seo_canonical( $canonical ) {
	if ( function_exists( 'generate_xoso_current_stats_key' ) && ( $key = generate_xoso_current_stats_key() ) ) {
		if ( get_query_var( 'xoso_stats' ) && isset( generate_xoso_stats_types()[ $key ] ) ) {
			return home_url( '/' . trim( generate_xoso_stats_types()[ $key ]['path'], '/' ) . '/' );
		}
		return get_permalink( get_queried_object_id() );
	}
	return $canonical;
}

function generate_xoso_native_canonical( $canonical ) {
	$virtual = generate_xoso_current_virtual_route_url();
	if ( $virtual ) {
		return $virtual;
	}
	if ( generate_xoso_has_active_seo_plugin() ) {
		return $canonical;
	}
	$handlers = array(
		'generate_xoso_route_canonical', 'generate_xoso_vietlott_canonical', 'generate_xoso_weekday_archive_canonical',
		'generate_xoso_stats_seo_canonical', 'generate_xoso_result_book_canonical', 'generate_xoso_trial_canonical',
		'generate_xoso_cau_tool_canonical', 'generate_xoso_utility_canonical',
	);
	foreach ( $handlers as $handler ) {
		if ( function_exists( $handler ) ) {
			$canonical = $handler( $canonical );
		}
	}
	return $canonical;
}
add_filter( 'get_canonical_url', 'generate_xoso_native_canonical', 200 );

function generate_xoso_archive_canonical_url() {
	// The group directory links to ten topic pages, separate from the searchable dictionary.
	if ( 'dream-groups' === get_query_var( 'xu_directory' ) && ! is_404() ) {
		return home_url( '/so-mo/nhom/' );
	}

	$paged = max( 1, absint( get_query_var( 'paged' ) ) );
	$url = '';
	if ( is_front_page() || is_home() ) {
		$url = home_url( '/' );
	} elseif ( is_category() || is_tag() || is_tax() ) {
		$term = get_queried_object();
		$url = $term instanceof WP_Term ? get_term_link( $term ) : '';
		$url = is_wp_error( $url ) ? '' : $url;
	} elseif ( is_author() ) {
		$author = get_queried_object();
		$url = $author instanceof WP_User ? get_author_posts_url( $author->ID, $author->user_nicename ) : '';
	} elseif ( is_post_type_archive() ) {
		$url = get_post_type_archive_link( get_query_var( 'post_type' ) );
	}
	if ( $url && 1 < $paged ) {
		$url = trailingslashit( $url ) . user_trailingslashit( 'page/' . $paged, 'paged' );
	}
	return $url;
}

function generate_xoso_render_fallback_canonical() {
	if ( generate_xoso_has_active_seo_plugin() || is_singular() ) {
		return;
	}
	$canonical = generate_xoso_archive_canonical_url();
	if ( $canonical ) {
		echo '<link rel="canonical" href="' . esc_url( $canonical ) . '">' . "\n";
	}
}
generate_xoso_add_after_parent( 'wp_head', 'generate_xoso_render_fallback_canonical', 1 );

function generate_xoso_render_fallback_description() {
	if ( generate_xoso_has_active_seo_plugin() ) {
		return;
	}
	$description = generate_xoso_seo_description();
	if ( $description ) {
		echo '<meta name="description" content="' . esc_attr( $description ) . '">' . "\n";
	}
}
add_action( 'wp_head', 'generate_xoso_render_fallback_description', 2 );

function generate_xoso_render_fallback_social() {
	if ( generate_xoso_has_active_seo_plugin() || is_feed() ) {
		return;
	}
	$url = generate_xoso_current_virtual_route_url();
	if ( ! $url ) {
		$url = is_singular() ? (string) wp_get_canonical_url() : (string) generate_xoso_archive_canonical_url();
	}
	$tags = array(
		'og:locale' => 'vi_VN',
		'og:type' => is_singular( 'post' ) ? 'article' : 'website',
		'og:site_name' => get_bloginfo( 'name' ),
		'og:title' => generate_xoso_seo_title() ?: wp_get_document_title(),
		'og:description' => generate_xoso_seo_description(),
		'og:url' => $url ?: home_url( '/' ),
	);
	foreach ( array_filter( $tags ) as $property => $content ) {
		$value = 'og:url' === $property ? esc_url( $content ) : esc_attr( $content );
		echo '<meta property="' . esc_attr( $property ) . '" content="' . $value . '">' . "\n";
	}
	xp_share_tags( (string) $tags['og:title'], (string) $tags['og:description'] );
}
add_action( 'wp_head', 'generate_xoso_render_fallback_social', 3 );

function generate_xoso_tag_itemlist_schema_data() {
	if ( ! is_tag() || is_feed() || empty( $GLOBALS['wp_query']->posts ) ) {
		return array();
	}
	$term = get_queried_object();
	$paged = max( 1, absint( get_query_var( 'paged' ) ) );
	$size = max( 1, (int) get_option( 'posts_per_page', 10 ) );
	$items = array();
	foreach ( array_values( $GLOBALS['wp_query']->posts ) as $index => $post ) {
		$items[] = array(
			'@type' => 'ListItem',
			'position' => ( ( $paged - 1 ) * $size ) + $index + 1,
			'name' => wp_strip_all_tags( html_entity_decode( get_the_title( $post ), ENT_QUOTES, 'UTF-8' ) ),
			'url' => get_permalink( $post ),
		);
	}
	return array(
		'@type' => 'ItemList',
		'@id' => generate_xoso_archive_canonical_url() . '#itemlist',
		'name' => $term instanceof WP_Term ? 'Bài viết ' . $term->name : 'Bài viết theo thẻ',
		'numberOfItems' => count( $items ),
		'itemListOrder' => 'https://schema.org/ItemListOrderDescending',
		'itemListElement' => $items,
	);
}

function generate_xoso_virtual_route_needs_sitemap( $path ) {
	$page = generate_xoso_pillar_page( trim( (string) $path, '/' ) );
	return ! ( $page instanceof WP_Post && 'publish' === $page->post_status );
}

function generate_xoso_virtual_route_is_indexable( $path ) {
	$path = generate_xoso_normalize_virtual_route_key( $path );
	$overrides = get_option( 'generate_xoso_virtual_seo_overrides', array() );
	$directive = is_array( $overrides ) && isset( $overrides[ $path ]['robots'] )
		? $overrides[ $path ]['robots']
		: 'index';
	return 'noindex' !== $directive;
}

function generate_xoso_virtual_sitemap_urls() {
	$urls = array();
	$weekdays = array( 'thu-2', 'thu-3', 'thu-4', 'thu-5', 'thu-6', 'thu-7', 'chu-nhat' );
	foreach ( array_keys( generate_xoso_regions() ) as $region ) {
		foreach ( $weekdays as $weekday ) {
			$urls[] = home_url( '/' . $region . '/xo-so-' . $weekday . '/' );
		}
	}

	foreach ( generate_xoso_provinces() as $region => $provinces ) {
		foreach ( array_keys( $provinces ) as $province ) {
			foreach ( array( 'result', 'du-doan', 'quay-thu', 'lo-gan' ) as $view ) {
				$urls[] = generate_xoso_province_url( $region, $province, $view );
			}
		}
	}

	foreach ( array( 'xsmb', 'xsmn', 'xsmt' ) as $region ) {
		$path = 'so-ket-qua/' . $region . '-30-ngay';
		if ( generate_xoso_virtual_route_needs_sitemap( $path ) ) {
			$urls[] = generate_xoso_result_book_url( $region );
		}
	}
	foreach ( generate_xoso_vietlott_route_configs() as $game => $config ) {
		$path = 'vietlott/' . $config['slug'];
		if ( generate_xoso_virtual_route_needs_sitemap( $path ) ) {
			$urls[] = generate_xoso_vietlott_game_url( $game );
		}
	}
	foreach ( generate_xoso_weekday_archive_configs() as $config ) {
		if ( generate_xoso_virtual_route_needs_sitemap( $config['page_path'] ) ) {
			$urls[] = home_url( '/' . trim( $config['page_path'], '/' ) . '/' );
		}
	}
	foreach ( generate_xoso_stats_types() as $config ) {
		if ( generate_xoso_virtual_route_needs_sitemap( $config['path'] ) ) {
			$urls[] = home_url( '/' . trim( $config['path'], '/' ) . '/' );
		}
	}
	foreach ( generate_xoso_trial_routes() as $config ) {
		if ( generate_xoso_virtual_route_needs_sitemap( $config['path'] ) ) {
			$urls[] = home_url( '/' . trim( $config['path'], '/' ) . '/' );
		}
	}
	foreach ( generate_xoso_cau_tool_types() as $config ) {
		if ( generate_xoso_virtual_route_needs_sitemap( $config['path'] ) ) {
			$urls[] = home_url( '/' . trim( $config['path'], '/' ) . '/' );
		}
	}
	foreach ( generate_xoso_utility_routes() as $key => $config ) {
		if ( 'index' !== $key && generate_xoso_virtual_route_needs_sitemap( $config['path'] ) ) {
			$urls[] = home_url( '/' . trim( $config['path'], '/' ) . '/' );
		}
	}

	$urls = array_values( array_unique( array_filter( array_map( 'esc_url_raw', $urls ) ) ) );
	$urls = array_values( array_filter(
		$urls,
		static function ( $url ) {
			$path = trim( (string) wp_parse_url( $url, PHP_URL_PATH ), '/' );
			return generate_xoso_virtual_route_is_indexable( $path );
		}
	) );
	sort( $urls, SORT_STRING );
	return apply_filters( 'generate_xoso_virtual_sitemap_urls', $urls );
}

function generate_xoso_rank_math_category_sitemap_content( $content ) {
	$hub = get_term_by( 'slug', 'du-doan', 'category' );
	if ( ! $hub instanceof WP_Term ) {
		return $content;
	}
	if (
		0 < (int) $hub->count
			|| (
				class_exists( '\\RankMath\\Helper' )
					&& \RankMath\Helper::get_settings( 'sitemap.tax_category_include_empty' )
			)
	) {
		return $content;
	}
	$url = get_term_link( $hub );
	if ( is_wp_error( $url ) || false !== strpos( (string) $content, (string) $url ) ) {
		return $content;
	}
	$ids = function_exists( 'generate_xoso_prediction_category_ids' )
		? generate_xoso_prediction_category_ids()
		: array( (int) $hub->term_id );
	$latest = get_posts( array(
		'post_type' => 'post',
		'post_status' => 'publish',
		'posts_per_page' => 1,
		'fields' => 'ids',
		'category__in' => $ids,
		'orderby' => 'modified',
		'order' => 'DESC',
		'ignore_sticky_posts' => true,
		'no_found_rows' => true,
		'update_post_meta_cache' => false,
		'update_post_term_cache' => false,
	) );
	$lastmod = $latest ? get_post_modified_time( DATE_W3C, true, $latest[0] ) : '';
	$entry = '<url><loc>' . htmlspecialchars( $url, ENT_XML1 | ENT_QUOTES, 'UTF-8' ) . '</loc>';
	if ( $lastmod ) {
		$entry .= '<lastmod>' . htmlspecialchars( $lastmod, ENT_XML1 | ENT_QUOTES, 'UTF-8' ) . '</lastmod>';
	}
	return $content . $entry . '</url>' . "\n";
}
add_filter( 'rank_math/sitemap/category_content', 'generate_xoso_rank_math_category_sitemap_content', 20 );

function generate_xoso_register_virtual_sitemap() {
	add_rewrite_rule( '^xoso-routes\.xml$', 'index.php?xoso_public_sitemap=1', 'top' );
}
add_action( 'init', 'generate_xoso_register_virtual_sitemap', 19 );

function generate_xoso_virtual_sitemap_query_var( $vars ) {
	$vars[] = 'xoso_public_sitemap';
	return $vars;
}
add_filter( 'query_vars', 'generate_xoso_virtual_sitemap_query_var' );

function generate_xoso_render_virtual_sitemap() {
	if ( ! get_query_var( 'xoso_public_sitemap' ) ) {
		return;
	}
	status_header( 200 );
	header( 'Content-Type: application/xml; charset=UTF-8' );
	header( 'X-Robots-Tag: noindex, follow', true );
	header( 'Cache-Control: public, max-age=300, s-maxage=3600, stale-while-revalidate=600', true );
	$lastmod = wp_date( 'Y-m-d\T00:00:00P' );
	echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
	echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
	foreach ( generate_xoso_virtual_sitemap_urls() as $url ) {
		echo "\t<url><loc>" . esc_xml( $url ) . '</loc><lastmod>' . esc_xml( $lastmod ) . '</lastmod></url>' . "\n";
	}
	echo '</urlset>';
	exit;
}
add_action( 'template_redirect', 'generate_xoso_render_virtual_sitemap', 0 );

function generate_xoso_rank_math_sitemap_index( $xml ) {
	$location = home_url( '/xoso-routes.xml' );
	if ( false !== strpos( (string) $xml, esc_xml( $location ) ) ) {
		return $xml;
	}
	$entry = "\t<sitemap>\n";
	$entry .= "\t\t<loc>" . esc_xml( $location ) . "</loc>\n";
	$entry .= "\t\t<lastmod>" . esc_xml( wp_date( 'Y-m-d\T00:00:00P' ) ) . "</lastmod>\n";
	$entry .= "\t</sitemap>\n";
	return $xml . $entry;
}
add_filter( 'rank_math/sitemap/index', 'generate_xoso_rank_math_sitemap_index', 20 );

function generate_xoso_maybe_refresh_virtual_sitemap() {
	if ( '3' === get_option( 'generate_xoso_virtual_sitemap_schema' ) ) {
		return;
	}
	update_option( 'generate_xoso_pending_rewrite_flush', '1', false );
	update_option( 'generate_xoso_virtual_sitemap_schema', '3', false );
	if (
		class_exists( '\\RankMath\\Sitemap\\Cache' )
			&& is_callable( array( '\\RankMath\\Sitemap\\Cache', 'invalidate_storage' ) )
	) {
		\RankMath\Sitemap\Cache::invalidate_storage();
	}
}
add_action( 'init', 'generate_xoso_maybe_refresh_virtual_sitemap', 98 );
