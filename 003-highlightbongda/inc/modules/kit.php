<?php
defined('ABSPATH') || exit;

function s244_section(string $title, string $body, string $link = '', string $label = 'Xem tất cả', string $class = ''): string
{
    return $body === '' ? '' : '<section class="s244-section' . ($class !== '' ? ' ' . esc_attr($class) : '') . '"><header class="s244-section-head"><h2 class="s244-section-title">' . esc_html($title) . '</h2>' . ($link !== '' ? '<a class="s244-section-link" href="' . esc_url($link) . '">' . esc_html($label) . s244_icon('go', 16) . '</a>' : '') . '</header>' . $body . '</section>';
}

function s244_day_tail(string $tail, int $from, int $to): string
{
    if ($tail === '') {
        return s244_day();
    }
    return s244_day_ok($tail) && $tail >= s244_day($from) && $tail <= s244_day($to) ? $tail : '';
}

function s244_day_nav(string $key, string $day, int $from, int $to): string
{
    $html = '';
    foreach (range($from, $to) as $i) {
        $d = s244_day($i);
        $url = s244_view_link($key, $i === 0 ? '' : $d);
        $html .= '<a href="' . esc_url($url) . '"' . ($d === $day ? ' aria-current="date"' : '') . '><small>' . ($i === 0 ? 'Hôm nay' : s244_weekday($d, true)) . '</small><b>' . s244_time('d/m', s244_day_ts($d)) . '</b></a>';
    }
    return '<nav class="s244-dates" aria-label="Chọn ngày" data-scroll>' . $html . '</nav>';
}

function s244_tabs(array $items, string $label): string
{
    $html = '';
    foreach ($items as [$name, $url, $here]) {
        $html .= $url === '' ? '' : '<a href="' . esc_url($url) . '"' . ($here ? ' aria-current="page"' : '') . '>' . esc_html($name) . '</a>';
    }
    return $html === '' ? '' : '<nav class="s244-panes" aria-label="' . esc_attr($label) . '" data-scroll>' . $html . '</nav>';
}

function s244_numbers(array $rows): string
{
    $html = '';
    foreach ($rows as [$name, $value]) {
        $html .= '<div class="s244-number' . (mb_strlen((string) $value) > 9 ? ' s244-number-text' : '') . '"><dt>' . esc_html($name) . '</dt><dd>' . esc_html((string) $value) . '</dd></div>';
    }
    return '<dl class="s244-statnums">' . $html . '</dl>';
}

function s244_table(array $heads, array $rows, string $class = '', string $caption = ''): string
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
    return '<div class="s244-roll"><table class="s244-table' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . ($caption !== '' ? '<caption>' . esc_html($caption) . '</caption>' : '') . '<thead><tr>' . $head . '</tr></thead><tbody>' . $body . '</tbody></table></div>';
}

function s244_who(array $who, int $size = 24): string
{
    $name = s244_logo($who, $size) . '<span>' . esc_html((string) $who['name']) . '</span>';
    return ($who['url'] ?? '') !== '' ? '<a class="s244-writer" href="' . esc_url($who['url']) . '">' . $name . '</a>' : '<span class="s244-writer">' . $name . '</span>';
}

function s244_form_marks(array $marks): string
{
    $html = '';
    foreach ($marks as $m) {
        $m = strtoupper((string) $m);
        if (isset(array('W' => 1, 'D' => 1, 'L' => 1)[$m])) {
            $html .= '<li class="s244-check-' . strtolower($m) . '">' . array('W' => 'T', 'D' => 'H', 'L' => 'B')[$m] . '<span class="s244-sr">' . array('W' => ' thắng', 'D' => ' hoà', 'L' => ' thua')[$m] . '</span></li>';
        }
    }
    return $html === '' ? '<span class="s244-void">–</span>' : '<ol class="s244-marks">' . $html . '</ol>';
}

function s244_post_grid(array $posts, string $class = ''): string
{
    return $posts ? '<div class="s244-postlist' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . implode('', array_map('s244_ui_post', $posts)) . '</div>' : '';
}

function s244_small_first(string $text): string
{
    return preg_match('/^\p{Lu}{2}/u', $text) ? $text : mb_strtolower(mb_substr($text, 0, 1)) . mb_substr($text, 1);
}
