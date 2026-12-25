<?php
defined('ABSPATH') || exit;

const GOLI_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (GOLI_SITE['icons'] ?? array());

add_filter('goli_menu_view', fn ($url, $view) => isset(GOLI_VIEW_ICONS[$view]) ? goli_url($view) : $url, 10, 2);

add_filter('goli_menu_section', function ($urls) {
    $view = goli_ctx()['view'];
    if ($view === 'league') {
        return array(goli_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(goli_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(GOLI_VIEW_ICONS[$view]) ? array(goli_url($view)) : $urls;
});

function goli_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => goli_menu_path(goli_url($view)), array_combine(array_keys(GOLI_VIEW_ICONS), array_keys(GOLI_VIEW_ICONS))));
    return $paths[goli_menu_path($url)] ?? '';
}

function goli_menu_icon(string $url): string
{
    $view = goli_menu_view($url);
    return isset(GOLI_VIEW_ICONS[$view]) ? goli_icon(GOLI_VIEW_ICONS[$view]) : '';
}

