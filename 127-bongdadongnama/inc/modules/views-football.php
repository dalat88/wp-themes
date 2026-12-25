<?php
defined('ABSPATH') || exit;

function s295_top_leagues(): array
{
    $all = s295_fb_leagues()['items'];
    $out = array();
    foreach (S295_SITE['top_leagues'] as $id) {
        if (isset($all[$id])) {
            $out[$id] = $all[$id];
        }
    }
    return $out;
}

function s295_league_tabs(string $view, int $here): string
{
    $tabs = array();
    foreach (s295_top_leagues() as $id => $l) {
        $tabs[] = array($l['name'], s295_url($view, array($id, $l['name'])), $id === $here);
    }
    return s295_tabs($tabs, 'Chọn giải');
}

function s295_league_pick(string $view, array $args, string $tail): ?array
{
    if (!empty($args['league'])) {
        return $tail === '' ? array((int) $args['league'], false) : null;
    }
    if ($tail === '') {
        return array((int) S295_SITE['top_leagues'][0], false);
    }
    [$id, $slug] = s295_tail_id($tail);
    $league = $id ? (s295_fb_leagues()['items'][$id] ?? null) : null;
    if (!$league && $id && s295_fb_leagues()['items']) {
        return null;
    }
    if ($league && $slug !== s295_slug($league['name'])) {
        return array($id, true, 'go' => s295_url($view, array($id, $league['name'])));
    }
    return $id ? array($id, true) : null;
}

function s295_rank_table(array $group, int $league, int $max = 0, bool $wide = true): string
{
    $rows = '';
    foreach ($group['rows'] as $i => $r) {
        if ($max && $i >= $max) {
            break;
        }
        $gd = (int) $r['gd'];
        $rows .= '<tr' . ($r['zone'][0] !== '' ? ' class="s295-zone-' . $r['zone'][0] . '"' : '') . '><td class="s295-rank-no">' . (int) $r['rk'] . '</td><th scope="row">' . s295_who($r['team']) . '</th><td>' . (int) $r['pl'] . '</td>'
            . ($wide ? '<td class="s295-fullrow">' . (int) $r['w'] . '</td><td class="s295-fullrow">' . (int) $r['d'] . '</td><td class="s295-fullrow">' . (int) $r['l'] . '</td><td class="s295-fullrow">' . (int) $r['gf'] . ':' . (int) $r['ga'] . '</td>' : '')
            . '<td>' . ($gd > 0 ? '+' : '') . $gd . '</td><td class="s295-rank-points">' . (int) $r['pts'] . '</td>' . ($wide ? '<td class="s295-fullrow">' . s295_form_marks($r['form']) . '</td>' : '') . '</tr>';
    }
    return '<div class="s295-glide"><table class="s295-rank">' . ($group['name'] !== '' && preg_match('/^(?:Bảng|Hạng|Miền|Khu vực|Các đội) /u', $group['name']) ? '<caption>' . esc_html($group['name']) . '</caption>' : '') . '<thead><tr><th scope="col"><abbr title="Thứ hạng">#</abbr></th><th scope="col">Đội</th><th scope="col"><abbr title="Số trận">Tr</abbr></th>'
        . ($wide ? '<th scope="col" class="s295-fullrow"><abbr title="Thắng">T</abbr></th><th scope="col" class="s295-fullrow"><abbr title="Hoà">H</abbr></th><th scope="col" class="s295-fullrow"><abbr title="Thua">B</abbr></th><th scope="col" class="s295-fullrow">Bàn</th>' : '')
        . '<th scope="col"><abbr title="Hiệu số">HS</abbr></th><th scope="col">Điểm</th>' . ($wide ? '<th scope="col" class="s295-fullrow">5 trận</th>' : '') . '</tr></thead><tbody>' . $rows . '</tbody></table></div>';
}

function s295_rank_keys(array $group): string
{
    $keys = array();
    foreach ($group['rows'] as $r) {
        if ($r['zone'][0] !== '') {
            $keys[$r['zone'][1]] = $r['zone'][0];
        }
    }
    $html = '';
    foreach ($keys as $name => $kind) {
        $html .= '<li class="s295-key-' . $kind . '">' . esc_html((string) $name) . '</li>';
    }
    return $html === '' ? '' : '<ul class="s295-keys">' . $html . '</ul>';
}

