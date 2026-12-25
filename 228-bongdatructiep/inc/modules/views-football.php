<?php
defined('ABSPATH') || exit;

function s241_view_live(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $live = s241_fb_live();
    $next = s241_fb_hot(1000);
    $next = s241_list(array_slice(s241_event_pick($next['items'], 'ns'), 0, 24), $next);
    $html = s241_live('live', s241_stamp($live) . ($live['items'] ? s241_board($live, '') : s241_state($live, 'Lúc này không có trận nào đang đá. Các trận gần giờ bóng lăn nhất ở ngay bên dưới.')));
    return array('html' => $html . s241_section('Sắp bóng lăn', $next['items'] ? s241_by_day($next['items']) : s241_state($next, 'Nguồn chưa có trận sắp diễn ra.'), s241_url('fixtures')), 'ttl' => 30);
}

function s241_view_results(array $args, string $tail): ?array
{
    $day = s241_day_tail($tail, -45, 0);
    if ($day === '') {
        return null;
    }
    $all = s241_fb_day($day);
    $list = s241_list(s241_event_pick($all['items'], 'ft'), $all);
    if ($tail === '' && !$list['items'] && $all['state'] !== 'error') {
        $day = s241_day(-1);
        $all = s241_fb_day($day);
        $list = s241_list(s241_event_pick($all['items'], 'ft'), $all);
    }
    $n = s241_fb_totals($list['items']);
    $open = s241_event_counts($all['items'])['unk'];
    return array(
        'html' => s241_day_nav(s241_view_key('results'), $day, -10, 0) . s241_live('results', s241_stamp($list)
            . ($n['done'] ? s241_numbers(array(array('Trận đã xong', $n['done']), array('Bàn thắng', $n['goals']), array('Bàn mỗi trận', s241_number($n['goals'] / $n['done'], 2)), array('Chủ nhà thắng', round(100 * $n['home'] / $n['done']) . '%'))) : '')
            . ($open ? s241_gap($open . ' trận chưa có tỷ số chốt', 'Nguồn chưa xác nhận kết quả cuối cùng nên các trận này không nằm trong danh sách và không được tính vào số liệu.') : '')
            . s241_board($list, 'Chưa có trận nào kết thúc trong ' . s241_day_label($day) . '.', 0, false), $day === s241_day(), $day),
        'index' => (bool) $list['items'], 'ttl' => $day === s241_day() ? 60 : 3600,
    ) + ($tail !== '' ? array('title' => 'Kết quả bóng đá ' . s241_weekday($day) . ' ' . s241_time('d/m/Y', s241_day_ts($day)), 'lead' => $n['done'] . ' trận đã chốt tỷ số.') : array());
}

function s241_top_leagues(): array
{
    $all = s241_fb_leagues()['items'];
    $out = array();
    foreach (S241_SITE['top_leagues'] as $id) {
        if (isset($all[$id])) {
            $out[$id] = $all[$id];
        }
    }
    return $out;
}

function s241_league_tabs(string $view, int $here): string
{
    $tabs = array();
    foreach (s241_top_leagues() as $id => $l) {
        $tabs[] = array($l['name'], s241_url($view, array($id, $l['name'])), $id === $here);
    }
    return s241_tabs($tabs, 'Chọn giải');
}

function s241_league_pick(string $view, array $args, string $tail): ?array
{
    if (!empty($args['league'])) {
        return $tail === '' ? array((int) $args['league'], false) : null;
    }
    if ($tail === '') {
        return array((int) S241_SITE['top_leagues'][0], false);
    }
    [$id, $slug] = s241_tail_id($tail);
    $league = $id ? (s241_fb_leagues()['items'][$id] ?? null) : null;
    if (!$league && $id && s241_fb_leagues()['items']) {
        return null;
    }
    if ($league && $slug !== s241_slug($league['name'])) {
        return array($id, true, 'go' => s241_url($view, array($id, $league['name'])));
    }
    return $id ? array($id, true) : null;
}

