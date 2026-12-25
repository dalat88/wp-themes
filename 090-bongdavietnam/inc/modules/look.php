<?php
defined('ABSPATH') || exit;

const S291_VIET_LAND = array(array(102.15, 22.4), array(102.5, 22.75), array(102.95, 22.45), array(103.35, 22.75), array(103.95, 22.5), array(104.3, 22.8), array(104.85, 22.95), array(105.32, 23.39), array(105.9, 22.95), array(106.5, 22.95), array(106.75, 22.75), array(106.58, 22.35), array(106.7, 22), array(107.2, 21.7), array(107.97, 21.5), array(107.4, 21.2), array(107, 20.92), array(106.75, 20.65), array(106.57, 20.25), array(106, 19.92), array(105.8, 19.5), array(105.63, 18.95), array(105.85, 18.5), array(106.43, 18.05), array(106.5, 17.65), array(107.1, 17), array(107.7, 16.45), array(108.2, 16.15), array(108.4, 15.8), array(108.88, 15.3), array(109.08, 14.6), array(109.25, 13.8), array(109.3, 13), array(109.42, 12.65), array(109.2, 12.1), array(109.2, 11.65), array(108.95, 11.3), array(108.2, 10.85), array(107.6, 10.5), array(107.05, 10.38), array(106.75, 10.1), array(106.65, 9.7), array(106.25, 9.4), array(105.8, 9.2), array(105.3, 8.85), array(104.75, 8.58), array(104.83, 9.4), array(105.08, 9.9), array(104.75, 10.15), array(104.45, 10.4), array(105.05, 10.92), array(105.75, 10.98), array(106.15, 11.05), array(105.85, 11.55), array(106.4, 11.7), array(106.8, 12.05), array(107.45, 12.3), array(107.58, 13), array(107.45, 13.8), array(107.55, 14.6), array(107.6, 15.2), array(107.3, 15.7), array(107.35, 16.1), array(106.7, 16.5), array(106.4, 17), array(106.1, 17.4), array(105.65, 17.8), array(105.15, 18.3), array(104.5, 18.7), array(103.95, 19.3), array(104.5, 19.65), array(104.95, 19.95), array(104.55, 20.5), array(103.75, 20.75), array(103.1, 20.9), array(102.95, 21.6), array(102.65, 21.7), array(102.85, 22.1));
const S291_VIET_SEA = array('Hoàng Sa' => array(array(111.2, 15.78), array(111.62, 16.53), array(111.73, 16.45), array(112.02, 16.67), array(112.34, 16.83), array(112.73, 16.67), array(112.28, 16.95)), 'Trường Sa' => array(array(112.1, 8.65), array(113.0, 7.9), array(113.7, 8.97), array(112.9, 9.55), array(113.35, 8.85), array(114.32, 9.88), array(114.37, 10.18), array(114.28, 10.72), array(114.33, 11.43), array(113.65, 10.35)));
const S291_VIET_HOME = array(
    3670 => array(21.03, 105.85, 'Hà Nội', 'bac'), 3681 => array(21.03, 105.85, 'Hà Nội', 'bac'), 16400 => array(21.03, 105.85, 'Hà Nội', 'bac'), 3671 => array(20.86, 106.68, 'Hải Phòng', 'bac'), 3674 => array(20.43, 106.17, 'Nam Định', 'bac'), 9167 => array(20.25, 105.97, 'Ninh Bình', 'bac'), 26601 => array(21.18, 106.07, 'Bắc Ninh', 'bac'),
    28214 => array(20.65, 106.05, 'Hưng Yên', 'bac'), 9166 => array(20.94, 105.98, 'Hưng Yên', 'bac'), 28216 => array(21.59, 105.84, 'Thái Nguyên', 'bac'), 26745 => array(21.32, 105.4, 'Phú Thọ', 'bac'), 3679 => array(21.01, 107.29, 'Quảng Ninh', 'bac'),
    3680 => array(19.81, 105.78, 'Thanh Hoá', 'trung'), 3678 => array(18.68, 105.68, 'Vinh', 'trung'), 11134 => array(18.34, 105.9, 'Hà Tĩnh', 'trung'), 9162 => array(16.46, 107.59, 'Huế', 'trung'), 3669 => array(16.05, 108.2, 'Đà Nẵng', 'trung'), 9160 => array(13.78, 109.2, 'Quy Nhơn', 'trung'), 3677 => array(12.24, 109.17, 'Nha Trang', 'trung'), 3673 => array(13.98, 108, 'Pleiku', 'trung'), 28215 => array(11.94, 108.44, 'Đà Lạt', 'trung'),
    9161 => array(11.53, 106.9, 'Đồng Xoài', 'nam'), 3668 => array(10.98, 106.66, 'Thủ Dầu Một', 'nam'), 3672 => array(10.78, 106.7, 'TP. Hồ Chí Minh', 'nam'), 26603 => array(10.78, 106.7, 'TP. Hồ Chí Minh', 'nam'), 9165 => array(10.53, 106.41, 'Tân An', 'nam'), 9164 => array(10.46, 105.63, 'Cao Lãnh', 'nam'),
);
const S291_VIET_PARTS = array('bac' => 'Miền Bắc', 'trung' => 'Miền Trung và Tây Nguyên', 'nam' => 'Miền Nam');

