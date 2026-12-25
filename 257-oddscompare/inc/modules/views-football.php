<?php
defined('ABSPATH') || exit;

function s229_view_results(array $args, string $tail): ?array
{
    $day = s229_day_tail($tail, -45, 0);
    if ($day === '') {
        return null;
    }
    $all = s229_fb_day($day);
    $list = s229_list(s229_event_pick($all['items'], 'ft'), $all);
    if ($tail === '' && !$list['items'] && $all['state'] !== 'error') {
        $day = s229_day(-1);
        $all = s229_fb_day($day);
        $list = s229_list(s229_event_pick($all['items'], 'ft'), $all);
    }
    $n = s229_fb_totals($list['items']);
    $open = s229_event_counts($all['items'])['unk'];
    return array(
        'html' => s229_day_nav(s229_view_key('results'), $day, -10, 0) . s229_live('results', s229_stamp($list)
            . ($n['done'] ? s229_numbers(array(array('Trận đã xong', $n['done']), array('Bàn thắng', $n['goals']), array('Bàn mỗi trận', s229_number($n['goals'] / $n['done'], 2)), array('Chủ nhà thắng', round(100 * $n['home'] / $n['done']) . '%'))) : '')
            . ($open ? s229_gap($open . ' trận chưa có tỷ số chốt', 'Nguồn chưa xác nhận kết quả cuối cùng nên các trận này không nằm trong danh sách và không được tính vào số liệu.') : '')
            . s229_board($list, 'Chưa có trận nào kết thúc trong ' . s229_day_label($day) . '.', 0, false), $day === s229_day(), $day),
        'index' => (bool) $list['items'], 'ttl' => $day === s229_day() ? 60 : 3600,
    ) + ($tail !== '' ? array('title' => 'Kết quả bóng đá ' . s229_weekday($day) . ' ' . s229_time('d/m/Y', s229_day_ts($day)), 'lead' => $n['done'] . ' trận đã chốt tỷ số.') : array());
}

function s229_top_leagues(): array
{
    $all = s229_fb_leagues()['items'];
    $out = array();
    foreach (S229_SITE['top_leagues'] as $id) {
        if (isset($all[$id])) {
            $out[$id] = $all[$id];
        }
    }
    return $out;
}

function s229_league_pick(string $view, array $args, string $tail): ?array
{
    if (!empty($args['league'])) {
        return $tail === '' ? array((int) $args['league'], false) : null;
    }
    if ($tail === '') {
        return array((int) S229_SITE['top_leagues'][0], false);
    }
    [$id, $slug] = s229_tail_id($tail);
    $league = $id ? (s229_fb_leagues()['items'][$id] ?? null) : null;
    if (!$league && $id && s229_fb_leagues()['items']) {
        return null;
    }
    if ($league && $slug !== s229_slug($league['name'])) {
        return array($id, true, 'go' => s229_url($view, array($id, $league['name'])));
    }
    return $id ? array($id, true) : null;
}

