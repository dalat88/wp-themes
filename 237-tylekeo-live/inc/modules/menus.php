<?php
defined('ABSPATH') || exit;

const TLL_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (TLL_SITE['icons'] ?? array());

add_filter('tll_menu_view', fn ($url, $view) => isset(TLL_VIEW_ICONS[$view]) ? tll_url($view) : $url, 10, 2);

add_filter('tll_menu_section', function ($urls) {
    $view = tll_ctx()['view'];
    if ($view === 'league') {
        return array(tll_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(tll_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(TLL_VIEW_ICONS[$view]) ? array(tll_url($view)) : $urls;
});

function tll_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => tll_menu_path(tll_url($view)), array_combine(array_keys(TLL_VIEW_ICONS), array_keys(TLL_VIEW_ICONS))));
    return $paths[tll_menu_path($url)] ?? '';
}

function tll_menu_icon(string $url): string
{
    $view = tll_menu_view($url);
    return isset(TLL_VIEW_ICONS[$view]) ? tll_icon(TLL_VIEW_ICONS[$view]) : '';
}

function tll_shell_nav(bool $icons = false): string
{
    $html = '';
    foreach (tll_menu('main') as $item) {
        $sub = '';
        foreach ($item['kids'] as $kid) {
            $sub .= '<li><a href="' . esc_url($kid['url']) . '"' . ($kid['here'] ? ' aria-current="page"' : '') . '>' . tll_menu_icon($kid['url']) . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<li' . ($sub ? ' class="tll-route-rest"' : '') . '><a class="tll-route-anchor' . ($item['here'] ? ' tll-as-current' : '') . (tll_menu_view($item['url']) === 'stream' ? ' tll-as-live' : '') . '" href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>'
            . ($icons ? tll_menu_icon($item['url']) : '') . '<span>' . esc_html($item['label']) . '</span></a>' . ($sub ? '<ul class="tll-route-small">' . $sub . '</ul>' : '') . '</li>';
    }
    return '<nav class="tll-route" aria-label="Menu chính"><ul>' . $html . '</ul></nav>';
}
