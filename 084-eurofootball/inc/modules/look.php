<?php
defined('ABSPATH') || exit;

function s269_cables(): string
{
    $line = '';
    $rods = '';
    for ($t = 0; $t < 6; $t++) {
        $x = 120 + $t * 240;
        $line .= 'M' . $x . ' 6q120 130 240 0';
        for ($i = 1; $i < 12; $i++) {
            $p = $i / 12;
            $rods .= 'M' . ($x + 240 * $p) . ' ' . round(6 + 260 * $p * (1 - $p), 1) . 'V92';
        }
    }
    $towers = implode('', array_map(fn ($t) => 'M' . (120 + $t * 240) . ' 0V110', range(0, 6)));
    return '<svg class="s269-cables" viewBox="0 0 1680 110" preserveAspectRatio="xMidYMax slice" aria-hidden="true"><path class="s269-cables-rod" d="' . $rods . '"/><path class="s269-cables-line" d="M-120 6q120 130 240 0' . $line . '"/><path class="s269-cables-tower" d="' . $towers . '"/><path class="s269-cables-deck" d="M-200 94H1880"/></svg>';
}

function s269_arch(): string
{
    $rods = '';
    for ($i = 1; $i < 10; $i++) {
        $p = $i / 10;
        $rods .= 'M' . (20 + 160 * $p) . ' ' . round(4 + 136 * $p * (1 - $p), 1) . 'V44';
    }
    return '<svg class="s269-arch" viewBox="0 0 200 50" preserveAspectRatio="none" aria-hidden="true"><path class="s269-arch-rod" d="' . $rods . '"/><path class="s269-arch-line" d="M0 44Q14 34 20 4q80 68 160 0q6 30 20 40"/><path class="s269-arch-deck" d="M0 46H200"/></svg>';
}

function s269_ui_event(array $e): string
{
    $score = s269_event_score($e, '-');
    $side = fn (array $t) => '<span class="s269-span-team' . ($t['win'] ? ' s269-span-won' : '') . '">' . s269_logo($t, 28) . '<span>' . esc_html($t['name']) . '</span></span>';
    $note = $e['state'] === 'live' ? $e['label'] : ($score !== '-' ? s269_time('d/m/y', $e['ts']) : ($e['state'] === 'ns' ? s269_time('d/m', $e['ts']) : $e['label']));
    $note .= str_starts_with($e['note'], 'Luân') ? ', ' . mb_strtolower($e['note']) : '';
    return s269_event_open($e, 's269-span s269-is-' . $e['state']) . s269_arch() . $side($e['home']) . '<span class="s269-span-mid"><b>' . esc_html($score !== '-' ? $score : ($e['state'] === 'ns' ? s269_time('H:i', $e['ts']) : '?')) . '</b><time datetime="' . esc_attr(s269_time('c', $e['ts'])) . '">' . esc_html($note) . '</time></span>' . $side($e['away']) . s269_event_close($e);
}

function s269_ui_post(array $p): string
{
    return '<article class="s269-logbook"><time datetime="' . esc_attr(s269_time('c', $p['ts'])) . '">' . esc_html(s269_time('d/m/Y', $p['ts'])) . '</time><div><h3><a href="' . esc_url($p['url']) . '">' . esc_html($p['title']) . '</a></h3><p>' . esc_html($p['lead']) . '</p></div></article>';
}

function s269_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s269-leaf-head s269-approach"><div>' . s269_crumbs() . '<h1 class="s269-leaf-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s269-leaf-lead">' . esc_html($lead) . '</p>' : '') . $side . '</div>' . s269_cables() . '</header>';
}

function s269_by_day(array $events, bool $back = false): string
{
    $html = '';
    foreach (s269_event_days($events, $back) as $day => $items) {
        $html .= '<section class="s269-assembly" data-group><header class="s269-assembly-head"><h3 class="s269-assembly-name">' . esc_html(s269_day_label($day)) . '</h3><span class="s269-assembly-count">' . count($items) . ' trận</span></header><div class="s269-assembly-list">' . implode('', array_map('s269_ui_event', $items)) . '</div></section>';
    }
    return $html;
}

