<?php
defined('ABSPATH') || exit;

function s239_view_fixtures(array $args, string $tail): ?array
{
    $day = s239_day_tail($tail, -1, 13);
    if ($day === '') {
        return null;
    }
    $day = $tail === '' && !empty($args['offset']) ? s239_day((int) $args['offset']) : $day;
    $list = s239_fb_day($day);
    $key = s239_view_key('fixtures');
    $label = s239_day_label($day);
    return array(
        'html' => s239_day_nav($key, $day, -1, 7) . s239_live('day', s239_stamp($list) . s239_board($list, 'Nguồn chưa xếp trận nào cho ' . $label . '.'), $day === s239_day(), $day),
        'index' => (bool) $list['items'], 'ttl' => $day === s239_day() ? 45 : 600,
    ) + ($tail !== '' ? array('title' => 'Lịch bóng đá ' . s239_weekday($day) . ' ' . s239_time('d/m/Y', s239_day_ts($day)), 'lead' => count($list['items']) . ' trận theo giờ Việt Nam.') : array());
}

function s239_top_leagues(): array
{
    $all = s239_fb_leagues()['items'];
    $out = array();
    foreach (S239_SITE['top_leagues'] as $id) {
        if (isset($all[$id])) {
            $out[$id] = $all[$id];
        }
    }
    return $out;
}

function s239_league_pick(string $view, array $args, string $tail): ?array
{
    if (!empty($args['league'])) {
        return $tail === '' ? array((int) $args['league'], false) : null;
    }
    if ($tail === '') {
        return array((int) S239_SITE['top_leagues'][0], false);
    }
    [$id, $slug] = s239_tail_id($tail);
    $league = $id ? (s239_fb_leagues()['items'][$id] ?? null) : null;
    if (!$league && $id && s239_fb_leagues()['items']) {
        return null;
    }
    if ($league && $slug !== s239_slug($league['name'])) {
        return array($id, true, 'go' => s239_url($view, array($id, $league['name'])));
    }
    return $id ? array($id, true) : null;
}

function s239_rank_table(array $group, int $league, int $max = 0, bool $wide = true): string
{
    $rows = '';
    foreach ($group['rows'] as $i => $r) {
        if ($max && $i >= $max) {
            break;
        }
        $gd = (int) $r['gd'];
        $rows .= '<tr' . ($r['zone'][0] !== '' ? ' class="s239-zone-' . $r['zone'][0] . '"' : '') . '><td class="s239-rank-no">' . (int) $r['rk'] . '</td><th scope="row">' . s239_who($r['team']) . '</th><td>' . (int) $r['pl'] . '</td>'
            . ($wide ? '<td class="s239-broad">' . (int) $r['w'] . '</td><td class="s239-broad">' . (int) $r['d'] . '</td><td class="s239-broad">' . (int) $r['l'] . '</td><td class="s239-broad">' . (int) $r['gf'] . ':' . (int) $r['ga'] . '</td>' : '')
            . '<td>' . ($gd > 0 ? '+' : '') . $gd . '</td><td class="s239-rank-points">' . (int) $r['pts'] . '</td>' . ($wide ? '<td class="s239-broad">' . s239_form_marks($r['form']) . '</td>' : '') . '</tr>';
    }
    return '<div class="s239-slider"><table class="s239-rank">' . ($group['name'] !== '' && preg_match('/^(?:Bảng|Hạng|Miền|Khu vực|Các đội) /u', $group['name']) ? '<caption>' . esc_html($group['name']) . '</caption>' : '') . '<thead><tr><th scope="col"><abbr title="Thứ hạng">#</abbr></th><th scope="col">Đội</th><th scope="col"><abbr title="Số trận">Tr</abbr></th>'
        . ($wide ? '<th scope="col" class="s239-broad"><abbr title="Thắng">T</abbr></th><th scope="col" class="s239-broad"><abbr title="Hoà">H</abbr></th><th scope="col" class="s239-broad"><abbr title="Thua">B</abbr></th><th scope="col" class="s239-broad">Bàn</th>' : '')
        . '<th scope="col"><abbr title="Hiệu số">HS</abbr></th><th scope="col">Điểm</th>' . ($wide ? '<th scope="col" class="s239-broad">5 trận</th>' : '') . '</tr></thead><tbody>' . $rows . '</tbody></table></div>';
}

