<?php
defined('ABSPATH') || exit;

function s136_view_live(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $live = s136_fb_live();
    $next = s136_fb_hot(1000);
    $next = s136_list(array_slice(s136_event_pick($next['items'], 'ns'), 0, 24), $next);
    $html = s136_live('live', s136_stamp($live) . ($live['items'] ? s136_board($live, '') : s136_state($live, 'Lúc này không có trận nào đang đá. Các trận gần giờ bóng lăn nhất ở ngay bên dưới.')));
    return array('html' => $html . s136_section('Sắp bóng lăn', $next['items'] ? s136_by_day($next['items']) : s136_state($next, 'Nguồn chưa có trận sắp diễn ra.'), s136_url('fixtures')), 'ttl' => 30);
}

function s136_view_fixtures(array $args, string $tail): ?array
{
    $day = s136_day_tail($tail, -1, 13);
    if ($day === '') {
        return null;
    }
    $day = $tail === '' && !empty($args['offset']) ? s136_day((int) $args['offset']) : $day;
    $list = s136_fb_day($day);
    $key = s136_view_key('fixtures');
    $label = s136_day_label($day);
    return array(
        'html' => s136_day_nav($key, $day, -1, 7) . s136_live('day', s136_stamp($list) . s136_board($list, 'Nguồn chưa xếp trận nào cho ' . $label . '.'), $day === s136_day(), $day),
        'index' => (bool) $list['items'], 'ttl' => $day === s136_day() ? 45 : 600,
    ) + ($tail !== '' ? array('title' => 'Lịch bóng đá ' . s136_weekday($day) . ' ' . s136_time('d/m/Y', s136_day_ts($day)), 'lead' => count($list['items']) . ' trận theo giờ Việt Nam.') : array());
}

function s136_top_leagues(): array
{
    $all = s136_fb_leagues()['items'];
    $out = array();
    foreach (S136_SITE['top_leagues'] as $id) {
        if (isset($all[$id])) {
            $out[$id] = $all[$id];
        }
    }
    return $out;
}

function s136_league_tabs(string $view, int $here): string
{
    $tabs = array();
    foreach (s136_top_leagues() as $id => $l) {
        $tabs[] = array($l['name'], s136_url($view, array($id, $l['name'])), $id === $here);
    }
    return s136_tabs($tabs, 'Chọn giải');
}

function s136_league_pick(string $view, array $args, string $tail): ?array
{
    if (!empty($args['league'])) {
        return $tail === '' ? array((int) $args['league'], false) : null;
    }
    if ($tail === '') {
        return array((int) S136_SITE['top_leagues'][0], false);
    }
    [$id, $slug] = s136_tail_id($tail);
    $league = $id ? (s136_fb_leagues()['items'][$id] ?? null) : null;
    if (!$league && $id && s136_fb_leagues()['items']) {
        return null;
    }
    if ($league && $slug !== s136_slug($league['name'])) {
        return array($id, true, 'go' => s136_url($view, array($id, $league['name'])));
    }
    return $id ? array($id, true) : null;
}

function s136_rank_table(array $group, int $league, int $max = 0, bool $wide = true): string
{
    $rows = '';
    foreach ($group['rows'] as $i => $r) {
        if ($max && $i >= $max) {
            break;
        }
        $gd = (int) $r['gd'];
        $rows .= '<tr' . ($r['zone'][0] !== '' ? ' class="s136-zone-' . $r['zone'][0] . '"' : '') . '><td class="s136-rank-no">' . (int) $r['rk'] . '</td><th scope="row">' . s136_who($r['team']) . '</th><td>' . (int) $r['pl'] . '</td>'
            . ($wide ? '<td class="s136-stretched">' . (int) $r['w'] . '</td><td class="s136-stretched">' . (int) $r['d'] . '</td><td class="s136-stretched">' . (int) $r['l'] . '</td><td class="s136-stretched">' . (int) $r['gf'] . ':' . (int) $r['ga'] . '</td>' : '')
            . '<td>' . ($gd > 0 ? '+' : '') . $gd . '</td><td class="s136-rank-points">' . (int) $r['pts'] . '</td>' . ($wide ? '<td class="s136-stretched">' . s136_form_marks($r['form']) . '</td>' : '') . '</tr>';
    }
    return '<div class="s136-swipe"><table class="s136-rank">' . ($group['name'] !== '' && preg_match('/^Bảng /u', $group['name']) ? '<caption>' . esc_html($group['name']) . '</caption>' : '') . '<thead><tr><th scope="col"><abbr title="Thứ hạng">#</abbr></th><th scope="col">Đội</th><th scope="col"><abbr title="Số trận">Tr</abbr></th>'
        . ($wide ? '<th scope="col" class="s136-stretched"><abbr title="Thắng">T</abbr></th><th scope="col" class="s136-stretched"><abbr title="Hoà">H</abbr></th><th scope="col" class="s136-stretched"><abbr title="Thua">B</abbr></th><th scope="col" class="s136-stretched">Bàn</th>' : '')
        . '<th scope="col"><abbr title="Hiệu số">HS</abbr></th><th scope="col">Điểm</th>' . ($wide ? '<th scope="col" class="s136-stretched">5 trận</th>' : '') . '</tr></thead><tbody>' . $rows . '</tbody></table></div>';
}

