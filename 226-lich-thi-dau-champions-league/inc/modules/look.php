<?php
defined('ABSPATH') || exit;

const S116_ROMAN = array('', 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII', 'XIII', 'XIV', 'XV', 'XVI', 'XVII', 'XVIII', 'XIX', 'XX');

function s116_ui_event(array $e): string
{
    $side = fn (array $t, string $at) => '<span class="s116-cast-' . $at . ($t['win'] ? ' s116-cast-won' : '') . '"><span>' . esc_html($t['name']) . '</span>' . s116_logo($t, 24) . '</span>';
    $score = s116_event_score($e);
    $mid = $score === '–' ? s116_time('H:i', $e['ts']) : $score;
    return s116_event_open($e, 's116-cast')
        . $side($e['home'], 'home')
        . '<span class="s116-cast-mid"><b>' . esc_html($mid) . '</b><small>' . esc_html(s116_when($e)) . '</small></span>'
        . $side($e['away'], 'away')
        . s116_event_close($e);
}

function s116_ui_post(array $p): string
{
    return '<article class="s116-bill"><a href="' . esc_url($p['url']) . '"><h3>' . esc_html($p['title']) . '</h3><p>' . esc_html($p['cat']) . '</p><time datetime="' . esc_attr(s116_time('c', $p['ts'])) . '">' . esc_html(s116_time('d/m/Y', $p['ts'])) . '</time></a></article>';
}

function s116_act_url(string $round): string
{
    return s116_view_link(s116_view_key('rounds', array('league' => 2)), s116_slug($round));
}

function s116_act_days(array $items): string
{
    $days = array();
    foreach (s116_event_days($items) as $day => $list) {
        $days[] = s116_time('d/m', s116_day_ts((string) $day));
    }
    return count($days) > 2 ? $days[0] . ' đến ' . end($days) : implode(' và ', $days);
}

function s116_act_name(string $round): string
{
    return (string) preg_replace('/^(\d)(?:st|nd|rd|th) Qualifying Round$/', 'Sơ loại lượt $1', $round);
}

function s116_acts(array $rounds, string $now): string
{
    $html = $past = '';
    $i = $over = 0;
    $names = array_map('strval', array_keys($rounds));
    $at = (int) array_search($now, $names, true);
    foreach ($names as $k => $name) {
        $i++;
        $items = $rounds[$name];
        $done = count(s116_event_pick($items, 'ft'));
        $head = '<span class="s116-act-no">' . (S116_ROMAN[$i] ?? $i) . '</span><span class="s116-act-name">' . esc_html(s116_act_name($name)) . '</span><span class="s116-act-when">' . esc_html(s116_act_days($items)) . '</span>';
        if ($k < $at - 1) {
            $over++;
            $past .= '<li class="s116-act s116-act-done"><a href="' . esc_url(s116_act_url($name)) . '">' . $head . '<span class="s116-act-count">' . $done . ' kết quả</span></a></li>';
            continue;
        }
        $body = '';
        foreach (s116_event_days($items) as $day => $list) {
            $body .= '<h3>' . esc_html(s116_day_label((string) $day)) . '</h3>' . implode('', array_map('s116_ui_event', $list));
        }
        $html .= '<li class="s116-act' . ($k === $at ? ' s116-act-now' : '') . '"><details' . ($k === $at ? ' open' : '') . '><summary>' . $head . '<span class="s116-act-count">' . count($items) . ' trận' . s116_icon('down', 16) . '</span></summary><div class="s116-act-cast">' . $body . '</div></details></li>';
    }
    return ($past !== '' ? '<details class="s116-past"><summary>Xem lại ' . $over . ' hồi đã diễn' . s116_icon('down', 16) . '</summary><ol class="s116-acts">' . $past . '</ol></details>' : '') . '<ol class="s116-acts">' . $html . '</ol>';
}

function s116_seats(array $rows): string
{
    $zones = array(array('Hàng đầu, vào thẳng vòng 1/8', 0, 8, 'one'), array('Hàng giữa, đá play-off', 8, 24, 'two'), array('Hàng cuối, dừng bước', 24, 36, 'out'));
    $html = '';
    foreach ($zones as [$name, $from, $to, $key]) {
        $seats = '';
        foreach (array_slice($rows, $from, $to - $from) as $r) {
            $inner = '<i>' . (int) $r['rk'] . '</i>' . s116_logo($r['team'], 30) . '<span>' . esc_html($r['team']['name']) . '</span><b>' . (int) $r['pts'] . ' điểm</b>';
            $seats .= '<li>' . ($r['team']['url'] !== '' ? '<a href="' . esc_url($r['team']['url']) . '">' . $inner . '</a>' : '<div>' . $inner . '</div>') . '</li>';
        }
        $html .= $seats === '' ? '' : '<section class="s116-tier s116-tier-' . $key . '"><h3>' . esc_html($name) . '</h3><ol>' . $seats . '</ol></section>';
    }
    return '<div class="s116-hall"><p class="s116-hall-stage" aria-hidden="true">Sân khấu</p>' . $html . '</div>';
}

function s116_when(array $e): string
{
    if ($e['state'] === 'ns') {
        return s116_time('d/m', $e['ts']);
    }
    if ($e['state'] !== 'ft' || s116_time('Y-m-d', $e['ts']) === s116_day()) {
        return $e['label'];
    }
    return s116_time(time() - $e['ts'] > 200 * DAY_IN_SECONDS ? 'd/m/y' : 'd/m', $e['ts']);
}
