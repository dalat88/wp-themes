<?php
defined('ABSPATH') || exit;

function s169_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s169-leaf-head">' . s169_crumbs() . '<div class="s169-leaf-top"><div><h1 class="s169-leaf-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s169-leaf-lead">' . esc_html($lead) . '</p>' : '') . '</div>' . $side . '</div></header>';
}

function s169_section(string $title, string $body, string $link = '', string $label = 'Xem tất cả', string $class = ''): string
{
    return $body === '' ? '' : '<section class="s169-section' . ($class !== '' ? ' ' . esc_attr($class) : '') . '"><header class="s169-section-head"><h2 class="s169-section-title">' . esc_html($title) . '</h2>' . ($link !== '' ? '<a class="s169-section-link" href="' . esc_url($link) . '">' . esc_html($label) . s169_icon('go', 16) . '</a>' : '') . '</header>' . $body . '</section>';
}

function s169_day_nav(string $key, string $day, int $from, int $to): string
{
    $html = '';
    foreach (range($from, $to) as $i) {
        $d = s169_day($i);
        $url = s169_view_link($key, $i === 0 ? '' : $d);
        $html .= '<a href="' . esc_url($url) . '"' . ($d === $day ? ' aria-current="date"' : '') . '><small>' . ($i === 0 ? 'Hôm nay' : s169_weekday($d, true)) . '</small><b>' . s169_time('d/m', s169_day_ts($d)) . '</b></a>';
    }
    return '<nav class="s169-calendar" aria-label="Chọn ngày" data-scroll>' . $html . '</nav>';
}

function s169_tabs(array $items, string $label): string
{
    $html = '';
    foreach ($items as [$name, $url, $here]) {
        $html .= $url === '' ? '' : '<a href="' . esc_url($url) . '"' . ($here ? ' aria-current="page"' : '') . '>' . esc_html($name) . '</a>';
    }
    return $html === '' ? '' : '<nav class="s169-panes" aria-label="' . esc_attr($label) . '" data-scroll>' . $html . '</nav>';
}

function s169_numbers(array $rows): string
{
    $html = '';
    foreach ($rows as [$name, $value]) {
        $html .= '<div class="s169-number' . (mb_strlen((string) $value) > 9 ? ' s169-number-text' : '') . '"><dt>' . esc_html($name) . '</dt><dd>' . esc_html((string) $value) . '</dd></div>';
    }
    return '<dl class="s169-numset">' . $html . '</dl>';
}

function s169_table(array $heads, array $rows, string $class = '', string $caption = ''): string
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
    return '<div class="s169-roll"><table class="s169-table' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . ($caption !== '' ? '<caption>' . esc_html($caption) . '</caption>' : '') . '<thead><tr>' . $head . '</tr></thead><tbody>' . $body . '</tbody></table></div>';
}

function s169_post_grid(array $posts, string $class = ''): string
{
    return $posts ? '<div class="s169-writings' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . implode('', array_map('s169_ui_post', $posts)) . '</div>' : '';
}
