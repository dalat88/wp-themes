<?php
defined('ABSPATH') || exit;

function s265_runs(array $teams): array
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

function s265_view_records(array $args, string $tail): ?array
{
    $pick = s265_league_pick('records', $args, $tail);
    if (!$pick || isset($pick['go'])) {
        return $pick;
    }
    $season = s265_fb_league($pick[0]);
    $name = $season['league']['name'];
    $done = array_values(array_filter(s265_event_pick($season['items'], 'ft'), fn ($e) => !$e['given'] && $e['home']['score'] !== ''));
    $head = s265_league_tabs('records', $pick[0]) . '<h2 class="s265-view-name">' . esc_html($name) . ' <small>mùa ' . esc_html(s265_fb_season_name($pick[0], $season['season'])) . '</small></h2>';
    if (!$done) {
        return array('html' => $head . s265_state($season, 'Mùa này chưa có trận nào kết thúc.'), 'index' => false);
    }
    $gap = fn ($e) => abs((int) $e['home']['score'] - (int) $e['away']['score']);
    $sum = fn ($e) => (int) $e['home']['score'] + (int) $e['away']['score'];
    $wide = $many = $done;
    usort($wide, fn ($a, $b) => array($gap($b), $sum($b)) <=> array($gap($a), $sum($a)));
    usort($many, fn ($a, $b) => array($sum($b), $gap($a)) <=> array($sum($a), $gap($b)));
    $runs = s265_runs(s265_fb_teams($pick[0])['items']);
    $top = function (string $key, string $unit) use ($runs): string {
        usort($runs, fn ($a, $b) => $b[$key] <=> $a[$key]);
        $max = max(1, $runs[0][$key] ?? 1);
        return implode('', array_map(fn ($r) => s265_meter(100 * $r[$key] / $max, $r['team']['name'], $r[$key] . ' ' . $unit), array_slice($runs, 0, 5)));
    };
    $list = fn (array $set) => '<div class="s265-family-list">' . implode('', array_map('s265_ui_event', array_slice($set, 0, 5))) . '</div>';
    return array('html' => $head . '<div class="s265-records">' . s265_section('Thắng cách biệt nhất', $list($wide)) . s265_section('Nhiều bàn thắng nhất', $list($many)) . s265_section('Chuỗi thắng dài nhất', $top('win', 'trận')) . s265_section('Chuỗi bất bại dài nhất', $top('safe', 'trận')) . s265_section('Bất bại tính tới hôm nay', $top('now', 'trận')) . s265_section('Giữ sạch lưới nhiều nhất', $top('clean', 'trận')) . '</div>', 'ttl' => 1800)
        + ($pick[1] ? array('title' => 'Kỷ lục mùa giải ' . $name, 'lead' => 'Tính từ ' . count($done) . ' trận đã chốt kết quả.') : array());
}

function s265_view_teams(array $args, string $tail): ?array
{
    $pick = s265_league_pick('teams', $args, $tail);
    if (!$pick || isset($pick['go'])) {
        return $pick;
    }
    $table = s265_fb_table($pick[0]);
    $cards = '';
    foreach ($table['items'] as $group) {
        foreach ($group['rows'] as $r) {
            $cards .= '<a class="s265-club-card" href="' . esc_url($r['team']['url'] ?: home_url('/')) . '" data-find="' . esc_attr(remove_accents(mb_strtolower($r['team']['name']))) . '">' . s265_logo($r['team'], 56) . '<b>' . esc_html($r['team']['name']) . '</b><small>Hạng ' . (int) $r['rk'] . ', ' . (int) $r['pts'] . ' điểm</small></a>';
        }
    }
    $name = $table['league']['name'];
    return array(
        'html' => s265_league_tabs('teams', $pick[0]) . '<h2 class="s265-view-name">' . esc_html($name) . '</h2>' . ($cards !== '' ? '<div data-board><div class="s265-strainer"><label class="s265-strainer-find">' . s265_icon('search', 18) . '<span class="s265-sr">Tìm đội</span><input type="search" data-find-input placeholder="Tìm đội" autocomplete="off"></label></div><div class="s265-club-cards" data-group>' . $cards . '</div><p class="s265-scoreboard-none" data-none hidden>Không có đội nào khớp.</p></div>' : s265_none($table, 'Nguồn chưa có danh sách đội của giải này.')),
        'index' => $cards !== '', 'ttl' => 1800,
    ) + ($pick[1] ? array('title' => 'Các đội ' . $name, 'lead' => 'Chọn đội để xem lịch, kết quả và số liệu.') : array());
}
