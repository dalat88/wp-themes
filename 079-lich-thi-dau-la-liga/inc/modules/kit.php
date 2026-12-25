<?php
defined('ABSPATH') || exit;

function s117_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s117-document-head">' . s117_crumbs() . '<div class="s117-document-top"><div><h1 class="s117-document-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s117-document-lead">' . esc_html($lead) . '</p>' : '') . '</div>' . $side . '</div></header>';
}

function s117_section(string $title, string $body, string $link = '', string $label = 'Xem tất cả', string $class = ''): string
{
    return $body === '' ? '' : '<section class="s117-section' . ($class !== '' ? ' ' . esc_attr($class) : '') . '"><header class="s117-section-head"><h2 class="s117-section-title">' . esc_html($title) . '</h2>' . ($link !== '' ? '<a class="s117-section-link" href="' . esc_url($link) . '">' . esc_html($label) . s117_icon('go', 16) . '</a>' : '') . '</header>' . $body . '</section>';
}

function s117_tabs(array $items, string $label): string
{
    $html = '';
    foreach ($items as [$name, $url, $here]) {
        $html .= $url === '' ? '' : '<a href="' . esc_url($url) . '"' . ($here ? ' aria-current="page"' : '') . '>' . esc_html($name) . '</a>';
    }
    return $html === '' ? '' : '<nav class="s117-panes" aria-label="' . esc_attr($label) . '" data-scroll>' . $html . '</nav>';
}

function s117_numbers(array $rows): string
{
    $html = '';
    foreach ($rows as [$name, $value]) {
        $html .= '<div class="s117-number' . (mb_strlen((string) $value) > 9 ? ' s117-number-text' : '') . '"><dt>' . esc_html($name) . '</dt><dd>' . esc_html((string) $value) . '</dd></div>';
    }
    return '<dl class="s117-numset">' . $html . '</dl>';
}

function s117_meter(float $part, string $name, string $value = ''): string
{
    $part = max(0, min(100, $part));
    return '<div class="s117-meter"><span class="s117-meter-name">' . esc_html($name) . '</span><meter min="0" max="100" value="' . round($part, 1) . '">' . round($part) . '%</meter><b>' . esc_html($value !== '' ? $value : round($part) . '%') . '</b></div>';
}

function s117_table(array $heads, array $rows, string $class = '', string $caption = ''): string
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
    return '<div class="s117-scroller"><table class="s117-table' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . ($caption !== '' ? '<caption>' . esc_html($caption) . '</caption>' : '') . '<thead><tr>' . $head . '</tr></thead><tbody>' . $body . '</tbody></table></div>';
}

function s117_who(array $who, int $size = 24): string
{
    $name = s117_logo($who, $size) . '<span>' . esc_html((string) $who['name']) . '</span>';
    return ($who['url'] ?? '') !== '' ? '<a class="s117-writer" href="' . esc_url($who['url']) . '">' . $name . '</a>' : '<span class="s117-writer">' . $name . '</span>';
}

function s117_form_marks(array $marks): string
{
    $html = '';
    foreach ($marks as $m) {
        $m = strtoupper((string) $m);
        if (isset(array('W' => 1, 'D' => 1, 'L' => 1)[$m])) {
            $html .= '<li class="s117-check-' . strtolower($m) . '">' . array('W' => 'T', 'D' => 'H', 'L' => 'B')[$m] . '<span class="s117-sr">' . array('W' => ' thắng', 'D' => ' hoà', 'L' => ' thua')[$m] . '</span></li>';
        }
    }
    return $html === '' ? '<span class="s117-blankbox">–</span>' : '<ol class="s117-marks">' . $html . '</ol>';
}

function s117_post_grid(array $posts, string $class = ''): string
{
    return $posts ? '<div class="s117-writings' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . implode('', array_map('s117_ui_post', $posts)) . '</div>' : '';
}