function s269_rank_table(array $group, int $league, int $max = 0, bool $wide = true): string
{
    $rows = '';
    foreach ($max ? array_slice($group['rows'], 0, $max) : $group['rows'] as $r) {
        $gd = (int) $r['gd'];
        $rows .= '<tr class="' . esc_attr($r['zone'][0]) . '"><td class="s269-rank-no"><span>' . (int) $r['rk'] . '</span></td><th scope="row">' . s269_who($r['team'], 24) . '</th><td>' . (int) $r['pl'] . '</td><td>' . (int) $r['gf'] . ':' . (int) $r['ga'] . '</td><td>' . ($gd > 0 ? '+' : '') . $gd . '</td><td class="s269-rank-points">' . (int) $r['pts'] . '</td></tr>';
    }
    $name = str_replace(array('League ', ' - Bảng ', ' - Group ', ', Bảng '), array('Hạng ', ', bảng ', ', bảng ', ', bảng '), $group['name']);
    return '<div class="s269-scroller s269-signpost"><table class="s269-rank"><caption>' . (preg_match('/^(.*bảng) ([A-Z0-9])$/iu', $name, $m) ? esc_html($m[1]) . ' <b>' . esc_html($m[2]) . '</b>' : esc_html($name)) . '</caption><thead><tr><th scope="col"><span class="s269-sr">Hạng</span></th><th scope="col">Đội</th><th scope="col">Trận</th><th scope="col">Bàn</th><th scope="col"><abbr title="Hiệu số">HS</abbr></th><th scope="col">Điểm</th></tr></thead><tbody>' . $rows . '</tbody></table></div>';
}

function s269_road(array $events): array
{
    $final = array_values(array_filter($events, fn ($e) => $e['round'] === 'Chung kết' && $e['state'] === 'ft'));
    if (!$final) {
        return array();
    }
    $id = $final[0][$final[0]['home']['win'] ? 'home' : 'away']['id'];
    $out = array();
    foreach ($events as $e) {
        if ($e['state'] === 'ft' && ($e['home']['id'] === $id || $e['away']['id'] === $id)) {
            $us = $e['home']['id'] === $id ? 'home' : 'away';
            $out[] = array('us' => $e[$us], 'them' => $e[$us === 'home' ? 'away' : 'home'], 'round' => $e['round'], 'url' => $e['url']);
        }
    }
    return $out;
}

