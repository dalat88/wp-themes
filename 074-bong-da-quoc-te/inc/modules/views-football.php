<?php
defined('ABSPATH') || exit;

function s145_view_live(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $live = s145_fb_live();
    $next = s145_fb_hot(1000);
    $next = s145_list(array_slice(s145_event_pick($next['items'], 'ns'), 0, 24), $next);
    $html = s145_live('live', s145_stamp($live) . ($live['items'] ? s145_board($live, '') : s145_state($live, 'Lúc này không có trận nào đang đá. Các trận gần giờ bóng lăn nhất ở ngay bên dưới.')));
    return array('html' => $html . s145_section('Sắp bóng lăn', $next['items'] ? s145_by_day($next['items']) : s145_state($next, 'Nguồn chưa có trận sắp diễn ra.'), s145_url('fixtures')), 'ttl' => 30);
}

function s145_view_fixtures(array $args, string $tail): ?array
{
    $day = s145_day_tail($tail, -1, 13);
    if ($day === '') {
        return null;
    }
    $day = $tail === '' && !empty($args['offset']) ? s145_day((int) $args['offset']) : $day;
    $list = s145_fb_day($day);
    $key = s145_view_key('fixtures');
    $label = s145_day_label($day);
    return array(
        'html' => s145_day_nav($key, $day, -1, 7) . s145_live('day', s145_stamp($list) . s145_board($list, 'Nguồn chưa xếp trận nào cho ' . $label . '.'), $day === s145_day(), $day),
        'index' => (bool) $list['items'], 'ttl' => $day === s145_day() ? 45 : 600,
    ) + ($tail !== '' ? array('title' => 'Lịch bóng đá ' . s145_weekday($day) . ' ' . s145_time('d/m/Y', s145_day_ts($day)), 'lead' => count($list['items']) . ' trận theo giờ Việt Nam.') : array());
}

function s145_view_results(array $args, string $tail): ?array
{
    $day = s145_day_tail($tail, -45, 0);
    if ($day === '') {
        return null;
    }
    $all = s145_fb_day($day);
    $list = s145_list(s145_event_pick($all['items'], 'ft'), $all);
    if ($tail === '' && !$list['items'] && $all['state'] !== 'error') {
        $day = s145_day(-1);
        $all = s145_fb_day($day);
        $list = s145_list(s145_event_pick($all['items'], 'ft'), $all);
    }
    $n = s145_fb_totals($list['items']);
    $open = s145_event_counts($all['items'])['unk'];
    return array(
        'html' => s145_day_nav(s145_view_key('results'), $day, -10, 0) . s145_live('results', s145_stamp($list)
            . ($n['done'] ? s145_numbers(array(array('Trận đã xong', $n['done']), array('Bàn thắng', $n['goals']), array('Bàn mỗi trận', s145_number($n['goals'] / $n['done'], 2)), array('Chủ nhà thắng', round(100 * $n['home'] / $n['done']) . '%'))) : '')
            . ($open ? s145_gap($open . ' trận chưa có tỷ số chốt', 'Nguồn chưa xác nhận kết quả cuối cùng nên các trận này không nằm trong danh sách và không được tính vào số liệu.') : '')
            . s145_board($list, 'Chưa có trận nào kết thúc trong ' . s145_day_label($day) . '.', 0, false), $day === s145_day(), $day),
        'index' => (bool) $list['items'], 'ttl' => $day === s145_day() ? 60 : 3600,
    ) + ($tail !== '' ? array('title' => 'Kết quả bóng đá ' . s145_weekday($day) . ' ' . s145_time('d/m/Y', s145_day_ts($day)), 'lead' => $n['done'] . ' trận đã chốt tỷ số.') : array());
}

function s145_top_leagues(): array
{
    $all = s145_fb_leagues()['items'];
    $out = array();
    foreach (S145_SITE['top_leagues'] as $id) {
        if (isset($all[$id])) {
            $out[$id] = $all[$id];
        }
    }
    return $out;
}

