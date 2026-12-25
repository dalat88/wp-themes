<?php
defined('ABSPATH') || exit;

function s202_section(string $title, string $body, string $link = '', string $label = 'Xem tất cả', string $class = ''): string
{
    return $body === '' ? '' : '<section class="s202-section' . ($class !== '' ? ' ' . esc_attr($class) : '') . '"><header class="s202-section-head"><h2 class="s202-section-title">' . esc_html($title) . '</h2>' . ($link !== '' ? '<a class="s202-section-link" href="' . esc_url($link) . '">' . esc_html($label) . s202_icon('go', 16) . '</a>' : '') . '</header>' . $body . '</section>';
}

function s202_day_tail(string $tail, int $from, int $to): string
{
    if ($tail === '') {
        return s202_day();
    }
    return s202_day_ok($tail) && $tail >= s202_day($from) && $tail <= s202_day($to) ? $tail : '';
}

function s202_day_nav(string $key, string $day, int $from, int $to): string
{
    $html = '';
    foreach (range($from, $to) as $i) {
        $d = s202_day($i);
        $url = s202_view_link($key, $i === 0 ? '' : $d);
        $html .= '<a href="' . esc_url($url) . '"' . ($d === $day ? ' aria-current="date"' : '') . '><small>' . ($i === 0 ? 'Hôm nay' : s202_weekday($d, true)) . '</small><b>' . s202_time('d/m', s202_day_ts($d)) . '</b></a>';
    }
    return '<nav class="s202-dates" aria-label="Chọn ngày" data-scroll>' . $html . '</nav>';
}

function s202_tabs(array $items, string $label): string
{
    $html = '';
    foreach ($items as [$name, $url, $here]) {
        $html .= $url === '' ? '' : '<a href="' . esc_url($url) . '"' . ($here ? ' aria-current="page"' : '') . '>' . esc_html($name) . '</a>';
    }
    return $html === '' ? '' : '<nav class="s202-switches" aria-label="' . esc_attr($label) . '" data-scroll>' . $html . '</nav>';
}

function s202_numbers(array $rows): string
{
    $html = '';
    foreach ($rows as [$name, $value]) {
        $html .= '<div class="s202-number' . (mb_strlen((string) $value) > 9 ? ' s202-number-text' : '') . '"><dt>' . esc_html($name) . '</dt><dd>' . esc_html((string) $value) . '</dd></div>';
    }
    return '<dl class="s202-numset">' . $html . '</dl>';
}

function s202_meter(float $part, string $name, string $value = ''): string
{
    $part = max(0, min(100, $part));
    return '<div class="s202-meter"><span class="s202-meter-name">' . esc_html($name) . '</span><meter min="0" max="100" value="' . round($part, 1) . '">' . round($part) . '%</meter><b>' . esc_html($value !== '' ? $value : round($part) . '%') . '</b></div>';
}

function s202_table(array $heads, array $rows, string $class = '', string $caption = ''): string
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
    return '<div class="s202-scroller"><table class="s202-table' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . ($caption !== '' ? '<caption>' . esc_html($caption) . '</caption>' : '') . '<thead><tr>' . $head . '</tr></thead><tbody>' . $body . '</tbody></table></div>';
}

function s202_who(array $who, int $size = 24): string
{
    $name = s202_logo($who, $size) . '<span>' . esc_html((string) $who['name']) . '</span>';
    return ($who['url'] ?? '') !== '' ? '<a class="s202-speaker" href="' . esc_url($who['url']) . '">' . $name . '</a>' : '<span class="s202-speaker">' . $name . '</span>';
}

function s202_form_marks(array $marks): string
{
    $html = '';
    foreach ($marks as $m) {
        $m = strtoupper((string) $m);
        if (isset(array('W' => 1, 'D' => 1, 'L' => 1)[$m])) {
            $html .= '<li class="s202-check-' . strtolower($m) . '">' . array('W' => 'T', 'D' => 'H', 'L' => 'B')[$m] . '<span class="s202-sr">' . array('W' => ' thắng', 'D' => ' hoà', 'L' => ' thua')[$m] . '</span></li>';
        }
    }
    return $html === '' ? '<span class="s202-nil">–</span>' : '<ol class="s202-marks">' . $html . '</ol>';
}

function s202_post_grid(array $posts, string $class = ''): string
{
    return $posts ? '<div class="s202-postlist' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . implode('', array_map('s202_ui_post', $posts)) . '</div>' : '';
}

function s202_small_first(string $text): string
{
    return preg_match('/^\p{Lu}{2}/u', $text) ? $text : mb_strtolower(mb_substr($text, 0, 1)) . mb_substr($text, 1);
}
