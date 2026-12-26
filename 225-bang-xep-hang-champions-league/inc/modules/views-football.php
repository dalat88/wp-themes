<?php
defined('ABSPATH') || exit;

function s123_view_live(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $live = s123_fb_live();
    $next = s123_fb_hot(1000);
    $next = s123_list(array_slice(s123_event_pick($next['items'], 'ns'), 0, 24), $next);
    $html = s123_live('live', s123_stamp($live) . ($live['items'] ? s123_board($live, '') : s123_state($live, 'Lúc này không có trận nào đang đá. Các trận gần giờ bóng lăn nhất ở ngay bên dưới.')));
    return array('html' => $html . s123_section('Sắp bóng lăn', $next['items'] ? s123_by_day($next['items']) : s123_state($next, 'Nguồn chưa có trận sắp diễn ra.'), s123_url('fixtures')), 'ttl' => 30);
}

function s123_top_leagues(): array
{
    $all = s123_fb_leagues()['items'];
    $out = array();
    foreach (S123_SITE['top_leagues'] as $id) {
        if (isset($all[$id])) {
            $out[$id] = $all[$id];
        }
    }
    return $out;
}

function s123_league_tabs(string $view, int $here): string
{
    $tabs = array();
    foreach (s123_top_leagues() as $id => $l) {
        $tabs[] = array($l['name'], s123_url($view, array($id, $l['name'])), $id === $here);
    }
    return s123_tabs($tabs, 'Chọn giải');
}

function s123_league_pick(string $view, array $args, string $tail): ?array
{
    if (!empty($args['league'])) {
        return $tail === '' ? array((int) $args['league'], false) : null;
    }
    if ($tail === '') {
        return array((int) S123_SITE['top_leagues'][0], false);
    }
    [$id, $slug] = s123_tail_id($tail);
    $league = $id ? (s123_fb_leagues()['items'][$id] ?? null) : null;
    if (!$league && $id && s123_fb_leagues()['items']) {
        return null;
    }
    if ($league && $slug !== s123_slug($league['name'])) {
        return array($id, true, 'go' => s123_url($view, array($id, $league['name'])));
    }
    return $id ? array($id, true) : null;
}

function s123_rank_keys(array $group): string
{
    $keys = array();
    foreach ($group['rows'] as $r) {
        if ($r['zone'][0] !== '') {
            $keys[$r['zone'][1]] = $r['zone'][0];
        }
    }
    $html = '';
    foreach ($keys as $name => $kind) {
        $html .= '<li class="s123-key-' . $kind . '">' . esc_html((string) $name) . '</li>';
    }
    return $html === '' ? '' : '<ul class="s123-keys">' . $html . '</ul>';
}

function s123_rank_all(array $table): string
{
    $html = '';
    foreach ($table['items'] as $group) {
        $html .= '<div class="s123-rank-box">' . s123_rank_table($group, (int) $table['league']['id']) . '</div>';
    }
    return $html === '' ? s123_state($table, 'Giải này chưa có bảng xếp hạng ở mùa hiện tại.') : s123_state($table, '') . (count($table['items']) > 1 ? '<div class="s123-rank-many">' . $html . '</div>' : $html) . s123_rank_keys($table['items'][0]);
}

function s123_view_standings(array $args, string $tail): ?array
{
    $pick = s123_league_pick('standings', $args, $tail);
    if (!$pick || isset($pick['go'])) {
        return $pick;
    }
    $table = s123_fb_table($pick[0]);
    $season = $table['season'] ? s123_fb_season_name($pick[0], $table['season']) : '';
    return array(
        'html' => (empty($args['league']) ? s123_league_tabs('standings', $pick[0]) : '') . '<h2 class="s123-view-name">' . esc_html($table['league']['name']) . ($season !== '' ? ' <small>mùa ' . esc_html($season) . '</small>' : '') . '</h2>' . s123_stamp($table) . s123_rank_all($table),
        'index' => (bool) $table['items'],
    ) + ($pick[1] ? array('title' => 'Bảng xếp hạng ' . $table['league']['name'] . ($season !== '' ? ' ' . $season : ''), 'lead' => 'Thứ hạng, hiệu số và phong độ năm trận gần nhất của ' . $table['league']['name'] . '.') : array());
}

