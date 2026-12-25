<?php
defined('ABSPATH') || exit;

function s207_view_live(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $live = s207_fb_live();
    $next = s207_fb_hot(1000);
    $next = s207_list(array_slice(s207_event_pick($next['items'], 'ns'), 0, 24), $next);
    $html = s207_live('live', s207_stamp($live) . ($live['items'] ? s207_board($live, '') : s207_state($live, 'Lúc này không có trận nào đang đá. Các trận gần giờ bóng lăn nhất ở ngay bên dưới.')));
    return array('html' => $html . s207_section('Sắp bóng lăn', $next['items'] ? s207_by_day($next['items']) : s207_state($next, 'Nguồn chưa có trận sắp diễn ra.'), s207_url('fixtures')), 'ttl' => 30);
}

function s207_view_fixtures(array $args, string $tail): ?array
{
    $day = s207_day_tail($tail, -1, 13);
    if ($day === '') {
        return null;
    }
    $day = $tail === '' && !empty($args['offset']) ? s207_day((int) $args['offset']) : $day;
    $list = s207_fb_day($day);
    $key = s207_view_key('fixtures');
    $label = s207_day_label($day);
    return array(
        'html' => s207_day_nav($key, $day, -1, 7) . s207_live('day', s207_stamp($list) . s207_board($list, 'Nguồn chưa xếp trận nào cho ' . $label . '.'), $day === s207_day(), $day),
        'index' => (bool) $list['items'], 'ttl' => $day === s207_day() ? 45 : 600,
    ) + ($tail !== '' ? array('title' => 'Lịch bóng đá ' . s207_weekday($day) . ' ' . s207_time('d/m/Y', s207_day_ts($day)), 'lead' => count($list['items']) . ' trận theo giờ Việt Nam.') : array());
}

function s207_view_results(array $args, string $tail): ?array
{
    $day = s207_day_tail($tail, -45, 0);
    if ($day === '') {
        return null;
    }
    $all = s207_fb_day($day);
    $list = s207_list(s207_event_pick($all['items'], 'ft'), $all);
    if ($tail === '' && !$list['items'] && $all['state'] !== 'error') {
        $day = s207_day(-1);
        $all = s207_fb_day($day);
        $list = s207_list(s207_event_pick($all['items'], 'ft'), $all);
    }
    $n = s207_fb_totals($list['items']);
    $open = s207_event_counts($all['items'])['unk'];
    return array(
        'html' => s207_day_nav(s207_view_key('results'), $day, -10, 0) . s207_live('results', s207_stamp($list)
            . ($n['done'] ? s207_numbers(array(array('Trận đã xong', $n['done']), array('Bàn thắng', $n['goals']), array('Bàn mỗi trận', s207_number($n['goals'] / $n['done'], 2)), array('Chủ nhà thắng', round(100 * $n['home'] / $n['done']) . '%'))) : '')
            . ($open ? s207_gap($open . ' trận chưa có tỷ số chốt', 'Nguồn chưa xác nhận kết quả cuối cùng nên các trận này không nằm trong danh sách và không được tính vào số liệu.') : '')
            . s207_board($list, 'Chưa có trận nào kết thúc trong ' . s207_day_label($day) . '.', 0, false), $day === s207_day(), $day),
        'index' => (bool) $list['items'], 'ttl' => $day === s207_day() ? 60 : 3600,
    ) + ($tail !== '' ? array('title' => 'Kết quả bóng đá ' . s207_weekday($day) . ' ' . s207_time('d/m/Y', s207_day_ts($day)), 'lead' => $n['done'] . ' trận đã chốt tỷ số.') : array());
}

function s207_top_leagues(): array
{
    $all = s207_fb_leagues()['items'];
    $out = array();
    foreach (S207_SITE['top_leagues'] as $id) {
        if (isset($all[$id])) {
            $out[$id] = $all[$id];
        }
    }
    return $out;
}

function s207_league_tabs(string $view, int $here): string
{
    $tabs = array();
    foreach (s207_top_leagues() as $id => $l) {
        $tabs[] = array($l['name'], s207_url($view, array($id, $l['name'])), $id === $here);
    }
    return s207_tabs($tabs, 'Chọn giải');
}

