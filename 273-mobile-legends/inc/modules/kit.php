<?php
defined('ABSPATH') || exit;

function s189_section(string $title, string $body, string $link = '', string $label = 'Xem tất cả', string $class = ''): string
{
    return $body === '' ? '' : '<section class="s189-section' . ($class !== '' ? ' ' . esc_attr($class) : '') . '"><header class="s189-section-head"><h2 class="s189-section-title">' . esc_html($title) . '</h2>' . ($link !== '' ? '<a class="s189-section-link" href="' . esc_url($link) . '">' . esc_html($label) . s189_icon('go', 16) . '</a>' : '') . '</header>' . $body . '</section>';
}

function s189_day_tail(string $tail, int $from, int $to): string
{
    if ($tail === '') {
        return s189_day();
    }
    return s189_day_ok($tail) && $tail >= s189_day($from) && $tail <= s189_day($to) ? $tail : '';
}

function s189_day_nav(string $key, string $day, int $from, int $to): string
{
    $html = '';
    foreach (range($from, $to) as $i) {
        $d = s189_day($i);
        $url = s189_view_link($key, $i === 0 ? '' : $d);
        $html .= '<a href="' . esc_url($url) . '"' . ($d === $day ? ' aria-current="date"' : '') . '><small>' . ($i === 0 ? 'Hôm nay' : s189_weekday($d, true)) . '</small><b>' . s189_time('d/m', s189_day_ts($d)) . '</b></a>';
    }
    return '<nav class="s189-dates" aria-label="Chọn ngày" data-scroll>' . $html . '</nav>';
}

function s189_numbers(array $rows): string
{
    $html = '';
    foreach ($rows as [$name, $value]) {
        $html .= '<div class="s189-number' . (mb_strlen((string) $value) > 9 ? ' s189-number-text' : '') . '"><dt>' . esc_html($name) . '</dt><dd>' . esc_html((string) $value) . '</dd></div>';
    }
    return '<dl class="s189-figures">' . $html . '</dl>';
}

function s189_table(array $heads, array $rows, string $class = '', string $caption = ''): string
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
    return '<div class="s189-slider"><table class="s189-table' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . ($caption !== '' ? '<caption>' . esc_html($caption) . '</caption>' : '') . '<thead><tr>' . $head . '</tr></thead><tbody>' . $body . '</tbody></table></div>';
}

function s189_who(array $who, int $size = 24): string
{
    $name = s189_logo($who, $size) . '<span>' . esc_html((string) $who['name']) . '</span>';
    return ($who['url'] ?? '') !== '' ? '<a class="s189-author" href="' . esc_url($who['url']) . '">' . $name . '</a>' : '<span class="s189-author">' . $name . '</span>';
}

function s189_form_marks(array $marks): string
{
    $html = '';
    foreach ($marks as $m) {
        $m = strtoupper((string) $m);
        if (isset(array('W' => 1, 'D' => 1, 'L' => 1)[$m])) {
            $html .= '<li class="s189-markbit-' . strtolower($m) . '">' . array('W' => 'T', 'D' => 'H', 'L' => 'B')[$m] . '<span class="s189-sr">' . array('W' => ' thắng', 'D' => ' hoà', 'L' => ' thua')[$m] . '</span></li>';
        }
    }
    return $html === '' ? '<span class="s189-nil">–</span>' : '<ol class="s189-marks">' . $html . '</ol>';
}

function s189_post_grid(array $posts, string $class = ''): string
{
    return $posts ? '<div class="s189-newslist' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . implode('', array_map('s189_ui_post', $posts)) . '</div>' : '';
}
