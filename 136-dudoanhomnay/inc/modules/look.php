<?php
defined('ABSPATH') || exit;

const S237_WEATHER = array('sun' => array('Nắng', 'từ 60%'), 'part' => array('Nắng xen mây', '48 đến 60%'), 'cloud' => array('Nhiều mây', '40 đến 48%'), 'rain' => array('Mưa', 'dưới 40%'));

function s237_weather(array $chance): string
{
    $top = max($chance);
    return $top >= 60 ? 'sun' : ($top >= 48 ? 'part' : ($top >= 40 ? 'cloud' : 'rain'));
}

function s237_weather_icon(string $kind): string
{
    $rays = '';
    foreach (range(0, 7) as $i) {
        $rays .= '<path d="M32 6v6" transform="rotate(' . 45 * $i . ' 32 32)"/>';
    }
    $sun = '<g class="s237-iconbit-sun"><circle cx="32" cy="32" r="14"/>' . $rays . '</g>';
    $cloud = '<path class="s237-iconbit-cloud" d="M20 50a11 11 0 0 1-1-21.900A15 15 0 0 1 47.600 26 12 12 0 0 1 48 50z"/>';
    $body = array(
        'sun' => $sun,
        'part' => '<g transform="translate(12 -3) scale(.8)">' . $sun . '</g><g transform="translate(-2 9) scale(.92)">' . $cloud . '</g>',
        'cloud' => '<g class="s237-iconbit-back" transform="translate(16 -4) scale(.75)">' . $cloud . '</g><g transform="translate(-2 6)">' . $cloud . '</g>',
        'rain' => '<g transform="translate(0 -8)">' . $cloud . '</g><path class="s237-iconbit-rain" d="m22 48-4 9M33 48l-4 9M44 48l-4 9"/>',
    );
    return '<svg class="s237-iconbit" viewBox="0 0 64 64" aria-hidden="true">' . $body[$kind] . '</svg>';
}

function s237_bright(array $e): array
{
    $i = (int) array_search(max($e['chance']), $e['chance'], true);
    return array($i === 1 ? 'Hoà' : $e[$i ? 'away' : 'home']['name'], $e['chance'][$i], $i);
}

function s237_ui_event(array $e): string
{
    $score = $e['home']['score'] !== '' && $e['away']['score'] !== '';
    $name = fn (array $t) => '<span class="s237-gust-team' . ($t['win'] ? ' s237-gust-won' : '') . '">' . s237_logo($t, 24) . '<span>' . esc_html($t['name']) . '</span></span>';
    $small = $e['state'] === 'ns' ? s237_weekday(s237_time('Y-m-d', $e['ts']), true) . ' ' . s237_time('d/m', $e['ts']) : ($e['state'] === 'ft' ? s237_time('d/m/Y', $e['ts']) : $e['label']);
    return s237_event_open($e, 's237-gust') . '<span class="s237-gust-pair">' . $name($e['home']) . $name($e['away']) . '</span><span class="s237-gust-end"><b>' . esc_html($score ? $e['home']['score'] . ' - ' . $e['away']['score'] : ($e['state'] === 'ns' ? s237_time('H:i', $e['ts']) : '–')) . '</b><small>' . esc_html($small) . '</small></span>' . s237_event_close($e);
}

function s237_ui_post(array $p): string
{
    return '<article class="s237-bulletin"><h3><a href="' . esc_url($p['url']) . '">' . esc_html($p['title']) . '</a></h3><p>' . esc_html($p['lead']) . '</p><time datetime="' . esc_attr(s237_time('c', $p['ts'])) . '">' . esc_html(s237_weekday(s237_time('Y-m-d', $p['ts'])) . ' ' . s237_time('d/m/Y', $p['ts'])) . '</time></article>';
}

function s237_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s237-document-head"><div class="s237-sash">' . s237_crumbs() . '<h1 class="s237-document-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s237-document-lead">' . esc_html($lead) . '</p>' : '') . s237_weather_icon('part') . '</div>' . $side . '</header>';
}

