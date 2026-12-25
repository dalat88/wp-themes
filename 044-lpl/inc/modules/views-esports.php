<?php
defined('ABSPATH') || exit;

function s184_game_tabs(array $events): string
{
    $n = array_count_values(array_filter(array_column($events, 'game')));
    arsort($n);
    $html = '';
    foreach ($n as $game => $k) {
        $html .= '<button type="button" data-kind="' . esc_attr((string) $game) . '" aria-pressed="false">' . esc_html(S184_GAMES[$game][1]) . ' <b>' . $k . '</b></button>';
    }
    return count($n) > 1 ? '<div class="s184-kinds" role="group" aria-label="Chọn game">' . $html . '</div>' : '';
}

function s184_game_groups(array $events): string
{
    $sets = array();
    foreach ($events as $e) {
        $sets[$e['game']][] = $e;
    }
    uasort($sets, fn ($a, $b) => count($b) <=> count($a));
    $html = '';
    foreach ($sets as $game => $items) {
        $html .= count($sets) > 1 ? '<section class="s184-sport" data-sport="' . esc_attr((string) $game) . '"><h2 class="s184-sport-name">' . esc_html(S184_GAMES[$game][2] ?? 'Game khác') . '</h2>' . s184_groups($items) . '</section>' : s184_groups($items);
    }
    return $html;
}

function s184_es_next(int $max = 12, int $days = 10): array
{
    $list = s184_es_span(0, $days);
    return s184_list(array_slice(array_values(array_filter($list['items'], fn ($e) => in_array($e['state'], array('ns', 'live'), true))), 0, $max), array('state' => $list['state'] === 'empty' ? 'ok' : $list['state'], 'at' => $list['at']));
}

function s184_view_es_day(array $args, string $tail): ?array
{
    $day = s184_day_tail($tail, -30, 25);
    if ($day === '') {
        return null;
    }
    $list = s184_es_day($day);
    $html = s184_day_nav(s184_view_key('es-day'), $day, -2, 8) . s184_live('esports', s184_stamp($list) . ($list['items']
        ? '<div class="s184-scoreboard" data-board>' . s184_game_tabs($list['items']) . s184_filters($list['items']) . s184_state($list, '') . s184_game_groups($list['items']) . '<p class="s184-scoreboard-none" data-none hidden>Không có trận nào khớp bộ lọc.</p></div>'
        : s184_none($list, 'Nguồn không xếp trận nào trong ' . mb_strtolower(s184_day_label($day)) . '.')), $day === s184_day(), $day);
    if (!$list['items'] && $tail === '') {
        $next = s184_es_next(12, 20);
        $past = s184_es_past(12);
        $html .= s184_section('Trận kế tiếp', $next['items'] ? s184_by_day($next['items']) : s184_gap('Đang giữa hai mùa giải', 'Nguồn chưa công bố trận nào trong 20 ngày tới.')) . s184_section('Kết quả gần nhất', $past['items'] ? s184_by_day_back($past['items']) : '', s184_url('es-results'));
    }
    return array('html' => $html, 'index' => (bool) $list['items'] || $tail === '', 'ttl' => $day === s184_day() ? 60 : 900)
        + ($tail !== '' ? array('title' => get_the_title() . ' ' . s184_time('d/m/Y', s184_day_ts($day)), 'lead' => count($list['items']) . ' trận, giờ Việt Nam.') : array());
}

function s184_by_day_back(array $events): string
{
    $html = '';
    foreach (array_reverse(s184_event_days($events), true) as $items) {
        $html .= s184_by_day($items);
    }
    return $html;
}

function s184_view_es_results(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $list = s184_es_past(80);
    $empty = $list['state'] === 'missing' ? s184_gap('Đang gom kết quả cũ', 'Trang đọc lần lượt từng ngày đã qua từ nguồn. Danh sách sẽ đầy dần trong ít phút.') : s184_none($list, 'Nguồn chưa có trận nào kết thúc trong khoảng thời gian được lưu.');
    return array('html' => s184_stamp($list) . ($list['items'] ? '<div data-board>' . s184_game_tabs($list['items']) . s184_by_day_back($list['items']) . '</div>' : $empty), 'index' => (bool) $list['items'], 'ttl' => 600);
}