function s229_rank_table(array $group, int $league, int $max = 0, bool $wide = true): string
{
    $rows = '';
    foreach ($group['rows'] as $i => $r) {
        if ($max && $i >= $max) {
            break;
        }
        $gd = (int) $r['gd'];
        $rows .= '<tr' . ($r['zone'][0] !== '' ? ' class="s229-zone-' . $r['zone'][0] . '"' : '') . '><td class="s229-rank-no">' . (int) $r['rk'] . '</td><th scope="row">' . s229_who($r['team']) . '</th><td>' . (int) $r['pl'] . '</td>'
            . ($wide ? '<td class="s229-roomy">' . (int) $r['w'] . '</td><td class="s229-roomy">' . (int) $r['d'] . '</td><td class="s229-roomy">' . (int) $r['l'] . '</td><td class="s229-roomy">' . (int) $r['gf'] . ':' . (int) $r['ga'] . '</td>' : '')
            . '<td>' . ($gd > 0 ? '+' : '') . $gd . '</td><td class="s229-rank-points">' . (int) $r['pts'] . '</td>' . ($wide ? '<td class="s229-roomy">' . s229_form_marks($r['form']) . '</td>' : '') . '</tr>';
    }
    return '<div class="s229-glide"><table class="s229-rank">' . ($group['name'] !== '' && preg_match('/^(?:Bảng|Hạng|Miền|Khu vực|Các đội) /u', $group['name']) ? '<caption>' . esc_html($group['name']) . '</caption>' : '') . '<thead><tr><th scope="col"><abbr title="Thứ hạng">#</abbr></th><th scope="col">Đội</th><th scope="col"><abbr title="Số trận">Tr</abbr></th>'
        . ($wide ? '<th scope="col" class="s229-roomy"><abbr title="Thắng">T</abbr></th><th scope="col" class="s229-roomy"><abbr title="Hoà">H</abbr></th><th scope="col" class="s229-roomy"><abbr title="Thua">B</abbr></th><th scope="col" class="s229-roomy">Bàn</th>' : '')
        . '<th scope="col"><abbr title="Hiệu số">HS</abbr></th><th scope="col">Điểm</th>' . ($wide ? '<th scope="col" class="s229-roomy">5 trận</th>' : '') . '</tr></thead><tbody>' . $rows . '</tbody></table></div>';
}

function s229_view_leagues(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $list = s229_fb_leagues();
    $lands = array();
    foreach ($list['items'] as $l) {
        $lands[$l['country']][] = $l;
    }
    uksort($lands, fn ($a, $b) => strnatcasecmp(remove_accents($a), remove_accents($b)));
    $link = fn ($l) => '<a href="' . esc_url($l['url'] ?: s229_url('standings', array($l['id'], $l['name']))) . '" data-find="' . esc_attr(remove_accents(mb_strtolower($l['name'] . ' ' . $l['country']))) . '">' . esc_html($l['name']) . '</a>';
    $top = '';
    foreach (s229_top_leagues() as $l) {
        $top .= '<a class="s229-championship-card" href="' . esc_url($l['url'] ?: s229_url('standings', array($l['id'], $l['name']))) . '">' . ($l['logo'] !== '' ? '<img src="' . esc_url($l['logo']) . '" alt="" width="40" height="40" loading="lazy" decoding="async">' : '') . '<b>' . esc_html($l['name']) . '</b><small>' . esc_html($l['country']) . '</small></a>';
    }
    $html = '';
    foreach ($lands as $land => $items) {
        $flag = $items[0]['flag'] !== '' ? s229_flag($items[0]['flag'], (string) $land) : '';
        $html .= '<details class="s229-land" data-group><summary>' . $flag . '<span>' . esc_html((string) $land) . '</span><small>' . count($items) . '</small></summary><div class="s229-land-list">' . implode('', array_map($link, $items)) . '</div></details>';
    }
    return array('html' => '<div class="s229-championship-cards">' . $top . '</div>' . s229_state($list, 'Nguồn chưa trả danh mục giải.') . '<div data-board><div class="s229-refine"><label class="s229-refine-find">' . s229_icon('search', 18) . '<span class="s229-sr">Tìm giải</span><input type="search" data-find-input placeholder="Tìm trong ' . count($list['items']) . ' giải" autocomplete="off"></label></div><div class="s229-lands">' . $html . '</div><p class="s229-scoreboard-none" data-none hidden>Không có giải nào khớp.</p></div>', 'ttl' => 3600);
}

function s229_league_links(int $id, string $name, string $here): string
{
    $tabs = array();
    foreach (array('league' => 'Tổng quan', 'rounds' => 'Vòng đấu', 'standings' => 'Bảng xếp hạng', 'scorers' => 'Ghi bàn', 'stats' => 'Số liệu', 'form' => 'Phong độ') as $view => $label) {
        $tabs[] = array($label, s229_url($view, array($id, $name)), $view === $here);
    }
    return s229_tabs($tabs, 'Mục của ' . $name);
}