function s241_rank_table(array $group, int $league, int $max = 0, bool $wide = true): string
{
    $rows = '';
    foreach ($group['rows'] as $i => $r) {
        if ($max && $i >= $max) {
            break;
        }
        $gd = (int) $r['gd'];
        $rows .= '<tr' . ($r['zone'][0] !== '' ? ' class="s241-zone-' . $r['zone'][0] . '"' : '') . '><td class="s241-rank-no">' . (int) $r['rk'] . '</td><th scope="row">' . s241_who($r['team']) . '</th><td>' . (int) $r['pl'] . '</td>'
            . ($wide ? '<td class="s241-expanse">' . (int) $r['w'] . '</td><td class="s241-expanse">' . (int) $r['d'] . '</td><td class="s241-expanse">' . (int) $r['l'] . '</td><td class="s241-expanse">' . (int) $r['gf'] . ':' . (int) $r['ga'] . '</td>' : '')
            . '<td>' . ($gd > 0 ? '+' : '') . $gd . '</td><td class="s241-rank-points">' . (int) $r['pts'] . '</td>' . ($wide ? '<td class="s241-expanse">' . s241_form_marks($r['form']) . '</td>' : '') . '</tr>';
    }
    return '<div class="s241-swipe"><table class="s241-rank">' . ($group['name'] !== '' && preg_match('/^(?:Bảng|Hạng|Miền|Khu vực|Các đội) /u', $group['name']) ? '<caption>' . esc_html($group['name']) . '</caption>' : '') . '<thead><tr><th scope="col"><abbr title="Thứ hạng">#</abbr></th><th scope="col">Đội</th><th scope="col"><abbr title="Số trận">Tr</abbr></th>'
        . ($wide ? '<th scope="col" class="s241-expanse"><abbr title="Thắng">T</abbr></th><th scope="col" class="s241-expanse"><abbr title="Hoà">H</abbr></th><th scope="col" class="s241-expanse"><abbr title="Thua">B</abbr></th><th scope="col" class="s241-expanse">Bàn</th>' : '')
        . '<th scope="col"><abbr title="Hiệu số">HS</abbr></th><th scope="col">Điểm</th>' . ($wide ? '<th scope="col" class="s241-expanse">5 trận</th>' : '') . '</tr></thead><tbody>' . $rows . '</tbody></table></div>';
}

function s241_rank_keys(array $group): string
{
    $keys = array();
    foreach ($group['rows'] as $r) {
        if ($r['zone'][0] !== '') {
            $keys[$r['zone'][1]] = $r['zone'][0];
        }
    }
    $html = '';
    foreach ($keys as $name => $kind) {
        $html .= '<li class="s241-key-' . $kind . '">' . esc_html((string) $name) . '</li>';
    }
    return $html === '' ? '' : '<ul class="s241-keys">' . $html . '</ul>';
}

function s241_rank_all(array $table): string
{
    $html = '';
    foreach ($table['items'] as $group) {
        $html .= '<div class="s241-rank-box">' . s241_rank_table($group, (int) $table['league']['id']) . '</div>';
    }
    return $html === '' ? s241_state($table, 'Giải này chưa có bảng xếp hạng ở mùa hiện tại.') : s241_state($table, '') . (count($table['items']) > 1 ? '<div class="s241-rank-many">' . $html . '</div>' : $html) . s241_rank_keys($table['items'][0]);
}

function s241_view_standings(array $args, string $tail): ?array
{
    $pick = s241_league_pick('standings', $args, $tail);
    if (!$pick || isset($pick['go'])) {
        return $pick;
    }
    $table = s241_fb_table($pick[0]);
    $season = $table['season'] ? s241_fb_season_name($pick[0], $table['season']) : '';
    return array(
        'html' => (empty($args['league']) ? s241_league_tabs('standings', $pick[0]) : '') . '<h2 class="s241-view-name">' . esc_html($table['league']['name']) . ($season !== '' ? ' <small>mùa ' . esc_html($season) . '</small>' : '') . '</h2>' . s241_stamp($table) . s241_rank_all($table),
        'index' => (bool) $table['items'],
    ) + ($pick[1] ? array('title' => 'Bảng xếp hạng ' . $table['league']['name'] . ($season !== '' ? ' ' . $season : ''), 'lead' => 'Thứ hạng, hiệu số và phong độ năm trận gần nhất của ' . $table['league']['name'] . '.') : array());
}

