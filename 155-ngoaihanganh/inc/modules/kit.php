<?php
defined('ABSPATH') || exit;

function s261_section(string $title, string $body, string $link = '', string $label = 'Xem tất cả', string $class = ''): string
{
    return $body === '' ? '' : '<section class="s261-section' . ($class !== '' ? ' ' . esc_attr($class) : '') . '"><header class="s261-section-head"><h2 class="s261-section-title">' . esc_html($title) . '</h2>' . ($link !== '' ? '<a class="s261-section-link" href="' . esc_url($link) . '">' . esc_html($label) . s261_icon('go', 16) . '</a>' : '') . '</header>' . $body . '</section>';
}

function s261_day_tail(string $tail, int $from, int $to): string
{
    if ($tail === '') {
        return s261_day();
    }
    return s261_day_ok($tail) && $tail >= s261_day($from) && $tail <= s261_day($to) ? $tail : '';
}

function s261_day_nav(string $key, string $day, int $from, int $to): string
{
    $html = '';
    foreach (range($from, $to) as $i) {
        $d = s261_day($i);
        $url = s261_view_link($key, $i === 0 ? '' : $d);
        $html .= '<a href="' . esc_url($url) . '"' . ($d === $day ? ' aria-current="date"' : '') . '><small>' . ($i === 0 ? 'Hôm nay' : s261_weekday($d, true)) . '</small><b>' . s261_time('d/m', s261_day_ts($d)) . '</b></a>';
    }
    return '<nav class="s261-dates" aria-label="Chọn ngày" data-scroll>' . $html . '</nav>';
}

function s261_tabs(array $items, string $label): string
{
    $html = '';
    foreach ($items as [$name, $url, $here]) {
        $html .= $url === '' ? '' : '<a href="' . esc_url($url) . '"' . ($here ? ' aria-current="page"' : '') . '>' . esc_html($name) . '</a>';
    }
    return $html === '' ? '' : '<nav class="s261-tabset" aria-label="' . esc_attr($label) . '" data-scroll>' . $html . '</nav>';
}

function s261_numbers(array $rows): string
{
    $html = '';
    foreach ($rows as [$name, $value]) {
        $html .= '<div class="s261-number' . (mb_strlen((string) $value) > 9 ? ' s261-number-text' : '') . '"><dt>' . esc_html($name) . '</dt><dd>' . esc_html((string) $value) . '</dd></div>';
    }
    return '<dl class="s261-numerals">' . $html . '</dl>';
}

function s261_meter(float $part, string $name, string $value = ''): string
{
    $part = max(0, min(100, $part));
    return '<div class="s261-meter"><span class="s261-meter-name">' . esc_html($name) . '</span><meter min="0" max="100" value="' . round($part, 1) . '">' . round($part) . '%</meter><b>' . esc_html($value !== '' ? $value : round($part) . '%') . '</b></div>';
}

function s261_table(array $heads, array $rows, string $class = '', string $caption = ''): string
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
    return '<div class="s261-slider"><table class="s261-table' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . ($caption !== '' ? '<caption>' . esc_html($caption) . '</caption>' : '') . '<thead><tr>' . $head . '</tr></thead><tbody>' . $body . '</tbody></table></div>';
}

function s261_who(array $who, int $size = 24): string
{
    $name = s261_logo($who, $size) . '<span>' . esc_html((string) $who['name']) . '</span>';
    return ($who['url'] ?? '') !== '' ? '<a class="s261-byname" href="' . esc_url($who['url']) . '">' . $name . '</a>' : '<span class="s261-byname">' . $name . '</span>';
}

function s261_form_marks(array $marks): string
{
    $html = '';
    foreach ($marks as $m) {
        $m = strtoupper((string) $m);
        if (isset(array('W' => 1, 'D' => 1, 'L' => 1)[$m])) {
            $html .= '<li class="s261-sign-' . strtolower($m) . '">' . array('W' => 'T', 'D' => 'H', 'L' => 'B')[$m] . '<span class="s261-sr">' . array('W' => ' thắng', 'D' => ' hoà', 'L' => ' thua')[$m] . '</span></li>';
        }
    }
    return $html === '' ? '<span class="s261-void">–</span>' : '<ol class="s261-marks">' . $html . '</ol>';
}

function s261_post_grid(array $posts, string $class = ''): string
{
    return $posts ? '<div class="s261-postlist' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . implode('', array_map('s261_ui_post', $posts)) . '</div>' : '';
}

function s261_small_first(string $text): string
{
    return preg_match('/^\p{Lu}{2}/u', $text) ? $text : mb_strtolower(mb_substr($text, 0, 1)) . mb_substr($text, 1);
}
