<?php
defined('ABSPATH') || exit;

function s107_view_live(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $live = s107_fb_live();
    $next = s107_fb_hot(1000);
    $next = s107_list(array_slice(s107_event_pick($next['items'], 'ns'), 0, 24), $next);
    $html = s107_live('live', s107_stamp($live) . ($live['items'] ? s107_board($live, '') : s107_state($live, 'Lúc này không có trận nào đang đá. Các trận gần giờ bóng lăn nhất ở ngay bên dưới.')));
    return array('html' => $html . s107_section('Sắp bóng lăn', $next['items'] ? s107_by_day($next['items']) : s107_state($next, 'Nguồn chưa có trận sắp diễn ra.'), s107_url('fixtures')), 'ttl' => 30);
}

function s107_view_fixtures(array $args, string $tail): ?array
{
    $day = s107_day_tail($tail, -1, 13);
    if ($day === '') {
        return null;
    }
    $day = $tail === '' && !empty($args['offset']) ? s107_day((int) $args['offset']) : $day;
    $list = s107_fb_day($day);
    $key = s107_view_key('fixtures');
    $label = s107_day_label($day);
    return array(
        'html' => s107_day_nav($key, $day, -1, 7) . s107_live('day', s107_stamp($list) . s107_board($list, 'Nguồn chưa xếp trận nào cho ' . $label . '.'), $day === s107_day(), $day),
        'index' => (bool) $list['items'], 'ttl' => $day === s107_day() ? 45 : 600,
    ) + ($tail !== '' ? array('title' => 'Lịch bóng đá ' . s107_weekday($day) . ' ' . s107_time('d/m/Y', s107_day_ts($day)), 'lead' => count($list['items']) . ' trận theo giờ Việt Nam.') : array());
}

function s107_view_results(array $args, string $tail): ?array
{
    $day = s107_day_tail($tail, -45, 0);
    if ($day === '') {
        return null;
    }
    $all = s107_fb_day($day);
    $list = s107_list(s107_event_pick($all['items'], 'ft'), $all);
    if ($tail === '' && !$list['items'] && $all['state'] !== 'error') {
        $day = s107_day(-1);
        $all = s107_fb_day($day);
        $list = s107_list(s107_event_pick($all['items'], 'ft'), $all);
    }
    $n = s107_fb_totals($list['items']);
    $open = s107_event_counts($all['items'])['unk'];
    return array(
        'html' => s107_day_nav(s107_view_key('results'), $day, -10, 0) . s107_live('results', s107_stamp($list)
            . ($n['done'] ? s107_numbers(array(array('Trận đã xong', $n['done']), array('Bàn thắng', $n['goals']), array('Bàn mỗi trận', s107_number($n['goals'] / $n['done'], 2)), array('Chủ nhà thắng', round(100 * $n['home'] / $n['done']) . '%'))) : '')
            . ($open ? s107_gap($open . ' trận chưa có tỷ số chốt', 'Nguồn chưa xác nhận kết quả cuối cùng nên các trận này không nằm trong danh sách và không được tính vào số liệu.') : '')
            . s107_board($list, 'Chưa có trận nào kết thúc trong ' . s107_day_label($day) . '.', 0, false), $day === s107_day(), $day),
        'index' => (bool) $list['items'], 'ttl' => $day === s107_day() ? 60 : 3600,
    ) + ($tail !== '' ? array('title' => 'Kết quả bóng đá ' . s107_weekday($day) . ' ' . s107_time('d/m/Y', s107_day_ts($day)), 'lead' => $n['done'] . ' trận đã chốt tỷ số.') : array());
}

function s107_top_leagues(): array
{
    $all = s107_fb_leagues()['items'];
    $out = array();
    foreach (S107_SITE['top_leagues'] as $id) {
        if (isset($all[$id])) {
            $out[$id] = $all[$id];
        }
    }
    return $out;
}

function s107_league_tabs(string $view, int $here): string
{
    $tabs = array();
    foreach (s107_top_leagues() as $id => $l) {
        $tabs[] = array($l['name'], s107_url($view, array($id, $l['name'])), $id === $here);
    }
    return s107_tabs($tabs, 'Chọn giải');
}

