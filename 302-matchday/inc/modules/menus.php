<?php
defined('ABSPATH') || exit;

const MD_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (MD_SITE['icons'] ?? array());

add_filter('md_menu_view', fn ($url, $view) => isset(MD_VIEW_ICONS[$view]) ? md_url($view) : $url, 10, 2);

add_filter('md_menu_section', function ($urls) {
    $view = md_ctx()['view'];
    if ($view === 'league') {
        return array(md_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(md_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(MD_VIEW_ICONS[$view]) ? array(md_url($view)) : $urls;
});

function md_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => md_menu_path(md_url($view)), array_combine(array_keys(MD_VIEW_ICONS), array_keys(MD_VIEW_ICONS))));
    return $paths[md_menu_path($url)] ?? '';
}

function md_menu_icon(string $url): string
{
    $view = md_menu_view($url);
    return isset(MD_VIEW_ICONS[$view]) ? md_icon(MD_VIEW_ICONS[$view]) : '';
}

function md_shell_nav(bool $icons = false): string
{
    $html = '';
    foreach (md_menu('main') as $item) {
        $sub = '';
        foreach ($item['kids'] as $kid) {
            $sub .= '<li><a href="' . esc_url($kid['url']) . '"' . ($kid['here'] ? ' aria-current="page"' : '') . '>' . md_menu_icon($kid['url']) . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<li' . ($sub ? ' class="md-pilot-expand"' : '') . '><a class="md-pilot-url' . ($item['here'] ? ' md-at-current' : '') . (md_menu_view($item['url']) === 'stream' ? ' md-at-live' : '') . '" href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>'
            . ($icons ? md_menu_icon($item['url']) : '') . '<span>' . esc_html($item['label']) . '</span></a>' . ($sub ? '<ul class="md-pilot-below">' . $sub . '</ul>' : '') . '</li>';
    }
    return '<nav class="md-pilot" aria-label="Menu chính"><ul>' . $html . '</ul></nav>';
}
