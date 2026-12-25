<?php
defined('ABSPATH') || exit;

function s204_section(string $title, string $body, string $link = '', string $label = 'Xem tất cả', string $class = ''): string
{
    return $body === '' ? '' : '<section class="s204-section' . ($class !== '' ? ' ' . esc_attr($class) : '') . '"><header class="s204-section-head"><h2 class="s204-section-title">' . esc_html($title) . '</h2>' . ($link !== '' ? '<a class="s204-section-link" href="' . esc_url($link) . '">' . esc_html($label) . s204_icon('go', 16) . '</a>' : '') . '</header>' . $body . '</section>';
}

function s204_day_tail(string $tail, int $from, int $to): string
{
    if ($tail === '') {
        return s204_day();
    }
    return s204_day_ok($tail) && $tail >= s204_day($from) && $tail <= s204_day($to) ? $tail : '';
}

function s204_day_nav(string $key, string $day, int $from, int $to): string
{
    $html = '';
    foreach (range($from, $to) as $i) {
        $d = s204_day($i);
        $url = s204_view_link($key, $i === 0 ? '' : $d);
        $html .= '<a href="' . esc_url($url) . '"' . ($d === $day ? ' aria-current="date"' : '') . '><small>' . ($i === 0 ? 'Hôm nay' : s204_weekday($d, true)) . '</small><b>' . s204_time('d/m', s204_day_ts($d)) . '</b></a>';
    }
    return '<nav class="s204-dayset" aria-label="Chọn ngày" data-scroll>' . $html . '</nav>';
}

function s204_tabs(array $items, string $label): string
{
    $html = '';
    foreach ($items as [$name, $url, $here]) {
        $html .= $url === '' ? '' : '<a href="' . esc_url($url) . '"' . ($here ? ' aria-current="page"' : '') . '>' . esc_html($name) . '</a>';
    }
    return $html === '' ? '' : '<nav class="s204-segments" aria-label="' . esc_attr($label) . '" data-scroll>' . $html . '</nav>';
}

function s204_numbers(array $rows): string
{
    $html = '';
    foreach ($rows as [$name, $value]) {
        $html .= '<div class="s204-number' . (mb_strlen((string) $value) > 9 ? ' s204-number-text' : '') . '"><dt>' . esc_html($name) . '</dt><dd>' . esc_html((string) $value) . '</dd></div>';
    }
    return '<dl class="s204-numerals">' . $html . '</dl>';
}

function s204_table(array $heads, array $rows, string $class = '', string $caption = ''): string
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
    return '<div class="s204-glide"><table class="s204-table' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . ($caption !== '' ? '<caption>' . esc_html($caption) . '</caption>' : '') . '<thead><tr>' . $head . '</tr></thead><tbody>' . $body . '</tbody></table></div>';
}

function s204_who(array $who, int $size = 24): string
{
    $name = s204_logo($who, $size) . '<span>' . esc_html((string) $who['name']) . '</span>';
    return ($who['url'] ?? '') !== '' ? '<a class="s204-byname" href="' . esc_url($who['url']) . '">' . $name . '</a>' : '<span class="s204-byname">' . $name . '</span>';
}

function s204_form_marks(array $marks): string
{
    $html = '';
    foreach ($marks as $m) {
        $m = strtoupper((string) $m);
        if (isset(array('W' => 1, 'D' => 1, 'L' => 1)[$m])) {
            $html .= '<li class="s204-sign-' . strtolower($m) . '">' . array('W' => 'T', 'D' => 'H', 'L' => 'B')[$m] . '<span class="s204-sr">' . array('W' => ' thắng', 'D' => ' hoà', 'L' => ' thua')[$m] . '</span></li>';
        }
    }
    return $html === '' ? '<span class="s204-zero">–</span>' : '<ol class="s204-marks">' . $html . '</ol>';
}

function s204_post_grid(array $posts, string $class = ''): string
{
    return $posts ? '<div class="s204-pieces' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . implode('', array_map('s204_ui_post', $posts)) . '</div>' : '';
}

function s204_small_first(string $text): string
{
    return preg_match('/^\p{Lu}{2}/u', $text) ? $text : mb_strtolower(mb_substr($text, 0, 1)) . mb_substr($text, 1);
}