function s107_league_pick(string $view, array $args, string $tail): ?array
{
    if (!empty($args['league'])) {
        return $tail === '' ? array((int) $args['league'], false) : null;
    }
    if ($tail === '') {
        return array((int) S107_SITE['top_leagues'][0], false);
    }
    [$id, $slug] = s107_tail_id($tail);
    $league = $id ? (s107_fb_leagues()['items'][$id] ?? null) : null;
    if (!$league && $id && s107_fb_leagues()['items']) {
        return null;
    }
    if ($league && $slug !== s107_slug($league['name'])) {
        return array($id, true, 'go' => s107_url($view, array($id, $league['name'])));
    }
    return $id ? array($id, true) : null;
}

function s107_rank_table(array $group, int $league, int $max = 0, bool $wide = true): string
{
    $rows = '';
    foreach ($group['rows'] as $i => $r) {
        if ($max && $i >= $max) {
            break;
        }
        $gd = (int) $r['gd'];
        $rows .= '<tr' . ($r['zone'][0] !== '' ? ' class="s107-zone-' . $r['zone'][0] . '"' : '') . '><td class="s107-rank-no">' . (int) $r['rk'] . '</td><th scope="row">' . s107_who($r['team']) . '</th><td>' . (int) $r['pl'] . '</td>'
            . ($wide ? '<td class="s107-expanse">' . (int) $r['w'] . '</td><td class="s107-expanse">' . (int) $r['d'] . '</td><td class="s107-expanse">' . (int) $r['l'] . '</td><td class="s107-expanse">' . (int) $r['gf'] . ':' . (int) $r['ga'] . '</td>' : '')
            . '<td>' . ($gd > 0 ? '+' : '') . $gd . '</td><td class="s107-rank-points">' . (int) $r['pts'] . '</td>' . ($wide ? '<td class="s107-expanse">' . s107_form_marks($r['form']) . '</td>' : '') . '</tr>';
    }
    return '<div class="s107-glide"><table class="s107-rank">' . ($group['name'] !== '' && preg_match('/^Bảng /u', $group['name']) ? '<caption>' . esc_html($group['name']) . '</caption>' : '') . '<thead><tr><th scope="col"><abbr title="Thứ hạng">#</abbr></th><th scope="col">Đội</th><th scope="col"><abbr title="Số trận">Tr</abbr></th>'
        . ($wide ? '<th scope="col" class="s107-expanse"><abbr title="Thắng">T</abbr></th><th scope="col" class="s107-expanse"><abbr title="Hoà">H</abbr></th><th scope="col" class="s107-expanse"><abbr title="Thua">B</abbr></th><th scope="col" class="s107-expanse">Bàn</th>' : '')
        . '<th scope="col"><abbr title="Hiệu số">HS</abbr></th><th scope="col">Điểm</th>' . ($wide ? '<th scope="col" class="s107-expanse">5 trận</th>' : '') . '</tr></thead><tbody>' . $rows . '</tbody></table></div>';
}

function s107_rank_keys(array $group): string
{
    $keys = array();
    foreach ($group['rows'] as $r) {
        if ($r['zone'][0] !== '') {
            $keys[$r['zone'][1]] = $r['zone'][0];
        }
    }
    $html = '';
    foreach ($keys as $name => $kind) {
        $html .= '<li class="s107-key-' . $kind . '">' . esc_html((string) $name) . '</li>';
    }
    return $html === '' ? '' : '<ul class="s107-keys">' . $html . '</ul>';
}

function s107_rank_all(array $table): string
{
    $html = '';
    foreach ($table['items'] as $group) {
        $html .= '<div class="s107-rank-box">' . s107_rank_table($group, (int) $table['league']['id']) . '</div>';
    }
    return $html === '' ? s107_state($table, 'Giải này chưa có bảng xếp hạng ở mùa hiện tại.') : s107_state($table, '') . (count($table['items']) > 1 ? '<div class="s107-rank-many">' . $html . '</div>' : $html) . s107_rank_keys($table['items'][0]);
}

function s107_view_standings(array $args, string $tail): ?array
{
    $pick = s107_league_pick('standings', $args, $tail);
    if (!$pick || isset($pick['go'])) {
        return $pick;
    }
    $table = s107_fb_table($pick[0]);
    $season = $table['season'] ? s107_fb_season_name($pick[0], $table['season']) : '';
    return array(
        'html' => (empty($args['league']) ? s107_league_tabs('standings', $pick[0]) : '') . '<h2 class="s107-view-name">' . esc_html($table['league']['name']) . ($season !== '' ? ' <small>mùa ' . esc_html($season) . '</small>' : '') . '</h2>' . s107_stamp($table) . s107_rank_all($table),
        'index' => (bool) $table['items'],
    ) + ($pick[1] ? array('title' => 'Bảng xếp hạng ' . $table['league']['name'] . ($season !== '' ? ' ' . $season : ''), 'lead' => 'Thứ hạng, hiệu số và phong độ năm trận gần nhất của ' . $table['league']['name'] . '.') : array());
}

