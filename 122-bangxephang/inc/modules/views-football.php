<?php
defined('ABSPATH') || exit;

function s286_view_fixtures(array $args, string $tail): ?array
{
    $day = s286_day_tail($tail, -1, 13);
    if ($day === '') {
        return null;
    }
    $day = $tail === '' && !empty($args['offset']) ? s286_day((int) $args['offset']) : $day;
    $list = s286_fb_day($day);
    $key = s286_view_key('fixtures');
    $label = s286_day_label($day);
    return array(
        'html' => s286_day_nav($key, $day, -1, 7) . s286_live('day', s286_stamp($list) . s286_board($list, 'Nguồn chưa xếp trận nào cho ' . $label . '.'), $day === s286_day(), $day),
        'index' => (bool) $list['items'], 'ttl' => $day === s286_day() ? 45 : 600,
    ) + ($tail !== '' ? array('title' => 'Lịch bóng đá ' . s286_weekday($day) . ' ' . s286_time('d/m/Y', s286_day_ts($day)), 'lead' => count($list['items']) . ' trận theo giờ Việt Nam.') : array());
}

function s286_view_results(array $args, string $tail): ?array
{
    $day = s286_day_tail($tail, -45, 0);
    if ($day === '') {
        return null;
    }
    $all = s286_fb_day($day);
    $list = s286_list(s286_event_pick($all['items'], 'ft'), $all);
    if ($tail === '' && !$list['items'] && $all['state'] !== 'error') {
        $day = s286_day(-1);
        $all = s286_fb_day($day);
        $list = s286_list(s286_event_pick($all['items'], 'ft'), $all);
    }
    $n = s286_fb_totals($list['items']);
    $open = s286_event_counts($all['items'])['unk'];
    return array(
        'html' => s286_day_nav(s286_view_key('results'), $day, -10, 0) . s286_live('results', s286_stamp($list)
            . ($n['done'] ? s286_numbers(array(array('Trận đã xong', $n['done']), array('Bàn thắng', $n['goals']), array('Bàn mỗi trận', s286_number($n['goals'] / $n['done'], 2)), array('Chủ nhà thắng', round(100 * $n['home'] / $n['done']) . '%'))) : '')
            . ($open ? s286_gap($open . ' trận chưa có tỷ số chốt', 'Nguồn chưa xác nhận kết quả cuối cùng nên các trận này không nằm trong danh sách và không được tính vào số liệu.') : '')
            . s286_board($list, 'Chưa có trận nào kết thúc trong ' . s286_day_label($day) . '.', 0, false), $day === s286_day(), $day),
        'index' => (bool) $list['items'], 'ttl' => $day === s286_day() ? 60 : 3600,
    ) + ($tail !== '' ? array('title' => 'Kết quả bóng đá ' . s286_weekday($day) . ' ' . s286_time('d/m/Y', s286_day_ts($day)), 'lead' => $n['done'] . ' trận đã chốt tỷ số.') : array());
}

function s286_top_leagues(): array
{
    $all = s286_fb_leagues()['items'];
    $out = array();
    foreach (S286_SITE['top_leagues'] as $id) {
        if (isset($all[$id])) {
            $out[$id] = $all[$id];
        }
    }
    return $out;
}

function s286_league_tabs(string $view, int $here): string
{
    $tabs = array();
    foreach (s286_top_leagues() as $id => $l) {
        $tabs[] = array($l['name'], s286_url($view, array($id, $l['name'])), $id === $here);
    }
    return s286_tabs($tabs, 'Chọn giải');
}

