<?php
defined('ABSPATH') || exit;
$bdli_part = $args['side'] ?? 'all';
if (is_active_sidebar('bdli-side')) {
    dynamic_sidebar('bdli-side');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $bdli_part));
}