function s239_view_leagues(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $list = s239_fb_leagues();
    $lands = array();
    foreach ($list['items'] as $l) {
        $lands[$l['country']][] = $l;
    }
    uksort($lands, fn ($a, $b) => strnatcasecmp(remove_accents($a), remove_accents($b)));
    $link = fn ($l) => '<a href="' . esc_url($l['url'] ?: s239_url('standings', array($l['id'], $l['name']))) . '" data-find="' . esc_attr(remove_accents(mb_strtolower($l['name'] . ' ' . $l['country']))) . '">' . esc_html($l['name']) . '</a>';
    $top = '';
    foreach (s239_top_leagues() as $l) {
        $top .= '<a class="s239-division-card" href="' . esc_url($l['url'] ?: s239_url('standings', array($l['id'], $l['name']))) . '">' . ($l['logo'] !== '' ? '<img src="' . esc_url($l['logo']) . '" alt="" width="40" height="40" loading="lazy" decoding="async">' : '') . '<b>' . esc_html($l['name']) . '</b><small>' . esc_html($l['country']) . '</small></a>';
    }
    $html = '';
    foreach ($lands as $land => $items) {
        $flag = $items[0]['flag'] !== '' ? s239_flag($items[0]['flag'], (string) $land) : '';
        $html .= '<details class="s239-land" data-group><summary>' . $flag . '<span>' . esc_html((string) $land) . '</span><small>' . count($items) . '</small></summary><div class="s239-land-list">' . implode('', array_map($link, $items)) . '</div></details>';
    }
    return array('html' => '<div class="s239-division-cards">' . $top . '</div>' . s239_state($list, 'Nguồn chưa trả danh mục giải.') . '<div data-board><div class="s239-sieve"><label class="s239-sieve-find">' . s239_icon('search', 18) . '<span class="s239-sr">Tìm giải</span><input type="search" data-find-input placeholder="Tìm trong ' . count($list['items']) . ' giải" autocomplete="off"></label></div><div class="s239-lands">' . $html . '</div><p class="s239-scoreboard-none" data-none hidden>Không có giải nào khớp.</p></div>', 'ttl' => 3600);
}

function s239_league_links(int $id, string $name, string $here): string
{
    $tabs = array();
    foreach (array('league' => 'Tổng quan', 'rounds' => 'Vòng đấu', 'standings' => 'Bảng xếp hạng', 'scorers' => 'Ghi bàn', 'stats' => 'Số liệu', 'form' => 'Phong độ') as $view => $label) {
        $tabs[] = array($label, s239_url($view, array($id, $name)), $view === $here);
    }
    return s239_tabs($tabs, 'Mục của ' . $name);
}

function s239_view_league(array $args, string $tail): ?array
{
    if ($tail === '' && empty($args['league'])) {
        $go = s239_url('leagues');
        return $go !== '' ? array('go' => $go) : s239_view_leagues($args, $tail);
    }
    $pick = s239_league_pick('league', $args, $tail);
    if (!$pick || isset($pick['go'])) {
        return $pick;
    }
    $id = $pick[0];
    $season = s239_fb_league($id);
    $table = s239_fb_table($id);
    $name = $table['items'] || !$season['items'] ? $table['league']['name'] : $season['league']['name'];
    $live = s239_event_pick($season['items'], 'live');
    $next = array_slice(s239_event_pick($season['items'], 'ns'), 0, 10);
    $done = array_reverse(array_slice(s239_event_pick($season['items'], 'ft'), -10));
    $n = s239_fb_totals($season['items']);
    $links = s239_league_links($id, $name, 'league');
    $year = s239_fb_season_name($id, $season['season']);
    $more = s239_url('standings', array($id, $name));
    $rank = $more !== '' ? s239_rank_table($table['items'][0] ?? array('rows' => array(), 'name' => ''), $id, 10, false) : implode('', array_map(fn ($group) => s239_rank_table($group, $id, 0, false), $table['items']));
    return array(
        'html' => $links . s239_state($season, '') . ($n['done'] ? s239_numbers(array(array('Mùa', preg_replace('/^20(?=\d\d\/)/', '', $year)), array('Trận đã đá', $n['done']), array('Bàn thắng', $n['goals']), array('Bàn mỗi trận', s239_number($n['goals'] / $n['done'], 2)))) : '') . s239_fb_open($season['items'])
            . '<div class="s239-two"><div>' . ($live ? s239_section('Đang đá', s239_by_day($live)) : '') . s239_section('Sắp tới', $next ? s239_by_day($next) : s239_none($season, 'Giải chưa có trận nào sắp diễn ra.'), s239_url('rounds', array($id, $name)), 'Từng vòng') . s239_section('Vừa xong', $done ? s239_by_day($done, true) : '') . '</div><div>'
            . s239_section('Bảng xếp hạng', $table['items'] ? $rank : s239_state($table, 'Giải này không có bảng xếp hạng.'), $more, 'Đầy đủ') . '</div></div>',
        'index' => (bool) ($season['items'] || $table['items']),
    ) + ($pick[1] ? array('title' => $name . ' ' . $year, 'lead' => 'Lịch đấu, kết quả và thứ hạng ' . $name . ' mùa ' . $year . '.', 'crumbs' => array(array(get_the_title(s239_view_page(s239_view_key('leagues') ?: s239_view_key('league'))), s239_url('leagues') ?: s239_url('league')))) : array());
}

