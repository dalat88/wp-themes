<?php
defined('ABSPATH') || exit;
$knpr_part = $args['side'] ?? 'all';
if (is_active_sidebar('knpr-sidepart')) {
    dynamic_sidebar('knpr-sidepart');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $knpr_part));
}
