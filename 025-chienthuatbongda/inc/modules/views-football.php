<?php
defined('ABSPATH') || exit;

function s299_view_results(array $args, string $tail): ?array
{
    $day = s299_day_tail($tail, -45, 0);
    if ($day === '') {
        return null;
    }
    $all = s299_fb_day($day);
    $list = s299_list(s299_event_pick($all['items'], 'ft'), $all);
    if ($tail === '' && !$list['items'] && $all['state'] !== 'error') {
        $day = s299_day(-1);
        $all = s299_fb_day($day);
        $list = s299_list(s299_event_pick($all['items'], 'ft'), $all);
    }
    $n = s299_fb_totals($list['items']);
    $open = s299_event_counts($all['items'])['unk'];
    return array(
        'html' => s299_day_nav(s299_view_key('results'), $day, -10, 0) . s299_live('results', s299_stamp($list)
            . ($n['done'] ? s299_numbers(array(array('Trận đã xong', $n['done']), array('Bàn thắng', $n['goals']), array('Bàn mỗi trận', s299_number($n['goals'] / $n['done'], 2)), array('Chủ nhà thắng', round(100 * $n['home'] / $n['done']) . '%'))) : '')
            . ($open ? s299_gap($open . ' trận chưa có tỷ số chốt', 'Nguồn chưa xác nhận kết quả cuối cùng nên các trận này không nằm trong danh sách và không được tính vào số liệu.') : '')
            . s299_board($list, 'Chưa có trận nào kết thúc trong ' . s299_day_label($day) . '.', 0, false), $day === s299_day(), $day),
        'index' => (bool) $list['items'], 'ttl' => $day === s299_day() ? 60 : 3600,
    ) + ($tail !== '' ? array('title' => 'Kết quả bóng đá ' . s299_weekday($day) . ' ' . s299_time('d/m/Y', s299_day_ts($day)), 'lead' => $n['done'] . ' trận đã chốt tỷ số.') : array());
}

function s299_top_leagues(): array
{
    $all = s299_fb_leagues()['items'];
    $out = array();
    foreach (S299_SITE['top_leagues'] as $id) {
        if (isset($all[$id])) {
            $out[$id] = $all[$id];
        }
    }
    return $out;
}

function s299_league_tabs(string $view, int $here): string
{
    $tabs = array();
    foreach (s299_top_leagues() as $id => $l) {
        $tabs[] = array($l['name'], s299_url($view, array($id, $l['name'])), $id === $here);
    }
    return s299_tabs($tabs, 'Chọn giải');
}

function s299_league_pick(string $view, array $args, string $tail): ?array
{
    if (!empty($args['league'])) {
        return $tail === '' ? array((int) $args['league'], false) : null;
    }
    if ($tail === '') {
        return array((int) S299_SITE['top_leagues'][0], false);
    }
    [$id, $slug] = s299_tail_id($tail);
    $league = $id ? (s299_fb_leagues()['items'][$id] ?? null) : null;
    if (!$league && $id && s299_fb_leagues()['items']) {
        return null;
    }
    if ($league && $slug !== s299_slug($league['name'])) {
        return array($id, true, 'go' => s299_url($view, array($id, $league['name'])));
    }
    return $id ? array($id, true) : null;
}

