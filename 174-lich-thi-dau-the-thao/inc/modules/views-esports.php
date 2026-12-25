<?php
defined('ABSPATH') || exit;

function s197_game_tabs(array $events): string
{
    $n = array_count_values(array_filter(array_column($events, 'game')));
    arsort($n);
    $html = '';
    foreach ($n as $game => $k) {
        $html .= '<button type="button" data-kind="' . esc_attr((string) $game) . '" aria-pressed="false">' . esc_html(S197_GAMES[$game][1]) . ' <b>' . $k . '</b></button>';
    }
    return count($n) > 1 ? '<div class="s197-kinds" role="group" aria-label="Chọn game">' . $html . '</div>' : '';
}

function s197_es_next(int $max = 12, int $days = 10): array
{
    $list = s197_es_span(0, $days);
    return s197_list(array_slice(array_values(array_filter($list['items'], fn ($e) => in_array($e['state'], array('ns', 'live'), true))), 0, $max), array('state' => $list['state'] === 'empty' ? 'ok' : $list['state'], 'at' => $list['at']));
}

function s197_view_es_day(array $args, string $tail): ?array
{
    $day = s197_day_tail($tail, -30, 25);
    if ($day === '') {
        return null;
    }
    $list = s197_es_day($day);
    $html = s197_day_nav(s197_view_key('es-day'), $day, -2, 8) . s197_live('esports', s197_stamp($list) . ($list['items']
        ? '<div class="s197-scoreboard" data-board>' . s197_game_tabs($list['items']) . s197_filters($list['items']) . s197_state($list, '') . s197_game_groups($list['items']) . '<p class="s197-scoreboard-none" data-none hidden>Không có trận nào khớp bộ lọc.</p></div>'
        : s197_none($list, 'Nguồn không xếp trận nào trong ' . mb_strtolower(s197_day_label($day)) . '.')), $day === s197_day(), $day);
    if (!$list['items'] && $tail === '') {
        $next = s197_es_next(12, 20);
        $past = s197_es_past(12);
        $html .= s197_section('Trận kế tiếp', $next['items'] ? s197_by_day($next['items']) : s197_gap('Đang giữa hai mùa giải', 'Nguồn chưa công bố trận nào trong 20 ngày tới.')) . s197_section('Kết quả gần nhất', $past['items'] ? s197_by_day_back($past['items']) : '', s197_url('es-results'));
    }
    return array('html' => $html, 'index' => (bool) $list['items'] || $tail === '', 'ttl' => $day === s197_day() ? 60 : 900)
        + ($tail !== '' ? array('title' => get_the_title() . ' ' . s197_time('d/m/Y', s197_day_ts($day)), 'lead' => count($list['items']) . ' trận, giờ Việt Nam.') : array());
}

function s197_by_day_back(array $events): string
{
    $html = '';
    foreach (array_reverse(s197_event_days($events), true) as $items) {
        $html .= s197_by_day($items);
    }
    return $html;
}

function s197_view_es_match(array $args, string $tail): ?array
{
    if (!preg_match('/^(\d{4})(\d{2})(\d{2})-(\d{3,10})(?:-([a-z0-9-]*))?$/D', $tail, $x) || !s197_day_ok("$x[1]-$x[2]-$x[3]")) {
        return $tail === '' ? array('go' => s197_url('es-day') ?: home_url('/')) : null;
    }
    $m = s197_es_match("$x[1]-$x[2]-$x[3]", (int) $x[4]);
    $e = $m['event'];
    if (!$e) {
        return $m['state'] === 'missing' ? null : array('title' => 'Trận đấu') + s197_problem($m, '');
    }
    if (basename(untrailingslashit($e['url'])) !== $tail) {
        return array('go' => $e['url']);
    }
    $vs = $e['home']['name'] . ' vs ' . $e['away']['name'];
    $games = '';
    foreach ($e['games'] as $g) {
        $won = $g['win'] !== '' ? $e[$g['win']]['name'] . ' thắng' : array('running' => 'Đang đấu', 'not_started' => 'Chưa bắt đầu', 'finished' => 'Đã xong')[$g['status']] ?? 'Chưa rõ';
        $games .= '<li><b>' . ucfirst(S197_GAMES[$e['game']][3] ?? 'ván') . ' ' . $g['pos'] . '</b><span>' . esc_html($won) . '</span><small>' . ($g['mins'] > 120 ? gmdate($g['mins'] >= 3600 ? 'G:i:s' : 'i:s', $g['mins']) : '') . '</small></li>';
    }
    $streams = '';
    foreach ($e['streams'] as $s) {
        $streams .= '<a href="' . esc_url($s['url']) . '" rel="nofollow noopener" target="_blank">' . s197_icon('out', 16) . esc_html($s['host'] . ($s['lang'] !== '' ? ', ' . $s['lang'] : '')) . '</a>';
    }
    $head = s197_match_top($e);
    return array(
        'title' => $vs . ', ' . $e['league']['name'] . ($e['ts'] ? ', ' . s197_time('H:i d/m/Y', $e['ts']) : ''), 'lead' => '', 'desc' => s197_event_words($e) . '. Thể thức ' . $e['format'] . ', kết quả từng ván và kênh phát.',
        'html' => s197_live('match', $head . s197_stamp($m) . s197_section('Từng ' . (S197_GAMES[$e['game']][3] ?? 'ván'), $games !== '' ? '<ol class="s197-rounds-list">' . $games . '</ol>' : '') . s197_section('Kênh phát chính thức', $streams !== '' ? '<div class="s197-streams">' . $streams . '</div>' : ''), $e['state'] === 'live'),
        'index' => $e['home']['id'] !== '' && $e['away']['id'] !== '', 'ttl' => $e['state'] === 'live' ? 60 : 900,
        'schema' => array(array('@type' => 'SportsEvent', 'name' => $vs, 'startDate' => s197_time('c', $e['ts']), 'url' => $e['url'], 'sport' => S197_GAMES[$e['game']][2] ?? 'Esports', 'eventAttendanceMode' => 'https://schema.org/OnlineEventAttendanceMode', 'location' => array('@type' => 'VirtualLocation', 'url' => $e['streams'][0]['url'] ?? $e['url']))),
    );
}

function s197_match_top(array $e): string
{
    $side = fn (array $t) => '<div class="s197-points-team' . ($t['win'] ? ' s197-points-won' : '') . '">' . s197_logo($t, 72) . '<h2>' . esc_html($t['name']) . '</h2>' . (($t['land'] ?? '') !== '' ? '<small>' . esc_html($t['land']) . '</small>' : '') . '</div>';
    $meta = array_filter(array(s197_es_round($e['stage'] ?? ''), $e['round'], $e['format'] ?? '', s197_time('H:i d/m/Y', $e['ts'])));
    return '<div class="s197-points s197-is-' . $e['state'] . '"><p class="s197-points-league">' . esc_html(trim($e['league']['name'] . ' ' . ($e['season'] ?? ''))) . '</p><div class="s197-points-row">' . $side($e['home']) . '<div class="s197-points-mid"><strong>' . esc_html($e['state'] === 'ns' ? s197_time('H:i', $e['ts']) : s197_event_score($e)) . '</strong><span>' . esc_html($e['state'] === 'ns' ? s197_day_label(s197_time('Y-m-d', $e['ts'])) : $e['label']) . '</span></div>' . $side($e['away']) . '</div><p class="s197-points-meta">' . esc_html(implode(' · ', $meta)) . '</p></div>';
}
