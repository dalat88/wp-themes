<?php
defined('ABSPATH') || exit;

function s151_section(string $title, string $body, string $link = '', string $label = 'Xem tất cả', string $class = ''): string
{
    return $body === '' ? '' : '<section class="s151-section' . ($class !== '' ? ' ' . esc_attr($class) : '') . '"><header class="s151-section-head"><h2 class="s151-section-title">' . esc_html($title) . '</h2>' . ($link !== '' ? '<a class="s151-section-link" href="' . esc_url($link) . '">' . esc_html($label) . s151_icon('go', 16) . '</a>' : '') . '</header>' . $body . '</section>';
}

function s151_day_nav(string $key, string $day, int $from, int $to): string
{
    $html = '';
    foreach (range($from, $to) as $i) {
        $d = s151_day($i);
        $url = s151_view_link($key, $i === 0 ? '' : $d);
        $html .= '<a href="' . esc_url($url) . '"' . ($d === $day ? ' aria-current="date"' : '') . '><small>' . ($i === 0 ? 'Hôm nay' : s151_weekday($d, true)) . '</small><b>' . s151_time('d/m', s151_day_ts($d)) . '</b></a>';
    }
    return '<nav class="s151-daybar" aria-label="Chọn ngày" data-scroll>' . $html . '</nav>';
}

function s151_tabs(array $items, string $label): string
{
    $html = '';
    foreach ($items as [$name, $url, $here]) {
        $html .= $url === '' ? '' : '<a href="' . esc_url($url) . '"' . ($here ? ' aria-current="page"' : '') . '>' . esc_html($name) . '</a>';
    }
    return $html === '' ? '' : '<nav class="s151-tabset" aria-label="' . esc_attr($label) . '" data-scroll>' . $html . '</nav>';
}

function s151_numbers(array $rows): string
{
    $html = '';
    foreach ($rows as [$name, $value]) {
        $html .= '<div class="s151-number' . (mb_strlen((string) $value) > 9 ? ' s151-number-text' : '') . '"><dt>' . esc_html($name) . '</dt><dd>' . esc_html((string) $value) . '</dd></div>';
    }
    return '<dl class="s151-numerals">' . $html . '</dl>';
}

function s151_table(array $heads, array $rows, string $class = '', string $caption = ''): string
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
    return '<div class="s151-roll"><table class="s151-table' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . ($caption !== '' ? '<caption>' . esc_html($caption) . '</caption>' : '') . '<thead><tr>' . $head . '</tr></thead><tbody>' . $body . '</tbody></table></div>';
}

function s151_post_grid(array $posts, string $class = ''): string
{
    return $posts ? '<div class="s151-newslist' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . implode('', array_map('s151_ui_post', $posts)) . '</div>' : '';
}
