<?php
defined('ABSPATH') || exit;

function s110_view_live(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $live = s110_fb_live();
    $next = s110_fb_hot(1000);
    $next = s110_list(array_slice(s110_event_pick($next['items'], 'ns'), 0, 24), $next);
    $html = s110_live('live', s110_stamp($live) . ($live['items'] ? s110_board($live, '') : s110_state($live, 'Lúc này không có trận nào đang đá. Các trận gần giờ bóng lăn nhất ở ngay bên dưới.')));
    return array('html' => $html . s110_section('Sắp bóng lăn', $next['items'] ? s110_by_day($next['items']) : s110_state($next, 'Nguồn chưa có trận sắp diễn ra.'), s110_url('fixtures')), 'ttl' => 30);
}

function s110_view_fixtures(array $args, string $tail): ?array
{
    $day = s110_day_tail($tail, -1, 13);
    if ($day === '') {
        return null;
    }
    $day = $tail === '' && !empty($args['offset']) ? s110_day((int) $args['offset']) : $day;
    $list = s110_fb_day($day);
    $key = s110_view_key('fixtures');
    $label = s110_day_label($day);
    return array(
        'html' => s110_day_nav($key, $day, -1, 7) . s110_live('day', s110_stamp($list) . s110_board($list, 'Nguồn chưa xếp trận nào cho ' . $label . '.'), $day === s110_day(), $day),
        'index' => (bool) $list['items'], 'ttl' => $day === s110_day() ? 45 : 600,
    ) + ($tail !== '' ? array('title' => 'Lịch bóng đá ' . s110_weekday($day) . ' ' . s110_time('d/m/Y', s110_day_ts($day)), 'lead' => count($list['items']) . ' trận theo giờ Việt Nam.') : array());
}

function s110_view_results(array $args, string $tail): ?array
{
    $day = s110_day_tail($tail, -45, 0);
    if ($day === '') {
        return null;
    }
    $all = s110_fb_day($day);
    $list = s110_list(s110_event_pick($all['items'], 'ft'), $all);
    if ($tail === '' && !$list['items'] && $all['state'] !== 'error') {
        $day = s110_day(-1);
        $all = s110_fb_day($day);
        $list = s110_list(s110_event_pick($all['items'], 'ft'), $all);
    }
    $n = s110_fb_totals($list['items']);
    $open = s110_event_counts($all['items'])['unk'];
    return array(
        'html' => s110_day_nav(s110_view_key('results'), $day, -10, 0) . s110_live('results', s110_stamp($list)
            . ($n['done'] ? s110_numbers(array(array('Trận đã xong', $n['done']), array('Bàn thắng', $n['goals']), array('Bàn mỗi trận', s110_number($n['goals'] / $n['done'], 2)), array('Chủ nhà thắng', round(100 * $n['home'] / $n['done']) . '%'))) : '')
            . ($open ? s110_gap($open . ' trận chưa có tỷ số chốt', 'Nguồn chưa xác nhận kết quả cuối cùng nên các trận này không nằm trong danh sách và không được tính vào số liệu.') : '')
            . s110_board($list, 'Chưa có trận nào kết thúc trong ' . s110_day_label($day) . '.', 0, false), $day === s110_day(), $day),
        'index' => (bool) $list['items'], 'ttl' => $day === s110_day() ? 60 : 3600,
    ) + ($tail !== '' ? array('title' => 'Kết quả bóng đá ' . s110_weekday($day) . ' ' . s110_time('d/m/Y', s110_day_ts($day)), 'lead' => $n['done'] . ' trận đã chốt tỷ số.') : array());
}

function s110_top_leagues(): array
{
    $all = s110_fb_leagues()['items'];
    $out = array();
    foreach (S110_SITE['top_leagues'] as $id) {
        if (isset($all[$id])) {
            $out[$id] = $all[$id];
        }
    }
    return $out;
}

function s110_league_tabs(string $view, int $here): string
{
    $tabs = array();
    foreach (s110_top_leagues() as $id => $l) {
        $tabs[] = array($l['name'], s110_url($view, array($id, $l['name'])), $id === $here);
    }
    return s110_tabs($tabs, 'Chọn giải');
}

