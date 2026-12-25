<?php
defined('ABSPATH') || exit;

function s132_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s132-sheetpage-head">' . s132_crumbs() . '<div class="s132-sheetpage-top"><div><h1 class="s132-sheetpage-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s132-sheetpage-lead">' . esc_html($lead) . '</p>' : '') . '</div>' . $side . '</div></header>';
}

function s132_section(string $title, string $body, string $link = '', string $label = 'Xem tất cả', string $class = ''): string
{
    return $body === '' ? '' : '<section class="s132-section' . ($class !== '' ? ' ' . esc_attr($class) : '') . '"><header class="s132-section-head"><h2 class="s132-section-title">' . esc_html($title) . '</h2>' . ($link !== '' ? '<a class="s132-section-link" href="' . esc_url($link) . '">' . esc_html($label) . s132_icon('go', 16) . '</a>' : '') . '</header>' . $body . '</section>';
}

function s132_day_tail(string $tail, int $from, int $to): string
{
    if ($tail === '') {
        return s132_day();
    }
    return s132_day_ok($tail) && $tail >= s132_day($from) && $tail <= s132_day($to) ? $tail : '';
}

function s132_day_nav(string $key, string $day, int $from, int $to): string
{
    $html = '';
    foreach (range($from, $to) as $i) {
        $d = s132_day($i);
        $url = s132_view_link($key, $i === 0 ? '' : $d);
        $html .= '<a href="' . esc_url($url) . '"' . ($d === $day ? ' aria-current="date"' : '') . '><small>' . ($i === 0 ? 'Hôm nay' : s132_weekday($d, true)) . '</small><b>' . s132_time('d/m', s132_day_ts($d)) . '</b></a>';
    }
    return '<nav class="s132-daylist" aria-label="Chọn ngày" data-scroll>' . $html . '</nav>';
}

function s132_tabs(array $items, string $label): string
{
    $html = '';
    foreach ($items as [$name, $url, $here]) {
        $html .= $url === '' ? '' : '<a href="' . esc_url($url) . '"' . ($here ? ' aria-current="page"' : '') . '>' . esc_html($name) . '</a>';
    }
    return $html === '' ? '' : '<nav class="s132-tabrow" aria-label="' . esc_attr($label) . '" data-scroll>' . $html . '</nav>';
}

function s132_numbers(array $rows): string
{
    $html = '';
    foreach ($rows as [$name, $value]) {
        $html .= '<div class="s132-number' . (mb_strlen((string) $value) > 9 ? ' s132-number-text' : '') . '"><dt>' . esc_html($name) . '</dt><dd>' . esc_html((string) $value) . '</dd></div>';
    }
    return '<dl class="s132-counts">' . $html . '</dl>';
}

function s132_table(array $heads, array $rows, string $class = '', string $caption = ''): string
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
    return '<div class="s132-glide"><table class="s132-table' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . ($caption !== '' ? '<caption>' . esc_html($caption) . '</caption>' : '') . '<thead><tr>' . $head . '</tr></thead><tbody>' . $body . '</tbody></table></div>';
}

function s132_who(array $who, int $size = 24): string
{
    $name = s132_logo($who, $size) . '<span>' . esc_html((string) $who['name']) . '</span>';
    return ($who['url'] ?? '') !== '' ? '<a class="s132-author" href="' . esc_url($who['url']) . '">' . $name . '</a>' : '<span class="s132-author">' . $name . '</span>';
}

function s132_form_marks(array $marks): string
{
    $html = '';
    foreach ($marks as $m) {
        $m = strtoupper((string) $m);
        if (isset(array('W' => 1, 'D' => 1, 'L' => 1)[$m])) {
            $html .= '<li class="s132-check-' . strtolower($m) . '">' . array('W' => 'T', 'D' => 'H', 'L' => 'B')[$m] . '<span class="s132-sr">' . array('W' => ' thắng', 'D' => ' hoà', 'L' => ' thua')[$m] . '</span></li>';
        }
    }
    return $html === '' ? '<span class="s132-zero">–</span>' : '<ol class="s132-marks">' . $html . '</ol>';
}

function s132_post_grid(array $posts, string $class = ''): string
{
    return $posts ? '<div class="s132-pieces' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . implode('', array_map('s132_ui_post', $posts)) . '</div>' : '';
}
