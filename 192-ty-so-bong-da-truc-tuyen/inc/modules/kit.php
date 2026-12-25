<?php
defined('ABSPATH') || exit;

function s102_section(string $title, string $body, string $link = '', string $label = 'Xem tất cả', string $class = ''): string
{
    return $body === '' ? '' : '<section class="s102-section' . ($class !== '' ? ' ' . esc_attr($class) : '') . '"><header class="s102-section-head"><h2 class="s102-section-title">' . esc_html($title) . '</h2>' . ($link !== '' ? '<a class="s102-section-link" href="' . esc_url($link) . '">' . esc_html($label) . s102_icon('go', 16) . '</a>' : '') . '</header>' . $body . '</section>';
}

function s102_day_tail(string $tail, int $from, int $to): string
{
    if ($tail === '') {
        return s102_day();
    }
    return s102_day_ok($tail) && $tail >= s102_day($from) && $tail <= s102_day($to) ? $tail : '';
}

function s102_day_nav(string $key, string $day, int $from, int $to): string
{
    $html = '';
    foreach (range($from, $to) as $i) {
        $d = s102_day($i);
        $url = s102_view_link($key, $i === 0 ? '' : $d);
        $html .= '<a href="' . esc_url($url) . '"' . ($d === $day ? ' aria-current="date"' : '') . '><small>' . ($i === 0 ? 'Hôm nay' : s102_weekday($d, true)) . '</small><b>' . s102_time('d/m', s102_day_ts($d)) . '</b></a>';
    }
    return '<nav class="s102-dates" aria-label="Chọn ngày" data-scroll>' . $html . '</nav>';
}

function s102_tabs(array $items, string $label): string
{
    $html = '';
    foreach ($items as [$name, $url, $here]) {
        $html .= $url === '' ? '' : '<a href="' . esc_url($url) . '"' . ($here ? ' aria-current="page"' : '') . '>' . esc_html($name) . '</a>';
    }
    return $html === '' ? '' : '<nav class="s102-tabset" aria-label="' . esc_attr($label) . '" data-scroll>' . $html . '</nav>';
}

function s102_numbers(array $rows): string
{
    $html = '';
    foreach ($rows as [$name, $value]) {
        $html .= '<div class="s102-number' . (mb_strlen((string) $value) > 9 ? ' s102-number-text' : '') . '"><dt>' . esc_html($name) . '</dt><dd>' . esc_html((string) $value) . '</dd></div>';
    }
    return '<dl class="s102-counts">' . $html . '</dl>';
}

function s102_table(array $heads, array $rows, string $class = '', string $caption = ''): string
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
    return '<div class="s102-overflow"><table class="s102-table' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . ($caption !== '' ? '<caption>' . esc_html($caption) . '</caption>' : '') . '<thead><tr>' . $head . '</tr></thead><tbody>' . $body . '</tbody></table></div>';
}

function s102_who(array $who, int $size = 24): string
{
    $name = s102_logo($who, $size) . '<span>' . esc_html((string) $who['name']) . '</span>';
    return ($who['url'] ?? '') !== '' ? '<a class="s102-author" href="' . esc_url($who['url']) . '">' . $name . '</a>' : '<span class="s102-author">' . $name . '</span>';
}

function s102_form_marks(array $marks): string
{
    $html = '';
    foreach ($marks as $m) {
        $m = strtoupper((string) $m);
        if (isset(array('W' => 1, 'D' => 1, 'L' => 1)[$m])) {
            $html .= '<li class="s102-badge-' . strtolower($m) . '">' . array('W' => 'T', 'D' => 'H', 'L' => 'B')[$m] . '<span class="s102-sr">' . array('W' => ' thắng', 'D' => ' hoà', 'L' => ' thua')[$m] . '</span></li>';
        }
    }
    return $html === '' ? '<span class="s102-vacant">–</span>' : '<ol class="s102-marks">' . $html . '</ol>';
}

function s102_post_grid(array $posts, string $class = ''): string
{
    return $posts ? '<div class="s102-postlist' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . implode('', array_map('s102_ui_post', $posts)) . '</div>' : '';
}
