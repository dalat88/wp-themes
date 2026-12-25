<?php
defined('ABSPATH') || exit;

function s182_section(string $title, string $body, string $link = '', string $label = 'Xem tất cả', string $class = ''): string
{
    return $body === '' ? '' : '<section class="s182-section' . ($class !== '' ? ' ' . esc_attr($class) : '') . '"><header class="s182-section-head"><h2 class="s182-section-title">' . esc_html($title) . '</h2>' . ($link !== '' ? '<a class="s182-section-link" href="' . esc_url($link) . '">' . esc_html($label) . s182_icon('go', 16) . '</a>' : '') . '</header>' . $body . '</section>';
}

function s182_day_tail(string $tail, int $from, int $to): string
{
    if ($tail === '') {
        return s182_day();
    }
    return s182_day_ok($tail) && $tail >= s182_day($from) && $tail <= s182_day($to) ? $tail : '';
}

function s182_day_nav(string $key, string $day, int $from, int $to): string
{
    $html = '';
    foreach (range($from, $to) as $i) {
        $d = s182_day($i);
        $url = s182_view_link($key, $i === 0 ? '' : $d);
        $html .= '<a href="' . esc_url($url) . '"' . ($d === $day ? ' aria-current="date"' : '') . '><small>' . ($i === 0 ? 'Hôm nay' : s182_weekday($d, true)) . '</small><b>' . s182_time('d/m', s182_day_ts($d)) . '</b></a>';
    }
    return '<nav class="s182-dayset" aria-label="Chọn ngày" data-scroll>' . $html . '</nav>';
}

function s182_numbers(array $rows): string
{
    $html = '';
    foreach ($rows as [$name, $value]) {
        $html .= '<div class="s182-number' . (mb_strlen((string) $value) > 9 ? ' s182-number-text' : '') . '"><dt>' . esc_html($name) . '</dt><dd>' . esc_html((string) $value) . '</dd></div>';
    }
    return '<dl class="s182-statnums">' . $html . '</dl>';
}

function s182_table(array $heads, array $rows, string $class = '', string $caption = ''): string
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
    return '<div class="s182-slider"><table class="s182-table' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . ($caption !== '' ? '<caption>' . esc_html($caption) . '</caption>' : '') . '<thead><tr>' . $head . '</tr></thead><tbody>' . $body . '</tbody></table></div>';
}

function s182_who(array $who, int $size = 24): string
{
    $name = s182_logo($who, $size) . '<span>' . esc_html((string) $who['name']) . '</span>';
    return ($who['url'] ?? '') !== '' ? '<a class="s182-author" href="' . esc_url($who['url']) . '">' . $name . '</a>' : '<span class="s182-author">' . $name . '</span>';
}

function s182_form_marks(array $marks): string
{
    $html = '';
    foreach ($marks as $m) {
        $m = strtoupper((string) $m);
        if (isset(array('W' => 1, 'D' => 1, 'L' => 1)[$m])) {
            $html .= '<li class="s182-seal-' . strtolower($m) . '">' . array('W' => 'T', 'D' => 'H', 'L' => 'B')[$m] . '<span class="s182-sr">' . array('W' => ' thắng', 'D' => ' hoà', 'L' => ' thua')[$m] . '</span></li>';
        }
    }
    return $html === '' ? '<span class="s182-blankbox">–</span>' : '<ol class="s182-marks">' . $html . '</ol>';
}

function s182_post_grid(array $posts, string $class = ''): string
{
    return $posts ? '<div class="s182-newslist' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . implode('', array_map('s182_ui_post', $posts)) . '</div>' : '';
}
