<?php
defined('ABSPATH') || exit;

const LDE_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (LDE_SITE['icons'] ?? array());

add_filter('lde_menu_view', fn ($url, $view) => isset(LDE_VIEW_ICONS[$view]) ? lde_url($view) : $url, 10, 2);

add_filter('lde_menu_section', function ($urls) {
    $view = lde_ctx()['view'];
    if ($view === 'league') {
        return array(lde_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(lde_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(LDE_VIEW_ICONS[$view]) ? array(lde_url($view)) : $urls;
});

function lde_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => lde_menu_path(lde_url($view)), array_combine(array_keys(LDE_VIEW_ICONS), array_keys(LDE_VIEW_ICONS))));
    return $paths[lde_menu_path($url)] ?? '';
}

function lde_menu_icon(string $url): string
{
    $view = lde_menu_view($url);
    return isset(LDE_VIEW_ICONS[$view]) ? lde_icon(LDE_VIEW_ICONS[$view]) : '';
}

function lde_shell_nav(bool $icons = false): string
{
    $html = '';
    foreach (lde_menu('main') as $item) {
        $sub = '';
        foreach ($item['kids'] as $kid) {
            $sub .= '<li><a href="' . esc_url($kid['url']) . '"' . ($kid['here'] ? ' aria-current="page"' : '') . '>' . lde_menu_icon($kid['url']) . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<li' . ($sub ? ' class="lde-course-rest"' : '') . '><a class="lde-course-anchor' . ($item['here'] ? ' lde-at-current' : '') . (lde_menu_view($item['url']) === 'stream' ? ' lde-at-live' : '') . '" href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>'
            . ($icons ? lde_menu_icon($item['url']) : '') . '<span>' . esc_html($item['label']) . '</span></a>' . ($sub ? '<ul class="lde-course-below">' . $sub . '</ul>' : '') . '</li>';
    }
    return '<nav class="lde-course" aria-label="Menu chính"><ul>' . $html . '</ul></nav>';
}
