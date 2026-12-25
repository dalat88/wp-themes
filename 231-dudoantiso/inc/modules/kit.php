<?php
defined('ABSPATH') || exit;

function s232_section(string $title, string $body, string $link = '', string $label = 'Xem tất cả', string $class = ''): string
{
    return $body === '' ? '' : '<section class="s232-section' . ($class !== '' ? ' ' . esc_attr($class) : '') . '"><header class="s232-section-head"><h2 class="s232-section-title">' . esc_html($title) . '</h2>' . ($link !== '' ? '<a class="s232-section-link" href="' . esc_url($link) . '">' . esc_html($label) . s232_icon('go', 16) . '</a>' : '') . '</header>' . $body . '</section>';
}

function s232_day_tail(string $tail, int $from, int $to): string
{
    if ($tail === '') {
        return s232_day();
    }
    return s232_day_ok($tail) && $tail >= s232_day($from) && $tail <= s232_day($to) ? $tail : '';
}

function s232_day_nav(string $key, string $day, int $from, int $to): string
{
    $html = '';
    foreach (range($from, $to) as $i) {
        $d = s232_day($i);
        $url = s232_view_link($key, $i === 0 ? '' : $d);
        $html .= '<a href="' . esc_url($url) . '"' . ($d === $day ? ' aria-current="date"' : '') . '><small>' . ($i === 0 ? 'Hôm nay' : s232_weekday($d, true)) . '</small><b>' . s232_time('d/m', s232_day_ts($d)) . '</b></a>';
    }
    return '<nav class="s232-dayset" aria-label="Chọn ngày" data-scroll>' . $html . '</nav>';
}

function s232_tabs(array $items, string $label): string
{
    $html = '';
    foreach ($items as [$name, $url, $here]) {
        $html .= $url === '' ? '' : '<a href="' . esc_url($url) . '"' . ($here ? ' aria-current="page"' : '') . '>' . esc_html($name) . '</a>';
    }
    return $html === '' ? '' : '<nav class="s232-tabrow" aria-label="' . esc_attr($label) . '" data-scroll>' . $html . '</nav>';
}

function s232_numbers(array $rows): string
{
    $html = '';
    foreach ($rows as [$name, $value]) {
        $html .= '<div class="s232-number' . (mb_strlen((string) $value) > 9 ? ' s232-number-text' : '') . '"><dt>' . esc_html($name) . '</dt><dd>' . esc_html((string) $value) . '</dd></div>';
    }
    return '<dl class="s232-numset">' . $html . '</dl>';
}

function s232_table(array $heads, array $rows, string $class = '', string $caption = ''): string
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
    return '<div class="s232-swipe"><table class="s232-table' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . ($caption !== '' ? '<caption>' . esc_html($caption) . '</caption>' : '') . '<thead><tr>' . $head . '</tr></thead><tbody>' . $body . '</tbody></table></div>';
}

function s232_who(array $who, int $size = 24): string
{
    $name = s232_logo($who, $size) . '<span>' . esc_html((string) $who['name']) . '</span>';
    return ($who['url'] ?? '') !== '' ? '<a class="s232-sender" href="' . esc_url($who['url']) . '">' . $name . '</a>' : '<span class="s232-sender">' . $name . '</span>';
}

function s232_form_marks(array $marks): string
{
    $html = '';
    foreach ($marks as $m) {
        $m = strtoupper((string) $m);
        if (isset(array('W' => 1, 'D' => 1, 'L' => 1)[$m])) {
            $html .= '<li class="s232-sign-' . strtolower($m) . '">' . array('W' => 'T', 'D' => 'H', 'L' => 'B')[$m] . '<span class="s232-sr">' . array('W' => ' thắng', 'D' => ' hoà', 'L' => ' thua')[$m] . '</span></li>';
        }
    }
    return $html === '' ? '<span class="s232-vacant">–</span>' : '<ol class="s232-marks">' . $html . '</ol>';
}

function s232_post_grid(array $posts, string $class = ''): string
{
    return $posts ? '<div class="s232-articles' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . implode('', array_map('s232_ui_post', $posts)) . '</div>' : '';
}

function s232_small_first(string $text): string
{
    return preg_match('/^\p{Lu}{2}/u', $text) ? $text : mb_strtolower(mb_substr($text, 0, 1)) . mb_substr($text, 1);
}
