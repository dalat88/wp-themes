<?php
defined('ABSPATH') || exit;

function s108_section(string $title, string $body, string $link = '', string $label = 'Xem tất cả', string $class = ''): string
{
    return $body === '' ? '' : '<section class="s108-section' . ($class !== '' ? ' ' . esc_attr($class) : '') . '"><header class="s108-section-head"><h2 class="s108-section-title">' . esc_html($title) . '</h2>' . ($link !== '' ? '<a class="s108-section-link" href="' . esc_url($link) . '">' . esc_html($label) . s108_icon('go', 16) . '</a>' : '') . '</header>' . $body . '</section>';
}

function s108_day_tail(string $tail, int $from, int $to): string
{
    if ($tail === '') {
        return s108_day();
    }
    return s108_day_ok($tail) && $tail >= s108_day($from) && $tail <= s108_day($to) ? $tail : '';
}

function s108_day_nav(string $key, string $day, int $from, int $to): string
{
    $html = '';
    foreach (range($from, $to) as $i) {
        $d = s108_day($i);
        $url = s108_view_link($key, $i === 0 ? '' : $d);
        $html .= '<a href="' . esc_url($url) . '"' . ($d === $day ? ' aria-current="date"' : '') . '><small>' . ($i === 0 ? 'Hôm nay' : s108_weekday($d, true)) . '</small><b>' . s108_time('d/m', s108_day_ts($d)) . '</b></a>';
    }
    return '<nav class="s108-daylist" aria-label="Chọn ngày" data-scroll>' . $html . '</nav>';
}

function s108_tabs(array $items, string $label): string
{
    $html = '';
    foreach ($items as [$name, $url, $here]) {
        $html .= $url === '' ? '' : '<a href="' . esc_url($url) . '"' . ($here ? ' aria-current="page"' : '') . '>' . esc_html($name) . '</a>';
    }
    return $html === '' ? '' : '<nav class="s108-tabrow" aria-label="' . esc_attr($label) . '" data-scroll>' . $html . '</nav>';
}

function s108_numbers(array $rows): string
{
    $html = '';
    foreach ($rows as [$name, $value]) {
        $html .= '<div class="s108-number' . (mb_strlen((string) $value) > 9 ? ' s108-number-text' : '') . '"><dt>' . esc_html($name) . '</dt><dd>' . esc_html((string) $value) . '</dd></div>';
    }
    return '<dl class="s108-statnums">' . $html . '</dl>';
}

function s108_meter(float $part, string $name, string $value = ''): string
{
    $part = max(0, min(100, $part));
    return '<div class="s108-meter"><span class="s108-meter-name">' . esc_html($name) . '</span><meter min="0" max="100" value="' . round($part, 1) . '">' . round($part) . '%</meter><b>' . esc_html($value !== '' ? $value : round($part) . '%') . '</b></div>';
}

function s108_table(array $heads, array $rows, string $class = '', string $caption = ''): string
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
    return '<div class="s108-roll"><table class="s108-table' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . ($caption !== '' ? '<caption>' . esc_html($caption) . '</caption>' : '') . '<thead><tr>' . $head . '</tr></thead><tbody>' . $body . '</tbody></table></div>';
}

function s108_who(array $who, int $size = 24): string
{
    $name = s108_logo($who, $size) . '<span>' . esc_html((string) $who['name']) . '</span>';
    return ($who['url'] ?? '') !== '' ? '<a class="s108-writer" href="' . esc_url($who['url']) . '">' . $name . '</a>' : '<span class="s108-writer">' . $name . '</span>';
}

function s108_form_marks(array $marks): string
{
    $html = '';
    foreach ($marks as $m) {
        $m = strtoupper((string) $m);
        if (isset(array('W' => 1, 'D' => 1, 'L' => 1)[$m])) {
            $html .= '<li class="s108-check-' . strtolower($m) . '">' . array('W' => 'T', 'D' => 'H', 'L' => 'B')[$m] . '<span class="s108-sr">' . array('W' => ' thắng', 'D' => ' hoà', 'L' => ' thua')[$m] . '</span></li>';
        }
    }
    return $html === '' ? '<span class="s108-zero">–</span>' : '<ol class="s108-marks">' . $html . '</ol>';
}

function s108_post_grid(array $posts, string $class = ''): string
{
    return $posts ? '<div class="s108-pieces' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . implode('', array_map('s108_ui_post', $posts)) . '</div>' : '';
}
