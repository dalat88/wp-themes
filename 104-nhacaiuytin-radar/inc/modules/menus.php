<?php
defined('ABSPATH') || exit;

const UTRA_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (UTRA_SITE['icons'] ?? array());

add_filter('utra_menu_view', fn ($url, $view) => isset(UTRA_VIEW_ICONS[$view]) ? utra_url($view) : $url, 10, 2);

add_filter('utra_menu_section', function ($urls) {
    $view = utra_ctx()['view'];
    if ($view === 'league') {
        return array(utra_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(utra_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(UTRA_VIEW_ICONS[$view]) ? array(utra_url($view)) : $urls;
});

function utra_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => utra_menu_path(utra_url($view)), array_combine(array_keys(UTRA_VIEW_ICONS), array_keys(UTRA_VIEW_ICONS))));
    return $paths[utra_menu_path($url)] ?? '';
}

function utra_menu_icon(string $url): string
{
    $view = utra_menu_view($url);
    return isset(UTRA_VIEW_ICONS[$view]) ? utra_icon(UTRA_VIEW_ICONS[$view]) : '';
}

function utra_shell_nav(bool $icons = false): string
{
    $html = '';
    foreach (utra_menu('main') as $item) {
        $sub = '';
        foreach ($item['kids'] as $kid) {
            $sub .= '<li><a href="' . esc_url($kid['url']) . '"' . ($kid['here'] ? ' aria-current="page"' : '') . '>' . utra_menu_icon($kid['url']) . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<li' . ($sub ? ' class="utra-pilot-others"' : '') . '><a class="utra-pilot-hyperlink' . ($item['here'] ? ' utra-when-current' : '') . (utra_menu_view($item['url']) === 'stream' ? ' utra-when-live' : '') . '" href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>'
            . ($icons ? utra_menu_icon($item['url']) : '') . '<span>' . esc_html($item['label']) . '</span></a>' . ($sub ? '<ul class="utra-pilot-small">' . $sub . '</ul>' : '') . '</li>';
    }
    return '<nav class="utra-pilot" aria-label="Menu chính"><ul>' . $html . '</ul></nav>';
}
