<?php
defined('ABSPATH') || exit;
$skmw_part = $args['side'] ?? 'all';
if (is_active_sidebar('skmw-side')) {
    dynamic_sidebar('skmw-side');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $skmw_part));
}
