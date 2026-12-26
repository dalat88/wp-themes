<?php
defined('ABSPATH') || exit;

function s252_view_team(array $args, string $tail): ?array
{
    if (!preg_match('/^(\d{1,6})-(\d{1,7})(?:-([a-z0-9-]*))?$/D', $tail, $x)) {
        $list = $tail === '' ? s252_url('standings') : '';
        return $list ? array('go' => $list) : null;
    }
    $teams = s252_fb_teams((int) $x[1]);
    $id = (int) $x[2];
    $mine = array_values(array_filter($teams['state'] === 'error' ? array() : s252_fb_league((int) $x[1])['items'], fn ($e) => $e['home']['id'] === $id || $e['away']['id'] === $id));
    if (!$mine) {
        $name = 'Đội bóng số ' . $id;
        foreach (array_merge(s252_fb_day(s252_day())['items'], s252_fb_hot(1000)['items']) as $e) {
            $name = $e['home']['id'] === $id ? $e['home']['name'] : ($e['away']['id'] === $id ? $e['away']['name'] : $name);
        }
        foreach (s252_fb_table((int) $x[1])['items'] as $group) {
            foreach ($group['rows'] as $row) {
                if ($row['team']['id'] === $id) {
                    return array('title' => $row['team']['name'], 'lead' => '', 'desc' => $row['team']['name'] . ' — ' . $group['name'], 'html' => '<div class="s252-contender-head">' . s252_logo($row['team'], 84) . '<div><h2>' . esc_html($row['team']['name']) . '</h2></div></div>' . s252_gap('Chưa có lịch đấu', 'Nguồn mới có bảng xếp hạng của đội ở giải này, chưa có lịch từng trận.') . s252_rank_table($group, (int) $x[1], 0, false), 'index' => false, 'ttl' => 900);
                }
            }
        }
        return $teams['state'] !== 'ok' && $teams['state'] !== 'stale' ? array('title' => $name) + s252_problem($teams, 'Nguồn chưa có lịch mùa này của giải, nên trang đội chưa có số liệu.') : null;
    }
    $team = $mine[0]['home']['id'] === $id ? $mine[0]['home'] : $mine[0]['away'];
    if (basename(untrailingslashit($team['url'])) !== $tail) {
        return array('go' => $team['url']);
    }
    $t = $teams['items'][$id] ?? null;
    $league = $teams['league'];
    $year = s252_fb_season_name((int) $x[1], $teams['season']);
    $next = array_slice(s252_event_pick($mine, 'ns'), 0, 6);
    $done = array_reverse(array_slice(s252_event_pick($mine, 'ft'), -10));
    $head = '<div class="s252-contender-head">' . s252_logo($team, 84) . '<div><h2>' . esc_html($team['name']) . '</h2><p>' . ($league['url'] !== '' ? '<a href="' . esc_url($league['url']) . '">' . esc_html($league['name']) . '</a>' : esc_html($league['name'])) . ' ' . esc_html($year) . '</p>' . ($t ? s252_form_marks(array_column(array_slice($t['form'], -6), 'r')) : '') . '</div></div>';
    $p = $t ? max(1, $t['pl']) : 1;
    $num = $t ? s252_numbers(array(array('Trận', $t['pl']), array('Ghi mỗi trận', s252_number($t['gf'] / $p, 2)), array('Thủng mỗi trận', s252_number($t['ga'] / $p, 2)), array('Giữ sạch lưới', $t['clean']))) . s252_table(array('Sân', 'Thắng', 'Hoà', 'Thua'), array(array('Nhà', ...array_map('strval', $t['home'])), array('Khách', ...array_map('strval', $t['away'])))) : '';
    return array(
        'title' => $team['name'] . ' mùa ' . $year, 'lead' => '', 'desc' => 'Lịch đấu, kết quả, phong độ và số liệu của ' . $team['name'] . ' ở ' . $league['name'] . ' ' . $year . '.',
        'html' => $head . $num . s252_fb_open($mine) . '<div class="s252-two s252-two-team"><div>' . s252_section('Trận sắp tới', $next ? s252_by_day($next) : s252_gap('Chưa có lịch mới', 'Giải chưa xếp trận tiếp theo của đội.')) . '</div><div>' . s252_section('Kết quả gần nhất', $done ? s252_by_day($done, true) : '') . '</div></div>',
        'crumbs' => array_values(array_filter(array(array($league['name'], $league['url'])), fn ($c) => $c[1] !== '')), 'ttl' => 900,
    );
}

function s252_home_league(): int
{
    return (int) (S252_SITE['views']['standings']['args']['league'] ?? 0);
}

function s252_fb_zone(string $desc): array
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
