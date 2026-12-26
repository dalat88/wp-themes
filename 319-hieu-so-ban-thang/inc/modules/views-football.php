<?php
defined('ABSPATH') || exit;

function s130_view_fixtures(array $args, string $tail): ?array
{
    $day = s130_day_tail($tail, -1, 13);
    if ($day === '') {
        return null;
    }
    $day = $tail === '' && !empty($args['offset']) ? s130_day((int) $args['offset']) : $day;
    $list = s130_fb_day($day);
    $key = s130_view_key('fixtures');
    $label = s130_day_label($day);
    return array(
        'html' => s130_day_nav($key, $day, -1, 7) . s130_live('day', s130_stamp($list) . s130_board($list, 'Nguồn chưa xếp trận nào cho ' . $label . '.'), $day === s130_day(), $day),
        'index' => (bool) $list['items'], 'ttl' => $day === s130_day() ? 45 : 600,
    ) + ($tail !== '' ? array('title' => 'Lịch bóng đá ' . s130_weekday($day) . ' ' . s130_time('d/m/Y', s130_day_ts($day)), 'lead' => count($list['items']) . ' trận theo giờ Việt Nam.') : array());
}

function s130_view_results(array $args, string $tail): ?array
{
    $day = s130_day_tail($tail, -45, 0);
    if ($day === '') {
        return null;
    }
    $all = s130_fb_day($day);
    $list = s130_list(s130_event_pick($all['items'], 'ft'), $all);
    if ($tail === '' && !$list['items'] && $all['state'] !== 'error') {
        $day = s130_day(-1);
        $all = s130_fb_day($day);
        $list = s130_list(s130_event_pick($all['items'], 'ft'), $all);
    }
    $n = s130_fb_totals($list['items']);
    $open = s130_event_counts($all['items'])['unk'];
    return array(
        'html' => s130_day_nav(s130_view_key('results'), $day, -10, 0) . s130_live('results', s130_stamp($list)
            . ($n['done'] ? s130_numbers(array(array('Trận đã xong', $n['done']), array('Bàn thắng', $n['goals']), array('Bàn mỗi trận', s130_number($n['goals'] / $n['done'], 2)), array('Chủ nhà thắng', round(100 * $n['home'] / $n['done']) . '%'))) : '')
            . ($open ? s130_gap($open . ' trận chưa có tỷ số chốt', 'Nguồn chưa xác nhận kết quả cuối cùng nên các trận này không nằm trong danh sách và không được tính vào số liệu.') : '')
            . s130_board($list, 'Chưa có trận nào kết thúc trong ' . s130_day_label($day) . '.', 0, false), $day === s130_day(), $day),
        'index' => (bool) $list['items'], 'ttl' => $day === s130_day() ? 60 : 3600,
    ) + ($tail !== '' ? array('title' => 'Kết quả bóng đá ' . s130_weekday($day) . ' ' . s130_time('d/m/Y', s130_day_ts($day)), 'lead' => $n['done'] . ' trận đã chốt tỷ số.') : array());
}

function s130_top_leagues(): array
{
    $all = s130_fb_leagues()['items'];
    $out = array();
    foreach (S130_SITE['top_leagues'] as $id) {
        if (isset($all[$id])) {
            $out[$id] = $all[$id];
        }
    }
    return $out;
}

function s130_league_tabs(string $view, int $here): string
{
    $tabs = array();
    foreach (s130_top_leagues() as $id => $l) {
        $tabs[] = array($l['name'], s130_url($view, array($id, $l['name'])), $id === $here);
    }
    return s130_tabs($tabs, 'Chọn giải');
}

function s130_league_pick(string $view, array $args, string $tail): ?array
{
    if (!empty($args['league'])) {
        return $tail === '' ? array((int) $args['league'], false) : null;
    }
    if ($tail === '') {
        return array((int) S130_SITE['top_leagues'][0], false);
    }
    [$id, $slug] = s130_tail_id($tail);
    $league = $id ? (s130_fb_leagues()['items'][$id] ?? null) : null;
    if (!$league && $id && s130_fb_leagues()['items']) {
        return null;
    }
    if ($league && $slug !== s130_slug($league['name'])) {
        return array($id, true, 'go' => s130_url($view, array($id, $league['name'])));
    }
    return $id ? array($id, true) : null;
}

