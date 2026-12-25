<?php
defined('ABSPATH') || exit;
$nch_part = $args['side'] ?? 'all';
if (is_active_sidebar('nch-side')) {
    dynamic_sidebar('nch-side');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $nch_part));
}
