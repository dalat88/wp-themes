<?php
defined('ABSPATH') || exit;

const TLS_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (TLS_SITE['icons'] ?? array());

add_filter('tls_menu_view', fn ($url, $view) => isset(TLS_VIEW_ICONS[$view]) ? tls_url($view) : $url, 10, 2);

add_filter('tls_menu_section', function ($urls) {
    $view = tls_ctx()['view'];
    if ($view === 'league') {
        return array(tls_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(tls_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(TLS_VIEW_ICONS[$view]) ? array(tls_url($view)) : $urls;
});

function tls_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => tls_menu_path(tls_url($view)), array_combine(array_keys(TLS_VIEW_ICONS), array_keys(TLS_VIEW_ICONS))));
    return $paths[tls_menu_path($url)] ?? '';
}

function tls_menu_icon(string $url): string
{
    $view = tls_menu_view($url);
    return isset(TLS_VIEW_ICONS[$view]) ? tls_icon(TLS_VIEW_ICONS[$view]) : '';
}

function tls_shell_nav(bool $icons = false): string
{
    $html = '';
    foreach (tls_menu('main') as $item) {
        $sub = '';
        foreach ($item['kids'] as $kid) {
            $sub .= '<li><a href="' . esc_url($kid['url']) . '"' . ($kid['here'] ? ' aria-current="page"' : '') . '>' . tls_menu_icon($kid['url']) . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<li' . ($sub ? ' class="tls-pilot-expand"' : '') . '><a class="tls-pilot-ref' . ($item['here'] ? ' tls-by-current' : '') . (tls_menu_view($item['url']) === 'stream' ? ' tls-by-live' : '') . '" href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>'
            . ($icons ? tls_menu_icon($item['url']) : '') . '<span>' . esc_html($item['label']) . '</span></a>' . ($sub ? '<ul class="tls-pilot-small">' . $sub . '</ul>' : '') . '</li>';
    }
    return '<nav class="tls-pilot" aria-label="Menu chính"><ul>' . $html . '</ul></nav>';
}