function s130_rank_keys(array $group): string
{
    $keys = array();
    foreach ($group['rows'] as $r) {
        if ($r['zone'][0] !== '') {
            $keys[$r['zone'][1]] = $r['zone'][0];
        }
    }
    $html = '';
    foreach ($keys as $name => $kind) {
        $html .= '<li class="s130-key-' . $kind . '">' . esc_html((string) $name) . '</li>';
    }
    return $html === '' ? '' : '<ul class="s130-keys">' . $html . '</ul>';
}

function s130_rank_all(array $table): string
{
    $html = '';
    foreach ($table['items'] as $group) {
        $html .= '<div class="s130-rank-box">' . s130_rank_table($group, (int) $table['league']['id']) . '</div>';
    }
    return $html === '' ? s130_state($table, 'Giải này chưa có bảng xếp hạng ở mùa hiện tại.') : s130_state($table, '') . (count($table['items']) > 1 ? '<div class="s130-rank-many">' . $html . '</div>' : $html) . s130_rank_keys($table['items'][0]);
}

function s130_view_standings(array $args, string $tail): ?array
{
    $pick = s130_league_pick('standings', $args, $tail);
    if (!$pick || isset($pick['go'])) {
        return $pick;
    }
    $table = s130_fb_table($pick[0]);
    $season = $table['season'] ? s130_fb_season_name($pick[0], $table['season']) : '';
    return array(
        'html' => (empty($args['league']) ? s130_league_tabs('standings', $pick[0]) : '') . '<h2 class="s130-view-name">' . esc_html($table['league']['name']) . ($season !== '' ? ' <small>mùa ' . esc_html($season) . '</small>' : '') . '</h2>' . s130_stamp($table) . s130_rank_all($table),
        'index' => (bool) $table['items'],
    ) + ($pick[1] ? array('title' => 'Bảng xếp hạng ' . $table['league']['name'] . ($season !== '' ? ' ' . $season : ''), 'lead' => 'Thứ hạng, hiệu số và phong độ năm trận gần nhất của ' . $table['league']['name'] . '.') : array());
}

function s130_view_leagues(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $list = s130_fb_leagues();
    $lands = array();
    foreach ($list['items'] as $l) {
        $lands[$l['country']][] = $l;
    }
    uksort($lands, fn ($a, $b) => strnatcasecmp(remove_accents($a), remove_accents($b)));
    $link = fn ($l) => '<a href="' . esc_url($l['url'] ?: s130_url('standings', array($l['id'], $l['name']))) . '" data-find="' . esc_attr(remove_accents(mb_strtolower($l['name'] . ' ' . $l['country']))) . '">' . esc_html($l['name']) . '</a>';
    $top = '';
    foreach (s130_top_leagues() as $l) {
        $top .= '<a class="s130-tourney-card" href="' . esc_url($l['url'] ?: s130_url('standings', array($l['id'], $l['name']))) . '">' . ($l['logo'] !== '' ? '<img src="' . esc_url($l['logo']) . '" alt="" width="40" height="40" loading="lazy" decoding="async">' : '') . '<b>' . esc_html($l['name']) . '</b><small>' . esc_html($l['country']) . '</small></a>';
    }
    $html = '';
    foreach ($lands as $land => $items) {
        $flag = $items[0]['flag'] !== '' ? s130_flag($items[0]['flag'], (string) $land) : '';
        $html .= '<details class="s130-land" data-group><summary>' . $flag . '<span>' . esc_html((string) $land) . '</span><small>' . count($items) . '</small></summary><div class="s130-land-list">' . implode('', array_map($link, $items)) . '</div></details>';
    }
    return array('html' => '<div class="s130-tourney-cards">' . $top . '</div>' . s130_state($list, 'Nguồn chưa trả danh mục giải.') . '<div data-board><div class="s130-finder"><label class="s130-finder-find">' . s130_icon('search', 18) . '<span class="s130-sr">Tìm giải</span><input type="search" data-find-input placeholder="Tìm trong ' . count($list['items']) . ' giải" autocomplete="off"></label></div><div class="s130-lands">' . $html . '</div><p class="s130-matchboard-none" data-none hidden>Không có giải nào khớp.</p></div>', 'ttl' => 3600);
}

