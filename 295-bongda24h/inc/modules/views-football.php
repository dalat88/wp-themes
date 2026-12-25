<?php
defined('ABSPATH') || exit;

function s203_view_fixtures(array $args, string $tail): ?array
{
    $day = s203_day_tail($tail, -1, 13);
    if ($day === '') {
        return null;
    }
    $day = $tail === '' && !empty($args['offset']) ? s203_day((int) $args['offset']) : $day;
    $list = s203_fb_day($day);
    $key = s203_view_key('fixtures');
    $label = s203_day_label($day);
    return array(
        'html' => s203_day_nav($key, $day, -1, 7) . s203_live('day', s203_stamp($list) . s203_board($list, 'Nguồn chưa xếp trận nào cho ' . $label . '.'), $day === s203_day(), $day),
        'index' => (bool) $list['items'], 'ttl' => $day === s203_day() ? 45 : 600,
    ) + ($tail !== '' ? array('title' => 'Lịch bóng đá ' . s203_weekday($day) . ' ' . s203_time('d/m/Y', s203_day_ts($day)), 'lead' => count($list['items']) . ' trận theo giờ Việt Nam.') : array());
}

function s203_view_results(array $args, string $tail): ?array
{
    $day = s203_day_tail($tail, -45, 0);
    if ($day === '') {
        return null;
    }
    $all = s203_fb_day($day);
    $list = s203_list(s203_event_pick($all['items'], 'ft'), $all);
    if ($tail === '' && !$list['items'] && $all['state'] !== 'error') {
        $day = s203_day(-1);
        $all = s203_fb_day($day);
        $list = s203_list(s203_event_pick($all['items'], 'ft'), $all);
    }
    $n = s203_fb_totals($list['items']);
    $open = s203_event_counts($all['items'])['unk'];
    return array(
        'html' => s203_day_nav(s203_view_key('results'), $day, -10, 0) . s203_live('results', s203_stamp($list)
            . ($n['done'] ? s203_numbers(array(array('Trận đã xong', $n['done']), array('Bàn thắng', $n['goals']), array('Bàn mỗi trận', s203_number($n['goals'] / $n['done'], 2)), array('Chủ nhà thắng', round(100 * $n['home'] / $n['done']) . '%'))) : '')
            . ($open ? s203_gap($open . ' trận chưa có tỷ số chốt', 'Nguồn chưa xác nhận kết quả cuối cùng nên các trận này không nằm trong danh sách và không được tính vào số liệu.') : '')
            . s203_board($list, 'Chưa có trận nào kết thúc trong ' . s203_day_label($day) . '.', 0, false), $day === s203_day(), $day),
        'index' => (bool) $list['items'], 'ttl' => $day === s203_day() ? 60 : 3600,
    ) + ($tail !== '' ? array('title' => 'Kết quả bóng đá ' . s203_weekday($day) . ' ' . s203_time('d/m/Y', s203_day_ts($day)), 'lead' => $n['done'] . ' trận đã chốt tỷ số.') : array());
}

function s203_top_leagues(): array
{
    $all = s203_fb_leagues()['items'];
    $out = array();
    foreach (S203_SITE['top_leagues'] as $id) {
        if (isset($all[$id])) {
            $out[$id] = $all[$id];
        }
    }
    return $out;
}

function s203_league_tabs(string $view, int $here): string
{
    $tabs = array();
    foreach (s203_top_leagues() as $id => $l) {
        $tabs[] = array($l['name'], s203_url($view, array($id, $l['name'])), $id === $here);
    }
    return s203_tabs($tabs, 'Chọn giải');
}

