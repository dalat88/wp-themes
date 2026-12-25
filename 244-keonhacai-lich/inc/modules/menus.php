<?php
defined('ABSPATH') || exit;

const KNLI_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (KNLI_SITE['icons'] ?? array());

add_filter('knli_menu_view', fn ($url, $view) => isset(KNLI_VIEW_ICONS[$view]) ? knli_url($view) : $url, 10, 2);

add_filter('knli_menu_section', function ($urls) {
    $view = knli_ctx()['view'];
    if ($view === 'league') {
        return array(knli_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(knli_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(KNLI_VIEW_ICONS[$view]) ? array(knli_url($view)) : $urls;
});

function knli_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => knli_menu_path(knli_url($view)), array_combine(array_keys(KNLI_VIEW_ICONS), array_keys(KNLI_VIEW_ICONS))));
    return $paths[knli_menu_path($url)] ?? '';
}

function knli_menu_icon(string $url): string
{
    $view = knli_menu_view($url);
    return isset(KNLI_VIEW_ICONS[$view]) ? knli_icon(KNLI_VIEW_ICONS[$view]) : '';
}

function knli_shell_nav(bool $icons = false): string
{
    $html = '';
    foreach (knli_menu('main') as $item) {
        $sub = '';
        foreach ($item['kids'] as $kid) {
            $sub .= '<li><a href="' . esc_url($kid['url']) . '"' . ($kid['here'] ? ' aria-current="page"' : '') . '>' . knli_menu_icon($kid['url']) . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<li' . ($sub ? ' class="knli-pilot-others"' : '') . '><a class="knli-pilot-ref' . ($item['here'] ? ' knli-be-current' : '') . (knli_menu_view($item['url']) === 'stream' ? ' knli-be-live' : '') . '" href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>'
            . ($icons ? knli_menu_icon($item['url']) : '') . '<span>' . esc_html($item['label']) . '</span></a>' . ($sub ? '<ul class="knli-pilot-second">' . $sub . '</ul>' : '') . '</li>';
    }
    return '<nav class="knli-pilot" aria-label="Menu chính"><ul>' . $html . '</ul></nav>';
}
