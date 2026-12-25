<?php
defined('ABSPATH') || exit;

function s240_section(string $title, string $body, string $link = '', string $label = 'Xem tất cả', string $class = ''): string
{
    return $body === '' ? '' : '<section class="s240-section' . ($class !== '' ? ' ' . esc_attr($class) : '') . '"><header class="s240-section-head"><h2 class="s240-section-title">' . esc_html($title) . '</h2>' . ($link !== '' ? '<a class="s240-section-link" href="' . esc_url($link) . '">' . esc_html($label) . s240_icon('go', 16) . '</a>' : '') . '</header>' . $body . '</section>';
}

function s240_tabs(array $items, string $label): string
{
    $html = '';
    foreach ($items as [$name, $url, $here]) {
        $html .= $url === '' ? '' : '<a href="' . esc_url($url) . '"' . ($here ? ' aria-current="page"' : '') . '>' . esc_html($name) . '</a>';
    }
    return $html === '' ? '' : '<nav class="s240-switches" aria-label="' . esc_attr($label) . '" data-scroll>' . $html . '</nav>';
}

function s240_numbers(array $rows): string
{
    $html = '';
    foreach ($rows as [$name, $value]) {
        $html .= '<div class="s240-number' . (mb_strlen((string) $value) > 9 ? ' s240-number-text' : '') . '"><dt>' . esc_html($name) . '</dt><dd>' . esc_html((string) $value) . '</dd></div>';
    }
    return '<dl class="s240-figures">' . $html . '</dl>';
}

function s240_meter(float $part, string $name, string $value = ''): string
{
    $part = max(0, min(100, $part));
    return '<div class="s240-meter"><span class="s240-meter-name">' . esc_html($name) . '</span><meter min="0" max="100" value="' . round($part, 1) . '">' . round($part) . '%</meter><b>' . esc_html($value !== '' ? $value : round($part) . '%') . '</b></div>';
}

function s240_table(array $heads, array $rows, string $class = '', string $caption = ''): string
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
    return '<div class="s240-scroller"><table class="s240-table' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . ($caption !== '' ? '<caption>' . esc_html($caption) . '</caption>' : '') . '<thead><tr>' . $head . '</tr></thead><tbody>' . $body . '</tbody></table></div>';
}

function s240_who(array $who, int $size = 24): string
{
    $name = s240_logo($who, $size) . '<span>' . esc_html((string) $who['name']) . '</span>';
    return ($who['url'] ?? '') !== '' ? '<a class="s240-byname" href="' . esc_url($who['url']) . '">' . $name . '</a>' : '<span class="s240-byname">' . $name . '</span>';
}

function s240_form_marks(array $marks): string
{
    $html = '';
    foreach ($marks as $m) {
        $m = strtoupper((string) $m);
        if (isset(array('W' => 1, 'D' => 1, 'L' => 1)[$m])) {
            $html .= '<li class="s240-sign-' . strtolower($m) . '">' . array('W' => 'T', 'D' => 'H', 'L' => 'B')[$m] . '<span class="s240-sr">' . array('W' => ' thắng', 'D' => ' hoà', 'L' => ' thua')[$m] . '</span></li>';
        }
    }
    return $html === '' ? '<span class="s240-void">–</span>' : '<ol class="s240-marks">' . $html . '</ol>';
}

function s240_post_grid(array $posts, string $class = ''): string
{
    return $posts ? '<div class="s240-writings' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . implode('', array_map('s240_ui_post', $posts)) . '</div>' : '';
}

function s240_small_first(string $text): string
{
    return preg_match('/^\p{Lu}{2}/u', $text) ? $text : mb_strtolower(mb_substr($text, 0, 1)) . mb_substr($text, 1);
}
