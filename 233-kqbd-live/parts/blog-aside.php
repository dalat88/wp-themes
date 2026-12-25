<?php
defined('ABSPATH') || exit;
$kql_part = $args['side'] ?? 'all';
if (is_active_sidebar('kql-side')) {
    dynamic_sidebar('kql-side');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $kql_part));
}