function s295_rank_all(array $table): string
{
    $html = '';
    foreach ($table['items'] as $group) {
        $html .= '<div class="s295-rank-box">' . s295_rank_table($group, (int) $table['league']['id']) . '</div>';
    }
    return $html === '' ? s295_state($table, 'Giải này chưa có bảng xếp hạng ở mùa hiện tại.') : s295_state($table, '') . (count($table['items']) > 1 ? '<div class="s295-rank-many">' . $html . '</div>' : $html) . s295_rank_keys($table['items'][0]);
}

function s295_view_leagues(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $list = s295_fb_leagues();
    $lands = array();
    foreach ($list['items'] as $l) {
        $lands[$l['country']][] = $l;
    }
    uksort($lands, fn ($a, $b) => strnatcasecmp(remove_accents($a), remove_accents($b)));
    $link = fn ($l) => '<a href="' . esc_url($l['url'] ?: s295_url('standings', array($l['id'], $l['name']))) . '" data-find="' . esc_attr(remove_accents(mb_strtolower($l['name'] . ' ' . $l['country']))) . '">' . esc_html($l['name']) . '</a>';
    $top = '';
    foreach (s295_top_leagues() as $l) {
        $top .= '<a class="s295-tourney-card" href="' . esc_url($l['url'] ?: s295_url('standings', array($l['id'], $l['name']))) . '">' . ($l['logo'] !== '' ? '<img src="' . esc_url($l['logo']) . '" alt="" width="40" height="40" loading="lazy" decoding="async">' : '') . '<b>' . esc_html($l['name']) . '</b><small>' . esc_html($l['country']) . '</small></a>';
    }
    $html = '';
    foreach ($lands as $land => $items) {
        $flag = $items[0]['flag'] !== '' ? s295_flag($items[0]['flag'], (string) $land) : '';
        $html .= '<details class="s295-land" data-group><summary>' . $flag . '<span>' . esc_html((string) $land) . '</span><small>' . count($items) . '</small></summary><div class="s295-land-list">' . implode('', array_map($link, $items)) . '</div></details>';
    }
    return array('html' => '<div class="s295-tourney-cards">' . $top . '</div>' . s295_state($list, 'Nguồn chưa trả danh mục giải.') . '<div data-board><div class="s295-sifter"><label class="s295-sifter-find">' . s295_icon('search', 18) . '<span class="s295-sr">Tìm giải</span><input type="search" data-find-input placeholder="Tìm trong ' . count($list['items']) . ' giải" autocomplete="off"></label></div><div class="s295-lands">' . $html . '</div><p class="s295-listing-none" data-none hidden>Không có giải nào khớp.</p></div>', 'ttl' => 3600);
}

function s295_league_links(int $id, string $name, string $here): string
{
    $tabs = array();
    foreach (array('league' => 'Tổng quan', 'rounds' => 'Vòng đấu', 'standings' => 'Bảng xếp hạng', 'scorers' => 'Ghi bàn', 'stats' => 'Số liệu', 'form' => 'Phong độ') as $view => $label) {
        $tabs[] = array($label, s295_url($view, array($id, $name)), $view === $here);
    }
    return s295_tabs($tabs, 'Mục của ' . $name);
}

