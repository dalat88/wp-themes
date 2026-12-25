<?php
defined('ABSPATH') || exit;

function s196_section(string $title, string $body, string $link = '', string $label = 'Xem tất cả', string $class = ''): string
{
    return $body === '' ? '' : '<section class="s196-section' . ($class !== '' ? ' ' . esc_attr($class) : '') . '"><header class="s196-section-head"><h2 class="s196-section-title">' . esc_html($title) . '</h2>' . ($link !== '' ? '<a class="s196-section-link" href="' . esc_url($link) . '">' . esc_html($label) . s196_icon('go', 16) . '</a>' : '') . '</header>' . $body . '</section>';
}

function s196_day_tail(string $tail, int $from, int $to): string
{
    if ($tail === '') {
        return s196_day();
    }
    return s196_day_ok($tail) && $tail >= s196_day($from) && $tail <= s196_day($to) ? $tail : '';
}

function s196_day_nav(string $key, string $day, int $from, int $to): string
{
    $html = '';
    foreach (range($from, $to) as $i) {
        $d = s196_day($i);
        $url = s196_view_link($key, $i === 0 ? '' : $d);
        $html .= '<a href="' . esc_url($url) . '"' . ($d === $day ? ' aria-current="date"' : '') . '><small>' . ($i === 0 ? 'Hôm nay' : s196_weekday($d, true)) . '</small><b>' . s196_time('d/m', s196_day_ts($d)) . '</b></a>';
    }
    return '<nav class="s196-dates" aria-label="Chọn ngày" data-scroll>' . $html . '</nav>';
}

function s196_tabs(array $items, string $label): string
{
    $html = '';
    foreach ($items as [$name, $url, $here]) {
        $html .= $url === '' ? '' : '<a href="' . esc_url($url) . '"' . ($here ? ' aria-current="page"' : '') . '>' . esc_html($name) . '</a>';
    }
    return $html === '' ? '' : '<nav class="s196-segments" aria-label="' . esc_attr($label) . '" data-scroll>' . $html . '</nav>';
}

function s196_numbers(array $rows): string
{
    $html = '';
    foreach ($rows as [$name, $value]) {
        $html .= '<div class="s196-number' . (mb_strlen((string) $value) > 9 ? ' s196-number-text' : '') . '"><dt>' . esc_html($name) . '</dt><dd>' . esc_html((string) $value) . '</dd></div>';
    }
    return '<dl class="s196-numerals">' . $html . '</dl>';
}

function s196_table(array $heads, array $rows, string $class = '', string $caption = ''): string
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
    return '<div class="s196-slider"><table class="s196-table' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . ($caption !== '' ? '<caption>' . esc_html($caption) . '</caption>' : '') . '<thead><tr>' . $head . '</tr></thead><tbody>' . $body . '</tbody></table></div>';
}

function s196_who(array $who, int $size = 24): string
{
    $name = s196_logo($who, $size) . '<span>' . esc_html((string) $who['name']) . '</span>';
    return ($who['url'] ?? '') !== '' ? '<a class="s196-byname" href="' . esc_url($who['url']) . '">' . $name . '</a>' : '<span class="s196-byname">' . $name . '</span>';
}

function s196_form_marks(array $marks): string
{
    $html = '';
    foreach ($marks as $m) {
        $m = strtoupper((string) $m);
        if (isset(array('W' => 1, 'D' => 1, 'L' => 1)[$m])) {
            $html .= '<li class="s196-sign-' . strtolower($m) . '">' . array('W' => 'T', 'D' => 'H', 'L' => 'B')[$m] . '<span class="s196-sr">' . array('W' => ' thắng', 'D' => ' hoà', 'L' => ' thua')[$m] . '</span></li>';
        }
    }
    return $html === '' ? '<span class="s196-nil">–</span>' : '<ol class="s196-marks">' . $html . '</ol>';
}

function s196_post_grid(array $posts, string $class = ''): string
{
    return $posts ? '<div class="s196-stories' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . implode('', array_map('s196_ui_post', $posts)) . '</div>' : '';
}
