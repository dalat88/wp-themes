<?php
defined('ABSPATH') || exit;

function s185_section(string $title, string $body, string $link = '', string $label = 'Xem tất cả', string $class = ''): string
{
    return $body === '' ? '' : '<section class="s185-section' . ($class !== '' ? ' ' . esc_attr($class) : '') . '"><header class="s185-section-head"><h2 class="s185-section-title">' . esc_html($title) . '</h2>' . ($link !== '' ? '<a class="s185-section-link" href="' . esc_url($link) . '">' . esc_html($label) . s185_icon('go', 16) . '</a>' : '') . '</header>' . $body . '</section>';
}

function s185_day_tail(string $tail, int $from, int $to): string
{
    if ($tail === '') {
        return s185_day();
    }
    return s185_day_ok($tail) && $tail >= s185_day($from) && $tail <= s185_day($to) ? $tail : '';
}

function s185_day_nav(string $key, string $day, int $from, int $to): string
{
    $html = '';
    foreach (range($from, $to) as $i) {
        $d = s185_day($i);
        $url = s185_view_link($key, $i === 0 ? '' : $d);
        $html .= '<a href="' . esc_url($url) . '"' . ($d === $day ? ' aria-current="date"' : '') . '><small>' . ($i === 0 ? 'Hôm nay' : s185_weekday($d, true)) . '</small><b>' . s185_time('d/m', s185_day_ts($d)) . '</b></a>';
    }
    return '<nav class="s185-daybar" aria-label="Chọn ngày" data-scroll>' . $html . '</nav>';
}

function s185_numbers(array $rows): string
{
    $html = '';
    foreach ($rows as [$name, $value]) {
        $html .= '<div class="s185-number' . (mb_strlen((string) $value) > 9 ? ' s185-number-text' : '') . '"><dt>' . esc_html($name) . '</dt><dd>' . esc_html((string) $value) . '</dd></div>';
    }
    return '<dl class="s185-digits">' . $html . '</dl>';
}

function s185_table(array $heads, array $rows, string $class = '', string $caption = ''): string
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
    return '<div class="s185-swipe"><table class="s185-table' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . ($caption !== '' ? '<caption>' . esc_html($caption) . '</caption>' : '') . '<thead><tr>' . $head . '</tr></thead><tbody>' . $body . '</tbody></table></div>';
}

function s185_who(array $who, int $size = 24): string
{
    $name = s185_logo($who, $size) . '<span>' . esc_html((string) $who['name']) . '</span>';
    return ($who['url'] ?? '') !== '' ? '<a class="s185-author" href="' . esc_url($who['url']) . '">' . $name . '</a>' : '<span class="s185-author">' . $name . '</span>';
}

function s185_form_marks(array $marks): string
{
    $html = '';
    foreach ($marks as $m) {
        $m = strtoupper((string) $m);
        if (isset(array('W' => 1, 'D' => 1, 'L' => 1)[$m])) {
            $html .= '<li class="s185-seal-' . strtolower($m) . '">' . array('W' => 'T', 'D' => 'H', 'L' => 'B')[$m] . '<span class="s185-sr">' . array('W' => ' thắng', 'D' => ' hoà', 'L' => ' thua')[$m] . '</span></li>';
        }
    }
    return $html === '' ? '<span class="s185-vacant">–</span>' : '<ol class="s185-marks">' . $html . '</ol>';
}

function s185_post_grid(array $posts, string $class = ''): string
{
    return $posts ? '<div class="s185-writings' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . implode('', array_map('s185_ui_post', $posts)) . '</div>' : '';
}
