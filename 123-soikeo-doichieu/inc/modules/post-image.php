<?php
defined('ABSPATH') || exit;

add_filter('skdc_cover_look', function () {
    $look = array();
    foreach (array('header', 'bright', 'accent') as $key) {
        $look[$key] = (string) skdc_design($key);
    }
    return $look + (SKDC_SITE['cover'] ?? array());
});

function skdc_prediction_fixture(int $post_id): ?array
{
    $ref = skdc_post_match_ref($post_id);
    if (!$ref) {
        return null;
    }
    $kick = (int) get_post_meta($post_id, '_skdc_kick', true);
    foreach ($kick ? array(skdc_time($kick, 'Ymd')) : array_map(fn ($i) => skdc_today('Ymd', $i), range(-1, 10)) as $day) {
        $feed = skdc_match_feed('fixtures/' . $day . '.json');
        foreach (is_wp_error($feed) ? array() : $feed['matches'] as $m) {
            if ($m['id'] === $ref[1]) {
                $m['league_info'] = $feed['leagues'][$m['league']] ?? array('name' => '');
                return $m;
            }
        }
    }
    $lite = skdc_post_match_lite($ref[0], $ref[1]);
    return $lite['match'] ?? null;
}

add_filter('skdc_cover_match', function ($m, $post_id) {
    if (!skdc_post_match_ref($post_id)) {
        return $m;
    }
    $x = skdc_prediction_fixture($post_id) ?? (skdc_post_match($post_id)['match'] ?? null);
    if (!$x) {
        return $m;
    }
    $side = fn (string $s) => array('name' => $x[$s]['name'], 'crest' => SKDC_Media::url('teams', $x[$s]['logo'] ?? $x[$s]['id']));
    return array(
        'kind' => str_starts_with(get_the_title($post_id), 'Soi kèo') ? 'Soi kèo' : 'Nhận định',
        'league' => trim(($x['league_info']['name'] ?? '') . (!empty($x['round']) ? ' · ' . skdc_round($x['round']) : '')),
        'time' => skdc_time($x['ts']),
        'date' => skdc_date_label(skdc_time($x['ts'], 'Y-m-d')),
        'day' => skdc_time($x['ts'], 'd/m/Y'),
        'home' => $side('home'),
        'away' => $side('away'),
    );
}, 10, 2);

add_filter('skdc_cover_face', function ($face, $post_id) {
    if (get_post_type($post_id) === 'page') {
        $legal = defined('SKDC_LEGAL_PAGES') && in_array(get_post_field('post_name', $post_id), SKDC_LEGAL_PAGES, true);
        $face[0] = $legal ? 'Chính sách' : 'Thông tin';
        return $face;
    }
    $league = (int) skdc_meta($post_id, 'cover_league');
    $face[2] = $league ? SKDC_Media::url('leagues', $league) : '';
    return $face;
}, 10, 2);

