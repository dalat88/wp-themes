<?php
defined('ABSPATH') || exit;

function s264_ui_event(array $e): string
{
    $line = fn (array $t) => '<span class="s264-turn-team' . ($t['win'] ? ' s264-turn-won' : '') . '">' . s264_logo($t, 24) . '<span>' . esc_html($t['name']) . '</span><b>' . esc_html((string) $t['score']) . '</b></span>';
    $big = $e['state'] === 'ns' ? s264_time('H:i', $e['ts']) : ($e['state'] === 'live' ? $e['label'] : s264_time('d/m', $e['ts']));
    $small = $e['state'] === 'ns' ? s264_time('d/m', $e['ts']) : ($e['state'] === 'live' ? 'đang đá' : ($e['label'] === 'Kết thúc' ? 'xong' : $e['label']));
    return s264_event_open($e, 's264-turn') . '<span class="s264-turn-sun"><b>' . esc_html($big) . '</b><small>' . esc_html($small) . '</small></span><span class="s264-turn-pair">' . $line($e['home']) . $line($e['away']) . '</span>' . s264_event_close($e);
}

function s264_ui_post(array $p): string
{
    return '<article class="s264-leaflet"><time datetime="' . esc_attr(s264_time('c', $p['ts'])) . '"><b>' . s264_time('d', $p['ts']) . '</b> tháng ' . s264_time('n', $p['ts']) . '</time><h3><a href="' . esc_url($p['url']) . '">' . esc_html($p['title']) . '</a></h3></article>';
}

function s264_page_head(string $title, string $lead = '', string $side = ''): string
{
    $rays = '';
    foreach (range(0, 11) as $i) {
        $rays .= '<path d="M200 200L190 -70H210z" transform="rotate(' . (-88 + $i * 16) . ' 200 200)"/>';
    }
    return '<header class="s264-canvas-head s264-sunrise"><div>' . s264_crumbs() . '<h1 class="s264-canvas-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s264-canvas-lead">' . esc_html($lead) . '</p>' : '') . $side . '</div><svg viewBox="0 0 400 200" aria-hidden="true"><g>' . $rays . '</g><circle cx="200" cy="200" r="96"/></svg></header>';
}

function s264_rib_point(float $deg, float $radius): string
{
    return round(700 - $radius * cos(deg2rad($deg)), 1) . ' ' . round(720 - $radius * sin(deg2rad($deg)), 1);
}

function s264_abanico(array $rows): string
{
    $points = array_map('intval', array_column($rows, 'pts'));
    $low = min($points);
    $span = max(1, max($points) - $low);
    $step = 176 / count($rows);
    $html = '';
    foreach ($rows as $i => $r) {
        $a = 2 + $i * $step + 0.35;
        $b = 2 + ($i + 1) * $step - 0.35;
        $mid = ($a + $b) / 2;
        $end = 452 + 205 * ((int) $r['pts'] - $low) / $span;
        $left = $mid < 90;
        $text = fn (float $radius, string $class, string $say, string $anchor) => '<text class="' . $class . '" text-anchor="' . $anchor . '" dominant-baseline="central" transform="translate(' . s264_rib_point($mid, $radius) . ') rotate(' . round($left ? $mid : $mid - 180, 2) . ')">' . esc_html($say) . '</text>';
        $body = '<title>' . esc_html($r['team']['name'] . ', hạng ' . (int) $r['rk'] . ', ' . (int) $r['pts'] . ' điểm') . '</title><path d="M' . s264_rib_point($a, 232) . 'L' . s264_rib_point($a, $end) . 'A' . round($end) . ' ' . round($end) . ' 0 0 1 ' . s264_rib_point($b, $end) . 'L' . s264_rib_point($b, 232) . 'z"/>'
            . $text(246, 's264-rib-rank', (string) (int) $r['rk'], $left ? 'end' : 'start') . $text(274, 's264-rib-name', $r['team']['name'], $left ? 'end' : 'start') . $text($end + 20, 's264-rib-points', (string) (int) $r['pts'], 'middle');
        $class = 's264-rib s264-rib-' . ($r['zone'][0] !== '' ? $r['zone'][0] : 'plain');
        $html .= $r['team']['url'] !== '' ? '<a class="' . $class . '" href="' . esc_url($r['team']['url']) . '">' . $body . '</a>' : '<g class="' . $class . '">' . $body . '</g>';
    }
    return '<svg class="s264-abanico" viewBox="0 0 1400 724" role="group" aria-label="Quạt xếp hạng, mỗi nan là một đội">' . $html . '</svg>';
}

