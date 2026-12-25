<?php
defined('ABSPATH') || exit;

function s110_section(string $title, string $body, string $link = '', string $label = 'Xem tất cả', string $class = ''): string
{
    return $body === '' ? '' : '<section class="s110-section' . ($class !== '' ? ' ' . esc_attr($class) : '') . '"><header class="s110-section-head"><h2 class="s110-section-title">' . esc_html($title) . '</h2>' . ($link !== '' ? '<a class="s110-section-link" href="' . esc_url($link) . '">' . esc_html($label) . s110_icon('go', 16) . '</a>' : '') . '</header>' . $body . '</section>';
}

function s110_day_tail(string $tail, int $from, int $to): string
{
    if ($tail === '') {
        return s110_day();
    }
    return s110_day_ok($tail) && $tail >= s110_day($from) && $tail <= s110_day($to) ? $tail : '';
}

function s110_day_nav(string $key, string $day, int $from, int $to): string
{
    $html = '';
    foreach (range($from, $to) as $i) {
        $d = s110_day($i);
        $url = s110_view_link($key, $i === 0 ? '' : $d);
        $html .= '<a href="' . esc_url($url) . '"' . ($d === $day ? ' aria-current="date"' : '') . '><small>' . ($i === 0 ? 'Hôm nay' : s110_weekday($d, true)) . '</small><b>' . s110_time('d/m', s110_day_ts($d)) . '</b></a>';
    }
    return '<nav class="s110-daybar" aria-label="Chọn ngày" data-scroll>' . $html . '</nav>';
}

function s110_tabs(array $items, string $label): string
{
    $html = '';
    foreach ($items as [$name, $url, $here]) {
        $html .= $url === '' ? '' : '<a href="' . esc_url($url) . '"' . ($here ? ' aria-current="page"' : '') . '>' . esc_html($name) . '</a>';
    }
    return $html === '' ? '' : '<nav class="s110-panes" aria-label="' . esc_attr($label) . '" data-scroll>' . $html . '</nav>';
}

function s110_numbers(array $rows): string
{
    $html = '';
    foreach ($rows as [$name, $value]) {
        $html .= '<div class="s110-number' . (mb_strlen((string) $value) > 9 ? ' s110-number-text' : '') . '"><dt>' . esc_html($name) . '</dt><dd>' . esc_html((string) $value) . '</dd></div>';
    }
    return '<dl class="s110-numset">' . $html . '</dl>';
}

function s110_meter(float $part, string $name, string $value = ''): string
{
    $part = max(0, min(100, $part));
    return '<div class="s110-meter"><span class="s110-meter-name">' . esc_html($name) . '</span><meter min="0" max="100" value="' . round($part, 1) . '">' . round($part) . '%</meter><b>' . esc_html($value !== '' ? $value : round($part) . '%') . '</b></div>';
}

function s110_table(array $heads, array $rows, string $class = '', string $caption = ''): string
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
    return '<div class="s110-slider"><table class="s110-table' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . ($caption !== '' ? '<caption>' . esc_html($caption) . '</caption>' : '') . '<thead><tr>' . $head . '</tr></thead><tbody>' . $body . '</tbody></table></div>';
}

function s110_who(array $who, int $size = 24): string
{
    $name = s110_logo($who, $size) . '<span>' . esc_html((string) $who['name']) . '</span>';
    return ($who['url'] ?? '') !== '' ? '<a class="s110-sender" href="' . esc_url($who['url']) . '">' . $name . '</a>' : '<span class="s110-sender">' . $name . '</span>';
}

function s110_form_marks(array $marks): string
{
    $html = '';
    foreach ($marks as $m) {
        $m = strtoupper((string) $m);
        if (isset(array('W' => 1, 'D' => 1, 'L' => 1)[$m])) {
            $html .= '<li class="s110-check-' . strtolower($m) . '">' . array('W' => 'T', 'D' => 'H', 'L' => 'B')[$m] . '<span class="s110-sr">' . array('W' => ' thắng', 'D' => ' hoà', 'L' => ' thua')[$m] . '</span></li>';
        }
    }
    return $html === '' ? '<span class="s110-zero">–</span>' : '<ol class="s110-marks">' . $html . '</ol>';
}

function s110_post_grid(array $posts, string $class = ''): string
{
    return $posts ? '<div class="s110-newslist' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . implode('', array_map('s110_ui_post', $posts)) . '</div>' : '';
}
