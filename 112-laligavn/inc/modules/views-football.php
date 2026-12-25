<?php
defined('ABSPATH') || exit;

function s264_top_leagues(): array
{
    $all = s264_fb_leagues()['items'];
    $out = array();
    foreach (S264_SITE['top_leagues'] as $id) {
        if (isset($all[$id])) {
            $out[$id] = $all[$id];
        }
    }
    return $out;
}

function s264_league_tabs(string $view, int $here): string
{
    $tabs = array();
    foreach (s264_top_leagues() as $id => $l) {
        $tabs[] = array($l['name'], s264_url($view, array($id, $l['name'])), $id === $here);
    }
    return s264_tabs($tabs, 'Chọn giải');
}

function s264_league_pick(string $view, array $args, string $tail): ?array
{
    if (!empty($args['league'])) {
        return $tail === '' ? array((int) $args['league'], false) : null;
    }
    if ($tail === '') {
        return array((int) S264_SITE['top_leagues'][0], false);
    }
    [$id, $slug] = s264_tail_id($tail);
    $league = $id ? (s264_fb_leagues()['items'][$id] ?? null) : null;
    if (!$league && $id && s264_fb_leagues()['items']) {
        return null;
    }
    if ($league && $slug !== s264_slug($league['name'])) {
        return array($id, true, 'go' => s264_url($view, array($id, $league['name'])));
    }
    return $id ? array($id, true) : null;
}

function s264_rank_keys(array $group): string
{
    $keys = array();
    foreach ($group['rows'] as $r) {
        if ($r['zone'][0] !== '') {
            $keys[$r['zone'][1]] = $r['zone'][0];
        }
    }
    $html = '';
    foreach ($keys as $name => $kind) {
        $html .= '<li class="s264-key-' . $kind . '">' . esc_html((string) $name) . '</li>';
    }
    return $html === '' ? '' : '<ul class="s264-keys">' . $html . '</ul>';
}

function s264_rank_all(array $table): string
{
    $html = '';
    foreach ($table['items'] as $group) {
        $html .= '<div class="s264-rank-box">' . s264_rank_table($group, (int) $table['league']['id']) . '</div>';
    }
    return $html === '' ? s264_state($table, 'Giải này chưa có bảng xếp hạng ở mùa hiện tại.') : s264_state($table, '') . (count($table['items']) > 1 ? '<div class="s264-rank-many">' . $html . '</div>' : $html) . s264_rank_keys($table['items'][0]);
}

function s264_view_standings(array $args, string $tail): ?array
{
    $pick = s264_league_pick('standings', $args, $tail);
    if (!$pick || isset($pick['go'])) {
        return $pick;
    }
    $table = s264_fb_table($pick[0]);
    $season = $table['season'] ? s264_fb_season_name($pick[0], $table['season']) : '';
    return array(
        'html' => (empty($args['league']) ? s264_league_tabs('standings', $pick[0]) : '') . '<h2 class="s264-view-name">' . esc_html($table['league']['name']) . ($season !== '' ? ' <small>mùa ' . esc_html($season) . '</small>' : '') . '</h2>' . s264_stamp($table) . s264_rank_all($table),
        'index' => (bool) $table['items'],
    ) + ($pick[1] ? array('title' => 'Bảng xếp hạng ' . $table['league']['name'] . ($season !== '' ? ' ' . $season : ''), 'lead' => 'Thứ hạng, hiệu số và phong độ năm trận gần nhất của ' . $table['league']['name'] . '.') : array());
}