function s110_league_pick(string $view, array $args, string $tail): ?array
{
    if (!empty($args['league'])) {
        return $tail === '' ? array((int) $args['league'], false) : null;
    }
    if ($tail === '') {
        return array((int) S110_SITE['top_leagues'][0], false);
    }
    [$id, $slug] = s110_tail_id($tail);
    $league = $id ? (s110_fb_leagues()['items'][$id] ?? null) : null;
    if (!$league && $id && s110_fb_leagues()['items']) {
        return null;
    }
    if ($league && $slug !== s110_slug($league['name'])) {
        return array($id, true, 'go' => s110_url($view, array($id, $league['name'])));
    }
    return $id ? array($id, true) : null;
}

function s110_rank_table(array $group, int $league, int $max = 0, bool $wide = true): string
{
    $rows = '';
    foreach ($group['rows'] as $i => $r) {
        if ($max && $i >= $max) {
            break;
        }
        $gd = (int) $r['gd'];
        $rows .= '<tr' . ($r['zone'][0] !== '' ? ' class="s110-zone-' . $r['zone'][0] . '"' : '') . '><td class="s110-rank-no">' . (int) $r['rk'] . '</td><th scope="row">' . s110_who($r['team']) . '</th><td>' . (int) $r['pl'] . '</td>'
            . ($wide ? '<td class="s110-fullrow">' . (int) $r['w'] . '</td><td class="s110-fullrow">' . (int) $r['d'] . '</td><td class="s110-fullrow">' . (int) $r['l'] . '</td><td class="s110-fullrow">' . (int) $r['gf'] . ':' . (int) $r['ga'] . '</td>' : '')
            . '<td>' . ($gd > 0 ? '+' : '') . $gd . '</td><td class="s110-rank-points">' . (int) $r['pts'] . '</td>' . ($wide ? '<td class="s110-fullrow">' . s110_form_marks($r['form']) . '</td>' : '') . '</tr>';
    }
    return '<div class="s110-slider"><table class="s110-rank">' . ($group['name'] !== '' && preg_match('/^Bảng /u', $group['name']) ? '<caption>' . esc_html($group['name']) . '</caption>' : '') . '<thead><tr><th scope="col"><abbr title="Thứ hạng">#</abbr></th><th scope="col">Đội</th><th scope="col"><abbr title="Số trận">Tr</abbr></th>'
        . ($wide ? '<th scope="col" class="s110-fullrow"><abbr title="Thắng">T</abbr></th><th scope="col" class="s110-fullrow"><abbr title="Hoà">H</abbr></th><th scope="col" class="s110-fullrow"><abbr title="Thua">B</abbr></th><th scope="col" class="s110-fullrow">Bàn</th>' : '')
        . '<th scope="col"><abbr title="Hiệu số">HS</abbr></th><th scope="col">Điểm</th>' . ($wide ? '<th scope="col" class="s110-fullrow">5 trận</th>' : '') . '</tr></thead><tbody>' . $rows . '</tbody></table></div>';
}

function s110_rank_keys(array $group): string
{
    $keys = array();
    foreach ($group['rows'] as $r) {
        if ($r['zone'][0] !== '') {
            $keys[$r['zone'][1]] = $r['zone'][0];
        }
    }
    $html = '';
    foreach ($keys as $name => $kind) {
        $html .= '<li class="s110-key-' . $kind . '">' . esc_html((string) $name) . '</li>';
    }
    return $html === '' ? '' : '<ul class="s110-keys">' . $html . '</ul>';
}

function s110_rank_all(array $table): string
{
    $html = '';
    foreach ($table['items'] as $group) {
        $html .= '<div class="s110-rank-box">' . s110_rank_table($group, (int) $table['league']['id']) . '</div>';
    }
    return $html === '' ? s110_state($table, 'Giải này chưa có bảng xếp hạng ở mùa hiện tại.') : s110_state($table, '') . (count($table['items']) > 1 ? '<div class="s110-rank-many">' . $html . '</div>' : $html) . s110_rank_keys($table['items'][0]);
}

function s110_view_standings(array $args, string $tail): ?array
{
    $pick = s110_league_pick('standings', $args, $tail);
    if (!$pick || isset($pick['go'])) {
        return $pick;
    }
    $table = s110_fb_table($pick[0]);
    $season = $table['season'] ? s110_fb_season_name($pick[0], $table['season']) : '';
    return array(
        'html' => (empty($args['league']) ? s110_league_tabs('standings', $pick[0]) : '') . '<h2 class="s110-view-name">' . esc_html($table['league']['name']) . ($season !== '' ? ' <small>mùa ' . esc_html($season) . '</small>' : '') . '</h2>' . s110_stamp($table) . s110_rank_all($table),
        'index' => (bool) $table['items'],
    ) + ($pick[1] ? array('title' => 'Bảng xếp hạng ' . $table['league']['name'] . ($season !== '' ? ' ' . $season : ''), 'lead' => 'Thứ hạng, hiệu số và phong độ năm trận gần nhất của ' . $table['league']['name'] . '.') : array());
}