function s286_league_pick(string $view, array $args, string $tail): ?array
{
    if (!empty($args['league'])) {
        return $tail === '' ? array((int) $args['league'], false) : null;
    }
    if ($tail === '') {
        return array((int) S286_SITE['top_leagues'][0], false);
    }
    [$id, $slug] = s286_tail_id($tail);
    $league = $id ? (s286_fb_leagues()['items'][$id] ?? null) : null;
    if (!$league && $id && s286_fb_leagues()['items']) {
        return null;
    }
    if ($league && $slug !== s286_slug($league['name'])) {
        return array($id, true, 'go' => s286_url($view, array($id, $league['name'])));
    }
    return $id ? array($id, true) : null;
}

function s286_rank_keys(array $group): string
{
    $keys = array();
    foreach ($group['rows'] as $r) {
        if ($r['zone'][0] !== '') {
            $keys[$r['zone'][1]] = $r['zone'][0];
        }
    }
    $html = '';
    foreach ($keys as $name => $kind) {
        $html .= '<li class="s286-key-' . $kind . '">' . esc_html((string) $name) . '</li>';
    }
    return $html === '' ? '' : '<ul class="s286-keys">' . $html . '</ul>';
}

function s286_rank_all(array $table): string
{
    $html = '';
    foreach ($table['items'] as $group) {
        $html .= '<div class="s286-rank-box">' . s286_rank_table($group, (int) $table['league']['id']) . '</div>';
    }
    return $html === '' ? s286_state($table, 'Giải này chưa có bảng xếp hạng ở mùa hiện tại.') : s286_state($table, '') . (count($table['items']) > 1 ? '<div class="s286-rank-many">' . $html . '</div>' : $html) . s286_rank_keys($table['items'][0]);
}

function s286_view_standings(array $args, string $tail): ?array
{
    $pick = s286_league_pick('standings', $args, $tail);
    if (!$pick || isset($pick['go'])) {
        return $pick;
    }
    $table = s286_fb_table($pick[0]);
    $season = $table['season'] ? s286_fb_season_name($pick[0], $table['season']) : '';
    return array(
        'html' => (empty($args['league']) ? s286_league_tabs('standings', $pick[0]) : '') . '<h2 class="s286-view-name">' . esc_html($table['league']['name']) . ($season !== '' ? ' <small>mùa ' . esc_html($season) . '</small>' : '') . '</h2>' . s286_stamp($table) . s286_rank_all($table),
        'index' => (bool) $table['items'],
    ) + ($pick[1] ? array('title' => 'Bảng xếp hạng ' . $table['league']['name'] . ($season !== '' ? ' ' . $season : ''), 'lead' => 'Thứ hạng, hiệu số và phong độ năm trận gần nhất của ' . $table['league']['name'] . '.') : array());
}

function s286_view_leagues(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $list = s286_fb_leagues();
    $lands = array();
    foreach ($list['items'] as $l) {
        $lands[$l['country']][] = $l;
    }
    uksort($lands, fn ($a, $b) => strnatcasecmp(remove_accents($a), remove_accents($b)));
    $link = fn ($l) => '<a href="' . esc_url($l['url'] ?: s286_url('standings', array($l['id'], $l['name']))) . '" data-find="' . esc_attr(remove_accents(mb_strtolower($l['name'] . ' ' . $l['country']))) . '">' . esc_html($l['name']) . '</a>';
    $top = '';
    foreach (s286_top_leagues() as $l) {
        $top .= '<a class="s286-division-card" href="' . esc_url($l['url'] ?: s286_url('standings', array($l['id'], $l['name']))) . '">' . ($l['logo'] !== '' ? '<img src="' . esc_url($l['logo']) . '" alt="" width="40" height="40" loading="lazy" decoding="async">' : '') . '<b>' . esc_html($l['name']) . '</b><small>' . esc_html($l['country']) . '</small></a>';
    }
    $html = '';
    foreach ($lands as $land => $items) {
        $flag = $items[0]['flag'] !== '' ? s286_flag($items[0]['flag'], (string) $land) : '';
        $html .= '<details class="s286-land" data-group><summary>' . $flag . '<span>' . esc_html((string) $land) . '</span><small>' . count($items) . '</small></summary><div class="s286-land-list">' . implode('', array_map($link, $items)) . '</div></details>';
    }
    return array('html' => '<div class="s286-division-cards">' . $top . '</div>' . s286_state($list, 'Nguồn chưa trả danh mục giải.') . '<div data-board><div class="s286-narrow"><label class="s286-narrow-find">' . s286_icon('search', 18) . '<span class="s286-sr">Tìm giải</span><input type="search" data-find-input placeholder="Tìm trong ' . count($list['items']) . ' giải" autocomplete="off"></label></div><div class="s286-lands">' . $html . '</div><p class="s286-scoreboard-none" data-none hidden>Không có giải nào khớp.</p></div>', 'ttl' => 3600);
}