function s107_view_leagues(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $list = s107_fb_leagues();
    $lands = array();
    foreach ($list['items'] as $l) {
        $lands[$l['country']][] = $l;
    }
    uksort($lands, fn ($a, $b) => strnatcasecmp(remove_accents($a), remove_accents($b)));
    $link = fn ($l) => '<a href="' . esc_url($l['url'] ?: s107_url('standings', array($l['id'], $l['name']))) . '" data-find="' . esc_attr(remove_accents(mb_strtolower($l['name'] . ' ' . $l['country']))) . '">' . esc_html($l['name']) . '</a>';
    $top = '';
    foreach (s107_top_leagues() as $l) {
        $top .= '<a class="s107-championship-card" href="' . esc_url($l['url'] ?: s107_url('standings', array($l['id'], $l['name']))) . '">' . ($l['logo'] !== '' ? '<img src="' . esc_url($l['logo']) . '" alt="" width="40" height="40" loading="lazy" decoding="async">' : '') . '<b>' . esc_html($l['name']) . '</b><small>' . esc_html($l['country']) . '</small></a>';
    }
    $html = '';
    foreach ($lands as $land => $items) {
        $flag = $items[0]['flag'] !== '' ? s107_flag($items[0]['flag'], (string) $land) : '';
        $html .= '<details class="s107-land" data-group><summary>' . $flag . '<span>' . esc_html((string) $land) . '</span><small>' . count($items) . '</small></summary><div class="s107-land-list">' . implode('', array_map($link, $items)) . '</div></details>';
    }
    return array('html' => '<div class="s107-championship-cards">' . $top . '</div>' . s107_state($list, 'Nguồn chưa trả danh mục giải.') . '<div data-board><div class="s107-sifter"><label class="s107-sifter-find">' . s107_icon('search', 18) . '<span class="s107-sr">Tìm giải</span><input type="search" data-find-input placeholder="Tìm trong ' . count($list['items']) . ' giải" autocomplete="off"></label></div><div class="s107-lands">' . $html . '</div><p class="s107-listing-none" data-none hidden>Không có giải nào khớp.</p></div>', 'ttl' => 3600);
}

function s107_league_links(int $id, string $name, string $here): string
{
    $tabs = array();
    foreach (array('league' => 'Tổng quan', 'rounds' => 'Vòng đấu', 'standings' => 'Bảng xếp hạng', 'scorers' => 'Ghi bàn', 'stats' => 'Số liệu', 'form' => 'Phong độ') as $view => $label) {
        $tabs[] = array($label, s107_url($view, array($id, $name)), $view === $here);
    }
    return s107_tabs($tabs, 'Mục của ' . $name);
}