function s123_view_leagues(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $list = s123_fb_leagues();
    $lands = array();
    foreach ($list['items'] as $l) {
        $lands[$l['country']][] = $l;
    }
    uksort($lands, fn ($a, $b) => strnatcasecmp(remove_accents($a), remove_accents($b)));
    $link = fn ($l) => '<a href="' . esc_url($l['url'] ?: s123_url('standings', array($l['id'], $l['name']))) . '" data-find="' . esc_attr(remove_accents(mb_strtolower($l['name'] . ' ' . $l['country']))) . '">' . esc_html($l['name']) . '</a>';
    $top = '';
    foreach (s123_top_leagues() as $l) {
        $top .= '<a class="s123-tourney-card" href="' . esc_url($l['url'] ?: s123_url('standings', array($l['id'], $l['name']))) . '">' . ($l['logo'] !== '' ? '<img src="' . esc_url($l['logo']) . '" alt="" width="40" height="40" loading="lazy" decoding="async">' : '') . '<b>' . esc_html($l['name']) . '</b><small>' . esc_html($l['country']) . '</small></a>';
    }
    $html = '';
    foreach ($lands as $land => $items) {
        $flag = $items[0]['flag'] !== '' ? s123_flag($items[0]['flag'], (string) $land) : '';
        $html .= '<details class="s123-land" data-group><summary>' . $flag . '<span>' . esc_html((string) $land) . '</span><small>' . count($items) . '</small></summary><div class="s123-land-list">' . implode('', array_map($link, $items)) . '</div></details>';
    }
    return array('html' => '<div class="s123-tourney-cards">' . $top . '</div>' . s123_state($list, 'Nguồn chưa trả danh mục giải.') . '<div data-board><div class="s123-sifter"><label class="s123-sifter-find">' . s123_icon('search', 18) . '<span class="s123-sr">Tìm giải</span><input type="search" data-find-input placeholder="Tìm trong ' . count($list['items']) . ' giải" autocomplete="off"></label></div><div class="s123-lands">' . $html . '</div><p class="s123-boardbox-none" data-none hidden>Không có giải nào khớp.</p></div>', 'ttl' => 3600);
}

function s123_league_links(int $id, string $name, string $here): string
{
    $tabs = array();
    foreach (array('league' => 'Tổng quan', 'rounds' => 'Vòng đấu', 'standings' => 'Bảng xếp hạng', 'scorers' => 'Ghi bàn', 'stats' => 'Số liệu', 'form' => 'Phong độ') as $view => $label) {
        $tabs[] = array($label, s123_url($view, array($id, $name)), $view === $here);
    }
    return s123_tabs($tabs, 'Mục của ' . $name);
}

function s123_view_league(array $args, string $tail): ?array
{
    if ($tail === '' && empty($args['league'])) {
        $go = s123_url('leagues');
        return $go !== '' ? array('go' => $go) : s123_view_leagues($args, $tail);
    }
    $pick = s123_league_pick('league', $args, $tail);
    if (!$pick || isset($pick['go'])) {
        return $pick;
    }
    $id = $pick[0];
    $season = s123_fb_league($id);
    $table = s123_fb_table($id);
    $name = $table['items'] || !$season['items'] ? $table['league']['name'] : $season['league']['name'];
    $live = s123_event_pick($season['items'], 'live');
    $next = array_slice(s123_event_pick($season['items'], 'ns'), 0, 10);
    $done = array_reverse(array_slice(s123_event_pick($season['items'], 'ft'), -10));
    $n = s123_fb_totals($season['items']);
    $links = s123_league_links($id, $name, 'league');
    $year = s123_fb_season_name($id, $season['season']);
    $more = s123_url('standings', array($id, $name));
    $rank = $more !== '' ? s123_rank_table($table['items'][0] ?? array('rows' => array(), 'name' => ''), $id, 10, false) : implode('', array_map(fn ($group) => s123_rank_table($group, $id, 0, false), $table['items']));
    return array(
        'html' => $links . s123_state($season, '') . ($n['done'] ? s123_numbers(array(array('Mùa', preg_replace('/^20(?=\d\d\/)/', '', $year)), array('Trận đã đá', $n['done']), array('Bàn thắng', $n['goals']), array('Bàn mỗi trận', s123_number($n['goals'] / $n['done'], 2)))) : '') . s123_fb_open($season['items'])
            . '<div class="s123-two"><div>' . ($live ? s123_section('Đang đá', s123_by_day($live)) : '') . s123_section('Sắp tới', $next ? s123_by_day($next) : s123_none($season, 'Giải chưa có trận nào sắp diễn ra.'), s123_url('rounds', array($id, $name)), 'Từng vòng') . s123_section('Vừa xong', $done ? s123_by_day($done, true) : '') . '</div><div>'
            . s123_section('Bảng xếp hạng', $table['items'] ? $rank : s123_state($table, 'Giải này không có bảng xếp hạng.'), $more, 'Đầy đủ') . '</div></div>',
        'index' => (bool) ($season['items'] || $table['items']),
    ) + ($pick[1] ? array('title' => $name . ' ' . $year, 'lead' => 'Lịch đấu, kết quả và thứ hạng ' . $name . ' mùa ' . $year . '.', 'crumbs' => array(array(get_the_title(s123_view_page(s123_view_key('leagues') ?: s123_view_key('league'))), s123_url('leagues') ?: s123_url('league')))) : array());
}