function s145_league_tabs(string $view, int $here): string
{
    $tabs = array();
    foreach (s145_top_leagues() as $id => $l) {
        $tabs[] = array($l['name'], s145_url($view, array($id, $l['name'])), $id === $here);
    }
    return s145_tabs($tabs, 'Chọn giải');
}

function s145_league_pick(string $view, array $args, string $tail): ?array
{
    if (!empty($args['league'])) {
        return $tail === '' ? array((int) $args['league'], false) : null;
    }
    if ($tail === '') {
        return array((int) S145_SITE['top_leagues'][0], false);
    }
    [$id, $slug] = s145_tail_id($tail);
    $league = $id ? (s145_fb_leagues()['items'][$id] ?? null) : null;
    if (!$league && $id && s145_fb_leagues()['items']) {
        return null;
    }
    if ($league && $slug !== s145_slug($league['name'])) {
        return array($id, true, 'go' => s145_url($view, array($id, $league['name'])));
    }
    return $id ? array($id, true) : null;
}

function s145_rank_table(array $group, int $league, int $max = 0, bool $wide = true): string
{
    $rows = '';
    foreach ($group['rows'] as $i => $r) {
        if ($max && $i >= $max) {
            break;
        }
        $gd = (int) $r['gd'];
        $rows .= '<tr' . ($r['zone'][0] !== '' ? ' class="s145-zone-' . $r['zone'][0] . '"' : '') . '><td class="s145-rank-no">' . (int) $r['rk'] . '</td><th scope="row">' . s145_who($r['team']) . '</th><td>' . (int) $r['pl'] . '</td>'
            . ($wide ? '<td class="s145-broad">' . (int) $r['w'] . '</td><td class="s145-broad">' . (int) $r['d'] . '</td><td class="s145-broad">' . (int) $r['l'] . '</td><td class="s145-broad">' . (int) $r['gf'] . ':' . (int) $r['ga'] . '</td>' : '')
            . '<td>' . ($gd > 0 ? '+' : '') . $gd . '</td><td class="s145-rank-points">' . (int) $r['pts'] . '</td>' . ($wide ? '<td class="s145-broad">' . s145_form_marks($r['form']) . '</td>' : '') . '</tr>';
    }
    return '<div class="s145-roll"><table class="s145-rank">' . ($group['name'] !== '' && preg_match('/^Bảng /u', $group['name']) ? '<caption>' . esc_html($group['name']) . '</caption>' : '') . '<thead><tr><th scope="col"><abbr title="Thứ hạng">#</abbr></th><th scope="col">Đội</th><th scope="col"><abbr title="Số trận">Tr</abbr></th>'
        . ($wide ? '<th scope="col" class="s145-broad"><abbr title="Thắng">T</abbr></th><th scope="col" class="s145-broad"><abbr title="Hoà">H</abbr></th><th scope="col" class="s145-broad"><abbr title="Thua">B</abbr></th><th scope="col" class="s145-broad">Bàn</th>' : '')
        . '<th scope="col"><abbr title="Hiệu số">HS</abbr></th><th scope="col">Điểm</th>' . ($wide ? '<th scope="col" class="s145-broad">5 trận</th>' : '') . '</tr></thead><tbody>' . $rows . '</tbody></table></div>';
}

function s145_rank_keys(array $group): string
{
    $keys = array();
    foreach ($group['rows'] as $r) {
        if ($r['zone'][0] !== '') {
            $keys[$r['zone'][1]] = $r['zone'][0];
        }
    }
    $html = '';
    foreach ($keys as $name => $kind) {
        $html .= '<li class="s145-key-' . $kind . '">' . esc_html((string) $name) . '</li>';
    }
    return $html === '' ? '' : '<ul class="s145-keys">' . $html . '</ul>';
}

function s145_rank_all(array $table): string
{
    $html = '';
    foreach ($table['items'] as $group) {
        $html .= '<div class="s145-rank-box">' . s145_rank_table($group, (int) $table['league']['id']) . '</div>';
    }
    return $html === '' ? s145_state($table, 'Giải này chưa có bảng xếp hạng ở mùa hiện tại.') : s145_state($table, '') . (count($table['items']) > 1 ? '<div class="s145-rank-many">' . $html . '</div>' : $html) . s145_rank_keys($table['items'][0]);
}