const SKDC_OG_IMAGES = array(
    'home' => array('Soi Kèo Đối Chiếu', 'Tỷ số bóng đá trực tuyến, lịch thi đấu, kết quả', 'Cập nhật từng phút · Giờ Việt Nam'),
    'live' => array('Tỷ số trực tuyến', 'Livescore bóng đá hôm nay, cập nhật từng phút', 'Bàn thắng · Thẻ phạt · Diễn biến'),
    'stream' => array('Xem trực tiếp', 'Xem trực tiếp bóng đá HD, bình luận tiếng Việt', 'Mượt trên điện thoại · Chat cùng người hâm mộ'),
    'fixtures' => array('Lịch thi đấu', 'Lịch thi đấu bóng đá hôm nay và các ngày tới', 'Giờ bóng lăn theo giờ Việt Nam'),
    'results' => array('Kết quả', 'Kết quả bóng đá mới nhất, tỷ số chung cuộc', 'Tỷ số hiệp một · Luân lưu · Diễn biến'),
    'odds' => array('Tỷ lệ kèo', 'Tỷ lệ kèo bóng đá hôm nay: châu Á, tài xỉu, 1X2', 'Giá mở cửa và biến động từng trận'),
    'standings' => array('Bảng xếp hạng', 'Bảng xếp hạng bóng đá các giải hàng đầu', 'Điểm số · Hiệu số · Phong độ 5 trận'),
    'leagues' => array('Giải đấu', 'Giải đấu bóng đá theo quốc gia', 'Lịch · Kết quả · BXH · Vua phá lưới'),
    'match' => array('Trận đấu', 'Tỷ số, diễn biến, đội hình và thống kê trận đấu', 'Cập nhật trực tiếp theo thời gian thực'),
    'news' => array('Tin tức', 'Tin tức và nhận định bóng đá mới nhất', 'Nhận định · Cẩm nang · Kiến thức'),
    'auth' => array('Thành viên', 'Tham gia cộng đồng người hâm mộ bóng đá', 'Miễn phí · Chat theo từng môn'),
    'page' => array('Thông tin', 'Soi Kèo Đối Chiếu: tỷ số, lịch thi đấu, kết quả bóng đá', 'Giới thiệu · Liên hệ · Chính sách'),
    'cat-nhan-dinh' => array('Nhận định', 'Nhận định bóng đá, dự đoán tỷ số các trận đấu', 'Phong độ · Đối đầu · Lực lượng · Tỷ lệ kèo'),
    'cat-cam-nang' => array('Cẩm nang', 'Cẩm nang xem bóng đá và dùng Soi Kèo Đối Chiếu hiệu quả', 'Tỷ số · Lịch thi đấu · Bảng xếp hạng'),
    'cat-kien-thuc-bong-da' => array('Kiến thức', 'Kiến thức bóng đá: luật, chiến thuật, thuật ngữ', 'Giải thích dễ hiểu cho người hâm mộ'),
    'cat-giai-dau-lon' => array('Giải đấu lớn', 'Cẩm nang các giải bóng đá lớn trên thế giới', 'Thể thức · Lịch sử · Đội bóng'),
);

function skdc_og_key(): string
{
    $view = skdc_view();
    $map = array('league' => 'leagues', 'account' => 'auth', 'unavailable' => 'home');
    if ($view !== '') {
        $key = $map[$view] ?? $view;
        return isset(SKDC_OG_IMAGES[$key]) ? $key : 'home';
    }
    if (is_category()) {
        $key = 'cat-' . get_queried_object()->slug;
        return isset(SKDC_OG_IMAGES[$key]) ? $key : 'news';
    }
    if (is_tag() || is_tax() || is_author() || is_date() || is_home()) {
        return 'news';
    }
    if (is_singular('page')) {
        return 'page';
    }
    return is_front_page() ? 'home' : 'news';
}

function skdc_og_image(): array
{
    $key = skdc_og_key();
    $view = skdc_view();
    if (in_array($view, array('league', 'standings'), true) && skdc_seo_page() === '' && is_array($data = skdc_ctx()['data'] ?? null) && is_array($league = $data['league'] ?? null) && !empty($league['id'])) {
        if ($img = skdc_og_league($league)) {
            return $img;
        }
    }
    $file = '/assets/img/og/' . $key . '.jpg';
    if (is_file(SKDC_DIR . $file)) {
        return array(get_stylesheet_directory_uri() . $file, SKDC_PIMG_W, SKDC_PIMG_H);
    }
    return array(get_stylesheet_directory_uri() . '/assets/img/og-default.jpg', SKDC_SITE['og_size'][0], SKDC_SITE['og_size'][1]);
}

function skdc_og_league(array $league): ?array
{
    $name = 'league-' . (int) $league['id'] . '-' . wp_date('Ym') . '.jpg';
    $path = skdc_store_dir('og') . '/' . $name;
    if (!is_file($path)) {
        if (get_transient('skdc_og_busy_' . $league['id'])) {
            return null;
        }
        set_transient('skdc_og_busy_' . $league['id'], 1, 60);
        $bytes = skdc_cover_image_bytes($league['name'] . ': lịch thi đấu, kết quả, bảng xếp hạng', 'Giải đấu', 'Cập nhật sau mỗi vòng đấu', SKDC_Media::url('leagues', (int) $league['id']));
        if (!$bytes || !@file_put_contents($path, $bytes)) {
            return null;
        }
    }
    return array(skdc_store_url('og') . '/' . $name, SKDC_PIMG_W, SKDC_PIMG_H);
}
