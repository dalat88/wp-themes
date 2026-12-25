<?php
defined('ABSPATH') || exit;

function s261_ui_event(array $e): string
{
    $port = fn (array $t, string $side) => '<span class="s261-port s261-port-' . $side . ($t['win'] ? ' s261-port-won' : '') . '">' . s261_logo($t, 28) . '<span>' . esc_html($t['name']) . '</span></span>';
    $score = s261_event_score($e, '-');
    $mid = $score === '-' ? ($e['state'] === 'ns' ? s261_time('H:i', $e['ts']) : $e['label']) : $score;
    $say = $e['state'] === 'live' ? $e['label'] : ($e['state'] === 'ns' ? '' : s261_time('d/m', $e['ts']));
    return s261_event_open($e, 's261-ferry') . $port($e['home'], 'home') . '<span class="s261-ferry-mid"><b>' . esc_html($mid) . '</b>' . ($say !== '' ? '<small>' . esc_html($say) . '</small>' : '') . '</span>' . $port($e['away'], 'away') . s261_event_close($e);
}

function s261_ui_post(array $p): string
{
    return '<article class="s261-bottle"><time datetime="' . esc_attr(s261_time('c', $p['ts'])) . '">' . s261_time('d/m/Y', $p['ts']) . '</time><h3><a href="' . esc_url($p['url']) . '">' . esc_html($p['title']) . '</a></h3>' . ($p['lead'] !== '' ? '<p>' . esc_html($p['lead']) . '</p>' : '') . '</article>';
}

function s261_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s261-canvas-head s261-sheet-head"><div class="s261-sheet-box">' . s261_crumbs() . '<h1 class="s261-canvas-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s261-canvas-lead">' . esc_html($lead) . '</p>' : '') . $side . '</div></header>';
}

function s261_shore_at(float $i): float
{
    return 46 + 16 * sin($i * 0.62) + 11 * sin($i * 1.37 + 1.1) + 6 * sin($i * 2.6);
}

function s261_shore(int $i, bool $last): string
{
    $line = '';
    foreach (range(0, 6) as $step) {
        $line .= ($step ? 'L' : 'M') . round(s261_shore_at($i + $step / 6), 1) . ' ' . $step * 6;
    }
    $from = round(s261_shore_at($i), 1);
    $line = $i ? $line : 'M20-400C70-300 ' . (2 * $from - 60) . '-60 ' . $from . ' 0' . substr($line, strlen('M' . $from . ' 0'));
    $line .= $last ? 'C' . round(2 * s261_shore_at($i + 1) - s261_shore_at($i + 0.5), 1) . ' 90 80 200 30 500' : '';
    return '<svg class="s261-shore-cut" viewBox="0 0 90 36" preserveAspectRatio="none" aria-hidden="true"><path class="s261-shore-land" d="' . $line . ($last ? 'H0' : 'V36.500H0') . ($i ? 'V0z' : 'V-400z') . '"/><path class="s261-shore-line" d="' . $line . '"/></svg>';
}

function s261_rank_table(array $group, int $league, int $max = 0, bool $wide = true): string
{
    $rows = '';
    $end = ($max ? min($max, count($group['rows'])) : count($group['rows'])) - 1;
    foreach ($max ? array_slice($group['rows'], 0, $max) : $group['rows'] as $i => $r) {
        $gd = (int) $r['gd'];
        $rows .= '<tr' . ($r['zone'][0] !== '' ? ' class="s261-zone-' . $r['zone'][0] . '"' : '') . '><td class="s261-rank-no">' . s261_shore($i, $i === $end) . '<b class="s261-shore-at-' . (int) round(s261_shore_at($i + 0.5) / 6) . '">' . (int) $r['rk'] . '</b></td><th scope="row">' . s261_who($r['team'], 26) . '</th><td>' . (int) $r['pl'] . '</td>'
            . ($wide ? '<td class="s261-stretched">' . (int) $r['w'] . '</td><td class="s261-stretched">' . (int) $r['d'] . '</td><td class="s261-stretched">' . (int) $r['l'] . '</td><td class="s261-stretched">' . (int) $r['gf'] . ':' . (int) $r['ga'] . '</td>' : '')
            . '<td>' . ($gd > 0 ? '+' : '') . $gd . '</td><td class="s261-rank-points">' . (int) $r['pts'] . '</td>' . ($wide ? '<td class="s261-stretched">' . s261_form_marks($r['form']) . '</td>' : '') . '</tr>';
    }
    return '<div class="s261-slider"><table class="s261-rank s261-shore-table">' . (preg_match('/^(?:Bảng|Hạng|Miền|Khu vực|Các đội) /u', $group['name']) ? '<caption>' . esc_html($group['name']) . '</caption>' : '') . '<thead><tr><th scope="col"><span class="s261-sr">Thứ hạng</span></th><th scope="col">Đội</th><th scope="col"><abbr title="Số trận">Tr</abbr></th>'
        . ($wide ? '<th scope="col" class="s261-stretched"><abbr title="Thắng">T</abbr></th><th scope="col" class="s261-stretched"><abbr title="Hoà">H</abbr></th><th scope="col" class="s261-stretched"><abbr title="Thua">B</abbr></th><th scope="col" class="s261-stretched">Bàn</th>' : '')
        . '<th scope="col"><abbr title="Hiệu số">HS</abbr></th><th scope="col">Điểm</th>' . ($wide ? '<th scope="col" class="s261-stretched">5 trận</th>' : '') . '</tr></thead><tbody>' . $rows . '</tbody></table></div>';
}

