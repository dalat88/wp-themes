<?php
defined('ABSPATH') || exit;

function s284_view_results(array $args, string $tail): ?array
{
    $day = s284_day_tail($tail, -45, 0);
    if ($day === '') {
        return null;
    }
    $all = s284_fb_day($day);
    $list = s284_list(s284_event_pick($all['items'], 'ft'), $all);
    if ($tail === '' && !$list['items'] && $all['state'] !== 'error') {
        $day = s284_day(-1);
        $all = s284_fb_day($day);
        $list = s284_list(s284_event_pick($all['items'], 'ft'), $all);
    }
    $n = s284_fb_totals($list['items']);
    $open = s284_event_counts($all['items'])['unk'];
    return array(
        'html' => s284_day_nav(s284_view_key('results'), $day, -10, 0) . s284_live('results', s284_stamp($list)
            . ($n['done'] ? s284_numbers(array(array('Trận đã xong', $n['done']), array('Bàn thắng', $n['goals']), array('Bàn mỗi trận', s284_number($n['goals'] / $n['done'], 2)), array('Chủ nhà thắng', round(100 * $n['home'] / $n['done']) . '%'))) : '')
            . ($open ? s284_gap($open . ' trận chưa có tỷ số chốt', 'Nguồn chưa xác nhận kết quả cuối cùng nên các trận này không nằm trong danh sách và không được tính vào số liệu.') : '')
            . s284_board($list, 'Chưa có trận nào kết thúc trong ' . s284_day_label($day) . '.', 0, false), $day === s284_day(), $day),
        'index' => (bool) $list['items'], 'ttl' => $day === s284_day() ? 60 : 3600,
    ) + ($tail !== '' ? array('title' => 'Kết quả bóng đá ' . s284_weekday($day) . ' ' . s284_time('d/m/Y', s284_day_ts($day)), 'lead' => $n['done'] . ' trận đã chốt tỷ số.') : array());
}

function s284_top_leagues(): array
{
    $all = s284_fb_leagues()['items'];
    $out = array();
    foreach (S284_SITE['top_leagues'] as $id) {
        if (isset($all[$id])) {
            $out[$id] = $all[$id];
        }
    }
    return $out;
}

function s284_league_tabs(string $view, int $here): string
{
    $tabs = array();
    foreach (s284_top_leagues() as $id => $l) {
        $tabs[] = array($l['name'], s284_url($view, array($id, $l['name'])), $id === $here);
    }
    return s284_tabs($tabs, 'Chọn giải');
}

function s284_league_pick(string $view, array $args, string $tail): ?array
{
    if (!empty($args['league'])) {
        return $tail === '' ? array((int) $args['league'], false) : null;
    }
    if ($tail === '') {
        return array((int) S284_SITE['top_leagues'][0], false);
    }
    [$id, $slug] = s284_tail_id($tail);
    $league = $id ? (s284_fb_leagues()['items'][$id] ?? null) : null;
    if (!$league && $id && s284_fb_leagues()['items']) {
        return null;
    }
    if ($league && $slug !== s284_slug($league['name'])) {
        return array($id, true, 'go' => s284_url($view, array($id, $league['name'])));
    }
    return $id ? array($id, true) : null;
}

function s284_rank_table(array $group, int $league, int $max = 0, bool $wide = true): string
{
    $rows = '';
    foreach ($group['rows'] as $i => $r) {
        if ($max && $i >= $max) {
            break;
        }
        $gd = (int) $r['gd'];
        $rows .= '<tr' . ($r['zone'][0] !== '' ? ' class="s284-zone-' . $r['zone'][0] . '"' : '') . '><td class="s284-rank-no">' . (int) $r['rk'] . '</td><th scope="row">' . s284_who($r['team']) . '</th><td>' . (int) $r['pl'] . '</td>'
            . ($wide ? '<td class="s284-broad">' . (int) $r['w'] . '</td><td class="s284-broad">' . (int) $r['d'] . '</td><td class="s284-broad">' . (int) $r['l'] . '</td><td class="s284-broad">' . (int) $r['gf'] . ':' . (int) $r['ga'] . '</td>' : '')
            . '<td>' . ($gd > 0 ? '+' : '') . $gd . '</td><td class="s284-rank-points">' . (int) $r['pts'] . '</td>' . ($wide ? '<td class="s284-broad">' . s284_form_marks($r['form']) . '</td>' : '') . '</tr>';
    }
    return '<div class="s284-swipe"><table class="s284-rank">' . ($group['name'] !== '' && preg_match('/^(?:Bảng|Hạng|Miền|Khu vực|Các đội) /u', $group['name']) ? '<caption>' . esc_html($group['name']) . '</caption>' : '') . '<thead><tr><th scope="col"><abbr title="Thứ hạng">#</abbr></th><th scope="col">Đội</th><th scope="col"><abbr title="Số trận">Tr</abbr></th>'
        . ($wide ? '<th scope="col" class="s284-broad"><abbr title="Thắng">T</abbr></th><th scope="col" class="s284-broad"><abbr title="Hoà">H</abbr></th><th scope="col" class="s284-broad"><abbr title="Thua">B</abbr></th><th scope="col" class="s284-broad">Bàn</th>' : '')
        . '<th scope="col"><abbr title="Hiệu số">HS</abbr></th><th scope="col">Điểm</th>' . ($wide ? '<th scope="col" class="s284-broad">5 trận</th>' : '') . '</tr></thead><tbody>' . $rows . '</tbody></table></div>';
}