function s107_view_league(array $args, string $tail): ?array
{
    if ($tail === '' && empty($args['league'])) {
        $go = s107_url('leagues');
        return $go !== '' ? array('go' => $go) : s107_view_leagues($args, $tail);
    }
    $pick = s107_league_pick('league', $args, $tail);
    if (!$pick || isset($pick['go'])) {
        return $pick;
    }
    $id = $pick[0];
    $season = s107_fb_league($id);
    $table = s107_fb_table($id);
    $name = $table['items'] || !$season['items'] ? $table['league']['name'] : $season['league']['name'];
    $live = s107_event_pick($season['items'], 'live');
    $next = array_slice(s107_event_pick($season['items'], 'ns'), 0, 10);
    $done = array_reverse(array_slice(s107_event_pick($season['items'], 'ft'), -10));
    $n = s107_fb_totals($season['items']);
    $links = s107_league_links($id, $name, 'league');
    $year = s107_fb_season_name($id, $season['season']);
    $more = s107_url('standings', array($id, $name));
    $rank = $more !== '' ? s107_rank_table($table['items'][0] ?? array('rows' => array(), 'name' => ''), $id, 10, false) : implode('', array_map(fn ($group) => s107_rank_table($group, $id, 0, false), $table['items']));
    return array(
        'html' => $links . s107_state($season, '') . ($n['done'] ? s107_numbers(array(array('Mùa', preg_replace('/^20(?=\d\d\/)/', '', $year)), array('Trận đã đá', $n['done']), array('Bàn thắng', $n['goals']), array('Bàn mỗi trận', s107_number($n['goals'] / $n['done'], 2)))) : '') . s107_fb_open($season['items'])
            . '<div class="s107-two"><div>' . ($live ? s107_section('Đang đá', s107_by_day($live)) : '') . s107_section('Sắp tới', $next ? s107_by_day($next) : s107_none($season, 'Giải chưa có trận nào sắp diễn ra.'), s107_url('rounds', array($id, $name)), 'Từng vòng') . s107_section('Vừa xong', $done ? s107_by_day($done, true) : '') . '</div><div>'
            . s107_section('Bảng xếp hạng', $table['items'] ? $rank : s107_state($table, 'Giải này không có bảng xếp hạng.'), $more, 'Đầy đủ') . '</div></div>',
        'index' => (bool) ($season['items'] || $table['items']),
    ) + ($pick[1] ? array('title' => $name . ' ' . $year, 'lead' => 'Lịch đấu, kết quả và thứ hạng ' . $name . ' mùa ' . $year . '.', 'crumbs' => array(array(get_the_title(s107_view_page(s107_view_key('leagues') ?: s107_view_key('league'))), s107_url('leagues') ?: s107_url('league')))) : array());
}

function s107_scorer_table(array $items, int $max = 0): string
{
    $rows = array();
    foreach ($max ? array_slice($items, 0, $max) : $items as $i => $p) {
        $photo = $p['photo'] !== '' ? '<img class="s107-face" src="' . esc_url($p['photo']) . '" alt="" width="32" height="32" loading="lazy" decoding="async">' : '';
        $rows[] = array(
            '<span class="s107-playerbox"><i>' . ($i + 1) . '</i>' . $photo . '<span><b>' . esc_html($p['name']) . '</b><small>' . esc_html($p['club']['name']) . '</small></span></span>',
            '<b>' . (int) $p['goals'] . '</b>', (string) (int) $p['assists'], (string) (int) $p['apps'], (int) $p['goals'] ? s107_number((int) $p['mins'] / (int) $p['goals']) : '–',
        );
    }
    return s107_table(array('Cầu thủ', 'Bàn', 'Kiến tạo', 'Trận', 'Phút/bàn'), $rows, 's107-scorers');
}

function s107_view_scorers(array $args, string $tail): ?array
{
    $pick = s107_league_pick('scorers', $args, $tail);
    if (!$pick || isset($pick['go'])) {
        return $pick;
    }
    $list = s107_fb_scorers($pick[0]);
    $name = $list['league']['name'];
    $year = s107_fb_season_name($pick[0], $list['season']);
    return array(
        'html' => s107_league_tabs('scorers', $pick[0]) . '<h2 class="s107-view-name">' . esc_html($name) . ' <small>mùa ' . esc_html($year) . '</small></h2>' . s107_fb_late($list) . ($list['items'] ? s107_state($list, '') . s107_scorer_table($list['items']) : s107_state($list, 'Nguồn chưa công bố danh sách ghi bàn của ' . $name . '.')),
        'index' => (bool) $list['items'], 'ttl' => 900,
    ) + ($pick[1] ? array('title' => 'Vua phá lưới ' . $name . ' ' . $year, 'lead' => 'Số bàn, kiến tạo và số phút cho mỗi bàn ở ' . $name . '.') : array());
}

function s107_view_form(array $args, string $tail): ?array
{
    $pick = s107_league_pick('form', $args, $tail);
    if (!$pick || isset($pick['go'])) {
        return $pick;
    }
    $teams = s107_fb_teams($pick[0]);
    $name = $teams['league']['name'];
    return array('html' => s107_league_tabs('form', $pick[0]) . '<h2 class="s107-view-name">' . esc_html($name) . '</h2>' . ($teams['items'] ? s107_form_table($teams['items']) . s107_fb_open(s107_fb_league($pick[0])['items']) : s107_state($teams, 'Giải chưa có trận nào kết thúc.')), 'index' => (bool) $teams['items'], 'ttl' => 900)
        + ($pick[1] ? array('title' => 'Phong độ các đội ' . $name, 'lead' => 'Sáu trận gần nhất, điểm giành được và thành tích sân nhà, sân khách.') : array());
}

