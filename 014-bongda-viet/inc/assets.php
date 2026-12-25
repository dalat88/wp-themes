<?php
defined('ABSPATH') || exit;

function bdvn_asset_url(string $path): string
{
    return bdvn_theme_file_url('assets/' . ltrim($path, '/'));
}

add_action('wp_enqueue_scripts', function () {
    foreach (array('generate-style', 'generate-style-grid', 'generate-mobile-style', 'generate-child', 'generate-font-icons', 'generate-widget-areas', 'generate-main') as $handle) {
        wp_dequeue_style($handle);
    }
    foreach (array('generate-menu', 'generate-navigation-search', 'generate-back-to-top', 'generate-classlist', 'generate-dropdown-click', 'generate-a11y') as $handle) {
        wp_dequeue_script($handle);
    }
    wp_enqueue_style('bdvn-fonts', bdvn_asset_url('css/fonts.css'), array(), null);
    wp_enqueue_style('bdvn-app', bdvn_asset_url('css/app.css'), array('bdvn-fonts'), null);
    is_readable(get_stylesheet_directory() . '/assets/css/shell.css') && wp_enqueue_style('bdvn-hull', bdvn_asset_url('css/shell.css'), array('bdvn-app'), null);
    wp_enqueue_script('bdvn-app', bdvn_asset_url('js/app.js'), array(), null, array('in_footer' => true, 'strategy' => 'defer'));
    $cfg = array('rest' => esc_url_raw(rest_url('bdvn/v1/scores')), 'api' => esc_url_raw(rest_url('bdvn/v1/')), 'interval' => 30000);
    if (bdvn_ctx()['view'] === 'stream') {
        $cfg += array(
            'streams' => esc_url_raw(rest_url('bdvn/v1/streams')),
            'hls' => bdvn_asset_url('vendor/hls.light.js'),
        );
    }
    wp_localize_script('bdvn-app', 'BDVN_CFG', $cfg);
}, 20);

add_action('after_setup_theme', fn () => remove_action('wp_head', 'generate_add_viewport', 1), 30);

add_action('wp_head', function () {
    echo '<link rel="preconnect" href="' . esc_url(BDVN_Media::origin()) . '">' . "\n";
    $ctx = bdvn_ctx();
    if ($ctx['view'] === 'stream' && !empty($ctx['data']['current']['streams'])) {
        foreach (array_unique(array_filter(array_map(fn ($s) => wp_parse_url((string) $s['url'], PHP_URL_HOST), $ctx['data']['current']['streams']))) as $host) {
            echo '<link rel="preconnect" href="https://' . esc_attr($host) . '" crossorigin>' . "\n";
        }
        echo '<link rel="preload" href="' . esc_url(bdvn_asset_url('vendor/hls.light.js')) . '" as="script">' . "\n";
    }
    echo '<meta name="theme-color" content="' . esc_attr(bdvn_design('header')) . '">' . "\n";
}, 1);
