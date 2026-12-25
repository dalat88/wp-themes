<?php
defined('ABSPATH') || exit;

const GOMX_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (GOMX_SITE['icons'] ?? array());

add_filter('gomx_menu_view', fn ($url, $view) => isset(GOMX_VIEW_ICONS[$view]) ? gomx_url($view) : $url, 10, 2);

add_filter('gomx_menu_section', function ($urls) {
    $view = gomx_ctx()['view'];
    if ($view === 'league') {
        return array(gomx_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(gomx_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(GOMX_VIEW_ICONS[$view]) ? array(gomx_url($view)) : $urls;
});

function gomx_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => gomx_menu_path(gomx_url($view)), array_combine(array_keys(GOMX_VIEW_ICONS), array_keys(GOMX_VIEW_ICONS))));
    return $paths[gomx_menu_path($url)] ?? '';
}

function gomx_menu_icon(string $url): string
{
    $view = gomx_menu_view($url);
    return isset(GOMX_VIEW_ICONS[$view]) ? gomx_icon(GOMX_VIEW_ICONS[$view]) : '';
}

