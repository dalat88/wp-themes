<?php
defined('ABSPATH') || exit;

function s283_player_url(int $league, array $p): string
{
    return s283_url('player', array($league, (int) $p['id'], (string) $p['name']));
}

function s283_view_players(array $args, string $tail): ?array
{
    $pick = s283_league_pick('players', $args, $tail);
    if (!$pick || isset($pick['go'])) {
        return $pick;
    }
    $list = s283_fb_scorers($pick[0]);
    $name = $list['league']['name'];
    $cards = '';
    foreach ($list['items'] as $i => $p) {
        $cards .= s283_player_card($p, $pick[0], $i + 1);
    }
    return array(
        'html' => s283_league_tabs('players', $pick[0]) . '<h2 class="s283-view-name">' . esc_html($name) . ' <small>mùa ' . esc_html(s283_fb_season_name($pick[0], $list['season'])) . '</small></h2>' . s283_fb_late($list) . ($cards !== '' ? '<div data-board><div class="s283-finder"><label class="s283-finder-find">' . s283_icon('search', 18) . '<span class="s283-sr">Tìm cầu thủ</span><input type="search" data-find-input placeholder="Tìm cầu thủ, đội hoặc quốc tịch" autocomplete="off"></label></div><div class="s283-persons" data-group>' . $cards . '</div><p class="s283-listing-none" data-none hidden>Không có cầu thủ nào khớp.</p></div>' : s283_none($list, 'Nguồn chưa công bố số liệu cầu thủ của ' . $name . '.')),
        'index' => $cards !== '', 'ttl' => 900,
    ) + ($pick[1] ? array('title' => 'Cầu thủ nổi bật ' . $name, 'lead' => 'Số bàn, kiến tạo và số trận của các cầu thủ ghi bàn nhiều ở ' . $name . '.') : array());
}

function s283_view_player(array $args, string $tail): ?array
{
    if (!preg_match('/^(\d{1,6})-(\d{1,8})(?:-([a-z0-9-]*))?$/D', $tail, $x)) {
        return $tail === '' ? array('go' => s283_url('players') ?: (s283_url('scorers') ?: home_url('/'))) : null;
    }
    $list = s283_fb_scorers((int) $x[1]);
    $found = null;
    foreach ($list['items'] as $i => $p) {
        if ((int) $p['id'] === (int) $x[2]) {
            $found = array('rank' => $i + 1) + $p;
        }
    }
    if (!$found) {
        return $list['items'] ? null : array('title' => 'Cầu thủ') + s283_problem($list, 'Nguồn chưa có số liệu cầu thủ của giải này.');
    }
    $url = s283_player_url((int) $x[1], $found);
    if (basename(untrailingslashit($url)) !== $tail) {
        return array('go' => $url);
    }
    $season = s283_fb_league((int) $x[1]);
    $club = $found['club'];
    $teams = s283_fb_teams((int) $x[1])['items'][$club['id']] ?? null;
    $mine = array_values(array_filter($season['items'], fn ($e) => $e['home']['id'] === $club['id'] || $e['away']['id'] === $club['id']));
    $next = array_slice(s283_event_pick($mine, 'ns'), 0, 5);
    $goals = (int) $found['goals'];
    $mins = (int) $found['mins'];
    $name = trim($found['first'] . ' ' . $found['last']) ?: $found['name'];
    $year = s283_fb_season_name((int) $x[1], $list['season']);
    $near = '';
    foreach (array_slice($list['items'], max(0, $found['rank'] - 3), 5, true) as $i => $p) {
        $near .= s283_player_card($p, (int) $x[1], $i + 1);
    }
    $face = $found['photo'] !== '' ? '<img class="s283-face" src="' . esc_url($found['photo']) . '" alt="' . esc_attr('Ảnh ' . $name) . '" width="112" height="112">' : '';
    return array(
        'title' => $name . ', ' . $club['name'], 'lead' => 'Số liệu ở ' . $list['league']['name'] . ' mùa ' . $year . '.',
        'html' => '<div class="s283-person-head">' . $face . '<div><p>' . s283_who($club, 28) . '</p><p>' . esc_html(implode(' · ', array_filter(array((string) $found['nation'], (int) $found['age'] ? (int) $found['age'] . ' tuổi' : '', 'Hạng ' . $found['rank'] . ' danh sách ghi bàn')))) . '</p></div></div>' . s283_fb_late($list)
            . s283_numbers(array(array('Bàn thắng', $goals), array('Kiến tạo', (int) $found['assists']), array('Trận', (int) $found['apps']), array('Phút thi đấu', s283_number($mins)), array('Phút mỗi bàn', $goals ? s283_number($mins / $goals) : '–')))
            . ($teams && $teams['gf'] && !$list['late'] ? s283_section('Phần đóng góp', s283_meter(100 * min($goals, $teams['gf']) / $teams['gf'], 'Bàn của đội do cầu thủ này ghi')) : '')
            . '<div class="s283-two"><div>' . s283_section('Trận tới của đội', $next ? s283_by_day($next) : s283_gap('Chưa có lịch mới', 'Giải chưa xếp trận tiếp theo của đội.')) . '</div><div>' . s283_section('Đứng gần trong danh sách', '<div class="s283-persons">' . $near . '</div>') . '</div></div>',
        'crumbs' => array(array('Cầu thủ ' . $list['league']['name'], s283_url('players', array((int) $x[1], $list['league']['name'])) ?: s283_url('scorers', array((int) $x[1], $list['league']['name'])))), 'ttl' => 900,
    );
}

