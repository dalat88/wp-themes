<?php
defined('ABSPATH') || exit;

function s127_view_fixtures(array $args, string $tail): ?array
{
    $day = s127_day_tail($tail, -1, 13);
    if ($day === '') {
        return null;
    }
    $day = $tail === '' && !empty($args['offset']) ? s127_day((int) $args['offset']) : $day;
    $list = s127_fb_day($day);
    $key = s127_view_key('fixtures');
    $label = s127_day_label($day);
    return array(
        'html' => s127_day_nav($key, $day, -1, 7) . s127_live('day', s127_stamp($list) . s127_board($list, 'Nguồn chưa xếp trận nào cho ' . $label . '.'), $day === s127_day(), $day),
        'index' => (bool) $list['items'], 'ttl' => $day === s127_day() ? 45 : 600,
    ) + ($tail !== '' ? array('title' => 'Lịch bóng đá ' . s127_weekday($day) . ' ' . s127_time('d/m/Y', s127_day_ts($day)), 'lead' => count($list['items']) . ' trận theo giờ Việt Nam.') : array());
}

function s127_top_leagues(): array
{
    $all = s127_fb_leagues()['items'];
    $out = array();
    foreach (S127_SITE['top_leagues'] as $id) {
        if (isset($all[$id])) {
            $out[$id] = $all[$id];
        }
    }
    return $out;
}

function s127_league_tabs(string $view, int $here): string
{
    $tabs = array();
    foreach (s127_top_leagues() as $id => $l) {
        $tabs[] = array($l['name'], s127_url($view, array($id, $l['name'])), $id === $here);
    }
    return s127_tabs($tabs, 'Chọn giải');
}

function s127_league_pick(string $view, array $args, string $tail): ?array
{
    if (!empty($args['league'])) {
        return $tail === '' ? array((int) $args['league'], false) : null;
    }
    if ($tail === '') {
        return array((int) S127_SITE['top_leagues'][0], false);
    }
    [$id, $slug] = s127_tail_id($tail);
    $league = $id ? (s127_fb_leagues()['items'][$id] ?? null) : null;
    if (!$league && $id && s127_fb_leagues()['items']) {
        return null;
    }
    if ($league && $slug !== s127_slug($league['name'])) {
        return array($id, true, 'go' => s127_url($view, array($id, $league['name'])));
    }
    return $id ? array($id, true) : null;
}

function s127_rank_table(array $group, int $league, int $max = 0, bool $wide = true): string
{
    $rows = '';
    foreach ($group['rows'] as $i => $r) {
        if ($max && $i >= $max) {
            break;
        }
        $gd = (int) $r['gd'];
        $rows .= '<tr' . ($r['zone'][0] !== '' ? ' class="s127-zone-' . $r['zone'][0] . '"' : '') . '><td class="s127-rank-no">' . (int) $r['rk'] . '</td><th scope="row">' . s127_who($r['team']) . '</th><td>' . (int) $r['pl'] . '</td>'
            . ($wide ? '<td class="s127-stretched">' . (int) $r['w'] . '</td><td class="s127-stretched">' . (int) $r['d'] . '</td><td class="s127-stretched">' . (int) $r['l'] . '</td><td class="s127-stretched">' . (int) $r['gf'] . ':' . (int) $r['ga'] . '</td>' : '')
            . '<td>' . ($gd > 0 ? '+' : '') . $gd . '</td><td class="s127-rank-points">' . (int) $r['pts'] . '</td>' . ($wide ? '<td class="s127-stretched">' . s127_form_marks($r['form']) . '</td>' : '') . '</tr>';
    }
    return '<div class="s127-swipe"><table class="s127-rank">' . ($group['name'] !== '' && preg_match('/^Bảng /u', $group['name']) ? '<caption>' . esc_html($group['name']) . '</caption>' : '') . '<thead><tr><th scope="col"><abbr title="Thứ hạng">#</abbr></th><th scope="col">Đội</th><th scope="col"><abbr title="Số trận">Tr</abbr></th>'
        . ($wide ? '<th scope="col" class="s127-stretched"><abbr title="Thắng">T</abbr></th><th scope="col" class="s127-stretched"><abbr title="Hoà">H</abbr></th><th scope="col" class="s127-stretched"><abbr title="Thua">B</abbr></th><th scope="col" class="s127-stretched">Bàn</th>' : '')
        . '<th scope="col"><abbr title="Hiệu số">HS</abbr></th><th scope="col">Điểm</th>' . ($wide ? '<th scope="col" class="s127-stretched">5 trận</th>' : '') . '</tr></thead><tbody>' . $rows . '</tbody></table></div>';
}

