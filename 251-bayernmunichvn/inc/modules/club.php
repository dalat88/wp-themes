<?php
defined('ABSPATH') || exit;

function s278_club_leagues(): array
{
    return array_map(fn ($l) => is_array($l) ? array((int) $l[0], (int) $l[1]) : array((int) $l, 0), S278_SITE['club']['leagues']);
}

function s278_club(): array
{
    static $club = null;
    if ($club !== null) {
        return $club;
    }
    $id = (int) S278_SITE['club']['id'];
    $items = array();
    $state = array('state' => 'empty', 'at' => 0);
    $me = array('id' => $id, 'name' => S278_SITE['club']['name'], 'logo' => s278_image('teams', $id . '.png'), 'url' => '');
    $free = array_column(array_filter(s278_club_leagues(), fn ($l) => !$l[1]), 0);
    if ($free) {
        s278_seasons_ready($free);
    }
    foreach (s278_club_leagues() as [$league, $year]) {
        $season = s278_fb_league($league, $year);
        $state = $season['state'] === 'ok' || $state['state'] === 'empty' ? $season : $state;
        foreach ($season['items'] as $e) {
            $side = $e['home']['id'] === $id ? 'home' : ($e['away']['id'] === $id ? 'away' : '');
            if ($side !== '') {
                $items[$e['id']] = array('side' => $side) + $e;
                $me['url'] = $me['url'] ?: $e[$side]['url'];
            }
        }
    }
    usort($items, fn ($a, $b) => $a['ts'] <=> $b['ts']);
    return $club = s278_list($items, $state) + array('team' => $me);
}

function s278_club_next(int $max = 10): array
{
    $club = s278_club();
    $items = array_merge(s278_event_pick($club['items'], 'live'), s278_event_pick($club['items'], 'ns'));
    return s278_list(array_slice($items, 0, $max), $club);
}

function s278_club_done(int $max = 10): array
{
    $club = s278_club();
    return s278_list(array_slice(array_reverse(s278_event_pick($club['items'], 'ft')), 0, $max), $club);
}

function s278_club_mark(array $e): string
{
    $us = (int) $e[$e['side']]['score'];
    $them = (int) $e[$e['side'] === 'home' ? 'away' : 'home']['score'];
    return $us > $them ? 'W' : ($us === $them ? 'D' : 'L');
}

function s278_club_sums(array $events): array
{
    $n = array('pl' => 0, 'W' => 0, 'D' => 0, 'L' => 0, 'gf' => 0, 'ga' => 0, 'clean' => 0, 'home' => array('W' => 0, 'D' => 0, 'L' => 0), 'away' => array('W' => 0, 'D' => 0, 'L' => 0));
    foreach ($events as $e) {
        $mark = s278_club_mark($e);
        $them = (int) $e[$e['side'] === 'home' ? 'away' : 'home']['score'];
        $n['pl']++;
        $n[$mark]++;
        $n[$e['side']][$mark]++;
        $n['gf'] += (int) $e[$e['side']]['score'];
        $n['ga'] += $them;
        $n['clean'] += $them === 0 ? 1 : 0;
    }
    return $n;
}

function s278_club_rank(): array
{
    $table = s278_fb_table(...s278_club_leagues()[0]);
    foreach ($table['items'] as $group) {
        foreach ($group['rows'] as $i => $row) {
            if ($row['team']['id'] === (int) S278_SITE['club']['id']) {
                return array('row' => $row, 'near' => array('rows' => array_slice($group['rows'], max(0, min($i - 2, count($group['rows']) - 5)), 5)) + $group, 'table' => $table);
            }
        }
    }
    return array('row' => null, 'near' => null, 'table' => $table);
}

function s278_club_sheet(): array
{
    $tries = array_slice(s278_club_done(4)['items'], 0, 4);
    foreach ($tries as $e) {
        $m = s278_fb_match((int) $e['league']['id'], (int) $e['id']);
        if (!empty($m['lineups'][$e['side']]['xi'])) {
            return array('match' => $m, 'side' => $e['side'], 'event' => $e);
        }
    }
    return array();
}

function s278_view_club_next(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $list = s278_club_next(60);
    return array('html' => s278_live('next', s278_stamp($list) . ($list['items'] ? s278_club_months($list['items']) : s278_state($list, 'Các giải chưa xếp trận tiếp theo của đội.'))), 'ttl' => 300);
}