function s207_league_pick(string $view, array $args, string $tail): ?array
{
    if (!empty($args['league'])) {
        return $tail === '' ? array((int) $args['league'], false) : null;
    }
    if ($tail === '') {
        return array((int) S207_SITE['top_leagues'][0], false);
    }
    [$id, $slug] = s207_tail_id($tail);
    $league = $id ? (s207_fb_leagues()['items'][$id] ?? null) : null;
    if (!$league && $id && s207_fb_leagues()['items']) {
        return null;
    }
    if ($league && $slug !== s207_slug($league['name'])) {
        return array($id, true, 'go' => s207_url($view, array($id, $league['name'])));
    }
    return $id ? array($id, true) : null;
}

function s207_rank_keys(array $group): string
{
    $keys = array();
    foreach ($group['rows'] as $r) {
        if ($r['zone'][0] !== '') {
            $keys[$r['zone'][1]] = $r['zone'][0];
        }
    }
    $html = '';
    foreach ($keys as $name => $kind) {
        $html .= '<li class="s207-key-' . $kind . '">' . esc_html((string) $name) . '</li>';
    }
    return $html === '' ? '' : '<ul class="s207-keys">' . $html . '</ul>';
}

function s207_rank_all(array $table): string
{
    $html = '';
    foreach ($table['items'] as $group) {
        $html .= '<div class="s207-rank-box">' . s207_rank_table($group, (int) $table['league']['id']) . '</div>';
    }
    return $html === '' ? s207_state($table, 'Giải này chưa có bảng xếp hạng ở mùa hiện tại.') : s207_state($table, '') . (count($table['items']) > 1 ? '<div class="s207-rank-many">' . $html . '</div>' : $html) . s207_rank_keys($table['items'][0]);
}

function s207_view_standings(array $args, string $tail): ?array
{
    $pick = s207_league_pick('standings', $args, $tail);
    if (!$pick || isset($pick['go'])) {
        return $pick;
    }
    $table = s207_fb_table($pick[0]);
    $season = $table['season'] ? s207_fb_season_name($pick[0], $table['season']) : '';
    return array(
        'html' => (empty($args['league']) ? s207_league_tabs('standings', $pick[0]) : '') . '<h2 class="s207-view-name">' . esc_html($table['league']['name']) . ($season !== '' ? ' <small>mùa ' . esc_html($season) . '</small>' : '') . '</h2>' . s207_stamp($table) . s207_rank_all($table),
        'index' => (bool) $table['items'],
    ) + ($pick[1] ? array('title' => 'Bảng xếp hạng ' . $table['league']['name'] . ($season !== '' ? ' ' . $season : ''), 'lead' => 'Thứ hạng, hiệu số và phong độ năm trận gần nhất của ' . $table['league']['name'] . '.') : array());
}

function s207_view_leagues(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $list = s207_fb_leagues();
    $lands = array();
    foreach ($list['items'] as $l) {
        $lands[$l['country']][] = $l;
    }
    uksort($lands, fn ($a, $b) => strnatcasecmp(remove_accents($a), remove_accents($b)));
    $link = fn ($l) => '<a href="' . esc_url($l['url'] ?: s207_url('standings', array($l['id'], $l['name']))) . '" data-find="' . esc_attr(remove_accents(mb_strtolower($l['name'] . ' ' . $l['country']))) . '">' . esc_html($l['name']) . '</a>';
    $top = '';
    foreach (s207_top_leagues() as $l) {
        $top .= '<a class="s207-division-card" href="' . esc_url($l['url'] ?: s207_url('standings', array($l['id'], $l['name']))) . '">' . ($l['logo'] !== '' ? '<img src="' . esc_url($l['logo']) . '" alt="" width="40" height="40" loading="lazy" decoding="async">' : '') . '<b>' . esc_html($l['name']) . '</b><small>' . esc_html($l['country']) . '</small></a>';
    }
    $html = '';
    foreach ($lands as $land => $items) {
        $flag = $items[0]['flag'] !== '' ? s207_flag($items[0]['flag'], (string) $land) : '';
        $html .= '<details class="s207-land" data-group><summary>' . $flag . '<span>' . esc_html((string) $land) . '</span><small>' . count($items) . '</small></summary><div class="s207-land-list">' . implode('', array_map($link, $items)) . '</div></details>';
    }
    return array('html' => '<div class="s207-division-cards">' . $top . '</div>' . s207_state($list, 'Nguồn chưa trả danh mục giải.') . '<div data-board><div class="s207-sieve"><label class="s207-sieve-find">' . s207_icon('search', 18) . '<span class="s207-sr">Tìm giải</span><input type="search" data-find-input placeholder="Tìm trong ' . count($list['items']) . ' giải" autocomplete="off"></label></div><div class="s207-lands">' . $html . '</div><p class="s207-scoreboard-none" data-none hidden>Không có giải nào khớp.</p></div>', 'ttl' => 3600);
}

