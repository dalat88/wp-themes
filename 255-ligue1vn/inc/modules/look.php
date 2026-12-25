<?php
defined('ABSPATH') || exit;

function s267_doily(array $t, int $size = 64): string
{
    return '<span class="s267-doily"><svg viewBox="0 0 120 120" aria-hidden="true"><circle class="s267-doily-edge" cx="60" cy="60" r="51"/><circle class="s267-doily-face" cx="60" cy="60" r="51"/><circle class="s267-doily-hole" cx="60" cy="60" r="45"/></svg>' . s267_logo($t, $size) . '</span>';
}

function s267_tag(string $big, string $small = '', string $class = ''): string
{
    return '<span class="s267-labeltag' . ($class !== '' ? ' ' . $class : '') . '"><b>' . esc_html($big) . '</b>' . ($small !== '' ? '<small>' . esc_html($small) . '</small>' : '') . '</span>';
}

function s267_event_tag(array $e): string
{
    $score = s267_event_score($e, '-');
    if ($score !== '-') {
        return s267_tag($score, $e['state'] === 'live' ? $e['label'] : s267_time('d/m', $e['ts']), $e['state'] === 'live' ? 's267-labeltag-hot' : 's267-labeltag-done');
    }
    return $e['state'] === 'ns' ? s267_tag(s267_time('H:i', $e['ts']), s267_time('d/m', $e['ts'])) : s267_tag('?', $e['label']);
}

function s267_ui_event(array $e): string
{
    $side = fn (array $t) => '<span class="s267-order-team' . ($t['win'] ? ' s267-order-won' : '') . '">' . s267_logo($t, 26) . '<span>' . esc_html($t['name']) . '</span></span>';
    return s267_event_open($e, 's267-order') . $side($e['home']) . s267_event_tag($e) . $side($e['away']) . s267_event_close($e);
}

function s267_box(array $e): string
{
    $side = fn (array $t) => '<span class="s267-crate-team">' . s267_logo($t, 34) . '<span>' . esc_html($t['name']) . '</span></span>';
    return s267_event_open($e, 's267-crate') . '<svg class="s267-bow" width="92" height="40" viewBox="0 0 92 40" aria-hidden="true"><path d="M40 26L22 40M52 26L70 40"/><path d="M44 24C30 2 8 2 6 14s22 16 38 10zM48 24C62 2 84 2 86 14s-22 16-38 10z"/><rect x="38" y="15" width="16" height="17" rx="5"/></svg><span class="s267-crate-label">' . $side($e['home']) . s267_event_tag($e) . $side($e['away']) . '</span>' . s267_event_close($e);
}

function s267_ui_post(array $p): string
{
    return '<article class="s267-recipe-card"><h3><a href="' . esc_url($p['url']) . '">' . esc_html($p['title']) . '</a></h3><p>' . esc_html($p['lead']) . '</p><time datetime="' . esc_attr(s267_time('c', $p['ts'])) . '">Ra lò ngày ' . esc_html(s267_time('d/m/Y', $p['ts'])) . '</time></article>';
}

function s267_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s267-folio-head s267-lid"><div class="s267-lid-card">' . s267_crumbs() . '<h1 class="s267-folio-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s267-folio-lead">' . esc_html($lead) . '</p>' : '') . $side . '</div></header>';
}

function s267_by_day(array $events, bool $back = false): string
{
    $html = '';
    foreach (s267_event_days($events, $back) as $day => $items) {
        $html .= '<section class="s267-cluster" data-group><header class="s267-cluster-head"><h3 class="s267-cluster-name">' . esc_html(s267_day_label($day)) . '</h3><span class="s267-cluster-count">' . count($items) . ' trận</span></header><div class="s267-cluster-list">' . implode('', array_map('s267_ui_event', $items)) . '</div></section>';
    }
    return $html;
}

