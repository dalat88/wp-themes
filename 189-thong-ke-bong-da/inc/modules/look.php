<?php
defined('ABSPATH') || exit;

function s125_ui_event(array $e): string
{
    $score = s125_event_score($e);
    $side = fn (array $t) => '<span class="s125-wire-team' . ($t['win'] ? ' s125-wire-won' : '') . '">' . s125_logo($t, 22) . '<span>' . esc_html($t['name']) . '</span></span>';
    $ring = $e['state'] === 'ft' ? '<svg viewBox="0 0 90 44" aria-hidden="true"><path d="' . s125_loop(45, 22, 40, 17, (string) $e['id']) . '"/></svg>' : '';
    $note = $e['state'] === 'ns' || $e['state'] === 'ft' ? s125_time('d/m', $e['ts']) : $e['label'];
    return s125_event_open($e, 's125-wire') . '<span class="s125-wire-note">' . esc_html($note) . '</span>' . $side($e['home']) . '<b class="s125-wire-score">' . $ring . '<span>' . esc_html($score === '–' ? s125_time('H:i', $e['ts']) : $score) . '</span></b>' . $side($e['away']) . s125_event_close($e);
}

function s125_ui_post(array $p): string
{
    return '<article class="s125-item"><a href="' . esc_url($p['url']) . '"><h3>' . esc_html($p['title']) . '</h3><i aria-hidden="true"></i><time datetime="' . esc_attr(s125_time('c', $p['ts'])) . '">' . esc_html(s125_time('d/m', $p['ts'])) . '</time><p>' . esc_html($p['cat']) . '</p></a></article>';
}

function s125_shake(string $seed, float $by): float
{
    return (crc32($seed) % 1000 / 500 - 1) * $by;
}

function s125_stroke(float $x1, float $y1, float $x2, float $y2, string $seed, float $by = 1.6): string
{
    $at = fn (float $v, string $k) => round($v + s125_shake($seed . $k, $by), 1);
    return 'M' . $at($x1, 'a') . ' ' . $at($y1, 'b') . 'Q' . $at(($x1 + $x2) / 2, 'c') . ' ' . round(($y1 + $y2) / 2 + s125_shake($seed . 'd', $by * 1.8), 1) . ' ' . $at($x2, 'e') . ' ' . $at($y2, 'f');
}

function s125_loop(float $x, float $y, float $rx, float $ry, string $seed): string
{
    $j = fn (string $k) => s125_shake($seed . $k, 3);
    return 'M' . round($x - $rx + $j('a'), 1) . ' ' . round($y + $j('b'), 1) . 'C' . round($x - $rx, 1) . ' ' . round($y - $ry * 1.3 + $j('c'), 1) . ' ' . round($x + $rx, 1) . ' ' . round($y - $ry * 1.3, 1) . ' ' . round($x + $rx + $j('d'), 1) . ' ' . round($y, 1) . 'S' . round($x - $rx * 0.9, 1) . ' ' . round($y + $ry * 1.4, 1) . ' ' . round($x - $rx * 0.94 + $j('e'), 1) . ' ' . round($y - 5, 1);
}

function s125_pen_bar(string $name, float $value, float $top, string $url): string
{
    $w = max(12, 388 * $value / max(0.01, $top));
    $hatch = '';
    for ($x = 8; $x < $w + 16; $x += 8) {
        $a = min($x, $w);
        $b = max(2, $x - 18);
        if ($b < $w) {
            $hatch .= s125_stroke($a, $x > $w ? 4 + ($x - $w) : 4, $b, $x < 20 ? 4 + $x : 24, $name . $x, 1);
        }
    }
    $box = s125_stroke(2, 3, $w, 3, $name . 't') . s125_stroke($w, 3, $w, 25, $name . 'r') . s125_stroke($w, 25, 2, 25, $name . 'b') . s125_stroke(2, 25, 2, 3, $name . 'l');
    $label = $url !== '' ? '<a href="' . esc_url($url) . '">' . esc_html($name) . '</a>' : '<span>' . esc_html($name) . '</span>';
    return '<li>' . $label . '<svg viewBox="0 0 400 28" aria-hidden="true"><path class="s125-hatch" d="' . $hatch . '"/><path class="s125-ink" d="' . $box . '"/></svg><b>' . s125_number($value, 2) . '</b></li>';
}