function s229_view_league(array $args, string $tail): ?array
{
    if ($tail === '' && empty($args['league'])) {
        $go = s229_url('leagues');
        return $go !== '' ? array('go' => $go) : s229_view_leagues($args, $tail);
    }
    $pick = s229_league_pick('league', $args, $tail);
    if (!$pick || isset($pick['go'])) {
        return $pick;
    }
    $id = $pick[0];
    $season = s229_fb_league($id);
    $table = s229_fb_table($id);
    $name = $table['items'] || !$season['items'] ? $table['league']['name'] : $season['league']['name'];
    $live = s229_event_pick($season['items'], 'live');
    $next = array_slice(s229_event_pick($season['items'], 'ns'), 0, 10);
    $done = array_reverse(array_slice(s229_event_pick($season['items'], 'ft'), -10));
    $n = s229_fb_totals($season['items']);
    $links = s229_league_links($id, $name, 'league');
    $year = s229_fb_season_name($id, $season['season']);
    $more = s229_url('standings', array($id, $name));
    $rank = $more !== '' ? s229_rank_table($table['items'][0] ?? array('rows' => array(), 'name' => ''), $id, 10, false) : implode('', array_map(fn ($group) => s229_rank_table($group, $id, 0, false), $table['items']));
    return array(
        'html' => $links . s229_state($season, '') . ($n['done'] ? s229_numbers(array(array('Mùa', preg_replace('/^20(?=\d\d\/)/', '', $year)), array('Trận đã đá', $n['done']), array('Bàn thắng', $n['goals']), array('Bàn mỗi trận', s229_number($n['goals'] / $n['done'], 2)))) : '') . s229_fb_open($season['items'])
            . '<div class="s229-two"><div>' . ($live ? s229_section('Đang đá', s229_by_day($live)) : '') . s229_section('Sắp tới', $next ? s229_by_day($next) : s229_none($season, 'Giải chưa có trận nào sắp diễn ra.'), s229_url('rounds', array($id, $name)), 'Từng vòng') . s229_section('Vừa xong', $done ? s229_by_day($done, true) : '') . '</div><div>'
            . s229_section('Bảng xếp hạng', $table['items'] ? $rank : s229_state($table, 'Giải này không có bảng xếp hạng.'), $more, 'Đầy đủ') . '</div></div>',
        'index' => (bool) ($season['items'] || $table['items']),
    ) + ($pick[1] ? array('title' => $name . ' ' . $year, 'lead' => 'Lịch đấu, kết quả và thứ hạng ' . $name . ' mùa ' . $year . '.', 'crumbs' => array(array(get_the_title(s229_view_page(s229_view_key('leagues') ?: s229_view_key('league'))), s229_url('leagues') ?: s229_url('league')))) : array());
}

function s229_match_stats(array $m): string
{
    $html = '';
    foreach ($m['stats'] as $s) {
        $a = (float) str_replace('%', '', $s['home']);
        $b = (float) str_replace('%', '', $s['away']);
        $sum = $a + $b;
        $html .= '<div class="s229-matchup"><b>' . esc_html($s['home']) . '</b><span>' . esc_html($s['name']) . '</span><b>' . esc_html($s['away']) . '</b><meter min="0" max="100" value="' . ($sum > 0 ? round(100 * $a / $sum) : 50) . '" aria-label="' . esc_attr($s['name'] . ': ' . $s['home'] . ' và ' . $s['away']) . '"></meter></div>';
    }
    return $html;
}

function s229_match_events(array $m): string
{
    $html = '';
    foreach ($m['events'] as $e) {
        $html .= '<li class="s229-beat s229-beat-' . $e['side'] . ' s229-beat-' . $e['kind'] . '"><time>' . esc_html($e['min']) . '</time><span><b>' . esc_html($e['player']) . '</b><small>' . esc_html($e['text'] . ($e['other'] !== '' ? ($e['kind'] === 'goal' ? ', kiến tạo ' : ', ') . $e['other'] : '')) . '</small></span></li>';
    }
    return $html === '' ? '' : '<ol class="s229-beats">' . $html . '</ol>';
}

