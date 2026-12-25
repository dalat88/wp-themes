<?php
defined('ABSPATH') || exit;

const S197_FIRST = array('NBA Mỹ', 'NHL Mỹ', 'MLB Mỹ', 'NFL Mỹ', 'Premier League Anh', 'La Liga Tây Ban Nha', 'Serie A Ý', 'Bundesliga Đức', 'Ligue 1 Pháp', 'UEFA Champions League', 'V.League 1 Việt Nam', 'J1 League Nhật Bản', 'Euroleague', 'KHL');

const S197_FIRST_FOOTBALL = array(39 => 4, 140 => 5, 135 => 6, 78 => 7, 61 => 8, 2 => 9, 340 => 10, 98 => 11);

function s197_weight(array $e): array
{
    $name = $e['league']['name'] . ' ' . $e['league']['country'];
    $at = $e['sport'] === 'football' ? S197_FIRST_FOOTBALL[(int) $e['league']['id']] ?? 99 : 99;
    foreach ($e['sport'] === 'football' ? array() : S197_FIRST as $i => $first) {
        if (str_starts_with($name, $first)) {
            $at = $i;
            break;
        }
    }
    return array($e['state'] === 'live' ? 0 : 1, $at, $e['ts']);
}

function s197_hue(array $e): string
{
    return ' s197-hue-' . sanitize_html_class((string) $e['sport']);
}

function s197_swim(array $e): string
{
    $a = (float) $e['home']['score'];
    $b = (float) $e['away']['score'];
    $max = max($a, $b, 1);
    $lane = fn (array $t, float $n) => '<span class="s197-swim' . ($t['win'] ? ' s197-swim-won' : '') . '"><svg width="100%" height="100%" aria-hidden="true"><rect width="' . ($t['score'] === '' ? 0 : round(100 * $n / $max)) . '%" height="100%"/></svg><em>' . ($t['logo'] !== '' ? s197_logo($t, 18) : '') . esc_html($t['name']) . '</em><b>' . esc_html((string) $t['score']) . '</b></span>';
    return $lane($e['home'], $a) . $lane($e['away'], $b);
}

function s197_ui_event(array $e): string
{
    $state = array('ns' => 'Chưa đấu', 'ft' => 'Kết thúc')[$e['state']] ?? $e['label'];
    return s197_event_open($e, 's197-heatrow' . s197_hue($e)) . '<span class="s197-heatrow-top"><time>' . esc_html(s197_event_hour($e)) . '</time><small>' . esc_html(s197_time('d/m', $e['ts'])) . '</small><i>' . esc_html($state) . '</i></span>' . s197_swim($e) . s197_event_close($e);
}

function s197_dive(array $e): string
{
    return s197_event_open($e, 's197-dive') . '<span class="s197-dive-top"><time>' . esc_html(s197_event_hour($e)) . '</time>' . ($e['state'] === 'live' ? '<i>' . esc_html($e['label']) . '</i>' : '') . '<small>' . esc_html(trim($e['league']['country'] . ', ' . $e['league']['name'], ', ')) . '</small></span>' . s197_swim($e) . s197_event_close($e);
}

function s197_ui_post(array $p): string
{
    return '<article class="s197-pass"><a href="' . esc_url($p['url']) . '"><span class="s197-pass-day"><b>' . esc_html(s197_time('d', $p['ts'])) . '</b><small>tháng ' . esc_html(s197_time('n', $p['ts'])) . '</small></span><span class="s197-pass-main"><small>' . esc_html($p['cat']) . '</small><strong>' . esc_html($p['title']) . '</strong></span></a></article>';
}

function s197_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s197-document-head">' . s197_crumbs() . '<h1 class="s197-document-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s197-document-lead">' . esc_html($lead) . '</p>' : '') . $side . '</header>';
}

function s197_pool(array $events, int $slots = 6): string
{
    $now = time();
    $start = $now - ($now + 7 * HOUR_IN_SECONDS) % (2 * HOUR_IN_SECONDS) - 2 * HOUR_IN_SECONDS;
    $lanes = array();
    foreach ($events as $e) {
        $i = intdiv($e['ts'] - $start, 2 * HOUR_IN_SECONDS);
        if ($e['ts'] >= $start && $i < $slots) {
            $lanes[$e['sport']][$i][] = $e;
        }
    }
    uasort($lanes, fn ($a, $b) => array_sum(array_map('count', $b)) <=> array_sum(array_map('count', $a)));
    $head = '';
    for ($i = 0; $i < $slots; $i++) {
        $at = $start + $i * 2 * HOUR_IN_SECONDS;
        $head .= '<li' . ($i === 1 ? ' class="s197-hour-now"' : '') . '><b>' . esc_html(s197_time('H:i', $at)) . '</b>' . ($i === 1 ? ' <span>khung hiện tại</span>' : (s197_time('H', $at) < 2 && $i ? ' <span>ngày ' . esc_html(s197_time('d/m', $at)) . '</span>' : '')) . '</li>';
    }
    $html = '';
    foreach (array_slice($lanes, 0, 7, true) as $sport => $cells) {
        $row = '';
        for ($i = 0; $i < $slots; $i++) {
            $list = $cells[$i] ?? array();
            usort($list, fn ($a, $b) => s197_weight($a) <=> s197_weight($b));
            $more = count($list) - 2;
            $row .= '<li>' . ($list ? implode('', array_map('s197_dive', array_slice($list, 0, 2))) . ($more > 0 ? '<small class="s197-others">thêm ' . $more . ' trận</small>' : '') : '<span class="s197-calm">không có trận</span>') . '</li>';
        }
        $html .= '<section class="s197-track s197-hue-' . esc_attr($sport) . '"><h2><span>' . esc_html(S197_SPORTS[$sport][0]) . '</span><small>' . array_sum(array_map('count', $cells)) . ' trận trong khung này</small></h2><ol class="s197-track-hours">' . $row . '</ol></section>';
    }
    return $html === '' ? '' : '<div class="s197-pool" tabindex="0" role="region" aria-label="Lịch theo môn và khung giờ"><ol class="s197-hours" aria-label="Khung giờ">' . $head . '</ol>' . $html . '</div>';
}

