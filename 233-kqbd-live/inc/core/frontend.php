<?php
defined('ABSPATH') || exit;

foreach (array(
    array('wp_head', 'wp_generator', 10),
    array('wp_head', 'rsd_link', 10),
    array('wp_head', 'wlwmanifest_link', 10),
    array('wp_head', 'wp_shortlink_wp_head', 10),
    array('wp_head', 'rest_output_link_wp_head', 10),
    array('wp_head', 'wp_oembed_add_discovery_links', 10),
    array('wp_head', 'wp_oembed_add_host_js', 10),
    array('wp_head', 'feed_links_extra', 3),
    array('wp_head', 'adjacent_posts_rel_link_wp_head', 10),
    array('wp_head', 'print_emoji_detection_script', 7),
    array('wp_print_styles', 'print_emoji_styles', 10),
    array('wp_head', 'wp_print_font_faces', 50),
    array('wp_head', 'wp_print_font_faces_from_style_variations', 50),
    array('wp_enqueue_scripts', 'wp_enqueue_global_styles', 10),
    array('wp_footer', 'wp_enqueue_global_styles', 1),
    array('wp_footer', 'wp_enqueue_stored_styles', 1),
    array('wp_body_open', 'wp_global_styles_render_svg_filters', 10),
    array('template_redirect', 'rest_output_link_header', 11),
    array('template_redirect', 'wp_shortlink_header', 11),
) as [$hook, $fn, $priority]) {
    remove_action($hook, $fn, $priority);
}
add_filter('wp_speculation_rules_configuration', '__return_null');
add_filter('wp_img_tag_add_auto_sizes', '__return_false');
add_filter('emoji_svg_url', '__return_false');
add_filter('feed_links_show_comments_feed', '__return_false');
add_filter('should_load_separate_core_block_assets', '__return_false');
add_filter('wp_resource_hints', function ($urls, $relation) {
    return $relation === 'dns-prefetch' ? array() : $urls;
}, 10, 2);

add_action('after_setup_theme', function () {
    remove_action('wp_head', 'generate_pingback_header');
}, 30);

add_action('wp_enqueue_scripts', function () {
    foreach (array('wp-block-library', 'wp-block-library-theme', 'classic-theme-styles', 'global-styles', 'core-block-supports') as $handle) {
        wp_dequeue_style($handle);
    }
}, 100);

function kql_head_icons(): void
{
    if (has_site_icon()) {
        return;
    }
    echo '<link rel="icon" href="' . esc_url(kql_theme_file_url('assets/img/favicon.ico')) . '" sizes="48x48">' . "\n";
    echo '<link rel="icon" href="' . esc_url(kql_theme_file_url('assets/img/favicon-192.png')) . '" sizes="192x192" type="image/png">' . "\n";
    echo '<link rel="apple-touch-icon" href="' . esc_url(kql_theme_file_url('assets/img/favicon-180.png')) . '">' . "\n";
}
add_action('wp_head', 'kql_head_icons', 2);
add_action('login_head', 'kql_head_icons');
add_action('admin_head', 'kql_head_icons');

add_action('do_favicon', function () {
    if (!has_site_icon()) {
        wp_redirect(kql_theme_file_url('assets/img/favicon.ico'), 301);
        exit;
    }
}, 1);

function kql_plain_src($src)
{
    if (!is_string($src)) {
        return $src;
    }
    if (str_contains($src, 'ver=') && !is_admin()) {
        $src = remove_query_arg('ver', $src);
    }
    if (!str_contains($src, '/assets/') || str_contains($src, '?v=')) {
        return $src;
    }
    $base = get_stylesheet_directory_uri() . '/';
    if (!str_starts_with($src, $base)) {
        return $src;
    }
    $rel = substr($src, strlen($base));
    $version = kql_asset_version(substr($rel, 0, strcspn($rel, '?#')));
    return $version === '' ? $src : add_query_arg('v', $version, $src);
}
add_filter('style_loader_src', 'kql_plain_src', 1001);
add_filter('script_loader_src', 'kql_plain_src', 1001);