function s110_view_leagues(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $list = s110_fb_leagues();
    $lands = array();
    foreach ($list['items'] as $l) {
        $lands[$l['country']][] = $l;
    }
    uksort($lands, fn ($a, $b) => strnatcasecmp(remove_accents($a), remove_accents($b)));
    $link = fn ($l) => '<a href="' . esc_url($l['url'] ?: s110_url('standings', array($l['id'], $l['name']))) . '" data-find="' . esc_attr(remove_accents(mb_strtolower($l['name'] . ' ' . $l['country']))) . '">' . esc_html($l['name']) . '</a>';
    $top = '';
    foreach (s110_top_leagues() as $l) {
        $top .= '<a class="s110-tourney-card" href="' . esc_url($l['url'] ?: s110_url('standings', array($l['id'], $l['name']))) . '">' . ($l['logo'] !== '' ? '<img src="' . esc_url($l['logo']) . '" alt="" width="40" height="40" loading="lazy" decoding="async">' : '') . '<b>' . esc_html($l['name']) . '</b><small>' . esc_html($l['country']) . '</small></a>';
    }
    $html = '';
    foreach ($lands as $land => $items) {
        $flag = $items[0]['flag'] !== '' ? s110_flag($items[0]['flag'], (string) $land) : '';
        $html .= '<details class="s110-land" data-group><summary>' . $flag . '<span>' . esc_html((string) $land) . '</span><small>' . count($items) . '</small></summary><div class="s110-land-list">' . implode('', array_map($link, $items)) . '</div></details>';
    }
    return array('html' => '<div class="s110-tourney-cards">' . $top . '</div>' . s110_state($list, 'Nguồn chưa trả danh mục giải.') . '<div data-board><div class="s110-refine"><label class="s110-refine-find">' . s110_icon('search', 18) . '<span class="s110-sr">Tìm giải</span><input type="search" data-find-input placeholder="Tìm trong ' . count($list['items']) . ' giải" autocomplete="off"></label></div><div class="s110-lands">' . $html . '</div><p class="s110-matchboard-none" data-none hidden>Không có giải nào khớp.</p></div>', 'ttl' => 3600);
}

function s110_league_links(int $id, string $name, string $here): string
{
    $tabs = array();
    foreach (array('league' => 'Tổng quan', 'rounds' => 'Vòng đấu', 'standings' => 'Bảng xếp hạng', 'scorers' => 'Ghi bàn', 'stats' => 'Số liệu', 'form' => 'Phong độ') as $view => $label) {
        $tabs[] = array($label, s110_url($view, array($id, $name)), $view === $here);
    }
    return s110_tabs($tabs, 'Mục của ' . $name);
}

function s110_view_league(array $args, string $tail): ?array
{
    if ($tail === '' && empty($args['league'])) {
        $go = s110_url('leagues');
        return $go !== '' ? array('go' => $go) : s110_view_leagues($args, $tail);
    }
    $pick = s110_league_pick('league', $args, $tail);
    if (!$pick || isset($pick['go'])) {
        return $pick;
    }
    $id = $pick[0];
    $season = s110_fb_league($id);
    $table = s110_fb_table($id);
    $name = $table['items'] || !$season['items'] ? $table['league']['name'] : $season['league']['name'];
    $live = s110_event_pick($season['items'], 'live');
    $next = array_slice(s110_event_pick($season['items'], 'ns'), 0, 10);
    $done = array_reverse(array_slice(s110_event_pick($season['items'], 'ft'), -10));
    $n = s110_fb_totals($season['items']);
    $links = s110_league_links($id, $name, 'league');
    $year = s110_fb_season_name($id, $season['season']);
    $more = s110_url('standings', array($id, $name));
    $rank = $more !== '' ? s110_rank_table($table['items'][0] ?? array('rows' => array(), 'name' => ''), $id, 10, false) : implode('', array_map(fn ($group) => s110_rank_table($group, $id, 0, false), $table['items']));
    return array(
        'html' => $links . s110_state($season, '') . ($n['done'] ? s110_numbers(array(array('Mùa', preg_replace('/^20(?=\d\d\/)/', '', $year)), array('Trận đã đá', $n['done']), array('Bàn thắng', $n['goals']), array('Bàn mỗi trận', s110_number($n['goals'] / $n['done'], 2)))) : '') . s110_fb_open($season['items'])
            . '<div class="s110-two"><div>' . ($live ? s110_section('Đang đá', s110_by_day($live)) : '') . s110_section('Sắp tới', $next ? s110_by_day($next) : s110_none($season, 'Giải chưa có trận nào sắp diễn ra.'), s110_url('rounds', array($id, $name)), 'Từng vòng') . s110_section('Vừa xong', $done ? s110_by_day($done, true) : '') . '</div><div>'
            . s110_section('Bảng xếp hạng', $table['items'] ? $rank : s110_state($table, 'Giải này không có bảng xếp hạng.'), $more, 'Đầy đủ') . '</div></div>',
        'index' => (bool) ($season['items'] || $table['items']),
    ) + ($pick[1] ? array('title' => $name . ' ' . $year, 'lead' => 'Lịch đấu, kết quả và thứ hạng ' . $name . ' mùa ' . $year . '.', 'crumbs' => array(array(get_the_title(s110_view_page(s110_view_key('leagues') ?: s110_view_key('league'))), s110_url('leagues') ?: s110_url('league')))) : array());
}

