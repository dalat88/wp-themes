<?php
defined('ABSPATH') || exit;

const GOST_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (GOST_SITE['icons'] ?? array());

add_filter('gost_menu_view', fn ($url, $view) => isset(GOST_VIEW_ICONS[$view]) ? gost_url($view) : $url, 10, 2);

add_filter('gost_menu_section', function ($urls) {
    $view = gost_ctx()['view'];
    if ($view === 'league') {
        return array(gost_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(gost_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(GOST_VIEW_ICONS[$view]) ? array(gost_url($view)) : $urls;
});

function gost_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => gost_menu_path(gost_url($view)), array_combine(array_keys(GOST_VIEW_ICONS), array_keys(GOST_VIEW_ICONS))));
    return $paths[gost_menu_path($url)] ?? '';
}

function gost_menu_icon(string $url): string
{
    $view = gost_menu_view($url);
    return isset(GOST_VIEW_ICONS[$view]) ? gost_icon(GOST_VIEW_ICONS[$view]) : '';
}