function s130_league_links(int $id, string $name, string $here): string
{
    $tabs = array();
    foreach (array('league' => 'Tổng quan', 'rounds' => 'Vòng đấu', 'standings' => 'Bảng xếp hạng', 'scorers' => 'Ghi bàn', 'stats' => 'Số liệu', 'form' => 'Phong độ') as $view => $label) {
        $tabs[] = array($label, s130_url($view, array($id, $name)), $view === $here);
    }
    return s130_tabs($tabs, 'Mục của ' . $name);
}

function s130_view_league(array $args, string $tail): ?array
{
    if ($tail === '' && empty($args['league'])) {
        $go = s130_url('leagues');
        return $go !== '' ? array('go' => $go) : s130_view_leagues($args, $tail);
    }
    $pick = s130_league_pick('league', $args, $tail);
    if (!$pick || isset($pick['go'])) {
        return $pick;
    }
    $id = $pick[0];
    $season = s130_fb_league($id);
    $table = s130_fb_table($id);
    $name = $table['items'] || !$season['items'] ? $table['league']['name'] : $season['league']['name'];
    $live = s130_event_pick($season['items'], 'live');
    $next = array_slice(s130_event_pick($season['items'], 'ns'), 0, 10);
    $done = array_reverse(array_slice(s130_event_pick($season['items'], 'ft'), -10));
    $n = s130_fb_totals($season['items']);
    $links = s130_league_links($id, $name, 'league');
    $year = s130_fb_season_name($id, $season['season']);
    $more = s130_url('standings', array($id, $name));
    $rank = $more !== '' ? s130_rank_table($table['items'][0] ?? array('rows' => array(), 'name' => ''), $id, 10, false) : implode('', array_map(fn ($group) => s130_rank_table($group, $id, 0, false), $table['items']));
    return array(
        'html' => $links . s130_state($season, '') . ($n['done'] ? s130_numbers(array(array('Mùa', preg_replace('/^20(?=\d\d\/)/', '', $year)), array('Trận đã đá', $n['done']), array('Bàn thắng', $n['goals']), array('Bàn mỗi trận', s130_number($n['goals'] / $n['done'], 2)))) : '') . s130_fb_open($season['items'])
            . '<div class="s130-two"><div>' . ($live ? s130_section('Đang đá', s130_by_day($live)) : '') . s130_section('Sắp tới', $next ? s130_by_day($next) : s130_none($season, 'Giải chưa có trận nào sắp diễn ra.'), s130_url('rounds', array($id, $name)), 'Từng vòng') . s130_section('Vừa xong', $done ? s130_by_day($done, true) : '') . '</div><div>'
            . s130_section('Bảng xếp hạng', $table['items'] ? $rank : s130_state($table, 'Giải này không có bảng xếp hạng.'), $more, 'Đầy đủ') . '</div></div>',
        'index' => (bool) ($season['items'] || $table['items']),
    ) + ($pick[1] ? array('title' => $name . ' ' . $year, 'lead' => 'Lịch đấu, kết quả và thứ hạng ' . $name . ' mùa ' . $year . '.', 'crumbs' => array(array(get_the_title(s130_view_page(s130_view_key('leagues') ?: s130_view_key('league'))), s130_url('leagues') ?: s130_url('league')))) : array());
}

