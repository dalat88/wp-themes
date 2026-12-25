<?php
defined('ABSPATH') || exit;

function s134_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s134-sheetpage-head">' . s134_crumbs() . '<div class="s134-sheetpage-top"><div><h1 class="s134-sheetpage-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s134-sheetpage-lead">' . esc_html($lead) . '</p>' : '') . '</div>' . $side . '</div></header>';
}

function s134_section(string $title, string $body, string $link = '', string $label = 'Xem tất cả', string $class = ''): string
{
    return $body === '' ? '' : '<section class="s134-section' . ($class !== '' ? ' ' . esc_attr($class) : '') . '"><header class="s134-section-head"><h2 class="s134-section-title">' . esc_html($title) . '</h2>' . ($link !== '' ? '<a class="s134-section-link" href="' . esc_url($link) . '">' . esc_html($label) . s134_icon('go', 16) . '</a>' : '') . '</header>' . $body . '</section>';
}

function s134_day_tail(string $tail, int $from, int $to): string
{
    if ($tail === '') {
        return s134_day();
    }
    return s134_day_ok($tail) && $tail >= s134_day($from) && $tail <= s134_day($to) ? $tail : '';
}

function s134_day_nav(string $key, string $day, int $from, int $to): string
{
    $html = '';
    foreach (range($from, $to) as $i) {
        $d = s134_day($i);
        $url = s134_view_link($key, $i === 0 ? '' : $d);
        $html .= '<a href="' . esc_url($url) . '"' . ($d === $day ? ' aria-current="date"' : '') . '><small>' . ($i === 0 ? 'Hôm nay' : s134_weekday($d, true)) . '</small><b>' . s134_time('d/m', s134_day_ts($d)) . '</b></a>';
    }
    return '<nav class="s134-dayset" aria-label="Chọn ngày" data-scroll>' . $html . '</nav>';
}

function s134_tabs(array $items, string $label): string
{
    $html = '';
    foreach ($items as [$name, $url, $here]) {
        $html .= $url === '' ? '' : '<a href="' . esc_url($url) . '"' . ($here ? ' aria-current="page"' : '') . '>' . esc_html($name) . '</a>';
    }
    return $html === '' ? '' : '<nav class="s134-tabline" aria-label="' . esc_attr($label) . '" data-scroll>' . $html . '</nav>';
}

function s134_numbers(array $rows): string
{
    $html = '';
    foreach ($rows as [$name, $value]) {
        $html .= '<div class="s134-number' . (mb_strlen((string) $value) > 9 ? ' s134-number-text' : '') . '"><dt>' . esc_html($name) . '</dt><dd>' . esc_html((string) $value) . '</dd></div>';
    }
    return '<dl class="s134-numset">' . $html . '</dl>';
}

function s134_meter(float $part, string $name, string $value = ''): string
{
    $part = max(0, min(100, $part));
    return '<div class="s134-meter"><span class="s134-meter-name">' . esc_html($name) . '</span><meter min="0" max="100" value="' . round($part, 1) . '">' . round($part) . '%</meter><b>' . esc_html($value !== '' ? $value : round($part) . '%') . '</b></div>';
}

function s134_table(array $heads, array $rows, string $class = '', string $caption = ''): string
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
    return '<div class="s134-scroller"><table class="s134-table' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . ($caption !== '' ? '<caption>' . esc_html($caption) . '</caption>' : '') . '<thead><tr>' . $head . '</tr></thead><tbody>' . $body . '</tbody></table></div>';
}

function s134_who(array $who, int $size = 24): string
{
    $name = s134_logo($who, $size) . '<span>' . esc_html((string) $who['name']) . '</span>';
    return ($who['url'] ?? '') !== '' ? '<a class="s134-speaker" href="' . esc_url($who['url']) . '">' . $name . '</a>' : '<span class="s134-speaker">' . $name . '</span>';
}

function s134_form_marks(array $marks): string
{
    $html = '';
    foreach ($marks as $m) {
        $m = strtoupper((string) $m);
        if (isset(array('W' => 1, 'D' => 1, 'L' => 1)[$m])) {
            $html .= '<li class="s134-sign-' . strtolower($m) . '">' . array('W' => 'T', 'D' => 'H', 'L' => 'B')[$m] . '<span class="s134-sr">' . array('W' => ' thắng', 'D' => ' hoà', 'L' => ' thua')[$m] . '</span></li>';
        }
    }
    return $html === '' ? '<span class="s134-blankbox">–</span>' : '<ol class="s134-marks">' . $html . '</ol>';
}

function s134_post_grid(array $posts, string $class = ''): string
{
    return $posts ? '<div class="s134-stories' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . implode('', array_map('s134_ui_post', $posts)) . '</div>' : '';
}
