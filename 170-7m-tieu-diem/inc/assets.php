<?php
defined('ABSPATH') || exit;

add_action('wp_head', static function () {
    foreach (['latin', 'vietnamese'] as $subset) {
        printf('<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url(get_stylesheet_directory_uri() . "/assets/fonts/inter-$subset.woff2"));
    }
}, 1);

add_action('wp_enqueue_scripts', static function () {
    $uri = get_stylesheet_directory_uri();

    wp_enqueue_style('m7-font', "$uri/assets/css/fonts.css", [], null);
    wp_enqueue_style('m7-app', "$uri/assets/css/app.css", ['generate-style'], null);
    wp_enqueue_style('m7-skin', "$uri/assets/css/skin.css", ['m7-app'], null);
    wp_enqueue_script('m7-theme-mode', "$uri/assets/js/theme-mode.js", [], null, ['in_footer' => false]);
    wp_enqueue_script('m7-app', "$uri/assets/js/app.js", [], null, ['strategy' => 'defer', 'in_footer' => true]);
    wp_localize_script('m7-app', 'SVTD', [
        'rest' => esc_url_raw(rest_url('7m-tieu-diem/v1/')),
        'today' => svtd_day(),
    ]);
    if (svtd_route() === 'stream' && svtd_can_play_stream()) {
        wp_enqueue_script('m7-hls', "$uri/assets/vendor/hls.light.js", [], null, ['strategy' => 'defer', 'in_footer' => true]);
    }
}, 20);

add_action('wp_enqueue_scripts', static function () {
    remove_action('wp_enqueue_scripts', 'generate_enqueue_dynamic_css', 50);
}, 1);

add_action('wp_enqueue_scripts', static fn () => wp_dequeue_style('generate-child'), 100);

add_filter('wp_resource_hints', static function ($urls, $type) {
    if ($type === 'preconnect') {
        $urls[] = ['href' => untrailingslashit(SVTD_IMG)];
    }
    return $urls;
}, 10, 2);
