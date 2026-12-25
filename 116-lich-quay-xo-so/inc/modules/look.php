<?php
defined('ABSPATH') || exit;

const S168_WEEK = array(1 => 'Thứ Hai', 2 => 'Thứ Ba', 3 => 'Thứ Tư', 4 => 'Thứ Năm', 5 => 'Thứ Sáu', 6 => 'Thứ Bảy', 7 => 'Chủ Nhật');

function s168_ui_post(array $p): string
{
    return '<article class="s168-leaf"><a href="' . esc_url($p['url']) . '"><time datetime="' . esc_attr(s168_time('c', $p['ts'])) . '"><span>Tháng ' . esc_html(s168_time('n', $p['ts'])) . '<span class="s168-sr">, ngày</span></span><b>' . esc_html(s168_time('d', $p['ts'])) . '</b></time><div><h3>' . esc_html($p['title']) . '</h3><small>' . esc_html($p['cat']) . '</small></div></a></article>';
}

function s168_balls(array $numbers, string $special = '', string $class = ''): string
{
    $html = '';
    foreach ($numbers as $n) {
        $html .= '<li>' . esc_html($n) . '</li>';
    }
    if ($special !== '') {
        $html .= '<li class="s168-disc-extra"><span class="s168-sr">Số đặc biệt </span>' . esc_html($special) . '</li>';
    }
    return '<ol class="s168-discs' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . $html . '</ol>';
}

function s168_ui_board(array $draw): string
{
    if (count($draw['boards']) > 1) {
        return '<div class="s168-result-card">' . s168_prizes_wide($draw) . '</div>';
    }
    $html = '';
    foreach ($draw['boards'] as $board) {
        $html .= '<div class="s168-result-card"><h3>' . s168_lot_place_link((string) $board['id'], esc_html($board['name'])) . '</h3><div class="s168-result-two">' . s168_prizes($draw['region'], $board) . s168_tails($board) . '</div></div>';
    }
    return $html;
}

function s168_ui_draw(string $game, array $draw): string
{
    $pots = '';
    foreach ($draw['jackpots'] as $i => $v) {
        $pots .= '<li>Jackpot' . (count($draw['jackpots']) > 1 ? ' ' . ($i + 1) : '') . ' <b>' . esc_html(s168_money($v)) . '</b></li>';
    }
    if ($draw['total'] !== null) {
        $pots .= '<li>Tổng <b>' . (int) $draw['total'] . '</b></li>';
    }
    return '<article class="s168-tonight"><p><b>' . esc_html(s168_weekday($draw['day'])) . '</b><time datetime="' . esc_attr($draw['day']) . '">' . esc_html(s168_time('d/m/Y', s168_day_ts($draw['day']))) . '</time><small>Kỳ #' . esc_html($draw['ky']) . '</small></p><div>' . ($draw['numbers'] ? s168_balls($draw['numbers'], $draw['special']) : s168_sets($draw['sets'])) . ($pots !== '' ? '<ul class="s168-tonight-pots">' . $pots . '</ul>' : '') . s168_pot_note($draw) . '</div></article>';
}

function s168_week_plan(): array
{
    $rows = array();
    foreach (s168_lot_calendar() as $n => $set) {
        foreach ($set as $region => $places) {
            foreach ($places as $id => $name) {
                $rows[S168_REGIONS[$region][2]][$n][] = array('kind' => $region, 'name' => $name, 'url' => s168_lot_place_url((string) $id));
            }
        }
    }
    foreach (array_keys(S168_VIETLOTT) as $game) {
        $plan = s168_vl($game, 1)['plan'];
        foreach ((array) ($plan['times'] ?? array()) as $time) {
            foreach ((array) ($plan['weekdays'] ?? array()) as $n) {
                $rows[$time][(int) $n][] = array('kind' => 'vl', 'name' => S168_VIETLOTT[$game][0], 'url' => s168_url('vl-list'));
            }
        }
    }
    ksort($rows);
    return $rows;
}

