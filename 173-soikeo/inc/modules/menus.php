<?php
defined('ABSPATH') || exit;

const SKB_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (SKB_SITE['icons'] ?? array());

add_filter('skb_menu_view', fn ($url, $view) => isset(SKB_VIEW_ICONS[$view]) ? skb_url($view) : $url, 10, 2);

add_filter('skb_menu_section', function ($urls) {
    $view = skb_ctx()['view'];
    if ($view === 'league') {
        return array(skb_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(skb_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(SKB_VIEW_ICONS[$view]) ? array(skb_url($view)) : $urls;
});

function skb_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => skb_menu_path(skb_url($view)), array_combine(array_keys(SKB_VIEW_ICONS), array_keys(SKB_VIEW_ICONS))));
    return $paths[skb_menu_path($url)] ?? '';
}

function skb_menu_icon(string $url): string
{
    $view = skb_menu_view($url);
    return isset(SKB_VIEW_ICONS[$view]) ? skb_icon(SKB_VIEW_ICONS[$view]) : '';
}

function skb_shell_nav(bool $icons = false): string
{
    $html = '';
    foreach (skb_menu('main') as $item) {
        $sub = '';
        foreach ($item['kids'] as $kid) {
            $sub .= '<li><a href="' . esc_url($kid['url']) . '"' . ($kid['here'] ? ' aria-current="page"' : '') . '>' . skb_menu_icon($kid['url']) . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<li' . ($sub ? ' class="skb-compass-rest"' : '') . '><a class="skb-compass-jump' . ($item['here'] ? ' skb-as-current' : '') . (skb_menu_view($item['url']) === 'stream' ? ' skb-as-live' : '') . '" href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>'
            . ($icons ? skb_menu_icon($item['url']) : '') . '<span>' . esc_html($item['label']) . '</span></a>' . ($sub ? '<ul class="skb-compass-second">' . $sub . '</ul>' : '') . '</li>';
    }
    return '<nav class="skb-compass" aria-label="Menu chính"><ul>' . $html . '</ul></nav>';
}