function s123_view_rounds(array $args, string $tail): ?array
{
    $id = (int) ($args['league'] ?? 0);
    $base = '';
    if (!$id) {
        $pick = s123_league_pick('rounds', $args, $tail);
        if (!$pick || isset($pick['go'])) {
            return $pick;
        }
        $id = $pick[0];
        $tail = '';
        $base = s123_league_tabs('rounds', $id);
    }
    $season = s123_fb_league($id);
    $rounds = s123_fb_rounds($season['items']);
    $slugs = array();
    foreach (array_keys($rounds) as $name) {
        $slugs[s123_slug((string) $name)] = (string) $name;
    }
    if ($tail !== '' && !isset($slugs[$tail])) {
        return $rounds ? null : s123_problem($season, 'Chưa có lịch của mùa này.');
    }
    $now = $tail !== '' ? $slugs[$tail] : s123_fb_round_now($rounds);
    $all = '';
    $key = s123_view()['key'] ?: s123_view_key('rounds', array('league' => $id));
    $key = $key !== '' ? $key : s123_view_key('rounds');
    if (!empty($args['league'])) {
        foreach ($slugs as $slug => $name) {
            $all .= '<a href="' . esc_url(s123_view_link($key, (string) $slug)) . '"' . ($name === $now ? ' aria-current="true"' : '') . '>' . esc_html((string) preg_replace('/^Vòng (?=\d+$)/u', '', $name)) . '</a>';
        }
    } else {
        foreach ($rounds as $name => $items) {
            $all .= '<a href="#' . esc_attr(s123_slug((string) $name)) . '"' . ((string) $name === $now ? ' aria-current="true"' : '') . '>' . esc_html((string) preg_replace('/^Vòng (?=\d+$)/u', '', (string) $name)) . '</a>';
        }
    }
    $items = $rounds[$now] ?? array();
    $body = $items ? s123_live('round', s123_stamp($season) . s123_by_day($items), (bool) array_filter($items, fn ($e) => abs($e['ts'] - time()) < 4 * HOUR_IN_SECONDS)) : s123_none($season, 'Nguồn chưa có lịch của giải này.');
    if (empty($args['league'])) {
        $body = '';
        $near = array_slice($rounds, max(0, array_search($now, array_map('strval', array_keys($rounds)), true) ?: 0), 4, true);
        foreach ($near as $name => $items) {
            $body .= '<div id="' . esc_attr(s123_slug((string) $name)) . '">' . s123_section((string) $name, s123_by_day($items)) . '</div>';
        }
        $all = '';
        $body = $body ?: s123_none($season, 'Nguồn chưa có lịch của giải này.');
    }
    $name = $season['league']['name'];
    $year = s123_fb_season_name($id, $season['season']);
    return array('html' => $base . ($all !== '' ? '<nav class="s123-rounds" aria-label="Chọn vòng" data-scroll>' . $all . '</nav>' : '') . ($now !== '' && !empty($args['league']) ? '<h2 class="s123-view-name">' . esc_html($now) . ' <small>mùa ' . esc_html($year) . '</small></h2>' : '') . $body, 'index' => (bool) $items, 'ttl' => 120)
        + ($tail !== '' ? array('title' => $now . ' ' . $name . ' ' . $year, 'lead' => count($rounds[$now]) . ' trận theo giờ Việt Nam.') : (empty($args['league']) && isset($pick) && $pick[1] ? array('title' => 'Lịch thi đấu ' . $name . ' ' . $year) : array()));
}

function s123_scorer_table(array $items, int $max = 0): string
{
    $rows = array();
    foreach ($max ? array_slice($items, 0, $max) : $items as $i => $p) {
        $photo = $p['photo'] !== '' ? '<img class="s123-face" src="' . esc_url($p['photo']) . '" alt="" width="32" height="32" loading="lazy" decoding="async">' : '';
        $rows[] = array(
            '<span class="s123-performer"><i>' . ($i + 1) . '</i>' . $photo . '<span><b>' . esc_html($p['name']) . '</b><small>' . esc_html($p['club']['name']) . '</small></span></span>',
            '<b>' . (int) $p['goals'] . '</b>', (string) (int) $p['assists'], (string) (int) $p['apps'], (int) $p['goals'] ? s123_number((int) $p['mins'] / (int) $p['goals']) : '–',
        );
    }
    return s123_table(array('Cầu thủ', 'Bàn', 'Kiến tạo', 'Trận', 'Phút/bàn'), $rows, 's123-scorers');
}

