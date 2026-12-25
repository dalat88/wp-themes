<?php
defined('ABSPATH') || exit;

function s152_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s152-document-head">' . s152_crumbs() . '<div class="s152-document-top"><div><h1 class="s152-document-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s152-document-lead">' . esc_html($lead) . '</p>' : '') . '</div>' . $side . '</div></header>';
}

function s152_section(string $title, string $body, string $link = '', string $label = 'Xem tất cả', string $class = ''): string
{
    return $body === '' ? '' : '<section class="s152-section' . ($class !== '' ? ' ' . esc_attr($class) : '') . '"><header class="s152-section-head"><h2 class="s152-section-title">' . esc_html($title) . '</h2>' . ($link !== '' ? '<a class="s152-section-link" href="' . esc_url($link) . '">' . esc_html($label) . s152_icon('go', 16) . '</a>' : '') . '</header>' . $body . '</section>';
}

function s152_day_nav(string $key, string $day, int $from, int $to): string
{
    $html = '';
    foreach (range($from, $to) as $i) {
        $d = s152_day($i);
        $url = s152_view_link($key, $i === 0 ? '' : $d);
        $html .= '<a href="' . esc_url($url) . '"' . ($d === $day ? ' aria-current="date"' : '') . '><small>' . ($i === 0 ? 'Hôm nay' : s152_weekday($d, true)) . '</small><b>' . s152_time('d/m', s152_day_ts($d)) . '</b></a>';
    }
    return '<nav class="s152-weekbar" aria-label="Chọn ngày" data-scroll>' . $html . '</nav>';
}

function s152_tabs(array $items, string $label): string
{
    $html = '';
    foreach ($items as [$name, $url, $here]) {
        $html .= $url === '' ? '' : '<a href="' . esc_url($url) . '"' . ($here ? ' aria-current="page"' : '') . '>' . esc_html($name) . '</a>';
    }
    return $html === '' ? '' : '<nav class="s152-tabline" aria-label="' . esc_attr($label) . '" data-scroll>' . $html . '</nav>';
}

function s152_numbers(array $rows): string
{
    $html = '';
    foreach ($rows as [$name, $value]) {
        $html .= '<div class="s152-number' . (mb_strlen((string) $value) > 9 ? ' s152-number-text' : '') . '"><dt>' . esc_html($name) . '</dt><dd>' . esc_html((string) $value) . '</dd></div>';
    }
    return '<dl class="s152-numset">' . $html . '</dl>';
}

function s152_table(array $heads, array $rows, string $class = '', string $caption = ''): string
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
    return '<div class="s152-swipe"><table class="s152-table' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . ($caption !== '' ? '<caption>' . esc_html($caption) . '</caption>' : '') . '<thead><tr>' . $head . '</tr></thead><tbody>' . $body . '</tbody></table></div>';
}

function s152_post_grid(array $posts, string $class = ''): string
{
    return $posts ? '<div class="s152-pieces' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . implode('', array_map('s152_ui_post', $posts)) . '</div>' : '';
}
