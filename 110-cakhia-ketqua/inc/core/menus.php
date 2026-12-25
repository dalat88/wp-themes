<?php
defined('ABSPATH') || exit;

const CKKQ_MENUS = array(
    'top' => '1. Thanh trên cùng (link phụ)',
    'main' => '2. Menu chính (đầu trang)',
    'foot' => '3. Chân trang (mục cấp 1 = tên cột, cấp 2 = link)',
    'legal' => '4. Dòng cuối chân trang (chính sách)',
);

function ckkq_menu_location(string $place): string
{
    return 'ckkq_menu_' . $place;
}

add_action('after_setup_theme', function () {
    array_map('unregister_nav_menu', array('primary', 'secondary', 'slideout'));
    foreach ((array) apply_filters('ckkq_menu_places', CKKQ_MENUS) as $place => $label) {
        register_nav_menus(array(ckkq_menu_location($place) => $label));
    }
}, 99);

remove_action('after_switch_theme', '_wp_menus_changed');

function ckkq_menu(string $place): array
{
    static $memo = array();
    if (isset($memo[$place])) {
        return $memo[$place];
    }
    $id = (int) (get_nav_menu_locations()[ckkq_menu_location($place)] ?? 0);
    $rows = $id ? (wp_get_nav_menu_items($id) ?: array()) : array();
    if (!$rows) {
        return $memo[$place] = ckkq_menu_shipped((array) (ckkq_content_json('menus.json')[$place]['items'] ?? array()));
    }
    $kids = array();
    foreach ($rows as $row) {
        $kids[(int) $row->menu_item_parent][] = $row;
    }
    $tree = function (int $parent) use (&$tree, $kids): array {
        $out = array();
        foreach ($kids[$parent] ?? array() as $row) {
            $out[] = ckkq_menu_item((string) $row->title, (string) $row->url, $tree((int) $row->ID), implode(' ', array_filter((array) $row->classes)));
        }
        return $out;
    };
    return $memo[$place] = $tree(0);
}

function ckkq_menu_shipped(array $items): array
{
    $out = array();
    foreach ($items as $item) {
        $to = ckkq_content_menu_target((array) $item, ckkq_content_state());
        if (!$to) {
            continue;
        }
        $url = match ($to['menu-item-type']) {
            'post_type' => (string) get_permalink((int) $to['menu-item-object-id']),
            'taxonomy' => (string) get_term_link((int) $to['menu-item-object-id'], 'category'),
            default => $to['menu-item-url'],
        };
        $out[] = ckkq_menu_item($to['menu-item-title'], $url, ckkq_menu_shipped((array) ($item['children'] ?? array())), (string) ($item['classes'] ?? ''));
    }
    return $out;
}

function ckkq_menu_item(string $label, string $url, array $kids, string $class): array
{
    return array('label' => $label, 'url' => $url, 'here' => ckkq_menu_here($url) || in_array(true, array_column($kids, 'here'), true), 'kids' => $kids, 'class' => $class);
}

function ckkq_menu_path(string $url): string
{
    return '/' . ltrim(trailingslashit((string) wp_parse_url($url, PHP_URL_PATH)), '/');
}

function ckkq_request_path(): string
{
    $path = '/' . ltrim((string) wp_parse_url(wp_unslash((string) ($_SERVER['REQUEST_URI'] ?? '/')), PHP_URL_PATH), '/');
    $base = untrailingslashit((string) wp_parse_url(home_url('/'), PHP_URL_PATH));
    return $base !== '' && str_starts_with($path . '/', $base . '/') ? '/' . ltrim(substr($path, strlen($base)), '/') : $path;
}

function ckkq_menu_here(string $url): bool
{
    static $here = null;
    $here ??= array(ckkq_menu_path((string) ($_SERVER['REQUEST_URI'] ?? '/')), array_map('ckkq_menu_path', (array) apply_filters('ckkq_menu_section', array())));
    if ($url === '' || $url[0] === '#' || str_contains($url, '#')) {
        return false;
    }
    $path = ckkq_menu_path($url);
    $home = ckkq_menu_path(home_url('/'));
    return $path === $here[0] || in_array($path, $here[1], true) || ($path !== $home && !$here[1] && str_starts_with($here[0], $path));
}

function ckkq_menu_links(string $place, string $class = ''): string
{
    $html = '';
    foreach (ckkq_menu($place) as $item) {
        $html .= '<a' . ($class !== '' ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>' . esc_html($item['label']) . '</a>';
    }
    return $html;
}