function s168_plan(): string
{
    $rows = s168_week_plan();
    if (!$rows) {
        return '';
    }
    $today = (int) s168_time('N');
    $now = s168_time('H:i');
    $soon = '';
    foreach ($rows as $time => $days) {
        if ($soon === '' && $time > $now && !empty($days[$today])) {
            $soon = $time;
        }
    }
    $times = '<div class="s168-plan-hours" aria-hidden="true"><b></b>';
    foreach (array_keys($rows) as $time) {
        $times .= '<time>' . esc_html($time) . '</time>';
    }
    $html = $tabs = '';
    foreach (S168_WEEK as $n => $name) {
        $day = s168_day($n - $today);
        $past = $n <= $today ? s168_url('lot-day', $n === $today ? array() : array($day)) : '';
        $label = '<b>' . esc_html($name) . '</b><small>' . esc_html(s168_time('d/m', s168_day_ts($day))) . '</small>';
        $html .= '<section class="s168-plan-day' . ($n === $today ? ' s168-is-today s168-is-shown' : ($n < $today ? ' s168-is-over' : '')) . '" data-day="' . $n . '" aria-label="' . esc_attr($name) . '"><h3>' . ($past !== '' ? '<a href="' . esc_url($past) . '" title="Xem kết quả ngày này">' . $label . '</a>' : '<span>' . $label . '</span>') . '</h3>';
        foreach ($rows as $time => $days) {
            $set = '';
            foreach ($days[$n] ?? array() as $x) {
                $set .= '<li class="s168-kind-' . $x['kind'] . '">' . ($x['url'] !== '' ? '<a href="' . esc_url($x['url']) . '">' . esc_html($x['name']) . '</a>' : '<span>' . esc_html($x['name']) . '</span>') . '</li>';
            }
            $html .= '<div class="s168-plan-cell' . ($n === $today && $time === $soon ? ' s168-is-soon' : '') . ($set === '' ? ' s168-is-free' : '') . '"><time>' . esc_html($time) . '</time>' . ($set !== '' ? '<ul>' . $set . '</ul>' : '') . ($n === $today && $time === $soon ? '<em>Sắp quay</em>' : '') . '</div>';
        }
        $html .= '</section>';
        $tabs .= '<button type="button" data-turn="' . $n . '" aria-pressed="' . ($n === $today ? 'true' : 'false') . '"><b>' . ($n === 7 ? 'CN' : 'T' . ($n + 1)) . '</b><small>' . esc_html(s168_time('d/m', s168_day_ts($day))) . '</small></button>';
    }
    $all = '';
    foreach (array('keno', 'bingo18') as $game) {
        $plan = s168_vl($game, 1)['plan'];
        if (!empty($plan['first'])) {
            $all .= '<li><b>' . esc_html(S168_VIETLOTT[$game][0]) . '</b><time>' . esc_html($plan['first']) . '</time><i></i><span>mỗi ' . (int) $plan['every_minutes'] . ' phút, cả tuần</span><i></i><time>' . esc_html($plan['last']) . '</time></li>';
        }
    }
    return '<div class="s168-plan s168-plan-' . min(9, count($rows)) . '" data-plan><div class="s168-plan-turn" role="group" aria-label="Chọn thứ">' . $tabs . '</div><div class="s168-plan-grid">' . $times . '</div>' . $html . '</div>' . ($all !== '' ? '<ul class="s168-plan-all">' . $all . '</ul>' : '') . '<ul class="s168-plan-key"><li class="s168-kind-mn">Miền Nam</li><li class="s168-kind-mt">Miền Trung</li><li class="s168-kind-mb">Miền Bắc</li><li class="s168-kind-vl">Vietlott</li></ul></div>';
}

function s168_calendar_table(): string
{
    return s168_plan();
}