function s107_form_rows(array $teams, int $last = 6): array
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

function s107_form_table(array $teams, int $max = 0): string
{
    $rows = array();
    $set = s107_form_rows($teams);
    foreach ($max ? array_slice($set, 0, $max) : $set as $t) {
        $rows[] = array(s107_who($t['team']), s107_form_marks($t['marks']), '<b>' . $t['points'] . '</b>/' . 3 * $t['games'], implode('-', $t['home']), implode('-', $t['away']));
    }
    return s107_table(array('Đội', '6 trận gần nhất', 'Điểm', 'Sân nhà', 'Sân khách'), $rows, 's107-blank-table', 'Sân nhà, sân khách: thắng-hoà-thua cả mùa');
}

function s107_match_stats(array $m): string
{
    $html = '';
    foreach ($m['stats'] as $s) {
        $a = (float) str_replace('%', '', $s['home']);
        $b = (float) str_replace('%', '', $s['away']);
        $sum = $a + $b;
        $html .= '<div class="s107-faceoff"><b>' . esc_html($s['home']) . '</b><span>' . esc_html($s['name']) . '</span><b>' . esc_html($s['away']) . '</b><meter min="0" max="100" value="' . ($sum > 0 ? round(100 * $a / $sum) : 50) . '" aria-label="' . esc_attr($s['name'] . ': ' . $s['home'] . ' và ' . $s['away']) . '"></meter></div>';
    }
    return $html;
}

function s107_match_events(array $m): string
{
    $html = '';
    foreach ($m['events'] as $e) {
        $html .= '<li class="s107-beat s107-beat-' . $e['side'] . ' s107-beat-' . $e['kind'] . '"><time>' . esc_html($e['min']) . '</time><span><b>' . esc_html($e['player']) . '</b><small>' . esc_html($e['text'] . ($e['other'] !== '' ? ($e['kind'] === 'goal' ? ', kiến tạo ' : ', ') . $e['other'] : '')) . '</small></span></li>';
    }
    return $html === '' ? '' : '<ol class="s107-beats">' . $html . '</ol>';
}

function s107_match_lineups(array $m): string
{
    $html = '';
    foreach (array('home', 'away') as $side) {
        $set = $m['lineups'][$side] ?? null;
        if (!$set || !$set['xi']) {
            continue;
        }
        $list = fn (array $rows) => implode('', array_map(fn ($r) => '<li><i>' . esc_html((string) ($r['num'] ?? '')) . '</i>' . esc_html((string) ($r['name'] ?? '')) . ' <small>' . esc_html((string) ($r['pos'] ?? '')) . '</small></li>', $rows));
        $html .= '<div class="s107-squad"><h3>' . esc_html($m['event'][$side]['name']) . ' <small>' . esc_html($set['shape']) . '</small></h3>' . s107_pitch($set) . '<ol class="s107-squad-list">' . $list($set['xi']) . '</ol>' . ($set['subs'] ? '<details><summary>Dự bị (' . count($set['subs']) . ')</summary><ol class="s107-squad-list">' . $list($set['subs']) . '</ol></details>' : '') . ($set['coach'] !== '' ? '<p class="s107-squad-coach">Huấn luyện viên: ' . esc_html($set['coach']) . '</p>' : '') . '</div>';
    }
    return $html === '' ? '' : '<div class="s107-squads">' . $html . '</div>';
}

function s107_short_name(string $name): string
{
    $family = array('Nguyen', 'Tran', 'Le', 'Pham', 'Hoang', 'Huynh', 'Phan', 'Bui', 'Dinh', 'Doan', 'Luong', 'Truong', 'Duong', 'Trinh', 'Ngo');
    $words = explode(' ', trim($name));
    while (count($words) > 2 && in_array(end($words), $family, true) && !in_array($words[0], $family, true)) {
        array_pop($words);
    }
    return (string) end($words);
}

function s107_pitch(array $set): string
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
            $cells .= '<li><i>' . esc_html((string) ($r['num'] ?? '')) . '</i><span>' . esc_html(s107_short_name((string) $r['name'])) . '</span></li>';
        }
        $html .= '<ul>' . $cells . '</ul>';
    }
    return '<div class="s107-pitch" aria-hidden="true">' . $html . '</div>';
}

