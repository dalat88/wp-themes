<?php
defined('ABSPATH') || exit;

const KNT_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (KNT_SITE['icons'] ?? array());

add_filter('knt_menu_view', fn ($url, $view) => isset(KNT_VIEW_ICONS[$view]) ? knt_url($view) : $url, 10, 2);

add_filter('knt_menu_section', function ($urls) {
    $view = knt_ctx()['view'];
    if ($view === 'league') {
        return array(knt_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(knt_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(KNT_VIEW_ICONS[$view]) ? array(knt_url($view)) : $urls;
});

function knt_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => knt_menu_path(knt_url($view)), array_combine(array_keys(KNT_VIEW_ICONS), array_keys(KNT_VIEW_ICONS))));
    return $paths[knt_menu_path($url)] ?? '';
}

function knt_menu_icon(string $url): string
{
    $view = knt_menu_view($url);
    return isset(KNT_VIEW_ICONS[$view]) ? knt_icon(KNT_VIEW_ICONS[$view]) : '';
}

function knt_shell_nav(bool $icons = false): string
{
    $html = '';
    foreach (knt_menu('main') as $item) {
        $sub = '';
        foreach ($item['kids'] as $kid) {
            $sub .= '<li><a href="' . esc_url($kid['url']) . '"' . ($kid['here'] ? ' aria-current="page"' : '') . '>' . knt_menu_icon($kid['url']) . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<li' . ($sub ? ' class="knt-course-further"' : '') . '><a class="knt-course-url' . ($item['here'] ? ' knt-by-current' : '') . (knt_menu_view($item['url']) === 'stream' ? ' knt-by-live' : '') . '" href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>'
            . ($icons ? knt_menu_icon($item['url']) : '') . '<span>' . esc_html($item['label']) . '</span></a>' . ($sub ? '<ul class="knt-course-minor">' . $sub . '</ul>' : '') . '</li>';
    }
    return '<nav class="knt-course" aria-label="Menu chính"><ul>' . $html . '</ul></nav>';
}
