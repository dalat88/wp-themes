<?php
defined('ABSPATH') || exit;

function s225_mark_text(string $line): string
{
    return ltrim(s225_od_sign($line), '+');
}

function s225_tube(array $e): string
{
    $near = $e['near']['ou_all'] ?? array();
    $near = count($near) > 1 ? $near : array($e['od']['ou']);
    $main = (float) $e['od']['ou'][0];
    usort($near, fn ($a, $b) => abs((float) $a[0] - $main) <=> abs((float) $b[0] - $main));
    $near = array_slice($near, 0, 7);
    usort($near, fn ($a, $b) => (float) $b[0] <=> (float) $a[0]);
    $html = '';
    foreach ($near as [$line, $over, $under]) {
        $here = (float) $line === $main;
        $was = $here && ($e['open']['ou'][0] ?? null) === $e['od']['ou'][0] ? $e['open']['ou'] : array('', '', '');
        $html .= '<li class="' . ($here ? 's225-tube-here' : ((float) $line < $main ? 's225-tube-full' : 's225-tube-void')) . '"><span class="s225-tube-over"><i>Tài</i>' . s225_od_price($over, $was[1]) . '</span><b>' . esc_html(s225_mark_text($line)) . '</b><span class="s225-tube-under">' . s225_od_price($under, $was[2]) . '<i>Xỉu</i></span></li>';
    }
    $name = esc_html($e['home']['name']) . ' <span>gặp</span> ' . esc_html($e['away']['name']);
    return '<article class="s225-tube"' . s225_event_attrs($e) . '><header><p>' . esc_html(s225_time('H:i', $e['ts']) . ' ' . s225_small_first(s225_day_label(s225_time('Y-m-d', $e['ts']))) . ' · ' . $e['league']['name']) . '</p><h2>' . ($e['url'] !== '' ? '<a href="' . esc_url($e['url']) . '">' . $name . '</a>' : $name) . '</h2></header><ol>' . $html . '</ol></article>';
}

function s225_gauge(array $items): string
{
    $steps = array();
    foreach ($items as $e) {
        $steps[$e['od']['ou'][0]][] = $e;
    }
    uksort($steps, fn ($a, $b) => (float) $b <=> (float) $a);
    $html = '';
    foreach ($steps as $line => $set) {
        $chips = '';
        foreach (array_slice($set, 0, 6) as $e) {
            $was = ($e['open']['ou'][0] ?? null) === $e['od']['ou'][0] ? $e['open']['ou'] : array('', '', '');
            $chips .= s225_event_open($e, 's225-drop') . '<span class="s225-drop-teams"><time datetime="' . esc_attr(s225_time('c', $e['ts'])) . '">' . esc_html(s225_time('H:i d/m', $e['ts'])) . '</time><span>' . esc_html($e['home']['name']) . '</span><span>' . esc_html($e['away']['name']) . '</span></span><span class="s225-drop-prices"><span class="s225-drop-over"><i>Tài</i>' . s225_od_price($e['od']['ou'][1], $was[1]) . '</span><span class="s225-drop-under"><i>Xỉu</i>' . s225_od_price($e['od']['ou'][2], $was[2]) . '</span></span>' . s225_event_close($e);
        }
        $rest = count($set) - 6;
        $html .= '<li class="s225-step ' . ((float) $line >= 3 ? 's225-step-hot' : ((float) $line <= 2.25 ? 's225-step-cold' : 's225-step-mild')) . '"><p class="s225-step-mark"><b>' . esc_html(s225_mark_text((string) $line)) . '</b><small>' . count($set) . ' trận</small></p><div class="s225-step-set">' . $chips . ($rest > 0 && s225_url('odds') !== '' ? '<a class="s225-step-rest" href="' . esc_url(s225_url('odds')) . '">và ' . $rest . ' trận cùng mốc</a>' : '') . '</div></li>';
    }
    return '<ol class="s225-stages">' . $html . '</ol>';
}

function s225_hot_teams(array $teams): string
{
    $teams = array_values(array_filter($teams, fn ($t) => $t['pl'] > 3));
    usort($teams, fn ($a, $b) => $b['over'] / $b['pl'] <=> $a['over'] / $a['pl']);
    $html = '';
    foreach (array_slice($teams, 0, 10) as $t) {
        $html .= '<li>' . s225_who($t['team']) . '<meter min="0" max="' . (int) $t['pl'] . '" value="' . (int) $t['over'] . '"></meter><b>' . (int) $t['over'] . '/' . (int) $t['pl'] . '</b><small>' . s225_number(($t['gf'] + $t['ga']) / $t['pl'], 1) . ' bàn mỗi trận</small></li>';
    }
    return '<ol class="s225-hot">' . $html . '</ol>';
}

function s225_home_live(array $live): string
{
    $html = '';
    foreach (array_slice(array_filter($live['items'], fn ($e) => !empty($e['od']['ou'])), 0, 5) as $e) {
        $goals = (int) $e['home']['score'] + (int) $e['away']['score'];
        $html .= '<li' . ($e['shut'] ? ' class="s225-ratesbox-shut"' : '') . '>' . s225_event_open($e, 's225-boil') . '<span><b>' . esc_html($e['label']) . '</b> ' . esc_html($e['home']['name'] . ' ' . $e['home']['score'] . '-' . $e['away']['score'] . ' ' . $e['away']['name']) . '</span><meter min="0" max="' . max(4, (float) $e['od']['ou'][0]) . '" value="' . $goals . '"></meter><small>Đã có ' . $goals . ' bàn, mốc đang mở ' . esc_html(s225_mark_text($e['od']['ou'][0])) . ' · Tài ' . s225_od_price($e['od']['ou'][1]) . ' · Xỉu ' . s225_od_price($e['od']['ou'][2]) . '</small>' . s225_event_close($e) . '</li>';
    }
    return s225_live('boil', $html === '' ? '<p class="s225-calm">Chưa trận nào đang đá có mốc chạy. Khi bóng lăn, số bàn đã có và mốc mới hiện ở đây.</p>' : '<div class="s225-boils"><h2>Đang sôi</h2><ul>' . $html . '</ul></div>');
}

