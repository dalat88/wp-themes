<?php
defined('ABSPATH') || exit;

function s217_section(string $title, string $body, string $link = '', string $label = 'Xem tất cả', string $class = ''): string
{
    return $body === '' ? '' : '<section class="s217-section' . ($class !== '' ? ' ' . esc_attr($class) : '') . '"><header class="s217-section-head"><h2 class="s217-section-title">' . esc_html($title) . '</h2>' . ($link !== '' ? '<a class="s217-section-link" href="' . esc_url($link) . '">' . esc_html($label) . s217_icon('go', 16) . '</a>' : '') . '</header>' . $body . '</section>';
}

function s217_day_tail(string $tail, int $from, int $to): string
{
    if ($tail === '') {
        return s217_day();
    }
    return s217_day_ok($tail) && $tail >= s217_day($from) && $tail <= s217_day($to) ? $tail : '';
}

function s217_day_nav(string $key, string $day, int $from, int $to): string
{
    $html = '';
    foreach (range($from, $to) as $i) {
        $d = s217_day($i);
        $url = s217_view_link($key, $i === 0 ? '' : $d);
        $html .= '<a href="' . esc_url($url) . '"' . ($d === $day ? ' aria-current="date"' : '') . '><small>' . ($i === 0 ? 'Hôm nay' : s217_weekday($d, true)) . '</small><b>' . s217_time('d/m', s217_day_ts($d)) . '</b></a>';
    }
    return '<nav class="s217-dates" aria-label="Chọn ngày" data-scroll>' . $html . '</nav>';
}

function s217_tabs(array $items, string $label): string
{
    $html = '';
    foreach ($items as [$name, $url, $here]) {
        $html .= $url === '' ? '' : '<a href="' . esc_url($url) . '"' . ($here ? ' aria-current="page"' : '') . '>' . esc_html($name) . '</a>';
    }
    return $html === '' ? '' : '<nav class="s217-switches" aria-label="' . esc_attr($label) . '" data-scroll>' . $html . '</nav>';
}

function s217_numbers(array $rows): string
{
    $html = '';
    foreach ($rows as [$name, $value]) {
        $html .= '<div class="s217-number' . (mb_strlen((string) $value) > 9 ? ' s217-number-text' : '') . '"><dt>' . esc_html($name) . '</dt><dd>' . esc_html((string) $value) . '</dd></div>';
    }
    return '<dl class="s217-numset">' . $html . '</dl>';
}

function s217_meter(float $part, string $name, string $value = ''): string
{
    $part = max(0, min(100, $part));
    return '<div class="s217-meter"><span class="s217-meter-name">' . esc_html($name) . '</span><meter min="0" max="100" value="' . round($part, 1) . '">' . round($part) . '%</meter><b>' . esc_html($value !== '' ? $value : round($part) . '%') . '</b></div>';
}

function s217_table(array $heads, array $rows, string $class = '', string $caption = ''): string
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
    return '<div class="s217-glide"><table class="s217-table' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . ($caption !== '' ? '<caption>' . esc_html($caption) . '</caption>' : '') . '<thead><tr>' . $head . '</tr></thead><tbody>' . $body . '</tbody></table></div>';
}

function s217_who(array $who, int $size = 24): string
{
    $name = s217_logo($who, $size) . '<span>' . esc_html((string) $who['name']) . '</span>';
    return ($who['url'] ?? '') !== '' ? '<a class="s217-speaker" href="' . esc_url($who['url']) . '">' . $name . '</a>' : '<span class="s217-speaker">' . $name . '</span>';
}

function s217_form_marks(array $marks): string
{
    $html = '';
    foreach ($marks as $m) {
        $m = strtoupper((string) $m);
        if (isset(array('W' => 1, 'D' => 1, 'L' => 1)[$m])) {
            $html .= '<li class="s217-check-' . strtolower($m) . '">' . array('W' => 'T', 'D' => 'H', 'L' => 'B')[$m] . '<span class="s217-sr">' . array('W' => ' thắng', 'D' => ' hoà', 'L' => ' thua')[$m] . '</span></li>';
        }
    }
    return $html === '' ? '<span class="s217-void">–</span>' : '<ol class="s217-marks">' . $html . '</ol>';
}

function s217_post_grid(array $posts, string $class = ''): string
{
    return $posts ? '<div class="s217-articles' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . implode('', array_map('s217_ui_post', $posts)) . '</div>' : '';
}

function s217_small_first(string $text): string
{
    return preg_match('/^\p{Lu}{2}/u', $text) ? $text : mb_strtolower(mb_substr($text, 0, 1)) . mb_substr($text, 1);
}
