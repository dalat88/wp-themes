<?php
defined('ABSPATH') || exit;

function s181_section(string $title, string $body, string $link = '', string $label = 'Xem tất cả', string $class = ''): string
{
    return $body === '' ? '' : '<section class="s181-section' . ($class !== '' ? ' ' . esc_attr($class) : '') . '"><header class="s181-section-head"><h2 class="s181-section-title">' . esc_html($title) . '</h2>' . ($link !== '' ? '<a class="s181-section-link" href="' . esc_url($link) . '">' . esc_html($label) . s181_icon('go', 16) . '</a>' : '') . '</header>' . $body . '</section>';
}

function s181_day_tail(string $tail, int $from, int $to): string
{
    if ($tail === '') {
        return s181_day();
    }
    return s181_day_ok($tail) && $tail >= s181_day($from) && $tail <= s181_day($to) ? $tail : '';
}

function s181_day_nav(string $key, string $day, int $from, int $to): string
{
    $html = '';
    foreach (range($from, $to) as $i) {
        $d = s181_day($i);
        $url = s181_view_link($key, $i === 0 ? '' : $d);
        $html .= '<a href="' . esc_url($url) . '"' . ($d === $day ? ' aria-current="date"' : '') . '><small>' . ($i === 0 ? 'Hôm nay' : s181_weekday($d, true)) . '</small><b>' . s181_time('d/m', s181_day_ts($d)) . '</b></a>';
    }
    return '<nav class="s181-daylist" aria-label="Chọn ngày" data-scroll>' . $html . '</nav>';
}

function s181_numbers(array $rows): string
{
    $html = '';
    foreach ($rows as [$name, $value]) {
        $html .= '<div class="s181-number' . (mb_strlen((string) $value) > 9 ? ' s181-number-text' : '') . '"><dt>' . esc_html($name) . '</dt><dd>' . esc_html((string) $value) . '</dd></div>';
    }
    return '<dl class="s181-figures">' . $html . '</dl>';
}

function s181_table(array $heads, array $rows, string $class = '', string $caption = ''): string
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
    return '<div class="s181-overflow"><table class="s181-table' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . ($caption !== '' ? '<caption>' . esc_html($caption) . '</caption>' : '') . '<thead><tr>' . $head . '</tr></thead><tbody>' . $body . '</tbody></table></div>';
}

function s181_who(array $who, int $size = 24): string
{
    $name = s181_logo($who, $size) . '<span>' . esc_html((string) $who['name']) . '</span>';
    return ($who['url'] ?? '') !== '' ? '<a class="s181-writer" href="' . esc_url($who['url']) . '">' . $name . '</a>' : '<span class="s181-writer">' . $name . '</span>';
}

function s181_form_marks(array $marks): string
{
    $html = '';
    foreach ($marks as $m) {
        $m = strtoupper((string) $m);
        if (isset(array('W' => 1, 'D' => 1, 'L' => 1)[$m])) {
            $html .= '<li class="s181-check-' . strtolower($m) . '">' . array('W' => 'T', 'D' => 'H', 'L' => 'B')[$m] . '<span class="s181-sr">' . array('W' => ' thắng', 'D' => ' hoà', 'L' => ' thua')[$m] . '</span></li>';
        }
    }
    return $html === '' ? '<span class="s181-void">–</span>' : '<ol class="s181-marks">' . $html . '</ol>';
}

function s181_post_grid(array $posts, string $class = ''): string
{
    return $posts ? '<div class="s181-writings' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . implode('', array_map('s181_ui_post', $posts)) . '</div>' : '';
}
