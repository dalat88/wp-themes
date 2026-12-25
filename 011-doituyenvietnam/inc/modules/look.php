<?php
defined('ABSPATH') || exit;

function s292_gem(int $size): string
{
    $tone = array('#ffe94f', '#f2bd0c', '#ffde17', '#d99a06', '#fff08a', '#ecae08', '#ffe02e', '#c98a04', '#ffd400', '#e0a306');
    $html = '';
    $spot = fn (int $i) => array(round(100 + ($i % 2 ? 36.3 : 95) * sin(deg2rad(36 * $i)), 1), round(104 - ($i % 2 ? 36.3 : 95) * cos(deg2rad(36 * $i)), 1));
    for ($i = 0; $i < 10; $i++) {
        $html .= '<path fill="' . $tone[$i] . '" d="M100 104L' . implode(' ', $spot($i)) . 'L' . implode(' ', $spot(($i + 1) % 10)) . 'Z"/>';
    }
    return '<svg class="s292-gem" width="' . $size . '" height="' . $size . '" viewBox="0 0 200 200" aria-hidden="true">' . $html . '</svg>';
}

function s292_rival(array $e): array
{
    return $e[$e['side'] === 'home' ? 'away' : 'home'];
}

function s292_kept(array $e): array
{
    $e['url'] = $e['ts'] < s292_day_ts('2026-07-06') ? '' : $e['url'];
    return $e;
}

function s292_days_left(int $ts): int
{
    return (int) round((s292_day_ts(s292_time('Y-m-d', $ts)) - s292_day_ts(s292_day())) / DAY_IN_SECONDS);
}

function s292_ui_event(array $e): string
{
    $e = s292_kept($e);
    $side = fn (array $t, string $at) => '<span class="s292-tie-team s292-tie-' . $at . ($t['win'] ? ' s292-tie-won' : '') . '">' . s292_logo($t, 28) . '<span>' . esc_html($t['name']) . '</span></span>';
    $open = $e['home']['score'] === '';
    return s292_event_open($e, 's292-tie') . '<time class="s292-tie-day" datetime="' . esc_attr(s292_time('c', $e['ts'])) . '"><b>' . s292_time($e['ts'] < time() - 300 * DAY_IN_SECONDS ? 'd/m/y' : 'd/m', $e['ts']) . '</b>' . esc_html(s292_weekday(s292_time('Y-m-d', $e['ts']), true) . ' ' . s292_time('H:i', $e['ts'])) . '</time>' . $side($e['home'], 'home') . '<span class="s292-tie-plate"><b>' . esc_html($open ? 'gặp' : s292_event_score($e, '-')) . '</b></span>' . $side($e['away'], 'away') . '<small class="s292-tie-note"><span>' . esc_html($e['league']['name']) . '</span>' . esc_html($e['state'] === 'ns' ? $e['round'] : $e['label']) . '</small>' . s292_event_close($e);
}

function s292_ui_post(array $p): string
{
    return '<article class="s292-read">' . s292_gem(26) . '<div><h3><a href="' . esc_url($p['url']) . '">' . esc_html($p['title']) . '</a></h3><p><time datetime="' . esc_attr(s292_time('c', $p['ts'])) . '">' . s292_time('d/m/Y', $p['ts']) . '</time> ' . esc_html($p['cat']) . '</p></div></article>';
}

function s292_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s292-sheetpage-head"><div class="s292-sheetpage-cut" aria-hidden="true">' . s292_gem(150) . '</div>' . s292_crumbs() . '<h1 class="s292-sheetpage-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s292-sheetpage-lead">' . esc_html($lead) . '</p>' : '') . $side . '</header>';
}

function s292_thread(array $events): string
{
    $html = '';
    $line = '';
    $cup = 0;
    $next = false;
    foreach ($events as $i => $e) {
        $e = s292_kept($e);
        $them = s292_rival($e);
        $done = $e['state'] === 'ft' && $e['home']['score'] !== '';
        $gap = $done ? (int) $e[$e['side']]['score'] - (int) $them['score'] : 0;
        $step = $done ? ($gap > 2 ? 0 : ($gap > -2 ? 3 - $gap : 5)) : 3;
        $line .= ($i ? 'L' : 'M') . ($i * 100 + 50) . ' ' . (10 + 16 * $step);
        $kind = $done ? strtolower(s292_club_mark($e)) : 'n';
        $here = !$done && !$next;
        $next = $next || !$done;
        $word = array('w' => 'Thắng', 'd' => 'Hoà', 'l' => 'Thua', 'n' => 'Sắp đá')[$kind];
        $html .= '<li class="s292-knot s292-knot-' . $kind . '"' . ($here ? ' aria-current="true"' : '') . '>' . ($e['league']['id'] !== $cup ? '<em>' . esc_html($e['league']['name']) . '</em>' : '') . '<span class="s292-knot-rise s292-rise-' . $step . '">' . ($kind === 'w' ? s292_gem(34) : '<i></i>') . '</span>' . s292_event_open($e, 's292-knot-body') . '<b>' . esc_html($done ? $e[$e['side']]['score'] . '-' . $them['score'] : s292_time('H:i', $e['ts'])) . '</b><span class="s292-sr">' . $word . '</span>' . s292_logo($them, 26) . '<span>' . esc_html($them['name']) . '</span><time datetime="' . esc_attr(s292_time('c', $e['ts'])) . '">' . s292_time('d/m', $e['ts']) . '</time>' . s292_event_close($e) . '</li>';
        $cup = $e['league']['id'];
    }
    return '<div class="s292-thread" data-scroll tabindex="0" role="region" aria-label="Các trận theo thời gian"><div class="s292-thread-in"><svg class="s292-thread-line" viewBox="0 0 ' . (count($events) * 100) . ' 100" preserveAspectRatio="none" aria-hidden="true"><path d="' . $line . '" fill="none"/></svg><ol>' . $html . '</ol></div></div>';
}

function s292_rank_all(array $table): string
{
    $html = '';
    foreach ($table['items'] as $group) {
        $group['name'] = (string) preg_replace('/^.*(?=Bảng )/u', '', $group['name']);
        $html .= '<div class="s292-rank-box">' . ($group['name'] === 'Groups' ? '<h3>Các đội xếp thứ ba</h3>' : '') . s292_rank_table($group, (int) $table['league']['id']) . '</div>';
    }
    return $html === '' ? s292_state($table, 'Giải này chưa chia bảng.') : s292_state($table, '') . '<div class="s292-rank-many">' . $html . '</div>' . s292_rank_keys($table['items'][0]);
}
