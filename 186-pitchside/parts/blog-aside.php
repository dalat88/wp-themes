<?php
defined('ABSPATH') || exit;
$ps_part = $args['side'] ?? 'all';
if (is_active_sidebar('ps-side')) {
    dynamic_sidebar('ps-side');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $ps_part));
}