function s269_bridge(array $road): string
{
    $n = count($road);
    $wide = $n * 200;
    $deck = 330;
    $tops = array();
    foreach ($road as $i => $r) {
        $tops[$i] = array(100 + $i * 200, $deck - (str_starts_with($r['round'], 'Bảng') ? 150 : 150 + 26 * ($i - 2)));
    }
    $cable = 'M0 ' . ($deck - 10) . 'Q70 ' . ($deck - 40) . ' 100 ' . $tops[0][1];
    $rods = $html = '';
    for ($i = 1; $i < $n; $i++) {
        [$x1, $y1] = $tops[$i - 1];
        [$x2, $y2] = $tops[$i];
        $low = $deck + 96;
        $cable .= 'Q' . ($x1 + 100) . ' ' . $low . ' ' . $x2 . ' ' . $y2;
        for ($k = 1; $k < 11; $k++) {
            $t = $k / 11;
            $rods .= 'M' . round($x1 + 200 * $t, 1) . ' ' . round(min($deck, (1 - $t) ** 2 * $y1 + 2 * $t * (1 - $t) * $low + $t ** 2 * $y2), 1) . 'V' . $deck;
        }
    }
    $cable .= 'Q' . ($wide - 48) . ' ' . ($deck - 18) . ' ' . $wide . ' ' . ($deck - 10);
    foreach ($road as $i => $r) {
        [$x, $y] = $tops[$i];
        $last = $i === $n - 1;
        $body = '<path class="s269-bridge-tower" d="M' . ($x - 13) . ' ' . $y . 'V' . ($deck + 120) . 'M' . ($x + 13) . ' ' . $y . 'V' . ($deck + 120) . 'M' . ($x - 13) . ' ' . ($y + 62) . 'h26M' . ($x - 13) . ' ' . ($y + 104) . 'h26"/>'
            . '<circle class="s269-bridge-top" cx="' . $x . '" cy="' . ($y - 4) . '" r="31"/>' . ($r['them']['logo'] !== '' ? '<image href="' . esc_url($r['them']['logo']) . '" x="' . ($x - 19) . '" y="' . ($y - 23) . '" width="38" height="38"/>' : '')
            . '<text class="s269-bridge-name" x="' . $x . '" y="' . ($y - 48) . '">' . esc_html($r['them']['name']) . '</text>'
            . '<rect class="s269-bridge-plate' . ($last ? ' s269-bridge-last' : '') . '" x="' . ($x - 72) . '" y="' . ($deck + 22) . '" width="144" height="76" rx="8"/><text class="s269-bridge-score' . ($last ? ' s269-bridge-dark' : '') . '" x="' . $x . '" y="' . ($deck + 57) . '">' . esc_html($r['us']['score'] . ' - ' . $r['them']['score']) . '</text><text class="s269-bridge-round' . ($last ? ' s269-bridge-dark' : '') . '" x="' . $x . '" y="' . ($deck + 84) . '">' . esc_html(str_replace('lượt', 'trận', $r['round'])) . '</text>';
        $html .= $r['url'] !== '' ? '<a href="' . esc_url($r['url']) . '">' . $body . '</a>' : '<g>' . $body . '</g>';
    }
    $words = implode(', ', array_map(fn ($r) => $r['round'] . ' gặp ' . $r['them']['name'] . ' ' . $r['us']['score'] . '-' . $r['them']['score'], $road));
    return '<svg class="s269-bridge" viewBox="0 0 ' . $wide . ' 450" role="img" aria-label="' . esc_attr($words) . '"><path class="s269-bridge-rod" d="' . $rods . '"/><path class="s269-bridge-cable" d="' . $cable . '"/><path class="s269-bridge-deck" d="M-10 ' . ($deck + 5) . 'H' . ($wide + 10) . '"/><path class="s269-bridge-lane" d="M0 ' . ($deck + 5) . 'H' . $wide . '"/>' . $html . '</svg>';
}

function s269_stone(int $year, string $first, string $second): string
{
    return '<li class="s269-stone"><b>' . $year . '</b><span><strong>' . esc_html($first) . '</strong><small>á quân ' . esc_html($second) . '</small></span></li>';
}

function s269_match_head(array $m): string
{
    $e = $m['event'];
    $bank = fn (array $t) => '<div class="s269-bank">' . s269_logo($t, 104) . '<h2>' . ($t['url'] !== '' ? '<a href="' . esc_url($t['url']) . '">' . esc_html($t['name']) . '</a>' : esc_html($t['name'])) . '</h2></div>';
    $cells = '';
    foreach (array_filter(array('Giải' => $e['league']['name'], 'Vòng' => $e['round'], 'Giờ Việt Nam' => s269_time('H:i d/m/Y', $e['ts']), 'Sân' => $e['venue'], 'Trọng tài' => $m['referee'], 'Ghi chú' => $e['note'])) as $name => $value) {
        $cells .= '<div><dt>' . $name . '</dt><dd>' . esc_html((string) $value) . '</dd></div>';
    }
    return '<div class="s269-crossing s269-is-' . esc_attr($e['state']) . '">' . $bank($e['home']) . '<div class="s269-crossing-mid"><strong>' . esc_html($e['state'] === 'ns' ? s269_time('H:i', $e['ts']) : s269_event_score($e, '-')) . '</strong><span>' . esc_html($e['state'] === 'ns' ? s269_day_label(s269_time('Y-m-d', $e['ts'])) : $e['label']) . '</span></div>' . $bank($e['away']) . s269_cables() . '<dl>' . $cells . '</dl></div>';
}
