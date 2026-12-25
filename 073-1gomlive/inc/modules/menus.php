<?php
defined('ABSPATH') || exit;

const GML_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (GML_SITE['icons'] ?? array());

add_filter('gml_menu_view', fn ($url, $view) => isset(GML_VIEW_ICONS[$view]) ? gml_url($view) : $url, 10, 2);

add_filter('gml_menu_section', function ($urls) {
    $view = gml_ctx()['view'];
    if ($view === 'league') {
        return array(gml_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(gml_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(GML_VIEW_ICONS[$view]) ? array(gml_url($view)) : $urls;
});

function gml_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => gml_menu_path(gml_url($view)), array_combine(array_keys(GML_VIEW_ICONS), array_keys(GML_VIEW_ICONS))));
    return $paths[gml_menu_path($url)] ?? '';
}

function gml_menu_icon(string $url): string
{
    $view = gml_menu_view($url);
    return isset(GML_VIEW_ICONS[$view]) ? gml_icon(GML_VIEW_ICONS[$view]) : '';
}

