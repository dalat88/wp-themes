<?php
defined('ABSPATH') || exit;

const SKDC_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (SKDC_SITE['icons'] ?? array());

add_filter('skdc_menu_view', fn ($url, $view) => isset(SKDC_VIEW_ICONS[$view]) ? skdc_url($view) : $url, 10, 2);

add_filter('skdc_menu_section', function ($urls) {
    $view = skdc_ctx()['view'];
    if ($view === 'league') {
        return array(skdc_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(skdc_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(SKDC_VIEW_ICONS[$view]) ? array(skdc_url($view)) : $urls;
});

function skdc_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => skdc_menu_path(skdc_url($view)), array_combine(array_keys(SKDC_VIEW_ICONS), array_keys(SKDC_VIEW_ICONS))));
    return $paths[skdc_menu_path($url)] ?? '';
}

function skdc_menu_icon(string $url): string
{
    $view = skdc_menu_view($url);
    return isset(SKDC_VIEW_ICONS[$view]) ? skdc_icon(SKDC_VIEW_ICONS[$view]) : '';
}

function skdc_shell_nav(bool $icons = false): string
{
    $html = '';
    foreach (skdc_menu('main') as $item) {
        $sub = '';
        foreach ($item['kids'] as $kid) {
            $sub .= '<li><a href="' . esc_url($kid['url']) . '"' . ($kid['here'] ? ' aria-current="page"' : '') . '>' . skdc_menu_icon($kid['url']) . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<li' . ($sub ? ' class="skdc-compass-expand"' : '') . '><a class="skdc-compass-jump' . ($item['here'] ? ' skdc-sta-current' : '') . (skdc_menu_view($item['url']) === 'stream' ? ' skdc-sta-live' : '') . '" href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>'
            . ($icons ? skdc_menu_icon($item['url']) : '') . '<span>' . esc_html($item['label']) . '</span></a>' . ($sub ? '<ul class="skdc-compass-second">' . $sub . '</ul>' : '') . '</li>';
    }
    return '<nav class="skdc-compass" aria-label="Menu chính"><ul>' . $html . '</ul></nav>';
}