function s107_match_players(array $m, int $max = 12): string
{
    $set = array_filter($m['players'], fn ($p) => (float) $p['rating'] > 0);
    usort($set, fn ($a, $b) => (float) $b['rating'] <=> (float) $a['rating']);
    $rows = array();
    foreach (array_slice($set, 0, $max) as $p) {
        $photo = $p['photo'] !== '' ? '<img class="s107-face" src="' . esc_url($p['photo']) . '" alt="" width="32" height="32" loading="lazy" decoding="async">' : '';
        $rows[] = array('<span class="s107-playerbox">' . $photo . '<span><b>' . esc_html($p['name']) . '</b><small>' . esc_html($m['event'][$p['side']]['name']) . '</small></span></span>', '<b>' . esc_html(s107_number($p['rating'], 1)) . '</b>', (string) (int) $p['mins'], (int) $p['goals'] . '/' . (int) $p['assists'], (int) $p['shots_on'] . '/' . (int) $p['shots'], (string) (int) $p['key_passes']);
    }
    return $rows ? s107_table(array('Cầu thủ', 'Điểm', 'Phút', 'Bàn/kiến tạo', 'Trúng đích/sút', 'Chuyền tạo cơ hội'), $rows) : '';
}

function s107_chance(array $percent, array $names): string
{
    $html = '';
    foreach (array('home', 'draw', 'away') as $i => $side) {
        $html .= '<li class="s107-probability-' . $side . '"><b>' . round($percent[$i]) . '%</b><span>' . esc_html($names[$i]) . '</span><meter min="0" max="100" value="' . round($percent[$i]) . '"></meter></li>';
    }
    return '<ul class="s107-probability">' . $html . '</ul>';
}

function s107_h2h_count(array $m): array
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

function s107_h2h_row(array $e): string
{
    $row = s107_ui_event($e);
    if (str_contains(wp_strip_all_tags($row), s107_time('d/m', (int) $e['ts']))) {
        return $row;
    }
    return '<div class="s107-h2h-one"><time class="s107-h2h-day" datetime="' . esc_attr(s107_time('Y-m-d', (int) $e['ts'])) . '">' . esc_html(s107_time('d/m/Y', (int) $e['ts'])) . '</time>' . $row . '</div>';
}

function s107_h2h(array $m, int $max = 8): string
{
    $n = s107_h2h_count($m);
    if (!$n['all']) {
        return '';
    }
    return '<div class="s107-h2h"><p class="s107-h2h-sum"><b>' . $n['home'] . '</b><span>' . esc_html($m['event']['home']['name']) . ' thắng</span><b>' . $n['draw'] . '</b><span>hoà</span><b>' . $n['away'] . '</b><span>' . esc_html($m['event']['away']['name']) . ' thắng</span></p><div class="s107-grouping-list">' . implode('', array_map('s107_h2h_row', array_slice(s107_event_pick($m['h2h'], 'ft'), 0, $max))) . '</div></div>';
}

function s107_match_form(array $m): string
{
    $html = '';
    foreach (array('home', 'away') as $side) {
        $rows = '';
        foreach (array_slice($m['form'][$side], 0, 5) as $f) {
            $rows .= '<li>' . esc_html($f['day'] !== '' ? s107_time('d/m', (int) strtotime($f['day'])) : '') . ' <b>' . esc_html($f['score']) . '</b> <small>' . ($f['home'] ? 'sân nhà' : 'sân khách') . '</small></li>';
        }
        $html .= $rows === '' ? '' : '<div><h3>' . esc_html($m['event'][$side]['name']) . '</h3>' . s107_form_marks(array_column(array_slice($m['form'][$side], 0, 5), 'res')) . '<ul class="s107-blank-list">' . $rows . '</ul></div>';
    }
    return $html === '' ? '' : '<div class="s107-blank-two">' . $html . '</div>';
}

