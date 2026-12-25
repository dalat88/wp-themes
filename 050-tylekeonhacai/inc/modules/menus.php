<?php
defined('ABSPATH') || exit;

const TLN_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (TLN_SITE['icons'] ?? array());

add_filter('tln_menu_view', fn ($url, $view) => isset(TLN_VIEW_ICONS[$view]) ? tln_url($view) : $url, 10, 2);

add_filter('tln_menu_section', function ($urls) {
    $view = tln_ctx()['view'];
    if ($view === 'league') {
        return array(tln_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(tln_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(TLN_VIEW_ICONS[$view]) ? array(tln_url($view)) : $urls;
});

function tln_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => tln_menu_path(tln_url($view)), array_combine(array_keys(TLN_VIEW_ICONS), array_keys(TLN_VIEW_ICONS))));
    return $paths[tln_menu_path($url)] ?? '';
}

function tln_menu_icon(string $url): string
{
    $view = tln_menu_view($url);
    return isset(TLN_VIEW_ICONS[$view]) ? tln_icon(TLN_VIEW_ICONS[$view]) : '';
}

function tln_shell_nav(bool $icons = false): string
{
    $html = '';
    foreach (tln_menu('main') as $item) {
        $sub = '';
        foreach ($item['kids'] as $kid) {
            $sub .= '<li><a href="' . esc_url($kid['url']) . '"' . ($kid['here'] ? ' aria-current="page"' : '') . '>' . tln_menu_icon($kid['url']) . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<li' . ($sub ? ' class="tln-compass-showall"' : '') . '><a class="tln-compass-anchor' . ($item['here'] ? ' tln-so-current' : '') . (tln_menu_view($item['url']) === 'stream' ? ' tln-so-live' : '') . '" href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>'
            . ($icons ? tln_menu_icon($item['url']) : '') . '<span>' . esc_html($item['label']) . '</span></a>' . ($sub ? '<ul class="tln-compass-lower">' . $sub . '</ul>' : '') . '</li>';
    }
    return '<nav class="tln-compass" aria-label="Menu chính"><ul>' . $html . '</ul></nav>';
}
