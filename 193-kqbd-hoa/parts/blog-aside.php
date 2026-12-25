<?php
defined('ABSPATH') || exit;
$kzho_part = $args['side'] ?? 'all';
if (is_active_sidebar('kzho-side')) {
    dynamic_sidebar('kzho-side');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $kzho_part));
}
