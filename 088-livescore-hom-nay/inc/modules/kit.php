<?php
defined('ABSPATH') || exit;

function s105_section(string $title, string $body, string $link = '', string $label = 'Xem tất cả', string $class = ''): string
{
    return $body === '' ? '' : '<section class="s105-section' . ($class !== '' ? ' ' . esc_attr($class) : '') . '"><header class="s105-section-head"><h2 class="s105-section-title">' . esc_html($title) . '</h2>' . ($link !== '' ? '<a class="s105-section-link" href="' . esc_url($link) . '">' . esc_html($label) . s105_icon('go', 16) . '</a>' : '') . '</header>' . $body . '</section>';
}

function s105_day_tail(string $tail, int $from, int $to): string
{
    if ($tail === '') {
        return s105_day();
    }
    return s105_day_ok($tail) && $tail >= s105_day($from) && $tail <= s105_day($to) ? $tail : '';
}

function s105_day_nav(string $key, string $day, int $from, int $to): string
{
    $html = '';
    foreach (range($from, $to) as $i) {
        $d = s105_day($i);
        $url = s105_view_link($key, $i === 0 ? '' : $d);
        $html .= '<a href="' . esc_url($url) . '"' . ($d === $day ? ' aria-current="date"' : '') . '><small>' . ($i === 0 ? 'Hôm nay' : s105_weekday($d, true)) . '</small><b>' . s105_time('d/m', s105_day_ts($d)) . '</b></a>';
    }
    return '<nav class="s105-weekbar" aria-label="Chọn ngày" data-scroll>' . $html . '</nav>';
}

function s105_tabs(array $items, string $label): string
{
    $html = '';
    foreach ($items as [$name, $url, $here]) {
        $html .= $url === '' ? '' : '<a href="' . esc_url($url) . '"' . ($here ? ' aria-current="page"' : '') . '>' . esc_html($name) . '</a>';
    }
    return $html === '' ? '' : '<nav class="s105-panes" aria-label="' . esc_attr($label) . '" data-scroll>' . $html . '</nav>';
}

function s105_numbers(array $rows): string
{
    $html = '';
    foreach ($rows as [$name, $value]) {
        $html .= '<div class="s105-number' . (mb_strlen((string) $value) > 9 ? ' s105-number-text' : '') . '"><dt>' . esc_html($name) . '</dt><dd>' . esc_html((string) $value) . '</dd></div>';
    }
    return '<dl class="s105-numset">' . $html . '</dl>';
}

function s105_table(array $heads, array $rows, string $class = '', string $caption = ''): string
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
    return '<div class="s105-slider"><table class="s105-table' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . ($caption !== '' ? '<caption>' . esc_html($caption) . '</caption>' : '') . '<thead><tr>' . $head . '</tr></thead><tbody>' . $body . '</tbody></table></div>';
}

function s105_who(array $who, int $size = 24): string
{
    $name = s105_logo($who, $size) . '<span>' . esc_html((string) $who['name']) . '</span>';
    return ($who['url'] ?? '') !== '' ? '<a class="s105-author" href="' . esc_url($who['url']) . '">' . $name . '</a>' : '<span class="s105-author">' . $name . '</span>';
}

function s105_form_marks(array $marks): string
{
    $html = '';
    foreach ($marks as $m) {
        $m = strtoupper((string) $m);
        if (isset(array('W' => 1, 'D' => 1, 'L' => 1)[$m])) {
            $html .= '<li class="s105-badge-' . strtolower($m) . '">' . array('W' => 'T', 'D' => 'H', 'L' => 'B')[$m] . '<span class="s105-sr">' . array('W' => ' thắng', 'D' => ' hoà', 'L' => ' thua')[$m] . '</span></li>';
        }
    }
    return $html === '' ? '<span class="s105-void">–</span>' : '<ol class="s105-marks">' . $html . '</ol>';
}

function s105_post_grid(array $posts, string $class = ''): string
{
    return $posts ? '<div class="s105-stories' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . implode('', array_map('s105_ui_post', $posts)) . '</div>' : '';
}
