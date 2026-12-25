<?php
defined('ABSPATH') || exit;

function s183_game_tabs(array $events): string
{
    $n = array_count_values(array_filter(array_column($events, 'game')));
    arsort($n);
    $html = '';
    foreach ($n as $game => $k) {
        $html .= '<button type="button" data-kind="' . esc_attr((string) $game) . '" aria-pressed="false">' . esc_html(S183_GAMES[$game][1]) . ' <b>' . $k . '</b></button>';
    }
    return count($n) > 1 ? '<div class="s183-kinds" role="group" aria-label="Chọn game">' . $html . '</div>' : '';
}

function s183_game_groups(array $events): string
{
    $sets = array();
    foreach ($events as $e) {
        $sets[$e['game']][] = $e;
    }
    uasort($sets, fn ($a, $b) => count($b) <=> count($a));
    $html = '';
    foreach ($sets as $game => $items) {
        $html .= count($sets) > 1 ? '<section class="s183-sport" data-sport="' . esc_attr((string) $game) . '"><h2 class="s183-sport-name">' . esc_html(S183_GAMES[$game][2] ?? 'Game khác') . '</h2>' . s183_groups($items) . '</section>' : s183_groups($items);
    }
    return $html;
}

function s183_es_next(int $max = 12, int $days = 10): array
{
    $list = s183_es_span(0, $days);
    return s183_list(array_slice(array_values(array_filter($list['items'], fn ($e) => in_array($e['state'], array('ns', 'live'), true))), 0, $max), array('state' => $list['state'] === 'empty' ? 'ok' : $list['state'], 'at' => $list['at']));
}

function s183_view_es_day(array $args, string $tail): ?array
{
    $day = s183_day_tail($tail, -30, 25);
    if ($day === '') {
        return null;
    }
    $list = s183_es_day($day);
    $html = s183_day_nav(s183_view_key('es-day'), $day, -2, 8) . s183_live('esports', s183_stamp($list) . ($list['items']
        ? '<div class="s183-matchboard" data-board>' . s183_game_tabs($list['items']) . s183_filters($list['items']) . s183_state($list, '') . s183_game_groups($list['items']) . '<p class="s183-matchboard-none" data-none hidden>Không có trận nào khớp bộ lọc.</p></div>'
        : s183_none($list, 'Nguồn không xếp trận nào trong ' . mb_strtolower(s183_day_label($day)) . '.')), $day === s183_day(), $day);
    if (!$list['items'] && $tail === '') {
        $next = s183_es_next(12, 20);
        $past = s183_es_past(12);
        $html .= s183_section('Trận kế tiếp', $next['items'] ? s183_by_day($next['items']) : s183_gap('Đang giữa hai mùa giải', 'Nguồn chưa công bố trận nào trong 20 ngày tới.')) . s183_section('Kết quả gần nhất', $past['items'] ? s183_by_day_back($past['items']) : '', s183_url('es-results'));
    }
    return array('html' => $html, 'index' => (bool) $list['items'] || $tail === '', 'ttl' => $day === s183_day() ? 60 : 900)
        + ($tail !== '' ? array('title' => get_the_title() . ' ' . s183_time('d/m/Y', s183_day_ts($day)), 'lead' => count($list['items']) . ' trận, giờ Việt Nam.') : array());
}

function s183_by_day_back(array $events): string
{
    $html = '';
    foreach (array_reverse(s183_event_days($events), true) as $items) {
        $html .= s183_by_day($items);
    }
    return $html;
}

function s183_view_es_results(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $list = s183_es_past(80);
    $empty = $list['state'] === 'missing' ? s183_gap('Đang gom kết quả cũ', 'Trang đọc lần lượt từng ngày đã qua từ nguồn. Danh sách sẽ đầy dần trong ít phút.') : s183_none($list, 'Nguồn chưa có trận nào kết thúc trong khoảng thời gian được lưu.');
    return array('html' => s183_stamp($list) . ($list['items'] ? '<div data-board>' . s183_game_tabs($list['items']) . s183_by_day_back($list['items']) . '</div>' : $empty), 'index' => (bool) $list['items'], 'ttl' => 600);
}

