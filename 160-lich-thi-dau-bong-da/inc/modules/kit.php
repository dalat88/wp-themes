<?php
defined('ABSPATH') || exit;

function s111_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s111-document-head">' . s111_crumbs() . '<div class="s111-document-top"><div><h1 class="s111-document-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s111-document-lead">' . esc_html($lead) . '</p>' : '') . '</div>' . $side . '</div></header>';
}

function s111_section(string $title, string $body, string $link = '', string $label = 'Xem tất cả', string $class = ''): string
{
    return $body === '' ? '' : '<section class="s111-section' . ($class !== '' ? ' ' . esc_attr($class) : '') . '"><header class="s111-section-head"><h2 class="s111-section-title">' . esc_html($title) . '</h2>' . ($link !== '' ? '<a class="s111-section-link" href="' . esc_url($link) . '">' . esc_html($label) . s111_icon('go', 16) . '</a>' : '') . '</header>' . $body . '</section>';
}

function s111_day_tail(string $tail, int $from, int $to): string
{
    if ($tail === '') {
        return s111_day();
    }
    return s111_day_ok($tail) && $tail >= s111_day($from) && $tail <= s111_day($to) ? $tail : '';
}

function s111_day_nav(string $key, string $day, int $from, int $to): string
{
    $html = '';
    foreach (range($from, $to) as $i) {
        $d = s111_day($i);
        $url = s111_view_link($key, $i === 0 ? '' : $d);
        $html .= '<a href="' . esc_url($url) . '"' . ($d === $day ? ' aria-current="date"' : '') . '><small>' . ($i === 0 ? 'Hôm nay' : s111_weekday($d, true)) . '</small><b>' . s111_time('d/m', s111_day_ts($d)) . '</b></a>';
    }
    return '<nav class="s111-daybar" aria-label="Chọn ngày" data-scroll>' . $html . '</nav>';
}

function s111_tabs(array $items, string $label): string
{
    $html = '';
    foreach ($items as [$name, $url, $here]) {
        $html .= $url === '' ? '' : '<a href="' . esc_url($url) . '"' . ($here ? ' aria-current="page"' : '') . '>' . esc_html($name) . '</a>';
    }
    return $html === '' ? '' : '<nav class="s111-tabline" aria-label="' . esc_attr($label) . '" data-scroll>' . $html . '</nav>';
}

function s111_numbers(array $rows): string
{
    $html = '';
    foreach ($rows as [$name, $value]) {
        $html .= '<div class="s111-number' . (mb_strlen((string) $value) > 9 ? ' s111-number-text' : '') . '"><dt>' . esc_html($name) . '</dt><dd>' . esc_html((string) $value) . '</dd></div>';
    }
    return '<dl class="s111-figures">' . $html . '</dl>';
}

function s111_table(array $heads, array $rows, string $class = '', string $caption = ''): string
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
    return '<div class="s111-overflow"><table class="s111-table' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . ($caption !== '' ? '<caption>' . esc_html($caption) . '</caption>' : '') . '<thead><tr>' . $head . '</tr></thead><tbody>' . $body . '</tbody></table></div>';
}

function s111_who(array $who, int $size = 24): string
{
    $name = s111_logo($who, $size) . '<span>' . esc_html((string) $who['name']) . '</span>';
    return ($who['url'] ?? '') !== '' ? '<a class="s111-author" href="' . esc_url($who['url']) . '">' . $name . '</a>' : '<span class="s111-author">' . $name . '</span>';
}

function s111_form_marks(array $marks): string
{
    $html = '';
    foreach ($marks as $m) {
        $m = strtoupper((string) $m);
        if (isset(array('W' => 1, 'D' => 1, 'L' => 1)[$m])) {
            $html .= '<li class="s111-badge-' . strtolower($m) . '">' . array('W' => 'T', 'D' => 'H', 'L' => 'B')[$m] . '<span class="s111-sr">' . array('W' => ' thắng', 'D' => ' hoà', 'L' => ' thua')[$m] . '</span></li>';
        }
    }
    return $html === '' ? '<span class="s111-void">–</span>' : '<ol class="s111-marks">' . $html . '</ol>';
}

function s111_post_grid(array $posts, string $class = ''): string
{
    return $posts ? '<div class="s111-articles' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . implode('', array_map('s111_ui_post', $posts)) . '</div>' : '';
}
