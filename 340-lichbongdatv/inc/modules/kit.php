<?php
defined('ABSPATH') || exit;

function s219_section(string $title, string $body, string $link = '', string $label = 'Xem tất cả', string $class = ''): string
{
    return $body === '' ? '' : '<section class="s219-section' . ($class !== '' ? ' ' . esc_attr($class) : '') . '"><header class="s219-section-head"><h2 class="s219-section-title">' . esc_html($title) . '</h2>' . ($link !== '' ? '<a class="s219-section-link" href="' . esc_url($link) . '">' . esc_html($label) . s219_icon('go', 16) . '</a>' : '') . '</header>' . $body . '</section>';
}

function s219_day_tail(string $tail, int $from, int $to): string
{
    if ($tail === '') {
        return s219_day();
    }
    return s219_day_ok($tail) && $tail >= s219_day($from) && $tail <= s219_day($to) ? $tail : '';
}

function s219_day_nav(string $key, string $day, int $from, int $to): string
{
    $html = '';
    foreach (range($from, $to) as $i) {
        $d = s219_day($i);
        $url = s219_view_link($key, $i === 0 ? '' : $d);
        $html .= '<a href="' . esc_url($url) . '"' . ($d === $day ? ' aria-current="date"' : '') . '><small>' . ($i === 0 ? 'Hôm nay' : s219_weekday($d, true)) . '</small><b>' . s219_time('d/m', s219_day_ts($d)) . '</b></a>';
    }
    return '<nav class="s219-dates" aria-label="Chọn ngày" data-scroll>' . $html . '</nav>';
}

function s219_tabs(array $items, string $label): string
{
    $html = '';
    foreach ($items as [$name, $url, $here]) {
        $html .= $url === '' ? '' : '<a href="' . esc_url($url) . '"' . ($here ? ' aria-current="page"' : '') . '>' . esc_html($name) . '</a>';
    }
    return $html === '' ? '' : '<nav class="s219-tabset" aria-label="' . esc_attr($label) . '" data-scroll>' . $html . '</nav>';
}

function s219_numbers(array $rows): string
{
    $html = '';
    foreach ($rows as [$name, $value]) {
        $html .= '<div class="s219-number' . (mb_strlen((string) $value) > 9 ? ' s219-number-text' : '') . '"><dt>' . esc_html($name) . '</dt><dd>' . esc_html((string) $value) . '</dd></div>';
    }
    return '<dl class="s219-numerals">' . $html . '</dl>';
}

function s219_table(array $heads, array $rows, string $class = '', string $caption = ''): string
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
    return '<div class="s219-scroller"><table class="s219-table' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . ($caption !== '' ? '<caption>' . esc_html($caption) . '</caption>' : '') . '<thead><tr>' . $head . '</tr></thead><tbody>' . $body . '</tbody></table></div>';
}

function s219_who(array $who, int $size = 24): string
{
    $name = s219_logo($who, $size) . '<span>' . esc_html((string) $who['name']) . '</span>';
    return ($who['url'] ?? '') !== '' ? '<a class="s219-byname" href="' . esc_url($who['url']) . '">' . $name . '</a>' : '<span class="s219-byname">' . $name . '</span>';
}

function s219_form_marks(array $marks): string
{
    $html = '';
    foreach ($marks as $m) {
        $m = strtoupper((string) $m);
        if (isset(array('W' => 1, 'D' => 1, 'L' => 1)[$m])) {
            $html .= '<li class="s219-sign-' . strtolower($m) . '">' . array('W' => 'T', 'D' => 'H', 'L' => 'B')[$m] . '<span class="s219-sr">' . array('W' => ' thắng', 'D' => ' hoà', 'L' => ' thua')[$m] . '</span></li>';
        }
    }
    return $html === '' ? '<span class="s219-void">–</span>' : '<ol class="s219-marks">' . $html . '</ol>';
}

function s219_post_grid(array $posts, string $class = ''): string
{
    return $posts ? '<div class="s219-pieces' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . implode('', array_map('s219_ui_post', $posts)) . '</div>' : '';
}

function s219_small_first(string $text): string
{
    return preg_match('/^\p{Lu}{2}/u', $text) ? $text : mb_strtolower(mb_substr($text, 0, 1)) . mb_substr($text, 1);
}
