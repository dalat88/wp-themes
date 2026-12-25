<?php
defined('ABSPATH') || exit;

const SKLI_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (SKLI_SITE['icons'] ?? array());

add_filter('skli_menu_view', fn ($url, $view) => isset(SKLI_VIEW_ICONS[$view]) ? skli_url($view) : $url, 10, 2);

add_filter('skli_menu_section', function ($urls) {
    $view = skli_ctx()['view'];
    if ($view === 'league') {
        return array(skli_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(skli_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(SKLI_VIEW_ICONS[$view]) ? array(skli_url($view)) : $urls;
});

function skli_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => skli_menu_path(skli_url($view)), array_combine(array_keys(SKLI_VIEW_ICONS), array_keys(SKLI_VIEW_ICONS))));
    return $paths[skli_menu_path($url)] ?? '';
}

function skli_menu_icon(string $url): string
{
    $view = skli_menu_view($url);
    return isset(SKLI_VIEW_ICONS[$view]) ? skli_icon(SKLI_VIEW_ICONS[$view]) : '';
}

function skli_shell_nav(bool $icons = false): string
{
    $html = '';
    foreach (skli_menu('main') as $item) {
        $sub = '';
        foreach ($item['kids'] as $kid) {
            $sub .= '<li><a href="' . esc_url($kid['url']) . '"' . ($kid['here'] ? ' aria-current="page"' : '') . '>' . skli_menu_icon($kid['url']) . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<li' . ($sub ? ' class="skli-pilot-further"' : '') . '><a class="skli-pilot-jump' . ($item['here'] ? ' skli-has-current' : '') . (skli_menu_view($item['url']) === 'stream' ? ' skli-has-live' : '') . '" href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>'
            . ($icons ? skli_menu_icon($item['url']) : '') . '<span>' . esc_html($item['label']) . '</span></a>' . ($sub ? '<ul class="skli-pilot-below">' . $sub . '</ul>' : '') . '</li>';
    }
    return '<nav class="skli-pilot" aria-label="Menu chính"><ul>' . $html . '</ul></nav>';
}
