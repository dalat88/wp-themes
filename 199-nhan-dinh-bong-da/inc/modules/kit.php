<?php
defined('ABSPATH') || exit;

function s131_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s131-sheetpage-head">' . s131_crumbs() . '<div class="s131-sheetpage-top"><div><h1 class="s131-sheetpage-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s131-sheetpage-lead">' . esc_html($lead) . '</p>' : '') . '</div>' . $side . '</div></header>';
}

function s131_section(string $title, string $body, string $link = '', string $label = 'Xem tất cả', string $class = ''): string
{
    return $body === '' ? '' : '<section class="s131-section' . ($class !== '' ? ' ' . esc_attr($class) : '') . '"><header class="s131-section-head"><h2 class="s131-section-title">' . esc_html($title) . '</h2>' . ($link !== '' ? '<a class="s131-section-link" href="' . esc_url($link) . '">' . esc_html($label) . s131_icon('go', 16) . '</a>' : '') . '</header>' . $body . '</section>';
}

function s131_day_tail(string $tail, int $from, int $to): string
{
    if ($tail === '') {
        return s131_day();
    }
    return s131_day_ok($tail) && $tail >= s131_day($from) && $tail <= s131_day($to) ? $tail : '';
}

function s131_day_nav(string $key, string $day, int $from, int $to): string
{
    $html = '';
    foreach (range($from, $to) as $i) {
        $d = s131_day($i);
        $url = s131_view_link($key, $i === 0 ? '' : $d);
        $html .= '<a href="' . esc_url($url) . '"' . ($d === $day ? ' aria-current="date"' : '') . '><small>' . ($i === 0 ? 'Hôm nay' : s131_weekday($d, true)) . '</small><b>' . s131_time('d/m', s131_day_ts($d)) . '</b></a>';
    }
    return '<nav class="s131-weekbar" aria-label="Chọn ngày" data-scroll>' . $html . '</nav>';
}

function s131_tabs(array $items, string $label): string
{
    $html = '';
    foreach ($items as [$name, $url, $here]) {
        $html .= $url === '' ? '' : '<a href="' . esc_url($url) . '"' . ($here ? ' aria-current="page"' : '') . '>' . esc_html($name) . '</a>';
    }
    return $html === '' ? '' : '<nav class="s131-tabrow" aria-label="' . esc_attr($label) . '" data-scroll>' . $html . '</nav>';
}

function s131_numbers(array $rows): string
{
    $html = '';
    foreach ($rows as [$name, $value]) {
        $html .= '<div class="s131-number' . (mb_strlen((string) $value) > 9 ? ' s131-number-text' : '') . '"><dt>' . esc_html($name) . '</dt><dd>' . esc_html((string) $value) . '</dd></div>';
    }
    return '<dl class="s131-figures">' . $html . '</dl>';
}

function s131_table(array $heads, array $rows, string $class = '', string $caption = ''): string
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
    return '<div class="s131-roll"><table class="s131-table' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . ($caption !== '' ? '<caption>' . esc_html($caption) . '</caption>' : '') . '<thead><tr>' . $head . '</tr></thead><tbody>' . $body . '</tbody></table></div>';
}

function s131_who(array $who, int $size = 24): string
{
    $name = s131_logo($who, $size) . '<span>' . esc_html((string) $who['name']) . '</span>';
    return ($who['url'] ?? '') !== '' ? '<a class="s131-author" href="' . esc_url($who['url']) . '">' . $name . '</a>' : '<span class="s131-author">' . $name . '</span>';
}

function s131_form_marks(array $marks): string
{
    $html = '';
    foreach ($marks as $m) {
        $m = strtoupper((string) $m);
        if (isset(array('W' => 1, 'D' => 1, 'L' => 1)[$m])) {
            $html .= '<li class="s131-badge-' . strtolower($m) . '">' . array('W' => 'T', 'D' => 'H', 'L' => 'B')[$m] . '<span class="s131-sr">' . array('W' => ' thắng', 'D' => ' hoà', 'L' => ' thua')[$m] . '</span></li>';
        }
    }
    return $html === '' ? '<span class="s131-zero">–</span>' : '<ol class="s131-marks">' . $html . '</ol>';
}

function s131_post_grid(array $posts, string $class = ''): string
{
    return $posts ? '<div class="s131-writings' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . implode('', array_map('s131_ui_post', $posts)) . '</div>' : '';
}
