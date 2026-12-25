<?php
defined('ABSPATH') || exit;

const KBH_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (KBH_SITE['icons'] ?? array());

add_filter('kbh_menu_view', fn ($url, $view) => isset(KBH_VIEW_ICONS[$view]) ? kbh_url($view) : $url, 10, 2);

add_filter('kbh_menu_section', function ($urls) {
    $view = kbh_ctx()['view'];
    if ($view === 'league') {
        return array(kbh_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(kbh_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(KBH_VIEW_ICONS[$view]) ? array(kbh_url($view)) : $urls;
});

function kbh_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => kbh_menu_path(kbh_url($view)), array_combine(array_keys(KBH_VIEW_ICONS), array_keys(KBH_VIEW_ICONS))));
    return $paths[kbh_menu_path($url)] ?? '';
}

function kbh_menu_icon(string $url): string
{
    $view = kbh_menu_view($url);
    return isset(KBH_VIEW_ICONS[$view]) ? kbh_icon(KBH_VIEW_ICONS[$view]) : '';
}

function kbh_shell_nav(bool $icons = false): string
{
    $html = '';
    foreach (kbh_menu('main') as $item) {
        $sub = '';
        foreach ($item['kids'] as $kid) {
            $sub .= '<li><a href="' . esc_url($kid['url']) . '"' . ($kid['here'] ? ' aria-current="page"' : '') . '>' . kbh_menu_icon($kid['url']) . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<li' . ($sub ? ' class="kbh-route-rest"' : '') . '><a class="kbh-route-hyperlink' . ($item['here'] ? ' kbh-by-current' : '') . (kbh_menu_view($item['url']) === 'stream' ? ' kbh-by-live' : '') . '" href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>'
            . ($icons ? kbh_menu_icon($item['url']) : '') . '<span>' . esc_html($item['label']) . '</span></a>' . ($sub ? '<ul class="kbh-route-minor">' . $sub . '</ul>' : '') . '</li>';
    }
    return '<nav class="kbh-route" aria-label="Menu chính"><ul>' . $html . '</ul></nav>';
}
