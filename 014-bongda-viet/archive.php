<?php
defined('ABSPATH') || exit;
$description = wp_strip_all_tags(get_the_archive_description());
get_template_part('parts/post-loop', null, array(
    'title' => wp_strip_all_tags(get_the_archive_title()),
    'lead' => is_category() ? '' : $description,
    'category_copy' => is_category() && !is_paged() ? $description : '',
));
