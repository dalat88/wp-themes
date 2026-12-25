<?php
defined('ABSPATH') || exit;

function s191_section(string $title, string $body, string $link = '', string $label = 'Xem tất cả', string $class = ''): string
{
    return $body === '' ? '' : '<section class="s191-section' . ($class !== '' ? ' ' . esc_attr($class) : '') . '"><header class="s191-section-head"><h2 class="s191-section-title">' . esc_html($title) . '</h2>' . ($link !== '' ? '<a class="s191-section-link" href="' . esc_url($link) . '">' . esc_html($label) . s191_icon('go', 16) . '</a>' : '') . '</header>' . $body . '</section>';
}

function s191_day_tail(string $tail, int $from, int $to): string
{
    if ($tail === '') {
        return s191_day();
    }
    return s191_day_ok($tail) && $tail >= s191_day($from) && $tail <= s191_day($to) ? $tail : '';
}

function s191_day_nav(string $key, string $day, int $from, int $to): string
{
    $html = '';
    foreach (range($from, $to) as $i) {
        $d = s191_day($i);
        $url = s191_view_link($key, $i === 0 ? '' : $d);
        $html .= '<a href="' . esc_url($url) . '"' . ($d === $day ? ' aria-current="date"' : '') . '><small>' . ($i === 0 ? 'Hôm nay' : s191_weekday($d, true)) . '</small><b>' . s191_time('d/m', s191_day_ts($d)) . '</b></a>';
    }
    return '<nav class="s191-daybar" aria-label="Chọn ngày" data-scroll>' . $html . '</nav>';
}

function s191_tabs(array $items, string $label): string
{
    $html = '';
    foreach ($items as [$name, $url, $here]) {
        $html .= $url === '' ? '' : '<a href="' . esc_url($url) . '"' . ($here ? ' aria-current="page"' : '') . '>' . esc_html($name) . '</a>';
    }
    return $html === '' ? '' : '<nav class="s191-segments" aria-label="' . esc_attr($label) . '" data-scroll>' . $html . '</nav>';
}

function s191_numbers(array $rows): string
{
    $html = '';
    foreach ($rows as [$name, $value]) {
        $html .= '<div class="s191-number' . (mb_strlen((string) $value) > 9 ? ' s191-number-text' : '') . '"><dt>' . esc_html($name) . '</dt><dd>' . esc_html((string) $value) . '</dd></div>';
    }
    return '<dl class="s191-digits">' . $html . '</dl>';
}

function s191_meter(float $part, string $name, string $value = ''): string
{
    $part = max(0, min(100, $part));
    return '<div class="s191-meter"><span class="s191-meter-name">' . esc_html($name) . '</span><meter min="0" max="100" value="' . round($part, 1) . '">' . round($part) . '%</meter><b>' . esc_html($value !== '' ? $value : round($part) . '%') . '</b></div>';
}

function s191_table(array $heads, array $rows, string $class = '', string $caption = ''): string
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
    return '<div class="s191-scroller"><table class="s191-table' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . ($caption !== '' ? '<caption>' . esc_html($caption) . '</caption>' : '') . '<thead><tr>' . $head . '</tr></thead><tbody>' . $body . '</tbody></table></div>';
}

function s191_who(array $who, int $size = 24): string
{
    $name = s191_logo($who, $size) . '<span>' . esc_html((string) $who['name']) . '</span>';
    return ($who['url'] ?? '') !== '' ? '<a class="s191-author" href="' . esc_url($who['url']) . '">' . $name . '</a>' : '<span class="s191-author">' . $name . '</span>';
}

function s191_form_marks(array $marks): string
{
    $html = '';
    foreach ($marks as $m) {
        $m = strtoupper((string) $m);
        if (isset(array('W' => 1, 'D' => 1, 'L' => 1)[$m])) {
            $html .= '<li class="s191-markbit-' . strtolower($m) . '">' . array('W' => 'T', 'D' => 'H', 'L' => 'B')[$m] . '<span class="s191-sr">' . array('W' => ' thắng', 'D' => ' hoà', 'L' => ' thua')[$m] . '</span></li>';
        }
    }
    return $html === '' ? '<span class="s191-vacant">–</span>' : '<ol class="s191-marks">' . $html . '</ol>';
}

function s191_post_grid(array $posts, string $class = ''): string
{
    return $posts ? '<div class="s191-pieces' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . implode('', array_map('s191_ui_post', $posts)) . '</div>' : '';
}
