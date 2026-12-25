<?php
defined('ABSPATH') || exit;

const KNGD_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (KNGD_SITE['icons'] ?? array());

add_filter('kngd_menu_view', fn ($url, $view) => isset(KNGD_VIEW_ICONS[$view]) ? kngd_url($view) : $url, 10, 2);

add_filter('kngd_menu_section', function ($urls) {
    $view = kngd_ctx()['view'];
    if ($view === 'league') {
        return array(kngd_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(kngd_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(KNGD_VIEW_ICONS[$view]) ? array(kngd_url($view)) : $urls;
});

function kngd_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => kngd_menu_path(kngd_url($view)), array_combine(array_keys(KNGD_VIEW_ICONS), array_keys(KNGD_VIEW_ICONS))));
    return $paths[kngd_menu_path($url)] ?? '';
}

function kngd_menu_icon(string $url): string
{
    $view = kngd_menu_view($url);
    return isset(KNGD_VIEW_ICONS[$view]) ? kngd_icon(KNGD_VIEW_ICONS[$view]) : '';
}

function kngd_shell_nav(bool $icons = false): string
{
    $html = '';
    foreach (kngd_menu('main') as $item) {
        $sub = '';
        foreach ($item['kids'] as $kid) {
            $sub .= '<li><a href="' . esc_url($kid['url']) . '"' . ($kid['here'] ? ' aria-current="page"' : '') . '>' . kngd_menu_icon($kid['url']) . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<li' . ($sub ? ' class="kngd-course-further"' : '') . '><a class="kngd-course-jump' . ($item['here'] ? ' kngd-so-current' : '') . (kngd_menu_view($item['url']) === 'stream' ? ' kngd-so-live' : '') . '" href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>'
            . ($icons ? kngd_menu_icon($item['url']) : '') . '<span>' . esc_html($item['label']) . '</span></a>' . ($sub ? '<ul class="kngd-course-below">' . $sub . '</ul>' : '') . '</li>';
    }
    return '<nav class="kngd-course" aria-label="Menu chính"><ul>' . $html . '</ul></nav>';
}
