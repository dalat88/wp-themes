<?php
defined('ABSPATH') || exit;

function s193_section(string $title, string $body, string $link = '', string $label = 'Xem tất cả', string $class = ''): string
{
    return $body === '' ? '' : '<section class="s193-section' . ($class !== '' ? ' ' . esc_attr($class) : '') . '"><header class="s193-section-head"><h2 class="s193-section-title">' . esc_html($title) . '</h2>' . ($link !== '' ? '<a class="s193-section-link" href="' . esc_url($link) . '">' . esc_html($label) . s193_icon('go', 16) . '</a>' : '') . '</header>' . $body . '</section>';
}

function s193_day_tail(string $tail, int $from, int $to): string
{
    if ($tail === '') {
        return s193_day();
    }
    return s193_day_ok($tail) && $tail >= s193_day($from) && $tail <= s193_day($to) ? $tail : '';
}

function s193_day_nav(string $key, string $day, int $from, int $to): string
{
    $html = '';
    foreach (range($from, $to) as $i) {
        $d = s193_day($i);
        $url = s193_view_link($key, $i === 0 ? '' : $d);
        $html .= '<a href="' . esc_url($url) . '"' . ($d === $day ? ' aria-current="date"' : '') . '><small>' . ($i === 0 ? 'Hôm nay' : s193_weekday($d, true)) . '</small><b>' . s193_time('d/m', s193_day_ts($d)) . '</b></a>';
    }
    return '<nav class="s193-weekbar" aria-label="Chọn ngày" data-scroll>' . $html . '</nav>';
}

function s193_tabs(array $items, string $label): string
{
    $html = '';
    foreach ($items as [$name, $url, $here]) {
        $html .= $url === '' ? '' : '<a href="' . esc_url($url) . '"' . ($here ? ' aria-current="page"' : '') . '>' . esc_html($name) . '</a>';
    }
    return $html === '' ? '' : '<nav class="s193-tabline" aria-label="' . esc_attr($label) . '" data-scroll>' . $html . '</nav>';
}

function s193_numbers(array $rows): string
{
    $html = '';
    foreach ($rows as [$name, $value]) {
        $html .= '<div class="s193-number' . (mb_strlen((string) $value) > 9 ? ' s193-number-text' : '') . '"><dt>' . esc_html($name) . '</dt><dd>' . esc_html((string) $value) . '</dd></div>';
    }
    return '<dl class="s193-numerals">' . $html . '</dl>';
}

function s193_table(array $heads, array $rows, string $class = '', string $caption = ''): string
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
    return '<div class="s193-roll"><table class="s193-table' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . ($caption !== '' ? '<caption>' . esc_html($caption) . '</caption>' : '') . '<thead><tr>' . $head . '</tr></thead><tbody>' . $body . '</tbody></table></div>';
}

function s193_who(array $who, int $size = 24): string
{
    $name = s193_logo($who, $size) . '<span>' . esc_html((string) $who['name']) . '</span>';
    return ($who['url'] ?? '') !== '' ? '<a class="s193-byname" href="' . esc_url($who['url']) . '">' . $name . '</a>' : '<span class="s193-byname">' . $name . '</span>';
}

function s193_form_marks(array $marks): string
{
    $html = '';
    foreach ($marks as $m) {
        $m = strtoupper((string) $m);
        if (isset(array('W' => 1, 'D' => 1, 'L' => 1)[$m])) {
            $html .= '<li class="s193-badge-' . strtolower($m) . '">' . array('W' => 'T', 'D' => 'H', 'L' => 'B')[$m] . '<span class="s193-sr">' . array('W' => ' thắng', 'D' => ' hoà', 'L' => ' thua')[$m] . '</span></li>';
        }
    }
    return $html === '' ? '<span class="s193-blankbox">–</span>' : '<ol class="s193-marks">' . $html . '</ol>';
}

function s193_post_grid(array $posts, string $class = ''): string
{
    return $posts ? '<div class="s193-articles' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . implode('', array_map('s193_ui_post', $posts)) . '</div>' : '';
}
