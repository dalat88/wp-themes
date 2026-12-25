<?php
defined('ABSPATH') || exit;

const BZQG_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (BZQG_SITE['icons'] ?? array());

add_filter('bzqg_menu_view', fn ($url, $view) => isset(BZQG_VIEW_ICONS[$view]) ? bzqg_url($view) : $url, 10, 2);

add_filter('bzqg_menu_section', function ($urls) {
    $view = bzqg_ctx()['view'];
    if ($view === 'league') {
        return array(bzqg_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(bzqg_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(BZQG_VIEW_ICONS[$view]) ? array(bzqg_url($view)) : $urls;
});

function bzqg_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => bzqg_menu_path(bzqg_url($view)), array_combine(array_keys(BZQG_VIEW_ICONS), array_keys(BZQG_VIEW_ICONS))));
    return $paths[bzqg_menu_path($url)] ?? '';
}

function bzqg_menu_icon(string $url): string
{
    $view = bzqg_menu_view($url);
    return isset(BZQG_VIEW_ICONS[$view]) ? bzqg_icon(BZQG_VIEW_ICONS[$view]) : '';
}

function bzqg_shell_nav(bool $icons = false): string
{
    $html = '';
    foreach (bzqg_menu('main') as $item) {
        $sub = '';
        foreach ($item['kids'] as $kid) {
            $sub .= '<li><a href="' . esc_url($kid['url']) . '"' . ($kid['here'] ? ' aria-current="page"' : '') . '>' . bzqg_menu_icon($kid['url']) . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<li' . ($sub ? ' class="bzqg-compass-rest"' : '') . '><a class="bzqg-compass-anchor' . ($item['here'] ? ' bzqg-has-current' : '') . (bzqg_menu_view($item['url']) === 'stream' ? ' bzqg-has-live' : '') . '" href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>'
            . ($icons ? bzqg_menu_icon($item['url']) : '') . '<span>' . esc_html($item['label']) . '</span></a>' . ($sub ? '<ul class="bzqg-compass-under">' . $sub . '</ul>' : '') . '</li>';
    }
    return '<nav class="bzqg-compass" aria-label="Menu chính"><ul>' . $html . '</ul></nav>';
}
