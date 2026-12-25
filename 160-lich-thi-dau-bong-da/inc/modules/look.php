<?php
defined('ABSPATH') || exit;

const S111_SLOTS = array(
    'dawn' => array('Rạng sáng', 0, 6),
    'morning' => array('Buổi sáng', 6, 12),
    'noon' => array('Buổi chiều', 12, 18),
    'evening' => array('Buổi tối', 18, 21),
    'night' => array('Về khuya', 21, 24),
);

function s111_ui_event(array $e): string
{
    $side = fn (array $t, string $at) => '<span class="s111-fix-team s111-fix-' . $at . ($t['win'] ? ' s111-fix-won' : '') . '">' . s111_logo($t, 22) . '<span>' . esc_html($t['name']) . '</span></span>';
    $open = in_array($e['state'], array('ns', 'off', 'unk'), true);
    $mid = $open ? ($e['state'] === 'ns' ? 'gặp' : $e['label']) : s111_event_score($e);
    return s111_event_open($e, 's111-fix')
        . '<span class="s111-fix-time"><b>' . esc_html(s111_time('H:i', $e['ts'])) . '</b><small>' . esc_html($e['state'] === 'off' ? s111_time('d/m', $e['ts']) : s111_when($e)) . '</small></span>'
        . $side($e['home'], 'home') . '<span class="s111-fix-mid' . ($open ? ' s111-fix-wait' : '') . '">' . esc_html($mid) . '</span>' . $side($e['away'], 'away')
        . '<span class="s111-fix-league">' . esc_html($e['league']['name']) . '</span>'
        . s111_event_close($e);
}

function s111_ui_post(array $p): string
{
    return '<article class="s111-memo"><a href="' . esc_url($p['url']) . '"><time class="s111-memo-day" datetime="' . esc_attr(s111_time('c', $p['ts'])) . '"><small>Th ' . esc_html(s111_time('n', $p['ts'])) . '</small><b>' . esc_html(s111_time('d', $p['ts'])) . '</b></time><span class="s111-memo-say"><b>' . esc_html($p['title']) . '</b><small>' . esc_html($p['cat']) . '</small></span></a></article>';
}

function s111_sheet_day(): string
{
    $tail = (string) get_query_var('s111_tail');
    if (in_array(s111_view()['view'], array('fixtures', 'results'), true) && s111_day_ok($tail)) {
        return $tail;
    }
    return s111_day();
}

function s111_day_link(string $day): string
{
    if ($day < s111_day(-1) || $day > s111_day(13)) {
        return '';
    }
    return s111_view_link(s111_view_key('fixtures'), $day === s111_day() ? '' : $day);
}

function s111_sheet(string $day): string
{
    $ts = s111_day_ts($day);
    $step = function (int $move, string $name, string $icon) use ($ts): string {
        $to = s111_time('Y-m-d', $ts + $move * DAY_IN_SECONDS + 43200);
        $url = s111_day_link($to);
        return $url === '' ? '<span></span>' : '<a href="' . esc_url($url) . '" aria-label="' . esc_attr($name . ', ' . s111_day_label($to)) . '">' . s111_icon($icon, 18) . '</a>';
    };
    return '<div class="s111-sheet"><p class="s111-sheet-month">Tháng ' . esc_html(s111_time('n', $ts)) . ' <span>' . esc_html(s111_time('Y', $ts)) . '</span></p><p class="s111-sheet-day">' . esc_html(s111_time('j', $ts)) . '</p><div class="s111-sheet-foot">' . $step(-1, 'Tờ trước', 'left') . '<b>' . esc_html(s111_weekday($day)) . '</b>' . $step(1, 'Tờ sau', 'right') . '</div></div>';
}

function s111_month(string $day): string
{
    $ts = s111_day_ts($day);
    $first = s111_day_ts(s111_time('Y-m-01', $ts));
    $skip = ((int) s111_time('N', $first)) - 1;
    $cells = '';
    foreach (array('T2', 'T3', 'T4', 'T5', 'T6', 'T7', 'CN') as $name) {
        $cells .= '<th scope="col">' . $name . '</th>';
    }
    $rows = '<thead><tr>' . $cells . '</tr></thead><tbody><tr>' . str_repeat('<td></td>', $skip);
    $total = (int) s111_time('t', $ts);
    foreach (range(1, $total) as $n) {
        $d = s111_time('Y-m-', $ts) . sprintf('%02d', $n);
        $url = s111_day_link($d);
        $rows .= '<td>' . ($url !== '' ? '<a href="' . esc_url($url) . '"' . ($d === $day ? ' aria-current="date"' : '') . '>' . $n . '</a>' : '<span>' . $n . '</span>') . '</td>' . (($skip + $n) % 7 === 0 && $n < $total ? '</tr><tr>' : '');
    }
    return '<table class="s111-month"><caption class="s111-sr">Chọn ngày trong tháng ' . esc_html(s111_time('n/Y', $ts)) . '</caption>' . $rows . '</tr></tbody></table>';
}

