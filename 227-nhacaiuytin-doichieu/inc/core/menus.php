<?php
defined('ABSPATH') || exit;

const UTDC_MENUS = array(
    'top' => '1. Thanh trên cùng (link phụ)',
    'main' => '2. Menu chính (đầu trang)',
    'foot' => '3. Chân trang (mục cấp 1 = tên cột, cấp 2 = link)',
    'legal' => '4. Dòng cuối chân trang (chính sách)',
);

function utdc_menu_location(string $place): string
{
    return 'utdc_menu_' . $place;
}

add_action('after_setup_theme', function () {
    array_map('unregister_nav_menu', array('primary', 'secondary', 'slideout'));
    foreach ((array) apply_filters('utdc_menu_places', UTDC_MENUS) as $place => $label) {
        register_nav_menus(array(utdc_menu_location($place) => $label));
    }
}, 99);

remove_action('after_switch_theme', '_wp_menus_changed');

function utdc_menu(string $place): array
{
    static $memo = array();
    if (isset($memo[$place])) {
        return $memo[$place];
    }
    $id = (int) (get_nav_menu_locations()[utdc_menu_location($place)] ?? 0);
    $rows = $id ? (wp_get_nav_menu_items($id) ?: array()) : array();
    if (!$rows) {
        return $memo[$place] = utdc_menu_shipped((array) (utdc_content_json('menus.json')[$place]['items'] ?? array()));
    }
    $kids = array();
    foreach ($rows as $row) {
        $kids[(int) $row->menu_item_parent][] = $row;
    }
    $tree = function (int $parent) use (&$tree, $kids): array {
        $out = array();
        foreach ($kids[$parent] ?? array() as $row) {
            $out[] = utdc_menu_item((string) $row->title, (string) $row->url, $tree((int) $row->ID), implode(' ', array_filter((array) $row->classes)));
        }
        return $out;
    };
    return $memo[$place] = $tree(0);
}

function utdc_menu_shipped(array $items): array
{
    $out = array();
    foreach ($items as $item) {
        $to = utdc_content_menu_target((array) $item, utdc_content_state());
        if (!$to) {
            continue;
        }
        $url = match ($to['menu-item-type']) {
            'post_type' => (string) get_permalink((int) $to['menu-item-object-id']),
            'taxonomy' => (string) get_term_link((int) $to['menu-item-object-id'], 'category'),
            default => $to['menu-item-url'],
        };
        $out[] = utdc_menu_item($to['menu-item-title'], $url, utdc_menu_shipped((array) ($item['children'] ?? array())), (string) ($item['classes'] ?? ''));
    }
    return $out;
}

function utdc_menu_item(string $label, string $url, array $kids, string $class): array
{
    return array('label' => $label, 'url' => $url, 'here' => utdc_menu_here($url) || in_array(true, array_column($kids, 'here'), true), 'kids' => $kids, 'class' => $class);
}

function utdc_menu_path(string $url): string
{
    return '/' . ltrim(trailingslashit((string) wp_parse_url($url, PHP_URL_PATH)), '/');
}

function utdc_request_path(): string
{
    $path = '/' . ltrim((string) wp_parse_url(wp_unslash((string) ($_SERVER['REQUEST_URI'] ?? '/')), PHP_URL_PATH), '/');
    $base = untrailingslashit((string) wp_parse_url(home_url('/'), PHP_URL_PATH));
    return $base !== '' && str_starts_with($path . '/', $base . '/') ? '/' . ltrim(substr($path, strlen($base)), '/') : $path;
}

function utdc_menu_here(string $url): bool
{
    static $here = null;
    $here ??= array(utdc_menu_path((string) ($_SERVER['REQUEST_URI'] ?? '/')), array_map('utdc_menu_path', (array) apply_filters('utdc_menu_section', array())));
    if ($url === '' || $url[0] === '#' || str_contains($url, '#')) {
        return false;
    }
    $path = utdc_menu_path($url);
    $home = utdc_menu_path(home_url('/'));
    return $path === $here[0] || in_array($path, $here[1], true) || ($path !== $home && !$here[1] && str_starts_with($here[0], $path));
}

function utdc_menu_links(string $place, string $class = ''): string
{
    $html = '';
    foreach (utdc_menu($place) as $item) {
        $html .= '<a' . ($class !== '' ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>' . esc_html($item['label']) . '</a>';
    }
    return $html;
}
