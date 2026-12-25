<?php
defined('ABSPATH') || exit;

const SKKQ_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (SKKQ_SITE['icons'] ?? array());

add_filter('skkq_menu_view', fn ($url, $view) => isset(SKKQ_VIEW_ICONS[$view]) ? skkq_url($view) : $url, 10, 2);

add_filter('skkq_menu_section', function ($urls) {
    $view = skkq_ctx()['view'];
    if ($view === 'league') {
        return array(skkq_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(skkq_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(SKKQ_VIEW_ICONS[$view]) ? array(skkq_url($view)) : $urls;
});

function skkq_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => skkq_menu_path(skkq_url($view)), array_combine(array_keys(SKKQ_VIEW_ICONS), array_keys(SKKQ_VIEW_ICONS))));
    return $paths[skkq_menu_path($url)] ?? '';
}

function skkq_menu_icon(string $url): string
{
    $view = skkq_menu_view($url);
    return isset(SKKQ_VIEW_ICONS[$view]) ? skkq_icon(SKKQ_VIEW_ICONS[$view]) : '';
}

function skkq_shell_nav(bool $icons = false): string
{
    $html = '';
    foreach (skkq_menu('main') as $item) {
        $sub = '';
        foreach ($item['kids'] as $kid) {
            $sub .= '<li><a href="' . esc_url($kid['url']) . '"' . ($kid['here'] ? ' aria-current="page"' : '') . '>' . skkq_menu_icon($kid['url']) . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<li' . ($sub ? ' class="skkq-route-rest"' : '') . '><a class="skkq-route-url' . ($item['here'] ? ' skkq-so-current' : '') . (skkq_menu_view($item['url']) === 'stream' ? ' skkq-so-live' : '') . '" href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>'
            . ($icons ? skkq_menu_icon($item['url']) : '') . '<span>' . esc_html($item['label']) . '</span></a>' . ($sub ? '<ul class="skkq-route-second">' . $sub . '</ul>' : '') . '</li>';
    }
    return '<nav class="skkq-route" aria-label="Menu chính"><ul>' . $html . '</ul></nav>';
}
