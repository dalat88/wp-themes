<?php
defined('ABSPATH') || exit;

function s184_section(string $title, string $body, string $link = '', string $label = 'Xem tất cả', string $class = ''): string
{
    return $body === '' ? '' : '<section class="s184-section' . ($class !== '' ? ' ' . esc_attr($class) : '') . '"><header class="s184-section-head"><h2 class="s184-section-title">' . esc_html($title) . '</h2>' . ($link !== '' ? '<a class="s184-section-link" href="' . esc_url($link) . '">' . esc_html($label) . s184_icon('go', 16) . '</a>' : '') . '</header>' . $body . '</section>';
}

function s184_day_tail(string $tail, int $from, int $to): string
{
    if ($tail === '') {
        return s184_day();
    }
    return s184_day_ok($tail) && $tail >= s184_day($from) && $tail <= s184_day($to) ? $tail : '';
}

function s184_day_nav(string $key, string $day, int $from, int $to): string
{
    $html = '';
    foreach (range($from, $to) as $i) {
        $d = s184_day($i);
        $url = s184_view_link($key, $i === 0 ? '' : $d);
        $html .= '<a href="' . esc_url($url) . '"' . ($d === $day ? ' aria-current="date"' : '') . '><small>' . ($i === 0 ? 'Hôm nay' : s184_weekday($d, true)) . '</small><b>' . s184_time('d/m', s184_day_ts($d)) . '</b></a>';
    }
    return '<nav class="s184-dates" aria-label="Chọn ngày" data-scroll>' . $html . '</nav>';
}

function s184_numbers(array $rows): string
{
    $html = '';
    foreach ($rows as [$name, $value]) {
        $html .= '<div class="s184-number' . (mb_strlen((string) $value) > 9 ? ' s184-number-text' : '') . '"><dt>' . esc_html($name) . '</dt><dd>' . esc_html((string) $value) . '</dd></div>';
    }
    return '<dl class="s184-figures">' . $html . '</dl>';
}

function s184_table(array $heads, array $rows, string $class = '', string $caption = ''): string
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
    return '<div class="s184-roll"><table class="s184-table' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . ($caption !== '' ? '<caption>' . esc_html($caption) . '</caption>' : '') . '<thead><tr>' . $head . '</tr></thead><tbody>' . $body . '</tbody></table></div>';
}

function s184_who(array $who, int $size = 24): string
{
    $name = s184_logo($who, $size) . '<span>' . esc_html((string) $who['name']) . '</span>';
    return ($who['url'] ?? '') !== '' ? '<a class="s184-sender" href="' . esc_url($who['url']) . '">' . $name . '</a>' : '<span class="s184-sender">' . $name . '</span>';
}

function s184_form_marks(array $marks): string
{
    $html = '';
    foreach ($marks as $m) {
        $m = strtoupper((string) $m);
        if (isset(array('W' => 1, 'D' => 1, 'L' => 1)[$m])) {
            $html .= '<li class="s184-check-' . strtolower($m) . '">' . array('W' => 'T', 'D' => 'H', 'L' => 'B')[$m] . '<span class="s184-sr">' . array('W' => ' thắng', 'D' => ' hoà', 'L' => ' thua')[$m] . '</span></li>';
        }
    }
    return $html === '' ? '<span class="s184-nil">–</span>' : '<ol class="s184-marks">' . $html . '</ol>';
}

function s184_post_grid(array $posts, string $class = ''): string
{
    return $posts ? '<div class="s184-articles' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . implode('', array_map('s184_ui_post', $posts)) . '</div>' : '';
}
