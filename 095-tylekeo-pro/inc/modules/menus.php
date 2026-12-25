<?php
defined('ABSPATH') || exit;

const TLP_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (TLP_SITE['icons'] ?? array());

add_filter('tlp_menu_view', fn ($url, $view) => isset(TLP_VIEW_ICONS[$view]) ? tlp_url($view) : $url, 10, 2);

add_filter('tlp_menu_section', function ($urls) {
    $view = tlp_ctx()['view'];
    if ($view === 'league') {
        return array(tlp_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(tlp_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(TLP_VIEW_ICONS[$view]) ? array(tlp_url($view)) : $urls;
});

function tlp_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => tlp_menu_path(tlp_url($view)), array_combine(array_keys(TLP_VIEW_ICONS), array_keys(TLP_VIEW_ICONS))));
    return $paths[tlp_menu_path($url)] ?? '';
}

function tlp_menu_icon(string $url): string
{
    $view = tlp_menu_view($url);
    return isset(TLP_VIEW_ICONS[$view]) ? tlp_icon(TLP_VIEW_ICONS[$view]) : '';
}

function tlp_shell_nav(bool $icons = false): string
{
    $html = '';
    foreach (tlp_menu('main') as $item) {
        $sub = '';
        foreach ($item['kids'] as $kid) {
            $sub .= '<li><a href="' . esc_url($kid['url']) . '"' . ($kid['here'] ? ' aria-current="page"' : '') . '>' . tlp_menu_icon($kid['url']) . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<li' . ($sub ? ' class="tlp-course-rest"' : '') . '><a class="tlp-course-anchor' . ($item['here'] ? ' tlp-so-current' : '') . (tlp_menu_view($item['url']) === 'stream' ? ' tlp-so-live' : '') . '" href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>'
            . ($icons ? tlp_menu_icon($item['url']) : '') . '<span>' . esc_html($item['label']) . '</span></a>' . ($sub ? '<ul class="tlp-course-small">' . $sub . '</ul>' : '') . '</li>';
    }
    return '<nav class="tlp-course" aria-label="Menu chính"><ul>' . $html . '</ul></nav>';
}
