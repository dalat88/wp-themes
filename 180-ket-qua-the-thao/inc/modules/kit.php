<?php
defined('ABSPATH') || exit;

function s198_section(string $title, string $body, string $link = '', string $label = 'Xem tất cả', string $class = ''): string
{
    return $body === '' ? '' : '<section class="s198-section' . ($class !== '' ? ' ' . esc_attr($class) : '') . '"><header class="s198-section-head"><h2 class="s198-section-title">' . esc_html($title) . '</h2>' . ($link !== '' ? '<a class="s198-section-link" href="' . esc_url($link) . '">' . esc_html($label) . s198_icon('go', 16) . '</a>' : '') . '</header>' . $body . '</section>';
}

function s198_day_tail(string $tail, int $from, int $to): string
{
    if ($tail === '') {
        return s198_day();
    }
    return s198_day_ok($tail) && $tail >= s198_day($from) && $tail <= s198_day($to) ? $tail : '';
}

function s198_day_nav(string $key, string $day, int $from, int $to): string
{
    $html = '';
    foreach (range($from, $to) as $i) {
        $d = s198_day($i);
        $url = s198_view_link($key, $i === 0 ? '' : $d);
        $html .= '<a href="' . esc_url($url) . '"' . ($d === $day ? ' aria-current="date"' : '') . '><small>' . ($i === 0 ? 'Hôm nay' : s198_weekday($d, true)) . '</small><b>' . s198_time('d/m', s198_day_ts($d)) . '</b></a>';
    }
    return '<nav class="s198-daylist" aria-label="Chọn ngày" data-scroll>' . $html . '</nav>';
}

function s198_tabs(array $items, string $label): string
{
    $html = '';
    foreach ($items as [$name, $url, $here]) {
        $html .= $url === '' ? '' : '<a href="' . esc_url($url) . '"' . ($here ? ' aria-current="page"' : '') . '>' . esc_html($name) . '</a>';
    }
    return $html === '' ? '' : '<nav class="s198-switches" aria-label="' . esc_attr($label) . '" data-scroll>' . $html . '</nav>';
}

function s198_numbers(array $rows): string
{
    $html = '';
    foreach ($rows as [$name, $value]) {
        $html .= '<div class="s198-number' . (mb_strlen((string) $value) > 9 ? ' s198-number-text' : '') . '"><dt>' . esc_html($name) . '</dt><dd>' . esc_html((string) $value) . '</dd></div>';
    }
    return '<dl class="s198-digits">' . $html . '</dl>';
}

function s198_table(array $heads, array $rows, string $class = '', string $caption = ''): string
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
    return '<div class="s198-roll"><table class="s198-table' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . ($caption !== '' ? '<caption>' . esc_html($caption) . '</caption>' : '') . '<thead><tr>' . $head . '</tr></thead><tbody>' . $body . '</tbody></table></div>';
}

function s198_who(array $who, int $size = 24): string
{
    $name = s198_logo($who, $size) . '<span>' . esc_html((string) $who['name']) . '</span>';
    return ($who['url'] ?? '') !== '' ? '<a class="s198-byname" href="' . esc_url($who['url']) . '">' . $name . '</a>' : '<span class="s198-byname">' . $name . '</span>';
}

function s198_form_marks(array $marks): string
{
    $html = '';
    foreach ($marks as $m) {
        $m = strtoupper((string) $m);
        if (isset(array('W' => 1, 'D' => 1, 'L' => 1)[$m])) {
            $html .= '<li class="s198-markbit-' . strtolower($m) . '">' . array('W' => 'T', 'D' => 'H', 'L' => 'B')[$m] . '<span class="s198-sr">' . array('W' => ' thắng', 'D' => ' hoà', 'L' => ' thua')[$m] . '</span></li>';
        }
    }
    return $html === '' ? '<span class="s198-zero">–</span>' : '<ol class="s198-marks">' . $html . '</ol>';
}

function s198_post_grid(array $posts, string $class = ''): string
{
    return $posts ? '<div class="s198-newslist' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . implode('', array_map('s198_ui_post', $posts)) . '</div>' : '';
}

function s198_small_first(string $text): string
{
    return preg_match('/^\p{Lu}{2}/u', $text) ? $text : mb_strtolower(mb_substr($text, 0, 1)) . mb_substr($text, 1);
}
