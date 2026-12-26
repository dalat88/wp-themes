<?php
defined('ABSPATH') || exit;

function s191_view_live(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $live = s191_fb_live();
    $next = s191_fb_hot(1000);
    $next = s191_list(array_slice(s191_event_pick($next['items'], 'ns'), 0, 24), $next);
    $html = s191_live('live', s191_stamp($live) . ($live['items'] ? s191_board($live, '') : s191_state($live, 'Lúc này không có trận nào đang đá. Các trận gần giờ bóng lăn nhất ở ngay bên dưới.')));
    return array('html' => $html . s191_section('Sắp bóng lăn', $next['items'] ? s191_by_day($next['items']) : s191_state($next, 'Nguồn chưa có trận sắp diễn ra.'), s191_url('fixtures')), 'ttl' => 30);
}

function s191_view_fixtures(array $args, string $tail): ?array
{
    $day = s191_day_tail($tail, -1, 13);
    if ($day === '') {
        return null;
    }
    $day = $tail === '' && !empty($args['offset']) ? s191_day((int) $args['offset']) : $day;
    $list = s191_fb_day($day);
    $key = s191_view_key('fixtures');
    $label = s191_day_label($day);
    return array(
        'html' => s191_day_nav($key, $day, -1, 7) . s191_live('day', s191_stamp($list) . s191_board($list, 'Nguồn chưa xếp trận nào cho ' . $label . '.'), $day === s191_day(), $day),
        'index' => (bool) $list['items'], 'ttl' => $day === s191_day() ? 45 : 600,
    ) + ($tail !== '' ? array('title' => 'Lịch bóng đá ' . s191_weekday($day) . ' ' . s191_time('d/m/Y', s191_day_ts($day)), 'lead' => count($list['items']) . ' trận theo giờ Việt Nam.') : array());
}

function s191_top_leagues(): array
{
    $all = s191_fb_leagues()['items'];
    $out = array();
    foreach (S191_SITE['top_leagues'] as $id) {
        if (isset($all[$id])) {
            $out[$id] = $all[$id];
        }
    }
    return $out;
}

function s191_league_tabs(string $view, int $here): string
{
    $tabs = array();
    foreach (s191_top_leagues() as $id => $l) {
        $tabs[] = array($l['name'], s191_url($view, array($id, $l['name'])), $id === $here);
    }
    return s191_tabs($tabs, 'Chọn giải');
}

function s191_league_pick(string $view, array $args, string $tail): ?array
{
    if (!empty($args['league'])) {
        return $tail === '' ? array((int) $args['league'], false) : null;
    }
    if ($tail === '') {
        return array((int) S191_SITE['top_leagues'][0], false);
    }
    [$id, $slug] = s191_tail_id($tail);
    $league = $id ? (s191_fb_leagues()['items'][$id] ?? null) : null;
    if (!$league && $id && s191_fb_leagues()['items']) {
        return null;
    }
    if ($league && $slug !== s191_slug($league['name'])) {
        return array($id, true, 'go' => s191_url($view, array($id, $league['name'])));
    }
    return $id ? array($id, true) : null;
}

