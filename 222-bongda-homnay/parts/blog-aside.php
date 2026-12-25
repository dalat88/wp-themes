<?php
defined('ABSPATH') || exit;
$bdhn_part = $args['side'] ?? 'all';
if (is_active_sidebar('bdhn-side')) {
    dynamic_sidebar('bdhn-side');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $bdhn_part));
}
