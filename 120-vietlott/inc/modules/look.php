<?php
defined('ABSPATH') || exit;

const S160_BALL_FACE = array('power655' => '6/55', 'mega645' => '6/45', 'lotto535' => '5/35', 'max3d' => '3D', 'max3dpro' => '3D Pro', 'keno' => 'Keno', 'bingo18' => 'B18');

function s160_ui_post(array $p): string
{
    static $cats = null;
    $cats ??= array_column(s160_post_cats(), 'name');
    return '<article class="s160-item s160-hue-' . (int) array_search($p['cat'], $cats, true) . '"><time datetime="' . esc_attr(s160_time('c', $p['ts'])) . '"><span>' . esc_html(s160_time('d', $p['ts'])) . '<small>Th' . esc_html(s160_time('n', $p['ts'])) . '</small></span></time><div><a class="s160-item-cat" href="' . esc_url($p['cat_url']) . '">' . esc_html($p['cat']) . '</a><h3><a href="' . esc_url($p['url']) . '">' . esc_html($p['title']) . '</a></h3></div></article>';
}

function s160_page_head(string $title, string $lead = '', string $side = ''): string
{
    $game = (string) (s160_view()['args']['game'] ?? '');
    $face = S160_BALL_FACE[$game] ?? '';
    return '<header class="s160-document-head' . ($face !== '' ? ' s160-launch-' . esc_attr($game) : '') . '"><div>' . s160_crumbs() . '<h1 class="s160-document-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s160-document-lead">' . esc_html($lead) . '</p>' : '') . $side . '</div><p class="s160-orb" aria-hidden="true"><span>' . ($face !== '' ? esc_html($face) : esc_html(s160_time('d')) . '<small>Th' . esc_html(s160_time('n')) . '</small>') . '</span></p></header>';
}

function s160_heat(array $count, string $word = 'lần'): string
{
    $low = min($count ?: array(0));
    $high = max($count ?: array(0));
    $html = '';
    foreach ($count as $n => $k) {
        $html .= '<li class="s160-fill-' . ($high > $low ? (int) round(8 * ($k - $low) / ($high - $low)) : 0) . '"><b>' . esc_html((string) $n) . '</b><span>' . (int) $k . '<span class="s160-sr"> ' . esc_html($word) . '</span></span></li>';
    }
    return '<ol class="s160-fills">' . $html . '</ol><p class="s160-pointer">Bóng càng đầy màu thì số đó đã ra càng nhiều: thấp nhất ' . $low . ', cao nhất ' . $high . ' ' . esc_html($word) . '.</p>';
}

function s160_die(string $n): string
{
    $spots = array(1 => array(array(50, 50)), 2 => array(array(28, 28), array(72, 72)), 3 => array(array(28, 28), array(50, 50), array(72, 72)), 4 => array(array(28, 28), array(72, 28), array(28, 72), array(72, 72)), 5 => array(array(28, 28), array(72, 28), array(50, 50), array(28, 72), array(72, 72)), 6 => array(array(28, 24), array(72, 24), array(28, 50), array(72, 50), array(28, 76), array(72, 76)));
    return '<li><svg viewBox="0 0 100 100" role="img" aria-label="' . esc_attr($n) . '"><rect x="3" y="3" width="94" height="94" rx="24"/>' . implode('', array_map(fn ($s) => '<circle cx="' . $s[0] . '" cy="' . $s[1] . '" r="9"/>', $spots[(int) $n] ?? array())) . '</svg></li>';
}

function s160_tray80(array $numbers): string
{
    $html = '';
    for ($i = 1; $i <= 80; $i++) {
        $n = sprintf('%02d', $i);
        $html .= in_array($n, $numbers, true) ? '<li class="s160-is-out"><b>' . $n . '</b></li>' : '<li aria-hidden="true">' . $n . '</li>';
    }
    return '<ol class="s160-tray80">' . $html . '</ol>';
}

