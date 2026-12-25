<?php
defined('ABSPATH') || exit;

function s238_view_results(array $args, string $tail): ?array
{
    $day = s238_day_tail($tail, -45, 0);
    if ($day === '') {
        return null;
    }
    $all = s238_fb_day($day);
    $list = s238_list(s238_event_pick($all['items'], 'ft'), $all);
    if ($tail === '' && !$list['items'] && $all['state'] !== 'error') {
        $day = s238_day(-1);
        $all = s238_fb_day($day);
        $list = s238_list(s238_event_pick($all['items'], 'ft'), $all);
    }
    $n = s238_fb_totals($list['items']);
    $open = s238_event_counts($all['items'])['unk'];
    return array(
        'html' => s238_day_nav(s238_view_key('results'), $day, -10, 0) . s238_live('results', s238_stamp($list)
            . ($n['done'] ? s238_numbers(array(array('Trận đã xong', $n['done']), array('Bàn thắng', $n['goals']), array('Bàn mỗi trận', s238_number($n['goals'] / $n['done'], 2)), array('Chủ nhà thắng', round(100 * $n['home'] / $n['done']) . '%'))) : '')
            . ($open ? s238_gap($open . ' trận chưa có tỷ số chốt', 'Nguồn chưa xác nhận kết quả cuối cùng nên các trận này không nằm trong danh sách và không được tính vào số liệu.') : '')
            . s238_board($list, 'Chưa có trận nào kết thúc trong ' . s238_day_label($day) . '.', 0, false), $day === s238_day(), $day),
        'index' => (bool) $list['items'], 'ttl' => $day === s238_day() ? 60 : 3600,
    ) + ($tail !== '' ? array('title' => 'Kết quả bóng đá ' . s238_weekday($day) . ' ' . s238_time('d/m/Y', s238_day_ts($day)), 'lead' => $n['done'] . ' trận đã chốt tỷ số.') : array());
}

function s238_top_leagues(): array
{
    $all = s238_fb_leagues()['items'];
    $out = array();
    foreach (S238_SITE['top_leagues'] as $id) {
        if (isset($all[$id])) {
            $out[$id] = $all[$id];
        }
    }
    return $out;
}

function s238_league_tabs(string $view, int $here): string
{
    $tabs = array();
    foreach (s238_top_leagues() as $id => $l) {
        $tabs[] = array($l['name'], s238_url($view, array($id, $l['name'])), $id === $here);
    }
    return s238_tabs($tabs, 'Chọn giải');
}

function s238_league_pick(string $view, array $args, string $tail): ?array
{
    if (!empty($args['league'])) {
        return $tail === '' ? array((int) $args['league'], false) : null;
    }
    if ($tail === '') {
        return array((int) S238_SITE['top_leagues'][0], false);
    }
    [$id, $slug] = s238_tail_id($tail);
    $league = $id ? (s238_fb_leagues()['items'][$id] ?? null) : null;
    if (!$league && $id && s238_fb_leagues()['items']) {
        return null;
    }
    if ($league && $slug !== s238_slug($league['name'])) {
        return array($id, true, 'go' => s238_url($view, array($id, $league['name'])));
    }
    return $id ? array($id, true) : null;
}

