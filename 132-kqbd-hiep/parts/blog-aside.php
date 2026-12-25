<?php
defined('ABSPATH') || exit;
$kzhi_part = $args['side'] ?? 'all';
if (is_active_sidebar('kzhi-side')) {
    dynamic_sidebar('kzhi-side');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $kzhi_part));
}