function s264_view_leagues(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $list = s264_fb_leagues();
    $lands = array();
    foreach ($list['items'] as $l) {
        $lands[$l['country']][] = $l;
    }
    uksort($lands, fn ($a, $b) => strnatcasecmp(remove_accents($a), remove_accents($b)));
    $link = fn ($l) => '<a href="' . esc_url($l['url'] ?: s264_url('standings', array($l['id'], $l['name']))) . '" data-find="' . esc_attr(remove_accents(mb_strtolower($l['name'] . ' ' . $l['country']))) . '">' . esc_html($l['name']) . '</a>';
    $top = '';
    foreach (s264_top_leagues() as $l) {
        $top .= '<a class="s264-tourney-card" href="' . esc_url($l['url'] ?: s264_url('standings', array($l['id'], $l['name']))) . '">' . ($l['logo'] !== '' ? '<img src="' . esc_url($l['logo']) . '" alt="" width="40" height="40" loading="lazy" decoding="async">' : '') . '<b>' . esc_html($l['name']) . '</b><small>' . esc_html($l['country']) . '</small></a>';
    }
    $html = '';
    foreach ($lands as $land => $items) {
        $flag = $items[0]['flag'] !== '' ? s264_flag($items[0]['flag'], (string) $land) : '';
        $html .= '<details class="s264-land" data-group><summary>' . $flag . '<span>' . esc_html((string) $land) . '</span><small>' . count($items) . '</small></summary><div class="s264-land-list">' . implode('', array_map($link, $items)) . '</div></details>';
    }
    return array('html' => '<div class="s264-tourney-cards">' . $top . '</div>' . s264_state($list, 'Nguồn chưa trả danh mục giải.') . '<div data-board><div class="s264-sifter"><label class="s264-sifter-find">' . s264_icon('search', 18) . '<span class="s264-sr">Tìm giải</span><input type="search" data-find-input placeholder="Tìm trong ' . count($list['items']) . ' giải" autocomplete="off"></label></div><div class="s264-lands">' . $html . '</div><p class="s264-panelboard-none" data-none hidden>Không có giải nào khớp.</p></div>', 'ttl' => 3600);
}

function s264_league_links(int $id, string $name, string $here): string
{
    $tabs = array();
    foreach (array('league' => 'Tổng quan', 'rounds' => 'Vòng đấu', 'standings' => 'Bảng xếp hạng', 'scorers' => 'Ghi bàn', 'stats' => 'Số liệu', 'form' => 'Phong độ') as $view => $label) {
        $tabs[] = array($label, s264_url($view, array($id, $name)), $view === $here);
    }
    return s264_tabs($tabs, 'Mục của ' . $name);
}

function s264_view_league(array $args, string $tail): ?array
{
    if ($tail === '' && empty($args['league'])) {
        $go = s264_url('leagues');
        return $go !== '' ? array('go' => $go) : s264_view_leagues($args, $tail);
    }
    $pick = s264_league_pick('league', $args, $tail);
    if (!$pick || isset($pick['go'])) {
        return $pick;
    }
    $id = $pick[0];
    $season = s264_fb_league($id);
    $table = s264_fb_table($id);
    $name = $table['items'] || !$season['items'] ? $table['league']['name'] : $season['league']['name'];
    $live = s264_event_pick($season['items'], 'live');
    $next = array_slice(s264_event_pick($season['items'], 'ns'), 0, 10);
    $done = array_reverse(array_slice(s264_event_pick($season['items'], 'ft'), -10));
    $n = s264_fb_totals($season['items']);
    $links = s264_league_links($id, $name, 'league');
    $year = s264_fb_season_name($id, $season['season']);
    $more = s264_url('standings', array($id, $name));
    $rank = $more !== '' ? s264_rank_table($table['items'][0] ?? array('rows' => array(), 'name' => ''), $id, 10, false) : implode('', array_map(fn ($group) => s264_rank_table($group, $id, 0, false), $table['items']));
    return array(
        'html' => $links . s264_state($season, '') . ($n['done'] ? s264_numbers(array(array('Mùa', preg_replace('/^20(?=\d\d\/)/', '', $year)), array('Trận đã đá', $n['done']), array('Bàn thắng', $n['goals']), array('Bàn mỗi trận', s264_number($n['goals'] / $n['done'], 2)))) : '') . s264_fb_open($season['items'])
            . '<div class="s264-two"><div>' . ($live ? s264_section('Đang đá', s264_by_day($live)) : '') . s264_section('Sắp tới', $next ? s264_by_day($next) : s264_none($season, 'Giải chưa có trận nào sắp diễn ra.'), s264_url('rounds', array($id, $name)), 'Từng vòng') . s264_section('Vừa xong', $done ? s264_by_day($done, true) : '') . '</div><div>'
            . s264_section('Bảng xếp hạng', $table['items'] ? $rank : s264_state($table, 'Giải này không có bảng xếp hạng.'), $more, 'Đầy đủ') . '</div></div>',
        'index' => (bool) ($season['items'] || $table['items']),
    ) + ($pick[1] ? array('title' => $name . ' ' . $year, 'lead' => 'Lịch đấu, kết quả và thứ hạng ' . $name . ' mùa ' . $year . '.', 'crumbs' => array(array(get_the_title(s264_view_page(s264_view_key('leagues') ?: s264_view_key('league'))), s264_url('leagues') ?: s264_url('league')))) : array());
}

