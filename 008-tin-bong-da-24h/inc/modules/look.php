<?php
defined('ABSPATH') || exit;

function s141_ui_event(array $e): string
{
    $name = fn (array $t) => '<span class="s141-wire-team' . ($t['win'] ? ' s141-wire-won' : '') . '">' . '<span class="s141-wire-first">' . s141_logo($t, 20) . esc_html(strtok($t['name'], ' ')) . '</span>' . esc_html(mb_substr($t['name'], mb_strlen((string) strtok($t['name'], ' ')))) . '</span>';
    $tag = $e['state'] === 'live' ? $e['label'] : s141_time('H:i', $e['ts']);
    $side = array('ns' => $e['round'], 'live' => $e['note'], 'ft' => $e['note'] ?: $e['label'], 'off' => $e['label'], 'unk' => $e['label'])[$e['state']];
    return s141_event_open($e, 's141-wire')
        . '<span class="s141-hour">' . esc_html($tag) . '</span>'
        . '<span class="s141-wire-line">' . $name($e['home']) . '<b class="s141-wire-goal">' . esc_html(s141_event_score($e, '–')) . '</b>' . $name($e['away']) . '</span>'
        . '<small class="s141-wire-side"><span class="s141-wire-cup">' . esc_html($e['league']['name']) . '</span>' . ($side !== '' ? '<span>' . esc_html($side) . '</span>' : '') . '</small>'
        . s141_event_close($e);
}

function s141_ui_post(array $p): string
{
    return '<article class="s141-item"><a href="' . esc_url($p['url']) . '"><time class="s141-hour" datetime="' . esc_attr(s141_time('c', $p['ts'])) . '">' . esc_html(s141_time('d/m', $p['ts'])) . '</time><h3>' . esc_html($p['title']) . '</h3><span class="s141-item-cat">' . esc_html($p['cat']) . '</span></a></article>';
}

function s141_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s141-slug">' . s141_crumbs() . '<div class="s141-slug-in"><h1>' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p>' . esc_html($lead) . '</p>' : '') . $side . '</div></header>';
}

function s141_group_head(array $group): string
{
    $l = $group['league'];
    $name = esc_html($l['name']);
    return '<header class="s141-tape">' . s141_league_mark($l) . '<h3>' . ($l['url'] !== '' ? '<a href="' . esc_url($l['url']) . '">' . $name . '</a>' : $name) . '</h3><span>' . esc_html($l['country']) . '</span><b>' . count($group['items']) . '</b></header>';
}

function s141_wire_sort(array $events): array
{
    $top = array_flip(S141_SITE['top_leagues']);
    usort($events, fn ($a, $b) => array($top[$a['league']['id']] ?? 99, -$a['hot'], $a['ts']) <=> array($top[$b['league']['id']] ?? 99, -$b['hot'], $b['ts']));
    return $events;
}

function s141_clock_bar(array $events): string
{
    $hours = array_fill(0, 24, array());
    foreach ($events as $e) {
        $hours[(int) s141_time('G', $e['ts'])][] = $e;
    }
    $now = (int) s141_time('G');
    $open = $now;
    while ($open < 23 && !$hours[$open]) {
        $open++;
    }
    $open = $hours[$open] ? $open : $now;
    $top = max(1, ...array_map('count', $hours));
    $bar = $panels = '';
    foreach ($hours as $h => $set) {
        $n = count($set);
        $tall = round(44 * $n / $top);
        $bar .= '<li' . ($h === $now ? ' class="s141-clock-now"' : '') . '><button type="button" data-hour="' . $h . '" aria-pressed="' . ($h === $open ? 'true' : 'false') . '"' . ($n ? '' : ' disabled') . ' aria-label="' . $h . ' giờ, ' . $n . ' trận"><svg viewBox="0 0 20 46" preserveAspectRatio="none" aria-hidden="true"><rect x="0" y="' . (46 - max(2, $tall)) . '" width="20" height="' . max(2, $tall) . '"/></svg><b>' . sprintf('%02d', $h) . '</b><small>' . ($n ?: '·') . '</small></button></li>';
        $panels .= $n ? '<div class="s141-hourset" data-hour-set="' . $h . '"' . ($h === $open ? '' : ' hidden') . '><h2>' . sprintf('%02d', $h) . ' giờ <span>' . $n . ' trận bắt đầu</span></h2><div class="s141-hourset-list">' . implode('', array_map('s141_ui_event', array_slice(s141_wire_sort($set), 0, 9))) . '</div></div>' : '';
    }
    return '<ol class="s141-clock">' . $bar . '</ol>' . $panels;
}

function s141_clip(array $v): string
{
    return '<li class="s141-clip"><button type="button" class="s141-clip-open" data-video="' . esc_attr($v['id']) . '" data-title="' . esc_attr($v['title']) . '" aria-label="' . esc_attr('Phát video ' . $v['title']) . '"><img src="' . esc_url($v['image']) . '" alt="" width="320" height="180" loading="lazy" decoding="async"><i>' . s141_icon('play', 16) . esc_html($v['time'] < 60 ? '0:' . sprintf('%02d', $v['time']) : $v['length']) . '</i></button><span class="s141-hour">' . esc_html(s141_time('Y-m-d', $v['ts']) === s141_day() ? s141_time('H:i', $v['ts']) : s141_time('d/m', $v['ts'])) . '</span><h3>' . esc_html($v['title']) . '</h3></li>';
}

