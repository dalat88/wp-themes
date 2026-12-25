<?php
defined('ABSPATH') || exit;

const GL_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (GL_SITE['icons'] ?? array());

add_filter('gl_menu_view', fn ($url, $view) => isset(GL_VIEW_ICONS[$view]) ? gl_url($view) : $url, 10, 2);

add_filter('gl_menu_section', function ($urls) {
    $view = gl_ctx()['view'];
    if ($view === 'league') {
        return array(gl_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(gl_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(GL_VIEW_ICONS[$view]) ? array(gl_url($view)) : $urls;
});

function gl_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => gl_menu_path(gl_url($view)), array_combine(array_keys(GL_VIEW_ICONS), array_keys(GL_VIEW_ICONS))));
    return $paths[gl_menu_path($url)] ?? '';
}

function gl_menu_icon(string $url): string
{
    $view = gl_menu_view($url);
    return isset(GL_VIEW_ICONS[$view]) ? gl_icon(GL_VIEW_ICONS[$view]) : '';
}

function gl_shell_nav(bool $icons = false): string
{
    $html = '';
    foreach (gl_menu('main') as $item) {
        $sub = '';
        foreach ($item['kids'] as $kid) {
            $sub .= '<li><a href="' . esc_url($kid['url']) . '"' . ($kid['here'] ? ' aria-current="page"' : '') . '>' . gl_menu_icon($kid['url']) . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<li' . ($sub ? ' class="gl-pilot-showall"' : '') . '><a class="gl-pilot-url' . ($item['here'] ? ' gl-can-current' : '') . (gl_menu_view($item['url']) === 'stream' ? ' gl-can-live' : '') . '" href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>'
            . ($icons ? gl_menu_icon($item['url']) : '') . '<span>' . esc_html($item['label']) . '</span></a>' . ($sub ? '<ul class="gl-pilot-minor">' . $sub . '</ul>' : '') . '</li>';
    }
    return '<nav class="gl-pilot" aria-label="Menu chính"><ul>' . $html . '</ul></nav>';
}
