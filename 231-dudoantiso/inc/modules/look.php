<?php
defined('ABSPATH') || exit;

function s232_tile(string $value): string
{
    return '<b class="s232-tile' . ($value === '' ? ' s232-tile-blank' : '') . '">' . ($value === '' ? '?' : esc_html($value)) . '</b>';
}

function s232_ui_event(array $e): string
{
    $side = fn (array $t, string $class) => '<span class="s232-runbtn-team ' . $class . ($t['win'] ? ' s232-runbtn-won' : '') . '">' . s232_logo($t, 22) . '<span>' . esc_html($t['name']) . '</span></span>';
    $when = $e['state'] === 'ns' ? '<b>' . s232_time('H:i', $e['ts']) . '</b> ' . s232_time('d/m', $e['ts']) : '<b>' . esc_html($e['label']) . '</b> ' . s232_time('d/m', $e['ts']);
    return s232_event_open($e, 's232-runbtn') . '<span class="s232-runbtn-when">' . $when . '</span>' . $side($e['home'], 's232-runbtn-home') . '<span class="s232-runbtn-home-goal">' . s232_tile((string) $e['home']['score']) . '</span><span class="s232-runbtn-away-goal">' . s232_tile((string) $e['away']['score']) . '</span>' . $side($e['away'], 's232-runbtn-away') . s232_event_close($e);
}

function s232_ui_post(array $p): string
{
    return '<article class="s232-slip"><time datetime="' . esc_attr(s232_time('c', $p['ts'])) . '">' . s232_tile(s232_time('d', $p['ts'])) . '<span>tháng ' . esc_html(s232_time('n', $p['ts'])) . '</span></time><div><h3><a href="' . esc_url($p['url']) . '">' . esc_html($p['title']) . '</a></h3><p>' . esc_html($p['lead']) . '</p></div></article>';
}

function s232_gear_teeth(int $size): string
{
    $r = $size / 2 - 12;
    $step = round(2 * M_PI * $r / 36, 3);
    return '<circle class="s232-gear-teeth" cx="' . $size / 2 . '" cy="' . $size / 2 . '" r="' . $r . '" stroke-dasharray="' . $step . ' ' . $step . '"/><circle class="s232-gear-body" cx="' . $size / 2 . '" cy="' . $size / 2 . '" r="' . ($r - 6) . '"/>';
}

function s232_gear(int $goal, string $side): string
{
    $marks = '';
    foreach (range(0, 5) as $n) {
        $marks .= '<text x="130" y="48" transform="rotate(' . 60 * $n . ' 130 130)">' . $n . '</text>';
    }
    return '<svg class="s232-gear s232-gear-' . $side . '" viewBox="0 0 260 260" aria-hidden="true"><g class="s232-gear-turn"><g data-ring="' . $side . '" transform="rotate(' . -60 * $goal . ' 130 130)">' . s232_gear_teeth(260) . $marks . '</g></g><path class="s232-gear-pin" d="M130 64l-9 13h18z"/><circle class="s232-gear-hub" cx="130" cy="130" r="52"/><text class="s232-gear-goal" x="130" y="157" data-goal="' . $side . '">' . $goal . '</text></svg>';
}

function s232_machine(array $e): string
{
    $scores = s232_od_scores($e['cs']);
    $scores = array_slice(array_filter($scores, fn ($k) => max(explode('-', (string) $k)) < 6, ARRAY_FILTER_USE_KEY), 0, 6, true);
    $first = (string) array_key_first($scores);
    [$a, $b] = array_map('intval', explode('-', $first));
    $chips = '';
    foreach ($scores as $score => $p) {
        $chips .= '<button type="button" data-turn="' . esc_attr((string) $score) . '" data-share="' . s232_number($p, 1) . '%" aria-pressed="' . ((string) $score === $first ? 'true' : 'false') . '"><b>' . esc_html((string) $score) . '</b> ' . s232_number($p, 1) . '%</button>';
    }
    $who = fn (array $t) => '<p class="s232-machine-team">' . s232_logo($t, 40) . '<span>' . esc_html($t['name']) . '</span></p>';
    return '<div class="s232-machine" data-machine><div class="s232-machine-top">' . $who($e['home']) . $who($e['away']) . '</div><div class="s232-machine-gears">' . s232_gear($a, 'home') . s232_gear($b, 'away') . '</div><p class="s232-machine-say" aria-live="polite">Tỷ số <b data-said>' . esc_html($first) . '</b> có xác suất <b data-part>' . s232_number((float) current($scores), 1) . '%</b></p><div class="s232-machine-chips" role="group" aria-label="Quay sang tỷ số khác">' . $chips . '</div></div>';
}

function s232_drum(int $goal): string
{
    return '<span class="s232-drum"><i>' . ($goal ? $goal - 1 : '') . '</i><b>' . $goal . '</b><i>' . ($goal + 1) . '</i></span>';
}

