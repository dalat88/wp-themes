<?php
defined('ABSPATH') || exit;
$bdhh_part = $args['side'] ?? 'all';
if (is_active_sidebar('bdhh-side')) {
    dynamic_sidebar('bdhh-side');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $bdhh_part));
}
