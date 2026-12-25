<?php
defined('ABSPATH') || exit;
$knkq_part = $args['side'] ?? 'all';
if (is_active_sidebar('knkq-beside')) {
    dynamic_sidebar('knkq-beside');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $knkq_part));
}
