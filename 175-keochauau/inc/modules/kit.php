<?php
defined('ABSPATH') || exit;

function s226_section(string $title, string $body, string $link = '', string $label = 'Xem tất cả', string $class = ''): string
{
    return $body === '' ? '' : '<section class="s226-section' . ($class !== '' ? ' ' . esc_attr($class) : '') . '"><header class="s226-section-head"><h2 class="s226-section-title">' . esc_html($title) . '</h2>' . ($link !== '' ? '<a class="s226-section-link" href="' . esc_url($link) . '">' . esc_html($label) . s226_icon('go', 16) . '</a>' : '') . '</header>' . $body . '</section>';
}

function s226_day_tail(string $tail, int $from, int $to): string
{
    if ($tail === '') {
        return s226_day();
    }
    return s226_day_ok($tail) && $tail >= s226_day($from) && $tail <= s226_day($to) ? $tail : '';
}

function s226_day_nav(string $key, string $day, int $from, int $to): string
{
    $html = '';
    foreach (range($from, $to) as $i) {
        $d = s226_day($i);
        $url = s226_view_link($key, $i === 0 ? '' : $d);
        $html .= '<a href="' . esc_url($url) . '"' . ($d === $day ? ' aria-current="date"' : '') . '><small>' . ($i === 0 ? 'Hôm nay' : s226_weekday($d, true)) . '</small><b>' . s226_time('d/m', s226_day_ts($d)) . '</b></a>';
    }
    return '<nav class="s226-dayset" aria-label="Chọn ngày" data-scroll>' . $html . '</nav>';
}

function s226_tabs(array $items, string $label): string
{
    $html = '';
    foreach ($items as [$name, $url, $here]) {
        $html .= $url === '' ? '' : '<a href="' . esc_url($url) . '"' . ($here ? ' aria-current="page"' : '') . '>' . esc_html($name) . '</a>';
    }
    return $html === '' ? '' : '<nav class="s226-switches" aria-label="' . esc_attr($label) . '" data-scroll>' . $html . '</nav>';
}

function s226_numbers(array $rows): string
{
    $html = '';
    foreach ($rows as [$name, $value]) {
        $html .= '<div class="s226-number' . (mb_strlen((string) $value) > 9 ? ' s226-number-text' : '') . '"><dt>' . esc_html($name) . '</dt><dd>' . esc_html((string) $value) . '</dd></div>';
    }
    return '<dl class="s226-numerals">' . $html . '</dl>';
}

function s226_table(array $heads, array $rows, string $class = '', string $caption = ''): string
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
    return '<div class="s226-glide"><table class="s226-table' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . ($caption !== '' ? '<caption>' . esc_html($caption) . '</caption>' : '') . '<thead><tr>' . $head . '</tr></thead><tbody>' . $body . '</tbody></table></div>';
}

function s226_who(array $who, int $size = 24): string
{
    $name = s226_logo($who, $size) . '<span>' . esc_html((string) $who['name']) . '</span>';
    return ($who['url'] ?? '') !== '' ? '<a class="s226-person" href="' . esc_url($who['url']) . '">' . $name . '</a>' : '<span class="s226-person">' . $name . '</span>';
}

function s226_form_marks(array $marks): string
{
    $html = '';
    foreach ($marks as $m) {
        $m = strtoupper((string) $m);
        if (isset(array('W' => 1, 'D' => 1, 'L' => 1)[$m])) {
            $html .= '<li class="s226-check-' . strtolower($m) . '">' . array('W' => 'T', 'D' => 'H', 'L' => 'B')[$m] . '<span class="s226-sr">' . array('W' => ' thắng', 'D' => ' hoà', 'L' => ' thua')[$m] . '</span></li>';
        }
    }
    return $html === '' ? '<span class="s226-void">–</span>' : '<ol class="s226-marks">' . $html . '</ol>';
}

function s226_post_grid(array $posts, string $class = ''): string
{
    return $posts ? '<div class="s226-postlist' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . implode('', array_map('s226_ui_post', $posts)) . '</div>' : '';
}

function s226_small_first(string $text): string
{
    return preg_match('/^\p{Lu}{2}/u', $text) ? $text : mb_strtolower(mb_substr($text, 0, 1)) . mb_substr($text, 1);
}
