<?php
defined('ABSPATH') || exit;

function s125_section(string $title, string $body, string $link = '', string $label = 'Xem tất cả', string $class = ''): string
{
    return $body === '' ? '' : '<section class="s125-section' . ($class !== '' ? ' ' . esc_attr($class) : '') . '"><header class="s125-section-head"><h2 class="s125-section-title">' . esc_html($title) . '</h2>' . ($link !== '' ? '<a class="s125-section-link" href="' . esc_url($link) . '">' . esc_html($label) . s125_icon('go', 16) . '</a>' : '') . '</header>' . $body . '</section>';
}

function s125_day_tail(string $tail, int $from, int $to): string
{
    if ($tail === '') {
        return s125_day();
    }
    return s125_day_ok($tail) && $tail >= s125_day($from) && $tail <= s125_day($to) ? $tail : '';
}

function s125_day_nav(string $key, string $day, int $from, int $to): string
{
    $html = '';
    foreach (range($from, $to) as $i) {
        $d = s125_day($i);
        $url = s125_view_link($key, $i === 0 ? '' : $d);
        $html .= '<a href="' . esc_url($url) . '"' . ($d === $day ? ' aria-current="date"' : '') . '><small>' . ($i === 0 ? 'Hôm nay' : s125_weekday($d, true)) . '</small><b>' . s125_time('d/m', s125_day_ts($d)) . '</b></a>';
    }
    return '<nav class="s125-calendar" aria-label="Chọn ngày" data-scroll>' . $html . '</nav>';
}

function s125_tabs(array $items, string $label): string
{
    $html = '';
    foreach ($items as [$name, $url, $here]) {
        $html .= $url === '' ? '' : '<a href="' . esc_url($url) . '"' . ($here ? ' aria-current="page"' : '') . '>' . esc_html($name) . '</a>';
    }
    return $html === '' ? '' : '<nav class="s125-tabset" aria-label="' . esc_attr($label) . '" data-scroll>' . $html . '</nav>';
}

function s125_numbers(array $rows): string
{
    $html = '';
    foreach ($rows as [$name, $value]) {
        $html .= '<div class="s125-number' . (mb_strlen((string) $value) > 9 ? ' s125-number-text' : '') . '"><dt>' . esc_html($name) . '</dt><dd>' . esc_html((string) $value) . '</dd></div>';
    }
    return '<dl class="s125-figures">' . $html . '</dl>';
}

function s125_table(array $heads, array $rows, string $class = '', string $caption = ''): string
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
    return '<div class="s125-glide"><table class="s125-table' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . ($caption !== '' ? '<caption>' . esc_html($caption) . '</caption>' : '') . '<thead><tr>' . $head . '</tr></thead><tbody>' . $body . '</tbody></table></div>';
}

function s125_who(array $who, int $size = 24): string
{
    $name = s125_logo($who, $size) . '<span>' . esc_html((string) $who['name']) . '</span>';
    return ($who['url'] ?? '') !== '' ? '<a class="s125-speaker" href="' . esc_url($who['url']) . '">' . $name . '</a>' : '<span class="s125-speaker">' . $name . '</span>';
}

function s125_form_marks(array $marks): string
{
    $html = '';
    foreach ($marks as $m) {
        $m = strtoupper((string) $m);
        if (isset(array('W' => 1, 'D' => 1, 'L' => 1)[$m])) {
            $html .= '<li class="s125-markbit-' . strtolower($m) . '">' . array('W' => 'T', 'D' => 'H', 'L' => 'B')[$m] . '<span class="s125-sr">' . array('W' => ' thắng', 'D' => ' hoà', 'L' => ' thua')[$m] . '</span></li>';
        }
    }
    return $html === '' ? '<span class="s125-blankbox">–</span>' : '<ol class="s125-marks">' . $html . '</ol>';
}

function s125_post_grid(array $posts, string $class = ''): string
{
    return $posts ? '<div class="s125-stories' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . implode('', array_map('s125_ui_post', $posts)) . '</div>' : '';
}
