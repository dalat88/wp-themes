<?php
defined('ABSPATH') || exit;

const KNOU_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (KNOU_SITE['icons'] ?? array());

add_filter('knou_menu_view', fn ($url, $view) => isset(KNOU_VIEW_ICONS[$view]) ? knou_url($view) : $url, 10, 2);

add_filter('knou_menu_section', function ($urls) {
    $view = knou_ctx()['view'];
    if ($view === 'league') {
        return array(knou_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(knou_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(KNOU_VIEW_ICONS[$view]) ? array(knou_url($view)) : $urls;
});

function knou_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => knou_menu_path(knou_url($view)), array_combine(array_keys(KNOU_VIEW_ICONS), array_keys(KNOU_VIEW_ICONS))));
    return $paths[knou_menu_path($url)] ?? '';
}

function knou_menu_icon(string $url): string
{
    $view = knou_menu_view($url);
    return isset(KNOU_VIEW_ICONS[$view]) ? knou_icon(KNOU_VIEW_ICONS[$view]) : '';
}

function knou_shell_nav(bool $icons = false): string
{
    $html = '';
    foreach (knou_menu('main') as $item) {
        $sub = '';
        foreach ($item['kids'] as $kid) {
            $sub .= '<li><a href="' . esc_url($kid['url']) . '"' . ($kid['here'] ? ' aria-current="page"' : '') . '>' . knou_menu_icon($kid['url']) . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<li' . ($sub ? ' class="knou-pilot-others"' : '') . '><a class="knou-pilot-url' . ($item['here'] ? ' knou-at-current' : '') . (knou_menu_view($item['url']) === 'stream' ? ' knou-at-live' : '') . '" href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>'
            . ($icons ? knou_menu_icon($item['url']) : '') . '<span>' . esc_html($item['label']) . '</span></a>' . ($sub ? '<ul class="knou-pilot-second">' . $sub . '</ul>' : '') . '</li>';
    }
    return '<nav class="knou-pilot" aria-label="Menu chính"><ul>' . $html . '</ul></nav>';
}