function s267_euro_end(array $rows): int
{
    return max(array(0, ...array_map(fn ($r) => $r['zone'][0] !== '' && (int) $r['rk'] <= count($rows) / 2 ? (int) $r['rk'] : 0, $rows)));
}

function s267_shelves(array $rows): array
{
    $out = array('Tầng trên: suất đi châu Âu' => array(), 'Tầng giữa: phần đông giải đấu' => array(), 'Tầng dưới: khu xuống hạng' => array());
    $names = array_keys($out);
    $half = count($rows) / 2;
    $high = s267_euro_end($rows);
    foreach ($rows as $r) {
        $low = $r['zone'][0] === 'down' || ((int) $r['rk'] > $half && $r['zone'][0] !== '');
        $out[$names[$low ? 2 : ((int) $r['rk'] <= $high ? 0 : 1)]][] = $r;
    }
    return array_filter($out);
}

function s267_pastry(array $r): string
{
    $inner = s267_doily($r['team'], 52) . '<span class="s267-pastry-name">' . esc_html($r['team']['name']) . '</span>' . s267_tag((string) (int) $r['pts'], 'hạng ' . (int) $r['rk']);
    return '<li>' . ($r['team']['url'] !== '' ? '<a href="' . esc_url($r['team']['url']) . '">' . $inner . '</a>' : '<div>' . $inner . '</div>') . '</li>';
}

function s267_rank_table(array $group, int $league, int $max = 0, bool $wide = true): string
{
    $rows = '';
    $zone = null;
    $span = $wide ? 10 : 5;
    $high = s267_euro_end($group['rows']);
    foreach ($max ? array_slice($group['rows'], 0, $max) : $group['rows'] as $r) {
        $gd = (int) $r['gd'];
        $name = $r['zone'][1] !== '' ? $r['zone'][1] : ((int) $r['rk'] < $high ? 'Suất vòng loại cúp châu Âu' : 'Giữa bảng');
        if ($name !== $zone) {
            $zone = $name;
            $rows .= '<tr class="s267-shelf-bar"><th scope="rowgroup" colspan="' . $span . '">' . esc_html($zone) . '</th></tr>';
        }
        $rows .= '<tr><td class="s267-rank-no">' . (int) $r['rk'] . '</td><th scope="row">' . s267_who($r['team'], 26) . '</th><td>' . (int) $r['pl'] . '</td>'
            . ($wide ? '<td class="s267-large">' . (int) $r['w'] . '</td><td class="s267-large">' . (int) $r['d'] . '</td><td class="s267-large">' . (int) $r['l'] . '</td><td class="s267-large">' . (int) $r['gf'] . ':' . (int) $r['ga'] . '</td>' : '')
            . '<td>' . ($gd > 0 ? '+' : '') . $gd . '</td>' . ($wide ? '<td class="s267-large">' . s267_form_marks($r['form']) . '</td>' : '') . '<td class="s267-rank-points">' . s267_tag((string) (int) $r['pts']) . '</td></tr>';
    }
    return '<div class="s267-slider s267-vitrine"><table class="s267-rank">' . (preg_match('/^(?:Bảng|Hạng|Miền|Khu vực|Các đội) /u', $group['name']) ? '<caption>' . esc_html($group['name']) . '</caption>' : '') . '<thead><tr><th scope="col">Hạng</th><th scope="col">Đội</th><th scope="col">Trận</th>'
        . ($wide ? '<th scope="col" class="s267-large">Thắng</th><th scope="col" class="s267-large">Hoà</th><th scope="col" class="s267-large">Thua</th><th scope="col" class="s267-large">Bàn</th>' : '')
        . '<th scope="col"><abbr title="Hiệu số">HS</abbr></th>' . ($wide ? '<th scope="col" class="s267-large">Phong độ</th>' : '') . '<th scope="col">Điểm</th></tr></thead><tbody>' . $rows . '</tbody></table></div>';
}

function s267_rank_keys(array $group): string
{
    return '';
}

