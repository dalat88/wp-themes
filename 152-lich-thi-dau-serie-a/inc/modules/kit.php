<?php
defined('ABSPATH') || exit;

function s118_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s118-sheetpage-head">' . s118_crumbs() . '<div class="s118-sheetpage-top"><div><h1 class="s118-sheetpage-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s118-sheetpage-lead">' . esc_html($lead) . '</p>' : '') . '</div>' . $side . '</div></header>';
}

function s118_section(string $title, string $body, string $link = '', string $label = 'Xem tất cả', string $class = ''): string
{
    return $body === '' ? '' : '<section class="s118-section' . ($class !== '' ? ' ' . esc_attr($class) : '') . '"><header class="s118-section-head"><h2 class="s118-section-title">' . esc_html($title) . '</h2>' . ($link !== '' ? '<a class="s118-section-link" href="' . esc_url($link) . '">' . esc_html($label) . s118_icon('go', 16) . '</a>' : '') . '</header>' . $body . '</section>';
}

function s118_tabs(array $items, string $label): string
{
    $html = '';
    foreach ($items as [$name, $url, $here]) {
        $html .= $url === '' ? '' : '<a href="' . esc_url($url) . '"' . ($here ? ' aria-current="page"' : '') . '>' . esc_html($name) . '</a>';
    }
    return $html === '' ? '' : '<nav class="s118-segments" aria-label="' . esc_attr($label) . '" data-scroll>' . $html . '</nav>';
}

function s118_numbers(array $rows): string
{
    $html = '';
    foreach ($rows as [$name, $value]) {
        $html .= '<div class="s118-number' . (mb_strlen((string) $value) > 9 ? ' s118-number-text' : '') . '"><dt>' . esc_html($name) . '</dt><dd>' . esc_html((string) $value) . '</dd></div>';
    }
    return '<dl class="s118-digits">' . $html . '</dl>';
}

function s118_meter(float $part, string $name, string $value = ''): string
{
    $part = max(0, min(100, $part));
    return '<div class="s118-meter"><span class="s118-meter-name">' . esc_html($name) . '</span><meter min="0" max="100" value="' . round($part, 1) . '">' . round($part) . '%</meter><b>' . esc_html($value !== '' ? $value : round($part) . '%') . '</b></div>';
}

function s118_table(array $heads, array $rows, string $class = '', string $caption = ''): string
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
    return '<div class="s118-glide"><table class="s118-table' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . ($caption !== '' ? '<caption>' . esc_html($caption) . '</caption>' : '') . '<thead><tr>' . $head . '</tr></thead><tbody>' . $body . '</tbody></table></div>';
}

function s118_form_marks(array $marks): string
{
    $html = '';
    foreach ($marks as $m) {
        $m = strtoupper((string) $m);
        if (isset(array('W' => 1, 'D' => 1, 'L' => 1)[$m])) {
            $html .= '<li class="s118-check-' . strtolower($m) . '">' . array('W' => 'T', 'D' => 'H', 'L' => 'B')[$m] . '<span class="s118-sr">' . array('W' => ' thắng', 'D' => ' hoà', 'L' => ' thua')[$m] . '</span></li>';
        }
    }
    return $html === '' ? '<span class="s118-nil">–</span>' : '<ol class="s118-marks">' . $html . '</ol>';
}

function s118_post_grid(array $posts, string $class = ''): string
{
    return $posts ? '<div class="s118-articles' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . implode('', array_map('s118_ui_post', $posts)) . '</div>' : '';
}