function s127_rank_keys(array $group): string
{
    $keys = array();
    foreach ($group['rows'] as $r) {
        if ($r['zone'][0] !== '') {
            $keys[$r['zone'][1]] = $r['zone'][0];
        }
    }
    $html = '';
    foreach ($keys as $name => $kind) {
        $html .= '<li class="s127-key-' . $kind . '">' . esc_html((string) $name) . '</li>';
    }
    return $html === '' ? '' : '<ul class="s127-keys">' . $html . '</ul>';
}

function s127_rank_all(array $table): string
{
    $html = '';
    foreach ($table['items'] as $group) {
        $html .= '<div class="s127-rank-box">' . s127_rank_table($group, (int) $table['league']['id']) . '</div>';
    }
    return $html === '' ? s127_state($table, 'Giải này chưa có bảng xếp hạng ở mùa hiện tại.') : s127_state($table, '') . (count($table['items']) > 1 ? '<div class="s127-rank-many">' . $html . '</div>' : $html) . s127_rank_keys($table['items'][0]);
}

function s127_view_standings(array $args, string $tail): ?array
{
    $pick = s127_league_pick('standings', $args, $tail);
    if (!$pick || isset($pick['go'])) {
        return $pick;
    }
    $table = s127_fb_table($pick[0]);
    $season = $table['season'] ? s127_fb_season_name($pick[0], $table['season']) : '';
    return array(
        'html' => (empty($args['league']) ? s127_league_tabs('standings', $pick[0]) : '') . '<h2 class="s127-view-name">' . esc_html($table['league']['name']) . ($season !== '' ? ' <small>mùa ' . esc_html($season) . '</small>' : '') . '</h2>' . s127_stamp($table) . s127_rank_all($table),
        'index' => (bool) $table['items'],
    ) + ($pick[1] ? array('title' => 'Bảng xếp hạng ' . $table['league']['name'] . ($season !== '' ? ' ' . $season : ''), 'lead' => 'Thứ hạng, hiệu số và phong độ năm trận gần nhất của ' . $table['league']['name'] . '.') : array());
}

function s127_view_leagues(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $list = s127_fb_leagues();
    $lands = array();
    foreach ($list['items'] as $l) {
        $lands[$l['country']][] = $l;
    }
    uksort($lands, fn ($a, $b) => strnatcasecmp(remove_accents($a), remove_accents($b)));
    $link = fn ($l) => '<a href="' . esc_url($l['url'] ?: s127_url('standings', array($l['id'], $l['name']))) . '" data-find="' . esc_attr(remove_accents(mb_strtolower($l['name'] . ' ' . $l['country']))) . '">' . esc_html($l['name']) . '</a>';
    $top = '';
    foreach (s127_top_leagues() as $l) {
        $top .= '<a class="s127-contest-card" href="' . esc_url($l['url'] ?: s127_url('standings', array($l['id'], $l['name']))) . '">' . ($l['logo'] !== '' ? '<img src="' . esc_url($l['logo']) . '" alt="" width="40" height="40" loading="lazy" decoding="async">' : '') . '<b>' . esc_html($l['name']) . '</b><small>' . esc_html($l['country']) . '</small></a>';
    }
    $html = '';
    foreach ($lands as $land => $items) {
        $flag = $items[0]['flag'] !== '' ? s127_flag($items[0]['flag'], (string) $land) : '';
        $html .= '<details class="s127-land" data-group><summary>' . $flag . '<span>' . esc_html((string) $land) . '</span><small>' . count($items) . '</small></summary><div class="s127-land-list">' . implode('', array_map($link, $items)) . '</div></details>';
    }
    return array('html' => '<div class="s127-contest-cards">' . $top . '</div>' . s127_state($list, 'Nguồn chưa trả danh mục giải.') . '<div data-board><div class="s127-strainer"><label class="s127-strainer-find">' . s127_icon('search', 18) . '<span class="s127-sr">Tìm giải</span><input type="search" data-find-input placeholder="Tìm trong ' . count($list['items']) . ' giải" autocomplete="off"></label></div><div class="s127-lands">' . $html . '</div><p class="s127-listing-none" data-none hidden>Không có giải nào khớp.</p></div>', 'ttl' => 3600);
}