function s130_view_stats(array $args, string $tail): ?array
{
    $pick = s130_league_pick('stats', $args, $tail);
    if (!$pick || isset($pick['go'])) {
        return $pick;
    }
    $teams = s130_fb_teams($pick[0]);
    $all = s130_fb_league($pick[0])['items'];
    $n = s130_fb_totals(s130_fb_counted($all));
    $left = count(s130_event_pick($all, 'ft')) - $n['done'];
    $name = $teams['league']['name'];
    $html = s130_league_tabs('stats', $pick[0]) . '<h2 class="s130-view-name">' . esc_html($name) . ' <small>mùa ' . esc_html(s130_fb_season_name($pick[0], $teams['season'])) . '</small></h2>';
    if (!$n['done']) {
        return array('html' => $html . s130_state($teams, 'Mùa này chưa có trận nào kết thúc để thống kê.'), 'index' => false);
    }
    $pct = fn ($v) => round(100 * $v / $n['done']) . '%';
    $html .= s130_state($teams, '') . s130_numbers(array(array('Trận đã chốt', $n['done']), array('Bàn mỗi trận', s130_number($n['goals'] / $n['done'], 2)), array('Trên 2,5 bàn', $pct($n['over'])), array('Hai đội cùng ghi', $pct($n['both']))))
        . s130_section('Kết quả chia theo sân', s130_meter(100 * $n['home'] / $n['done'], 'Chủ nhà thắng') . s130_meter(100 * $n['draw'] / $n['done'], 'Hoà') . s130_meter(100 * $n['away'] / $n['done'], 'Khách thắng'));
    $scores = array();
    foreach (array_slice($n['scores'], 0, 8, true) as $score => $k) {
        $scores[] = s130_meter(100 * $k / $n['done'], (string) $score, $k . ' trận');
    }
    $html .= s130_section('Tỷ số hay gặp', implode('', $scores)) . s130_section('Từng đội', s130_team_table($teams['items']));
    $html .= ($left ? '<p class="s130-helpline">Không tính ' . $left . ' trận play-off, chung kết hoặc xử thua.</p>' : '') . s130_fb_open($all);
    return array('html' => $html, 'ttl' => 900) + ($pick[1] ? array('title' => 'Thống kê ' . $name . ' ' . s130_fb_season_name($pick[0], $teams['season']), 'lead' => 'Bàn thắng, tỷ số hay gặp và số liệu từng đội sau ' . $n['done'] . ' trận.') : array());
}

function s130_team_table(array $teams, int $max = 0): string
{
    uasort($teams, fn ($a, $b) => $b['gf'] / max(1, $b['pl']) <=> $a['gf'] / max(1, $a['pl']));
    $rows = array();
    foreach ($max ? array_slice($teams, 0, $max) : $teams as $t) {
        $p = max(1, $t['pl']);
        $rows[] = array(s130_who($t['team']), (string) $t['pl'], s130_number($t['gf'] / $p, 2), s130_number($t['ga'] / $p, 2), (string) $t['clean'], round(100 * $t['over'] / $p) . '%', round(100 * $t['both'] / $p) . '%');
    }
    return s130_table(array('Đội', 'Trận', 'Ghi/trận', 'Thủng/trận', 'Sạch lưới', 'Trên 2,5', 'Cùng ghi'), $rows);
}

function s130_view_form(array $args, string $tail): ?array
{
    $pick = s130_league_pick('form', $args, $tail);
    if (!$pick || isset($pick['go'])) {
        return $pick;
    }
    $teams = s130_fb_teams($pick[0]);
    $name = $teams['league']['name'];
    return array('html' => s130_league_tabs('form', $pick[0]) . '<h2 class="s130-view-name">' . esc_html($name) . '</h2>' . ($teams['items'] ? s130_form_table($teams['items']) . s130_fb_open(s130_fb_league($pick[0])['items']) : s130_state($teams, 'Giải chưa có trận nào kết thúc.')), 'index' => (bool) $teams['items'], 'ttl' => 900)
        + ($pick[1] ? array('title' => 'Phong độ các đội ' . $name, 'lead' => 'Sáu trận gần nhất, điểm giành được và thành tích sân nhà, sân khách.') : array());
}

function s130_form_rows(array $teams, int $last = 6): array
{
    $out = array();
    foreach ($teams as $t) {
        $form = array_slice($t['form'], -$last);
        $marks = array_column($form, 'r');
        $out[] = array('marks' => $marks, 'points' => 3 * count(array_keys($marks, 'W', true)) + count(array_keys($marks, 'D', true)), 'games' => count($marks)) + $t;
    }
    usort($out, fn ($a, $b) => array($b['points'], $b['gf'] - $b['ga']) <=> array($a['points'], $a['gf'] - $a['ga']));
    return $out;
}

function s130_form_table(array $teams, int $max = 0): string
{
    $rows = array();
    $set = s130_form_rows($teams);
    foreach ($max ? array_slice($set, 0, $max) : $set as $t) {
        $rows[] = array(s130_who($t['team']), s130_form_marks($t['marks']), '<b>' . $t['points'] . '</b>/' . 3 * $t['games'], implode('-', $t['home']), implode('-', $t['away']));
    }
    return s130_table(array('Đội', '6 trận gần nhất', 'Điểm', 'Sân nhà', 'Sân khách'), $rows, 's130-inputs-table', 'Sân nhà, sân khách: thắng-hoà-thua cả mùa');
}