function s197_tide(array $events): string
{
    $hours = array_fill(0, 24, array());
    foreach ($events as $e) {
        $h = (int) s197_time('G', $e['ts']);
        $hours[$h][$e['sport']] = ($hours[$h][$e['sport']] ?? 0) + 1;
    }
    $max = max(1, max(array_map('array_sum', $hours)));
    $html = '';
    foreach ($hours as $h => $set) {
        arsort($set);
        $y = 100;
        $bars = '';
        foreach ($set as $sport => $n) {
            $tall = 100 * $n / $max;
            $y -= $tall;
            $bars .= '<rect class="s197-hue-' . esc_attr($sport) . '" x="0" y="' . round($y, 2) . '" width="10" height="' . round($tall, 2) . '"/>';
        }
        $html .= '<li' . ($h === (int) s197_time('G') ? ' class="s197-tide-now"' : '') . '><b>' . (array_sum($set) ?: '') . '</b><svg viewBox="0 0 10 100" preserveAspectRatio="none" aria-hidden="true">' . $bars . '</svg><small>' . $h . 'h</small></li>';
    }
    return '<ol class="s197-tide">' . $html . '</ol>';
}

function s197_tide_key(array $events): string
{
    $n = array_count_values(array_column($events, 'sport'));
    arsort($n);
    $html = '';
    foreach ($n as $sport => $k) {
        $html .= '<li class="s197-hue-' . esc_attr($sport) . '">' . esc_html(S197_SPORTS[$sport][0]) . ' <b>' . $k . '</b></li>';
    }
    return '<ul class="s197-tide-key">' . $html . '</ul>';
}

function s197_sport_league_table(array $events): string
{
    $sets = array();
    foreach (s197_sp_leagues($events) as $l) {
        $sets[$l['sport']][] = $l;
    }
    uasort($sets, fn ($a, $b) => count($b) <=> count($a));
    $html = '';
    foreach ($sets as $sport => $leagues) {
        [$name, $unit] = S197_SPORTS[$sport];
        $rows = array();
        foreach ($leagues as $l) {
            $d = $l['done'];
            $rows[] = array('<span class="s197-ratecell-name"><b>' . esc_html($l['league']['name']) . '</b><small>' . esc_html($l['league']['country']) . '</small></span>', (string) $l['games'], (string) $d, $d ? s197_number($l['points'] / $d, 1) : '–', $d ? s197_number($l['margin'] / $d, 1) : '–', $d ? round(100 * $l['home'] / $d) . '%' : '–');
        }
        $html .= '<details class="s197-depth s197-hue-' . esc_attr($sport) . '"' . ($html === '' ? ' open' : '') . '><summary>' . esc_html($name) . ' <small>' . count($leagues) . ' giải</small></summary>' . s197_table(array('Giải', 'Trận', 'Đã xong', 'Tổng ' . $unit . ' mỗi trận', 'Cách biệt', 'Chủ nhà thắng'), $rows) . '</details>';
    }
    return $html;
}

function s197_sport_box(string $key, string $name, array $items, bool $open): string
{
    return '<details class="s197-sport" data-sport="' . esc_attr($key) . '"' . ($open ? ' open' : '') . '><summary><h2 class="s197-sport-name">' . esc_html($name) . '</h2><span>' . count($items) . ' trận</span>' . s197_icon('down', 20) . '</summary><div class="s197-sport-in">' . s197_groups($items) . '</div></details>';
}

function s197_sport_groups(array $events): string
{
    $html = '';
    foreach (S197_SITE['sports'] as $sport) {
        $items = array_values(array_filter($events, fn ($e) => $e['sport'] === $sport));
        $html .= $items ? s197_sport_box($sport, S197_SPORTS[$sport][0], $items, $html === '') : '';
    }
    return $html;
}

function s197_game_groups(array $events): string
{
    $html = '';
    foreach (array_count_values(array_column($events, 'game')) as $game => $n) {
        $html .= s197_sport_box((string) $game, S197_GAMES[$game][2] ?? 'Game khác', array_values(array_filter($events, fn ($e) => $e['game'] === $game)), $html === '');
    }
    return $html;
}
