<?php
defined('ABSPATH') || exit;

function s126_view_live(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $live = s126_fb_live();
    $next = s126_fb_hot(1000);
    $next = s126_list(array_slice(s126_event_pick($next['items'], 'ns'), 0, 24), $next);
    $html = s126_live('live', s126_stamp($live) . ($live['items'] ? s126_board($live, '') : s126_state($live, 'Lúc này không có trận nào đang đá. Các trận gần giờ bóng lăn nhất ở ngay bên dưới.')));
    return array('html' => $html . s126_section('Sắp bóng lăn', $next['items'] ? s126_by_day($next['items']) : s126_state($next, 'Nguồn chưa có trận sắp diễn ra.'), s126_url('fixtures')), 'ttl' => 30);
}

function s126_view_fixtures(array $args, string $tail): ?array
{
    $day = s126_day_tail($tail, -1, 13);
    if ($day === '') {
        return null;
    }
    $day = $tail === '' && !empty($args['offset']) ? s126_day((int) $args['offset']) : $day;
    $list = s126_fb_day($day);
    $key = s126_view_key('fixtures');
    $label = s126_day_label($day);
    return array(
        'html' => s126_day_nav($key, $day, -1, 7) . s126_live('day', s126_stamp($list) . s126_board($list, 'Nguồn chưa xếp trận nào cho ' . $label . '.'), $day === s126_day(), $day),
        'index' => (bool) $list['items'], 'ttl' => $day === s126_day() ? 45 : 600,
    ) + ($tail !== '' ? array('title' => 'Lịch bóng đá ' . s126_weekday($day) . ' ' . s126_time('d/m/Y', s126_day_ts($day)), 'lead' => count($list['items']) . ' trận theo giờ Việt Nam.') : array());
}

function s126_view_results(array $args, string $tail): ?array
{
    $day = s126_day_tail($tail, -45, 0);
    if ($day === '') {
        return null;
    }
    $all = s126_fb_day($day);
    $list = s126_list(s126_event_pick($all['items'], 'ft'), $all);
    if ($tail === '' && !$list['items'] && $all['state'] !== 'error') {
        $day = s126_day(-1);
        $all = s126_fb_day($day);
        $list = s126_list(s126_event_pick($all['items'], 'ft'), $all);
    }
    $n = s126_fb_totals($list['items']);
    $open = s126_event_counts($all['items'])['unk'];
    return array(
        'html' => s126_day_nav(s126_view_key('results'), $day, -10, 0) . s126_live('results', s126_stamp($list)
            . ($n['done'] ? s126_numbers(array(array('Trận đã xong', $n['done']), array('Bàn thắng', $n['goals']), array('Bàn mỗi trận', s126_number($n['goals'] / $n['done'], 2)), array('Chủ nhà thắng', round(100 * $n['home'] / $n['done']) . '%'))) : '')
            . ($open ? s126_gap($open . ' trận chưa có tỷ số chốt', 'Nguồn chưa xác nhận kết quả cuối cùng nên các trận này không nằm trong danh sách và không được tính vào số liệu.') : '')
            . s126_board($list, 'Chưa có trận nào kết thúc trong ' . s126_day_label($day) . '.', 0, false), $day === s126_day(), $day),
        'index' => (bool) $list['items'], 'ttl' => $day === s126_day() ? 60 : 3600,
    ) + ($tail !== '' ? array('title' => 'Kết quả bóng đá ' . s126_weekday($day) . ' ' . s126_time('d/m/Y', s126_day_ts($day)), 'lead' => $n['done'] . ' trận đã chốt tỷ số.') : array());
}

function s126_top_leagues(): array
{
    $all = s126_fb_leagues()['items'];
    $out = array();
    foreach (S126_SITE['top_leagues'] as $id) {
        if (isset($all[$id])) {
            $out[$id] = $all[$id];
        }
    }
    return $out;
}

function s126_league_tabs(string $view, int $here): string
{
    $tabs = array();
    foreach (s126_top_leagues() as $id => $l) {
        $tabs[] = array($l['name'], s126_url($view, array($id, $l['name'])), $id === $here);
    }
    return s126_tabs($tabs, 'Chọn giải');
}

