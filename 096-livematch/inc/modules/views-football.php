<?php
defined('ABSPATH') || exit;

function s206_view_live(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $live = s206_fb_live();
    $next = s206_fb_hot(1000);
    $next = s206_list(array_slice(s206_event_pick($next['items'], 'ns'), 0, 24), $next);
    $html = s206_live('live', s206_stamp($live) . ($live['items'] ? s206_board($live, '') : s206_state($live, 'Lúc này không có trận nào đang đá. Các trận gần giờ bóng lăn nhất ở ngay bên dưới.')));
    return array('html' => $html . s206_section('Sắp bóng lăn', $next['items'] ? s206_by_day($next['items']) : s206_state($next, 'Nguồn chưa có trận sắp diễn ra.'), s206_url('fixtures')), 'ttl' => 30);
}

function s206_view_fixtures(array $args, string $tail): ?array
{
    $day = s206_day_tail($tail, -1, 13);
    if ($day === '') {
        return null;
    }
    $day = $tail === '' && !empty($args['offset']) ? s206_day((int) $args['offset']) : $day;
    $list = s206_fb_day($day);
    $key = s206_view_key('fixtures');
    $label = s206_day_label($day);
    return array(
        'html' => s206_day_nav($key, $day, -1, 7) . s206_live('day', s206_stamp($list) . s206_board($list, 'Nguồn chưa xếp trận nào cho ' . $label . '.'), $day === s206_day(), $day),
        'index' => (bool) $list['items'], 'ttl' => $day === s206_day() ? 45 : 600,
    ) + ($tail !== '' ? array('title' => 'Lịch bóng đá ' . s206_weekday($day) . ' ' . s206_time('d/m/Y', s206_day_ts($day)), 'lead' => count($list['items']) . ' trận theo giờ Việt Nam.') : array());
}

function s206_view_results(array $args, string $tail): ?array
{
    $day = s206_day_tail($tail, -45, 0);
    if ($day === '') {
        return null;
    }
    $all = s206_fb_day($day);
    $list = s206_list(s206_event_pick($all['items'], 'ft'), $all);
    if ($tail === '' && !$list['items'] && $all['state'] !== 'error') {
        $day = s206_day(-1);
        $all = s206_fb_day($day);
        $list = s206_list(s206_event_pick($all['items'], 'ft'), $all);
    }
    $n = s206_fb_totals($list['items']);
    $open = s206_event_counts($all['items'])['unk'];
    return array(
        'html' => s206_day_nav(s206_view_key('results'), $day, -10, 0) . s206_live('results', s206_stamp($list)
            . ($n['done'] ? s206_numbers(array(array('Trận đã xong', $n['done']), array('Bàn thắng', $n['goals']), array('Bàn mỗi trận', s206_number($n['goals'] / $n['done'], 2)), array('Chủ nhà thắng', round(100 * $n['home'] / $n['done']) . '%'))) : '')
            . ($open ? s206_gap($open . ' trận chưa có tỷ số chốt', 'Nguồn chưa xác nhận kết quả cuối cùng nên các trận này không nằm trong danh sách và không được tính vào số liệu.') : '')
            . s206_board($list, 'Chưa có trận nào kết thúc trong ' . s206_day_label($day) . '.', 0, false), $day === s206_day(), $day),
        'index' => (bool) $list['items'], 'ttl' => $day === s206_day() ? 60 : 3600,
    ) + ($tail !== '' ? array('title' => 'Kết quả bóng đá ' . s206_weekday($day) . ' ' . s206_time('d/m/Y', s206_day_ts($day)), 'lead' => $n['done'] . ' trận đã chốt tỷ số.') : array());
}

function s206_top_leagues(): array
{
    $all = s206_fb_leagues()['items'];
    $out = array();
    foreach (S206_SITE['top_leagues'] as $id) {
        if (isset($all[$id])) {
            $out[$id] = $all[$id];
        }
    }
    return $out;
}