function s136_rank_keys(array $group): string
{
    $keys = array();
    foreach ($group['rows'] as $r) {
        if ($r['zone'][0] !== '') {
            $keys[$r['zone'][1]] = $r['zone'][0];
        }
    }
    $html = '';
    foreach ($keys as $name => $kind) {
        $html .= '<li class="s136-key-' . $kind . '">' . esc_html((string) $name) . '</li>';
    }
    return $html === '' ? '' : '<ul class="s136-keys">' . $html . '</ul>';
}

function s136_rank_all(array $table): string
{
    $html = '';
    foreach ($table['items'] as $group) {
        $html .= '<div class="s136-rank-box">' . s136_rank_table($group, (int) $table['league']['id']) . '</div>';
    }
    return $html === '' ? s136_state($table, 'Giải này chưa có bảng xếp hạng ở mùa hiện tại.') : s136_state($table, '') . (count($table['items']) > 1 ? '<div class="s136-rank-many">' . $html . '</div>' : $html) . s136_rank_keys($table['items'][0]);
}

function s136_view_standings(array $args, string $tail): ?array
{
    $pick = s136_league_pick('standings', $args, $tail);
    if (!$pick || isset($pick['go'])) {
        return $pick;
    }
    $table = s136_fb_table($pick[0]);
    $season = $table['season'] ? s136_fb_season_name($pick[0], $table['season']) : '';
    return array(
        'html' => (empty($args['league']) ? s136_league_tabs('standings', $pick[0]) : '') . '<h2 class="s136-view-name">' . esc_html($table['league']['name']) . ($season !== '' ? ' <small>mùa ' . esc_html($season) . '</small>' : '') . '</h2>' . s136_stamp($table) . s136_rank_all($table),
        'index' => (bool) $table['items'],
    ) + ($pick[1] ? array('title' => 'Bảng xếp hạng ' . $table['league']['name'] . ($season !== '' ? ' ' . $season : ''), 'lead' => 'Thứ hạng, hiệu số và phong độ năm trận gần nhất của ' . $table['league']['name'] . '.') : array());
}

function s136_view_leagues(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $list = s136_fb_leagues();
    $lands = array();
    foreach ($list['items'] as $l) {
        $lands[$l['country']][] = $l;
    }
    uksort($lands, fn ($a, $b) => strnatcasecmp(remove_accents($a), remove_accents($b)));
    $link = fn ($l) => '<a href="' . esc_url($l['url'] ?: s136_url('standings', array($l['id'], $l['name']))) . '" data-find="' . esc_attr(remove_accents(mb_strtolower($l['name'] . ' ' . $l['country']))) . '">' . esc_html($l['name']) . '</a>';
    $top = '';
    foreach (s136_top_leagues() as $l) {
        $top .= '<a class="s136-series-card" href="' . esc_url($l['url'] ?: s136_url('standings', array($l['id'], $l['name']))) . '">' . ($l['logo'] !== '' ? '<img src="' . esc_url($l['logo']) . '" alt="" width="40" height="40" loading="lazy" decoding="async">' : '') . '<b>' . esc_html($l['name']) . '</b><small>' . esc_html($l['country']) . '</small></a>';
    }
    $html = '';
    foreach ($lands as $land => $items) {
        $flag = $items[0]['flag'] !== '' ? s136_flag($items[0]['flag'], (string) $land) : '';
        $html .= '<details class="s136-land" data-group><summary>' . $flag . '<span>' . esc_html((string) $land) . '</span><small>' . count($items) . '</small></summary><div class="s136-land-list">' . implode('', array_map($link, $items)) . '</div></details>';
    }
    return array('html' => '<div class="s136-series-cards">' . $top . '</div>' . s136_state($list, 'Nguồn chưa trả danh mục giải.') . '<div data-board><div class="s136-narrow"><label class="s136-narrow-find">' . s136_icon('search', 18) . '<span class="s136-sr">Tìm giải</span><input type="search" data-find-input placeholder="Tìm trong ' . count($list['items']) . ' giải" autocomplete="off"></label></div><div class="s136-lands">' . $html . '</div><p class="s136-scoreboard-none" data-none hidden>Không có giải nào khớp.</p></div>', 'ttl' => 3600);
}

