<?php
defined('ABSPATH') || exit;
$ccb_part = $args['side'] ?? 'all';
if (is_active_sidebar('ccb-side')) {
    dynamic_sidebar('ccb-side');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $ccb_part));
}