function s295_view_league(array $args, string $tail): ?array
{
    if ($tail === '' && empty($args['league'])) {
        $go = s295_url('leagues');
        return $go !== '' ? array('go' => $go) : s295_view_leagues($args, $tail);
    }
    $pick = s295_league_pick('league', $args, $tail);
    if (!$pick || isset($pick['go'])) {
        return $pick;
    }
    $id = $pick[0];
    $season = s295_fb_league($id);
    $table = s295_fb_table($id);
    $name = $table['items'] || !$season['items'] ? $table['league']['name'] : $season['league']['name'];
    $live = s295_event_pick($season['items'], 'live');
    $next = array_slice(s295_event_pick($season['items'], 'ns'), 0, 10);
    $done = array_reverse(array_slice(s295_event_pick($season['items'], 'ft'), -10));
    $n = s295_fb_totals($season['items']);
    $links = s295_league_links($id, $name, 'league');
    $year = s295_fb_season_name($id, $season['season']);
    $more = s295_url('standings', array($id, $name));
    $rank = $more !== '' ? s295_rank_table($table['items'][0] ?? array('rows' => array(), 'name' => ''), $id, 10, false) : implode('', array_map(fn ($group) => s295_rank_table($group, $id, 0, false), $table['items']));
    return array(
        'html' => $links . s295_state($season, '') . ($n['done'] ? s295_numbers(array(array('Mùa', preg_replace('/^20(?=\d\d\/)/', '', $year)), array('Trận đã đá', $n['done']), array('Bàn thắng', $n['goals']), array('Bàn mỗi trận', s295_number($n['goals'] / $n['done'], 2)))) : '') . s295_fb_open($season['items'])
            . '<div class="s295-two"><div>' . ($live ? s295_section('Đang đá', s295_by_day($live)) : '') . s295_section('Sắp tới', $next ? s295_by_day($next) : s295_none($season, 'Giải chưa có trận nào sắp diễn ra.'), s295_url('rounds', array($id, $name)), 'Từng vòng') . s295_section('Vừa xong', $done ? s295_by_day($done, true) : '') . '</div><div>'
            . s295_section('Bảng xếp hạng', $table['items'] ? $rank : s295_state($table, 'Giải này không có bảng xếp hạng.'), $more, 'Đầy đủ') . '</div></div>',
        'index' => (bool) ($season['items'] || $table['items']),
    ) + ($pick[1] ? array('title' => $name . ' ' . $year, 'lead' => 'Lịch đấu, kết quả và thứ hạng ' . $name . ' mùa ' . $year . '.', 'crumbs' => array(array(get_the_title(s295_view_page(s295_view_key('leagues') ?: s295_view_key('league'))), s295_url('leagues') ?: s295_url('league')))) : array());
}

function s295_scorer_table(array $items, int $max = 0): string
{
    $rows = array();
    foreach ($max ? array_slice($items, 0, $max) : $items as $i => $p) {
        $photo = $p['photo'] !== '' ? '<img class="s295-face" src="' . esc_url($p['photo']) . '" alt="" width="32" height="32" loading="lazy" decoding="async">' : '';
        $rows[] = array(
            '<span class="s295-playerbox"><i>' . ($i + 1) . '</i>' . $photo . '<span><b>' . esc_html($p['name']) . '</b><small>' . esc_html($p['club']['name']) . '</small></span></span>',
            '<b>' . (int) $p['goals'] . '</b>', (string) (int) $p['assists'], (string) (int) $p['apps'], (int) $p['goals'] ? s295_number((int) $p['mins'] / (int) $p['goals']) : '–',
        );
    }
    return s295_table(array('Cầu thủ', 'Bàn', 'Kiến tạo', 'Trận', 'Phút/bàn'), $rows, 's295-scorers');
}

function s295_view_scorers(array $args, string $tail): ?array
{
    $pick = s295_league_pick('scorers', $args, $tail);
    if (!$pick || isset($pick['go'])) {
        return $pick;
    }
    if ($tail === '' && empty($args['league'])) {
        foreach (array_slice(S295_SITE['top_leagues'], 0, 4) as $id) {
            if (s295_fb_scorers((int) $id)['items']) {
                $pick[0] = (int) $id;
                break;
            }
        }
    }
    $list = s295_fb_scorers($pick[0]);
    $name = $list['league']['name'];
    $year = s295_fb_season_name($pick[0], $list['season']);
    return array(
        'html' => s295_league_tabs('scorers', $pick[0]) . '<h2 class="s295-view-name">' . esc_html($name) . ' <small>mùa ' . esc_html($year) . '</small></h2>' . s295_fb_late($list) . ($list['items'] ? s295_state($list, '') . s295_scorer_table($list['items']) : s295_state($list, 'Nguồn chưa công bố danh sách ghi bàn của ' . $name . '.')),
        'index' => (bool) $list['items'], 'ttl' => 900,
    ) + ($pick[1] ? array('title' => 'Vua phá lưới ' . $name . ' ' . $year, 'lead' => 'Số bàn, kiến tạo và số phút cho mỗi bàn ở ' . $name . '.') : array());
}

function s295_match_stats(array $m): string
{
    $html = '';
    foreach ($m['stats'] as $s) {
        $a = (float) str_replace('%', '', $s['home']);
        $b = (float) str_replace('%', '', $s['away']);
        $sum = $a + $b;
        $html .= '<div class="s295-rivalry"><b>' . esc_html($s['home']) . '</b><span>' . esc_html($s['name']) . '</span><b>' . esc_html($s['away']) . '</b><meter min="0" max="100" value="' . ($sum > 0 ? round(100 * $a / $sum) : 50) . '" aria-label="' . esc_attr($s['name'] . ': ' . $s['home'] . ' và ' . $s['away']) . '"></meter></div>';
    }
    return $html;
}