function s239_match_stats(array $m): string
{
    $html = '';
    foreach ($m['stats'] as $s) {
        $a = (float) str_replace('%', '', $s['home']);
        $b = (float) str_replace('%', '', $s['away']);
        $sum = $a + $b;
        $html .= '<div class="s239-headtohead"><b>' . esc_html($s['home']) . '</b><span>' . esc_html($s['name']) . '</span><b>' . esc_html($s['away']) . '</b><meter min="0" max="100" value="' . ($sum > 0 ? round(100 * $a / $sum) : 50) . '" aria-label="' . esc_attr($s['name'] . ': ' . $s['home'] . ' và ' . $s['away']) . '"></meter></div>';
    }
    return $html;
}

function s239_match_events(array $m): string
{
    $html = '';
    foreach ($m['events'] as $e) {
        $html .= '<li class="s239-beat s239-beat-' . $e['side'] . ' s239-beat-' . $e['kind'] . '"><time>' . esc_html($e['min']) . '</time><span><b>' . esc_html($e['player']) . '</b><small>' . esc_html($e['text'] . ($e['other'] !== '' ? ($e['kind'] === 'goal' ? ', kiến tạo ' : ', ') . $e['other'] : '')) . '</small></span></li>';
    }
    return $html === '' ? '' : '<ol class="s239-beats">' . $html . '</ol>';
}

function s239_match_lineups(array $m): string
{
    $html = '';
    foreach (array('home', 'away') as $side) {
        $set = $m['lineups'][$side] ?? null;
        if (!$set || !$set['xi']) {
            continue;
        }
        $list = fn (array $rows) => implode('', array_map(fn ($r) => '<li><i>' . esc_html((string) ($r['num'] ?? '')) . '</i>' . esc_html((string) ($r['name'] ?? '')) . ' <small>' . (array('G' => 'Thủ môn', 'D' => 'Hậu vệ', 'M' => 'Tiền vệ', 'F' => 'Tiền đạo')[$r['pos'] ?? ''] ?? '') . '</small></li>', $rows));
        $html .= '<div class="s239-squad"><h3>' . esc_html($m['event'][$side]['name']) . ' <small>' . esc_html($set['shape']) . '</small></h3>' . s239_pitch($set) . '<ol class="s239-squad-list">' . $list($set['xi']) . '</ol>' . ($set['subs'] ? '<details><summary>Dự bị (' . count($set['subs']) . ')</summary><ol class="s239-squad-list">' . $list($set['subs']) . '</ol></details>' : '') . ($set['coach'] !== '' ? '<p class="s239-squad-coach">Huấn luyện viên: ' . esc_html($set['coach']) . '</p>' : '') . '</div>';
    }
    return $html === '' ? '' : '<div class="s239-squads">' . $html . '</div>';
}

function s239_short_name(string $name): string
{
    $family = array('Nguyen', 'Tran', 'Le', 'Pham', 'Hoang', 'Huynh', 'Phan', 'Bui', 'Dinh', 'Doan', 'Luong', 'Truong', 'Duong', 'Trinh', 'Ngo');
    $words = explode(' ', trim($name));
    while (count($words) > 2 && in_array(end($words), $family, true) && !in_array($words[0], $family, true)) {
        array_pop($words);
    }
    return (string) end($words);
}

function s239_pitch(array $set): string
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
            $cells .= '<li><i>' . esc_html((string) ($r['num'] ?? '')) . '</i><span>' . esc_html(s239_short_name((string) $r['name'])) . '</span></li>';
        }
        $html .= '<ul>' . $cells . '</ul>';
    }
    return '<div class="s239-pitch" aria-hidden="true">' . $html . '</div>';
}

