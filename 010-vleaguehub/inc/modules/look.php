<?php
defined('ABSPATH') || exit;

function s270_wires(): string
{
    $birds = '';
    foreach (array(array(402, 45), array(428, 47), array(1046, 41), array(1298, 49), array(1322, 49), array(1346, 48)) as [$x, $y]) {
        $birds .= '<path d="M' . $x . ' ' . $y . 'q-2-11 6-12 3-4 6 0l3 1-3 1q0 8-5 10l-2 6z"/>';
    }
    return '<svg class="s270-wires" viewBox="0 0 1680 92" preserveAspectRatio="xMidYMin slice" aria-hidden="true"><path class="s270-wires-line" d="M-40 4Q410 92 860 16Q1290 84 1720 10M-40 14Q410 76 860 24Q1290 74 1720 20M-40 24Q430 120 860 34Q1290 112 1720 34"/><path class="s270-wires-pole" d="M860 0V92M828 14h64M834 30h52"/><path class="s270-wires-box" d="M866 38h26v30h-26zM840 10h6v8h-6zM874 10h6v8h-6z"/><g class="s270-wires-bird">' . $birds . '</g></svg>';
}

function s270_house(array $r, int $i, int $top): string
{
    $h = 350 + (int) round(270 * max(0, (int) $r['pts']) / max(1, $top));
    $name = $r['team']['name'];
    $kind = $i % 3;
    $roof = array(
        '<path class="s270-house-tile" d="M-4 50 50 8l54 42z"/><path class="s270-house-edge" d="M50 8 12 50M50 8 32 50M50 8 68 50M50 8 88 50"/>',
        '<path class="s270-house-wall" d="M0 50V34h22q8-24 28-24t28 24h22v16z"/><circle class="s270-house-hole" cx="50" cy="32" r="8"/>',
        '<path class="s270-house-tank" d="M54 18h34v20H54zM58 38h4v12h-4zM80 38h4v12h-4z"/><path class="s270-house-edge" d="M20 50V12M10 18h20M13 25h14"/>',
    )[$kind];
    $win = '';
    for ($y = 66; $y < $h - 190; $y += 66) {
        $win .= '<path class="s270-house-shut" d="M8 ' . $y . 'h34v38H8z"/><path class="s270-house-dark" d="M18 ' . ($y + 4) . 'h14v34H18z"/><path class="s270-house-edge" d="M4 ' . ($y + 44) . 'h42M8 ' . ($y + 30) . 'v14M17 ' . ($y + 30) . 'v14M25 ' . ($y + 30) . 'v14M33 ' . ($y + 30) . 'v14M42 ' . ($y + 30) . 'v14M4 ' . ($y + 30) . 'h42"/>';
    }
    $sign = $h - 196;
    $size = min(27, round(($sign - 16) / max(6, mb_strlen($name)) * 1.75, 1));
    $inner = '<svg viewBox="-5 0 110 ' . $h . '" aria-hidden="true">' . $roof . '<path class="s270-house-wall" d="M0 50h100v' . ($h - 50) . 'H0z"/>' . $win
        . '<rect class="s270-house-sign" x="51" y="62" width="40" height="' . $sign . '" rx="3"/><text class="s270-house-name" transform="translate(' . round(71 - $size * .34, 1) . ' ' . (62 + $sign / 2) . ') rotate(90)" font-size="' . $size . '">' . esc_html($name) . '</text>'
        . '<rect class="s270-house-plate" x="8" y="' . ($h - 162) . '" width="36" height="28" rx="3"/><text class="s270-house-no" x="26" y="' . ($h - 141) . '">' . (int) $r['rk'] . '</text>'
        . '<path class="s270-house-door" d="M7 ' . ($h - 102) . 'h86v102H7z"/>' . ($r['team']['logo'] !== '' ? '<image href="' . esc_url($r['team']['logo']) . '" x="29" y="' . ($h - 94) . '" width="42" height="42"/>' : '') . '<text class="s270-house-points" x="50" y="' . ($h - 15) . '">' . (int) $r['pts'] . '</text>'
        . '<path class="s270-house-awning" d="M0 ' . ($h - 126) . 'h100l5 26H-5z"/><path class="s270-house-stripe" d="M14 ' . ($h - 126) . 'h14l-2 26H10zM43 ' . ($h - 126) . 'h14l1 26H42zM72 ' . ($h - 126) . 'h14l4 26H74z"/></svg><span class="s270-sr">Hạng ' . (int) $r['rk'] . ', ' . esc_html($name) . ', ' . (int) $r['pts'] . ' điểm</span>';
    return '<li class="s270-house s270-paint-' . ($i % 5) . '">' . ($r['team']['url'] !== '' ? '<a href="' . esc_url($r['team']['url']) . '">' . $inner . '</a>' : '<div>' . $inner . '</div>') . '</li>';
}