function s191_rank_table(array $group, int $league, int $max = 0, bool $wide = true): string
{
    $rows = '';
    foreach ($group['rows'] as $i => $r) {
        if ($max && $i >= $max) {
            break;
        }
        $gd = (int) $r['gd'];
        $rows .= '<tr' . ($r['zone'][0] !== '' ? ' class="s191-zone-' . $r['zone'][0] . '"' : '') . '><td class="s191-rank-no">' . (int) $r['rk'] . '</td><th scope="row">' . s191_who($r['team']) . '</th><td>' . (int) $r['pl'] . '</td>'
            . ($wide ? '<td class="s191-broad">' . (int) $r['w'] . '</td><td class="s191-broad">' . (int) $r['d'] . '</td><td class="s191-broad">' . (int) $r['l'] . '</td><td class="s191-broad">' . (int) $r['gf'] . ':' . (int) $r['ga'] . '</td>' : '')
            . '<td>' . ($gd > 0 ? '+' : '') . $gd . '</td><td class="s191-rank-points">' . (int) $r['pts'] . '</td>' . ($wide ? '<td class="s191-broad">' . s191_form_marks($r['form']) . '</td>' : '') . '</tr>';
    }
    return '<div class="s191-scroller"><table class="s191-rank">' . ($group['name'] !== '' && preg_match('/^Bảng /u', $group['name']) ? '<caption>' . esc_html($group['name']) . '</caption>' : '') . '<thead><tr><th scope="col"><abbr title="Thứ hạng">#</abbr></th><th scope="col">Đội</th><th scope="col"><abbr title="Số trận">Tr</abbr></th>'
        . ($wide ? '<th scope="col" class="s191-broad"><abbr title="Thắng">T</abbr></th><th scope="col" class="s191-broad"><abbr title="Hoà">H</abbr></th><th scope="col" class="s191-broad"><abbr title="Thua">B</abbr></th><th scope="col" class="s191-broad">Bàn</th>' : '')
        . '<th scope="col"><abbr title="Hiệu số">HS</abbr></th><th scope="col">Điểm</th>' . ($wide ? '<th scope="col" class="s191-broad">5 trận</th>' : '') . '</tr></thead><tbody>' . $rows . '</tbody></table></div>';
}

function s191_rank_keys(array $group): string
{
    $keys = array();
    foreach ($group['rows'] as $r) {
        if ($r['zone'][0] !== '') {
            $keys[$r['zone'][1]] = $r['zone'][0];
        }
    }
    $html = '';
    foreach ($keys as $name => $kind) {
        $html .= '<li class="s191-key-' . $kind . '">' . esc_html((string) $name) . '</li>';
    }
    return $html === '' ? '' : '<ul class="s191-keys">' . $html . '</ul>';
}

function s191_rank_all(array $table): string
{
    $html = '';
    foreach ($table['items'] as $group) {
        $html .= '<div class="s191-rank-box">' . s191_rank_table($group, (int) $table['league']['id']) . '</div>';
    }
    return $html === '' ? s191_state($table, 'Giải này chưa có bảng xếp hạng ở mùa hiện tại.') : s191_state($table, '') . (count($table['items']) > 1 ? '<div class="s191-rank-many">' . $html . '</div>' : $html) . s191_rank_keys($table['items'][0]);
}

function s191_view_standings(array $args, string $tail): ?array
{
    $pick = s191_league_pick('standings', $args, $tail);
    if (!$pick || isset($pick['go'])) {
        return $pick;
    }
    $table = s191_fb_table($pick[0]);
    $season = $table['season'] ? s191_fb_season_name($pick[0], $table['season']) : '';
    return array(
        'html' => (empty($args['league']) ? s191_league_tabs('standings', $pick[0]) : '') . '<h2 class="s191-view-name">' . esc_html($table['league']['name']) . ($season !== '' ? ' <small>mùa ' . esc_html($season) . '</small>' : '') . '</h2>' . s191_stamp($table) . s191_rank_all($table),
        'index' => (bool) $table['items'],
    ) + ($pick[1] ? array('title' => 'Bảng xếp hạng ' . $table['league']['name'] . ($season !== '' ? ' ' . $season : ''), 'lead' => 'Thứ hạng, hiệu số và phong độ năm trận gần nhất của ' . $table['league']['name'] . '.') : array());
}

