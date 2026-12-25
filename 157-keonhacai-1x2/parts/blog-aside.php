<?php
defined('ABSPATH') || exit;
$knmw_part = $args['side'] ?? 'all';
if (is_active_sidebar('knmw-beside')) {
    dynamic_sidebar('knmw-beside');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $knmw_part));
}