function s127_league_links(int $id, string $name, string $here): string
{
    $tabs = array();
    foreach (array('league' => 'Tổng quan', 'rounds' => 'Vòng đấu', 'standings' => 'Bảng xếp hạng', 'scorers' => 'Ghi bàn', 'stats' => 'Số liệu', 'form' => 'Phong độ') as $view => $label) {
        $tabs[] = array($label, s127_url($view, array($id, $name)), $view === $here);
    }
    return s127_tabs($tabs, 'Mục của ' . $name);
}

function s127_view_league(array $args, string $tail): ?array
{
    if ($tail === '' && empty($args['league'])) {
        $go = s127_url('leagues');
        return $go !== '' ? array('go' => $go) : s127_view_leagues($args, $tail);
    }
    $pick = s127_league_pick('league', $args, $tail);
    if (!$pick || isset($pick['go'])) {
        return $pick;
    }
    $id = $pick[0];
    $season = s127_fb_league($id);
    $table = s127_fb_table($id);
    $name = $table['items'] || !$season['items'] ? $table['league']['name'] : $season['league']['name'];
    $live = s127_event_pick($season['items'], 'live');
    $next = array_slice(s127_event_pick($season['items'], 'ns'), 0, 10);
    $done = array_reverse(array_slice(s127_event_pick($season['items'], 'ft'), -10));
    $n = s127_fb_totals($season['items']);
    $links = s127_league_links($id, $name, 'league');
    $year = s127_fb_season_name($id, $season['season']);
    $more = s127_url('standings', array($id, $name));
    $rank = $more !== '' ? s127_rank_table($table['items'][0] ?? array('rows' => array(), 'name' => ''), $id, 10, false) : implode('', array_map(fn ($group) => s127_rank_table($group, $id, 0, false), $table['items']));
    return array(
        'html' => $links . s127_state($season, '') . ($n['done'] ? s127_numbers(array(array('Mùa', preg_replace('/^20(?=\d\d\/)/', '', $year)), array('Trận đã đá', $n['done']), array('Bàn thắng', $n['goals']), array('Bàn mỗi trận', s127_number($n['goals'] / $n['done'], 2)))) : '') . s127_fb_open($season['items'])
            . '<div class="s127-two"><div>' . ($live ? s127_section('Đang đá', s127_by_day($live)) : '') . s127_section('Sắp tới', $next ? s127_by_day($next) : s127_none($season, 'Giải chưa có trận nào sắp diễn ra.'), s127_url('rounds', array($id, $name)), 'Từng vòng') . s127_section('Vừa xong', $done ? s127_by_day($done, true) : '') . '</div><div>'
            . s127_section('Bảng xếp hạng', $table['items'] ? $rank : s127_state($table, 'Giải này không có bảng xếp hạng.'), $more, 'Đầy đủ') . '</div></div>',
        'index' => (bool) ($season['items'] || $table['items']),
    ) + ($pick[1] ? array('title' => $name . ' ' . $year, 'lead' => 'Lịch đấu, kết quả và thứ hạng ' . $name . ' mùa ' . $year . '.', 'crumbs' => array(array(get_the_title(s127_view_page(s127_view_key('leagues') ?: s127_view_key('league'))), s127_url('leagues') ?: s127_url('league')))) : array());
}

function s127_view_scorers(array $args, string $tail): ?array
{
    $pick = s127_league_pick('scorers', $args, $tail);
    if (!$pick || isset($pick['go'])) {
        return $pick;
    }
    $list = s127_fb_scorers($pick[0]);
    $name = $list['league']['name'];
    $year = s127_fb_season_name($pick[0], $list['season']);
    return array(
        'html' => s127_league_tabs('scorers', $pick[0]) . '<h2 class="s127-view-name">' . esc_html($name) . ' <small>mùa ' . esc_html($year) . '</small></h2>' . s127_fb_late($list) . ($list['items'] ? s127_state($list, '') . s127_scorer_table($list['items']) : s127_state($list, 'Nguồn chưa công bố danh sách ghi bàn của ' . $name . '.')),
        'index' => (bool) $list['items'], 'ttl' => 900,
    ) + ($pick[1] ? array('title' => 'Vua phá lưới ' . $name . ' ' . $year, 'lead' => 'Số bàn, kiến tạo và số phút cho mỗi bàn ở ' . $name . '.') : array());
}

