<?php
defined('ABSPATH') || exit;

function s213_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s213-leaf-head">' . s213_crumbs() . '<div class="s213-leaf-top"><div><h1 class="s213-leaf-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s213-leaf-lead">' . esc_html($lead) . '</p>' : '') . '</div>' . $side . '</div></header>';
}

function s213_section(string $title, string $body, string $link = '', string $label = 'Xem tất cả', string $class = ''): string
{
    return $body === '' ? '' : '<section class="s213-section' . ($class !== '' ? ' ' . esc_attr($class) : '') . '"><header class="s213-section-head"><h2 class="s213-section-title">' . esc_html($title) . '</h2>' . ($link !== '' ? '<a class="s213-section-link" href="' . esc_url($link) . '">' . esc_html($label) . s213_icon('go', 16) . '</a>' : '') . '</header>' . $body . '</section>';
}

function s213_day_tail(string $tail, int $from, int $to): string
{
    if ($tail === '') {
        return s213_day();
    }
    return s213_day_ok($tail) && $tail >= s213_day($from) && $tail <= s213_day($to) ? $tail : '';
}

function s213_day_nav(string $key, string $day, int $from, int $to): string
{
    $html = '';
    foreach (range($from, $to) as $i) {
        $d = s213_day($i);
        $url = s213_view_link($key, $i === 0 ? '' : $d);
        $html .= '<a href="' . esc_url($url) . '"' . ($d === $day ? ' aria-current="date"' : '') . '><small>' . ($i === 0 ? 'Hôm nay' : s213_weekday($d, true)) . '</small><b>' . s213_time('d/m', s213_day_ts($d)) . '</b></a>';
    }
    return '<nav class="s213-weekbar" aria-label="Chọn ngày" data-scroll>' . $html . '</nav>';
}

function s213_tabs(array $items, string $label): string
{
    $html = '';
    foreach ($items as [$name, $url, $here]) {
        $html .= $url === '' ? '' : '<a href="' . esc_url($url) . '"' . ($here ? ' aria-current="page"' : '') . '>' . esc_html($name) . '</a>';
    }
    return $html === '' ? '' : '<nav class="s213-segments" aria-label="' . esc_attr($label) . '" data-scroll>' . $html . '</nav>';
}

function s213_numbers(array $rows): string
{
    $html = '';
    foreach ($rows as [$name, $value]) {
        $html .= '<div class="s213-number' . (mb_strlen((string) $value) > 9 ? ' s213-number-text' : '') . '"><dt>' . esc_html($name) . '</dt><dd>' . esc_html((string) $value) . '</dd></div>';
    }
    return '<dl class="s213-figures">' . $html . '</dl>';
}

function s213_table(array $heads, array $rows, string $class = '', string $caption = ''): string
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
    return '<div class="s213-swipe"><table class="s213-table' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . ($caption !== '' ? '<caption>' . esc_html($caption) . '</caption>' : '') . '<thead><tr>' . $head . '</tr></thead><tbody>' . $body . '</tbody></table></div>';
}

function s213_who(array $who, int $size = 24): string
{
    $name = s213_logo($who, $size) . '<span>' . esc_html((string) $who['name']) . '</span>';
    return ($who['url'] ?? '') !== '' ? '<a class="s213-author" href="' . esc_url($who['url']) . '">' . $name . '</a>' : '<span class="s213-author">' . $name . '</span>';
}

function s213_form_marks(array $marks): string
{
    $html = '';
    foreach ($marks as $m) {
        $m = strtoupper((string) $m);
        if (isset(array('W' => 1, 'D' => 1, 'L' => 1)[$m])) {
            $html .= '<li class="s213-check-' . strtolower($m) . '">' . array('W' => 'T', 'D' => 'H', 'L' => 'B')[$m] . '<span class="s213-sr">' . array('W' => ' thắng', 'D' => ' hoà', 'L' => ' thua')[$m] . '</span></li>';
        }
    }
    return $html === '' ? '<span class="s213-void">–</span>' : '<ol class="s213-marks">' . $html . '</ol>';
}

function s213_post_grid(array $posts, string $class = ''): string
{
    return $posts ? '<div class="s213-writings' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . implode('', array_map('s213_ui_post', $posts)) . '</div>' : '';
}

function s213_small_first(string $text): string
{
    return preg_match('/^\p{Lu}{2}/u', $text) ? $text : mb_strtolower(mb_substr($text, 0, 1)) . mb_substr($text, 1);
}
