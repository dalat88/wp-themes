<?php
defined('ABSPATH') || exit;
$blu_part = $args['side'] ?? 'all';
if (is_active_sidebar('blu-side')) {
    dynamic_sidebar('blu-side');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $blu_part));
}
