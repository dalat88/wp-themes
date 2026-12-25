<?php
defined('ABSPATH') || exit;

function s278_top_leagues(): array
{
    $all = s278_fb_leagues()['items'];
    $out = array();
    foreach (S278_SITE['top_leagues'] as $id) {
        if (isset($all[$id])) {
            $out[$id] = $all[$id];
        }
    }
    return $out;
}

function s278_league_tabs(string $view, int $here): string
{
    $tabs = array();
    foreach (s278_top_leagues() as $id => $l) {
        $tabs[] = array($l['name'], s278_url($view, array($id, $l['name'])), $id === $here);
    }
    return s278_tabs($tabs, 'Chọn giải');
}

function s278_league_pick(string $view, array $args, string $tail): ?array
{
    if (!empty($args['league'])) {
        return $tail === '' ? array((int) $args['league'], false) : null;
    }
    if ($tail === '') {
        return array((int) S278_SITE['top_leagues'][0], false);
    }
    [$id, $slug] = s278_tail_id($tail);
    $league = $id ? (s278_fb_leagues()['items'][$id] ?? null) : null;
    if (!$league && $id && s278_fb_leagues()['items']) {
        return null;
    }
    if ($league && $slug !== s278_slug($league['name'])) {
        return array($id, true, 'go' => s278_url($view, array($id, $league['name'])));
    }
    return $id ? array($id, true) : null;
}

function s278_rank_table(array $group, int $league, int $max = 0, bool $wide = true): string
{
    $rows = '';
    foreach ($group['rows'] as $i => $r) {
        if ($max && $i >= $max) {
            break;
        }
        $gd = (int) $r['gd'];
        $rows .= '<tr' . ($r['zone'][0] !== '' ? ' class="s278-zone-' . $r['zone'][0] . '"' : '') . '><td class="s278-rank-no">' . (int) $r['rk'] . '</td><th scope="row">' . s278_who($r['team']) . '</th><td>' . (int) $r['pl'] . '</td>'
            . ($wide ? '<td class="s278-large">' . (int) $r['w'] . '</td><td class="s278-large">' . (int) $r['d'] . '</td><td class="s278-large">' . (int) $r['l'] . '</td><td class="s278-large">' . (int) $r['gf'] . ':' . (int) $r['ga'] . '</td>' : '')
            . '<td>' . ($gd > 0 ? '+' : '') . $gd . '</td><td class="s278-rank-points">' . (int) $r['pts'] . '</td>' . ($wide ? '<td class="s278-large">' . s278_form_marks($r['form']) . '</td>' : '') . '</tr>';
    }
    return '<div class="s278-swipe"><table class="s278-rank">' . ($group['name'] !== '' && preg_match('/^(?:Bảng|Hạng|Miền|Khu vực|Các đội) /u', $group['name']) ? '<caption>' . esc_html($group['name']) . '</caption>' : '') . '<thead><tr><th scope="col"><abbr title="Thứ hạng">#</abbr></th><th scope="col">Đội</th><th scope="col"><abbr title="Số trận">Tr</abbr></th>'
        . ($wide ? '<th scope="col" class="s278-large"><abbr title="Thắng">T</abbr></th><th scope="col" class="s278-large"><abbr title="Hoà">H</abbr></th><th scope="col" class="s278-large"><abbr title="Thua">B</abbr></th><th scope="col" class="s278-large">Bàn</th>' : '')
        . '<th scope="col"><abbr title="Hiệu số">HS</abbr></th><th scope="col">Điểm</th>' . ($wide ? '<th scope="col" class="s278-large">5 trận</th>' : '') . '</tr></thead><tbody>' . $rows . '</tbody></table></div>';
}

function s278_rank_keys(array $group): string
{
    $keys = array();
    foreach ($group['rows'] as $r) {
        if ($r['zone'][0] !== '') {
            $keys[$r['zone'][1]] = $r['zone'][0];
        }
    }
    $html = '';
    foreach ($keys as $name => $kind) {
        $html .= '<li class="s278-key-' . $kind . '">' . esc_html((string) $name) . '</li>';
    }
    return $html === '' ? '' : '<ul class="s278-keys">' . $html . '</ul>';
}

