<?php
defined('ABSPATH') || exit;

const GOHU_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (GOHU_SITE['icons'] ?? array());

add_filter('gohu_menu_view', fn ($url, $view) => isset(GOHU_VIEW_ICONS[$view]) ? gohu_url($view) : $url, 10, 2);

add_filter('gohu_menu_section', function ($urls) {
    $view = gohu_ctx()['view'];
    if ($view === 'league') {
        return array(gohu_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(gohu_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(GOHU_VIEW_ICONS[$view]) ? array(gohu_url($view)) : $urls;
});

function gohu_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => gohu_menu_path(gohu_url($view)), array_combine(array_keys(GOHU_VIEW_ICONS), array_keys(GOHU_VIEW_ICONS))));
    return $paths[gohu_menu_path($url)] ?? '';
}

function gohu_menu_icon(string $url): string
{
    $view = gohu_menu_view($url);
    return isset(GOHU_VIEW_ICONS[$view]) ? gohu_icon(GOHU_VIEW_ICONS[$view]) : '';
}

