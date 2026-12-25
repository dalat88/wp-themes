<?php
defined('ABSPATH') || exit;

function s113_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s113-sheetpage-head">' . s113_crumbs() . '<div class="s113-sheetpage-top"><div><h1 class="s113-sheetpage-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s113-sheetpage-lead">' . esc_html($lead) . '</p>' : '') . '</div>' . $side . '</div></header>';
}

function s113_section(string $title, string $body, string $link = '', string $label = 'Xem tất cả', string $class = ''): string
{
    return $body === '' ? '' : '<section class="s113-section' . ($class !== '' ? ' ' . esc_attr($class) : '') . '"><header class="s113-section-head"><h2 class="s113-section-title">' . esc_html($title) . '</h2>' . ($link !== '' ? '<a class="s113-section-link" href="' . esc_url($link) . '">' . esc_html($label) . s113_icon('go', 16) . '</a>' : '') . '</header>' . $body . '</section>';
}

function s113_day_tail(string $tail, int $from, int $to): string
{
    if ($tail === '') {
        return s113_day();
    }
    return s113_day_ok($tail) && $tail >= s113_day($from) && $tail <= s113_day($to) ? $tail : '';
}

function s113_day_nav(string $key, string $day, int $from, int $to): string
{
    $html = '';
    foreach (range($from, $to) as $i) {
        $d = s113_day($i);
        $url = s113_view_link($key, $i === 0 ? '' : $d);
        $html .= '<a href="' . esc_url($url) . '"' . ($d === $day ? ' aria-current="date"' : '') . '><small>' . ($i === 0 ? 'Hôm nay' : s113_weekday($d, true)) . '</small><b>' . s113_time('d/m', s113_day_ts($d)) . '</b></a>';
    }
    return '<nav class="s113-calendar" aria-label="Chọn ngày" data-scroll>' . $html . '</nav>';
}

function s113_tabs(array $items, string $label): string
{
    $html = '';
    foreach ($items as [$name, $url, $here]) {
        $html .= $url === '' ? '' : '<a href="' . esc_url($url) . '"' . ($here ? ' aria-current="page"' : '') . '>' . esc_html($name) . '</a>';
    }
    return $html === '' ? '' : '<nav class="s113-tabline" aria-label="' . esc_attr($label) . '" data-scroll>' . $html . '</nav>';
}

function s113_numbers(array $rows): string
{
    $html = '';
    foreach ($rows as [$name, $value]) {
        $html .= '<div class="s113-number' . (mb_strlen((string) $value) > 9 ? ' s113-number-text' : '') . '"><dt>' . esc_html($name) . '</dt><dd>' . esc_html((string) $value) . '</dd></div>';
    }
    return '<dl class="s113-digits">' . $html . '</dl>';
}

function s113_table(array $heads, array $rows, string $class = '', string $caption = ''): string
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
    return '<div class="s113-roll"><table class="s113-table' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . ($caption !== '' ? '<caption>' . esc_html($caption) . '</caption>' : '') . '<thead><tr>' . $head . '</tr></thead><tbody>' . $body . '</tbody></table></div>';
}

function s113_who(array $who, int $size = 24): string
{
    $name = s113_logo($who, $size) . '<span>' . esc_html((string) $who['name']) . '</span>';
    return ($who['url'] ?? '') !== '' ? '<a class="s113-author" href="' . esc_url($who['url']) . '">' . $name . '</a>' : '<span class="s113-author">' . $name . '</span>';
}

function s113_form_marks(array $marks): string
{
    $html = '';
    foreach ($marks as $m) {
        $m = strtoupper((string) $m);
        if (isset(array('W' => 1, 'D' => 1, 'L' => 1)[$m])) {
            $html .= '<li class="s113-seal-' . strtolower($m) . '">' . array('W' => 'T', 'D' => 'H', 'L' => 'B')[$m] . '<span class="s113-sr">' . array('W' => ' thắng', 'D' => ' hoà', 'L' => ' thua')[$m] . '</span></li>';
        }
    }
    return $html === '' ? '<span class="s113-void">–</span>' : '<ol class="s113-marks">' . $html . '</ol>';
}

function s113_post_grid(array $posts, string $class = ''): string
{
    return $posts ? '<div class="s113-articles' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . implode('', array_map('s113_ui_post', $posts)) . '</div>' : '';
}
