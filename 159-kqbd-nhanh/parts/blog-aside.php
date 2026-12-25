<?php
defined('ABSPATH') || exit;
$kzna_part = $args['side'] ?? 'all';
if (is_active_sidebar('kzna-side')) {
    dynamic_sidebar('kzna-side');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $kzna_part));
}