function s238_rank_table(array $group, int $league, int $max = 0, bool $wide = true): string
{
    $rows = '';
    foreach ($group['rows'] as $i => $r) {
        if ($max && $i >= $max) {
            break;
        }
        $gd = (int) $r['gd'];
        $rows .= '<tr' . ($r['zone'][0] !== '' ? ' class="s238-zone-' . $r['zone'][0] . '"' : '') . '><td class="s238-rank-no">' . (int) $r['rk'] . '</td><th scope="row">' . s238_who($r['team']) . '</th><td>' . (int) $r['pl'] . '</td>'
            . ($wide ? '<td class="s238-fullrow">' . (int) $r['w'] . '</td><td class="s238-fullrow">' . (int) $r['d'] . '</td><td class="s238-fullrow">' . (int) $r['l'] . '</td><td class="s238-fullrow">' . (int) $r['gf'] . ':' . (int) $r['ga'] . '</td>' : '')
            . '<td>' . ($gd > 0 ? '+' : '') . $gd . '</td><td class="s238-rank-points">' . (int) $r['pts'] . '</td>' . ($wide ? '<td class="s238-fullrow">' . s238_form_marks($r['form']) . '</td>' : '') . '</tr>';
    }
    return '<div class="s238-slider"><table class="s238-rank">' . ($group['name'] !== '' && preg_match('/^(?:Bảng|Hạng|Miền|Khu vực|Các đội) /u', $group['name']) ? '<caption>' . esc_html($group['name']) . '</caption>' : '') . '<thead><tr><th scope="col"><abbr title="Thứ hạng">#</abbr></th><th scope="col">Đội</th><th scope="col"><abbr title="Số trận">Tr</abbr></th>'
        . ($wide ? '<th scope="col" class="s238-fullrow"><abbr title="Thắng">T</abbr></th><th scope="col" class="s238-fullrow"><abbr title="Hoà">H</abbr></th><th scope="col" class="s238-fullrow"><abbr title="Thua">B</abbr></th><th scope="col" class="s238-fullrow">Bàn</th>' : '')
        . '<th scope="col"><abbr title="Hiệu số">HS</abbr></th><th scope="col">Điểm</th>' . ($wide ? '<th scope="col" class="s238-fullrow">5 trận</th>' : '') . '</tr></thead><tbody>' . $rows . '</tbody></table></div>';
}

function s238_rank_keys(array $group): string
{
    $keys = array();
    foreach ($group['rows'] as $r) {
        if ($r['zone'][0] !== '') {
            $keys[$r['zone'][1]] = $r['zone'][0];
        }
    }
    $html = '';
    foreach ($keys as $name => $kind) {
        $html .= '<li class="s238-key-' . $kind . '">' . esc_html((string) $name) . '</li>';
    }
    return $html === '' ? '' : '<ul class="s238-keys">' . $html . '</ul>';
}

function s238_rank_all(array $table): string
{
    $html = '';
    foreach ($table['items'] as $group) {
        $html .= '<div class="s238-rank-box">' . s238_rank_table($group, (int) $table['league']['id']) . '</div>';
    }
    return $html === '' ? s238_state($table, 'Giải này chưa có bảng xếp hạng ở mùa hiện tại.') : s238_state($table, '') . (count($table['items']) > 1 ? '<div class="s238-rank-many">' . $html . '</div>' : $html) . s238_rank_keys($table['items'][0]);
}

function s238_view_standings(array $args, string $tail): ?array
{
    $pick = s238_league_pick('standings', $args, $tail);
    if (!$pick || isset($pick['go'])) {
        return $pick;
    }
    $table = s238_fb_table($pick[0]);
    $season = $table['season'] ? s238_fb_season_name($pick[0], $table['season']) : '';
    return array(
        'html' => (empty($args['league']) ? s238_league_tabs('standings', $pick[0]) : '') . '<h2 class="s238-view-name">' . esc_html($table['league']['name']) . ($season !== '' ? ' <small>mùa ' . esc_html($season) . '</small>' : '') . '</h2>' . s238_stamp($table) . s238_rank_all($table),
        'index' => (bool) $table['items'],
    ) + ($pick[1] ? array('title' => 'Bảng xếp hạng ' . $table['league']['name'] . ($season !== '' ? ' ' . $season : ''), 'lead' => 'Thứ hạng, hiệu số và phong độ năm trận gần nhất của ' . $table['league']['name'] . '.') : array());
}