function s111_slots(array $events, int $max): string
{
    $sets = array_fill_keys(array_keys(S111_SLOTS), array());
    foreach ($events as $e) {
        $h = (int) s111_time('G', $e['ts']);
        foreach (S111_SLOTS as $key => [, $from, $to]) {
            if ($h >= $from && $h < $to) {
                $sets[$key][] = $e;
            }
        }
    }
    $top = array_flip(array_map('strval', S111_SITE['top_leagues']));
    $now = (int) s111_time('G');
    $html = '';
    foreach (S111_SLOTS as $key => [$name, $from, $to]) {
        $all = $sets[$key];
        if (!$all) {
            continue;
        }
        usort($all, fn ($a, $b) => array($a['state'] === 'off' ? 1 : 0, isset($top[(string) $a['league']['id']]) ? 0 : 1, -$a['hot'], $a['ts']) <=> array($b['state'] === 'off' ? 1 : 0, isset($top[(string) $b['league']['id']]) ? 0 : 1, -$b['hot'], $b['ts']));
        $show = array_slice($all, 0, $max);
        usort($show, fn ($a, $b) => $a['ts'] <=> $b['ts']);
        $past = $to <= $now;
        $head = '<span class="s111-slot-name">' . esc_html($name) . '</span><span class="s111-slot-span">' . sprintf('%02d:00 đến %02d:%02d', $from, $to === 24 ? 23 : $to, $to === 24 ? 59 : 0) . '</span><span class="s111-slot-count">' . count($all) . ' trận</span>';
        $body = '<div class="s111-slot-list">' . implode('', array_map('s111_ui_event', $show)) . '</div>';
        $html .= $past
            ? '<details class="s111-slot s111-slot-' . $key . ' s111-slot-past"><summary>' . $head . s111_icon('down', 18) . '</summary>' . $body . '</details>'
            : '<section class="s111-slot s111-slot-' . $key . ($now >= $from ? ' s111-slot-now' : '') . '"><h2 class="s111-slot-head">' . $head . '</h2>' . $body . '</section>';
    }
    return $html;
}

function s111_leaves(array $events, int $days, int $max): string
{
    $html = '';
    foreach (range(1, $days) as $i) {
        $day = s111_day($i);
        $list = s111_event_days($events)[$day] ?? array();
        if (!$list) {
            continue;
        }
        usort($list, fn ($a, $b) => $b['hot'] <=> $a['hot']);
        $list = array_slice($list, 0, $max);
        usort($list, fn ($a, $b) => $a['ts'] <=> $b['ts']);
        $rows = '';
        foreach ($list as $e) {
            $name = '<time>' . esc_html(s111_time('H:i', $e['ts'])) . '</time><span>' . esc_html($e['home']['name']) . '<br>' . esc_html($e['away']['name']) . '</span>';
            $rows .= '<li>' . ($e['url'] !== '' ? '<a href="' . esc_url($e['url']) . '">' . $name . '</a>' : '<div>' . $name . '</div>') . '</li>';
        }
        $html .= '<section class="s111-leaf"><h3><a href="' . esc_url(s111_day_link($day)) . '"><b>' . esc_html(s111_time('j', s111_day_ts($day))) . '</b><span>' . esc_html(s111_weekday($day)) . '<small>tháng ' . esc_html(s111_time('n', s111_day_ts($day))) . '</small></span></a></h3><ul>' . $rows . '</ul></section>';
    }
    return $html === '' ? '' : '<div class="s111-leaves">' . $html . '</div>';
}

function s111_when(array $e): string
{
    if ($e['state'] === 'ns') {
        return s111_time('d/m', $e['ts']);
    }
    if ($e['state'] !== 'ft' || s111_time('Y-m-d', $e['ts']) === s111_day()) {
        return $e['label'];
    }
    return s111_time(time() - $e['ts'] > 200 * DAY_IN_SECONDS ? 'd/m/y' : 'd/m', $e['ts']);
}
