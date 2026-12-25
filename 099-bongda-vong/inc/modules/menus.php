<?php
defined('ABSPATH') || exit;

const BZVO_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (BZVO_SITE['icons'] ?? array());

add_filter('bzvo_menu_view', fn ($url, $view) => isset(BZVO_VIEW_ICONS[$view]) ? bzvo_url($view) : $url, 10, 2);

add_filter('bzvo_menu_section', function ($urls) {
    $view = bzvo_ctx()['view'];
    if ($view === 'league') {
        return array(bzvo_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(bzvo_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(BZVO_VIEW_ICONS[$view]) ? array(bzvo_url($view)) : $urls;
});

function bzvo_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => bzvo_menu_path(bzvo_url($view)), array_combine(array_keys(BZVO_VIEW_ICONS), array_keys(BZVO_VIEW_ICONS))));
    return $paths[bzvo_menu_path($url)] ?? '';
}

function bzvo_menu_icon(string $url): string
{
    $view = bzvo_menu_view($url);
    return isset(BZVO_VIEW_ICONS[$view]) ? bzvo_icon(BZVO_VIEW_ICONS[$view]) : '';
}

function bzvo_shell_nav(bool $icons = false): string
{
    $html = '';
    foreach (bzvo_menu('main') as $item) {
        $sub = '';
        foreach ($item['kids'] as $kid) {
            $sub .= '<li><a href="' . esc_url($kid['url']) . '"' . ($kid['here'] ? ' aria-current="page"' : '') . '>' . bzvo_menu_icon($kid['url']) . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<li' . ($sub ? ' class="bzvo-route-expand"' : '') . '><a class="bzvo-route-ref' . ($item['here'] ? ' bzvo-at-current' : '') . (bzvo_menu_view($item['url']) === 'stream' ? ' bzvo-at-live' : '') . '" href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>'
            . ($icons ? bzvo_menu_icon($item['url']) : '') . '<span>' . esc_html($item['label']) . '</span></a>' . ($sub ? '<ul class="bzvo-route-under">' . $sub . '</ul>' : '') . '</li>';
    }
    return '<nav class="bzvo-route" aria-label="Menu chính"><ul>' . $html . '</ul></nav>';
}