function s291_viet_spot(float $lon, float $lat): array
{
    return array(round(($lon - 101.9) * 55, 1), round(($lat - 23.75) * -58, 1));
}

function s291_viet_far(array $e): string
{
    $a = S291_VIET_HOME[$e['home']['id']] ?? null;
    $b = S291_VIET_HOME[$e['away']['id']] ?? null;
    if (!$a || !$b) {
        return $e['round'];
    }
    $x = deg2rad($b[1] - $a[1]) * cos(deg2rad(($a[0] + $b[0]) / 2));
    $km = round(6371 * hypot($x, deg2rad($b[0] - $a[0])) / 5) * 5;
    return $km > 10 ? 'Hai đội cách nhau ' . s291_number($km) . ' km' : 'Hai đội cùng thành phố';
}

function s291_viet_labels(array $rows, string $key, bool $on): string
{
    $seen = array();
    foreach ($rows as $r) {
        $at = S291_VIET_HOME[$r['team']['id']] ?? null;
        if ($at) {
            $seen[] = array('row' => $r, 'at' => $at);
        }
    }
    usort($seen, fn ($a, $b) => array(-$a['at'][0], -$a['at'][1]) <=> array(-$b['at'][0], -$b['at'][1]));
    $north = count(array_filter($seen, fn ($s) => $s['at'][0] > 17.5));
    $slot = $north > 8 ? 34 : 38;
    $last = 42 - $slot;
    $html = '';
    foreach ($seen as $s) {
        [$lat, $lon] = $s['at'];
        [$x, $y] = s291_viet_spot($lon, $lat);
        $ty = max($last + $slot, $lat > 17.5 ? 0 : $y + ($lat > 15.5 ? 60 : 0));
        $last = $ty;
        $tx = $lat > 17.5 ? 368 : ($lat > 15.5 ? 420 : ($lat > 11.2 ? 440 : 400));
        $team = $s['row']['team'];
        $body = '<path class="s291-viet-lead" d="M' . $x . ' ' . $y . 'L' . ($tx - 48) . ' ' . $ty . 'H' . ($tx - 16) . '"/><circle class="s291-viet-pin" cx="' . $x . '" cy="' . $y . '" r="6.500"/><circle class="s291-viet-no" cx="' . $tx . '" cy="' . $ty . '" r="16"/><text class="s291-viet-rank" x="' . $tx . '" y="' . ($ty + 6) . '">' . (int) $s['row']['rk'] . '</text><text class="s291-viet-name" x="' . ($tx + 24) . '" y="' . ($ty + 7) . '">' . esc_html($team['name']) . ' <tspan>' . (int) $s['row']['pts'] . 'đ</tspan></text>';
        $html .= $team['url'] !== '' ? '<a href="' . esc_url($team['url']) . '">' . $body . '</a>' : '<g>' . $body . '</g>';
    }
    return '<g class="s291-viet-layer' . ($on ? ' s291-viet-on' : '') . '" data-viet="' . esc_attr($key) . '">' . $html . '</g>';
}

function s291_viet_map(array $layers): string
{
    $line = '';
    $spots = array_map(fn ($p) => s291_viet_spot($p[0], $p[1]), S291_VIET_LAND);
    foreach ($spots as $i => [$x, $y]) {
        [$nx, $ny] = $spots[($i + 1) % count($spots)];
        $line .= ($i ? 'Q' . $x . ' ' . $y . ' ' : 'M') . round(($x + $nx) / 2, 1) . ' ' . round(($y + $ny) / 2, 1);
    }
    [$x, $y] = $spots[0];
    $line .= 'Q' . $x . ' ' . $y . ' ' . round(($x + $spots[1][0]) / 2, 1) . ' ' . round(($y + $spots[1][1]) / 2, 1);
    $sea = '';
    foreach (S291_VIET_SEA as $name => $dots) {
        foreach ($dots as [$lon, $lat]) {
            [$x, $y] = s291_viet_spot($lon, $lat);
            $sea .= '<circle cx="' . $x . '" cy="' . $y . '" r="4.500"/>';
        }
        [$x, $y] = $name === 'Hoàng Sa' ? array(606, 474) : array(612, 955);
        $sea .= '<text x="' . $x . '" y="' . $y . '">Quần đảo ' . $name . '</text>';
    }
    $html = '';
    foreach ($layers as $key => $rows) {
        $html .= s291_viet_labels($rows, (string) $key, $html === '');
    }
    return '<svg class="s291-viet" viewBox="0 0 720 985" role="img" aria-label="Bản đồ Việt Nam giản lược với vị trí các đội bóng, quần đảo Hoàng Sa và quần đảo Trường Sa"><path class="s291-viet-land" d="' . $line . 'Z"/><g class="s291-viet-sea"><circle cx="112" cy="783" r="8"/><circle cx="259" cy="872" r="4.500"/>' . $sea . '</g>' . $html . '</svg>';
}

