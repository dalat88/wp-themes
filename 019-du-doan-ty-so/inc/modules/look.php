<?php
defined('ABSPATH') || exit;

function s135_ui_event(array $e): string
{
    $score = s135_event_score($e, '-');
    $day = s135_time($e['ts'] < time() - 200 * DAY_IN_SECONDS ? 'd/m/y' : 'd/m', $e['ts']);
    $side = fn (array $t) => '<span class="s135-cell-team' . ($t['win'] ? ' s135-cell-won' : '') . '">' . s135_logo($t, 20) . '<span>' . esc_html($t['name']) . '</span></span>';
    return s135_event_open($e, 's135-cell')
        . '<span class="s135-cell-top"><b>' . esc_html($score === '-' ? s135_time('H:i', $e['ts']) : str_replace(' ', '', $score)) . '</b><small>' . esc_html(in_array($e['state'], array('ns', 'ft'), true) ? $day : $e['label']) . '</small></span>'
        . $side($e['home']) . $side($e['away'])
        . s135_event_close($e);
}

function s135_ui_post(array $p): string
{
    return '<article class="s135-tile"><a href="' . esc_url($p['url']) . '"><h3>' . esc_html($p['title']) . '</h3><p>' . esc_html($p['cat']) . '<time datetime="' . esc_attr(s135_time('c', $p['ts'])) . '">' . esc_html(s135_time('d.m', $p['ts'])) . '</time></p></a></article>';
}

function s135_fb_odds(string $day): array
{
    $feed = S135_Feed::get(s135_fb_path('odds', $day));
    $items = array();
    foreach ((array) ($feed['data']['odds'] ?? array()) as $id => [$win, $exact]) {
        $win = array_map('floatval', (array) $win);
        if (count($win) !== 3 || min($win) <= 1) {
            continue;
        }
        $sum = array_sum(array_map(fn ($o) => 1 / $o, $win));
        $scores = array();
        foreach ((array) $exact as $row) {
            if (is_array($row) && (float) ($row[1] ?? 0) > 1) {
                $scores[str_replace(':', '-', (string) $row[0])] = 1 / (float) $row[1];
            }
        }
        arsort($scores);
        $all = array_sum($scores);
        $items[(int) $id] = array('odds' => $win, 'chance' => array_map(fn ($o) => 100 / $o / $sum, $win), 'scores' => array_map(fn ($p) => 100 * $p / $all, $scores));
    }
    return s135_list($items, $feed);
}

function s135_step(float $value, float $top): int
{
    return $top > 0 ? (int) max(0, min(9, round(9 * $value / $top))) : 0;
}

function s135_matrix(array $scores, array $names, string $unit = '%', int $decimals = 1): string
{
    $top = 0;
    foreach (range(0, 4) as $a) {
        foreach (range(0, 4) as $b) {
            $top = max($top, $scores["$a-$b"] ?? 0);
        }
    }
    $head = $body = '';
    foreach (range(0, 4) as $b) {
        $head .= '<th scope="col">' . $b . '</th>';
    }
    foreach (range(0, 4) as $a) {
        $body .= '<tr><th scope="row">' . $a . '</th>';
        foreach (range(0, 4) as $b) {
            $v = $scores["$a-$b"] ?? null;
            $body .= '<td class="s135-heat-' . s135_step((float) $v, (float) $top) . ($v !== null && $v === $top ? ' s135-matrix-top' : '') . '"><i>' . "$a-$b" . '</i><b>' . ($v === null ? '–' : s135_number($v, $decimals) . $unit) . '</b></td>';
        }
        $body .= '</tr>';
    }
    return '<div class="s135-matrix"><p class="s135-matrix-away">' . esc_html($names[1]) . ' ghi</p><p class="s135-matrix-home">' . esc_html($names[0]) . ' ghi</p><table><caption class="s135-sr">' . esc_html('Xác suất từng tỷ số, hàng là số bàn của ' . $names[0] . ', cột là số bàn của ' . $names[1]) . '</caption><thead><tr><td></td>' . $head . '</tr></thead><tbody>' . $body . '</tbody></table></div>';
}

function s135_dots(array $scores): string
{
    $top = max(array_merge(array(0.01), $scores));
    $html = '';
    foreach (range(0, 4) as $a) {
        foreach (range(0, 4) as $b) {
            $html .= '<rect class="s135-spot-' . s135_step((float) ($scores["$a-$b"] ?? 0), $top) . '" x="' . $b * 20 . '" y="' . $a * 20 . '" width="19" height="19"/>';
        }
    }
    return '<svg class="s135-dots" viewBox="0 0 99 99" aria-hidden="true">' . $html . '</svg>';
}

