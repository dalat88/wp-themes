<?php
defined('ABSPATH') || exit;

function s187_section(string $title, string $body, string $link = '', string $label = 'Xem tất cả', string $class = ''): string
{
    return $body === '' ? '' : '<section class="s187-section' . ($class !== '' ? ' ' . esc_attr($class) : '') . '"><header class="s187-section-head"><h2 class="s187-section-title">' . esc_html($title) . '</h2>' . ($link !== '' ? '<a class="s187-section-link" href="' . esc_url($link) . '">' . esc_html($label) . s187_icon('go', 16) . '</a>' : '') . '</header>' . $body . '</section>';
}

function s187_day_tail(string $tail, int $from, int $to): string
{
    if ($tail === '') {
        return s187_day();
    }
    return s187_day_ok($tail) && $tail >= s187_day($from) && $tail <= s187_day($to) ? $tail : '';
}

function s187_day_nav(string $key, string $day, int $from, int $to): string
{
    $html = '';
    foreach (range($from, $to) as $i) {
        $d = s187_day($i);
        $url = s187_view_link($key, $i === 0 ? '' : $d);
        $html .= '<a href="' . esc_url($url) . '"' . ($d === $day ? ' aria-current="date"' : '') . '><small>' . ($i === 0 ? 'Hôm nay' : s187_weekday($d, true)) . '</small><b>' . s187_time('d/m', s187_day_ts($d)) . '</b></a>';
    }
    return '<nav class="s187-daylist" aria-label="Chọn ngày" data-scroll>' . $html . '</nav>';
}

function s187_numbers(array $rows): string
{
    $html = '';
    foreach ($rows as [$name, $value]) {
        $html .= '<div class="s187-number' . (mb_strlen((string) $value) > 9 ? ' s187-number-text' : '') . '"><dt>' . esc_html($name) . '</dt><dd>' . esc_html((string) $value) . '</dd></div>';
    }
    return '<dl class="s187-figures">' . $html . '</dl>';
}

function s187_table(array $heads, array $rows, string $class = '', string $caption = ''): string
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
    return '<div class="s187-roll"><table class="s187-table' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . ($caption !== '' ? '<caption>' . esc_html($caption) . '</caption>' : '') . '<thead><tr>' . $head . '</tr></thead><tbody>' . $body . '</tbody></table></div>';
}

function s187_who(array $who, int $size = 24): string
{
    $name = s187_logo($who, $size) . '<span>' . esc_html((string) $who['name']) . '</span>';
    return ($who['url'] ?? '') !== '' ? '<a class="s187-speaker" href="' . esc_url($who['url']) . '">' . $name . '</a>' : '<span class="s187-speaker">' . $name . '</span>';
}

function s187_form_marks(array $marks): string
{
    $html = '';
    foreach ($marks as $m) {
        $m = strtoupper((string) $m);
        if (isset(array('W' => 1, 'D' => 1, 'L' => 1)[$m])) {
            $html .= '<li class="s187-sign-' . strtolower($m) . '">' . array('W' => 'T', 'D' => 'H', 'L' => 'B')[$m] . '<span class="s187-sr">' . array('W' => ' thắng', 'D' => ' hoà', 'L' => ' thua')[$m] . '</span></li>';
        }
    }
    return $html === '' ? '<span class="s187-void">–</span>' : '<ol class="s187-marks">' . $html . '</ol>';
}

function s187_post_grid(array $posts, string $class = ''): string
{
    return $posts ? '<div class="s187-newslist' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . implode('', array_map('s187_ui_post', $posts)) . '</div>' : '';
}
