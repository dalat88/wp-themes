<?php
defined('ABSPATH') || exit;

const SKRA_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (SKRA_SITE['icons'] ?? array());

add_filter('skra_menu_view', fn ($url, $view) => isset(SKRA_VIEW_ICONS[$view]) ? skra_url($view) : $url, 10, 2);

add_filter('skra_menu_section', function ($urls) {
    $view = skra_ctx()['view'];
    if ($view === 'league') {
        return array(skra_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(skra_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(SKRA_VIEW_ICONS[$view]) ? array(skra_url($view)) : $urls;
});

function skra_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => skra_menu_path(skra_url($view)), array_combine(array_keys(SKRA_VIEW_ICONS), array_keys(SKRA_VIEW_ICONS))));
    return $paths[skra_menu_path($url)] ?? '';
}

function skra_menu_icon(string $url): string
{
    $view = skra_menu_view($url);
    return isset(SKRA_VIEW_ICONS[$view]) ? skra_icon(SKRA_VIEW_ICONS[$view]) : '';
}

function skra_shell_nav(bool $icons = false): string
{
    $html = '';
    foreach (skra_menu('main') as $item) {
        $sub = '';
        foreach ($item['kids'] as $kid) {
            $sub .= '<li><a href="' . esc_url($kid['url']) . '"' . ($kid['here'] ? ' aria-current="page"' : '') . '>' . skra_menu_icon($kid['url']) . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<li' . ($sub ? ' class="skra-compass-further"' : '') . '><a class="skra-compass-jump' . ($item['here'] ? ' skra-has-current' : '') . (skra_menu_view($item['url']) === 'stream' ? ' skra-has-live' : '') . '" href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>'
            . ($icons ? skra_menu_icon($item['url']) : '') . '<span>' . esc_html($item['label']) . '</span></a>' . ($sub ? '<ul class="skra-compass-under">' . $sub . '</ul>' : '') . '</li>';
    }
    return '<nav class="skra-compass" aria-label="Menu chính"><ul>' . $html . '</ul></nav>';
}