function s130_match_stats(array $m): string
{
    $html = '';
    foreach ($m['stats'] as $s) {
        $a = (float) str_replace('%', '', $s['home']);
        $b = (float) str_replace('%', '', $s['away']);
        $sum = $a + $b;
        $html .= '<div class="s130-headtohead"><b>' . esc_html($s['home']) . '</b><span>' . esc_html($s['name']) . '</span><b>' . esc_html($s['away']) . '</b><meter min="0" max="100" value="' . ($sum > 0 ? round(100 * $a / $sum) : 50) . '" aria-label="' . esc_attr($s['name'] . ': ' . $s['home'] . ' và ' . $s['away']) . '"></meter></div>';
    }
    return $html;
}

function s130_match_events(array $m): string
{
    $html = '';
    foreach ($m['events'] as $e) {
        $html .= '<li class="s130-beat s130-beat-' . $e['side'] . ' s130-beat-' . $e['kind'] . '"><time>' . esc_html($e['min']) . '</time><span><b>' . esc_html($e['player']) . '</b><small>' . esc_html($e['text'] . ($e['other'] !== '' ? ($e['kind'] === 'goal' ? ', kiến tạo ' : ', ') . $e['other'] : '')) . '</small></span></li>';
    }
    return $html === '' ? '' : '<ol class="s130-beats">' . $html . '</ol>';
}

function s130_match_lineups(array $m): string
{
    $html = '';
    foreach (array('home', 'away') as $side) {
        $set = $m['lineups'][$side] ?? null;
        if (!$set || !$set['xi']) {
            continue;
        }
        $list = fn (array $rows) => implode('', array_map(fn ($r) => '<li><i>' . esc_html((string) ($r['num'] ?? '')) . '</i>' . esc_html((string) ($r['name'] ?? '')) . ' <small>' . esc_html((string) ($r['pos'] ?? '')) . '</small></li>', $rows));
        $html .= '<div class="s130-squad"><h3>' . esc_html($m['event'][$side]['name']) . ' <small>' . esc_html($set['shape']) . '</small></h3>' . s130_pitch($set) . '<ol class="s130-squad-list">' . $list($set['xi']) . '</ol>' . ($set['subs'] ? '<details><summary>Dự bị (' . count($set['subs']) . ')</summary><ol class="s130-squad-list">' . $list($set['subs']) . '</ol></details>' : '') . ($set['coach'] !== '' ? '<p class="s130-squad-coach">Huấn luyện viên: ' . esc_html($set['coach']) . '</p>' : '') . '</div>';
    }
    return $html === '' ? '' : '<div class="s130-squads">' . $html . '</div>';
}

function s130_short_name(string $name): string
{
    $family = array('Nguyen', 'Tran', 'Le', 'Pham', 'Hoang', 'Huynh', 'Phan', 'Bui', 'Dinh', 'Doan', 'Luong', 'Truong', 'Duong', 'Trinh', 'Ngo');
    $words = explode(' ', trim($name));
    while (count($words) > 2 && in_array(end($words), $family, true) && !in_array($words[0], $family, true)) {
        array_pop($words);
    }
    return (string) end($words);
}

function s130_pitch(array $set): string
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
            $cells .= '<li><i>' . esc_html((string) ($r['num'] ?? '')) . '</i><span>' . esc_html(s130_short_name((string) $r['name'])) . '</span></li>';
        }
        $html .= '<ul>' . $cells . '</ul>';
    }
    return '<div class="s130-pitch" aria-hidden="true">' . $html . '</div>';
}

