<?php
defined('ABSPATH') || exit;

function s252_section(string $title, string $body, string $link = '', string $label = 'Xem tất cả', string $class = ''): string
{
    return $body === '' ? '' : '<section class="s252-section' . ($class !== '' ? ' ' . esc_attr($class) : '') . '"><header class="s252-section-head"><h2 class="s252-section-title">' . esc_html($title) . '</h2>' . ($link !== '' ? '<a class="s252-section-link" href="' . esc_url($link) . '">' . esc_html($label) . s252_icon('go', 16) . '</a>' : '') . '</header>' . $body . '</section>';
}

function s252_day_tail(string $tail, int $from, int $to): string
{
    if ($tail === '') {
        return s252_day();
    }
    return s252_day_ok($tail) && $tail >= s252_day($from) && $tail <= s252_day($to) ? $tail : '';
}

function s252_day_nav(string $key, string $day, int $from, int $to): string
{
    $html = '';
    foreach (range($from, $to) as $i) {
        $d = s252_day($i);
        $url = s252_view_link($key, $i === 0 ? '' : $d);
        $html .= '<a href="' . esc_url($url) . '"' . ($d === $day ? ' aria-current="date"' : '') . '><small>' . ($i === 0 ? 'Hôm nay' : s252_weekday($d, true)) . '</small><b>' . s252_time('d/m', s252_day_ts($d)) . '</b></a>';
    }
    return '<nav class="s252-daylist" aria-label="Chọn ngày" data-scroll>' . $html . '</nav>';
}

function s252_tabs(array $items, string $label): string
{
    $html = '';
    foreach ($items as [$name, $url, $here]) {
        $html .= $url === '' ? '' : '<a href="' . esc_url($url) . '"' . ($here ? ' aria-current="page"' : '') . '>' . esc_html($name) . '</a>';
    }
    return $html === '' ? '' : '<nav class="s252-panes" aria-label="' . esc_attr($label) . '" data-scroll>' . $html . '</nav>';
}

function s252_numbers(array $rows): string
{
    $html = '';
    foreach ($rows as [$name, $value]) {
        $html .= '<div class="s252-number' . (mb_strlen((string) $value) > 9 ? ' s252-number-text' : '') . '"><dt>' . esc_html($name) . '</dt><dd>' . esc_html((string) $value) . '</dd></div>';
    }
    return '<dl class="s252-figures">' . $html . '</dl>';
}

function s252_table(array $heads, array $rows, string $class = '', string $caption = ''): string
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
    return '<div class="s252-roll"><table class="s252-table' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . ($caption !== '' ? '<caption>' . esc_html($caption) . '</caption>' : '') . '<thead><tr>' . $head . '</tr></thead><tbody>' . $body . '</tbody></table></div>';
}

function s252_who(array $who, int $size = 24): string
{
    $name = s252_logo($who, $size) . '<span>' . esc_html((string) $who['name']) . '</span>';
    return ($who['url'] ?? '') !== '' ? '<a class="s252-author" href="' . esc_url($who['url']) . '">' . $name . '</a>' : '<span class="s252-author">' . $name . '</span>';
}

function s252_form_marks(array $marks): string
{
    $html = '';
    foreach ($marks as $m) {
        $m = strtoupper((string) $m);
        if (isset(array('W' => 1, 'D' => 1, 'L' => 1)[$m])) {
            $html .= '<li class="s252-seal-' . strtolower($m) . '">' . array('W' => 'T', 'D' => 'H', 'L' => 'B')[$m] . '<span class="s252-sr">' . array('W' => ' thắng', 'D' => ' hoà', 'L' => ' thua')[$m] . '</span></li>';
        }
    }
    return $html === '' ? '<span class="s252-blankbox">–</span>' : '<ol class="s252-marks">' . $html . '</ol>';
}

function s252_post_grid(array $posts, string $class = ''): string
{
    return $posts ? '<div class="s252-pieces' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . implode('', array_map('s252_ui_post', $posts)) . '</div>' : '';
}

function s252_small_first(string $text): string
{
    return preg_match('/^\p{Lu}{2}/u', $text) ? $text : mb_strtolower(mb_substr($text, 0, 1)) . mb_substr($text, 1);
}
