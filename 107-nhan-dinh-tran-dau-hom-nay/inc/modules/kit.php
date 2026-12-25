<?php
defined('ABSPATH') || exit;

function s136_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s136-folio-head">' . s136_crumbs() . '<div class="s136-folio-top"><div><h1 class="s136-folio-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s136-folio-lead">' . esc_html($lead) . '</p>' : '') . '</div>' . $side . '</div></header>';
}

function s136_section(string $title, string $body, string $link = '', string $label = 'Xem tất cả', string $class = ''): string
{
    return $body === '' ? '' : '<section class="s136-section' . ($class !== '' ? ' ' . esc_attr($class) : '') . '"><header class="s136-section-head"><h2 class="s136-section-title">' . esc_html($title) . '</h2>' . ($link !== '' ? '<a class="s136-section-link" href="' . esc_url($link) . '">' . esc_html($label) . s136_icon('go', 16) . '</a>' : '') . '</header>' . $body . '</section>';
}

function s136_day_tail(string $tail, int $from, int $to): string
{
    if ($tail === '') {
        return s136_day();
    }
    return s136_day_ok($tail) && $tail >= s136_day($from) && $tail <= s136_day($to) ? $tail : '';
}

function s136_day_nav(string $key, string $day, int $from, int $to): string
{
    $html = '';
    foreach (range($from, $to) as $i) {
        $d = s136_day($i);
        $url = s136_view_link($key, $i === 0 ? '' : $d);
        $html .= '<a href="' . esc_url($url) . '"' . ($d === $day ? ' aria-current="date"' : '') . '><small>' . ($i === 0 ? 'Hôm nay' : s136_weekday($d, true)) . '</small><b>' . s136_time('d/m', s136_day_ts($d)) . '</b></a>';
    }
    return '<nav class="s136-dates" aria-label="Chọn ngày" data-scroll>' . $html . '</nav>';
}

function s136_tabs(array $items, string $label): string
{
    $html = '';
    foreach ($items as [$name, $url, $here]) {
        $html .= $url === '' ? '' : '<a href="' . esc_url($url) . '"' . ($here ? ' aria-current="page"' : '') . '>' . esc_html($name) . '</a>';
    }
    return $html === '' ? '' : '<nav class="s136-panes" aria-label="' . esc_attr($label) . '" data-scroll>' . $html . '</nav>';
}

function s136_numbers(array $rows): string
{
    $html = '';
    foreach ($rows as [$name, $value]) {
        $html .= '<div class="s136-number' . (mb_strlen((string) $value) > 9 ? ' s136-number-text' : '') . '"><dt>' . esc_html($name) . '</dt><dd>' . esc_html((string) $value) . '</dd></div>';
    }
    return '<dl class="s136-counts">' . $html . '</dl>';
}

function s136_table(array $heads, array $rows, string $class = '', string $caption = ''): string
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
    return '<div class="s136-swipe"><table class="s136-table' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . ($caption !== '' ? '<caption>' . esc_html($caption) . '</caption>' : '') . '<thead><tr>' . $head . '</tr></thead><tbody>' . $body . '</tbody></table></div>';
}

function s136_who(array $who, int $size = 24): string
{
    $name = s136_logo($who, $size) . '<span>' . esc_html((string) $who['name']) . '</span>';
    return ($who['url'] ?? '') !== '' ? '<a class="s136-byname" href="' . esc_url($who['url']) . '">' . $name . '</a>' : '<span class="s136-byname">' . $name . '</span>';
}

function s136_form_marks(array $marks): string
{
    $html = '';
    foreach ($marks as $m) {
        $m = strtoupper((string) $m);
        if (isset(array('W' => 1, 'D' => 1, 'L' => 1)[$m])) {
            $html .= '<li class="s136-markbit-' . strtolower($m) . '">' . array('W' => 'T', 'D' => 'H', 'L' => 'B')[$m] . '<span class="s136-sr">' . array('W' => ' thắng', 'D' => ' hoà', 'L' => ' thua')[$m] . '</span></li>';
        }
    }
    return $html === '' ? '<span class="s136-vacant">–</span>' : '<ol class="s136-marks">' . $html . '</ol>';
}

function s136_post_grid(array $posts, string $class = ''): string
{
    return $posts ? '<div class="s136-newslist' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . implode('', array_map('s136_ui_post', $posts)) . '</div>' : '';
}
