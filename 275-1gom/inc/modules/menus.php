<?php
defined('ABSPATH') || exit;

const GOM_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (GOM_SITE['icons'] ?? array());

add_filter('gom_menu_view', fn ($url, $view) => isset(GOM_VIEW_ICONS[$view]) ? gom_url($view) : $url, 10, 2);

add_filter('gom_menu_section', function ($urls) {
    $view = gom_ctx()['view'];
    if ($view === 'league') {
        return array(gom_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(gom_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(GOM_VIEW_ICONS[$view]) ? array(gom_url($view)) : $urls;
});

function gom_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => gom_menu_path(gom_url($view)), array_combine(array_keys(GOM_VIEW_ICONS), array_keys(GOM_VIEW_ICONS))));
    return $paths[gom_menu_path($url)] ?? '';
}

function gom_menu_icon(string $url): string
{
    $view = gom_menu_view($url);
    return isset(GOM_VIEW_ICONS[$view]) ? gom_icon(GOM_VIEW_ICONS[$view]) : '';
}