function s141_desk_notes(array $events, int $max): array
{
    $out = array();
    foreach (s141_wire_sort($events) as $e) {
        if ($e['state'] !== 'ft' || !empty($e['given']) || $e['home']['score'] === '' || $e['away']['score'] === '') {
            continue;
        }
        $a = (int) $e['home']['score'];
        $b = (int) $e['away']['score'];
        $half = array_map('intval', $e['half']) + array(0, 0);
        $won = $a >= $b ? 'home' : 'away';
        $lost = $won === 'home' ? 'away' : 'home';
        $x = $e[$won]['name'];
        $y = $e[$lost]['name'];
        $score = max($a, $b) . '-' . min($a, $b);
        $back = $won === 'home' ? $half[0] < $half[1] : $half[1] < $half[0];
        $title = match (true) {
            $a === $b => "$x hoà $y $score",
            $back => "$x ngược dòng thắng $y $score",
            abs($a - $b) >= 4 => "$x thắng đậm $y $score",
            default => "$x thắng $y $score",
        };
        $weight = isset(array_flip(S141_SITE['top_leagues'])[$e['league']['id']]) ? 40 : min(30, $e['hot'] / 3);
        $weight += ($a !== $b && $back ? 24 : 0) + (abs($a - $b) >= 4 ? 16 : 0) + ($a + $b >= 6 ? 12 : 0);
        $out[] = array('id' => $e['id'], 'title' => $title, 'cat' => $e['league']['name'], 'url' => $e['url'], 'ts' => $e['ts'], 'weight' => $weight);
    }
    usort($out, fn ($x, $y) => array($y['weight'], $y['ts']) <=> array($x['weight'], $x['ts']));
    return array_slice(array_values(array_filter($out, fn ($n) => $n['url'] !== '')), 0, $max);
}

add_action('s141_content_imported', static function () {
    $copy = array(
        'nhip-tin-24h' => 'Theo dõi một trận qua ba lần mở tin trong ngày, bạn sẽ cần ba chi tiết khác nhau. Buổi sáng xem lịch có đổi giờ không. Gần lúc bóng lăn, tìm danh sách ra sân. Sau trận, xem tỷ số và những điều chỉnh muộn. Nếu chỉ đọc một lần, hãy bắt đầu từ mốc mới nhất rồi quay về tin cũ khi cần biết điều gì đã thay đổi.',
        'cac-loai-tin' => '“Có tên trong danh sách” có thể xuất hiện cả ở tin triệu tập và tin trước trận. Ở tin triệu tập, cầu thủ được gọi lên đội. Trong bản tin đội hình, bạn cần xem tên ấy nằm trong nhóm đá chính hay dự bị. Đọc đúng loại tin giúp bạn tránh biến cơ hội ra sân thành lời khẳng định cầu thủ sẽ thi đấu.',
        'kiem-chung' => 'Hai trang cùng dẫn lời một huấn luyện viên chưa chắc đã có hai phóng viên riêng tại buổi họp báo. Hãy lần theo đường dẫn của từng bài, tìm câu hỏi đứng trước câu trả lời và kiểm tra ngày phát biểu. Nếu cả hai bài đều dẫn về một đoạn phim, hãy xem đoạn ấy trước khi trích riêng một câu.',
        'tu-vung-tin' => 'Đá bù là chơi trận được dời khỏi lịch ban đầu. Bù giờ là phần thời gian trọng tài cho chơi thêm trong một hiệp. Chỉ đổi vị trí hai tiếng, bản tin đã chuyển từ chuyện lịch đấu sang diễn biến trên sân. Khi gặp thuật ngữ dễ lẫn, hãy nhìn xem câu bên cạnh đang nói về ngày thi đấu hay phút thi đấu.',
        'theo-doi-hieu-qua' => 'Nếu chỉ có vài phút mỗi sáng, thử lưu đường dẫn đến giải bạn theo dõi. Mở kết quả vòng vừa qua, tìm trận còn thiếu rồi xem ngày đá tiếp theo. Bạn sẽ biết có cần đọc thêm tin hoãn trận hay đổi lịch. Cách này đặc biệt hữu ích vào tuần có cả cúp xen giữa hai vòng giải vô địch.',
    );
    foreach ($copy as $slug => $description) {
        $term = get_term_by('slug', $slug, 'category');
        if ($term && trim($term->description) === '' && !get_term_meta($term->term_id, '_s141_intro_added', true)) {
            $result = wp_update_term($term->term_id, 'category', array('description' => $description));
            if (!is_wp_error($result)) update_term_meta($term->term_id, '_s141_intro_added', 1);
        }
    }
});
