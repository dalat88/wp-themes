<?php
defined('ABSPATH') || exit;

function s210_view_team(array $args, string $tail): ?array
{
    if (!preg_match('/^(\d{1,6})-(\d{1,7})(?:-([a-z0-9-]*))?$/D', $tail, $x)) {
        $list = $tail === '' ? s210_url('standings') : '';
        return $list ? array('go' => $list) : null;
    }
    $teams = s210_fb_teams((int) $x[1]);
    $id = (int) $x[2];
    $mine = array_values(array_filter($teams['state'] === 'error' ? array() : s210_fb_league((int) $x[1])['items'], fn ($e) => $e['home']['id'] === $id || $e['away']['id'] === $id));
    if (!$mine) {
        $name = 'Đội bóng số ' . $id;
        foreach (array_merge(s210_fb_day(s210_day())['items'], s210_fb_hot(1000)['items']) as $e) {
            $name = $e['home']['id'] === $id ? $e['home']['name'] : ($e['away']['id'] === $id ? $e['away']['name'] : $name);
        }
        foreach (s210_fb_table((int) $x[1])['items'] as $group) {
            foreach ($group['rows'] as $row) {
                if ($row['team']['id'] === $id) {
                    return array('title' => $row['team']['name'], 'lead' => '', 'desc' => $row['team']['name'] . ' — ' . $group['name'], 'html' => '<div class="s210-contender-head">' . s210_logo($row['team'], 84) . '<div><h2>' . esc_html($row['team']['name']) . '</h2></div></div>' . s210_gap('Chưa có lịch đấu', 'Nguồn mới có bảng xếp hạng của đội ở giải này, chưa có lịch từng trận.') . s210_rank_table($group, (int) $x[1], 0, false), 'index' => false, 'ttl' => 900);
                }
            }
        }
        return $teams['state'] !== 'ok' && $teams['state'] !== 'stale' ? array('title' => $name) + s210_problem($teams, 'Nguồn chưa có lịch mùa này của giải, nên trang đội chưa có số liệu.') : null;
    }
    $team = $mine[0]['home']['id'] === $id ? $mine[0]['home'] : $mine[0]['away'];
    if (basename(untrailingslashit($team['url'])) !== $tail) {
        return array('go' => $team['url']);
    }
    $t = $teams['items'][$id] ?? null;
    $league = $teams['league'];
    $year = s210_fb_season_name((int) $x[1], $teams['season']);
    $next = array_slice(s210_event_pick($mine, 'ns'), 0, 6);
    $done = array_reverse(array_slice(s210_event_pick($mine, 'ft'), -10));
    $head = '<div class="s210-contender-head">' . s210_logo($team, 84) . '<div><h2>' . esc_html($team['name']) . '</h2><p>' . ($league['url'] !== '' ? '<a href="' . esc_url($league['url']) . '">' . esc_html($league['name']) . '</a>' : esc_html($league['name'])) . ' ' . esc_html($year) . '</p>' . ($t ? s210_form_marks(array_column(array_slice($t['form'], -6), 'r')) : '') . '</div></div>';
    $p = $t ? max(1, $t['pl']) : 1;
    $num = $t ? s210_numbers(array(array('Trận', $t['pl']), array('Ghi mỗi trận', s210_number($t['gf'] / $p, 2)), array('Thủng mỗi trận', s210_number($t['ga'] / $p, 2)), array('Giữ sạch lưới', $t['clean']))) . s210_table(array('Sân', 'Thắng', 'Hoà', 'Thua'), array(array('Nhà', ...array_map('strval', $t['home'])), array('Khách', ...array_map('strval', $t['away'])))) : '';
    return array(
        'title' => $team['name'] . ' mùa ' . $year, 'lead' => '', 'desc' => 'Lịch đấu, kết quả, phong độ và số liệu của ' . $team['name'] . ' ở ' . $league['name'] . ' ' . $year . '.',
        'html' => $head . $num . s210_fb_open($mine) . '<div class="s210-two s210-two-team"><div>' . s210_section('Trận sắp tới', $next ? s210_by_day($next) : s210_gap('Chưa có lịch mới', 'Giải chưa xếp trận tiếp theo của đội.')) . '</div><div>' . s210_section('Kết quả gần nhất', $done ? s210_by_day($done, true) : '') . '</div></div>',
        'crumbs' => array_values(array_filter(array(array($league['name'], $league['url'])), fn ($c) => $c[1] !== '')), 'ttl' => 900,
    );
}

function s210_home_league(): int
{
    return (int) (S210_SITE['views']['standings']['args']['league'] ?? 0);
}

function s210_focus(int $max, string $state = 'ns'): array
{
    $home = s210_home_league();
    $list = $home ? s210_fb_league($home) : ($state === 'ns' ? s210_fb_hot(1000) : s210_fb_day(s210_day()));
    $last = $home ? array_slice(s210_event_pick($list['items'], 'ft'), -1) : array();
    $from = min(s210_day_ts(s210_day(-7)), $last ? $last[0]['ts'] - 3 * DAY_IN_SECONDS : PHP_INT_MAX);
    $items = array_values(array_filter($list['items'], fn ($e) => $state === 'ns' ? $e['state'] === 'ns' && $e['ts'] < s210_day_ts(s210_day(8)) : in_array($e['state'], array('live', 'ft'), true) && (!$home || $e['ts'] > $from)));
    $top = array_flip(S210_SITE['top_leagues']);
    usort($items, fn ($a, $b) => array(isset($top[$a['league']['id']]) ? 0 : 1, -$a['hot'], $state === 'ns' ? $a['ts'] : -$a['ts']) <=> array(isset($top[$b['league']['id']]) ? 0 : 1, -$b['hot'], $state === 'ns' ? $b['ts'] : -$b['ts']));
    $items = array_slice($items, 0, $max);
    S210_Feed::many(array_map(fn ($e) => 'football/match/' . $e['league']['id'] . '/' . $e['id'] . '.json', $items));
    $out = array();
    foreach ($items as $e) {
        $m = s210_fb_match((int) $e['league']['id'], (int) $e['id']);
        S210_Feed::drop('football/match/' . $e['league']['id'] . '/' . $e['id'] . '.json');
        if ($m['event']) {
            $out[] = $m;
        }
    }
    return s210_list($out, $list);
}

function s210_fb_zone(string $desc): array
{
    $zones = array(
        '/relegation.*play-?\s?off/i' => array('down', 'Đá play-off trụ hạng'), '/relegation/i' => array('down', 'Xuống hạng'), '~champions league \(play offs: 1/8~i' => array('one', 'Vào thẳng vòng 1/8'),
        '/champions league \(play offs/i' => array('two', 'Đá play-off'), '/champions league.*qualif/i' => array('two', 'Vòng loại Champions League'), '/conference league/i' => array('three', 'Dự Conference League'), '/europa league/i' => array('two', 'Dự Europa League'),
        '/champions league/i' => array('one', 'Dự Champions League'), '/libertadores/i' => array('one', 'Dự Copa Libertadores'), '/round of 32/i' => array('one', 'Vào vòng 1/16'), '/^\s*qualifying/i' => array('two', 'Vòng loại cúp châu Âu'),
        '/play-?\s?offs?/i' => array('two', 'Đá play-off'), '/promotion/i' => array('one', 'Đi tiếp hoặc thăng hạng'),
    );
    foreach ($zones as $match => $zone) {
        if (preg_match($match, $desc)) {
            return $zone;
        }
    }
    return array('', '');
}
