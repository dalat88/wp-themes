<?php
defined('ABSPATH') || exit;

add_action('wp_enqueue_scripts', static function () {
    if (!is_front_page()) {
        return;
    }
    wp_enqueue_style('s162-local', s162_theme_file_url('assets/css/home.css'), array('s162-base'), null);
    wp_enqueue_script('s162-local', s162_theme_file_url('assets/js/home.js'), array('s162-app'), null, array('in_footer' => true, 'strategy' => 'defer'));
}, 119);

function s162_ui_post(array $p): string
{
    return '<article class="s162-leaf"><a href="' . esc_url($p['url']) . '"><span class="s162-leaf-ball" aria-hidden="true">' . esc_html(s162_time('d', $p['ts'])) . '</span><h3>' . esc_html($p['title']) . '</h3><p>' . esc_html($p['cat']) . '<time datetime="' . esc_attr(s162_time('c', $p['ts'])) . '">' . esc_html(s162_time('d/m/Y', $p['ts'])) . '</time></p></a></article>';
}

function s162_cage_spots(int $many): array
{
    $spots = array();
    $rows = array(3, 6, 7, 8, 8, 7, 6);
    $y = 470;
    foreach ($rows as $r => $wide) {
        for ($i = 0; $i < $wide && count($spots) < $many; $i++) {
            $spots[] = array(round(280 + ($i - ($wide - 1) / 2) * 56 + (($r * 7 + $i * 5) % 5 - 2) * 1.5, 1), round($y + (($r * 3 + $i * 4) % 5 - 2) * 2.5, 1));
        }
        $y -= 52;
    }
    return $spots;
}

function s162_cage(array $numbers): string
{
    $balls = '';
    foreach (s162_cage_spots(45) as $i => [$x, $y]) {
        $n = sprintf('%02d', ($i * 17) % 45 + 1);
        $balls .= '<g data-ball="' . $n . '"' . (in_array($n, $numbers, true) ? ' class="s162-is-out"' : '') . '><circle cx="' . $x . '" cy="' . $y . '" r="26"/><text x="' . $x . '" y="' . $y . '">' . $n . '</text></g>';
    }
    $ribs = '';
    foreach (array(60, 130, 195) as $rx) {
        $ribs .= '<ellipse cx="280" cy="290" rx="' . $rx . '" ry="250"/>';
    }
    return '<svg class="s162-cage" viewBox="0 0 560 640" aria-hidden="true"><path class="s162-cage-foot" d="M120 630h320M190 630l40-96M370 630l-40-96"/><circle class="s162-cage-glass" cx="280" cy="290" r="250"/><g class="s162-cage-balls">' . $balls . '</g><g class="s162-cage-ribs">' . $ribs . '<path d="M30 290h500M280 40v500"/></g><circle class="s162-cage-rim" cx="280" cy="290" r="250"/><path class="s162-cage-axle" d="M14 290h16M530 290h16"/><path class="s162-cage-shine" d="M108 178a205 205 0 0 1 108-96"/></svg>';
}

function s162_beads(array $count): string
{
    $max = max(1, max($count ?: array(1)));
    $html = '';
    foreach ($count as $n => $k) {
        $html .= '<li><svg viewBox="0 0 64 64" aria-hidden="true"><circle class="s162-bead-most" cx="32" cy="32" r="30"/><circle class="s162-bead-have" cx="32" cy="32" r="' . round(30 * sqrt($k / $max), 1) . '"/></svg><b>' . esc_html((string) $n) . '</b><span>' . (int) $k . ' lần</span></li>';
    }
    return '<ol class="s162-beads' . (count($count) < 12 ? ' s162-beads-few' : '') . '">' . $html . '</ol>';
}

function s162_heat(array $count, string $word = 'lần'): string
{
    return '<p class="s162-helpline">Vòng mảnh là mức cao nhất. Phần đỏ bên trong cho biết số đó đã ra bao nhiêu ' . esc_html($word) . ' so với mức ấy.</p>' . s162_beads($count);
}