function s229_match_lineups(array $m): string
{
    $html = '';
    foreach (array('home', 'away') as $side) {
        $set = $m['lineups'][$side] ?? null;
        if (!$set || !$set['xi']) {
            continue;
        }
        $list = fn (array $rows) => implode('', array_map(fn ($r) => '<li><i>' . esc_html((string) ($r['num'] ?? '')) . '</i>' . esc_html((string) ($r['name'] ?? '')) . ' <small>' . (array('G' => 'Thủ môn', 'D' => 'Hậu vệ', 'M' => 'Tiền vệ', 'F' => 'Tiền đạo')[$r['pos'] ?? ''] ?? '') . '</small></li>', $rows));
        $html .= '<div class="s229-squad"><h3>' . esc_html($m['event'][$side]['name']) . ' <small>' . esc_html($set['shape']) . '</small></h3>' . s229_pitch($set) . '<ol class="s229-squad-list">' . $list($set['xi']) . '</ol>' . ($set['subs'] ? '<details><summary>Dự bị (' . count($set['subs']) . ')</summary><ol class="s229-squad-list">' . $list($set['subs']) . '</ol></details>' : '') . ($set['coach'] !== '' ? '<p class="s229-squad-coach">Huấn luyện viên: ' . esc_html($set['coach']) . '</p>' : '') . '</div>';
    }
    return $html === '' ? '' : '<div class="s229-squads">' . $html . '</div>';
}

function s229_short_name(string $name): string
{
    $family = array('Nguyen', 'Tran', 'Le', 'Pham', 'Hoang', 'Huynh', 'Phan', 'Bui', 'Dinh', 'Doan', 'Luong', 'Truong', 'Duong', 'Trinh', 'Ngo');
    $words = explode(' ', trim($name));
    while (count($words) > 2 && in_array(end($words), $family, true) && !in_array($words[0], $family, true)) {
        array_pop($words);
    }
    return (string) end($words);
}

function s229_pitch(array $set): string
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
            $cells .= '<li><i>' . esc_html((string) ($r['num'] ?? '')) . '</i><span>' . esc_html(s229_short_name((string) $r['name'])) . '</span></li>';
        }
        $html .= '<ul>' . $cells . '</ul>';
    }
    return '<div class="s229-pitch" aria-hidden="true">' . $html . '</div>';
}

function s229_match_players(array $m, int $max = 12): string
{
    $set = array_filter($m['players'], fn ($p) => (float) $p['rating'] > 0);
    usort($set, fn ($a, $b) => (float) $b['rating'] <=> (float) $a['rating']);
    $rows = array();
    foreach (array_slice($set, 0, $max) as $p) {
        $photo = $p['photo'] !== '' ? '<img class="s229-face" src="' . esc_url($p['photo']) . '" alt="" width="32" height="32" loading="lazy" decoding="async">' : '';
        $rows[] = array('<span class="s229-sportsman">' . $photo . '<span><b>' . esc_html($p['name']) . '</b><small>' . esc_html($m['event'][$p['side']]['name']) . '</small></span></span>', '<b>' . esc_html(s229_number($p['rating'], 1)) . '</b>', (string) (int) $p['mins'], (int) $p['goals'] . '/' . (int) $p['assists'], (int) $p['shots_on'] . '/' . (int) $p['shots'], (string) (int) $p['key_passes']);
    }
    return $rows ? s229_table(array('Cầu thủ', 'Điểm', 'Phút', 'Bàn/kiến tạo', 'Trúng đích/sút', 'Chuyền tạo cơ hội'), $rows) : '';
}

function s229_chance(array $percent, array $names): string
{
    $html = '';
    foreach (array('home', 'draw', 'away') as $i => $side) {
        $html .= '<li class="s229-prospect-' . $side . '"><b>' . round($percent[$i]) . '%</b><span>' . esc_html($names[$i]) . '</span><meter min="0" max="100" value="' . round($percent[$i]) . '"></meter></li>';
    }
    return '<ul class="s229-prospect">' . $html . '</ul>';
}

function s229_h2h_count(array $m): array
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

