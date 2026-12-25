<?php
defined('ABSPATH') || exit;

function s163_ui_post(array $p): string
{
    return '<article class="s163-dawn"><a href="' . esc_url($p['url']) . '"><span class="s163-dawn-sky" aria-hidden="true"></span><h3>' . esc_html($p['title']) . '</h3><p>' . esc_html($p['cat']) . ', <time datetime="' . esc_attr(s163_time('c', $p['ts'])) . '">' . esc_html(s163_time('d/m/Y', $p['ts'])) . '</time></p></a></article>';
}

function s163_lotto_days(array $items): array
{
    $days = array();
    foreach ($items as $d) {
        $days[$d['day']][(int) $d['ky']] = $d;
    }
    $odd = 1;
    foreach ($days as $set) {
        if (count($set) === 2) {
            $odd = min(array_keys($set)) % 2;
            break;
        }
    }
    $html = array();
    foreach ($days as $day => $set) {
        $html[$day] = array('noon' => null, 'night' => null);
        foreach ($set as $ky => $d) {
            $html[$day][$ky % 2 === $odd ? 'noon' : 'night'] = $d;
        }
    }
    return $html;
}

function s163_lotto_last(array $days, string $half): ?array
{
    foreach ($days as $day) {
        if ($day[$half]) {
            return $day[$half];
        }
    }
    return null;
}

function s163_lotto_count(array $days, string $half): array
{
    $count = array();
    for ($i = 1; $i <= 35; $i++) {
        $count[sprintf('%02d', $i)] = 0;
    }
    $extra = array_fill(1, 12, 0);
    $draws = 0;
    foreach ($days as $day) {
        if ($day[$half]) {
            $draws++;
            foreach ($day[$half]['numbers'] as $n) {
                $count[$n] = ($count[$n] ?? 0) + 1;
            }
            $extra[(int) $day[$half]['special']] = ($extra[(int) $day[$half]['special']] ?? 0) + 1;
        }
    }
    return array('count' => $count, 'extra' => $extra, 'draws' => $draws);
}

function s163_trays(array $numbers, string $special = '', string $class = ''): string
{
    $html = '<span class="s163-trays' . ($class !== '' ? ' ' . esc_attr($class) : '') . '"><span class="s163-trays-main">';
    foreach ($numbers as $n) {
        $html .= '<b>' . esc_html($n) . '</b>';
    }
    return $html . '</span>' . ($special !== '' ? '<span class="s163-trays-extra"><span class="s163-sr">Số đặc biệt </span><b>' . esc_html($special) . '</b></span>' : '') . '</span>';
}

function s163_balls(array $numbers, string $special = '', string $class = ''): string
{
    return s163_trays($numbers, $special, $class);
}

function s163_sky_at(): float
{
    $hour = (int) s163_time('G') + (int) s163_time('i') / 60;
    return round(max(1, min(99, (($hour < 1 ? $hour + 24 : $hour) - 9) / 16 * 100)), 2);
}

function s163_wings(array $noon, array $night): string
{
    $max = max(1, max($noon), max($night));
    $html = '';
    foreach ($noon as $n => $k) {
        $a = round(88 * $k / $max, 1);
        $b = round(88 * $night[$n] / $max, 1);
        $html .= '<li><svg width="100%" height="22" aria-hidden="true"><title>' . $n . ', kỳ trưa: ' . $k . ' lần</title><line x1="100%" y1="11" x2="' . (100 - $a) . '%" y2="11"/><text x="' . (100 - $a) . '%" y="11" dx="-7">' . $k . '</text></svg><b>' . esc_html((string) $n) . '</b><svg width="100%" height="22" aria-hidden="true"><title>' . $n . ', kỳ tối: ' . $night[$n] . ' lần</title><line x1="0" y1="11" x2="' . $b . '%" y2="11"/><text x="' . $b . '%" y="11" dx="7">' . $night[$n] . '</text></svg><span class="s163-sr">trưa ' . $k . ' lần, tối ' . $night[$n] . ' lần</span></li>';
    }
    return '<ol class="s163-wings">' . $html . '</ol>';
}

function s163_posts_bar(array $count): string
{
    $max = max(1, max($count));
    $html = '';
    foreach ($count as $n => $k) {
        $html .= '<li><svg width="100%" height="120" aria-hidden="true"><line x1="50%" y1="100%" x2="50%" y2="' . round(100 - 78 * $k / $max, 1) . '%"/><text x="50%" y="' . round(100 - 78 * $k / $max, 1) . '%" dy="-7">' . (int) $k . '</text></svg><b>' . esc_html((string) $n) . '</b></li>';
    }
    return '<ol class="s163-columns">' . $html . '</ol>';
}

