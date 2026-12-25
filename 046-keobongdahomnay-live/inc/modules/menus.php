<?php
defined('ABSPATH') || exit;

const KBL_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (KBL_SITE['icons'] ?? array());

add_filter('kbl_menu_view', fn ($url, $view) => isset(KBL_VIEW_ICONS[$view]) ? kbl_url($view) : $url, 10, 2);

add_filter('kbl_menu_section', function ($urls) {
    $view = kbl_ctx()['view'];
    if ($view === 'league') {
        return array(kbl_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(kbl_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(KBL_VIEW_ICONS[$view]) ? array(kbl_url($view)) : $urls;
});

function kbl_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => kbl_menu_path(kbl_url($view)), array_combine(array_keys(KBL_VIEW_ICONS), array_keys(KBL_VIEW_ICONS))));
    return $paths[kbl_menu_path($url)] ?? '';
}

function kbl_menu_icon(string $url): string
{
    $view = kbl_menu_view($url);
    return isset(KBL_VIEW_ICONS[$view]) ? kbl_icon(KBL_VIEW_ICONS[$view]) : '';
}

function kbl_shell_nav(bool $icons = false): string
{
    $html = '';
    foreach (kbl_menu('main') as $item) {
        $sub = '';
        foreach ($item['kids'] as $kid) {
            $sub .= '<li><a href="' . esc_url($kid['url']) . '"' . ($kid['here'] ? ' aria-current="page"' : '') . '>' . kbl_menu_icon($kid['url']) . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<li' . ($sub ? ' class="kbl-route-others"' : '') . '><a class="kbl-route-path' . ($item['here'] ? ' kbl-so-current' : '') . (kbl_menu_view($item['url']) === 'stream' ? ' kbl-so-live' : '') . '" href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>'
            . ($icons ? kbl_menu_icon($item['url']) : '') . '<span>' . esc_html($item['label']) . '</span></a>' . ($sub ? '<ul class="kbl-route-below">' . $sub . '</ul>' : '') . '</li>';
    }
    return '<nav class="kbl-route" aria-label="Menu chính"><ul>' . $html . '</ul></nav>';
}