function s145_view_standings(array $args, string $tail): ?array
{
    $pick = s145_league_pick('standings', $args, $tail);
    if (!$pick || isset($pick['go'])) {
        return $pick;
    }
    $table = s145_fb_table($pick[0]);
    $season = $table['season'] ? s145_fb_season_name($pick[0], $table['season']) : '';
    return array(
        'html' => (empty($args['league']) ? s145_league_tabs('standings', $pick[0]) : '') . '<h2 class="s145-view-name">' . esc_html($table['league']['name']) . ($season !== '' ? ' <small>mùa ' . esc_html($season) . '</small>' : '') . '</h2>' . s145_stamp($table) . s145_rank_all($table),
        'index' => (bool) $table['items'],
    ) + ($pick[1] ? array('title' => 'Bảng xếp hạng ' . $table['league']['name'] . ($season !== '' ? ' ' . $season : ''), 'lead' => 'Thứ hạng, hiệu số và phong độ năm trận gần nhất của ' . $table['league']['name'] . '.') : array());
}

function s145_view_leagues(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $list = s145_fb_leagues();
    $lands = array();
    foreach ($list['items'] as $l) {
        $lands[$l['country']][] = $l;
    }
    uksort($lands, fn ($a, $b) => strnatcasecmp(remove_accents($a), remove_accents($b)));
    $link = fn ($l) => '<a href="' . esc_url($l['url'] ?: s145_url('standings', array($l['id'], $l['name']))) . '" data-find="' . esc_attr(remove_accents(mb_strtolower($l['name'] . ' ' . $l['country']))) . '">' . esc_html($l['name']) . '</a>';
    $top = '';
    foreach (s145_top_leagues() as $l) {
        $top .= '<a class="s145-tourney-card" href="' . esc_url($l['url'] ?: s145_url('standings', array($l['id'], $l['name']))) . '">' . ($l['logo'] !== '' ? '<img src="' . esc_url($l['logo']) . '" alt="" width="40" height="40" loading="lazy" decoding="async">' : '') . '<b>' . esc_html($l['name']) . '</b><small>' . esc_html($l['country']) . '</small></a>';
    }
    $html = '';
    foreach ($lands as $land => $items) {
        $flag = $items[0]['flag'] !== '' ? s145_flag($items[0]['flag'], (string) $land) : '';
        $html .= '<details class="s145-land" data-group><summary>' . $flag . '<span>' . esc_html((string) $land) . '</span><small>' . count($items) . '</small></summary><div class="s145-land-list">' . implode('', array_map($link, $items)) . '</div></details>';
    }
    return array('html' => '<div class="s145-tourney-cards">' . $top . '</div>' . s145_state($list, 'Nguồn chưa trả danh mục giải.') . '<div data-board><div class="s145-sifter"><label class="s145-sifter-find">' . s145_icon('search', 18) . '<span class="s145-sr">Tìm giải</span><input type="search" data-find-input placeholder="Tìm trong ' . count($list['items']) . ' giải" autocomplete="off"></label></div><div class="s145-lands">' . $html . '</div><p class="s145-scoreboard-none" data-none hidden>Không có giải nào khớp.</p></div>', 'ttl' => 3600);
}

function s145_league_links(int $id, string $name, string $here): string
{
    $tabs = array();
    foreach (array('league' => 'Tổng quan', 'rounds' => 'Vòng đấu', 'standings' => 'Bảng xếp hạng', 'scorers' => 'Ghi bàn', 'stats' => 'Số liệu', 'form' => 'Phong độ') as $view => $label) {
        $tabs[] = array($label, s145_url($view, array($id, $name)), $view === $here);
    }
    return s145_tabs($tabs, 'Mục của ' . $name);
}

