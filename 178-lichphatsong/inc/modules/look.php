<?php
defined('ABSPATH') || exit;

function s247_dial_x(int $ts, int $wide = 1200): float
{
    return round($wide * ((int) s247_time('G', $ts) * 60 + (int) s247_time('i', $ts)) / 1440, 1);
}

function s247_big_first(array $a, array $b): int
{
    $top = array_flip(S247_SITE['top_leagues']);
    return array(isset($top[$a['league']['id']]) ? 0 : 1, -$a['hot'], $a['ts']) <=> array(isset($top[$b['league']['id']]) ? 0 : 1, -$b['hot'], $b['ts']);
}

function s247_tuner(): string
{
    $list = s247_fb_day(s247_day());
    $items = array_values(array_filter($list['items'], fn ($e) => s247_time('Y-m-d', $e['ts']) === s247_day()));
    if (!$items) {
        return s247_state($list, 'Hôm nay chưa có trận nào được xếp giờ.');
    }
    $ticks = $marks = $names = $hours = '';
    for ($q = 0; $q <= 96; $q++) {
        $ticks .= 'M' . ($q * 12.5) . ' 190v-' . ($q % 4 === 0 ? 34 : 16);
    }
    for ($h = 0; $h < 24; $h++) {
        $hours .= '<text x="' . ($h * 50 + 4) . '" y="214">' . $h . '</text>';
    }
    $slots = $sets = array();
    foreach ($items as $e) {
        $slots[s247_time('H:i', $e['ts'])][] = $e;
        $sets[(int) s247_time('G', $e['ts'])][] = $e;
    }
    foreach ($slots as $set) {
        $x = s247_dial_x($set[0]['ts']);
        $high = min(58, 12 + 7 * count($set));
        $marks .= '<rect x="' . max(0, $x - 3) . '" y="' . (150 - $high) . '" width="6" height="' . $high . '" rx="2"/>';
    }
    usort($items, 's247_big_first');
    $used = array(array(), array(), array());
    foreach (array_slice($items, 0, 40) as $e) {
        $text = $e['home']['name'] . ' – ' . $e['away']['name'];
        $half = 5.2 * mb_strlen($text);
        $x = min(1200 - $half, max($half, s247_dial_x($e['ts'])));
        foreach ($used as $row => $taken) {
            if (!array_filter($taken, fn ($t) => abs($t[0] - $x) < $t[1] + $half + 14)) {
                $used[$row][] = array($x, $half);
                $names .= '<text x="' . $x . '" y="' . (22 + 25 * $row) . '" text-anchor="middle">' . esc_html($text) . '</text>';
                break;
            }
        }
        if (count($used, COUNT_RECURSIVE) > 40) {
            break;
        }
    }
    ksort($sets);
    $now = (int) s247_time('G');
    $open = $now;
    foreach (array_keys($sets) as $h) {
        if ($h >= $now) {
            $open = $h;
            break;
        }
    }
    $panels = '';
    foreach ($sets as $h => $set) {
        usort($set, 's247_big_first');
        $more = count($set) - 6;
        $show = array_slice($set, 0, 6);
        usort($show, fn ($a, $b) => $a['ts'] <=> $b['ts']);
        $panels .= '<section class="s247-hour" data-hour="' . $h . '"' . ($h === $open ? '' : ' hidden') . '><h2>' . $h . ' giờ <small>' . count($set) . ' trận lăn bóng</small></h2><div class="s247-pool-list">' . implode('', array_map('s247_ui_event', $show)) . '</div>' . ($more > 0 ? '<p><a href="' . esc_url(s247_url('air')) . '">Còn ' . $more . ' trận khác trong giờ này</a></p>' : '') . '</section>';
    }
    $dial = '<div class="s247-dial-scroll" data-dial-scroll><div class="s247-dial"><svg viewBox="0 0 1200 226" aria-hidden="true"><g class="s247-dial-names">' . $names . '</g><g class="s247-dial-marks">' . $marks . '</g><path class="s247-dial-ticks" d="' . $ticks . '"/><g class="s247-dial-hours">' . $hours . '</g><path class="s247-dial-now" d="M' . s247_dial_x(time()) . ' 190l8 14h-16z"/></svg><input type="range" min="0" max="1439" step="15" value="' . ($open * 60) . '" data-dial aria-label="Kéo kim tới giờ muốn xem"></div></div>';
    return s247_live('tuner', '<div class="s247-tuner">' . $dial . '<div class="s247-tuner-low"><button type="button" data-seek="-1">Lùi giờ</button><p>Kim đang ở <output data-read>' . $open . '.00</output><small>Tam giác nhỏ là giờ hiện tại. Cột càng cao, giờ đó càng nhiều trận.</small></p><button type="button" data-seek="1">Tới giờ</button></div></div><div class="s247-hours" data-hours>' . $panels . '</div>', true, s247_day());
}

function s247_week_bands(): string
{
    $days = s247_event_days(s247_pool(0, 6, array('leagues' => S247_SITE['top_leagues']))['items']);
    $html = '';
    foreach ($days as $day => $items) {
        $marks = '';
        foreach ($items as $e) {
            $marks .= '<circle cx="' . min(594, max(6, s247_dial_x($e['ts'], 600))) . '" cy="14" r="5"/>';
        }
        usort($items, fn ($a, $b) => $b['hot'] <=> $a['hot']);
        $best = $items[0];
        $html .= '<li><b>' . esc_html(s247_weekday($day)) . '<small>' . esc_html(s247_time('d/m', s247_day_ts($day))) . '</small></b><svg viewBox="0 0 600 28" aria-hidden="true"><path d="M0 14h600M0 4v20M150 4v20M300 4v20M450 4v20M600 4v20"/>' . $marks . '</svg><span>' . count($items) . ' trận, đáng chờ: <a href="' . esc_url($best['url']) . '">' . esc_html($best['home']['name'] . ' – ' . $best['away']['name']) . '</a> lúc ' . esc_html(s247_time('H:i', $best['ts'])) . '</span></li>';
    }
    return $html !== '' ? '<ul class="s247-bands">' . $html . '</ul>' : '';
}