function s278_rank_all(array $table): string
{
    $html = '';
    foreach ($table['items'] as $group) {
        $html .= '<div class="s278-rank-box">' . s278_rank_table($group, (int) $table['league']['id']) . '</div>';
    }
    return $html === '' ? s278_state($table, 'Giải này chưa có bảng xếp hạng ở mùa hiện tại.') : s278_state($table, '') . (count($table['items']) > 1 ? '<div class="s278-rank-many">' . $html . '</div>' : $html) . s278_rank_keys($table['items'][0]);
}

function s278_view_leagues(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $list = s278_fb_leagues();
    $lands = array();
    foreach ($list['items'] as $l) {
        $lands[$l['country']][] = $l;
    }
    uksort($lands, fn ($a, $b) => strnatcasecmp(remove_accents($a), remove_accents($b)));
    $link = fn ($l) => '<a href="' . esc_url($l['url'] ?: s278_url('standings', array($l['id'], $l['name']))) . '" data-find="' . esc_attr(remove_accents(mb_strtolower($l['name'] . ' ' . $l['country']))) . '">' . esc_html($l['name']) . '</a>';
    $top = '';
    foreach (s278_top_leagues() as $l) {
        $top .= '<a class="s278-tourney-card" href="' . esc_url($l['url'] ?: s278_url('standings', array($l['id'], $l['name']))) . '">' . ($l['logo'] !== '' ? '<img src="' . esc_url($l['logo']) . '" alt="" width="40" height="40" loading="lazy" decoding="async">' : '') . '<b>' . esc_html($l['name']) . '</b><small>' . esc_html($l['country']) . '</small></a>';
    }
    $html = '';
    foreach ($lands as $land => $items) {
        $flag = $items[0]['flag'] !== '' ? s278_flag($items[0]['flag'], (string) $land) : '';
        $html .= '<details class="s278-land" data-group><summary>' . $flag . '<span>' . esc_html((string) $land) . '</span><small>' . count($items) . '</small></summary><div class="s278-land-list">' . implode('', array_map($link, $items)) . '</div></details>';
    }
    return array('html' => '<div class="s278-tourney-cards">' . $top . '</div>' . s278_state($list, 'Nguồn chưa trả danh mục giải.') . '<div data-board><div class="s278-finder"><label class="s278-finder-find">' . s278_icon('search', 18) . '<span class="s278-sr">Tìm giải</span><input type="search" data-find-input placeholder="Tìm trong ' . count($list['items']) . ' giải" autocomplete="off"></label></div><div class="s278-lands">' . $html . '</div><p class="s278-listing-none" data-none hidden>Không có giải nào khớp.</p></div>', 'ttl' => 3600);
}

function s278_league_links(int $id, string $name, string $here): string
{
    $tabs = array();
    foreach (array('league' => 'Tổng quan', 'rounds' => 'Vòng đấu', 'standings' => 'Bảng xếp hạng', 'scorers' => 'Ghi bàn', 'stats' => 'Số liệu', 'form' => 'Phong độ') as $view => $label) {
        $tabs[] = array($label, s278_url($view, array($id, $name)), $view === $here);
    }
    return s278_tabs($tabs, 'Mục của ' . $name);
}

