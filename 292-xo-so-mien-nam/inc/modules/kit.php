<?php
defined('ABSPATH') || exit;

function s154_section(string $title, string $body, string $link = '', string $label = 'Xem tất cả', string $class = ''): string
{
    return $body === '' ? '' : '<section class="s154-section' . ($class !== '' ? ' ' . esc_attr($class) : '') . '"><header class="s154-section-head"><h2 class="s154-section-title">' . esc_html($title) . '</h2>' . ($link !== '' ? '<a class="s154-section-link" href="' . esc_url($link) . '">' . esc_html($label) . s154_icon('go', 16) . '</a>' : '') . '</header>' . $body . '</section>';
}

function s154_day_nav(string $key, string $day, int $from, int $to): string
{
    $html = '';
    foreach (range($from, $to) as $i) {
        $d = s154_day($i);
        $url = s154_view_link($key, $i === 0 ? '' : $d);
        $html .= '<a href="' . esc_url($url) . '"' . ($d === $day ? ' aria-current="date"' : '') . '><small>' . ($i === 0 ? 'Hôm nay' : s154_weekday($d, true)) . '</small><b>' . s154_time('d/m', s154_day_ts($d)) . '</b></a>';
    }
    return '<nav class="s154-daylist" aria-label="Chọn ngày" data-scroll>' . $html . '</nav>';
}

function s154_tabs(array $items, string $label): string
{
    $html = '';
    foreach ($items as [$name, $url, $here]) {
        $html .= $url === '' ? '' : '<a href="' . esc_url($url) . '"' . ($here ? ' aria-current="page"' : '') . '>' . esc_html($name) . '</a>';
    }
    return $html === '' ? '' : '<nav class="s154-tabrow" aria-label="' . esc_attr($label) . '" data-scroll>' . $html . '</nav>';
}

function s154_numbers(array $rows): string
{
    $html = '';
    foreach ($rows as [$name, $value]) {
        $html .= '<div class="s154-number' . (mb_strlen((string) $value) > 9 ? ' s154-number-text' : '') . '"><dt>' . esc_html($name) . '</dt><dd>' . esc_html((string) $value) . '</dd></div>';
    }
    return '<dl class="s154-counts">' . $html . '</dl>';
}

function s154_table(array $heads, array $rows, string $class = '', string $caption = ''): string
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
    return '<div class="s154-slider"><table class="s154-table' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . ($caption !== '' ? '<caption>' . esc_html($caption) . '</caption>' : '') . '<thead><tr>' . $head . '</tr></thead><tbody>' . $body . '</tbody></table></div>';
}

function s154_post_grid(array $posts, string $class = ''): string
{
    return $posts ? '<div class="s154-stories' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . implode('', array_map('s154_ui_post', $posts)) . '</div>' : '';
}