function s123_view_scorers(array $args, string $tail): ?array
{
    $pick = s123_league_pick('scorers', $args, $tail);
    if (!$pick || isset($pick['go'])) {
        return $pick;
    }
    $list = s123_fb_scorers($pick[0]);
    $name = $list['league']['name'];
    $year = s123_fb_season_name($pick[0], $list['season']);
    return array(
        'html' => s123_league_tabs('scorers', $pick[0]) . '<h2 class="s123-view-name">' . esc_html($name) . ' <small>mùa ' . esc_html($year) . '</small></h2>' . s123_fb_late($list) . ($list['items'] ? s123_state($list, '') . s123_scorer_table($list['items']) : s123_state($list, 'Nguồn chưa công bố danh sách ghi bàn của ' . $name . '.')),
        'index' => (bool) $list['items'], 'ttl' => 900,
    ) + ($pick[1] ? array('title' => 'Vua phá lưới ' . $name . ' ' . $year, 'lead' => 'Số bàn, kiến tạo và số phút cho mỗi bàn ở ' . $name . '.') : array());
}

function s123_view_stats(array $args, string $tail): ?array
{
    $pick = s123_league_pick('stats', $args, $tail);
    if (!$pick || isset($pick['go'])) {
        return $pick;
    }
    $teams = s123_fb_teams($pick[0]);
    $all = s123_fb_league($pick[0])['items'];
    $n = s123_fb_totals(s123_fb_counted($all));
    $left = count(s123_event_pick($all, 'ft')) - $n['done'];
    $name = $teams['league']['name'];
    $html = s123_league_tabs('stats', $pick[0]) . '<h2 class="s123-view-name">' . esc_html($name) . ' <small>mùa ' . esc_html(s123_fb_season_name($pick[0], $teams['season'])) . '</small></h2>';
    if (!$n['done']) {
        return array('html' => $html . s123_state($teams, 'Mùa này chưa có trận nào kết thúc để thống kê.'), 'index' => false);
    }
    $pct = fn ($v) => round(100 * $v / $n['done']) . '%';
    $html .= s123_state($teams, '') . s123_numbers(array(array('Trận đã chốt', $n['done']), array('Bàn mỗi trận', s123_number($n['goals'] / $n['done'], 2)), array('Trên 2,5 bàn', $pct($n['over'])), array('Hai đội cùng ghi', $pct($n['both']))))
        . s123_section('Kết quả chia theo sân', s123_meter(100 * $n['home'] / $n['done'], 'Chủ nhà thắng') . s123_meter(100 * $n['draw'] / $n['done'], 'Hoà') . s123_meter(100 * $n['away'] / $n['done'], 'Khách thắng'));
    $scores = array();
    foreach (array_slice($n['scores'], 0, 8, true) as $score => $k) {
        $scores[] = s123_meter(100 * $k / $n['done'], (string) $score, $k . ' trận');
    }
    $html .= s123_section('Tỷ số hay gặp', implode('', $scores)) . s123_section('Từng đội', s123_team_table($teams['items']));
    $html .= ($left ? '<p class="s123-helpline">Không tính ' . $left . ' trận play-off, chung kết hoặc xử thua.</p>' : '') . s123_fb_open($all);
    return array('html' => $html, 'ttl' => 900) + ($pick[1] ? array('title' => 'Thống kê ' . $name . ' ' . s123_fb_season_name($pick[0], $teams['season']), 'lead' => 'Bàn thắng, tỷ số hay gặp và số liệu từng đội sau ' . $n['done'] . ' trận.') : array());
}

function s123_team_table(array $teams, int $max = 0): string
{
    uasort($teams, fn ($a, $b) => $b['gf'] / max(1, $b['pl']) <=> $a['gf'] / max(1, $a['pl']));
    $rows = array();
    foreach ($max ? array_slice($teams, 0, $max) : $teams as $t) {
        $p = max(1, $t['pl']);
        $rows[] = array(s123_who($t['team']), (string) $t['pl'], s123_number($t['gf'] / $p, 2), s123_number($t['ga'] / $p, 2), (string) $t['clean'], round(100 * $t['over'] / $p) . '%', round(100 * $t['both'] / $p) . '%');
    }
    return s123_table(array('Đội', 'Trận', 'Ghi/trận', 'Thủng/trận', 'Sạch lưới', 'Trên 2,5', 'Cùng ghi'), $rows);
}