function s237_chance(array $percent, array $names): string
{
    $html = '';
    foreach ($names as $i => $name) {
        $html .= '<li class="s237-tube' . ($percent[$i] >= max($percent) ? ' s237-tube-top' : '') . '"><span>' . esc_html($name) . '</span><svg viewBox="0 0 220 24" aria-hidden="true"><rect x="10" y="7" width="206" height="10" rx="5"/><rect class="s237-tube-fill" x="10" y="7" width="' . round(8 + 1.98 * $percent[$i], 1) . '" height="10" rx="5"/><circle cx="12" cy="12" r="11"/></svg><b>' . round($percent[$i]) . '%</b></li>';
    }
    return '<ul class="s237-tubes">' . $html . '</ul>';
}

function s237_match_head(array $m): string
{
    $e = $m['event'];
    $score = $e['home']['score'] !== '' && $e['away']['score'] !== '';
    $team = fn (array $t) => '<div>' . s237_logo($t, 84) . '<h2>' . ($t['url'] !== '' ? '<a href="' . esc_url($t['url']) . '">' . esc_html($t['name']) . '</a>' : esc_html($t['name'])) . '</h2></div>';
    $facts = array_filter(array($e['league']['name'], $e['round'], s237_time('H:i d/m/Y', $e['ts']), $e['venue'], $m['referee'] !== '' ? 'Trọng tài ' . $m['referee'] : ''));
    return '<div class="s237-horizon s237-is-' . $e['state'] . '"><div class="s237-horizon-sky">' . $team($e['home']) . '<p><strong>' . esc_html($score ? $e['home']['score'] . ' - ' . $e['away']['score'] : s237_time('H:i', $e['ts'])) . '</strong><span>' . esc_html($e['state'] === 'ns' ? s237_day_label(s237_time('Y-m-d', $e['ts'])) : $e['label']) . '</span>' . ($e['note'] !== '' ? '<small>' . esc_html($e['note']) . '</small>' : '') . '</p>' . $team($e['away']) . '</div><ul><li>' . implode('</li><li>', array_map('esc_html', $facts)) . '</li></ul></div>';
}

function s237_forecast(array $e, array $facts): string
{
    [$name, $top, $side] = s237_bright($e);
    $kind = s237_weather($e['chance']);
    $title = esc_html($e['home']['name'] . ' gặp ' . $e['away']['name']);
    $cells = array('Trời sáng phía' => $name, 'Hoà' => round($e['chance'][1]) . '%', 'Mốc bàn' => isset($e['od']['ou']) ? str_replace('.', ',', $e['od']['ou'][0]) : 'chưa có', 'Dễ gặp' => $e['cs'] ? (string) key(s237_od_scores($e['cs'], 1)) : 'chưa có');
    $html = '';
    foreach ($cells as $label => $value) {
        $html .= '<div><dt>' . $label . '</dt><dd>' . esc_html($value) . '</dd></div>';
    }
    return '<article class="s237-forecast"' . s237_event_attrs($e) . '><p class="s237-forecast-top"><span>' . esc_html($e['league']['name']) . '</span><time datetime="' . esc_attr(s237_time('c', $e['ts'])) . '">' . esc_html(s237_time('H:i', $e['ts']) . ' ' . s237_small_first(s237_day_label(s237_time('Y-m-d', $e['ts'])))) . '</time></p><div class="s237-forecast-main">' . s237_weather_icon($kind) . '<p><b>' . round($top) . '%</b><span>' . esc_html(S237_WEATHER[$kind][0]) . ($side === 1 ? ', nghiêng về hoà' : ', ' . $name . ' thắng') . '</span></p></div><h2>' . s237_logo($e['home'], 28) . ($e['url'] !== '' ? '<a href="' . esc_url($e['url']) . '">' . $title . '</a>' : '<span>' . $title . '</span>') . s237_logo($e['away'], 28) . '</h2><dl>' . $html . '</dl>' . ($facts ? '<details><summary>Vì sao dự báo như vậy</summary><ul><li>' . implode('</li><li>', array_map('esc_html', $facts)) . '</li></ul></details>' : '') . '</article>';
}

