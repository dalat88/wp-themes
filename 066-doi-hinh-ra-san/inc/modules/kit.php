<?php
defined('ABSPATH') || exit;

function s139_section(string $title, string $body, string $link = '', string $label = 'Xem tất cả', string $class = ''): string
{
    return $body === '' ? '' : '<section class="s139-section' . ($class !== '' ? ' ' . esc_attr($class) : '') . '"><header class="s139-section-head"><h2 class="s139-section-title">' . esc_html($title) . '</h2>' . ($link !== '' ? '<a class="s139-section-link" href="' . esc_url($link) . '">' . esc_html($label) . s139_icon('go', 16) . '</a>' : '') . '</header>' . $body . '</section>';
}

function s139_day_tail(string $tail, int $from, int $to): string
{
    if ($tail === '') {
        return s139_day();
    }
    return s139_day_ok($tail) && $tail >= s139_day($from) && $tail <= s139_day($to) ? $tail : '';
}

function s139_day_nav(string $key, string $day, int $from, int $to): string
{
    $html = '';
    foreach (range($from, $to) as $i) {
        $d = s139_day($i);
        $url = s139_view_link($key, $i === 0 ? '' : $d);
        $html .= '<a href="' . esc_url($url) . '"' . ($d === $day ? ' aria-current="date"' : '') . '><small>' . ($i === 0 ? 'Hôm nay' : s139_weekday($d, true)) . '</small><b>' . s139_time('d/m', s139_day_ts($d)) . '</b></a>';
    }
    return '<nav class="s139-dates" aria-label="Chọn ngày" data-scroll>' . $html . '</nav>';
}

function s139_tabs(array $items, string $label): string
{
    $html = '';
    foreach ($items as [$name, $url, $here]) {
        $html .= $url === '' ? '' : '<a href="' . esc_url($url) . '"' . ($here ? ' aria-current="page"' : '') . '>' . esc_html($name) . '</a>';
    }
    return $html === '' ? '' : '<nav class="s139-panes" aria-label="' . esc_attr($label) . '" data-scroll>' . $html . '</nav>';
}

function s139_numbers(array $rows): string
{
    $html = '';
    foreach ($rows as [$name, $value]) {
        $html .= '<div class="s139-number' . (mb_strlen((string) $value) > 9 ? ' s139-number-text' : '') . '"><dt>' . esc_html($name) . '</dt><dd>' . esc_html((string) $value) . '</dd></div>';
    }
    return '<dl class="s139-digits">' . $html . '</dl>';
}

function s139_table(array $heads, array $rows, string $class = '', string $caption = ''): string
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
    return '<div class="s139-glide"><table class="s139-table' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . ($caption !== '' ? '<caption>' . esc_html($caption) . '</caption>' : '') . '<thead><tr>' . $head . '</tr></thead><tbody>' . $body . '</tbody></table></div>';
}

function s139_who(array $who, int $size = 24): string
{
    $name = s139_logo($who, $size) . '<span>' . esc_html((string) $who['name']) . '</span>';
    return ($who['url'] ?? '') !== '' ? '<a class="s139-speaker" href="' . esc_url($who['url']) . '">' . $name . '</a>' : '<span class="s139-speaker">' . $name . '</span>';
}

function s139_form_marks(array $marks): string
{
    $html = '';
    foreach ($marks as $m) {
        $m = strtoupper((string) $m);
        if (isset(array('W' => 1, 'D' => 1, 'L' => 1)[$m])) {
            $html .= '<li class="s139-badge-' . strtolower($m) . '">' . array('W' => 'T', 'D' => 'H', 'L' => 'B')[$m] . '<span class="s139-sr">' . array('W' => ' thắng', 'D' => ' hoà', 'L' => ' thua')[$m] . '</span></li>';
        }
    }
    return $html === '' ? '<span class="s139-zero">–</span>' : '<ol class="s139-marks">' . $html . '</ol>';
}

function s139_post_grid(array $posts, string $class = ''): string
{
    return $posts ? '<div class="s139-writings' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . implode('', array_map('s139_ui_post', $posts)) . '</div>' : '';
}