function s110_scorer_table(array $items, int $max = 0): string
{
    $rows = array();
    foreach ($max ? array_slice($items, 0, $max) : $items as $i => $p) {
        $photo = $p['photo'] !== '' ? '<img class="s110-face" src="' . esc_url($p['photo']) . '" alt="" width="32" height="32" loading="lazy" decoding="async">' : '';
        $rows[] = array(
            '<span class="s110-playerbox"><i>' . ($i + 1) . '</i>' . $photo . '<span><b>' . esc_html($p['name']) . '</b><small>' . esc_html($p['club']['name']) . '</small></span></span>',
            '<b>' . (int) $p['goals'] . '</b>', (string) (int) $p['assists'], (string) (int) $p['apps'], (int) $p['goals'] ? s110_number((int) $p['mins'] / (int) $p['goals']) : '–',
        );
    }
    return s110_table(array('Cầu thủ', 'Bàn', 'Kiến tạo', 'Trận', 'Phút/bàn'), $rows, 's110-scorers');
}

function s110_view_scorers(array $args, string $tail): ?array
{
    $pick = s110_league_pick('scorers', $args, $tail);
    if (!$pick || isset($pick['go'])) {
        return $pick;
    }
    $list = s110_fb_scorers($pick[0]);
    $name = $list['league']['name'];
    $year = s110_fb_season_name($pick[0], $list['season']);
    return array(
        'html' => s110_league_tabs('scorers', $pick[0]) . '<h2 class="s110-view-name">' . esc_html($name) . ' <small>mùa ' . esc_html($year) . '</small></h2>' . s110_fb_late($list) . ($list['items'] ? s110_state($list, '') . s110_scorer_table($list['items']) : s110_state($list, 'Nguồn chưa công bố danh sách ghi bàn của ' . $name . '.')),
        'index' => (bool) $list['items'], 'ttl' => 900,
    ) + ($pick[1] ? array('title' => 'Vua phá lưới ' . $name . ' ' . $year, 'lead' => 'Số bàn, kiến tạo và số phút cho mỗi bàn ở ' . $name . '.') : array());
}

