<?php
defined('ABSPATH') || exit;

function s150_section(string $title, string $body, string $link = '', string $label = 'Xem tất cả', string $class = ''): string
{
    return $body === '' ? '' : '<section class="s150-section' . ($class !== '' ? ' ' . esc_attr($class) : '') . '"><header class="s150-section-head"><h2 class="s150-section-title">' . esc_html($title) . '</h2>' . ($link !== '' ? '<a class="s150-section-link" href="' . esc_url($link) . '">' . esc_html($label) . s150_icon('go', 16) . '</a>' : '') . '</header>' . $body . '</section>';
}

function s150_day_tail(string $tail, int $from, int $to): string
{
    if ($tail === '') {
        return s150_day();
    }
    return s150_day_ok($tail) && $tail >= s150_day($from) && $tail <= s150_day($to) ? $tail : '';
}

function s150_day_nav(string $key, string $day, int $from, int $to): string
{
    $html = '';
    foreach (range($from, $to) as $i) {
        $d = s150_day($i);
        $url = s150_view_link($key, $i === 0 ? '' : $d);
        $html .= '<a href="' . esc_url($url) . '"' . ($d === $day ? ' aria-current="date"' : '') . '><small>' . ($i === 0 ? 'Hôm nay' : s150_weekday($d, true)) . '</small><b>' . s150_time('d/m', s150_day_ts($d)) . '</b></a>';
    }
    return '<nav class="s150-dates" aria-label="Chọn ngày" data-scroll>' . $html . '</nav>';
}

function s150_tabs(array $items, string $label): string
{
    $html = '';
    foreach ($items as [$name, $url, $here]) {
        $html .= $url === '' ? '' : '<a href="' . esc_url($url) . '"' . ($here ? ' aria-current="page"' : '') . '>' . esc_html($name) . '</a>';
    }
    return $html === '' ? '' : '<nav class="s150-switches" aria-label="' . esc_attr($label) . '" data-scroll>' . $html . '</nav>';
}

function s150_numbers(array $rows): string
{
    $html = '';
    foreach ($rows as [$name, $value]) {
        $html .= '<div class="s150-number' . (mb_strlen((string) $value) > 9 ? ' s150-number-text' : '') . '"><dt>' . esc_html($name) . '</dt><dd>' . esc_html((string) $value) . '</dd></div>';
    }
    return '<dl class="s150-figures">' . $html . '</dl>';
}

function s150_table(array $heads, array $rows, string $class = '', string $caption = ''): string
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
    return '<div class="s150-slider"><table class="s150-table' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . ($caption !== '' ? '<caption>' . esc_html($caption) . '</caption>' : '') . '<thead><tr>' . $head . '</tr></thead><tbody>' . $body . '</tbody></table></div>';
}

function s150_who(array $who, int $size = 24): string
{
    $name = s150_logo($who, $size) . '<span>' . esc_html((string) $who['name']) . '</span>';
    return ($who['url'] ?? '') !== '' ? '<a class="s150-author" href="' . esc_url($who['url']) . '">' . $name . '</a>' : '<span class="s150-author">' . $name . '</span>';
}

function s150_form_marks(array $marks): string
{
    $html = '';
    foreach ($marks as $m) {
        $m = strtoupper((string) $m);
        if (isset(array('W' => 1, 'D' => 1, 'L' => 1)[$m])) {
            $html .= '<li class="s150-markbit-' . strtolower($m) . '">' . array('W' => 'T', 'D' => 'H', 'L' => 'B')[$m] . '<span class="s150-sr">' . array('W' => ' thắng', 'D' => ' hoà', 'L' => ' thua')[$m] . '</span></li>';
        }
    }
    return $html === '' ? '<span class="s150-vacant">–</span>' : '<ol class="s150-marks">' . $html . '</ol>';
}

function s150_post_grid(array $posts, string $class = ''): string
{
    return $posts ? '<div class="s150-newslist' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . implode('', array_map('s150_ui_post', $posts)) . '</div>' : '';
}