function s191_view_leagues(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $list = s191_fb_leagues();
    $lands = array();
    foreach ($list['items'] as $l) {
        $lands[$l['country']][] = $l;
    }
    uksort($lands, fn ($a, $b) => strnatcasecmp(remove_accents($a), remove_accents($b)));
    $link = fn ($l) => '<a href="' . esc_url($l['url'] ?: s191_url('standings', array($l['id'], $l['name']))) . '" data-find="' . esc_attr(remove_accents(mb_strtolower($l['name'] . ' ' . $l['country']))) . '">' . esc_html($l['name']) . '</a>';
    $top = '';
    foreach (s191_top_leagues() as $l) {
        $top .= '<a class="s191-championship-card" href="' . esc_url($l['url'] ?: s191_url('standings', array($l['id'], $l['name']))) . '">' . ($l['logo'] !== '' ? '<img src="' . esc_url($l['logo']) . '" alt="" width="40" height="40" loading="lazy" decoding="async">' : '') . '<b>' . esc_html($l['name']) . '</b><small>' . esc_html($l['country']) . '</small></a>';
    }
    $html = '';
    foreach ($lands as $land => $items) {
        $flag = $items[0]['flag'] !== '' ? s191_flag($items[0]['flag'], (string) $land) : '';
        $html .= '<details class="s191-land" data-group><summary>' . $flag . '<span>' . esc_html((string) $land) . '</span><small>' . count($items) . '</small></summary><div class="s191-land-list">' . implode('', array_map($link, $items)) . '</div></details>';
    }
    return array('html' => '<div class="s191-championship-cards">' . $top . '</div>' . s191_state($list, 'Nguồn chưa trả danh mục giải.') . '<div data-board><div class="s191-sifter"><label class="s191-sifter-find">' . s191_icon('search', 18) . '<span class="s191-sr">Tìm giải</span><input type="search" data-find-input placeholder="Tìm trong ' . count($list['items']) . ' giải" autocomplete="off"></label></div><div class="s191-lands">' . $html . '</div><p class="s191-scoreboard-none" data-none hidden>Không có giải nào khớp.</p></div>', 'ttl' => 3600);
}

function s191_league_links(int $id, string $name, string $here): string
{
    $tabs = array();
    foreach (array('league' => 'Tổng quan', 'rounds' => 'Vòng đấu', 'standings' => 'Bảng xếp hạng', 'scorers' => 'Ghi bàn', 'stats' => 'Số liệu', 'form' => 'Phong độ') as $view => $label) {
        $tabs[] = array($label, s191_url($view, array($id, $name)), $view === $here);
    }
    return s191_tabs($tabs, 'Mục của ' . $name);
}

function s191_view_league(array $args, string $tail): ?array
{
    if ($tail === '' && empty($args['league'])) {
        $go = s191_url('leagues');
        return $go !== '' ? array('go' => $go) : s191_view_leagues($args, $tail);
    }
    $pick = s191_league_pick('league', $args, $tail);
    if (!$pick || isset($pick['go'])) {
        return $pick;
    }
    $id = $pick[0];
    $season = s191_fb_league($id);
    $table = s191_fb_table($id);
    $name = $table['items'] || !$season['items'] ? $table['league']['name'] : $season['league']['name'];
    $live = s191_event_pick($season['items'], 'live');
    $next = array_slice(s191_event_pick($season['items'], 'ns'), 0, 10);
    $done = array_reverse(array_slice(s191_event_pick($season['items'], 'ft'), -10));
    $n = s191_fb_totals($season['items']);
    $links = s191_league_links($id, $name, 'league');
    $year = s191_fb_season_name($id, $season['season']);
    $more = s191_url('standings', array($id, $name));
    $rank = $more !== '' ? s191_rank_table($table['items'][0] ?? array('rows' => array(), 'name' => ''), $id, 10, false) : implode('', array_map(fn ($group) => s191_rank_table($group, $id, 0, false), $table['items']));
    return array(
        'html' => $links . s191_state($season, '') . ($n['done'] ? s191_numbers(array(array('Mùa', preg_replace('/^20(?=\d\d\/)/', '', $year)), array('Trận đã đá', $n['done']), array('Bàn thắng', $n['goals']), array('Bàn mỗi trận', s191_number($n['goals'] / $n['done'], 2)))) : '') . s191_fb_open($season['items'])
            . '<div class="s191-two"><div>' . ($live ? s191_section('Đang đá', s191_by_day($live)) : '') . s191_section('Sắp tới', $next ? s191_by_day($next) : s191_none($season, 'Giải chưa có trận nào sắp diễn ra.'), s191_url('rounds', array($id, $name)), 'Từng vòng') . s191_section('Vừa xong', $done ? s191_by_day($done, true) : '') . '</div><div>'
            . s191_section('Bảng xếp hạng', $table['items'] ? $rank : s191_state($table, 'Giải này không có bảng xếp hạng.'), $more, 'Đầy đủ') . '</div></div>',
        'index' => (bool) ($season['items'] || $table['items']),
    ) + ($pick[1] ? array('title' => $name . ' ' . $year, 'lead' => 'Lịch đấu, kết quả và thứ hạng ' . $name . ' mùa ' . $year . '.', 'crumbs' => array(array(get_the_title(s191_view_page(s191_view_key('leagues') ?: s191_view_key('league'))), s191_url('leagues') ?: s191_url('league')))) : array());
}