function s123_view_form(array $args, string $tail): ?array
{
    $pick = s123_league_pick('form', $args, $tail);
    if (!$pick || isset($pick['go'])) {
        return $pick;
    }
    $teams = s123_fb_teams($pick[0]);
    $name = $teams['league']['name'];
    return array('html' => s123_league_tabs('form', $pick[0]) . '<h2 class="s123-view-name">' . esc_html($name) . '</h2>' . ($teams['items'] ? s123_form_table($teams['items']) . s123_fb_open(s123_fb_league($pick[0])['items']) : s123_state($teams, 'Giải chưa có trận nào kết thúc.')), 'index' => (bool) $teams['items'], 'ttl' => 900)
        + ($pick[1] ? array('title' => 'Phong độ các đội ' . $name, 'lead' => 'Sáu trận gần nhất, điểm giành được và thành tích sân nhà, sân khách.') : array());
}

function s123_form_rows(array $teams, int $last = 6): array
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

function s123_form_table(array $teams, int $max = 0): string
{
    $rows = array();
    $set = s123_form_rows($teams);
    foreach ($max ? array_slice($set, 0, $max) : $set as $t) {
        $rows[] = array(s123_who($t['team']), s123_form_marks($t['marks']), '<b>' . $t['points'] . '</b>/' . 3 * $t['games'], implode('-', $t['home']), implode('-', $t['away']));
    }
    return s123_table(array('Đội', '6 trận gần nhất', 'Điểm', 'Sân nhà', 'Sân khách'), $rows, 's123-formbox-table', 'Sân nhà, sân khách: thắng-hoà-thua cả mùa');
}

function s123_match_stats(array $m): string
{
    $html = '';
    foreach ($m['stats'] as $s) {
        $a = (float) str_replace('%', '', $s['home']);
        $b = (float) str_replace('%', '', $s['away']);
        $sum = $a + $b;
        $html .= '<div class="s123-faceoff"><b>' . esc_html($s['home']) . '</b><span>' . esc_html($s['name']) . '</span><b>' . esc_html($s['away']) . '</b><meter min="0" max="100" value="' . ($sum > 0 ? round(100 * $a / $sum) : 50) . '" aria-label="' . esc_attr($s['name'] . ': ' . $s['home'] . ' và ' . $s['away']) . '"></meter></div>';
    }
    return $html;
}

function s123_match_events(array $m): string
{
    $html = '';
    foreach ($m['events'] as $e) {
        $html .= '<li class="s123-beat s123-beat-' . $e['side'] . ' s123-beat-' . $e['kind'] . '"><time>' . esc_html($e['min']) . '</time><span><b>' . esc_html($e['player']) . '</b><small>' . esc_html($e['text'] . ($e['other'] !== '' ? ($e['kind'] === 'goal' ? ', kiến tạo ' : ', ') . $e['other'] : '')) . '</small></span></li>';
    }
    return $html === '' ? '' : '<ol class="s123-beats">' . $html . '</ol>';
}

function s123_match_lineups(array $m): string
{
    $html = '';
    foreach (array('home', 'away') as $side) {
        $set = $m['lineups'][$side] ?? null;
        if (!$set || !$set['xi']) {
            continue;
        }
        $list = fn (array $rows) => implode('', array_map(fn ($r) => '<li><i>' . esc_html((string) ($r['num'] ?? '')) . '</i>' . esc_html((string) ($r['name'] ?? '')) . ' <small>' . esc_html((string) ($r['pos'] ?? '')) . '</small></li>', $rows));
        $html .= '<div class="s123-squad"><h3>' . esc_html($m['event'][$side]['name']) . ' <small>' . esc_html($set['shape']) . '</small></h3>' . s123_pitch($set) . '<ol class="s123-squad-list">' . $list($set['xi']) . '</ol>' . ($set['subs'] ? '<details><summary>Dự bị (' . count($set['subs']) . ')</summary><ol class="s123-squad-list">' . $list($set['subs']) . '</ol></details>' : '') . ($set['coach'] !== '' ? '<p class="s123-squad-coach">Huấn luyện viên: ' . esc_html($set['coach']) . '</p>' : '') . '</div>';
    }
    return $html === '' ? '' : '<div class="s123-squads">' . $html . '</div>';
}

function s123_short_name(string $name): string
{
    $family = array('Nguyen', 'Tran', 'Le', 'Pham', 'Hoang', 'Huynh', 'Phan', 'Bui', 'Dinh', 'Doan', 'Luong', 'Truong', 'Duong', 'Trinh', 'Ngo');
    $words = explode(' ', trim($name));
    while (count($words) > 2 && in_array(end($words), $family, true) && !in_array($words[0], $family, true)) {
        array_pop($words);
    }
    return (string) end($words);
}

