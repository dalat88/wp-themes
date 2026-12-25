<?php
defined('ABSPATH') || exit;

function s121_section(string $title, string $body, string $link = '', string $label = 'Xem tất cả', string $class = ''): string
{
    return $body === '' ? '' : '<section class="s121-section' . ($class !== '' ? ' ' . esc_attr($class) : '') . '"><header class="s121-section-head"><h2 class="s121-section-title">' . esc_html($title) . '</h2>' . ($link !== '' ? '<a class="s121-section-link" href="' . esc_url($link) . '">' . esc_html($label) . s121_icon('go', 16) . '</a>' : '') . '</header>' . $body . '</section>';
}

function s121_day_tail(string $tail, int $from, int $to): string
{
    if ($tail === '') {
        return s121_day();
    }
    return s121_day_ok($tail) && $tail >= s121_day($from) && $tail <= s121_day($to) ? $tail : '';
}

function s121_day_nav(string $key, string $day, int $from, int $to): string
{
    $html = '';
    foreach (range($from, $to) as $i) {
        $d = s121_day($i);
        $url = s121_view_link($key, $i === 0 ? '' : $d);
        $html .= '<a href="' . esc_url($url) . '"' . ($d === $day ? ' aria-current="date"' : '') . '><small>' . ($i === 0 ? 'Hôm nay' : s121_weekday($d, true)) . '</small><b>' . s121_time('d/m', s121_day_ts($d)) . '</b></a>';
    }
    return '<nav class="s121-dayset" aria-label="Chọn ngày" data-scroll>' . $html . '</nav>';
}

function s121_tabs(array $items, string $label): string
{
    $html = '';
    foreach ($items as [$name, $url, $here]) {
        $html .= $url === '' ? '' : '<a href="' . esc_url($url) . '"' . ($here ? ' aria-current="page"' : '') . '>' . esc_html($name) . '</a>';
    }
    return $html === '' ? '' : '<nav class="s121-tabrow" aria-label="' . esc_attr($label) . '" data-scroll>' . $html . '</nav>';
}

function s121_numbers(array $rows): string
{
    $html = '';
    foreach ($rows as [$name, $value]) {
        $html .= '<div class="s121-number' . (mb_strlen((string) $value) > 9 ? ' s121-number-text' : '') . '"><dt>' . esc_html($name) . '</dt><dd>' . esc_html((string) $value) . '</dd></div>';
    }
    return '<dl class="s121-digits">' . $html . '</dl>';
}

function s121_table(array $heads, array $rows, string $class = '', string $caption = ''): string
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
    return '<div class="s121-swipe"><table class="s121-table' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . ($caption !== '' ? '<caption>' . esc_html($caption) . '</caption>' : '') . '<thead><tr>' . $head . '</tr></thead><tbody>' . $body . '</tbody></table></div>';
}

function s121_who(array $who, int $size = 24): string
{
    $name = s121_logo($who, $size) . '<span>' . esc_html((string) $who['name']) . '</span>';
    return ($who['url'] ?? '') !== '' ? '<a class="s121-author" href="' . esc_url($who['url']) . '">' . $name . '</a>' : '<span class="s121-author">' . $name . '</span>';
}

function s121_form_marks(array $marks): string
{
    $html = '';
    foreach ($marks as $m) {
        $m = strtoupper((string) $m);
        if (isset(array('W' => 1, 'D' => 1, 'L' => 1)[$m])) {
            $html .= '<li class="s121-check-' . strtolower($m) . '">' . array('W' => 'T', 'D' => 'H', 'L' => 'B')[$m] . '<span class="s121-sr">' . array('W' => ' thắng', 'D' => ' hoà', 'L' => ' thua')[$m] . '</span></li>';
        }
    }
    return $html === '' ? '<span class="s121-void">–</span>' : '<ol class="s121-marks">' . $html . '</ol>';
}

function s121_post_grid(array $posts, string $class = ''): string
{
    return $posts ? '<div class="s121-stories' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . implode('', array_map('s121_ui_post', $posts)) . '</div>' : '';
}
