<?php
defined('ABSPATH') || exit;
$kbh_part = $args['side'] ?? 'all';
if (is_active_sidebar('kbh-side')) {
    dynamic_sidebar('kbh-side');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $kbh_part));
}
