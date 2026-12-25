<?php
defined('ABSPATH') || exit;

const TLH_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (TLH_SITE['icons'] ?? array());

add_filter('tlh_menu_view', fn ($url, $view) => isset(TLH_VIEW_ICONS[$view]) ? tlh_url($view) : $url, 10, 2);

add_filter('tlh_menu_section', function ($urls) {
    $view = tlh_ctx()['view'];
    if ($view === 'league') {
        return array(tlh_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(tlh_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(TLH_VIEW_ICONS[$view]) ? array(tlh_url($view)) : $urls;
});

function tlh_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => tlh_menu_path(tlh_url($view)), array_combine(array_keys(TLH_VIEW_ICONS), array_keys(TLH_VIEW_ICONS))));
    return $paths[tlh_menu_path($url)] ?? '';
}

function tlh_menu_icon(string $url): string
{
    $view = tlh_menu_view($url);
    return isset(TLH_VIEW_ICONS[$view]) ? tlh_icon(TLH_VIEW_ICONS[$view]) : '';
}

function tlh_shell_nav(bool $icons = false): string
{
    $html = '';
    foreach (tlh_menu('main') as $item) {
        $sub = '';
        foreach ($item['kids'] as $kid) {
            $sub .= '<li><a href="' . esc_url($kid['url']) . '"' . ($kid['here'] ? ' aria-current="page"' : '') . '>' . tlh_menu_icon($kid['url']) . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<li' . ($sub ? ' class="tlh-route-others"' : '') . '><a class="tlh-route-url' . ($item['here'] ? ' tlh-as-current' : '') . (tlh_menu_view($item['url']) === 'stream' ? ' tlh-as-live' : '') . '" href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>'
            . ($icons ? tlh_menu_icon($item['url']) : '') . '<span>' . esc_html($item['label']) . '</span></a>' . ($sub ? '<ul class="tlh-route-minor">' . $sub . '</ul>' : '') . '</li>';
    }
    return '<nav class="tlh-route" aria-label="Menu chính"><ul>' . $html . '</ul></nav>';
}
