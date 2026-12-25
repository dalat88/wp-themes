<?php
defined('ABSPATH') || exit;

function s198_game_tabs(array $events): string
{
    $n = array_count_values(array_filter(array_column($events, 'game')));
    arsort($n);
    $html = '';
    foreach ($n as $game => $k) {
        $html .= '<button type="button" data-kind="' . esc_attr((string) $game) . '" aria-pressed="false">' . esc_html(S198_GAMES[$game][1]) . ' <b>' . $k . '</b></button>';
    }
    return count($n) > 1 ? '<div class="s198-kinds" role="group" aria-label="Chọn game">' . $html . '</div>' : '';
}

function s198_es_next(int $max = 12, int $days = 10): array
{
    $list = s198_es_span(0, $days);
    return s198_list(array_slice(array_values(array_filter($list['items'], fn ($e) => in_array($e['state'], array('ns', 'live'), true))), 0, $max), array('state' => $list['state'] === 'empty' ? 'ok' : $list['state'], 'at' => $list['at']));
}

function s198_view_es_day(array $args, string $tail): ?array
{
    $day = s198_day_tail($tail, -30, 25);
    if ($day === '') {
        return null;
    }
    $list = s198_es_day($day);
    $html = s198_day_nav(s198_view_key('es-day'), $day, -2, 8) . s198_live('esports', s198_stamp($list) . ($list['items']
        ? '<div class="s198-scoreboard" data-board>' . s198_game_tabs($list['items']) . s198_filters($list['items']) . s198_state($list, '') . s198_game_groups($list['items']) . '<p class="s198-scoreboard-none" data-none hidden>Không có trận nào khớp bộ lọc.</p></div>'
        : s198_none($list, 'Nguồn không xếp trận nào trong ' . mb_strtolower(s198_day_label($day)) . '.')), $day === s198_day(), $day);
    if (!$list['items'] && $tail === '') {
        $next = s198_es_next(12, 20);
        $past = s198_es_past(12);
        $html .= s198_section('Trận kế tiếp', $next['items'] ? s198_by_day($next['items']) : s198_gap('Đang giữa hai mùa giải', 'Nguồn chưa công bố trận nào trong 20 ngày tới.')) . s198_section('Kết quả gần nhất', $past['items'] ? s198_by_day_back($past['items']) : '', s198_url('es-results'));
    }
    return array('html' => $html, 'index' => (bool) $list['items'] || $tail === '', 'ttl' => $day === s198_day() ? 60 : 900)
        + ($tail !== '' ? array('title' => get_the_title() . ' ' . s198_time('d/m/Y', s198_day_ts($day)), 'lead' => count($list['items']) . ' trận, giờ Việt Nam.') : array());
}

function s198_by_day_back(array $events): string
{
    $html = '';
    foreach (array_reverse(s198_event_days($events), true) as $items) {
        $html .= s198_by_day($items);
    }
    return $html;
}

function s198_view_es_match(array $args, string $tail): ?array
{
    if (!preg_match('/^(\d{4})(\d{2})(\d{2})-(\d{3,10})(?:-([a-z0-9-]*))?$/D', $tail, $x) || !s198_day_ok("$x[1]-$x[2]-$x[3]")) {
        return $tail === '' ? array('go' => s198_url('es-day') ?: home_url('/')) : null;
    }
    $m = s198_es_match("$x[1]-$x[2]-$x[3]", (int) $x[4]);
    $e = $m['event'];
    if (!$e) {
        return $m['state'] === 'missing' ? null : array('title' => 'Trận đấu') + s198_problem($m, '');
    }
    if (basename(untrailingslashit($e['url'])) !== $tail) {
        return array('go' => $e['url']);
    }
    $vs = $e['home']['name'] . ' vs ' . $e['away']['name'];
    $games = '';
    foreach ($e['games'] as $g) {
        $won = $g['win'] !== '' ? $e[$g['win']]['name'] . ' thắng' : array('running' => 'Đang đấu', 'not_started' => 'Chưa bắt đầu', 'finished' => 'Đã xong')[$g['status']] ?? 'Chưa rõ';
        $games .= '<li><b>' . ucfirst(S198_GAMES[$e['game']][3] ?? 'ván') . ' ' . $g['pos'] . '</b><span>' . esc_html($won) . '</span><small>' . ($g['mins'] > 120 ? gmdate($g['mins'] >= 3600 ? 'G:i:s' : 'i:s', $g['mins']) : '') . '</small></li>';
    }
    $streams = '';
    foreach ($e['streams'] as $s) {
        $streams .= '<a href="' . esc_url($s['url']) . '" rel="nofollow noopener" target="_blank">' . s198_icon('out', 16) . esc_html($s['host'] . ($s['lang'] !== '' ? ', ' . $s['lang'] : '')) . '</a>';
    }
    $head = s198_match_top($e);
    return array(
        'title' => $vs . ', ' . $e['league']['name'] . ($e['ts'] ? ', ' . s198_time('H:i d/m/Y', $e['ts']) : ''), 'lead' => '', 'desc' => s198_event_words($e) . '. Thể thức ' . $e['format'] . ', kết quả từng ván và kênh phát.',
        'html' => s198_live('match', $head . s198_stamp($m) . s198_section('Từng ' . (S198_GAMES[$e['game']][3] ?? 'ván'), $games !== '' ? '<ol class="s198-rounds-list">' . $games . '</ol>' : '') . s198_section('Kênh phát chính thức', $streams !== '' ? '<div class="s198-streams">' . $streams . '</div>' : ''), $e['state'] === 'live'),
        'index' => $e['home']['id'] !== '' && $e['away']['id'] !== '', 'ttl' => $e['state'] === 'live' ? 60 : 900,
        'schema' => array(array('@type' => 'SportsEvent', 'name' => $vs, 'startDate' => s198_time('c', $e['ts']), 'url' => $e['url'], 'sport' => S198_GAMES[$e['game']][2] ?? 'Esports', 'eventAttendanceMode' => 'https://schema.org/OnlineEventAttendanceMode', 'location' => array('@type' => 'VirtualLocation', 'url' => $e['streams'][0]['url'] ?? $e['url']))),
    );
}

function s198_match_top(array $e): string
{
    $side = fn (array $t) => '<div class="s198-result-team' . ($t['win'] ? ' s198-result-won' : '') . '">' . s198_logo($t, 72) . '<h2>' . esc_html($t['name']) . '</h2>' . (($t['land'] ?? '') !== '' ? '<small>' . esc_html($t['land']) . '</small>' : '') . '</div>';
    $meta = array_filter(array(s198_es_round($e['stage'] ?? ''), $e['round'], $e['format'] ?? '', s198_time('H:i d/m/Y', $e['ts'])));
    return '<div class="s198-result s198-is-' . $e['state'] . '"><p class="s198-result-league">' . esc_html(trim($e['league']['name'] . ' ' . ($e['season'] ?? ''))) . '</p><div class="s198-result-row">' . $side($e['home']) . '<div class="s198-result-mid"><strong>' . esc_html($e['state'] === 'ns' ? s198_time('H:i', $e['ts']) : s198_event_score($e)) . '</strong><span>' . esc_html($e['state'] === 'ns' ? s198_day_label(s198_time('Y-m-d', $e['ts'])) : $e['label']) . '</span></div>' . $side($e['away']) . '</div><p class="s198-result-meta">' . esc_html(implode(' · ', $meta)) . '</p></div>';
}