function s168_agenda(): string
{
    $today = s168_day();
    $n = (int) s168_time('N');
    $now = s168_time('H:i');
    $slots = array();
    foreach (array('mn', 'mt', 'mb') as $region) {
        [$name, , $time] = S168_REGIONS[$region];
        $draw = s168_lot_history($region, 1)['items'][0] ?? null;
        $body = '';
        foreach ($draw && $draw['day'] === $today ? $draw['boards'] : array() as $b) {
            $top = (string) ($b['prizes']['db'][0] ?? '');
            $body .= '<li>' . esc_html($b['name']) . (preg_match('/^\d+$/', $top) ? '<b>' . esc_html($top) . '</b>' : '<b class="s168-is-wait">đang quay</b>') . '</li>';
        }
        $slots[] = array($time, $name, $body !== '' ? '<ul class="s168-agenda-tops">' . $body . '</ul>' : '', s168_url('lot-region', array($region)));
    }
    foreach (array_keys(S168_VIETLOTT) as $game) {
        $list = s168_vl($game, 2);
        $times = (array) ($list['plan']['times'] ?? array());
        if (!$times || !in_array($n, array_map('intval', (array) $list['plan']['weekdays']), true)) {
            continue;
        }
        $done = array_reverse(array_values(array_filter($list['items'], fn ($d) => $d['day'] === $today)));
        foreach ($times as $i => $time) {
            $d = $done[$i] ?? null;
            $slots[] = array($time, S168_VIETLOTT[$game][0], $d ? ($d['numbers'] ? s168_balls($d['numbers'], $d['special']) : s168_balls((array) ($d['sets']['db'] ?? array()))) : '', s168_url('vl-list'));
        }
    }
    usort($slots, fn ($a, $b) => $a[0] <=> $b[0]);
    $html = '';
    foreach ($slots as [$time, $name, $body, $url]) {
        $html .= '<li class="' . ($body !== '' ? 's168-is-done' : ($time <= $now ? 's168-is-late' : 's168-is-ahead')) . '"><time>' . esc_html($time) . '</time><div><h3>' . ($url !== '' ? '<a href="' . esc_url($url) . '">' . esc_html($name) . '</a>' : esc_html($name)) . '</h3>' . ($body !== '' ? $body : '<p>' . ($time <= $now ? 'Đã tới giờ, đang chờ nguồn trả số.' : 'Chưa tới giờ quay.') . '</p>') . '</div></li>';
    }
    return '<ol class="s168-agenda">' . $html . '</ol>';
}

function s168_place_days(): string
{
    $html = '';
    $places = s168_lot_places();
    foreach (array('mn', 'mt', 'mb') as $region) {
        $rows = '';
        $set = $places[$region] ?? array();
        uasort($set, fn ($a, $b) => min($a['days']) <=> min($b['days']));
        foreach ($set as $id => $p) {
            $cells = '';
            foreach (range(1, 7) as $n) {
                $cells .= '<i' . (in_array($n, $p['days'], true) ? ' class="s168-is-on"' : '') . '>' . ($n === 7 ? 'CN' : $n + 1) . '</i>';
            }
            $words = implode(', ', array_map(fn ($n) => mb_strtolower(S168_WEEK[$n]), array_unique($p['days'])));
            $rows .= '<li>' . s168_lot_place_link((string) $id, esc_html($p['name'])) . '<span aria-hidden="true">' . $cells . '</span><span class="s168-sr">' . esc_html($words) . '</span></li>';
        }
        $html .= $rows !== '' ? '<div class="s168-author-days s168-author-' . $region . '"><h3>' . esc_html(S168_REGIONS[$region][0]) . ' <small>' . esc_html(S168_REGIONS[$region][2]) . '</small></h3><ul>' . $rows . '</ul></div>' : '';
    }
    return $html === '' ? '' : '<div class="s168-author-grid">' . $html . '</div>';
}