function s145_view_league(array $args, string $tail): ?array
{
    if ($tail === '' && empty($args['league'])) {
        $go = s145_url('leagues');
        return $go !== '' ? array('go' => $go) : s145_view_leagues($args, $tail);
    }
    $pick = s145_league_pick('league', $args, $tail);
    if (!$pick || isset($pick['go'])) {
        return $pick;
    }
    $id = $pick[0];
    $season = s145_fb_league($id);
    $table = s145_fb_table($id);
    $name = $table['items'] || !$season['items'] ? $table['league']['name'] : $season['league']['name'];
    $live = s145_event_pick($season['items'], 'live');
    $next = array_slice(s145_event_pick($season['items'], 'ns'), 0, 10);
    $done = array_reverse(array_slice(s145_event_pick($season['items'], 'ft'), -10));
    $n = s145_fb_totals($season['items']);
    $links = s145_league_links($id, $name, 'league');
    $year = s145_fb_season_name($id, $season['season']);
    $more = s145_url('standings', array($id, $name));
    $rank = $more !== '' ? s145_rank_table($table['items'][0] ?? array('rows' => array(), 'name' => ''), $id, 10, false) : implode('', array_map(fn ($group) => s145_rank_table($group, $id, 0, false), $table['items']));
    return array(
        'html' => $links . s145_state($season, '') . ($n['done'] ? s145_numbers(array(array('Mùa', preg_replace('/^20(?=\d\d\/)/', '', $year)), array('Trận đã đá', $n['done']), array('Bàn thắng', $n['goals']), array('Bàn mỗi trận', s145_number($n['goals'] / $n['done'], 2)))) : '') . s145_fb_open($season['items'])
            . '<div class="s145-two"><div>' . ($live ? s145_section('Đang đá', s145_by_day($live)) : '') . s145_section('Sắp tới', $next ? s145_by_day($next) : s145_none($season, 'Giải chưa có trận nào sắp diễn ra.'), s145_url('rounds', array($id, $name)), 'Từng vòng') . s145_section('Vừa xong', $done ? s145_by_day($done, true) : '') . '</div><div>'
            . s145_section('Bảng xếp hạng', $table['items'] ? $rank : s145_state($table, 'Giải này không có bảng xếp hạng.'), $more, 'Đầy đủ') . '</div></div>',
        'index' => (bool) ($season['items'] || $table['items']),
    ) + ($pick[1] ? array('title' => $name . ' ' . $year, 'lead' => 'Lịch đấu, kết quả và thứ hạng ' . $name . ' mùa ' . $year . '.', 'crumbs' => array(array(get_the_title(s145_view_page(s145_view_key('leagues') ?: s145_view_key('league'))), s145_url('leagues') ?: s145_url('league')))) : array());
}

function s145_match_stats(array $m): string
{
    $html = '';
    foreach ($m['stats'] as $s) {
        $a = (float) str_replace('%', '', $s['home']);
        $b = (float) str_replace('%', '', $s['away']);
        $sum = $a + $b;
        $html .= '<div class="s145-faceoff"><b>' . esc_html($s['home']) . '</b><span>' . esc_html($s['name']) . '</span><b>' . esc_html($s['away']) . '</b><meter min="0" max="100" value="' . ($sum > 0 ? round(100 * $a / $sum) : 50) . '" aria-label="' . esc_attr($s['name'] . ': ' . $s['home'] . ' và ' . $s['away']) . '"></meter></div>';
    }
    return $html;
}

function s145_match_events(array $m): string
{
    $html = '';
    foreach ($m['events'] as $e) {
        $html .= '<li class="s145-beat s145-beat-' . $e['side'] . ' s145-beat-' . $e['kind'] . '"><time>' . esc_html($e['min']) . '</time><span><b>' . esc_html($e['player']) . '</b><small>' . esc_html($e['text'] . ($e['other'] !== '' ? ($e['kind'] === 'goal' ? ', kiến tạo ' : ', ') . $e['other'] : '')) . '</small></span></li>';
    }
    return $html === '' ? '' : '<ol class="s145-beats">' . $html . '</ol>';
}

