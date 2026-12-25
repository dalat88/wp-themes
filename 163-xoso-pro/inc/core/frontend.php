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

function xp_head_icons(): void
{
    if (has_site_icon()) {
        return;
    }
    echo '<link rel="icon" href="' . esc_url(xp_theme_file_url('assets/img/favicon.ico')) . '" sizes="48x48">' . "\n";
    echo '<link rel="icon" href="' . esc_url(xp_theme_file_url('assets/img/favicon-192.png')) . '" sizes="192x192" type="image/png">' . "\n";
    echo '<link rel="apple-touch-icon" href="' . esc_url(xp_theme_file_url('assets/img/favicon-180.png')) . '">' . "\n";
}
add_action('wp_head', 'xp_head_icons', 2);
add_action('login_head', 'xp_head_icons');
add_action('admin_head', 'xp_head_icons');

add_action('do_favicon', function () {
    if (!has_site_icon()) {
        wp_redirect(xp_theme_file_url('assets/img/favicon.ico'), 301);
        exit;
    }
}, 1);

function xp_plain_src($src)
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
    $version = xp_asset_version(substr($rel, 0, strcspn($rel, '?#')));
    return $version === '' ? $src : add_query_arg('v', $version, $src);
}
add_filter('style_loader_src', 'xp_plain_src', 1001);
add_filter('script_loader_src', 'xp_plain_src', 1001);

function xp_theme_file_url(string $rel): string
{
    $rel = ltrim($rel, '/');
    $version = xp_asset_version($rel);
    return get_stylesheet_directory_uri() . '/' . $rel . ($version === '' ? '' : '?v=' . $version);
}

function xp_asset_version(string $rel): string
{
    static $versions = array (
  'assets/css/admin-seo.css' => 'de5d0a5048a5',
  'assets/css/admin.css' => '64044fd63ce4',
  'assets/css/auth.css' => '98131abc8965',
  'assets/css/login.css' => 'e1766e217a02',
  'assets/css/member.css' => '2056ef90869f',
  'assets/css/sidebar-presentation.css' => 'f49dc53777b3',
  'assets/css/statistics-40.css' => '055306c4510a',
  'assets/css/theme-consistency.css' => '6b416e5f03d9',
  'assets/css/visits.css' => '72beeb15aa50',
  'assets/css/xoso-archive.css' => 'a38b70d20911',
  'assets/css/xoso-cau-tools.css' => '2b6888bf9a8c',
  'assets/css/xoso-cau.css' => '1409ad779223',
  'assets/css/xoso-dream.css' => '7a87f06eb025',
  'assets/css/xoso-header.css' => 'e85dec9fb738',
  'assets/css/xoso-layout.css' => 'f9d6d088f04c',
  'assets/css/xoso-live.css' => 'e3c4b11cb9bd',
  'assets/css/xoso-prediction.css' => '4e29a8906f3c',
  'assets/css/xoso-print-ticket.css' => '2c043f0e53aa',
  'assets/css/xoso-region.css' => '3f553c970f0f',
  'assets/css/xoso-result-book.css' => 'e3165639d4fc',
  'assets/css/xoso-stats.css' => '4a5378cbe7c0',
  'assets/css/xoso-taxonomy.css' => 'b3951c78c3a1',
  'assets/css/xoso-trial.css' => 'aa93343dd184',
  'assets/css/xoso-utilities.css' => 'e42326a7e302',
  'assets/js/a11y.js' => '9e0c305c939b',
  'assets/js/admin-look.js' => '9c1a1f7022be',
  'assets/js/admin-seo.js' => 'f8ab5bcf827d',
  'assets/js/admin.js' => '77d9584aa170',
  'assets/js/auth.js' => '05435b0aa33c',
  'assets/js/member.js' => '92bf127f4858',
  'assets/js/result-print.js' => '2210184d00fb',
  'assets/js/sidebar-calendar.js' => '1e0cbf7beae1',
  'assets/js/statistics-40.js' => '9a3fe258172f',
  'assets/js/visits.js' => 'e35b351ef26d',
  'assets/js/xoso-dream.js' => '7bdfc3f2d018',
  'assets/js/xoso-header.js' => '7372431735b2',
  'assets/js/xoso-live.js' => '5c6a435404ab',
  'assets/js/xoso-print-ticket.js' => 'bcf5609f514d',
  'assets/js/xoso-region.js' => '287201b50238',
  'assets/js/xoso-result-zoom.js' => '751d11714e0d',
  'assets/js/xoso-stats.js' => '3e8a374addae',
  'assets/js/xoso-trial.js' => 'b1a625adee36',
  'assets/js/xoso-utilities.js' => 'd1e61884beea',
);
    return $versions[$rel] ?? '';
}

function xp_config_id(string $name): string
{
    $kebab = strtolower((string) preg_replace(array('/([a-z0-9])([A-Z])/', '/[^A-Za-z0-9]+/'), array('$1-$2', '-'), $name));
    return trim($kebab, '-') . '-data';
}

function xp_config_take(): array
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
add_action('wp_print_scripts', 'xp_config_take', 1);
add_action('wp_print_footer_scripts', 'xp_config_take', 1);

add_filter('script_loader_tag', function ($tag, $handle) {
    if (is_admin()) {
        return $tag;
    }
    $blocks = '';
    foreach (xp_config_take()[$handle] ?? array() as $name => $json) {
        $blocks .= '<script type="application/json" id="' . esc_attr(xp_config_id($name)) . '">'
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
        wp_enqueue_script('xp-a11y', xp_theme_file_url('assets/js/a11y.js'), array(), null, array('in_footer' => true, 'strategy' => 'defer'));
    });
});
