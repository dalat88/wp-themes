<?php
defined('ABSPATH') || exit;

function s269_section(string $title, string $body, string $link = '', string $label = 'Xem tất cả', string $class = ''): string
{
    return $body === '' ? '' : '<section class="s269-section' . ($class !== '' ? ' ' . esc_attr($class) : '') . '"><header class="s269-section-head"><h2 class="s269-section-title">' . esc_html($title) . '</h2>' . ($link !== '' ? '<a class="s269-section-link" href="' . esc_url($link) . '">' . esc_html($label) . s269_icon('go', 16) . '</a>' : '') . '</header>' . $body . '</section>';
}

function s269_tabs(array $items, string $label): string
{
    $html = '';
    foreach ($items as [$name, $url, $here]) {
        $html .= $url === '' ? '' : '<a href="' . esc_url($url) . '"' . ($here ? ' aria-current="page"' : '') . '>' . esc_html($name) . '</a>';
    }
    return $html === '' ? '' : '<nav class="s269-switches" aria-label="' . esc_attr($label) . '" data-scroll>' . $html . '</nav>';
}

function s269_numbers(array $rows): string
{
    $html = '';
    foreach ($rows as [$name, $value]) {
        $html .= '<div class="s269-number' . (mb_strlen((string) $value) > 9 ? ' s269-number-text' : '') . '"><dt>' . esc_html($name) . '</dt><dd>' . esc_html((string) $value) . '</dd></div>';
    }
    return '<dl class="s269-statnums">' . $html . '</dl>';
}

function s269_meter(float $part, string $name, string $value = ''): string
{
    $part = max(0, min(100, $part));
    return '<div class="s269-meter"><span class="s269-meter-name">' . esc_html($name) . '</span><meter min="0" max="100" value="' . round($part, 1) . '">' . round($part) . '%</meter><b>' . esc_html($value !== '' ? $value : round($part) . '%') . '</b></div>';
}

function s269_table(array $heads, array $rows, string $class = '', string $caption = ''): string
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
    return '<div class="s269-scroller"><table class="s269-table' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . ($caption !== '' ? '<caption>' . esc_html($caption) . '</caption>' : '') . '<thead><tr>' . $head . '</tr></thead><tbody>' . $body . '</tbody></table></div>';
}

function s269_who(array $who, int $size = 24): string
{
    $name = s269_logo($who, $size) . '<span>' . esc_html((string) $who['name']) . '</span>';
    return ($who['url'] ?? '') !== '' ? '<a class="s269-author" href="' . esc_url($who['url']) . '">' . $name . '</a>' : '<span class="s269-author">' . $name . '</span>';
}

function s269_form_marks(array $marks): string
{
    $html = '';
    foreach ($marks as $m) {
        $m = strtoupper((string) $m);
        if (isset(array('W' => 1, 'D' => 1, 'L' => 1)[$m])) {
            $html .= '<li class="s269-markbit-' . strtolower($m) . '">' . array('W' => 'T', 'D' => 'H', 'L' => 'B')[$m] . '<span class="s269-sr">' . array('W' => ' thắng', 'D' => ' hoà', 'L' => ' thua')[$m] . '</span></li>';
        }
    }
    return $html === '' ? '<span class="s269-void">–</span>' : '<ol class="s269-marks">' . $html . '</ol>';
}

function s269_post_grid(array $posts, string $class = ''): string
{
    return $posts ? '<div class="s269-writings' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . implode('', array_map('s269_ui_post', $posts)) . '</div>' : '';
}

function s269_small_first(string $text): string
{
    return preg_match('/^\p{Lu}{2}/u', $text) ? $text : mb_strtolower(mb_substr($text, 0, 1)) . mb_substr($text, 1);
}