function s145_match_lineups(array $m): string
{
    $html = '';
    foreach (array('home', 'away') as $side) {
        $set = $m['lineups'][$side] ?? null;
        if (!$set || !$set['xi']) {
            continue;
        }
        $list = fn (array $rows) => implode('', array_map(fn ($r) => '<li><i>' . esc_html((string) ($r['num'] ?? '')) . '</i>' . esc_html((string) ($r['name'] ?? '')) . ' <small>' . esc_html((string) ($r['pos'] ?? '')) . '</small></li>', $rows));
        $html .= '<div class="s145-squad"><h3>' . esc_html($m['event'][$side]['name']) . ' <small>' . esc_html($set['shape']) . '</small></h3>' . s145_pitch($set) . '<ol class="s145-squad-list">' . $list($set['xi']) . '</ol>' . ($set['subs'] ? '<details><summary>Dự bị (' . count($set['subs']) . ')</summary><ol class="s145-squad-list">' . $list($set['subs']) . '</ol></details>' : '') . ($set['coach'] !== '' ? '<p class="s145-squad-coach">Huấn luyện viên: ' . esc_html($set['coach']) . '</p>' : '') . '</div>';
    }
    return $html === '' ? '' : '<div class="s145-squads">' . $html . '</div>';
}

function s145_short_name(string $name): string
{
    $family = array('Nguyen', 'Tran', 'Le', 'Pham', 'Hoang', 'Huynh', 'Phan', 'Bui', 'Dinh', 'Doan', 'Luong', 'Truong', 'Duong', 'Trinh', 'Ngo');
    $words = explode(' ', trim($name));
    while (count($words) > 2 && in_array(end($words), $family, true) && !in_array($words[0], $family, true)) {
        array_pop($words);
    }
    return (string) end($words);
}

function s145_pitch(array $set): string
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
            $cells .= '<li><i>' . esc_html((string) ($r['num'] ?? '')) . '</i><span>' . esc_html(s145_short_name((string) $r['name'])) . '</span></li>';
        }
        $html .= '<ul>' . $cells . '</ul>';
    }
    return '<div class="s145-pitch" aria-hidden="true">' . $html . '</div>';
}

function s145_match_players(array $m, int $max = 12): string
{
    $set = array_filter($m['players'], fn ($p) => (float) $p['rating'] > 0);
    usort($set, fn ($a, $b) => (float) $b['rating'] <=> (float) $a['rating']);
    $rows = array();
    foreach (array_slice($set, 0, $max) as $p) {
        $photo = $p['photo'] !== '' ? '<img class="s145-face" src="' . esc_url($p['photo']) . '" alt="" width="32" height="32" loading="lazy" decoding="async">' : '';
        $rows[] = array('<span class="s145-sportsman">' . $photo . '<span><b>' . esc_html($p['name']) . '</b><small>' . esc_html($m['event'][$p['side']]['name']) . '</small></span></span>', '<b>' . esc_html(s145_number($p['rating'], 1)) . '</b>', (string) (int) $p['mins'], (int) $p['goals'] . '/' . (int) $p['assists'], (int) $p['shots_on'] . '/' . (int) $p['shots'], (string) (int) $p['key_passes']);
    }
    return $rows ? s145_table(array('Cầu thủ', 'Điểm', 'Phút', 'Bàn/kiến tạo', 'Trúng đích/sút', 'Chuyền tạo cơ hội'), $rows) : '';
}

function s145_chance(array $percent, array $names): string
{
    $html = '';
    foreach (array('home', 'draw', 'away') as $i => $side) {
        $html .= '<li class="s145-odds-' . $side . '"><b>' . round($percent[$i]) . '%</b><span>' . esc_html($names[$i]) . '</span><meter min="0" max="100" value="' . round($percent[$i]) . '"></meter></li>';
    }
    return '<ul class="s145-odds">' . $html . '</ul>';
}

function s145_h2h_count(array $m): array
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