function s286_league_links(int $id, string $name, string $here): string
{
    $tabs = array();
    foreach (array('league' => 'Tổng quan', 'rounds' => 'Vòng đấu', 'standings' => 'Bảng xếp hạng', 'scorers' => 'Ghi bàn', 'stats' => 'Số liệu', 'form' => 'Phong độ') as $view => $label) {
        $tabs[] = array($label, s286_url($view, array($id, $name)), $view === $here);
    }
    return s286_tabs($tabs, 'Mục của ' . $name);
}

function s286_view_league(array $args, string $tail): ?array
{
    if ($tail === '' && empty($args['league'])) {
        $go = s286_url('leagues');
        return $go !== '' ? array('go' => $go) : s286_view_leagues($args, $tail);
    }
    $pick = s286_league_pick('league', $args, $tail);
    if (!$pick || isset($pick['go'])) {
        return $pick;
    }
    $id = $pick[0];
    $season = s286_fb_league($id);
    $table = s286_fb_table($id);
    $name = $table['items'] || !$season['items'] ? $table['league']['name'] : $season['league']['name'];
    $live = s286_event_pick($season['items'], 'live');
    $next = array_slice(s286_event_pick($season['items'], 'ns'), 0, 10);
    $done = array_reverse(array_slice(s286_event_pick($season['items'], 'ft'), -10));
    $n = s286_fb_totals($season['items']);
    $links = s286_league_links($id, $name, 'league');
    $year = s286_fb_season_name($id, $season['season']);
    $more = s286_url('standings', array($id, $name));
    $rank = $more !== '' ? s286_rank_table($table['items'][0] ?? array('rows' => array(), 'name' => ''), $id, 10, false) : implode('', array_map(fn ($group) => s286_rank_table($group, $id, 0, false), $table['items']));
    return array(
        'html' => $links . s286_state($season, '') . ($n['done'] ? s286_numbers(array(array('Mùa', preg_replace('/^20(?=\d\d\/)/', '', $year)), array('Trận đã đá', $n['done']), array('Bàn thắng', $n['goals']), array('Bàn mỗi trận', s286_number($n['goals'] / $n['done'], 2)))) : '') . s286_fb_open($season['items'])
            . '<div class="s286-two"><div>' . ($live ? s286_section('Đang đá', s286_by_day($live)) : '') . s286_section('Sắp tới', $next ? s286_by_day($next) : s286_none($season, 'Giải chưa có trận nào sắp diễn ra.'), s286_url('rounds', array($id, $name)), 'Từng vòng') . s286_section('Vừa xong', $done ? s286_by_day($done, true) : '') . '</div><div>'
            . s286_section('Bảng xếp hạng', $table['items'] ? $rank : s286_state($table, 'Giải này không có bảng xếp hạng.'), $more, 'Đầy đủ') . '</div></div>',
        'index' => (bool) ($season['items'] || $table['items']),
    ) + ($pick[1] ? array('title' => $name . ' ' . $year, 'lead' => 'Lịch đấu, kết quả và thứ hạng ' . $name . ' mùa ' . $year . '.', 'crumbs' => array(array(get_the_title(s286_view_page(s286_view_key('leagues') ?: s286_view_key('league'))), s286_url('leagues') ?: s286_url('league')))) : array());
}