function s241_view_leagues(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $list = s241_fb_leagues();
    $lands = array();
    foreach ($list['items'] as $l) {
        $lands[$l['country']][] = $l;
    }
    uksort($lands, fn ($a, $b) => strnatcasecmp(remove_accents($a), remove_accents($b)));
    $link = fn ($l) => '<a href="' . esc_url($l['url'] ?: s241_url('standings', array($l['id'], $l['name']))) . '" data-find="' . esc_attr(remove_accents(mb_strtolower($l['name'] . ' ' . $l['country']))) . '">' . esc_html($l['name']) . '</a>';
    $top = '';
    foreach (s241_top_leagues() as $l) {
        $top .= '<a class="s241-division-card" href="' . esc_url($l['url'] ?: s241_url('standings', array($l['id'], $l['name']))) . '">' . ($l['logo'] !== '' ? '<img src="' . esc_url($l['logo']) . '" alt="" width="40" height="40" loading="lazy" decoding="async">' : '') . '<b>' . esc_html($l['name']) . '</b><small>' . esc_html($l['country']) . '</small></a>';
    }
    $html = '';
    foreach ($lands as $land => $items) {
        $flag = $items[0]['flag'] !== '' ? s241_flag($items[0]['flag'], (string) $land) : '';
        $html .= '<details class="s241-land" data-group><summary>' . $flag . '<span>' . esc_html((string) $land) . '</span><small>' . count($items) . '</small></summary><div class="s241-land-list">' . implode('', array_map($link, $items)) . '</div></details>';
    }
    return array('html' => '<div class="s241-division-cards">' . $top . '</div>' . s241_state($list, 'Nguồn chưa trả danh mục giải.') . '<div data-board><div class="s241-refine"><label class="s241-refine-find">' . s241_icon('search', 18) . '<span class="s241-sr">Tìm giải</span><input type="search" data-find-input placeholder="Tìm trong ' . count($list['items']) . ' giải" autocomplete="off"></label></div><div class="s241-lands">' . $html . '</div><p class="s241-scoreboard-none" data-none hidden>Không có giải nào khớp.</p></div>', 'ttl' => 3600);
}

function s241_league_links(int $id, string $name, string $here): string
{
    $tabs = array();
    foreach (array('league' => 'Tổng quan', 'rounds' => 'Vòng đấu', 'standings' => 'Bảng xếp hạng', 'scorers' => 'Ghi bàn', 'stats' => 'Số liệu', 'form' => 'Phong độ') as $view => $label) {
        $tabs[] = array($label, s241_url($view, array($id, $name)), $view === $here);
    }
    return s241_tabs($tabs, 'Mục của ' . $name);
}

function s241_view_league(array $args, string $tail): ?array
{
    if ($tail === '' && empty($args['league'])) {
        $go = s241_url('leagues');
        return $go !== '' ? array('go' => $go) : s241_view_leagues($args, $tail);
    }
    $pick = s241_league_pick('league', $args, $tail);
    if (!$pick || isset($pick['go'])) {
        return $pick;
    }
    $id = $pick[0];
    $season = s241_fb_league($id);
    $table = s241_fb_table($id);
    $name = $table['items'] || !$season['items'] ? $table['league']['name'] : $season['league']['name'];
    $live = s241_event_pick($season['items'], 'live');
    $next = array_slice(s241_event_pick($season['items'], 'ns'), 0, 10);
    $done = array_reverse(array_slice(s241_event_pick($season['items'], 'ft'), -10));
    $n = s241_fb_totals($season['items']);
    $links = s241_league_links($id, $name, 'league');
    $year = s241_fb_season_name($id, $season['season']);
    $more = s241_url('standings', array($id, $name));
    $rank = $more !== '' ? s241_rank_table($table['items'][0] ?? array('rows' => array(), 'name' => ''), $id, 10, false) : implode('', array_map(fn ($group) => s241_rank_table($group, $id, 0, false), $table['items']));
    return array(
        'html' => $links . s241_state($season, '') . ($n['done'] ? s241_numbers(array(array('Mùa', preg_replace('/^20(?=\d\d\/)/', '', $year)), array('Trận đã đá', $n['done']), array('Bàn thắng', $n['goals']), array('Bàn mỗi trận', s241_number($n['goals'] / $n['done'], 2)))) : '') . s241_fb_open($season['items'])
            . '<div class="s241-two"><div>' . ($live ? s241_section('Đang đá', s241_by_day($live)) : '') . s241_section('Sắp tới', $next ? s241_by_day($next) : s241_none($season, 'Giải chưa có trận nào sắp diễn ra.'), s241_url('rounds', array($id, $name)), 'Từng vòng') . s241_section('Vừa xong', $done ? s241_by_day($done, true) : '') . '</div><div>'
            . s241_section('Bảng xếp hạng', $table['items'] ? $rank : s241_state($table, 'Giải này không có bảng xếp hạng.'), $more, 'Đầy đủ') . '</div></div>',
        'index' => (bool) ($season['items'] || $table['items']),
    ) + ($pick[1] ? array('title' => $name . ' ' . $year, 'lead' => 'Lịch đấu, kết quả và thứ hạng ' . $name . ' mùa ' . $year . '.', 'crumbs' => array(array(get_the_title(s241_view_page(s241_view_key('leagues') ?: s241_view_key('league'))), s241_url('leagues') ?: s241_url('league')))) : array());
}