function s145_h2h_row(array $e): string
{
    $row = s145_ui_event($e);
    if (str_contains(wp_strip_all_tags($row), s145_time('d/m', (int) $e['ts']))) {
        return $row;
    }
    return '<div class="s145-h2h-one"><time class="s145-h2h-day" datetime="' . esc_attr(s145_time('Y-m-d', (int) $e['ts'])) . '">' . esc_html(s145_time('d/m/Y', (int) $e['ts'])) . '</time>' . $row . '</div>';
}

function s145_h2h(array $m, int $max = 8): string
{
    $n = s145_h2h_count($m);
    if (!$n['all']) {
        return '';
    }
    return '<div class="s145-h2h"><p class="s145-h2h-sum"><b>' . $n['home'] . '</b><span>' . esc_html($m['event']['home']['name']) . ' thắng</span><b>' . $n['draw'] . '</b><span>hoà</span><b>' . $n['away'] . '</b><span>' . esc_html($m['event']['away']['name']) . ' thắng</span></p><div class="s145-assembly-list">' . implode('', array_map('s145_h2h_row', array_slice(s145_event_pick($m['h2h'], 'ft'), 0, $max))) . '</div></div>';
}

function s145_match_form(array $m): string
{
    $html = '';
    foreach (array('home', 'away') as $side) {
        $rows = '';
        foreach (array_slice($m['form'][$side], 0, 5) as $f) {
            $rows .= '<li>' . esc_html($f['day'] !== '' ? s145_time('d/m', (int) strtotime($f['day'])) : '') . ' <b>' . esc_html($f['score']) . '</b> <small>' . ($f['home'] ? 'sân nhà' : 'sân khách') . '</small></li>';
        }
        $html .= $rows === '' ? '' : '<div><h3>' . esc_html($m['event'][$side]['name']) . '</h3>' . s145_form_marks(array_column(array_slice($m['form'][$side], 0, 5), 'res')) . '<ul class="s145-formbox-list">' . $rows . '</ul></div>';
    }
    return $html === '' ? '' : '<div class="s145-formbox-two">' . $html . '</div>';
}

function s145_match_head(array $m): string
{
    $e = $m['event'];
    $side = fn (array $t) => '<div class="s145-scoreline-team">' . s145_logo($t, 72) . '<h2>' . ($t['url'] !== '' ? '<a href="' . esc_url($t['url']) . '">' . esc_html($t['name']) . '</a>' : esc_html($t['name'])) . '</h2></div>';
    $meta = array_filter(array($e['round'], s145_time('H:i d/m/Y', $e['ts']), $e['venue'], $m['referee'] !== '' ? 'Trọng tài ' . $m['referee'] : ''));
    return '<div class="s145-scoreline s145-is-' . $e['state'] . '"><p class="s145-scoreline-league">' . ($e['league']['url'] !== '' ? '<a href="' . esc_url($e['league']['url']) . '">' . esc_html($e['league']['name']) . '</a>' : esc_html($e['league']['name'])) . '</p><div class="s145-scoreline-row">' . $side($e['home']) . '<div class="s145-scoreline-mid"><strong>' . esc_html($e['state'] === 'ns' ? s145_time('H:i', $e['ts']) : s145_event_score($e)) . '</strong><span>' . esc_html($e['state'] === 'ns' ? s145_day_label(s145_time('Y-m-d', $e['ts'])) : $e['label']) . '</span>' . ($e['note'] !== '' ? '<small>' . esc_html($e['note']) . '</small>' : '') . '</div>' . $side($e['away']) . '</div><p class="s145-scoreline-meta">' . esc_html(implode(' · ', $meta)) . '</p></div>';
}