function s247_clip_name(array $v): string
{
    $first = trim((string) preg_split('/[|｜]/u', (string) preg_replace('/[\x{1F300}-\x{1FAFF}\x{2600}-\x{27BF}]/u', '', $v['title']))[0]);
    $name = (string) preg_replace('/^(?:highlights?|trực tiếp)\b[\s:]*/iu', '', $first);
    if (str_contains($name, ' - ') && mb_strtoupper($name) === $name) {
        $name = strtr(mb_convert_case($name, MB_CASE_TITLE), array('Fc' => 'FC', 'Shb' => 'SHB', 'Cahn' => 'CAHN', ' - ' => ' – '));
    }
    return $name !== '' ? $name : $v['title'];
}

function s247_video_card(array $v, string $class = ''): string
{
    $name = s247_clip_name($v);
    return '<article class="s247-video' . ($class !== '' ? ' ' . esc_attr($class) : '') . '"><button type="button" class="s247-video-open" data-video="' . esc_attr($v['id']) . '" data-title="' . esc_attr($v['title']) . '" aria-label="' . esc_attr('Bật clip ' . $name) . '"><img src="' . esc_url($v['image']) . '" alt="" width="320" height="180" loading="lazy" decoding="async"><span class="s247-video-play">' . s247_icon('play', 20) . '</span></button><p class="s247-video-day"><time datetime="' . esc_attr(s247_time('c', $v['ts'])) . '">' . esc_html(s247_time('d/m/Y', $v['ts'])) . '</time><span>' . esc_html($v['length']) . '</span></p><h3 class="s247-video-title">' . esc_html($name) . '</h3></article>';
}

function s247_ui_event(array $e): string
{
    $side = fn (array $t) => '<span class="s247-wave-team' . ($t['win'] ? ' s247-wave-won' : '') . '">' . esc_html($t['name']) . '</span>';
    $right = $e['state'] === 'ns' ? s247_time('d/m', $e['ts']) : s247_event_score($e);
    return s247_event_open($e, 's247-wave') . '<b class="s247-wave-freq">' . s247_time('G', $e['ts']) . '<i>.' . s247_time('i', $e['ts']) . '</i></b><span class="s247-wave-body">' . $side($e['home']) . $side($e['away']) . '<small>' . esc_html($e['league']['name']) . '</small></span><span class="s247-wave-end"><b>' . esc_html($right) . '</b>' . ($e['state'] === 'ns' ? '' : '<small>' . esc_html($e['label']) . '</small>') . '</span>' . s247_event_close($e);
}

function s247_ui_post(array $p): string
{
    return '<article class="s247-jot"><h3><a href="' . esc_url($p['url']) . '">' . esc_html($p['title']) . '</a></h3><p>' . esc_html($p['lead']) . '</p><time datetime="' . esc_attr(s247_time('c', $p['ts'])) . '">' . esc_html(s247_time('d/m/Y', $p['ts'])) . '</time></article>';
}

function s247_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s247-document-head">' . s247_crumbs() . '<div class="s247-window"><h1 class="s247-document-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s247-document-lead">' . esc_html($lead) . '</p>' : '') . '</div>' . $side . '</header>';
}

function s247_group_head(array $group): string
{
    $l = $group['league'];
    $name = $l['url'] !== '' ? '<a href="' . esc_url($l['url']) . '">' . esc_html($l['name']) . '</a>' : esc_html($l['name']);
    return '<header class="s247-pool-head">' . s247_league_mark($l) . '<h3 class="s247-pool-name">' . $name . '</h3>' . ($l['country'] !== '' ? '<small>' . esc_html($l['country']) . '</small>' : '') . '<span class="s247-pool-count">' . count($group['items']) . '</span></header>';
}

function s247_match_head(array $m): string
{
    $e = $m['event'];
    $cone = fn (array $t) => '<div class="s247-cone"><span>' . s247_logo($t, 84) . '</span><h2>' . ($t['url'] !== '' ? '<a href="' . esc_url($t['url']) . '">' . esc_html($t['name']) . '</a>' : esc_html($t['name'])) . '</h2></div>';
    $meta = array_filter(array($e['league']['name'], $e['round'], $e['venue'], $m['referee'] !== '' ? 'Trọng tài ' . $m['referee'] : '', $e['note']));
    $x = s247_dial_x($e['ts'], 400);
    $ticks = '';
    for ($h = 0; $h <= 24; $h++) {
        $ticks .= 'M' . round($h * 16.66, 1) . ' 30v-' . ($h % 6 ? 8 : 16);
    }
    return '<div class="s247-deck s247-is-' . esc_attr($e['state']) . '">' . $cone($e['home']) . '<div class="s247-deck-mid"><strong>' . esc_html($e['state'] === 'ns' ? s247_time('G.i', $e['ts']) : s247_event_score($e)) . '</strong><span>' . esc_html($e['state'] === 'ns' ? 'Chưa lăn bóng' : $e['label']) . '</span><svg viewBox="-2 0 404 34" aria-hidden="true"><path d="' . $ticks . '"/><rect x="' . ($x - 2) . '" y="0" width="4" height="34"/></svg><small>Bóng lăn ' . esc_html(s247_time('H:i, d/m/Y', $e['ts'])) . '</small></div>' . $cone($e['away']) . '<p>' . esc_html(implode(' · ', $meta)) . '</p></div>';
}