function s126_league_pick(string $view, array $args, string $tail): ?array
{
    if (!empty($args['league'])) {
        return $tail === '' ? array((int) $args['league'], false) : null;
    }
    if ($tail === '') {
        return array((int) S126_SITE['top_leagues'][0], false);
    }
    [$id, $slug] = s126_tail_id($tail);
    $league = $id ? (s126_fb_leagues()['items'][$id] ?? null) : null;
    if (!$league && $id && s126_fb_leagues()['items']) {
        return null;
    }
    if ($league && $slug !== s126_slug($league['name'])) {
        return array($id, true, 'go' => s126_url($view, array($id, $league['name'])));
    }
    return $id ? array($id, true) : null;
}

function s126_rank_table(array $group, int $league, int $max = 0, bool $wide = true): string
{
    $rows = '';
    foreach ($group['rows'] as $i => $r) {
        if ($max && $i >= $max) {
            break;
        }
        $gd = (int) $r['gd'];
        $rows .= '<tr' . ($r['zone'][0] !== '' ? ' class="s126-zone-' . $r['zone'][0] . '"' : '') . '><td class="s126-rank-no">' . (int) $r['rk'] . '</td><th scope="row">' . s126_who($r['team']) . '</th><td>' . (int) $r['pl'] . '</td>'
            . ($wide ? '<td class="s126-roomy">' . (int) $r['w'] . '</td><td class="s126-roomy">' . (int) $r['d'] . '</td><td class="s126-roomy">' . (int) $r['l'] . '</td><td class="s126-roomy">' . (int) $r['gf'] . ':' . (int) $r['ga'] . '</td>' : '')
            . '<td>' . ($gd > 0 ? '+' : '') . $gd . '</td><td class="s126-rank-points">' . (int) $r['pts'] . '</td>' . ($wide ? '<td class="s126-roomy">' . s126_form_marks($r['form']) . '</td>' : '') . '</tr>';
    }
    return '<div class="s126-slider"><table class="s126-rank">' . ($group['name'] !== '' && preg_match('/^Bảng /u', $group['name']) ? '<caption>' . esc_html($group['name']) . '</caption>' : '') . '<thead><tr><th scope="col"><abbr title="Thứ hạng">#</abbr></th><th scope="col">Đội</th><th scope="col"><abbr title="Số trận">Tr</abbr></th>'
        . ($wide ? '<th scope="col" class="s126-roomy"><abbr title="Thắng">T</abbr></th><th scope="col" class="s126-roomy"><abbr title="Hoà">H</abbr></th><th scope="col" class="s126-roomy"><abbr title="Thua">B</abbr></th><th scope="col" class="s126-roomy">Bàn</th>' : '')
        . '<th scope="col"><abbr title="Hiệu số">HS</abbr></th><th scope="col">Điểm</th>' . ($wide ? '<th scope="col" class="s126-roomy">5 trận</th>' : '') . '</tr></thead><tbody>' . $rows . '</tbody></table></div>';
}

function s126_view_leagues(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $list = s126_fb_leagues();
    $lands = array();
    foreach ($list['items'] as $l) {
        $lands[$l['country']][] = $l;
    }
    uksort($lands, fn ($a, $b) => strnatcasecmp(remove_accents($a), remove_accents($b)));
    $link = fn ($l) => '<a href="' . esc_url($l['url'] ?: s126_url('standings', array($l['id'], $l['name']))) . '" data-find="' . esc_attr(remove_accents(mb_strtolower($l['name'] . ' ' . $l['country']))) . '">' . esc_html($l['name']) . '</a>';
    $top = '';
    foreach (s126_top_leagues() as $l) {
        $top .= '<a class="s126-tourney-card" href="' . esc_url($l['url'] ?: s126_url('standings', array($l['id'], $l['name']))) . '">' . ($l['logo'] !== '' ? '<img src="' . esc_url($l['logo']) . '" alt="" width="40" height="40" loading="lazy" decoding="async">' : '') . '<b>' . esc_html($l['name']) . '</b><small>' . esc_html($l['country']) . '</small></a>';
    }
    $html = '';
    foreach ($lands as $land => $items) {
        $flag = $items[0]['flag'] !== '' ? s126_flag($items[0]['flag'], (string) $land) : '';
        $html .= '<details class="s126-land" data-group><summary>' . $flag . '<span>' . esc_html((string) $land) . '</span><small>' . count($items) . '</small></summary><div class="s126-land-list">' . implode('', array_map($link, $items)) . '</div></details>';
    }
    return array('html' => '<div class="s126-tourney-cards">' . $top . '</div>' . s126_state($list, 'Nguồn chưa trả danh mục giải.') . '<div data-board><div class="s126-sieve"><label class="s126-sieve-find">' . s126_icon('search', 18) . '<span class="s126-sr">Tìm giải</span><input type="search" data-find-input placeholder="Tìm trong ' . count($list['items']) . ' giải" autocomplete="off"></label></div><div class="s126-lands">' . $html . '</div><p class="s126-scoreboard-none" data-none hidden>Không có giải nào khớp.</p></div>', 'ttl' => 3600);
}

