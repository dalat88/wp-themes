<?php
defined('ABSPATH') || exit;

function s271_section(string $title, string $body, string $link = '', string $label = 'Xem tất cả', string $class = ''): string
{
    return $body === '' ? '' : '<section class="s271-section' . ($class !== '' ? ' ' . esc_attr($class) : '') . '"><header class="s271-section-head"><h2 class="s271-section-title">' . esc_html($title) . '</h2>' . ($link !== '' ? '<a class="s271-section-link" href="' . esc_url($link) . '">' . esc_html($label) . s271_icon('go', 16) . '</a>' : '') . '</header>' . $body . '</section>';
}

function s271_tabs(array $items, string $label): string
{
    $html = '';
    foreach ($items as [$name, $url, $here]) {
        $html .= $url === '' ? '' : '<a href="' . esc_url($url) . '"' . ($here ? ' aria-current="page"' : '') . '>' . esc_html($name) . '</a>';
    }
    return $html === '' ? '' : '<nav class="s271-segments" aria-label="' . esc_attr($label) . '" data-scroll>' . $html . '</nav>';
}

function s271_numbers(array $rows): string
{
    $html = '';
    foreach ($rows as [$name, $value]) {
        $html .= '<div class="s271-number' . (mb_strlen((string) $value) > 9 ? ' s271-number-text' : '') . '"><dt>' . esc_html($name) . '</dt><dd>' . esc_html((string) $value) . '</dd></div>';
    }
    return '<dl class="s271-digits">' . $html . '</dl>';
}

function s271_table(array $heads, array $rows, string $class = '', string $caption = ''): string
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
    return '<div class="s271-overflow"><table class="s271-table' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . ($caption !== '' ? '<caption>' . esc_html($caption) . '</caption>' : '') . '<thead><tr>' . $head . '</tr></thead><tbody>' . $body . '</tbody></table></div>';
}

function s271_who(array $who, int $size = 24): string
{
    $name = s271_logo($who, $size) . '<span>' . esc_html((string) $who['name']) . '</span>';
    return ($who['url'] ?? '') !== '' ? '<a class="s271-person" href="' . esc_url($who['url']) . '">' . $name . '</a>' : '<span class="s271-person">' . $name . '</span>';
}

function s271_form_marks(array $marks): string
{
    $html = '';
    foreach ($marks as $m) {
        $m = strtoupper((string) $m);
        if (isset(array('W' => 1, 'D' => 1, 'L' => 1)[$m])) {
            $html .= '<li class="s271-badge-' . strtolower($m) . '">' . array('W' => 'T', 'D' => 'H', 'L' => 'B')[$m] . '<span class="s271-sr">' . array('W' => ' thắng', 'D' => ' hoà', 'L' => ' thua')[$m] . '</span></li>';
        }
    }
    return $html === '' ? '<span class="s271-zero">–</span>' : '<ol class="s271-marks">' . $html . '</ol>';
}

function s271_post_grid(array $posts, string $class = ''): string
{
    return $posts ? '<div class="s271-postlist' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . implode('', array_map('s271_ui_post', $posts)) . '</div>' : '';
}

function s271_small_first(string $text): string
{
    return preg_match('/^\p{Lu}{2}/u', $text) ? $text : mb_strtolower(mb_substr($text, 0, 1)) . mb_substr($text, 1);
}
