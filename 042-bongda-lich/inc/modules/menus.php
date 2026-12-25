<?php
defined('ABSPATH') || exit;

const BDLI_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (BDLI_SITE['icons'] ?? array());

add_filter('bdli_menu_view', fn ($url, $view) => isset(BDLI_VIEW_ICONS[$view]) ? bdli_url($view) : $url, 10, 2);

add_filter('bdli_menu_section', function ($urls) {
    $view = bdli_ctx()['view'];
    if ($view === 'league') {
        return array(bdli_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(bdli_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(BDLI_VIEW_ICONS[$view]) ? array(bdli_url($view)) : $urls;
});

function bdli_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => bdli_menu_path(bdli_url($view)), array_combine(array_keys(BDLI_VIEW_ICONS), array_keys(BDLI_VIEW_ICONS))));
    return $paths[bdli_menu_path($url)] ?? '';
}

function bdli_menu_icon(string $url): string
{
    $view = bdli_menu_view($url);
    return isset(BDLI_VIEW_ICONS[$view]) ? bdli_icon(BDLI_VIEW_ICONS[$view]) : '';
}

function bdli_shell_nav(bool $icons = false): string
{
    $html = '';
    foreach (bdli_menu('main') as $item) {
        $sub = '';
        foreach ($item['kids'] as $kid) {
            $sub .= '<li><a href="' . esc_url($kid['url']) . '"' . ($kid['here'] ? ' aria-current="page"' : '') . '>' . bdli_menu_icon($kid['url']) . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<li' . ($sub ? ' class="bdli-course-further"' : '') . '><a class="bdli-course-ref' . ($item['here'] ? ' bdli-at-current' : '') . (bdli_menu_view($item['url']) === 'stream' ? ' bdli-at-live' : '') . '" href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>'
            . ($icons ? bdli_menu_icon($item['url']) : '') . '<span>' . esc_html($item['label']) . '</span></a>' . ($sub ? '<ul class="bdli-course-under">' . $sub . '</ul>' : '') . '</li>';
    }
    return '<nav class="bdli-course" aria-label="Menu chính"><ul>' . $html . '</ul></nav>';
}