function s203_league_pick(string $view, array $args, string $tail): ?array
{
    if (!empty($args['league'])) {
        return $tail === '' ? array((int) $args['league'], false) : null;
    }
    if ($tail === '') {
        return array((int) S203_SITE['top_leagues'][0], false);
    }
    [$id, $slug] = s203_tail_id($tail);
    $league = $id ? (s203_fb_leagues()['items'][$id] ?? null) : null;
    if (!$league && $id && s203_fb_leagues()['items']) {
        return null;
    }
    if ($league && $slug !== s203_slug($league['name'])) {
        return array($id, true, 'go' => s203_url($view, array($id, $league['name'])));
    }
    return $id ? array($id, true) : null;
}

function s203_rank_table(array $group, int $league, int $max = 0, bool $wide = true): string
{
    $rows = '';
    foreach ($group['rows'] as $i => $r) {
        if ($max && $i >= $max) {
            break;
        }
        $gd = (int) $r['gd'];
        $rows .= '<tr' . ($r['zone'][0] !== '' ? ' class="s203-zone-' . $r['zone'][0] . '"' : '') . '><td class="s203-rank-no">' . (int) $r['rk'] . '</td><th scope="row">' . s203_who($r['team']) . '</th><td>' . (int) $r['pl'] . '</td>'
            . ($wide ? '<td class="s203-fullrow">' . (int) $r['w'] . '</td><td class="s203-fullrow">' . (int) $r['d'] . '</td><td class="s203-fullrow">' . (int) $r['l'] . '</td><td class="s203-fullrow">' . (int) $r['gf'] . ':' . (int) $r['ga'] . '</td>' : '')
            . '<td>' . ($gd > 0 ? '+' : '') . $gd . '</td><td class="s203-rank-points">' . (int) $r['pts'] . '</td>' . ($wide ? '<td class="s203-fullrow">' . s203_form_marks($r['form']) . '</td>' : '') . '</tr>';
    }
    return '<div class="s203-roll"><table class="s203-rank">' . ($group['name'] !== '' && preg_match('/^(?:Bảng|Hạng|Miền|Khu vực|Các đội) /u', $group['name']) ? '<caption>' . esc_html($group['name']) . '</caption>' : '') . '<thead><tr><th scope="col"><abbr title="Thứ hạng">#</abbr></th><th scope="col">Đội</th><th scope="col"><abbr title="Số trận">Tr</abbr></th>'
        . ($wide ? '<th scope="col" class="s203-fullrow"><abbr title="Thắng">T</abbr></th><th scope="col" class="s203-fullrow"><abbr title="Hoà">H</abbr></th><th scope="col" class="s203-fullrow"><abbr title="Thua">B</abbr></th><th scope="col" class="s203-fullrow">Bàn</th>' : '')
        . '<th scope="col"><abbr title="Hiệu số">HS</abbr></th><th scope="col">Điểm</th>' . ($wide ? '<th scope="col" class="s203-fullrow">5 trận</th>' : '') . '</tr></thead><tbody>' . $rows . '</tbody></table></div>';
}

function s203_rank_keys(array $group): string
{
    $keys = array();
    foreach ($group['rows'] as $r) {
        if ($r['zone'][0] !== '') {
            $keys[$r['zone'][1]] = $r['zone'][0];
        }
    }
    $html = '';
    foreach ($keys as $name => $kind) {
        $html .= '<li class="s203-key-' . $kind . '">' . esc_html((string) $name) . '</li>';
    }
    return $html === '' ? '' : '<ul class="s203-keys">' . $html . '</ul>';
}

function s203_rank_all(array $table): string
{
    $html = '';
    foreach ($table['items'] as $group) {
        $html .= '<div class="s203-rank-box">' . s203_rank_table($group, (int) $table['league']['id']) . '</div>';
    }
    return $html === '' ? s203_state($table, 'Giải này chưa có bảng xếp hạng ở mùa hiện tại.') : s203_state($table, '') . (count($table['items']) > 1 ? '<div class="s203-rank-many">' . $html . '</div>' : $html) . s203_rank_keys($table['items'][0]);
}