function s241_match_stats(array $m): string
{
    $html = '';
    foreach ($m['stats'] as $s) {
        $a = (float) str_replace('%', '', $s['home']);
        $b = (float) str_replace('%', '', $s['away']);
        $sum = $a + $b;
        $html .= '<div class="s241-showdown"><b>' . esc_html($s['home']) . '</b><span>' . esc_html($s['name']) . '</span><b>' . esc_html($s['away']) . '</b><meter min="0" max="100" value="' . ($sum > 0 ? round(100 * $a / $sum) : 50) . '" aria-label="' . esc_attr($s['name'] . ': ' . $s['home'] . ' và ' . $s['away']) . '"></meter></div>';
    }
    return $html;
}

function s241_match_events(array $m): string
{
    $html = '';
    foreach ($m['events'] as $e) {
        $html .= '<li class="s241-beat s241-beat-' . $e['side'] . ' s241-beat-' . $e['kind'] . '"><time>' . esc_html($e['min']) . '</time><span><b>' . esc_html($e['player']) . '</b><small>' . esc_html($e['text'] . ($e['other'] !== '' ? ($e['kind'] === 'goal' ? ', kiến tạo ' : ', ') . $e['other'] : '')) . '</small></span></li>';
    }
    return $html === '' ? '' : '<ol class="s241-beats">' . $html . '</ol>';
}

function s241_match_lineups(array $m): string
{
    $html = '';
    foreach (array('home', 'away') as $side) {
        $set = $m['lineups'][$side] ?? null;
        if (!$set || !$set['xi']) {
            continue;
        }
        $list = fn (array $rows) => implode('', array_map(fn ($r) => '<li><i>' . esc_html((string) ($r['num'] ?? '')) . '</i>' . esc_html((string) ($r['name'] ?? '')) . ' <small>' . (array('G' => 'Thủ môn', 'D' => 'Hậu vệ', 'M' => 'Tiền vệ', 'F' => 'Tiền đạo')[$r['pos'] ?? ''] ?? '') . '</small></li>', $rows));
        $html .= '<div class="s241-squad"><h3>' . esc_html($m['event'][$side]['name']) . ' <small>' . esc_html($set['shape']) . '</small></h3>' . s241_pitch($set) . '<ol class="s241-squad-list">' . $list($set['xi']) . '</ol>' . ($set['subs'] ? '<details><summary>Dự bị (' . count($set['subs']) . ')</summary><ol class="s241-squad-list">' . $list($set['subs']) . '</ol></details>' : '') . ($set['coach'] !== '' ? '<p class="s241-squad-coach">Huấn luyện viên: ' . esc_html($set['coach']) . '</p>' : '') . '</div>';
    }
    return $html === '' ? '' : '<div class="s241-squads">' . $html . '</div>';
}

function s241_short_name(string $name): string
{
    $family = array('Nguyen', 'Tran', 'Le', 'Pham', 'Hoang', 'Huynh', 'Phan', 'Bui', 'Dinh', 'Doan', 'Luong', 'Truong', 'Duong', 'Trinh', 'Ngo');
    $words = explode(' ', trim($name));
    while (count($words) > 2 && in_array(end($words), $family, true) && !in_array($words[0], $family, true)) {
        array_pop($words);
    }
    return (string) end($words);
}

function s241_pitch(array $set): string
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
            $cells .= '<li><i>' . esc_html((string) ($r['num'] ?? '')) . '</i><span>' . esc_html(s241_short_name((string) $r['name'])) . '</span></li>';
        }
        $html .= '<ul>' . $cells . '</ul>';
    }
    return '<div class="s241-pitch" aria-hidden="true">' . $html . '</div>';
}

function s241_match_players(array $m, int $max = 12): string
{
    $set = array_filter($m['players'], fn ($p) => (float) $p['rating'] > 0);
    usort($set, fn ($a, $b) => (float) $b['rating'] <=> (float) $a['rating']);
    $rows = array();
    foreach (array_slice($set, 0, $max) as $p) {
        $photo = $p['photo'] !== '' ? '<img class="s241-face" src="' . esc_url($p['photo']) . '" alt="" width="32" height="32" loading="lazy" decoding="async">' : '';
        $rows[] = array('<span class="s241-footballer">' . $photo . '<span><b>' . esc_html($p['name']) . '</b><small>' . esc_html($m['event'][$p['side']]['name']) . '</small></span></span>', '<b>' . esc_html(s241_number($p['rating'], 1)) . '</b>', (string) (int) $p['mins'], (int) $p['goals'] . '/' . (int) $p['assists'], (int) $p['shots_on'] . '/' . (int) $p['shots'], (string) (int) $p['key_passes']);
    }
    return $rows ? s241_table(array('Cầu thủ', 'Điểm', 'Phút', 'Bàn/kiến tạo', 'Trúng đích/sút', 'Chuyền tạo cơ hội'), $rows) : '';
}