function s145_view_match(array $args, string $tail): ?array
{
    if ($tail === '') {
        $list = s145_url('live') ?: s145_url('fixtures');
        return $list ? array('go' => $list) : null;
    }
    if (!preg_match('/^(\d{1,6})-(\d{1,10})(?:-([a-z0-9-]*))?$/D', $tail, $x)) {
        return null;
    }
    $m = s145_fb_match_or_plan((int) $x[1], (int) $x[2]);
    if (!$m['event']) {
        return $m['state'] === 'missing' ? null : array('title' => 'Trận đấu') + s145_problem($m, 'Nguồn chưa có dữ liệu trận này.');
    }
    $e = $m['event'];
    if ($e['url'] !== '' && basename(untrailingslashit($e['url'])) !== $tail) {
        return array('go' => $e['url']);
    }
    foreach ($e['state'] === 'unk' ? s145_fb_league((int) $x[1])['items'] : array() as $row) {
        if ((string) $row['id'] === (string) $e['id'] && $row['state'] === 'ft') {
            $e = $m['event'] = $row;
        }
    }
    $vs = $e['home']['name'] . ' vs ' . $e['away']['name'];
    $events = s145_match_events($m);
    $stats = s145_match_stats($m);
    $chance = $m['odds'] ? array_map(fn ($o) => 100 / $o / array_sum(array_map(fn ($q) => 1 / $q, $m['odds'])), $m['odds']) : $m['percent'];
    $side = ($chance ? s145_section('Xác suất trước trận', s145_chance($chance, array($e['home']['name'], 'Hoà', $e['away']['name'])) . '<p class="s145-pointer">' . ($m['odds'] ? 'Quy đổi từ giá 1X2 của nguồn, đã bỏ phần lợi nhuận nhà cung cấp.' : 'Theo mô hình của nguồn dữ liệu.') . '</p>') : '') . s145_section('Phong độ gần đây', s145_match_form($m));
    $none = $events === '' && $stats === '' ? s145_gap($e['state'] === 'ns' ? 'Trận chưa bắt đầu' : 'Chưa có diễn biến', $e['state'] === 'ns' ? 'Đội hình thường có khoảng một giờ trước trận. Diễn biến và số liệu xuất hiện khi bóng lăn.' : 'Nguồn không cung cấp diễn biến chi tiết cho trận này.') : '';
    $zone = in_array($e['state'], array('live', 'ns'), true) && $e['ts'] < time() + 2 * HOUR_IN_SECONDS;
    $schema = array('@type' => 'SportsEvent', 'name' => $vs, 'startDate' => s145_time('c', $e['ts']), 'url' => $e['url'], 'sport' => 'Football', 'eventStatus' => 'https://schema.org/' . ($e['label'] === 'Hoãn' ? 'EventPostponed' : ($e['state'] === 'off' ? 'EventCancelled' : 'EventScheduled')), 'homeTeam' => array('@type' => 'SportsTeam', 'name' => $e['home']['name']), 'awayTeam' => array('@type' => 'SportsTeam', 'name' => $e['away']['name']));
    if ($e['venue'] !== '') {
        $schema['location'] = array('@type' => 'Place', 'name' => $e['venue']);
    }
    return array(
        'title' => $vs . ', ' . s145_time('d/m/Y', $e['ts']), 'lead' => '', 'desc' => s145_event_words($e) . '. Diễn biến, đội hình, số liệu và lịch sử đối đầu.',
        'html' => s145_live('match', s145_match_head($m) . s145_stamp($m) . s145_state($m, '') . ($events . $stats !== '' ? s145_fb_stop($m) : '') . $none . '<div class="s145-two"><div>' . s145_section('Diễn biến', $events) . s145_section('Số liệu trận đấu', $stats) . s145_section('Đội hình', s145_match_lineups($m)) . s145_section('Điểm cầu thủ', s145_match_players($m)) . '</div><div>' . $side . s145_section('Lịch sử đối đầu', s145_h2h($m)) . '</div></div>', $zone),
        'crumbs' => array_values(array_filter(array(array($e['league']['name'], $e['league']['url'])), fn ($c) => $c[1] !== '')),
        'ttl' => $e['state'] === 'live' ? 30 : 600, 'schema' => array($schema),
    );
}

