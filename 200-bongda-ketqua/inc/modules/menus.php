<?php
defined('ABSPATH') || exit;

const BDKQ_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (BDKQ_SITE['icons'] ?? array());

add_filter('bdkq_menu_view', fn ($url, $view) => isset(BDKQ_VIEW_ICONS[$view]) ? bdkq_url($view) : $url, 10, 2);

add_filter('bdkq_menu_section', function ($urls) {
    $view = bdkq_ctx()['view'];
    if ($view === 'league') {
        return array(bdkq_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(bdkq_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(BDKQ_VIEW_ICONS[$view]) ? array(bdkq_url($view)) : $urls;
});

function bdkq_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => bdkq_menu_path(bdkq_url($view)), array_combine(array_keys(BDKQ_VIEW_ICONS), array_keys(BDKQ_VIEW_ICONS))));
    return $paths[bdkq_menu_path($url)] ?? '';
}

function bdkq_menu_icon(string $url): string
{
    $view = bdkq_menu_view($url);
    return isset(BDKQ_VIEW_ICONS[$view]) ? bdkq_icon(BDKQ_VIEW_ICONS[$view]) : '';
}

function bdkq_shell_nav(bool $icons = false): string
{
    $html = '';
    foreach (bdkq_menu('main') as $item) {
        $sub = '';
        foreach ($item['kids'] as $kid) {
            $sub .= '<li><a href="' . esc_url($kid['url']) . '"' . ($kid['here'] ? ' aria-current="page"' : '') . '>' . bdkq_menu_icon($kid['url']) . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<li' . ($sub ? ' class="bdkq-pilot-showall"' : '') . '><a class="bdkq-pilot-anchor' . ($item['here'] ? ' bdkq-be-current' : '') . (bdkq_menu_view($item['url']) === 'stream' ? ' bdkq-be-live' : '') . '" href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>'
            . ($icons ? bdkq_menu_icon($item['url']) : '') . '<span>' . esc_html($item['label']) . '</span></a>' . ($sub ? '<ul class="bdkq-pilot-small">' . $sub . '</ul>' : '') . '</li>';
    }
    return '<nav class="bdkq-pilot" aria-label="Menu chính"><ul>' . $html . '</ul></nav>';
}
