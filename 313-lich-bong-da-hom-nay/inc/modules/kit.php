<?php
defined('ABSPATH') || exit;

function s112_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s112-leaf-head">' . s112_crumbs() . '<div class="s112-leaf-top"><div><h1 class="s112-leaf-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s112-leaf-lead">' . esc_html($lead) . '</p>' : '') . '</div>' . $side . '</div></header>';
}

function s112_section(string $title, string $body, string $link = '', string $label = 'Xem tất cả', string $class = ''): string
{
    return $body === '' ? '' : '<section class="s112-section' . ($class !== '' ? ' ' . esc_attr($class) : '') . '"><header class="s112-section-head"><h2 class="s112-section-title">' . esc_html($title) . '</h2>' . ($link !== '' ? '<a class="s112-section-link" href="' . esc_url($link) . '">' . esc_html($label) . s112_icon('go', 16) . '</a>' : '') . '</header>' . $body . '</section>';
}

function s112_day_tail(string $tail, int $from, int $to): string
{
    if ($tail === '') {
        return s112_day();
    }
    return s112_day_ok($tail) && $tail >= s112_day($from) && $tail <= s112_day($to) ? $tail : '';
}

function s112_day_nav(string $key, string $day, int $from, int $to): string
{
    $html = '';
    foreach (range($from, $to) as $i) {
        $d = s112_day($i);
        $url = s112_view_link($key, $i === 0 ? '' : $d);
        $html .= '<a href="' . esc_url($url) . '"' . ($d === $day ? ' aria-current="date"' : '') . '><small>' . ($i === 0 ? 'Hôm nay' : s112_weekday($d, true)) . '</small><b>' . s112_time('d/m', s112_day_ts($d)) . '</b></a>';
    }
    return '<nav class="s112-weekbar" aria-label="Chọn ngày" data-scroll>' . $html . '</nav>';
}

function s112_tabs(array $items, string $label): string
{
    $html = '';
    foreach ($items as [$name, $url, $here]) {
        $html .= $url === '' ? '' : '<a href="' . esc_url($url) . '"' . ($here ? ' aria-current="page"' : '') . '>' . esc_html($name) . '</a>';
    }
    return $html === '' ? '' : '<nav class="s112-tabrow" aria-label="' . esc_attr($label) . '" data-scroll>' . $html . '</nav>';
}

function s112_numbers(array $rows): string
{
    $html = '';
    foreach ($rows as [$name, $value]) {
        $html .= '<div class="s112-number' . (mb_strlen((string) $value) > 9 ? ' s112-number-text' : '') . '"><dt>' . esc_html($name) . '</dt><dd>' . esc_html((string) $value) . '</dd></div>';
    }
    return '<dl class="s112-counts">' . $html . '</dl>';
}

function s112_table(array $heads, array $rows, string $class = '', string $caption = ''): string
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
    return '<div class="s112-slider"><table class="s112-table' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . ($caption !== '' ? '<caption>' . esc_html($caption) . '</caption>' : '') . '<thead><tr>' . $head . '</tr></thead><tbody>' . $body . '</tbody></table></div>';
}

function s112_who(array $who, int $size = 24): string
{
    $name = s112_logo($who, $size) . '<span>' . esc_html((string) $who['name']) . '</span>';
    return ($who['url'] ?? '') !== '' ? '<a class="s112-author" href="' . esc_url($who['url']) . '">' . $name . '</a>' : '<span class="s112-author">' . $name . '</span>';
}

function s112_form_marks(array $marks): string
{
    $html = '';
    foreach ($marks as $m) {
        $m = strtoupper((string) $m);
        if (isset(array('W' => 1, 'D' => 1, 'L' => 1)[$m])) {
            $html .= '<li class="s112-seal-' . strtolower($m) . '">' . array('W' => 'T', 'D' => 'H', 'L' => 'B')[$m] . '<span class="s112-sr">' . array('W' => ' thắng', 'D' => ' hoà', 'L' => ' thua')[$m] . '</span></li>';
        }
    }
    return $html === '' ? '<span class="s112-vacant">–</span>' : '<ol class="s112-marks">' . $html . '</ol>';
}

function s112_post_grid(array $posts, string $class = ''): string
{
    return $posts ? '<div class="s112-pieces' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . implode('', array_map('s112_ui_post', $posts)) . '</div>' : '';
}
