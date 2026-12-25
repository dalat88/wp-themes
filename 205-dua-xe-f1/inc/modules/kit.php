<?php
defined('ABSPATH') || exit;

function s180_section(string $title, string $body, string $link = '', string $label = 'Xem tất cả', string $class = ''): string
{
    return $body === '' ? '' : '<section class="s180-section' . ($class !== '' ? ' ' . esc_attr($class) : '') . '"><header class="s180-section-head"><h2 class="s180-section-title">' . esc_html($title) . '</h2>' . ($link !== '' ? '<a class="s180-section-link" href="' . esc_url($link) . '">' . esc_html($label) . s180_icon('go', 16) . '</a>' : '') . '</header>' . $body . '</section>';
}

function s180_day_tail(string $tail, int $from, int $to): string
{
    if ($tail === '') {
        return s180_day();
    }
    return s180_day_ok($tail) && $tail >= s180_day($from) && $tail <= s180_day($to) ? $tail : '';
}

function s180_day_nav(string $key, string $day, int $from, int $to): string
{
    $html = '';
    foreach (range($from, $to) as $i) {
        $d = s180_day($i);
        $url = s180_view_link($key, $i === 0 ? '' : $d);
        $html .= '<a href="' . esc_url($url) . '"' . ($d === $day ? ' aria-current="date"' : '') . '><small>' . ($i === 0 ? 'Hôm nay' : s180_weekday($d, true)) . '</small><b>' . s180_time('d/m', s180_day_ts($d)) . '</b></a>';
    }
    return '<nav class="s180-daybar" aria-label="Chọn ngày" data-scroll>' . $html . '</nav>';
}

function s180_numbers(array $rows): string
{
    $html = '';
    foreach ($rows as [$name, $value]) {
        $html .= '<div class="s180-number' . (mb_strlen((string) $value) > 9 ? ' s180-number-text' : '') . '"><dt>' . esc_html($name) . '</dt><dd>' . esc_html((string) $value) . '</dd></div>';
    }
    return '<dl class="s180-statnums">' . $html . '</dl>';
}

function s180_table(array $heads, array $rows, string $class = '', string $caption = ''): string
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
    return '<div class="s180-slider"><table class="s180-table' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . ($caption !== '' ? '<caption>' . esc_html($caption) . '</caption>' : '') . '<thead><tr>' . $head . '</tr></thead><tbody>' . $body . '</tbody></table></div>';
}

function s180_post_grid(array $posts, string $class = ''): string
{
    return $posts ? '<div class="s180-articles' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . implode('', array_map('s180_ui_post', $posts)) . '</div>' : '';
}

function s180_small_first(string $text): string
{
    return preg_match('/^\p{Lu}{2}/u', $text) ? $text : mb_strtolower(mb_substr($text, 0, 1)) . mb_substr($text, 1);
}
