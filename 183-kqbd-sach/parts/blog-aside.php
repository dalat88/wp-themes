<?php
defined('ABSPATH') || exit;
$kzsa_part = $args['side'] ?? 'all';
if (is_active_sidebar('kzsa-side')) {
    dynamic_sidebar('kzsa-side');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $kzsa_part));
}
