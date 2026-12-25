<?php
defined('ABSPATH') || exit;

function s260_section(string $title, string $body, string $link = '', string $label = 'Xem tất cả', string $class = ''): string
{
    return $body === '' ? '' : '<section class="s260-section' . ($class !== '' ? ' ' . esc_attr($class) : '') . '"><header class="s260-section-head"><h2 class="s260-section-title">' . esc_html($title) . '</h2>' . ($link !== '' ? '<a class="s260-section-link" href="' . esc_url($link) . '">' . esc_html($label) . s260_icon('go', 16) . '</a>' : '') . '</header>' . $body . '</section>';
}

function s260_day_tail(string $tail, int $from, int $to): string
{
    if ($tail === '') {
        return s260_day();
    }
    return s260_day_ok($tail) && $tail >= s260_day($from) && $tail <= s260_day($to) ? $tail : '';
}

function s260_day_nav(string $key, string $day, int $from, int $to): string
{
    $html = '';
    foreach (range($from, $to) as $i) {
        $d = s260_day($i);
        $url = s260_view_link($key, $i === 0 ? '' : $d);
        $html .= '<a href="' . esc_url($url) . '"' . ($d === $day ? ' aria-current="date"' : '') . '><small>' . ($i === 0 ? 'Hôm nay' : s260_weekday($d, true)) . '</small><b>' . s260_time('d/m', s260_day_ts($d)) . '</b></a>';
    }
    return '<nav class="s260-calendar" aria-label="Chọn ngày" data-scroll>' . $html . '</nav>';
}

function s260_tabs(array $items, string $label): string
{
    $html = '';
    foreach ($items as [$name, $url, $here]) {
        $html .= $url === '' ? '' : '<a href="' . esc_url($url) . '"' . ($here ? ' aria-current="page"' : '') . '>' . esc_html($name) . '</a>';
    }
    return $html === '' ? '' : '<nav class="s260-tabrow" aria-label="' . esc_attr($label) . '" data-scroll>' . $html . '</nav>';
}

function s260_numbers(array $rows): string
{
    $html = '';
    foreach ($rows as [$name, $value]) {
        $html .= '<div class="s260-number' . (mb_strlen((string) $value) > 9 ? ' s260-number-text' : '') . '"><dt>' . esc_html($name) . '</dt><dd>' . esc_html((string) $value) . '</dd></div>';
    }
    return '<dl class="s260-figures">' . $html . '</dl>';
}

function s260_table(array $heads, array $rows, string $class = '', string $caption = ''): string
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
    return '<div class="s260-glide"><table class="s260-table' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . ($caption !== '' ? '<caption>' . esc_html($caption) . '</caption>' : '') . '<thead><tr>' . $head . '</tr></thead><tbody>' . $body . '</tbody></table></div>';
}

function s260_who(array $who, int $size = 24): string
{
    $name = s260_logo($who, $size) . '<span>' . esc_html((string) $who['name']) . '</span>';
    return ($who['url'] ?? '') !== '' ? '<a class="s260-sender" href="' . esc_url($who['url']) . '">' . $name . '</a>' : '<span class="s260-sender">' . $name . '</span>';
}

function s260_form_marks(array $marks): string
{
    $html = '';
    foreach ($marks as $m) {
        $m = strtoupper((string) $m);
        if (isset(array('W' => 1, 'D' => 1, 'L' => 1)[$m])) {
            $html .= '<li class="s260-markbit-' . strtolower($m) . '">' . array('W' => 'T', 'D' => 'H', 'L' => 'B')[$m] . '<span class="s260-sr">' . array('W' => ' thắng', 'D' => ' hoà', 'L' => ' thua')[$m] . '</span></li>';
        }
    }
    return $html === '' ? '<span class="s260-blankbox">–</span>' : '<ol class="s260-marks">' . $html . '</ol>';
}

function s260_post_grid(array $posts, string $class = ''): string
{
    return $posts ? '<div class="s260-writings' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . implode('', array_map('s260_ui_post', $posts)) . '</div>' : '';
}

function s260_small_first(string $text): string
{
    return preg_match('/^\p{Lu}{2}/u', $text) ? $text : mb_strtolower(mb_substr($text, 0, 1)) . mb_substr($text, 1);
}
