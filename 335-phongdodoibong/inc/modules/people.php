<?php
defined('ABSPATH') || exit;

function s289_runs(array $teams): array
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

function s289_view_records(array $args, string $tail): ?array
{
    $pick = s289_league_pick('records', $args, $tail);
    if (!$pick || isset($pick['go'])) {
        return $pick;
    }
    $season = s289_fb_league($pick[0]);
    $name = $season['league']['name'];
    $done = array_values(array_filter(s289_event_pick($season['items'], 'ft'), fn ($e) => !$e['given'] && $e['home']['score'] !== ''));
    $head = s289_league_tabs('records', $pick[0]) . '<h2 class="s289-view-name">' . esc_html($name) . ' <small>mùa ' . esc_html(s289_fb_season_name($pick[0], $season['season'])) . '</small></h2>';
    if (!$done) {
        return array('html' => $head . s289_state($season, 'Mùa này chưa có trận nào kết thúc.'), 'index' => false);
    }
    $gap = fn ($e) => abs((int) $e['home']['score'] - (int) $e['away']['score']);
    $sum = fn ($e) => (int) $e['home']['score'] + (int) $e['away']['score'];
    $wide = $many = $done;
    usort($wide, fn ($a, $b) => array($gap($b), $sum($b)) <=> array($gap($a), $sum($a)));
    usort($many, fn ($a, $b) => array($sum($b), $gap($a)) <=> array($sum($a), $gap($b)));
    $runs = s289_runs(s289_fb_teams($pick[0])['items']);
    $top = function (string $key, string $unit) use ($runs): string {
        usort($runs, fn ($a, $b) => $b[$key] <=> $a[$key]);
        $max = max(1, $runs[0][$key] ?? 1);
        return implode('', array_map(fn ($r) => s289_meter(100 * $r[$key] / $max, $r['team']['name'], $r[$key] . ' ' . $unit), array_slice($runs, 0, 5)));
    };
    $list = fn (array $set) => '<div class="s289-family-list">' . implode('', array_map('s289_ui_event', array_slice($set, 0, 5))) . '</div>';
    return array('html' => $head . '<div class="s289-records">' . s289_section('Thắng cách biệt nhất', $list($wide)) . s289_section('Nhiều bàn thắng nhất', $list($many)) . s289_section('Chuỗi thắng dài nhất', $top('win', 'trận')) . s289_section('Chuỗi bất bại dài nhất', $top('safe', 'trận')) . s289_section('Bất bại tính tới hôm nay', $top('now', 'trận')) . s289_section('Giữ sạch lưới nhiều nhất', $top('clean', 'trận')) . '</div>', 'ttl' => 1800)
        + ($pick[1] ? array('title' => 'Kỷ lục mùa giải ' . $name, 'lead' => 'Tính từ ' . count($done) . ' trận đã chốt kết quả.') : array());
}