function s241_chance(array $percent, array $names): string
{
    $html = '';
    foreach (array('home', 'draw', 'away') as $i => $side) {
        $html .= '<li class="s241-likelihood-' . $side . '"><b>' . round($percent[$i]) . '%</b><span>' . esc_html($names[$i]) . '</span><meter min="0" max="100" value="' . round($percent[$i]) . '"></meter></li>';
    }
    return '<ul class="s241-likelihood">' . $html . '</ul>';
}

function s241_h2h_count(array $m): array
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

function s241_h2h_row(array $e): string
{
    $row = s241_ui_event($e);
    if (str_contains(wp_strip_all_tags($row), s241_time('d/m', (int) $e['ts']))) {
        return $row;
    }
    return '<div class="s241-h2h-one"><time class="s241-h2h-day" datetime="' . esc_attr(s241_time('Y-m-d', (int) $e['ts'])) . '">' . esc_html(s241_time('d/m/Y', (int) $e['ts'])) . '</time>' . $row . '</div>';
}

function s241_h2h(array $m, int $max = 8): string
{
    $n = s241_h2h_count($m);
    if (!$n['all']) {
        return '';
    }
    return '<div class="s241-h2h"><p class="s241-h2h-sum"><b>' . $n['home'] . '</b><span>' . esc_html($m['event']['home']['name']) . ' thắng</span><b>' . $n['draw'] . '</b><span>hoà</span><b>' . $n['away'] . '</b><span>' . esc_html($m['event']['away']['name']) . ' thắng</span></p><div class="s241-cluster-list">' . implode('', array_map('s241_h2h_row', array_slice(s241_event_pick($m['h2h'], 'ft'), 0, $max))) . '</div></div>';
}

function s241_match_form(array $m): string
{
    $html = '';
    foreach (array('home', 'away') as $side) {
        $rows = '';
        foreach (array_slice($m['form'][$side], 0, 5) as $f) {
            $rows .= '<li>' . esc_html($f['day'] !== '' ? s241_time('d/m', (int) strtotime($f['day'])) : '') . ' <b>' . esc_html($f['score']) . '</b> <small>' . ($f['home'] ? 'sân nhà' : 'sân khách') . '</small></li>';
        }
        $html .= $rows === '' ? '' : '<div><h3>' . esc_html($m['event'][$side]['name']) . '</h3>' . s241_form_marks(array_column(array_slice($m['form'][$side], 0, 5), 'res')) . '<ul class="s241-fillin-list">' . $rows . '</ul></div>';
    }
    return $html === '' ? '' : '<div class="s241-fillin-two">' . $html . '</div>';
}

function s241_match_head(array $m): string
{
    $e = $m['event'];
    $side = fn (array $t) => '<div class="s241-goals-team">' . s241_logo($t, 72) . '<h2>' . ($t['url'] !== '' ? '<a href="' . esc_url($t['url']) . '">' . esc_html($t['name']) . '</a>' : esc_html($t['name'])) . '</h2></div>';
    $meta = array_filter(array($e['round'], s241_time('H:i d/m/Y', $e['ts']), $e['venue'], $m['referee'] !== '' ? 'Trọng tài ' . $m['referee'] : ''));
    return '<div class="s241-goals s241-is-' . $e['state'] . '"><p class="s241-goals-league">' . ($e['league']['url'] !== '' ? '<a href="' . esc_url($e['league']['url']) . '">' . esc_html($e['league']['name']) . '</a>' : esc_html($e['league']['name'])) . '</p><div class="s241-goals-row">' . $side($e['home']) . '<div class="s241-goals-mid"><strong>' . esc_html($e['state'] === 'ns' ? s241_time('H:i', $e['ts']) : s241_event_score($e)) . '</strong><span>' . esc_html($e['state'] === 'ns' ? s241_day_label(s241_time('Y-m-d', $e['ts'])) : $e['label']) . '</span>' . ($e['note'] !== '' ? '<small>' . esc_html($e['note']) . '</small>' : '') . '</div>' . $side($e['away']) . '</div><p class="s241-goals-meta">' . esc_html(implode(' · ', $meta)) . '</p></div>';
}