function s110_view_stats(array $args, string $tail): ?array
{
    $pick = s110_league_pick('stats', $args, $tail);
    if (!$pick || isset($pick['go'])) {
        return $pick;
    }
    $teams = s110_fb_teams($pick[0]);
    $all = s110_fb_league($pick[0])['items'];
    $n = s110_fb_totals(s110_fb_counted($all));
    $left = count(s110_event_pick($all, 'ft')) - $n['done'];
    $name = $teams['league']['name'];
    $html = s110_league_tabs('stats', $pick[0]) . '<h2 class="s110-view-name">' . esc_html($name) . ' <small>mùa ' . esc_html(s110_fb_season_name($pick[0], $teams['season'])) . '</small></h2>';
    if (!$n['done']) {
        return array('html' => $html . s110_state($teams, 'Mùa này chưa có trận nào kết thúc để thống kê.'), 'index' => false);
    }
    $pct = fn ($v) => round(100 * $v / $n['done']) . '%';
    $html .= s110_state($teams, '') . s110_numbers(array(array('Trận đã chốt', $n['done']), array('Bàn mỗi trận', s110_number($n['goals'] / $n['done'], 2)), array('Trên 2,5 bàn', $pct($n['over'])), array('Hai đội cùng ghi', $pct($n['both']))))
        . s110_section('Kết quả chia theo sân', s110_meter(100 * $n['home'] / $n['done'], 'Chủ nhà thắng') . s110_meter(100 * $n['draw'] / $n['done'], 'Hoà') . s110_meter(100 * $n['away'] / $n['done'], 'Khách thắng'));
    $scores = array();
    foreach (array_slice($n['scores'], 0, 8, true) as $score => $k) {
        $scores[] = s110_meter(100 * $k / $n['done'], (string) $score, $k . ' trận');
    }
    $html .= s110_section('Tỷ số hay gặp', implode('', $scores)) . s110_section('Từng đội', s110_team_table($teams['items']));
    $html .= ($left ? '<p class="s110-clue">Không tính ' . $left . ' trận play-off, chung kết hoặc xử thua.</p>' : '') . s110_fb_open($all);
    return array('html' => $html, 'ttl' => 900) + ($pick[1] ? array('title' => 'Thống kê ' . $name . ' ' . s110_fb_season_name($pick[0], $teams['season']), 'lead' => 'Bàn thắng, tỷ số hay gặp và số liệu từng đội sau ' . $n['done'] . ' trận.') : array());
}

function s110_team_table(array $teams, int $max = 0): string
{
    uasort($teams, fn ($a, $b) => $b['gf'] / max(1, $b['pl']) <=> $a['gf'] / max(1, $a['pl']));
    $rows = array();
    foreach ($max ? array_slice($teams, 0, $max) : $teams as $t) {
        $p = max(1, $t['pl']);
        $rows[] = array(s110_who($t['team']), (string) $t['pl'], s110_number($t['gf'] / $p, 2), s110_number($t['ga'] / $p, 2), (string) $t['clean'], round(100 * $t['over'] / $p) . '%', round(100 * $t['both'] / $p) . '%');
    }
    return s110_table(array('Đội', 'Trận', 'Ghi/trận', 'Thủng/trận', 'Sạch lưới', 'Trên 2,5', 'Cùng ghi'), $rows);
}

function s110_match_stats(array $m): string
{
    $html = '';
    foreach ($m['stats'] as $s) {
        $a = (float) str_replace('%', '', $s['home']);
        $b = (float) str_replace('%', '', $s['away']);
        $sum = $a + $b;
        $html .= '<div class="s110-rivalry"><b>' . esc_html($s['home']) . '</b><span>' . esc_html($s['name']) . '</span><b>' . esc_html($s['away']) . '</b><meter min="0" max="100" value="' . ($sum > 0 ? round(100 * $a / $sum) : 50) . '" aria-label="' . esc_attr($s['name'] . ': ' . $s['home'] . ' và ' . $s['away']) . '"></meter></div>';
    }
    return $html;
}

function s110_match_events(array $m): string
{
    $html = '';
    foreach ($m['events'] as $e) {
        $html .= '<li class="s110-beat s110-beat-' . $e['side'] . ' s110-beat-' . $e['kind'] . '"><time>' . esc_html($e['min']) . '</time><span><b>' . esc_html($e['player']) . '</b><small>' . esc_html($e['text'] . ($e['other'] !== '' ? ($e['kind'] === 'goal' ? ', kiến tạo ' : ', ') . $e['other'] : '')) . '</small></span></li>';
    }
    return $html === '' ? '' : '<ol class="s110-beats">' . $html . '</ol>';
}

function s110_match_lineups(array $m): string
{
    $html = '';
    foreach (array('home', 'away') as $side) {
        $set = $m['lineups'][$side] ?? null;
        if (!$set || !$set['xi']) {
            continue;
        }
        $list = fn (array $rows) => implode('', array_map(fn ($r) => '<li><i>' . esc_html((string) ($r['num'] ?? '')) . '</i>' . esc_html((string) ($r['name'] ?? '')) . ' <small>' . esc_html((string) ($r['pos'] ?? '')) . '</small></li>', $rows));
        $html .= '<div class="s110-squad"><h3>' . esc_html($m['event'][$side]['name']) . ' <small>' . esc_html($set['shape']) . '</small></h3>' . s110_pitch($set) . '<ol class="s110-squad-list">' . $list($set['xi']) . '</ol>' . ($set['subs'] ? '<details><summary>Dự bị (' . count($set['subs']) . ')</summary><ol class="s110-squad-list">' . $list($set['subs']) . '</ol></details>' : '') . ($set['coach'] !== '' ? '<p class="s110-squad-coach">Huấn luyện viên: ' . esc_html($set['coach']) . '</p>' : '') . '</div>';
    }
    return $html === '' ? '' : '<div class="s110-squads">' . $html . '</div>';
}

