<?php
defined('ABSPATH') || exit;

function s235_view_results(array $args, string $tail): ?array
{
    $day = s235_day_tail($tail, -45, 0);
    if ($day === '') {
        return null;
    }
    $all = s235_fb_day($day);
    $list = s235_list(s235_event_pick($all['items'], 'ft'), $all);
    if ($tail === '' && !$list['items'] && $all['state'] !== 'error') {
        $day = s235_day(-1);
        $all = s235_fb_day($day);
        $list = s235_list(s235_event_pick($all['items'], 'ft'), $all);
    }
    $n = s235_fb_totals($list['items']);
    $open = s235_event_counts($all['items'])['unk'];
    return array(
        'html' => s235_day_nav(s235_view_key('results'), $day, -10, 0) . s235_live('results', s235_stamp($list)
            . ($n['done'] ? s235_numbers(array(array('Trận đã xong', $n['done']), array('Bàn thắng', $n['goals']), array('Bàn mỗi trận', s235_number($n['goals'] / $n['done'], 2)), array('Chủ nhà thắng', round(100 * $n['home'] / $n['done']) . '%'))) : '')
            . ($open ? s235_gap($open . ' trận chưa có tỷ số chốt', 'Nguồn chưa xác nhận kết quả cuối cùng nên các trận này không nằm trong danh sách và không được tính vào số liệu.') : '')
            . s235_board($list, 'Chưa có trận nào kết thúc trong ' . s235_day_label($day) . '.', 0, false), $day === s235_day(), $day),
        'index' => (bool) $list['items'], 'ttl' => $day === s235_day() ? 60 : 3600,
    ) + ($tail !== '' ? array('title' => 'Kết quả bóng đá ' . s235_weekday($day) . ' ' . s235_time('d/m/Y', s235_day_ts($day)), 'lead' => $n['done'] . ' trận đã chốt tỷ số.') : array());
}

function s235_top_leagues(): array
{
    $all = s235_fb_leagues()['items'];
    $out = array();
    foreach (S235_SITE['top_leagues'] as $id) {
        if (isset($all[$id])) {
            $out[$id] = $all[$id];
        }
    }
    return $out;
}

function s235_league_tabs(string $view, int $here): string
{
    $tabs = array();
    foreach (s235_top_leagues() as $id => $l) {
        $tabs[] = array($l['name'], s235_url($view, array($id, $l['name'])), $id === $here);
    }
    return s235_tabs($tabs, 'Chọn giải');
}

function s235_league_pick(string $view, array $args, string $tail): ?array
{
    if (!empty($args['league'])) {
        return $tail === '' ? array((int) $args['league'], false) : null;
    }
    if ($tail === '') {
        return array((int) S235_SITE['top_leagues'][0], false);
    }
    [$id, $slug] = s235_tail_id($tail);
    $league = $id ? (s235_fb_leagues()['items'][$id] ?? null) : null;
    if (!$league && $id && s235_fb_leagues()['items']) {
        return null;
    }
    if ($league && $slug !== s235_slug($league['name'])) {
        return array($id, true, 'go' => s235_url($view, array($id, $league['name'])));
    }
    return $id ? array($id, true) : null;
}

