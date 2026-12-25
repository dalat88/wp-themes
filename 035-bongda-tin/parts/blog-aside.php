<?php
defined('ABSPATH') || exit;
$bdtn_part = $args['side'] ?? 'all';
if (is_active_sidebar('bdtn-side')) {
    dynamic_sidebar('bdtn-side');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $bdtn_part));
}
