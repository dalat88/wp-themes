<?php
defined('ABSPATH') || exit;

const GOKQ_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (GOKQ_SITE['icons'] ?? array());

add_filter('gokq_menu_view', fn ($url, $view) => isset(GOKQ_VIEW_ICONS[$view]) ? gokq_url($view) : $url, 10, 2);

add_filter('gokq_menu_section', function ($urls) {
    $view = gokq_ctx()['view'];
    if ($view === 'league') {
        return array(gokq_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(gokq_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(GOKQ_VIEW_ICONS[$view]) ? array(gokq_url($view)) : $urls;
});

function gokq_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => gokq_menu_path(gokq_url($view)), array_combine(array_keys(GOKQ_VIEW_ICONS), array_keys(GOKQ_VIEW_ICONS))));
    return $paths[gokq_menu_path($url)] ?? '';
}

function gokq_menu_icon(string $url): string
{
    $view = gokq_menu_view($url);
    return isset(GOKQ_VIEW_ICONS[$view]) ? gokq_icon(GOKQ_VIEW_ICONS[$view]) : '';
}

