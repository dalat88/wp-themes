<?php
defined('ABSPATH') || exit;
$mcn_part = $args['side'] ?? 'all';
if (is_active_sidebar('mcn-side')) {
    dynamic_sidebar('mcn-side');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $mcn_part));
}