function s125_tally(int $n): string
{
    $html = '';
    for ($left = $n, $g = 0; $left > 0; $left -= 5, $g++) {
        $d = '';
        for ($i = 0; $i < min(4, $left); $i++) {
            $d .= s125_stroke(6 + $i * 9, 3, 6 + $i * 9, 29, $n . '-' . $g . '-' . $i, 1.3);
        }
        $html .= '<svg width="' . ($left >= 5 ? 42 : 8 + 9 * $left) . '" height="32" aria-hidden="true"><path class="s125-ink" d="' . $d . '"/>' . ($left >= 5 ? '<path class="s125-red" d="' . s125_stroke(1, 25, 40, 7, $n . 'x' . $g, 1.5) . '"/>' : '') . '</svg>';
    }
    return '<span class="s125-tally">' . $html . '</span>';
}

function s125_scatter(array $teams): string
{
    $points = array();
    foreach ($teams as $t) {
        $points[] = array($t['gf'] / $t['pl'], $t['ga'] / $t['pl'], $t['team']);
    }
    $lo = floor(min(min(array_column($points, 0)), min(array_column($points, 1))) * 2) / 2;
    $hi = ceil(max(max(array_column($points, 0)), max(array_column($points, 1))) * 2) / 2;
    $x = fn (float $v) => 50 + 570 * ($v - $lo) / ($hi - $lo);
    $y = fn (float $v) => 24 + 440 * ($v - $lo) / ($hi - $lo);
    $marks = $grid = '';
    for ($v = $lo; $v <= $hi + 0.01; $v += 0.5) {
        $grid .= '<text class="s125-tick" x="' . round($x($v)) . '" y="490">' . s125_number($v, 1) . '</text><text class="s125-tick" x="28" y="' . round($y($v) + 5) . '">' . s125_number($v, 1) . '</text>';
    }
    usort($points, fn ($a, $b) => $b[0] - $b[1] <=> $a[0] - $a[1]);
    $used = array();
    foreach ($points as $i => [$gf, $ga, $team]) {
        $px = round($x($gf), 1);
        $py = round($y($ga), 1);
        $clear = !array_filter($used, fn ($u) => abs($u[0] - $px) < 165 && abs($u[1] - $py) < 24);
        $left = $px > 500;
        if ($clear) {
            $used[] = array($px, $py);
        }
        $marks .= '<g class="s125-spot"><title>' . esc_html($team['name'] . ': ghi ' . s125_number($gf, 2) . ', thủng ' . s125_number($ga, 2) . ' mỗi trận') . '</title><path class="' . ($gf > $ga ? 's125-red' : 's125-ink') . '" d="' . s125_stroke($px - 5, $py - 5, $px + 5, $py + 5, $team['name'] . '1', 1) . s125_stroke($px + 5, $py - 5, $px - 5, $py + 5, $team['name'] . '2', 1) . '"/>' . ($clear ? '<text class="' . ($left ? 's125-spot-left' : '') . '" x="' . ($left ? $px - 11 : $px + 11) . '" y="' . ($py + 5) . '">' . esc_html($team['name']) . '</text>' : '') . '</g>';
    }
    return '<figure class="s125-plot"><svg viewBox="0 0 640 520" role="img" aria-label="Bàn ghi và bàn thua mỗi trận của từng đội"><path class="s125-ink" d="' . s125_stroke(50, 12, 50, 470, 'ay', 2) . s125_stroke(44, 466, 632, 466, 'ax', 2) . '"/><path class="s125-dash" d="' . s125_stroke($x($lo), $y($lo), $x($hi), $y($hi), 'mid', 2) . '"/>' . $grid . $marks . '<text class="s125-axis" x="632" y="514">Bàn ghi mỗi trận</text></svg><figcaption>Trục đứng là bàn thua mỗi trận. Dấu đỏ là đội ghi nhiều hơn thủng. Chỗ chật chỉ ghi được tên một đội.</figcaption></figure>';
}

function s125_quick_facts(array $teams): string
{
    $best = function (string $key) use ($teams): array {
        uasort($teams, fn ($a, $b) => $b[$key] <=> $a[$key]);
        return reset($teams);
    };
    $clean = $best('clean');
    $blank = $best('blank');
    return '<p>Sạch lưới nhiều nhất: ' . esc_html($clean['team']['name']) . ', <b>' . $clean['clean'] . '</b> trận.</p><p>Tịt ngòi nhiều nhất: ' . esc_html($blank['team']['name']) . ', <b>' . $blank['blank'] . '</b> trận.</p>';
}