function s286_scorer_table(array $items, int $max = 0): string
{
    $rows = array();
    foreach ($max ? array_slice($items, 0, $max) : $items as $i => $p) {
        $photo = $p['photo'] !== '' ? '<img class="s286-face" src="' . esc_url($p['photo']) . '" alt="" width="32" height="32" loading="lazy" decoding="async">' : '';
        $rows[] = array(
            '<span class="s286-footballer"><i>' . ($i + 1) . '</i>' . $photo . '<span><b>' . esc_html($p['name']) . '</b><small>' . esc_html($p['club']['name']) . '</small></span></span>',
            '<b>' . (int) $p['goals'] . '</b>', (string) (int) $p['assists'], (string) (int) $p['apps'], (int) $p['goals'] ? s286_number((int) $p['mins'] / (int) $p['goals']) : '–',
        );
    }
    return s286_table(array('Cầu thủ', 'Bàn', 'Kiến tạo', 'Trận', 'Phút/bàn'), $rows, 's286-scorers');
}

function s286_view_scorers(array $args, string $tail): ?array
{
    $pick = s286_league_pick('scorers', $args, $tail);
    if (!$pick || isset($pick['go'])) {
        return $pick;
    }
    if ($tail === '' && empty($args['league'])) {
        foreach (array_slice(S286_SITE['top_leagues'], 0, 4) as $id) {
            if (s286_fb_scorers((int) $id)['items']) {
                $pick[0] = (int) $id;
                break;
            }
        }
    }
    $list = s286_fb_scorers($pick[0]);
    $name = $list['league']['name'];
    $year = s286_fb_season_name($pick[0], $list['season']);
    return array(
        'html' => s286_league_tabs('scorers', $pick[0]) . '<h2 class="s286-view-name">' . esc_html($name) . ' <small>mùa ' . esc_html($year) . '</small></h2>' . s286_fb_late($list) . ($list['items'] ? s286_state($list, '') . s286_scorer_table($list['items']) : s286_state($list, 'Nguồn chưa công bố danh sách ghi bàn của ' . $name . '.')),
        'index' => (bool) $list['items'], 'ttl' => 900,
    ) + ($pick[1] ? array('title' => 'Vua phá lưới ' . $name . ' ' . $year, 'lead' => 'Số bàn, kiến tạo và số phút cho mỗi bàn ở ' . $name . '.') : array());
}

function s286_view_form(array $args, string $tail): ?array
{
    $pick = s286_league_pick('form', $args, $tail);
    if (!$pick || isset($pick['go'])) {
        return $pick;
    }
    $teams = s286_fb_teams($pick[0]);
    $name = $teams['league']['name'];
    return array('html' => s286_league_tabs('form', $pick[0]) . '<h2 class="s286-view-name">' . esc_html($name) . '</h2>' . ($teams['items'] ? s286_form_table($teams['items']) . s286_fb_open(s286_fb_league($pick[0])['items']) : s286_state($teams, 'Giải chưa có trận nào kết thúc.')), 'index' => (bool) $teams['items'], 'ttl' => 900)
        + ($pick[1] ? array('title' => 'Phong độ các đội ' . $name, 'lead' => 'Sáu trận gần nhất, điểm giành được và thành tích sân nhà, sân khách.') : array());
}

function s286_form_rows(array $teams, int $last = 6): array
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

function s286_form_table(array $teams, int $max = 0): string
{
    $rows = array();
    $set = s286_form_rows($teams);
    foreach ($max ? array_slice($set, 0, $max) : $set as $t) {
        $rows[] = array(s286_who($t['team']), s286_form_marks($t['marks']), '<b>' . $t['points'] . '</b>/' . 3 * $t['games'], implode('-', $t['home']), implode('-', $t['away']));
    }
    return s286_table(array('Đội', '6 trận gần nhất', 'Điểm', 'Sân nhà', 'Sân khách'), $rows, 's286-fillin-table', 'Sân nhà, sân khách: thắng-hoà-thua cả mùa');
}