function s225_od_cell(string $market, array $e): string
{
    [$title, $names, $line] = S225_MARKETS[$market];
    $now = $e['od'][$market] ?? array();
    if (!$now) {
        return '<div class="s225-ratesbox-cell s225-ratesbox-blank"><span class="s225-ratesbox-label">' . esc_html($title) . '</span><span class="s225-nil">chưa có</span></div>';
    }
    $was = $e['open'][$market] ?? array();
    $same = !$line || ($was[0] ?? null) === $now[0];
    $rows = array();
    foreach ($names as $i => $name) {
        $at = $line ? $i + 1 : $i;
        $rows[] = '<span class="s225-ratesbox-side"><i>' . esc_html($name) . '</i>' . s225_od_price((string) $now[$at], $same ? (string) ($was[$at] ?? '') : '') . '</span>';
    }
    $mark = $line ? '<b>' . esc_html(str_ends_with($market, 'ah') ? s225_od_sign((string) $now[0]) : s225_mark_text((string) $now[0])) . '</b>' : '';
    return '<div class="s225-ratesbox-cell' . (count($names) === 2 ? ' s225-ratesbox-two' : '') . '"><span class="s225-ratesbox-label">' . esc_html($title) . $mark . '</span>' . implode('', $rows) . '</div>';
}

function s225_ui_event(array $e): string
{
    $side = fn (array $t) => '<span class="s225-vial-team' . ($t['win'] ? ' s225-vial-won' : '') . '">' . s225_logo($t, 20) . '<span>' . esc_html($t['name']) . '</span><b>' . ($t['score'] === '' ? '' : esc_html((string) $t['score'])) . '</b></span>';
    $sum = $e['home']['score'] === '' || $e['away']['score'] === '' ? '' : (string) ((int) $e['home']['score'] + (int) $e['away']['score']);
    return s225_event_open($e, 's225-vial') . '<span class="s225-vial-when"><b>' . esc_html($e['state'] === 'ns' ? s225_time('H:i', $e['ts']) : $e['label']) . '</b><small>' . esc_html(s225_time('d/m', $e['ts'])) . '</small></span><span class="s225-vial-pair">' . $side($e['home']) . $side($e['away']) . '</span>' . ($sum !== '' ? '<span class="s225-vial-sum' . ((int) $sum > 2 ? ' s225-vial-hot' : '') . '"><b>' . $sum . '</b><small>bàn</small></span>' : '') . s225_event_close($e);
}

function s225_ui_post(array $p): string
{
    return '<article class="s225-sample"><a href="' . esc_url($p['url']) . '"><h3>' . esc_html($p['title']) . '</h3><p>' . esc_html($p['cat']) . ', <time datetime="' . esc_attr(s225_time('c', $p['ts'])) . '">' . esc_html(s225_time('d/m/Y', $p['ts'])) . '</time></p></a></article>';
}

function s225_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s225-sheetpage-head"><span class="s225-bulb" aria-hidden="true"></span><div>' . s225_crumbs() . '<h1 class="s225-sheetpage-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s225-sheetpage-lead">' . esc_html($lead) . '</p>' : '') . $side . '</div></header>';
}

function s225_match_head(array $m): string
{
    $e = $m['event'];
    $odds = s225_live_odds($e);
    $side = fn (array $t) => '<p class="s225-goals-team">' . s225_logo($t, 48) . ($t['url'] !== '' ? '<a href="' . esc_url($t['url']) . '">' . esc_html($t['name']) . '</a>' : '<span>' . esc_html($t['name']) . '</span>') . '<b>' . esc_html((string) $t['score']) . '</b></p>';
    $meta = array_filter(array($e['league']['name'], $e['round'], $e['venue'], $m['referee'] !== '' ? 'Trọng tài ' . $m['referee'] : '', !empty($odds['early']) && !empty($odds['od']['ou']) ? 'Giá trước trận' : ''));
    return '<div class="s225-goals s225-is-' . $e['state'] . '"><div class="s225-goals-pair"><p class="s225-goals-meta"><strong>' . esc_html($e['state'] === 'ns' ? s225_time('H:i', $e['ts']) . ', ' . s225_small_first(s225_day_label(s225_time('Y-m-d', $e['ts']))) : $e['label']) . '</strong> ' . esc_html(implode(' · ', $meta)) . '</p>' . $side($e['home']) . $side($e['away']) . '</div>' . (empty($odds['od']['ou']) ? '' : '<div class="s225-goals-mark"><span>Tài ' . s225_od_price($odds['od']['ou'][1]) . '</span><b>' . esc_html(s225_mark_text($odds['od']['ou'][0])) . '</b><span>Xỉu ' . s225_od_price($odds['od']['ou'][2]) . '</span></div>') . '</div>';
}
