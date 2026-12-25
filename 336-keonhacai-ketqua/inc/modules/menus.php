<?php
defined('ABSPATH') || exit;

const KNKQ_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (KNKQ_SITE['icons'] ?? array());

add_filter('knkq_menu_view', fn ($url, $view) => isset(KNKQ_VIEW_ICONS[$view]) ? knkq_url($view) : $url, 10, 2);

add_filter('knkq_menu_section', function ($urls) {
    $view = knkq_ctx()['view'];
    if ($view === 'league') {
        return array(knkq_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(knkq_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(KNKQ_VIEW_ICONS[$view]) ? array(knkq_url($view)) : $urls;
});

function knkq_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => knkq_menu_path(knkq_url($view)), array_combine(array_keys(KNKQ_VIEW_ICONS), array_keys(KNKQ_VIEW_ICONS))));
    return $paths[knkq_menu_path($url)] ?? '';
}

function knkq_menu_icon(string $url): string
{
    $view = knkq_menu_view($url);
    return isset(KNKQ_VIEW_ICONS[$view]) ? knkq_icon(KNKQ_VIEW_ICONS[$view]) : '';
}

function knkq_shell_nav(bool $icons = false): string
{
    $html = '';
    foreach (knkq_menu('main') as $item) {
        $sub = '';
        foreach ($item['kids'] as $kid) {
            $sub .= '<li><a href="' . esc_url($kid['url']) . '"' . ($kid['here'] ? ' aria-current="page"' : '') . '>' . knkq_menu_icon($kid['url']) . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<li' . ($sub ? ' class="knkq-pilot-further"' : '') . '><a class="knkq-pilot-ref' . ($item['here'] ? ' knkq-by-current' : '') . (knkq_menu_view($item['url']) === 'stream' ? ' knkq-by-live' : '') . '" href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>'
            . ($icons ? knkq_menu_icon($item['url']) : '') . '<span>' . esc_html($item['label']) . '</span></a>' . ($sub ? '<ul class="knkq-pilot-small">' . $sub . '</ul>' : '') . '</li>';
    }
    return '<nav class="knkq-pilot" aria-label="Menu chính"><ul>' . $html . '</ul></nav>';
}
