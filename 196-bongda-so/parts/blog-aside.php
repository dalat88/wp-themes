<?php
defined('ABSPATH') || exit;
$bdso_part = $args['side'] ?? 'all';
if (is_active_sidebar('bdso-side')) {
    dynamic_sidebar('bdso-side');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $bdso_part));
}