function s299_rank_table(array $group, int $league, int $max = 0, bool $wide = true): string
{
    $rows = '';
    foreach ($group['rows'] as $i => $r) {
        if ($max && $i >= $max) {
            break;
        }
        $gd = (int) $r['gd'];
        $rows .= '<tr' . ($r['zone'][0] !== '' ? ' class="s299-zone-' . $r['zone'][0] . '"' : '') . '><td class="s299-rank-no">' . (int) $r['rk'] . '</td><th scope="row">' . s299_who($r['team']) . '</th><td>' . (int) $r['pl'] . '</td>'
            . ($wide ? '<td class="s299-stretched">' . (int) $r['w'] . '</td><td class="s299-stretched">' . (int) $r['d'] . '</td><td class="s299-stretched">' . (int) $r['l'] . '</td><td class="s299-stretched">' . (int) $r['gf'] . ':' . (int) $r['ga'] . '</td>' : '')
            . '<td>' . ($gd > 0 ? '+' : '') . $gd . '</td><td class="s299-rank-points">' . (int) $r['pts'] . '</td>' . ($wide ? '<td class="s299-stretched">' . s299_form_marks($r['form']) . '</td>' : '') . '</tr>';
    }
    return '<div class="s299-slider"><table class="s299-rank">' . ($group['name'] !== '' && preg_match('/^(?:Bảng|Hạng|Miền|Khu vực|Các đội) /u', $group['name']) ? '<caption>' . esc_html($group['name']) . '</caption>' : '') . '<thead><tr><th scope="col"><abbr title="Thứ hạng">#</abbr></th><th scope="col">Đội</th><th scope="col"><abbr title="Số trận">Tr</abbr></th>'
        . ($wide ? '<th scope="col" class="s299-stretched"><abbr title="Thắng">T</abbr></th><th scope="col" class="s299-stretched"><abbr title="Hoà">H</abbr></th><th scope="col" class="s299-stretched"><abbr title="Thua">B</abbr></th><th scope="col" class="s299-stretched">Bàn</th>' : '')
        . '<th scope="col"><abbr title="Hiệu số">HS</abbr></th><th scope="col">Điểm</th>' . ($wide ? '<th scope="col" class="s299-stretched">5 trận</th>' : '') . '</tr></thead><tbody>' . $rows . '</tbody></table></div>';
}

function s299_view_leagues(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $list = s299_fb_leagues();
    $lands = array();
    foreach ($list['items'] as $l) {
        $lands[$l['country']][] = $l;
    }
    uksort($lands, fn ($a, $b) => strnatcasecmp(remove_accents($a), remove_accents($b)));
    $link = fn ($l) => '<a href="' . esc_url($l['url'] ?: s299_url('standings', array($l['id'], $l['name']))) . '" data-find="' . esc_attr(remove_accents(mb_strtolower($l['name'] . ' ' . $l['country']))) . '">' . esc_html($l['name']) . '</a>';
    $top = '';
    foreach (s299_top_leagues() as $l) {
        $top .= '<a class="s299-comp-card" href="' . esc_url($l['url'] ?: s299_url('standings', array($l['id'], $l['name']))) . '">' . ($l['logo'] !== '' ? '<img src="' . esc_url($l['logo']) . '" alt="" width="40" height="40" loading="lazy" decoding="async">' : '') . '<b>' . esc_html($l['name']) . '</b><small>' . esc_html($l['country']) . '</small></a>';
    }
    $html = '';
    foreach ($lands as $land => $items) {
        $flag = $items[0]['flag'] !== '' ? s299_flag($items[0]['flag'], (string) $land) : '';
        $html .= '<details class="s299-land" data-group><summary>' . $flag . '<span>' . esc_html((string) $land) . '</span><small>' . count($items) . '</small></summary><div class="s299-land-list">' . implode('', array_map($link, $items)) . '</div></details>';
    }
    return array('html' => '<div class="s299-comp-cards">' . $top . '</div>' . s299_state($list, 'Nguồn chưa trả danh mục giải.') . '<div data-board><div class="s299-sieve"><label class="s299-sieve-find">' . s299_icon('search', 18) . '<span class="s299-sr">Tìm giải</span><input type="search" data-find-input placeholder="Tìm trong ' . count($list['items']) . ' giải" autocomplete="off"></label></div><div class="s299-lands">' . $html . '</div><p class="s299-matchboard-none" data-none hidden>Không có giải nào khớp.</p></div>', 'ttl' => 3600);
}

function s299_league_links(int $id, string $name, string $here): string
{
    $tabs = array();
    foreach (array('league' => 'Tổng quan', 'rounds' => 'Vòng đấu', 'standings' => 'Bảng xếp hạng', 'scorers' => 'Ghi bàn', 'stats' => 'Số liệu', 'form' => 'Phong độ') as $view => $label) {
        $tabs[] = array($label, s299_url($view, array($id, $name)), $view === $here);
    }
    return s299_tabs($tabs, 'Mục của ' . $name);
}

