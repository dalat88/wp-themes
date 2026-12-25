<?php
defined('ABSPATH') || exit;

function s271_foe(array $e): array
{
    return $e[$e['side'] === 'home' ? 'away' : 'home'];
}

function s271_tally(array $e): string
{
    return $e[$e['side']]['score'] . '-' . s271_foe($e)['score'];
}

function s271_ui_event(array $e): string
{
    $open = $e['home']['score'] === '' || $e['away']['score'] === '';
    $line = fn (array $t) => '<span class="s271-tread-team' . ($t['win'] ? ' s271-tread-won' : '') . ((int) $t['id'] === (int) S271_SITE['club']['id'] ? ' s271-tread-us' : '') . '">' . s271_logo($t, 24) . '<span>' . esc_html($t['name']) . '</span></span>';
    $score = $open ? '<time>' . s271_time('H:i', $e['ts']) . '</time>' : '<b>' . esc_html((string) $e['home']['score']) . '</b><b>' . esc_html((string) $e['away']['score']) . '</b>';
    return s271_event_open($e, 's271-tread')
        . '<span class="s271-tread-day"><b>' . s271_time('d', $e['ts']) . '</b><small>' . esc_html(s271_weekday(s271_time('Y-m-d', $e['ts']), true) . ', th ' . s271_time('n', $e['ts'])) . '</small></span>'
        . '<span class="s271-tread-pair">' . $line($e['home']) . $line($e['away']) . '</span>'
        . '<span class="s271-tread-cup">' . esc_html($e['league']['name']) . '<small>' . esc_html($e['round']) . '</small></span>'
        . '<span class="s271-tread-end">' . $score . '</span>'
        . ($e['state'] === 'ns' ? '' : '<small class="s271-tread-state">' . esc_html($e['label']) . '</small>')
        . s271_event_close($e);
}

function s271_ui_post(array $p): string
{
    return '<article class="s271-remark"><time datetime="' . esc_attr(s271_time('c', $p['ts'])) . '">' . esc_html(s271_time('d/m/Y', $p['ts'])) . '</time><h3><a href="' . esc_url($p['url']) . '">' . esc_html($p['title']) . '</a></h3><p>' . esc_html($p['lead']) . '</p></article>';
}

function s271_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s271-document-head"><div class="s271-landing">' . s271_crumbs() . '<h1 class="s271-document-title">' . esc_html($title) . '</h1></div><div class="s271-landing-low">' . ($lead !== '' ? '<p class="s271-document-lead">' . esc_html($lead) . '</p>' : '') . $side . '</div></header>';
}

function s271_club_months(array $events): string
{
    $months = array();
    foreach ($events as $e) {
        $months[s271_time('n.Y', $e['ts'])][] = $e;
    }
    $html = '';
    foreach ($months as $name => $items) {
        [$month, $year] = explode('.', (string) $name);
        $html .= '<section class="s271-flight" data-group><h2 class="s271-flight-name"><small>Tháng</small>' . esc_html($month) . '<small>' . esc_html($year) . ', ' . count($items) . ' trận</small></h2><div>' . implode('', array_map('s271_ui_event', $items)) . '</div></section>';
    }
    return $html;
}

function s271_stair(array $events): string
{
    $seen = array_slice($events, -20);
    $sum = 0;
    $marks = array('W' => 3, 'D' => 1, 'L' => 0);
    $scale = min(11, 230 / max(1, array_sum(array_map(fn ($e) => $e['state'] === 'ft' ? $marks[s271_club_mark($e)] : 0, $events))));
    $skip = count($events) - count($seen);
    $html = '';
    foreach ($events as $i => $e) {
        $mark = $e['state'] === 'ft' ? s271_club_mark($e) : 'wait';
        $sum += $marks[$mark] ?? 0;
        if ($i < $skip) {
            continue;
        }
        $foe = s271_foe($e);
        $html .= '<li class="s271-stair-step s271-stair-' . strtolower($mark) . '">' . s271_event_open($e, 's271-stair-link')
            . '<span class="s271-stair-foe">' . s271_logo($foe, 26) . '</span><b>' . ($mark === 'wait' ? '?' : esc_html(s271_tally($e))) . '</b>'
            . '<svg width="10" height="' . round(34 + $sum * $scale) . '" aria-hidden="true"></svg><small>' . $sum . '</small>'
            . s271_event_close($e) . '</li>';
    }
    return '<ol class="s271-stair">' . $html . '</ol>';
}