function s136_league_links(int $id, string $name, string $here): string
{
    $tabs = array();
    foreach (array('league' => 'Tổng quan', 'rounds' => 'Vòng đấu', 'standings' => 'Bảng xếp hạng', 'scorers' => 'Ghi bàn', 'stats' => 'Số liệu', 'form' => 'Phong độ') as $view => $label) {
        $tabs[] = array($label, s136_url($view, array($id, $name)), $view === $here);
    }
    return s136_tabs($tabs, 'Mục của ' . $name);
}

function s136_view_league(array $args, string $tail): ?array
{
    if ($tail === '' && empty($args['league'])) {
        $go = s136_url('leagues');
        return $go !== '' ? array('go' => $go) : s136_view_leagues($args, $tail);
    }
    $pick = s136_league_pick('league', $args, $tail);
    if (!$pick || isset($pick['go'])) {
        return $pick;
    }
    $id = $pick[0];
    $season = s136_fb_league($id);
    $table = s136_fb_table($id);
    $name = $table['items'] || !$season['items'] ? $table['league']['name'] : $season['league']['name'];
    $live = s136_event_pick($season['items'], 'live');
    $next = array_slice(s136_event_pick($season['items'], 'ns'), 0, 10);
    $done = array_reverse(array_slice(s136_event_pick($season['items'], 'ft'), -10));
    $n = s136_fb_totals($season['items']);
    $links = s136_league_links($id, $name, 'league');
    $year = s136_fb_season_name($id, $season['season']);
    $more = s136_url('standings', array($id, $name));
    $rank = $more !== '' ? s136_rank_table($table['items'][0] ?? array('rows' => array(), 'name' => ''), $id, 10, false) : implode('', array_map(fn ($group) => s136_rank_table($group, $id, 0, false), $table['items']));
    return array(
        'html' => $links . s136_state($season, '') . ($n['done'] ? s136_numbers(array(array('Mùa', preg_replace('/^20(?=\d\d\/)/', '', $year)), array('Trận đã đá', $n['done']), array('Bàn thắng', $n['goals']), array('Bàn mỗi trận', s136_number($n['goals'] / $n['done'], 2)))) : '') . s136_fb_open($season['items'])
            . '<div class="s136-two"><div>' . ($live ? s136_section('Đang đá', s136_by_day($live)) : '') . s136_section('Sắp tới', $next ? s136_by_day($next) : s136_none($season, 'Giải chưa có trận nào sắp diễn ra.'), s136_url('rounds', array($id, $name)), 'Từng vòng') . s136_section('Vừa xong', $done ? s136_by_day($done, true) : '') . '</div><div>'
            . s136_section('Bảng xếp hạng', $table['items'] ? $rank : s136_state($table, 'Giải này không có bảng xếp hạng.'), $more, 'Đầy đủ') . '</div></div>',
        'index' => (bool) ($season['items'] || $table['items']),
    ) + ($pick[1] ? array('title' => $name . ' ' . $year, 'lead' => 'Lịch đấu, kết quả và thứ hạng ' . $name . ' mùa ' . $year . '.', 'crumbs' => array(array(get_the_title(s136_view_page(s136_view_key('leagues') ?: s136_view_key('league'))), s136_url('leagues') ?: s136_url('league')))) : array());
}

