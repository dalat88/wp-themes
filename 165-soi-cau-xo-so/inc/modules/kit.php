<?php
defined('ABSPATH') || exit;

function s159_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s159-sheetpage-head">' . s159_crumbs() . '<div class="s159-sheetpage-top"><div><h1 class="s159-sheetpage-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s159-sheetpage-lead">' . esc_html($lead) . '</p>' : '') . '</div>' . $side . '</div></header>';
}

function s159_section(string $title, string $body, string $link = '', string $label = 'Xem tất cả', string $class = ''): string
{
    return $body === '' ? '' : '<section class="s159-section' . ($class !== '' ? ' ' . esc_attr($class) : '') . '"><header class="s159-section-head"><h2 class="s159-section-title">' . esc_html($title) . '</h2>' . ($link !== '' ? '<a class="s159-section-link" href="' . esc_url($link) . '">' . esc_html($label) . s159_icon('go', 16) . '</a>' : '') . '</header>' . $body . '</section>';
}

function s159_day_nav(string $key, string $day, int $from, int $to): string
{
    $html = '';
    foreach (range($from, $to) as $i) {
        $d = s159_day($i);
        $url = s159_view_link($key, $i === 0 ? '' : $d);
        $html .= '<a href="' . esc_url($url) . '"' . ($d === $day ? ' aria-current="date"' : '') . '><small>' . ($i === 0 ? 'Hôm nay' : s159_weekday($d, true)) . '</small><b>' . s159_time('d/m', s159_day_ts($d)) . '</b></a>';
    }
    return '<nav class="s159-dayset" aria-label="Chọn ngày" data-scroll>' . $html . '</nav>';
}

function s159_tabs(array $items, string $label): string
{
    $html = '';
    foreach ($items as [$name, $url, $here]) {
        $html .= $url === '' ? '' : '<a href="' . esc_url($url) . '"' . ($here ? ' aria-current="page"' : '') . '>' . esc_html($name) . '</a>';
    }
    return $html === '' ? '' : '<nav class="s159-tabline" aria-label="' . esc_attr($label) . '" data-scroll>' . $html . '</nav>';
}

function s159_numbers(array $rows): string
{
    $html = '';
    foreach ($rows as [$name, $value]) {
        $html .= '<div class="s159-number' . (mb_strlen((string) $value) > 9 ? ' s159-number-text' : '') . '"><dt>' . esc_html($name) . '</dt><dd>' . esc_html((string) $value) . '</dd></div>';
    }
    return '<dl class="s159-numerals">' . $html . '</dl>';
}

function s159_table(array $heads, array $rows, string $class = '', string $caption = ''): string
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
    return '<div class="s159-slider"><table class="s159-table' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . ($caption !== '' ? '<caption>' . esc_html($caption) . '</caption>' : '') . '<thead><tr>' . $head . '</tr></thead><tbody>' . $body . '</tbody></table></div>';
}

function s159_post_grid(array $posts, string $class = ''): string
{
    return $posts ? '<div class="s159-articles' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . implode('', array_map('s159_ui_post', $posts)) . '</div>' : '';
}
