<?php
defined('ABSPATH') || exit;

const KZLU_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (KZLU_SITE['icons'] ?? array());

add_filter('kzlu_menu_view', fn ($url, $view) => isset(KZLU_VIEW_ICONS[$view]) ? kzlu_url($view) : $url, 10, 2);

add_filter('kzlu_menu_section', function ($urls) {
    $view = kzlu_ctx()['view'];
    if ($view === 'league') {
        return array(kzlu_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(kzlu_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(KZLU_VIEW_ICONS[$view]) ? array(kzlu_url($view)) : $urls;
});

function kzlu_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => kzlu_menu_path(kzlu_url($view)), array_combine(array_keys(KZLU_VIEW_ICONS), array_keys(KZLU_VIEW_ICONS))));
    return $paths[kzlu_menu_path($url)] ?? '';
}

function kzlu_menu_icon(string $url): string
{
    $view = kzlu_menu_view($url);
    return isset(KZLU_VIEW_ICONS[$view]) ? kzlu_icon(KZLU_VIEW_ICONS[$view]) : '';
}

function kzlu_shell_nav(bool $icons = false): string
{
    $html = '';
    foreach (kzlu_menu('main') as $item) {
        $sub = '';
        foreach ($item['kids'] as $kid) {
            $sub .= '<li><a href="' . esc_url($kid['url']) . '"' . ($kid['here'] ? ' aria-current="page"' : '') . '>' . kzlu_menu_icon($kid['url']) . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<li' . ($sub ? ' class="kzlu-pilot-rest"' : '') . '><a class="kzlu-pilot-ref' . ($item['here'] ? ' kzlu-with-current' : '') . (kzlu_menu_view($item['url']) === 'stream' ? ' kzlu-with-live' : '') . '" href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>'
            . ($icons ? kzlu_menu_icon($item['url']) : '') . '<span>' . esc_html($item['label']) . '</span></a>' . ($sub ? '<ul class="kzlu-pilot-small">' . $sub . '</ul>' : '') . '</li>';
    }
    return '<nav class="kzlu-pilot" aria-label="Menu chính"><ul>' . $html . '</ul></nav>';
}
