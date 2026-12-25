<?php
defined('ABSPATH') || exit;

const NCU_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (NCU_SITE['icons'] ?? array());

add_filter('ncu_menu_view', fn ($url, $view) => isset(NCU_VIEW_ICONS[$view]) ? ncu_url($view) : $url, 10, 2);

add_filter('ncu_menu_section', function ($urls) {
    $view = ncu_ctx()['view'];
    if ($view === 'league') {
        return array(ncu_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(ncu_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(NCU_VIEW_ICONS[$view]) ? array(ncu_url($view)) : $urls;
});

function ncu_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => ncu_menu_path(ncu_url($view)), array_combine(array_keys(NCU_VIEW_ICONS), array_keys(NCU_VIEW_ICONS))));
    return $paths[ncu_menu_path($url)] ?? '';
}

function ncu_menu_icon(string $url): string
{
    $view = ncu_menu_view($url);
    return isset(NCU_VIEW_ICONS[$view]) ? ncu_icon(NCU_VIEW_ICONS[$view]) : '';
}

function ncu_shell_nav(bool $icons = false): string
{
    $html = '';
    foreach (ncu_menu('main') as $item) {
        $sub = '';
        foreach ($item['kids'] as $kid) {
            $sub .= '<li><a href="' . esc_url($kid['url']) . '"' . ($kid['here'] ? ' aria-current="page"' : '') . '>' . ncu_menu_icon($kid['url']) . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<li' . ($sub ? ' class="ncu-route-showall"' : '') . '><a class="ncu-route-hyperlink' . ($item['here'] ? ' ncu-at-current' : '') . (ncu_menu_view($item['url']) === 'stream' ? ' ncu-at-live' : '') . '" href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>'
            . ($icons ? ncu_menu_icon($item['url']) : '') . '<span>' . esc_html($item['label']) . '</span></a>' . ($sub ? '<ul class="ncu-route-small">' . $sub . '</ul>' : '') . '</li>';
    }
    return '<nav class="ncu-route" aria-label="Menu chính"><ul>' . $html . '</ul></nav>';
}
