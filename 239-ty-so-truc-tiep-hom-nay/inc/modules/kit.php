<?php
defined('ABSPATH') || exit;

function s104_section(string $title, string $body, string $link = '', string $label = 'Xem tất cả', string $class = ''): string
{
    return $body === '' ? '' : '<section class="s104-section' . ($class !== '' ? ' ' . esc_attr($class) : '') . '"><header class="s104-section-head"><h2 class="s104-section-title">' . esc_html($title) . '</h2>' . ($link !== '' ? '<a class="s104-section-link" href="' . esc_url($link) . '">' . esc_html($label) . s104_icon('go', 16) . '</a>' : '') . '</header>' . $body . '</section>';
}

function s104_day_tail(string $tail, int $from, int $to): string
{
    if ($tail === '') {
        return s104_day();
    }
    return s104_day_ok($tail) && $tail >= s104_day($from) && $tail <= s104_day($to) ? $tail : '';
}

function s104_day_nav(string $key, string $day, int $from, int $to): string
{
    $html = '';
    foreach (range($from, $to) as $i) {
        $d = s104_day($i);
        $url = s104_view_link($key, $i === 0 ? '' : $d);
        $html .= '<a href="' . esc_url($url) . '"' . ($d === $day ? ' aria-current="date"' : '') . '><small>' . ($i === 0 ? 'Hôm nay' : s104_weekday($d, true)) . '</small><b>' . s104_time('d/m', s104_day_ts($d)) . '</b></a>';
    }
    return '<nav class="s104-dates" aria-label="Chọn ngày" data-scroll>' . $html . '</nav>';
}

function s104_tabs(array $items, string $label): string
{
    $html = '';
    foreach ($items as [$name, $url, $here]) {
        $html .= $url === '' ? '' : '<a href="' . esc_url($url) . '"' . ($here ? ' aria-current="page"' : '') . '>' . esc_html($name) . '</a>';
    }
    return $html === '' ? '' : '<nav class="s104-switches" aria-label="' . esc_attr($label) . '" data-scroll>' . $html . '</nav>';
}

function s104_numbers(array $rows): string
{
    $html = '';
    foreach ($rows as [$name, $value]) {
        $html .= '<div class="s104-number' . (mb_strlen((string) $value) > 9 ? ' s104-number-text' : '') . '"><dt>' . esc_html($name) . '</dt><dd>' . esc_html((string) $value) . '</dd></div>';
    }
    return '<dl class="s104-statnums">' . $html . '</dl>';
}

function s104_table(array $heads, array $rows, string $class = '', string $caption = ''): string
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
    return '<div class="s104-slider"><table class="s104-table' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . ($caption !== '' ? '<caption>' . esc_html($caption) . '</caption>' : '') . '<thead><tr>' . $head . '</tr></thead><tbody>' . $body . '</tbody></table></div>';
}

function s104_who(array $who, int $size = 24): string
{
    $name = s104_logo($who, $size) . '<span>' . esc_html((string) $who['name']) . '</span>';
    return ($who['url'] ?? '') !== '' ? '<a class="s104-sender" href="' . esc_url($who['url']) . '">' . $name . '</a>' : '<span class="s104-sender">' . $name . '</span>';
}

function s104_form_marks(array $marks): string
{
    $html = '';
    foreach ($marks as $m) {
        $m = strtoupper((string) $m);
        if (isset(array('W' => 1, 'D' => 1, 'L' => 1)[$m])) {
            $html .= '<li class="s104-check-' . strtolower($m) . '">' . array('W' => 'T', 'D' => 'H', 'L' => 'B')[$m] . '<span class="s104-sr">' . array('W' => ' thắng', 'D' => ' hoà', 'L' => ' thua')[$m] . '</span></li>';
        }
    }
    return $html === '' ? '<span class="s104-vacant">–</span>' : '<ol class="s104-marks">' . $html . '</ol>';
}

function s104_post_grid(array $posts, string $class = ''): string
{
    return $posts ? '<div class="s104-stories' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . implode('', array_map('s104_ui_post', $posts)) . '</div>' : '';
}
