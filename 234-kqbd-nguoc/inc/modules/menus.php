<?php
defined('ABSPATH') || exit;

const KZNG_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (KZNG_SITE['icons'] ?? array());

add_filter('kzng_menu_view', fn ($url, $view) => isset(KZNG_VIEW_ICONS[$view]) ? kzng_url($view) : $url, 10, 2);

add_filter('kzng_menu_section', function ($urls) {
    $view = kzng_ctx()['view'];
    if ($view === 'league') {
        return array(kzng_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(kzng_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(KZNG_VIEW_ICONS[$view]) ? array(kzng_url($view)) : $urls;
});

function kzng_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => kzng_menu_path(kzng_url($view)), array_combine(array_keys(KZNG_VIEW_ICONS), array_keys(KZNG_VIEW_ICONS))));
    return $paths[kzng_menu_path($url)] ?? '';
}

function kzng_menu_icon(string $url): string
{
    $view = kzng_menu_view($url);
    return isset(KZNG_VIEW_ICONS[$view]) ? kzng_icon(KZNG_VIEW_ICONS[$view]) : '';
}

function kzng_shell_nav(bool $icons = false): string
{
    $html = '';
    foreach (kzng_menu('main') as $item) {
        $sub = '';
        foreach ($item['kids'] as $kid) {
            $sub .= '<li><a href="' . esc_url($kid['url']) . '"' . ($kid['here'] ? ' aria-current="page"' : '') . '>' . kzng_menu_icon($kid['url']) . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<li' . ($sub ? ' class="kzng-route-others"' : '') . '><a class="kzng-route-path' . ($item['here'] ? ' kzng-be-current' : '') . (kzng_menu_view($item['url']) === 'stream' ? ' kzng-be-live' : '') . '" href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>'
            . ($icons ? kzng_menu_icon($item['url']) : '') . '<span>' . esc_html($item['label']) . '</span></a>' . ($sub ? '<ul class="kzng-route-lower">' . $sub . '</ul>' : '') . '</li>';
    }
    return '<nav class="kzng-route" aria-label="Menu chính"><ul>' . $html . '</ul></nav>';
}
