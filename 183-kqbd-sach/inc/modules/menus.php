<?php
defined('ABSPATH') || exit;

const KZSA_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (KZSA_SITE['icons'] ?? array());

add_filter('kzsa_menu_view', fn ($url, $view) => isset(KZSA_VIEW_ICONS[$view]) ? kzsa_url($view) : $url, 10, 2);

add_filter('kzsa_menu_section', function ($urls) {
    $view = kzsa_ctx()['view'];
    if ($view === 'league') {
        return array(kzsa_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(kzsa_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(KZSA_VIEW_ICONS[$view]) ? array(kzsa_url($view)) : $urls;
});

function kzsa_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => kzsa_menu_path(kzsa_url($view)), array_combine(array_keys(KZSA_VIEW_ICONS), array_keys(KZSA_VIEW_ICONS))));
    return $paths[kzsa_menu_path($url)] ?? '';
}

function kzsa_menu_icon(string $url): string
{
    $view = kzsa_menu_view($url);
    return isset(KZSA_VIEW_ICONS[$view]) ? kzsa_icon(KZSA_VIEW_ICONS[$view]) : '';
}

function kzsa_shell_nav(bool $icons = false): string
{
    $html = '';
    foreach (kzsa_menu('main') as $item) {
        $sub = '';
        foreach ($item['kids'] as $kid) {
            $sub .= '<li><a href="' . esc_url($kid['url']) . '"' . ($kid['here'] ? ' aria-current="page"' : '') . '>' . kzsa_menu_icon($kid['url']) . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<li' . ($sub ? ' class="kzsa-route-rest"' : '') . '><a class="kzsa-route-jump' . ($item['here'] ? ' kzsa-so-current' : '') . (kzsa_menu_view($item['url']) === 'stream' ? ' kzsa-so-live' : '') . '" href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>'
            . ($icons ? kzsa_menu_icon($item['url']) : '') . '<span>' . esc_html($item['label']) . '</span></a>' . ($sub ? '<ul class="kzsa-route-under">' . $sub . '</ul>' : '') . '</li>';
    }
    return '<nav class="kzsa-route" aria-label="Menu chính"><ul>' . $html . '</ul></nav>';
}