function s163_heat(array $count, string $word = 'lần'): string
{
    $max = max(1, max($count ?: array(1)));
    $html = '';
    foreach ($count as $n => $k) {
        $html .= '<li><b>' . esc_html((string) $n) . '</b><svg width="100%" height="22" aria-hidden="true"><line x1="0" y1="11" x2="' . round(80 * $k / $max, 1) . '%" y2="11"/><text x="' . round(80 * $k / $max, 1) . '%" y="11" dx="8">' . (int) $k . '</text></svg><span class="s163-sr">' . (int) $k . ' ' . esc_html($word) . '</span></li>';
    }
    return '<ol class="s163-tally">' . $html . '</ol>';
}

function s163_ui_draw(string $game, array $draw): string
{
    $half = '';
    if ($game === 'lotto535') {
        $days = s163_lotto_days(s163_vl('lotto535', 20)['items']);
        foreach ($days[$draw['day']] ?? array() as $key => $d) {
            $half = $d && $d['ky'] === $draw['ky'] ? $key : $half;
        }
    }
    $money = '';
    foreach ($draw['jackpots'] as $i => $v) {
        $money .= '<li>' . ($game === 'lotto535' ? 'Độc Đắc' : 'Jackpot' . (count($draw['jackpots']) > 1 ? ' ' . ($i + 1) : '')) . '<b>' . esc_html(s163_money($v)) . '</b></li>';
    }
    return '<article class="s163-slab s163-slab-' . esc_attr($game) . ($half !== '' ? ' s163-slab-' . $half : '') . '"><p>' . ($half !== '' ? ($half === 'noon' ? 'Kỳ trưa ' : 'Kỳ tối ') : 'Kỳ ') . '<b>#' . esc_html($draw['ky']) . '</b><time datetime="' . esc_attr($draw['day']) . '">' . esc_html(s163_weekday($draw['day']) . ', ' . s163_time('d/m/Y', s163_day_ts($draw['day']))) . '</time></p>' . ($draw['numbers'] ? s163_trays($draw['numbers'], $draw['special'], 's163-trays-big') : s163_sets($draw['sets'])) . ($money !== '' ? '<ul>' . $money . '</ul>' : '') . s163_pot_note($draw) . '</article>';
}

function s163_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s163-leaf-head"><div>' . s163_crumbs() . '<h1 class="s163-leaf-title">' . esc_html($title) . '</h1></div><div class="s163-leaf-night">' . ($lead !== '' ? '<p class="s163-leaf-lead">' . esc_html($lead) . '</p>' : '') . $side . '</div></header>';
}

add_action('s163_content_imported', static function () {
    $copy = array(
        'lam-quen-lotto-535' => 'Nếu đây là lần đầu bạn xem Lotto 5/35, hãy thử đọc một bảng từ trên xuống. Mã kỳ phân biệt buổi trưa với buổi tối cùng ngày. Năm ô đầu cho biết dãy chính, còn ô đứng riêng dành cho số đặc biệt. Cách đọc này giúp bạn nhận ra ngay phần còn thiếu nếu ai đó chỉ gửi một ảnh cắt ngang dãy bóng.',
        'hang-giai-lotto' => 'Hai người cùng xem một hàng nhưng một người đọc số giải trúng, người kia lại đọc giá trị mỗi giải. Khi nhắc đến một con số, hãy nói kèm tên cột và tên hạng. Nhóm bài về các hạng giải dành cho những câu hỏi xuất hiện khi bạn đi từ dãy số trên cùng xuống từng dòng trong bảng.',
        'doc-dac-chia-giai' => 'Dòng độc đắc có thể ghi một khoản tiền lớn ngay cả khi số giải trúng trong kỳ bằng 0. Muốn hiểu một thông báo chia giải, bạn cần kiểm tra kỳ được nhắc đến, số giải ở hạng đó và cách ghi đơn vị tiền. Riêng số lượng người nhận cần có thông tin xác nhận từ nơi công bố.',
        'xac-suat-lotto-535' => 'Bảng tần suất kể lại số lần xuất hiện trong một khoảng đã qua. Xác suất lại đặt câu hỏi về các kết quả có thể xảy ra trước lúc quay. Khi đọc một phép tính về vé bao, hãy xem người viết đang xét một bộ số hay nhiều bộ và đã tách phần số đặc biệt ra sao trước khi so hai kết quả.',
        'sau-khi-quay-lotto' => 'Có lúc bạn mở trang ngay sau giờ quay và vẫn gặp bảng của buổi trước. Hãy kiểm tra mã kỳ rồi xem thời điểm nguồn được đọc gần nhất. Khi đã có kết quả, bạn có thể so năm số chính, kiểm tra riêng ô đặc biệt và tìm tên hạng trên bảng công bố của đơn vị phát hành.',
    );
    foreach ($copy as $slug => $description) {
        $term = get_term_by('slug', $slug, 'category');
        if ($term && trim($term->description) === '' && !get_term_meta($term->term_id, '_s163_intro_added', true)) {
            $result = wp_update_term($term->term_id, 'category', array('description' => $description));
            if (!is_wp_error($result)) update_term_meta($term->term_id, '_s163_intro_added', 1);
        }
    }
});
