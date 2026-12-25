<?php
defined('ABSPATH') || exit;

const SKGD_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (SKGD_SITE['icons'] ?? array());

add_filter('skgd_menu_view', fn ($url, $view) => isset(SKGD_VIEW_ICONS[$view]) ? skgd_url($view) : $url, 10, 2);

add_filter('skgd_menu_section', function ($urls) {
    $view = skgd_ctx()['view'];
    if ($view === 'league') {
        return array(skgd_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(skgd_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(SKGD_VIEW_ICONS[$view]) ? array(skgd_url($view)) : $urls;
});

function skgd_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => skgd_menu_path(skgd_url($view)), array_combine(array_keys(SKGD_VIEW_ICONS), array_keys(SKGD_VIEW_ICONS))));
    return $paths[skgd_menu_path($url)] ?? '';
}

function skgd_menu_icon(string $url): string
{
    $view = skgd_menu_view($url);
    return isset(SKGD_VIEW_ICONS[$view]) ? skgd_icon(SKGD_VIEW_ICONS[$view]) : '';
}

function skgd_shell_nav(bool $icons = false): string
{
    $html = '';
    foreach (skgd_menu('main') as $item) {
        $sub = '';
        foreach ($item['kids'] as $kid) {
            $sub .= '<li><a href="' . esc_url($kid['url']) . '"' . ($kid['here'] ? ' aria-current="page"' : '') . '>' . skgd_menu_icon($kid['url']) . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<li' . ($sub ? ' class="skgd-course-further"' : '') . '><a class="skgd-course-ref' . ($item['here'] ? ' skgd-as-current' : '') . (skgd_menu_view($item['url']) === 'stream' ? ' skgd-as-live' : '') . '" href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>'
            . ($icons ? skgd_menu_icon($item['url']) : '') . '<span>' . esc_html($item['label']) . '</span></a>' . ($sub ? '<ul class="skgd-course-below">' . $sub . '</ul>' : '') . '</li>';
    }
    return '<nav class="skgd-course" aria-label="Menu chính"><ul>' . $html . '</ul></nav>';
}
