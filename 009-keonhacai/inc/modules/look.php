<?php
defined('ABSPATH') || exit;

function s222_ui_event(array $e): string
{
    $side = fn (array $t) => '<span class="s222-tick-team' . ($t['win'] ? ' s222-tick-won' : '') . '">' . s222_logo($t, 18) . '<span>' . esc_html($t['name']) . '</span><b>' . ($t['score'] === '' ? '–' : esc_html((string) $t['score'])) . '</b></span>';
    return s222_event_open($e, 's222-tick')
        . '<span class="s222-tick-time">' . esc_html($e['state'] === 'ns' ? s222_time('H:i', $e['ts']) : $e['label']) . '<small>' . esc_html(s222_time('d/m', $e['ts'])) . '</small></span><span class="s222-tick-pair">' . $side($e['home']) . $side($e['away']) . '</span>'
        . s222_event_close($e);
}

function s222_ui_post(array $p): string
{
    return '<article class="s222-memo"><a href="' . esc_url($p['url']) . '"><h3>' . esc_html($p['title']) . '</h3><p>' . esc_html($p['cat']) . ' <time datetime="' . esc_attr(s222_time('c', $p['ts'])) . '">' . esc_html(s222_time('d/m/Y', $p['ts'])) . '</time></p></a></article>';
}

function s222_tape(): string
{
    $html = '';
    foreach (array_slice(s222_od_next(60)['items'], 0, 16) as $e) {
        $mw = $e['od']['mw'] ?? array();
        $was = $e['open']['mw'] ?? array();
        if ($mw) {
            $i = (float) $mw[0] <= (float) $mw[2] ? 0 : 2;
            $html .= '<li><span>' . esc_html($e[$i ? 'away' : 'home']['name']) . '</span>' . s222_od_price($mw[$i], (string) ($was[$i] ?? '')) . '</li>';
        }
    }
    return $html === '' ? '' : '<div class="s222-tape" role="group" aria-label="Giá thắng của đội được đánh giá cao hơn"><ul>' . $html . '</ul><ul aria-hidden="true">' . $html . '</ul></div>';
}

function s222_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s222-document-head"><div><h1 class="s222-document-title">' . esc_html($title) . '</h1>' . s222_crumbs() . '</div>' . ($lead !== '' ? '<p class="s222-document-lead">' . esc_html($lead) . '</p>' : '') . $side . '</header>';
}

function s222_od_board(array $list, array $markets, string $empty, int $groups = 0, bool $tools = true): string
{
    if (!$list['items']) {
        return s222_state($list, $empty);
    }
    $heads = $html = '';
    foreach ($markets as $market) {
        $heads .= '<span data-market="' . esc_attr($market) . '">' . esc_html(S222_MARKETS[$market][0]) . '</span>';
    }
    foreach (s222_event_groups($list['items']) as $i => $group) {
        if ($groups && $i >= $groups) {
            break;
        }
        usort($group['items'], fn ($a, $b) => $a['ts'] <=> $b['ts']);
        $html .= '<section class="s222-family" data-group>' . s222_group_head($group) . '<div class="s222-prices-list">' . implode('', array_map(fn ($e) => s222_od_row($e, $markets), $group['items'])) . '</div></section>';
    }
    $find = '<label class="s222-sieve-find">' . s222_icon('search', 18) . '<span class="s222-sr">Tìm đội hoặc giải</span><input type="search" data-find-input placeholder="Tìm đội hoặc giải" autocomplete="off"></label>';
    return '<div class="s222-panelboard s222-prices-board" data-board>' . ($tools ? '<div class="s222-prices-tools">' . $find . s222_od_formats() . '</div>' : '') . s222_state($list, '') . '<div class="s222-quote"><div class="s222-quote-head" aria-hidden="true"><span>Giờ và trận</span>' . $heads . '</div>' . $html . '</div><p class="s222-panelboard-none" data-none hidden>Không có trận nào khớp.</p></div>';
}

function s222_gain(array $e): string
{
    $m = $e['move'];
    $who = array($e['home']['name'], 'Hoà', $e['away']['name'])[$m['side']];
    $against = array('gặp ' . $e['away']['name'], $e['home']['name'] . ' gặp ' . $e['away']['name'], 'gặp ' . $e['home']['name'])[$m['side']];
    return '<li>' . s222_event_open($e, 's222-gain') . '<span class="s222-gain-name"><b>' . esc_html($who) . '</b><small>' . esc_html($against) . '</small></span><span class="s222-gain-points"><b>+' . s222_number($m['points'], 1) . '</b><small>' . round($m['was'][$m['side']]) . '% → ' . round($m['now'][$m['side']]) . '%</small></span>' . s222_event_close($e) . '</li>';
}

function s222_wire(array $s): string
{
    $e = $s['event'];
    return '<li><time datetime="' . esc_attr(s222_time('c', $e['ts'])) . '">' . s222_time('d/m', $e['ts']) . '</time>' . ($e['url'] !== '' ? '<a href="' . esc_url($e['url']) . '">' . esc_html($s['title']) . '</a>' : '<span>' . esc_html($s['title']) . '</span>') . '</li>';
}

function s222_home_live(array $live, array $next = array()): string
{
    $html = '';
    foreach (array_slice($live['items'], 0, 5) as $e) {
        $html .= '<li' . ($e['shut'] ? ' class="s222-prices-shut"' : '') . '>' . s222_od_teams($e) . s222_od_cell('mw', $e) . '</li>';
    }
    $none = '<p class="s222-column-off"><b>Phiên live chưa mở</b>' . ($next ? 'Trận kế tiếp: ' . esc_html($next['home']['name'] . ' gặp ' . $next['away']['name'] . ', ' . s222_time('H:i d/m', $next['ts'])) . '.' : 'Giá trong trận hiện khi bóng lăn.') . '</p>';
    return s222_live('rail', s222_section('Giá trong trận', $html !== '' ? '<ul class="s222-column-live">' . $html . '</ul>' : $none, s222_url('odds-live'), 'Bảng live'));
}

function s222_match_head(array $m): string
{
    $e = $m['event'];
    $side = fn (array $t) => '<div class="s222-tally-team">' . s222_logo($t, 44) . '<h2>' . ($t['url'] !== '' ? '<a href="' . esc_url($t['url']) . '">' . esc_html($t['name']) . '</a>' : esc_html($t['name'])) . '</h2><b>' . esc_html($t['score'] === '' ? '–' : (string) $t['score']) . '</b></div>';
    $cells = array('Giải' => $e['league']['name'], 'Giờ đá' => s222_time('H:i d/m/Y', $e['ts']), 'Trạng thái' => $e['state'] === 'ns' ? 'Chưa đá' : $e['label'], 'Vòng' => $e['round'], 'Sân' => $e['venue'], 'Trọng tài' => $m['referee']);
    $info = '';
    foreach (array_filter($cells, fn ($v) => $v !== '') as $name => $value) {
        $info .= '<div><dt>' . $name . '</dt><dd>' . esc_html($value) . '</dd></div>';
    }
    return '<div class="s222-tally s222-is-' . $e['state'] . '"><div class="s222-tally-pair">' . $side($e['home']) . $side($e['away']) . '</div><dl class="s222-tally-info">' . $info . '</dl></div>';
}
