<?php
defined('ABSPATH') || exit;

function s226_low_side(array $mw): int
{
    return array_keys($mw, min($mw))[0];
}

function s226_when(array $e): string
{
    return s226_time('H:i', $e['ts']) . ' ' . s226_small_first(s226_day_label(s226_time('Y-m-d', $e['ts'])));
}

function s226_gate(array $e): string
{
    $low = s226_low_side($e['od']['mw']);
    $open = $e['open']['mw'] ?? array();
    $html = '';
    foreach (array('1', 'X', '2') as $i => $sign) {
        $who = $i === 1 ? '<b class="s226-gate-when">' . esc_html(s226_when($e)) . '</b><span class="s226-gate-name">' . esc_html($e['league']['name']) . '</span>' : s226_logo($e[$i ? 'away' : 'home'], 64) . '<span class="s226-gate-name">' . esc_html($e[$i ? 'away' : 'home']['name']) . '</span>';
        $html .= '<span class="s226-gate-door' . ($i === $low ? ' s226-lit' : '') . '"><i>' . $sign . '</i>' . $who . s226_od_price($e['od']['mw'][$i], (string) ($open[$i] ?? '')) . '<small>' . (isset($e['chance'][$i]) ? round($e['chance'][$i]) . '% · ' : '') . 'mở ' . esc_html((string) ($open[$i] ?? $e['od']['mw'][$i])) . '</small></span>';
    }
    return s226_event_open($e, 's226-gate') . $html . s226_event_close($e);
}

function s226_crossing(array $e): string
{
    $low = s226_low_side($e['od']['mw']);
    $html = '';
    foreach (array('home', 'draw', 'away') as $i => $side) {
        $head = $side === 'draw' ? '<span class="s226-cross-when"><b>' . esc_html($e['state'] === 'live' ? $e['label'] . ' · ' . $e['home']['score'] . '-' . $e['away']['score'] : s226_time('H:i d/m', $e['ts'])) . '</b><small>' . esc_html($e['league']['name']) . '</small></span>' : '<span class="s226-cross-who">' . s226_logo($e[$side], 26) . '<span>' . esc_html($e[$side]['name']) . '</span></span>';
        $html .= '<span class="s226-cross-door' . ($i === $low ? ' s226-lit' : '') . '">' . $head . s226_od_price($e['od']['mw'][$i], (string) ($e['open']['mw'][$i] ?? '')) . '</span>';
    }
    return s226_event_open($e, 's226-cross' . (!empty($e['shut']) ? ' s226-chances-shut' : '')) . $html . s226_event_close($e);
}

function s226_steps(array $set): string
{
    $low = array_count_values(array_map(fn ($e) => s226_low_side($e['od']['mw']), $set));
    $draw = count(array_filter($set, fn ($e) => (float) $e['od']['mw'][1] < 3.2));
    return '<dl class="s226-order"><div><dt>trận cửa 1 thấp nhất</dt><dd>' . ($low[0] ?? 0) . '</dd></div><div><dt>trận giá hoà dưới 3.20</dt><dd>' . $draw . '</dd></div><div><dt>trận cửa 2 thấp nhất</dt><dd>' . ($low[2] ?? 0) . '</dd></div></dl>';
}

function s226_pulls(array $moves): string
{
    $html = '';
    foreach (array('Cửa 1', 'Cửa X', 'Cửa 2') as $i => $name) {
        $rows = '';
        foreach (array_slice(array_values(array_filter($moves, fn ($e) => $e['move']['side'] === $i)), 0, 5) as $e) {
            $rows .= '<li>' . s226_event_open($e, 's226-pull') . '<span>' . esc_html($e['home']['name'] . ' - ' . $e['away']['name']) . '<small>' . esc_html(s226_time('H:i d/m', $e['ts'])) . '</small></span><span class="s226-pull-price"><s>' . esc_html($e['open']['mw'][$i]) . '</s>' . s226_od_price($e['od']['mw'][$i], $e['open']['mw'][$i]) . '</span>' . s226_event_close($e) . '</li>';
        }
        $html .= '<div class="s226-pull-door"><h3>' . $name . '</h3>' . ($rows !== '' ? '<ul>' . $rows . '</ul>' : '<p class="s226-notehint">Chưa trận nào bị kéo ở cửa này.</p>') . '</div>';
    }
    return '<div class="s226-pulls">' . $html . '</div>';
}

function s226_home_live(array $live): string
{
    $set = array_slice(array_filter($live['items'], fn ($e) => !empty($e['od']['mw'])), 0, 4);
    return s226_live('gate', $set ? '<div class="s226-now"><h2>Đang đá</h2><div class="s226-arcade">' . implode('', array_map('s226_crossing', $set)) . '</div></div>' : '<p class="s226-now-none">Chưa trận nào đang đá có giá 1X2. Trận vào giờ sẽ hiện ngay dưới dòng này.</p>');
}