function s235_rank_table(array $group, int $league, int $max = 0, bool $wide = true): string
{
    $rows = '';
    foreach ($group['rows'] as $i => $r) {
        if ($max && $i >= $max) {
            break;
        }
        $gd = (int) $r['gd'];
        $rows .= '<tr' . ($r['zone'][0] !== '' ? ' class="s235-zone-' . $r['zone'][0] . '"' : '') . '><td class="s235-rank-no">' . (int) $r['rk'] . '</td><th scope="row">' . s235_who($r['team']) . '</th><td>' . (int) $r['pl'] . '</td>'
            . ($wide ? '<td class="s235-roomy">' . (int) $r['w'] . '</td><td class="s235-roomy">' . (int) $r['d'] . '</td><td class="s235-roomy">' . (int) $r['l'] . '</td><td class="s235-roomy">' . (int) $r['gf'] . ':' . (int) $r['ga'] . '</td>' : '')
            . '<td>' . ($gd > 0 ? '+' : '') . $gd . '</td><td class="s235-rank-points">' . (int) $r['pts'] . '</td>' . ($wide ? '<td class="s235-roomy">' . s235_form_marks($r['form']) . '</td>' : '') . '</tr>';
    }
    return '<div class="s235-slider"><table class="s235-rank">' . ($group['name'] !== '' && preg_match('/^(?:Bảng|Hạng|Miền|Khu vực|Các đội) /u', $group['name']) ? '<caption>' . esc_html($group['name']) . '</caption>' : '') . '<thead><tr><th scope="col"><abbr title="Thứ hạng">#</abbr></th><th scope="col">Đội</th><th scope="col"><abbr title="Số trận">Tr</abbr></th>'
        . ($wide ? '<th scope="col" class="s235-roomy"><abbr title="Thắng">T</abbr></th><th scope="col" class="s235-roomy"><abbr title="Hoà">H</abbr></th><th scope="col" class="s235-roomy"><abbr title="Thua">B</abbr></th><th scope="col" class="s235-roomy">Bàn</th>' : '')
        . '<th scope="col"><abbr title="Hiệu số">HS</abbr></th><th scope="col">Điểm</th>' . ($wide ? '<th scope="col" class="s235-roomy">5 trận</th>' : '') . '</tr></thead><tbody>' . $rows . '</tbody></table></div>';
}

function s235_view_leagues(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $list = s235_fb_leagues();
    $lands = array();
    foreach ($list['items'] as $l) {
        $lands[$l['country']][] = $l;
    }
    uksort($lands, fn ($a, $b) => strnatcasecmp(remove_accents($a), remove_accents($b)));
    $link = fn ($l) => '<a href="' . esc_url($l['url'] ?: s235_url('standings', array($l['id'], $l['name']))) . '" data-find="' . esc_attr(remove_accents(mb_strtolower($l['name'] . ' ' . $l['country']))) . '">' . esc_html($l['name']) . '</a>';
    $top = '';
    foreach (s235_top_leagues() as $l) {
        $top .= '<a class="s235-contest-card" href="' . esc_url($l['url'] ?: s235_url('standings', array($l['id'], $l['name']))) . '">' . ($l['logo'] !== '' ? '<img src="' . esc_url($l['logo']) . '" alt="" width="40" height="40" loading="lazy" decoding="async">' : '') . '<b>' . esc_html($l['name']) . '</b><small>' . esc_html($l['country']) . '</small></a>';
    }
    $html = '';
    foreach ($lands as $land => $items) {
        $flag = $items[0]['flag'] !== '' ? s235_flag($items[0]['flag'], (string) $land) : '';
        $html .= '<details class="s235-land" data-group><summary>' . $flag . '<span>' . esc_html((string) $land) . '</span><small>' . count($items) . '</small></summary><div class="s235-land-list">' . implode('', array_map($link, $items)) . '</div></details>';
    }
    return array('html' => '<div class="s235-contest-cards">' . $top . '</div>' . s235_state($list, 'Nguồn chưa trả danh mục giải.') . '<div data-board><div class="s235-narrow"><label class="s235-narrow-find">' . s235_icon('search', 18) . '<span class="s235-sr">Tìm giải</span><input type="search" data-find-input placeholder="Tìm trong ' . count($list['items']) . ' giải" autocomplete="off"></label></div><div class="s235-lands">' . $html . '</div><p class="s235-scoreboard-none" data-none hidden>Không có giải nào khớp.</p></div>', 'ttl' => 3600);
}

function s235_league_links(int $id, string $name, string $here): string
{
    $tabs = array();
    foreach (array('league' => 'Tổng quan', 'rounds' => 'Vòng đấu', 'standings' => 'Bảng xếp hạng', 'scorers' => 'Ghi bàn', 'stats' => 'Số liệu', 'form' => 'Phong độ') as $view => $label) {
        $tabs[] = array($label, s235_url($view, array($id, $name)), $view === $here);
    }
    return s235_tabs($tabs, 'Mục của ' . $name);
}

