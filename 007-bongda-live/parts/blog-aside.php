<?php
defined('ABSPATH') || exit;
$bdlv_part = $args['side'] ?? 'all';
if (is_active_sidebar('bdlv-side')) {
    dynamic_sidebar('bdlv-side');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $bdlv_part));
}