function s136_view_form(array $args, string $tail): ?array
{
    $pick = s136_league_pick('form', $args, $tail);
    if (!$pick || isset($pick['go'])) {
        return $pick;
    }
    $teams = s136_fb_teams($pick[0]);
    $name = $teams['league']['name'];
    return array('html' => s136_league_tabs('form', $pick[0]) . '<h2 class="s136-view-name">' . esc_html($name) . '</h2>' . ($teams['items'] ? s136_form_table($teams['items']) . s136_fb_open(s136_fb_league($pick[0])['items']) : s136_state($teams, 'Giải chưa có trận nào kết thúc.')), 'index' => (bool) $teams['items'], 'ttl' => 900)
        + ($pick[1] ? array('title' => 'Phong độ các đội ' . $name, 'lead' => 'Sáu trận gần nhất, điểm giành được và thành tích sân nhà, sân khách.') : array());
}

function s136_form_rows(array $teams, int $last = 6): array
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

function s136_form_table(array $teams, int $max = 0): string
{
    $rows = array();
    $set = s136_form_rows($teams);
    foreach ($max ? array_slice($set, 0, $max) : $set as $t) {
        $rows[] = array(s136_who($t['team']), s136_form_marks($t['marks']), '<b>' . $t['points'] . '</b>/' . 3 * $t['games'], implode('-', $t['home']), implode('-', $t['away']));
    }
    return s136_table(array('Đội', '6 trận gần nhất', 'Điểm', 'Sân nhà', 'Sân khách'), $rows, 's136-blank-table', 'Sân nhà, sân khách: thắng-hoà-thua cả mùa');
}

function s136_match_stats(array $m): string
{
    $html = '';
    foreach ($m['stats'] as $s) {
        $a = (float) str_replace('%', '', $s['home']);
        $b = (float) str_replace('%', '', $s['away']);
        $sum = $a + $b;
        $html .= '<div class="s136-clash"><b>' . esc_html($s['home']) . '</b><span>' . esc_html($s['name']) . '</span><b>' . esc_html($s['away']) . '</b><meter min="0" max="100" value="' . ($sum > 0 ? round(100 * $a / $sum) : 50) . '" aria-label="' . esc_attr($s['name'] . ': ' . $s['home'] . ' và ' . $s['away']) . '"></meter></div>';
    }
    return $html;
}

function s136_match_events(array $m): string
{
    $html = '';
    foreach ($m['events'] as $e) {
        $html .= '<li class="s136-beat s136-beat-' . $e['side'] . ' s136-beat-' . $e['kind'] . '"><time>' . esc_html($e['min']) . '</time><span><b>' . esc_html($e['player']) . '</b><small>' . esc_html($e['text'] . ($e['other'] !== '' ? ($e['kind'] === 'goal' ? ', kiến tạo ' : ', ') . $e['other'] : '')) . '</small></span></li>';
    }
    return $html === '' ? '' : '<ol class="s136-beats">' . $html . '</ol>';
}

function s136_match_lineups(array $m): string
{
    $html = '';
    foreach (array('home', 'away') as $side) {
        $set = $m['lineups'][$side] ?? null;
        if (!$set || !$set['xi']) {
            continue;
        }
        $list = fn (array $rows) => implode('', array_map(fn ($r) => '<li><i>' . esc_html((string) ($r['num'] ?? '')) . '</i>' . esc_html((string) ($r['name'] ?? '')) . ' <small>' . esc_html((string) ($r['pos'] ?? '')) . '</small></li>', $rows));
        $html .= '<div class="s136-squad"><h3>' . esc_html($m['event'][$side]['name']) . ' <small>' . esc_html($set['shape']) . '</small></h3>' . s136_pitch($set) . '<ol class="s136-squad-list">' . $list($set['xi']) . '</ol>' . ($set['subs'] ? '<details><summary>Dự bị (' . count($set['subs']) . ')</summary><ol class="s136-squad-list">' . $list($set['subs']) . '</ol></details>' : '') . ($set['coach'] !== '' ? '<p class="s136-squad-coach">Huấn luyện viên: ' . esc_html($set['coach']) . '</p>' : '') . '</div>';
    }
    return $html === '' ? '' : '<div class="s136-squads">' . $html . '</div>';
}