function s237_hours(array $items): string
{
    $line = $dots = $cols = '';
    $wide = 124;
    foreach ($items as $i => $e) {
        [$name, $top] = s237_bright($e);
        $x = $wide * $i + $wide / 2;
        $y = round(127 - 0.93 * $top, 1);
        $line .= $i ? ' S' . ($x - 50) . ' ' . $y . ' ' . $x . ' ' . $y : 'M' . $x . ' ' . $y;
        $dots .= '<circle cx="' . $x . '" cy="' . $y . '" r="5"/><text x="' . $x . '" y="' . ($y - 13) . '">' . round($top) . '%</text>';
        $inner = '<time datetime="' . esc_attr(s237_time('c', $e['ts'])) . '">' . esc_html(s237_time('H:i', $e['ts'])) . '</time>' . s237_weather_icon(s237_weather($e['chance'])) . '<span>' . esc_html($e['home']['name']) . '<i>gặp</i>' . esc_html($e['away']['name']) . '</span><b>' . esc_html($name) . '</b>';
        $cols .= '<li>' . ($e['url'] !== '' ? '<a href="' . esc_url($e['url']) . '">' . $inner . '</a>' : '<div>' . $inner . '</div>') . '</li>';
    }
    $all = $wide * count($items);
    return '<div class="s237-scroller s237-hours" tabindex="0" role="region" aria-label="Các trận theo giờ"><svg width="' . $all . '" height="124" viewBox="0 0 ' . $all . ' 124" aria-hidden="true"><path d="' . $line . '"/>' . $dots . '</svg><ol>' . $cols . '</ol></div>';
}

function s237_day_card(string $day, array $items): string
{
    $count = array_fill_keys(array_keys(S237_WEATHER), 0);
    foreach ($items as $e) {
        $count[s237_weather($e['chance'])]++;
    }
    $bar = '';
    foreach ($count as $kind => $n) {
        $bar .= '<li>' . s237_weather_icon($kind) . '<b>' . $n . '</b><span class="s237-sr">trận ' . esc_html(s237_small_first(S237_WEATHER[$kind][0])) . '</span></li>';
    }
    $rows = '';
    $show = array_slice($items, 0, 24);
    usort($show, fn ($a, $b) => max($b['chance']) <=> max($a['chance']));
    foreach (array_slice($show, 0, 6) as $e) {
        [$name, $top, $side] = s237_bright($e);
        $text = '<b>' . esc_html($side === 1 ? $e['home']['name'] . ' hoà' : $name) . '</b><small>' . esc_html(s237_time('H:i', $e['ts']) . ' gặp ' . $e[$side === 2 ? 'home' : 'away']['name']) . '</small>';
        $rows .= '<li>' . s237_weather_icon(s237_weather($e['chance'])) . ($e['url'] !== '' ? '<a href="' . esc_url($e['url']) . '">' . $text . '</a>' : '<span>' . $text . '</span>') . '<em>' . round($top) . '%</em></li>';
    }
    return '<article class="s237-thisday"><h3>' . esc_html(s237_day_label($day)) . '</h3>' . ($rows !== '' ? '<ul class="s237-thisday-sum" aria-label="Số trận theo kiểu trời">' . $bar . '</ul><p>Những cửa sáng nhất</p><ul class="s237-thisday-list">' . $rows . '</ul>' : '<p>Nguồn chưa mở giá cho ngày này.</p>') . '</article>';
}

function s237_kept(array $items): array
{
    $kinds = array_fill_keys(array_keys(S237_WEATHER), array(0, 0));
    foreach ($items as $e) {
        if ($e['state'] !== 'ft' || !$e['chance'] || $e['home']['score'] === '') {
            continue;
        }
        $real = array(1 => 0, 0 => 1, -1 => 2)[(int) $e['home']['score'] <=> (int) $e['away']['score']];
        $kind = s237_weather($e['chance']);
        $kinds[$kind][0] += s237_bright($e)[2] === $real ? 1 : 0;
        $kinds[$kind][1]++;
    }
    return array('all' => array_sum(array_column($kinds, 1)), 'kinds' => $kinds);
}

function s237_kept_rows(array $kinds): string
{
    $html = '';
    foreach ($kinds as $kind => [$hit, $all]) {
        $html .= $all ? '<li>' . s237_weather_icon($kind) . '<span>' . esc_html(S237_WEATHER[$kind][0]) . '</span><meter min="0" max="' . $all . '" value="' . $hit . '">' . $hit . '/' . $all . '</meter><b>' . $hit . '/' . $all . '</b></li>' : '';
    }
    return $html;
}