function s123_pitch(array $set): string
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
            $cells .= '<li><i>' . esc_html((string) ($r['num'] ?? '')) . '</i><span>' . esc_html(s123_short_name((string) $r['name'])) . '</span></li>';
        }
        $html .= '<ul>' . $cells . '</ul>';
    }
    return '<div class="s123-pitch" aria-hidden="true">' . $html . '</div>';
}

function s123_match_players(array $m, int $max = 12): string
{
    $set = array_filter($m['players'], fn ($p) => (float) $p['rating'] > 0);
    usort($set, fn ($a, $b) => (float) $b['rating'] <=> (float) $a['rating']);
    $rows = array();
    foreach (array_slice($set, 0, $max) as $p) {
        $photo = $p['photo'] !== '' ? '<img class="s123-face" src="' . esc_url($p['photo']) . '" alt="" width="32" height="32" loading="lazy" decoding="async">' : '';
        $rows[] = array('<span class="s123-performer">' . $photo . '<span><b>' . esc_html($p['name']) . '</b><small>' . esc_html($m['event'][$p['side']]['name']) . '</small></span></span>', '<b>' . esc_html(s123_number($p['rating'], 1)) . '</b>', (string) (int) $p['mins'], (int) $p['goals'] . '/' . (int) $p['assists'], (int) $p['shots_on'] . '/' . (int) $p['shots'], (string) (int) $p['key_passes']);
    }
    return $rows ? s123_table(array('Cầu thủ', 'Điểm', 'Phút', 'Bàn/kiến tạo', 'Trúng đích/sút', 'Chuyền tạo cơ hội'), $rows) : '';
}

function s123_chance(array $percent, array $names): string
{
    $html = '';
    foreach (array('home', 'draw', 'away') as $i => $side) {
        $html .= '<li class="s123-odds-' . $side . '"><b>' . round($percent[$i]) . '%</b><span>' . esc_html($names[$i]) . '</span><meter min="0" max="100" value="' . round($percent[$i]) . '"></meter></li>';
    }
    return '<ul class="s123-odds">' . $html . '</ul>';
}

function s123_h2h_count(array $m): array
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

function s123_h2h_row(array $e): string
{
    $row = s123_ui_event($e);
    if (str_contains(wp_strip_all_tags($row), s123_time('d/m', (int) $e['ts']))) {
        return $row;
    }
    return '<div class="s123-h2h-one"><time class="s123-h2h-day" datetime="' . esc_attr(s123_time('Y-m-d', (int) $e['ts'])) . '">' . esc_html(s123_time('d/m/Y', (int) $e['ts'])) . '</time>' . $row . '</div>';
}

function s123_h2h(array $m, int $max = 8): string
{
    $n = s123_h2h_count($m);
    if (!$n['all']) {
        return '';
    }
    return '<div class="s123-h2h"><p class="s123-h2h-sum"><b>' . $n['home'] . '</b><span>' . esc_html($m['event']['home']['name']) . ' thắng</span><b>' . $n['draw'] . '</b><span>hoà</span><b>' . $n['away'] . '</b><span>' . esc_html($m['event']['away']['name']) . ' thắng</span></p><div class="s123-family-list">' . implode('', array_map('s123_h2h_row', array_slice(s123_event_pick($m['h2h'], 'ft'), 0, $max))) . '</div></div>';
}

function s123_match_form(array $m): string
{
    $html = '';
    foreach (array('home', 'away') as $side) {
        $rows = '';
        foreach (array_slice($m['form'][$side], 0, 5) as $f) {
            $rows .= '<li>' . esc_html($f['day'] !== '' ? s123_time('d/m', (int) strtotime($f['day'])) : '') . ' <b>' . esc_html($f['score']) . '</b> <small>' . ($f['home'] ? 'sân nhà' : 'sân khách') . '</small></li>';
        }
        $html .= $rows === '' ? '' : '<div><h3>' . esc_html($m['event'][$side]['name']) . '</h3>' . s123_form_marks(array_column(array_slice($m['form'][$side], 0, 5), 'res')) . '<ul class="s123-formbox-list">' . $rows . '</ul></div>';
    }
    return $html === '' ? '' : '<div class="s123-formbox-two">' . $html . '</div>';
}