function s203_view_standings(array $args, string $tail): ?array
{
    $pick = s203_league_pick('standings', $args, $tail);
    if (!$pick || isset($pick['go'])) {
        return $pick;
    }
    $table = s203_fb_table($pick[0]);
    $season = $table['season'] ? s203_fb_season_name($pick[0], $table['season']) : '';
    return array(
        'html' => (empty($args['league']) ? s203_league_tabs('standings', $pick[0]) : '') . '<h2 class="s203-view-name">' . esc_html($table['league']['name']) . ($season !== '' ? ' <small>mùa ' . esc_html($season) . '</small>' : '') . '</h2>' . s203_stamp($table) . s203_rank_all($table),
        'index' => (bool) $table['items'],
    ) + ($pick[1] ? array('title' => 'Bảng xếp hạng ' . $table['league']['name'] . ($season !== '' ? ' ' . $season : ''), 'lead' => 'Thứ hạng, hiệu số và phong độ năm trận gần nhất của ' . $table['league']['name'] . '.') : array());
}

function s203_view_leagues(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $list = s203_fb_leagues();
    $lands = array();
    foreach ($list['items'] as $l) {
        $lands[$l['country']][] = $l;
    }
    uksort($lands, fn ($a, $b) => strnatcasecmp(remove_accents($a), remove_accents($b)));
    $link = fn ($l) => '<a href="' . esc_url($l['url'] ?: s203_url('standings', array($l['id'], $l['name']))) . '" data-find="' . esc_attr(remove_accents(mb_strtolower($l['name'] . ' ' . $l['country']))) . '">' . esc_html($l['name']) . '</a>';
    $top = '';
    foreach (s203_top_leagues() as $l) {
        $top .= '<a class="s203-series-card" href="' . esc_url($l['url'] ?: s203_url('standings', array($l['id'], $l['name']))) . '">' . ($l['logo'] !== '' ? '<img src="' . esc_url($l['logo']) . '" alt="" width="40" height="40" loading="lazy" decoding="async">' : '') . '<b>' . esc_html($l['name']) . '</b><small>' . esc_html($l['country']) . '</small></a>';
    }
    $html = '';
    foreach ($lands as $land => $items) {
        $flag = $items[0]['flag'] !== '' ? s203_flag($items[0]['flag'], (string) $land) : '';
        $html .= '<details class="s203-land" data-group><summary>' . $flag . '<span>' . esc_html((string) $land) . '</span><small>' . count($items) . '</small></summary><div class="s203-land-list">' . implode('', array_map($link, $items)) . '</div></details>';
    }
    return array('html' => '<div class="s203-series-cards">' . $top . '</div>' . s203_state($list, 'Nguồn chưa trả danh mục giải.') . '<div data-board><div class="s203-sieve"><label class="s203-sieve-find">' . s203_icon('search', 18) . '<span class="s203-sr">Tìm giải</span><input type="search" data-find-input placeholder="Tìm trong ' . count($list['items']) . ' giải" autocomplete="off"></label></div><div class="s203-lands">' . $html . '</div><p class="s203-panelboard-none" data-none hidden>Không có giải nào khớp.</p></div>', 'ttl' => 3600);
}

function s203_league_links(int $id, string $name, string $here): string
{
    $tabs = array();
    foreach (array('league' => 'Tổng quan', 'rounds' => 'Vòng đấu', 'standings' => 'Bảng xếp hạng', 'scorers' => 'Ghi bàn', 'stats' => 'Số liệu', 'form' => 'Phong độ') as $view => $label) {
        $tabs[] = array($label, s203_url($view, array($id, $name)), $view === $here);
    }
    return s203_tabs($tabs, 'Mục của ' . $name);
}

