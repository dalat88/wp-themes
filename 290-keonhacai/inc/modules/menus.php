<?php
defined('ABSPATH') || exit;

const KNC_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (KNC_SITE['icons'] ?? array());

add_filter('knc_menu_view', fn ($url, $view) => isset(KNC_VIEW_ICONS[$view]) ? knc_url($view) : $url, 10, 2);

add_filter('knc_menu_section', function ($urls) {
    $view = knc_ctx()['view'];
    if ($view === 'league') {
        return array(knc_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(knc_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(KNC_VIEW_ICONS[$view]) ? array(knc_url($view)) : $urls;
});

function knc_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => knc_menu_path(knc_url($view)), array_combine(array_keys(KNC_VIEW_ICONS), array_keys(KNC_VIEW_ICONS))));
    return $paths[knc_menu_path($url)] ?? '';
}

function knc_menu_icon(string $url): string
{
    $view = knc_menu_view($url);
    return isset(KNC_VIEW_ICONS[$view]) ? knc_icon(KNC_VIEW_ICONS[$view]) : '';
}

function knc_shell_nav(bool $icons = false): string
{
    $html = '';
    foreach (knc_menu('main') as $item) {
        $sub = '';
        foreach ($item['kids'] as $kid) {
            $sub .= '<li><a href="' . esc_url($kid['url']) . '"' . ($kid['here'] ? ' aria-current="page"' : '') . '>' . knc_menu_icon($kid['url']) . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<li' . ($sub ? ' class="knc-route-showall"' : '') . '><a class="knc-route-path' . ($item['here'] ? ' knc-may-current' : '') . (knc_menu_view($item['url']) === 'stream' ? ' knc-may-live' : '') . '" href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>'
            . ($icons ? knc_menu_icon($item['url']) : '') . '<span>' . esc_html($item['label']) . '</span></a>' . ($sub ? '<ul class="knc-route-lower">' . $sub . '</ul>' : '') . '</li>';
    }
    return '<nav class="knc-route" aria-label="Menu chính"><ul>' . $html . '</ul></nav>';
}
