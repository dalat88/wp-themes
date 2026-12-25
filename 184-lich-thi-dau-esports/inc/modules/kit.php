<?php
defined('ABSPATH') || exit;

function s190_section(string $title, string $body, string $link = '', string $label = 'Xem tất cả', string $class = ''): string
{
    return $body === '' ? '' : '<section class="s190-section' . ($class !== '' ? ' ' . esc_attr($class) : '') . '"><header class="s190-section-head"><h2 class="s190-section-title">' . esc_html($title) . '</h2>' . ($link !== '' ? '<a class="s190-section-link" href="' . esc_url($link) . '">' . esc_html($label) . s190_icon('go', 16) . '</a>' : '') . '</header>' . $body . '</section>';
}

function s190_day_tail(string $tail, int $from, int $to): string
{
    if ($tail === '') {
        return s190_day();
    }
    return s190_day_ok($tail) && $tail >= s190_day($from) && $tail <= s190_day($to) ? $tail : '';
}

function s190_day_nav(string $key, string $day, int $from, int $to): string
{
    $html = '';
    foreach (range($from, $to) as $i) {
        $d = s190_day($i);
        $url = s190_view_link($key, $i === 0 ? '' : $d);
        $html .= '<a href="' . esc_url($url) . '"' . ($d === $day ? ' aria-current="date"' : '') . '><small>' . ($i === 0 ? 'Hôm nay' : s190_weekday($d, true)) . '</small><b>' . s190_time('d/m', s190_day_ts($d)) . '</b></a>';
    }
    return '<nav class="s190-calendar" aria-label="Chọn ngày" data-scroll>' . $html . '</nav>';
}

function s190_numbers(array $rows): string
{
    $html = '';
    foreach ($rows as [$name, $value]) {
        $html .= '<div class="s190-number' . (mb_strlen((string) $value) > 9 ? ' s190-number-text' : '') . '"><dt>' . esc_html($name) . '</dt><dd>' . esc_html((string) $value) . '</dd></div>';
    }
    return '<dl class="s190-counts">' . $html . '</dl>';
}

function s190_table(array $heads, array $rows, string $class = '', string $caption = ''): string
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
    return '<div class="s190-swipe"><table class="s190-table' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . ($caption !== '' ? '<caption>' . esc_html($caption) . '</caption>' : '') . '<thead><tr>' . $head . '</tr></thead><tbody>' . $body . '</tbody></table></div>';
}

function s190_who(array $who, int $size = 24): string
{
    $name = s190_logo($who, $size) . '<span>' . esc_html((string) $who['name']) . '</span>';
    return ($who['url'] ?? '') !== '' ? '<a class="s190-person" href="' . esc_url($who['url']) . '">' . $name . '</a>' : '<span class="s190-person">' . $name . '</span>';
}

function s190_form_marks(array $marks): string
{
    $html = '';
    foreach ($marks as $m) {
        $m = strtoupper((string) $m);
        if (isset(array('W' => 1, 'D' => 1, 'L' => 1)[$m])) {
            $html .= '<li class="s190-check-' . strtolower($m) . '">' . array('W' => 'T', 'D' => 'H', 'L' => 'B')[$m] . '<span class="s190-sr">' . array('W' => ' thắng', 'D' => ' hoà', 'L' => ' thua')[$m] . '</span></li>';
        }
    }
    return $html === '' ? '<span class="s190-nil">–</span>' : '<ol class="s190-marks">' . $html . '</ol>';
}

function s190_post_grid(array $posts, string $class = ''): string
{
    return $posts ? '<div class="s190-stories' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . implode('', array_map('s190_ui_post', $posts)) . '</div>' : '';
}