function s295_match_events(array $m): string
{
    $html = '';
    foreach ($m['events'] as $e) {
        $html .= '<li class="s295-beat s295-beat-' . $e['side'] . ' s295-beat-' . $e['kind'] . '"><time>' . esc_html($e['min']) . '</time><span><b>' . esc_html($e['player']) . '</b><small>' . esc_html($e['text'] . ($e['other'] !== '' ? ($e['kind'] === 'goal' ? ', kiến tạo ' : ', ') . $e['other'] : '')) . '</small></span></li>';
    }
    return $html === '' ? '' : '<ol class="s295-beats">' . $html . '</ol>';
}

function s295_match_lineups(array $m): string
{
    $html = '';
    foreach (array('home', 'away') as $side) {
        $set = $m['lineups'][$side] ?? null;
        if (!$set || !$set['xi']) {
            continue;
        }
        $list = fn (array $rows) => implode('', array_map(fn ($r) => '<li><i>' . esc_html((string) ($r['num'] ?? '')) . '</i>' . esc_html((string) ($r['name'] ?? '')) . ' <small>' . (array('G' => 'Thủ môn', 'D' => 'Hậu vệ', 'M' => 'Tiền vệ', 'F' => 'Tiền đạo')[$r['pos'] ?? ''] ?? '') . '</small></li>', $rows));
        $html .= '<div class="s295-squad"><h3>' . esc_html($m['event'][$side]['name']) . ' <small>' . esc_html($set['shape']) . '</small></h3>' . s295_pitch($set) . '<ol class="s295-squad-list">' . $list($set['xi']) . '</ol>' . ($set['subs'] ? '<details><summary>Dự bị (' . count($set['subs']) . ')</summary><ol class="s295-squad-list">' . $list($set['subs']) . '</ol></details>' : '') . ($set['coach'] !== '' ? '<p class="s295-squad-coach">Huấn luyện viên: ' . esc_html($set['coach']) . '</p>' : '') . '</div>';
    }
    return $html === '' ? '' : '<div class="s295-squads">' . $html . '</div>';
}

function s295_short_name(string $name): string
{
    $family = array('Nguyen', 'Tran', 'Le', 'Pham', 'Hoang', 'Huynh', 'Phan', 'Bui', 'Dinh', 'Doan', 'Luong', 'Truong', 'Duong', 'Trinh', 'Ngo');
    $words = explode(' ', trim($name));
    while (count($words) > 2 && in_array(end($words), $family, true) && !in_array($words[0], $family, true)) {
        array_pop($words);
    }
    return (string) end($words);
}

function s295_pitch(array $set): string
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
            $cells .= '<li><i>' . esc_html((string) ($r['num'] ?? '')) . '</i><span>' . esc_html(s295_short_name((string) $r['name'])) . '</span></li>';
        }
        $html .= '<ul>' . $cells . '</ul>';
    }
    return '<div class="s295-pitch" aria-hidden="true">' . $html . '</div>';
}

function s295_match_players(array $m, int $max = 12): string
{
    $set = array_filter($m['players'], fn ($p) => (float) $p['rating'] > 0);
    usort($set, fn ($a, $b) => (float) $b['rating'] <=> (float) $a['rating']);
    $rows = array();
    foreach (array_slice($set, 0, $max) as $p) {
        $photo = $p['photo'] !== '' ? '<img class="s295-face" src="' . esc_url($p['photo']) . '" alt="" width="32" height="32" loading="lazy" decoding="async">' : '';
        $rows[] = array('<span class="s295-playerbox">' . $photo . '<span><b>' . esc_html($p['name']) . '</b><small>' . esc_html($m['event'][$p['side']]['name']) . '</small></span></span>', '<b>' . esc_html(s295_number($p['rating'], 1)) . '</b>', (string) (int) $p['mins'], (int) $p['goals'] . '/' . (int) $p['assists'], (int) $p['shots_on'] . '/' . (int) $p['shots'], (string) (int) $p['key_passes']);
    }
    return $rows ? s295_table(array('Cầu thủ', 'Điểm', 'Phút', 'Bàn/kiến tạo', 'Trúng đích/sút', 'Chuyền tạo cơ hội'), $rows) : '';
}

