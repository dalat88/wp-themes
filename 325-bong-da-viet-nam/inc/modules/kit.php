<?php
defined('ABSPATH') || exit;

function s146_day_tail(string $tail, int $from, int $to): string
{
    if ($tail === '') {
        return s146_day();
    }
    return s146_day_ok($tail) && $tail >= s146_day($from) && $tail <= s146_day($to) ? $tail : '';
}

function s146_day_nav(string $key, string $day, int $from, int $to): string
{
    $html = '';
    foreach (range($from, $to) as $i) {
        $d = s146_day($i);
        $url = s146_view_link($key, $i === 0 ? '' : $d);
        $html .= '<a href="' . esc_url($url) . '"' . ($d === $day ? ' aria-current="date"' : '') . '><small>' . ($i === 0 ? 'Hôm nay' : s146_weekday($d, true)) . '</small><b>' . s146_time('d/m', s146_day_ts($d)) . '</b></a>';
    }
    return '<nav class="s146-dayset" aria-label="Chọn ngày" data-scroll>' . $html . '</nav>';
}

function s146_tabs(array $items, string $label): string
{
    $html = '';
    foreach ($items as [$name, $url, $here]) {
        $html .= $url === '' ? '' : '<a href="' . esc_url($url) . '"' . ($here ? ' aria-current="page"' : '') . '>' . esc_html($name) . '</a>';
    }
    return $html === '' ? '' : '<nav class="s146-tabset" aria-label="' . esc_attr($label) . '" data-scroll>' . $html . '</nav>';
}

function s146_numbers(array $rows): string
{
    $html = '';
    foreach ($rows as [$name, $value]) {
        $html .= '<div class="s146-number' . (mb_strlen((string) $value) > 9 ? ' s146-number-text' : '') . '"><dt>' . esc_html($name) . '</dt><dd>' . esc_html((string) $value) . '</dd></div>';
    }
    return '<dl class="s146-numerals">' . $html . '</dl>';
}

function s146_table(array $heads, array $rows, string $class = '', string $caption = ''): string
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
    return '<div class="s146-roll"><table class="s146-table' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . ($caption !== '' ? '<caption>' . esc_html($caption) . '</caption>' : '') . '<thead><tr>' . $head . '</tr></thead><tbody>' . $body . '</tbody></table></div>';
}

function s146_who(array $who, int $size = 24): string
{
    $name = s146_logo($who, $size) . '<span>' . esc_html((string) $who['name']) . '</span>';
    return ($who['url'] ?? '') !== '' ? '<a class="s146-writer" href="' . esc_url($who['url']) . '">' . $name . '</a>' : '<span class="s146-writer">' . $name . '</span>';
}

function s146_form_marks(array $marks): string
{
    $html = '';
    foreach ($marks as $m) {
        $m = strtoupper((string) $m);
        if (isset(array('W' => 1, 'D' => 1, 'L' => 1)[$m])) {
            $html .= '<li class="s146-check-' . strtolower($m) . '">' . array('W' => 'T', 'D' => 'H', 'L' => 'B')[$m] . '<span class="s146-sr">' . array('W' => ' thắng', 'D' => ' hoà', 'L' => ' thua')[$m] . '</span></li>';
        }
    }
    return $html === '' ? '<span class="s146-nil">–</span>' : '<ol class="s146-marks">' . $html . '</ol>';
}

function s146_post_grid(array $posts, string $class = ''): string
{
    return $posts ? '<div class="s146-articles' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . implode('', array_map('s146_ui_post', $posts)) . '</div>' : '';
}