function s235_view_league(array $args, string $tail): ?array
{
    if ($tail === '' && empty($args['league'])) {
        $go = s235_url('leagues');
        return $go !== '' ? array('go' => $go) : s235_view_leagues($args, $tail);
    }
    $pick = s235_league_pick('league', $args, $tail);
    if (!$pick || isset($pick['go'])) {
        return $pick;
    }
    $id = $pick[0];
    $season = s235_fb_league($id);
    $table = s235_fb_table($id);
    $name = $table['items'] || !$season['items'] ? $table['league']['name'] : $season['league']['name'];
    $live = s235_event_pick($season['items'], 'live');
    $next = array_slice(s235_event_pick($season['items'], 'ns'), 0, 10);
    $done = array_reverse(array_slice(s235_event_pick($season['items'], 'ft'), -10));
    $n = s235_fb_totals($season['items']);
    $links = s235_league_links($id, $name, 'league');
    $year = s235_fb_season_name($id, $season['season']);
    $more = s235_url('standings', array($id, $name));
    $rank = $more !== '' ? s235_rank_table($table['items'][0] ?? array('rows' => array(), 'name' => ''), $id, 10, false) : implode('', array_map(fn ($group) => s235_rank_table($group, $id, 0, false), $table['items']));
    return array(
        'html' => $links . s235_state($season, '') . ($n['done'] ? s235_numbers(array(array('Mùa', preg_replace('/^20(?=\d\d\/)/', '', $year)), array('Trận đã đá', $n['done']), array('Bàn thắng', $n['goals']), array('Bàn mỗi trận', s235_number($n['goals'] / $n['done'], 2)))) : '') . s235_fb_open($season['items'])
            . '<div class="s235-two"><div>' . ($live ? s235_section('Đang đá', s235_by_day($live)) : '') . s235_section('Sắp tới', $next ? s235_by_day($next) : s235_none($season, 'Giải chưa có trận nào sắp diễn ra.'), s235_url('rounds', array($id, $name)), 'Từng vòng') . s235_section('Vừa xong', $done ? s235_by_day($done, true) : '') . '</div><div>'
            . s235_section('Bảng xếp hạng', $table['items'] ? $rank : s235_state($table, 'Giải này không có bảng xếp hạng.'), $more, 'Đầy đủ') . '</div></div>',
        'index' => (bool) ($season['items'] || $table['items']),
    ) + ($pick[1] ? array('title' => $name . ' ' . $year, 'lead' => 'Lịch đấu, kết quả và thứ hạng ' . $name . ' mùa ' . $year . '.', 'crumbs' => array(array(get_the_title(s235_view_page(s235_view_key('leagues') ?: s235_view_key('league'))), s235_url('leagues') ?: s235_url('league')))) : array());
}

function s235_view_form(array $args, string $tail): ?array
{
    $pick = s235_league_pick('form', $args, $tail);
    if (!$pick || isset($pick['go'])) {
        return $pick;
    }
    $teams = s235_fb_teams($pick[0]);
    $name = $teams['league']['name'];
    return array('html' => s235_league_tabs('form', $pick[0]) . '<h2 class="s235-view-name">' . esc_html($name) . '</h2>' . ($teams['items'] ? s235_form_table($teams['items']) . s235_fb_open(s235_fb_league($pick[0])['items']) : s235_state($teams, 'Giải chưa có trận nào kết thúc.')), 'index' => (bool) $teams['items'], 'ttl' => 900)
        + ($pick[1] ? array('title' => 'Phong độ các đội ' . $name, 'lead' => 'Sáu trận gần nhất, điểm giành được và thành tích sân nhà, sân khách.') : array());
}

function s235_form_rows(array $teams, int $last = 6): array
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

function s235_form_table(array $teams, int $max = 0): string
{
    $rows = array();
    $set = s235_form_rows($teams);
    foreach ($max ? array_slice($set, 0, $max) : $set as $t) {
        $rows[] = array(s235_who($t['team']), s235_form_marks($t['marks']), '<b>' . $t['points'] . '</b>/' . 3 * $t['games'], implode('-', $t['home']), implode('-', $t['away']));
    }
    return s235_table(array('Đội', '6 trận gần nhất', 'Điểm', 'Sân nhà', 'Sân khách'), $rows, 's235-inputs-table', 'Sân nhà, sân khách: thắng-hoà-thua cả mùa');
}

function s235_match_stats(array $m): string
{
    $html = '';
    foreach ($m['stats'] as $s) {
        $a = (float) str_replace('%', '', $s['home']);
        $b = (float) str_replace('%', '', $s['away']);
        $sum = $a + $b;
        $html .= '<div class="s235-faceoff"><b>' . esc_html($s['home']) . '</b><span>' . esc_html($s['name']) . '</span><b>' . esc_html($s['away']) . '</b><meter min="0" max="100" value="' . ($sum > 0 ? round(100 * $a / $sum) : 50) . '" aria-label="' . esc_attr($s['name'] . ': ' . $s['home'] . ' và ' . $s['away']) . '"></meter></div>';
    }
    return $html;
}