function s207_league_links(int $id, string $name, string $here): string
{
    $tabs = array();
    foreach (array('league' => 'Tổng quan', 'rounds' => 'Vòng đấu', 'standings' => 'Bảng xếp hạng', 'scorers' => 'Ghi bàn', 'stats' => 'Số liệu', 'form' => 'Phong độ') as $view => $label) {
        $tabs[] = array($label, s207_url($view, array($id, $name)), $view === $here);
    }
    return s207_tabs($tabs, 'Mục của ' . $name);
}

function s207_view_league(array $args, string $tail): ?array
{
    if ($tail === '' && empty($args['league'])) {
        $go = s207_url('leagues');
        return $go !== '' ? array('go' => $go) : s207_view_leagues($args, $tail);
    }
    $pick = s207_league_pick('league', $args, $tail);
    if (!$pick || isset($pick['go'])) {
        return $pick;
    }
    $id = $pick[0];
    $season = s207_fb_league($id);
    $table = s207_fb_table($id);
    $name = $table['items'] || !$season['items'] ? $table['league']['name'] : $season['league']['name'];
    $live = s207_event_pick($season['items'], 'live');
    $next = array_slice(s207_event_pick($season['items'], 'ns'), 0, 10);
    $done = array_reverse(array_slice(s207_event_pick($season['items'], 'ft'), -10));
    $n = s207_fb_totals($season['items']);
    $links = s207_league_links($id, $name, 'league');
    $year = s207_fb_season_name($id, $season['season']);
    $more = s207_url('standings', array($id, $name));
    $rank = $more !== '' ? s207_rank_table($table['items'][0] ?? array('rows' => array(), 'name' => ''), $id, 10, false) : implode('', array_map(fn ($group) => s207_rank_table($group, $id, 0, false), $table['items']));
    return array(
        'html' => $links . s207_state($season, '') . ($n['done'] ? s207_numbers(array(array('Mùa', preg_replace('/^20(?=\d\d\/)/', '', $year)), array('Trận đã đá', $n['done']), array('Bàn thắng', $n['goals']), array('Bàn mỗi trận', s207_number($n['goals'] / $n['done'], 2)))) : '') . s207_fb_open($season['items'])
            . '<div class="s207-two"><div>' . ($live ? s207_section('Đang đá', s207_by_day($live)) : '') . s207_section('Sắp tới', $next ? s207_by_day($next) : s207_none($season, 'Giải chưa có trận nào sắp diễn ra.'), s207_url('rounds', array($id, $name)), 'Từng vòng') . s207_section('Vừa xong', $done ? s207_by_day($done, true) : '') . '</div><div>'
            . s207_section('Bảng xếp hạng', $table['items'] ? $rank : s207_state($table, 'Giải này không có bảng xếp hạng.'), $more, 'Đầy đủ') . '</div></div>',
        'index' => (bool) ($season['items'] || $table['items']),
    ) + ($pick[1] ? array('title' => $name . ' ' . $year, 'lead' => 'Lịch đấu, kết quả và thứ hạng ' . $name . ' mùa ' . $year . '.', 'crumbs' => array(array(get_the_title(s207_view_page(s207_view_key('leagues') ?: s207_view_key('league'))), s207_url('leagues') ?: s207_url('league')))) : array());
}

