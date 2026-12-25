<?php
defined('ABSPATH') || exit;

const UTDC_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (UTDC_SITE['icons'] ?? array());

add_filter('utdc_menu_view', fn ($url, $view) => isset(UTDC_VIEW_ICONS[$view]) ? utdc_url($view) : $url, 10, 2);

add_filter('utdc_menu_section', function ($urls) {
    $view = utdc_ctx()['view'];
    if ($view === 'league') {
        return array(utdc_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(utdc_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(UTDC_VIEW_ICONS[$view]) ? array(utdc_url($view)) : $urls;
});

function utdc_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => utdc_menu_path(utdc_url($view)), array_combine(array_keys(UTDC_VIEW_ICONS), array_keys(UTDC_VIEW_ICONS))));
    return $paths[utdc_menu_path($url)] ?? '';
}

function utdc_menu_icon(string $url): string
{
    $view = utdc_menu_view($url);
    return isset(UTDC_VIEW_ICONS[$view]) ? utdc_icon(UTDC_VIEW_ICONS[$view]) : '';
}

function utdc_shell_nav(bool $icons = false): string
{
    $html = '';
    foreach (utdc_menu('main') as $item) {
        $sub = '';
        foreach ($item['kids'] as $kid) {
            $sub .= '<li><a href="' . esc_url($kid['url']) . '"' . ($kid['here'] ? ' aria-current="page"' : '') . '>' . utdc_menu_icon($kid['url']) . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<li' . ($sub ? ' class="utdc-compass-others"' : '') . '><a class="utdc-compass-path' . ($item['here'] ? ' utdc-with-current' : '') . (utdc_menu_view($item['url']) === 'stream' ? ' utdc-with-live' : '') . '" href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>'
            . ($icons ? utdc_menu_icon($item['url']) : '') . '<span>' . esc_html($item['label']) . '</span></a>' . ($sub ? '<ul class="utdc-compass-minor">' . $sub . '</ul>' : '') . '</li>';
    }
    return '<nav class="utdc-compass" aria-label="Menu chính"><ul>' . $html . '</ul></nav>';
}
