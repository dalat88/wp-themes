<?php
defined('ABSPATH') || exit;

function s177_section(string $title, string $body, string $link = '', string $label = 'Xem tất cả', string $class = ''): string
{
    return $body === '' ? '' : '<section class="s177-section' . ($class !== '' ? ' ' . esc_attr($class) : '') . '"><header class="s177-section-head"><h2 class="s177-section-title">' . esc_html($title) . '</h2>' . ($link !== '' ? '<a class="s177-section-link" href="' . esc_url($link) . '">' . esc_html($label) . s177_icon('go', 16) . '</a>' : '') . '</header>' . $body . '</section>';
}

function s177_day_tail(string $tail, int $from, int $to): string
{
    if ($tail === '') {
        return s177_day();
    }
    return s177_day_ok($tail) && $tail >= s177_day($from) && $tail <= s177_day($to) ? $tail : '';
}

function s177_day_nav(string $key, string $day, int $from, int $to): string
{
    $html = '';
    foreach (range($from, $to) as $i) {
        $d = s177_day($i);
        $url = s177_view_link($key, $i === 0 ? '' : $d);
        $html .= '<a href="' . esc_url($url) . '"' . ($d === $day ? ' aria-current="date"' : '') . '><small>' . ($i === 0 ? 'Hôm nay' : s177_weekday($d, true)) . '</small><b>' . s177_time('d/m', s177_day_ts($d)) . '</b></a>';
    }
    return '<nav class="s177-daylist" aria-label="Chọn ngày" data-scroll>' . $html . '</nav>';
}

function s177_numbers(array $rows): string
{
    $html = '';
    foreach ($rows as [$name, $value]) {
        $html .= '<div class="s177-number' . (mb_strlen((string) $value) > 9 ? ' s177-number-text' : '') . '"><dt>' . esc_html($name) . '</dt><dd>' . esc_html((string) $value) . '</dd></div>';
    }
    return '<dl class="s177-digits">' . $html . '</dl>';
}

function s177_table(array $heads, array $rows, string $class = '', string $caption = ''): string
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
    return '<div class="s177-roll"><table class="s177-table' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . ($caption !== '' ? '<caption>' . esc_html($caption) . '</caption>' : '') . '<thead><tr>' . $head . '</tr></thead><tbody>' . $body . '</tbody></table></div>';
}

function s177_post_grid(array $posts, string $class = ''): string
{
    return $posts ? '<div class="s177-stories' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . implode('', array_map('s177_ui_post', $posts)) . '</div>' : '';
}

function s177_small_first(string $text): string
{
    return preg_match('/^\p{Lu}{2}/u', $text) ? $text : mb_strtolower(mb_substr($text, 0, 1)) . mb_substr($text, 1);
}
