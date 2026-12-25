<?php
defined('ABSPATH') || exit;

function s222_section(string $title, string $body, string $link = '', string $label = 'Xem tất cả', string $class = ''): string
{
    return $body === '' ? '' : '<section class="s222-section' . ($class !== '' ? ' ' . esc_attr($class) : '') . '"><header class="s222-section-head"><h2 class="s222-section-title">' . esc_html($title) . '</h2>' . ($link !== '' ? '<a class="s222-section-link" href="' . esc_url($link) . '">' . esc_html($label) . s222_icon('go', 16) . '</a>' : '') . '</header>' . $body . '</section>';
}

function s222_day_tail(string $tail, int $from, int $to): string
{
    if ($tail === '') {
        return s222_day();
    }
    return s222_day_ok($tail) && $tail >= s222_day($from) && $tail <= s222_day($to) ? $tail : '';
}

function s222_day_nav(string $key, string $day, int $from, int $to): string
{
    $html = '';
    foreach (range($from, $to) as $i) {
        $d = s222_day($i);
        $url = s222_view_link($key, $i === 0 ? '' : $d);
        $html .= '<a href="' . esc_url($url) . '"' . ($d === $day ? ' aria-current="date"' : '') . '><small>' . ($i === 0 ? 'Hôm nay' : s222_weekday($d, true)) . '</small><b>' . s222_time('d/m', s222_day_ts($d)) . '</b></a>';
    }
    return '<nav class="s222-calendar" aria-label="Chọn ngày" data-scroll>' . $html . '</nav>';
}

function s222_tabs(array $items, string $label): string
{
    $html = '';
    foreach ($items as [$name, $url, $here]) {
        $html .= $url === '' ? '' : '<a href="' . esc_url($url) . '"' . ($here ? ' aria-current="page"' : '') . '>' . esc_html($name) . '</a>';
    }
    return $html === '' ? '' : '<nav class="s222-tabset" aria-label="' . esc_attr($label) . '" data-scroll>' . $html . '</nav>';
}

function s222_numbers(array $rows): string
{
    $html = '';
    foreach ($rows as [$name, $value]) {
        $html .= '<div class="s222-number' . (mb_strlen((string) $value) > 9 ? ' s222-number-text' : '') . '"><dt>' . esc_html($name) . '</dt><dd>' . esc_html((string) $value) . '</dd></div>';
    }
    return '<dl class="s222-numset">' . $html . '</dl>';
}

function s222_table(array $heads, array $rows, string $class = '', string $caption = ''): string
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
    return '<div class="s222-slider"><table class="s222-table' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . ($caption !== '' ? '<caption>' . esc_html($caption) . '</caption>' : '') . '<thead><tr>' . $head . '</tr></thead><tbody>' . $body . '</tbody></table></div>';
}

function s222_who(array $who, int $size = 24): string
{
    $name = s222_logo($who, $size) . '<span>' . esc_html((string) $who['name']) . '</span>';
    return ($who['url'] ?? '') !== '' ? '<a class="s222-byname" href="' . esc_url($who['url']) . '">' . $name . '</a>' : '<span class="s222-byname">' . $name . '</span>';
}

function s222_form_marks(array $marks): string
{
    $html = '';
    foreach ($marks as $m) {
        $m = strtoupper((string) $m);
        if (isset(array('W' => 1, 'D' => 1, 'L' => 1)[$m])) {
            $html .= '<li class="s222-seal-' . strtolower($m) . '">' . array('W' => 'T', 'D' => 'H', 'L' => 'B')[$m] . '<span class="s222-sr">' . array('W' => ' thắng', 'D' => ' hoà', 'L' => ' thua')[$m] . '</span></li>';
        }
    }
    return $html === '' ? '<span class="s222-vacant">–</span>' : '<ol class="s222-marks">' . $html . '</ol>';
}

function s222_post_grid(array $posts, string $class = ''): string
{
    return $posts ? '<div class="s222-pieces' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . implode('', array_map('s222_ui_post', $posts)) . '</div>' : '';
}

function s222_small_first(string $text): string
{
    return preg_match('/^\p{Lu}{2}/u', $text) ? $text : mb_strtolower(mb_substr($text, 0, 1)) . mb_substr($text, 1);
}
