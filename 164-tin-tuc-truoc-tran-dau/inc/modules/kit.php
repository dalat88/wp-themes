<?php
defined('ABSPATH') || exit;

function s140_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s140-document-head">' . s140_crumbs() . '<div class="s140-document-top"><div><h1 class="s140-document-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s140-document-lead">' . esc_html($lead) . '</p>' : '') . '</div>' . $side . '</div></header>';
}

function s140_section(string $title, string $body, string $link = '', string $label = 'Xem tất cả', string $class = ''): string
{
    return $body === '' ? '' : '<section class="s140-section' . ($class !== '' ? ' ' . esc_attr($class) : '') . '"><header class="s140-section-head"><h2 class="s140-section-title">' . esc_html($title) . '</h2>' . ($link !== '' ? '<a class="s140-section-link" href="' . esc_url($link) . '">' . esc_html($label) . s140_icon('go', 16) . '</a>' : '') . '</header>' . $body . '</section>';
}

function s140_day_tail(string $tail, int $from, int $to): string
{
    if ($tail === '') {
        return s140_day();
    }
    return s140_day_ok($tail) && $tail >= s140_day($from) && $tail <= s140_day($to) ? $tail : '';
}

function s140_day_nav(string $key, string $day, int $from, int $to): string
{
    $html = '';
    foreach (range($from, $to) as $i) {
        $d = s140_day($i);
        $url = s140_view_link($key, $i === 0 ? '' : $d);
        $html .= '<a href="' . esc_url($url) . '"' . ($d === $day ? ' aria-current="date"' : '') . '><small>' . ($i === 0 ? 'Hôm nay' : s140_weekday($d, true)) . '</small><b>' . s140_time('d/m', s140_day_ts($d)) . '</b></a>';
    }
    return '<nav class="s140-dates" aria-label="Chọn ngày" data-scroll>' . $html . '</nav>';
}

function s140_tabs(array $items, string $label): string
{
    $html = '';
    foreach ($items as [$name, $url, $here]) {
        $html .= $url === '' ? '' : '<a href="' . esc_url($url) . '"' . ($here ? ' aria-current="page"' : '') . '>' . esc_html($name) . '</a>';
    }
    return $html === '' ? '' : '<nav class="s140-tabline" aria-label="' . esc_attr($label) . '" data-scroll>' . $html . '</nav>';
}

function s140_numbers(array $rows): string
{
    $html = '';
    foreach ($rows as [$name, $value]) {
        $html .= '<div class="s140-number' . (mb_strlen((string) $value) > 9 ? ' s140-number-text' : '') . '"><dt>' . esc_html($name) . '</dt><dd>' . esc_html((string) $value) . '</dd></div>';
    }
    return '<dl class="s140-figures">' . $html . '</dl>';
}

function s140_table(array $heads, array $rows, string $class = '', string $caption = ''): string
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
    return '<div class="s140-swipe"><table class="s140-table' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . ($caption !== '' ? '<caption>' . esc_html($caption) . '</caption>' : '') . '<thead><tr>' . $head . '</tr></thead><tbody>' . $body . '</tbody></table></div>';
}

function s140_who(array $who, int $size = 24): string
{
    $name = s140_logo($who, $size) . '<span>' . esc_html((string) $who['name']) . '</span>';
    return ($who['url'] ?? '') !== '' ? '<a class="s140-writer" href="' . esc_url($who['url']) . '">' . $name . '</a>' : '<span class="s140-writer">' . $name . '</span>';
}

function s140_form_marks(array $marks): string
{
    $html = '';
    foreach ($marks as $m) {
        $m = strtoupper((string) $m);
        if (isset(array('W' => 1, 'D' => 1, 'L' => 1)[$m])) {
            $html .= '<li class="s140-seal-' . strtolower($m) . '">' . array('W' => 'T', 'D' => 'H', 'L' => 'B')[$m] . '<span class="s140-sr">' . array('W' => ' thắng', 'D' => ' hoà', 'L' => ' thua')[$m] . '</span></li>';
        }
    }
    return $html === '' ? '<span class="s140-zero">–</span>' : '<ol class="s140-marks">' . $html . '</ol>';
}

function s140_post_grid(array $posts, string $class = ''): string
{
    return $posts ? '<div class="s140-newslist' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . implode('', array_map('s140_ui_post', $posts)) . '</div>' : '';
}
