<?php
defined('ABSPATH') || exit;
$knl_part = $args['side'] ?? 'all';
if (is_active_sidebar('knl-lateral')) {
    dynamic_sidebar('knl-lateral');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $knl_part));
}
