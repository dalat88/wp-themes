<?php
defined('ABSPATH') || exit;

const S171_LEAD = array(12, 120, 194, 202, 201, 20, 56, 31, 116, 423);

function s171_event_groups(array $events): array
{
    $groups = array();
    foreach ($events as $e) {
        $key = $e['league']['id'];
        $groups[$key] ??= array('league' => $e['league'], 'items' => array());
        $groups[$key]['items'][] = $e;
    }
    $order = array_flip(S171_LEAD);
    uasort($groups, fn ($a, $b) => array($order[$a['league']['id']] ?? 99, -count($a['items'])) <=> array($order[$b['league']['id']] ?? 99, -count($b['items'])));
    return array_values($groups);
}

function s171_quarters(array $e): array
{
    $rows = array();
    foreach ($e['parts'] as $i => [$a, $b]) {
        if ((int) $a + (int) $b > 0 || $e['state'] === 'live') {
            $rows[] = array((string) ($e['part_names'][$i] ?? $i + 1), (string) $a, (string) $b);
        }
    }
    if (count($rows) === 2 && count($e['parts']) === 4 && $e['state'] === 'ft') {
        $rows[0][0] = 'Hiệp 1';
        $rows[1][0] = 'Hiệp 2';
    }
    return $rows;
}

function s171_toss_side(array $t, string $side): string
{
    return '<span class="s171-toss-side s171-toss-' . $side . ($t['win'] ? ' s171-toss-won' : '') . '">' . s171_logo($t, 28) . '<span class="s171-toss-name">' . esc_html($t['name']) . '</span></span>';
}

function s171_toss_quarters(array $e): string
{
    $html = '';
    foreach (s171_quarters($e) as [$name, $a, $b]) {
        $html .= '<span class="s171-toss-quarter"><i>' . esc_html($name) . '</i><b' . ((float) $a > (float) $b ? ' class="s171-toss-top"' : '') . '>' . esc_html((string) $a) . '</b><b' . ((float) $b > (float) $a ? ' class="s171-toss-top"' : '') . '>' . esc_html((string) $b) . '</b></span>';
    }
    return $html === '' ? '' : '<span class="s171-toss-quarters">' . $html . '</span>';
}

function s171_ui_event(array $e): string
{
    $has = $e['home']['score'] !== '' && $e['away']['score'] !== '';
    $ring = $has
        ? '<b>' . esc_html((string) $e['home']['score']) . '</b><b>' . esc_html((string) $e['away']['score']) . '</b>'
        : '<b class="s171-toss-hour">' . esc_html($e['state'] === 'off' ? $e['label'] : s171_time('H:i', $e['ts'])) . '</b>';
    $note = $has ? $e['label'] : ($e['state'] === 'unk' ? $e['label'] : s171_time('d/m', $e['ts']));
    return s171_event_open($e, 's171-toss')
        . s171_toss_side($e['home'], 'home')
        . '<span class="s171-toss-ring' . ($has ? ' s171-toss-split' : '') . '">' . $ring . '</span>'
        . s171_toss_side($e['away'], 'away')
        . '<span class="s171-toss-foot"><span class="s171-toss-note">' . esc_html($note) . '</span>' . s171_toss_quarters($e) . '</span>'
        . s171_event_close($e);
}

function s171_wing(array $e): string
{
    $row = fn (array $t) => '<span class="s171-wing-team' . ($t['win'] ? ' s171-toss-won' : '') . '"><span>' . esc_html($t['name']) . '</span><b>' . esc_html((string) $t['score']) . '</b></span>';
    return s171_event_open($e, 's171-wing')
        . '<span class="s171-wing-top"><span>' . esc_html($e['league']['name']) . '</span><span class="s171-wing-time">' . esc_html($e['state'] === 'ns' ? s171_time('H:i d/m', $e['ts']) : $e['label']) . '</span></span>'
        . $row($e['home']) . $row($e['away'])
        . s171_event_close($e);
}

function s171_ui_post(array $p): string
{
    return '<article class="s171-start"><a href="' . esc_url($p['url']) . '"><h3>' . esc_html($p['title']) . '</h3><p><span>' . esc_html($p['cat']) . '</span><time datetime="' . esc_attr(s171_time('c', $p['ts'])) . '">' . esc_html(s171_time('d/m/Y', $p['ts'])) . '</time></p></a></article>';
}

function s171_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s171-folio-head s171-paint">' . s171_crumbs() . '<h1 class="s171-folio-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s171-folio-lead">' . esc_html($lead) . '</p>' : '') . $side . '</header>';
}