function s299_view_league(array $args, string $tail): ?array
{
    if ($tail === '' && empty($args['league'])) {
        $go = s299_url('leagues');
        return $go !== '' ? array('go' => $go) : s299_view_leagues($args, $tail);
    }
    $pick = s299_league_pick('league', $args, $tail);
    if (!$pick || isset($pick['go'])) {
        return $pick;
    }
    $id = $pick[0];
    $season = s299_fb_league($id);
    $table = s299_fb_table($id);
    $name = $table['items'] || !$season['items'] ? $table['league']['name'] : $season['league']['name'];
    $live = s299_event_pick($season['items'], 'live');
    $next = array_slice(s299_event_pick($season['items'], 'ns'), 0, 10);
    $done = array_reverse(array_slice(s299_event_pick($season['items'], 'ft'), -10));
    $n = s299_fb_totals($season['items']);
    $links = s299_league_links($id, $name, 'league');
    $year = s299_fb_season_name($id, $season['season']);
    $more = s299_url('standings', array($id, $name));
    $rank = $more !== '' ? s299_rank_table($table['items'][0] ?? array('rows' => array(), 'name' => ''), $id, 10, false) : implode('', array_map(fn ($group) => s299_rank_table($group, $id, 0, false), $table['items']));
    return array(
        'html' => $links . s299_state($season, '') . ($n['done'] ? s299_numbers(array(array('Mùa', preg_replace('/^20(?=\d\d\/)/', '', $year)), array('Trận đã đá', $n['done']), array('Bàn thắng', $n['goals']), array('Bàn mỗi trận', s299_number($n['goals'] / $n['done'], 2)))) : '') . s299_fb_open($season['items'])
            . '<div class="s299-two"><div>' . ($live ? s299_section('Đang đá', s299_by_day($live)) : '') . s299_section('Sắp tới', $next ? s299_by_day($next) : s299_none($season, 'Giải chưa có trận nào sắp diễn ra.'), s299_url('rounds', array($id, $name)), 'Từng vòng') . s299_section('Vừa xong', $done ? s299_by_day($done, true) : '') . '</div><div>'
            . s299_section('Bảng xếp hạng', $table['items'] ? $rank : s299_state($table, 'Giải này không có bảng xếp hạng.'), $more, 'Đầy đủ') . '</div></div>',
        'index' => (bool) ($season['items'] || $table['items']),
    ) + ($pick[1] ? array('title' => $name . ' ' . $year, 'lead' => 'Lịch đấu, kết quả và thứ hạng ' . $name . ' mùa ' . $year . '.', 'crumbs' => array(array(get_the_title(s299_view_page(s299_view_key('leagues') ?: s299_view_key('league'))), s299_url('leagues') ?: s299_url('league')))) : array());
}

