<?php
defined('ABSPATH') || exit;
$ncb_part = $args['side'] ?? 'all';
if (is_active_sidebar('ncb-side')) {
    dynamic_sidebar('ncb-side');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $ncb_part));
}
