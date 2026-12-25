<?php
defined('ABSPATH') || exit;

function s142_day_tail(string $tail, int $from, int $to): string
{
    if ($tail === '') {
        return s142_day();
    }
    return s142_day_ok($tail) && $tail >= s142_day($from) && $tail <= s142_day($to) ? $tail : '';
}

function s142_day_nav(string $key, string $day, int $from, int $to): string
{
    $html = '';
    foreach (range($from, $to) as $i) {
        $d = s142_day($i);
        $url = s142_view_link($key, $i === 0 ? '' : $d);
        $html .= '<a href="' . esc_url($url) . '"' . ($d === $day ? ' aria-current="date"' : '') . '><small>' . ($i === 0 ? 'Hôm nay' : s142_weekday($d, true)) . '</small><b>' . s142_time('d/m', s142_day_ts($d)) . '</b></a>';
    }
    return '<nav class="s142-dayset" aria-label="Chọn ngày" data-scroll>' . $html . '</nav>';
}

function s142_tabs(array $items, string $label): string
{
    $html = '';
    foreach ($items as [$name, $url, $here]) {
        $html .= $url === '' ? '' : '<a href="' . esc_url($url) . '"' . ($here ? ' aria-current="page"' : '') . '>' . esc_html($name) . '</a>';
    }
    return $html === '' ? '' : '<nav class="s142-tabset" aria-label="' . esc_attr($label) . '" data-scroll>' . $html . '</nav>';
}

function s142_numbers(array $rows): string
{
    $html = '';
    foreach ($rows as [$name, $value]) {
        $html .= '<div class="s142-number' . (mb_strlen((string) $value) > 9 ? ' s142-number-text' : '') . '"><dt>' . esc_html($name) . '</dt><dd>' . esc_html((string) $value) . '</dd></div>';
    }
    return '<dl class="s142-numset">' . $html . '</dl>';
}

function s142_table(array $heads, array $rows, string $class = '', string $caption = ''): string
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
    return '<div class="s142-swipe"><table class="s142-table' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . ($caption !== '' ? '<caption>' . esc_html($caption) . '</caption>' : '') . '<thead><tr>' . $head . '</tr></thead><tbody>' . $body . '</tbody></table></div>';
}

function s142_who(array $who, int $size = 24): string
{
    $name = s142_logo($who, $size) . '<span>' . esc_html((string) $who['name']) . '</span>';
    return ($who['url'] ?? '') !== '' ? '<a class="s142-speaker" href="' . esc_url($who['url']) . '">' . $name . '</a>' : '<span class="s142-speaker">' . $name . '</span>';
}

function s142_form_marks(array $marks): string
{
    $html = '';
    foreach ($marks as $m) {
        $m = strtoupper((string) $m);
        if (isset(array('W' => 1, 'D' => 1, 'L' => 1)[$m])) {
            $html .= '<li class="s142-sign-' . strtolower($m) . '">' . array('W' => 'T', 'D' => 'H', 'L' => 'B')[$m] . '<span class="s142-sr">' . array('W' => ' thắng', 'D' => ' hoà', 'L' => ' thua')[$m] . '</span></li>';
        }
    }
    return $html === '' ? '<span class="s142-nil">–</span>' : '<ol class="s142-marks">' . $html . '</ol>';
}

function s142_post_grid(array $posts, string $class = ''): string
{
    return $posts ? '<div class="s142-pieces' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . implode('', array_map('s142_ui_post', $posts)) . '</div>' : '';
}