function s136_short_name(string $name): string
{
    $family = array('Nguyen', 'Tran', 'Le', 'Pham', 'Hoang', 'Huynh', 'Phan', 'Bui', 'Dinh', 'Doan', 'Luong', 'Truong', 'Duong', 'Trinh', 'Ngo');
    $words = explode(' ', trim($name));
    while (count($words) > 2 && in_array(end($words), $family, true) && !in_array($words[0], $family, true)) {
        array_pop($words);
    }
    return (string) end($words);
}

function s136_pitch(array $set): string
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
            $cells .= '<li><i>' . esc_html((string) ($r['num'] ?? '')) . '</i><span>' . esc_html(s136_short_name((string) $r['name'])) . '</span></li>';
        }
        $html .= '<ul>' . $cells . '</ul>';
    }
    return '<div class="s136-pitch" aria-hidden="true">' . $html . '</div>';
}

function s136_match_players(array $m, int $max = 12): string
{
    $set = array_filter($m['players'], fn ($p) => (float) $p['rating'] > 0);
    usort($set, fn ($a, $b) => (float) $b['rating'] <=> (float) $a['rating']);
    $rows = array();
    foreach (array_slice($set, 0, $max) as $p) {
        $photo = $p['photo'] !== '' ? '<img class="s136-face" src="' . esc_url($p['photo']) . '" alt="" width="32" height="32" loading="lazy" decoding="async">' : '';
        $rows[] = array('<span class="s136-footballer">' . $photo . '<span><b>' . esc_html($p['name']) . '</b><small>' . esc_html($m['event'][$p['side']]['name']) . '</small></span></span>', '<b>' . esc_html(s136_number($p['rating'], 1)) . '</b>', (string) (int) $p['mins'], (int) $p['goals'] . '/' . (int) $p['assists'], (int) $p['shots_on'] . '/' . (int) $p['shots'], (string) (int) $p['key_passes']);
    }
    return $rows ? s136_table(array('Cầu thủ', 'Điểm', 'Phút', 'Bàn/kiến tạo', 'Trúng đích/sút', 'Chuyền tạo cơ hội'), $rows) : '';
}

function s136_h2h_count(array $m): array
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

function s136_h2h_row(array $e): string
{
    $row = s136_ui_event($e);
    if (str_contains(wp_strip_all_tags($row), s136_time('d/m', (int) $e['ts']))) {
        return $row;
    }
    return '<div class="s136-h2h-one"><time class="s136-h2h-day" datetime="' . esc_attr(s136_time('Y-m-d', (int) $e['ts'])) . '">' . esc_html(s136_time('d/m/Y', (int) $e['ts'])) . '</time>' . $row . '</div>';
}

function s136_h2h(array $m, int $max = 8): string
{
    $n = s136_h2h_count($m);
    if (!$n['all']) {
        return '';
    }
    return '<div class="s136-h2h"><p class="s136-h2h-sum"><b>' . $n['home'] . '</b><span>' . esc_html($m['event']['home']['name']) . ' thắng</span><b>' . $n['draw'] . '</b><span>hoà</span><b>' . $n['away'] . '</b><span>' . esc_html($m['event']['away']['name']) . ' thắng</span></p><div class="s136-pool-list">' . implode('', array_map('s136_h2h_row', array_slice(s136_event_pick($m['h2h'], 'ft'), 0, $max))) . '</div></div>';
}

function s136_match_form(array $m): string
{
    $html = '';
    foreach (array('home', 'away') as $side) {
        $rows = '';
        foreach (array_slice($m['form'][$side], 0, 5) as $f) {
            $rows .= '<li>' . esc_html($f['day'] !== '' ? s136_time('d/m', (int) strtotime($f['day'])) : '') . ' <b>' . esc_html($f['score']) . '</b> <small>' . ($f['home'] ? 'sân nhà' : 'sân khách') . '</small></li>';
        }
        $html .= $rows === '' ? '' : '<div><h3>' . esc_html($m['event'][$side]['name']) . '</h3>' . s136_form_marks(array_column(array_slice($m['form'][$side], 0, 5), 'res')) . '<ul class="s136-blank-list">' . $rows . '</ul></div>';
    }
    return $html === '' ? '' : '<div class="s136-blank-two">' . $html . '</div>';
}

