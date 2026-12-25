<?php
defined('ABSPATH') || exit;

function s278_section(string $title, string $body, string $link = '', string $label = 'Xem tất cả', string $class = ''): string
{
    return $body === '' ? '' : '<section class="s278-section' . ($class !== '' ? ' ' . esc_attr($class) : '') . '"><header class="s278-section-head"><h2 class="s278-section-title">' . esc_html($title) . '</h2>' . ($link !== '' ? '<a class="s278-section-link" href="' . esc_url($link) . '">' . esc_html($label) . s278_icon('go', 16) . '</a>' : '') . '</header>' . $body . '</section>';
}

function s278_tabs(array $items, string $label): string
{
    $html = '';
    foreach ($items as [$name, $url, $here]) {
        $html .= $url === '' ? '' : '<a href="' . esc_url($url) . '"' . ($here ? ' aria-current="page"' : '') . '>' . esc_html($name) . '</a>';
    }
    return $html === '' ? '' : '<nav class="s278-tabline" aria-label="' . esc_attr($label) . '" data-scroll>' . $html . '</nav>';
}

function s278_numbers(array $rows): string
{
    $html = '';
    foreach ($rows as [$name, $value]) {
        $html .= '<div class="s278-number' . (mb_strlen((string) $value) > 9 ? ' s278-number-text' : '') . '"><dt>' . esc_html($name) . '</dt><dd>' . esc_html((string) $value) . '</dd></div>';
    }
    return '<dl class="s278-counts">' . $html . '</dl>';
}

function s278_table(array $heads, array $rows, string $class = '', string $caption = ''): string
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
    return '<div class="s278-swipe"><table class="s278-table' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . ($caption !== '' ? '<caption>' . esc_html($caption) . '</caption>' : '') . '<thead><tr>' . $head . '</tr></thead><tbody>' . $body . '</tbody></table></div>';
}

function s278_who(array $who, int $size = 24): string
{
    $name = s278_logo($who, $size) . '<span>' . esc_html((string) $who['name']) . '</span>';
    return ($who['url'] ?? '') !== '' ? '<a class="s278-speaker" href="' . esc_url($who['url']) . '">' . $name . '</a>' : '<span class="s278-speaker">' . $name . '</span>';
}

function s278_form_marks(array $marks): string
{
    $html = '';
    foreach ($marks as $m) {
        $m = strtoupper((string) $m);
        if (isset(array('W' => 1, 'D' => 1, 'L' => 1)[$m])) {
            $html .= '<li class="s278-badge-' . strtolower($m) . '">' . array('W' => 'T', 'D' => 'H', 'L' => 'B')[$m] . '<span class="s278-sr">' . array('W' => ' thắng', 'D' => ' hoà', 'L' => ' thua')[$m] . '</span></li>';
        }
    }
    return $html === '' ? '<span class="s278-blankbox">–</span>' : '<ol class="s278-marks">' . $html . '</ol>';
}

function s278_post_grid(array $posts, string $class = ''): string
{
    return $posts ? '<div class="s278-newslist' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . implode('', array_map('s278_ui_post', $posts)) . '</div>' : '';
}

function s278_small_first(string $text): string
{
    return preg_match('/^\p{Lu}{2}/u', $text) ? $text : mb_strtolower(mb_substr($text, 0, 1)) . mb_substr($text, 1);
}
