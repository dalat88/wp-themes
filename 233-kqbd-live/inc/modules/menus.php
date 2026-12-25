<?php
defined('ABSPATH') || exit;

const KQL_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (KQL_SITE['icons'] ?? array());

add_filter('kql_menu_view', fn ($url, $view) => isset(KQL_VIEW_ICONS[$view]) ? kql_url($view) : $url, 10, 2);

add_filter('kql_menu_section', function ($urls) {
    $view = kql_ctx()['view'];
    if ($view === 'league') {
        return array(kql_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(kql_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(KQL_VIEW_ICONS[$view]) ? array(kql_url($view)) : $urls;
});

function kql_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => kql_menu_path(kql_url($view)), array_combine(array_keys(KQL_VIEW_ICONS), array_keys(KQL_VIEW_ICONS))));
    return $paths[kql_menu_path($url)] ?? '';
}

function kql_menu_icon(string $url): string
{
    $view = kql_menu_view($url);
    return isset(KQL_VIEW_ICONS[$view]) ? kql_icon(KQL_VIEW_ICONS[$view]) : '';
}

function kql_shell_nav(bool $icons = false): string
{
    $html = '';
    foreach (kql_menu('main') as $item) {
        $sub = '';
        foreach ($item['kids'] as $kid) {
            $sub .= '<li><a href="' . esc_url($kid['url']) . '"' . ($kid['here'] ? ' aria-current="page"' : '') . '>' . kql_menu_icon($kid['url']) . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<li' . ($sub ? ' class="kql-compass-others"' : '') . '><a class="kql-compass-jump' . ($item['here'] ? ' kql-with-current' : '') . (kql_menu_view($item['url']) === 'stream' ? ' kql-with-live' : '') . '" href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>'
            . ($icons ? kql_menu_icon($item['url']) : '') . '<span>' . esc_html($item['label']) . '</span></a>' . ($sub ? '<ul class="kql-compass-second">' . $sub . '</ul>' : '') . '</li>';
    }
    return '<nav class="kql-compass" aria-label="Menu chính"><ul>' . $html . '</ul></nav>';
}