function s291_stone(array $e): string
{
    $side = fn (array $t) => '<span class="s291-stone-team' . ($t['win'] ? ' s291-stone-won' : '') . '">' . s291_logo($t, 24) . '<span>' . esc_html($t['name']) . '</span>' . ($t['score'] !== '' ? '<b>' . esc_html((string) $t['score']) . '</b>' : '') . '</span>';
    $day = s291_time('Y-m-d', $e['ts']);
    return s291_event_open($e, 's291-stone') . '<span class="s291-stone-cap"><time datetime="' . esc_attr(s291_time('c', $e['ts'])) . '">' . esc_html($e['state'] === 'live' ? $e['label'] : s291_time('H:i', $e['ts'])) . '</time><small>' . esc_html(s291_day_label($day)) . '</small></span><span class="s291-stone-body">' . $side($e['home']) . $side($e['away']) . '<small>' . esc_html(s291_viet_far($e)) . '</small></span>' . s291_event_close($e);
}

function s291_ui_event(array $e): string
{
    $side = fn (array $t, string $at) => '<span class="s291-leg-team s291-leg-' . $at . ($t['win'] ? ' s291-leg-won' : '') . '">' . s291_logo($t, 24) . '<span>' . esc_html($t['name']) . '</span></span>';
    $big = $e['state'] === 'live' || $e['state'] === 'ft' ? s291_event_score($e, '-') : s291_time('H:i', $e['ts']);
    $note = abs($e['ts'] - time()) > 9 * DAY_IN_SECONDS ? s291_time('d/m/Y', $e['ts']) : ($e['state'] === 'ns' ? $e['round'] : $e['label']);
    return s291_event_open($e, 's291-leg') . $side($e['home'], 'home') . '<span class="s291-leg-post"><b>' . esc_html($big) . '</b></span>' . $side($e['away'], 'away') . '<small class="s291-leg-note">' . esc_html($note !== '' ? $note : $e['league']['name']) . '</small>' . s291_event_close($e);
}

function s291_ui_post(array $p): string
{
    return '<article class="s291-remark"><p>' . esc_html($p['cat']) . ' <time datetime="' . esc_attr(s291_time('c', $p['ts'])) . '">' . s291_time('d/m/Y', $p['ts']) . '</time></p><h3><a href="' . esc_url($p['url']) . '">' . esc_html($p['title']) . '</a></h3></article>';
}

function s291_page_head(string $title, string $lead = '', string $side = ''): string
{
    return s291_crumbs() . '<header class="s291-sheetpage-head"><h1 class="s291-sheetpage-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s291-sheetpage-lead">' . esc_html($lead) . '</p>' : '') . $side . '</header>';
}

function s291_region(string $key, array $rows, array $season): string
{
    $ids = array();
    foreach ($rows as $r) {
        if ((S291_VIET_HOME[$r['team']['id']][3] ?? '') === $key) {
            $ids[] = $r['team']['id'];
        }
    }
    $mine = array_values(array_filter($season['items'], fn ($e) => in_array($e['home']['id'], $ids, true)));
    $next = array_slice(array_merge(s291_event_pick($mine, 'live'), s291_event_pick($mine, 'ns')), 0, 3);
    $done = array_slice(array_reverse(s291_event_pick($mine, 'ft')), 0, $next ? 2 : 5);
    $past = '';
    foreach ($done as $e) {
        $past .= '<li>' . s291_event_open($e, 's291-region-past') . '<span>' . esc_html($e['home']['name']) . ' <b>' . esc_html(s291_event_score($e, '-')) . '</b> ' . esc_html($e['away']['name']) . '</span><small>' . esc_html(s291_time('d/m', $e['ts'])) . '</small>' . s291_event_close($e) . '</li>';
    }
    return '<section class="s291-region"><header class="s291-region-sign"><h2>' . esc_html(S291_VIET_PARTS[$key]) . '</h2><p>' . ($ids ? count($ids) . ' đội V-League' : 'Mùa này không có đội V-League') . '</p></header>'
        . ($next ? '<div class="s291-region-stones">' . implode('', array_map('s291_stone', $next)) . '</div>' : '')
        . ($past !== '' ? '<ul class="s291-region-list">' . $past . '</ul>' : '')
        . (!$next && $past === '' && $season['items'] ? s291_state(s291_list(array(), $season), 'Các sân ở vùng này chưa có trận nào trong mùa.') : '') . '</section>';
}