function s126_league_links(int $id, string $name, string $here): string
{
    $tabs = array();
    foreach (array('league' => 'Tổng quan', 'rounds' => 'Vòng đấu', 'standings' => 'Bảng xếp hạng', 'scorers' => 'Ghi bàn', 'stats' => 'Số liệu', 'form' => 'Phong độ') as $view => $label) {
        $tabs[] = array($label, s126_url($view, array($id, $name)), $view === $here);
    }
    return s126_tabs($tabs, 'Mục của ' . $name);
}

function s126_view_league(array $args, string $tail): ?array
{
    if ($tail === '' && empty($args['league'])) {
        $go = s126_url('leagues');
        return $go !== '' ? array('go' => $go) : s126_view_leagues($args, $tail);
    }
    $pick = s126_league_pick('league', $args, $tail);
    if (!$pick || isset($pick['go'])) {
        return $pick;
    }
    $id = $pick[0];
    $season = s126_fb_league($id);
    $table = s126_fb_table($id);
    $name = $table['items'] || !$season['items'] ? $table['league']['name'] : $season['league']['name'];
    $live = s126_event_pick($season['items'], 'live');
    $next = array_slice(s126_event_pick($season['items'], 'ns'), 0, 10);
    $done = array_reverse(array_slice(s126_event_pick($season['items'], 'ft'), -10));
    $n = s126_fb_totals($season['items']);
    $links = s126_league_links($id, $name, 'league');
    $year = s126_fb_season_name($id, $season['season']);
    $more = s126_url('standings', array($id, $name));
    $rank = $more !== '' ? s126_rank_table($table['items'][0] ?? array('rows' => array(), 'name' => ''), $id, 10, false) : implode('', array_map(fn ($group) => s126_rank_table($group, $id, 0, false), $table['items']));
    return array(
        'html' => $links . s126_state($season, '') . ($n['done'] ? s126_numbers(array(array('Mùa', preg_replace('/^20(?=\d\d\/)/', '', $year)), array('Trận đã đá', $n['done']), array('Bàn thắng', $n['goals']), array('Bàn mỗi trận', s126_number($n['goals'] / $n['done'], 2)))) : '') . s126_fb_open($season['items'])
            . '<div class="s126-two"><div>' . ($live ? s126_section('Đang đá', s126_by_day($live)) : '') . s126_section('Sắp tới', $next ? s126_by_day($next) : s126_none($season, 'Giải chưa có trận nào sắp diễn ra.'), s126_url('rounds', array($id, $name)), 'Từng vòng') . s126_section('Vừa xong', $done ? s126_by_day($done, true) : '') . '</div><div>'
            . s126_section('Bảng xếp hạng', $table['items'] ? $rank : s126_state($table, 'Giải này không có bảng xếp hạng.'), $more, 'Đầy đủ') . '</div></div>',
        'index' => (bool) ($season['items'] || $table['items']),
    ) + ($pick[1] ? array('title' => $name . ' ' . $year, 'lead' => 'Lịch đấu, kết quả và thứ hạng ' . $name . ' mùa ' . $year . '.', 'crumbs' => array(array(get_the_title(s126_view_page(s126_view_key('leagues') ?: s126_view_key('league'))), s126_url('leagues') ?: s126_url('league')))) : array());
}

