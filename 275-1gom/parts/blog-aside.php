<?php
defined('ABSPATH') || exit;
$gom_part = $args['side'] ?? 'all';
if (is_active_sidebar('gom-wing')) {
    dynamic_sidebar('gom-wing');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $gom_part));
}
