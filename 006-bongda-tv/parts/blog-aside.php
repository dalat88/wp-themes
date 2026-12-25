<?php
defined('ABSPATH') || exit;
$bdtv_part = $args['side'] ?? 'all';
if (is_active_sidebar('bdtv-side')) {
    dynamic_sidebar('bdtv-side');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $bdtv_part));
}
