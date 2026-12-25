<?php
defined('ABSPATH') || exit;

const BZSA_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (BZSA_SITE['icons'] ?? array());

add_filter('bzsa_menu_view', fn ($url, $view) => isset(BZSA_VIEW_ICONS[$view]) ? bzsa_url($view) : $url, 10, 2);

add_filter('bzsa_menu_section', function ($urls) {
    $view = bzsa_ctx()['view'];
    if ($view === 'league') {
        return array(bzsa_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(bzsa_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(BZSA_VIEW_ICONS[$view]) ? array(bzsa_url($view)) : $urls;
});

function bzsa_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => bzsa_menu_path(bzsa_url($view)), array_combine(array_keys(BZSA_VIEW_ICONS), array_keys(BZSA_VIEW_ICONS))));
    return $paths[bzsa_menu_path($url)] ?? '';
}

function bzsa_menu_icon(string $url): string
{
    $view = bzsa_menu_view($url);
    return isset(BZSA_VIEW_ICONS[$view]) ? bzsa_icon(BZSA_VIEW_ICONS[$view]) : '';
}

function bzsa_shell_nav(bool $icons = false): string
{
    $html = '';
    foreach (bzsa_menu('main') as $item) {
        $sub = '';
        foreach ($item['kids'] as $kid) {
            $sub .= '<li><a href="' . esc_url($kid['url']) . '"' . ($kid['here'] ? ' aria-current="page"' : '') . '>' . bzsa_menu_icon($kid['url']) . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<li' . ($sub ? ' class="bzsa-pilot-rest"' : '') . '><a class="bzsa-pilot-ref' . ($item['here'] ? ' bzsa-st-current' : '') . (bzsa_menu_view($item['url']) === 'stream' ? ' bzsa-st-live' : '') . '" href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>'
            . ($icons ? bzsa_menu_icon($item['url']) : '') . '<span>' . esc_html($item['label']) . '</span></a>' . ($sub ? '<ul class="bzsa-pilot-under">' . $sub . '</ul>' : '') . '</li>';
    }
    return '<nav class="bzsa-pilot" aria-label="Menu chính"><ul>' . $html . '</ul></nav>';
}
