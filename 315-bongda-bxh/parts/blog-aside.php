<?php
defined('ABSPATH') || exit;
$bdbh_part = $args['side'] ?? 'all';
if (is_active_sidebar('bdbh-side')) {
    dynamic_sidebar('bdbh-side');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $bdbh_part));
}