function s238_view_leagues(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $list = s238_fb_leagues();
    $lands = array();
    foreach ($list['items'] as $l) {
        $lands[$l['country']][] = $l;
    }
    uksort($lands, fn ($a, $b) => strnatcasecmp(remove_accents($a), remove_accents($b)));
    $link = fn ($l) => '<a href="' . esc_url($l['url'] ?: s238_url('standings', array($l['id'], $l['name']))) . '" data-find="' . esc_attr(remove_accents(mb_strtolower($l['name'] . ' ' . $l['country']))) . '">' . esc_html($l['name']) . '</a>';
    $top = '';
    foreach (s238_top_leagues() as $l) {
        $top .= '<a class="s238-tourney-card" href="' . esc_url($l['url'] ?: s238_url('standings', array($l['id'], $l['name']))) . '">' . ($l['logo'] !== '' ? '<img src="' . esc_url($l['logo']) . '" alt="" width="40" height="40" loading="lazy" decoding="async">' : '') . '<b>' . esc_html($l['name']) . '</b><small>' . esc_html($l['country']) . '</small></a>';
    }
    $html = '';
    foreach ($lands as $land => $items) {
        $flag = $items[0]['flag'] !== '' ? s238_flag($items[0]['flag'], (string) $land) : '';
        $html .= '<details class="s238-land" data-group><summary>' . $flag . '<span>' . esc_html((string) $land) . '</span><small>' . count($items) . '</small></summary><div class="s238-land-list">' . implode('', array_map($link, $items)) . '</div></details>';
    }
    return array('html' => '<div class="s238-tourney-cards">' . $top . '</div>' . s238_state($list, 'Nguồn chưa trả danh mục giải.') . '<div data-board><div class="s238-sieve"><label class="s238-sieve-find">' . s238_icon('search', 18) . '<span class="s238-sr">Tìm giải</span><input type="search" data-find-input placeholder="Tìm trong ' . count($list['items']) . ' giải" autocomplete="off"></label></div><div class="s238-lands">' . $html . '</div><p class="s238-panelboard-none" data-none hidden>Không có giải nào khớp.</p></div>', 'ttl' => 3600);
}

function s238_league_links(int $id, string $name, string $here): string
{
    $tabs = array();
    foreach (array('league' => 'Tổng quan', 'rounds' => 'Vòng đấu', 'standings' => 'Bảng xếp hạng', 'scorers' => 'Ghi bàn', 'stats' => 'Số liệu', 'form' => 'Phong độ') as $view => $label) {
        $tabs[] = array($label, s238_url($view, array($id, $name)), $view === $here);
    }
    return s238_tabs($tabs, 'Mục của ' . $name);
}

function s238_view_league(array $args, string $tail): ?array
{
    if ($tail === '' && empty($args['league'])) {
        $go = s238_url('leagues');
        return $go !== '' ? array('go' => $go) : s238_view_leagues($args, $tail);
    }
    $pick = s238_league_pick('league', $args, $tail);
    if (!$pick || isset($pick['go'])) {
        return $pick;
    }
    $id = $pick[0];
    $season = s238_fb_league($id);
    $table = s238_fb_table($id);
    $name = $table['items'] || !$season['items'] ? $table['league']['name'] : $season['league']['name'];
    $live = s238_event_pick($season['items'], 'live');
    $next = array_slice(s238_event_pick($season['items'], 'ns'), 0, 10);
    $done = array_reverse(array_slice(s238_event_pick($season['items'], 'ft'), -10));
    $n = s238_fb_totals($season['items']);
    $links = s238_league_links($id, $name, 'league');
    $year = s238_fb_season_name($id, $season['season']);
    $more = s238_url('standings', array($id, $name));
    $rank = $more !== '' ? s238_rank_table($table['items'][0] ?? array('rows' => array(), 'name' => ''), $id, 10, false) : implode('', array_map(fn ($group) => s238_rank_table($group, $id, 0, false), $table['items']));
    return array(
        'html' => $links . s238_state($season, '') . ($n['done'] ? s238_numbers(array(array('Mùa', preg_replace('/^20(?=\d\d\/)/', '', $year)), array('Trận đã đá', $n['done']), array('Bàn thắng', $n['goals']), array('Bàn mỗi trận', s238_number($n['goals'] / $n['done'], 2)))) : '') . s238_fb_open($season['items'])
            . '<div class="s238-two"><div>' . ($live ? s238_section('Đang đá', s238_by_day($live)) : '') . s238_section('Sắp tới', $next ? s238_by_day($next) : s238_none($season, 'Giải chưa có trận nào sắp diễn ra.'), s238_url('rounds', array($id, $name)), 'Từng vòng') . s238_section('Vừa xong', $done ? s238_by_day($done, true) : '') . '</div><div>'
            . s238_section('Bảng xếp hạng', $table['items'] ? $rank : s238_state($table, 'Giải này không có bảng xếp hạng.'), $more, 'Đầy đủ') . '</div></div>',
        'index' => (bool) ($season['items'] || $table['items']),
    ) + ($pick[1] ? array('title' => $name . ' ' . $year, 'lead' => 'Lịch đấu, kết quả và thứ hạng ' . $name . ' mùa ' . $year . '.', 'crumbs' => array(array(get_the_title(s238_view_page(s238_view_key('leagues') ?: s238_view_key('league'))), s238_url('leagues') ?: s238_url('league')))) : array());
}

