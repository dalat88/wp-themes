<?php
defined('ABSPATH') || exit;
$utra_part = $args['side'] ?? 'all';
if (is_active_sidebar('utra-side')) {
    dynamic_sidebar('utra-side');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $utra_part));
}