function s184_rank_es(array $rank): string
{
    $rows = array();
    foreach ($rank as $i => $t) {
        $n = $t['w'] + $t['l'];
        $rows[] = array('<span class="s184-athlete"><i>' . ($i + 1) . '</i>' . s184_who($t['team']) . '</span>', $t['w'] . '-' . $t['l'], round(100 * $t['w'] / max(1, $n)) . '%', $t['mw'] . '-' . $t['ml'], s184_form_marks($t['form']));
    }
    return $rows ? s184_table(array('Đội', 'Thắng-thua', 'Tỷ lệ', 'Ván', '5 trận'), $rows) : '';
}

function s184_view_es_teams(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $list = s184_es_past(600);
    $rank = s184_es_rank($list['items'], 40);
    return array('html' => ($rank ? s184_rank_es($rank) . '<p class="s184-notehint">Xếp theo số trận thắng trong dữ liệu ' . $list['days'] . ' ngày đã gom. Đây không phải bảng xếp hạng chính thức của giải.</p>' : s184_gap('Chưa đủ dữ liệu', 'Trang cần vài phút để gom kết quả các ngày đã qua.')), 'index' => (bool) $rank, 'ttl' => 900);
}

function s184_es_leagues(): array
{
    $out = array();
    foreach (array_merge(s184_es_past(600)['items'], s184_es_span(0, 10)['items']) as $e) {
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

function s184_view_es_leagues(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $html = '';
    $set = array_slice(s184_es_leagues(), 0, 60);
    foreach ($set as $l) {
        $now = $l['to'] > time() ? ($l['from'] < time() ? 'Đang diễn ra' : 'Sắp diễn ra') : 'Đã có kết quả';
        $html .= '<article class="s184-stage"><p><span>' . esc_html(S184_GAMES[$l['game']][1] ?? '') . '</span><small>' . $now . '</small></p><h3>' . esc_html(trim($l['league']['name'] . ' ' . $l['season'])) . '</h3><p>' . esc_html(s184_es_round($l['stage'])) . '</p><dl><div><dt>Thời gian</dt><dd>' . s184_time('d/m', $l['from']) . ' – ' . s184_time('d/m', $l['to']) . '</dd></div><div><dt>Trận</dt><dd>' . $l['games'] . '</dd></div>' . (preg_match('/^[SABCD]$/', $l['tier']) ? '<div><dt>Hạng giải</dt><dd>' . esc_html($l['tier']) . '</dd></div>' : '') . ($l['prize'] !== '' ? '<div><dt>Giải thưởng</dt><dd>' . esc_html(s184_es_prize($l['prize'])) . '</dd></div>' : '') . '</dl></article>';
    }
    return array('html' => $html !== '' ? '<div class="s184-stages">' . $html . '</div>' : s184_gap('Chưa có giải nào', 'Nguồn chưa trả giải đấu trong những ngày này, hoặc trang đang gom dữ liệu cũ.'), 'index' => $html !== '', 'ttl' => 900);
}

function s184_view_es_match(array $args, string $tail): ?array
{
    if (!preg_match('/^(\d{4})(\d{2})(\d{2})-(\d{3,10})(?:-([a-z0-9-]*))?$/D', $tail, $x) || !s184_day_ok("$x[1]-$x[2]-$x[3]")) {
        return $tail === '' ? array('go' => s184_url('es-day') ?: home_url('/')) : null;
    }
    $m = s184_es_match("$x[1]-$x[2]-$x[3]", (int) $x[4]);
    $e = $m['event'];
    if (!$e) {
        return $m['state'] === 'missing' ? null : array('title' => 'Trận đấu') + s184_problem($m, '');
    }
    if (basename(untrailingslashit($e['url'])) !== $tail) {
        return array('go' => $e['url']);
    }
    $vs = $e['home']['name'] . ' vs ' . $e['away']['name'];
    $games = '';
    foreach ($e['games'] as $g) {
        $won = $g['win'] !== '' ? $e[$g['win']]['name'] . ' thắng' : array('running' => 'Đang đấu', 'not_started' => 'Chưa bắt đầu', 'finished' => 'Đã xong')[$g['status']] ?? 'Chưa rõ';
        $games .= '<li><b>' . ucfirst(S184_GAMES[$e['game']][3] ?? 'ván') . ' ' . $g['pos'] . '</b><span>' . esc_html($won) . '</span><small>' . ($g['mins'] > 120 ? gmdate($g['mins'] >= 3600 ? 'G:i:s' : 'i:s', $g['mins']) : '') . '</small></li>';
    }
    $streams = '';
    foreach ($e['streams'] as $s) {
        $streams .= '<a href="' . esc_url($s['url']) . '" rel="nofollow noopener" target="_blank">' . s184_icon('out', 16) . esc_html($s['host'] . ($s['lang'] !== '' ? ', ' . $s['lang'] : '')) . '</a>';
    }
    $head = s184_match_top($e);
    return array(
        'title' => $vs . ', ' . $e['league']['name'] . ($e['ts'] ? ', ' . s184_time('H:i d/m/Y', $e['ts']) : ''), 'lead' => '', 'desc' => s184_event_words($e) . '. Thể thức ' . $e['format'] . ', kết quả từng ván và kênh phát.',
        'html' => s184_live('match', $head . s184_stamp($m) . s184_section('Từng ' . (S184_GAMES[$e['game']][3] ?? 'ván'), $games !== '' ? '<ol class="s184-rounds-list">' . $games . '</ol>' : '') . s184_section('Kênh phát chính thức', $streams !== '' ? '<div class="s184-streams">' . $streams . '</div>' : ''), $e['state'] === 'live'),
        'index' => $e['home']['id'] !== '' && $e['away']['id'] !== '', 'ttl' => $e['state'] === 'live' ? 60 : 900,
        'schema' => array(array('@type' => 'SportsEvent', 'name' => $vs, 'startDate' => s184_time('c', $e['ts']), 'url' => $e['url'], 'sport' => S184_GAMES[$e['game']][2] ?? 'Esports', 'eventAttendanceMode' => 'https://schema.org/OnlineEventAttendanceMode', 'location' => array('@type' => 'VirtualLocation', 'url' => $e['streams'][0]['url'] ?? $e['url']))),
    );
}

function s184_match_top(array $e): string
{
    $side = fn (array $t) => '<div class="s184-scoreline-team' . ($t['win'] ? ' s184-scoreline-won' : '') . '">' . s184_logo($t, 72) . '<h2>' . esc_html($t['name']) . '</h2>' . (($t['land'] ?? '') !== '' ? '<small>' . esc_html($t['land']) . '</small>' : '') . '</div>';
    $meta = array_filter(array(s184_es_round($e['stage'] ?? ''), $e['round'], $e['format'] ?? '', s184_time('H:i d/m/Y', $e['ts'])));
    return '<div class="s184-scoreline s184-is-' . $e['state'] . '"><p class="s184-scoreline-league">' . esc_html(trim($e['league']['name'] . ' ' . ($e['season'] ?? ''))) . '</p><div class="s184-scoreline-row">' . $side($e['home']) . '<div class="s184-scoreline-mid"><strong>' . esc_html($e['state'] === 'ns' ? s184_time('H:i', $e['ts']) : s184_event_score($e)) . '</strong><span>' . esc_html($e['state'] === 'ns' ? s184_day_label(s184_time('Y-m-d', $e['ts'])) : $e['label']) . '</span></div>' . $side($e['away']) . '</div><p class="s184-scoreline-meta">' . esc_html(implode(' · ', $meta)) . '</p></div>';
}