function s226_od_cell(string $market, array $e): string
{
    [$title, , $line] = S226_MARKETS[$market];
    $now = $e['od'][$market] ?? array();
    if (!$now) {
        return '<div class="s226-chances-cell s226-chances-blank"><span class="s226-chances-label">' . esc_html($title) . '</span><span class="s226-void">chưa mở</span></div>';
    }
    $was = $e['open'][$market] ?? array();
    $same = !$line || ($was[0] ?? null) === $now[0];
    $sides = s226_od_sides($market, $now);
    $low = min(array_map(fn ($s) => (float) $s[1], $sides));
    $html = '';
    foreach ($sides as $i => [$name, $price]) {
        $html .= '<span class="s226-chances-side' . (!$line && (float) $price === $low ? ' s226-lit' : '') . '"><i>' . esc_html($name) . '</i>' . s226_od_price($price, $same ? (string) ($was[$line ? $i + 1 : $i] ?? '') : '') . '</span>';
    }
    return '<div class="s226-chances-cell"><span class="s226-chances-label">' . esc_html($title) . '</span><span class="s226-chances-doors">' . $html . '</span></div>';
}

function s226_ui_event(array $e): string
{
    $side = fn (array $t) => '<span class="s226-pass-team' . ($t['win'] ? ' s226-pass-won' : '') . '">' . s226_logo($t, 24) . '<span>' . esc_html($t['name']) . '</span></span>';
    $mid = $e['home']['score'] !== '' ? $e['home']['score'] . ' - ' . $e['away']['score'] : s226_time('H:i', $e['ts']);
    return s226_event_open($e, 's226-pass') . $side($e['home']) . '<span class="s226-pass-mid"><b>' . esc_html($mid) . '</b><small>' . esc_html($e['state'] === 'live' ? $e['label'] : s226_time('d/m', $e['ts'])) . '</small></span>' . $side($e['away']) . s226_event_close($e);
}

function s226_ui_post(array $p): string
{
    return '<article class="s226-leaf"><a href="' . esc_url($p['url']) . '"><small>' . esc_html($p['cat']) . '</small><h3>' . esc_html($p['title']) . '</h3><time datetime="' . esc_attr(s226_time('c', $p['ts'])) . '">' . esc_html(s226_time('d/m/Y', $p['ts'])) . '</time></a></article>';
}

function s226_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s226-sheetpage-head"><div>' . s226_crumbs() . '<h1 class="s226-sheetpage-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s226-sheetpage-lead">' . esc_html($lead) . '</p>' : '') . $side . '</div><p class="s226-trio" aria-hidden="true"><span>1</span><span>X</span><span>2</span></p></header>';
}

function s226_match_head(array $m): string
{
    $e = $m['event'];
    $odds = s226_live_odds($e);
    $mw = $odds['od']['mw'] ?? array();
    $price = fn (int $i) => $mw ? '<span class="s226-scoreline-price"><i>' . array('1', 'X', '2')[$i] . '</i>' . s226_od_price($mw[$i]) . '</span>' : '';
    $side = fn (array $t, int $i) => '<div class="s226-scoreline-door">' . s226_logo($t, 64) . '<p class="s226-scoreline-team">' . ($t['url'] !== '' ? '<a href="' . esc_url($t['url']) . '">' . esc_html($t['name']) . '</a>' : esc_html($t['name'])) . '</p>' . $price($i) . '</div>';
    $meta = array_filter(array($e['league']['name'], $e['round'], $e['venue'], $m['referee'] !== '' ? 'Trọng tài ' . $m['referee'] : '', !empty($odds['early']) && !empty($odds['od']['mw']) ? 'Giá trước trận' : ''));
    return '<div class="s226-scoreline s226-is-' . $e['state'] . '"><div class="s226-scoreline-row">' . $side($e['home'], 0) . '<div class="s226-scoreline-door"><b class="s226-scoreline-big">' . esc_html($e['home']['score'] !== '' ? $e['home']['score'] . '-' . $e['away']['score'] : s226_time('H:i', $e['ts'])) . '</b><p class="s226-scoreline-state">' . esc_html($e['state'] === 'ns' ? s226_day_label(s226_time('Y-m-d', $e['ts'])) : $e['label']) . '</p>' . $price(1) . '</div>' . $side($e['away'], 2) . '</div><p class="s226-scoreline-meta">' . esc_html(implode(' · ', $meta)) . '</p></div>';
}
