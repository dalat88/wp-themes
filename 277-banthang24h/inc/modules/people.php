<?php
defined('ABSPATH') || exit;

function s246_best_day(int $max = 12, int $matches = 8): array
{
    foreach (array(0, -1, -2) as $shift) {
        $list = s246_fb_day(s246_day($shift));
        $items = s246_event_pick($list['items'], 'ft');
        $top = array_flip(S246_SITE['top_leagues']);
        usort($items, fn ($a, $b) => array(isset($top[$a['league']['id']]) ? 0 : 1, -$a['hot']) <=> array(isset($top[$b['league']['id']]) ? 0 : 1, -$b['hot']));
        $items = array_slice($items, 0, $matches);
        S246_Feed::many(array_map(fn ($e) => 'football/match/' . $e['league']['id'] . '/' . $e['id'] . '.json', $items));
        $out = array();
        foreach ($items as $e) {
            $m = s246_fb_match((int) $e['league']['id'], (int) $e['id']);
            S246_Feed::drop('football/match/' . $e['league']['id'] . '/' . $e['id'] . '.json');
            foreach ($m['event'] ? $m['players'] : array() as $p) {
                if ((float) $p['rating'] > 0 && (int) $p['mins'] > 20) {
                    $out[] = array('event' => $e, 'team' => $e[$p['side']]) + $p;
                }
            }
        }
        if ($out) {
            usort($out, fn ($a, $b) => (float) $b['rating'] <=> (float) $a['rating']);
            return s246_list(array_slice($out, 0, $max), $list) + array('day' => s246_day($shift));
        }
    }
    return s246_list(array(), $list) + array('day' => s246_day());
}

function s246_best_table(array $list): string
{
    $rows = array();
    foreach ($list['items'] as $p) {
        $face = $p['photo'] !== '' ? '<img class="s246-face" src="' . esc_url($p['photo']) . '" alt="" width="32" height="32" loading="lazy" decoding="async">' : '';
        $rows[] = array('<span class="s246-playerbox">' . $face . '<span><b>' . esc_html($p['name']) . '</b><small>' . esc_html($p['team']['name']) . '</small></span></span>', '<b>' . esc_html(s246_number($p['rating'], 1)) . '</b>', (int) $p['goals'] . '/' . (int) $p['assists'], (int) $p['shots_on'] . '/' . (int) $p['shots'], (string) (int) $p['mins'], esc_html(s246_event_score($p['event'])));
    }
    return $rows ? s246_table(array('Cầu thủ', 'Điểm', 'Bàn/kiến tạo', 'Trúng đích/sút', 'Phút', 'Tỷ số'), $rows) : '';
}

function s246_view_best(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $list = s246_best_day(30);
    return array('html' => s246_stamp($list) . ($list['items'] ? '<h2 class="s246-view-name">' . esc_html(s246_day_label($list['day'])) . '</h2>' . s246_best_table($list) . '<p class="s246-pointer">Điểm do nguồn chấm cho từng trận, thang mười. Chỉ tính cầu thủ đá hơn 20 phút ở các trận lớn trong ngày.</p>' : s246_state($list, 'Các trận vừa qua chưa có điểm cầu thủ.')), 'index' => (bool) $list['items'], 'ttl' => 900);
}

function s246_runs(array $teams): array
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

function s246_view_records(array $args, string $tail): ?array
{
    $pick = s246_league_pick('records', $args, $tail);
    if (!$pick || isset($pick['go'])) {
        return $pick;
    }
    $season = s246_fb_league($pick[0]);
    $name = $season['league']['name'];
    $done = array_values(array_filter(s246_event_pick($season['items'], 'ft'), fn ($e) => !$e['given'] && $e['home']['score'] !== ''));
    $head = s246_league_tabs('records', $pick[0]) . '<h2 class="s246-view-name">' . esc_html($name) . ' <small>mùa ' . esc_html(s246_fb_season_name($pick[0], $season['season'])) . '</small></h2>';
    if (!$done) {
        return array('html' => $head . s246_state($season, 'Mùa này chưa có trận nào kết thúc.'), 'index' => false);
    }
    $gap = fn ($e) => abs((int) $e['home']['score'] - (int) $e['away']['score']);
    $sum = fn ($e) => (int) $e['home']['score'] + (int) $e['away']['score'];
    $wide = $many = $done;
    usort($wide, fn ($a, $b) => array($gap($b), $sum($b)) <=> array($gap($a), $sum($a)));
    usort($many, fn ($a, $b) => array($sum($b), $gap($a)) <=> array($sum($a), $gap($b)));
    $runs = s246_runs(s246_fb_teams($pick[0])['items']);
    $top = function (string $key, string $unit) use ($runs): string {
        usort($runs, fn ($a, $b) => $b[$key] <=> $a[$key]);
        $max = max(1, $runs[0][$key] ?? 1);
        return implode('', array_map(fn ($r) => s246_meter(100 * $r[$key] / $max, $r['team']['name'], $r[$key] . ' ' . $unit), array_slice($runs, 0, 5)));
    };
    $list = fn (array $set) => '<div class="s246-assembly-list">' . implode('', array_map('s246_ui_event', array_slice($set, 0, 5))) . '</div>';
    return array('html' => $head . '<div class="s246-records">' . s246_section('Thắng cách biệt nhất', $list($wide)) . s246_section('Nhiều bàn thắng nhất', $list($many)) . s246_section('Chuỗi thắng dài nhất', $top('win', 'trận')) . s246_section('Chuỗi bất bại dài nhất', $top('safe', 'trận')) . s246_section('Bất bại tính tới hôm nay', $top('now', 'trận')) . s246_section('Giữ sạch lưới nhiều nhất', $top('clean', 'trận')) . '</div>', 'ttl' => 1800)
        + ($pick[1] ? array('title' => 'Kỷ lục mùa giải ' . $name, 'lead' => 'Tính từ ' . count($done) . ' trận đã chốt kết quả.') : array());
}