function s284_view_leagues(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $list = s284_fb_leagues();
    $lands = array();
    foreach ($list['items'] as $l) {
        $lands[$l['country']][] = $l;
    }
    uksort($lands, fn ($a, $b) => strnatcasecmp(remove_accents($a), remove_accents($b)));
    $link = fn ($l) => '<a href="' . esc_url($l['url'] ?: s284_url('standings', array($l['id'], $l['name']))) . '" data-find="' . esc_attr(remove_accents(mb_strtolower($l['name'] . ' ' . $l['country']))) . '">' . esc_html($l['name']) . '</a>';
    $top = '';
    foreach (s284_top_leagues() as $l) {
        $top .= '<a class="s284-tourney-card" href="' . esc_url($l['url'] ?: s284_url('standings', array($l['id'], $l['name']))) . '">' . ($l['logo'] !== '' ? '<img src="' . esc_url($l['logo']) . '" alt="" width="40" height="40" loading="lazy" decoding="async">' : '') . '<b>' . esc_html($l['name']) . '</b><small>' . esc_html($l['country']) . '</small></a>';
    }
    $html = '';
    foreach ($lands as $land => $items) {
        $flag = $items[0]['flag'] !== '' ? s284_flag($items[0]['flag'], (string) $land) : '';
        $html .= '<details class="s284-land" data-group><summary>' . $flag . '<span>' . esc_html((string) $land) . '</span><small>' . count($items) . '</small></summary><div class="s284-land-list">' . implode('', array_map($link, $items)) . '</div></details>';
    }
    return array('html' => '<div class="s284-tourney-cards">' . $top . '</div>' . s284_state($list, 'Nguồn chưa trả danh mục giải.') . '<div data-board><div class="s284-refine"><label class="s284-refine-find">' . s284_icon('search', 18) . '<span class="s284-sr">Tìm giải</span><input type="search" data-find-input placeholder="Tìm trong ' . count($list['items']) . ' giải" autocomplete="off"></label></div><div class="s284-lands">' . $html . '</div><p class="s284-boardbox-none" data-none hidden>Không có giải nào khớp.</p></div>', 'ttl' => 3600);
}

function s284_league_links(int $id, string $name, string $here): string
{
    $tabs = array();
    foreach (array('league' => 'Tổng quan', 'rounds' => 'Vòng đấu', 'standings' => 'Bảng xếp hạng', 'scorers' => 'Ghi bàn', 'stats' => 'Số liệu', 'form' => 'Phong độ') as $view => $label) {
        $tabs[] = array($label, s284_url($view, array($id, $name)), $view === $here);
    }
    return s284_tabs($tabs, 'Mục của ' . $name);
}

function s284_view_league(array $args, string $tail): ?array
{
    if ($tail === '' && empty($args['league'])) {
        $go = s284_url('leagues');
        return $go !== '' ? array('go' => $go) : s284_view_leagues($args, $tail);
    }
    $pick = s284_league_pick('league', $args, $tail);
    if (!$pick || isset($pick['go'])) {
        return $pick;
    }
    $id = $pick[0];
    $season = s284_fb_league($id);
    $table = s284_fb_table($id);
    $name = $table['items'] || !$season['items'] ? $table['league']['name'] : $season['league']['name'];
    $live = s284_event_pick($season['items'], 'live');
    $next = array_slice(s284_event_pick($season['items'], 'ns'), 0, 10);
    $done = array_reverse(array_slice(s284_event_pick($season['items'], 'ft'), -10));
    $n = s284_fb_totals($season['items']);
    $links = s284_league_links($id, $name, 'league');
    $year = s284_fb_season_name($id, $season['season']);
    $more = s284_url('standings', array($id, $name));
    $rank = $more !== '' ? s284_rank_table($table['items'][0] ?? array('rows' => array(), 'name' => ''), $id, 10, false) : implode('', array_map(fn ($group) => s284_rank_table($group, $id, 0, false), $table['items']));
    return array(
        'html' => $links . s284_state($season, '') . ($n['done'] ? s284_numbers(array(array('Mùa', preg_replace('/^20(?=\d\d\/)/', '', $year)), array('Trận đã đá', $n['done']), array('Bàn thắng', $n['goals']), array('Bàn mỗi trận', s284_number($n['goals'] / $n['done'], 2)))) : '') . s284_fb_open($season['items'])
            . '<div class="s284-two"><div>' . ($live ? s284_section('Đang đá', s284_by_day($live)) : '') . s284_section('Sắp tới', $next ? s284_by_day($next) : s284_none($season, 'Giải chưa có trận nào sắp diễn ra.'), s284_url('rounds', array($id, $name)), 'Từng vòng') . s284_section('Vừa xong', $done ? s284_by_day($done, true) : '') . '</div><div>'
            . s284_section('Bảng xếp hạng', $table['items'] ? $rank : s284_state($table, 'Giải này không có bảng xếp hạng.'), $more, 'Đầy đủ') . '</div></div>',
        'index' => (bool) ($season['items'] || $table['items']),
    ) + ($pick[1] ? array('title' => $name . ' ' . $year, 'lead' => 'Lịch đấu, kết quả và thứ hạng ' . $name . ' mùa ' . $year . '.', 'crumbs' => array(array(get_the_title(s284_view_page(s284_view_key('leagues') ?: s284_view_key('league'))), s284_url('leagues') ?: s284_url('league')))) : array());
}

