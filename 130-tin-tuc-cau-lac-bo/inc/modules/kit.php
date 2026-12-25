<?php
defined('ABSPATH') || exit;

function s148_section(string $title, string $body, string $link = '', string $label = 'Xem tất cả', string $class = ''): string
{
    return $body === '' ? '' : '<section class="s148-section' . ($class !== '' ? ' ' . esc_attr($class) : '') . '"><header class="s148-section-head"><h2 class="s148-section-title">' . esc_html($title) . '</h2>' . ($link !== '' ? '<a class="s148-section-link" href="' . esc_url($link) . '">' . esc_html($label) . s148_icon('go', 16) . '</a>' : '') . '</header>' . $body . '</section>';
}

function s148_day_tail(string $tail, int $from, int $to): string
{
    if ($tail === '') {
        return s148_day();
    }
    return s148_day_ok($tail) && $tail >= s148_day($from) && $tail <= s148_day($to) ? $tail : '';
}

function s148_day_nav(string $key, string $day, int $from, int $to): string
{
    $html = '';
    foreach (range($from, $to) as $i) {
        $d = s148_day($i);
        $url = s148_view_link($key, $i === 0 ? '' : $d);
        $html .= '<a href="' . esc_url($url) . '"' . ($d === $day ? ' aria-current="date"' : '') . '><small>' . ($i === 0 ? 'Hôm nay' : s148_weekday($d, true)) . '</small><b>' . s148_time('d/m', s148_day_ts($d)) . '</b></a>';
    }
    return '<nav class="s148-daybar" aria-label="Chọn ngày" data-scroll>' . $html . '</nav>';
}

function s148_tabs(array $items, string $label): string
{
    $html = '';
    foreach ($items as [$name, $url, $here]) {
        $html .= $url === '' ? '' : '<a href="' . esc_url($url) . '"' . ($here ? ' aria-current="page"' : '') . '>' . esc_html($name) . '</a>';
    }
    return $html === '' ? '' : '<nav class="s148-segments" aria-label="' . esc_attr($label) . '" data-scroll>' . $html . '</nav>';
}

function s148_numbers(array $rows): string
{
    $html = '';
    foreach ($rows as [$name, $value]) {
        $html .= '<div class="s148-number' . (mb_strlen((string) $value) > 9 ? ' s148-number-text' : '') . '"><dt>' . esc_html($name) . '</dt><dd>' . esc_html((string) $value) . '</dd></div>';
    }
    return '<dl class="s148-numset">' . $html . '</dl>';
}

function s148_meter(float $part, string $name, string $value = ''): string
{
    $part = max(0, min(100, $part));
    return '<div class="s148-meter"><span class="s148-meter-name">' . esc_html($name) . '</span><meter min="0" max="100" value="' . round($part, 1) . '">' . round($part) . '%</meter><b>' . esc_html($value !== '' ? $value : round($part) . '%') . '</b></div>';
}

function s148_table(array $heads, array $rows, string $class = '', string $caption = ''): string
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
    return '<div class="s148-roll"><table class="s148-table' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . ($caption !== '' ? '<caption>' . esc_html($caption) . '</caption>' : '') . '<thead><tr>' . $head . '</tr></thead><tbody>' . $body . '</tbody></table></div>';
}

function s148_who(array $who, int $size = 24): string
{
    $name = s148_logo($who, $size) . '<span>' . esc_html((string) $who['name']) . '</span>';
    return ($who['url'] ?? '') !== '' ? '<a class="s148-sender" href="' . esc_url($who['url']) . '">' . $name . '</a>' : '<span class="s148-sender">' . $name . '</span>';
}

function s148_form_marks(array $marks): string
{
    $html = '';
    foreach ($marks as $m) {
        $m = strtoupper((string) $m);
        if (isset(array('W' => 1, 'D' => 1, 'L' => 1)[$m])) {
            $html .= '<li class="s148-badge-' . strtolower($m) . '">' . array('W' => 'T', 'D' => 'H', 'L' => 'B')[$m] . '<span class="s148-sr">' . array('W' => ' thắng', 'D' => ' hoà', 'L' => ' thua')[$m] . '</span></li>';
        }
    }
    return $html === '' ? '<span class="s148-blankbox">–</span>' : '<ol class="s148-marks">' . $html . '</ol>';
}

function s148_post_grid(array $posts, string $class = ''): string
{
    return $posts ? '<div class="s148-articles' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . implode('', array_map('s148_ui_post', $posts)) . '</div>' : '';
}