function s207_view_stats(array $args, string $tail): ?array
{
    $pick = s207_league_pick('stats', $args, $tail);
    if (!$pick || isset($pick['go'])) {
        return $pick;
    }
    $teams = s207_fb_teams($pick[0]);
    $all = s207_fb_league($pick[0])['items'];
    $n = s207_fb_totals(s207_fb_counted($all));
    $left = count(s207_event_pick($all, 'ft')) - $n['done'];
    $name = $teams['league']['name'];
    $html = s207_league_tabs('stats', $pick[0]) . '<h2 class="s207-view-name">' . esc_html($name) . ' <small>mùa ' . esc_html(s207_fb_season_name($pick[0], $teams['season'])) . '</small></h2>';
    if (!$n['done']) {
        return array('html' => $html . s207_state($teams, 'Mùa này chưa có trận nào kết thúc để thống kê.'), 'index' => false);
    }
    $pct = fn ($v) => round(100 * $v / $n['done']) . '%';
    $html .= s207_state($teams, '') . s207_numbers(array(array('Trận đã chốt', $n['done']), array('Bàn mỗi trận', s207_number($n['goals'] / $n['done'], 2)), array('Trên 2,5 bàn', $pct($n['over'])), array('Hai đội cùng ghi', $pct($n['both']))))
        . s207_section('Kết quả chia theo sân', s207_meter(100 * $n['home'] / $n['done'], 'Chủ nhà thắng') . s207_meter(100 * $n['draw'] / $n['done'], 'Hoà') . s207_meter(100 * $n['away'] / $n['done'], 'Khách thắng'));
    $scores = array();
    foreach (array_slice($n['scores'], 0, 8, true) as $score => $k) {
        $scores[] = s207_meter(100 * $k / $n['done'], (string) $score, $k . ' trận');
    }
    $html .= s207_section('Tỷ số hay gặp', implode('', $scores)) . s207_section('Từng đội', s207_team_table($teams['items']));
    $html .= ($left ? '<p class="s207-clue">Không tính ' . $left . ' trận play-off, chung kết hoặc xử thua.</p>' : '') . s207_fb_open($all);
    return array('html' => $html, 'ttl' => 900) + ($pick[1] ? array('title' => 'Thống kê ' . $name . ' ' . s207_fb_season_name($pick[0], $teams['season']), 'lead' => 'Bàn thắng, tỷ số hay gặp và số liệu từng đội sau ' . $n['done'] . ' trận.') : array());
}

function s207_team_table(array $teams, int $max = 0): string
{
    uasort($teams, fn ($a, $b) => $b['gf'] / max(1, $b['pl']) <=> $a['gf'] / max(1, $a['pl']));
    $rows = array();
    foreach ($max ? array_slice($teams, 0, $max) : $teams as $t) {
        $p = max(1, $t['pl']);
        $rows[] = array(s207_who($t['team']), (string) $t['pl'], s207_number($t['gf'] / $p, 2), s207_number($t['ga'] / $p, 2), (string) $t['clean'], round(100 * $t['over'] / $p) . '%', round(100 * $t['both'] / $p) . '%');
    }
    return s207_table(array('Đội', 'Trận', 'Ghi/trận', 'Thủng/trận', 'Sạch lưới', 'Trên 2,5', 'Cùng ghi'), $rows);
}

function s207_match_stats(array $m): string
{
    $html = '';
    foreach ($m['stats'] as $s) {
        $a = (float) str_replace('%', '', $s['home']);
        $b = (float) str_replace('%', '', $s['away']);
        $sum = $a + $b;
        $html .= '<div class="s207-faceoff"><b>' . esc_html($s['home']) . '</b><span>' . esc_html($s['name']) . '</span><b>' . esc_html($s['away']) . '</b><meter min="0" max="100" value="' . ($sum > 0 ? round(100 * $a / $sum) : 50) . '" aria-label="' . esc_attr($s['name'] . ': ' . $s['home'] . ' và ' . $s['away']) . '"></meter></div>';
    }
    return $html;
}

function s207_match_events(array $m): string
{
    $html = '';
    foreach ($m['events'] as $e) {
        $html .= '<li class="s207-beat s207-beat-' . $e['side'] . ' s207-beat-' . $e['kind'] . '"><time>' . esc_html($e['min']) . '</time><span><b>' . esc_html($e['player']) . '</b><small>' . esc_html($e['text'] . ($e['other'] !== '' ? ($e['kind'] === 'goal' ? ', kiến tạo ' : ', ') . $e['other'] : '')) . '</small></span></li>';
    }
    return $html === '' ? '' : '<ol class="s207-beats">' . $html . '</ol>';
}