function s107_match_head(array $m): string
{
    $e = $m['event'];
    $side = fn (array $t) => '<div class="s107-points-team">' . s107_logo($t, 72) . '<h2>' . ($t['url'] !== '' ? '<a href="' . esc_url($t['url']) . '">' . esc_html($t['name']) . '</a>' : esc_html($t['name'])) . '</h2></div>';
    $meta = array_filter(array($e['round'], s107_time('H:i d/m/Y', $e['ts']), $e['venue'], $m['referee'] !== '' ? 'Trọng tài ' . $m['referee'] : ''));
    return '<div class="s107-points s107-is-' . $e['state'] . '"><p class="s107-points-league">' . ($e['league']['url'] !== '' ? '<a href="' . esc_url($e['league']['url']) . '">' . esc_html($e['league']['name']) . '</a>' : esc_html($e['league']['name'])) . '</p><div class="s107-points-row">' . $side($e['home']) . '<div class="s107-points-mid"><strong>' . esc_html($e['state'] === 'ns' ? s107_time('H:i', $e['ts']) : s107_event_score($e)) . '</strong><span>' . esc_html($e['state'] === 'ns' ? s107_day_label(s107_time('Y-m-d', $e['ts'])) : $e['label']) . '</span>' . ($e['note'] !== '' ? '<small>' . esc_html($e['note']) . '</small>' : '') . '</div>' . $side($e['away']) . '</div><p class="s107-points-meta">' . esc_html(implode(' · ', $meta)) . '</p></div>';
}

function s107_view_match(array $args, string $tail): ?array
{
    if ($tail === '') {
        $list = s107_url('live') ?: s107_url('fixtures');
        return $list ? array('go' => $list) : null;
    }
    if (!preg_match('/^(\d{1,6})-(\d{1,10})(?:-([a-z0-9-]*))?$/D', $tail, $x)) {
        return null;
    }
    $m = s107_fb_match_or_plan((int) $x[1], (int) $x[2]);
    if (!$m['event']) {
        return $m['state'] === 'missing' ? null : array('title' => 'Trận đấu') + s107_problem($m, 'Nguồn chưa có dữ liệu trận này.');
    }
    $e = $m['event'];
    if ($e['url'] !== '' && basename(untrailingslashit($e['url'])) !== $tail) {
        return array('go' => $e['url']);
    }
    foreach ($e['state'] === 'unk' ? s107_fb_league((int) $x[1])['items'] : array() as $row) {
        if ((string) $row['id'] === (string) $e['id'] && $row['state'] === 'ft') {
            $e = $m['event'] = $row;
        }
    }
    $vs = $e['home']['name'] . ' vs ' . $e['away']['name'];
    $events = s107_match_events($m);
    $stats = s107_match_stats($m);
    $chance = $m['odds'] ? array_map(fn ($o) => 100 / $o / array_sum(array_map(fn ($q) => 1 / $q, $m['odds'])), $m['odds']) : $m['percent'];
    $side = ($chance ? s107_section('Xác suất trước trận', s107_chance($chance, array($e['home']['name'], 'Hoà', $e['away']['name'])) . '<p class="s107-notehint">' . ($m['odds'] ? 'Quy đổi từ giá 1X2 của nguồn, đã bỏ phần lợi nhuận nhà cung cấp.' : 'Theo mô hình của nguồn dữ liệu.') . '</p>') : '') . s107_section('Phong độ gần đây', s107_match_form($m));
    $none = $events === '' && $stats === '' ? s107_gap($e['state'] === 'ns' ? 'Trận chưa bắt đầu' : 'Chưa có diễn biến', $e['state'] === 'ns' ? 'Đội hình thường có khoảng một giờ trước trận. Diễn biến và số liệu xuất hiện khi bóng lăn.' : 'Nguồn không cung cấp diễn biến chi tiết cho trận này.') : '';
    $zone = in_array($e['state'], array('live', 'ns'), true) && $e['ts'] < time() + 2 * HOUR_IN_SECONDS;
    $schema = array('@type' => 'SportsEvent', 'name' => $vs, 'startDate' => s107_time('c', $e['ts']), 'url' => $e['url'], 'sport' => 'Football', 'eventStatus' => 'https://schema.org/' . ($e['label'] === 'Hoãn' ? 'EventPostponed' : ($e['state'] === 'off' ? 'EventCancelled' : 'EventScheduled')), 'homeTeam' => array('@type' => 'SportsTeam', 'name' => $e['home']['name']), 'awayTeam' => array('@type' => 'SportsTeam', 'name' => $e['away']['name']));
    if ($e['venue'] !== '') {
        $schema['location'] = array('@type' => 'Place', 'name' => $e['venue']);
    }
    return array(
        'title' => $vs . ', ' . s107_time('d/m/Y', $e['ts']), 'lead' => '', 'desc' => s107_event_words($e) . '. Diễn biến, đội hình, số liệu và lịch sử đối đầu.',
        'html' => s107_live('match', s107_match_head($m) . s107_stamp($m) . s107_state($m, '') . ($events . $stats !== '' ? s107_fb_stop($m) : '') . $none . '<div class="s107-two"><div>' . s107_section('Diễn biến', $events) . s107_section('Số liệu trận đấu', $stats) . s107_section('Đội hình', s107_match_lineups($m)) . s107_section('Điểm cầu thủ', s107_match_players($m)) . '</div><div>' . $side . s107_section('Lịch sử đối đầu', s107_h2h($m)) . '</div></div>', $zone),
        'crumbs' => array_values(array_filter(array(array($e['league']['name'], $e['league']['url'])), fn ($c) => $c[1] !== '')),
        'ttl' => $e['state'] === 'live' ? 30 : 600, 'schema' => array($schema),
    );
}