function s278_view_club_done(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $list = s278_club_done(80);
    $n = s278_club_sums($list['items']);
    return array('html' => s278_stamp($list) . ($n['pl'] ? s278_numbers(array(array('Trận', $n['pl']), array('Thắng', $n['W']), array('Hoà', $n['D']), array('Thua', $n['L']), array('Ghi', $n['gf']), array('Thủng', $n['ga']))) . s278_fb_open(s278_club()['items']) . s278_club_months($list['items']) : s278_none($list, 'Đội chưa đá trận nào ở mùa này.')), 'ttl' => 600);
}

function s278_view_club_table(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $html = '';
    foreach (s278_club_leagues() as [$id, $year]) {
        $table = s278_fb_table($id, $year);
        $mine = array_filter($table['items'], fn ($g) => in_array((int) S278_SITE['club']['id'], array_map(fn ($r) => $r['team']['id'], $g['rows']), true));
        $table['items'] = $mine ? $table['items'] : array();
        $html .= $table['items'] ? s278_section($table['league']['name'] . ' ' . s278_fb_season_name($id, $table['season']), s278_rank_all($table)) : '';
    }
    return array('html' => $html !== '' ? $html : s278_state(s278_fb_table(...s278_club_leagues()[0]), 'Nguồn chưa có bảng xếp hạng của mùa này.'), 'index' => $html !== '', 'ttl' => 900);
}

function s278_view_club_squad(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $sheet = s278_club_sheet();
    if (!$sheet) {
        return array('html' => s278_gap('Chưa có danh sách ra sân', 'Nguồn chưa gửi đội hình của các trận gần đây. Danh sách sẽ hiện sau trận tới.'), 'index' => false, 'ttl' => 600);
    }
    $m = $sheet['match'];
    $m['lineups'] = array($sheet['side'] => $m['lineups'][$sheet['side']]);
    $m['players'] = array_values(array_filter($m['players'], fn ($p) => $p['side'] === $sheet['side']));
    return array('html' => '<p class="s278-clue">Danh sách lấy từ trận gần nhất có đội hình.</p>' . s278_ui_event($sheet['event']) . s278_section('Đội hình ra sân', s278_match_lineups($m)) . s278_section('Điểm từng cầu thủ', s278_match_players($m, 20)), 'ttl' => 900);
}

function s278_view_club_stats(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $done = s278_club_done(90);
    $html = '';
    foreach (s278_club_leagues() as [$id]) {
        $items = array_values(array_filter($done['items'], fn ($e) => (int) $e['league']['id'] === $id));
        if (!$items) {
            continue;
        }
        $n = s278_club_sums($items);
        $html .= s278_section($items[0]['league']['name'], s278_numbers(array(array('Trận', $n['pl']), array('Ghi mỗi trận', s278_number($n['gf'] / $n['pl'], 2)), array('Thủng mỗi trận', s278_number($n['ga'] / $n['pl'], 2)), array('Giữ sạch lưới', $n['clean'])))
            . s278_table(array('Sân', 'Thắng', 'Hoà', 'Thua'), array(array('Nhà', ...array_map('strval', array_values($n['home']))), array('Khách', ...array_map('strval', array_values($n['away'])))))
            . s278_form_marks(array_map('s278_club_mark', array_reverse(array_slice($items, 0, 10)))));
    }
    return array('html' => $html !== '' ? s278_stamp($done) . s278_fb_open(s278_club()['items']) . $html : s278_none($done, 'Đội chưa đá trận nào ở mùa này.'), 'index' => $html !== '', 'ttl' => 900);
}

function s278_club_scorers(): array
{
    $list = s278_fb_scorers(s278_club_leagues()[0][0]);
    $mine = array_values(array_filter($list['items'], fn ($p) => $p['club']['id'] === (int) S278_SITE['club']['id']));
    return array('items' => $mine, 'all' => $list['items']) + $list;
}

function s278_club_clips(int $max = 12): array
{
    $word = s278_clip_word(array('id' => (int) S278_SITE['club']['id'], 'name' => S278_SITE['club']['name']));
    return s278_clips_named($word, $max);
}

function s278_view_club_clips(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $list = s278_club_clips(24);
    return array('html' => s278_video_grid($list, 'Các kênh trong nguồn chưa đăng video nào nhắc tới đội.') . '<p class="s278-clue">Video phát từ kênh YouTube của chủ sở hữu. Trang chỉ nhúng trình phát.</p>', 'index' => (bool) $list['items'], 'ttl' => 900);
}
