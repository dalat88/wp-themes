<?php
defined('ABSPATH') || exit;

function s103_section(string $title, string $body, string $link = '', string $label = 'Xem tất cả', string $class = ''): string
{
    return $body === '' ? '' : '<section class="s103-section' . ($class !== '' ? ' ' . esc_attr($class) : '') . '"><header class="s103-section-head"><h2 class="s103-section-title">' . esc_html($title) . '</h2>' . ($link !== '' ? '<a class="s103-section-link" href="' . esc_url($link) . '">' . esc_html($label) . s103_icon('go', 16) . '</a>' : '') . '</header>' . $body . '</section>';
}

function s103_day_tail(string $tail, int $from, int $to): string
{
    if ($tail === '') {
        return s103_day();
    }
    return s103_day_ok($tail) && $tail >= s103_day($from) && $tail <= s103_day($to) ? $tail : '';
}

function s103_day_nav(string $key, string $day, int $from, int $to): string
{
    $html = '';
    foreach (range($from, $to) as $i) {
        $d = s103_day($i);
        $url = s103_view_link($key, $i === 0 ? '' : $d);
        $html .= '<a href="' . esc_url($url) . '"' . ($d === $day ? ' aria-current="date"' : '') . '><small>' . ($i === 0 ? 'Hôm nay' : s103_weekday($d, true)) . '</small><b>' . s103_time('d/m', s103_day_ts($d)) . '</b></a>';
    }
    return '<nav class="s103-dayset" aria-label="Chọn ngày" data-scroll>' . $html . '</nav>';
}

function s103_tabs(array $items, string $label): string
{
    $html = '';
    foreach ($items as [$name, $url, $here]) {
        $html .= $url === '' ? '' : '<a href="' . esc_url($url) . '"' . ($here ? ' aria-current="page"' : '') . '>' . esc_html($name) . '</a>';
    }
    return $html === '' ? '' : '<nav class="s103-tabrow" aria-label="' . esc_attr($label) . '" data-scroll>' . $html . '</nav>';
}

function s103_numbers(array $rows): string
{
    $html = '';
    foreach ($rows as [$name, $value]) {
        $html .= '<div class="s103-number' . (mb_strlen((string) $value) > 9 ? ' s103-number-text' : '') . '"><dt>' . esc_html($name) . '</dt><dd>' . esc_html((string) $value) . '</dd></div>';
    }
    return '<dl class="s103-digits">' . $html . '</dl>';
}

function s103_table(array $heads, array $rows, string $class = '', string $caption = ''): string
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
    return '<div class="s103-slider"><table class="s103-table' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . ($caption !== '' ? '<caption>' . esc_html($caption) . '</caption>' : '') . '<thead><tr>' . $head . '</tr></thead><tbody>' . $body . '</tbody></table></div>';
}

function s103_who(array $who, int $size = 24): string
{
    $name = s103_logo($who, $size) . '<span>' . esc_html((string) $who['name']) . '</span>';
    return ($who['url'] ?? '') !== '' ? '<a class="s103-author" href="' . esc_url($who['url']) . '">' . $name . '</a>' : '<span class="s103-author">' . $name . '</span>';
}

function s103_form_marks(array $marks): string
{
    $html = '';
    foreach ($marks as $m) {
        $m = strtoupper((string) $m);
        if (isset(array('W' => 1, 'D' => 1, 'L' => 1)[$m])) {
            $html .= '<li class="s103-markbit-' . strtolower($m) . '">' . array('W' => 'T', 'D' => 'H', 'L' => 'B')[$m] . '<span class="s103-sr">' . array('W' => ' thắng', 'D' => ' hoà', 'L' => ' thua')[$m] . '</span></li>';
        }
    }
    return $html === '' ? '<span class="s103-nil">–</span>' : '<ol class="s103-marks">' . $html . '</ol>';
}

function s103_post_grid(array $posts, string $class = ''): string
{
    return $posts ? '<div class="s103-writings' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . implode('', array_map('s103_ui_post', $posts)) . '</div>' : '';
}