function s295_chance(array $percent, array $names): string
{
    $html = '';
    foreach (array('home', 'draw', 'away') as $i => $side) {
        $html .= '<li class="s295-probability-' . $side . '"><b>' . round($percent[$i]) . '%</b><span>' . esc_html($names[$i]) . '</span><meter min="0" max="100" value="' . round($percent[$i]) . '"></meter></li>';
    }
    return '<ul class="s295-probability">' . $html . '</ul>';
}

function s295_h2h_count(array $m): array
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

function s295_h2h_row(array $e): string
{
    $row = s295_ui_event($e);
    if (str_contains(wp_strip_all_tags($row), s295_time('d/m', (int) $e['ts']))) {
        return $row;
    }
    return '<div class="s295-h2h-one"><time class="s295-h2h-day" datetime="' . esc_attr(s295_time('Y-m-d', (int) $e['ts'])) . '">' . esc_html(s295_time('d/m/Y', (int) $e['ts'])) . '</time>' . $row . '</div>';
}

function s295_h2h(array $m, int $max = 8): string
{
    $n = s295_h2h_count($m);
    if (!$n['all']) {
        return '';
    }
    return '<div class="s295-h2h"><p class="s295-h2h-sum"><b>' . $n['home'] . '</b><span>' . esc_html($m['event']['home']['name']) . ' thắng</span><b>' . $n['draw'] . '</b><span>hoà</span><b>' . $n['away'] . '</b><span>' . esc_html($m['event']['away']['name']) . ' thắng</span></p><div class="s295-family-list">' . implode('', array_map('s295_h2h_row', array_slice(s295_event_pick($m['h2h'], 'ft'), 0, $max))) . '</div></div>';
}

function s295_match_form(array $m): string
{
    $html = '';
    foreach (array('home', 'away') as $side) {
        $rows = '';
        foreach (array_slice($m['form'][$side], 0, 5) as $f) {
            $rows .= '<li>' . esc_html($f['day'] !== '' ? s295_time('d/m', (int) strtotime($f['day'])) : '') . ' <b>' . esc_html($f['score']) . '</b> <small>' . ($f['home'] ? 'sân nhà' : 'sân khách') . '</small></li>';
        }
        $html .= $rows === '' ? '' : '<div><h3>' . esc_html($m['event'][$side]['name']) . '</h3>' . s295_form_marks(array_column(array_slice($m['form'][$side], 0, 5), 'res')) . '<ul class="s295-formbox-list">' . $rows . '</ul></div>';
    }
    return $html === '' ? '' : '<div class="s295-formbox-two">' . $html . '</div>';
}

function s295_match_head(array $m): string
{
    $e = $m['event'];
    $side = fn (array $t) => '<div class="s295-scoreline-team">' . s295_logo($t, 72) . '<h2>' . ($t['url'] !== '' ? '<a href="' . esc_url($t['url']) . '">' . esc_html($t['name']) . '</a>' : esc_html($t['name'])) . '</h2></div>';
    $meta = array_filter(array($e['round'], s295_time('H:i d/m/Y', $e['ts']), $e['venue'], $m['referee'] !== '' ? 'Trọng tài ' . $m['referee'] : ''));
    return '<div class="s295-scoreline s295-is-' . $e['state'] . '"><p class="s295-scoreline-league">' . ($e['league']['url'] !== '' ? '<a href="' . esc_url($e['league']['url']) . '">' . esc_html($e['league']['name']) . '</a>' : esc_html($e['league']['name'])) . '</p><div class="s295-scoreline-row">' . $side($e['home']) . '<div class="s295-scoreline-mid"><strong>' . esc_html($e['state'] === 'ns' ? s295_time('H:i', $e['ts']) : s295_event_score($e)) . '</strong><span>' . esc_html($e['state'] === 'ns' ? s295_day_label(s295_time('Y-m-d', $e['ts'])) : $e['label']) . '</span>' . ($e['note'] !== '' ? '<small>' . esc_html($e['note']) . '</small>' : '') . '</div>' . $side($e['away']) . '</div><p class="s295-scoreline-meta">' . esc_html(implode(' · ', $meta)) . '</p></div>';
}
