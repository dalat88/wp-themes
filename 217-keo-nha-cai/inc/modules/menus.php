<?php
defined('ABSPATH') || exit;

const KNK_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (KNK_SITE['icons'] ?? array());

add_filter('knk_menu_view', fn ($url, $view) => isset(KNK_VIEW_ICONS[$view]) ? knk_url($view) : $url, 10, 2);

add_filter('knk_menu_section', function ($urls) {
    $view = knk_ctx()['view'];
    if ($view === 'league') {
        return array(knk_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(knk_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(KNK_VIEW_ICONS[$view]) ? array(knk_url($view)) : $urls;
});

function knk_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => knk_menu_path(knk_url($view)), array_combine(array_keys(KNK_VIEW_ICONS), array_keys(KNK_VIEW_ICONS))));
    return $paths[knk_menu_path($url)] ?? '';
}

function knk_menu_icon(string $url): string
{
    $view = knk_menu_view($url);
    return isset(KNK_VIEW_ICONS[$view]) ? knk_icon(KNK_VIEW_ICONS[$view]) : '';
}

function knk_shell_nav(bool $icons = false): string
{
    $html = '';
    foreach (knk_menu('main') as $item) {
        $sub = '';
        foreach ($item['kids'] as $kid) {
            $sub .= '<li><a href="' . esc_url($kid['url']) . '"' . ($kid['here'] ? ' aria-current="page"' : '') . '>' . knk_menu_icon($kid['url']) . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<li' . ($sub ? ' class="knk-pilot-rest"' : '') . '><a class="knk-pilot-url' . ($item['here'] ? ' knk-so-current' : '') . (knk_menu_view($item['url']) === 'stream' ? ' knk-so-live' : '') . '" href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>'
            . ($icons ? knk_menu_icon($item['url']) : '') . '<span>' . esc_html($item['label']) . '</span></a>' . ($sub ? '<ul class="knk-pilot-lower">' . $sub . '</ul>' : '') . '</li>';
    }
    return '<nav class="knk-pilot" aria-label="Menu chính"><ul>' . $html . '</ul></nav>';
}