function s286_match_stats(array $m): string
{
    $html = '';
    foreach ($m['stats'] as $s) {
        $a = (float) str_replace('%', '', $s['home']);
        $b = (float) str_replace('%', '', $s['away']);
        $sum = $a + $b;
        $html .= '<div class="s286-headtohead"><b>' . esc_html($s['home']) . '</b><span>' . esc_html($s['name']) . '</span><b>' . esc_html($s['away']) . '</b><meter min="0" max="100" value="' . ($sum > 0 ? round(100 * $a / $sum) : 50) . '" aria-label="' . esc_attr($s['name'] . ': ' . $s['home'] . ' và ' . $s['away']) . '"></meter></div>';
    }
    return $html;
}

function s286_match_events(array $m): string
{
    $html = '';
    foreach ($m['events'] as $e) {
        $html .= '<li class="s286-beat s286-beat-' . $e['side'] . ' s286-beat-' . $e['kind'] . '"><time>' . esc_html($e['min']) . '</time><span><b>' . esc_html($e['player']) . '</b><small>' . esc_html($e['text'] . ($e['other'] !== '' ? ($e['kind'] === 'goal' ? ', kiến tạo ' : ', ') . $e['other'] : '')) . '</small></span></li>';
    }
    return $html === '' ? '' : '<ol class="s286-beats">' . $html . '</ol>';
}

function s286_match_lineups(array $m): string
{
    $html = '';
    foreach (array('home', 'away') as $side) {
        $set = $m['lineups'][$side] ?? null;
        if (!$set || !$set['xi']) {
            continue;
        }
        $list = fn (array $rows) => implode('', array_map(fn ($r) => '<li><i>' . esc_html((string) ($r['num'] ?? '')) . '</i>' . esc_html((string) ($r['name'] ?? '')) . ' <small>' . (array('G' => 'Thủ môn', 'D' => 'Hậu vệ', 'M' => 'Tiền vệ', 'F' => 'Tiền đạo')[$r['pos'] ?? ''] ?? '') . '</small></li>', $rows));
        $html .= '<div class="s286-squad"><h3>' . esc_html($m['event'][$side]['name']) . ' <small>' . esc_html($set['shape']) . '</small></h3>' . s286_pitch($set) . '<ol class="s286-squad-list">' . $list($set['xi']) . '</ol>' . ($set['subs'] ? '<details><summary>Dự bị (' . count($set['subs']) . ')</summary><ol class="s286-squad-list">' . $list($set['subs']) . '</ol></details>' : '') . ($set['coach'] !== '' ? '<p class="s286-squad-coach">Huấn luyện viên: ' . esc_html($set['coach']) . '</p>' : '') . '</div>';
    }
    return $html === '' ? '' : '<div class="s286-squads">' . $html . '</div>';
}

function s286_short_name(string $name): string
{
    $family = array('Nguyen', 'Tran', 'Le', 'Pham', 'Hoang', 'Huynh', 'Phan', 'Bui', 'Dinh', 'Doan', 'Luong', 'Truong', 'Duong', 'Trinh', 'Ngo');
    $words = explode(' ', trim($name));
    while (count($words) > 2 && in_array(end($words), $family, true) && !in_array($words[0], $family, true)) {
        array_pop($words);
    }
    return (string) end($words);
}

function s286_pitch(array $set): string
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
            $cells .= '<li><i>' . esc_html((string) ($r['num'] ?? '')) . '</i><span>' . esc_html(s286_short_name((string) $r['name'])) . '</span></li>';
        }
        $html .= '<ul>' . $cells . '</ul>';
    }
    return '<div class="s286-pitch" aria-hidden="true">' . $html . '</div>';
}