function s203_view_league(array $args, string $tail): ?array
{
    if ($tail === '' && empty($args['league'])) {
        $go = s203_url('leagues');
        return $go !== '' ? array('go' => $go) : s203_view_leagues($args, $tail);
    }
    $pick = s203_league_pick('league', $args, $tail);
    if (!$pick || isset($pick['go'])) {
        return $pick;
    }
    $id = $pick[0];
    $season = s203_fb_league($id);
    $table = s203_fb_table($id);
    $name = $table['items'] || !$season['items'] ? $table['league']['name'] : $season['league']['name'];
    $live = s203_event_pick($season['items'], 'live');
    $next = array_slice(s203_event_pick($season['items'], 'ns'), 0, 10);
    $done = array_reverse(array_slice(s203_event_pick($season['items'], 'ft'), -10));
    $n = s203_fb_totals($season['items']);
    $links = s203_league_links($id, $name, 'league');
    $year = s203_fb_season_name($id, $season['season']);
    $more = s203_url('standings', array($id, $name));
    $rank = $more !== '' ? s203_rank_table($table['items'][0] ?? array('rows' => array(), 'name' => ''), $id, 10, false) : implode('', array_map(fn ($group) => s203_rank_table($group, $id, 0, false), $table['items']));
    return array(
        'html' => $links . s203_state($season, '') . ($n['done'] ? s203_numbers(array(array('Mùa', preg_replace('/^20(?=\d\d\/)/', '', $year)), array('Trận đã đá', $n['done']), array('Bàn thắng', $n['goals']), array('Bàn mỗi trận', s203_number($n['goals'] / $n['done'], 2)))) : '') . s203_fb_open($season['items'])
            . '<div class="s203-two"><div>' . ($live ? s203_section('Đang đá', s203_by_day($live)) : '') . s203_section('Sắp tới', $next ? s203_by_day($next) : s203_none($season, 'Giải chưa có trận nào sắp diễn ra.'), s203_url('rounds', array($id, $name)), 'Từng vòng') . s203_section('Vừa xong', $done ? s203_by_day($done, true) : '') . '</div><div>'
            . s203_section('Bảng xếp hạng', $table['items'] ? $rank : s203_state($table, 'Giải này không có bảng xếp hạng.'), $more, 'Đầy đủ') . '</div></div>',
        'index' => (bool) ($season['items'] || $table['items']),
    ) + ($pick[1] ? array('title' => $name . ' ' . $year, 'lead' => 'Lịch đấu, kết quả và thứ hạng ' . $name . ' mùa ' . $year . '.', 'crumbs' => array(array(get_the_title(s203_view_page(s203_view_key('leagues') ?: s203_view_key('league'))), s203_url('leagues') ?: s203_url('league')))) : array());
}

function s203_match_stats(array $m): string
{
    $html = '';
    foreach ($m['stats'] as $s) {
        $a = (float) str_replace('%', '', $s['home']);
        $b = (float) str_replace('%', '', $s['away']);
        $sum = $a + $b;
        $html .= '<div class="s203-matchup"><b>' . esc_html($s['home']) . '</b><span>' . esc_html($s['name']) . '</span><b>' . esc_html($s['away']) . '</b><meter min="0" max="100" value="' . ($sum > 0 ? round(100 * $a / $sum) : 50) . '" aria-label="' . esc_attr($s['name'] . ': ' . $s['home'] . ' và ' . $s['away']) . '"></meter></div>';
    }
    return $html;
}

function s203_match_events(array $m): string
{
    $html = '';
    foreach ($m['events'] as $e) {
        $html .= '<li class="s203-beat s203-beat-' . $e['side'] . ' s203-beat-' . $e['kind'] . '"><time>' . esc_html($e['min']) . '</time><span><b>' . esc_html($e['player']) . '</b><small>' . esc_html($e['text'] . ($e['other'] !== '' ? ($e['kind'] === 'goal' ? ', kiến tạo ' : ', ') . $e['other'] : '')) . '</small></span></li>';
    }
    return $html === '' ? '' : '<ol class="s203-beats">' . $html . '</ol>';
}

