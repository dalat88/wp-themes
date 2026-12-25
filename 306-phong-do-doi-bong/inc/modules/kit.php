<?php
defined('ABSPATH') || exit;

function s138_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s138-document-head">' . s138_crumbs() . '<div class="s138-document-top"><div><h1 class="s138-document-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s138-document-lead">' . esc_html($lead) . '</p>' : '') . '</div>' . $side . '</div></header>';
}

function s138_section(string $title, string $body, string $link = '', string $label = 'Xem tất cả', string $class = ''): string
{
    return $body === '' ? '' : '<section class="s138-section' . ($class !== '' ? ' ' . esc_attr($class) : '') . '"><header class="s138-section-head"><h2 class="s138-section-title">' . esc_html($title) . '</h2>' . ($link !== '' ? '<a class="s138-section-link" href="' . esc_url($link) . '">' . esc_html($label) . s138_icon('go', 16) . '</a>' : '') . '</header>' . $body . '</section>';
}

function s138_day_tail(string $tail, int $from, int $to): string
{
    if ($tail === '') {
        return s138_day();
    }
    return s138_day_ok($tail) && $tail >= s138_day($from) && $tail <= s138_day($to) ? $tail : '';
}

function s138_day_nav(string $key, string $day, int $from, int $to): string
{
    $html = '';
    foreach (range($from, $to) as $i) {
        $d = s138_day($i);
        $url = s138_view_link($key, $i === 0 ? '' : $d);
        $html .= '<a href="' . esc_url($url) . '"' . ($d === $day ? ' aria-current="date"' : '') . '><small>' . ($i === 0 ? 'Hôm nay' : s138_weekday($d, true)) . '</small><b>' . s138_time('d/m', s138_day_ts($d)) . '</b></a>';
    }
    return '<nav class="s138-daylist" aria-label="Chọn ngày" data-scroll>' . $html . '</nav>';
}

function s138_tabs(array $items, string $label): string
{
    $html = '';
    foreach ($items as [$name, $url, $here]) {
        $html .= $url === '' ? '' : '<a href="' . esc_url($url) . '"' . ($here ? ' aria-current="page"' : '') . '>' . esc_html($name) . '</a>';
    }
    return $html === '' ? '' : '<nav class="s138-panes" aria-label="' . esc_attr($label) . '" data-scroll>' . $html . '</nav>';
}

function s138_numbers(array $rows): string
{
    $html = '';
    foreach ($rows as [$name, $value]) {
        $html .= '<div class="s138-number' . (mb_strlen((string) $value) > 9 ? ' s138-number-text' : '') . '"><dt>' . esc_html($name) . '</dt><dd>' . esc_html((string) $value) . '</dd></div>';
    }
    return '<dl class="s138-figures">' . $html . '</dl>';
}

function s138_table(array $heads, array $rows, string $class = '', string $caption = ''): string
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
    return '<div class="s138-glide"><table class="s138-table' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . ($caption !== '' ? '<caption>' . esc_html($caption) . '</caption>' : '') . '<thead><tr>' . $head . '</tr></thead><tbody>' . $body . '</tbody></table></div>';
}

function s138_who(array $who, int $size = 24): string
{
    $name = s138_logo($who, $size) . '<span>' . esc_html((string) $who['name']) . '</span>';
    return ($who['url'] ?? '') !== '' ? '<a class="s138-byname" href="' . esc_url($who['url']) . '">' . $name . '</a>' : '<span class="s138-byname">' . $name . '</span>';
}

function s138_form_marks(array $marks): string
{
    $html = '';
    foreach ($marks as $m) {
        $m = strtoupper((string) $m);
        if (isset(array('W' => 1, 'D' => 1, 'L' => 1)[$m])) {
            $html .= '<li class="s138-seal-' . strtolower($m) . '">' . array('W' => 'T', 'D' => 'H', 'L' => 'B')[$m] . '<span class="s138-sr">' . array('W' => ' thắng', 'D' => ' hoà', 'L' => ' thua')[$m] . '</span></li>';
        }
    }
    return $html === '' ? '<span class="s138-zero">–</span>' : '<ol class="s138-marks">' . $html . '</ol>';
}

function s138_post_grid(array $posts, string $class = ''): string
{
    return $posts ? '<div class="s138-stories' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . implode('', array_map('s138_ui_post', $posts)) . '</div>' : '';
}