function s191_view_stats(array $args, string $tail): ?array
{
    $pick = s191_league_pick('stats', $args, $tail);
    if (!$pick || isset($pick['go'])) {
        return $pick;
    }
    $teams = s191_fb_teams($pick[0]);
    $all = s191_fb_league($pick[0])['items'];
    $n = s191_fb_totals(s191_fb_counted($all));
    $left = count(s191_event_pick($all, 'ft')) - $n['done'];
    $name = $teams['league']['name'];
    $html = s191_league_tabs('stats', $pick[0]) . '<h2 class="s191-view-name">' . esc_html($name) . ' <small>mùa ' . esc_html(s191_fb_season_name($pick[0], $teams['season'])) . '</small></h2>';
    if (!$n['done']) {
        return array('html' => $html . s191_state($teams, 'Mùa này chưa có trận nào kết thúc để thống kê.'), 'index' => false);
    }
    $pct = fn ($v) => round(100 * $v / $n['done']) . '%';
    $html .= s191_state($teams, '') . s191_numbers(array(array('Trận đã chốt', $n['done']), array('Bàn mỗi trận', s191_number($n['goals'] / $n['done'], 2)), array('Trên 2,5 bàn', $pct($n['over'])), array('Hai đội cùng ghi', $pct($n['both']))))
        . s191_section('Kết quả chia theo sân', s191_meter(100 * $n['home'] / $n['done'], 'Chủ nhà thắng') . s191_meter(100 * $n['draw'] / $n['done'], 'Hoà') . s191_meter(100 * $n['away'] / $n['done'], 'Khách thắng'));
    $scores = array();
    foreach (array_slice($n['scores'], 0, 8, true) as $score => $k) {
        $scores[] = s191_meter(100 * $k / $n['done'], (string) $score, $k . ' trận');
    }
    $html .= s191_section('Tỷ số hay gặp', implode('', $scores)) . s191_section('Từng đội', s191_team_table($teams['items']));
    $html .= ($left ? '<p class="s191-guideline">Không tính ' . $left . ' trận play-off, chung kết hoặc xử thua.</p>' : '') . s191_fb_open($all);
    return array('html' => $html, 'ttl' => 900) + ($pick[1] ? array('title' => 'Thống kê ' . $name . ' ' . s191_fb_season_name($pick[0], $teams['season']), 'lead' => 'Bàn thắng, tỷ số hay gặp và số liệu từng đội sau ' . $n['done'] . ' trận.') : array());
}

function s191_team_table(array $teams, int $max = 0): string
{
    uasort($teams, fn ($a, $b) => $b['gf'] / max(1, $b['pl']) <=> $a['gf'] / max(1, $a['pl']));
    $rows = array();
    foreach ($max ? array_slice($teams, 0, $max) : $teams as $t) {
        $p = max(1, $t['pl']);
        $rows[] = array(s191_who($t['team']), (string) $t['pl'], s191_number($t['gf'] / $p, 2), s191_number($t['ga'] / $p, 2), (string) $t['clean'], round(100 * $t['over'] / $p) . '%', round(100 * $t['both'] / $p) . '%');
    }
    return s191_table(array('Đội', 'Trận', 'Ghi/trận', 'Thủng/trận', 'Sạch lưới', 'Trên 2,5', 'Cùng ghi'), $rows);
}