function s203_match_lineups(array $m): string
{
    $html = '';
    foreach (array('home', 'away') as $side) {
        $set = $m['lineups'][$side] ?? null;
        if (!$set || !$set['xi']) {
            continue;
        }
        $list = fn (array $rows) => implode('', array_map(fn ($r) => '<li><i>' . esc_html((string) ($r['num'] ?? '')) . '</i>' . esc_html((string) ($r['name'] ?? '')) . ' <small>' . (array('G' => 'Thủ môn', 'D' => 'Hậu vệ', 'M' => 'Tiền vệ', 'F' => 'Tiền đạo')[$r['pos'] ?? ''] ?? '') . '</small></li>', $rows));
        $html .= '<div class="s203-squad"><h3>' . esc_html($m['event'][$side]['name']) . ' <small>' . esc_html($set['shape']) . '</small></h3>' . s203_pitch($set) . '<ol class="s203-squad-list">' . $list($set['xi']) . '</ol>' . ($set['subs'] ? '<details><summary>Dự bị (' . count($set['subs']) . ')</summary><ol class="s203-squad-list">' . $list($set['subs']) . '</ol></details>' : '') . ($set['coach'] !== '' ? '<p class="s203-squad-coach">Huấn luyện viên: ' . esc_html($set['coach']) . '</p>' : '') . '</div>';
    }
    return $html === '' ? '' : '<div class="s203-squads">' . $html . '</div>';
}

function s203_short_name(string $name): string
{
    $family = array('Nguyen', 'Tran', 'Le', 'Pham', 'Hoang', 'Huynh', 'Phan', 'Bui', 'Dinh', 'Doan', 'Luong', 'Truong', 'Duong', 'Trinh', 'Ngo');
    $words = explode(' ', trim($name));
    while (count($words) > 2 && in_array(end($words), $family, true) && !in_array($words[0], $family, true)) {
        array_pop($words);
    }
    return (string) end($words);
}

function s203_pitch(array $set): string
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
            $cells .= '<li><i>' . esc_html((string) ($r['num'] ?? '')) . '</i><span>' . esc_html(s203_short_name((string) $r['name'])) . '</span></li>';
        }
        $html .= '<ul>' . $cells . '</ul>';
    }
    return '<div class="s203-pitch" aria-hidden="true">' . $html . '</div>';
}

function s203_match_players(array $m, int $max = 12): string
{
    $set = array_filter($m['players'], fn ($p) => (float) $p['rating'] > 0);
    usort($set, fn ($a, $b) => (float) $b['rating'] <=> (float) $a['rating']);
    $rows = array();
    foreach (array_slice($set, 0, $max) as $p) {
        $photo = $p['photo'] !== '' ? '<img class="s203-face" src="' . esc_url($p['photo']) . '" alt="" width="32" height="32" loading="lazy" decoding="async">' : '';
        $rows[] = array('<span class="s203-footballer">' . $photo . '<span><b>' . esc_html($p['name']) . '</b><small>' . esc_html($m['event'][$p['side']]['name']) . '</small></span></span>', '<b>' . esc_html(s203_number($p['rating'], 1)) . '</b>', (string) (int) $p['mins'], (int) $p['goals'] . '/' . (int) $p['assists'], (int) $p['shots_on'] . '/' . (int) $p['shots'], (string) (int) $p['key_passes']);
    }
    return $rows ? s203_table(array('Cầu thủ', 'Điểm', 'Phút', 'Bàn/kiến tạo', 'Trúng đích/sút', 'Chuyền tạo cơ hội'), $rows) : '';
}

function s203_chance(array $percent, array $names): string
{
    $html = '';
    foreach (array('home', 'draw', 'away') as $i => $side) {
        $html .= '<li class="s203-likelihood-' . $side . '"><b>' . round($percent[$i]) . '%</b><span>' . esc_html($names[$i]) . '</span><meter min="0" max="100" value="' . round($percent[$i]) . '"></meter></li>';
    }
    return '<ul class="s203-likelihood">' . $html . '</ul>';
}

