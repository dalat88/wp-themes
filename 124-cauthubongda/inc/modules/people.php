<?php
defined('ABSPATH') || exit;

function s284_player_url(int $league, array $p): string
{
    return s284_url('player', array($league, (int) $p['id'], (string) $p['name']));
}

function s284_view_players(array $args, string $tail): ?array
{
    $pick = s284_league_pick('players', $args, $tail);
    if (!$pick || isset($pick['go'])) {
        return $pick;
    }
    $list = s284_fb_scorers($pick[0]);
    $name = $list['league']['name'];
    $cards = '';
    foreach ($list['items'] as $i => $p) {
        $cards .= s284_player_card($p, $pick[0], $i + 1);
    }
    return array(
        'html' => s284_league_tabs('players', $pick[0]) . '<h2 class="s284-view-name">' . esc_html($name) . ' <small>mùa ' . esc_html(s284_fb_season_name($pick[0], $list['season'])) . '</small></h2>' . s284_fb_late($list) . ($cards !== '' ? '<div data-board><div class="s284-refine"><label class="s284-refine-find">' . s284_icon('search', 18) . '<span class="s284-sr">Tìm cầu thủ</span><input type="search" data-find-input placeholder="Tìm cầu thủ, đội hoặc quốc tịch" autocomplete="off"></label></div><div class="s284-persons" data-group>' . $cards . '</div><p class="s284-boardbox-none" data-none hidden>Không có cầu thủ nào khớp.</p></div>' : s284_none($list, 'Nguồn chưa công bố số liệu cầu thủ của ' . $name . '.')),
        'index' => $cards !== '', 'ttl' => 900,
    ) + ($pick[1] ? array('title' => 'Cầu thủ nổi bật ' . $name, 'lead' => 'Số bàn, kiến tạo và số trận của các cầu thủ ghi bàn nhiều ở ' . $name . '.') : array());
}

function s284_view_player(array $args, string $tail): ?array
{
    if (!preg_match('/^(\d{1,6})-(\d{1,8})(?:-([a-z0-9-]*))?$/D', $tail, $x)) {
        return $tail === '' ? array('go' => s284_url('players') ?: (s284_url('scorers') ?: home_url('/'))) : null;
    }
    $list = s284_fb_scorers((int) $x[1]);
    $found = null;
    foreach ($list['items'] as $i => $p) {
        if ((int) $p['id'] === (int) $x[2]) {
            $found = array('rank' => $i + 1) + $p;
        }
    }
    if (!$found) {
        return $list['items'] ? null : array('title' => 'Cầu thủ') + s284_problem($list, 'Nguồn chưa có số liệu cầu thủ của giải này.');
    }
    $url = s284_player_url((int) $x[1], $found);
    if (basename(untrailingslashit($url)) !== $tail) {
        return array('go' => $url);
    }
    $season = s284_fb_league((int) $x[1]);
    $club = $found['club'];
    $teams = s284_fb_teams((int) $x[1])['items'][$club['id']] ?? null;
    $mine = array_values(array_filter($season['items'], fn ($e) => $e['home']['id'] === $club['id'] || $e['away']['id'] === $club['id']));
    $next = array_slice(s284_event_pick($mine, 'ns'), 0, 5);
    $goals = (int) $found['goals'];
    $mins = (int) $found['mins'];
    $name = trim($found['first'] . ' ' . $found['last']) ?: $found['name'];
    $year = s284_fb_season_name((int) $x[1], $list['season']);
    $near = '';
    foreach (array_slice($list['items'], max(0, $found['rank'] - 3), 5, true) as $i => $p) {
        $near .= s284_player_card($p, (int) $x[1], $i + 1);
    }
    $face = $found['photo'] !== '' ? '<img class="s284-face" src="' . esc_url($found['photo']) . '" alt="' . esc_attr('Ảnh ' . $name) . '" width="112" height="112">' : '';
    return array(
        'title' => $name . ', ' . $club['name'], 'lead' => 'Số liệu ở ' . $list['league']['name'] . ' mùa ' . $year . '.',
        'html' => '<div class="s284-person-head">' . $face . '<div><p>' . s284_who($club, 28) . '</p><p>' . esc_html(implode(' · ', array_filter(array((string) $found['nation'], (int) $found['age'] ? (int) $found['age'] . ' tuổi' : '', 'Hạng ' . $found['rank'] . ' danh sách ghi bàn')))) . '</p></div></div>' . s284_fb_late($list)
            . s284_numbers(array(array('Bàn thắng', $goals), array('Kiến tạo', (int) $found['assists']), array('Trận', (int) $found['apps']), array('Phút thi đấu', s284_number($mins)), array('Phút mỗi bàn', $goals ? s284_number($mins / $goals) : '–')))
            . ($teams && $teams['gf'] && !$list['late'] ? s284_section('Phần đóng góp', s284_meter(100 * min($goals, $teams['gf']) / $teams['gf'], 'Bàn của đội do cầu thủ này ghi')) : '')
            . '<div class="s284-two"><div>' . s284_section('Trận tới của đội', $next ? s284_by_day($next) : s284_gap('Chưa có lịch mới', 'Giải chưa xếp trận tiếp theo của đội.')) . '</div><div>' . s284_section('Đứng gần trong danh sách', '<div class="s284-persons">' . $near . '</div>') . '</div></div>',
        'crumbs' => array(array('Cầu thủ ' . $list['league']['name'], s284_url('players', array((int) $x[1], $list['league']['name'])) ?: s284_url('scorers', array((int) $x[1], $list['league']['name'])))), 'ttl' => 900,
    );
}

