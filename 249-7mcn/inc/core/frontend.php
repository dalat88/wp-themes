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

function mcn_head_icons(): void
{
    if (has_site_icon()) {
        return;
    }
    echo '<link rel="icon" href="' . esc_url(mcn_theme_file_url('assets/img/favicon.ico')) . '" sizes="48x48">' . "\n";
    echo '<link rel="icon" href="' . esc_url(mcn_theme_file_url('assets/img/favicon-192.png')) . '" sizes="192x192" type="image/png">' . "\n";
    echo '<link rel="apple-touch-icon" href="' . esc_url(mcn_theme_file_url('assets/img/favicon-180.png')) . '">' . "\n";
}
add_action('wp_head', 'mcn_head_icons', 2);
add_action('login_head', 'mcn_head_icons');
add_action('admin_head', 'mcn_head_icons');

add_action('do_favicon', function () {
    if (!has_site_icon()) {
        wp_redirect(mcn_theme_file_url('assets/img/favicon.ico'), 301);
        exit;
    }
}, 1);

function mcn_plain_src($src)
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
    $version = mcn_asset_version(substr($rel, 0, strcspn($rel, '?#')));
    return $version === '' ? $src : add_query_arg('v', $version, $src);
}
add_filter('style_loader_src', 'mcn_plain_src', 1001);
add_filter('script_loader_src', 'mcn_plain_src', 1001);

function mcn_theme_file_url(string $rel): string
{
    $rel = ltrim($rel, '/');
    $version = mcn_asset_version($rel);
    return get_stylesheet_directory_uri() . '/' . $rel . ($version === '' ? '' : '?v=' . $version);
}

function mcn_asset_version(string $rel): string
{
    static $versions = array (
  'assets/css/admin-design.css' => '830ad002e928',
  'assets/css/admin.css' => '0ffe05043e00',
  'assets/css/app.css' => 'fdca97180721',
  'assets/css/auth.css' => '07a4ce0826df',
  'assets/css/fonts.css' => '226c086db05b',
  'assets/css/login.css' => '58be11086c8d',
  'assets/css/market.css' => '2fb340223b9d',
  'assets/css/member.css' => '9deababd2755',
  'assets/css/shell.css' => '4a159e8da5e8',
  'assets/css/visits.css' => '30abf924c497',
  'assets/js/a11y.js' => '9e0c305c939b',
  'assets/js/admin-design.js' => 'd9d4c5b58ba4',
  'assets/js/admin.js' => '5893995acc42',
  'assets/js/app.js' => '75e27e7b93be',
  'assets/js/auth.js' => 'c85dc64a99ce',
  'assets/js/market.js' => 'c9e45550cfea',
  'assets/js/media.js' => '403ded08bb46',
  'assets/js/member.js' => '6b5f38ff6ad2',
  'assets/js/mode.js' => 'cceca145221f',
  'assets/js/visits.js' => 'e35b351ef26d',
  'assets/vendor/hls.light.js' => '382d67968b32',
);
    return $versions[$rel] ?? '';
}

function mcn_config_id(string $name): string
{
    $kebab = strtolower((string) preg_replace(array('/([a-z0-9])([A-Z])/', '/[^A-Za-z0-9]+/'), array('$1-$2', '-'), $name));
    return trim($kebab, '-') . '-data';
}

function mcn_config_take(): array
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
add_action('wp_print_scripts', 'mcn_config_take', 1);
add_action('wp_print_footer_scripts', 'mcn_config_take', 1);

add_filter('script_loader_tag', function ($tag, $handle) {
    if (is_admin()) {
        return $tag;
    }
    $blocks = '';
    foreach (mcn_config_take()[$handle] ?? array() as $name => $json) {
        $blocks .= '<script type="application/json" id="' . esc_attr(mcn_config_id($name)) . '">'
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
        wp_enqueue_script('mcn-a11y', mcn_theme_file_url('assets/js/a11y.js'), array(), null, array('in_footer' => true, 'strategy' => 'defer'));
    });
});
