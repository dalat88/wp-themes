<?php
defined('ABSPATH') || exit;

function s285_player_url(int $league, array $p): string
{
    return s285_url('player', array($league, (int) $p['id'], (string) $p['name']));
}

function s285_view_players(array $args, string $tail): ?array
{
    $pick = s285_league_pick('players', $args, $tail);
    if (!$pick || isset($pick['go'])) {
        return $pick;
    }
    $list = s285_fb_scorers($pick[0]);
    $name = $list['league']['name'];
    $cards = '';
    foreach ($list['items'] as $i => $p) {
        $cards .= s285_player_card($p, $pick[0], $i + 1);
    }
    return array(
        'html' => s285_league_tabs('players', $pick[0]) . '<h2 class="s285-view-name">' . esc_html($name) . ' <small>mùa ' . esc_html(s285_fb_season_name($pick[0], $list['season'])) . '</small></h2>' . s285_fb_late($list) . ($cards !== '' ? '<div data-board><div class="s285-sieve"><label class="s285-sieve-find">' . s285_icon('search', 18) . '<span class="s285-sr">Tìm cầu thủ</span><input type="search" data-find-input placeholder="Tìm cầu thủ, đội hoặc quốc tịch" autocomplete="off"></label></div><div class="s285-persons" data-group>' . $cards . '</div><p class="s285-scoreboard-none" data-none hidden>Không có cầu thủ nào khớp.</p></div>' : s285_none($list, 'Nguồn chưa công bố số liệu cầu thủ của ' . $name . '.')),
        'index' => $cards !== '', 'ttl' => 900,
    ) + ($pick[1] ? array('title' => 'Cầu thủ nổi bật ' . $name, 'lead' => 'Số bàn, kiến tạo và số trận của các cầu thủ ghi bàn nhiều ở ' . $name . '.') : array());
}

function s285_view_player(array $args, string $tail): ?array
{
    if (!preg_match('/^(\d{1,6})-(\d{1,8})(?:-([a-z0-9-]*))?$/D', $tail, $x)) {
        return $tail === '' ? array('go' => s285_url('players') ?: (s285_url('scorers') ?: home_url('/'))) : null;
    }
    $list = s285_fb_scorers((int) $x[1]);
    $found = null;
    foreach ($list['items'] as $i => $p) {
        if ((int) $p['id'] === (int) $x[2]) {
            $found = array('rank' => $i + 1) + $p;
        }
    }
    if (!$found) {
        return $list['items'] ? null : array('title' => 'Cầu thủ') + s285_problem($list, 'Nguồn chưa có số liệu cầu thủ của giải này.');
    }
    $url = s285_player_url((int) $x[1], $found);
    if (basename(untrailingslashit($url)) !== $tail) {
        return array('go' => $url);
    }
    $season = s285_fb_league((int) $x[1]);
    $club = $found['club'];
    $teams = s285_fb_teams((int) $x[1])['items'][$club['id']] ?? null;
    $mine = array_values(array_filter($season['items'], fn ($e) => $e['home']['id'] === $club['id'] || $e['away']['id'] === $club['id']));
    $next = array_slice(s285_event_pick($mine, 'ns'), 0, 5);
    $goals = (int) $found['goals'];
    $mins = (int) $found['mins'];
    $name = trim($found['first'] . ' ' . $found['last']) ?: $found['name'];
    $year = s285_fb_season_name((int) $x[1], $list['season']);
    $near = '';
    foreach (array_slice($list['items'], max(0, $found['rank'] - 3), 5, true) as $i => $p) {
        $near .= s285_player_card($p, (int) $x[1], $i + 1);
    }
    $face = $found['photo'] !== '' ? '<img class="s285-face" src="' . esc_url($found['photo']) . '" alt="' . esc_attr('Ảnh ' . $name) . '" width="112" height="112">' : '';
    return array(
        'title' => $name . ', ' . $club['name'], 'lead' => 'Số liệu ở ' . $list['league']['name'] . ' mùa ' . $year . '.',
        'html' => '<div class="s285-person-head">' . $face . '<div><p>' . s285_who($club, 28) . '</p><p>' . esc_html(implode(' · ', array_filter(array((string) $found['nation'], (int) $found['age'] ? (int) $found['age'] . ' tuổi' : '', 'Hạng ' . $found['rank'] . ' danh sách ghi bàn')))) . '</p></div></div>' . s285_fb_late($list)
            . s285_numbers(array(array('Bàn thắng', $goals), array('Kiến tạo', (int) $found['assists']), array('Trận', (int) $found['apps']), array('Phút thi đấu', s285_number($mins)), array('Phút mỗi bàn', $goals ? s285_number($mins / $goals) : '–')))
            . ($teams && $teams['gf'] && !$list['late'] ? s285_section('Phần đóng góp', s285_meter(100 * min($goals, $teams['gf']) / $teams['gf'], 'Bàn của đội do cầu thủ này ghi')) : '')
            . '<div class="s285-two"><div>' . s285_section('Trận tới của đội', $next ? s285_by_day($next) : s285_gap('Chưa có lịch mới', 'Giải chưa xếp trận tiếp theo của đội.')) . '</div><div>' . s285_section('Đứng gần trong danh sách', '<div class="s285-persons">' . $near . '</div>') . '</div></div>',
        'crumbs' => array(array('Cầu thủ ' . $list['league']['name'], s285_url('players', array((int) $x[1], $list['league']['name'])) ?: s285_url('scorers', array((int) $x[1], $list['league']['name'])))), 'ttl' => 900,
    );
}

function s285_best_day(int $max = 12, int $matches = 8): array
{
    foreach (array(0, -1, -2) as $shift) {
        $list = s285_fb_day(s285_day($shift));
        $items = s285_event_pick($list['items'], 'ft');
        $top = array_flip(S285_SITE['top_leagues']);
        usort($items, fn ($a, $b) => array(isset($top[$a['league']['id']]) ? 0 : 1, -$a['hot']) <=> array(isset($top[$b['league']['id']]) ? 0 : 1, -$b['hot']));
        $items = array_slice($items, 0, $matches);
        S285_Feed::many(array_map(fn ($e) => 'football/match/' . $e['league']['id'] . '/' . $e['id'] . '.json', $items));
        $out = array();
        foreach ($items as $e) {
            $m = s285_fb_match((int) $e['league']['id'], (int) $e['id']);
            S285_Feed::drop('football/match/' . $e['league']['id'] . '/' . $e['id'] . '.json');
            foreach ($m['event'] ? $m['players'] : array() as $p) {
                if ((float) $p['rating'] > 0 && (int) $p['mins'] > 20) {
                    $out[] = array('event' => $e, 'team' => $e[$p['side']]) + $p;
                }
            }
        }
        if ($out) {
            usort($out, fn ($a, $b) => (float) $b['rating'] <=> (float) $a['rating']);
            return s285_list(array_slice($out, 0, $max), $list) + array('day' => s285_day($shift));
        }
    }
    return s285_list(array(), $list) + array('day' => s285_day());
}

function s285_view_best(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $list = s285_best_day(30);
    return array('html' => s285_stamp($list) . ($list['items'] ? '<h2 class="s285-view-name">' . esc_html(s285_day_label($list['day'])) . '</h2>' . s285_best_table($list) . '<p class="s285-pointer">Điểm do nguồn chấm cho từng trận, thang mười. Chỉ tính cầu thủ đá hơn 20 phút ở các trận lớn trong ngày.</p>' : s285_state($list, 'Các trận vừa qua chưa có điểm cầu thủ.')), 'index' => (bool) $list['items'], 'ttl' => 900);
}
