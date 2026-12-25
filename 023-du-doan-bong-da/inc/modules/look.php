<?php
defined('ABSPATH') || exit;

function s132_ui_event(array $e): string
{
    $open = in_array($e['state'], array('ns', 'off'), true) || $e['home']['score'] === '';
    $side = fn (array $t, string $at) => '<span class="s132-lozenge-team s132-lozenge-' . $at . ($t['win'] ? ' s132-lozenge-won' : '') . '">' . s132_logo($t, 26) . '<span>' . esc_html($t['name']) . '</span></span>';
    $small = $e['state'] === 'ns' ? s132_time('d/m', $e['ts']) : ($e['state'] === 'ft' ? s132_time($e['ts'] < time() - 200 * DAY_IN_SECONDS ? 'd/m/y' : 'd/m', $e['ts']) : $e['label']);
    return s132_event_open($e, 's132-lozenge')
        . $side($e['home'], 'home')
        . '<span class="s132-lozenge-mid"><b>' . esc_html($open ? s132_time('H:i', $e['ts']) : $e['home']['score'] . ':' . $e['away']['score']) . '</b><small>' . esc_html($small) . '</small></span>'
        . $side($e['away'], 'away')
        . s132_event_close($e);
}

function s132_ui_post(array $p): string
{
    return '<article class="s132-rod"><a href="' . esc_url($p['url']) . '"><span class="s132-rod-cat">' . esc_html($p['cat']) . '</span><h3>' . esc_html($p['title']) . '</h3><time datetime="' . esc_attr(s132_time('c', $p['ts'])) . '">' . esc_html(s132_time('d/m', $p['ts'])) . '</time></a></article>';
}

function s132_whole(array $parts): array
{
    $sum = array_sum($parts);
    if ($sum <= 0) {
        return array(0, 0, 0);
    }
    $home = (int) round(100 * $parts[0] / $sum);
    $away = (int) round(100 * $parts[2] / $sum);
    return array($home, 100 - $home - $away, $away);
}

function s132_disc(array $share, string $label, int $thick = 20): string
{
    $html = '';
    $at = 0;
    foreach (array('home', 'draw', 'away') as $i => $side) {
        $cut = max(0, $share[$i] - 0.8);
        $html .= '<circle class="s132-slice-' . $side . '" cx="100" cy="100" r="' . (100 - $thick / 2) . '" pathLength="100" stroke-width="' . $thick . '" stroke-dasharray="' . $cut . ' ' . (100 - $cut) . '" stroke-dashoffset="' . -$at . '"/>';
        $at += $share[$i];
    }
    return '<svg class="s132-disc" viewBox="0 0 200 200" role="img" aria-label="' . esc_attr($label) . '"><g transform="rotate(-90 100 100)">' . $html . '</g></svg>';
}

function s132_disc_words(array $c, array $share): string
{
    return $c['home']['name'] . ' ' . $share[0] . '%, hoà ' . $share[1] . '%, ' . $c['away']['name'] . ' ' . $share[2] . '%';
}

function s132_chance(array $percent, array $names): string
{
    $share = s132_whole($percent);
    $html = '';
    foreach (array('home', 'draw', 'away') as $i => $side) {
        $html .= '<li class="s132-key-' . $side . '"><b>' . $share[$i] . '%</b><span>' . esc_html($names[$i]) . '</span></li>';
    }
    return '<div class="s132-split">' . s132_disc($share, $names[0] . ' ' . $share[0] . '%, hoà ' . $share[1] . '%, ' . $names[2] . ' ' . $share[2] . '%', 30) . '<ul class="s132-split-key">' . $html . '</ul></div>';
}

function s132_chance_card(array $c): string
{
    $scores = '';
    foreach (array_slice($c['scores'], 0, 4, true) as $score => $p) {
        $scores .= '<li><b>' . esc_html((string) $score) . '</b>' . s132_number($p, 1) . '%</li>';
    }
    $share = s132_whole($c['chance']);
    $name = esc_html($c['home']['name']) . ' <i>gặp</i> ' . esc_html($c['away']['name']);
    return '<article class="s132-slip"><div class="s132-slip-disc">' . s132_disc($share, s132_disc_words($c, $share), 34) . '<span><b>' . esc_html(s132_time('H:i', $c['ts'])) . '</b></span></div><div class="s132-slip-say"><p>' . esc_html($c['league']['name']) . '</p><h3>' . ($c['url'] !== '' ? '<a href="' . esc_url($c['url']) . '">' . $name . '</a>' : $name) . '</h3>' . s132_three($share) . ($scores !== '' ? '<ol aria-label="Tỷ số có xác suất cao nhất">' . $scores . '</ol>' : '') . '</div></article>';
}

function s132_three(array $share): string
{
    return '<p class="s132-three"><b class="s132-key-home">' . $share[0] . '%</b><b class="s132-key-draw">' . $share[1] . '%</b><b class="s132-key-away">' . $share[2] . '%</b></p>';
}