function s191_match_stats(array $m): string
{
    $html = '';
    foreach ($m['stats'] as $s) {
        $a = (float) str_replace('%', '', $s['home']);
        $b = (float) str_replace('%', '', $s['away']);
        $sum = $a + $b;
        $html .= '<div class="s191-faceoff"><b>' . esc_html($s['home']) . '</b><span>' . esc_html($s['name']) . '</span><b>' . esc_html($s['away']) . '</b><meter min="0" max="100" value="' . ($sum > 0 ? round(100 * $a / $sum) : 50) . '" aria-label="' . esc_attr($s['name'] . ': ' . $s['home'] . ' và ' . $s['away']) . '"></meter></div>';
    }
    return $html;
}

function s191_match_events(array $m): string
{
    $html = '';
    foreach ($m['events'] as $e) {
        $html .= '<li class="s191-beat s191-beat-' . $e['side'] . ' s191-beat-' . $e['kind'] . '"><time>' . esc_html($e['min']) . '</time><span><b>' . esc_html($e['player']) . '</b><small>' . esc_html($e['text'] . ($e['other'] !== '' ? ($e['kind'] === 'goal' ? ', kiến tạo ' : ', ') . $e['other'] : '')) . '</small></span></li>';
    }
    return $html === '' ? '' : '<ol class="s191-beats">' . $html . '</ol>';
}

function s191_match_lineups(array $m): string
{
    $html = '';
    foreach (array('home', 'away') as $side) {
        $set = $m['lineups'][$side] ?? null;
        if (!$set || !$set['xi']) {
            continue;
        }
        $list = fn (array $rows) => implode('', array_map(fn ($r) => '<li><i>' . esc_html((string) ($r['num'] ?? '')) . '</i>' . esc_html((string) ($r['name'] ?? '')) . ' <small>' . esc_html((string) ($r['pos'] ?? '')) . '</small></li>', $rows));
        $html .= '<div class="s191-squad"><h3>' . esc_html($m['event'][$side]['name']) . ' <small>' . esc_html($set['shape']) . '</small></h3>' . s191_pitch($set) . '<ol class="s191-squad-list">' . $list($set['xi']) . '</ol>' . ($set['subs'] ? '<details><summary>Dự bị (' . count($set['subs']) . ')</summary><ol class="s191-squad-list">' . $list($set['subs']) . '</ol></details>' : '') . ($set['coach'] !== '' ? '<p class="s191-squad-coach">Huấn luyện viên: ' . esc_html($set['coach']) . '</p>' : '') . '</div>';
    }
    return $html === '' ? '' : '<div class="s191-squads">' . $html . '</div>';
}

function s191_short_name(string $name): string
{
    $family = array('Nguyen', 'Tran', 'Le', 'Pham', 'Hoang', 'Huynh', 'Phan', 'Bui', 'Dinh', 'Doan', 'Luong', 'Truong', 'Duong', 'Trinh', 'Ngo');
    $words = explode(' ', trim($name));
    while (count($words) > 2 && in_array(end($words), $family, true) && !in_array($words[0], $family, true)) {
        array_pop($words);
    }
    return (string) end($words);
}

function s191_pitch(array $set): string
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
            $cells .= '<li><i>' . esc_html((string) ($r['num'] ?? '')) . '</i><span>' . esc_html(s191_short_name((string) $r['name'])) . '</span></li>';
        }
        $html .= '<ul>' . $cells . '</ul>';
    }
    return '<div class="s191-pitch" aria-hidden="true">' . $html . '</div>';
}

function s191_match_players(array $m, int $max = 12): string
{
    $set = array_filter($m['players'], fn ($p) => (float) $p['rating'] > 0);
    usort($set, fn ($a, $b) => (float) $b['rating'] <=> (float) $a['rating']);
    $rows = array();
    foreach (array_slice($set, 0, $max) as $p) {
        $photo = $p['photo'] !== '' ? '<img class="s191-face" src="' . esc_url($p['photo']) . '" alt="" width="32" height="32" loading="lazy" decoding="async">' : '';
        $rows[] = array('<span class="s191-sportsman">' . $photo . '<span><b>' . esc_html($p['name']) . '</b><small>' . esc_html($m['event'][$p['side']]['name']) . '</small></span></span>', '<b>' . esc_html(s191_number($p['rating'], 1)) . '</b>', (string) (int) $p['mins'], (int) $p['goals'] . '/' . (int) $p['assists'], (int) $p['shots_on'] . '/' . (int) $p['shots'], (string) (int) $p['key_passes']);
    }
    return $rows ? s191_table(array('Cầu thủ', 'Điểm', 'Phút', 'Bàn/kiến tạo', 'Trúng đích/sút', 'Chuyền tạo cơ hội'), $rows) : '';
}