function s207_match_lineups(array $m): string
{
    $html = '';
    foreach (array('home', 'away') as $side) {
        $set = $m['lineups'][$side] ?? null;
        if (!$set || !$set['xi']) {
            continue;
        }
        $list = fn (array $rows) => implode('', array_map(fn ($r) => '<li><i>' . esc_html((string) ($r['num'] ?? '')) . '</i>' . esc_html((string) ($r['name'] ?? '')) . ' <small>' . (array('G' => 'Thủ môn', 'D' => 'Hậu vệ', 'M' => 'Tiền vệ', 'F' => 'Tiền đạo')[$r['pos'] ?? ''] ?? '') . '</small></li>', $rows));
        $html .= '<div class="s207-squad"><h3>' . esc_html($m['event'][$side]['name']) . ' <small>' . esc_html($set['shape']) . '</small></h3>' . s207_pitch($set) . '<ol class="s207-squad-list">' . $list($set['xi']) . '</ol>' . ($set['subs'] ? '<details><summary>Dự bị (' . count($set['subs']) . ')</summary><ol class="s207-squad-list">' . $list($set['subs']) . '</ol></details>' : '') . ($set['coach'] !== '' ? '<p class="s207-squad-coach">Huấn luyện viên: ' . esc_html($set['coach']) . '</p>' : '') . '</div>';
    }
    return $html === '' ? '' : '<div class="s207-squads">' . $html . '</div>';
}

function s207_short_name(string $name): string
{
    $family = array('Nguyen', 'Tran', 'Le', 'Pham', 'Hoang', 'Huynh', 'Phan', 'Bui', 'Dinh', 'Doan', 'Luong', 'Truong', 'Duong', 'Trinh', 'Ngo');
    $words = explode(' ', trim($name));
    while (count($words) > 2 && in_array(end($words), $family, true) && !in_array($words[0], $family, true)) {
        array_pop($words);
    }
    return (string) end($words);
}

function s207_pitch(array $set): string
{
    $lines = array();
    foreach ($set['xi'] as $r) {
        if (preg_match('/^(\d+):(\d+)$/', (string) ($r['grid'] ?? ''), $m)) {
            $lines[(int) $m[1]][(int) $m[2]] = $r;
        }
    }
    if (count($lines) < 3) {
        return '';
    }
    ksort($lines);
    $html = '';
    foreach ($lines as $row) {
        ksort($row);
        $cells = '';
        foreach ($row as $r) {
            $cells .= '<li><i>' . esc_html((string) ($r['num'] ?? '')) . '</i><span>' . esc_html(s207_short_name((string) $r['name'])) . '</span></li>';
        }
        $html .= '<ul>' . $cells . '</ul>';
    }
    return '<div class="s207-pitch" aria-hidden="true">' . $html . '</div>';
}

function s207_match_players(array $m, int $max = 12): string
{
    $set = array_filter($m['players'], fn ($p) => (float) $p['rating'] > 0);
    usort($set, fn ($a, $b) => (float) $b['rating'] <=> (float) $a['rating']);
    $rows = array();
    foreach (array_slice($set, 0, $max) as $p) {
        $photo = $p['photo'] !== '' ? '<img class="s207-face" src="' . esc_url($p['photo']) . '" alt="" width="32" height="32" loading="lazy" decoding="async">' : '';
        $rows[] = array('<span class="s207-kicker">' . $photo . '<span><b>' . esc_html($p['name']) . '</b><small>' . esc_html($m['event'][$p['side']]['name']) . '</small></span></span>', '<b>' . esc_html(s207_number($p['rating'], 1)) . '</b>', (string) (int) $p['mins'], (int) $p['goals'] . '/' . (int) $p['assists'], (int) $p['shots_on'] . '/' . (int) $p['shots'], (string) (int) $p['key_passes']);
    }
    return $rows ? s207_table(array('Cầu thủ', 'Điểm', 'Phút', 'Bàn/kiến tạo', 'Trúng đích/sút', 'Chuyền tạo cơ hội'), $rows) : '';
}

function s207_chance(array $percent, array $names): string
{
    $html = '';
    foreach (array('home', 'draw', 'away') as $i => $side) {
        $html .= '<li class="s207-possibility-' . $side . '"><b>' . round($percent[$i]) . '%</b><span>' . esc_html($names[$i]) . '</span><meter min="0" max="100" value="' . round($percent[$i]) . '"></meter></li>';
    }
    return '<ul class="s207-possibility">' . $html . '</ul>';
}