function s264_view_rounds(array $args, string $tail): ?array
{
    $id = (int) ($args['league'] ?? 0);
    $base = '';
    if (!$id) {
        $pick = s264_league_pick('rounds', $args, $tail);
        if (!$pick || isset($pick['go'])) {
            return $pick;
        }
        $id = $pick[0];
        $tail = '';
        $base = s264_league_tabs('rounds', $id);
    }
    $season = s264_fb_league($id);
    $rounds = s264_fb_rounds($season['items']);
    $slugs = array();
    foreach (array_keys($rounds) as $name) {
        $slugs[s264_slug((string) $name)] = (string) $name;
    }
    if ($tail !== '' && !isset($slugs[$tail])) {
        return $rounds ? null : s264_problem($season, 'Chưa có lịch của mùa này.');
    }
    $now = $tail !== '' ? $slugs[$tail] : s264_fb_round_now($rounds);
    $all = '';
    $key = s264_view()['key'] ?: s264_view_key('rounds', array('league' => $id));
    $key = $key !== '' ? $key : s264_view_key('rounds');
    if (!empty($args['league'])) {
        foreach ($slugs as $slug => $name) {
            $all .= '<a href="' . esc_url(s264_view_link($key, (string) $slug)) . '"' . ($name === $now ? ' aria-current="true"' : '') . '>' . esc_html((string) preg_replace('/^Vòng (?=\d+$)/u', '', $name)) . '</a>';
        }
    } else {
        foreach ($rounds as $name => $items) {
            $all .= '<a href="#' . esc_attr(s264_slug((string) $name)) . '"' . ((string) $name === $now ? ' aria-current="true"' : '') . '>' . esc_html((string) preg_replace('/^Vòng (?=\d+$)/u', '', (string) $name)) . '</a>';
        }
    }
    $items = $rounds[$now] ?? array();
    $body = $items ? s264_live('round', s264_stamp($season) . s264_by_day($items), (bool) array_filter($items, fn ($e) => abs($e['ts'] - time()) < 4 * HOUR_IN_SECONDS)) : s264_none($season, 'Nguồn chưa có lịch của giải này.');
    if (empty($args['league'])) {
        $body = '';
        $near = array_slice($rounds, max(0, array_search($now, array_map('strval', array_keys($rounds)), true) ?: 0), 4, true);
        foreach ($near as $name => $items) {
            $body .= '<div id="' . esc_attr(s264_slug((string) $name)) . '">' . s264_section((string) $name, s264_by_day($items)) . '</div>';
        }
        $all = '';
        $body = $body ?: s264_none($season, 'Nguồn chưa có lịch của giải này.');
    }
    $name = $season['league']['name'];
    $year = s264_fb_season_name($id, $season['season']);
    return array('html' => $base . ($all !== '' ? '<nav class="s264-rounds" aria-label="Chọn vòng" data-scroll>' . $all . '</nav>' : '') . ($now !== '' && !empty($args['league']) ? '<h2 class="s264-view-name">' . esc_html($now) . ' <small>mùa ' . esc_html($year) . '</small></h2>' : '') . $body, 'index' => (bool) $items, 'ttl' => 120)
        + ($tail !== '' ? array('title' => $now . ' ' . $name . ' ' . $year, 'lead' => count($rounds[$now]) . ' trận theo giờ Việt Nam.') : (empty($args['league']) && isset($pick) && $pick[1] ? array('title' => 'Lịch thi đấu ' . $name . ' ' . $year) : array()));
}

