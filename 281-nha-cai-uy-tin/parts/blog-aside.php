<?php
defined('ABSPATH') || exit;
$nct_part = $args['side'] ?? 'all';
if (is_active_sidebar('nct-side')) {
    dynamic_sidebar('nct-side');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $nct_part));
}
