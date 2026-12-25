<?php
defined('ABSPATH') || exit;

get_header();
if (!in_array(s234_view()['view'], array('', 'doc'), true)) {
    load_template(get_stylesheet_directory() . '/templates/view.php', false);
} else {
    while (have_posts()) {
        the_post();
        load_template(get_stylesheet_directory() . '/parts/entry-page.php', false);
    }
}
get_footer();