function kql_theme_file_url(string $rel): string
{
    $rel = ltrim($rel, '/');
    $version = kql_asset_version($rel);
    return get_stylesheet_directory_uri() . '/' . $rel . ($version === '' ? '' : '?v=' . $version);
}

function kql_asset_version(string $rel): string
{
    static $versions = array (
  'assets/css/admin-design.css' => '1f888ee07e28',
  'assets/css/admin.css' => 'c4a811940b59',
  'assets/css/app.css' => '827707895d8e',
  'assets/css/auth.css' => '1a981536421f',
  'assets/css/fonts.css' => '0561f0cb43d5',
  'assets/css/login.css' => 'ca09723d5757',
  'assets/css/market.css' => '5e63cf13cfc8',
  'assets/css/member.css' => '758ea39d0ff0',
  'assets/css/shell.css' => '7931e9802489',
  'assets/css/visits.css' => '6f2e71da3aac',
  'assets/js/a11y.js' => '9e0c305c939b',
  'assets/js/admin-design.js' => 'f14ab337adcd',
  'assets/js/admin.js' => '7df064ca31c3',
  'assets/js/app.js' => '52638e6ce5d7',
  'assets/js/auth.js' => 'bb5ad8cfcefd',
  'assets/js/market.js' => 'cac788d7f3d4',
  'assets/js/media.js' => '4da44d08d23f',
  'assets/js/member.js' => '41a1e72b4c6e',
  'assets/js/mode.js' => '622c4433da96',
  'assets/js/visits.js' => 'e35b351ef26d',
  'assets/vendor/hls.light.js' => '382d67968b32',
);
    return $versions[$rel] ?? '';
}

function kql_config_id(string $name): string
{
    $kebab = strtolower((string) preg_replace(array('/([a-z0-9])([A-Z])/', '/[^A-Za-z0-9]+/'), array('$1-$2', '-'), $name));
    return trim($kebab, '-') . '-data';
}

function kql_config_take(): array
{
    static $taken = array();
    if (is_admin()) {
        return $taken;
    }
    $scripts = wp_scripts();
    foreach ($scripts->registered as $handle => $dep) {
        $data = $dep->extra['data'] ?? '';
        if ($data === '') {
            continue;
        }
        $kept = array();
        foreach (preg_split('/\n(?=var\s)/', $data) as $line) {
            if (preg_match('/^\s*var\s+([A-Za-z_$][\w$]*)\s*=\s*(.*?);?\s*(?:\/\/# sourceURL=\S*\s*)?$/s', $line, $m) && json_decode($m[2]) !== null) {
                $taken[$handle][$m[1]] = $m[2];
            } else {
                $kept[] = $line;
            }
        }
        $scripts->add_data($handle, 'data', implode("\n", $kept));
    }
    return $taken;
}
add_action('wp_print_scripts', 'kql_config_take', 1);
add_action('wp_print_footer_scripts', 'kql_config_take', 1);

add_filter('script_loader_tag', function ($tag, $handle) {
    if (is_admin()) {
        return $tag;
    }
    $blocks = '';
    foreach (kql_config_take()[$handle] ?? array() as $name => $json) {
        $blocks .= '<script type="application/json" id="' . esc_attr(kql_config_id($name)) . '">'
            . wp_json_encode(json_decode($json), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . "</script>\n";
    }
    return $blocks . $tag;
}, 10, 2);

add_action('template_redirect', function () {
    if (has_action('wp_footer', 'generate_do_a11y_scripts') === false || !apply_filters('generate_print_a11y_script', true)) {
        return;
    }
    remove_action('wp_footer', 'generate_do_a11y_scripts');
    add_action('wp_enqueue_scripts', function () {
        wp_enqueue_script('kql-a11y', kql_theme_file_url('assets/js/a11y.js'), array(), null, array('in_footer' => true, 'strategy' => 'defer'));
    });
});