function s264_scorer_table(array $items, int $max = 0): string
{
    $rows = array();
    foreach ($max ? array_slice($items, 0, $max) : $items as $i => $p) {
        $photo = $p['photo'] !== '' ? '<img class="s264-face" src="' . esc_url($p['photo']) . '" alt="" width="32" height="32" loading="lazy" decoding="async">' : '';
        $rows[] = array(
            '<span class="s264-athlete"><i>' . ($i + 1) . '</i>' . $photo . '<span><b>' . esc_html($p['name']) . '</b><small>' . esc_html($p['club']['name']) . '</small></span></span>',
            '<b>' . (int) $p['goals'] . '</b>', (string) (int) $p['assists'], (string) (int) $p['apps'], (int) $p['goals'] ? s264_number((int) $p['mins'] / (int) $p['goals']) : '–',
        );
    }
    return s264_table(array('Cầu thủ', 'Bàn', 'Kiến tạo', 'Trận', 'Phút/bàn'), $rows, 's264-scorers');
}

function s264_view_scorers(array $args, string $tail): ?array
{
    $pick = s264_league_pick('scorers', $args, $tail);
    if (!$pick || isset($pick['go'])) {
        return $pick;
    }
    if ($tail === '' && empty($args['league'])) {
        foreach (array_slice(S264_SITE['top_leagues'], 0, 4) as $id) {
            if (s264_fb_scorers((int) $id)['items']) {
                $pick[0] = (int) $id;
                break;
            }
        }
    }
    $list = s264_fb_scorers($pick[0]);
    $name = $list['league']['name'];
    $year = s264_fb_season_name($pick[0], $list['season']);
    return array(
        'html' => s264_league_tabs('scorers', $pick[0]) . '<h2 class="s264-view-name">' . esc_html($name) . ' <small>mùa ' . esc_html($year) . '</small></h2>' . s264_fb_late($list) . ($list['items'] ? s264_state($list, '') . s264_scorer_table($list['items']) : s264_state($list, 'Nguồn chưa công bố danh sách ghi bàn của ' . $name . '.')),
        'index' => (bool) $list['items'], 'ttl' => 900,
    ) + ($pick[1] ? array('title' => 'Vua phá lưới ' . $name . ' ' . $year, 'lead' => 'Số bàn, kiến tạo và số phút cho mỗi bàn ở ' . $name . '.') : array());
}

function s264_view_stats(array $args, string $tail): ?array
{
    $pick = s264_league_pick('stats', $args, $tail);
    if (!$pick || isset($pick['go'])) {
        return $pick;
    }
    $teams = s264_fb_teams($pick[0]);
    $all = s264_fb_league($pick[0])['items'];
    $n = s264_fb_totals(s264_fb_counted($all));
    $left = count(s264_event_pick($all, 'ft')) - $n['done'];
    $name = $teams['league']['name'];
    $html = s264_league_tabs('stats', $pick[0]) . '<h2 class="s264-view-name">' . esc_html($name) . ' <small>mùa ' . esc_html(s264_fb_season_name($pick[0], $teams['season'])) . '</small></h2>';
    if (!$n['done']) {
        return array('html' => $html . s264_state($teams, 'Mùa này chưa có trận nào kết thúc để thống kê.'), 'index' => false);
    }
    $pct = fn ($v) => round(100 * $v / $n['done']) . '%';
    $html .= s264_state($teams, '') . s264_numbers(array(array('Trận đã chốt', $n['done']), array('Bàn mỗi trận', s264_number($n['goals'] / $n['done'], 2)), array('Trên 2,5 bàn', $pct($n['over'])), array('Hai đội cùng ghi', $pct($n['both']))))
        . s264_section('Kết quả chia theo sân', s264_meter(100 * $n['home'] / $n['done'], 'Chủ nhà thắng') . s264_meter(100 * $n['draw'] / $n['done'], 'Hoà') . s264_meter(100 * $n['away'] / $n['done'], 'Khách thắng'));
    $scores = array();
    foreach (array_slice($n['scores'], 0, 8, true) as $score => $k) {
        $scores[] = s264_meter(100 * $k / $n['done'], (string) $score, $k . ' trận');
    }
    $html .= s264_section('Tỷ số hay gặp', implode('', $scores)) . s264_section('Từng đội', s264_team_table($teams['items']));
    $html .= ($left ? '<p class="s264-clue">Không tính ' . $left . ' trận play-off, chung kết hoặc xử thua.</p>' : '') . s264_fb_open($all);
    return array('html' => $html, 'ttl' => 900) + ($pick[1] ? array('title' => 'Thống kê ' . $name . ' ' . s264_fb_season_name($pick[0], $teams['season']), 'lead' => 'Bàn thắng, tỷ số hay gặp và số liệu từng đội sau ' . $n['done'] . ' trận.') : array());
}