function s132_warm_chances(): void
{
    $paths = array();
    foreach (range(-1, 4) as $i) {
        $paths[] = s132_fb_path('fixtures', s132_day($i));
        $paths[] = s132_fb_path('odds', s132_day($i));
    }
    S132_Feed::many($paths);
}

function s132_tray(int $max): array
{
    $next = fn (int $i) => array_values(array_filter(s132_fb_chances(s132_day($i))['items'], fn ($c) => $c['ts'] > time()));
    $today = $next(0);
    $items = count($today) < $max ? array_merge($today, $next(1)) : $today;
    return array('today' => count($today), 'items' => array_slice($items, 0, $max));
}

function s132_big_chances(int $max): array
{
    $first = null;
    $items = array();
    foreach (range(0, 4) as $i) {
        $list = s132_fb_chances(s132_day($i));
        $first ??= $list;
        $items = array_merge($items, array_filter($list['items'], fn ($c) => in_array((int) $c['league']['id'], S132_SITE['top_leagues'], true)));
        if (count($items) >= $max) {
            break;
        }
    }
    $items = $items ?: $first['items'];
    return array('items' => array_slice($items, 0, $max)) + $first;
}

function s132_judged(): array
{
    $list = s132_fb_chances(s132_day(-1), false);
    $bands = array(array('Dưới 45%', 0, 45), array('45% tới 55%', 45, 55), array('55% tới 65%', 55, 65), array('Trên 65%', 65, 101));
    $rows = array_map(fn ($b) => array('name' => $b[0], 'all' => 0, 'hit' => 0), $bands);
    $all = $hit = 0;
    foreach (s132_event_pick($list['items'], 'ft') as $c) {
        if ($c['home']['score'] === '' || $c['away']['score'] === '') {
            continue;
        }
        $gap = (int) $c['home']['score'] <=> (int) $c['away']['score'];
        $real = array(1 => 0, 0 => 1, -1 => 2)[$gap];
        $top = max($c['chance']);
        $good = array_search($top, $c['chance'], true) === $real ? 1 : 0;
        foreach ($bands as $i => [, $from, $to]) {
            if ($top >= $from && $top < $to) {
                $rows[$i]['all']++;
                $rows[$i]['hit'] += $good;
            }
        }
        $all++;
        $hit += $good;
    }
    return array('all' => $all, 'hit' => $hit, 'rows' => $rows);
}

add_action('s132_content_imported', static function () {
    $copy = array(
        'xac-suat' => 'Khi đội chủ nhà có phần thắng lớn nhất, liệu đội ấy cũng có nhiều khả năng thắng hơn mất điểm? Hãy thử gộp phần hòa với phần đội khách thắng. Mục này dành cho những câu hỏi cần đổi cách nhóm kết quả như vậy, từ khả năng một đội bất bại đến chuyện một tỷ số hòa đứng đầu danh sách tỷ số.',
        'phuong-phap' => 'Bạn có thể kiểm tra cách chia vòng tròn chỉ với ba giá và một chiếc máy tính. Điều khó hơn là xác định những trận nào đã được đưa vào phép so sánh. Khi đọc về một mô hình, hãy tìm xem nó dùng dữ liệu trước hay sau giờ bóng lăn và xử lý thế nào khi một trong ba giá bị thiếu.',
        'cham-diem' => 'Có người ghi đúng tên đội thắng, có người đoán trúng cả số bàn. Muốn biết ai dự đoán sát hơn qua nhiều vòng, trước hết cần thống nhất thế nào là một lần đúng. Chủ đề này dành cho cách ghi nhận lời đoán ban đầu, xử lý trận hoãn và so kết quả giữa những người tham gia số trận khác nhau.',
        'cac-dang-keo' => 'Đọc tên cột trước khi so hai con số. Cột X trong bảng 1X2 dành cho mọi kết quả hòa, còn một ô ghi tỷ số hòa cụ thể chỉ ứng với đúng số bàn của hai đội trong ô đó. Ở đây, mỗi dạng bảng được xem xét theo câu hỏi mà người đọc có thể trả lời từ dữ liệu trên bảng.',
        'choi-vui' => 'Khi cả nhóm cùng đoán một vòng đấu, thử để mỗi người ghi thêm trận mà mình phân vân nhất. Đến cuối tuần, mở lại lời đoán trước khi xem điểm. Bạn sẽ có chuyện để bàn ngay cả khi mọi người chọn cùng một đội. Mục này dành cho các trò đoán bóng đá giữa bạn bè, không cần góp tiền.',
    );
    foreach ($copy as $slug => $description) {
        $term = get_term_by('slug', $slug, 'category');
        if ($term && trim($term->description) === '' && !get_term_meta($term->term_id, '_s132_intro_added', true)) {
            $result = wp_update_term($term->term_id, 'category', array('description' => $description));
            if (!is_wp_error($result)) update_term_meta($term->term_id, '_s132_intro_added', 1);
        }
    }
});