function s283_best_day(int $max = 12, int $matches = 8): array
{
    foreach (array(0, -1, -2) as $shift) {
        $list = s283_fb_day(s283_day($shift));
        $items = s283_event_pick($list['items'], 'ft');
        $top = array_flip(S283_SITE['top_leagues']);
        usort($items, fn ($a, $b) => array(isset($top[$a['league']['id']]) ? 0 : 1, -$a['hot']) <=> array(isset($top[$b['league']['id']]) ? 0 : 1, -$b['hot']));
        $items = array_slice($items, 0, $matches);
        S283_Feed::many(array_map(fn ($e) => 'football/match/' . $e['league']['id'] . '/' . $e['id'] . '.json', $items));
        $out = array();
        foreach ($items as $e) {
            $m = s283_fb_match((int) $e['league']['id'], (int) $e['id']);
            S283_Feed::drop('football/match/' . $e['league']['id'] . '/' . $e['id'] . '.json');
            foreach ($m['event'] ? $m['players'] : array() as $p) {
                if ((float) $p['rating'] > 0 && (int) $p['mins'] > 20) {
                    $out[] = array('event' => $e, 'team' => $e[$p['side']]) + $p;
                }
            }
        }
        if ($out) {
            usort($out, fn ($a, $b) => (float) $b['rating'] <=> (float) $a['rating']);
            return s283_list(array_slice($out, 0, $max), $list) + array('day' => s283_day($shift));
        }
    }
    return s283_list(array(), $list) + array('day' => s283_day());
}

function s283_best_table(array $list): string
{
    $rows = array();
    foreach ($list['items'] as $p) {
        $face = $p['photo'] !== '' ? '<img class="s283-face" src="' . esc_url($p['photo']) . '" alt="" width="32" height="32" loading="lazy" decoding="async">' : '';
        $rows[] = array('<span class="s283-athlete">' . $face . '<span><b>' . esc_html($p['name']) . '</b><small>' . esc_html($p['team']['name']) . '</small></span></span>', '<b>' . esc_html(s283_number($p['rating'], 1)) . '</b>', (int) $p['goals'] . '/' . (int) $p['assists'], (int) $p['shots_on'] . '/' . (int) $p['shots'], (string) (int) $p['mins'], esc_html(s283_event_score($p['event'])));
    }
    return $rows ? s283_table(array('Cầu thủ', 'Điểm', 'Bàn/kiến tạo', 'Trúng đích/sút', 'Phút', 'Tỷ số'), $rows) : '';
}

