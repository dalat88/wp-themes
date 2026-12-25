<?php
defined('ABSPATH') || exit;

const NCP_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (NCP_SITE['icons'] ?? array());

add_filter('ncp_menu_view', fn ($url, $view) => isset(NCP_VIEW_ICONS[$view]) ? ncp_url($view) : $url, 10, 2);

add_filter('ncp_menu_section', function ($urls) {
    $view = ncp_ctx()['view'];
    if ($view === 'league') {
        return array(ncp_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(ncp_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(NCP_VIEW_ICONS[$view]) ? array(ncp_url($view)) : $urls;
});

function ncp_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => ncp_menu_path(ncp_url($view)), array_combine(array_keys(NCP_VIEW_ICONS), array_keys(NCP_VIEW_ICONS))));
    return $paths[ncp_menu_path($url)] ?? '';
}

function ncp_menu_icon(string $url): string
{
    $view = ncp_menu_view($url);
    return isset(NCP_VIEW_ICONS[$view]) ? ncp_icon(NCP_VIEW_ICONS[$view]) : '';
}