function s267_tart(array $n): string
{
    $html = '';
    $from = -90.0;
    foreach (array('home', 'draw', 'away') as $key) {
        $turn = 360 * $n[$key] / $n['done'];
        $mid = deg2rad($from + $turn / 2);
        $x = 150 + 7 * cos($mid);
        $y = 150 + 7 * sin($mid);
        $at = fn (float $r, float $a) => round($x + $r * cos(deg2rad($a)), 1) . ' ' . round($y + $r * sin(deg2rad($a)), 1);
        $wide = $turn > 180 ? 1 : 0;
        $html .= '<path class="s267-tart-crust" d="M' . $at(128, $from + 1) . 'A128 128 0 ' . $wide . ' 1 ' . $at(128, $from + $turn - 1) . '"/><path class="s267-tart-' . $key . '" d="M' . round($x, 1) . ' ' . round($y, 1) . 'L' . $at(124, $from) . 'A124 124 0 ' . $wide . ' 1 ' . $at(124, $from + $turn) . 'z"/><text x="' . round($x + 74 * cos($mid), 1) . '" y="' . round($y + 74 * sin($mid) + 9, 1) . '">' . round(100 * $n[$key] / $n['done']) . '%</text>';
        $from += $turn;
    }
    return '<svg class="s267-tart" viewBox="0 0 300 300" aria-hidden="true">' . $html . '</svg>';
}

function s267_macarons(array $p): string
{
    $goals = min(16, (int) $p['goals']);
    $html = '';
    for ($i = 0; $i < $goals; $i++) {
        $y = $goals * 20 - 18 - $i * 20;
        $html .= '<g class="s267-macaron-' . ($i % 3) . '"><rect x="2" y="' . $y . '" width="56" height="8" rx="7"/><rect x="2" y="' . ($y + 10) . '" width="56" height="8" rx="4"/></g><path d="M6 ' . ($y + 9) . 'h48"/>';
    }
    return '<li><svg class="s267-macarons" width="60" height="' . $goals * 20 . '" viewBox="0 0 60 ' . $goals * 20 . '" aria-hidden="true">' . $html . '</svg><b>' . (int) $p['goals'] . ' bàn</b><span>' . esc_html($p['name']) . '</span><small>' . esc_html($p['club']['name']) . '</small></li>';
}

function s267_match_head(array $m): string
{
    $e = $m['event'];
    $cake = fn (array $t) => '<div class="s267-stand">' . s267_doily($t, 84) . '<svg class="s267-stand-leg" viewBox="0 0 200 60" aria-hidden="true"><path d="M2 0h196q0 10-20 10H118q-8 0-8 10v18q0 12 34 16v6H56v-6q34-4 34-16V20q0-10-8-10H22Q2 10 2 0z"/></svg><h2>' . ($t['url'] !== '' ? '<a href="' . esc_url($t['url']) . '">' . esc_html($t['name']) . '</a>' : esc_html($t['name'])) . '</h2></div>';
    $words = array_filter(array($e['league']['name'], $e['round'], $e['venue'] !== '' ? 'Sân ' . $e['venue'] : '', $m['referee'] !== '' ? 'Trọng tài ' . $m['referee'] : '', $e['note']));
    return '<div class="s267-tasting s267-is-' . esc_attr($e['state']) . '">' . $cake($e['home']) . '<div class="s267-tasting-mid"><span>' . esc_html($e['state'] === 'ns' ? s267_day_label(s267_time('Y-m-d', $e['ts'])) : $e['label']) . '</span><strong>' . esc_html($e['state'] === 'ns' ? s267_time('H:i', $e['ts']) : s267_event_score($e, '-')) . '</strong>' . ($e['state'] === 'ns' ? '' : '<span>' . s267_time('H:i d/m/Y', $e['ts']) . '</span>') . '</div>' . $cake($e['away']) . '<ul><li>' . implode('</li><li>', array_map('esc_html', $words)) . '</li></ul></div>';
}