function s126_view_stats(array $args, string $tail): ?array
{
    $pick = s126_league_pick('stats', $args, $tail);
    if (!$pick || isset($pick['go'])) {
        return $pick;
    }
    $teams = s126_fb_teams($pick[0]);
    $all = s126_fb_league($pick[0])['items'];
    $n = s126_fb_totals(s126_fb_counted($all));
    $left = count(s126_event_pick($all, 'ft')) - $n['done'];
    $name = $teams['league']['name'];
    $html = s126_league_tabs('stats', $pick[0]) . '<h2 class="s126-view-name">' . esc_html($name) . ' <small>mùa ' . esc_html(s126_fb_season_name($pick[0], $teams['season'])) . '</small></h2>';
    if (!$n['done']) {
        return array('html' => $html . s126_state($teams, 'Mùa này chưa có trận nào kết thúc để thống kê.'), 'index' => false);
    }
    $pct = fn ($v) => round(100 * $v / $n['done']) . '%';
    $html .= s126_state($teams, '') . s126_numbers(array(array('Trận đã chốt', $n['done']), array('Bàn mỗi trận', s126_number($n['goals'] / $n['done'], 2)), array('Trên 2,5 bàn', $pct($n['over'])), array('Hai đội cùng ghi', $pct($n['both']))))
        . s126_section('Kết quả chia theo sân', s126_meter(100 * $n['home'] / $n['done'], 'Chủ nhà thắng') . s126_meter(100 * $n['draw'] / $n['done'], 'Hoà') . s126_meter(100 * $n['away'] / $n['done'], 'Khách thắng'));
    $scores = array();
    foreach (array_slice($n['scores'], 0, 8, true) as $score => $k) {
        $scores[] = s126_meter(100 * $k / $n['done'], (string) $score, $k . ' trận');
    }
    $html .= s126_section('Tỷ số hay gặp', implode('', $scores)) . s126_section('Từng đội', s126_team_table($teams['items']));
    $html .= ($left ? '<p class="s126-notehint">Không tính ' . $left . ' trận play-off, chung kết hoặc xử thua.</p>' : '') . s126_fb_open($all);
    return array('html' => $html, 'ttl' => 900) + ($pick[1] ? array('title' => 'Thống kê ' . $name . ' ' . s126_fb_season_name($pick[0], $teams['season']), 'lead' => 'Bàn thắng, tỷ số hay gặp và số liệu từng đội sau ' . $n['done'] . ' trận.') : array());
}

function s126_team_table(array $teams, int $max = 0): string
{
    uasort($teams, fn ($a, $b) => $b['gf'] / max(1, $b['pl']) <=> $a['gf'] / max(1, $a['pl']));
    $rows = array();
    foreach ($max ? array_slice($teams, 0, $max) : $teams as $t) {
        $p = max(1, $t['pl']);
        $rows[] = array(s126_who($t['team']), (string) $t['pl'], s126_number($t['gf'] / $p, 2), s126_number($t['ga'] / $p, 2), (string) $t['clean'], round(100 * $t['over'] / $p) . '%', round(100 * $t['both'] / $p) . '%');
    }
    return s126_table(array('Đội', 'Trận', 'Ghi/trận', 'Thủng/trận', 'Sạch lưới', 'Trên 2,5', 'Cùng ghi'), $rows);
}

function s126_match_stats(array $m): string
{
    $html = '';
    foreach ($m['stats'] as $s) {
        $a = (float) str_replace('%', '', $s['home']);
        $b = (float) str_replace('%', '', $s['away']);
        $sum = $a + $b;
        $html .= '<div class="s126-rivalry"><b>' . esc_html($s['home']) . '</b><span>' . esc_html($s['name']) . '</span><b>' . esc_html($s['away']) . '</b><meter min="0" max="100" value="' . ($sum > 0 ? round(100 * $a / $sum) : 50) . '" aria-label="' . esc_attr($s['name'] . ': ' . $s['home'] . ' và ' . $s['away']) . '"></meter></div>';
    }
    return $html;
}