function s264_team_table(array $teams, int $max = 0): string
{
    uasort($teams, fn ($a, $b) => $b['gf'] / max(1, $b['pl']) <=> $a['gf'] / max(1, $a['pl']));
    $rows = array();
    foreach ($max ? array_slice($teams, 0, $max) : $teams as $t) {
        $p = max(1, $t['pl']);
        $rows[] = array(s264_who($t['team']), (string) $t['pl'], s264_number($t['gf'] / $p, 2), s264_number($t['ga'] / $p, 2), (string) $t['clean'], round(100 * $t['over'] / $p) . '%', round(100 * $t['both'] / $p) . '%');
    }
    return s264_table(array('Đội', 'Trận', 'Ghi/trận', 'Thủng/trận', 'Sạch lưới', 'Trên 2,5', 'Cùng ghi'), $rows);
}

function s264_match_stats(array $m): string
{
    $html = '';
    foreach ($m['stats'] as $s) {
        $a = (float) str_replace('%', '', $s['home']);
        $b = (float) str_replace('%', '', $s['away']);
        $sum = $a + $b;
        $html .= '<div class="s264-faceoff"><b>' . esc_html($s['home']) . '</b><span>' . esc_html($s['name']) . '</span><b>' . esc_html($s['away']) . '</b><meter min="0" max="100" value="' . ($sum > 0 ? round(100 * $a / $sum) : 50) . '" aria-label="' . esc_attr($s['name'] . ': ' . $s['home'] . ' và ' . $s['away']) . '"></meter></div>';
    }
    return $html;
}

function s264_match_events(array $m): string
{
    $html = '';
    foreach ($m['events'] as $e) {
        $html .= '<li class="s264-beat s264-beat-' . $e['side'] . ' s264-beat-' . $e['kind'] . '"><time>' . esc_html($e['min']) . '</time><span><b>' . esc_html($e['player']) . '</b><small>' . esc_html($e['text'] . ($e['other'] !== '' ? ($e['kind'] === 'goal' ? ', kiến tạo ' : ', ') . $e['other'] : '')) . '</small></span></li>';
    }
    return $html === '' ? '' : '<ol class="s264-beats">' . $html . '</ol>';
}

function s264_match_lineups(array $m): string
{
    $html = '';
    foreach (array('home', 'away') as $side) {
        $set = $m['lineups'][$side] ?? null;
        if (!$set || !$set['xi']) {
            continue;
        }
        $list = fn (array $rows) => implode('', array_map(fn ($r) => '<li><i>' . esc_html((string) ($r['num'] ?? '')) . '</i>' . esc_html((string) ($r['name'] ?? '')) . ' <small>' . (array('G' => 'Thủ môn', 'D' => 'Hậu vệ', 'M' => 'Tiền vệ', 'F' => 'Tiền đạo')[$r['pos'] ?? ''] ?? '') . '</small></li>', $rows));
        $html .= '<div class="s264-squad"><h3>' . esc_html($m['event'][$side]['name']) . ' <small>' . esc_html($set['shape']) . '</small></h3>' . s264_pitch($set) . '<ol class="s264-squad-list">' . $list($set['xi']) . '</ol>' . ($set['subs'] ? '<details><summary>Dự bị (' . count($set['subs']) . ')</summary><ol class="s264-squad-list">' . $list($set['subs']) . '</ol></details>' : '') . ($set['coach'] !== '' ? '<p class="s264-squad-coach">Huấn luyện viên: ' . esc_html($set['coach']) . '</p>' : '') . '</div>';
    }
    return $html === '' ? '' : '<div class="s264-squads">' . $html . '</div>';
}

function s264_short_name(string $name): string
{
    $family = array('Nguyen', 'Tran', 'Le', 'Pham', 'Hoang', 'Huynh', 'Phan', 'Bui', 'Dinh', 'Doan', 'Luong', 'Truong', 'Duong', 'Trinh', 'Ngo');
    $words = explode(' ', trim($name));
    while (count($words) > 2 && in_array(end($words), $family, true) && !in_array($words[0], $family, true)) {
        array_pop($words);
    }
    return (string) end($words);
}

