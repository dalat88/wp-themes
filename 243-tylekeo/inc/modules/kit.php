<?php
defined('ABSPATH') || exit;

function s223_section(string $title, string $body, string $link = '', string $label = 'Xem tất cả', string $class = ''): string
{
    return $body === '' ? '' : '<section class="s223-section' . ($class !== '' ? ' ' . esc_attr($class) : '') . '"><header class="s223-section-head"><h2 class="s223-section-title">' . esc_html($title) . '</h2>' . ($link !== '' ? '<a class="s223-section-link" href="' . esc_url($link) . '">' . esc_html($label) . s223_icon('go', 16) . '</a>' : '') . '</header>' . $body . '</section>';
}

function s223_day_tail(string $tail, int $from, int $to): string
{
    if ($tail === '') {
        return s223_day();
    }
    return s223_day_ok($tail) && $tail >= s223_day($from) && $tail <= s223_day($to) ? $tail : '';
}

function s223_day_nav(string $key, string $day, int $from, int $to): string
{
    $html = '';
    foreach (range($from, $to) as $i) {
        $d = s223_day($i);
        $url = s223_view_link($key, $i === 0 ? '' : $d);
        $html .= '<a href="' . esc_url($url) . '"' . ($d === $day ? ' aria-current="date"' : '') . '><small>' . ($i === 0 ? 'Hôm nay' : s223_weekday($d, true)) . '</small><b>' . s223_time('d/m', s223_day_ts($d)) . '</b></a>';
    }
    return '<nav class="s223-calendar" aria-label="Chọn ngày" data-scroll>' . $html . '</nav>';
}

function s223_tabs(array $items, string $label): string
{
    $html = '';
    foreach ($items as [$name, $url, $here]) {
        $html .= $url === '' ? '' : '<a href="' . esc_url($url) . '"' . ($here ? ' aria-current="page"' : '') . '>' . esc_html($name) . '</a>';
    }
    return $html === '' ? '' : '<nav class="s223-segments" aria-label="' . esc_attr($label) . '" data-scroll>' . $html . '</nav>';
}

function s223_numbers(array $rows): string
{
    $html = '';
    foreach ($rows as [$name, $value]) {
        $html .= '<div class="s223-number' . (mb_strlen((string) $value) > 9 ? ' s223-number-text' : '') . '"><dt>' . esc_html($name) . '</dt><dd>' . esc_html((string) $value) . '</dd></div>';
    }
    return '<dl class="s223-figures">' . $html . '</dl>';
}

function s223_table(array $heads, array $rows, string $class = '', string $caption = ''): string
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
    return '<div class="s223-glide"><table class="s223-table' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . ($caption !== '' ? '<caption>' . esc_html($caption) . '</caption>' : '') . '<thead><tr>' . $head . '</tr></thead><tbody>' . $body . '</tbody></table></div>';
}

function s223_who(array $who, int $size = 24): string
{
    $name = s223_logo($who, $size) . '<span>' . esc_html((string) $who['name']) . '</span>';
    return ($who['url'] ?? '') !== '' ? '<a class="s223-sender" href="' . esc_url($who['url']) . '">' . $name . '</a>' : '<span class="s223-sender">' . $name . '</span>';
}

function s223_form_marks(array $marks): string
{
    $html = '';
    foreach ($marks as $m) {
        $m = strtoupper((string) $m);
        if (isset(array('W' => 1, 'D' => 1, 'L' => 1)[$m])) {
            $html .= '<li class="s223-badge-' . strtolower($m) . '">' . array('W' => 'T', 'D' => 'H', 'L' => 'B')[$m] . '<span class="s223-sr">' . array('W' => ' thắng', 'D' => ' hoà', 'L' => ' thua')[$m] . '</span></li>';
        }
    }
    return $html === '' ? '<span class="s223-blankbox">–</span>' : '<ol class="s223-marks">' . $html . '</ol>';
}

function s223_post_grid(array $posts, string $class = ''): string
{
    return $posts ? '<div class="s223-pieces' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . implode('', array_map('s223_ui_post', $posts)) . '</div>' : '';
}

function s223_small_first(string $text): string
{
    return preg_match('/^\p{Lu}{2}/u', $text) ? $text : mb_strtolower(mb_substr($text, 0, 1)) . mb_substr($text, 1);
}
