<?php
defined('ABSPATH') || exit;

function s118_ui_event(array $e): string
{
    $name = fn (array $t) => '<span' . ($t['win'] ? ' class="s118-item-won"' : '') . '>' . esc_html($t['name']) . '</span>';
    $score = s118_event_score($e);
    $mid = $score === '–' ? '<i>–</i>' : '<b>' . esc_html(str_replace(' ', '', $score)) . '</b>';
    $note = array_filter(array($e['state'] === 'off' ? $e['label'] : '', str_replace(', ', ' · ', $e['venue'])));
    return s118_event_open($e, 's118-item')
        . '<time datetime="' . esc_attr(s118_time('c', $e['ts'])) . '">' . esc_html($score === '–' ? s118_time('H:i', $e['ts']) : s118_when($e)) . '</time>'
        . '<span class="s118-item-pair">' . $name($e['home']) . ' ' . $mid . ' ' . $name($e['away']) . '</span>'
        . ($note ? '<em>' . esc_html(implode(', ', $note)) . '</em>' : '')
        . s118_event_close($e);
}

function s118_ui_post(array $p): string
{
    return '<article class="s118-chronicle"><a href="' . esc_url($p['url']) . '"><h3>' . esc_html($p['title']) . '</h3><p>' . esc_html($p['cat']) . ', <time datetime="' . esc_attr(s118_time('c', $p['ts'])) . '">' . esc_html(s118_time('d/m/Y', $p['ts'])) . '</time></p></a></article>';
}

function s118_who(array $who, int $size = 24): string
{
    $name = '<span>' . esc_html((string) $who['name']) . '</span>';
    return ($who['url'] ?? '') !== '' ? '<a class="s118-person" href="' . esc_url($who['url']) . '">' . $name . '</a>' : '<span class="s118-person">' . $name . '</span>';
}

function s118_sheet_url(string $round): string
{
    return s118_view_link(s118_view_key('rounds', array('league' => 135)), s118_slug($round));
}

function s118_leafing(array $rounds, string $now): string
{
    $set = array();
    foreach (array_keys($rounds) as $name) {
        $set[(int) preg_replace('/\D+/', '', (string) $name)] = (string) $name;
    }
    ksort($set);
    $html = '';
    foreach ($set as $n => $name) {
        $html .= '<a href="' . esc_url(s118_sheet_url($name)) . '"' . ($name === $now ? ' aria-current="true"' : '') . ' aria-label="' . esc_attr($name) . '">' . ($n ?: esc_html($name)) . '</a>';
    }
    return $html === '' ? '' : '<nav class="s118-leafing" aria-label="Chọn vòng đấu">' . $html . '</nav>';
}

function s118_listing(array $items): string
{
    $html = '';
    foreach (s118_event_days($items) as $day => $list) {
        $html .= '<section class="s118-listing"><h3>' . esc_html(s118_day_label((string) $day)) . '</h3>' . implode('', array_map('s118_ui_event', $list)) . '</section>';
    }
    return $html;
}

function s118_opening(string $round, array $items): string
{
    usort($items, fn ($a, $b) => $a['ts'] <=> $b['ts']);
    $first = $items[0];
    $last = $items[count($items) - 1];
    $days = count(s118_event_days($items));
    $when = fn (array $e) => s118_time('H:i', $e['ts']) . ' ' . mb_strtolower(s118_weekday(s118_time('Y-m-d', $e['ts']))) . ' ' . s118_time('d/m', $e['ts']);
    $pair = fn (array $e) => $e['home']['name'] . ' – ' . $e['away']['name'];
    $late = count(array_filter($items, fn ($e) => (int) s118_time('G', $e['ts']) < 6));
    return $round . ' có ' . count($items) . ' trận trải trong ' . $days . ' ngày theo giờ Việt Nam. ' . $pair($first) . ' đá sớm nhất, lúc ' . $when($first) . '. ' . ($last['ts'] > $first['ts'] ? $pair($last) . ' khép lại ' . mb_strtolower($round) . ' lúc ' . $when($last) . '. ' : '') . ($late ? $late . ' trận bắt đầu sau nửa đêm, nên ngày ghi trên lịch là ngày hôm sau ở Việt Nam.' : '');
}

function s118_when(array $e): string
{
    if ($e['state'] === 'ns') {
        return s118_time('d/m', $e['ts']);
    }
    if ($e['state'] !== 'ft' || s118_time('Y-m-d', $e['ts']) === s118_day()) {
        return $e['label'];
    }
    return s118_time(time() - $e['ts'] > 200 * DAY_IN_SECONDS ? 'd/m/y' : 'd/m', $e['ts']);
}
