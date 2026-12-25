<?php
defined('ABSPATH') || exit;
$kzca_part = $args['side'] ?? 'all';
if (is_active_sidebar('kzca-side')) {
    dynamic_sidebar('kzca-side');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $kzca_part));
}
