<?php
defined('ABSPATH') || exit;

function s141_section(string $title, string $body, string $link = '', string $label = 'Xem tất cả', string $class = ''): string
{
    return $body === '' ? '' : '<section class="s141-section' . ($class !== '' ? ' ' . esc_attr($class) : '') . '"><header class="s141-section-head"><h2 class="s141-section-title">' . esc_html($title) . '</h2>' . ($link !== '' ? '<a class="s141-section-link" href="' . esc_url($link) . '">' . esc_html($label) . s141_icon('go', 16) . '</a>' : '') . '</header>' . $body . '</section>';
}

function s141_day_tail(string $tail, int $from, int $to): string
{
    if ($tail === '') {
        return s141_day();
    }
    return s141_day_ok($tail) && $tail >= s141_day($from) && $tail <= s141_day($to) ? $tail : '';
}

function s141_day_nav(string $key, string $day, int $from, int $to): string
{
    $html = '';
    foreach (range($from, $to) as $i) {
        $d = s141_day($i);
        $url = s141_view_link($key, $i === 0 ? '' : $d);
        $html .= '<a href="' . esc_url($url) . '"' . ($d === $day ? ' aria-current="date"' : '') . '><small>' . ($i === 0 ? 'Hôm nay' : s141_weekday($d, true)) . '</small><b>' . s141_time('d/m', s141_day_ts($d)) . '</b></a>';
    }
    return '<nav class="s141-weekbar" aria-label="Chọn ngày" data-scroll>' . $html . '</nav>';
}

function s141_tabs(array $items, string $label): string
{
    $html = '';
    foreach ($items as [$name, $url, $here]) {
        $html .= $url === '' ? '' : '<a href="' . esc_url($url) . '"' . ($here ? ' aria-current="page"' : '') . '>' . esc_html($name) . '</a>';
    }
    return $html === '' ? '' : '<nav class="s141-segments" aria-label="' . esc_attr($label) . '" data-scroll>' . $html . '</nav>';
}

function s141_numbers(array $rows): string
{
    $html = '';
    foreach ($rows as [$name, $value]) {
        $html .= '<div class="s141-number' . (mb_strlen((string) $value) > 9 ? ' s141-number-text' : '') . '"><dt>' . esc_html($name) . '</dt><dd>' . esc_html((string) $value) . '</dd></div>';
    }
    return '<dl class="s141-statnums">' . $html . '</dl>';
}

function s141_table(array $heads, array $rows, string $class = '', string $caption = ''): string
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
    return '<div class="s141-slider"><table class="s141-table' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . ($caption !== '' ? '<caption>' . esc_html($caption) . '</caption>' : '') . '<thead><tr>' . $head . '</tr></thead><tbody>' . $body . '</tbody></table></div>';
}

function s141_who(array $who, int $size = 24): string
{
    $name = s141_logo($who, $size) . '<span>' . esc_html((string) $who['name']) . '</span>';
    return ($who['url'] ?? '') !== '' ? '<a class="s141-writer" href="' . esc_url($who['url']) . '">' . $name . '</a>' : '<span class="s141-writer">' . $name . '</span>';
}

function s141_form_marks(array $marks): string
{
    $html = '';
    foreach ($marks as $m) {
        $m = strtoupper((string) $m);
        if (isset(array('W' => 1, 'D' => 1, 'L' => 1)[$m])) {
            $html .= '<li class="s141-badge-' . strtolower($m) . '">' . array('W' => 'T', 'D' => 'H', 'L' => 'B')[$m] . '<span class="s141-sr">' . array('W' => ' thắng', 'D' => ' hoà', 'L' => ' thua')[$m] . '</span></li>';
        }
    }
    return $html === '' ? '<span class="s141-vacant">–</span>' : '<ol class="s141-marks">' . $html . '</ol>';
}

function s141_post_grid(array $posts, string $class = ''): string
{
    return $posts ? '<div class="s141-pieces' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . implode('', array_map('s141_ui_post', $posts)) . '</div>' : '';
}
