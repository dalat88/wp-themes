<?php
defined('ABSPATH') || exit;

const GOXS_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (GOXS_SITE['icons'] ?? array());

add_filter('goxs_menu_view', fn ($url, $view) => isset(GOXS_VIEW_ICONS[$view]) ? goxs_url($view) : $url, 10, 2);

add_filter('goxs_menu_section', function ($urls) {
    $view = goxs_ctx()['view'];
    if ($view === 'league') {
        return array(goxs_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(goxs_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(GOXS_VIEW_ICONS[$view]) ? array(goxs_url($view)) : $urls;
});

function goxs_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => goxs_menu_path(goxs_url($view)), array_combine(array_keys(GOXS_VIEW_ICONS), array_keys(GOXS_VIEW_ICONS))));
    return $paths[goxs_menu_path($url)] ?? '';
}

function goxs_menu_icon(string $url): string
{
    $view = goxs_menu_view($url);
    return isset(GOXS_VIEW_ICONS[$view]) ? goxs_icon(GOXS_VIEW_ICONS[$view]) : '';
}

