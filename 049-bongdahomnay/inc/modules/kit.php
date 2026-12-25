<?php
defined('ABSPATH') || exit;

function s209_section(string $title, string $body, string $link = '', string $label = 'Xem tất cả', string $class = ''): string
{
    return $body === '' ? '' : '<section class="s209-section' . ($class !== '' ? ' ' . esc_attr($class) : '') . '"><header class="s209-section-head"><h2 class="s209-section-title">' . esc_html($title) . '</h2>' . ($link !== '' ? '<a class="s209-section-link" href="' . esc_url($link) . '">' . esc_html($label) . s209_icon('go', 16) . '</a>' : '') . '</header>' . $body . '</section>';
}

function s209_day_tail(string $tail, int $from, int $to): string
{
    if ($tail === '') {
        return s209_day();
    }
    return s209_day_ok($tail) && $tail >= s209_day($from) && $tail <= s209_day($to) ? $tail : '';
}

function s209_day_nav(string $key, string $day, int $from, int $to): string
{
    $html = '';
    foreach (range($from, $to) as $i) {
        $d = s209_day($i);
        $url = s209_view_link($key, $i === 0 ? '' : $d);
        $html .= '<a href="' . esc_url($url) . '"' . ($d === $day ? ' aria-current="date"' : '') . '><small>' . ($i === 0 ? 'Hôm nay' : s209_weekday($d, true)) . '</small><b>' . s209_time('d/m', s209_day_ts($d)) . '</b></a>';
    }
    return '<nav class="s209-daylist" aria-label="Chọn ngày" data-scroll>' . $html . '</nav>';
}

function s209_tabs(array $items, string $label): string
{
    $html = '';
    foreach ($items as [$name, $url, $here]) {
        $html .= $url === '' ? '' : '<a href="' . esc_url($url) . '"' . ($here ? ' aria-current="page"' : '') . '>' . esc_html($name) . '</a>';
    }
    return $html === '' ? '' : '<nav class="s209-tabrow" aria-label="' . esc_attr($label) . '" data-scroll>' . $html . '</nav>';
}

function s209_numbers(array $rows): string
{
    $html = '';
    foreach ($rows as [$name, $value]) {
        $html .= '<div class="s209-number' . (mb_strlen((string) $value) > 9 ? ' s209-number-text' : '') . '"><dt>' . esc_html($name) . '</dt><dd>' . esc_html((string) $value) . '</dd></div>';
    }
    return '<dl class="s209-numerals">' . $html . '</dl>';
}

function s209_table(array $heads, array $rows, string $class = '', string $caption = ''): string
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
    return '<div class="s209-swipe"><table class="s209-table' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . ($caption !== '' ? '<caption>' . esc_html($caption) . '</caption>' : '') . '<thead><tr>' . $head . '</tr></thead><tbody>' . $body . '</tbody></table></div>';
}

function s209_who(array $who, int $size = 24): string
{
    $name = s209_logo($who, $size) . '<span>' . esc_html((string) $who['name']) . '</span>';
    return ($who['url'] ?? '') !== '' ? '<a class="s209-byname" href="' . esc_url($who['url']) . '">' . $name . '</a>' : '<span class="s209-byname">' . $name . '</span>';
}

function s209_form_marks(array $marks): string
{
    $html = '';
    foreach ($marks as $m) {
        $m = strtoupper((string) $m);
        if (isset(array('W' => 1, 'D' => 1, 'L' => 1)[$m])) {
            $html .= '<li class="s209-check-' . strtolower($m) . '">' . array('W' => 'T', 'D' => 'H', 'L' => 'B')[$m] . '<span class="s209-sr">' . array('W' => ' thắng', 'D' => ' hoà', 'L' => ' thua')[$m] . '</span></li>';
        }
    }
    return $html === '' ? '<span class="s209-vacant">–</span>' : '<ol class="s209-marks">' . $html . '</ol>';
}

function s209_post_grid(array $posts, string $class = ''): string
{
    return $posts ? '<div class="s209-pieces' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . implode('', array_map('s209_ui_post', $posts)) . '</div>' : '';
}

function s209_small_first(string $text): string
{
    return preg_match('/^\p{Lu}{2}/u', $text) ? $text : mb_strtolower(mb_substr($text, 0, 1)) . mb_substr($text, 1);
}