function s286_match_players(array $m, int $max = 12): string
{
    $set = array_filter($m['players'], fn ($p) => (float) $p['rating'] > 0);
    usort($set, fn ($a, $b) => (float) $b['rating'] <=> (float) $a['rating']);
    $rows = array();
    foreach (array_slice($set, 0, $max) as $p) {
        $photo = $p['photo'] !== '' ? '<img class="s286-face" src="' . esc_url($p['photo']) . '" alt="" width="32" height="32" loading="lazy" decoding="async">' : '';
        $rows[] = array('<span class="s286-footballer">' . $photo . '<span><b>' . esc_html($p['name']) . '</b><small>' . esc_html($m['event'][$p['side']]['name']) . '</small></span></span>', '<b>' . esc_html(s286_number($p['rating'], 1)) . '</b>', (string) (int) $p['mins'], (int) $p['goals'] . '/' . (int) $p['assists'], (int) $p['shots_on'] . '/' . (int) $p['shots'], (string) (int) $p['key_passes']);
    }
    return $rows ? s286_table(array('Cầu thủ', 'Điểm', 'Phút', 'Bàn/kiến tạo', 'Trúng đích/sút', 'Chuyền tạo cơ hội'), $rows) : '';
}

function s286_chance(array $percent, array $names): string
{
    $html = '';
    foreach (array('home', 'draw', 'away') as $i => $side) {
        $html .= '<li class="s286-prospect-' . $side . '"><b>' . round($percent[$i]) . '%</b><span>' . esc_html($names[$i]) . '</span><meter min="0" max="100" value="' . round($percent[$i]) . '"></meter></li>';
    }
    return '<ul class="s286-prospect">' . $html . '</ul>';
}

function s286_h2h_count(array $m): array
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

function s286_h2h_row(array $e): string
{
    $row = s286_ui_event($e);
    if (str_contains(wp_strip_all_tags($row), s286_time('d/m', (int) $e['ts']))) {
        return $row;
    }
    return '<div class="s286-h2h-one"><time class="s286-h2h-day" datetime="' . esc_attr(s286_time('Y-m-d', (int) $e['ts'])) . '">' . esc_html(s286_time('d/m/Y', (int) $e['ts'])) . '</time>' . $row . '</div>';
}

function s286_h2h(array $m, int $max = 8): string
{
    $n = s286_h2h_count($m);
    if (!$n['all']) {
        return '';
    }
    return '<div class="s286-h2h"><p class="s286-h2h-sum"><b>' . $n['home'] . '</b><span>' . esc_html($m['event']['home']['name']) . ' thắng</span><b>' . $n['draw'] . '</b><span>hoà</span><b>' . $n['away'] . '</b><span>' . esc_html($m['event']['away']['name']) . ' thắng</span></p><div class="s286-grouping-list">' . implode('', array_map('s286_h2h_row', array_slice(s286_event_pick($m['h2h'], 'ft'), 0, $max))) . '</div></div>';
}

function s286_match_form(array $m): string
{
    $html = '';
    foreach (array('home', 'away') as $side) {
        $rows = '';
        foreach (array_slice($m['form'][$side], 0, 5) as $f) {
            $rows .= '<li>' . esc_html($f['day'] !== '' ? s286_time('d/m', (int) strtotime($f['day'])) : '') . ' <b>' . esc_html($f['score']) . '</b> <small>' . ($f['home'] ? 'sân nhà' : 'sân khách') . '</small></li>';
        }
        $html .= $rows === '' ? '' : '<div><h3>' . esc_html($m['event'][$side]['name']) . '</h3>' . s286_form_marks(array_column(array_slice($m['form'][$side], 0, 5), 'res')) . '<ul class="s286-fillin-list">' . $rows . '</ul></div>';
    }
    return $html === '' ? '' : '<div class="s286-fillin-two">' . $html . '</div>';
}
