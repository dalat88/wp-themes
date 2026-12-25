<?php
defined('ABSPATH') || exit;

const TSK_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (TSK_SITE['icons'] ?? array());

add_filter('tsk_menu_view', fn ($url, $view) => isset(TSK_VIEW_ICONS[$view]) ? tsk_url($view) : $url, 10, 2);

add_filter('tsk_menu_section', function ($urls) {
    $view = tsk_ctx()['view'];
    if ($view === 'league') {
        return array(tsk_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(tsk_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(TSK_VIEW_ICONS[$view]) ? array(tsk_url($view)) : $urls;
});

function tsk_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => tsk_menu_path(tsk_url($view)), array_combine(array_keys(TSK_VIEW_ICONS), array_keys(TSK_VIEW_ICONS))));
    return $paths[tsk_menu_path($url)] ?? '';
}

function tsk_menu_icon(string $url): string
{
    $view = tsk_menu_view($url);
    return isset(TSK_VIEW_ICONS[$view]) ? tsk_icon(TSK_VIEW_ICONS[$view]) : '';
}

function tsk_shell_nav(bool $icons = false): string
{
    $html = '';
    foreach (tsk_menu('main') as $item) {
        $sub = '';
        foreach ($item['kids'] as $kid) {
            $sub .= '<li><a href="' . esc_url($kid['url']) . '"' . ($kid['here'] ? ' aria-current="page"' : '') . '>' . tsk_menu_icon($kid['url']) . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<li' . ($sub ? ' class="tsk-pilot-showall"' : '') . '><a class="tsk-pilot-anchor' . ($item['here'] ? ' tsk-as-current' : '') . (tsk_menu_view($item['url']) === 'stream' ? ' tsk-as-live' : '') . '" href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>'
            . ($icons ? tsk_menu_icon($item['url']) : '') . '<span>' . esc_html($item['label']) . '</span></a>' . ($sub ? '<ul class="tsk-pilot-small">' . $sub . '</ul>' : '') . '</li>';
    }
    return '<nav class="tsk-pilot" aria-label="Menu chính"><ul>' . $html . '</ul></nav>';
}