function s135_three_cells(array $percent, array $names): string
{
    $html = '';
    foreach ($percent as $i => $p) {
        $html .= '<li class="s135-heat-' . s135_step($p, 90) . '"><b>' . round($p) . '%</b><span>' . esc_html($names[$i]) . '</span></li>';
    }
    return '<ul class="s135-trio">' . $html . '</ul>';
}

function s135_chance(array $percent, array $names): string
{
    return s135_three_cells(array_values($percent), $names);
}

function s135_chance_card(array $c): string
{
    $name = esc_html($c['home']['name']) . '<br>' . esc_html($c['away']['name']);
    $best = (string) array_key_first($c['scores']);
    return '<article class="s135-sheet"' . s135_event_attrs($c) . '><div class="s135-sheet-grid">' . s135_dots($c['scores']) . '</div><div class="s135-sheet-say"><p>' . esc_html(s135_time('H:i', $c['ts']) . ', ' . $c['league']['name']) . '</p><h3>' . ($c['url'] !== '' ? '<a href="' . esc_url($c['url']) . '">' . $name . '</a>' : $name) . '</h3>' . ($best !== '' ? '<p>Ô sáng nhất <b>' . esc_html($best) . '</b>, ' . s135_number($c['scores'][$best], 1) . '%</p>' : '<p>Nguồn chưa có giá tỷ số</p>') . '</div>' . s135_three_cells($c['chance'], array('Thắng', 'Hoà', 'Thua')) . '</article>';
}

function s135_lit_matches(int $max): array
{
    $first = null;
    $items = array();
    foreach (range(0, 4) as $i) {
        $list = s135_fb_chances(s135_day($i));
        $first ??= $list;
        $have = array_filter($list['items'], fn ($c) => count($c['scores']) >= 12);
        $items = array_merge($items, array_filter($have, fn ($c) => in_array((int) $c['league']['id'], S135_SITE['top_leagues'], true)));
        $spare ??= $have;
        if (count($items) >= $max) {
            break;
        }
    }
    return array('items' => array_slice($items ?: $spare, 0, $max)) + $first;
}

add_action('s135_content_imported', static function () {
    $copy = array(
        'ty-so-pho-bien' => 'Một tỷ số được gọi là phổ biến đến mức nào còn tùy cách đếm. Hãy ghi số lần xuất hiện bên cạnh tổng số trận của giải. Nếu bạn đang gộp hai tỷ số đảo chiều để tìm số trận thắng cách biệt một bàn, nhớ giữ bảng gốc. Từ bảng đã gộp, bạn khó biết bên nào thường giành chiến thắng hơn.',
        'poisson' => 'Muốn thử tính một ô bằng Poisson, trước hết hãy hỏi số bàn trung bình của mỗi đội được lấy từ đâu. Số liệu cả mùa và số liệu của những trận sân khách gần nhất có thể cho đầu vào rất khác nhau. Khi so với lưới trang chủ, hãy nhớ lưới ấy lấy giá tỷ số làm điểm xuất phát.',
        'keo-ty-so' => 'Một trận hòa 0–0 và một trận hòa 2–2 cùng thuộc cột X nhưng cách nhau bốn bàn nếu xét tổng bàn thắng. Để đọc các nhóm giá liên quan đến tỷ số, thử đặt cùng một kết quả vào từng nhóm. Bạn sẽ thấy vì sao giá hòa, giá tổng bàn và giá tỷ số chính xác trả lời những câu hỏi riêng.',
        'yeu-to' => 'Một thẻ đỏ ở phút đầu và một thẻ đỏ sát giờ kết thúc để lại quãng thời gian chơi thiếu người rất khác nhau. Khi xem lại ảnh hưởng của một sự kiện, hãy giữ cả phút xảy ra và tỷ số ngay trước đó. Chỉ nhìn tỷ số cuối cùng dễ khiến bạn đảo thứ tự giữa nguyên nhân và diễn biến.',
        'doan-ty-so-dung-cach' => 'Trước giờ bóng lăn, hãy ghi một lần duy nhất tỷ số bạn muốn kiểm tra và mốc kết thúc sẽ dùng để chấm. Sau trận, giữ nguyên dự đoán ban đầu rồi thêm kết quả ở cột bên cạnh. Nếu bạn có nhiều lần sửa, ghi giờ từng lần để phân biệt điều đã nghĩ trước trận với điều nhận ra khi trận đang diễn ra.',
    );
    foreach ($copy as $slug => $description) {
        $term = get_term_by('slug', $slug, 'category');
        if ($term && trim($term->description) === '' && !get_term_meta($term->term_id, '_s135_intro_added', true)) {
            $result = wp_update_term($term->term_id, 'category', array('description' => $description));
            if (!is_wp_error($result)) update_term_meta($term->term_id, '_s135_intro_added', 1);
        }
    }
});