function s238_view_stats(array $args, string $tail): ?array
{
    $pick = s238_league_pick('stats', $args, $tail);
    if (!$pick || isset($pick['go'])) {
        return $pick;
    }
    $teams = s238_fb_teams($pick[0]);
    $all = s238_fb_league($pick[0])['items'];
    $n = s238_fb_totals(s238_fb_counted($all));
    $left = count(s238_event_pick($all, 'ft')) - $n['done'];
    $name = $teams['league']['name'];
    $html = s238_league_tabs('stats', $pick[0]) . '<h2 class="s238-view-name">' . esc_html($name) . ' <small>mùa ' . esc_html(s238_fb_season_name($pick[0], $teams['season'])) . '</small></h2>';
    if (!$n['done']) {
        return array('html' => $html . s238_state($teams, 'Mùa này chưa có trận nào kết thúc để thống kê.'), 'index' => false);
    }
    $pct = fn ($v) => round(100 * $v / $n['done']) . '%';
    $html .= s238_state($teams, '') . s238_numbers(array(array('Trận đã chốt', $n['done']), array('Bàn mỗi trận', s238_number($n['goals'] / $n['done'], 2)), array('Trên 2,5 bàn', $pct($n['over'])), array('Hai đội cùng ghi', $pct($n['both']))))
        . s238_section('Kết quả chia theo sân', s238_meter(100 * $n['home'] / $n['done'], 'Chủ nhà thắng') . s238_meter(100 * $n['draw'] / $n['done'], 'Hoà') . s238_meter(100 * $n['away'] / $n['done'], 'Khách thắng'));
    $scores = array();
    foreach (array_slice($n['scores'], 0, 8, true) as $score => $k) {
        $scores[] = s238_meter(100 * $k / $n['done'], (string) $score, $k . ' trận');
    }
    $html .= s238_section('Tỷ số hay gặp', implode('', $scores)) . s238_section('Từng đội', s238_team_table($teams['items']));
    $html .= ($left ? '<p class="s238-guideline">Không tính ' . $left . ' trận play-off, chung kết hoặc xử thua.</p>' : '') . s238_fb_open($all);
    return array('html' => $html, 'ttl' => 900) + ($pick[1] ? array('title' => 'Thống kê ' . $name . ' ' . s238_fb_season_name($pick[0], $teams['season']), 'lead' => 'Bàn thắng, tỷ số hay gặp và số liệu từng đội sau ' . $n['done'] . ' trận.') : array());
}

function s238_team_table(array $teams, int $max = 0): string
{
    uasort($teams, fn ($a, $b) => $b['gf'] / max(1, $b['pl']) <=> $a['gf'] / max(1, $a['pl']));
    $rows = array();
    foreach ($max ? array_slice($teams, 0, $max) : $teams as $t) {
        $p = max(1, $t['pl']);
        $rows[] = array(s238_who($t['team']), (string) $t['pl'], s238_number($t['gf'] / $p, 2), s238_number($t['ga'] / $p, 2), (string) $t['clean'], round(100 * $t['over'] / $p) . '%', round(100 * $t['both'] / $p) . '%');
    }
    return s238_table(array('Đội', 'Trận', 'Ghi/trận', 'Thủng/trận', 'Sạch lưới', 'Trên 2,5', 'Cùng ghi'), $rows);
}

function s238_view_form(array $args, string $tail): ?array
{
    $pick = s238_league_pick('form', $args, $tail);
    if (!$pick || isset($pick['go'])) {
        return $pick;
    }
    $teams = s238_fb_teams($pick[0]);
    $name = $teams['league']['name'];
    return array('html' => s238_league_tabs('form', $pick[0]) . '<h2 class="s238-view-name">' . esc_html($name) . '</h2>' . ($teams['items'] ? s238_form_table($teams['items']) . s238_fb_open(s238_fb_league($pick[0])['items']) : s238_state($teams, 'Giải chưa có trận nào kết thúc.')), 'index' => (bool) $teams['items'], 'ttl' => 900)
        + ($pick[1] ? array('title' => 'Phong độ các đội ' . $name, 'lead' => 'Sáu trận gần nhất, điểm giành được và thành tích sân nhà, sân khách.') : array());
}

function s238_form_rows(array $teams, int $last = 6): array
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