function s261_towns(array $events, array $rows): array
{
    $seen = array();
    foreach ($events as $e) {
        $parts = explode(', ', $e['venue']);
        if (count($parts) > 1) {
            $city = (string) end($parts);
            $seen[$e['home']['id']][$city] = ($seen[$e['home']['id']][$city] ?? 0) + 1;
        }
    }
    $towns = array();
    foreach ($rows as $r) {
        $set = $seen[$r['team']['id']] ?? array();
        arsort($set);
        $towns[(string) (array_key_first($set) ?? 'Chưa ghi thành phố')][] = array('team' => $r['team'], 'rk' => (int) $r['rk'], 'pts' => (int) $r['pts']);
    }
    uasort($towns, fn ($a, $b) => array(-count($a), $a[0]['rk']) <=> array(-count($b), $b[0]['rk']));
    return $towns;
}

function s261_town(string $name, array $clubs): string
{
    $html = '';
    foreach ($clubs as $c) {
        $inner = s261_logo($c['team'], 40) . '<b>' . $c['rk'] . '</b><span class="s261-sr">' . esc_html($c['team']['name'] . ', hạng ' . $c['rk']) . '</span>';
        $html .= '<li>' . ($c['team']['url'] !== '' ? '<a href="' . esc_url($c['team']['url']) . '" title="' . esc_attr($c['team']['name']) . '">' . $inner . '</a>' : '<span>' . $inner . '</span>') . '</li>';
    }
    $n = count($clubs);
    return '<li class="s261-town s261-town-' . ($n > 3 ? 'big' : ($n > 1 ? 'mid' : 'one')) . '"><h3>' . esc_html($name) . '</h3><ul>' . $html . '</ul>' . ($n > 1 ? '<small>' . $n . ' đội, đội cao nhất đứng hạng ' . $clubs[0]['rk'] . '</small>' : '<small>' . esc_html($clubs[0]['team']['name']) . '</small>') . '</li>';
}

function s261_match_head(array $m): string
{
    $e = $m['event'];
    $port = fn (array $t) => '<div class="s261-voyage-port">' . s261_logo($t, 84) . '<h2>' . ($t['url'] !== '' ? '<a href="' . esc_url($t['url']) . '">' . esc_html($t['name']) . '</a>' : esc_html($t['name'])) . '</h2></div>';
    $meta = array_filter(array('Vòng' => preg_replace('/^Vòng /u', '', $e['round']), 'Bóng lăn' => s261_time('H:i d/m/Y', $e['ts']), 'Sân' => $e['venue'], 'Trọng tài' => $m['referee']));
    $rows = '';
    foreach ($meta as $name => $value) {
        $rows .= '<div><dt>' . $name . '</dt><dd>' . esc_html((string) $value) . '</dd></div>';
    }
    return '<div class="s261-voyage s261-is-' . esc_attr($e['state']) . '">' . $port($e['home']) . '<div class="s261-voyage-mid"><span>' . esc_html($e['state'] === 'ns' ? s261_day_label(s261_time('Y-m-d', $e['ts'])) : $e['label']) . '</span><strong>' . esc_html($e['state'] === 'ns' ? s261_time('H:i', $e['ts']) : s261_event_score($e, '-')) . '</strong>' . ($e['note'] !== '' ? '<small>' . esc_html($e['note']) . '</small>' : '') . '</div>' . $port($e['away']) . '<dl>' . $rows . '</dl></div>';
}