function s125_note_matches(array $events, int $max): array
{
    $top = array_flip(S125_SITE['top_leagues']);
    $rank = array('live' => 0, 'ft' => 1, 'ns' => 2, 'unk' => 3, 'off' => 4);
    usort($events, fn ($a, $b) => array(isset($top[$a['league']['id']]) ? 0 : 1, -$a['hot'], $rank[$a['state']]) <=> array(isset($top[$b['league']['id']]) ? 0 : 1, -$b['hot'], $rank[$b['state']]));
    $events = array_slice($events, 0, $max);
    usort($events, fn ($a, $b) => $a['ts'] <=> $b['ts']);
    return $events;
}

function s125_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s125-canvas-head">' . s125_crumbs() . '<h1 class="s125-canvas-title">' . esc_html($title) . '</h1><svg class="s125-canvas-pen" viewBox="0 0 400 14" preserveAspectRatio="none" aria-hidden="true"><path d="' . s125_stroke(2, 7, 396, 6, $title, 4) . s125_stroke(40, 11, 330, 10, $title . '2', 2) . '"/></svg>' . ($lead !== '' ? '<p class="s125-canvas-lead">' . esc_html($lead) . '</p>' : '') . $side . '</header>';
}

function s125_meter(float $part, string $name, string $value = ''): string
{
    $part = max(0, min(100, $part));
    $hatch = '';
    for ($x = 8; $x < 4 * $part; $x += 9) {
        $hatch .= s125_stroke($x, 3, max(1, $x - 9), 17, $name . $x, 1);
    }
    return '<div class="s125-meter"><span class="s125-meter-name">' . esc_html($name) . '</span><svg viewBox="0 0 404 20" role="img" aria-label="' . esc_attr(round($part) . '%') . '"><path class="s125-hatch" d="' . $hatch . '"/><path class="s125-ink" d="' . s125_stroke(1, 18, 402, 18, $name . 'base', 1.5) . '"/></svg><b>' . esc_html($value !== '' ? $value : round($part) . '%') . '</b></div>';
}

function s125_rank_table(array $group, int $league, int $max = 0, bool $wide = true): string
{
    $rows = '';
    foreach ($max ? array_slice($group['rows'], 0, $max) : $group['rows'] as $r) {
        $gd = (int) $r['gd'];
        $cell = fn ($v) => '<td class="s125-broad">' . $v . '</td>';
        $rows .= '<tr' . ($r['zone'][0] !== '' ? ' class="s125-zone-' . $r['zone'][0] . '"' : '') . '><td class="s125-rank-no">' . (int) $r['rk'] . '</td><th scope="row">' . s125_who($r['team']) . '</th><td>' . (int) $r['pl'] . '</td>' . ($wide ? $cell((int) $r['w']) . $cell((int) $r['d']) . $cell((int) $r['l']) . $cell((int) $r['gf']) . $cell((int) $r['ga']) : '') . '<td>' . ($gd > 0 ? '+' : '') . $gd . '</td><td class="s125-rank-points">' . (int) $r['pts'] . '</td>' . ($wide ? $cell((int) $r['pl'] ? s125_number((int) $r['pts'] / (int) $r['pl'], 2) : '–') : '') . '</tr>';
    }
    $more = '';
    foreach ($wide ? array('Thắng', 'Hoà', 'Thua', 'Ghi', 'Thủng') : array() as $name) {
        $more .= '<th scope="col" class="s125-broad">' . $name . '</th>';
    }
    return '<div class="s125-glide"><table class="s125-rank">' . (preg_match('/^Bảng /u', $group['name']) ? '<caption>' . esc_html($group['name']) . '</caption>' : '') . '<thead><tr><th scope="col"><span class="s125-sr">Hạng</span></th><th scope="col">Đội</th><th scope="col">Trận</th>' . $more . '<th scope="col">Hiệu số</th><th scope="col">Điểm</th>' . ($wide ? '<th scope="col" class="s125-broad">Điểm mỗi trận</th>' : '') . '</tr></thead><tbody>' . $rows . '</tbody></table></div>';
}