function s238_form_table(array $teams, int $max = 0): string
{
    $rows = array();
    $set = s238_form_rows($teams);
    foreach ($max ? array_slice($set, 0, $max) : $set as $t) {
        $rows[] = array(s238_who($t['team']), s238_form_marks($t['marks']), '<b>' . $t['points'] . '</b>/' . 3 * $t['games'], implode('-', $t['home']), implode('-', $t['away']));
    }
    return s238_table(array('Đội', '6 trận gần nhất', 'Điểm', 'Sân nhà', 'Sân khách'), $rows, 's238-fillin-table', 'Sân nhà, sân khách: thắng-hoà-thua cả mùa');
}

function s238_match_stats(array $m): string
{
    $html = '';
    foreach ($m['stats'] as $s) {
        $a = (float) str_replace('%', '', $s['home']);
        $b = (float) str_replace('%', '', $s['away']);
        $sum = $a + $b;
        $html .= '<div class="s238-faceoff"><b>' . esc_html($s['home']) . '</b><span>' . esc_html($s['name']) . '</span><b>' . esc_html($s['away']) . '</b><meter min="0" max="100" value="' . ($sum > 0 ? round(100 * $a / $sum) : 50) . '" aria-label="' . esc_attr($s['name'] . ': ' . $s['home'] . ' và ' . $s['away']) . '"></meter></div>';
    }
    return $html;
}

function s238_match_events(array $m): string
{
    $html = '';
    foreach ($m['events'] as $e) {
        $html .= '<li class="s238-beat s238-beat-' . $e['side'] . ' s238-beat-' . $e['kind'] . '"><time>' . esc_html($e['min']) . '</time><span><b>' . esc_html($e['player']) . '</b><small>' . esc_html($e['text'] . ($e['other'] !== '' ? ($e['kind'] === 'goal' ? ', kiến tạo ' : ', ') . $e['other'] : '')) . '</small></span></li>';
    }
    return $html === '' ? '' : '<ol class="s238-beats">' . $html . '</ol>';
}

function s238_match_lineups(array $m): string
{
    $html = '';
    foreach (array('home', 'away') as $side) {
        $set = $m['lineups'][$side] ?? null;
        if (!$set || !$set['xi']) {
            continue;
        }
        $list = fn (array $rows) => implode('', array_map(fn ($r) => '<li><i>' . esc_html((string) ($r['num'] ?? '')) . '</i>' . esc_html((string) ($r['name'] ?? '')) . ' <small>' . (array('G' => 'Thủ môn', 'D' => 'Hậu vệ', 'M' => 'Tiền vệ', 'F' => 'Tiền đạo')[$r['pos'] ?? ''] ?? '') . '</small></li>', $rows));
        $html .= '<div class="s238-squad"><h3>' . esc_html($m['event'][$side]['name']) . ' <small>' . esc_html($set['shape']) . '</small></h3>' . s238_pitch($set) . '<ol class="s238-squad-list">' . $list($set['xi']) . '</ol>' . ($set['subs'] ? '<details><summary>Dự bị (' . count($set['subs']) . ')</summary><ol class="s238-squad-list">' . $list($set['subs']) . '</ol></details>' : '') . ($set['coach'] !== '' ? '<p class="s238-squad-coach">Huấn luyện viên: ' . esc_html($set['coach']) . '</p>' : '') . '</div>';
    }
    return $html === '' ? '' : '<div class="s238-squads">' . $html . '</div>';
}

function s238_short_name(string $name): string
{
    $family = array('Nguyen', 'Tran', 'Le', 'Pham', 'Hoang', 'Huynh', 'Phan', 'Bui', 'Dinh', 'Doan', 'Luong', 'Truong', 'Duong', 'Trinh', 'Ngo');
    $words = explode(' ', trim($name));
    while (count($words) > 2 && in_array(end($words), $family, true) && !in_array($words[0], $family, true)) {
        array_pop($words);
    }
    return (string) end($words);
}

function s238_pitch(array $set): string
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
            $cells .= '<li><i>' . esc_html((string) ($r['num'] ?? '')) . '</i><span>' . esc_html(s238_short_name((string) $r['name'])) . '</span></li>';
        }
        $html .= '<ul>' . $cells . '</ul>';
    }
    return '<div class="s238-pitch" aria-hidden="true">' . $html . '</div>';
}

