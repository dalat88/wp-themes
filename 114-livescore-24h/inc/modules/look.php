<?php
defined('ABSPATH') || exit;

function s106_spot(float $turn, float $r, float $cx, float $cy): string
{
    $a = deg2rad($turn);
    return round($cx + $r * cos($a), 1) . ' ' . round($cy + $r * sin($a), 1);
}

function s106_dial(int $ts): string
{
    $h = (int) s106_time('G', $ts);
    $m = (int) s106_time('i', $ts);
    return '<svg class="s106-dial" width="40" height="40" viewBox="0 0 40 40" aria-hidden="true"><circle cx="20" cy="20" r="18"/><path d="M20 20L' . s106_spot(($h % 12 + $m / 60) * 30 - 90, 8.5, 20, 20) . 'M20 20L' . s106_spot($m * 6 - 90, 13.5, 20, 20) . '"/></svg>';
}

function s106_ui_event(array $e): string
{
    $side = fn (array $t) => '<span class="s106-duty-team' . ($t['win'] ? ' s106-duty-won' : '') . '">' . s106_logo($t, 20) . '<span>' . esc_html($t['name']) . '</span></span>';
    $goal = fn (array $t) => '<b>' . ($t['score'] === '' ? '' : esc_html((string) $t['score'])) . '</b>';
    return s106_event_open($e, 's106-duty') . s106_dial((int) $e['ts'])
        . '<span class="s106-duty-time"><b>' . esc_html(s106_time('H:i', $e['ts'])) . '</b><small>' . esc_html($e['state'] === 'ns' ? s106_time('d/m', $e['ts']) : str_replace('Nghỉ giữa hiệp', 'Nghỉ', $e['label'])) . '</small></span>'
        . '<span class="s106-duty-teams">' . $side($e['home']) . $side($e['away']) . '</span><span class="s106-duty-goals">' . $goal($e['home']) . $goal($e['away']) . '</span>' . s106_event_close($e);
}

function s106_ui_post(array $p): string
{
    return '<article class="s106-arch"><a href="' . esc_url($p['url']) . '"><time datetime="' . esc_attr(s106_time('c', $p['ts'])) . '"><b>' . esc_html(s106_time('d', $p['ts'])) . '</b><span>tháng ' . esc_html(s106_time('n', $p['ts'])) . '</span></time><h3>' . esc_html($p['title']) . '</h3><p>' . esc_html($p['cat']) . '</p></a></article>';
}

function s106_hours(array $events): array
{
    $hours = array_fill(0, 24, array());
    foreach ($events as $e) {
        $hours[(int) s106_time('G', $e['ts'])][] = $e;
    }
    $top = array_flip(S106_SITE['top_leagues']);
    foreach ($hours as &$set) {
        usort($set, fn ($a, $b) => array($a['state'] === 'live' ? 0 : 1, isset($top[$a['league']['id']]) ? 0 : 1, -$a['hot'], $a['ts']) <=> array($b['state'] === 'live' ? 0 : 1, isset($top[$b['league']['id']]) ? 0 : 1, -$b['hot'], $b['ts']));
    }
    return $hours;
}

function s106_arc(array $hours): string
{
    $counts = array_map('count', $hours);
    $most = max(1, max($counts));
    $now = (int) s106_time('G') + (int) s106_time('i') / 60;
    $turn = fn (float $h) => 180 + $h / 24 * 180;
    $html = '';
    $peak = 162.0;
    foreach ($counts as $h => $n) {
        $long = 318 + ($n ? 14 + 116 * $n / $most : 5);
        $peak = min($peak, 480 - $long * sin(deg2rad(($h + 0.5) * 7.5)));
        $line = '<path class="s106-arc-bar' . ($h === (int) $now ? ' s106-arc-now' : ($h < $now ? ' s106-arc-past' : '')) . ($n ? '' : ' s106-arc-none') . '" d="M' . s106_spot($turn($h + 0.5), 318, 500, 480) . 'L' . s106_spot($turn($h + 0.5), $long, 500, 480) . '"/>';
        $html .= $n ? '<a href="#gio-' . $h . '" aria-label="' . esc_attr($h . ' giờ: ' . $n . ' trận') . '">' . $line . '</a>' : $line;
    }
    foreach (array(0, 6, 12, 18, 24) as $h) {
        [$x, $y] = explode(' ', s106_spot($turn($h), 280, 500, 480));
        $html .= '<text class="s106-arc-text" x="' . $x . '" y="' . ((float) $y + ($h % 24 ? 8 : -8)) . '">' . $h . 'h</text>';
    }
    return '<svg class="s106-arc" viewBox="0 ' . floor($peak - 16) . ' 1000 ' . ceil(506 - $peak) . '" role="group" aria-label="Số trận bắt đầu theo từng giờ trong ngày"><path class="s106-arc-track" d="M' . s106_spot(180, 308, 500, 480) . 'A308 308 0 0 1 ' . s106_spot(360, 308, 500, 480) . '"/>' . $html . '<path class="s106-arc-hand" d="M' . s106_spot($turn($now), 205, 500, 480) . 'L' . s106_spot($turn($now), 306, 500, 480) . '"/></svg>';
}