function s183_rank_es(array $rank): string
{
    $rows = array();
    foreach ($rank as $i => $t) {
        $n = $t['w'] + $t['l'];
        $rows[] = array('<span class="s183-kicker"><i>' . ($i + 1) . '</i>' . s183_who($t['team']) . '</span>', $t['w'] . '-' . $t['l'], round(100 * $t['w'] / max(1, $n)) . '%', $t['mw'] . '-' . $t['ml'], s183_form_marks($t['form']));
    }
    return $rows ? s183_table(array('Đội', 'Thắng-thua', 'Tỷ lệ', 'Ván', '5 trận'), $rows) : '';
}

function s183_view_es_teams(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $list = s183_es_past(600);
    $rank = s183_es_rank($list['items'], 40);
    return array('html' => ($rank ? s183_rank_es($rank) . '<p class="s183-clue">Xếp theo số trận thắng trong dữ liệu ' . $list['days'] . ' ngày đã gom. Đây không phải bảng xếp hạng chính thức của giải.</p>' : s183_gap('Chưa đủ dữ liệu', 'Trang cần vài phút để gom kết quả các ngày đã qua.')), 'index' => (bool) $rank, 'ttl' => 900);
}

function s183_es_leagues(): array
{
    $out = array();
    foreach (array_merge(s183_es_past(600)['items'], s183_es_span(0, 10)['items']) as $e) {
        $key = $e['league']['id'] . $e['stage'] . $e['season'];
        $out[$key] ??= array('league' => $e['league'], 'game' => $e['game'], 'stage' => $e['stage'], 'season' => $e['season'], 'tier' => $e['tier'], 'prize' => $e['prize'], 'from' => $e['ts'], 'to' => $e['ts'], 'games' => 0, 'live' => 0);
        $out[$key]['games']++;
        $out[$key]['from'] = min($out[$key]['from'], $e['ts']);
        $out[$key]['to'] = max($out[$key]['to'], $e['ts']);
        $out[$key]['live'] += $e['state'] === 'live' ? 1 : 0;
    }
    uasort($out, fn ($a, $b) => $b['to'] <=> $a['to']);
    return array_values($out);
}

function s183_view_es_leagues(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $html = '';
    $set = array_slice(s183_es_leagues(), 0, 60);
    foreach ($set as $l) {
        $now = $l['to'] > time() ? ($l['from'] < time() ? 'Đang diễn ra' : 'Sắp diễn ra') : 'Đã có kết quả';
        $html .= '<article class="s183-stage"><p><span>' . esc_html(S183_GAMES[$l['game']][1] ?? '') . '</span><small>' . $now . '</small></p><h3>' . esc_html(trim($l['league']['name'] . ' ' . $l['season'])) . '</h3><p>' . esc_html(s183_es_round($l['stage'])) . '</p><dl><div><dt>Thời gian</dt><dd>' . s183_time('d/m', $l['from']) . ' – ' . s183_time('d/m', $l['to']) . '</dd></div><div><dt>Trận</dt><dd>' . $l['games'] . '</dd></div>' . (preg_match('/^[SABCD]$/', $l['tier']) ? '<div><dt>Hạng giải</dt><dd>' . esc_html($l['tier']) . '</dd></div>' : '') . ($l['prize'] !== '' ? '<div><dt>Giải thưởng</dt><dd>' . esc_html(s183_es_prize($l['prize'])) . '</dd></div>' : '') . '</dl></article>';
    }
    return array('html' => $html !== '' ? '<div class="s183-stages">' . $html . '</div>' : s183_gap('Chưa có giải nào', 'Nguồn chưa trả giải đấu trong những ngày này, hoặc trang đang gom dữ liệu cũ.'), 'index' => $html !== '', 'ttl' => 900);
}