function s270_ui_event(array $e): string
{
    $score = s270_event_score($e, '-');
    $side = fn (array $t, string $where) => '<span class="s270-front-' . $where . ($t['win'] ? ' s270-front-won' : '') . '">' . s270_logo($t, 30) . '<span>' . esc_html($t['name']) . '</span></span>';
    $small = $score !== '-' && $e['state'] !== 'live' ? s270_time('d/m', $e['ts']) : ($e['state'] === 'ns' ? s270_time('d/m', $e['ts']) : ($e['state'] === 'unk' ? 'chờ tỷ số' : $e['label']));
    return s270_event_open($e, 's270-front s270-is-' . $e['state']) . $side($e['home'], 'left') . '<span class="s270-front-road"><b>' . esc_html($score !== '-' ? $score : ($e['state'] === 'ns' ? s270_time('H:i', $e['ts']) : '?')) . '</b><time datetime="' . esc_attr(s270_time('c', $e['ts'])) . '">' . esc_html($small) . '</time></span>' . $side($e['away'], 'right') . s270_event_close($e);
}

function s270_ui_post(array $p): string
{
    return '<article class="s270-handbill"><h3><a href="' . esc_url($p['url']) . '">' . esc_html($p['title']) . '</a></h3><p>' . esc_html($p['lead']) . '</p><time datetime="' . esc_attr(s270_time('c', $p['ts'])) . '">' . esc_html(s270_weekday(s270_time('Y-m-d', $p['ts'])) . ', ' . s270_time('d/m/Y', $p['ts'])) . '</time></article>';
}

function s270_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s270-leaf-head s270-signboard">' . s270_crumbs() . '<h1 class="s270-leaf-title"><span>' . esc_html($title) . '</span></h1>' . ($lead !== '' ? '<p class="s270-leaf-lead">' . esc_html($lead) . '</p>' : '') . $side . '</header>';
}

function s270_by_day(array $events): string
{
    $html = '';
    foreach (s270_event_days($events) as $day => $items) {
        $html .= '<section class="s270-family" data-group><header class="s270-family-head"><h3 class="s270-family-name">' . esc_html(s270_day_label($day)) . '</h3><span class="s270-family-count">' . count($items) . ' trận</span></header><div class="s270-family-list">' . implode('', array_map('s270_ui_event', $items)) . '</div></section>';
    }
    return $html;
}