function s206_league_pick(string $view, array $args, string $tail): ?array
{
    if (!empty($args['league'])) {
        return $tail === '' ? array((int) $args['league'], false) : null;
    }
    if ($tail === '') {
        return array((int) S206_SITE['top_leagues'][0], false);
    }
    [$id, $slug] = s206_tail_id($tail);
    $league = $id ? (s206_fb_leagues()['items'][$id] ?? null) : null;
    if (!$league && $id && s206_fb_leagues()['items']) {
        return null;
    }
    if ($league && $slug !== s206_slug($league['name'])) {
        return array($id, true, 'go' => s206_url($view, array($id, $league['name'])));
    }
    return $id ? array($id, true) : null;
}

function s206_view_leagues(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $list = s206_fb_leagues();
    $lands = array();
    foreach ($list['items'] as $l) {
        $lands[$l['country']][] = $l;
    }
    uksort($lands, fn ($a, $b) => strnatcasecmp(remove_accents($a), remove_accents($b)));
    $link = fn ($l) => '<a href="' . esc_url($l['url'] ?: s206_url('standings', array($l['id'], $l['name']))) . '" data-find="' . esc_attr(remove_accents(mb_strtolower($l['name'] . ' ' . $l['country']))) . '">' . esc_html($l['name']) . '</a>';
    $top = '';
    foreach (s206_top_leagues() as $l) {
        $top .= '<a class="s206-comp-card" href="' . esc_url($l['url'] ?: s206_url('standings', array($l['id'], $l['name']))) . '">' . ($l['logo'] !== '' ? '<img src="' . esc_url($l['logo']) . '" alt="" width="40" height="40" loading="lazy" decoding="async">' : '') . '<b>' . esc_html($l['name']) . '</b><small>' . esc_html($l['country']) . '</small></a>';
    }
    $html = '';
    foreach ($lands as $land => $items) {
        $flag = $items[0]['flag'] !== '' ? s206_flag($items[0]['flag'], (string) $land) : '';
        $html .= '<details class="s206-land" data-group><summary>' . $flag . '<span>' . esc_html((string) $land) . '</span><small>' . count($items) . '</small></summary><div class="s206-land-list">' . implode('', array_map($link, $items)) . '</div></details>';
    }
    return array('html' => '<div class="s206-comp-cards">' . $top . '</div>' . s206_state($list, 'Nguồn chưa trả danh mục giải.') . '<div data-board><div class="s206-refine"><label class="s206-refine-find">' . s206_icon('search', 18) . '<span class="s206-sr">Tìm giải</span><input type="search" data-find-input placeholder="Tìm trong ' . count($list['items']) . ' giải" autocomplete="off"></label></div><div class="s206-lands">' . $html . '</div><p class="s206-panelboard-none" data-none hidden>Không có giải nào khớp.</p></div>', 'ttl' => 3600);
}

function s206_league_links(int $id, string $name, string $here): string
{
    $tabs = array();
    foreach (array('league' => 'Tổng quan', 'rounds' => 'Vòng đấu', 'standings' => 'Bảng xếp hạng', 'scorers' => 'Ghi bàn', 'stats' => 'Số liệu', 'form' => 'Phong độ') as $view => $label) {
        $tabs[] = array($label, s206_url($view, array($id, $name)), $view === $here);
    }
    return s206_tabs($tabs, 'Mục của ' . $name);
}