function s123_match_head(array $m): string
{
    $e = $m['event'];
    $side = fn (array $t) => '<div class="s123-points-team">' . s123_logo($t, 72) . '<h2>' . ($t['url'] !== '' ? '<a href="' . esc_url($t['url']) . '">' . esc_html($t['name']) . '</a>' : esc_html($t['name'])) . '</h2></div>';
    $meta = array_filter(array($e['round'], s123_time('H:i d/m/Y', $e['ts']), $e['venue'], $m['referee'] !== '' ? 'Trọng tài ' . $m['referee'] : ''));
    return '<div class="s123-points s123-is-' . $e['state'] . '"><p class="s123-points-league">' . ($e['league']['url'] !== '' ? '<a href="' . esc_url($e['league']['url']) . '">' . esc_html($e['league']['name']) . '</a>' : esc_html($e['league']['name'])) . '</p><div class="s123-points-row">' . $side($e['home']) . '<div class="s123-points-mid"><strong>' . esc_html($e['state'] === 'ns' ? s123_time('H:i', $e['ts']) : s123_event_score($e)) . '</strong><span>' . esc_html($e['state'] === 'ns' ? s123_day_label(s123_time('Y-m-d', $e['ts'])) : $e['label']) . '</span>' . ($e['note'] !== '' ? '<small>' . esc_html($e['note']) . '</small>' : '') . '</div>' . $side($e['away']) . '</div><p class="s123-points-meta">' . esc_html(implode(' · ', $meta)) . '</p></div>';
}

function s123_view_match(array $args, string $tail): ?array
{
    if ($tail === '') {
        $list = s123_url('live') ?: s123_url('fixtures');
        return $list ? array('go' => $list) : null;
    }
    if (!preg_match('/^(\d{1,6})-(\d{1,10})(?:-([a-z0-9-]*))?$/D', $tail, $x)) {
        return null;
    }
    $m = s123_fb_match_or_plan((int) $x[1], (int) $x[2]);
    if (!$m['event']) {
        return $m['state'] === 'missing' ? null : array('title' => 'Trận đấu') + s123_problem($m, 'Nguồn chưa có dữ liệu trận này.');
    }
    $e = $m['event'];
    if ($e['url'] !== '' && basename(untrailingslashit($e['url'])) !== $tail) {
        return array('go' => $e['url']);
    }
    foreach ($e['state'] === 'unk' ? s123_fb_league((int) $x[1])['items'] : array() as $row) {
        if ((string) $row['id'] === (string) $e['id'] && $row['state'] === 'ft') {
            $e = $m['event'] = $row;
        }
    }
    $vs = $e['home']['name'] . ' vs ' . $e['away']['name'];
    $events = s123_match_events($m);
    $stats = s123_match_stats($m);
    $chance = $m['odds'] ? array_map(fn ($o) => 100 / $o / array_sum(array_map(fn ($q) => 1 / $q, $m['odds'])), $m['odds']) : $m['percent'];
    $side = ($chance ? s123_section('Xác suất trước trận', s123_chance($chance, array($e['home']['name'], 'Hoà', $e['away']['name'])) . '<p class="s123-helpline">' . ($m['odds'] ? 'Quy đổi từ giá 1X2 của nguồn, đã bỏ phần lợi nhuận nhà cung cấp.' : 'Theo mô hình của nguồn dữ liệu.') . '</p>') : '') . s123_section('Phong độ gần đây', s123_match_form($m));
    $none = $events === '' && $stats === '' ? s123_gap($e['state'] === 'ns' ? 'Trận chưa bắt đầu' : 'Chưa có diễn biến', $e['state'] === 'ns' ? 'Đội hình thường có khoảng một giờ trước trận. Diễn biến và số liệu xuất hiện khi bóng lăn.' : 'Nguồn không cung cấp diễn biến chi tiết cho trận này.') : '';
    $zone = in_array($e['state'], array('live', 'ns'), true) && $e['ts'] < time() + 2 * HOUR_IN_SECONDS;
    $schema = array('@type' => 'SportsEvent', 'name' => $vs, 'startDate' => s123_time('c', $e['ts']), 'url' => $e['url'], 'sport' => 'Football', 'eventStatus' => 'https://schema.org/' . ($e['label'] === 'Hoãn' ? 'EventPostponed' : ($e['state'] === 'off' ? 'EventCancelled' : 'EventScheduled')), 'homeTeam' => array('@type' => 'SportsTeam', 'name' => $e['home']['name']), 'awayTeam' => array('@type' => 'SportsTeam', 'name' => $e['away']['name']));
    if ($e['venue'] !== '') {
        $schema['location'] = array('@type' => 'Place', 'name' => $e['venue']);
    }
    return array(
        'title' => $vs . ', ' . s123_time('d/m/Y', $e['ts']), 'lead' => '', 'desc' => s123_event_words($e) . '. Diễn biến, đội hình, số liệu và lịch sử đối đầu.',
        'html' => s123_live('match', s123_match_head($m) . s123_stamp($m) . s123_state($m, '') . ($events . $stats !== '' ? s123_fb_stop($m) : '') . $none . '<div class="s123-two"><div>' . s123_section('Diễn biến', $events) . s123_section('Số liệu trận đấu', $stats) . s123_section('Đội hình', s123_match_lineups($m)) . s123_section('Điểm cầu thủ', s123_match_players($m)) . '</div><div>' . $side . s123_section('Lịch sử đối đầu', s123_h2h($m)) . '</div></div>', $zone),
        'crumbs' => array_values(array_filter(array(array($e['league']['name'], $e['league']['url'])), fn ($c) => $c[1] !== '')),
        'ttl' => $e['state'] === 'live' ? 30 : 600, 'schema' => array($schema),
    );
}