function s126_match_events(array $m): string
{
    $html = '';
    foreach ($m['events'] as $e) {
        $html .= '<li class="s126-beat s126-beat-' . $e['side'] . ' s126-beat-' . $e['kind'] . '"><time>' . esc_html($e['min']) . '</time><span><b>' . esc_html($e['player']) . '</b><small>' . esc_html($e['text'] . ($e['other'] !== '' ? ($e['kind'] === 'goal' ? ', kiến tạo ' : ', ') . $e['other'] : '')) . '</small></span></li>';
    }
    return $html === '' ? '' : '<ol class="s126-beats">' . $html . '</ol>';
}

function s126_match_lineups(array $m): string
{
    $html = '';
    foreach (array('home', 'away') as $side) {
        $set = $m['lineups'][$side] ?? null;
        if (!$set || !$set['xi']) {
            continue;
        }
        $list = fn (array $rows) => implode('', array_map(fn ($r) => '<li><i>' . esc_html((string) ($r['num'] ?? '')) . '</i>' . esc_html((string) ($r['name'] ?? '')) . ' <small>' . esc_html((string) ($r['pos'] ?? '')) . '</small></li>', $rows));
        $html .= '<div class="s126-squad"><h3>' . esc_html($m['event'][$side]['name']) . ' <small>' . esc_html($set['shape']) . '</small></h3>' . s126_pitch($set) . '<ol class="s126-squad-list">' . $list($set['xi']) . '</ol>' . ($set['subs'] ? '<details><summary>Dự bị (' . count($set['subs']) . ')</summary><ol class="s126-squad-list">' . $list($set['subs']) . '</ol></details>' : '') . ($set['coach'] !== '' ? '<p class="s126-squad-coach">Huấn luyện viên: ' . esc_html($set['coach']) . '</p>' : '') . '</div>';
    }
    return $html === '' ? '' : '<div class="s126-squads">' . $html . '</div>';
}

function s126_short_name(string $name): string
{
    $family = array('Nguyen', 'Tran', 'Le', 'Pham', 'Hoang', 'Huynh', 'Phan', 'Bui', 'Dinh', 'Doan', 'Luong', 'Truong', 'Duong', 'Trinh', 'Ngo');
    $words = explode(' ', trim($name));
    while (count($words) > 2 && in_array(end($words), $family, true) && !in_array($words[0], $family, true)) {
        array_pop($words);
    }
    return (string) end($words);
}

function s126_pitch(array $set): string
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
            $cells .= '<li><i>' . esc_html((string) ($r['num'] ?? '')) . '</i><span>' . esc_html(s126_short_name((string) $r['name'])) . '</span></li>';
        }
        $html .= '<ul>' . $cells . '</ul>';
    }
    return '<div class="s126-pitch" aria-hidden="true">' . $html . '</div>';
}

function s126_match_players(array $m, int $max = 12): string
{
    $set = array_filter($m['players'], fn ($p) => (float) $p['rating'] > 0);
    usort($set, fn ($a, $b) => (float) $b['rating'] <=> (float) $a['rating']);
    $rows = array();
    foreach (array_slice($set, 0, $max) as $p) {
        $photo = $p['photo'] !== '' ? '<img class="s126-face" src="' . esc_url($p['photo']) . '" alt="" width="32" height="32" loading="lazy" decoding="async">' : '';
        $rows[] = array('<span class="s126-athlete">' . $photo . '<span><b>' . esc_html($p['name']) . '</b><small>' . esc_html($m['event'][$p['side']]['name']) . '</small></span></span>', '<b>' . esc_html(s126_number($p['rating'], 1)) . '</b>', (string) (int) $p['mins'], (int) $p['goals'] . '/' . (int) $p['assists'], (int) $p['shots_on'] . '/' . (int) $p['shots'], (string) (int) $p['key_passes']);
    }
    return $rows ? s126_table(array('Cầu thủ', 'Điểm', 'Phút', 'Bàn/kiến tạo', 'Trúng đích/sút', 'Chuyền tạo cơ hội'), $rows) : '';
}