function s206_view_league(array $args, string $tail): ?array
{
    if ($tail === '' && empty($args['league'])) {
        $go = s206_url('leagues');
        return $go !== '' ? array('go' => $go) : s206_view_leagues($args, $tail);
    }
    $pick = s206_league_pick('league', $args, $tail);
    if (!$pick || isset($pick['go'])) {
        return $pick;
    }
    $id = $pick[0];
    $season = s206_fb_league($id);
    $table = s206_fb_table($id);
    $name = $table['items'] || !$season['items'] ? $table['league']['name'] : $season['league']['name'];
    $live = s206_event_pick($season['items'], 'live');
    $next = array_slice(s206_event_pick($season['items'], 'ns'), 0, 10);
    $done = array_reverse(array_slice(s206_event_pick($season['items'], 'ft'), -10));
    $n = s206_fb_totals($season['items']);
    $links = s206_league_links($id, $name, 'league');
    $year = s206_fb_season_name($id, $season['season']);
    $more = s206_url('standings', array($id, $name));
    $rank = $more !== '' ? s206_rank_table($table['items'][0] ?? array('rows' => array(), 'name' => ''), $id, 10, false) : implode('', array_map(fn ($group) => s206_rank_table($group, $id, 0, false), $table['items']));
    return array(
        'html' => $links . s206_state($season, '') . ($n['done'] ? s206_numbers(array(array('Mùa', preg_replace('/^20(?=\d\d\/)/', '', $year)), array('Trận đã đá', $n['done']), array('Bàn thắng', $n['goals']), array('Bàn mỗi trận', s206_number($n['goals'] / $n['done'], 2)))) : '') . s206_fb_open($season['items'])
            . '<div class="s206-two"><div>' . ($live ? s206_section('Đang đá', s206_by_day($live)) : '') . s206_section('Sắp tới', $next ? s206_by_day($next) : s206_none($season, 'Giải chưa có trận nào sắp diễn ra.'), s206_url('rounds', array($id, $name)), 'Từng vòng') . s206_section('Vừa xong', $done ? s206_by_day($done, true) : '') . '</div><div>'
            . s206_section('Bảng xếp hạng', $table['items'] ? $rank : s206_state($table, 'Giải này không có bảng xếp hạng.'), $more, 'Đầy đủ') . '</div></div>',
        'index' => (bool) ($season['items'] || $table['items']),
    ) + ($pick[1] ? array('title' => $name . ' ' . $year, 'lead' => 'Lịch đấu, kết quả và thứ hạng ' . $name . ' mùa ' . $year . '.', 'crumbs' => array(array(get_the_title(s206_view_page(s206_view_key('leagues') ?: s206_view_key('league'))), s206_url('leagues') ?: s206_url('league')))) : array());
}

function s206_match_stats(array $m): string
{
    $html = '';
    foreach ($m['stats'] as $s) {
        $a = (float) str_replace('%', '', $s['home']);
        $b = (float) str_replace('%', '', $s['away']);
        $sum = $a + $b;
        $html .= '<div class="s206-showdown"><b>' . esc_html($s['home']) . '</b><span>' . esc_html($s['name']) . '</span><b>' . esc_html($s['away']) . '</b><meter min="0" max="100" value="' . ($sum > 0 ? round(100 * $a / $sum) : 50) . '" aria-label="' . esc_attr($s['name'] . ': ' . $s['home'] . ' và ' . $s['away']) . '"></meter></div>';
    }
    return $html;
}

function s206_match_events(array $m): string
{
    $html = '';
    foreach ($m['events'] as $e) {
        $html .= '<li class="s206-beat s206-beat-' . $e['side'] . ' s206-beat-' . $e['kind'] . '"><time>' . esc_html($e['min']) . '</time><span><b>' . esc_html($e['player']) . '</b><small>' . esc_html($e['text'] . ($e['other'] !== '' ? ($e['kind'] === 'goal' ? ', kiến tạo ' : ', ') . $e['other'] : '')) . '</small></span></li>';
    }
    return $html === '' ? '' : '<ol class="s206-beats">' . $html . '</ol>';
}