function s171_lead_events(array $events, int $max): array
{
    $out = array();
    foreach (s171_event_groups($events) as $group) {
        foreach ($group['items'] as $e) {
            if (count($out) === $max) {
                return $out;
            }
            $out[] = $e;
        }
    }
    return $out;
}

function s171_arc_spot(float $hour, int $radius): array
{
    $turn = M_PI * ($hour + 0.5) / 24;
    return array(round(720 - $radius * cos($turn), 1), round(130 + $radius * sin($turn), 1));
}

function s171_arc(array $events): string
{
    $hours = array_fill(0, 24, 0);
    foreach ($events as $e) {
        $hours[(int) s171_time('G', $e['ts'])]++;
    }
    $top = max(1, max($hours));
    $html = '';
    foreach ($hours as $h => $n) {
        [$x, $y] = s171_arc_spot($h, 520);
        [$tx, $ty] = s171_arc_spot($h, 574);
        if ($h % 3 === 0) {
            $html .= '<text class="s171-arc-hour" x="' . $tx . '" y="' . $ty . '">' . sprintf('%02d', $h) . 'h</text>';
        }
        if ($n) {
            $r = round(11 + 25 * sqrt($n / $top), 1);
            $html .= '<circle class="s171-arc-ball" cx="' . $x . '" cy="' . $y . '" r="' . $r . '"/>' . ($r > 17 ? '<text class="s171-arc-count" x="' . $x . '" y="' . $y . '">' . $n . '</text>' : '');
        }
    }
    [$x1, $y1] = s171_arc_spot((int) s171_time('G') + (int) s171_time('i') / 60 - 0.5, 470);
    [$x2, $y2] = s171_arc_spot((int) s171_time('G') + (int) s171_time('i') / 60 - 0.5, 556);
    return '<svg class="s171-arc" viewBox="0 0 1440 730" role="img" aria-label="Số trận bóng rổ bắt đầu theo từng giờ hôm nay, xếp dọc vạch ba điểm từ 0 giờ bên trái tới 24 giờ bên phải">'
        . '<path class="s171-arc-paint" d="M540 0h360v400H540z"/>'
        . '<path class="s171-arc-line" d="M0 2h1440M540 0v400h360V0M590 400a130 130 0 0 0 260 0M200 0v130a520 520 0 0 0 1040 0V0"/>'
        . '<path class="s171-arc-rim" d="M650 34h140M720 34v14"/><circle class="s171-arc-rim" cx="720" cy="72" r="24"/>'
        . '<line class="s171-arc-now" x1="' . $x1 . '" y1="' . $y1 . '" x2="' . $x2 . '" y2="' . $y2 . '"/>' . $html . '</svg>';
}

function s171_desk_table(array $events): string
{
    $rows = array_values(array_filter(s171_sp_leagues($events), fn ($l) => $l['done'] >= 2));
    usort($rows, fn ($a, $b) => $b['points'] / $b['done'] <=> $a['points'] / $a['done']);
    $html = '';
    foreach (array_slice($rows, 0, 8) as $l) {
        $avg = $l['points'] / $l['done'];
        $html .= '<li><span class="s171-sheet-name"><b>' . esc_html($l['league']['name']) . '</b><small>' . esc_html($l['league']['country']) . '</small></span><meter min="0" max="260" value="' . round($avg, 1) . '">' . s171_number($avg, 1) . '</meter><b class="s171-sheet-sum">' . s171_number($avg, 1) . '</b><span class="s171-sheet-more">' . $l['done'] . ' trận, chênh ' . s171_number($l['margin'] / $l['done'], 1) . ' điểm</span></li>';
    }
    return $html === '' ? '' : '<ol class="s171-sheet">' . $html . '</ol>';
}

function s171_groups(array $events, int $max = 0): string
{
    $html = '';
    foreach (s171_event_groups($events) as $i => $group) {
        if ($max && $i >= $max) {
            break;
        }
        usort($group['items'], fn ($a, $b) => $a['ts'] <=> $b['ts']);
        $list = '<div class="s171-grouping-list">' . implode('', array_map('s171_ui_event', $group['items'])) . '</div>';
        $html .= $i < 6
            ? '<section class="s171-grouping" data-group>' . s171_group_head($group) . $list . '</section>'
            : '<details class="s171-fold" data-group><summary><b>' . esc_html($group['league']['name']) . '</b><span>' . esc_html($group['league']['country']) . '</span><i>' . count($group['items']) . ' trận</i></summary>' . $list . '</details>';
    }
    return $html;
}