function s191_chance(array $percent, array $names): string
{
    $html = '';
    foreach (array('home', 'draw', 'away') as $i => $side) {
        $html .= '<li class="s191-possibility-' . $side . '"><b>' . round($percent[$i]) . '%</b><span>' . esc_html($names[$i]) . '</span><meter min="0" max="100" value="' . round($percent[$i]) . '"></meter></li>';
    }
    return '<ul class="s191-possibility">' . $html . '</ul>';
}

function s191_h2h_count(array $m): array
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

function s191_h2h_row(array $e): string
{
    $row = s191_ui_event($e);
    if (str_contains(wp_strip_all_tags($row), s191_time('d/m', (int) $e['ts']))) {
        return $row;
    }
    return '<div class="s191-h2h-one"><time class="s191-h2h-day" datetime="' . esc_attr(s191_time('Y-m-d', (int) $e['ts'])) . '">' . esc_html(s191_time('d/m/Y', (int) $e['ts'])) . '</time>' . $row . '</div>';
}

function s191_h2h(array $m, int $max = 8): string
{
    $n = s191_h2h_count($m);
    if (!$n['all']) {
        return '';
    }
    return '<div class="s191-h2h"><p class="s191-h2h-sum"><b>' . $n['home'] . '</b><span>' . esc_html($m['event']['home']['name']) . ' thắng</span><b>' . $n['draw'] . '</b><span>hoà</span><b>' . $n['away'] . '</b><span>' . esc_html($m['event']['away']['name']) . ' thắng</span></p><div class="s191-cluster-list">' . implode('', array_map('s191_h2h_row', array_slice(s191_event_pick($m['h2h'], 'ft'), 0, $max))) . '</div></div>';
}

function s191_match_form(array $m): string
{
    $html = '';
    foreach (array('home', 'away') as $side) {
        $rows = '';
        foreach (array_slice($m['form'][$side], 0, 5) as $f) {
            $rows .= '<li>' . esc_html($f['day'] !== '' ? s191_time('d/m', (int) strtotime($f['day'])) : '') . ' <b>' . esc_html($f['score']) . '</b> <small>' . ($f['home'] ? 'sân nhà' : 'sân khách') . '</small></li>';
        }
        $html .= $rows === '' ? '' : '<div><h3>' . esc_html($m['event'][$side]['name']) . '</h3>' . s191_form_marks(array_column(array_slice($m['form'][$side], 0, 5), 'res')) . '<ul class="s191-inputs-list">' . $rows . '</ul></div>';
    }
    return $html === '' ? '' : '<div class="s191-inputs-two">' . $html . '</div>';
}

function s191_match_head(array $m): string
{
    $e = $m['event'];
    $side = fn (array $t) => '<div class="s191-tally-team">' . s191_logo($t, 72) . '<h2>' . ($t['url'] !== '' ? '<a href="' . esc_url($t['url']) . '">' . esc_html($t['name']) . '</a>' : esc_html($t['name'])) . '</h2></div>';
    $meta = array_filter(array($e['round'], s191_time('H:i d/m/Y', $e['ts']), $e['venue'], $m['referee'] !== '' ? 'Trọng tài ' . $m['referee'] : ''));
    return '<div class="s191-tally s191-is-' . $e['state'] . '"><p class="s191-tally-league">' . ($e['league']['url'] !== '' ? '<a href="' . esc_url($e['league']['url']) . '">' . esc_html($e['league']['name']) . '</a>' : esc_html($e['league']['name'])) . '</p><div class="s191-tally-row">' . $side($e['home']) . '<div class="s191-tally-mid"><strong>' . esc_html($e['state'] === 'ns' ? s191_time('H:i', $e['ts']) : s191_event_score($e)) . '</strong><span>' . esc_html($e['state'] === 'ns' ? s191_day_label(s191_time('Y-m-d', $e['ts'])) : $e['label']) . '</span>' . ($e['note'] !== '' ? '<small>' . esc_html($e['note']) . '</small>' : '') . '</div>' . $side($e['away']) . '</div><p class="s191-tally-meta">' . esc_html(implode(' · ', $meta)) . '</p></div>';
}