function s183_view_es_match(array $args, string $tail): ?array
{
    if (!preg_match('/^(\d{4})(\d{2})(\d{2})-(\d{3,10})(?:-([a-z0-9-]*))?$/D', $tail, $x) || !s183_day_ok("$x[1]-$x[2]-$x[3]")) {
        return $tail === '' ? array('go' => s183_url('es-day') ?: home_url('/')) : null;
    }
    $m = s183_es_match("$x[1]-$x[2]-$x[3]", (int) $x[4]);
    $e = $m['event'];
    if (!$e) {
        return $m['state'] === 'missing' ? null : array('title' => 'Trận đấu') + s183_problem($m, '');
    }
    if (basename(untrailingslashit($e['url'])) !== $tail) {
        return array('go' => $e['url']);
    }
    $vs = $e['home']['name'] . ' vs ' . $e['away']['name'];
    $games = '';
    foreach ($e['games'] as $g) {
        $won = $g['win'] !== '' ? $e[$g['win']]['name'] . ' thắng' : array('running' => 'Đang đấu', 'not_started' => 'Chưa bắt đầu', 'finished' => 'Đã xong')[$g['status']] ?? 'Chưa rõ';
        $games .= '<li><b>' . ucfirst(S183_GAMES[$e['game']][3] ?? 'ván') . ' ' . $g['pos'] . '</b><span>' . esc_html($won) . '</span><small>' . ($g['mins'] > 120 ? gmdate($g['mins'] >= 3600 ? 'G:i:s' : 'i:s', $g['mins']) : '') . '</small></li>';
    }
    $streams = '';
    foreach ($e['streams'] as $s) {
        $streams .= '<a href="' . esc_url($s['url']) . '" rel="nofollow noopener" target="_blank">' . s183_icon('out', 16) . esc_html($s['host'] . ($s['lang'] !== '' ? ', ' . $s['lang'] : '')) . '</a>';
    }
    $head = s183_match_top($e);
    return array(
        'title' => $vs . ', ' . $e['league']['name'] . ($e['ts'] ? ', ' . s183_time('H:i d/m/Y', $e['ts']) : ''), 'lead' => '', 'desc' => s183_event_words($e) . '. Thể thức ' . $e['format'] . ', kết quả từng ván và kênh phát.',
        'html' => s183_live('match', $head . s183_stamp($m) . s183_section('Từng ' . (S183_GAMES[$e['game']][3] ?? 'ván'), $games !== '' ? '<ol class="s183-rounds-list">' . $games . '</ol>' : '') . s183_section('Kênh phát chính thức', $streams !== '' ? '<div class="s183-streams">' . $streams . '</div>' : ''), $e['state'] === 'live'),
        'index' => $e['home']['id'] !== '' && $e['away']['id'] !== '', 'ttl' => $e['state'] === 'live' ? 60 : 900,
        'schema' => array(array('@type' => 'SportsEvent', 'name' => $vs, 'startDate' => s183_time('c', $e['ts']), 'url' => $e['url'], 'sport' => S183_GAMES[$e['game']][2] ?? 'Esports', 'eventAttendanceMode' => 'https://schema.org/OnlineEventAttendanceMode', 'location' => array('@type' => 'VirtualLocation', 'url' => $e['streams'][0]['url'] ?? $e['url']))),
    );
}

function s183_match_top(array $e): string
{
    $side = fn (array $t) => '<div class="s183-points-team' . ($t['win'] ? ' s183-points-won' : '') . '">' . s183_logo($t, 72) . '<h2>' . esc_html($t['name']) . '</h2>' . (($t['land'] ?? '') !== '' ? '<small>' . esc_html($t['land']) . '</small>' : '') . '</div>';
    $meta = array_filter(array(s183_es_round($e['stage'] ?? ''), $e['round'], $e['format'] ?? '', s183_time('H:i d/m/Y', $e['ts'])));
    return '<div class="s183-points s183-is-' . $e['state'] . '"><p class="s183-points-league">' . esc_html(trim($e['league']['name'] . ' ' . ($e['season'] ?? ''))) . '</p><div class="s183-points-row">' . $side($e['home']) . '<div class="s183-points-mid"><strong>' . esc_html($e['state'] === 'ns' ? s183_time('H:i', $e['ts']) : s183_event_score($e)) . '</strong><span>' . esc_html($e['state'] === 'ns' ? s183_day_label(s183_time('Y-m-d', $e['ts'])) : $e['label']) . '</span></div>' . $side($e['away']) . '</div><p class="s183-points-meta">' . esc_html(implode(' · ', $meta)) . '</p></div>';
}