function s168_month(): string
{
    $today = s168_day();
    $first = substr($today, 0, 8) . '01';
    $many = (int) s168_time('t');
    $lead = (int) s168_time('N', s168_day_ts($first)) - 1;
    $cells = array_fill(0, $lead, '');
    for ($i = 1; $i <= $many; $i++) {
        $day = substr($today, 0, 8) . sprintf('%02d', $i);
        $url = $day <= $today ? s168_url('lot-day', $day === $today ? array() : array($day)) : '';
        $cells[] = $url !== '' ? '<a href="' . esc_url($url) . '"' . ($day === $today ? ' class="s168-is-today"' : '') . ' aria-label="Kết quả ngày ' . esc_attr(s168_time('d/m', s168_day_ts($day))) . '">' . $i . '</a>' : '<span>' . $i . '</span>';
    }
    $html = '';
    foreach (array_chunk($cells, 7) as $week) {
        $html .= '<tr>' . implode('', array_map(fn ($c) => "<td>$c</td>", array_pad($week, 7, ''))) . '</tr>';
    }
    return '<table class="s168-month"><caption>Tháng ' . esc_html(s168_time('n/Y')) . ', bấm ngày để xem kết quả</caption><thead><tr>' . implode('', array_map(fn ($d) => '<th scope="col">' . $d . '</th>', array('T2', 'T3', 'T4', 'T5', 'T6', 'T7', 'CN'))) . '</tr></thead><tbody>' . $html . '</tbody></table>';
}

add_action('s168_content_imported', static function () {
    $copy = array(
        'lich-ba-mien' => 'Trên cùng một tờ lịch tuần, bạn có thể đọc theo hàng giờ để tìm những đài quay cùng buổi hoặc đọc theo cột để xem thứ nào có nhiều đài. Mục lịch ba miền dành cho việc ghép tên tỉnh với ngày cần dò, nhất là khi một đài có hai lần mở thưởng trong tuần và lần trước nằm ở tuần khác.',
        'lich-vietlott' => 'Với vé có mã kỳ, một tấm ảnh còn rõ ngày nhưng bị cắt phần tên sản phẩm có thể khiến bạn mở nhầm bảng. Hãy giữ lại cả tên trò chơi và số kỳ khi ghi lịch Vietlott. Các bài trong mục này giải thích cách phân biệt những lượt cùng ngày và cách đọc ô số đặc biệt khi tra kết quả.',
        'gio-quay-va-ban-ve' => 'Nếu bạn đang đứng ở một điểm bán và thấy đồng hồ trên điện thoại vẫn còn nhiều phút, hãy hỏi nơi bán đang tiếp nhận vé cho kỳ nào. Chuyên mục này giải thích sự khác nhau giữa giờ dự kiến quay và thời gian tiếp nhận tại từng nơi. Khi xem thông báo, nhớ tìm cả ngày áp dụng của từng mốc.',
        'thay-doi-lich' => 'Một thông báo dời giờ có thể chỉ áp dụng cho một buổi trong dịp nghỉ. Người tra lại sau đó cần biết cả giờ cũ, giờ thay thế và những kỳ nào chịu ảnh hưởng. Bạn có thể tìm ở đây cách rà từng chi tiết trong thông báo và phân biệt lịch tạm thời với lịch dùng cho các tuần tiếp theo.',
        'dung-lich-dung-cach' => 'Bạn có thể bắt đầu từ một tờ vé đã mua lâu, một ngày còn nhớ mang máng hoặc tên tỉnh được ghi tắt. Mỗi trường hợp cần một đầu mối khác nhau để tìm đúng cột. Mục hướng dẫn dùng lịch dành cho những bước kiểm tra ấy, từ chọn tuần đến giữ đủ thông tin khi gửi bảng cho người thân.',
    );
    foreach ($copy as $slug => $description) {
        $term = get_term_by('slug', $slug, 'category');
        if ($term && trim($term->description) === '' && !get_term_meta($term->term_id, '_s168_intro_added', true)) {
            $result = wp_update_term($term->term_id, 'category', array('description' => $description));
            if (!is_wp_error($result)) update_term_meta($term->term_id, '_s168_intro_added', 1);
        }
    }
});
