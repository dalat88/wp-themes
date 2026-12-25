<?php
defined('ABSPATH') || exit;

const S233_SEATS = array('home' => 'Ghế chủ nhà', 'draw' => 'Ghế hoà', 'away' => 'Ghế khách');

function s233_ui_event(array $e): string
{
    $side = fn (array $t, string $class) => '<span class="' . $class . ($t['win'] ? ' s233-desk-won' : '') . '">' . s233_logo($t, 24) . '<span>' . esc_html($t['name']) . '</span></span>';
    $score = $e['home']['score'] !== '' && $e['away']['score'] !== '';
    $under = $e['state'] === 'ns' ? s233_weekday(s233_time('Y-m-d', $e['ts']), true) . ' ' . s233_time('d/m', $e['ts']) : ($e['state'] === 'ft' ? s233_time('d/m/y', $e['ts']) : $e['label']);
    return s233_event_open($e, 's233-desk') . $side($e['home'], 's233-desk-home') . '<span class="s233-desk-oval"><b>' . esc_html($score ? $e['home']['score'] . ' : ' . $e['away']['score'] : ($e['state'] === 'ns' ? s233_time('H:i', $e['ts']) : '– : –')) . '</b><small>' . esc_html($under) . '</small></span>' . $side($e['away'], 's233-desk-away') . s233_event_close($e);
}

function s233_ui_post(array $p): string
{
    return '<article class="s233-tile-post"><h3><a href="' . esc_url($p['url']) . '">' . esc_html($p['title']) . '</a></h3><p>' . esc_html($p['lead']) . '</p><time datetime="' . esc_attr(s233_time('c', $p['ts'])) . '">Lên sóng ' . esc_html(s233_time('d/m/Y', $p['ts'])) . '</time></article>';
}

function s233_chair(float $percent, string $side): string
{
    $h = round(max(6, min(78, $percent)) * 1.1, 1);
    return '<svg class="s233-chair s233-chair-' . $side . '" viewBox="0 0 64 120" aria-hidden="true"><rect class="s233-chair-back" x="10" y="' . (92 - $h) . '" width="44" height="' . $h . '" rx="' . min(14, $h / 2) . '"/><rect class="s233-chair-seat" x="4" y="92" width="56" height="10" rx="5"/><path class="s233-chair-leg" d="M14 102v16M50 102v16"/></svg>';
}

function s233_chance(array $percent, array $names): string
{
    $html = '';
    $top = array_keys($percent, max($percent))[0];
    foreach (array('home', 'draw', 'away') as $i => $side) {
        $html .= '<li' . ($i === $top ? ' class="s233-chairs-top"' : '') . '>' . s233_chair((float) $percent[$i], $side) . '<b>' . round($percent[$i]) . '%</b><span>' . esc_html($names[$i]) . '</span></li>';
    }
    return '<ul class="s233-chairs">' . $html . '</ul>';
}

function s233_proof(array $m, array $e): array
{
    $out = array('home' => array(), 'draw' => array(), 'away' => array());
    $n = s233_h2h_count($m);
    $draws = 0;
    foreach (array('home' => 'away', 'away' => 'home') as $us => $them) {
        $mine = array_slice($m['form'][$us], 0, 5);
        $res = array_column($mine, 'res');
        $games = count($res);
        $wins = count(array_keys($res, 'W', true));
        $lost = count(array_keys($res, 'L', true));
        $draws += count(array_keys($res, 'D', true));
        if ($games > 2 && $wins * 2 > $games) {
            $out[$us][] = 'Thắng ' . $wins . ' trong ' . $games . ' trận gần nhất.';
        }
        if ($games > 2 && $lost * 2 > $games) {
            $out[$them][] = $e[$us]['name'] . ' vừa thua ' . $lost . ' trong ' . $games . ' trận.';
        }
        $goals = array_sum(array_map(fn ($f) => (int) (explode('-', $f['score'])[$f['home'] ? 0 : 1] ?? 0), $mine));
        if ($games > 2 && $goals / $games >= 1.6) {
            $out[$us][] = 'Ghi trung bình ' . s233_number($goals / $games, 1) . ' bàn mỗi trận trong chuỗi đó.';
        }
        if ($n['all'] > 2 && $n[$us] > $n[$them]) {
            $out[$us][] = 'Hơn về đối đầu: thắng ' . $n[$us] . ', thua ' . $n[$them] . ' sau ' . $n['all'] . ' lần gặp.';
        }
    }
    $line = (float) ($e['od']['ah'][0] ?? 0);
    if ($line) {
        $out[$line < 0 ? 'home' : 'away'][] = 'Được xếp trên, phải chấp ' . str_replace('.', ',', (string) abs($line)) . ' bàn.';
    }
    if ($draws > 2) {
        $out['draw'][] = 'Hai đội có tổng cộng ' . $draws . ' trận hoà trong mười trận vừa qua.';
    }
    if ($n['all'] > 2 && $n['draw'] * 3 >= $n['all']) {
        $out['draw'][] = 'Đối đầu từng hoà ' . $n['draw'] . ' trong ' . $n['all'] . ' lần.';
    }
    if ($e['chance'] && abs($e['chance'][0] - $e['chance'][2]) < 12) {
        $out['draw'][] = 'Hai cửa thắng chỉ cách nhau ' . s233_number(abs($e['chance'][0] - $e['chance'][2]), 1) . ' điểm phần trăm.';
    }
    $score = $e['cs'] ? s233_od_scores($e['cs'], 1) : array();
    [$a, $b] = $score ? array_map('intval', explode('-', (string) key($score))) : array(0, 0);
    if ($score) {
        $out[$a === $b ? 'draw' : ($a > $b ? 'home' : 'away')][] = 'Tỷ số dễ gặp nhất là ' . $a . '-' . $b . ', ' . s233_number((float) current($score), 1) . '%.';
    }
    return $out;
}