function s235_match_events(array $m): string
{
    $html = '';
    foreach ($m['events'] as $e) {
        $html .= '<li class="s235-beat s235-beat-' . $e['side'] . ' s235-beat-' . $e['kind'] . '"><time>' . esc_html($e['min']) . '</time><span><b>' . esc_html($e['player']) . '</b><small>' . esc_html($e['text'] . ($e['other'] !== '' ? ($e['kind'] === 'goal' ? ', kiến tạo ' : ', ') . $e['other'] : '')) . '</small></span></li>';
    }
    return $html === '' ? '' : '<ol class="s235-beats">' . $html . '</ol>';
}

function s235_match_lineups(array $m): string
{
    $html = '';
    foreach (array('home', 'away') as $side) {
        $set = $m['lineups'][$side] ?? null;
        if (!$set || !$set['xi']) {
            continue;
        }
        $list = fn (array $rows) => implode('', array_map(fn ($r) => '<li><i>' . esc_html((string) ($r['num'] ?? '')) . '</i>' . esc_html((string) ($r['name'] ?? '')) . ' <small>' . (array('G' => 'Thủ môn', 'D' => 'Hậu vệ', 'M' => 'Tiền vệ', 'F' => 'Tiền đạo')[$r['pos'] ?? ''] ?? '') . '</small></li>', $rows));
        $html .= '<div class="s235-squad"><h3>' . esc_html($m['event'][$side]['name']) . ' <small>' . esc_html($set['shape']) . '</small></h3>' . s235_pitch($set) . '<ol class="s235-squad-list">' . $list($set['xi']) . '</ol>' . ($set['subs'] ? '<details><summary>Dự bị (' . count($set['subs']) . ')</summary><ol class="s235-squad-list">' . $list($set['subs']) . '</ol></details>' : '') . ($set['coach'] !== '' ? '<p class="s235-squad-coach">Huấn luyện viên: ' . esc_html($set['coach']) . '</p>' : '') . '</div>';
    }
    return $html === '' ? '' : '<div class="s235-squads">' . $html . '</div>';
}

function s235_short_name(string $name): string
{
    $family = array('Nguyen', 'Tran', 'Le', 'Pham', 'Hoang', 'Huynh', 'Phan', 'Bui', 'Dinh', 'Doan', 'Luong', 'Truong', 'Duong', 'Trinh', 'Ngo');
    $words = explode(' ', trim($name));
    while (count($words) > 2 && in_array(end($words), $family, true) && !in_array($words[0], $family, true)) {
        array_pop($words);
    }
    return (string) end($words);
}

function s235_pitch(array $set): string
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
            $cells .= '<li><i>' . esc_html((string) ($r['num'] ?? '')) . '</i><span>' . esc_html(s235_short_name((string) $r['name'])) . '</span></li>';
        }
        $html .= '<ul>' . $cells . '</ul>';
    }
    return '<div class="s235-pitch" aria-hidden="true">' . $html . '</div>';
}

function s235_match_players(array $m, int $max = 12): string
{
    $set = array_filter($m['players'], fn ($p) => (float) $p['rating'] > 0);
    usort($set, fn ($a, $b) => (float) $b['rating'] <=> (float) $a['rating']);
    $rows = array();
    foreach (array_slice($set, 0, $max) as $p) {
        $photo = $p['photo'] !== '' ? '<img class="s235-face" src="' . esc_url($p['photo']) . '" alt="" width="32" height="32" loading="lazy" decoding="async">' : '';
        $rows[] = array('<span class="s235-athlete">' . $photo . '<span><b>' . esc_html($p['name']) . '</b><small>' . esc_html($m['event'][$p['side']]['name']) . '</small></span></span>', '<b>' . esc_html(s235_number($p['rating'], 1)) . '</b>', (string) (int) $p['mins'], (int) $p['goals'] . '/' . (int) $p['assists'], (int) $p['shots_on'] . '/' . (int) $p['shots'], (string) (int) $p['key_passes']);
    }
    return $rows ? s235_table(array('Cầu thủ', 'Điểm', 'Phút', 'Bàn/kiến tạo', 'Trúng đích/sút', 'Chuyền tạo cơ hội'), $rows) : '';
}