function s283_view_best(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $list = s283_best_day(30);
    return array('html' => s283_stamp($list) . ($list['items'] ? '<h2 class="s283-view-name">' . esc_html(s283_day_label($list['day'])) . '</h2>' . s283_best_table($list) . '<p class="s283-clue">Điểm do nguồn chấm cho từng trận, thang mười. Chỉ tính cầu thủ đá hơn 20 phút ở các trận lớn trong ngày.</p>' : s283_state($list, 'Các trận vừa qua chưa có điểm cầu thủ.')), 'index' => (bool) $list['items'], 'ttl' => 900);
}

function s283_runs(array $teams): array
{
    $out = array();
    foreach ($teams as $t) {
        $best = array('W' => 0, 'WD' => 0);
        $now = array('W' => 0, 'WD' => 0);
        foreach ($t['form'] as $f) {
            $now['W'] = $f['r'] === 'W' ? $now['W'] + 1 : 0;
            $now['WD'] = $f['r'] !== 'L' ? $now['WD'] + 1 : 0;
            $best = array('W' => max($best['W'], $now['W']), 'WD' => max($best['WD'], $now['WD']));
        }
        $out[] = array('team' => $t['team'], 'win' => $best['W'], 'safe' => $best['WD'], 'now' => $now['WD'], 'clean' => $t['clean'], 'gf' => $t['gf'], 'ga' => $t['ga'], 'pl' => $t['pl']);
    }
    return $out;
}

function s283_view_records(array $args, string $tail): ?array
{
    $pick = s283_league_pick('records', $args, $tail);
    if (!$pick || isset($pick['go'])) {
        return $pick;
    }
    $season = s283_fb_league($pick[0]);
    $name = $season['league']['name'];
    $done = array_values(array_filter(s283_event_pick($season['items'], 'ft'), fn ($e) => !$e['given'] && $e['home']['score'] !== ''));
    $head = s283_league_tabs('records', $pick[0]) . '<h2 class="s283-view-name">' . esc_html($name) . ' <small>mùa ' . esc_html(s283_fb_season_name($pick[0], $season['season'])) . '</small></h2>';
    if (!$done) {
        return array('html' => $head . s283_state($season, 'Mùa này chưa có trận nào kết thúc.'), 'index' => false);
    }
    $gap = fn ($e) => abs((int) $e['home']['score'] - (int) $e['away']['score']);
    $sum = fn ($e) => (int) $e['home']['score'] + (int) $e['away']['score'];
    $wide = $many = $done;
    usort($wide, fn ($a, $b) => array($gap($b), $sum($b)) <=> array($gap($a), $sum($a)));
    usort($many, fn ($a, $b) => array($sum($b), $gap($a)) <=> array($sum($a), $gap($b)));
    $runs = s283_runs(s283_fb_teams($pick[0])['items']);
    $top = function (string $key, string $unit) use ($runs): string {
        usort($runs, fn ($a, $b) => $b[$key] <=> $a[$key]);
        $max = max(1, $runs[0][$key] ?? 1);
        return implode('', array_map(fn ($r) => s283_meter(100 * $r[$key] / $max, $r['team']['name'], $r[$key] . ' ' . $unit), array_slice($runs, 0, 5)));
    };
    $list = fn (array $set) => '<div class="s283-pool-list">' . implode('', array_map('s283_ui_event', array_slice($set, 0, 5))) . '</div>';
    return array('html' => $head . '<div class="s283-records">' . s283_section('Thắng cách biệt nhất', $list($wide)) . s283_section('Nhiều bàn thắng nhất', $list($many)) . s283_section('Chuỗi thắng dài nhất', $top('win', 'trận')) . s283_section('Chuỗi bất bại dài nhất', $top('safe', 'trận')) . s283_section('Bất bại tính tới hôm nay', $top('now', 'trận')) . s283_section('Giữ sạch lưới nhiều nhất', $top('clean', 'trận')) . '</div>', 'ttl' => 1800)
        + ($pick[1] ? array('title' => 'Kỷ lục mùa giải ' . $name, 'lead' => 'Tính từ ' . count($done) . ' trận đã chốt kết quả.') : array());
}