function s191_view_match(array $args, string $tail): ?array
{
    if ($tail === '') {
        $list = s191_url('live') ?: s191_url('fixtures');
        return $list ? array('go' => $list) : null;
    }
    if (!preg_match('/^(\d{1,6})-(\d{1,10})(?:-([a-z0-9-]*))?$/D', $tail, $x)) {
        return null;
    }
    $m = s191_fb_match_or_plan((int) $x[1], (int) $x[2]);
    if (!$m['event']) {
        return $m['state'] === 'missing' ? null : array('title' => 'Trận đấu') + s191_problem($m, 'Nguồn chưa có dữ liệu trận này.');
    }
    $e = $m['event'];
    if ($e['url'] !== '' && basename(untrailingslashit($e['url'])) !== $tail) {
        return array('go' => $e['url']);
    }
    foreach ($e['state'] === 'unk' ? s191_fb_league((int) $x[1])['items'] : array() as $row) {
        if ((string) $row['id'] === (string) $e['id'] && $row['state'] === 'ft') {
            $e = $m['event'] = $row;
        }
    }
    $vs = $e['home']['name'] . ' vs ' . $e['away']['name'];
    $events = s191_match_events($m);
    $stats = s191_match_stats($m);
    $chance = $m['odds'] ? array_map(fn ($o) => 100 / $o / array_sum(array_map(fn ($q) => 1 / $q, $m['odds'])), $m['odds']) : $m['percent'];
    $side = ($chance ? s191_section('Xác suất trước trận', s191_chance($chance, array($e['home']['name'], 'Hoà', $e['away']['name'])) . '<p class="s191-guideline">' . ($m['odds'] ? 'Quy đổi từ giá 1X2 của nguồn, đã bỏ phần lợi nhuận nhà cung cấp.' : 'Theo mô hình của nguồn dữ liệu.') . '</p>') : '') . s191_section('Phong độ gần đây', s191_match_form($m));
    $none = $events === '' && $stats === '' ? s191_gap($e['state'] === 'ns' ? 'Trận chưa bắt đầu' : 'Chưa có diễn biến', $e['state'] === 'ns' ? 'Đội hình thường có khoảng một giờ trước trận. Diễn biến và số liệu xuất hiện khi bóng lăn.' : 'Nguồn không cung cấp diễn biến chi tiết cho trận này.') : '';
    $zone = in_array($e['state'], array('live', 'ns'), true) && $e['ts'] < time() + 2 * HOUR_IN_SECONDS;
    $schema = array('@type' => 'SportsEvent', 'name' => $vs, 'startDate' => s191_time('c', $e['ts']), 'url' => $e['url'], 'sport' => 'Football', 'eventStatus' => 'https://schema.org/' . ($e['label'] === 'Hoãn' ? 'EventPostponed' : ($e['state'] === 'off' ? 'EventCancelled' : 'EventScheduled')), 'homeTeam' => array('@type' => 'SportsTeam', 'name' => $e['home']['name']), 'awayTeam' => array('@type' => 'SportsTeam', 'name' => $e['away']['name']));
    if ($e['venue'] !== '') {
        $schema['location'] = array('@type' => 'Place', 'name' => $e['venue']);
    }
    return array(
        'title' => $vs . ', ' . s191_time('d/m/Y', $e['ts']), 'lead' => '', 'desc' => s191_event_words($e) . '. Diễn biến, đội hình, số liệu và lịch sử đối đầu.',
        'html' => s191_live('match', s191_match_head($m) . s191_stamp($m) . s191_state($m, '') . ($events . $stats !== '' ? s191_fb_stop($m) : '') . $none . '<div class="s191-two"><div>' . s191_section('Diễn biến', $events) . s191_section('Số liệu trận đấu', $stats) . s191_section('Đội hình', s191_match_lineups($m)) . s191_section('Điểm cầu thủ', s191_match_players($m)) . '</div><div>' . $side . s191_section('Lịch sử đối đầu', s191_h2h($m)) . '</div></div>', $zone),
        'crumbs' => array_values(array_filter(array(array($e['league']['name'], $e['league']['url'])), fn ($c) => $c[1] !== '')),
        'ttl' => $e['state'] === 'live' ? 30 : 600, 'schema' => array($schema),
    );
}

