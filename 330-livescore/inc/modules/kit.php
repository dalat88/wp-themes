<?php
defined('ABSPATH') || exit;

function s101_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s101-folio-head">' . s101_crumbs() . '<div class="s101-folio-top"><div><h1 class="s101-folio-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s101-folio-lead">' . esc_html($lead) . '</p>' : '') . '</div>' . $side . '</div></header>';
}

function s101_section(string $title, string $body, string $link = '', string $label = 'Xem tất cả', string $class = ''): string
{
    return $body === '' ? '' : '<section class="s101-section' . ($class !== '' ? ' ' . esc_attr($class) : '') . '"><header class="s101-section-head"><h2 class="s101-section-title">' . esc_html($title) . '</h2>' . ($link !== '' ? '<a class="s101-section-link" href="' . esc_url($link) . '">' . esc_html($label) . s101_icon('go', 16) . '</a>' : '') . '</header>' . $body . '</section>';
}

function s101_day_tail(string $tail, int $from, int $to): string
{
    if ($tail === '') {
        return s101_day();
    }
    return s101_day_ok($tail) && $tail >= s101_day($from) && $tail <= s101_day($to) ? $tail : '';
}

function s101_day_nav(string $key, string $day, int $from, int $to): string
{
    $html = '';
    foreach (range($from, $to) as $i) {
        $d = s101_day($i);
        $url = s101_view_link($key, $i === 0 ? '' : $d);
        $html .= '<a href="' . esc_url($url) . '"' . ($d === $day ? ' aria-current="date"' : '') . '><small>' . ($i === 0 ? 'Hôm nay' : s101_weekday($d, true)) . '</small><b>' . s101_time('d/m', s101_day_ts($d)) . '</b></a>';
    }
    return '<nav class="s101-daylist" aria-label="Chọn ngày" data-scroll>' . $html . '</nav>';
}

function s101_tabs(array $items, string $label): string
{
    $html = '';
    foreach ($items as [$name, $url, $here]) {
        $html .= $url === '' ? '' : '<a href="' . esc_url($url) . '"' . ($here ? ' aria-current="page"' : '') . '>' . esc_html($name) . '</a>';
    }
    return $html === '' ? '' : '<nav class="s101-tabrow" aria-label="' . esc_attr($label) . '" data-scroll>' . $html . '</nav>';
}

function s101_numbers(array $rows): string
{
    $html = '';
    foreach ($rows as [$name, $value]) {
        $html .= '<div class="s101-number' . (mb_strlen((string) $value) > 9 ? ' s101-number-text' : '') . '"><dt>' . esc_html($name) . '</dt><dd>' . esc_html((string) $value) . '</dd></div>';
    }
    return '<dl class="s101-figures">' . $html . '</dl>';
}

function s101_meter(float $part, string $name, string $value = ''): string
{
    $part = max(0, min(100, $part));
    return '<div class="s101-meter"><span class="s101-meter-name">' . esc_html($name) . '</span><meter min="0" max="100" value="' . round($part, 1) . '">' . round($part) . '%</meter><b>' . esc_html($value !== '' ? $value : round($part) . '%') . '</b></div>';
}

function s101_table(array $heads, array $rows, string $class = '', string $caption = ''): string
{
    $head = $body = '';
    foreach ($heads as $h) {
        $head .= '<th scope="col">' . esc_html($h) . '</th>';
    }
    foreach ($rows as $row) {
        $body .= '<tr>';
        foreach (array_values($row) as $i => $cell) {
            $body .= $i === 0 ? '<th scope="row">' . $cell . '</th>' : '<td>' . $cell . '</td>';
        }
        $body .= '</tr>';
    }
    return '<div class="s101-scroller"><table class="s101-table' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . ($caption !== '' ? '<caption>' . esc_html($caption) . '</caption>' : '') . '<thead><tr>' . $head . '</tr></thead><tbody>' . $body . '</tbody></table></div>';
}

function s101_who(array $who, int $size = 24): string
{
    $name = s101_logo($who, $size) . '<span>' . esc_html((string) $who['name']) . '</span>';
    return ($who['url'] ?? '') !== '' ? '<a class="s101-writer" href="' . esc_url($who['url']) . '">' . $name . '</a>' : '<span class="s101-writer">' . $name . '</span>';
}

function s101_form_marks(array $marks): string
{
    $html = '';
    foreach ($marks as $m) {
        $m = strtoupper((string) $m);
        if (isset(array('W' => 1, 'D' => 1, 'L' => 1)[$m])) {
            $html .= '<li class="s101-markbit-' . strtolower($m) . '">' . array('W' => 'T', 'D' => 'H', 'L' => 'B')[$m] . '<span class="s101-sr">' . array('W' => ' thắng', 'D' => ' hoà', 'L' => ' thua')[$m] . '</span></li>';
        }
    }
    return $html === '' ? '<span class="s101-vacant">–</span>' : '<ol class="s101-marks">' . $html . '</ol>';
}

function s101_post_grid(array $posts, string $class = ''): string
{
    return $posts ? '<div class="s101-articles' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . implode('', array_map('s101_ui_post', $posts)) . '</div>' : '';
}