function s110_short_name(string $name): string
{
    $family = array('Nguyen', 'Tran', 'Le', 'Pham', 'Hoang', 'Huynh', 'Phan', 'Bui', 'Dinh', 'Doan', 'Luong', 'Truong', 'Duong', 'Trinh', 'Ngo');
    $words = explode(' ', trim($name));
    while (count($words) > 2 && in_array(end($words), $family, true) && !in_array($words[0], $family, true)) {
        array_pop($words);
    }
    return (string) end($words);
}

function s110_pitch(array $set): string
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
            $cells .= '<li><i>' . esc_html((string) ($r['num'] ?? '')) . '</i><span>' . esc_html(s110_short_name((string) $r['name'])) . '</span></li>';
        }
        $html .= '<ul>' . $cells . '</ul>';
    }
    return '<div class="s110-pitch" aria-hidden="true">' . $html . '</div>';
}

function s110_match_players(array $m, int $max = 12): string
{
    $set = array_filter($m['players'], fn ($p) => (float) $p['rating'] > 0);
    usort($set, fn ($a, $b) => (float) $b['rating'] <=> (float) $a['rating']);
    $rows = array();
    foreach (array_slice($set, 0, $max) as $p) {
        $photo = $p['photo'] !== '' ? '<img class="s110-face" src="' . esc_url($p['photo']) . '" alt="" width="32" height="32" loading="lazy" decoding="async">' : '';
        $rows[] = array('<span class="s110-playerbox">' . $photo . '<span><b>' . esc_html($p['name']) . '</b><small>' . esc_html($m['event'][$p['side']]['name']) . '</small></span></span>', '<b>' . esc_html(s110_number($p['rating'], 1)) . '</b>', (string) (int) $p['mins'], (int) $p['goals'] . '/' . (int) $p['assists'], (int) $p['shots_on'] . '/' . (int) $p['shots'], (string) (int) $p['key_passes']);
    }
    return $rows ? s110_table(array('Cầu thủ', 'Điểm', 'Phút', 'Bàn/kiến tạo', 'Trúng đích/sút', 'Chuyền tạo cơ hội'), $rows) : '';
}

function s110_chance(array $percent, array $names): string
{
    $html = '';
    foreach (array('home', 'draw', 'away') as $i => $side) {
        $html .= '<li class="s110-probability-' . $side . '"><b>' . round($percent[$i]) . '%</b><span>' . esc_html($names[$i]) . '</span><meter min="0" max="100" value="' . round($percent[$i]) . '"></meter></li>';
    }
    return '<ul class="s110-probability">' . $html . '</ul>';
}

function s110_h2h_count(array $m): array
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

function s110_h2h_row(array $e): string
{
    $row = s110_ui_event($e);
    if (str_contains(wp_strip_all_tags($row), s110_time('d/m', (int) $e['ts']))) {
        return $row;
    }
    return '<div class="s110-h2h-one"><time class="s110-h2h-day" datetime="' . esc_attr(s110_time('Y-m-d', (int) $e['ts'])) . '">' . esc_html(s110_time('d/m/Y', (int) $e['ts'])) . '</time>' . $row . '</div>';
}

function s110_h2h(array $m, int $max = 8): string
{
    $n = s110_h2h_count($m);
    if (!$n['all']) {
        return '';
    }
    return '<div class="s110-h2h"><p class="s110-h2h-sum"><b>' . $n['home'] . '</b><span>' . esc_html($m['event']['home']['name']) . ' thắng</span><b>' . $n['draw'] . '</b><span>hoà</span><b>' . $n['away'] . '</b><span>' . esc_html($m['event']['away']['name']) . ' thắng</span></p><div class="s110-grouping-list">' . implode('', array_map('s110_h2h_row', array_slice(s110_event_pick($m['h2h'], 'ft'), 0, $max))) . '</div></div>';
}

