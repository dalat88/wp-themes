<?php
defined('ABSPATH') || exit;

const GOCU_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (GOCU_SITE['icons'] ?? array());

add_filter('gocu_menu_view', fn ($url, $view) => isset(GOCU_VIEW_ICONS[$view]) ? gocu_url($view) : $url, 10, 2);

add_filter('gocu_menu_section', function ($urls) {
    $view = gocu_ctx()['view'];
    if ($view === 'league') {
        return array(gocu_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(gocu_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(GOCU_VIEW_ICONS[$view]) ? array(gocu_url($view)) : $urls;
});

function gocu_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => gocu_menu_path(gocu_url($view)), array_combine(array_keys(GOCU_VIEW_ICONS), array_keys(GOCU_VIEW_ICONS))));
    return $paths[gocu_menu_path($url)] ?? '';
}

function gocu_menu_icon(string $url): string
{
    $view = gocu_menu_view($url);
    return isset(GOCU_VIEW_ICONS[$view]) ? gocu_icon(GOCU_VIEW_ICONS[$view]) : '';
}

