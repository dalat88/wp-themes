<?php
defined('ABSPATH') || exit;

const GOTV_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (GOTV_SITE['icons'] ?? array());

add_filter('gotv_menu_view', fn ($url, $view) => isset(GOTV_VIEW_ICONS[$view]) ? gotv_url($view) : $url, 10, 2);

add_filter('gotv_menu_section', function ($urls) {
    $view = gotv_ctx()['view'];
    if ($view === 'league') {
        return array(gotv_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(gotv_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(GOTV_VIEW_ICONS[$view]) ? array(gotv_url($view)) : $urls;
});

function gotv_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => gotv_menu_path(gotv_url($view)), array_combine(array_keys(GOTV_VIEW_ICONS), array_keys(GOTV_VIEW_ICONS))));
    return $paths[gotv_menu_path($url)] ?? '';
}

function gotv_menu_icon(string $url): string
{
    $view = gotv_menu_view($url);
    return isset(GOTV_VIEW_ICONS[$view]) ? gotv_icon(GOTV_VIEW_ICONS[$view]) : '';
}