function s110_match_form(array $m): string
{
    $html = '';
    foreach (array('home', 'away') as $side) {
        $rows = '';
        foreach (array_slice($m['form'][$side], 0, 5) as $f) {
            $rows .= '<li>' . esc_html($f['day'] !== '' ? s110_time('d/m', (int) strtotime($f['day'])) : '') . ' <b>' . esc_html($f['score']) . '</b> <small>' . ($f['home'] ? 'sân nhà' : 'sân khách') . '</small></li>';
        }
        $html .= $rows === '' ? '' : '<div><h3>' . esc_html($m['event'][$side]['name']) . '</h3>' . s110_form_marks(array_column(array_slice($m['form'][$side], 0, 5), 'res')) . '<ul class="s110-formbox-list">' . $rows . '</ul></div>';
    }
    return $html === '' ? '' : '<div class="s110-formbox-two">' . $html . '</div>';
}

function s110_view_match(array $args, string $tail): ?array
{
    if ($tail === '') {
        $list = s110_url('live') ?: s110_url('fixtures');
        return $list ? array('go' => $list) : null;
    }
    if (!preg_match('/^(\d{1,6})-(\d{1,10})(?:-([a-z0-9-]*))?$/D', $tail, $x)) {
        return null;
    }
    $m = s110_fb_match_or_plan((int) $x[1], (int) $x[2]);
    if (!$m['event']) {
        return $m['state'] === 'missing' ? null : array('title' => 'Trận đấu') + s110_problem($m, 'Nguồn chưa có dữ liệu trận này.');
    }
    $e = $m['event'];
    if ($e['url'] !== '' && basename(untrailingslashit($e['url'])) !== $tail) {
        return array('go' => $e['url']);
    }
    foreach ($e['state'] === 'unk' ? s110_fb_league((int) $x[1])['items'] : array() as $row) {
        if ((string) $row['id'] === (string) $e['id'] && $row['state'] === 'ft') {
            $e = $m['event'] = $row;
        }
    }
    $vs = $e['home']['name'] . ' vs ' . $e['away']['name'];
    $events = s110_match_events($m);
    $stats = s110_match_stats($m);
    $chance = $m['odds'] ? array_map(fn ($o) => 100 / $o / array_sum(array_map(fn ($q) => 1 / $q, $m['odds'])), $m['odds']) : $m['percent'];
    $side = ($chance ? s110_section('Xác suất trước trận', s110_chance($chance, array($e['home']['name'], 'Hoà', $e['away']['name'])) . '<p class="s110-clue">' . ($m['odds'] ? 'Quy đổi từ giá 1X2 của nguồn, đã bỏ phần lợi nhuận nhà cung cấp.' : 'Theo mô hình của nguồn dữ liệu.') . '</p>') : '') . s110_section('Phong độ gần đây', s110_match_form($m));
    $none = $events === '' && $stats === '' ? s110_gap($e['state'] === 'ns' ? 'Trận chưa bắt đầu' : 'Chưa có diễn biến', $e['state'] === 'ns' ? 'Đội hình thường có khoảng một giờ trước trận. Diễn biến và số liệu xuất hiện khi bóng lăn.' : 'Nguồn không cung cấp diễn biến chi tiết cho trận này.') : '';
    $zone = in_array($e['state'], array('live', 'ns'), true) && $e['ts'] < time() + 2 * HOUR_IN_SECONDS;
    $schema = array('@type' => 'SportsEvent', 'name' => $vs, 'startDate' => s110_time('c', $e['ts']), 'url' => $e['url'], 'sport' => 'Football', 'eventStatus' => 'https://schema.org/' . ($e['label'] === 'Hoãn' ? 'EventPostponed' : ($e['state'] === 'off' ? 'EventCancelled' : 'EventScheduled')), 'homeTeam' => array('@type' => 'SportsTeam', 'name' => $e['home']['name']), 'awayTeam' => array('@type' => 'SportsTeam', 'name' => $e['away']['name']));
    if ($e['venue'] !== '') {
        $schema['location'] = array('@type' => 'Place', 'name' => $e['venue']);
    }
    return array(
        'title' => $vs . ', ' . s110_time('d/m/Y', $e['ts']), 'lead' => '', 'desc' => s110_event_words($e) . '. Diễn biến, đội hình, số liệu và lịch sử đối đầu.',
        'html' => s110_live('match', s110_match_head($m) . s110_stamp($m) . s110_state($m, '') . ($events . $stats !== '' ? s110_fb_stop($m) : '') . $none . '<div class="s110-two"><div>' . s110_section('Diễn biến', $events) . s110_section('Số liệu trận đấu', $stats) . s110_section('Đội hình', s110_match_lineups($m)) . s110_section('Điểm cầu thủ', s110_match_players($m)) . '</div><div>' . $side . s110_section('Lịch sử đối đầu', s110_h2h($m)) . '</div></div>', $zone),
        'crumbs' => array_values(array_filter(array(array($e['league']['name'], $e['league']['url'])), fn ($c) => $c[1] !== '')),
        'ttl' => $e['state'] === 'live' ? 30 : 600, 'schema' => array($schema),
    );
}

