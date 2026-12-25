<?php
defined('ABSPATH') || exit;
$bzcl_part = $args['side'] ?? 'all';
if (is_active_sidebar('bzcl-side')) {
    dynamic_sidebar('bzcl-side');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $bzcl_part));
}
