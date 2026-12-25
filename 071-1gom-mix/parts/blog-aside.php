<?php
defined('ABSPATH') || exit;
$gomx_part = $args['side'] ?? 'all';
if (is_active_sidebar('gomx-edge')) {
    dynamic_sidebar('gomx-edge');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $gomx_part));
}
