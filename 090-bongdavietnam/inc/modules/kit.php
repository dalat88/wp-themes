<?php
defined('ABSPATH') || exit;

function s291_section(string $title, string $body, string $link = '', string $label = 'Xem tất cả', string $class = ''): string
{
    return $body === '' ? '' : '<section class="s291-section' . ($class !== '' ? ' ' . esc_attr($class) : '') . '"><header class="s291-section-head"><h2 class="s291-section-title">' . esc_html($title) . '</h2>' . ($link !== '' ? '<a class="s291-section-link" href="' . esc_url($link) . '">' . esc_html($label) . s291_icon('go', 16) . '</a>' : '') . '</header>' . $body . '</section>';
}

function s291_day_tail(string $tail, int $from, int $to): string
{
    if ($tail === '') {
        return s291_day();
    }
    return s291_day_ok($tail) && $tail >= s291_day($from) && $tail <= s291_day($to) ? $tail : '';
}

function s291_day_nav(string $key, string $day, int $from, int $to): string
{
    $html = '';
    foreach (range($from, $to) as $i) {
        $d = s291_day($i);
        $url = s291_view_link($key, $i === 0 ? '' : $d);
        $html .= '<a href="' . esc_url($url) . '"' . ($d === $day ? ' aria-current="date"' : '') . '><small>' . ($i === 0 ? 'Hôm nay' : s291_weekday($d, true)) . '</small><b>' . s291_time('d/m', s291_day_ts($d)) . '</b></a>';
    }
    return '<nav class="s291-dates" aria-label="Chọn ngày" data-scroll>' . $html . '</nav>';
}

function s291_tabs(array $items, string $label): string
{
    $html = '';
    foreach ($items as [$name, $url, $here]) {
        $html .= $url === '' ? '' : '<a href="' . esc_url($url) . '"' . ($here ? ' aria-current="page"' : '') . '>' . esc_html($name) . '</a>';
    }
    return $html === '' ? '' : '<nav class="s291-panes" aria-label="' . esc_attr($label) . '" data-scroll>' . $html . '</nav>';
}

function s291_numbers(array $rows): string
{
    $html = '';
    foreach ($rows as [$name, $value]) {
        $html .= '<div class="s291-number' . (mb_strlen((string) $value) > 9 ? ' s291-number-text' : '') . '"><dt>' . esc_html($name) . '</dt><dd>' . esc_html((string) $value) . '</dd></div>';
    }
    return '<dl class="s291-figures">' . $html . '</dl>';
}

function s291_table(array $heads, array $rows, string $class = '', string $caption = ''): string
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
    return '<div class="s291-scroller"><table class="s291-table' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . ($caption !== '' ? '<caption>' . esc_html($caption) . '</caption>' : '') . '<thead><tr>' . $head . '</tr></thead><tbody>' . $body . '</tbody></table></div>';
}

function s291_who(array $who, int $size = 24): string
{
    $name = s291_logo($who, $size) . '<span>' . esc_html((string) $who['name']) . '</span>';
    return ($who['url'] ?? '') !== '' ? '<a class="s291-speaker" href="' . esc_url($who['url']) . '">' . $name . '</a>' : '<span class="s291-speaker">' . $name . '</span>';
}

function s291_form_marks(array $marks): string
{
    $html = '';
    foreach ($marks as $m) {
        $m = strtoupper((string) $m);
        if (isset(array('W' => 1, 'D' => 1, 'L' => 1)[$m])) {
            $html .= '<li class="s291-sign-' . strtolower($m) . '">' . array('W' => 'T', 'D' => 'H', 'L' => 'B')[$m] . '<span class="s291-sr">' . array('W' => ' thắng', 'D' => ' hoà', 'L' => ' thua')[$m] . '</span></li>';
        }
    }
    return $html === '' ? '<span class="s291-void">–</span>' : '<ol class="s291-marks">' . $html . '</ol>';
}

function s291_post_grid(array $posts, string $class = ''): string
{
    return $posts ? '<div class="s291-postlist' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . implode('', array_map('s291_ui_post', $posts)) . '</div>' : '';
}

function s291_small_first(string $text): string
{
    return preg_match('/^\p{Lu}{2}/u', $text) ? $text : mb_strtolower(mb_substr($text, 0, 1)) . mb_substr($text, 1);
}
