<?php
defined('ABSPATH') || exit;
$bds_part = $args['side'] ?? 'all';
if (is_active_sidebar('bds-side')) {
    dynamic_sidebar('bds-side');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $bds_part));
}
