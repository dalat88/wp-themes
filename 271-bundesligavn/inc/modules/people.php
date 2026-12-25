<?php
defined('ABSPATH') || exit;

function s266_runs(array $teams): array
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

function s266_view_records(array $args, string $tail): ?array
{
    $pick = s266_league_pick('records', $args, $tail);
    if (!$pick || isset($pick['go'])) {
        return $pick;
    }
    $season = s266_fb_league($pick[0]);
    $name = $season['league']['name'];
    $done = array_values(array_filter(s266_event_pick($season['items'], 'ft'), fn ($e) => !$e['given'] && $e['home']['score'] !== ''));
    $head = s266_league_tabs('records', $pick[0]) . '<h2 class="s266-view-name">' . esc_html($name) . ' <small>mùa ' . esc_html(s266_fb_season_name($pick[0], $season['season'])) . '</small></h2>';
    if (!$done) {
        return array('html' => $head . s266_state($season, 'Mùa này chưa có trận nào kết thúc.'), 'index' => false);
    }
    $gap = fn ($e) => abs((int) $e['home']['score'] - (int) $e['away']['score']);
    $sum = fn ($e) => (int) $e['home']['score'] + (int) $e['away']['score'];
    $wide = $many = $done;
    usort($wide, fn ($a, $b) => array($gap($b), $sum($b)) <=> array($gap($a), $sum($a)));
    usort($many, fn ($a, $b) => array($sum($b), $gap($a)) <=> array($sum($a), $gap($b)));
    $runs = s266_runs(s266_fb_teams($pick[0])['items']);
    $top = function (string $key, string $unit) use ($runs): string {
        usort($runs, fn ($a, $b) => $b[$key] <=> $a[$key]);
        $max = max(1, $runs[0][$key] ?? 1);
        return implode('', array_map(fn ($r) => s266_meter(100 * $r[$key] / $max, $r['team']['name'], $r[$key] . ' ' . $unit), array_slice($runs, 0, 5)));
    };
    $list = fn (array $set) => '<div class="s266-assembly-list">' . implode('', array_map('s266_ui_event', array_slice($set, 0, 5))) . '</div>';
    return array('html' => $head . '<div class="s266-records">' . s266_section('Thắng cách biệt nhất', $list($wide)) . s266_section('Nhiều bàn thắng nhất', $list($many)) . s266_section('Chuỗi thắng dài nhất', $top('win', 'trận')) . s266_section('Chuỗi bất bại dài nhất', $top('safe', 'trận')) . s266_section('Bất bại tính tới hôm nay', $top('now', 'trận')) . s266_section('Giữ sạch lưới nhiều nhất', $top('clean', 'trận')) . '</div>', 'ttl' => 1800)
        + ($pick[1] ? array('title' => 'Kỷ lục mùa giải ' . $name, 'lead' => 'Tính từ ' . count($done) . ' trận đã chốt kết quả.') : array());
}

function s266_view_teams(array $args, string $tail): ?array
{
    $pick = s266_league_pick('teams', $args, $tail);
    if (!$pick || isset($pick['go'])) {
        return $pick;
    }
    $table = s266_fb_table($pick[0]);
    $cards = '';
    foreach ($table['items'] as $group) {
        foreach ($group['rows'] as $r) {
            $cards .= '<a class="s266-club-card" href="' . esc_url($r['team']['url'] ?: home_url('/')) . '" data-find="' . esc_attr(remove_accents(mb_strtolower($r['team']['name']))) . '">' . s266_logo($r['team'], 56) . '<b>' . esc_html($r['team']['name']) . '</b><small>Hạng ' . (int) $r['rk'] . ', ' . (int) $r['pts'] . ' điểm</small></a>';
        }
    }
    $name = $table['league']['name'];
    return array(
        'html' => s266_league_tabs('teams', $pick[0]) . '<h2 class="s266-view-name">' . esc_html($name) . '</h2>' . ($cards !== '' ? '<div data-board><div class="s266-strainer"><label class="s266-strainer-find">' . s266_icon('search', 18) . '<span class="s266-sr">Tìm đội</span><input type="search" data-find-input placeholder="Tìm đội" autocomplete="off"></label></div><div class="s266-club-cards" data-group>' . $cards . '</div><p class="s266-matchboard-none" data-none hidden>Không có đội nào khớp.</p></div>' : s266_none($table, 'Nguồn chưa có danh sách đội của giải này.')),
        'index' => $cards !== '', 'ttl' => 1800,
    ) + ($pick[1] ? array('title' => 'Các đội ' . $name, 'lead' => 'Chọn đội để xem lịch, kết quả và số liệu.') : array());
}
