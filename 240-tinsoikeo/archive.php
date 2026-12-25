<?php
defined('ABSPATH') || exit;
get_template_part('parts/post-loop', null, array('title' => wp_strip_all_tags(get_the_archive_title()), 'lead' => wp_strip_all_tags(get_the_archive_description())));