function s127_view_stats(array $args, string $tail): ?array
{
    $pick = s127_league_pick('stats', $args, $tail);
    if (!$pick || isset($pick['go'])) {
        return $pick;
    }
    $teams = s127_fb_teams($pick[0]);
    $all = s127_fb_league($pick[0])['items'];
    $n = s127_fb_totals(s127_fb_counted($all));
    $left = count(s127_event_pick($all, 'ft')) - $n['done'];
    $name = $teams['league']['name'];
    $html = s127_league_tabs('stats', $pick[0]) . '<h2 class="s127-view-name">' . esc_html($name) . ' <small>mùa ' . esc_html(s127_fb_season_name($pick[0], $teams['season'])) . '</small></h2>';
    if (!$n['done']) {
        return array('html' => $html . s127_state($teams, 'Mùa này chưa có trận nào kết thúc để thống kê.'), 'index' => false);
    }
    $pct = fn ($v) => round(100 * $v / $n['done']) . '%';
    $html .= s127_state($teams, '') . s127_numbers(array(array('Trận đã chốt', $n['done']), array('Bàn mỗi trận', s127_number($n['goals'] / $n['done'], 2)), array('Trên 2,5 bàn', $pct($n['over'])), array('Hai đội cùng ghi', $pct($n['both']))))
        . s127_section('Kết quả chia theo sân', s127_meter(100 * $n['home'] / $n['done'], 'Chủ nhà thắng') . s127_meter(100 * $n['draw'] / $n['done'], 'Hoà') . s127_meter(100 * $n['away'] / $n['done'], 'Khách thắng'));
    $scores = array();
    foreach (array_slice($n['scores'], 0, 8, true) as $score => $k) {
        $scores[] = s127_meter(100 * $k / $n['done'], (string) $score, $k . ' trận');
    }
    $html .= s127_section('Tỷ số hay gặp', implode('', $scores)) . s127_section('Từng đội', s127_team_table($teams['items']));
    $html .= ($left ? '<p class="s127-guideline">Không tính ' . $left . ' trận play-off, chung kết hoặc xử thua.</p>' : '') . s127_fb_open($all);
    return array('html' => $html, 'ttl' => 900) + ($pick[1] ? array('title' => 'Thống kê ' . $name . ' ' . s127_fb_season_name($pick[0], $teams['season']), 'lead' => 'Bàn thắng, tỷ số hay gặp và số liệu từng đội sau ' . $n['done'] . ' trận.') : array());
}

function s127_team_table(array $teams, int $max = 0): string
{
    uasort($teams, fn ($a, $b) => $b['gf'] / max(1, $b['pl']) <=> $a['gf'] / max(1, $a['pl']));
    $rows = array();
    foreach ($max ? array_slice($teams, 0, $max) : $teams as $t) {
        $p = max(1, $t['pl']);
        $rows[] = array(s127_who($t['team']), (string) $t['pl'], s127_number($t['gf'] / $p, 2), s127_number($t['ga'] / $p, 2), (string) $t['clean'], round(100 * $t['over'] / $p) . '%', round(100 * $t['both'] / $p) . '%');
    }
    return s127_table(array('Đội', 'Trận', 'Ghi/trận', 'Thủng/trận', 'Sạch lưới', 'Trên 2,5', 'Cùng ghi'), $rows);
}

function s127_match_stats(array $m): string
{
    $html = '';
    foreach ($m['stats'] as $s) {
        $a = (float) str_replace('%', '', $s['home']);
        $b = (float) str_replace('%', '', $s['away']);
        $sum = $a + $b;
        $html .= '<div class="s127-showdown"><b>' . esc_html($s['home']) . '</b><span>' . esc_html($s['name']) . '</span><b>' . esc_html($s['away']) . '</b><meter min="0" max="100" value="' . ($sum > 0 ? round(100 * $a / $sum) : 50) . '" aria-label="' . esc_attr($s['name'] . ': ' . $s['home'] . ' và ' . $s['away']) . '"></meter></div>';
    }
    return $html;
}

function s127_match_events(array $m): string
{
    $html = '';
    foreach ($m['events'] as $e) {
        $html .= '<li class="s127-beat s127-beat-' . $e['side'] . ' s127-beat-' . $e['kind'] . '"><time>' . esc_html($e['min']) . '</time><span><b>' . esc_html($e['player']) . '</b><small>' . esc_html($e['text'] . ($e['other'] !== '' ? ($e['kind'] === 'goal' ? ', kiến tạo ' : ', ') . $e['other'] : '')) . '</small></span></li>';
    }
    return $html === '' ? '' : '<ol class="s127-beats">' . $html . '</ol>';
}