function s207_h2h_count(array $m): array
{
    $n = array('home' => 0, 'draw' => 0, 'away' => 0, 'goals' => 0, 'all' => 0);
    foreach ($m['h2h'] as $e) {
        if ($e['state'] !== 'ft' || $e['home']['score'] === '') {
            continue;
        }
        $n['all']++;
        $n['goals'] += (int) $e['home']['score'] + (int) $e['away']['score'];
        $won = $e['home']['win'] ? $e['home']['id'] : ($e['away']['win'] ? $e['away']['id'] : 0);
        $n[$won === 0 ? 'draw' : ($won === $m['event']['home']['id'] ? 'home' : 'away')]++;
    }
    return $n;
}

function s207_h2h_row(array $e): string
{
    $row = s207_ui_event($e);
    if (str_contains(wp_strip_all_tags($row), s207_time('d/m', (int) $e['ts']))) {
        return $row;
    }
    return '<div class="s207-h2h-one"><time class="s207-h2h-day" datetime="' . esc_attr(s207_time('Y-m-d', (int) $e['ts'])) . '">' . esc_html(s207_time('d/m/Y', (int) $e['ts'])) . '</time>' . $row . '</div>';
}

function s207_h2h(array $m, int $max = 8): string
{
    $n = s207_h2h_count($m);
    if (!$n['all']) {
        return '';
    }
    return '<div class="s207-h2h"><p class="s207-h2h-sum"><b>' . $n['home'] . '</b><span>' . esc_html($m['event']['home']['name']) . ' thắng</span><b>' . $n['draw'] . '</b><span>hoà</span><b>' . $n['away'] . '</b><span>' . esc_html($m['event']['away']['name']) . ' thắng</span></p><div class="s207-grouping-list">' . implode('', array_map('s207_h2h_row', array_slice(s207_event_pick($m['h2h'], 'ft'), 0, $max))) . '</div></div>';
}

function s207_match_form(array $m): string
{
    $html = '';
    foreach (array('home', 'away') as $side) {
        $rows = '';
        foreach (array_slice($m['form'][$side], 0, 5) as $f) {
            $rows .= '<li>' . esc_html($f['day'] !== '' ? s207_time('d/m', (int) strtotime($f['day'])) : '') . ' <b>' . esc_html($f['score']) . '</b> <small>' . ($f['home'] ? 'sân nhà' : 'sân khách') . '</small></li>';
        }
        $html .= $rows === '' ? '' : '<div><h3>' . esc_html($m['event'][$side]['name']) . '</h3>' . s207_form_marks(array_column(array_slice($m['form'][$side], 0, 5), 'res')) . '<ul class="s207-inputs-list">' . $rows . '</ul></div>';
    }
    return $html === '' ? '' : '<div class="s207-inputs-two">' . $html . '</div>';
}

function s207_match_head(array $m): string
{
    $e = $m['event'];
    $side = fn (array $t) => '<div class="s207-scoreline-team">' . s207_logo($t, 72) . '<h2>' . ($t['url'] !== '' ? '<a href="' . esc_url($t['url']) . '">' . esc_html($t['name']) . '</a>' : esc_html($t['name'])) . '</h2></div>';
    $meta = array_filter(array($e['round'], s207_time('H:i d/m/Y', $e['ts']), $e['venue'], $m['referee'] !== '' ? 'Trọng tài ' . $m['referee'] : ''));
    return '<div class="s207-scoreline s207-is-' . $e['state'] . '"><p class="s207-scoreline-league">' . ($e['league']['url'] !== '' ? '<a href="' . esc_url($e['league']['url']) . '">' . esc_html($e['league']['name']) . '</a>' : esc_html($e['league']['name'])) . '</p><div class="s207-scoreline-row">' . $side($e['home']) . '<div class="s207-scoreline-mid"><strong>' . esc_html($e['state'] === 'ns' ? s207_time('H:i', $e['ts']) : s207_event_score($e)) . '</strong><span>' . esc_html($e['state'] === 'ns' ? s207_day_label(s207_time('Y-m-d', $e['ts'])) : $e['label']) . '</span>' . ($e['note'] !== '' ? '<small>' . esc_html($e['note']) . '</small>' : '') . '</div>' . $side($e['away']) . '</div><p class="s207-scoreline-meta">' . esc_html(implode(' · ', $meta)) . '</p></div>';
}