function s271_stand(array $set): string
{
    $rows = array();
    foreach ($set['xi'] as $r) {
        [$line, $spot] = array_map('intval', explode(':', ($r['grid'] ?? '') ?: (array('G' => '1:1', 'D' => '2:1', 'F' => '4:1')[$r['pos'] ?? ''] ?? '3:1')));
        $rows[$line][$spot * 20 + count($rows[$line] ?? array())] = $r;
    }
    krsort($rows);
    $html = '';
    foreach ($rows as $row) {
        ksort($row);
        $html .= '<li><ul>' . implode('', array_map(fn ($r) => '<li class="s271-chair"><i>' . esc_html((string) ($r['num'] ?? '')) . '</i><span>' . esc_html((string) $r['name']) . '</span></li>', $row)) . '</ul></li>';
    }
    return '<ol class="s271-stand">' . $html . '</ol>';
}

function s271_rank_table(array $group, int $league, int $max = 0, bool $wide = true): string
{
    $rows = '';
    foreach ($group['rows'] as $i => $r) {
        if ($max && $i >= $max) {
            break;
        }
        $gd = (int) $r['gd'];
        $us = (int) $r['team']['id'] === (int) S271_SITE['club']['id'];
        $rows .= '<tr class="s271-tier' . ($us ? ' s271-tier-us' : '') . ($r['zone'][0] !== '' ? ' s271-zone-' . $r['zone'][0] : '') . '"><td class="s271-rank-no">' . (int) $r['rk'] . '</td><th scope="row">' . s271_who($r['team'], 26) . '</th><td>' . (int) $r['pl'] . '</td>'
            . ($wide ? '<td class="s271-roomy">' . (int) $r['w'] . '-' . (int) $r['d'] . '-' . (int) $r['l'] . '</td><td class="s271-roomy">' . (int) $r['gf'] . ':' . (int) $r['ga'] . '</td>' : '')
            . '<td>' . ($gd > 0 ? '+' : '') . $gd . '</td><td class="s271-rank-points">' . (int) $r['pts'] . '</td>' . ($wide ? '<td class="s271-roomy">' . s271_form_marks($r['form']) . '</td>' : '') . '</tr>';
    }
    return '<div class="s271-overflow"><table class="s271-rank">' . ($group['name'] !== '' && preg_match('/^(?:Bảng|Hạng|Miền|Khu vực|Các đội) /u', $group['name']) ? '<caption>' . esc_html($group['name']) . '</caption>' : '') . '<thead><tr><th scope="col">Hạng</th><th scope="col">Đội</th><th scope="col">Trận</th>' . ($wide ? '<th scope="col" class="s271-roomy">T-H-B</th><th scope="col" class="s271-roomy">Bàn</th>' : '') . '<th scope="col">Hiệu số</th><th scope="col">Điểm</th>' . ($wide ? '<th scope="col" class="s271-roomy">5 trận gần nhất</th>' : '') . '</tr></thead><tbody>' . $rows . '</tbody></table></div>';
}

function s271_match_head(array $m): string
{
    $e = $m['event'];
    $open = $e['home']['score'] === '' || $e['away']['score'] === '';
    $side = fn (array $t, string $class) => '<div class="s271-podium-side s271-podium-' . $class . '">' . s271_logo($t, 64) . '<h2>' . ($t['url'] !== '' ? '<a href="' . esc_url($t['url']) . '">' . esc_html($t['name']) . '</a>' : esc_html($t['name'])) . '</h2><strong>' . ($open ? ($class === 'home' ? 'Nhà' : 'Khách') : esc_html((string) $t['score'])) . '</strong></div>';
    $high = $open || $e['home']['score'] === $e['away']['score'] ? 'level' : ((int) $e['home']['score'] > (int) $e['away']['score'] ? 'left' : 'right');
    $meta = array_filter(array($e['round'], $e['venue'], $m['referee'] !== '' ? 'Trọng tài ' . $m['referee'] : '', $e['note']));
    return '<div class="s271-podium s271-podium-' . $high . ' s271-is-' . $e['state'] . '"><p class="s271-podium-when">' . ($e['league']['url'] !== '' ? '<a href="' . esc_url($e['league']['url']) . '">' . esc_html($e['league']['name']) . '</a>' : esc_html($e['league']['name'])) . ' <b>' . esc_html(s271_time('H:i d/m/Y', $e['ts'])) . '</b>' . ($e['state'] === 'ns' ? '' : ' <span>' . esc_html($e['label']) . '</span>') . '</p>' . $side($e['home'], 'home') . $side($e['away'], 'away') . ($meta ? '<p class="s271-podium-meta">' . esc_html(implode(' · ', $meta)) . '</p>' : '') . '</div>';
}
