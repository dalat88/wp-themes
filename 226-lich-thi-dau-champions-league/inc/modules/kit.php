<?php
defined('ABSPATH') || exit;

function s116_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s116-document-head">' . s116_crumbs() . '<div class="s116-document-top"><div><h1 class="s116-document-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s116-document-lead">' . esc_html($lead) . '</p>' : '') . '</div>' . $side . '</div></header>';
}

function s116_section(string $title, string $body, string $link = '', string $label = 'Xem tất cả', string $class = ''): string
{
    return $body === '' ? '' : '<section class="s116-section' . ($class !== '' ? ' ' . esc_attr($class) : '') . '"><header class="s116-section-head"><h2 class="s116-section-title">' . esc_html($title) . '</h2>' . ($link !== '' ? '<a class="s116-section-link" href="' . esc_url($link) . '">' . esc_html($label) . s116_icon('go', 16) . '</a>' : '') . '</header>' . $body . '</section>';
}

function s116_tabs(array $items, string $label): string
{
    $html = '';
    foreach ($items as [$name, $url, $here]) {
        $html .= $url === '' ? '' : '<a href="' . esc_url($url) . '"' . ($here ? ' aria-current="page"' : '') . '>' . esc_html($name) . '</a>';
    }
    return $html === '' ? '' : '<nav class="s116-tabrow" aria-label="' . esc_attr($label) . '" data-scroll>' . $html . '</nav>';
}

function s116_numbers(array $rows): string
{
    $html = '';
    foreach ($rows as [$name, $value]) {
        $html .= '<div class="s116-number' . (mb_strlen((string) $value) > 9 ? ' s116-number-text' : '') . '"><dt>' . esc_html($name) . '</dt><dd>' . esc_html((string) $value) . '</dd></div>';
    }
    return '<dl class="s116-statnums">' . $html . '</dl>';
}

function s116_meter(float $part, string $name, string $value = ''): string
{
    $part = max(0, min(100, $part));
    return '<div class="s116-meter"><span class="s116-meter-name">' . esc_html($name) . '</span><meter min="0" max="100" value="' . round($part, 1) . '">' . round($part) . '%</meter><b>' . esc_html($value !== '' ? $value : round($part) . '%') . '</b></div>';
}

function s116_table(array $heads, array $rows, string $class = '', string $caption = ''): string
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
    return '<div class="s116-slider"><table class="s116-table' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . ($caption !== '' ? '<caption>' . esc_html($caption) . '</caption>' : '') . '<thead><tr>' . $head . '</tr></thead><tbody>' . $body . '</tbody></table></div>';
}

function s116_who(array $who, int $size = 24): string
{
    $name = s116_logo($who, $size) . '<span>' . esc_html((string) $who['name']) . '</span>';
    return ($who['url'] ?? '') !== '' ? '<a class="s116-writer" href="' . esc_url($who['url']) . '">' . $name . '</a>' : '<span class="s116-writer">' . $name . '</span>';
}

function s116_form_marks(array $marks): string
{
    $html = '';
    foreach ($marks as $m) {
        $m = strtoupper((string) $m);
        if (isset(array('W' => 1, 'D' => 1, 'L' => 1)[$m])) {
            $html .= '<li class="s116-badge-' . strtolower($m) . '">' . array('W' => 'T', 'D' => 'H', 'L' => 'B')[$m] . '<span class="s116-sr">' . array('W' => ' thắng', 'D' => ' hoà', 'L' => ' thua')[$m] . '</span></li>';
        }
    }
    return $html === '' ? '<span class="s116-vacant">–</span>' : '<ol class="s116-marks">' . $html . '</ol>';
}

function s116_post_grid(array $posts, string $class = ''): string
{
    return $posts ? '<div class="s116-writings' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . implode('', array_map('s116_ui_post', $posts)) . '</div>' : '';
}