function s136_match_head(array $m): string
{
    $e = $m['event'];
    $side = fn (array $t) => '<div class="s136-scoreline-team">' . s136_logo($t, 72) . '<h2>' . ($t['url'] !== '' ? '<a href="' . esc_url($t['url']) . '">' . esc_html($t['name']) . '</a>' : esc_html($t['name'])) . '</h2></div>';
    $meta = array_filter(array($e['round'], s136_time('H:i d/m/Y', $e['ts']), $e['venue'], $m['referee'] !== '' ? 'Trọng tài ' . $m['referee'] : ''));
    return '<div class="s136-scoreline s136-is-' . $e['state'] . '"><p class="s136-scoreline-league">' . ($e['league']['url'] !== '' ? '<a href="' . esc_url($e['league']['url']) . '">' . esc_html($e['league']['name']) . '</a>' : esc_html($e['league']['name'])) . '</p><div class="s136-scoreline-row">' . $side($e['home']) . '<div class="s136-scoreline-mid"><strong>' . esc_html($e['state'] === 'ns' ? s136_time('H:i', $e['ts']) : s136_event_score($e)) . '</strong><span>' . esc_html($e['state'] === 'ns' ? s136_day_label(s136_time('Y-m-d', $e['ts'])) : $e['label']) . '</span>' . ($e['note'] !== '' ? '<small>' . esc_html($e['note']) . '</small>' : '') . '</div>' . $side($e['away']) . '</div><p class="s136-scoreline-meta">' . esc_html(implode(' · ', $meta)) . '</p></div>';
}

function s136_view_match(array $args, string $tail): ?array
{
    if ($tail === '') {
        $list = s136_url('live') ?: s136_url('fixtures');
        return $list ? array('go' => $list) : null;
    }
    if (!preg_match('/^(\d{1,6})-(\d{1,10})(?:-([a-z0-9-]*))?$/D', $tail, $x)) {
        return null;
    }
    $m = s136_fb_match_or_plan((int) $x[1], (int) $x[2]);
    if (!$m['event']) {
        return $m['state'] === 'missing' ? null : array('title' => 'Trận đấu') + s136_problem($m, 'Nguồn chưa có dữ liệu trận này.');
    }
    $e = $m['event'];
    if ($e['url'] !== '' && basename(untrailingslashit($e['url'])) !== $tail) {
        return array('go' => $e['url']);
    }
    foreach ($e['state'] === 'unk' ? s136_fb_league((int) $x[1])['items'] : array() as $row) {
        if ((string) $row['id'] === (string) $e['id'] && $row['state'] === 'ft') {
            $e = $m['event'] = $row;
        }
    }
    $vs = $e['home']['name'] . ' vs ' . $e['away']['name'];
    $events = s136_match_events($m);
    $stats = s136_match_stats($m);
    $chance = $m['odds'] ? array_map(fn ($o) => 100 / $o / array_sum(array_map(fn ($q) => 1 / $q, $m['odds'])), $m['odds']) : $m['percent'];
    $side = ($chance ? s136_section('Xác suất trước trận', s136_chance($chance, array($e['home']['name'], 'Hoà', $e['away']['name'])) . '<p class="s136-pointer">' . ($m['odds'] ? 'Quy đổi từ giá 1X2 của nguồn, đã bỏ phần lợi nhuận nhà cung cấp.' : 'Theo mô hình của nguồn dữ liệu.') . '</p>') : '') . s136_section('Phong độ gần đây', s136_match_form($m));
    $none = $events === '' && $stats === '' ? s136_gap($e['state'] === 'ns' ? 'Trận chưa bắt đầu' : 'Chưa có diễn biến', $e['state'] === 'ns' ? 'Đội hình thường có khoảng một giờ trước trận. Diễn biến và số liệu xuất hiện khi bóng lăn.' : 'Nguồn không cung cấp diễn biến chi tiết cho trận này.') : '';
    $zone = in_array($e['state'], array('live', 'ns'), true) && $e['ts'] < time() + 2 * HOUR_IN_SECONDS;
    $schema = array('@type' => 'SportsEvent', 'name' => $vs, 'startDate' => s136_time('c', $e['ts']), 'url' => $e['url'], 'sport' => 'Football', 'eventStatus' => 'https://schema.org/' . ($e['label'] === 'Hoãn' ? 'EventPostponed' : ($e['state'] === 'off' ? 'EventCancelled' : 'EventScheduled')), 'homeTeam' => array('@type' => 'SportsTeam', 'name' => $e['home']['name']), 'awayTeam' => array('@type' => 'SportsTeam', 'name' => $e['away']['name']));
    if ($e['venue'] !== '') {
        $schema['location'] = array('@type' => 'Place', 'name' => $e['venue']);
    }
    return array(
        'title' => $vs . ', ' . s136_time('d/m/Y', $e['ts']), 'lead' => '', 'desc' => s136_event_words($e) . '. Diễn biến, đội hình, số liệu và lịch sử đối đầu.',
        'html' => s136_live('match', s136_match_head($m) . s136_stamp($m) . s136_state($m, '') . ($events . $stats !== '' ? s136_fb_stop($m) : '') . $none . '<div class="s136-two"><div>' . s136_section('Diễn biến', $events) . s136_section('Số liệu trận đấu', $stats) . s136_section('Đội hình', s136_match_lineups($m)) . s136_section('Điểm cầu thủ', s136_match_players($m)) . '</div><div>' . $side . s136_section('Lịch sử đối đầu', s136_h2h($m)) . '</div></div>', $zone),
        'crumbs' => array_values(array_filter(array(array($e['league']['name'], $e['league']['url'])), fn ($c) => $c[1] !== '')),
        'ttl' => $e['state'] === 'live' ? 30 : 600, 'schema' => array($schema),
    );
}