function s130_match_players(array $m, int $max = 12): string
{
    $set = array_filter($m['players'], fn ($p) => (float) $p['rating'] > 0);
    usort($set, fn ($a, $b) => (float) $b['rating'] <=> (float) $a['rating']);
    $rows = array();
    foreach (array_slice($set, 0, $max) as $p) {
        $photo = $p['photo'] !== '' ? '<img class="s130-face" src="' . esc_url($p['photo']) . '" alt="" width="32" height="32" loading="lazy" decoding="async">' : '';
        $rows[] = array('<span class="s130-athlete">' . $photo . '<span><b>' . esc_html($p['name']) . '</b><small>' . esc_html($m['event'][$p['side']]['name']) . '</small></span></span>', '<b>' . esc_html(s130_number($p['rating'], 1)) . '</b>', (string) (int) $p['mins'], (int) $p['goals'] . '/' . (int) $p['assists'], (int) $p['shots_on'] . '/' . (int) $p['shots'], (string) (int) $p['key_passes']);
    }
    return $rows ? s130_table(array('Cầu thủ', 'Điểm', 'Phút', 'Bàn/kiến tạo', 'Trúng đích/sút', 'Chuyền tạo cơ hội'), $rows) : '';
}

function s130_chance(array $percent, array $names): string
{
    $html = '';
    foreach (array('home', 'draw', 'away') as $i => $side) {
        $html .= '<li class="s130-possibility-' . $side . '"><b>' . round($percent[$i]) . '%</b><span>' . esc_html($names[$i]) . '</span><meter min="0" max="100" value="' . round($percent[$i]) . '"></meter></li>';
    }
    return '<ul class="s130-possibility">' . $html . '</ul>';
}

function s130_h2h_count(array $m): array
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

function s130_h2h_row(array $e): string
{
    $row = s130_ui_event($e);
    if (str_contains(wp_strip_all_tags($row), s130_time('d/m', (int) $e['ts']))) {
        return $row;
    }
    return '<div class="s130-h2h-one"><time class="s130-h2h-day" datetime="' . esc_attr(s130_time('Y-m-d', (int) $e['ts'])) . '">' . esc_html(s130_time('d/m/Y', (int) $e['ts'])) . '</time>' . $row . '</div>';
}

function s130_h2h(array $m, int $max = 8): string
{
    $n = s130_h2h_count($m);
    if (!$n['all']) {
        return '';
    }
    return '<div class="s130-h2h"><p class="s130-h2h-sum"><b>' . $n['home'] . '</b><span>' . esc_html($m['event']['home']['name']) . ' thắng</span><b>' . $n['draw'] . '</b><span>hoà</span><b>' . $n['away'] . '</b><span>' . esc_html($m['event']['away']['name']) . ' thắng</span></p><div class="s130-family-list">' . implode('', array_map('s130_h2h_row', array_slice(s130_event_pick($m['h2h'], 'ft'), 0, $max))) . '</div></div>';
}

function s130_match_form(array $m): string
{
    $html = '';
    foreach (array('home', 'away') as $side) {
        $rows = '';
        foreach (array_slice($m['form'][$side], 0, 5) as $f) {
            $rows .= '<li>' . esc_html($f['day'] !== '' ? s130_time('d/m', (int) strtotime($f['day'])) : '') . ' <b>' . esc_html($f['score']) . '</b> <small>' . ($f['home'] ? 'sân nhà' : 'sân khách') . '</small></li>';
        }
        $html .= $rows === '' ? '' : '<div><h3>' . esc_html($m['event'][$side]['name']) . '</h3>' . s130_form_marks(array_column(array_slice($m['form'][$side], 0, 5), 'res')) . '<ul class="s130-inputs-list">' . $rows . '</ul></div>';
    }
    return $html === '' ? '' : '<div class="s130-inputs-two">' . $html . '</div>';
}

function s130_match_head(array $m): string
{
    $e = $m['event'];
    $side = fn (array $t) => '<div class="s130-tally-team">' . s130_logo($t, 72) . '<h2>' . ($t['url'] !== '' ? '<a href="' . esc_url($t['url']) . '">' . esc_html($t['name']) . '</a>' : esc_html($t['name'])) . '</h2></div>';
    $meta = array_filter(array($e['round'], s130_time('H:i d/m/Y', $e['ts']), $e['venue'], $m['referee'] !== '' ? 'Trọng tài ' . $m['referee'] : ''));
    return '<div class="s130-tally s130-is-' . $e['state'] . '"><p class="s130-tally-league">' . ($e['league']['url'] !== '' ? '<a href="' . esc_url($e['league']['url']) . '">' . esc_html($e['league']['name']) . '</a>' : esc_html($e['league']['name'])) . '</p><div class="s130-tally-row">' . $side($e['home']) . '<div class="s130-tally-mid"><strong>' . esc_html($e['state'] === 'ns' ? s130_time('H:i', $e['ts']) : s130_event_score($e)) . '</strong><span>' . esc_html($e['state'] === 'ns' ? s130_day_label(s130_time('Y-m-d', $e['ts'])) : $e['label']) . '</span>' . ($e['note'] !== '' ? '<small>' . esc_html($e['note']) . '</small>' : '') . '</div>' . $side($e['away']) . '</div><p class="s130-tally-meta">' . esc_html(implode(' · ', $meta)) . '</p></div>';
}

