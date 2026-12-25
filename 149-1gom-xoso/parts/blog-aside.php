<?php
defined('ABSPATH') || exit;
$goxs_part = $args['side'] ?? 'all';
if (is_active_sidebar('goxs-beside')) {
    dynamic_sidebar('goxs-beside');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $goxs_part));
}