function s110_view_team(array $args, string $tail): ?array
{
    if (!preg_match('/^(\d{1,6})-(\d{1,7})(?:-([a-z0-9-]*))?$/D', $tail, $x)) {
        $list = $tail === '' ? s110_url('standings') : '';
        return $list ? array('go' => $list) : null;
    }
    $teams = s110_fb_teams((int) $x[1]);
    $id = (int) $x[2];
    $mine = array_values(array_filter($teams['state'] === 'error' ? array() : s110_fb_league((int) $x[1])['items'], fn ($e) => $e['home']['id'] === $id || $e['away']['id'] === $id));
    if (!$mine) {
        $name = 'Đội bóng số ' . $id;
        foreach (array_merge(s110_fb_day(s110_day())['items'], s110_fb_hot(1000)['items']) as $e) {
            $name = $e['home']['id'] === $id ? $e['home']['name'] : ($e['away']['id'] === $id ? $e['away']['name'] : $name);
        }
        return $teams['state'] !== 'ok' && $teams['state'] !== 'stale' ? array('title' => $name) + s110_problem($teams, 'Nguồn chưa có lịch mùa này của giải, nên trang đội chưa có số liệu.') : null;
    }
    $team = $mine[0]['home']['id'] === $id ? $mine[0]['home'] : $mine[0]['away'];
    if (basename(untrailingslashit($team['url'])) !== $tail) {
        return array('go' => $team['url']);
    }
    $t = $teams['items'][$id] ?? null;
    $league = $teams['league'];
    $year = s110_fb_season_name((int) $x[1], $teams['season']);
    $next = array_slice(s110_event_pick($mine, 'ns'), 0, 6);
    $done = array_reverse(array_slice(s110_event_pick($mine, 'ft'), -10));
    $head = '<div class="s110-eleven-head">' . s110_logo($team, 84) . '<div><h2>' . esc_html($team['name']) . '</h2><p>' . ($league['url'] !== '' ? '<a href="' . esc_url($league['url']) . '">' . esc_html($league['name']) . '</a>' : esc_html($league['name'])) . ' ' . esc_html($year) . '</p>' . ($t ? s110_form_marks(array_column(array_slice($t['form'], -6), 'r')) : '') . '</div></div>';
    $p = $t ? max(1, $t['pl']) : 1;
    $num = $t ? s110_numbers(array(array('Trận', $t['pl']), array('Ghi mỗi trận', s110_number($t['gf'] / $p, 2)), array('Thủng mỗi trận', s110_number($t['ga'] / $p, 2)), array('Giữ sạch lưới', $t['clean']))) . s110_table(array('Sân', 'Thắng', 'Hoà', 'Thua'), array(array('Nhà', ...array_map('strval', $t['home'])), array('Khách', ...array_map('strval', $t['away'])))) : '';
    return array(
        'title' => $team['name'] . ' mùa ' . $year, 'lead' => '', 'desc' => 'Lịch đấu, kết quả, phong độ và số liệu của ' . $team['name'] . ' ở ' . $league['name'] . ' ' . $year . '.',
        'html' => $head . $num . s110_fb_open($mine) . '<div class="s110-two s110-two-team"><div>' . s110_section('Trận sắp tới', $next ? s110_by_day($next) : s110_gap('Chưa có lịch mới', 'Giải chưa xếp trận tiếp theo của đội.')) . '</div><div>' . s110_section('Kết quả gần nhất', $done ? s110_by_day($done, true) : '') . '</div></div>',
        'crumbs' => array_values(array_filter(array(array($league['name'], $league['url'])), fn ($c) => $c[1] !== '')), 'ttl' => 900,
    );
}

function s110_view_video(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $match = (string) ($args['match'] ?? '');
    $html = '';
    foreach (array('live' => 'Vừa đăng', 'playlists' => 'Tổng hợp theo giải', 'news' => 'Bản tin') as $kind => $name) {
        $list = s110_videos($kind, 12, $match);
        $html .= $list['items'] || $kind === 'live' ? s110_section($name, s110_video_grid($list)) : '';
    }
    return array('html' => $html . '<p class="s110-clue">Video phát từ kênh YouTube của chủ sở hữu. Trang chỉ nhúng trình phát và không lưu bản sao.</p>', 'ttl' => 900);
}