function s232_cells(array $scores, int $size = 5): string
{
    $top = max($scores);
    $html = '';
    for ($a = 0; $a < $size; $a++) {
        for ($b = 0; $b < $size; $b++) {
            $p = $scores["$a-$b"] ?? 0;
            $html .= '<rect class="s232-cell-' . ($p ? max(1, (int) ceil(5 * $p / $top)) : 0) . '" x="' . (16 + 18 * $b) . '" y="' . (16 + 18 * $a) . '" width="16" height="16" rx="3"/>';
        }
        $html .= '<text x="' . (24 + 18 * $a) . '" y="11">' . $a . '</text><text x="6" y="' . (28 + 18 * $a) . '">' . $a . '</text>';
    }
    return '<svg class="s232-cells" viewBox="0 0 106 106" role="img" aria-label="Lưới tỷ số, hàng là bàn của chủ nhà, cột là bàn của khách, ô sáng hơn là dễ xảy ra hơn">' . $html . '</svg>';
}

function s232_throw(array $e): string
{
    $scores = s232_od_scores($e['cs']);
    $three = array_slice($scores, 0, 3, true);
    [$a, $b] = array_map('intval', explode('-', (string) array_key_first($three)));
    $list = '';
    foreach ($three as $score => $p) {
        $list .= '<li><b>' . esc_html((string) $score) . '</b> ' . s232_number($p, 1) . '%</li>';
    }
    $name = esc_html($e['home']['name']) . ' <span>gặp</span> ' . esc_html($e['away']['name']);
    return '<article class="s232-throw"' . s232_event_attrs($e) . '><p class="s232-throw-when"><b>' . s232_time('H:i', $e['ts']) . '</b> ' . s232_time('d/m', $e['ts']) . ', ' . esc_html($e['league']['name']) . '</p><h3>' . ($e['url'] !== '' ? '<a href="' . esc_url($e['url']) . '">' . $name . '</a>' : $name) . '</h3><div class="s232-throw-drums">' . s232_drum($a) . s232_drum($b) . '</div>' . s232_cells($scores) . '<ol>' . $list . '</ol></article>';
}

function s232_score_card(array $e): string
{
    return s232_throw($e);
}

function s232_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s232-sheetpage-head"><svg class="s232-sheetpage-gear" viewBox="0 0 260 260" aria-hidden="true">' . s232_gear_teeth(260) . '<circle class="s232-gear-hub" cx="130" cy="130" r="52"/></svg>' . s232_crumbs() . '<h1 class="s232-sheetpage-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s232-sheetpage-lead">' . esc_html($lead) . '</p>' : '') . $side . '</header>';
}

function s232_match_head(array $m): string
{
    $e = $m['event'];
    $side = fn (array $t) => '<div class="s232-boardbox-side">' . s232_logo($t, 56) . '<h2>' . ($t['url'] !== '' ? '<a href="' . esc_url($t['url']) . '">' . esc_html($t['name']) . '</a>' : esc_html($t['name'])) . '</h2></div>';
    $meta = array_filter(array($e['round'], s232_time('H:i d/m/Y', $e['ts']), $e['venue'], $m['referee'] !== '' ? 'Trọng tài ' . $m['referee'] : ''));
    return '<div class="s232-boardbox-big s232-is-' . $e['state'] . '">' . $side($e['home']) . '<div class="s232-boardbox-mid"><p>' . s232_tile((string) $e['home']['score']) . s232_tile((string) $e['away']['score']) . '</p><strong>' . esc_html($e['state'] === 'ns' ? 'Đá lúc ' . s232_time('H:i', $e['ts']) : $e['label']) . '</strong>' . ($e['note'] !== '' ? '<small>' . esc_html($e['note']) . '</small>' : '') . '</div>' . $side($e['away']) . '<p class="s232-boardbox-meta">' . esc_html(implode(' · ', $meta)) . '</p></div>';
}

function s232_chance(array $percent, array $names): string
{
    $html = '';
    foreach (array('home', 'draw', 'away') as $i => $side) {
        $html .= '<li class="s232-pricebox-ring-' . $side . '"><svg viewBox="0 0 44 44" aria-hidden="true"><circle cx="22" cy="22" r="18"/><circle cx="22" cy="22" r="18" pathLength="100" stroke-dasharray="' . round($percent[$i]) . ' 100" transform="rotate(-90 22 22)"/></svg><b>' . round($percent[$i]) . '%</b><span>' . esc_html($names[$i]) . '</span></li>';
    }
    return '<ul class="s232-pricebox-ring">' . $html . '</ul>';
}

function s232_came(array $scores): string
{
    $set = array_slice($scores, 0, 8, true);
    $top = max(array(1, ...array_values($set)));
    $html = '';
    foreach ($set as $score => $n) {
        $html .= '<li><svg viewBox="0 0 40 120" preserveAspectRatio="none" aria-hidden="true"><rect x="0" y="' . round(120 - 120 * $n / $top) . '" width="40" height="' . round(120 * $n / $top) . '"/></svg><b>' . esc_html((string) $score) . '</b><span>' . $n . ' trận</span></li>';
    }
    return '<ol class="s232-came">' . $html . '</ol>';
}