function s278_view_league(array $args, string $tail): ?array
{
    if ($tail === '' && empty($args['league'])) {
        $go = s278_url('leagues');
        return $go !== '' ? array('go' => $go) : s278_view_leagues($args, $tail);
    }
    $pick = s278_league_pick('league', $args, $tail);
    if (!$pick || isset($pick['go'])) {
        return $pick;
    }
    $id = $pick[0];
    $season = s278_fb_league($id);
    $table = s278_fb_table($id);
    $name = $table['items'] || !$season['items'] ? $table['league']['name'] : $season['league']['name'];
    $live = s278_event_pick($season['items'], 'live');
    $next = array_slice(s278_event_pick($season['items'], 'ns'), 0, 10);
    $done = array_reverse(array_slice(s278_event_pick($season['items'], 'ft'), -10));
    $n = s278_fb_totals($season['items']);
    $links = s278_league_links($id, $name, 'league');
    $year = s278_fb_season_name($id, $season['season']);
    $more = s278_url('standings', array($id, $name));
    $rank = $more !== '' ? s278_rank_table($table['items'][0] ?? array('rows' => array(), 'name' => ''), $id, 10, false) : implode('', array_map(fn ($group) => s278_rank_table($group, $id, 0, false), $table['items']));
    return array(
        'html' => $links . s278_state($season, '') . ($n['done'] ? s278_numbers(array(array('Mùa', preg_replace('/^20(?=\d\d\/)/', '', $year)), array('Trận đã đá', $n['done']), array('Bàn thắng', $n['goals']), array('Bàn mỗi trận', s278_number($n['goals'] / $n['done'], 2)))) : '') . s278_fb_open($season['items'])
            . '<div class="s278-two"><div>' . ($live ? s278_section('Đang đá', s278_by_day($live)) : '') . s278_section('Sắp tới', $next ? s278_by_day($next) : s278_none($season, 'Giải chưa có trận nào sắp diễn ra.'), s278_url('rounds', array($id, $name)), 'Từng vòng') . s278_section('Vừa xong', $done ? s278_by_day($done, true) : '') . '</div><div>'
            . s278_section('Bảng xếp hạng', $table['items'] ? $rank : s278_state($table, 'Giải này không có bảng xếp hạng.'), $more, 'Đầy đủ') . '</div></div>',
        'index' => (bool) ($season['items'] || $table['items']),
    ) + ($pick[1] ? array('title' => $name . ' ' . $year, 'lead' => 'Lịch đấu, kết quả và thứ hạng ' . $name . ' mùa ' . $year . '.', 'crumbs' => array(array(get_the_title(s278_view_page(s278_view_key('leagues') ?: s278_view_key('league'))), s278_url('leagues') ?: s278_url('league')))) : array());
}

function s278_scorer_table(array $items, int $max = 0): string
{
    $rows = array();
    foreach ($max ? array_slice($items, 0, $max) : $items as $i => $p) {
        $photo = $p['photo'] !== '' ? '<img class="s278-face" src="' . esc_url($p['photo']) . '" alt="" width="32" height="32" loading="lazy" decoding="async">' : '';
        $rows[] = array(
            '<span class="s278-kicker"><i>' . ($i + 1) . '</i>' . $photo . '<span><b>' . esc_html($p['name']) . '</b><small>' . esc_html($p['club']['name']) . '</small></span></span>',
            '<b>' . (int) $p['goals'] . '</b>', (string) (int) $p['assists'], (string) (int) $p['apps'], (int) $p['goals'] ? s278_number((int) $p['mins'] / (int) $p['goals']) : '–',
        );
    }
    return s278_table(array('Cầu thủ', 'Bàn', 'Kiến tạo', 'Trận', 'Phút/bàn'), $rows, 's278-scorers');
}

function s278_view_scorers(array $args, string $tail): ?array
{
    $pick = s278_league_pick('scorers', $args, $tail);
    if (!$pick || isset($pick['go'])) {
        return $pick;
    }
    if ($tail === '' && empty($args['league'])) {
        foreach (array_slice(S278_SITE['top_leagues'], 0, 4) as $id) {
            if (s278_fb_scorers((int) $id)['items']) {
                $pick[0] = (int) $id;
                break;
            }
        }
    }
    $list = s278_fb_scorers($pick[0]);
    $name = $list['league']['name'];
    $year = s278_fb_season_name($pick[0], $list['season']);
    return array(
        'html' => s278_league_tabs('scorers', $pick[0]) . '<h2 class="s278-view-name">' . esc_html($name) . ' <small>mùa ' . esc_html($year) . '</small></h2>' . s278_fb_late($list) . ($list['items'] ? s278_state($list, '') . s278_scorer_table($list['items']) : s278_state($list, 'Nguồn chưa công bố danh sách ghi bàn của ' . $name . '.')),
        'index' => (bool) $list['items'], 'ttl' => 900,
    ) + ($pick[1] ? array('title' => 'Vua phá lưới ' . $name . ' ' . $year, 'lead' => 'Số bàn, kiến tạo và số phút cho mỗi bàn ở ' . $name . '.') : array());
}