function s127_match_lineups(array $m): string
{
    $html = '';
    foreach (array('home', 'away') as $side) {
        $set = $m['lineups'][$side] ?? null;
        if (!$set || !$set['xi']) {
            continue;
        }
        $list = fn (array $rows) => implode('', array_map(fn ($r) => '<li><i>' . esc_html((string) ($r['num'] ?? '')) . '</i>' . esc_html((string) ($r['name'] ?? '')) . ' <small>' . esc_html((string) ($r['pos'] ?? '')) . '</small></li>', $rows));
        $html .= '<div class="s127-squad"><h3>' . esc_html($m['event'][$side]['name']) . ' <small>' . esc_html($set['shape']) . '</small></h3>' . s127_pitch($set) . '<ol class="s127-squad-list">' . $list($set['xi']) . '</ol>' . ($set['subs'] ? '<details><summary>Dự bị (' . count($set['subs']) . ')</summary><ol class="s127-squad-list">' . $list($set['subs']) . '</ol></details>' : '') . ($set['coach'] !== '' ? '<p class="s127-squad-coach">Huấn luyện viên: ' . esc_html($set['coach']) . '</p>' : '') . '</div>';
    }
    return $html === '' ? '' : '<div class="s127-squads">' . $html . '</div>';
}

function s127_short_name(string $name): string
{
    $family = array('Nguyen', 'Tran', 'Le', 'Pham', 'Hoang', 'Huynh', 'Phan', 'Bui', 'Dinh', 'Doan', 'Luong', 'Truong', 'Duong', 'Trinh', 'Ngo');
    $words = explode(' ', trim($name));
    while (count($words) > 2 && in_array(end($words), $family, true) && !in_array($words[0], $family, true)) {
        array_pop($words);
    }
    return (string) end($words);
}

function s127_pitch(array $set): string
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
            $cells .= '<li><i>' . esc_html((string) ($r['num'] ?? '')) . '</i><span>' . esc_html(s127_short_name((string) $r['name'])) . '</span></li>';
        }
        $html .= '<ul>' . $cells . '</ul>';
    }
    return '<div class="s127-pitch" aria-hidden="true">' . $html . '</div>';
}

function s127_match_players(array $m, int $max = 12): string
{
    $set = array_filter($m['players'], fn ($p) => (float) $p['rating'] > 0);
    usort($set, fn ($a, $b) => (float) $b['rating'] <=> (float) $a['rating']);
    $rows = array();
    foreach (array_slice($set, 0, $max) as $p) {
        $photo = $p['photo'] !== '' ? '<img class="s127-face" src="' . esc_url($p['photo']) . '" alt="" width="32" height="32" loading="lazy" decoding="async">' : '';
        $rows[] = array('<span class="s127-footballer">' . $photo . '<span><b>' . esc_html($p['name']) . '</b><small>' . esc_html($m['event'][$p['side']]['name']) . '</small></span></span>', '<b>' . esc_html(s127_number($p['rating'], 1)) . '</b>', (string) (int) $p['mins'], (int) $p['goals'] . '/' . (int) $p['assists'], (int) $p['shots_on'] . '/' . (int) $p['shots'], (string) (int) $p['key_passes']);
    }
    return $rows ? s127_table(array('Cầu thủ', 'Điểm', 'Phút', 'Bàn/kiến tạo', 'Trúng đích/sút', 'Chuyền tạo cơ hội'), $rows) : '';
}

function s127_chance(array $percent, array $names): string
{
    $html = '';
    foreach (array('home', 'draw', 'away') as $i => $side) {
        $html .= '<li class="s127-probable-' . $side . '"><b>' . round($percent[$i]) . '%</b><span>' . esc_html($names[$i]) . '</span><meter min="0" max="100" value="' . round($percent[$i]) . '"></meter></li>';
    }
    return '<ul class="s127-probable">' . $html . '</ul>';
}

function s127_h2h_count(array $m): array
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

function s127_h2h_row(array $e): string
{
    $row = s127_ui_event($e);
    if (str_contains(wp_strip_all_tags($row), s127_time('d/m', (int) $e['ts']))) {
        return $row;
    }
    return '<div class="s127-h2h-one"><time class="s127-h2h-day" datetime="' . esc_attr(s127_time('Y-m-d', (int) $e['ts'])) . '">' . esc_html(s127_time('d/m/Y', (int) $e['ts'])) . '</time>' . $row . '</div>';
}