function s238_match_players(array $m, int $max = 12): string
{
    $set = array_filter($m['players'], fn ($p) => (float) $p['rating'] > 0);
    usort($set, fn ($a, $b) => (float) $b['rating'] <=> (float) $a['rating']);
    $rows = array();
    foreach (array_slice($set, 0, $max) as $p) {
        $photo = $p['photo'] !== '' ? '<img class="s238-face" src="' . esc_url($p['photo']) . '" alt="" width="32" height="32" loading="lazy" decoding="async">' : '';
        $rows[] = array('<span class="s238-footballer">' . $photo . '<span><b>' . esc_html($p['name']) . '</b><small>' . esc_html($m['event'][$p['side']]['name']) . '</small></span></span>', '<b>' . esc_html(s238_number($p['rating'], 1)) . '</b>', (string) (int) $p['mins'], (int) $p['goals'] . '/' . (int) $p['assists'], (int) $p['shots_on'] . '/' . (int) $p['shots'], (string) (int) $p['key_passes']);
    }
    return $rows ? s238_table(array('Cầu thủ', 'Điểm', 'Phút', 'Bàn/kiến tạo', 'Trúng đích/sút', 'Chuyền tạo cơ hội'), $rows) : '';
}

function s238_h2h_count(array $m): array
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

function s238_h2h_row(array $e): string
{
    $row = s238_ui_event($e);
    if (str_contains(wp_strip_all_tags($row), s238_time('d/m', (int) $e['ts']))) {
        return $row;
    }
    return '<div class="s238-h2h-one"><time class="s238-h2h-day" datetime="' . esc_attr(s238_time('Y-m-d', (int) $e['ts'])) . '">' . esc_html(s238_time('d/m/Y', (int) $e['ts'])) . '</time>' . $row . '</div>';
}

function s238_h2h(array $m, int $max = 8): string
{
    $n = s238_h2h_count($m);
    if (!$n['all']) {
        return '';
    }
    return '<div class="s238-h2h"><p class="s238-h2h-sum"><b>' . $n['home'] . '</b><span>' . esc_html($m['event']['home']['name']) . ' thắng</span><b>' . $n['draw'] . '</b><span>hoà</span><b>' . $n['away'] . '</b><span>' . esc_html($m['event']['away']['name']) . ' thắng</span></p><div class="s238-cluster-list">' . implode('', array_map('s238_h2h_row', array_slice(s238_event_pick($m['h2h'], 'ft'), 0, $max))) . '</div></div>';
}

function s238_match_form(array $m): string
{
    $html = '';
    foreach (array('home', 'away') as $side) {
        $rows = '';
        foreach (array_slice($m['form'][$side], 0, 5) as $f) {
            $rows .= '<li>' . esc_html($f['day'] !== '' ? s238_time('d/m', (int) strtotime($f['day'])) : '') . ' <b>' . esc_html($f['score']) . '</b> <small>' . ($f['home'] ? 'sân nhà' : 'sân khách') . '</small></li>';
        }
        $html .= $rows === '' ? '' : '<div><h3>' . esc_html($m['event'][$side]['name']) . '</h3>' . s238_form_marks(array_column(array_slice($m['form'][$side], 0, 5), 'res')) . '<ul class="s238-fillin-list">' . $rows . '</ul></div>';
    }
    return $html === '' ? '' : '<div class="s238-fillin-two">' . $html . '</div>';
}

function s238_view_h2h(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $list = s238_focus(8);
    $past = $list['items'] ? array() : s238_focus(8, 'now')['items'];
    $html = $past ? s238_gap('Chưa có đối đầu của trận sắp tới', 'Nguồn mở phần này khi gần tới ngày đá. Dưới đây là các cặp vừa gặp nhau, kèm những lần gặp trước đó.') : '';
    foreach ($list['items'] ?: $past as $m) {
        $body = s238_h2h($m, 5);
        $html .= '<section class="s238-focus">' . s238_ui_event($m['event']) . ($body ?: '<p class="s238-guideline">Trước trận này, hai đội chưa gặp nhau trong dữ liệu của nguồn.</p>') . '</section>';
    }
    return array('html' => $html !== '' ? $html : s238_none($list, 'Chưa có cặp đấu nào sắp diễn ra.'), 'ttl' => 900);
}
