<?php
defined('ABSPATH') || exit;

const KZHO_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (KZHO_SITE['icons'] ?? array());

add_filter('kzho_menu_view', fn ($url, $view) => isset(KZHO_VIEW_ICONS[$view]) ? kzho_url($view) : $url, 10, 2);

add_filter('kzho_menu_section', function ($urls) {
    $view = kzho_ctx()['view'];
    if ($view === 'league') {
        return array(kzho_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(kzho_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(KZHO_VIEW_ICONS[$view]) ? array(kzho_url($view)) : $urls;
});

function kzho_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => kzho_menu_path(kzho_url($view)), array_combine(array_keys(KZHO_VIEW_ICONS), array_keys(KZHO_VIEW_ICONS))));
    return $paths[kzho_menu_path($url)] ?? '';
}

function kzho_menu_icon(string $url): string
{
    $view = kzho_menu_view($url);
    return isset(KZHO_VIEW_ICONS[$view]) ? kzho_icon(KZHO_VIEW_ICONS[$view]) : '';
}

function kzho_shell_nav(bool $icons = false): string
{
    $html = '';
    foreach (kzho_menu('main') as $item) {
        $sub = '';
        foreach ($item['kids'] as $kid) {
            $sub .= '<li><a href="' . esc_url($kid['url']) . '"' . ($kid['here'] ? ' aria-current="page"' : '') . '>' . kzho_menu_icon($kid['url']) . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<li' . ($sub ? ' class="kzho-route-further"' : '') . '><a class="kzho-route-path' . ($item['here'] ? ' kzho-by-current' : '') . (kzho_menu_view($item['url']) === 'stream' ? ' kzho-by-live' : '') . '" href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>'
            . ($icons ? kzho_menu_icon($item['url']) : '') . '<span>' . esc_html($item['label']) . '</span></a>' . ($sub ? '<ul class="kzho-route-under">' . $sub . '</ul>' : '') . '</li>';
    }
    return '<nav class="kzho-route" aria-label="Menu chính"><ul>' . $html . '</ul></nav>';
}