function s107_view_team(array $args, string $tail): ?array
{
    if (!preg_match('/^(\d{1,6})-(\d{1,7})(?:-([a-z0-9-]*))?$/D', $tail, $x)) {
        $list = $tail === '' ? s107_url('standings') : '';
        return $list ? array('go' => $list) : null;
    }
    $teams = s107_fb_teams((int) $x[1]);
    $id = (int) $x[2];
    $mine = array_values(array_filter($teams['state'] === 'error' ? array() : s107_fb_league((int) $x[1])['items'], fn ($e) => $e['home']['id'] === $id || $e['away']['id'] === $id));
    if (!$mine) {
        $name = 'Đội bóng số ' . $id;
        foreach (array_merge(s107_fb_day(s107_day())['items'], s107_fb_hot(1000)['items']) as $e) {
            $name = $e['home']['id'] === $id ? $e['home']['name'] : ($e['away']['id'] === $id ? $e['away']['name'] : $name);
        }
        return $teams['state'] !== 'ok' && $teams['state'] !== 'stale' ? array('title' => $name) + s107_problem($teams, 'Nguồn chưa có lịch mùa này của giải, nên trang đội chưa có số liệu.') : null;
    }
    $team = $mine[0]['home']['id'] === $id ? $mine[0]['home'] : $mine[0]['away'];
    if (basename(untrailingslashit($team['url'])) !== $tail) {
        return array('go' => $team['url']);
    }
    $t = $teams['items'][$id] ?? null;
    $league = $teams['league'];
    $year = s107_fb_season_name((int) $x[1], $teams['season']);
    $next = array_slice(s107_event_pick($mine, 'ns'), 0, 6);
    $done = array_reverse(array_slice(s107_event_pick($mine, 'ft'), -10));
    $head = '<div class="s107-crew-head">' . s107_logo($team, 84) . '<div><h2>' . esc_html($team['name']) . '</h2><p>' . ($league['url'] !== '' ? '<a href="' . esc_url($league['url']) . '">' . esc_html($league['name']) . '</a>' : esc_html($league['name'])) . ' ' . esc_html($year) . '</p>' . ($t ? s107_form_marks(array_column(array_slice($t['form'], -6), 'r')) : '') . '</div></div>';
    $p = $t ? max(1, $t['pl']) : 1;
    $num = $t ? s107_numbers(array(array('Trận', $t['pl']), array('Ghi mỗi trận', s107_number($t['gf'] / $p, 2)), array('Thủng mỗi trận', s107_number($t['ga'] / $p, 2)), array('Giữ sạch lưới', $t['clean']))) . s107_table(array('Sân', 'Thắng', 'Hoà', 'Thua'), array(array('Nhà', ...array_map('strval', $t['home'])), array('Khách', ...array_map('strval', $t['away'])))) : '';
    return array(
        'title' => $team['name'] . ' mùa ' . $year, 'lead' => '', 'desc' => 'Lịch đấu, kết quả, phong độ và số liệu của ' . $team['name'] . ' ở ' . $league['name'] . ' ' . $year . '.',
        'html' => $head . $num . s107_fb_open($mine) . '<div class="s107-two s107-two-team"><div>' . s107_section('Trận sắp tới', $next ? s107_by_day($next) : s107_gap('Chưa có lịch mới', 'Giải chưa xếp trận tiếp theo của đội.')) . '</div><div>' . s107_section('Kết quả gần nhất', $done ? s107_by_day($done, true) : '') . '</div></div>',
        'crumbs' => array_values(array_filter(array(array($league['name'], $league['url'])), fn ($c) => $c[1] !== '')), 'ttl' => 900,
    );
}
