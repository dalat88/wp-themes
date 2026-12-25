<?php
defined('ABSPATH') || exit;

function s152_ui_post(array $p): string
{
    static $lines = null;
    $lines ??= array_flip(array_column(s152_post_cats(), 'name'));
    $no = (int) ($lines[$p['cat']] ?? 0);
    return '<article class="s152-stop s152-stop-' . ($no % 6) . '"><a href="' . esc_url($p['url']) . '"><span class="s152-stop-line" aria-hidden="true">' . chr(65 + $no % 26) . '</span><span><strong>' . esc_html($p['title']) . '</strong><small>' . esc_html($p['cat']) . ', <time datetime="' . esc_attr(s152_time('c', $p['ts'])) . '">' . esc_html(s152_time('d/m/Y', $p['ts'])) . '</time></small></span></a></article>';
}

function s152_flaps(array $board, string $key, string $region): string
{
    [$many, $digits] = S152_SIZES[$region === 'mb' ? 'mb' : 'mn'][$key];
    $html = '';
    for ($i = 0; $i < $many; $i++) {
        $n = (string) ($board['prizes'][$key][$i] ?? '');
        $got = preg_match('/^\d+$/', $n);
        if ($key === 'db') {
            $html .= '<span class="s152-flap' . ($got ? '' : ' s152-hold') . '"' . '><span class="s152-sr">' . ($got ? esc_html($n) : 'Chưa quay') . '</span><span aria-hidden="true"><i>' . implode('</i><i>', $got ? str_split($n) : array_fill(0, $digits, '·')) . '</i></span></span>';
        } else {
            $html .= $got ? '<span>' . esc_html($n) . '</span>' : '<span class="s152-hold" aria-label="Chưa quay">' . str_repeat('·', $digits) . '</span>';
        }
    }
    return $html;
}

function s152_ui_board(array $draw): string
{
    $region = $draw['region'];
    $code = array('db' => 'ĐB', 'g1' => 'G.1', 'g2' => 'G.2', 'g3' => 'G.3', 'g4' => 'G.4', 'g5' => 'G.5', 'g6' => 'G.6', 'g7' => 'G.7', 'g8' => 'G.8');
    $keys = array_keys(S152_SIZES[$region === 'mb' ? 'mb' : 'mn']);
    $many = count($draw['boards']);
    $head = $rows = '';
    foreach ($draw['boards'] as $b) {
        $head .= '<th scope="col">' . s152_lot_place_link((string) $b['id'], esc_html($b['name'])) . '</th>';
    }
    foreach ($region === 'mb' ? $keys : array_reverse($keys) as $key) {
        $rows .= '<tr class="s152-shelf-' . $key . '"><th scope="row"><abbr title="' . esc_attr(S152_PRIZES[$key]) . '">' . $code[$key] . '</abbr></th>';
        foreach ($draw['boards'] as $b) {
            $rows .= '<td><div class="s152-shelf-set s152-shelf-set-' . S152_SIZES[$region === 'mb' ? 'mb' : 'mn'][$key][0] . '">' . s152_flaps($b, $key, $region) . '</div></td>';
        }
        $rows .= '</tr>';
    }
    return '<div class="s152-shelf s152-shelf-x' . $many . ($draw['state'] !== 'complete' ? ' s152-shelf-lit' : '') . '"><table><thead><tr><th scope="col"><span class="s152-sr">Giải</span></th>' . $head . '</tr></thead><tbody>' . $rows . '</tbody></table></div>';
}

function s152_ui_draw(string $game, array $draw): string
{
    $money = implode('', array_map(fn ($j) => '<b>' . esc_html(s152_money($j)) . '</b>', $draw['jackpots']));
    return '<div class="s152-depart"><p><b>#' . esc_html($draw['ky']) . '</b><time datetime="' . esc_attr($draw['day']) . '">' . esc_html(s152_day_label($draw['day'])) . '</time></p>' . ($draw['numbers'] ? s152_balls($draw['numbers'], $draw['special']) : s152_sets($draw['sets'])) . ($money !== '' ? '<p class="s152-depart-money"><span>Jackpot</span>' . $money . '</p>' : '') . s152_pot_note($draw) . '</div>';
}

function s152_gate(string $region): array
{
    $list = s152_lot_history($region, 1);
    $draw = $list['items'][0] ?? null;
    $start = (new DateTimeImmutable(s152_day() . ' ' . S152_REGIONS[$region][2], s152_zone()))->getTimestamp();
    $today = $draw && $draw['day'] === s152_day();
    $state = $today ? ($draw['state'] === 'complete' ? 'past' : 'on') : (time() >= $start ? 'on' : 'wait');
    return array('region' => $region, 'list' => $list, 'draw' => $draw, 'start' => $start, 'today' => $today, 'state' => $state, 'say' => array('past' => 'Đã đủ số', 'on' => $today ? 'Đang quay' : 'Chờ số đầu tiên', 'wait' => 'Chưa tới giờ')[$state]);
}

function s152_track(array $gates): string
{
    $html = '';
    foreach ($gates as $g) {
        $html .= '<li class="s152-track-' . $g['state'] . '"><a href="#ga-' . $g['region'] . '"><b>' . S152_REGIONS[$g['region']][2] . '</b><span>' . esc_html(S152_REGIONS[$g['region']][0]) . '</span><small>' . esc_html($g['say']) . '</small></a></li>';
    }
    return '<div class="s152-track" data-track data-from="945" data-to="1125"><i class="s152-track-train" aria-hidden="true"></i><ol>' . $html . '</ol></div>';
}