function s127_h2h(array $m, int $max = 8): string
{
    $n = s127_h2h_count($m);
    if (!$n['all']) {
        return '';
    }
    return '<div class="s127-h2h"><p class="s127-h2h-sum"><b>' . $n['home'] . '</b><span>' . esc_html($m['event']['home']['name']) . ' thắng</span><b>' . $n['draw'] . '</b><span>hoà</span><b>' . $n['away'] . '</b><span>' . esc_html($m['event']['away']['name']) . ' thắng</span></p><div class="s127-family-list">' . implode('', array_map('s127_h2h_row', array_slice(s127_event_pick($m['h2h'], 'ft'), 0, $max))) . '</div></div>';
}

function s127_match_form(array $m): string
{
    $html = '';
    foreach (array('home', 'away') as $side) {
        $rows = '';
        foreach (array_slice($m['form'][$side], 0, 5) as $f) {
            $rows .= '<li>' . esc_html($f['day'] !== '' ? s127_time('d/m', (int) strtotime($f['day'])) : '') . ' <b>' . esc_html($f['score']) . '</b> <small>' . ($f['home'] ? 'sân nhà' : 'sân khách') . '</small></li>';
        }
        $html .= $rows === '' ? '' : '<div><h3>' . esc_html($m['event'][$side]['name']) . '</h3>' . s127_form_marks(array_column(array_slice($m['form'][$side], 0, 5), 'res')) . '<ul class="s127-request-list">' . $rows . '</ul></div>';
    }
    return $html === '' ? '' : '<div class="s127-request-two">' . $html . '</div>';
}

function s127_match_head(array $m): string
{
    $e = $m['event'];
    $side = fn (array $t) => '<div class="s127-points-team">' . s127_logo($t, 72) . '<h2>' . ($t['url'] !== '' ? '<a href="' . esc_url($t['url']) . '">' . esc_html($t['name']) . '</a>' : esc_html($t['name'])) . '</h2></div>';
    $meta = array_filter(array($e['round'], s127_time('H:i d/m/Y', $e['ts']), $e['venue'], $m['referee'] !== '' ? 'Trọng tài ' . $m['referee'] : ''));
    return '<div class="s127-points s127-is-' . $e['state'] . '"><p class="s127-points-league">' . ($e['league']['url'] !== '' ? '<a href="' . esc_url($e['league']['url']) . '">' . esc_html($e['league']['name']) . '</a>' : esc_html($e['league']['name'])) . '</p><div class="s127-points-row">' . $side($e['home']) . '<div class="s127-points-mid"><strong>' . esc_html($e['state'] === 'ns' ? s127_time('H:i', $e['ts']) : s127_event_score($e)) . '</strong><span>' . esc_html($e['state'] === 'ns' ? s127_day_label(s127_time('Y-m-d', $e['ts'])) : $e['label']) . '</span>' . ($e['note'] !== '' ? '<small>' . esc_html($e['note']) . '</small>' : '') . '</div>' . $side($e['away']) . '</div><p class="s127-points-meta">' . esc_html(implode(' · ', $meta)) . '</p></div>';
}