function s284_best_day(int $max = 12, int $matches = 8): array
{
    foreach (array(0, -1, -2) as $shift) {
        $list = s284_fb_day(s284_day($shift));
        $items = s284_event_pick($list['items'], 'ft');
        $top = array_flip(S284_SITE['top_leagues']);
        usort($items, fn ($a, $b) => array(isset($top[$a['league']['id']]) ? 0 : 1, -$a['hot']) <=> array(isset($top[$b['league']['id']]) ? 0 : 1, -$b['hot']));
        $items = array_slice($items, 0, $matches);
        S284_Feed::many(array_map(fn ($e) => 'football/match/' . $e['league']['id'] . '/' . $e['id'] . '.json', $items));
        $out = array();
        foreach ($items as $e) {
            $m = s284_fb_match((int) $e['league']['id'], (int) $e['id']);
            S284_Feed::drop('football/match/' . $e['league']['id'] . '/' . $e['id'] . '.json');
            foreach ($m['event'] ? $m['players'] : array() as $p) {
                if ((float) $p['rating'] > 0 && (int) $p['mins'] > 20) {
                    $out[] = array('event' => $e, 'team' => $e[$p['side']]) + $p;
                }
            }
        }
        if ($out) {
            usort($out, fn ($a, $b) => (float) $b['rating'] <=> (float) $a['rating']);
            return s284_list(array_slice($out, 0, $max), $list) + array('day' => s284_day($shift));
        }
    }
    return s284_list(array(), $list) + array('day' => s284_day());
}

function s284_best_table(array $list): string
{
    $rows = array();
    foreach ($list['items'] as $p) {
        $face = $p['photo'] !== '' ? '<img class="s284-face" src="' . esc_url($p['photo']) . '" alt="" width="32" height="32" loading="lazy" decoding="async">' : '';
        $rows[] = array('<span class="s284-sportsman">' . $face . '<span><b>' . esc_html($p['name']) . '</b><small>' . esc_html($p['team']['name']) . '</small></span></span>', '<b>' . esc_html(s284_number($p['rating'], 1)) . '</b>', (int) $p['goals'] . '/' . (int) $p['assists'], (int) $p['shots_on'] . '/' . (int) $p['shots'], (string) (int) $p['mins'], esc_html(s284_event_score($p['event'])));
    }
    return $rows ? s284_table(array('Cầu thủ', 'Điểm', 'Bàn/kiến tạo', 'Trúng đích/sút', 'Phút', 'Tỷ số'), $rows) : '';
}

function s284_view_best(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $list = s284_best_day(30);
    return array('html' => s284_stamp($list) . ($list['items'] ? '<h2 class="s284-view-name">' . esc_html(s284_day_label($list['day'])) . '</h2>' . s284_best_table($list) . '<p class="s284-notehint">Điểm do nguồn chấm cho từng trận, thang mười. Chỉ tính cầu thủ đá hơn 20 phút ở các trận lớn trong ngày.</p>' : s284_state($list, 'Các trận vừa qua chưa có điểm cầu thủ.')), 'index' => (bool) $list['items'], 'ttl' => 900);
}

function s284_view_teams(array $args, string $tail): ?array
{
    $pick = s284_league_pick('teams', $args, $tail);
    if (!$pick || isset($pick['go'])) {
        return $pick;
    }
    $table = s284_fb_table($pick[0]);
    $cards = '';
    foreach ($table['items'] as $group) {
        foreach ($group['rows'] as $r) {
            $cards .= '<a class="s284-club-card" href="' . esc_url($r['team']['url'] ?: home_url('/')) . '" data-find="' . esc_attr(remove_accents(mb_strtolower($r['team']['name']))) . '">' . s284_logo($r['team'], 56) . '<b>' . esc_html($r['team']['name']) . '</b><small>Hạng ' . (int) $r['rk'] . ', ' . (int) $r['pts'] . ' điểm</small></a>';
        }
    }
    $name = $table['league']['name'];
    return array(
        'html' => s284_league_tabs('teams', $pick[0]) . '<h2 class="s284-view-name">' . esc_html($name) . '</h2>' . ($cards !== '' ? '<div data-board><div class="s284-refine"><label class="s284-refine-find">' . s284_icon('search', 18) . '<span class="s284-sr">Tìm đội</span><input type="search" data-find-input placeholder="Tìm đội" autocomplete="off"></label></div><div class="s284-club-cards" data-group>' . $cards . '</div><p class="s284-boardbox-none" data-none hidden>Không có đội nào khớp.</p></div>' : s284_none($table, 'Nguồn chưa có danh sách đội của giải này.')),
        'index' => $cards !== '', 'ttl' => 1800,
    ) + ($pick[1] ? array('title' => 'Các đội ' . $name, 'lead' => 'Chọn đội để xem lịch, kết quả và số liệu.') : array());
}
