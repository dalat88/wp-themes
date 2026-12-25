<?php
defined('ABSPATH') || exit;
$gosc_part = $args['side'] ?? 'all';
if (is_active_sidebar('gosc-side')) {
    dynamic_sidebar('gosc-side');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $gosc_part));
}