function s127_view_match(array $args, string $tail): ?array
{
    if ($tail === '') {
        $list = s127_url('live') ?: s127_url('fixtures');
        return $list ? array('go' => $list) : null;
    }
    if (!preg_match('/^(\d{1,6})-(\d{1,10})(?:-([a-z0-9-]*))?$/D', $tail, $x)) {
        return null;
    }
    $m = s127_fb_match_or_plan((int) $x[1], (int) $x[2]);
    if (!$m['event']) {
        return $m['state'] === 'missing' ? null : array('title' => 'Trận đấu') + s127_problem($m, 'Nguồn chưa có dữ liệu trận này.');
    }
    $e = $m['event'];
    if ($e['url'] !== '' && basename(untrailingslashit($e['url'])) !== $tail) {
        return array('go' => $e['url']);
    }
    foreach ($e['state'] === 'unk' ? s127_fb_league((int) $x[1])['items'] : array() as $row) {
        if ((string) $row['id'] === (string) $e['id'] && $row['state'] === 'ft') {
            $e = $m['event'] = $row;
        }
    }
    $vs = $e['home']['name'] . ' vs ' . $e['away']['name'];
    $events = s127_match_events($m);
    $stats = s127_match_stats($m);
    $chance = $m['odds'] ? array_map(fn ($o) => 100 / $o / array_sum(array_map(fn ($q) => 1 / $q, $m['odds'])), $m['odds']) : $m['percent'];
    $side = ($chance ? s127_section('Xác suất trước trận', s127_chance($chance, array($e['home']['name'], 'Hoà', $e['away']['name'])) . '<p class="s127-guideline">' . ($m['odds'] ? 'Quy đổi từ giá 1X2 của nguồn, đã bỏ phần lợi nhuận nhà cung cấp.' : 'Theo mô hình của nguồn dữ liệu.') . '</p>') : '') . s127_section('Phong độ gần đây', s127_match_form($m));
    $none = $events === '' && $stats === '' ? s127_gap($e['state'] === 'ns' ? 'Trận chưa bắt đầu' : 'Chưa có diễn biến', $e['state'] === 'ns' ? 'Đội hình thường có khoảng một giờ trước trận. Diễn biến và số liệu xuất hiện khi bóng lăn.' : 'Nguồn không cung cấp diễn biến chi tiết cho trận này.') : '';
    $zone = in_array($e['state'], array('live', 'ns'), true) && $e['ts'] < time() + 2 * HOUR_IN_SECONDS;
    $schema = array('@type' => 'SportsEvent', 'name' => $vs, 'startDate' => s127_time('c', $e['ts']), 'url' => $e['url'], 'sport' => 'Football', 'eventStatus' => 'https://schema.org/' . ($e['label'] === 'Hoãn' ? 'EventPostponed' : ($e['state'] === 'off' ? 'EventCancelled' : 'EventScheduled')), 'homeTeam' => array('@type' => 'SportsTeam', 'name' => $e['home']['name']), 'awayTeam' => array('@type' => 'SportsTeam', 'name' => $e['away']['name']));
    if ($e['venue'] !== '') {
        $schema['location'] = array('@type' => 'Place', 'name' => $e['venue']);
    }
    return array(
        'title' => $vs . ', ' . s127_time('d/m/Y', $e['ts']), 'lead' => '', 'desc' => s127_event_words($e) . '. Diễn biến, đội hình, số liệu và lịch sử đối đầu.',
        'html' => s127_live('match', s127_match_head($m) . s127_stamp($m) . s127_state($m, '') . ($events . $stats !== '' ? s127_fb_stop($m) : '') . $none . '<div class="s127-two"><div>' . s127_section('Diễn biến', $events) . s127_section('Số liệu trận đấu', $stats) . s127_section('Đội hình', s127_match_lineups($m)) . s127_section('Điểm cầu thủ', s127_match_players($m)) . '</div><div>' . $side . s127_section('Lịch sử đối đầu', s127_h2h($m)) . '</div></div>', $zone),
        'crumbs' => array_values(array_filter(array(array($e['league']['name'], $e['league']['url'])), fn ($c) => $c[1] !== '')),
        'ttl' => $e['state'] === 'live' ? 30 : 600, 'schema' => array($schema),
    );
}