function s264_rank_table(array $group, int $league, int $max = 0, bool $wide = true): string
{
    $rows = '';
    $all = max(2, count($group['rows']));
    foreach ($max ? array_slice($group['rows'], 0, $max) : $group['rows'] as $i => $r) {
        $gd = (int) $r['gd'];
        $rows .= '<tr' . ($r['zone'][0] !== '' ? ' class="s264-zone-' . $r['zone'][0] . '"' : '') . '><td class="s264-rank-no"><svg viewBox="0 0 64 40" aria-hidden="true"><path d="M32 20L25 -24H39z" transform="rotate(' . round(-90 + 180 * $i / ($all - 1), 1) . ' 32 20)"/><circle cx="32" cy="20" r="12"/></svg><b>' . (int) $r['rk'] . '</b></td><th scope="row">' . s264_who($r['team'], 24) . '</th><td class="s264-rank-points">' . (int) $r['pts'] . '</td><td>' . (int) $r['pl'] . '</td>'
            . ($wide ? '<td class="s264-large">' . (int) $r['w'] . '</td><td class="s264-large">' . (int) $r['d'] . '</td><td class="s264-large">' . (int) $r['l'] . '</td><td class="s264-large">' . (int) $r['gf'] . ':' . (int) $r['ga'] . '</td>' : '')
            . '<td>' . ($gd > 0 ? '+' : '') . $gd . '</td>' . ($wide ? '<td class="s264-large">' . s264_form_marks($r['form']) . '</td>' : '') . '</tr>';
    }
    return '<div class="s264-scroller"><table class="s264-rank">' . (preg_match('/^(?:Bảng|Hạng|Miền|Khu vực|Các đội) /u', $group['name']) ? '<caption>' . esc_html($group['name']) . '</caption>' : '') . '<thead><tr><th scope="col"><span class="s264-sr">Thứ hạng</span></th><th scope="col">Đội</th><th scope="col">Điểm</th><th scope="col">Trận</th>'
        . ($wide ? '<th scope="col" class="s264-large">Thắng</th><th scope="col" class="s264-large">Hoà</th><th scope="col" class="s264-large">Thua</th><th scope="col" class="s264-large">Bàn</th>' : '')
        . '<th scope="col"><abbr title="Hiệu số">HS</abbr></th>' . ($wide ? '<th scope="col" class="s264-large">5 trận cuối</th>' : '') . '</tr></thead><tbody>' . $rows . '</tbody></table></div>';
}

function s264_share_fan(array $n): string
{
    $from = 0;
    $html = '';
    foreach (array('home' => 'Chủ nhà thắng', 'draw' => 'Hoà', 'away' => 'Khách thắng') as $key => $name) {
        $to = $from + 180 * $n[$key] / $n['done'];
        $at = fn (float $deg, int $radius) => round(200 - $radius * cos(deg2rad($deg)), 1) . ' ' . round(196 - $radius * sin(deg2rad($deg)), 1);
        $html .= '<path class="s264-share-' . $key . '" d="M' . $at($from, 70) . 'L' . $at($from, 190) . 'A190 190 0 0 1 ' . $at($to, 190) . 'L' . $at($to, 70) . 'A70 70 0 0 0 ' . $at($from, 70) . 'z"/><text text-anchor="middle" transform="translate(' . $at(($from + $to) / 2, 130) . ')" dy="8">' . round(100 * $n[$key] / $n['done']) . '%</text>';
        $from = $to;
    }
    return '<svg class="s264-share" viewBox="0 0 400 200" role="img" aria-label="Chủ nhà thắng, hoà, khách thắng">' . $html . '</svg>';
}

function s264_match_head(array $m): string
{
    $e = $m['event'];
    $side = fn (array $t, string $k) => '<div class="s264-arena-' . $k . '">' . s264_logo($t, 92) . '<h2>' . ($t['url'] !== '' ? '<a href="' . esc_url($t['url']) . '">' . esc_html($t['name']) . '</a>' : esc_html($t['name'])) . '</h2></div>';
    $meta = array_filter(array($e['league']['name'] . ', ' . s264_small_first($e['round']), s264_time('H:i d/m/Y', $e['ts']), $e['venue'], $m['referee'] !== '' ? 'Trọng tài ' . $m['referee'] : ''));
    return '<div class="s264-arena s264-is-' . esc_attr($e['state']) . '">' . $side($e['home'], 'home') . $side($e['away'], 'away') . '<div class="s264-arena-sun"><span>' . esc_html($e['state'] === 'ns' ? s264_weekday(s264_time('Y-m-d', $e['ts'])) . ' ' . s264_time('d/m', $e['ts']) : $e['label']) . '</span><strong>' . esc_html($e['state'] === 'ns' ? s264_time('H:i', $e['ts']) : s264_event_score($e, '-')) . '</strong>' . ($e['note'] !== '' ? '<small>' . esc_html($e['note']) . '</small>' : '') . '</div><p>' . esc_html(implode(' / ', $meta)) . '</p></div>';
}