function s270_rank_table(array $group, int $league, int $max = 0, bool $wide = true): string
{
    $rows = '';
    foreach ($max ? array_slice($group['rows'], 0, $max) : $group['rows'] as $r) {
        $gd = (int) $r['gd'];
        $rows .= '<tr class="' . esc_attr($r['zone'][0]) . '"><td class="s270-rank-no"><span>' . (int) $r['rk'] . '</span></td><th scope="row">' . s270_who($r['team'], 26) . '</th><td>' . (int) $r['pl'] . '</td>'
            . ($wide ? '<td class="s270-fullrow">' . (int) $r['w'] . '</td><td class="s270-fullrow">' . (int) $r['d'] . '</td><td class="s270-fullrow">' . (int) $r['l'] . '</td><td class="s270-fullrow">' . (int) $r['gf'] . ':' . (int) $r['ga'] . '</td>' : '')
            . '<td>' . ($gd > 0 ? '+' : '') . $gd . '</td>' . ($wide ? '<td class="s270-fullrow">' . s270_form_marks($r['form']) . '</td>' : '') . '<td class="s270-rank-points">' . (int) $r['pts'] . '</td></tr>';
    }
    return '<div class="s270-swipe s270-ledger"><table class="s270-rank">' . (preg_match('/^(?:Bảng|Hạng|Miền|Khu vực|Các đội) /u', $group['name']) ? '<caption>' . esc_html($group['name']) . '</caption>' : '') . '<thead><tr><th scope="col">Số nhà</th><th scope="col">Đội</th><th scope="col">Trận</th>'
        . ($wide ? '<th scope="col" class="s270-fullrow">Thắng</th><th scope="col" class="s270-fullrow">Hoà</th><th scope="col" class="s270-fullrow">Thua</th><th scope="col" class="s270-fullrow">Bàn</th>' : '')
        . '<th scope="col"><abbr title="Hiệu số">HS</abbr></th>' . ($wide ? '<th scope="col" class="s270-fullrow">Phong độ</th>' : '') . '<th scope="col">Điểm</th></tr></thead><tbody>' . $rows . '</tbody></table></div>';
}

function s270_lanterns(int $count): string
{
    $show = min(12, $count);
    $html = '';
    for ($i = 0; $i < $show; $i++) {
        $x = 15 + $i * 30;
        $html .= '<path class="s270-lantern-cord" d="M' . $x . ' 4v8M' . $x . ' 36v9"/><ellipse cx="' . $x . '" cy="24" rx="12" ry="11"/><path class="s270-lantern-cap" d="M' . ($x - 6) . ' 11h12v4h-12zM' . ($x - 6) . ' 33h12v4h-12z"/>';
    }
    return '<svg class="s270-lanterns" width="' . 30 * $show . '" height="46" viewBox="0 0 ' . 30 * $show . ' 46" aria-hidden="true"><path class="s270-lantern-cord" d="M0 4H' . 30 * $show . '"/>' . $html . '</svg>';
}

function s270_match_head(array $m): string
{
    $e = $m['event'];
    $shop = fn (array $t, string $where) => '<div class="s270-corner-' . $where . '"><span class="s270-corner-awning"></span>' . s270_logo($t, 96) . '<h2>' . ($t['url'] !== '' ? '<a href="' . esc_url($t['url']) . '">' . esc_html($t['name']) . '</a>' : esc_html($t['name'])) . '</h2></div>';
    $plates = '';
    foreach (array_filter(array($e['league']['name'], $e['round'], $e['venue'] !== '' ? 'Sân ' . $e['venue'] : '', $m['referee'] !== '' ? 'Trọng tài ' . $m['referee'] : '', $e['state'] === 'ns' ? '' : s270_time('H:i d/m/Y', $e['ts']), $e['note'])) as $text) {
        $plates .= '<li>' . esc_html($text) . '</li>';
    }
    return '<div class="s270-corner s270-is-' . esc_attr($e['state']) . '">' . $shop($e['home'], 'left') . '<div class="s270-corner-road"><span>' . esc_html($e['state'] === 'ns' ? s270_day_label(s270_time('Y-m-d', $e['ts'])) : $e['label']) . '</span><strong>' . esc_html($e['state'] === 'ns' ? s270_time('H:i', $e['ts']) : s270_event_score($e, '-')) . '</strong></div>' . $shop($e['away'], 'right') . '<ul>' . $plates . '</ul></div>';
}

// Prioritize the local typefaces used in the first viewport on this homepage.
add_action('wp_head', static function () {
    if (!is_front_page()) {
        return;
    }
    $fonts = array(
        'be-vietnam-pro-400-latin.woff2',
        'be-vietnam-pro-600-latin.woff2',
        'signika-latin.woff2',
        'be-vietnam-pro-800-latin.woff2',
        'signika-vietnamese.woff2',
        'be-vietnam-pro-400-vietnamese.woff2',
    );
    foreach ($fonts as $font) {
        $url = get_stylesheet_directory_uri() . '/assets/fonts/' . $font;
        echo '<link rel="preload" as="font" type="font/woff2" crossorigin href="' . esc_url($url) . '">' . "\n";
    }
}, 0);