function s106_half(): string
{
    $now = (int) s106_time('G') + (int) s106_time('i') / 60;
    $ticks = '';
    foreach (range(0, 24) as $h) {
        $ticks .= 'M' . s106_spot(180 + $h * 7.5, 86, 100, 98) . 'L' . s106_spot(180 + $h * 7.5, $h % 6 ? 93 : 98, 100, 98);
    }
    return '<svg class="s106-half" viewBox="0 0 200 102" aria-hidden="true"><path class="s106-half-ticks" d="' . $ticks . '"/><path class="s106-half-hand" d="M100 98L' . s106_spot(180 + $now * 7.5, 80, 100, 98) . '"/></svg>';
}

function s106_shifts(array $hours): string
{
    $names = array(array('Ca đêm', '0h đến 6h'), array('Ca sáng', '6h đến 12h'), array('Ca chiều', '12h đến 18h'), array('Ca tối', '18h đến 24h'));
    $here = intdiv((int) s106_time('G'), 6);
    $html = '';
    foreach (array_merge(range($here, 3), $here ? range(0, $here - 1) : array()) as $i) {
        $cols = '';
        $all = 0;
        foreach (range($i * 6, $i * 6 + 5) as $h) {
            $set = $hours[$h];
            $all += count($set);
            $max = $i === $here ? 4 : ($i < $here ? 2 : 3);
            $show = array_slice($set, 0, $max);
            usort($show, fn ($a, $b) => $a['ts'] <=> $b['ts']);
            $cols .= '<div class="s106-hour' . ($set ? '' : ' s106-hour-none') . ($h === (int) s106_time('G') ? ' s106-hour-now' : '') . '" id="gio-' . $h . '"><h3>' . sprintf('%02d', $h) . '<small>h</small></h3>' . implode('', array_map('s106_ui_event', $show)) . (count($set) > $max ? '<a class="s106-hour-rest" href="' . esc_url(s106_url('fixtures')) . '">Thêm ' . (count($set) - $max) . ' trận</a>' : '') . ($set ? '' : '<p>Không có trận</p>') . '</div>';
        }
        $html .= '<section class="s106-change s106-change-' . $i . '"><header><h2>' . $names[$i][0] . '</h2><p>' . $names[$i][1] . ', ' . $all . ' trận' . ($i === $here ? '. Đang trong ca này.' : ($i < $here ? '. Ca đã qua.' : '')) . '</p></header><div class="s106-hours">' . $cols . '</div></section>';
    }
    return $html;
}

function s106_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s106-change-head"><div>' . s106_crumbs() . '<h1>' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p>' . esc_html($lead) . '</p>' : '') . $side . '</div>' . s106_half() . '</header>';
}

add_action('s106_content_imported', static function () {
    $copy = array(
        'bong-da-quanh-dong-ho' => 'Khi một giải vừa khép lại loạt trận tối, ở nơi khác cầu thủ có thể mới ra sân khởi động. Bóng đá quanh đồng hồ dành cho người muốn theo dõi dòng trận nối tiếp nhau trong một ngày. Thử bắt đầu từ giờ bạn có thể xem rồi tìm xem những giải nào thường xuất hiện trong khoảng đó.',
        'mui-gio-va-ngay' => 'Một ảnh lịch ghi tối Chủ nhật có thể dẫn bạn đến ô sáng thứ Hai trên Trực 24. Chuyên mục này giải thích cách đối chiếu giờ tại sân với giờ Việt Nam, nhất là khi ngày trên thông báo của đội bóng khác ngày bạn cần đặt báo thức. Khi gửi lịch cho bạn bè ở xa, nhớ kèm múi giờ đã dùng.',
        'theo-doi-xuyen-dem' => 'Người xem đêm thường phải chọn giữa việc ở lại tới hết trận đầu hoặc chuyển sang trận sau vừa bắt đầu. Bạn có thể dùng giờ hẹn, phút hiện tại và thể thức trận cúp để ước lượng khoảng giao nhau. Những bài trong mục này xoay quanh cách giữ được mạch theo dõi khi hai trận nối sát giờ.',
        'nhip-cap-nhat-24h' => 'Tỷ số thay đổi trước khi bạn nhìn thấy bóng vào lưới có thể khiến cả phòng tranh luận. Để hiểu chỗ lệch, cần tách thời gian của hình ảnh, mốc nguồn ghi nhận sự kiện và lúc trình duyệt nhận bản mới. Đây là nơi tìm cách đọc các dấu thời gian đó khi theo dõi nhiều sân cùng một lúc.',
        'lich-ngay-va-tuan' => 'Lịch theo ngày giúp chọn trận cho tối nay, còn lịch theo tuần cho biết đội bạn thích phải ra sân dày đến mức nào. Đặc biệt ở tuần có một lượt cúp giữa hai vòng quốc nội, hãy thử ghi giờ kết thúc trận trước cạnh giờ bắt đầu trận sau để thấy khoảng nghỉ thực tế của các cầu thủ.',
    );
    foreach ($copy as $slug => $description) {
        $term = get_term_by('slug', $slug, 'category');
        if ($term && trim($term->description) === '' && !get_term_meta($term->term_id, '_s106_intro_added', true)) {
            $result = wp_update_term($term->term_id, 'category', array('description' => $description));
            if (!is_wp_error($result)) update_term_meta($term->term_id, '_s106_intro_added', 1);
        }
    }
});
