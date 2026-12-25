<?php
defined('ABSPATH') || exit;

function s183_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s183-leaf-head">' . s183_crumbs() . '<div class="s183-leaf-top"><div><h1 class="s183-leaf-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s183-leaf-lead">' . esc_html($lead) . '</p>' : '') . '</div>' . $side . '</div></header>';
}

function s183_section(string $title, string $body, string $link = '', string $label = 'Xem tất cả', string $class = ''): string
{
    return $body === '' ? '' : '<section class="s183-section' . ($class !== '' ? ' ' . esc_attr($class) : '') . '"><header class="s183-section-head"><h2 class="s183-section-title">' . esc_html($title) . '</h2>' . ($link !== '' ? '<a class="s183-section-link" href="' . esc_url($link) . '">' . esc_html($label) . s183_icon('go', 16) . '</a>' : '') . '</header>' . $body . '</section>';
}

function s183_day_tail(string $tail, int $from, int $to): string
{
    if ($tail === '') {
        return s183_day();
    }
    return s183_day_ok($tail) && $tail >= s183_day($from) && $tail <= s183_day($to) ? $tail : '';
}

function s183_day_nav(string $key, string $day, int $from, int $to): string
{
    $html = '';
    foreach (range($from, $to) as $i) {
        $d = s183_day($i);
        $url = s183_view_link($key, $i === 0 ? '' : $d);
        $html .= '<a href="' . esc_url($url) . '"' . ($d === $day ? ' aria-current="date"' : '') . '><small>' . ($i === 0 ? 'Hôm nay' : s183_weekday($d, true)) . '</small><b>' . s183_time('d/m', s183_day_ts($d)) . '</b></a>';
    }
    return '<nav class="s183-dates" aria-label="Chọn ngày" data-scroll>' . $html . '</nav>';
}

function s183_numbers(array $rows): string
{
    $html = '';
    foreach ($rows as [$name, $value]) {
        $html .= '<div class="s183-number' . (mb_strlen((string) $value) > 9 ? ' s183-number-text' : '') . '"><dt>' . esc_html($name) . '</dt><dd>' . esc_html((string) $value) . '</dd></div>';
    }
    return '<dl class="s183-numerals">' . $html . '</dl>';
}

function s183_table(array $heads, array $rows, string $class = '', string $caption = ''): string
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
    return '<div class="s183-overflow"><table class="s183-table' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . ($caption !== '' ? '<caption>' . esc_html($caption) . '</caption>' : '') . '<thead><tr>' . $head . '</tr></thead><tbody>' . $body . '</tbody></table></div>';
}

function s183_who(array $who, int $size = 24): string
{
    $name = s183_logo($who, $size) . '<span>' . esc_html((string) $who['name']) . '</span>';
    return ($who['url'] ?? '') !== '' ? '<a class="s183-author" href="' . esc_url($who['url']) . '">' . $name . '</a>' : '<span class="s183-author">' . $name . '</span>';
}

function s183_form_marks(array $marks): string
{
    $html = '';
    foreach ($marks as $m) {
        $m = strtoupper((string) $m);
        if (isset(array('W' => 1, 'D' => 1, 'L' => 1)[$m])) {
            $html .= '<li class="s183-badge-' . strtolower($m) . '">' . array('W' => 'T', 'D' => 'H', 'L' => 'B')[$m] . '<span class="s183-sr">' . array('W' => ' thắng', 'D' => ' hoà', 'L' => ' thua')[$m] . '</span></li>';
        }
    }
    return $html === '' ? '<span class="s183-void">–</span>' : '<ol class="s183-marks">' . $html . '</ol>';
}

function s183_post_grid(array $posts, string $class = ''): string
{
    return $posts ? '<div class="s183-writings' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . implode('', array_map('s183_ui_post', $posts)) . '</div>' : '';
}
