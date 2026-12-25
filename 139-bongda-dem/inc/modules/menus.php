<?php
defined('ABSPATH') || exit;

const BZDE_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (BZDE_SITE['icons'] ?? array());

add_filter('bzde_menu_view', fn ($url, $view) => isset(BZDE_VIEW_ICONS[$view]) ? bzde_url($view) : $url, 10, 2);

add_filter('bzde_menu_section', function ($urls) {
    $view = bzde_ctx()['view'];
    if ($view === 'league') {
        return array(bzde_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(bzde_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(BZDE_VIEW_ICONS[$view]) ? array(bzde_url($view)) : $urls;
});

function bzde_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => bzde_menu_path(bzde_url($view)), array_combine(array_keys(BZDE_VIEW_ICONS), array_keys(BZDE_VIEW_ICONS))));
    return $paths[bzde_menu_path($url)] ?? '';
}

function bzde_menu_icon(string $url): string
{
    $view = bzde_menu_view($url);
    return isset(BZDE_VIEW_ICONS[$view]) ? bzde_icon(BZDE_VIEW_ICONS[$view]) : '';
}

function bzde_shell_nav(bool $icons = false): string
{
    $html = '';
    foreach (bzde_menu('main') as $item) {
        $sub = '';
        foreach ($item['kids'] as $kid) {
            $sub .= '<li><a href="' . esc_url($kid['url']) . '"' . ($kid['here'] ? ' aria-current="page"' : '') . '>' . bzde_menu_icon($kid['url']) . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<li' . ($sub ? ' class="bzde-route-further"' : '') . '><a class="bzde-route-url' . ($item['here'] ? ' bzde-so-current' : '') . (bzde_menu_view($item['url']) === 'stream' ? ' bzde-so-live' : '') . '" href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>'
            . ($icons ? bzde_menu_icon($item['url']) : '') . '<span>' . esc_html($item['label']) . '</span></a>' . ($sub ? '<ul class="bzde-route-lower">' . $sub . '</ul>' : '') . '</li>';
    }
    return '<nav class="bzde-route" aria-label="Menu chính"><ul>' . $html . '</ul></nav>';
}