function s203_h2h_count(array $m): array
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

function s203_h2h_row(array $e): string
{
    $row = s203_ui_event($e);
    if (str_contains(wp_strip_all_tags($row), s203_time('d/m', (int) $e['ts']))) {
        return $row;
    }
    return '<div class="s203-h2h-one"><time class="s203-h2h-day" datetime="' . esc_attr(s203_time('Y-m-d', (int) $e['ts'])) . '">' . esc_html(s203_time('d/m/Y', (int) $e['ts'])) . '</time>' . $row . '</div>';
}

function s203_h2h(array $m, int $max = 8): string
{
    $n = s203_h2h_count($m);
    if (!$n['all']) {
        return '';
    }
    return '<div class="s203-h2h"><p class="s203-h2h-sum"><b>' . $n['home'] . '</b><span>' . esc_html($m['event']['home']['name']) . ' thắng</span><b>' . $n['draw'] . '</b><span>hoà</span><b>' . $n['away'] . '</b><span>' . esc_html($m['event']['away']['name']) . ' thắng</span></p><div class="s203-grouping-list">' . implode('', array_map('s203_h2h_row', array_slice(s203_event_pick($m['h2h'], 'ft'), 0, $max))) . '</div></div>';
}

function s203_match_form(array $m): string
{
    $html = '';
    foreach (array('home', 'away') as $side) {
        $rows = '';
        foreach (array_slice($m['form'][$side], 0, 5) as $f) {
            $rows .= '<li>' . esc_html($f['day'] !== '' ? s203_time('d/m', (int) strtotime($f['day'])) : '') . ' <b>' . esc_html($f['score']) . '</b> <small>' . ($f['home'] ? 'sân nhà' : 'sân khách') . '</small></li>';
        }
        $html .= $rows === '' ? '' : '<div><h3>' . esc_html($m['event'][$side]['name']) . '</h3>' . s203_form_marks(array_column(array_slice($m['form'][$side], 0, 5), 'res')) . '<ul class="s203-request-list">' . $rows . '</ul></div>';
    }
    return $html === '' ? '' : '<div class="s203-request-two">' . $html . '</div>';
}

function s203_match_head(array $m): string
{
    $e = $m['event'];
    $side = fn (array $t) => '<div class="s203-scoreline-team">' . s203_logo($t, 72) . '<h2>' . ($t['url'] !== '' ? '<a href="' . esc_url($t['url']) . '">' . esc_html($t['name']) . '</a>' : esc_html($t['name'])) . '</h2></div>';
    $meta = array_filter(array($e['round'], s203_time('H:i d/m/Y', $e['ts']), $e['venue'], $m['referee'] !== '' ? 'Trọng tài ' . $m['referee'] : ''));
    return '<div class="s203-scoreline s203-is-' . $e['state'] . '"><p class="s203-scoreline-league">' . ($e['league']['url'] !== '' ? '<a href="' . esc_url($e['league']['url']) . '">' . esc_html($e['league']['name']) . '</a>' : esc_html($e['league']['name'])) . '</p><div class="s203-scoreline-row">' . $side($e['home']) . '<div class="s203-scoreline-mid"><strong>' . esc_html($e['state'] === 'ns' ? s203_time('H:i', $e['ts']) : s203_event_score($e)) . '</strong><span>' . esc_html($e['state'] === 'ns' ? s203_day_label(s203_time('Y-m-d', $e['ts'])) : $e['label']) . '</span>' . ($e['note'] !== '' ? '<small>' . esc_html($e['note']) . '</small>' : '') . '</div>' . $side($e['away']) . '</div><p class="s203-scoreline-meta">' . esc_html(implode(' · ', $meta)) . '</p></div>';
}