function s278_match_stats(array $m): string
{
    $html = '';
    foreach ($m['stats'] as $s) {
        $a = (float) str_replace('%', '', $s['home']);
        $b = (float) str_replace('%', '', $s['away']);
        $sum = $a + $b;
        $html .= '<div class="s278-headtohead"><b>' . esc_html($s['home']) . '</b><span>' . esc_html($s['name']) . '</span><b>' . esc_html($s['away']) . '</b><meter min="0" max="100" value="' . ($sum > 0 ? round(100 * $a / $sum) : 50) . '" aria-label="' . esc_attr($s['name'] . ': ' . $s['home'] . ' và ' . $s['away']) . '"></meter></div>';
    }
    return $html;
}

function s278_match_events(array $m): string
{
    $html = '';
    foreach ($m['events'] as $e) {
        $html .= '<li class="s278-beat s278-beat-' . $e['side'] . ' s278-beat-' . $e['kind'] . '"><time>' . esc_html($e['min']) . '</time><span><b>' . esc_html($e['player']) . '</b><small>' . esc_html($e['text'] . ($e['other'] !== '' ? ($e['kind'] === 'goal' ? ', kiến tạo ' : ', ') . $e['other'] : '')) . '</small></span></li>';
    }
    return $html === '' ? '' : '<ol class="s278-beats">' . $html . '</ol>';
}

function s278_match_lineups(array $m): string
{
    $html = '';
    foreach (array('home', 'away') as $side) {
        $set = $m['lineups'][$side] ?? null;
        if (!$set || !$set['xi']) {
            continue;
        }
        $list = fn (array $rows) => implode('', array_map(fn ($r) => '<li><i>' . esc_html((string) ($r['num'] ?? '')) . '</i>' . esc_html((string) ($r['name'] ?? '')) . ' <small>' . (array('G' => 'Thủ môn', 'D' => 'Hậu vệ', 'M' => 'Tiền vệ', 'F' => 'Tiền đạo')[$r['pos'] ?? ''] ?? '') . '</small></li>', $rows));
        $html .= '<div class="s278-squad"><h3>' . esc_html($m['event'][$side]['name']) . ' <small>' . esc_html($set['shape']) . '</small></h3>' . s278_pitch($set) . '<ol class="s278-squad-list">' . $list($set['xi']) . '</ol>' . ($set['subs'] ? '<details><summary>Dự bị (' . count($set['subs']) . ')</summary><ol class="s278-squad-list">' . $list($set['subs']) . '</ol></details>' : '') . ($set['coach'] !== '' ? '<p class="s278-squad-coach">Huấn luyện viên: ' . esc_html($set['coach']) . '</p>' : '') . '</div>';
    }
    return $html === '' ? '' : '<div class="s278-squads">' . $html . '</div>';
}

function s278_short_name(string $name): string
{
    $family = array('Nguyen', 'Tran', 'Le', 'Pham', 'Hoang', 'Huynh', 'Phan', 'Bui', 'Dinh', 'Doan', 'Luong', 'Truong', 'Duong', 'Trinh', 'Ngo');
    $words = explode(' ', trim($name));
    while (count($words) > 2 && in_array(end($words), $family, true) && !in_array($words[0], $family, true)) {
        array_pop($words);
    }
    return (string) end($words);
}

function s278_pitch(array $set): string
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
            $cells .= '<li><i>' . esc_html((string) ($r['num'] ?? '')) . '</i><span>' . esc_html(s278_short_name((string) $r['name'])) . '</span></li>';
        }
        $html .= '<ul>' . $cells . '</ul>';
    }
    return '<div class="s278-pitch" aria-hidden="true">' . $html . '</div>';
}

