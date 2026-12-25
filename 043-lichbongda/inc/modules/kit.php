<?php
defined('ABSPATH') || exit;

function s211_section(string $title, string $body, string $link = '', string $label = 'Xem tất cả', string $class = ''): string
{
    return $body === '' ? '' : '<section class="s211-section' . ($class !== '' ? ' ' . esc_attr($class) : '') . '"><header class="s211-section-head"><h2 class="s211-section-title">' . esc_html($title) . '</h2>' . ($link !== '' ? '<a class="s211-section-link" href="' . esc_url($link) . '">' . esc_html($label) . s211_icon('go', 16) . '</a>' : '') . '</header>' . $body . '</section>';
}

function s211_day_tail(string $tail, int $from, int $to): string
{
    if ($tail === '') {
        return s211_day();
    }
    return s211_day_ok($tail) && $tail >= s211_day($from) && $tail <= s211_day($to) ? $tail : '';
}

function s211_day_nav(string $key, string $day, int $from, int $to): string
{
    $html = '';
    foreach (range($from, $to) as $i) {
        $d = s211_day($i);
        $url = s211_view_link($key, $i === 0 ? '' : $d);
        $html .= '<a href="' . esc_url($url) . '"' . ($d === $day ? ' aria-current="date"' : '') . '><small>' . ($i === 0 ? 'Hôm nay' : s211_weekday($d, true)) . '</small><b>' . s211_time('d/m', s211_day_ts($d)) . '</b></a>';
    }
    return '<nav class="s211-dates" aria-label="Chọn ngày" data-scroll>' . $html . '</nav>';
}

function s211_tabs(array $items, string $label): string
{
    $html = '';
    foreach ($items as [$name, $url, $here]) {
        $html .= $url === '' ? '' : '<a href="' . esc_url($url) . '"' . ($here ? ' aria-current="page"' : '') . '>' . esc_html($name) . '</a>';
    }
    return $html === '' ? '' : '<nav class="s211-panes" aria-label="' . esc_attr($label) . '" data-scroll>' . $html . '</nav>';
}

function s211_numbers(array $rows): string
{
    $html = '';
    foreach ($rows as [$name, $value]) {
        $html .= '<div class="s211-number' . (mb_strlen((string) $value) > 9 ? ' s211-number-text' : '') . '"><dt>' . esc_html($name) . '</dt><dd>' . esc_html((string) $value) . '</dd></div>';
    }
    return '<dl class="s211-digits">' . $html . '</dl>';
}

function s211_table(array $heads, array $rows, string $class = '', string $caption = ''): string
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
    return '<div class="s211-glide"><table class="s211-table' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . ($caption !== '' ? '<caption>' . esc_html($caption) . '</caption>' : '') . '<thead><tr>' . $head . '</tr></thead><tbody>' . $body . '</tbody></table></div>';
}

function s211_who(array $who, int $size = 24): string
{
    $name = s211_logo($who, $size) . '<span>' . esc_html((string) $who['name']) . '</span>';
    return ($who['url'] ?? '') !== '' ? '<a class="s211-speaker" href="' . esc_url($who['url']) . '">' . $name . '</a>' : '<span class="s211-speaker">' . $name . '</span>';
}

function s211_form_marks(array $marks): string
{
    $html = '';
    foreach ($marks as $m) {
        $m = strtoupper((string) $m);
        if (isset(array('W' => 1, 'D' => 1, 'L' => 1)[$m])) {
            $html .= '<li class="s211-sign-' . strtolower($m) . '">' . array('W' => 'T', 'D' => 'H', 'L' => 'B')[$m] . '<span class="s211-sr">' . array('W' => ' thắng', 'D' => ' hoà', 'L' => ' thua')[$m] . '</span></li>';
        }
    }
    return $html === '' ? '<span class="s211-nil">–</span>' : '<ol class="s211-marks">' . $html . '</ol>';
}

function s211_post_grid(array $posts, string $class = ''): string
{
    return $posts ? '<div class="s211-articles' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . implode('', array_map('s211_ui_post', $posts)) . '</div>' : '';
}

function s211_small_first(string $text): string
{
    return preg_match('/^\p{Lu}{2}/u', $text) ? $text : mb_strtolower(mb_substr($text, 0, 1)) . mb_substr($text, 1);
}