function s126_chance(array $percent, array $names): string
{
    $html = '';
    foreach (array('home', 'draw', 'away') as $i => $side) {
        $html .= '<li class="s126-likelihood-' . $side . '"><b>' . round($percent[$i]) . '%</b><span>' . esc_html($names[$i]) . '</span><meter min="0" max="100" value="' . round($percent[$i]) . '"></meter></li>';
    }
    return '<ul class="s126-likelihood">' . $html . '</ul>';
}

function s126_h2h_count(array $m): array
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

function s126_h2h_row(array $e): string
{
    $row = s126_ui_event($e);
    if (str_contains(wp_strip_all_tags($row), s126_time('d/m', (int) $e['ts']))) {
        return $row;
    }
    return '<div class="s126-h2h-one"><time class="s126-h2h-day" datetime="' . esc_attr(s126_time('Y-m-d', (int) $e['ts'])) . '">' . esc_html(s126_time('d/m/Y', (int) $e['ts'])) . '</time>' . $row . '</div>';
}

function s126_h2h(array $m, int $max = 8): string
{
    $n = s126_h2h_count($m);
    if (!$n['all']) {
        return '';
    }
    return '<div class="s126-h2h"><p class="s126-h2h-sum"><b>' . $n['home'] . '</b><span>' . esc_html($m['event']['home']['name']) . ' thắng</span><b>' . $n['draw'] . '</b><span>hoà</span><b>' . $n['away'] . '</b><span>' . esc_html($m['event']['away']['name']) . ' thắng</span></p><div class="s126-assembly-list">' . implode('', array_map('s126_h2h_row', array_slice(s126_event_pick($m['h2h'], 'ft'), 0, $max))) . '</div></div>';
}

function s126_match_form(array $m): string
{
    $html = '';
    foreach (array('home', 'away') as $side) {
        $rows = '';
        foreach (array_slice($m['form'][$side], 0, 5) as $f) {
            $rows .= '<li>' . esc_html($f['day'] !== '' ? s126_time('d/m', (int) strtotime($f['day'])) : '') . ' <b>' . esc_html($f['score']) . '</b> <small>' . ($f['home'] ? 'sân nhà' : 'sân khách') . '</small></li>';
        }
        $html .= $rows === '' ? '' : '<div><h3>' . esc_html($m['event'][$side]['name']) . '</h3>' . s126_form_marks(array_column(array_slice($m['form'][$side], 0, 5), 'res')) . '<ul class="s126-inputs-list">' . $rows . '</ul></div>';
    }
    return $html === '' ? '' : '<div class="s126-inputs-two">' . $html . '</div>';
}

