<?php
defined('ABSPATH') || exit;

add_filter('bzke_cover_look', function () {
    $look = array();
    foreach (array('header', 'bright', 'accent') as $key) {
        $look[$key] = (string) bzke_design($key);
    }
    return $look + (BZKE_SITE['cover'] ?? array());
});

function bzke_prediction_fixture(int $post_id): ?array
{
    $ref = bzke_post_match_ref($post_id);
    if (!$ref) {
        return null;
    }
    $kick = (int) get_post_meta($post_id, '_bzke_kick', true);
    foreach ($kick ? array(bzke_time($kick, 'Ymd')) : array_map(fn ($i) => bzke_today('Ymd', $i), range(-1, 10)) as $day) {
        $feed = bzke_match_feed('fixtures/' . $day . '.json');
        foreach (is_wp_error($feed) ? array() : $feed['matches'] as $m) {
            if ($m['id'] === $ref[1]) {
                $m['league_info'] = $feed['leagues'][$m['league']] ?? array('name' => '');
                return $m;
            }
        }
    }
    $lite = bzke_post_match_lite($ref[0], $ref[1]);
    return $lite['match'] ?? null;
}

add_filter('bzke_cover_match', function ($m, $post_id) {
    if (!bzke_post_match_ref($post_id)) {
        return $m;
    }
    $x = bzke_prediction_fixture($post_id) ?? (bzke_post_match($post_id)['match'] ?? null);
    if (!$x) {
        return $m;
    }
    $side = fn (string $s) => array('name' => $x[$s]['name'], 'crest' => BZKE_Media::url('teams', $x[$s]['logo'] ?? $x[$s]['id']));
    return array(
        'kind' => str_starts_with(get_the_title($post_id), 'Soi kèo') ? 'Soi kèo' : 'Nhận định',
        'league' => trim(($x['league_info']['name'] ?? '') . (!empty($x['round']) ? ' · ' . bzke_round($x['round']) : '')),
        'time' => bzke_time($x['ts']),
        'date' => bzke_date_label(bzke_time($x['ts'], 'Y-m-d')),
        'day' => bzke_time($x['ts'], 'd/m/Y'),
        'home' => $side('home'),
        'away' => $side('away'),
    );
}, 10, 2);

add_filter('bzke_cover_face', function ($face, $post_id) {
    if (get_post_type($post_id) === 'page') {
        $legal = defined('BZKE_LEGAL_PAGES') && in_array(get_post_field('post_name', $post_id), BZKE_LEGAL_PAGES, true);
        $face[0] = $legal ? 'Chính sách' : 'Thông tin';
        return $face;
    }
    $league = (int) bzke_meta($post_id, 'cover_league');
    $face[2] = $league ? BZKE_Media::url('leagues', $league) : '';
    return $face;
}, 10, 2);

const BZKE_OG_IMAGES = array(
    'home' => array('Bóng Đá Kênh', 'Tỷ số bóng đá trực tuyến, lịch thi đấu, kết quả', 'Cập nhật từng phút · Giờ Việt Nam'),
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
    'page' => array('Thông tin', 'Bóng Đá Kênh: tỷ số, lịch thi đấu, kết quả bóng đá', 'Giới thiệu · Liên hệ · Chính sách'),
    'cat-nhan-dinh' => array('Nhận định', 'Nhận định bóng đá, dự đoán tỷ số các trận đấu', 'Phong độ · Đối đầu · Lực lượng · Tỷ lệ kèo'),
    'cat-cam-nang' => array('Cẩm nang', 'Cẩm nang xem bóng đá và dùng Bóng Đá Kênh hiệu quả', 'Tỷ số · Lịch thi đấu · Bảng xếp hạng'),
    'cat-kien-thuc-bong-da' => array('Kiến thức', 'Kiến thức bóng đá: luật, chiến thuật, thuật ngữ', 'Giải thích dễ hiểu cho người hâm mộ'),
    'cat-giai-dau-lon' => array('Giải đấu lớn', 'Cẩm nang các giải bóng đá lớn trên thế giới', 'Thể thức · Lịch sử · Đội bóng'),
);

function bzke_og_key(): string
{
    $view = bzke_view();
    $map = array('league' => 'leagues', 'account' => 'auth', 'unavailable' => 'home');
    if ($view !== '') {
        $key = $map[$view] ?? $view;
        return isset(BZKE_OG_IMAGES[$key]) ? $key : 'home';
    }
    if (is_category()) {
        $key = 'cat-' . get_queried_object()->slug;
        return isset(BZKE_OG_IMAGES[$key]) ? $key : 'news';
    }
    if (is_tag() || is_tax() || is_author() || is_date() || is_home()) {
        return 'news';
    }
    if (is_singular('page')) {
        return 'page';
    }
    return is_front_page() ? 'home' : 'news';
}

function bzke_og_image(): array
{
    $key = bzke_og_key();
    $view = bzke_view();
    if (in_array($view, array('league', 'standings'), true) && bzke_seo_page() === '' && is_array($data = bzke_ctx()['data'] ?? null) && is_array($league = $data['league'] ?? null) && !empty($league['id'])) {
        if ($img = bzke_og_league($league)) {
            return $img;
        }
    }
    $file = '/assets/img/og/' . $key . '.jpg';
    if (is_file(BZKE_DIR . $file)) {
        return array(get_stylesheet_directory_uri() . $file, BZKE_PIMG_W, BZKE_PIMG_H);
    }
    return array(get_stylesheet_directory_uri() . '/assets/img/og-default.jpg', BZKE_SITE['og_size'][0], BZKE_SITE['og_size'][1]);
}

function bzke_og_league(array $league): ?array
{
    $name = 'league-' . (int) $league['id'] . '-' . wp_date('Ym') . '.jpg';
    $path = bzke_store_dir('og') . '/' . $name;
    if (!is_file($path)) {
        if (get_transient('bzke_og_busy_' . $league['id'])) {
            return null;
        }
        set_transient('bzke_og_busy_' . $league['id'], 1, 60);
        $bytes = bzke_cover_image_bytes($league['name'] . ': lịch thi đấu, kết quả, bảng xếp hạng', 'Giải đấu', 'Cập nhật sau mỗi vòng đấu', BZKE_Media::url('leagues', (int) $league['id']));
        if (!$bytes || !@file_put_contents($path, $bytes)) {
            return null;
        }
    }
    return array(bzke_store_url('og') . '/' . $name, BZKE_PIMG_W, BZKE_PIMG_H);
}