function s127_view_team(array $args, string $tail): ?array
{
    if (!preg_match('/^(\d{1,6})-(\d{1,7})(?:-([a-z0-9-]*))?$/D', $tail, $x)) {
        $list = $tail === '' ? s127_url('standings') : '';
        return $list ? array('go' => $list) : null;
    }
    $teams = s127_fb_teams((int) $x[1]);
    $id = (int) $x[2];
    $mine = array_values(array_filter($teams['state'] === 'error' ? array() : s127_fb_league((int) $x[1])['items'], fn ($e) => $e['home']['id'] === $id || $e['away']['id'] === $id));
    if (!$mine) {
        $name = 'Đội bóng số ' . $id;
        foreach (array_merge(s127_fb_day(s127_day())['items'], s127_fb_hot(1000)['items']) as $e) {
            $name = $e['home']['id'] === $id ? $e['home']['name'] : ($e['away']['id'] === $id ? $e['away']['name'] : $name);
        }
        return $teams['state'] !== 'ok' && $teams['state'] !== 'stale' ? array('title' => $name) + s127_problem($teams, 'Nguồn chưa có lịch mùa này của giải, nên trang đội chưa có số liệu.') : null;
    }
    $team = $mine[0]['home']['id'] === $id ? $mine[0]['home'] : $mine[0]['away'];
    if (basename(untrailingslashit($team['url'])) !== $tail) {
        return array('go' => $team['url']);
    }
    $t = $teams['items'][$id] ?? null;
    $league = $teams['league'];
    $year = s127_fb_season_name((int) $x[1], $teams['season']);
    $next = array_slice(s127_event_pick($mine, 'ns'), 0, 6);
    $done = array_reverse(array_slice(s127_event_pick($mine, 'ft'), -10));
    $head = '<div class="s127-club-head">' . s127_logo($team, 84) . '<div><h2>' . esc_html($team['name']) . '</h2><p>' . ($league['url'] !== '' ? '<a href="' . esc_url($league['url']) . '">' . esc_html($league['name']) . '</a>' : esc_html($league['name'])) . ' ' . esc_html($year) . '</p>' . ($t ? s127_form_marks(array_column(array_slice($t['form'], -6), 'r')) : '') . '</div></div>';
    $p = $t ? max(1, $t['pl']) : 1;
    $num = $t ? s127_numbers(array(array('Trận', $t['pl']), array('Ghi mỗi trận', s127_number($t['gf'] / $p, 2)), array('Thủng mỗi trận', s127_number($t['ga'] / $p, 2)), array('Giữ sạch lưới', $t['clean']))) . s127_table(array('Sân', 'Thắng', 'Hoà', 'Thua'), array(array('Nhà', ...array_map('strval', $t['home'])), array('Khách', ...array_map('strval', $t['away'])))) : '';
    return array(
        'title' => $team['name'] . ' mùa ' . $year, 'lead' => '', 'desc' => 'Lịch đấu, kết quả, phong độ và số liệu của ' . $team['name'] . ' ở ' . $league['name'] . ' ' . $year . '.',
        'html' => $head . $num . s127_fb_open($mine) . '<div class="s127-two s127-two-team"><div>' . s127_section('Trận sắp tới', $next ? s127_by_day($next) : s127_gap('Chưa có lịch mới', 'Giải chưa xếp trận tiếp theo của đội.')) . '</div><div>' . s127_section('Kết quả gần nhất', $done ? s127_by_day($done, true) : '') . '</div></div>',
        'crumbs' => array_values(array_filter(array(array($league['name'], $league['url'])), fn ($c) => $c[1] !== '')), 'ttl' => 900,
    );
}

function s127_focus(int $max, string $state = 'ns'): array
{
    $list = $state === 'ns' ? s127_fb_hot(1000) : s127_fb_day(s127_day());
    $items = array_values(array_filter($list['items'], fn ($e) => $state === 'ns' ? $e['state'] === 'ns' && $e['ts'] < s127_day_ts(s127_day(8)) : in_array($e['state'], array('live', 'ft'), true)));
    $top = array_flip(S127_SITE['top_leagues']);
    usort($items, fn ($a, $b) => array(isset($top[$a['league']['id']]) ? 0 : 1, -$a['hot'], $a['ts']) <=> array(isset($top[$b['league']['id']]) ? 0 : 1, -$b['hot'], $b['ts']));
    $items = array_slice($items, 0, $max);
    S127_Feed::many(array_map(fn ($e) => 'football/match/' . $e['league']['id'] . '/' . $e['id'] . '.json', $items));
    $out = array();
    foreach ($items as $e) {
        $m = s127_fb_match((int) $e['league']['id'], (int) $e['id']);
        S127_Feed::drop('football/match/' . $e['league']['id'] . '/' . $e['id'] . '.json');
        if ($m['event']) {
            $out[] = $m;
        }
    }
    return s127_list($out, $list);
}

function s127_view_lineups(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $list = s127_focus(8, 'now');
    $html = '';
    foreach ($list['items'] as $m) {
        $body = s127_match_lineups($m);
        $html .= $body === '' ? '' : '<section class="s127-focus">' . s127_ui_event($m['event']) . $body . '</section>';
    }
    $next = s127_fb_hot(10);
    return array('html' => ($html !== '' ? s127_stamp($list) . $html : s127_gap('Chưa có đội hình nào được công bố', 'Nguồn nhận danh sách ra sân khoảng một giờ trước trận, và không phải giải nào cũng có. Dưới đây là các trận sắp tới.')) . s127_section('Chờ công bố', $next['items'] ? s127_by_day($next['items']) : ''), 'ttl' => 120);
}
