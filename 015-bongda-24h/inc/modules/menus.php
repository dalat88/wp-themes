<?php
defined('ABSPATH') || exit;

const BDHH_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (BDHH_SITE['icons'] ?? array());

add_filter('bdhh_menu_view', fn ($url, $view) => isset(BDHH_VIEW_ICONS[$view]) ? bdhh_url($view) : $url, 10, 2);

add_filter('bdhh_menu_section', function ($urls) {
    $view = bdhh_ctx()['view'];
    if ($view === 'league') {
        return array(bdhh_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(bdhh_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(BDHH_VIEW_ICONS[$view]) ? array(bdhh_url($view)) : $urls;
});

function bdhh_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => bdhh_menu_path(bdhh_url($view)), array_combine(array_keys(BDHH_VIEW_ICONS), array_keys(BDHH_VIEW_ICONS))));
    return $paths[bdhh_menu_path($url)] ?? '';
}

function bdhh_menu_icon(string $url): string
{
    $view = bdhh_menu_view($url);
    return isset(BDHH_VIEW_ICONS[$view]) ? bdhh_icon(BDHH_VIEW_ICONS[$view]) : '';
}

function bdhh_shell_nav(bool $icons = false): string
{
    $html = '';
    foreach (bdhh_menu('main') as $item) {
        $sub = '';
        foreach ($item['kids'] as $kid) {
            $sub .= '<li><a href="' . esc_url($kid['url']) . '"' . ($kid['here'] ? ' aria-current="page"' : '') . '>' . bdhh_menu_icon($kid['url']) . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<li' . ($sub ? ' class="bdhh-compass-further"' : '') . '><a class="bdhh-compass-hyperlink' . ($item['here'] ? ' bdhh-at-current' : '') . (bdhh_menu_view($item['url']) === 'stream' ? ' bdhh-at-live' : '') . '" href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>'
            . ($icons ? bdhh_menu_icon($item['url']) : '') . '<span>' . esc_html($item['label']) . '</span></a>' . ($sub ? '<ul class="bdhh-compass-second">' . $sub . '</ul>' : '') . '</li>';
    }
    return '<nav class="bdhh-compass" aria-label="Menu chính"><ul>' . $html . '</ul></nav>';
}
