<?php
defined('ABSPATH') || exit;

function s166_section(string $title, string $body, string $link = '', string $label = 'Xem tất cả', string $class = ''): string
{
    return $body === '' ? '' : '<section class="s166-section' . ($class !== '' ? ' ' . esc_attr($class) : '') . '"><header class="s166-section-head"><h2 class="s166-section-title">' . esc_html($title) . '</h2>' . ($link !== '' ? '<a class="s166-section-link" href="' . esc_url($link) . '">' . esc_html($label) . s166_icon('go', 16) . '</a>' : '') . '</header>' . $body . '</section>';
}

function s166_tabs(array $items, string $label): string
{
    $html = '';
    foreach ($items as [$name, $url, $here]) {
        $html .= $url === '' ? '' : '<a href="' . esc_url($url) . '"' . ($here ? ' aria-current="page"' : '') . '>' . esc_html($name) . '</a>';
    }
    return $html === '' ? '' : '<nav class="s166-tabrow" aria-label="' . esc_attr($label) . '" data-scroll>' . $html . '</nav>';
}

function s166_numbers(array $rows): string
{
    $html = '';
    foreach ($rows as [$name, $value]) {
        $html .= '<div class="s166-number' . (mb_strlen((string) $value) > 9 ? ' s166-number-text' : '') . '"><dt>' . esc_html($name) . '</dt><dd>' . esc_html((string) $value) . '</dd></div>';
    }
    return '<dl class="s166-figures">' . $html . '</dl>';
}

function s166_table(array $heads, array $rows, string $class = '', string $caption = ''): string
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
    return '<div class="s166-slider"><table class="s166-table' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . ($caption !== '' ? '<caption>' . esc_html($caption) . '</caption>' : '') . '<thead><tr>' . $head . '</tr></thead><tbody>' . $body . '</tbody></table></div>';
}

function s166_post_grid(array $posts, string $class = ''): string
{
    return $posts ? '<div class="s166-articles' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . implode('', array_map('s166_ui_post', $posts)) . '</div>' : '';
}
