<?php
defined('ABSPATH') || exit;

function tsh_asset_url(string $path): string
{
    return tsh_theme_file_url('assets/' . ltrim($path, '/'));
}

add_action('wp_enqueue_scripts', function () {
    foreach (array('generate-style', 'generate-style-grid', 'generate-mobile-style', 'generate-child', 'generate-font-icons', 'generate-widget-areas', 'generate-main') as $handle) {
        wp_dequeue_style($handle);
    }
    foreach (array('generate-menu', 'generate-navigation-search', 'generate-back-to-top', 'generate-classlist', 'generate-dropdown-click', 'generate-a11y') as $handle) {
        wp_dequeue_script($handle);
    }
    wp_enqueue_style('tsh-fonts', tsh_asset_url('css/fonts.css'), array(), null);
    wp_enqueue_style('tsh-app', tsh_asset_url('css/app.css'), array('tsh-fonts'), null);
    is_readable(get_stylesheet_directory() . '/assets/css/shell.css') && wp_enqueue_style('tsh-framebox', tsh_asset_url('css/shell.css'), array('tsh-app'), null);
    wp_enqueue_script('tsh-app', tsh_asset_url('js/app.js'), array(), null, array('in_footer' => true, 'strategy' => 'defer'));
    $cfg = array('rest' => esc_url_raw(rest_url('tsh/v1/scores')), 'api' => esc_url_raw(rest_url('tsh/v1/')), 'interval' => 30000);
    if (tsh_ctx()['view'] === 'stream') {
        $cfg += array(
            'streams' => esc_url_raw(rest_url('tsh/v1/streams')),
            'hls' => tsh_asset_url('vendor/hls.light.js'),
        );
    }
    wp_localize_script('tsh-app', 'TSH_CFG', $cfg);
}, 20);

add_action('after_setup_theme', fn () => remove_action('wp_head', 'generate_add_viewport', 1), 30);

add_action('wp_head', function () {
    echo '<link rel="preconnect" href="' . esc_url(TSH_Media::origin()) . '">' . "\n";
    $ctx = tsh_ctx();
    if ($ctx['view'] === 'stream' && !empty($ctx['data']['current']['streams'])) {
        foreach (array_unique(array_filter(array_map(fn ($s) => wp_parse_url((string) $s['url'], PHP_URL_HOST), $ctx['data']['current']['streams']))) as $host) {
            echo '<link rel="preconnect" href="https://' . esc_attr($host) . '" crossorigin>' . "\n";
        }
        echo '<link rel="preload" href="' . esc_url(tsh_asset_url('vendor/hls.light.js')) . '" as="script">' . "\n";
    }
    echo '<meta name="theme-color" content="' . esc_attr(tsh_design('header')) . '">' . "\n";
}, 1);