function s206_match_lineups(array $m): string
{
    $html = '';
    foreach (array('home', 'away') as $side) {
        $set = $m['lineups'][$side] ?? null;
        if (!$set || !$set['xi']) {
            continue;
        }
        $list = fn (array $rows) => implode('', array_map(fn ($r) => '<li><i>' . esc_html((string) ($r['num'] ?? '')) . '</i>' . esc_html((string) ($r['name'] ?? '')) . ' <small>' . (array('G' => 'Thủ môn', 'D' => 'Hậu vệ', 'M' => 'Tiền vệ', 'F' => 'Tiền đạo')[$r['pos'] ?? ''] ?? '') . '</small></li>', $rows));
        $html .= '<div class="s206-squad"><h3>' . esc_html($m['event'][$side]['name']) . ' <small>' . esc_html($set['shape']) . '</small></h3>' . s206_pitch($set) . '<ol class="s206-squad-list">' . $list($set['xi']) . '</ol>' . ($set['subs'] ? '<details><summary>Dự bị (' . count($set['subs']) . ')</summary><ol class="s206-squad-list">' . $list($set['subs']) . '</ol></details>' : '') . ($set['coach'] !== '' ? '<p class="s206-squad-coach">Huấn luyện viên: ' . esc_html($set['coach']) . '</p>' : '') . '</div>';
    }
    return $html === '' ? '' : '<div class="s206-squads">' . $html . '</div>';
}

function s206_short_name(string $name): string
{
    $family = array('Nguyen', 'Tran', 'Le', 'Pham', 'Hoang', 'Huynh', 'Phan', 'Bui', 'Dinh', 'Doan', 'Luong', 'Truong', 'Duong', 'Trinh', 'Ngo');
    $words = explode(' ', trim($name));
    while (count($words) > 2 && in_array(end($words), $family, true) && !in_array($words[0], $family, true)) {
        array_pop($words);
    }
    return (string) end($words);
}

function s206_pitch(array $set): string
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
            $cells .= '<li><i>' . esc_html((string) ($r['num'] ?? '')) . '</i><span>' . esc_html(s206_short_name((string) $r['name'])) . '</span></li>';
        }
        $html .= '<ul>' . $cells . '</ul>';
    }
    return '<div class="s206-pitch" aria-hidden="true">' . $html . '</div>';
}

function s206_match_players(array $m, int $max = 12): string
{
    $set = array_filter($m['players'], fn ($p) => (float) $p['rating'] > 0);
    usort($set, fn ($a, $b) => (float) $b['rating'] <=> (float) $a['rating']);
    $rows = array();
    foreach (array_slice($set, 0, $max) as $p) {
        $photo = $p['photo'] !== '' ? '<img class="s206-face" src="' . esc_url($p['photo']) . '" alt="" width="32" height="32" loading="lazy" decoding="async">' : '';
        $rows[] = array('<span class="s206-footballer">' . $photo . '<span><b>' . esc_html($p['name']) . '</b><small>' . esc_html($m['event'][$p['side']]['name']) . '</small></span></span>', '<b>' . esc_html(s206_number($p['rating'], 1)) . '</b>', (string) (int) $p['mins'], (int) $p['goals'] . '/' . (int) $p['assists'], (int) $p['shots_on'] . '/' . (int) $p['shots'], (string) (int) $p['key_passes']);
    }
    return $rows ? s206_table(array('Cầu thủ', 'Điểm', 'Phút', 'Bàn/kiến tạo', 'Trúng đích/sút', 'Chuyền tạo cơ hội'), $rows) : '';
}

function s206_chance(array $percent, array $names): string
{
    $html = '';
    foreach (array('home', 'draw', 'away') as $i => $side) {
        $html .= '<li class="s206-probability-' . $side . '"><b>' . round($percent[$i]) . '%</b><span>' . esc_html($names[$i]) . '</span><meter min="0" max="100" value="' . round($percent[$i]) . '"></meter></li>';
    }
    return '<ul class="s206-probability">' . $html . '</ul>';
}

function s206_h2h_count(array $m): array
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

function s206_h2h_row(array $e): string
{
    $row = s206_ui_event($e);
    if (str_contains(wp_strip_all_tags($row), s206_time('d/m', (int) $e['ts']))) {
        return $row;
    }
    return '<div class="s206-h2h-one"><time class="s206-h2h-day" datetime="' . esc_attr(s206_time('Y-m-d', (int) $e['ts'])) . '">' . esc_html(s206_time('d/m/Y', (int) $e['ts'])) . '</time>' . $row . '</div>';
}

