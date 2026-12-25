<?php
defined('ABSPATH') || exit;

const CCB_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (CCB_SITE['icons'] ?? array());

add_filter('ccb_menu_view', fn ($url, $view) => isset(CCB_VIEW_ICONS[$view]) ? ccb_url($view) : $url, 10, 2);

add_filter('ccb_menu_section', function ($urls) {
    $view = ccb_ctx()['view'];
    if ($view === 'league') {
        return array(ccb_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(ccb_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(CCB_VIEW_ICONS[$view]) ? array(ccb_url($view)) : $urls;
});

function ccb_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => ccb_menu_path(ccb_url($view)), array_combine(array_keys(CCB_VIEW_ICONS), array_keys(CCB_VIEW_ICONS))));
    return $paths[ccb_menu_path($url)] ?? '';
}

function ccb_menu_icon(string $url): string
{
    $view = ccb_menu_view($url);
    return isset(CCB_VIEW_ICONS[$view]) ? ccb_icon(CCB_VIEW_ICONS[$view]) : '';
}

function ccb_shell_nav(bool $icons = false): string
{
    $html = '';
    foreach (ccb_menu('main') as $item) {
        $sub = '';
        foreach ($item['kids'] as $kid) {
            $sub .= '<li><a href="' . esc_url($kid['url']) . '"' . ($kid['here'] ? ' aria-current="page"' : '') . '>' . ccb_menu_icon($kid['url']) . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<li' . ($sub ? ' class="ccb-route-others"' : '') . '><a class="ccb-route-hyperlink' . ($item['here'] ? ' ccb-at-current' : '') . (ccb_menu_view($item['url']) === 'stream' ? ' ccb-at-live' : '') . '" href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>'
            . ($icons ? ccb_menu_icon($item['url']) : '') . '<span>' . esc_html($item['label']) . '</span></a>' . ($sub ? '<ul class="ccb-route-second">' . $sub . '</ul>' : '') . '</li>';
    }
    return '<nav class="ccb-route" aria-label="Menu chính"><ul>' . $html . '</ul></nav>';
}
