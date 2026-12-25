<?php
defined('ABSPATH') || exit;

const TLK_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (TLK_SITE['icons'] ?? array());

add_filter('tlk_menu_view', fn ($url, $view) => isset(TLK_VIEW_ICONS[$view]) ? tlk_url($view) : $url, 10, 2);

add_filter('tlk_menu_section', function ($urls) {
    $view = tlk_ctx()['view'];
    if ($view === 'league') {
        return array(tlk_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(tlk_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(TLK_VIEW_ICONS[$view]) ? array(tlk_url($view)) : $urls;
});

function tlk_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => tlk_menu_path(tlk_url($view)), array_combine(array_keys(TLK_VIEW_ICONS), array_keys(TLK_VIEW_ICONS))));
    return $paths[tlk_menu_path($url)] ?? '';
}

function tlk_menu_icon(string $url): string
{
    $view = tlk_menu_view($url);
    return isset(TLK_VIEW_ICONS[$view]) ? tlk_icon(TLK_VIEW_ICONS[$view]) : '';
}

function tlk_shell_nav(bool $icons = false): string
{
    $html = '';
    foreach (tlk_menu('main') as $item) {
        $sub = '';
        foreach ($item['kids'] as $kid) {
            $sub .= '<li><a href="' . esc_url($kid['url']) . '"' . ($kid['here'] ? ' aria-current="page"' : '') . '>' . tlk_menu_icon($kid['url']) . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<li' . ($sub ? ' class="tlk-route-others"' : '') . '><a class="tlk-route-ref' . ($item['here'] ? ' tlk-be-current' : '') . (tlk_menu_view($item['url']) === 'stream' ? ' tlk-be-live' : '') . '" href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>'
            . ($icons ? tlk_menu_icon($item['url']) : '') . '<span>' . esc_html($item['label']) . '</span></a>' . ($sub ? '<ul class="tlk-route-second">' . $sub . '</ul>' : '') . '</li>';
    }
    return '<nav class="tlk-route" aria-label="Menu chính"><ul>' . $html . '</ul></nav>';
}