function s145_view_team(array $args, string $tail): ?array
{
    if (!preg_match('/^(\d{1,6})-(\d{1,7})(?:-([a-z0-9-]*))?$/D', $tail, $x)) {
        $list = $tail === '' ? s145_url('standings') : '';
        return $list ? array('go' => $list) : null;
    }
    $teams = s145_fb_teams((int) $x[1]);
    $id = (int) $x[2];
    $mine = array_values(array_filter($teams['state'] === 'error' ? array() : s145_fb_league((int) $x[1])['items'], fn ($e) => $e['home']['id'] === $id || $e['away']['id'] === $id));
    if (!$mine) {
        $name = 'Đội bóng số ' . $id;
        foreach (array_merge(s145_fb_day(s145_day())['items'], s145_fb_hot(1000)['items']) as $e) {
            $name = $e['home']['id'] === $id ? $e['home']['name'] : ($e['away']['id'] === $id ? $e['away']['name'] : $name);
        }
        return $teams['state'] !== 'ok' && $teams['state'] !== 'stale' ? array('title' => $name) + s145_problem($teams, 'Nguồn chưa có lịch mùa này của giải, nên trang đội chưa có số liệu.') : null;
    }
    $team = $mine[0]['home']['id'] === $id ? $mine[0]['home'] : $mine[0]['away'];
    if (basename(untrailingslashit($team['url'])) !== $tail) {
        return array('go' => $team['url']);
    }
    $t = $teams['items'][$id] ?? null;
    $league = $teams['league'];
    $year = s145_fb_season_name((int) $x[1], $teams['season']);
    $next = array_slice(s145_event_pick($mine, 'ns'), 0, 6);
    $done = array_reverse(array_slice(s145_event_pick($mine, 'ft'), -10));
    $head = '<div class="s145-crew-head">' . s145_logo($team, 84) . '<div><h2>' . esc_html($team['name']) . '</h2><p>' . ($league['url'] !== '' ? '<a href="' . esc_url($league['url']) . '">' . esc_html($league['name']) . '</a>' : esc_html($league['name'])) . ' ' . esc_html($year) . '</p>' . ($t ? s145_form_marks(array_column(array_slice($t['form'], -6), 'r')) : '') . '</div></div>';
    $p = $t ? max(1, $t['pl']) : 1;
    $num = $t ? s145_numbers(array(array('Trận', $t['pl']), array('Ghi mỗi trận', s145_number($t['gf'] / $p, 2)), array('Thủng mỗi trận', s145_number($t['ga'] / $p, 2)), array('Giữ sạch lưới', $t['clean']))) . s145_table(array('Sân', 'Thắng', 'Hoà', 'Thua'), array(array('Nhà', ...array_map('strval', $t['home'])), array('Khách', ...array_map('strval', $t['away'])))) : '';
    return array(
        'title' => $team['name'] . ' mùa ' . $year, 'lead' => '', 'desc' => 'Lịch đấu, kết quả, phong độ và số liệu của ' . $team['name'] . ' ở ' . $league['name'] . ' ' . $year . '.',
        'html' => $head . $num . s145_fb_open($mine) . '<div class="s145-two s145-two-team"><div>' . s145_section('Trận sắp tới', $next ? s145_by_day($next) : s145_gap('Chưa có lịch mới', 'Giải chưa xếp trận tiếp theo của đội.')) . '</div><div>' . s145_section('Kết quả gần nhất', $done ? s145_by_day($done, true) : '') . '</div></div>',
        'crumbs' => array_values(array_filter(array(array($league['name'], $league['url'])), fn ($c) => $c[1] !== '')), 'ttl' => 900,
    );
}

function s145_view_video(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $match = (string) ($args['match'] ?? '');
    $html = '';
    foreach (array('live' => 'Vừa đăng', 'playlists' => 'Tổng hợp theo giải', 'news' => 'Bản tin') as $kind => $name) {
        $list = s145_videos($kind, 12, $match);
        $html .= $list['items'] || $kind === 'live' ? s145_section($name, s145_video_grid($list)) : '';
    }
    return array('html' => $html . '<p class="s145-pointer">Video phát từ kênh YouTube của chủ sở hữu. Trang chỉ nhúng trình phát và không lưu bản sao.</p>', 'ttl' => 900);
}
