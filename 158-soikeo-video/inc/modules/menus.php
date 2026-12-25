<?php
defined('ABSPATH') || exit;

const SKVD_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (SKVD_SITE['icons'] ?? array());

add_filter('skvd_menu_view', fn ($url, $view) => isset(SKVD_VIEW_ICONS[$view]) ? skvd_url($view) : $url, 10, 2);

add_filter('skvd_menu_section', function ($urls) {
    $view = skvd_ctx()['view'];
    if ($view === 'league') {
        return array(skvd_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(skvd_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(SKVD_VIEW_ICONS[$view]) ? array(skvd_url($view)) : $urls;
});

function skvd_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => skvd_menu_path(skvd_url($view)), array_combine(array_keys(SKVD_VIEW_ICONS), array_keys(SKVD_VIEW_ICONS))));
    return $paths[skvd_menu_path($url)] ?? '';
}

function skvd_menu_icon(string $url): string
{
    $view = skvd_menu_view($url);
    return isset(SKVD_VIEW_ICONS[$view]) ? skvd_icon(SKVD_VIEW_ICONS[$view]) : '';
}

function skvd_shell_nav(bool $icons = false): string
{
    $html = '';
    foreach (skvd_menu('main') as $item) {
        $sub = '';
        foreach ($item['kids'] as $kid) {
            $sub .= '<li><a href="' . esc_url($kid['url']) . '"' . ($kid['here'] ? ' aria-current="page"' : '') . '>' . skvd_menu_icon($kid['url']) . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<li' . ($sub ? ' class="skvd-course-rest"' : '') . '><a class="skvd-course-hyperlink' . ($item['here'] ? ' skvd-so-current' : '') . (skvd_menu_view($item['url']) === 'stream' ? ' skvd-so-live' : '') . '" href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>'
            . ($icons ? skvd_menu_icon($item['url']) : '') . '<span>' . esc_html($item['label']) . '</span></a>' . ($sub ? '<ul class="skvd-course-below">' . $sub . '</ul>' : '') . '</li>';
    }
    return '<nav class="skvd-course" aria-label="Menu chính"><ul>' . $html . '</ul></nav>';
}