function s299_view_stats(array $args, string $tail): ?array
{
    $pick = s299_league_pick('stats', $args, $tail);
    if (!$pick || isset($pick['go'])) {
        return $pick;
    }
    $teams = s299_fb_teams($pick[0]);
    $all = s299_fb_league($pick[0])['items'];
    $n = s299_fb_totals(s299_fb_counted($all));
    $left = count(s299_event_pick($all, 'ft')) - $n['done'];
    $name = $teams['league']['name'];
    $html = s299_league_tabs('stats', $pick[0]) . '<h2 class="s299-view-name">' . esc_html($name) . ' <small>mùa ' . esc_html(s299_fb_season_name($pick[0], $teams['season'])) . '</small></h2>';
    if (!$n['done']) {
        return array('html' => $html . s299_state($teams, 'Mùa này chưa có trận nào kết thúc để thống kê.'), 'index' => false);
    }
    $pct = fn ($v) => round(100 * $v / $n['done']) . '%';
    $html .= s299_state($teams, '') . s299_numbers(array(array('Trận đã chốt', $n['done']), array('Bàn mỗi trận', s299_number($n['goals'] / $n['done'], 2)), array('Trên 2,5 bàn', $pct($n['over'])), array('Hai đội cùng ghi', $pct($n['both']))))
        . s299_section('Kết quả chia theo sân', s299_meter(100 * $n['home'] / $n['done'], 'Chủ nhà thắng') . s299_meter(100 * $n['draw'] / $n['done'], 'Hoà') . s299_meter(100 * $n['away'] / $n['done'], 'Khách thắng'));
    $scores = array();
    foreach (array_slice($n['scores'], 0, 8, true) as $score => $k) {
        $scores[] = s299_meter(100 * $k / $n['done'], (string) $score, $k . ' trận');
    }
    $html .= s299_section('Tỷ số hay gặp', implode('', $scores)) . s299_section('Từng đội', s299_team_table($teams['items']));
    $html .= ($left ? '<p class="s299-notehint">Không tính ' . $left . ' trận play-off, chung kết hoặc xử thua.</p>' : '') . s299_fb_open($all);
    return array('html' => $html, 'ttl' => 900) + ($pick[1] ? array('title' => 'Thống kê ' . $name . ' ' . s299_fb_season_name($pick[0], $teams['season']), 'lead' => 'Bàn thắng, tỷ số hay gặp và số liệu từng đội sau ' . $n['done'] . ' trận.') : array());
}

function s299_team_table(array $teams, int $max = 0): string
{
    uasort($teams, fn ($a, $b) => $b['gf'] / max(1, $b['pl']) <=> $a['gf'] / max(1, $a['pl']));
    $rows = array();
    foreach ($max ? array_slice($teams, 0, $max) : $teams as $t) {
        $p = max(1, $t['pl']);
        $rows[] = array(s299_who($t['team']), (string) $t['pl'], s299_number($t['gf'] / $p, 2), s299_number($t['ga'] / $p, 2), (string) $t['clean'], round(100 * $t['over'] / $p) . '%', round(100 * $t['both'] / $p) . '%');
    }
    return s299_table(array('Đội', 'Trận', 'Ghi/trận', 'Thủng/trận', 'Sạch lưới', 'Trên 2,5', 'Cùng ghi'), $rows);
}

function s299_match_stats(array $m): string
{
    $html = '';
    foreach ($m['stats'] as $s) {
        $a = (float) str_replace('%', '', $s['home']);
        $b = (float) str_replace('%', '', $s['away']);
        $sum = $a + $b;
        $html .= '<div class="s299-faceoff"><b>' . esc_html($s['home']) . '</b><span>' . esc_html($s['name']) . '</span><b>' . esc_html($s['away']) . '</b><meter min="0" max="100" value="' . ($sum > 0 ? round(100 * $a / $sum) : 50) . '" aria-label="' . esc_attr($s['name'] . ': ' . $s['home'] . ' và ' . $s['away']) . '"></meter></div>';
    }
    return $html;
}

function s299_match_events(array $m): string
{
    $html = '';
    foreach ($m['events'] as $e) {
        $html .= '<li class="s299-beat s299-beat-' . $e['side'] . ' s299-beat-' . $e['kind'] . '"><time>' . esc_html($e['min']) . '</time><span><b>' . esc_html($e['player']) . '</b><small>' . esc_html($e['text'] . ($e['other'] !== '' ? ($e['kind'] === 'goal' ? ', kiến tạo ' : ', ') . $e['other'] : '')) . '</small></span></li>';
    }
    return $html === '' ? '' : '<ol class="s299-beats">' . $html . '</ol>';
}