function s284_scorer_table(array $items, int $max = 0): string
{
    $rows = array();
    foreach ($max ? array_slice($items, 0, $max) : $items as $i => $p) {
        $photo = $p['photo'] !== '' ? '<img class="s284-face" src="' . esc_url($p['photo']) . '" alt="" width="32" height="32" loading="lazy" decoding="async">' : '';
        $rows[] = array(
            '<span class="s284-sportsman"><i>' . ($i + 1) . '</i>' . $photo . '<span><b>' . esc_html($p['name']) . '</b><small>' . esc_html($p['club']['name']) . '</small></span></span>',
            '<b>' . (int) $p['goals'] . '</b>', (string) (int) $p['assists'], (string) (int) $p['apps'], (int) $p['goals'] ? s284_number((int) $p['mins'] / (int) $p['goals']) : '–',
        );
    }
    return s284_table(array('Cầu thủ', 'Bàn', 'Kiến tạo', 'Trận', 'Phút/bàn'), $rows, 's284-scorers');
}

function s284_view_scorers(array $args, string $tail): ?array
{
    $pick = s284_league_pick('scorers', $args, $tail);
    if (!$pick || isset($pick['go'])) {
        return $pick;
    }
    if ($tail === '' && empty($args['league'])) {
        foreach (array_slice(S284_SITE['top_leagues'], 0, 4) as $id) {
            if (s284_fb_scorers((int) $id)['items']) {
                $pick[0] = (int) $id;
                break;
            }
        }
    }
    $list = s284_fb_scorers($pick[0]);
    $name = $list['league']['name'];
    $year = s284_fb_season_name($pick[0], $list['season']);
    return array(
        'html' => s284_league_tabs('scorers', $pick[0]) . '<h2 class="s284-view-name">' . esc_html($name) . ' <small>mùa ' . esc_html($year) . '</small></h2>' . s284_fb_late($list) . ($list['items'] ? s284_state($list, '') . s284_scorer_table($list['items']) : s284_state($list, 'Nguồn chưa công bố danh sách ghi bàn của ' . $name . '.')),
        'index' => (bool) $list['items'], 'ttl' => 900,
    ) + ($pick[1] ? array('title' => 'Vua phá lưới ' . $name . ' ' . $year, 'lead' => 'Số bàn, kiến tạo và số phút cho mỗi bàn ở ' . $name . '.') : array());
}

function s284_match_stats(array $m): string
{
    $html = '';
    foreach ($m['stats'] as $s) {
        $a = (float) str_replace('%', '', $s['home']);
        $b = (float) str_replace('%', '', $s['away']);
        $sum = $a + $b;
        $html .= '<div class="s284-showdown"><b>' . esc_html($s['home']) . '</b><span>' . esc_html($s['name']) . '</span><b>' . esc_html($s['away']) . '</b><meter min="0" max="100" value="' . ($sum > 0 ? round(100 * $a / $sum) : 50) . '" aria-label="' . esc_attr($s['name'] . ': ' . $s['home'] . ' và ' . $s['away']) . '"></meter></div>';
    }
    return $html;
}

function s284_match_events(array $m): string
{
    $html = '';
    foreach ($m['events'] as $e) {
        $html .= '<li class="s284-beat s284-beat-' . $e['side'] . ' s284-beat-' . $e['kind'] . '"><time>' . esc_html($e['min']) . '</time><span><b>' . esc_html($e['player']) . '</b><small>' . esc_html($e['text'] . ($e['other'] !== '' ? ($e['kind'] === 'goal' ? ', kiến tạo ' : ', ') . $e['other'] : '')) . '</small></span></li>';
    }
    return $html === '' ? '' : '<ol class="s284-beats">' . $html . '</ol>';
}

