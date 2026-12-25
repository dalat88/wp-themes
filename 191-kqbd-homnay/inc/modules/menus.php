<?php
defined('ABSPATH') || exit;

const KZHN_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (KZHN_SITE['icons'] ?? array());

add_filter('kzhn_menu_view', fn ($url, $view) => isset(KZHN_VIEW_ICONS[$view]) ? kzhn_url($view) : $url, 10, 2);

add_filter('kzhn_menu_section', function ($urls) {
    $view = kzhn_ctx()['view'];
    if ($view === 'league') {
        return array(kzhn_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(kzhn_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(KZHN_VIEW_ICONS[$view]) ? array(kzhn_url($view)) : $urls;
});

function kzhn_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => kzhn_menu_path(kzhn_url($view)), array_combine(array_keys(KZHN_VIEW_ICONS), array_keys(KZHN_VIEW_ICONS))));
    return $paths[kzhn_menu_path($url)] ?? '';
}

function kzhn_menu_icon(string $url): string
{
    $view = kzhn_menu_view($url);
    return isset(KZHN_VIEW_ICONS[$view]) ? kzhn_icon(KZHN_VIEW_ICONS[$view]) : '';
}

function kzhn_shell_nav(bool $icons = false): string
{
    $html = '';
    foreach (kzhn_menu('main') as $item) {
        $sub = '';
        foreach ($item['kids'] as $kid) {
            $sub .= '<li><a href="' . esc_url($kid['url']) . '"' . ($kid['here'] ? ' aria-current="page"' : '') . '>' . kzhn_menu_icon($kid['url']) . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<li' . ($sub ? ' class="kzhn-pilot-others"' : '') . '><a class="kzhn-pilot-path' . ($item['here'] ? ' kzhn-at-current' : '') . (kzhn_menu_view($item['url']) === 'stream' ? ' kzhn-at-live' : '') . '" href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>'
            . ($icons ? kzhn_menu_icon($item['url']) : '') . '<span>' . esc_html($item['label']) . '</span></a>' . ($sub ? '<ul class="kzhn-pilot-small">' . $sub . '</ul>' : '') . '</li>';
    }
    return '<nav class="kzhn-pilot" aria-label="Menu chính"><ul>' . $html . '</ul></nav>';
}
