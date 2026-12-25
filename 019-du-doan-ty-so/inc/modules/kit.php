<?php
defined('ABSPATH') || exit;

function s135_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s135-document-head">' . s135_crumbs() . '<div class="s135-document-top"><div><h1 class="s135-document-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s135-document-lead">' . esc_html($lead) . '</p>' : '') . '</div>' . $side . '</div></header>';
}

function s135_section(string $title, string $body, string $link = '', string $label = 'Xem tất cả', string $class = ''): string
{
    return $body === '' ? '' : '<section class="s135-section' . ($class !== '' ? ' ' . esc_attr($class) : '') . '"><header class="s135-section-head"><h2 class="s135-section-title">' . esc_html($title) . '</h2>' . ($link !== '' ? '<a class="s135-section-link" href="' . esc_url($link) . '">' . esc_html($label) . s135_icon('go', 16) . '</a>' : '') . '</header>' . $body . '</section>';
}

function s135_day_tail(string $tail, int $from, int $to): string
{
    if ($tail === '') {
        return s135_day();
    }
    return s135_day_ok($tail) && $tail >= s135_day($from) && $tail <= s135_day($to) ? $tail : '';
}

function s135_day_nav(string $key, string $day, int $from, int $to): string
{
    $html = '';
    foreach (range($from, $to) as $i) {
        $d = s135_day($i);
        $url = s135_view_link($key, $i === 0 ? '' : $d);
        $html .= '<a href="' . esc_url($url) . '"' . ($d === $day ? ' aria-current="date"' : '') . '><small>' . ($i === 0 ? 'Hôm nay' : s135_weekday($d, true)) . '</small><b>' . s135_time('d/m', s135_day_ts($d)) . '</b></a>';
    }
    return '<nav class="s135-daybar" aria-label="Chọn ngày" data-scroll>' . $html . '</nav>';
}

function s135_tabs(array $items, string $label): string
{
    $html = '';
    foreach ($items as [$name, $url, $here]) {
        $html .= $url === '' ? '' : '<a href="' . esc_url($url) . '"' . ($here ? ' aria-current="page"' : '') . '>' . esc_html($name) . '</a>';
    }
    return $html === '' ? '' : '<nav class="s135-tabline" aria-label="' . esc_attr($label) . '" data-scroll>' . $html . '</nav>';
}

function s135_numbers(array $rows): string
{
    $html = '';
    foreach ($rows as [$name, $value]) {
        $html .= '<div class="s135-number' . (mb_strlen((string) $value) > 9 ? ' s135-number-text' : '') . '"><dt>' . esc_html($name) . '</dt><dd>' . esc_html((string) $value) . '</dd></div>';
    }
    return '<dl class="s135-statnums">' . $html . '</dl>';
}

function s135_meter(float $part, string $name, string $value = ''): string
{
    $part = max(0, min(100, $part));
    return '<div class="s135-meter"><span class="s135-meter-name">' . esc_html($name) . '</span><meter min="0" max="100" value="' . round($part, 1) . '">' . round($part) . '%</meter><b>' . esc_html($value !== '' ? $value : round($part) . '%') . '</b></div>';
}

function s135_table(array $heads, array $rows, string $class = '', string $caption = ''): string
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
    return '<div class="s135-swipe"><table class="s135-table' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . ($caption !== '' ? '<caption>' . esc_html($caption) . '</caption>' : '') . '<thead><tr>' . $head . '</tr></thead><tbody>' . $body . '</tbody></table></div>';
}

function s135_who(array $who, int $size = 24): string
{
    $name = s135_logo($who, $size) . '<span>' . esc_html((string) $who['name']) . '</span>';
    return ($who['url'] ?? '') !== '' ? '<a class="s135-sender" href="' . esc_url($who['url']) . '">' . $name . '</a>' : '<span class="s135-sender">' . $name . '</span>';
}

function s135_form_marks(array $marks): string
{
    $html = '';
    foreach ($marks as $m) {
        $m = strtoupper((string) $m);
        if (isset(array('W' => 1, 'D' => 1, 'L' => 1)[$m])) {
            $html .= '<li class="s135-sign-' . strtolower($m) . '">' . array('W' => 'T', 'D' => 'H', 'L' => 'B')[$m] . '<span class="s135-sr">' . array('W' => ' thắng', 'D' => ' hoà', 'L' => ' thua')[$m] . '</span></li>';
        }
    }
    return $html === '' ? '<span class="s135-void">–</span>' : '<ol class="s135-marks">' . $html . '</ol>';
}

function s135_post_grid(array $posts, string $class = ''): string
{
    return $posts ? '<div class="s135-postlist' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . implode('', array_map('s135_ui_post', $posts)) . '</div>' : '';
}
