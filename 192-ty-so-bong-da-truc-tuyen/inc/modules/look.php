<?php
defined('ABSPATH') || exit;

function s102_flaps(string $text, string $class = ''): string
{
    $html = '';
    foreach (mb_str_split($text) as $c) {
        $html .= $c === ':' ? '<i>:</i>' : '<b>' . esc_html($c) . '</b>';
    }
    return '<span class="s102-flaps' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . $html . '</span>';
}

function s102_flap_row(array $e, bool $league): string
{
    $side = fn (array $t, string $at) => '<span class="s102-flap-' . $at . ($t['win'] ? ' s102-flap-won' : '') . '">' . s102_logo($t, 22) . '<span>' . esc_html($t['name']) . '</span></span>';
    $goal = fn (array $t, string $at) => s102_flaps($t['score'] === '' ? '–' : (string) $t['score'], 's102-flap-' . $at);
    $say = $e['state'] === 'ns' ? ($league ? 'Chưa đá' : $e['round']) : $e['label'];
    return s102_event_open($e, 's102-flap' . ($league ? ' s102-flap-wide' : ''))
        . '<span class="s102-flap-time">' . esc_html(s102_time('H:i', $e['ts'])) . '</span>'
        . $side($e['home'], 'one') . $goal($e['home'], 'gh') . $goal($e['away'], 'ga') . $side($e['away'], 'two')
        . ($league ? '<span class="s102-flap-cup">' . s102_league_mark($e['league']) . '<span>' . esc_html($e['league']['name']) . '</span></span>' : '')
        . '<span class="s102-flap-say">' . esc_html($say) . ($e['note'] !== '' && !$league ? '<small>' . esc_html($e['note']) . '</small>' : '') . '</span>'
        . s102_event_close($e);
}

function s102_ui_event(array $e): string
{
    return s102_flap_row($e, false);
}

function s102_ui_post(array $p): string
{
    return '<article class="s102-fare"><a href="' . esc_url($p['url']) . '"><time datetime="' . esc_attr(s102_time('c', $p['ts'])) . '"><b>' . esc_html(s102_time('d', $p['ts'])) . '</b><span>tháng ' . esc_html(s102_time('n', $p['ts'])) . '</span></time><div><h3>' . esc_html($p['title']) . '</h3><span class="s102-fare-cat">' . esc_html($p['cat']) . '</span></div></a></article>';
}

function s102_stops(array $events): array
{
    $stops = array('live' => array('Đang đá', array()), '00' => array('0h – 6h', array()), '06' => array('6h – 12h', array()), '12' => array('12h – 18h', array()), '18' => array('18h – 21h', array()), '21' => array('21h – 24h', array()));
    foreach ($events as $e) {
        $h = (int) s102_time('G', $e['ts']);
        $stops[match (true) {
            $e['state'] === 'live' => 'live',
            $h < 6 => '00',
            $h < 12 => '06',
            $h < 18 => '12',
            $h < 21 => '18',
            default => '21',
        }][1][] = $e;
    }
    $stops = array_filter($stops, fn ($s) => (bool) $s[1]);
    $top = array_flip(S102_SITE['top_leagues']);
    foreach ($stops as &$s) {
        usort($s[1], fn ($a, $b) => array(isset($top[$a['league']['id']]) ? 0 : 1, -$a['hot'], $a['ts']) <=> array(isset($top[$b['league']['id']]) ? 0 : 1, -$b['hot'], $b['ts']));
        $s[2] = count($s[1]);
        $s[1] = array_slice($s[1], 0, 10);
        usort($s[1], fn ($a, $b) => $a['ts'] <=> $b['ts']);
    }
    return $stops;
}

