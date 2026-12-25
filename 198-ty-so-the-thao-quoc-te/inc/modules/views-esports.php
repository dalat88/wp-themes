<?php
defined('ABSPATH') || exit;

function s200_game_tabs(array $events): string
{
    $n = array_count_values(array_filter(array_column($events, 'game')));
    arsort($n);
    $html = '';
    foreach ($n as $game => $k) {
        $html .= '<button type="button" data-kind="' . esc_attr((string) $game) . '" aria-pressed="false">' . esc_html(S200_GAMES[$game][1]) . ' <b>' . $k . '</b></button>';
    }
    return count($n) > 1 ? '<div class="s200-kinds" role="group" aria-label="Chọn game">' . $html . '</div>' : '';
}

function s200_es_next(int $max = 12, int $days = 10): array
{
    $list = s200_es_span(0, $days);
    return s200_list(array_slice(array_values(array_filter($list['items'], fn ($e) => in_array($e['state'], array('ns', 'live'), true))), 0, $max), array('state' => $list['state'] === 'empty' ? 'ok' : $list['state'], 'at' => $list['at']));
}

function s200_view_es_day(array $args, string $tail): ?array
{
    $day = s200_day_tail($tail, -30, 25);
    if ($day === '') {
        return null;
    }
    $list = s200_es_day($day);
    $html = s200_day_nav(s200_view_key('es-day'), $day, -2, 8) . s200_live('esports', s200_stamp($list) . ($list['items']
        ? '<div class="s200-boardbox" data-board>' . s200_game_tabs($list['items']) . s200_filters($list['items']) . s200_state($list, '') . s200_game_groups($list['items']) . '<p class="s200-boardbox-none" data-none hidden>Không có trận nào khớp bộ lọc.</p></div>'
        : s200_none($list, 'Nguồn không xếp trận nào trong ' . mb_strtolower(s200_day_label($day)) . '.')), $day === s200_day(), $day);
    if (!$list['items'] && $tail === '') {
        $next = s200_es_next(12, 20);
        $past = s200_es_past(12);
        $html .= s200_section('Trận kế tiếp', $next['items'] ? s200_by_day($next['items']) : s200_gap('Đang giữa hai mùa giải', 'Nguồn chưa công bố trận nào trong 20 ngày tới.')) . s200_section('Kết quả gần nhất', $past['items'] ? s200_by_day_back($past['items']) : '', s200_url('es-results'));
    }
    return array('html' => $html, 'index' => (bool) $list['items'] || $tail === '', 'ttl' => $day === s200_day() ? 60 : 900)
        + ($tail !== '' ? array('title' => get_the_title() . ' ' . s200_time('d/m/Y', s200_day_ts($day)), 'lead' => count($list['items']) . ' trận, giờ Việt Nam.') : array());
}

function s200_by_day_back(array $events): string
{
    $html = '';
    foreach (array_reverse(s200_event_days($events), true) as $items) {
        $html .= s200_by_day($items);
    }
    return $html;
}

function s200_view_es_match(array $args, string $tail): ?array
{
    if (!preg_match('/^(\d{4})(\d{2})(\d{2})-(\d{3,10})(?:-([a-z0-9-]*))?$/D', $tail, $x) || !s200_day_ok("$x[1]-$x[2]-$x[3]")) {
        return $tail === '' ? array('go' => s200_url('es-day') ?: home_url('/')) : null;
    }
    $m = s200_es_match("$x[1]-$x[2]-$x[3]", (int) $x[4]);
    $e = $m['event'];
    if (!$e) {
        return $m['state'] === 'missing' ? null : array('title' => 'Trận đấu') + s200_problem($m, '');
    }
    if (basename(untrailingslashit($e['url'])) !== $tail) {
        return array('go' => $e['url']);
    }
    $vs = $e['home']['name'] . ' vs ' . $e['away']['name'];
    $games = '';
    foreach ($e['games'] as $g) {
        $won = $g['win'] !== '' ? $e[$g['win']]['name'] . ' thắng' : array('running' => 'Đang đấu', 'not_started' => 'Chưa bắt đầu', 'finished' => 'Đã xong')[$g['status']] ?? 'Chưa rõ';
        $games .= '<li><b>' . ucfirst(S200_GAMES[$e['game']][3] ?? 'ván') . ' ' . $g['pos'] . '</b><span>' . esc_html($won) . '</span><small>' . ($g['mins'] > 120 ? gmdate($g['mins'] >= 3600 ? 'G:i:s' : 'i:s', $g['mins']) : '') . '</small></li>';
    }
    $streams = '';
    foreach ($e['streams'] as $s) {
        $streams .= '<a href="' . esc_url($s['url']) . '" rel="nofollow noopener" target="_blank">' . s200_icon('out', 16) . esc_html($s['host'] . ($s['lang'] !== '' ? ', ' . $s['lang'] : '')) . '</a>';
    }
    $head = s200_match_top($e);
    return array(
        'title' => $vs . ', ' . $e['league']['name'] . ($e['ts'] ? ', ' . s200_time('H:i d/m/Y', $e['ts']) : ''), 'lead' => '', 'desc' => s200_event_words($e) . '. Thể thức ' . $e['format'] . ', kết quả từng ván và kênh phát.',
        'html' => s200_live('match', $head . s200_stamp($m) . s200_section('Từng ' . (S200_GAMES[$e['game']][3] ?? 'ván'), $games !== '' ? '<ol class="s200-rounds-list">' . $games . '</ol>' : '') . s200_section('Kênh phát chính thức', $streams !== '' ? '<div class="s200-streams">' . $streams . '</div>' : ''), $e['state'] === 'live'),
        'index' => $e['home']['id'] !== '' && $e['away']['id'] !== '', 'ttl' => $e['state'] === 'live' ? 60 : 900,
        'schema' => array(array('@type' => 'SportsEvent', 'name' => $vs, 'startDate' => s200_time('c', $e['ts']), 'url' => $e['url'], 'sport' => S200_GAMES[$e['game']][2] ?? 'Esports', 'eventAttendanceMode' => 'https://schema.org/OnlineEventAttendanceMode', 'location' => array('@type' => 'VirtualLocation', 'url' => $e['streams'][0]['url'] ?? $e['url']))),
    );
}

function s200_match_top(array $e): string
{
    $side = fn (array $t) => '<div class="s200-result-team' . ($t['win'] ? ' s200-result-won' : '') . '">' . s200_logo($t, 72) . '<h2>' . esc_html($t['name']) . '</h2>' . (($t['land'] ?? '') !== '' ? '<small>' . esc_html($t['land']) . '</small>' : '') . '</div>';
    $meta = array_filter(array(s200_es_round($e['stage'] ?? ''), $e['round'], $e['format'] ?? '', s200_time('H:i d/m/Y', $e['ts'])));
    return '<div class="s200-result s200-is-' . $e['state'] . '"><p class="s200-result-league">' . esc_html(trim($e['league']['name'] . ' ' . ($e['season'] ?? ''))) . '</p><div class="s200-result-row">' . $side($e['home']) . '<div class="s200-result-mid"><strong>' . esc_html($e['state'] === 'ns' ? s200_time('H:i', $e['ts']) : s200_event_score($e)) . '</strong><span>' . esc_html($e['state'] === 'ns' ? s200_day_label(s200_time('Y-m-d', $e['ts'])) : $e['label']) . '</span></div>' . $side($e['away']) . '</div><p class="s200-result-meta">' . esc_html(implode(' · ', $meta)) . '</p></div>';
}
