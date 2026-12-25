<?php
defined('ABSPATH') || exit;

function s236_ui_event(array $e): string
{
    $score = $e['home']['score'] !== '' && $e['away']['score'] !== '';
    $name = fn (array $t) => '<span class="s236-neg-team' . ($t['win'] ? ' s236-neg-won' : '') . '">' . s236_logo($t, 22) . '<span>' . esc_html($t['name']) . '</span><b>' . esc_html((string) $t['score']) . '</b></span>';
    $day = s236_weekday(s236_time('Y-m-d', $e['ts']), true) . ' ' . s236_time('d/m', $e['ts']);
    $mark = $e['state'] === 'ns' ? array(s236_time('H:i', $e['ts']), $day) : array($e['label'] === 'Kết thúc' ? 'Xong' : $e['label'], $e['state'] === 'ft' ? s236_time('d/m/y', $e['ts']) : $day);
    return s236_event_open($e, 's236-neg' . ($score ? '' : ' s236-neg-open')) . '<span class="s236-neg-mark"><b>' . esc_html($mark[0]) . '</b><small>' . esc_html($mark[1]) . '</small></span><span class="s236-neg-pair">' . $name($e['home']) . $name($e['away']) . '</span>' . s236_event_close($e);
}

function s236_ui_post(array $p): string
{
    return '<article class="s236-footnote"><time datetime="' . esc_attr(s236_time('c', $p['ts'])) . '">' . esc_html(s236_time('d.m.Y', $p['ts'])) . '</time><h3><a href="' . esc_url($p['url']) . '">' . esc_html($p['title']) . '</a></h3><p>' . esc_html($p['lead']) . '</p></article>';
}

function s236_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s236-canvas-head">' . s236_crumbs() . '<div class="s236-viewer"><h1 class="s236-canvas-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s236-canvas-lead">' . esc_html($lead) . '</p>' : '') . '</div>' . $side . '</header>';
}

function s236_bone(array $percent): string
{
    $x = 4;
    $html = '';
    foreach (array('home', 'draw', 'away') as $i => $side) {
        $w = 3.92 * $percent[$i];
        $a = $x + 3;
        $b = max($a + 8, $x + $w - 3);
        $r = min(8, ($b - $a) / 3);
        $html .= '<g class="s236-bone-' . $side . '"><circle cx="' . round($a + $r, 1) . '" cy="' . round(26 - $r * .7, 1) . '" r="' . round($r, 1) . '"/><circle cx="' . round($a + $r, 1) . '" cy="' . round(26 + $r * .7, 1) . '" r="' . round($r, 1) . '"/><circle cx="' . round($b - $r, 1) . '" cy="' . round(26 - $r * .7, 1) . '" r="' . round($r, 1) . '"/><circle cx="' . round($b - $r, 1) . '" cy="' . round(26 + $r * .7, 1) . '" r="' . round($r, 1) . '"/><rect x="' . round($a + $r * .6, 1) . '" y="20" width="' . round(max(1, $b - $a - $r * 1.2), 1) . '" height="12" rx="3"/></g>';
        $x += $w;
    }
    return '<svg class="s236-bone" viewBox="0 0 400 52" aria-hidden="true">' . $html . '</svg>';
}

function s236_chance(array $percent, array $names): string
{
    $keys = '';
    foreach ($names as $i => $name) {
        $keys .= '<li><b>' . round($percent[$i]) . '%</b><span>' . esc_html($name) . '</span></li>';
    }
    return '<div class="s236-limb">' . s236_bone($percent) . '<ul>' . $keys . '</ul></div>';
}

function s236_match_head(array $m): string
{
    $e = $m['event'];
    $score = $e['home']['score'] !== '' && $e['away']['score'] !== '';
    $team = fn (array $t, string $word) => '<div><p>' . $word . '</p>' . s236_logo($t, 80) . '<h2>' . ($t['url'] !== '' ? '<a href="' . esc_url($t['url']) . '">' . esc_html($t['name']) . '</a>' : esc_html($t['name'])) . '</h2></div>';
    $facts = array_filter(array($e['league']['name'], $e['round'], $e['venue'], $m['referee'] !== '' ? 'Trọng tài ' . $m['referee'] : ''));
    return '<div class="s236-plate s236-is-' . $e['state'] . '"><p class="s236-plate-edge"><span>' . esc_html(s236_time('H:i d.m.Y', $e['ts'])) . '</span><span>' . esc_html($e['state'] === 'ns' ? s236_day_label(s236_time('Y-m-d', $e['ts'])) : $e['label']) . '</span></p><div class="s236-plate-pair">' . $team($e['home'], 'Nhà') . '<strong>' . esc_html($score ? $e['home']['score'] . ':' . $e['away']['score'] : s236_time('H:i', $e['ts'])) . '</strong>' . $team($e['away'], 'Khách') . '</div>' . ($e['note'] !== '' ? '<p class="s236-plate-note">' . esc_html($e['note']) . '</p>' : '') . '<p class="s236-plate-edge">' . implode('', array_map(fn ($t) => '<span>' . esc_html($t) . '</span>', $facts)) . '</p></div>';
}