function s102_departures(array $day): string
{
    if (!$day['items']) {
        return '<div class="s102-depart">' . s102_state($day, 'Hôm nay nguồn chưa xếp trận nào. Bảng sẽ lật khi có lịch.') . '</div>';
    }
    $stops = s102_stops($day['items']);
    $h = (int) s102_time('G');
    $want = isset($stops['live']) ? 'live' : ($h < 6 ? '00' : ($h < 12 ? '06' : ($h < 18 ? '12' : ($h < 21 ? '18' : '21'))));
    $here = isset($stops[$want]) ? $want : (string) array_key_last($stops);
    $rail = $pages = '';
    foreach ($stops as $key => [$name, $items, $all]) {
        $on = (string) $key === $here;
        $rail .= '<button type="button" data-stop="' . esc_attr((string) $key) . '" aria-pressed="' . ($on ? 'true' : 'false') . '"><span>' . esc_html($name) . '</span><small>' . $all . ' trận</small></button>';
        $pages .= '<div class="s102-depart-page" data-page="' . esc_attr((string) $key) . '"' . ($on ? '' : ' hidden') . '>' . implode('', array_map(fn ($e) => s102_flap_row($e, true), $items)) . ($all > count($items) ? '<p class="s102-depart-rest">Còn ' . ($all - count($items)) . ' trận cùng khung giờ trong <a href="' . esc_url(s102_url('fixtures')) . '">lịch đấu cả ngày</a></p>' : '') . '</div>';
    }
    return '<div class="s102-depart"><div class="s102-depart-head" aria-hidden="true"><span>Giờ</span><span>Chủ nhà</span><span>Tỷ số</span><span>Khách</span><span>Giải</span><span>Tình trạng</span></div>' . $pages . '</div><div class="s102-bench" role="group" aria-label="Chọn khung giờ">' . $rail . '</div>';
}

function s102_platforms(): string
{
    $next = array();
    foreach (s102_fb_hot(400, S102_SITE['top_leagues'])['items'] as $e) {
        $next[$e['league']['id']] ??= $e;
    }
    $html = '';
    foreach (array_values(s102_top_leagues()) as $i => $l) {
        $e = $next[$l['id']] ?? null;
        $html .= '<li><a href="' . esc_url($l['url']) . '"><b>' . ($i + 1) . '</b><span><strong>' . esc_html($l['name']) . '</strong><small>' . esc_html($e ? s102_weekday(s102_time('Y-m-d', $e['ts']), true) . ' ' . s102_time('d/m H:i', $e['ts']) . ', ' . $e['home']['name'] . ' – ' . $e['away']['name'] : 'Chưa có trận trong vài ngày tới') . '</small></span>' . s102_icon('go', 20) . '</a></li>';
    }
    return $html === '' ? '' : '<ol class="s102-platforms">' . $html . '</ol>';
}

function s102_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s102-sign">' . s102_crumbs() . '<div class="s102-sign-plate"><span class="s102-sign-arrow">' . s102_icon('go', 34) . '</span><div><h1>' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p>' . esc_html($lead) . '</p>' : '') . '</div>' . $side . '</div></header>';
}

function s102_match_head(array $m): string
{
    $e = $m['event'];
    $side = fn (array $t) => '<div class="s102-points-team">' . s102_logo($t, 72) . '<h2>' . ($t['url'] !== '' ? '<a href="' . esc_url($t['url']) . '">' . esc_html($t['name']) . '</a>' : esc_html($t['name'])) . '</h2></div>';
    $mid = $e['state'] === 'ns' ? s102_flaps(s102_time('H:i', $e['ts'])) : '<span class="s102-points-goals">' . s102_flaps($e['home']['score'] === '' ? '–' : (string) $e['home']['score']) . s102_flaps($e['away']['score'] === '' ? '–' : (string) $e['away']['score']) . '</span>';
    $meta = array_filter(array($e['league']['name'], $e['round'], s102_time('H:i d/m/Y', $e['ts']), $e['venue'], $m['referee'] !== '' ? 'Trọng tài ' . $m['referee'] : ''));
    return '<div class="s102-points s102-is-' . $e['state'] . '"><div class="s102-points-row">' . $side($e['home']) . '<div class="s102-points-mid">' . $mid . '<span>' . esc_html($e['state'] === 'ns' ? s102_day_label(s102_time('Y-m-d', $e['ts'])) : $e['label']) . '</span>' . ($e['note'] !== '' ? '<small>' . esc_html($e['note']) . '</small>' : '') . '</div>' . $side($e['away']) . '</div><p class="s102-points-meta">' . esc_html(implode(' · ', $meta)) . '</p></div>';
}