function s126_view_match(array $args, string $tail): ?array
{
    if ($tail === '') {
        $list = s126_url('live') ?: s126_url('fixtures');
        return $list ? array('go' => $list) : null;
    }
    if (!preg_match('/^(\d{1,6})-(\d{1,10})(?:-([a-z0-9-]*))?$/D', $tail, $x)) {
        return null;
    }
    $m = s126_fb_match_or_plan((int) $x[1], (int) $x[2]);
    if (!$m['event']) {
        return $m['state'] === 'missing' ? null : array('title' => 'Trận đấu') + s126_problem($m, 'Nguồn chưa có dữ liệu trận này.');
    }
    $e = $m['event'];
    if ($e['url'] !== '' && basename(untrailingslashit($e['url'])) !== $tail) {
        return array('go' => $e['url']);
    }
    foreach ($e['state'] === 'unk' ? s126_fb_league((int) $x[1])['items'] : array() as $row) {
        if ((string) $row['id'] === (string) $e['id'] && $row['state'] === 'ft') {
            $e = $m['event'] = $row;
        }
    }
    $vs = $e['home']['name'] . ' vs ' . $e['away']['name'];
    $events = s126_match_events($m);
    $stats = s126_match_stats($m);
    $chance = $m['odds'] ? array_map(fn ($o) => 100 / $o / array_sum(array_map(fn ($q) => 1 / $q, $m['odds'])), $m['odds']) : $m['percent'];
    $side = ($chance ? s126_section('Xác suất trước trận', s126_chance($chance, array($e['home']['name'], 'Hoà', $e['away']['name'])) . '<p class="s126-notehint">' . ($m['odds'] ? 'Quy đổi từ giá 1X2 của nguồn, đã bỏ phần lợi nhuận nhà cung cấp.' : 'Theo mô hình của nguồn dữ liệu.') . '</p>') : '') . s126_section('Phong độ gần đây', s126_match_form($m));
    $none = $events === '' && $stats === '' ? s126_gap($e['state'] === 'ns' ? 'Trận chưa bắt đầu' : 'Chưa có diễn biến', $e['state'] === 'ns' ? 'Đội hình thường có khoảng một giờ trước trận. Diễn biến và số liệu xuất hiện khi bóng lăn.' : 'Nguồn không cung cấp diễn biến chi tiết cho trận này.') : '';
    $zone = in_array($e['state'], array('live', 'ns'), true) && $e['ts'] < time() + 2 * HOUR_IN_SECONDS;
    $schema = array('@type' => 'SportsEvent', 'name' => $vs, 'startDate' => s126_time('c', $e['ts']), 'url' => $e['url'], 'sport' => 'Football', 'eventStatus' => 'https://schema.org/' . ($e['label'] === 'Hoãn' ? 'EventPostponed' : ($e['state'] === 'off' ? 'EventCancelled' : 'EventScheduled')), 'homeTeam' => array('@type' => 'SportsTeam', 'name' => $e['home']['name']), 'awayTeam' => array('@type' => 'SportsTeam', 'name' => $e['away']['name']));
    if ($e['venue'] !== '') {
        $schema['location'] = array('@type' => 'Place', 'name' => $e['venue']);
    }
    return array(
        'title' => $vs . ', ' . s126_time('d/m/Y', $e['ts']), 'lead' => '', 'desc' => s126_event_words($e) . '. Diễn biến, đội hình, số liệu và lịch sử đối đầu.',
        'html' => s126_live('match', s126_match_head($m) . s126_stamp($m) . s126_state($m, '') . ($events . $stats !== '' ? s126_fb_stop($m) : '') . $none . '<div class="s126-two"><div>' . s126_section('Diễn biến', $events) . s126_section('Số liệu trận đấu', $stats) . s126_section('Đội hình', s126_match_lineups($m)) . s126_section('Điểm cầu thủ', s126_match_players($m)) . '</div><div>' . $side . s126_section('Lịch sử đối đầu', s126_h2h($m)) . '</div></div>', $zone),
        'crumbs' => array_values(array_filter(array(array($e['league']['name'], $e['league']['url'])), fn ($c) => $c[1] !== '')),
        'ttl' => $e['state'] === 'live' ? 30 : 600, 'schema' => array($schema),
    );
}

