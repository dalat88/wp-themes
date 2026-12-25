<?php
defined('ABSPATH') || exit;
$knt_part = $args['side'] ?? 'all';
if (is_active_sidebar('knt-side')) {
    dynamic_sidebar('knt-side');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $knt_part));
}
