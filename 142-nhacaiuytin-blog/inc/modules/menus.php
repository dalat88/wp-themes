<?php
defined('ABSPATH') || exit;

const NCB_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (NCB_SITE['icons'] ?? array());

add_filter('ncb_menu_view', fn ($url, $view) => isset(NCB_VIEW_ICONS[$view]) ? ncb_url($view) : $url, 10, 2);

add_filter('ncb_menu_section', function ($urls) {
    $view = ncb_ctx()['view'];
    if ($view === 'league') {
        return array(ncb_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(ncb_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(NCB_VIEW_ICONS[$view]) ? array(ncb_url($view)) : $urls;
});

function ncb_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => ncb_menu_path(ncb_url($view)), array_combine(array_keys(NCB_VIEW_ICONS), array_keys(NCB_VIEW_ICONS))));
    return $paths[ncb_menu_path($url)] ?? '';
}

function ncb_menu_icon(string $url): string
{
    $view = ncb_menu_view($url);
    return isset(NCB_VIEW_ICONS[$view]) ? ncb_icon(NCB_VIEW_ICONS[$view]) : '';
}

function ncb_shell_nav(bool $icons = false): string
{
    $html = '';
    foreach (ncb_menu('main') as $item) {
        $sub = '';
        foreach ($item['kids'] as $kid) {
            $sub .= '<li><a href="' . esc_url($kid['url']) . '"' . ($kid['here'] ? ' aria-current="page"' : '') . '>' . ncb_menu_icon($kid['url']) . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<li' . ($sub ? ' class="ncb-route-others"' : '') . '><a class="ncb-route-hyperlink' . ($item['here'] ? ' ncb-so-current' : '') . (ncb_menu_view($item['url']) === 'stream' ? ' ncb-so-live' : '') . '" href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>'
            . ($icons ? ncb_menu_icon($item['url']) : '') . '<span>' . esc_html($item['label']) . '</span></a>' . ($sub ? '<ul class="ncb-route-under">' . $sub . '</ul>' : '') . '</li>';
    }
    return '<nav class="ncb-route" aria-label="Menu chính"><ul>' . $html . '</ul></nav>';
}