function s136_view_team(array $args, string $tail): ?array
{
    if (!preg_match('/^(\d{1,6})-(\d{1,7})(?:-([a-z0-9-]*))?$/D', $tail, $x)) {
        $list = $tail === '' ? s136_url('standings') : '';
        return $list ? array('go' => $list) : null;
    }
    $teams = s136_fb_teams((int) $x[1]);
    $id = (int) $x[2];
    $mine = array_values(array_filter($teams['state'] === 'error' ? array() : s136_fb_league((int) $x[1])['items'], fn ($e) => $e['home']['id'] === $id || $e['away']['id'] === $id));
    if (!$mine) {
        $name = 'Đội bóng số ' . $id;
        foreach (array_merge(s136_fb_day(s136_day())['items'], s136_fb_hot(1000)['items']) as $e) {
            $name = $e['home']['id'] === $id ? $e['home']['name'] : ($e['away']['id'] === $id ? $e['away']['name'] : $name);
        }
        return $teams['state'] !== 'ok' && $teams['state'] !== 'stale' ? array('title' => $name) + s136_problem($teams, 'Nguồn chưa có lịch mùa này của giải, nên trang đội chưa có số liệu.') : null;
    }
    $team = $mine[0]['home']['id'] === $id ? $mine[0]['home'] : $mine[0]['away'];
    if (basename(untrailingslashit($team['url'])) !== $tail) {
        return array('go' => $team['url']);
    }
    $t = $teams['items'][$id] ?? null;
    $league = $teams['league'];
    $year = s136_fb_season_name((int) $x[1], $teams['season']);
    $next = array_slice(s136_event_pick($mine, 'ns'), 0, 6);
    $done = array_reverse(array_slice(s136_event_pick($mine, 'ft'), -10));
    $head = '<div class="s136-crew-head">' . s136_logo($team, 84) . '<div><h2>' . esc_html($team['name']) . '</h2><p>' . ($league['url'] !== '' ? '<a href="' . esc_url($league['url']) . '">' . esc_html($league['name']) . '</a>' : esc_html($league['name'])) . ' ' . esc_html($year) . '</p>' . ($t ? s136_form_marks(array_column(array_slice($t['form'], -6), 'r')) : '') . '</div></div>';
    $p = $t ? max(1, $t['pl']) : 1;
    $num = $t ? s136_numbers(array(array('Trận', $t['pl']), array('Ghi mỗi trận', s136_number($t['gf'] / $p, 2)), array('Thủng mỗi trận', s136_number($t['ga'] / $p, 2)), array('Giữ sạch lưới', $t['clean']))) . s136_table(array('Sân', 'Thắng', 'Hoà', 'Thua'), array(array('Nhà', ...array_map('strval', $t['home'])), array('Khách', ...array_map('strval', $t['away'])))) : '';
    return array(
        'title' => $team['name'] . ' mùa ' . $year, 'lead' => '', 'desc' => 'Lịch đấu, kết quả, phong độ và số liệu của ' . $team['name'] . ' ở ' . $league['name'] . ' ' . $year . '.',
        'html' => $head . $num . s136_fb_open($mine) . '<div class="s136-two s136-two-team"><div>' . s136_section('Trận sắp tới', $next ? s136_by_day($next) : s136_gap('Chưa có lịch mới', 'Giải chưa xếp trận tiếp theo của đội.')) . '</div><div>' . s136_section('Kết quả gần nhất', $done ? s136_by_day($done, true) : '') . '</div></div>',
        'crumbs' => array_values(array_filter(array(array($league['name'], $league['url'])), fn ($c) => $c[1] !== '')), 'ttl' => 900,
    );
}

