<?php
defined('ABSPATH') || exit;
$gl_part = $args['side'] ?? 'all';
if (is_active_sidebar('gl-side')) {
    dynamic_sidebar('gl-side');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $gl_part));
}
