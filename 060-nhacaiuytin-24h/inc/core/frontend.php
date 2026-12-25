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

function nch_head_icons(): void
{
    if (has_site_icon()) {
        return;
    }
    echo '<link rel="icon" href="' . esc_url(nch_theme_file_url('assets/img/favicon.ico')) . '" sizes="48x48">' . "\n";
    echo '<link rel="icon" href="' . esc_url(nch_theme_file_url('assets/img/favicon-192.png')) . '" sizes="192x192" type="image/png">' . "\n";
    echo '<link rel="apple-touch-icon" href="' . esc_url(nch_theme_file_url('assets/img/favicon-180.png')) . '">' . "\n";
}
add_action('wp_head', 'nch_head_icons', 2);
add_action('login_head', 'nch_head_icons');
add_action('admin_head', 'nch_head_icons');

add_action('do_favicon', function () {
    if (!has_site_icon()) {
        wp_redirect(nch_theme_file_url('assets/img/favicon.ico'), 301);
        exit;
    }
}, 1);

function nch_plain_src($src)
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
    $version = nch_asset_version(substr($rel, 0, strcspn($rel, '?#')));
    return $version === '' ? $src : add_query_arg('v', $version, $src);
}
add_filter('style_loader_src', 'nch_plain_src', 1001);
add_filter('script_loader_src', 'nch_plain_src', 1001);

function nch_theme_file_url(string $rel): string
{
    $rel = ltrim($rel, '/');
    $version = nch_asset_version($rel);
    return get_stylesheet_directory_uri() . '/' . $rel . ($version === '' ? '' : '?v=' . $version);
}

function nch_asset_version(string $rel): string
{
    static $versions = array (
  'assets/css/admin-design.css' => 'af347da5832d',
  'assets/css/admin.css' => '695ad3b2d6de',
  'assets/css/app.css' => 'b629e16e8957',
  'assets/css/auth.css' => '6003ca6899bd',
  'assets/css/fonts.css' => '2128f5c397d6',
  'assets/css/login.css' => '9e58b47da86d',
  'assets/css/market.css' => '1620b8f34204',
  'assets/css/member.css' => '6560b6e15a8a',
  'assets/css/shell.css' => '14ab4bde95cd',
  'assets/css/visits.css' => 'f123bceeb848',
  'assets/js/a11y.js' => '9e0c305c939b',
  'assets/js/admin-design.js' => '5c1b84f4a6df',
  'assets/js/admin.js' => 'eac14555a466',
  'assets/js/app.js' => 'e82f6743050d',
  'assets/js/auth.js' => '123172fc355c',
  'assets/js/market.js' => '44b4e87bfdec',
  'assets/js/media.js' => 'c566d3a85ab5',
  'assets/js/member.js' => '527689c27306',
  'assets/js/mode.js' => 'facaf274fe1c',
  'assets/js/visits.js' => 'e35b351ef26d',
  'assets/vendor/hls.light.js' => '382d67968b32',
);
    return $versions[$rel] ?? '';
}

function nch_config_id(string $name): string
{
    $kebab = strtolower((string) preg_replace(array('/([a-z0-9])([A-Z])/', '/[^A-Za-z0-9]+/'), array('$1-$2', '-'), $name));
    return trim($kebab, '-') . '-data';
}

function nch_config_take(): array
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
add_action('wp_print_scripts', 'nch_config_take', 1);
add_action('wp_print_footer_scripts', 'nch_config_take', 1);

add_filter('script_loader_tag', function ($tag, $handle) {
    if (is_admin()) {
        return $tag;
    }
    $blocks = '';
    foreach (nch_config_take()[$handle] ?? array() as $name => $json) {
        $blocks .= '<script type="application/json" id="' . esc_attr(nch_config_id($name)) . '">'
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
        wp_enqueue_script('nch-a11y', nch_theme_file_url('assets/js/a11y.js'), array(), null, array('in_footer' => true, 'strategy' => 'defer'));
    });
});