function s284_match_players(array $m, int $max = 12): string
{
    $set = array_filter($m['players'], fn ($p) => (float) $p['rating'] > 0);
    usort($set, fn ($a, $b) => (float) $b['rating'] <=> (float) $a['rating']);
    $rows = array();
    foreach (array_slice($set, 0, $max) as $p) {
        $photo = $p['photo'] !== '' ? '<img class="s284-face" src="' . esc_url($p['photo']) . '" alt="" width="32" height="32" loading="lazy" decoding="async">' : '';
        $rows[] = array('<span class="s284-sportsman">' . $photo . '<span><b>' . esc_html($p['name']) . '</b><small>' . esc_html($m['event'][$p['side']]['name']) . '</small></span></span>', '<b>' . esc_html(s284_number($p['rating'], 1)) . '</b>', (string) (int) $p['mins'], (int) $p['goals'] . '/' . (int) $p['assists'], (int) $p['shots_on'] . '/' . (int) $p['shots'], (string) (int) $p['key_passes']);
    }
    return $rows ? s284_table(array('Cầu thủ', 'Điểm', 'Phút', 'Bàn/kiến tạo', 'Trúng đích/sút', 'Chuyền tạo cơ hội'), $rows) : '';
}

function s284_chance(array $percent, array $names): string
{
    $html = '';
    foreach (array('home', 'draw', 'away') as $i => $side) {
        $html .= '<li class="s284-probability-' . $side . '"><b>' . round($percent[$i]) . '%</b><span>' . esc_html($names[$i]) . '</span><meter min="0" max="100" value="' . round($percent[$i]) . '"></meter></li>';
    }
    return '<ul class="s284-probability">' . $html . '</ul>';
}

function s284_h2h_count(array $m): array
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

function s284_h2h_row(array $e): string
{
    $row = s284_ui_event($e);
    if (str_contains(wp_strip_all_tags($row), s284_time('d/m', (int) $e['ts']))) {
        return $row;
    }
    return '<div class="s284-h2h-one"><time class="s284-h2h-day" datetime="' . esc_attr(s284_time('Y-m-d', (int) $e['ts'])) . '">' . esc_html(s284_time('d/m/Y', (int) $e['ts'])) . '</time>' . $row . '</div>';
}

function s284_h2h(array $m, int $max = 8): string
{
    $n = s284_h2h_count($m);
    if (!$n['all']) {
        return '';
    }
    return '<div class="s284-h2h"><p class="s284-h2h-sum"><b>' . $n['home'] . '</b><span>' . esc_html($m['event']['home']['name']) . ' thắng</span><b>' . $n['draw'] . '</b><span>hoà</span><b>' . $n['away'] . '</b><span>' . esc_html($m['event']['away']['name']) . ' thắng</span></p><div class="s284-assembly-list">' . implode('', array_map('s284_h2h_row', array_slice(s284_event_pick($m['h2h'], 'ft'), 0, $max))) . '</div></div>';
}

function s284_match_form(array $m): string
{
    $html = '';
    foreach (array('home', 'away') as $side) {
        $rows = '';
        foreach (array_slice($m['form'][$side], 0, 5) as $f) {
            $rows .= '<li>' . esc_html($f['day'] !== '' ? s284_time('d/m', (int) strtotime($f['day'])) : '') . ' <b>' . esc_html($f['score']) . '</b> <small>' . ($f['home'] ? 'sân nhà' : 'sân khách') . '</small></li>';
        }
        $html .= $rows === '' ? '' : '<div><h3>' . esc_html($m['event'][$side]['name']) . '</h3>' . s284_form_marks(array_column(array_slice($m['form'][$side], 0, 5), 'res')) . '<ul class="s284-formbox-list">' . $rows . '</ul></div>';
    }
    return $html === '' ? '' : '<div class="s284-formbox-two">' . $html . '</div>';
}

function s284_view_lineups(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $list = s284_focus(8, 'now');
    $html = '';
    foreach ($list['items'] as $m) {
        $body = s284_match_lineups($m);
        $html .= $body === '' ? '' : '<section class="s284-focus">' . s284_ui_event($m['event']) . $body . '</section>';
    }
    $next = s284_fb_hot(10);
    return array('html' => ($html !== '' ? s284_stamp($list) . $html : s284_gap('Chưa có đội hình nào được công bố', 'Nguồn nhận danh sách ra sân khoảng một giờ trước trận, và không phải giải nào cũng có. Dưới đây là các trận sắp tới.')) . s284_section('Chờ công bố', $next['items'] ? s284_by_day($next['items']) : ''), 'ttl' => 120);
}
