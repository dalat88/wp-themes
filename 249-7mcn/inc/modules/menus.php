<?php
defined('ABSPATH') || exit;

const MCN_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (MCN_SITE['icons'] ?? array());

add_filter('mcn_menu_view', fn ($url, $view) => isset(MCN_VIEW_ICONS[$view]) ? mcn_url($view) : $url, 10, 2);

add_filter('mcn_menu_section', function ($urls) {
    $view = mcn_ctx()['view'];
    if ($view === 'league') {
        return array(mcn_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(mcn_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(MCN_VIEW_ICONS[$view]) ? array(mcn_url($view)) : $urls;
});

function mcn_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => mcn_menu_path(mcn_url($view)), array_combine(array_keys(MCN_VIEW_ICONS), array_keys(MCN_VIEW_ICONS))));
    return $paths[mcn_menu_path($url)] ?? '';
}

function mcn_menu_icon(string $url): string
{
    $view = mcn_menu_view($url);
    return isset(MCN_VIEW_ICONS[$view]) ? mcn_icon(MCN_VIEW_ICONS[$view]) : '';
}

function mcn_shell_nav(bool $icons = false): string
{
    $html = '';
    foreach (mcn_menu('main') as $item) {
        $sub = '';
        foreach ($item['kids'] as $kid) {
            $sub .= '<li><a href="' . esc_url($kid['url']) . '"' . ($kid['here'] ? ' aria-current="page"' : '') . '>' . mcn_menu_icon($kid['url']) . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<li' . ($sub ? ' class="mcn-course-rest"' : '') . '><a class="mcn-course-jump' . ($item['here'] ? ' mcn-by-current' : '') . (mcn_menu_view($item['url']) === 'stream' ? ' mcn-by-live' : '') . '" href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>'
            . ($icons ? mcn_menu_icon($item['url']) : '') . '<span>' . esc_html($item['label']) . '</span></a>' . ($sub ? '<ul class="mcn-course-lower">' . $sub . '</ul>' : '') . '</li>';
    }
    return '<nav class="mcn-course" aria-label="Menu chính"><ul>' . $html . '</ul></nav>';
}
