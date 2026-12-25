<?php
defined('ABSPATH') || exit;

function s193_ui_event(array $e): string
{
    $node = fn (array $t, string $side) => '<span class="s193-wire-node s193-wire-' . $side . ($t['win'] ? ' s193-wire-won' : '') . '">' . s193_logo($t, 22) . '<span>' . esc_html($t['name']) . '</span></span>';
    $open = $e['state'] === 'ns' || $e['home']['score'] === '';
    return s193_event_open($e, 's193-wire')
        . $node($e['home'], 'home')
        . '<span class="s193-wire-mid"><b>' . esc_html($open ? s193_time('H:i', $e['ts']) : $e['home']['score'] . ' : ' . $e['away']['score']) . '</b><small>' . esc_html($open && $e['state'] === 'ns' ? s193_time('d/m', $e['ts']) : $e['label']) . '</small></span>'
        . $node($e['away'], 'away')
        . s193_event_close($e);
}

function s193_ui_post(array $p): string
{
    return '<article class="s193-stop"><a href="' . esc_url($p['url']) . '"><time datetime="' . esc_attr(s193_time('c', $p['ts'])) . '">' . esc_html(s193_time('d/m', $p['ts'])) . '</time><span class="s193-stop-body"><h3>' . esc_html($p['title']) . '</h3><small>' . esc_html($p['cat']) . '</small></span></a></article>';
}

function s193_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s193-document-head">' . s193_crumbs() . '<div class="s193-document-join"><h1 class="s193-document-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s193-document-lead">' . esc_html($lead) . '</p>' : '') . $side . '</div></header>';
}

function s193_wires(int $in, bool $out = false): string
{
    $html = '';
    for ($i = 0; $i < $in; $i++) {
        $y = round(100 * ($i + 0.5) / $in, 1);
        $d = $out ? "M0 50 C50 50 50 $y 100 $y" : "M0 $y C50 $y 50 50 100 50";
        $html .= '<path class="s193-flow-pipe" d="' . $d . '"/><path class="s193-flow-run s193-flow-run-' . ($i % 4 + 1) . '" d="' . $d . '"/>';
    }
    return '<svg class="s193-flow-wires" viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true">' . $html . '</svg>';
}

function s193_flow(array $live, array $day, array $hot): string
{
    $n = s193_event_counts($day['items']);
    $leagues = count(s193_event_groups($day['items']));
    $past = s193_fb_day(s193_day(-1));
    $from = '';
    foreach (array(array('live.json', $live), array('fixtures/' . str_replace('-', '', s193_day()) . '.json', $day), array('fixtures/' . str_replace('-', '', s193_day(-1)) . '.json', $past), array('hot.json', $hot)) as [$name, $list]) {
        $from .= '<li><code>' . str_replace('/', '/<wbr>', esc_html($name)) . '</code><small>' . ($list['at'] ? 'đọc lúc ' . s193_time('H:i:s', $list['at']) : 'chưa đọc được') . '</small></li>';
    }
    $to = '';
    foreach (array(
        array($n['live'], 'Đang chạy', s193_url('live'), 'live'),
        array($n['ns'], 'Chờ bóng lăn', s193_url('fixtures'), 'ns'),
        array($n['ft'], 'Đã chốt tỷ số', s193_url('results'), 'ft'),
        array($n['off'] + $n['unk'], 'Hoãn hoặc chờ nguồn', s193_url('api-status'), 'off'),
    ) as [$count, $name, $url, $kind]) {
        $to .= '<li><a class="s193-flow-' . $kind . '" href="' . esc_url($url) . '"><b>' . (int) $count . '</b><span>' . esc_html($name) . '</span></a></li>';
    }
    return '<div class="s193-flow"><ul class="s193-flow-from">' . $from . '</ul>' . s193_wires(4) . '<div class="s193-flow-hub"><b>' . (int) $n['all'] . '</b><span>trận hôm nay<br>từ ' . $leagues . ' giải</span></div>' . s193_wires(4, true) . '<ul class="s193-flow-to">' . $to . '</ul></div>';
}

