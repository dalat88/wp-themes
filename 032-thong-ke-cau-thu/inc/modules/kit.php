<?php
defined('ABSPATH') || exit;

function s127_section(string $title, string $body, string $link = '', string $label = 'Xem tất cả', string $class = ''): string
{
    return $body === '' ? '' : '<section class="s127-section' . ($class !== '' ? ' ' . esc_attr($class) : '') . '"><header class="s127-section-head"><h2 class="s127-section-title">' . esc_html($title) . '</h2>' . ($link !== '' ? '<a class="s127-section-link" href="' . esc_url($link) . '">' . esc_html($label) . s127_icon('go', 16) . '</a>' : '') . '</header>' . $body . '</section>';
}

function s127_day_tail(string $tail, int $from, int $to): string
{
    if ($tail === '') {
        return s127_day();
    }
    return s127_day_ok($tail) && $tail >= s127_day($from) && $tail <= s127_day($to) ? $tail : '';
}

function s127_day_nav(string $key, string $day, int $from, int $to): string
{
    $html = '';
    foreach (range($from, $to) as $i) {
        $d = s127_day($i);
        $url = s127_view_link($key, $i === 0 ? '' : $d);
        $html .= '<a href="' . esc_url($url) . '"' . ($d === $day ? ' aria-current="date"' : '') . '><small>' . ($i === 0 ? 'Hôm nay' : s127_weekday($d, true)) . '</small><b>' . s127_time('d/m', s127_day_ts($d)) . '</b></a>';
    }
    return '<nav class="s127-daylist" aria-label="Chọn ngày" data-scroll>' . $html . '</nav>';
}

function s127_tabs(array $items, string $label): string
{
    $html = '';
    foreach ($items as [$name, $url, $here]) {
        $html .= $url === '' ? '' : '<a href="' . esc_url($url) . '"' . ($here ? ' aria-current="page"' : '') . '>' . esc_html($name) . '</a>';
    }
    return $html === '' ? '' : '<nav class="s127-tabrow" aria-label="' . esc_attr($label) . '" data-scroll>' . $html . '</nav>';
}

function s127_numbers(array $rows): string
{
    $html = '';
    foreach ($rows as [$name, $value]) {
        $html .= '<div class="s127-number' . (mb_strlen((string) $value) > 9 ? ' s127-number-text' : '') . '"><dt>' . esc_html($name) . '</dt><dd>' . esc_html((string) $value) . '</dd></div>';
    }
    return '<dl class="s127-numset">' . $html . '</dl>';
}

function s127_meter(float $part, string $name, string $value = ''): string
{
    $part = max(0, min(100, $part));
    return '<div class="s127-meter"><span class="s127-meter-name">' . esc_html($name) . '</span><meter min="0" max="100" value="' . round($part, 1) . '">' . round($part) . '%</meter><b>' . esc_html($value !== '' ? $value : round($part) . '%') . '</b></div>';
}

function s127_table(array $heads, array $rows, string $class = '', string $caption = ''): string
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
    return '<div class="s127-swipe"><table class="s127-table' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . ($caption !== '' ? '<caption>' . esc_html($caption) . '</caption>' : '') . '<thead><tr>' . $head . '</tr></thead><tbody>' . $body . '</tbody></table></div>';
}

function s127_who(array $who, int $size = 24): string
{
    $name = s127_logo($who, $size) . '<span>' . esc_html((string) $who['name']) . '</span>';
    return ($who['url'] ?? '') !== '' ? '<a class="s127-sender" href="' . esc_url($who['url']) . '">' . $name . '</a>' : '<span class="s127-sender">' . $name . '</span>';
}

function s127_form_marks(array $marks): string
{
    $html = '';
    foreach ($marks as $m) {
        $m = strtoupper((string) $m);
        if (isset(array('W' => 1, 'D' => 1, 'L' => 1)[$m])) {
            $html .= '<li class="s127-sign-' . strtolower($m) . '">' . array('W' => 'T', 'D' => 'H', 'L' => 'B')[$m] . '<span class="s127-sr">' . array('W' => ' thắng', 'D' => ' hoà', 'L' => ' thua')[$m] . '</span></li>';
        }
    }
    return $html === '' ? '<span class="s127-zero">–</span>' : '<ol class="s127-marks">' . $html . '</ol>';
}

function s127_post_grid(array $posts, string $class = ''): string
{
    return $posts ? '<div class="s127-writings' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . implode('', array_map('s127_ui_post', $posts)) . '</div>' : '';
}