function s191_view_team(array $args, string $tail): ?array
{
    if (!preg_match('/^(\d{1,6})-(\d{1,7})(?:-([a-z0-9-]*))?$/D', $tail, $x)) {
        $list = $tail === '' ? s191_url('standings') : '';
        return $list ? array('go' => $list) : null;
    }
    $teams = s191_fb_teams((int) $x[1]);
    $id = (int) $x[2];
    $mine = array_values(array_filter($teams['state'] === 'error' ? array() : s191_fb_league((int) $x[1])['items'], fn ($e) => $e['home']['id'] === $id || $e['away']['id'] === $id));
    if (!$mine) {
        $name = 'Đội bóng số ' . $id;
        foreach (array_merge(s191_fb_day(s191_day())['items'], s191_fb_hot(1000)['items']) as $e) {
            $name = $e['home']['id'] === $id ? $e['home']['name'] : ($e['away']['id'] === $id ? $e['away']['name'] : $name);
        }
        return $teams['state'] !== 'ok' && $teams['state'] !== 'stale' ? array('title' => $name) + s191_problem($teams, 'Nguồn chưa có lịch mùa này của giải, nên trang đội chưa có số liệu.') : null;
    }
    $team = $mine[0]['home']['id'] === $id ? $mine[0]['home'] : $mine[0]['away'];
    if (basename(untrailingslashit($team['url'])) !== $tail) {
        return array('go' => $team['url']);
    }
    $t = $teams['items'][$id] ?? null;
    $league = $teams['league'];
    $year = s191_fb_season_name((int) $x[1], $teams['season']);
    $next = array_slice(s191_event_pick($mine, 'ns'), 0, 6);
    $done = array_reverse(array_slice(s191_event_pick($mine, 'ft'), -10));
    $head = '<div class="s191-contender-head">' . s191_logo($team, 84) . '<div><h2>' . esc_html($team['name']) . '</h2><p>' . ($league['url'] !== '' ? '<a href="' . esc_url($league['url']) . '">' . esc_html($league['name']) . '</a>' : esc_html($league['name'])) . ' ' . esc_html($year) . '</p>' . ($t ? s191_form_marks(array_column(array_slice($t['form'], -6), 'r')) : '') . '</div></div>';
    $p = $t ? max(1, $t['pl']) : 1;
    $num = $t ? s191_numbers(array(array('Trận', $t['pl']), array('Ghi mỗi trận', s191_number($t['gf'] / $p, 2)), array('Thủng mỗi trận', s191_number($t['ga'] / $p, 2)), array('Giữ sạch lưới', $t['clean']))) . s191_table(array('Sân', 'Thắng', 'Hoà', 'Thua'), array(array('Nhà', ...array_map('strval', $t['home'])), array('Khách', ...array_map('strval', $t['away'])))) : '';
    return array(
        'title' => $team['name'] . ' mùa ' . $year, 'lead' => '', 'desc' => 'Lịch đấu, kết quả, phong độ và số liệu của ' . $team['name'] . ' ở ' . $league['name'] . ' ' . $year . '.',
        'html' => $head . $num . s191_fb_open($mine) . '<div class="s191-two s191-two-team"><div>' . s191_section('Trận sắp tới', $next ? s191_by_day($next) : s191_gap('Chưa có lịch mới', 'Giải chưa xếp trận tiếp theo của đội.')) . '</div><div>' . s191_section('Kết quả gần nhất', $done ? s191_by_day($done, true) : '') . '</div></div>',
        'crumbs' => array_values(array_filter(array(array($league['name'], $league['url'])), fn ($c) => $c[1] !== '')), 'ttl' => 900,
    );
}