function s160_ui_draw(string $game, array $draw): string
{
    if ($game === 'bingo18') {
        $body = '<ol class="s160-dice">' . implode('', array_map('s160_die', $draw['numbers'])) . '</ol><p class="s160-launch-sum">Tổng <b>' . array_sum($draw['numbers']) . '</b></p>';
    } elseif ($game === 'keno') {
        $body = s160_tray80(array_map(fn ($n) => sprintf('%02d', (int) $n), $draw['numbers']));
    } else {
        $body = $draw['numbers'] ? s160_balls($draw['numbers'], $draw['special'], 's160-balls-big') : s160_sets($draw['sets']);
    }
    $money = '';
    foreach ($draw['jackpots'] as $i => $j) {
        $money .= '<li><span>Jackpot' . (count($draw['jackpots']) > 1 ? ' ' . ($i + 1) : '') . '</span><b>' . esc_html(s160_money($j)) . '</b></li>';
    }
    return '<div class="s160-launch s160-launch-' . esc_attr($game) . '"><p class="s160-launch-ky"><b>#' . esc_html($draw['ky']) . '</b><time datetime="' . esc_attr($draw['day']) . '">' . esc_html(s160_day_label($draw['day'])) . '</time></p><div class="s160-launch-body">' . $body . '</div>' . ($money !== '' ? '<ul class="s160-launch-money">' . $money . '</ul>' : '') . s160_pot_note($draw) . '</div>';
}

function s160_lane(string $game): string
{
    $list = s160_vl($game, 1);
    return '<section class="s160-lane s160-lane-' . esc_attr($game) . ' s160-launch-' . esc_attr($game) . '"><h2><a href="' . esc_url(s160_url('vl-game', array($game))) . '">' . esc_html(S160_VIETLOTT[$game][0]) . '</a></h2>' . ($list['items'] ? s160_ui_draw($game, $list['items'][0]) : s160_state($list, 'Chưa có kỳ nào.')) . '</section>';
}

function s160_odds(int $one): string
{
    return s160_number((int) round($one * 0.04 / 1000));
}

add_action('s160_content_imported', static function () {
    $copy = array(
        'vietlott-la-gi' => 'Bạn có thể nhận ra loại vé qua tên sản phẩm, cách chia ô và mã kỳ. Mục tìm hiểu Vietlott dành cho người lần đầu đọc bảng, đặc biệt khi có số đặc biệt nằm cạnh nhóm chính hoặc nhiều bộ ba chữ số đứng chung một hàng. Hãy giữ tờ giấy bên cạnh để đối chiếu từng nhãn khi đọc.',
        'jackpot' => 'Một con số hàng tỷ đồng trên màn hình cần được đọc cùng tên hạng giải và mã kỳ. Trong mục này, bạn có thể tìm cách phân biệt các dòng Jackpot của Power, số giải trúng và giá trị mỗi giải. Khi đối chiếu một khoản cụ thể, hãy xem cả đơn vị tiền và mức làm tròn trên bảng.',
        'mua-ve-vietlott' => 'Trước khi rời điểm bán, bạn có thể đối chiếu những gì được in trên giấy với sản phẩm và kỳ mình định chọn. Chuyên mục tập trung vào cách đọc giờ, mã kỳ và các nhóm số khi nhận vé. Nếu có chỗ mờ hoặc thông tin khác dự kiến, hãy hỏi trực tiếp nơi phát hành trước khi cất tờ giấy.',
        'nhan-thuong-vietlott' => 'Một ảnh báo trùng số thường thiếu những chi tiết cần để xác nhận tờ vé. Nhóm bài nhận thưởng dành cho bước kiểm tra sau khi dò, từ việc giữ bản gốc đến tìm thông báo của đúng đơn vị phát hành. Tránh chuyển ảnh nguyên vé cho tài khoản lạ tự nhận có thể làm thủ tục thay bạn.',
        'xac-suat-va-so-sanh' => 'Hai số có thể cùng xuất hiện mười lần nhưng một số được đếm trong ba mươi kỳ, số kia trong một trăm kỳ. Khi đọc một so sánh, hãy tìm mẫu số và khoảng thời gian trước khi nhìn thứ tự. Những bài ở đây giải thích cách người đọc kiểm tra phép đếm và giới hạn khi dùng kết quả cũ.',
    );
    foreach ($copy as $slug => $description) {
        $term = get_term_by('slug', $slug, 'category');
        if ($term && trim($term->description) === '' && !get_term_meta($term->term_id, '_s160_intro_added', true)) {
            $result = wp_update_term($term->term_id, 'category', array('description' => $description));
            if (!is_wp_error($result)) update_term_meta($term->term_id, '_s160_intro_added', 1);
        }
    }
});