function s299_match_lineups(array $m): string
{
    $html = '';
    foreach (array('home', 'away') as $side) {
        $set = $m['lineups'][$side] ?? null;
        if (!$set || !$set['xi']) {
            continue;
        }
        $list = fn (array $rows) => implode('', array_map(fn ($r) => '<li><i>' . esc_html((string) ($r['num'] ?? '')) . '</i>' . esc_html((string) ($r['name'] ?? '')) . ' <small>' . (array('G' => 'Thủ môn', 'D' => 'Hậu vệ', 'M' => 'Tiền vệ', 'F' => 'Tiền đạo')[$r['pos'] ?? ''] ?? '') . '</small></li>', $rows));
        $html .= '<div class="s299-squad"><h3>' . esc_html($m['event'][$side]['name']) . ' <small>' . esc_html($set['shape']) . '</small></h3>' . s299_pitch($set) . '<ol class="s299-squad-list">' . $list($set['xi']) . '</ol>' . ($set['subs'] ? '<details><summary>Dự bị (' . count($set['subs']) . ')</summary><ol class="s299-squad-list">' . $list($set['subs']) . '</ol></details>' : '') . ($set['coach'] !== '' ? '<p class="s299-squad-coach">Huấn luyện viên: ' . esc_html($set['coach']) . '</p>' : '') . '</div>';
    }
    return $html === '' ? '' : '<div class="s299-squads">' . $html . '</div>';
}

function s299_short_name(string $name): string
{
    $family = array('Nguyen', 'Tran', 'Le', 'Pham', 'Hoang', 'Huynh', 'Phan', 'Bui', 'Dinh', 'Doan', 'Luong', 'Truong', 'Duong', 'Trinh', 'Ngo');
    $words = explode(' ', trim($name));
    while (count($words) > 2 && in_array(end($words), $family, true) && !in_array($words[0], $family, true)) {
        array_pop($words);
    }
    return (string) end($words);
}

function s299_pitch(array $set): string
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
            $cells .= '<li><i>' . esc_html((string) ($r['num'] ?? '')) . '</i><span>' . esc_html(s299_short_name((string) $r['name'])) . '</span></li>';
        }
        $html .= '<ul>' . $cells . '</ul>';
    }
    return '<div class="s299-pitch" aria-hidden="true">' . $html . '</div>';
}

function s299_match_players(array $m, int $max = 12): string
{
    $set = array_filter($m['players'], fn ($p) => (float) $p['rating'] > 0);
    usort($set, fn ($a, $b) => (float) $b['rating'] <=> (float) $a['rating']);
    $rows = array();
    foreach (array_slice($set, 0, $max) as $p) {
        $photo = $p['photo'] !== '' ? '<img class="s299-face" src="' . esc_url($p['photo']) . '" alt="" width="32" height="32" loading="lazy" decoding="async">' : '';
        $rows[] = array('<span class="s299-athlete">' . $photo . '<span><b>' . esc_html($p['name']) . '</b><small>' . esc_html($m['event'][$p['side']]['name']) . '</small></span></span>', '<b>' . esc_html(s299_number($p['rating'], 1)) . '</b>', (string) (int) $p['mins'], (int) $p['goals'] . '/' . (int) $p['assists'], (int) $p['shots_on'] . '/' . (int) $p['shots'], (string) (int) $p['key_passes']);
    }
    return $rows ? s299_table(array('Cầu thủ', 'Điểm', 'Phút', 'Bàn/kiến tạo', 'Trúng đích/sút', 'Chuyền tạo cơ hội'), $rows) : '';
}

function s299_chance(array $percent, array $names): string
{
    $html = '';
    foreach (array('home', 'draw', 'away') as $i => $side) {
        $html .= '<li class="s299-probable-' . $side . '"><b>' . round($percent[$i]) . '%</b><span>' . esc_html($names[$i]) . '</span><meter min="0" max="100" value="' . round($percent[$i]) . '"></meter></li>';
    }
    return '<ul class="s299-probable">' . $html . '</ul>';
}

function s299_h2h_count(array $m): array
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

function s299_h2h_row(array $e): string
{
    $row = s299_ui_event($e);
    if (str_contains(wp_strip_all_tags($row), s299_time('d/m', (int) $e['ts']))) {
        return $row;
    }
    return '<div class="s299-h2h-one"><time class="s299-h2h-day" datetime="' . esc_attr(s299_time('Y-m-d', (int) $e['ts'])) . '">' . esc_html(s299_time('d/m/Y', (int) $e['ts'])) . '</time>' . $row . '</div>';
}

