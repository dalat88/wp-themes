<?php
defined('ABSPATH') || exit;

const KF_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (KF_SITE['icons'] ?? array());

add_filter('kf_menu_view', fn ($url, $view) => isset(KF_VIEW_ICONS[$view]) ? kf_url($view) : $url, 10, 2);

add_filter('kf_menu_section', function ($urls) {
    $view = kf_ctx()['view'];
    if ($view === 'league') {
        return array(kf_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(kf_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(KF_VIEW_ICONS[$view]) ? array(kf_url($view)) : $urls;
});

function kf_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => kf_menu_path(kf_url($view)), array_combine(array_keys(KF_VIEW_ICONS), array_keys(KF_VIEW_ICONS))));
    return $paths[kf_menu_path($url)] ?? '';
}

function kf_menu_icon(string $url): string
{
    $view = kf_menu_view($url);
    return isset(KF_VIEW_ICONS[$view]) ? kf_icon(KF_VIEW_ICONS[$view]) : '';
}

function kf_shell_nav(bool $icons = false): string
{
    $html = '';
    foreach (kf_menu('main') as $item) {
        $sub = '';
        foreach ($item['kids'] as $kid) {
            $sub .= '<li><a href="' . esc_url($kid['url']) . '"' . ($kid['here'] ? ' aria-current="page"' : '') . '>' . kf_menu_icon($kid['url']) . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<li' . ($sub ? ' class="kf-route-others"' : '') . '><a class="kf-route-hyperlink' . ($item['here'] ? ' kf-be-current' : '') . (kf_menu_view($item['url']) === 'stream' ? ' kf-be-live' : '') . '" href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>'
            . ($icons ? kf_menu_icon($item['url']) : '') . '<span>' . esc_html($item['label']) . '</span></a>' . ($sub ? '<ul class="kf-route-below">' . $sub . '</ul>' : '') . '</li>';
    }
    return '<nav class="kf-route" aria-label="Menu chính"><ul>' . $html . '</ul></nav>';
}