function s236_ribs(array $form, int $side): string
{
    $html = $text = '';
    foreach (array_slice($form, 0, 5) as $i => $f) {
        $goals = (int) (explode('-', $f['score'])[$f['home'] ? 0 : 1] ?? 0);
        $y = 112 + 44 * $i;
        $w = 38 + 23 * min(4, $goals);
        $x = 180 + $side * 15;
        $end = $x + $side * $w;
        $d = 'M' . $x . ' ' . $y . 'C' . ($x + $side * $w * .55) . ' ' . ($y - 24) . ' ' . ($end + $side * 6) . ' ' . ($y - 14) . ' ' . $end . ' ' . ($y + 24);
        $lost = $f['res'] === 'L' ? ' stroke-dasharray="42 16 42"' : '';
        $html .= '<g class="s236-rib s236-rib-' . strtolower($f['res']) . '"><path class="s236-rib-glow" pathLength="100" d="' . $d . '"' . $lost . '/><path pathLength="100" d="' . $d . '"' . $lost . '/></g>';
        $text .= '<text x="' . ($end + $side * 16) . '" y="' . ($y + 13) . '">' . $goals . '</text>';
    }
    return $html . '<g class="s236-rib-goals">' . $text . '</g>';
}

function s236_film(array $m, int $no): string
{
    $e = s236_od_join($m['event']);
    $c = $e['chance'];
    $home = $e['home']['name'];
    $away = $e['away']['name'];
    $bones = '';
    foreach (range(0, 4) as $i) {
        $bones .= '<rect x="' . (169 - $i) . '" y="' . (98 + 44 * $i) . '" width="' . (22 + 2 * $i) . '" height="30" rx="7"/>';
    }
    $neck = '';
    if ($c) {
        foreach (array(array(-1, $c[0]), array(1, $c[2])) as [$side, $p]) {
            $len = 40 + 1.05 * $p;
            $neck .= '<path d="M' . (180 + $side * 10) . ' 78C' . (180 + $side * $len * .5) . ' 84 ' . (180 + $side * $len * .7) . ' 58 ' . (180 + $side * $len) . ' 60"/><text x="' . (180 + $side * ($len - 8)) . '" y="46">' . round($p) . '%</text>';
        }
    }
    $facts = array_slice(s236_facts($m), -1);
    $read = array($c ? 'Hoà ' . round($c[1]) . '%' : '', !empty($e['od']['ou']) ? 'Mốc bàn thắng ' . str_replace('.', ',', $e['od']['ou'][0]) : '', $e['cs'] ? 'Dễ gặp ' . key(s236_od_scores($e['cs'], 1)) : '');
    $label = "Phim trận $home gặp $away. " . ($c ? "Khả năng thắng: $home " . round($c[0]) . "%, $away " . round($c[2]) . '%. ' : '') . 'Mỗi xương sườn là một trận gần đây.';
    return '<figure class="s236-film"' . s236_event_attrs($e) . '><i class="s236-film-clip" aria-hidden="true"></i><p class="s236-film-edge"><span>' . esc_html(s236_time('H:i d.m', $e['ts'])) . '</span><span>Phim ' . $no . '</span></p>'
        . '<svg viewBox="0 0 360 350" role="img" aria-label="' . esc_attr($label) . '"><ellipse class="s236-lung" cx="104" cy="206" rx="84" ry="128"/><ellipse class="s236-lung" cx="256" cy="206" rx="84" ry="128"/><g class="s236-vertebra"><rect x="172" y="66" width="16" height="22" rx="5"/>' . $bones . '<path d="M158 320c8-6 36-6 44 0l-12 22h-20z"/></g><g class="s236-neck">' . $neck . '</g>' . s236_ribs($m['form']['home'], -1) . s236_ribs($m['form']['away'], 1) . '</svg>'
        . '<figcaption><h2>' . s236_logo($e['home'], 30) . '<span>' . ($e['url'] !== '' ? '<a href="' . esc_url($e['url']) . '">' . esc_html($home) . ' gặp ' . esc_html($away) . '</a>' : esc_html("$home gặp $away")) . '</span>' . s236_logo($e['away'], 30) . '</h2><ul><li>' . implode('</li><li>', array_map('esc_html', array_filter($read))) . '</li></ul>' . ($facts ? '<p>' . esc_html($facts[0]) . '</p>' : '') . '</figcaption></figure>';
}

function s236_frame(array $e, int $no): string
{
    $title = esc_html($e['home']['name']) . '<br>' . esc_html($e['away']['name']);
    return '<article class="s236-frame"' . s236_event_attrs($e) . '><p class="s236-frame-no"><span>' . $no . 'A</span><time datetime="' . esc_attr(s236_time('c', $e['ts'])) . '">' . esc_html(s236_time('H:i d/m', $e['ts'])) . '</time></p><h3>' . ($e['url'] !== '' ? '<a href="' . esc_url($e['url']) . '">' . $title . '</a>' : $title) . '</h3>' . s236_bone($e['chance']) . '<p class="s236-frame-read"><span>' . round($e['chance'][0]) . '%</span><span>hoà ' . round($e['chance'][1]) . '%</span><span>' . round($e['chance'][2]) . '%</span></p></article>';
}

function s236_back(array $t): string
{
    $html = '';
    $say = array();
    foreach (array_reverse($t['marks']) as $i => $r) {
        [$x, $w, $word] = array('W' => array(6, 48, 'thắng'), 'D' => array(16, 28, 'hoà'), 'L' => array(34, 22, 'thua'))[$r];
        $html .= '<rect class="s236-disc-' . strtolower($r) . '" x="' . $x . '" y="' . (4 + 23 * $i) . '" width="' . $w . '" height="17" rx="7"/>';
        $say[] = $word;
    }
    $name = $t['team']['name'];
    return '<li>' . ($t['team']['url'] !== '' ? '<a href="' . esc_url($t['team']['url']) . '">' : '<div>') . '<svg viewBox="0 0 60 142" role="img" aria-label="' . esc_attr($name . ', từ trận mới nhất: ' . implode(', ', $say)) . '"><path d="M30 4v134"/>' . $html . '</svg>' . s236_logo($t['team'], 26) . '<b>' . $t['points'] . '<small> điểm</small></b>' . ($t['team']['url'] !== '' ? '</a>' : '</div>') . '</li>';
}
