<?php
defined('ABSPATH') || exit;
$ncc_part = $args['side'] ?? 'all';
if (is_active_sidebar('ncc-side')) {
    dynamic_sidebar('ncc-side');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $ncc_part));
}
