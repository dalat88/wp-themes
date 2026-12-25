<?php
defined('ABSPATH') || exit;

const CCP_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (CCP_SITE['icons'] ?? array());

add_filter('ccp_menu_view', fn ($url, $view) => isset(CCP_VIEW_ICONS[$view]) ? ccp_url($view) : $url, 10, 2);

add_filter('ccp_menu_section', function ($urls) {
    $view = ccp_ctx()['view'];
    if ($view === 'league') {
        return array(ccp_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(ccp_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(CCP_VIEW_ICONS[$view]) ? array(ccp_url($view)) : $urls;
});

function ccp_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => ccp_menu_path(ccp_url($view)), array_combine(array_keys(CCP_VIEW_ICONS), array_keys(CCP_VIEW_ICONS))));
    return $paths[ccp_menu_path($url)] ?? '';
}

function ccp_menu_icon(string $url): string
{
    $view = ccp_menu_view($url);
    return isset(CCP_VIEW_ICONS[$view]) ? ccp_icon(CCP_VIEW_ICONS[$view]) : '';
}

function ccp_shell_nav(bool $icons = false): string
{
    $html = '';
    foreach (ccp_menu('main') as $item) {
        $sub = '';
        foreach ($item['kids'] as $kid) {
            $sub .= '<li><a href="' . esc_url($kid['url']) . '"' . ($kid['here'] ? ' aria-current="page"' : '') . '>' . ccp_menu_icon($kid['url']) . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<li' . ($sub ? ' class="ccp-course-further"' : '') . '><a class="ccp-course-ref' . ($item['here'] ? ' ccp-sta-current' : '') . (ccp_menu_view($item['url']) === 'stream' ? ' ccp-sta-live' : '') . '" href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>'
            . ($icons ? ccp_menu_icon($item['url']) : '') . '<span>' . esc_html($item['label']) . '</span></a>' . ($sub ? '<ul class="ccp-course-lower">' . $sub . '</ul>' : '') . '</li>';
    }
    return '<nav class="ccp-course" aria-label="Menu chính"><ul>' . $html . '</ul></nav>';
}
