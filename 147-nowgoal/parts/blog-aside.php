<?php
defined('ABSPATH') || exit;
$nwg_part = $args['side'] ?? 'all';
if (is_active_sidebar('nwg-side')) {
    dynamic_sidebar('nwg-side');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $nwg_part));
}