function s126_view_team(array $args, string $tail): ?array
{
    if (!preg_match('/^(\d{1,6})-(\d{1,7})(?:-([a-z0-9-]*))?$/D', $tail, $x)) {
        $list = $tail === '' ? s126_url('standings') : '';
        return $list ? array('go' => $list) : null;
    }
    $teams = s126_fb_teams((int) $x[1]);
    $id = (int) $x[2];
    $mine = array_values(array_filter($teams['state'] === 'error' ? array() : s126_fb_league((int) $x[1])['items'], fn ($e) => $e['home']['id'] === $id || $e['away']['id'] === $id));
    if (!$mine) {
        $name = 'Đội bóng số ' . $id;
        foreach (array_merge(s126_fb_day(s126_day())['items'], s126_fb_hot(1000)['items']) as $e) {
            $name = $e['home']['id'] === $id ? $e['home']['name'] : ($e['away']['id'] === $id ? $e['away']['name'] : $name);
        }
        return $teams['state'] !== 'ok' && $teams['state'] !== 'stale' ? array('title' => $name) + s126_problem($teams, 'Nguồn chưa có lịch mùa này của giải, nên trang đội chưa có số liệu.') : null;
    }
    $team = $mine[0]['home']['id'] === $id ? $mine[0]['home'] : $mine[0]['away'];
    if (basename(untrailingslashit($team['url'])) !== $tail) {
        return array('go' => $team['url']);
    }
    $t = $teams['items'][$id] ?? null;
    $league = $teams['league'];
    $year = s126_fb_season_name((int) $x[1], $teams['season']);
    $next = array_slice(s126_event_pick($mine, 'ns'), 0, 6);
    $done = array_reverse(array_slice(s126_event_pick($mine, 'ft'), -10));
    $head = '<div class="s126-crew-head">' . s126_logo($team, 84) . '<div><h2>' . esc_html($team['name']) . '</h2><p>' . ($league['url'] !== '' ? '<a href="' . esc_url($league['url']) . '">' . esc_html($league['name']) . '</a>' : esc_html($league['name'])) . ' ' . esc_html($year) . '</p>' . ($t ? s126_form_marks(array_column(array_slice($t['form'], -6), 'r')) : '') . '</div></div>';
    $p = $t ? max(1, $t['pl']) : 1;
    $num = $t ? s126_numbers(array(array('Trận', $t['pl']), array('Ghi mỗi trận', s126_number($t['gf'] / $p, 2)), array('Thủng mỗi trận', s126_number($t['ga'] / $p, 2)), array('Giữ sạch lưới', $t['clean']))) . s126_table(array('Sân', 'Thắng', 'Hoà', 'Thua'), array(array('Nhà', ...array_map('strval', $t['home'])), array('Khách', ...array_map('strval', $t['away'])))) : '';
    return array(
        'title' => $team['name'] . ' mùa ' . $year, 'lead' => '', 'desc' => 'Lịch đấu, kết quả, phong độ và số liệu của ' . $team['name'] . ' ở ' . $league['name'] . ' ' . $year . '.',
        'html' => $head . $num . s126_fb_open($mine) . '<div class="s126-two s126-two-team"><div>' . s126_section('Trận sắp tới', $next ? s126_by_day($next) : s126_gap('Chưa có lịch mới', 'Giải chưa xếp trận tiếp theo của đội.')) . '</div><div>' . s126_section('Kết quả gần nhất', $done ? s126_by_day($done, true) : '') . '</div></div>',
        'crumbs' => array_values(array_filter(array(array($league['name'], $league['url'])), fn ($c) => $c[1] !== '')), 'ttl' => 900,
    );
}

function s126_focus(int $max, string $state = 'ns'): array
{
    $list = $state === 'ns' ? s126_fb_hot(1000) : s126_fb_day(s126_day());
    $items = array_values(array_filter($list['items'], fn ($e) => $state === 'ns' ? $e['state'] === 'ns' && $e['ts'] < s126_day_ts(s126_day(8)) : in_array($e['state'], array('live', 'ft'), true)));
    $top = array_flip(S126_SITE['top_leagues']);
    usort($items, fn ($a, $b) => array(isset($top[$a['league']['id']]) ? 0 : 1, -$a['hot'], $a['ts']) <=> array(isset($top[$b['league']['id']]) ? 0 : 1, -$b['hot'], $b['ts']));
    $items = array_slice($items, 0, $max);
    S126_Feed::many(array_map(fn ($e) => 'football/match/' . $e['league']['id'] . '/' . $e['id'] . '.json', $items));
    $out = array();
    foreach ($items as $e) {
        $m = s126_fb_match((int) $e['league']['id'], (int) $e['id']);
        S126_Feed::drop('football/match/' . $e['league']['id'] . '/' . $e['id'] . '.json');
        if ($m['event']) {
            $out[] = $m;
        }
    }
    return s126_list($out, $list);
}

function s126_view_lineups(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $list = s126_focus(8, 'now');
    $html = '';
    foreach ($list['items'] as $m) {
        $body = s126_match_lineups($m);
        $html .= $body === '' ? '' : '<section class="s126-focus">' . s126_ui_event($m['event']) . $body . '</section>';
    }
    $next = s126_fb_hot(10);
    return array('html' => ($html !== '' ? s126_stamp($list) . $html : s126_gap('Chưa có đội hình nào được công bố', 'Nguồn nhận danh sách ra sân khoảng một giờ trước trận, và không phải giải nào cũng có. Dưới đây là các trận sắp tới.')) . s126_section('Chờ công bố', $next['items'] ? s126_by_day($next['items']) : ''), 'ttl' => 120);
}
