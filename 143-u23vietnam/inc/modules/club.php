<?php
defined('ABSPATH') || exit;

function s293_club_leagues(): array
{
    return array_map(fn ($l) => is_array($l) ? array((int) $l[0], (int) $l[1]) : array((int) $l, 0), S293_SITE['club']['leagues']);
}

function s293_club(): array
{
    static $club = null;
    if ($club !== null) {
        return $club;
    }
    $id = (int) S293_SITE['club']['id'];
    $items = array();
    $state = array('state' => 'empty', 'at' => 0);
    $me = array('id' => $id, 'name' => S293_SITE['club']['name'], 'logo' => s293_image('teams', $id . '.png'), 'url' => '');
    $free = array_column(array_filter(s293_club_leagues(), fn ($l) => !$l[1]), 0);
    if ($free) {
        s293_seasons_ready($free);
    }
    foreach (s293_club_leagues() as [$league, $year]) {
        $season = s293_fb_league($league, $year);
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
    return $club = s293_list($items, $state) + array('team' => $me);
}

function s293_club_next(int $max = 10): array
{
    $club = s293_club();
    $items = array_merge(s293_event_pick($club['items'], 'live'), s293_event_pick($club['items'], 'ns'));
    return s293_list(array_slice($items, 0, $max), $club);
}

function s293_club_done(int $max = 10): array
{
    $club = s293_club();
    return s293_list(array_slice(array_reverse(s293_event_pick($club['items'], 'ft')), 0, $max), $club);
}

function s293_club_mark(array $e): string
{
    $us = (int) $e[$e['side']]['score'];
    $them = (int) $e[$e['side'] === 'home' ? 'away' : 'home']['score'];
    return $us > $them ? 'W' : ($us === $them ? 'D' : 'L');
}

function s293_club_sums(array $events): array
{
    $n = array('pl' => 0, 'W' => 0, 'D' => 0, 'L' => 0, 'gf' => 0, 'ga' => 0, 'clean' => 0, 'home' => array('W' => 0, 'D' => 0, 'L' => 0), 'away' => array('W' => 0, 'D' => 0, 'L' => 0));
    foreach ($events as $e) {
        $mark = s293_club_mark($e);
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

function s293_club_sheet(): array
{
    $tries = array_slice(s293_club_done(4)['items'], 0, 4);
    foreach ($tries as $e) {
        $m = s293_fb_match((int) $e['league']['id'], (int) $e['id']);
        if (!empty($m['lineups'][$e['side']]['xi'])) {
            return array('match' => $m, 'side' => $e['side'], 'event' => $e);
        }
    }
    return array();
}

function s293_club_months(array $events): string
{
    $months = array();
    foreach ($events as $e) {
        $months[s293_time('m/Y', $e['ts'])][] = $e;
    }
    $html = '';
    foreach ($months as $name => $items) {
        $html .= '<section class="s293-pool" data-group><header class="s293-pool-head">' . s293_icon('calendar', 18) . '<h2 class="s293-pool-name">Tháng ' . esc_html((string) $name) . '</h2><span class="s293-pool-count">' . count($items) . ' trận</span></header><div class="s293-pool-list">' . implode('', array_map('s293_ui_event', $items)) . '</div></section>';
    }
    return $html;
}

function s293_view_club_next(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $list = s293_club_next(60);
    return array('html' => s293_live('next', s293_stamp($list) . ($list['items'] ? s293_club_months($list['items']) : s293_state($list, 'Các giải chưa xếp trận tiếp theo của đội.'))), 'ttl' => 300);
}

function s293_view_club_done(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $list = s293_club_done(80);
    $n = s293_club_sums($list['items']);
    return array('html' => s293_stamp($list) . ($n['pl'] ? s293_numbers(array(array('Trận', $n['pl']), array('Thắng', $n['W']), array('Hoà', $n['D']), array('Thua', $n['L']), array('Ghi', $n['gf']), array('Thủng', $n['ga']))) . s293_fb_open(s293_club()['items']) . s293_club_months($list['items']) : s293_none($list, 'Đội chưa đá trận nào ở mùa này.')), 'ttl' => 600);
}

function s293_view_club_stats(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $done = s293_club_done(90);
    $html = '';
    foreach (s293_club_leagues() as [$id]) {
        $items = array_values(array_filter($done['items'], fn ($e) => (int) $e['league']['id'] === $id));
        if (!$items) {
            continue;
        }
        $n = s293_club_sums($items);
        $html .= s293_section($items[0]['league']['name'], s293_numbers(array(array('Trận', $n['pl']), array('Ghi mỗi trận', s293_number($n['gf'] / $n['pl'], 2)), array('Thủng mỗi trận', s293_number($n['ga'] / $n['pl'], 2)), array('Giữ sạch lưới', $n['clean'])))
            . s293_table(array('Sân', 'Thắng', 'Hoà', 'Thua'), array(array('Nhà', ...array_map('strval', array_values($n['home']))), array('Khách', ...array_map('strval', array_values($n['away'])))))
            . s293_form_marks(array_map('s293_club_mark', array_reverse(array_slice($items, 0, 10)))));
    }
    return array('html' => $html !== '' ? s293_stamp($done) . s293_fb_open(s293_club()['items']) . $html : s293_none($done, 'Đội chưa đá trận nào ở mùa này.'), 'index' => $html !== '', 'ttl' => 900);
}

function s293_club_clips(int $max = 12): array
{
    $word = s293_clip_word(array('id' => (int) S293_SITE['club']['id'], 'name' => S293_SITE['club']['name']));
    return s293_clips_named($word, $max);
}

function s293_view_club_clips(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $list = s293_club_clips(24);
    return array('html' => s293_video_grid($list, 'Các kênh trong nguồn chưa đăng video nào nhắc tới đội.') . '<p class="s293-notehint">Video phát từ kênh YouTube của chủ sở hữu. Trang chỉ nhúng trình phát.</p>', 'index' => (bool) $list['items'], 'ttl' => 900);
}