function s123_view_team(array $args, string $tail): ?array
{
    if (!preg_match('/^(\d{1,6})-(\d{1,7})(?:-([a-z0-9-]*))?$/D', $tail, $x)) {
        $list = $tail === '' ? s123_url('standings') : '';
        return $list ? array('go' => $list) : null;
    }
    $teams = s123_fb_teams((int) $x[1]);
    $id = (int) $x[2];
    $mine = array_values(array_filter($teams['state'] === 'error' ? array() : s123_fb_league((int) $x[1])['items'], fn ($e) => $e['home']['id'] === $id || $e['away']['id'] === $id));
    if (!$mine) {
        $name = 'Đội bóng số ' . $id;
        foreach (array_merge(s123_fb_day(s123_day())['items'], s123_fb_hot(1000)['items']) as $e) {
            $name = $e['home']['id'] === $id ? $e['home']['name'] : ($e['away']['id'] === $id ? $e['away']['name'] : $name);
        }
        return $teams['state'] !== 'ok' && $teams['state'] !== 'stale' ? array('title' => $name) + s123_problem($teams, 'Nguồn chưa có lịch mùa này của giải, nên trang đội chưa có số liệu.') : null;
    }
    $team = $mine[0]['home']['id'] === $id ? $mine[0]['home'] : $mine[0]['away'];
    if (basename(untrailingslashit($team['url'])) !== $tail) {
        return array('go' => $team['url']);
    }
    $t = $teams['items'][$id] ?? null;
    $league = $teams['league'];
    $year = s123_fb_season_name((int) $x[1], $teams['season']);
    $next = array_slice(s123_event_pick($mine, 'ns'), 0, 6);
    $done = array_reverse(array_slice(s123_event_pick($mine, 'ft'), -10));
    $head = '<div class="s123-contender-head">' . s123_logo($team, 84) . '<div><h2>' . esc_html($team['name']) . '</h2><p>' . ($league['url'] !== '' ? '<a href="' . esc_url($league['url']) . '">' . esc_html($league['name']) . '</a>' : esc_html($league['name'])) . ' ' . esc_html($year) . '</p>' . ($t ? s123_form_marks(array_column(array_slice($t['form'], -6), 'r')) : '') . '</div></div>';
    $p = $t ? max(1, $t['pl']) : 1;
    $num = $t ? s123_numbers(array(array('Trận', $t['pl']), array('Ghi mỗi trận', s123_number($t['gf'] / $p, 2)), array('Thủng mỗi trận', s123_number($t['ga'] / $p, 2)), array('Giữ sạch lưới', $t['clean']))) . s123_table(array('Sân', 'Thắng', 'Hoà', 'Thua'), array(array('Nhà', ...array_map('strval', $t['home'])), array('Khách', ...array_map('strval', $t['away'])))) : '';
    return array(
        'title' => $team['name'] . ' mùa ' . $year, 'lead' => '', 'desc' => 'Lịch đấu, kết quả, phong độ và số liệu của ' . $team['name'] . ' ở ' . $league['name'] . ' ' . $year . '.',
        'html' => $head . $num . s123_fb_open($mine) . '<div class="s123-two s123-two-team"><div>' . s123_section('Trận sắp tới', $next ? s123_by_day($next) : s123_gap('Chưa có lịch mới', 'Giải chưa xếp trận tiếp theo của đội.')) . '</div><div>' . s123_section('Kết quả gần nhất', $done ? s123_by_day($done, true) : '') . '</div></div>',
        'crumbs' => array_values(array_filter(array(array($league['name'], $league['url'])), fn ($c) => $c[1] !== '')), 'ttl' => 900,
    );
}
