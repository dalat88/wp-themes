<?php
defined('ABSPATH') || exit;

const GOSC_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (GOSC_SITE['icons'] ?? array());

add_filter('gosc_menu_view', fn ($url, $view) => isset(GOSC_VIEW_ICONS[$view]) ? gosc_url($view) : $url, 10, 2);

add_filter('gosc_menu_section', function ($urls) {
    $view = gosc_ctx()['view'];
    if ($view === 'league') {
        return array(gosc_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(gosc_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(GOSC_VIEW_ICONS[$view]) ? array(gosc_url($view)) : $urls;
});

function gosc_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => gosc_menu_path(gosc_url($view)), array_combine(array_keys(GOSC_VIEW_ICONS), array_keys(GOSC_VIEW_ICONS))));
    return $paths[gosc_menu_path($url)] ?? '';
}

function gosc_menu_icon(string $url): string
{
    $view = gosc_menu_view($url);
    return isset(GOSC_VIEW_ICONS[$view]) ? gosc_icon(GOSC_VIEW_ICONS[$view]) : '';
}

