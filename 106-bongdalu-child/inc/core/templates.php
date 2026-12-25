<?php
defined('ABSPATH') || exit;

add_filter('generate_do_template_part', function ($do, $template) {
    if (!$do) {
        return $do;
    }
    if ($template === 'none') {
        $files = array('parts/entry-none.php');
    } else {
        $name = in_array($template, array('index', 'archive'), true) ? (string) get_post_format() : (string) $template;
        $files = array_filter(array($name !== '' ? 'parts/entry-' . sanitize_key($name) . '.php' : '', 'parts/entry.php'));
    }
    foreach ($files as $file) {
        if (is_file(get_stylesheet_directory() . '/' . $file)) {
            load_template(get_stylesheet_directory() . '/' . $file, false);
            return false;
        }
    }
    return $do;
}, 10, 2);
