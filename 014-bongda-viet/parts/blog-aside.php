<?php
defined('ABSPATH') || exit;
$bdvn_part = $args['side'] ?? 'all';
if (is_active_sidebar('bdvn-side')) {
    dynamic_sidebar('bdvn-side');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $bdvn_part));
}