function s278_match_players(array $m, int $max = 12): string
{
    $set = array_filter($m['players'], fn ($p) => (float) $p['rating'] > 0);
    usort($set, fn ($a, $b) => (float) $b['rating'] <=> (float) $a['rating']);
    $rows = array();
    foreach (array_slice($set, 0, $max) as $p) {
        $photo = $p['photo'] !== '' ? '<img class="s278-face" src="' . esc_url($p['photo']) . '" alt="" width="32" height="32" loading="lazy" decoding="async">' : '';
        $rows[] = array('<span class="s278-kicker">' . $photo . '<span><b>' . esc_html($p['name']) . '</b><small>' . esc_html($m['event'][$p['side']]['name']) . '</small></span></span>', '<b>' . esc_html(s278_number($p['rating'], 1)) . '</b>', (string) (int) $p['mins'], (int) $p['goals'] . '/' . (int) $p['assists'], (int) $p['shots_on'] . '/' . (int) $p['shots'], (string) (int) $p['key_passes']);
    }
    return $rows ? s278_table(array('Cầu thủ', 'Điểm', 'Phút', 'Bàn/kiến tạo', 'Trúng đích/sút', 'Chuyền tạo cơ hội'), $rows) : '';
}

function s278_chance(array $percent, array $names): string
{
    $html = '';
    foreach (array('home', 'draw', 'away') as $i => $side) {
        $html .= '<li class="s278-possibility-' . $side . '"><b>' . round($percent[$i]) . '%</b><span>' . esc_html($names[$i]) . '</span><meter min="0" max="100" value="' . round($percent[$i]) . '"></meter></li>';
    }
    return '<ul class="s278-possibility">' . $html . '</ul>';
}

function s278_h2h_count(array $m): array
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

function s278_h2h_row(array $e): string
{
    $row = s278_ui_event($e);
    if (str_contains(wp_strip_all_tags($row), s278_time('d/m', (int) $e['ts']))) {
        return $row;
    }
    return '<div class="s278-h2h-one"><time class="s278-h2h-day" datetime="' . esc_attr(s278_time('Y-m-d', (int) $e['ts'])) . '">' . esc_html(s278_time('d/m/Y', (int) $e['ts'])) . '</time>' . $row . '</div>';
}

function s278_h2h(array $m, int $max = 8): string
{
    $n = s278_h2h_count($m);
    if (!$n['all']) {
        return '';
    }
    return '<div class="s278-h2h"><p class="s278-h2h-sum"><b>' . $n['home'] . '</b><span>' . esc_html($m['event']['home']['name']) . ' thắng</span><b>' . $n['draw'] . '</b><span>hoà</span><b>' . $n['away'] . '</b><span>' . esc_html($m['event']['away']['name']) . ' thắng</span></p><div class="s278-grouping-list">' . implode('', array_map('s278_h2h_row', array_slice(s278_event_pick($m['h2h'], 'ft'), 0, $max))) . '</div></div>';
}

function s278_match_form(array $m): string
{
    $html = '';
    foreach (array('home', 'away') as $side) {
        $rows = '';
        foreach (array_slice($m['form'][$side], 0, 5) as $f) {
            $rows .= '<li>' . esc_html($f['day'] !== '' ? s278_time('d/m', (int) strtotime($f['day'])) : '') . ' <b>' . esc_html($f['score']) . '</b> <small>' . ($f['home'] ? 'sân nhà' : 'sân khách') . '</small></li>';
        }
        $html .= $rows === '' ? '' : '<div><h3>' . esc_html($m['event'][$side]['name']) . '</h3>' . s278_form_marks(array_column(array_slice($m['form'][$side], 0, 5), 'res')) . '<ul class="s278-blank-list">' . $rows . '</ul></div>';
    }
    return $html === '' ? '' : '<div class="s278-blank-two">' . $html . '</div>';
}
