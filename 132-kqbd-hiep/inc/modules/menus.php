<?php
defined('ABSPATH') || exit;

const KZHI_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (KZHI_SITE['icons'] ?? array());

add_filter('kzhi_menu_view', fn ($url, $view) => isset(KZHI_VIEW_ICONS[$view]) ? kzhi_url($view) : $url, 10, 2);

add_filter('kzhi_menu_section', function ($urls) {
    $view = kzhi_ctx()['view'];
    if ($view === 'league') {
        return array(kzhi_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(kzhi_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(KZHI_VIEW_ICONS[$view]) ? array(kzhi_url($view)) : $urls;
});

function kzhi_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => kzhi_menu_path(kzhi_url($view)), array_combine(array_keys(KZHI_VIEW_ICONS), array_keys(KZHI_VIEW_ICONS))));
    return $paths[kzhi_menu_path($url)] ?? '';
}

function kzhi_menu_icon(string $url): string
{
    $view = kzhi_menu_view($url);
    return isset(KZHI_VIEW_ICONS[$view]) ? kzhi_icon(KZHI_VIEW_ICONS[$view]) : '';
}

function kzhi_shell_nav(bool $icons = false): string
{
    $html = '';
    foreach (kzhi_menu('main') as $item) {
        $sub = '';
        foreach ($item['kids'] as $kid) {
            $sub .= '<li><a href="' . esc_url($kid['url']) . '"' . ($kid['here'] ? ' aria-current="page"' : '') . '>' . kzhi_menu_icon($kid['url']) . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<li' . ($sub ? ' class="kzhi-course-expand"' : '') . '><a class="kzhi-course-ref' . ($item['here'] ? ' kzhi-as-current' : '') . (kzhi_menu_view($item['url']) === 'stream' ? ' kzhi-as-live' : '') . '" href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>'
            . ($icons ? kzhi_menu_icon($item['url']) : '') . '<span>' . esc_html($item['label']) . '</span></a>' . ($sub ? '<ul class="kzhi-course-lower">' . $sub . '</ul>' : '') . '</li>';
    }
    return '<nav class="kzhi-course" aria-label="Menu chính"><ul>' . $html . '</ul></nav>';
}
