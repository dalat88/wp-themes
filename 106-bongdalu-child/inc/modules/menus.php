<?php
defined('ABSPATH') || exit;

const BDL_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (BDL_SITE['icons'] ?? array());

add_filter('bdl_menu_view', fn ($url, $view) => isset(BDL_VIEW_ICONS[$view]) ? bdl_url($view) : $url, 10, 2);

add_filter('bdl_menu_section', function ($urls) {
    $view = bdl_ctx()['view'];
    if ($view === 'league') {
        return array(bdl_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(bdl_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(BDL_VIEW_ICONS[$view]) ? array(bdl_url($view)) : $urls;
});

function bdl_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => bdl_menu_path(bdl_url($view)), array_combine(array_keys(BDL_VIEW_ICONS), array_keys(BDL_VIEW_ICONS))));
    return $paths[bdl_menu_path($url)] ?? '';
}

function bdl_menu_icon(string $url): string
{
    $view = bdl_menu_view($url);
    return isset(BDL_VIEW_ICONS[$view]) ? bdl_icon(BDL_VIEW_ICONS[$view]) : '';
}

