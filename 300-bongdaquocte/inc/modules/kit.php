<?php
defined('ABSPATH') || exit;

function s258_section(string $title, string $body, string $link = '', string $label = 'Xem tất cả', string $class = ''): string
{
    return $body === '' ? '' : '<section class="s258-section' . ($class !== '' ? ' ' . esc_attr($class) : '') . '"><header class="s258-section-head"><h2 class="s258-section-title">' . esc_html($title) . '</h2>' . ($link !== '' ? '<a class="s258-section-link" href="' . esc_url($link) . '">' . esc_html($label) . s258_icon('go', 16) . '</a>' : '') . '</header>' . $body . '</section>';
}

function s258_day_tail(string $tail, int $from, int $to): string
{
    if ($tail === '') {
        return s258_day();
    }
    return s258_day_ok($tail) && $tail >= s258_day($from) && $tail <= s258_day($to) ? $tail : '';
}

function s258_day_nav(string $key, string $day, int $from, int $to): string
{
    $html = '';
    foreach (range($from, $to) as $i) {
        $d = s258_day($i);
        $url = s258_view_link($key, $i === 0 ? '' : $d);
        $html .= '<a href="' . esc_url($url) . '"' . ($d === $day ? ' aria-current="date"' : '') . '><small>' . ($i === 0 ? 'Hôm nay' : s258_weekday($d, true)) . '</small><b>' . s258_time('d/m', s258_day_ts($d)) . '</b></a>';
    }
    return '<nav class="s258-calendar" aria-label="Chọn ngày" data-scroll>' . $html . '</nav>';
}

function s258_tabs(array $items, string $label): string
{
    $html = '';
    foreach ($items as [$name, $url, $here]) {
        $html .= $url === '' ? '' : '<a href="' . esc_url($url) . '"' . ($here ? ' aria-current="page"' : '') . '>' . esc_html($name) . '</a>';
    }
    return $html === '' ? '' : '<nav class="s258-tabrow" aria-label="' . esc_attr($label) . '" data-scroll>' . $html . '</nav>';
}

function s258_numbers(array $rows): string
{
    $html = '';
    foreach ($rows as [$name, $value]) {
        $html .= '<div class="s258-number' . (mb_strlen((string) $value) > 9 ? ' s258-number-text' : '') . '"><dt>' . esc_html($name) . '</dt><dd>' . esc_html((string) $value) . '</dd></div>';
    }
    return '<dl class="s258-statnums">' . $html . '</dl>';
}

function s258_meter(float $part, string $name, string $value = ''): string
{
    $part = max(0, min(100, $part));
    return '<div class="s258-meter"><span class="s258-meter-name">' . esc_html($name) . '</span><meter min="0" max="100" value="' . round($part, 1) . '">' . round($part) . '%</meter><b>' . esc_html($value !== '' ? $value : round($part) . '%') . '</b></div>';
}

function s258_table(array $heads, array $rows, string $class = '', string $caption = ''): string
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
    return '<div class="s258-slider"><table class="s258-table' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . ($caption !== '' ? '<caption>' . esc_html($caption) . '</caption>' : '') . '<thead><tr>' . $head . '</tr></thead><tbody>' . $body . '</tbody></table></div>';
}

function s258_who(array $who, int $size = 24): string
{
    $name = s258_logo($who, $size) . '<span>' . esc_html((string) $who['name']) . '</span>';
    return ($who['url'] ?? '') !== '' ? '<a class="s258-sender" href="' . esc_url($who['url']) . '">' . $name . '</a>' : '<span class="s258-sender">' . $name . '</span>';
}

function s258_form_marks(array $marks): string
{
    $html = '';
    foreach ($marks as $m) {
        $m = strtoupper((string) $m);
        if (isset(array('W' => 1, 'D' => 1, 'L' => 1)[$m])) {
            $html .= '<li class="s258-sign-' . strtolower($m) . '">' . array('W' => 'T', 'D' => 'H', 'L' => 'B')[$m] . '<span class="s258-sr">' . array('W' => ' thắng', 'D' => ' hoà', 'L' => ' thua')[$m] . '</span></li>';
        }
    }
    return $html === '' ? '<span class="s258-vacant">–</span>' : '<ol class="s258-marks">' . $html . '</ol>';
}

function s258_post_grid(array $posts, string $class = ''): string
{
    return $posts ? '<div class="s258-newslist' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . implode('', array_map('s258_ui_post', $posts)) . '</div>' : '';
}

function s258_small_first(string $text): string
{
    return preg_match('/^\p{Lu}{2}/u', $text) ? $text : mb_strtolower(mb_substr($text, 0, 1)) . mb_substr($text, 1);
}