function s264_pitch(array $set): string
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
            $cells .= '<li><i>' . esc_html((string) ($r['num'] ?? '')) . '</i><span>' . esc_html(s264_short_name((string) $r['name'])) . '</span></li>';
        }
        $html .= '<ul>' . $cells . '</ul>';
    }
    return '<div class="s264-pitch" aria-hidden="true">' . $html . '</div>';
}

function s264_match_players(array $m, int $max = 12): string
{
    $set = array_filter($m['players'], fn ($p) => (float) $p['rating'] > 0);
    usort($set, fn ($a, $b) => (float) $b['rating'] <=> (float) $a['rating']);
    $rows = array();
    foreach (array_slice($set, 0, $max) as $p) {
        $photo = $p['photo'] !== '' ? '<img class="s264-face" src="' . esc_url($p['photo']) . '" alt="" width="32" height="32" loading="lazy" decoding="async">' : '';
        $rows[] = array('<span class="s264-athlete">' . $photo . '<span><b>' . esc_html($p['name']) . '</b><small>' . esc_html($m['event'][$p['side']]['name']) . '</small></span></span>', '<b>' . esc_html(s264_number($p['rating'], 1)) . '</b>', (string) (int) $p['mins'], (int) $p['goals'] . '/' . (int) $p['assists'], (int) $p['shots_on'] . '/' . (int) $p['shots'], (string) (int) $p['key_passes']);
    }
    return $rows ? s264_table(array('Cầu thủ', 'Điểm', 'Phút', 'Bàn/kiến tạo', 'Trúng đích/sút', 'Chuyền tạo cơ hội'), $rows) : '';
}

function s264_chance(array $percent, array $names): string
{
    $html = '';
    foreach (array('home', 'draw', 'away') as $i => $side) {
        $html .= '<li class="s264-likelihood-' . $side . '"><b>' . round($percent[$i]) . '%</b><span>' . esc_html($names[$i]) . '</span><meter min="0" max="100" value="' . round($percent[$i]) . '"></meter></li>';
    }
    return '<ul class="s264-likelihood">' . $html . '</ul>';
}

function s264_h2h_count(array $m): array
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

function s264_h2h_row(array $e): string
{
    $row = s264_ui_event($e);
    if (str_contains(wp_strip_all_tags($row), s264_time('d/m', (int) $e['ts']))) {
        return $row;
    }
    return '<div class="s264-h2h-one"><time class="s264-h2h-day" datetime="' . esc_attr(s264_time('Y-m-d', (int) $e['ts'])) . '">' . esc_html(s264_time('d/m/Y', (int) $e['ts'])) . '</time>' . $row . '</div>';
}

function s264_h2h(array $m, int $max = 8): string
{
    $n = s264_h2h_count($m);
    if (!$n['all']) {
        return '';
    }
    return '<div class="s264-h2h"><p class="s264-h2h-sum"><b>' . $n['home'] . '</b><span>' . esc_html($m['event']['home']['name']) . ' thắng</span><b>' . $n['draw'] . '</b><span>hoà</span><b>' . $n['away'] . '</b><span>' . esc_html($m['event']['away']['name']) . ' thắng</span></p><div class="s264-grouping-list">' . implode('', array_map('s264_h2h_row', array_slice(s264_event_pick($m['h2h'], 'ft'), 0, $max))) . '</div></div>';
}

function s264_match_form(array $m): string
{
    $html = '';
    foreach (array('home', 'away') as $side) {
        $rows = '';
        foreach (array_slice($m['form'][$side], 0, 5) as $f) {
            $rows .= '<li>' . esc_html($f['day'] !== '' ? s264_time('d/m', (int) strtotime($f['day'])) : '') . ' <b>' . esc_html($f['score']) . '</b> <small>' . ($f['home'] ? 'sân nhà' : 'sân khách') . '</small></li>';
        }
        $html .= $rows === '' ? '' : '<div><h3>' . esc_html($m['event'][$side]['name']) . '</h3>' . s264_form_marks(array_column(array_slice($m['form'][$side], 0, 5), 'res')) . '<ul class="s264-fillin-list">' . $rows . '</ul></div>';
    }
    return $html === '' ? '' : '<div class="s264-fillin-two">' . $html . '</div>';
}
