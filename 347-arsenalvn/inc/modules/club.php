<?php
defined('ABSPATH') || exit;

function s273_club_leagues(): array
{
    return array_map(fn ($l) => is_array($l) ? array((int) $l[0], (int) $l[1]) : array((int) $l, 0), S273_SITE['club']['leagues']);
}

function s273_club(): array
{
    static $club = null;
    if ($club !== null) {
        return $club;
    }
    $id = (int) S273_SITE['club']['id'];
    $items = array();
    $state = array('state' => 'empty', 'at' => 0);
    $me = array('id' => $id, 'name' => S273_SITE['club']['name'], 'logo' => s273_image('teams', $id . '.png'), 'url' => '');
    $free = array_column(array_filter(s273_club_leagues(), fn ($l) => !$l[1]), 0);
    if ($free) {
        s273_seasons_ready($free);
    }
    foreach (s273_club_leagues() as [$league, $year]) {
        $season = s273_fb_league($league, $year);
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
    return $club = s273_list($items, $state) + array('team' => $me);
}

function s273_club_next(int $max = 10): array
{
    $club = s273_club();
    $items = array_merge(s273_event_pick($club['items'], 'live'), s273_event_pick($club['items'], 'ns'));
    return s273_list(array_slice($items, 0, $max), $club);
}

function s273_club_done(int $max = 10): array
{
    $club = s273_club();
    return s273_list(array_slice(array_reverse(s273_event_pick($club['items'], 'ft')), 0, $max), $club);
}

function s273_club_mark(array $e): string
{
    $us = (int) $e[$e['side']]['score'];
    $them = (int) $e[$e['side'] === 'home' ? 'away' : 'home']['score'];
    return $us > $them ? 'W' : ($us === $them ? 'D' : 'L');
}

function s273_club_sums(array $events): array
{
    $n = array('pl' => 0, 'W' => 0, 'D' => 0, 'L' => 0, 'gf' => 0, 'ga' => 0, 'clean' => 0, 'home' => array('W' => 0, 'D' => 0, 'L' => 0), 'away' => array('W' => 0, 'D' => 0, 'L' => 0));
    foreach ($events as $e) {
        $mark = s273_club_mark($e);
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

function s273_club_rank(): array
{
    $table = s273_fb_table(...s273_club_leagues()[0]);
    foreach ($table['items'] as $group) {
        foreach ($group['rows'] as $i => $row) {
            if ($row['team']['id'] === (int) S273_SITE['club']['id']) {
                return array('row' => $row, 'near' => array('rows' => array_slice($group['rows'], max(0, min($i - 2, count($group['rows']) - 5)), 5)) + $group, 'table' => $table);
            }
        }
    }
    return array('row' => null, 'near' => null, 'table' => $table);
}

function s273_club_sheet(): array
{
    $tries = array_slice(s273_club_done(4)['items'], 0, 4);
    foreach ($tries as $e) {
        $m = s273_fb_match((int) $e['league']['id'], (int) $e['id']);
        if (!empty($m['lineups'][$e['side']]['xi'])) {
            return array('match' => $m, 'side' => $e['side'], 'event' => $e);
        }
    }
    return array();
}

function s273_view_club_next(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $list = s273_club_next(60);
    return array('html' => s273_live('next', s273_stamp($list) . ($list['items'] ? s273_club_months($list['items']) : s273_state($list, 'Các giải chưa xếp trận tiếp theo của đội.'))), 'ttl' => 300);
}

function s273_view_club_done(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $list = s273_club_done(80);
    $n = s273_club_sums($list['items']);
    return array('html' => s273_stamp($list) . ($n['pl'] ? s273_numbers(array(array('Trận', $n['pl']), array('Thắng', $n['W']), array('Hoà', $n['D']), array('Thua', $n['L']), array('Ghi', $n['gf']), array('Thủng', $n['ga']))) . s273_fb_open(s273_club()['items']) . s273_club_months($list['items']) : s273_none($list, 'Đội chưa đá trận nào ở mùa này.')), 'ttl' => 600);
}

function s273_view_club_table(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $html = '';
    foreach (s273_club_leagues() as [$id, $year]) {
        $table = s273_fb_table($id, $year);
        $mine = array_filter($table['items'], fn ($g) => in_array((int) S273_SITE['club']['id'], array_map(fn ($r) => $r['team']['id'], $g['rows']), true));
        $table['items'] = $mine ? $table['items'] : array();
        $html .= $table['items'] ? s273_section($table['league']['name'] . ' ' . s273_fb_season_name($id, $table['season']), s273_rank_all($table)) : '';
    }
    return array('html' => $html !== '' ? $html : s273_state(s273_fb_table(...s273_club_leagues()[0]), 'Nguồn chưa có bảng xếp hạng của mùa này.'), 'index' => $html !== '', 'ttl' => 900);
}

function s273_view_club_squad(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $sheet = s273_club_sheet();
    if (!$sheet) {
        return array('html' => s273_gap('Chưa có danh sách ra sân', 'Nguồn chưa gửi đội hình của các trận gần đây. Danh sách sẽ hiện sau trận tới.'), 'index' => false, 'ttl' => 600);
    }
    $m = $sheet['match'];
    $m['lineups'] = array($sheet['side'] => $m['lineups'][$sheet['side']]);
    $m['players'] = array_values(array_filter($m['players'], fn ($p) => $p['side'] === $sheet['side']));
    return array('html' => '<p class="s273-guideline">Danh sách lấy từ trận gần nhất có đội hình.</p>' . s273_ui_event($sheet['event']) . s273_section('Đội hình ra sân', s273_match_lineups($m)) . s273_section('Điểm từng cầu thủ', s273_match_players($m, 20)), 'ttl' => 900);
}

function s273_view_club_stats(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $done = s273_club_done(90);
    $html = '';
    foreach (s273_club_leagues() as [$id]) {
        $items = array_values(array_filter($done['items'], fn ($e) => (int) $e['league']['id'] === $id));
        if (!$items) {
            continue;
        }
        $n = s273_club_sums($items);
        $html .= s273_section($items[0]['league']['name'], s273_numbers(array(array('Trận', $n['pl']), array('Ghi mỗi trận', s273_number($n['gf'] / $n['pl'], 2)), array('Thủng mỗi trận', s273_number($n['ga'] / $n['pl'], 2)), array('Giữ sạch lưới', $n['clean'])))
            . s273_table(array('Sân', 'Thắng', 'Hoà', 'Thua'), array(array('Nhà', ...array_map('strval', array_values($n['home']))), array('Khách', ...array_map('strval', array_values($n['away'])))))
            . s273_form_marks(array_map('s273_club_mark', array_reverse(array_slice($items, 0, 10)))));
    }
    return array('html' => $html !== '' ? s273_stamp($done) . s273_fb_open(s273_club()['items']) . $html : s273_none($done, 'Đội chưa đá trận nào ở mùa này.'), 'index' => $html !== '', 'ttl' => 900);
}

function s273_club_scorers(): array
{
    $list = s273_fb_scorers(s273_club_leagues()[0][0]);
    $mine = array_values(array_filter($list['items'], fn ($p) => $p['club']['id'] === (int) S273_SITE['club']['id']));
    return array('items' => $mine, 'all' => $list['items']) + $list;
}

function s273_club_clips(int $max = 12): array
{
    $word = s273_clip_word(array('id' => (int) S273_SITE['club']['id'], 'name' => S273_SITE['club']['name']));
    return s273_clips_named($word, $max);
}

function s273_view_club_clips(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $list = s273_club_clips(24);
    return array('html' => s273_video_grid($list, 'Các kênh trong nguồn chưa đăng video nào nhắc tới đội.') . '<p class="s273-guideline">Video phát từ kênh YouTube của chủ sở hữu. Trang chỉ nhúng trình phát.</p>', 'index' => (bool) $list['items'], 'ttl' => 900);
}
