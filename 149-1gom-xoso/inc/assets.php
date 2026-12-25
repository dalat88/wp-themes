<?php
defined('ABSPATH') || exit;

function goxs_asset_url(string $path): string
{
    return goxs_theme_file_url('assets/' . ltrim($path, '/'));
}

add_action('wp_enqueue_scripts', function () {
    foreach (array('generate-style', 'generate-style-grid', 'generate-mobile-style', 'generate-child', 'generate-font-icons', 'generate-widget-areas', 'generate-main') as $handle) {
        wp_dequeue_style($handle);
    }
    foreach (array('generate-menu', 'generate-navigation-search', 'generate-back-to-top', 'generate-classlist', 'generate-dropdown-click', 'generate-a11y') as $handle) {
        wp_dequeue_script($handle);
    }
    wp_enqueue_style('goxs-fonts', goxs_asset_url('css/fonts.css'), array(), null);
    wp_enqueue_style('goxs-app', goxs_asset_url('css/app.css'), array('goxs-fonts'), null);
    is_readable(get_stylesheet_directory() . '/assets/css/shell.css') && wp_enqueue_style('goxs-framebox', goxs_asset_url('css/shell.css'), array('goxs-app'), null);
    wp_enqueue_script('goxs-app', goxs_asset_url('js/app.js'), array(), null, array('in_footer' => true, 'strategy' => 'defer'));
    $cfg = array('rest' => esc_url_raw(rest_url('goxs/v1/scores')), 'api' => esc_url_raw(rest_url('goxs/v1/')), 'interval' => 30000);
    if (goxs_ctx()['view'] === 'stream') {
        $cfg += array(
            'streams' => esc_url_raw(rest_url('goxs/v1/streams')),
            'hls' => goxs_asset_url('vendor/hls.light.js'),
        );
    }
    wp_localize_script('goxs-app', 'GOXS_CFG', $cfg);
}, 20);

add_action('after_setup_theme', fn () => remove_action('wp_head', 'generate_add_viewport', 1), 30);

add_action('wp_head', function () {
    echo '<link rel="preconnect" href="' . esc_url(GOXS_Media::origin()) . '">' . "\n";
    $ctx = goxs_ctx();
    if ($ctx['view'] === 'stream' && !empty($ctx['data']['current']['streams'])) {
        foreach (array_unique(array_filter(array_map(fn ($s) => wp_parse_url((string) $s['url'], PHP_URL_HOST), $ctx['data']['current']['streams']))) as $host) {
            echo '<link rel="preconnect" href="https://' . esc_attr($host) . '" crossorigin>' . "\n";
        }
        echo '<link rel="preload" href="' . esc_url(goxs_asset_url('vendor/hls.light.js')) . '" as="script">' . "\n";
    }
    echo '<meta name="theme-color" content="' . esc_attr(goxs_design('header')) . '">' . "\n";
}, 1);