function s130_view_match(array $args, string $tail): ?array
{
    if ($tail === '') {
        $list = s130_url('live') ?: s130_url('fixtures');
        return $list ? array('go' => $list) : null;
    }
    if (!preg_match('/^(\d{1,6})-(\d{1,10})(?:-([a-z0-9-]*))?$/D', $tail, $x)) {
        return null;
    }
    $m = s130_fb_match_or_plan((int) $x[1], (int) $x[2]);
    if (!$m['event']) {
        return $m['state'] === 'missing' ? null : array('title' => 'Trận đấu') + s130_problem($m, 'Nguồn chưa có dữ liệu trận này.');
    }
    $e = $m['event'];
    if ($e['url'] !== '' && basename(untrailingslashit($e['url'])) !== $tail) {
        return array('go' => $e['url']);
    }
    foreach ($e['state'] === 'unk' ? s130_fb_league((int) $x[1])['items'] : array() as $row) {
        if ((string) $row['id'] === (string) $e['id'] && $row['state'] === 'ft') {
            $e = $m['event'] = $row;
        }
    }
    $vs = $e['home']['name'] . ' vs ' . $e['away']['name'];
    $events = s130_match_events($m);
    $stats = s130_match_stats($m);
    $chance = $m['odds'] ? array_map(fn ($o) => 100 / $o / array_sum(array_map(fn ($q) => 1 / $q, $m['odds'])), $m['odds']) : $m['percent'];
    $side = ($chance ? s130_section('Xác suất trước trận', s130_chance($chance, array($e['home']['name'], 'Hoà', $e['away']['name'])) . '<p class="s130-helpline">' . ($m['odds'] ? 'Quy đổi từ giá 1X2 của nguồn, đã bỏ phần lợi nhuận nhà cung cấp.' : 'Theo mô hình của nguồn dữ liệu.') . '</p>') : '') . s130_section('Phong độ gần đây', s130_match_form($m));
    $none = $events === '' && $stats === '' ? s130_gap($e['state'] === 'ns' ? 'Trận chưa bắt đầu' : 'Chưa có diễn biến', $e['state'] === 'ns' ? 'Đội hình thường có khoảng một giờ trước trận. Diễn biến và số liệu xuất hiện khi bóng lăn.' : 'Nguồn không cung cấp diễn biến chi tiết cho trận này.') : '';
    $zone = in_array($e['state'], array('live', 'ns'), true) && $e['ts'] < time() + 2 * HOUR_IN_SECONDS;
    $schema = array('@type' => 'SportsEvent', 'name' => $vs, 'startDate' => s130_time('c', $e['ts']), 'url' => $e['url'], 'sport' => 'Football', 'eventStatus' => 'https://schema.org/' . ($e['label'] === 'Hoãn' ? 'EventPostponed' : ($e['state'] === 'off' ? 'EventCancelled' : 'EventScheduled')), 'homeTeam' => array('@type' => 'SportsTeam', 'name' => $e['home']['name']), 'awayTeam' => array('@type' => 'SportsTeam', 'name' => $e['away']['name']));
    if ($e['venue'] !== '') {
        $schema['location'] = array('@type' => 'Place', 'name' => $e['venue']);
    }
    return array(
        'title' => $vs . ', ' . s130_time('d/m/Y', $e['ts']), 'lead' => '', 'desc' => s130_event_words($e) . '. Diễn biến, đội hình, số liệu và lịch sử đối đầu.',
        'html' => s130_live('match', s130_match_head($m) . s130_stamp($m) . s130_state($m, '') . ($events . $stats !== '' ? s130_fb_stop($m) : '') . $none . '<div class="s130-two"><div>' . s130_section('Diễn biến', $events) . s130_section('Số liệu trận đấu', $stats) . s130_section('Đội hình', s130_match_lineups($m)) . s130_section('Điểm cầu thủ', s130_match_players($m)) . '</div><div>' . $side . s130_section('Lịch sử đối đầu', s130_h2h($m)) . '</div></div>', $zone),
        'crumbs' => array_values(array_filter(array(array($e['league']['name'], $e['league']['url'])), fn ($c) => $c[1] !== '')),
        'ttl' => $e['state'] === 'live' ? 30 : 600, 'schema' => array($schema),
    );
}