function s235_h2h_count(array $m): array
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

function s235_h2h_row(array $e): string
{
    $row = s235_ui_event($e);
    if (str_contains(wp_strip_all_tags($row), s235_time('d/m', (int) $e['ts']))) {
        return $row;
    }
    return '<div class="s235-h2h-one"><time class="s235-h2h-day" datetime="' . esc_attr(s235_time('Y-m-d', (int) $e['ts'])) . '">' . esc_html(s235_time('d/m/Y', (int) $e['ts'])) . '</time>' . $row . '</div>';
}

function s235_h2h(array $m, int $max = 8): string
{
    $n = s235_h2h_count($m);
    if (!$n['all']) {
        return '';
    }
    return '<div class="s235-h2h"><p class="s235-h2h-sum"><b>' . $n['home'] . '</b><span>' . esc_html($m['event']['home']['name']) . ' thắng</span><b>' . $n['draw'] . '</b><span>hoà</span><b>' . $n['away'] . '</b><span>' . esc_html($m['event']['away']['name']) . ' thắng</span></p><div class="s235-assembly-list">' . implode('', array_map('s235_h2h_row', array_slice(s235_event_pick($m['h2h'], 'ft'), 0, $max))) . '</div></div>';
}

function s235_match_form(array $m): string
{
    $html = '';
    foreach (array('home', 'away') as $side) {
        $rows = '';
        foreach (array_slice($m['form'][$side], 0, 5) as $f) {
            $rows .= '<li>' . esc_html($f['day'] !== '' ? s235_time('d/m', (int) strtotime($f['day'])) : '') . ' <b>' . esc_html($f['score']) . '</b> <small>' . ($f['home'] ? 'sân nhà' : 'sân khách') . '</small></li>';
        }
        $html .= $rows === '' ? '' : '<div><h3>' . esc_html($m['event'][$side]['name']) . '</h3>' . s235_form_marks(array_column(array_slice($m['form'][$side], 0, 5), 'res')) . '<ul class="s235-inputs-list">' . $rows . '</ul></div>';
    }
    return $html === '' ? '' : '<div class="s235-inputs-two">' . $html . '</div>';
}

function s235_chance_card(array $c): string
{
    $scores = '';
    foreach (array_slice($c['scores'], 0, 4, true) as $score => $p) {
        $scores .= '<li><b>' . esc_html((string) $score) . '</b><span>' . s235_number($p, 1) . '%</span></li>';
    }
    return '<article class="s235-helptip" data-find="' . esc_attr(remove_accents(mb_strtolower($c['home']['name'] . ' ' . $c['away']['name'] . ' ' . $c['league']['name']))) . '">' . s235_ui_event($c) . s235_chance($c['chance'], array($c['home']['name'], 'Hoà', $c['away']['name'])) . ($scores !== '' ? '<div class="s235-helptip-scores"><span>Tỷ số dễ xảy ra</span><ol>' . $scores . '</ol></div>' : '') . '</article>';
}

function s235_view_predict(array $args, string $tail): ?array
{
    $day = s235_day_tail($tail, 0, 4);
    if ($day === '') {
        return null;
    }
    $list = s235_fb_chances($day);
    $items = array_slice($list['items'], 0, 30);
    return array(
        'html' => s235_day_nav(s235_view_key('predict'), $day, 0, 4) . s235_stamp($list) . ($items ? '<p class="s235-guideline">Phần trăm được quy đổi từ giá 1X2 và giá tỷ số chính xác của nguồn, đã bỏ phần lợi nhuận. Đây là xác suất, không phải lời khuyên đặt cược.</p><div class="s235-tips">' . implode('', array_map('s235_chance_card', $items)) . '</div>' : s235_none($list, 'Nguồn chưa có giá cho ngày này.')),
        'index' => (bool) $items, 'ttl' => 600,
    ) + ($tail !== '' ? array('title' => 'Dự đoán bóng đá ' . s235_weekday($day) . ' ' . s235_time('d/m/Y', s235_day_ts($day)), 'lead' => 'Xác suất thắng, hoà, thua và tỷ số dễ xảy ra.') : array());
}