function s206_h2h(array $m, int $max = 8): string
{
    $n = s206_h2h_count($m);
    if (!$n['all']) {
        return '';
    }
    return '<div class="s206-h2h"><p class="s206-h2h-sum"><b>' . $n['home'] . '</b><span>' . esc_html($m['event']['home']['name']) . ' thắng</span><b>' . $n['draw'] . '</b><span>hoà</span><b>' . $n['away'] . '</b><span>' . esc_html($m['event']['away']['name']) . ' thắng</span></p><div class="s206-family-list">' . implode('', array_map('s206_h2h_row', array_slice(s206_event_pick($m['h2h'], 'ft'), 0, $max))) . '</div></div>';
}

function s206_match_form(array $m): string
{
    $html = '';
    foreach (array('home', 'away') as $side) {
        $rows = '';
        foreach (array_slice($m['form'][$side], 0, 5) as $f) {
            $rows .= '<li>' . esc_html($f['day'] !== '' ? s206_time('d/m', (int) strtotime($f['day'])) : '') . ' <b>' . esc_html($f['score']) . '</b> <small>' . ($f['home'] ? 'sân nhà' : 'sân khách') . '</small></li>';
        }
        $html .= $rows === '' ? '' : '<div><h3>' . esc_html($m['event'][$side]['name']) . '</h3>' . s206_form_marks(array_column(array_slice($m['form'][$side], 0, 5), 'res')) . '<ul class="s206-fillin-list">' . $rows . '</ul></div>';
    }
    return $html === '' ? '' : '<div class="s206-fillin-two">' . $html . '</div>';
}

function s206_match_head(array $m): string
{
    $e = $m['event'];
    $side = fn (array $t) => '<div class="s206-result-team">' . s206_logo($t, 72) . '<h2>' . ($t['url'] !== '' ? '<a href="' . esc_url($t['url']) . '">' . esc_html($t['name']) . '</a>' : esc_html($t['name'])) . '</h2></div>';
    $meta = array_filter(array($e['round'], s206_time('H:i d/m/Y', $e['ts']), $e['venue'], $m['referee'] !== '' ? 'Trọng tài ' . $m['referee'] : ''));
    return '<div class="s206-result s206-is-' . $e['state'] . '"><p class="s206-result-league">' . ($e['league']['url'] !== '' ? '<a href="' . esc_url($e['league']['url']) . '">' . esc_html($e['league']['name']) . '</a>' : esc_html($e['league']['name'])) . '</p><div class="s206-result-row">' . $side($e['home']) . '<div class="s206-result-mid"><strong>' . esc_html($e['state'] === 'ns' ? s206_time('H:i', $e['ts']) : s206_event_score($e)) . '</strong><span>' . esc_html($e['state'] === 'ns' ? s206_day_label(s206_time('Y-m-d', $e['ts'])) : $e['label']) . '</span>' . ($e['note'] !== '' ? '<small>' . esc_html($e['note']) . '</small>' : '') . '</div>' . $side($e['away']) . '</div><p class="s206-result-meta">' . esc_html(implode(' · ', $meta)) . '</p></div>';
}

function s206_view_lineups(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $list = s206_focus(8, 'now');
    $html = '';
    foreach ($list['items'] as $m) {
        $body = s206_match_lineups($m);
        $html .= $body === '' ? '' : '<section class="s206-focus">' . s206_ui_event($m['event']) . $body . '</section>';
    }
    $next = s206_fb_hot(10);
    return array('html' => ($html !== '' ? s206_stamp($list) . $html : s206_gap('Chưa có đội hình nào được công bố', 'Nguồn nhận danh sách ra sân khoảng một giờ trước trận, và không phải giải nào cũng có. Dưới đây là các trận sắp tới.')) . s206_section('Chờ công bố', $next['items'] ? s206_by_day($next['items']) : ''), 'ttl' => 120);
}