function s239_match_players(array $m, int $max = 12): string
{
    $set = array_filter($m['players'], fn ($p) => (float) $p['rating'] > 0);
    usort($set, fn ($a, $b) => (float) $b['rating'] <=> (float) $a['rating']);
    $rows = array();
    foreach (array_slice($set, 0, $max) as $p) {
        $photo = $p['photo'] !== '' ? '<img class="s239-face" src="' . esc_url($p['photo']) . '" alt="" width="32" height="32" loading="lazy" decoding="async">' : '';
        $rows[] = array('<span class="s239-performer">' . $photo . '<span><b>' . esc_html($p['name']) . '</b><small>' . esc_html($m['event'][$p['side']]['name']) . '</small></span></span>', '<b>' . esc_html(s239_number($p['rating'], 1)) . '</b>', (string) (int) $p['mins'], (int) $p['goals'] . '/' . (int) $p['assists'], (int) $p['shots_on'] . '/' . (int) $p['shots'], (string) (int) $p['key_passes']);
    }
    return $rows ? s239_table(array('Cầu thủ', 'Điểm', 'Phút', 'Bàn/kiến tạo', 'Trúng đích/sút', 'Chuyền tạo cơ hội'), $rows) : '';
}

function s239_h2h_count(array $m): array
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

function s239_h2h_row(array $e): string
{
    $row = s239_ui_event($e);
    if (str_contains(wp_strip_all_tags($row), s239_time('d/m', (int) $e['ts']))) {
        return $row;
    }
    return '<div class="s239-h2h-one"><time class="s239-h2h-day" datetime="' . esc_attr(s239_time('Y-m-d', (int) $e['ts'])) . '">' . esc_html(s239_time('d/m/Y', (int) $e['ts'])) . '</time>' . $row . '</div>';
}

function s239_h2h(array $m, int $max = 8): string
{
    $n = s239_h2h_count($m);
    if (!$n['all']) {
        return '';
    }
    return '<div class="s239-h2h"><p class="s239-h2h-sum"><b>' . $n['home'] . '</b><span>' . esc_html($m['event']['home']['name']) . ' thắng</span><b>' . $n['draw'] . '</b><span>hoà</span><b>' . $n['away'] . '</b><span>' . esc_html($m['event']['away']['name']) . ' thắng</span></p><div class="s239-assembly-list">' . implode('', array_map('s239_h2h_row', array_slice(s239_event_pick($m['h2h'], 'ft'), 0, $max))) . '</div></div>';
}

function s239_match_form(array $m): string
{
    $html = '';
    foreach (array('home', 'away') as $side) {
        $rows = '';
        foreach (array_slice($m['form'][$side], 0, 5) as $f) {
            $rows .= '<li>' . esc_html($f['day'] !== '' ? s239_time('d/m', (int) strtotime($f['day'])) : '') . ' <b>' . esc_html($f['score']) . '</b> <small>' . ($f['home'] ? 'sân nhà' : 'sân khách') . '</small></li>';
        }
        $html .= $rows === '' ? '' : '<div><h3>' . esc_html($m['event'][$side]['name']) . '</h3>' . s239_form_marks(array_column(array_slice($m['form'][$side], 0, 5), 'res')) . '<ul class="s239-formbox-list">' . $rows . '</ul></div>';
    }
    return $html === '' ? '' : '<div class="s239-formbox-two">' . $html . '</div>';
}

function s239_view_h2h(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $list = s239_focus(8);
    $past = $list['items'] ? array() : s239_focus(8, 'now')['items'];
    $html = $past ? s239_gap('Chưa có đối đầu của trận sắp tới', 'Nguồn mở phần này khi gần tới ngày đá. Dưới đây là các cặp vừa gặp nhau, kèm những lần gặp trước đó.') : '';
    foreach ($list['items'] ?: $past as $m) {
        $body = s239_h2h($m, 5);
        $html .= '<section class="s239-focus">' . s239_ui_event($m['event']) . ($body ?: '<p class="s239-clue">Trước trận này, hai đội chưa gặp nhau trong dữ liệu của nguồn.</p>') . '</section>';
    }
    return array('html' => $html !== '' ? $html : s239_none($list, 'Chưa có cặp đấu nào sắp diễn ra.'), 'ttl' => 900);
}

function s239_view_lineups(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $list = s239_focus(8, 'now');
    $html = '';
    foreach ($list['items'] as $m) {
        $body = s239_match_lineups($m);
        $html .= $body === '' ? '' : '<section class="s239-focus">' . s239_ui_event($m['event']) . $body . '</section>';
    }
    $next = s239_fb_hot(10);
    return array('html' => ($html !== '' ? s239_stamp($list) . $html : s239_gap('Chưa có đội hình nào được công bố', 'Nguồn nhận danh sách ra sân khoảng một giờ trước trận, và không phải giải nào cũng có. Dưới đây là các trận sắp tới.')) . s239_section('Chờ công bố', $next['items'] ? s239_by_day($next['items']) : ''), 'ttl' => 120);
}