function s233_round_table(array $m, int $i): string
{
    $e = s233_od_join($m['event']);
    $proof = s233_proof($m, $e);
    $names = array('home' => $e['home']['name'] . ' thắng', 'draw' => 'Hai đội hoà', 'away' => $e['away']['name'] . ' thắng');
    $html = '';
    foreach (array_keys(S233_SEATS) as $k => $side) {
        $list = $proof[$side] ? '<ul><li>' . implode('</li><li>', array_map('esc_html', $proof[$side])) . '</li></ul>' : '<p>Không có số liệu nào nổi bật đứng về phía này.</p>';
        $html .= '<section class="s233-seat s233-seat-' . $side . '"><p class="s233-seat-name">' . S233_SEATS[$side] . '</p><h3>' . esc_html($names[$side]) . '</h3>' . ($e['chance'] ? '<b class="s233-seat-share">' . round($e['chance'][$k]) . '%</b>' : '') . $list . '</section>';
    }
    $link = $e['url'] !== '' ? '<a class="s233-button" href="' . esc_url($e['url']) . '">Mở hồ sơ trận</a>' : '';
    return '<div class="s233-round" id="ban-' . ($i + 1) . '" data-table' . ($i ? ' hidden' : '') . '>' . $html . '<div class="s233-round-top"><div class="s233-round-teams">' . s233_logo($e['home'], 52) . '<span>gặp</span>' . s233_logo($e['away'], 52) . '</div><h2>' . esc_html($e['home']['name'] . ' – ' . $e['away']['name']) . '</h2><p>' . esc_html($e['league']['name']) . '<br>' . esc_html(s233_time('H:i', $e['ts']) . ' ' . mb_strtolower(s233_weekday(s233_time('Y-m-d', $e['ts']))) . ' ' . s233_time('d/m', $e['ts'])) . '</p>' . $link . '</div></div>';
}

function s233_small_table(array $e): string
{
    $name = esc_html($e['home']['name'] . ' – ' . $e['away']['name']);
    return '<article class="s233-mini"' . s233_event_attrs($e) . '><div><p>' . esc_html(s233_time('H:i d/m', $e['ts']) . ', ' . $e['league']['name']) . '</p><h3>' . ($e['url'] !== '' ? '<a href="' . esc_url($e['url']) . '">' . $name . '</a>' : $name) . '</h3></div>' . s233_chance($e['chance'], array('Chủ', 'Hoà', 'Khách')) . '</article>';
}

function s233_tally(array $events): array
{
    $n = array('all' => 0, 'hit' => 0, 'home' => 0, 'draw' => 0, 'away' => 0);
    foreach ($events as $e) {
        if ($e['state'] !== 'ft' || $e['home']['score'] === '') {
            continue;
        }
        $turn = (int) $e['home']['score'] <=> (int) $e['away']['score'];
        $side = array(1 => 'home', 0 => 'draw', -1 => 'away')[$turn];
        $top = array('home', 'draw', 'away')[array_keys($e['chance'], max($e['chance']))[0]];
        $n['all']++;
        $n[$side]++;
        $n['hit'] += $side === $top ? 1 : 0;
    }
    return $n;
}

function s233_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s233-sheetpage-head"><div>' . s233_crumbs() . '<h1 class="s233-sheetpage-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s233-sheetpage-lead">' . esc_html($lead) . '</p>' : '') . $side . '</div><div class="s233-sheetpage-set" aria-hidden="true">' . s233_chair(34, 'home') . s233_chair(50, 'draw') . s233_chair(34, 'away') . '</div></header>';
}

function s233_match_head(array $m): string
{
    $e = $m['event'];
    $side = fn (array $t) => '<div>' . s233_logo($t, 64) . '<h2>' . ($t['url'] !== '' ? '<a href="' . esc_url($t['url']) . '">' . esc_html($t['name']) . '</a>' : esc_html($t['name'])) . '</h2></div>';
    $score = $e['home']['score'] !== '' && $e['away']['score'] !== '';
    $meta = array_filter(array($e['league']['name'], $e['round'], $e['venue'], $m['referee'] !== '' ? 'Trọng tài ' . $m['referee'] : ''));
    return '<div class="s233-stand s233-is-' . $e['state'] . '"><div class="s233-stand-row">' . $side($e['home']) . '<p><strong>' . esc_html($score ? $e['home']['score'] . ' : ' . $e['away']['score'] : s233_time('H:i', $e['ts'])) . '</strong><span>' . esc_html($e['state'] === 'ns' ? s233_day_label(s233_time('Y-m-d', $e['ts'])) : $e['label']) . '</span>' . ($e['note'] !== '' ? '<small>' . esc_html($e['note']) . '</small>' : '') . '</p>' . $side($e['away']) . '</div><p class="s233-stand-meta">' . esc_html(implode(', ', $meta)) . '</p></div>';
}
