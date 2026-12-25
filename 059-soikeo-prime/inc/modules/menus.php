<?php
defined('ABSPATH') || exit;

const SKPR_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (SKPR_SITE['icons'] ?? array());

add_filter('skpr_menu_view', fn ($url, $view) => isset(SKPR_VIEW_ICONS[$view]) ? skpr_url($view) : $url, 10, 2);

add_filter('skpr_menu_section', function ($urls) {
    $view = skpr_ctx()['view'];
    if ($view === 'league') {
        return array(skpr_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(skpr_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(SKPR_VIEW_ICONS[$view]) ? array(skpr_url($view)) : $urls;
});

function skpr_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => skpr_menu_path(skpr_url($view)), array_combine(array_keys(SKPR_VIEW_ICONS), array_keys(SKPR_VIEW_ICONS))));
    return $paths[skpr_menu_path($url)] ?? '';
}

function skpr_menu_icon(string $url): string
{
    $view = skpr_menu_view($url);
    return isset(SKPR_VIEW_ICONS[$view]) ? skpr_icon(SKPR_VIEW_ICONS[$view]) : '';
}

function skpr_shell_nav(bool $icons = false): string
{
    $html = '';
    foreach (skpr_menu('main') as $item) {
        $sub = '';
        foreach ($item['kids'] as $kid) {
            $sub .= '<li><a href="' . esc_url($kid['url']) . '"' . ($kid['here'] ? ' aria-current="page"' : '') . '>' . skpr_menu_icon($kid['url']) . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<li' . ($sub ? ' class="skpr-route-others"' : '') . '><a class="skpr-route-jump' . ($item['here'] ? ' skpr-with-current' : '') . (skpr_menu_view($item['url']) === 'stream' ? ' skpr-with-live' : '') . '" href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>'
            . ($icons ? skpr_menu_icon($item['url']) : '') . '<span>' . esc_html($item['label']) . '</span></a>' . ($sub ? '<ul class="skpr-route-lower">' . $sub . '</ul>' : '') . '</li>';
    }
    return '<nav class="skpr-route" aria-label="Menu chính"><ul>' . $html . '</ul></nav>';
}
