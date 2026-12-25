<?php
defined('ABSPATH') || exit;
$tyl_part = $args['side'] ?? 'all';
if (is_active_sidebar('tyl-side')) {
    dynamic_sidebar('tyl-side');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $tyl_part));
}