function s162_balls(array $numbers, string $special = '', string $class = ''): string
{
    $html = '';
    foreach ($numbers as $n) {
        $html .= '<li>' . esc_html($n) . '</li>';
    }
    if ($special !== '') {
        $html .= '<li class="s162-red-extra"><span class="s162-sr">Số đặc biệt </span>' . esc_html($special) . '</li>';
    }
    return '<ol class="s162-reds' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . $html . '</ol>';
}

function s162_ui_draw(string $game, array $draw): string
{
    $money = implode('', array_map(fn ($v, $i) => '<li>Jackpot' . (count($draw['jackpots']) > 1 ? ' ' . ($i + 1) : '') . ' <b>' . esc_html(s162_money($v)) . '</b></li>', $draw['jackpots'], array_keys($draw['jackpots'])));
    return '<article class="s162-chute s162-chute-' . esc_attr($game) . '"><p><b>Kỳ #' . esc_html($draw['ky']) . '</b> <time datetime="' . esc_attr($draw['day']) . '">' . esc_html(mb_strtolower(s162_weekday($draw['day'])) . ' ' . s162_time('d/m/Y', s162_day_ts($draw['day']))) . '</time></p>' . ($draw['numbers'] ? '<div class="s162-chute-pipe">' . s162_balls($draw['numbers'], $draw['special'], 's162-reds-big') . '</div>' : s162_sets($draw['sets'])) . ($money !== '' ? '<ul class="s162-chute-money">' . $money . '</ul>' : '') . s162_pot_note($draw) . '</article>';
}

function s162_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s162-view-head">' . s162_crumbs() . '<h1 class="s162-view-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s162-view-lead">' . esc_html($lead) . '</p>' : '') . $side . '</header>';
}

add_action('s162_content_imported', static function () {
    $copy = array(
        'cach-choi-mega' => 'Bạn đang nhìn tờ vé đầu tiên và chưa biết sáu số nào thuộc cùng một bộ? Hãy lần từ tên trò chơi qua mã kỳ rồi đọc theo từng dòng in. Chuyên mục này giúp bạn làm quen với cách ghi trên vé, phân biệt ngày quay với ngày mua và tránh ghép số của hai dòng khi dò.',
        'giai-thuong-mega' => 'Cột giá trị mỗi giải và cột số giải trúng cần đọc cùng một hàng. Khi bạn muốn biết một mức tiền thuộc hạng nào, hãy giữ tên hạng giải bên cạnh ngày quay. Những ví dụ ở đây tập trung vào cách đọc bảng, nhất là lúc Jackpot có giá trị hiển thị nhưng chưa có người trúng trong kỳ.',
        'tinh-xac-suat-mega' => 'Đếm số kỳ có mặt một quả bóng và tính phần của nó trong tổng lượt bóng là hai phép chia khác nhau. Bạn có thể bắt đầu bằng một bảng ngắn, tự kiểm tra mẫu số rồi mới xem khoảng dài hơn. Tần suất đã ghi nhận không cho biết chắc quả nào sẽ xuất hiện ở lần quay tới.',
        'choi-bao-mega' => 'Khi một nhóm số tạo thành nhiều bộ sáu, bạn cần biết bộ nào thực sự có trên vé để dò đúng. Chuyên mục giải thích cách đọc từng tổ hợp và cách nhận ra những số xuất hiện trên nhiều dòng. Đừng cộng số trùng của các dòng khác nhau rồi coi tổng ấy là kết quả của một bộ.',
        'nhan-thuong-mega' => 'Nếu vừa tìm thấy một dòng có nhiều số trùng, hãy kiểm tra lại mã kỳ và ngày trước khi chia sẻ thông tin. Giữ kín hình ảnh có mã riêng của vé. Khi tìm hướng dẫn nhận thưởng, ưu tiên thông báo còn hiệu lực từ đơn vị phát hành và xác nhận địa chỉ tiếp nhận qua kênh chính thức của họ.',
    );
    foreach ($copy as $slug => $description) {
        $term = get_term_by('slug', $slug, 'category');
        if ($term && trim($term->description) === '' && !get_term_meta($term->term_id, '_s162_intro_added', true)) {
            $result = wp_update_term($term->term_id, 'category', array('description' => $description));
            if (!is_wp_error($result)) update_term_meta($term->term_id, '_s162_intro_added', 1);
        }
    }
});
