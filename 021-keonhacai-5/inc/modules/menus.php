<?php
defined('ABSPATH') || exit;

const KNA_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (KNA_SITE['icons'] ?? array());

add_filter('kna_menu_view', fn ($url, $view) => isset(KNA_VIEW_ICONS[$view]) ? kna_url($view) : $url, 10, 2);

add_filter('kna_menu_section', function ($urls) {
    $view = kna_ctx()['view'];
    if ($view === 'league') {
        return array(kna_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(kna_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(KNA_VIEW_ICONS[$view]) ? array(kna_url($view)) : $urls;
});

function kna_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => kna_menu_path(kna_url($view)), array_combine(array_keys(KNA_VIEW_ICONS), array_keys(KNA_VIEW_ICONS))));
    return $paths[kna_menu_path($url)] ?? '';
}

function kna_menu_icon(string $url): string
{
    $view = kna_menu_view($url);
    return isset(KNA_VIEW_ICONS[$view]) ? kna_icon(KNA_VIEW_ICONS[$view]) : '';
}

function kna_shell_nav(bool $icons = false): string
{
    $html = '';
    foreach (kna_menu('main') as $item) {
        $sub = '';
        foreach ($item['kids'] as $kid) {
            $sub .= '<li><a href="' . esc_url($kid['url']) . '"' . ($kid['here'] ? ' aria-current="page"' : '') . '>' . kna_menu_icon($kid['url']) . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<li' . ($sub ? ' class="kna-compass-showall"' : '') . '><a class="kna-compass-anchor' . ($item['here'] ? ' kna-when-current' : '') . (kna_menu_view($item['url']) === 'stream' ? ' kna-when-live' : '') . '" href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>'
            . ($icons ? kna_menu_icon($item['url']) : '') . '<span>' . esc_html($item['label']) . '</span></a>' . ($sub ? '<ul class="kna-compass-under">' . $sub . '</ul>' : '') . '</li>';
    }
    return '<nav class="kna-compass" aria-label="Menu chính"><ul>' . $html . '</ul></nav>';
}
