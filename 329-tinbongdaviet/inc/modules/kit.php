<?php
defined('ABSPATH') || exit;

function s256_section(string $title, string $body, string $link = '', string $label = 'Xem tất cả', string $class = ''): string
{
    return $body === '' ? '' : '<section class="s256-section' . ($class !== '' ? ' ' . esc_attr($class) : '') . '"><header class="s256-section-head"><h2 class="s256-section-title">' . esc_html($title) . '</h2>' . ($link !== '' ? '<a class="s256-section-link" href="' . esc_url($link) . '">' . esc_html($label) . s256_icon('go', 16) . '</a>' : '') . '</header>' . $body . '</section>';
}

function s256_day_tail(string $tail, int $from, int $to): string
{
    if ($tail === '') {
        return s256_day();
    }
    return s256_day_ok($tail) && $tail >= s256_day($from) && $tail <= s256_day($to) ? $tail : '';
}

function s256_day_nav(string $key, string $day, int $from, int $to): string
{
    $html = '';
    foreach (range($from, $to) as $i) {
        $d = s256_day($i);
        $url = s256_view_link($key, $i === 0 ? '' : $d);
        $html .= '<a href="' . esc_url($url) . '"' . ($d === $day ? ' aria-current="date"' : '') . '><small>' . ($i === 0 ? 'Hôm nay' : s256_weekday($d, true)) . '</small><b>' . s256_time('d/m', s256_day_ts($d)) . '</b></a>';
    }
    return '<nav class="s256-dates" aria-label="Chọn ngày" data-scroll>' . $html . '</nav>';
}

function s256_tabs(array $items, string $label): string
{
    $html = '';
    foreach ($items as [$name, $url, $here]) {
        $html .= $url === '' ? '' : '<a href="' . esc_url($url) . '"' . ($here ? ' aria-current="page"' : '') . '>' . esc_html($name) . '</a>';
    }
    return $html === '' ? '' : '<nav class="s256-segments" aria-label="' . esc_attr($label) . '" data-scroll>' . $html . '</nav>';
}

function s256_numbers(array $rows): string
{
    $html = '';
    foreach ($rows as [$name, $value]) {
        $html .= '<div class="s256-number' . (mb_strlen((string) $value) > 9 ? ' s256-number-text' : '') . '"><dt>' . esc_html($name) . '</dt><dd>' . esc_html((string) $value) . '</dd></div>';
    }
    return '<dl class="s256-counts">' . $html . '</dl>';
}

function s256_table(array $heads, array $rows, string $class = '', string $caption = ''): string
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
    return '<div class="s256-swipe"><table class="s256-table' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . ($caption !== '' ? '<caption>' . esc_html($caption) . '</caption>' : '') . '<thead><tr>' . $head . '</tr></thead><tbody>' . $body . '</tbody></table></div>';
}

function s256_who(array $who, int $size = 24): string
{
    $name = s256_logo($who, $size) . '<span>' . esc_html((string) $who['name']) . '</span>';
    return ($who['url'] ?? '') !== '' ? '<a class="s256-speaker" href="' . esc_url($who['url']) . '">' . $name . '</a>' : '<span class="s256-speaker">' . $name . '</span>';
}

function s256_form_marks(array $marks): string
{
    $html = '';
    foreach ($marks as $m) {
        $m = strtoupper((string) $m);
        if (isset(array('W' => 1, 'D' => 1, 'L' => 1)[$m])) {
            $html .= '<li class="s256-seal-' . strtolower($m) . '">' . array('W' => 'T', 'D' => 'H', 'L' => 'B')[$m] . '<span class="s256-sr">' . array('W' => ' thắng', 'D' => ' hoà', 'L' => ' thua')[$m] . '</span></li>';
        }
    }
    return $html === '' ? '<span class="s256-blankbox">–</span>' : '<ol class="s256-marks">' . $html . '</ol>';
}

function s256_post_grid(array $posts, string $class = ''): string
{
    return $posts ? '<div class="s256-writings' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . implode('', array_map('s256_ui_post', $posts)) . '</div>' : '';
}

function s256_small_first(string $text): string
{
    return preg_match('/^\p{Lu}{2}/u', $text) ? $text : mb_strtolower(mb_substr($text, 0, 1)) . mb_substr($text, 1);
}