function s229_h2h_row(array $e): string
{
    $row = s229_ui_event($e);
    if (str_contains(wp_strip_all_tags($row), s229_time('d/m', (int) $e['ts']))) {
        return $row;
    }
    return '<div class="s229-h2h-one"><time class="s229-h2h-day" datetime="' . esc_attr(s229_time('Y-m-d', (int) $e['ts'])) . '">' . esc_html(s229_time('d/m/Y', (int) $e['ts'])) . '</time>' . $row . '</div>';
}

function s229_h2h(array $m, int $max = 8): string
{
    $n = s229_h2h_count($m);
    if (!$n['all']) {
        return '';
    }
    return '<div class="s229-h2h"><p class="s229-h2h-sum"><b>' . $n['home'] . '</b><span>' . esc_html($m['event']['home']['name']) . ' thắng</span><b>' . $n['draw'] . '</b><span>hoà</span><b>' . $n['away'] . '</b><span>' . esc_html($m['event']['away']['name']) . ' thắng</span></p><div class="s229-grouping-list">' . implode('', array_map('s229_h2h_row', array_slice(s229_event_pick($m['h2h'], 'ft'), 0, $max))) . '</div></div>';
}

function s229_match_form(array $m): string
{
    $html = '';
    foreach (array('home', 'away') as $side) {
        $rows = '';
        foreach (array_slice($m['form'][$side], 0, 5) as $f) {
            $rows .= '<li>' . esc_html($f['day'] !== '' ? s229_time('d/m', (int) strtotime($f['day'])) : '') . ' <b>' . esc_html($f['score']) . '</b> <small>' . ($f['home'] ? 'sân nhà' : 'sân khách') . '</small></li>';
        }
        $html .= $rows === '' ? '' : '<div><h3>' . esc_html($m['event'][$side]['name']) . '</h3>' . s229_form_marks(array_column(array_slice($m['form'][$side], 0, 5), 'res')) . '<ul class="s229-inputs-list">' . $rows . '</ul></div>';
    }
    return $html === '' ? '' : '<div class="s229-inputs-two">' . $html . '</div>';
}

function s229_chance_card(array $c): string
{
    $scores = '';
    foreach (array_slice($c['scores'], 0, 4, true) as $score => $p) {
        $scores .= '<li><b>' . esc_html((string) $score) . '</b><span>' . s229_number($p, 1) . '%</span></li>';
    }
    return '<article class="s229-bubble" data-find="' . esc_attr(remove_accents(mb_strtolower($c['home']['name'] . ' ' . $c['away']['name'] . ' ' . $c['league']['name']))) . '">' . s229_ui_event($c) . s229_chance($c['chance'], array($c['home']['name'], 'Hoà', $c['away']['name'])) . ($scores !== '' ? '<div class="s229-bubble-scores"><span>Tỷ số dễ xảy ra</span><ol>' . $scores . '</ol></div>' : '') . '</article>';
}

function s229_view_predict(array $args, string $tail): ?array
{
    $day = s229_day_tail($tail, 0, 4);
    if ($day === '') {
        return null;
    }
    $list = s229_fb_chances($day);
    $items = array_slice($list['items'], 0, 30);
    return array(
        'html' => s229_day_nav(s229_view_key('predict'), $day, 0, 4) . s229_stamp($list) . ($items ? '<p class="s229-guideline">Phần trăm được quy đổi từ giá 1X2 và giá tỷ số chính xác của nguồn, đã bỏ phần lợi nhuận. Đây là xác suất, không phải lời khuyên đặt cược.</p><div class="s229-tips">' . implode('', array_map('s229_chance_card', $items)) . '</div>' : s229_none($list, 'Nguồn chưa có giá cho ngày này.')),
        'index' => (bool) $items, 'ttl' => 600,
    ) + ($tail !== '' ? array('title' => 'Dự đoán bóng đá ' . s229_weekday($day) . ' ' . s229_time('d/m/Y', s229_day_ts($day)), 'lead' => 'Xác suất thắng, hoà, thua và tỷ số dễ xảy ra.') : array());
}
