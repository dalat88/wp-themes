<?php
defined('ABSPATH') || exit;

get_header();
while (have_posts()) {
    the_post();
    load_template(get_stylesheet_directory() . '/parts/entry-single.php', false);
}
get_footer();