function s136_focus(int $max, string $state = 'ns'): array
{
    $list = $state === 'ns' ? s136_fb_hot(1000) : s136_fb_day(s136_day());
    $items = array_values(array_filter($list['items'], fn ($e) => $state === 'ns' ? $e['state'] === 'ns' && $e['ts'] < s136_day_ts(s136_day(8)) : in_array($e['state'], array('live', 'ft'), true)));
    $top = array_flip(S136_SITE['top_leagues']);
    usort($items, fn ($a, $b) => array(isset($top[$a['league']['id']]) ? 0 : 1, -$a['hot'], $a['ts']) <=> array(isset($top[$b['league']['id']]) ? 0 : 1, -$b['hot'], $b['ts']));
    $items = array_slice($items, 0, $max);
    S136_Feed::many(array_map(fn ($e) => 'football/match/' . $e['league']['id'] . '/' . $e['id'] . '.json', $items));
    $out = array();
    foreach ($items as $e) {
        $m = s136_fb_match((int) $e['league']['id'], (int) $e['id']);
        S136_Feed::drop('football/match/' . $e['league']['id'] . '/' . $e['id'] . '.json');
        if ($m['event']) {
            $out[] = $m;
        }
    }
    return s136_list($out, $list);
}

function s136_view_lineups(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $list = s136_focus(8, 'now');
    $html = '';
    foreach ($list['items'] as $m) {
        $body = s136_match_lineups($m);
        $html .= $body === '' ? '' : '<section class="s136-focus">' . s136_ui_event($m['event']) . $body . '</section>';
    }
    $next = s136_fb_hot(10);
    return array('html' => ($html !== '' ? s136_stamp($list) . $html : s136_gap('Chưa có đội hình nào được công bố', 'Nguồn nhận danh sách ra sân khoảng một giờ trước trận, và không phải giải nào cũng có. Dưới đây là các trận sắp tới.')) . s136_section('Chờ công bố', $next['items'] ? s136_by_day($next['items']) : ''), 'ttl' => 120);
}

function s136_view_predict(array $args, string $tail): ?array
{
    $day = s136_day_tail($tail, 0, 4);
    if ($day === '') {
        return null;
    }
    $list = s136_fb_chances($day);
    $items = array_slice($list['items'], 0, 30);
    return array(
        'html' => s136_day_nav(s136_view_key('predict'), $day, 0, 4) . s136_stamp($list) . ($items ? '<p class="s136-pointer">Phần trăm được quy đổi từ giá 1X2 và giá tỷ số chính xác của nguồn, đã bỏ phần lợi nhuận. Đây là xác suất, không phải lời khuyên đặt cược.</p><div class="s136-tips">' . implode('', array_map('s136_chance_card', $items)) . '</div>' : s136_none($list, 'Nguồn chưa có giá cho ngày này.')),
        'index' => (bool) $items, 'ttl' => 600,
    ) + ($tail !== '' ? array('title' => 'Dự đoán bóng đá ' . s136_weekday($day) . ' ' . s136_time('d/m/Y', s136_day_ts($day)), 'lead' => 'Xác suất thắng, hoà, thua và tỷ số dễ xảy ra.') : array());
}
