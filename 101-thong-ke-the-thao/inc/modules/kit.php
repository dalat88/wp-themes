<?php
defined('ABSPATH') || exit;

function s199_section(string $title, string $body, string $link = '', string $label = 'Xem tất cả', string $class = ''): string
{
    return $body === '' ? '' : '<section class="s199-section' . ($class !== '' ? ' ' . esc_attr($class) : '') . '"><header class="s199-section-head"><h2 class="s199-section-title">' . esc_html($title) . '</h2>' . ($link !== '' ? '<a class="s199-section-link" href="' . esc_url($link) . '">' . esc_html($label) . s199_icon('go', 16) . '</a>' : '') . '</header>' . $body . '</section>';
}

function s199_day_tail(string $tail, int $from, int $to): string
{
    if ($tail === '') {
        return s199_day();
    }
    return s199_day_ok($tail) && $tail >= s199_day($from) && $tail <= s199_day($to) ? $tail : '';
}

function s199_day_nav(string $key, string $day, int $from, int $to): string
{
    $html = '';
    foreach (range($from, $to) as $i) {
        $d = s199_day($i);
        $url = s199_view_link($key, $i === 0 ? '' : $d);
        $html .= '<a href="' . esc_url($url) . '"' . ($d === $day ? ' aria-current="date"' : '') . '><small>' . ($i === 0 ? 'Hôm nay' : s199_weekday($d, true)) . '</small><b>' . s199_time('d/m', s199_day_ts($d)) . '</b></a>';
    }
    return '<nav class="s199-weekbar" aria-label="Chọn ngày" data-scroll>' . $html . '</nav>';
}

function s199_tabs(array $items, string $label): string
{
    $html = '';
    foreach ($items as [$name, $url, $here]) {
        $html .= $url === '' ? '' : '<a href="' . esc_url($url) . '"' . ($here ? ' aria-current="page"' : '') . '>' . esc_html($name) . '</a>';
    }
    return $html === '' ? '' : '<nav class="s199-switches" aria-label="' . esc_attr($label) . '" data-scroll>' . $html . '</nav>';
}

function s199_numbers(array $rows): string
{
    $html = '';
    foreach ($rows as [$name, $value]) {
        $html .= '<div class="s199-number' . (mb_strlen((string) $value) > 9 ? ' s199-number-text' : '') . '"><dt>' . esc_html($name) . '</dt><dd>' . esc_html((string) $value) . '</dd></div>';
    }
    return '<dl class="s199-counts">' . $html . '</dl>';
}

function s199_table(array $heads, array $rows, string $class = '', string $caption = ''): string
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
    return '<div class="s199-slider"><table class="s199-table' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . ($caption !== '' ? '<caption>' . esc_html($caption) . '</caption>' : '') . '<thead><tr>' . $head . '</tr></thead><tbody>' . $body . '</tbody></table></div>';
}

function s199_who(array $who, int $size = 24): string
{
    $name = s199_logo($who, $size) . '<span>' . esc_html((string) $who['name']) . '</span>';
    return ($who['url'] ?? '') !== '' ? '<a class="s199-person" href="' . esc_url($who['url']) . '">' . $name . '</a>' : '<span class="s199-person">' . $name . '</span>';
}

function s199_form_marks(array $marks): string
{
    $html = '';
    foreach ($marks as $m) {
        $m = strtoupper((string) $m);
        if (isset(array('W' => 1, 'D' => 1, 'L' => 1)[$m])) {
            $html .= '<li class="s199-sign-' . strtolower($m) . '">' . array('W' => 'T', 'D' => 'H', 'L' => 'B')[$m] . '<span class="s199-sr">' . array('W' => ' thắng', 'D' => ' hoà', 'L' => ' thua')[$m] . '</span></li>';
        }
    }
    return $html === '' ? '<span class="s199-vacant">–</span>' : '<ol class="s199-marks">' . $html . '</ol>';
}

function s199_post_grid(array $posts, string $class = ''): string
{
    return $posts ? '<div class="s199-postlist' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . implode('', array_map('s199_ui_post', $posts)) . '</div>' : '';
}

function s199_small_first(string $text): string
{
    return preg_match('/^\p{Lu}{2}/u', $text) ? $text : mb_strtolower(mb_substr($text, 0, 1)) . mb_substr($text, 1);
}