function s299_h2h(array $m, int $max = 8): string
{
    $n = s299_h2h_count($m);
    if (!$n['all']) {
        return '';
    }
    return '<div class="s299-h2h"><p class="s299-h2h-sum"><b>' . $n['home'] . '</b><span>' . esc_html($m['event']['home']['name']) . ' thắng</span><b>' . $n['draw'] . '</b><span>hoà</span><b>' . $n['away'] . '</b><span>' . esc_html($m['event']['away']['name']) . ' thắng</span></p><div class="s299-family-list">' . implode('', array_map('s299_h2h_row', array_slice(s299_event_pick($m['h2h'], 'ft'), 0, $max))) . '</div></div>';
}

function s299_match_form(array $m): string
{
    $html = '';
    foreach (array('home', 'away') as $side) {
        $rows = '';
        foreach (array_slice($m['form'][$side], 0, 5) as $f) {
            $rows .= '<li>' . esc_html($f['day'] !== '' ? s299_time('d/m', (int) strtotime($f['day'])) : '') . ' <b>' . esc_html($f['score']) . '</b> <small>' . ($f['home'] ? 'sân nhà' : 'sân khách') . '</small></li>';
        }
        $html .= $rows === '' ? '' : '<div><h3>' . esc_html($m['event'][$side]['name']) . '</h3>' . s299_form_marks(array_column(array_slice($m['form'][$side], 0, 5), 'res')) . '<ul class="s299-inputs-list">' . $rows . '</ul></div>';
    }
    return $html === '' ? '' : '<div class="s299-inputs-two">' . $html . '</div>';
}

function s299_match_head(array $m): string
{
    $e = $m['event'];
    $side = fn (array $t) => '<div class="s299-goals-team">' . s299_logo($t, 72) . '<h2>' . ($t['url'] !== '' ? '<a href="' . esc_url($t['url']) . '">' . esc_html($t['name']) . '</a>' : esc_html($t['name'])) . '</h2></div>';
    $meta = array_filter(array($e['round'], s299_time('H:i d/m/Y', $e['ts']), $e['venue'], $m['referee'] !== '' ? 'Trọng tài ' . $m['referee'] : ''));
    return '<div class="s299-goals s299-is-' . $e['state'] . '"><p class="s299-goals-league">' . ($e['league']['url'] !== '' ? '<a href="' . esc_url($e['league']['url']) . '">' . esc_html($e['league']['name']) . '</a>' : esc_html($e['league']['name'])) . '</p><div class="s299-goals-row">' . $side($e['home']) . '<div class="s299-goals-mid"><strong>' . esc_html($e['state'] === 'ns' ? s299_time('H:i', $e['ts']) : s299_event_score($e)) . '</strong><span>' . esc_html($e['state'] === 'ns' ? s299_day_label(s299_time('Y-m-d', $e['ts'])) : $e['label']) . '</span>' . ($e['note'] !== '' ? '<small>' . esc_html($e['note']) . '</small>' : '') . '</div>' . $side($e['away']) . '</div><p class="s299-goals-meta">' . esc_html(implode(' · ', $meta)) . '</p></div>';
}

function s299_view_lineups(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $list = s299_focus(8, 'now');
    $html = '';
    foreach ($list['items'] as $m) {
        $body = s299_match_lineups($m);
        $html .= $body === '' ? '' : '<section class="s299-focus">' . s299_ui_event($m['event']) . $body . '</section>';
    }
    $next = s299_fb_hot(10);
    return array('html' => ($html !== '' ? s299_stamp($list) . $html : s299_gap('Chưa có đội hình nào được công bố', 'Nguồn nhận danh sách ra sân khoảng một giờ trước trận, và không phải giải nào cũng có. Dưới đây là các trận sắp tới.')) . s299_section('Chờ công bố', $next['items'] ? s299_by_day($next['items']) : ''), 'ttl' => 120);
}