function s152_platform(array $g): string
{
    [$name, $code, $hour] = S152_REGIONS[$g['region']];
    $draw = $g['draw'];
    $when = $draw ? ($g['today'] ? 'Kết quả hôm nay' : 'Kỳ gần nhất, ' . mb_strtolower(s152_day_label($draw['day']))) : 'Chưa có kỳ nào';
    return '<section class="s152-platform s152-platform-' . $g['state'] . '" id="ga-' . $g['region'] . '"><header><p class="s152-platform-hour">' . $hour . '</p><div><h2>' . esc_html($name) . '</h2><p>' . esc_html($when) . '</p></div><span class="s152-lamp"><span class="s152-sr">' . esc_html($g['say']) . '</span></span></header>'
        . ($g['state'] === 'wait' ? s152_countdown($g['start'], 'Quay sau') : '')
        . ($draw ? s152_ui_board($draw) : s152_none($g['list'], 'Bảng ' . $name . ' đang trống.'))
        . '<a class="s152-platform-more" href="' . esc_url(s152_url('lot-region', array($g['region']))) . '">Bảy kỳ ' . $code . ' gần nhất' . s152_icon('go', 16) . '</a></section>';
}

function s152_departures(): string
{
    S152_Feed::many(array_map(fn ($g) => "lottery/vietlott/$g.json", array_keys(S152_VIETLOTT)));
    $rows = array();
    foreach (array_keys(S152_VIETLOTT) as $game) {
        $rows[] = s152_vl($game, 1);
    }
    usort($rows, fn ($a, $b) => ($a['next'] ?: PHP_INT_MAX) <=> ($b['next'] ?: PHP_INT_MAX));
    $html = '';
    foreach ($rows as $r) {
        $d = $r['items'][0] ?? null;
        $html .= '<tr><td class="s152-scoreboard-hour">' . ($r['next'] ? '<time datetime="' . esc_attr(s152_time('c', $r['next'])) . '"><b>' . s152_time('H:i', $r['next']) . '</b><small>' . esc_html(s152_day_label(s152_time('Y-m-d', $r['next']))) . '</small></time>' : 'chưa rõ') . '</td><th scope="row">' . esc_html($r['name']) . '</th><td>' . ($d ? ($d['numbers'] ? s152_balls($d['numbers'], $d['special']) : '<p class="s152-scoreboard-trio">' . implode('', array_map(fn ($n) => '<b>' . esc_html((string) $n) . '</b>', (array) ($d['sets']['db'] ?? array()))) . '</p>') : 'Nguồn chưa có kỳ nào') . '</td><td class="s152-scoreboard-ky">' . ($d ? '#' . esc_html($d['ky']) . '<small>' . s152_time('d/m', s152_day_ts($d['day'])) . '</small>' : '') . '</td></tr>';
    }
    return '<table class="s152-scoreboard-next"><thead><tr><th scope="col">Quay lúc</th><th scope="col">Loại vé</th><th scope="col">Số kỳ gần nhất</th><th scope="col">Kỳ</th></tr></thead><tbody>' . $html . '</tbody></table>';
}

add_action('s152_content_imported', static function () {
    $copy = array(
        'doc-bang-ket-qua' => 'Bạn đang dò đúng hàng giải nhưng lại lạc sang cột đài bên cạnh? Hãy thử che các cột chưa cần bằng một mảnh giấy nếu xem trên bản in. Trên điện thoại, kéo về đầu bảng để nhìn lại tên đài. Mục này tập trung vào những chỗ dễ đọc nhầm khi trong một ô có nhiều dãy xếp chồng lên nhau.',
        'gio-co-ket-qua' => 'Đến giờ hẹn, người nhà gọi hỏi đã có kết quả chưa. Bạn thấy tên miền sáng lên nhưng chỉ mới có vài dãy. Để trả lời chính xác, hãy tách giờ theo lịch khỏi lúc bảng nhận được số đầu tiên và lúc có đủ các giải. Ba mốc ấy có thể khác nhau ngay trong cùng một buổi chiều.',
        'doi-chieu-ve' => 'Một tấm vé có nhiều nhóm chữ và số. Trước khi mở biểu mẫu, tìm phần ghi ngày quay, tên nơi phát hành và dãy số cần đối chiếu. Nếu giúp người thân dò qua điện thoại, bạn có thể đọc chậm từng dãy ở hàng giải để họ tự so trên vé, tránh phải chuyển ảnh nguyên tấm qua tin nhắn.',
        'ket-qua-chinh-thuc' => 'Khi nhận hai ảnh kết quả khác nhau, hãy tìm ngày và tên đài ở đầu mỗi ảnh trước khi so từng chữ số. Nếu các thông tin ấy trùng nhau mà một dãy vẫn lệch, cần đối chiếu với công bố của đơn vị phát hành. Ảnh có giờ gửi muộn hơn chưa chắc là ảnh của bảng đã được cập nhật sau cùng.',
        'tra-ket-qua-cu' => 'Để tìm một kỳ đã qua, hãy ghi lại cả năm bên cạnh ngày và tháng. Một bức ảnh cũ chỉ còn thứ trong tuần và tên đài rất dễ bị gán nhầm sang tuần kế tiếp. Nếu trên vé có mã kỳ, dùng thêm mã ấy để kiểm tra lại ngày trên bảng trước khi chép kết quả vào sổ theo dõi.',
    );
    foreach ($copy as $slug => $description) {
        $term = get_term_by('slug', $slug, 'category');
        if ($term && trim($term->description) === '' && !get_term_meta($term->term_id, '_s152_intro_added', true)) {
            $result = wp_update_term($term->term_id, 'category', array('description' => $description));
            if (!is_wp_error($result)) update_term_meta($term->term_id, '_s152_intro_added', 1);
        }
    }
});
