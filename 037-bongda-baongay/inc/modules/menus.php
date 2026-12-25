<?php
defined('ABSPATH') || exit;

const BZBA_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (BZBA_SITE['icons'] ?? array());

add_filter('bzba_menu_view', fn ($url, $view) => isset(BZBA_VIEW_ICONS[$view]) ? bzba_url($view) : $url, 10, 2);

add_filter('bzba_menu_section', function ($urls) {
    $view = bzba_ctx()['view'];
    if ($view === 'league') {
        return array(bzba_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(bzba_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(BZBA_VIEW_ICONS[$view]) ? array(bzba_url($view)) : $urls;
});

function bzba_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => bzba_menu_path(bzba_url($view)), array_combine(array_keys(BZBA_VIEW_ICONS), array_keys(BZBA_VIEW_ICONS))));
    return $paths[bzba_menu_path($url)] ?? '';
}

function bzba_menu_icon(string $url): string
{
    $view = bzba_menu_view($url);
    return isset(BZBA_VIEW_ICONS[$view]) ? bzba_icon(BZBA_VIEW_ICONS[$view]) : '';
}

function bzba_shell_nav(bool $icons = false): string
{
    $html = '';
    foreach (bzba_menu('main') as $item) {
        $sub = '';
        foreach ($item['kids'] as $kid) {
            $sub .= '<li><a href="' . esc_url($kid['url']) . '"' . ($kid['here'] ? ' aria-current="page"' : '') . '>' . bzba_menu_icon($kid['url']) . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<li' . ($sub ? ' class="bzba-route-showall"' : '') . '><a class="bzba-route-hyperlink' . ($item['here'] ? ' bzba-so-current' : '') . (bzba_menu_view($item['url']) === 'stream' ? ' bzba-so-live' : '') . '" href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>'
            . ($icons ? bzba_menu_icon($item['url']) : '') . '<span>' . esc_html($item['label']) . '</span></a>' . ($sub ? '<ul class="bzba-route-below">' . $sub . '</ul>' : '') . '</li>';
    }
    return '<nav class="bzba-route" aria-label="Menu chính"><ul>' . $html . '</ul></nav>';
}