function s130_view_team(array $args, string $tail): ?array
{
    if (!preg_match('/^(\d{1,6})-(\d{1,7})(?:-([a-z0-9-]*))?$/D', $tail, $x)) {
        $list = $tail === '' ? s130_url('standings') : '';
        return $list ? array('go' => $list) : null;
    }
    $teams = s130_fb_teams((int) $x[1]);
    $id = (int) $x[2];
    $mine = array_values(array_filter($teams['state'] === 'error' ? array() : s130_fb_league((int) $x[1])['items'], fn ($e) => $e['home']['id'] === $id || $e['away']['id'] === $id));
    if (!$mine) {
        $name = 'Đội bóng số ' . $id;
        foreach (array_merge(s130_fb_day(s130_day())['items'], s130_fb_hot(1000)['items']) as $e) {
            $name = $e['home']['id'] === $id ? $e['home']['name'] : ($e['away']['id'] === $id ? $e['away']['name'] : $name);
        }
        return $teams['state'] !== 'ok' && $teams['state'] !== 'stale' ? array('title' => $name) + s130_problem($teams, 'Nguồn chưa có lịch mùa này của giải, nên trang đội chưa có số liệu.') : null;
    }
    $team = $mine[0]['home']['id'] === $id ? $mine[0]['home'] : $mine[0]['away'];
    if (basename(untrailingslashit($team['url'])) !== $tail) {
        return array('go' => $team['url']);
    }
    $t = $teams['items'][$id] ?? null;
    $league = $teams['league'];
    $year = s130_fb_season_name((int) $x[1], $teams['season']);
    $next = array_slice(s130_event_pick($mine, 'ns'), 0, 6);
    $done = array_reverse(array_slice(s130_event_pick($mine, 'ft'), -10));
    $head = '<div class="s130-crew-head">' . s130_logo($team, 84) . '<div><h2>' . esc_html($team['name']) . '</h2><p>' . ($league['url'] !== '' ? '<a href="' . esc_url($league['url']) . '">' . esc_html($league['name']) . '</a>' : esc_html($league['name'])) . ' ' . esc_html($year) . '</p>' . ($t ? s130_form_marks(array_column(array_slice($t['form'], -6), 'r')) : '') . '</div></div>';
    $p = $t ? max(1, $t['pl']) : 1;
    $num = $t ? s130_numbers(array(array('Trận', $t['pl']), array('Ghi mỗi trận', s130_number($t['gf'] / $p, 2)), array('Thủng mỗi trận', s130_number($t['ga'] / $p, 2)), array('Giữ sạch lưới', $t['clean']))) . s130_table(array('Sân', 'Thắng', 'Hoà', 'Thua'), array(array('Nhà', ...array_map('strval', $t['home'])), array('Khách', ...array_map('strval', $t['away'])))) : '';
    return array(
        'title' => $team['name'] . ' mùa ' . $year, 'lead' => '', 'desc' => 'Lịch đấu, kết quả, phong độ và số liệu của ' . $team['name'] . ' ở ' . $league['name'] . ' ' . $year . '.',
        'html' => $head . $num . s130_fb_open($mine) . '<div class="s130-two s130-two-team"><div>' . s130_section('Trận sắp tới', $next ? s130_by_day($next) : s130_gap('Chưa có lịch mới', 'Giải chưa xếp trận tiếp theo của đội.')) . '</div><div>' . s130_section('Kết quả gần nhất', $done ? s130_by_day($done, true) : '') . '</div></div>',
        'crumbs' => array_values(array_filter(array(array($league['name'], $league['url'])), fn ($c) => $c[1] !== '')), 'ttl' => 900,
    );
}