function s193_branch(string $title, string $note, string $html, string $url = '', string $label = ''): string
{
    return '<section class="s193-limb"><header><h2>' . esc_html($title) . '</h2><p>' . esc_html($note) . '</p>' . ($url !== '' ? '<a href="' . esc_url($url) . '">' . esc_html($label) . s193_icon('go', 16) . '</a>' : '') . '</header><div class="s193-limb-body">' . $html . '</div></section>';
}

function s193_river(array $events): string
{
    $groups = s193_event_groups($events);
    usort($groups, fn ($a, $b) => count($b['items']) <=> count($a['items']));
    $rows = array();
    $rest = array();
    foreach ($groups as $i => $g) {
        if ($i < 7) {
            $rows[] = array(trim($g['league']['name']), $g['league']['country'], s193_event_counts($g['items']));
        } else {
            $rest = array_merge($rest, $g['items']);
        }
    }
    if ($rest) {
        $rows[] = array((count($groups) - 7) . ' giải còn lại', '', s193_event_counts($rest));
    }
    $names = array('live' => 'Đang chạy', 'ns' => 'Chờ bóng lăn', 'ft' => 'Đã chốt', 'off' => 'Hoãn, huỷ', 'unk' => 'Chờ nguồn');
    $sum = s193_event_counts($events);
    $names = array_filter($names, fn ($k) => $sum[$k] > 0, ARRAY_FILTER_USE_KEY);
    $all = max(1, $sum['all']);
    $unit = (440 - 14 * (count($rows) - 1)) / $all;
    $gap = count($names) > 1 ? (440 - $unit * $all) / (count($names) - 1) : 0;
    $y = 10;
    $end = array();
    foreach (array_keys($names) as $k) {
        $end[$k] = array($y, $y);
        $y += $sum[$k] * $unit + $gap;
    }
    $paths = $left = $right = '';
    $y = 10;
    foreach ($rows as [$name, $land, $n]) {
        $h = $n['all'] * $unit;
        $left .= '<rect class="s193-river-bar" x="270" y="' . round($y, 1) . '" width="6" height="' . round(max(2, $h), 1) . '"/><text x="256" y="' . round($y + $h / 2 + 5, 1) . '" text-anchor="end">' . esc_html(mb_strimwidth($name, 0, 25, '…')) . '</text><text class="s193-river-sum" x="286" y="' . round($y + $h / 2 + 5, 1) . '">' . $n['all'] . '</text>';
        $from = $y;
        foreach (array_keys($names) as $k) {
            if (!$n[$k]) {
                continue;
            }
            $w = $n[$k] * $unit;
            $a = round($from + $w / 2, 1);
            $b = round($end[$k][1] + $w / 2, 1);
            $paths .= '<path class="s193-river-' . $k . '" d="M278 ' . $a . ' C520 ' . $a . ' 520 ' . $b . ' 760 ' . $b . '" stroke-width="' . round($w, 1) . '"/>';
            $from += $w;
            $end[$k][1] += $w;
        }
        $y += $h + 14;
    }
    foreach ($names as $k => $name) {
        $h = $sum[$k] * $unit;
        $right .= '<rect class="s193-river-fill-' . $k . '" x="762" y="' . round($end[$k][0], 1) . '" width="8" height="' . round(max(2, $h), 1) . '"/><text x="784" y="' . round($end[$k][0] + $h / 2 + 5, 1) . '">' . esc_html($name) . '</text><text class="s193-river-total" x="920" y="' . round($end[$k][0] + $h / 2 + 5, 1) . '">' . $sum[$k] . '</text>';
    }
    return '<div class="s193-roll"><svg class="s193-river" viewBox="0 0 960 460" role="img" aria-label="Số trận hôm nay của từng giải chảy vào các trạng thái">' . $paths . $left . $right . '</svg></div>';
}

function s193_line(): string
{
    $html = '';
    foreach (s193_post_cats() as $c) {
        $rows = '';
        foreach (s193_posts(3, $c['slug']) as $p) {
            $rows .= '<li><a href="' . esc_url($p['url']) . '">' . esc_html($p['title']) . '</a></li>';
        }
        $html .= $rows === '' ? '' : '<li><h3><a href="' . esc_url($c['url']) . '">' . esc_html($c['name']) . '</a></h3><ul>' . $rows . '</ul></li>';
    }
    return '<ol class="s193-stroke">' . $html . '</ol>';
}
