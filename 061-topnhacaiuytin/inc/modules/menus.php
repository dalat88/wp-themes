<?php
defined('ABSPATH') || exit;

const TNU_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (TNU_SITE['icons'] ?? array());

add_filter('tnu_menu_view', fn ($url, $view) => isset(TNU_VIEW_ICONS[$view]) ? tnu_url($view) : $url, 10, 2);

add_filter('tnu_menu_section', function ($urls) {
    $view = tnu_ctx()['view'];
    if ($view === 'league') {
        return array(tnu_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(tnu_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(TNU_VIEW_ICONS[$view]) ? array(tnu_url($view)) : $urls;
});

function tnu_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => tnu_menu_path(tnu_url($view)), array_combine(array_keys(TNU_VIEW_ICONS), array_keys(TNU_VIEW_ICONS))));
    return $paths[tnu_menu_path($url)] ?? '';
}

function tnu_menu_icon(string $url): string
{
    $view = tnu_menu_view($url);
    return isset(TNU_VIEW_ICONS[$view]) ? tnu_icon(TNU_VIEW_ICONS[$view]) : '';
}

function tnu_shell_nav(bool $icons = false): string
{
    $html = '';
    foreach (tnu_menu('main') as $item) {
        $sub = '';
        foreach ($item['kids'] as $kid) {
            $sub .= '<li><a href="' . esc_url($kid['url']) . '"' . ($kid['here'] ? ' aria-current="page"' : '') . '>' . tnu_menu_icon($kid['url']) . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<li' . ($sub ? ' class="tnu-route-showall"' : '') . '><a class="tnu-route-hyperlink' . ($item['here'] ? ' tnu-as-current' : '') . (tnu_menu_view($item['url']) === 'stream' ? ' tnu-as-live' : '') . '" href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>'
            . ($icons ? tnu_menu_icon($item['url']) : '') . '<span>' . esc_html($item['label']) . '</span></a>' . ($sub ? '<ul class="tnu-route-small">' . $sub . '</ul>' : '') . '</li>';
    }
    return '<nav class="tnu-route" aria-label="Menu chính"><ul>' . $html . '</ul></nav>';
}
