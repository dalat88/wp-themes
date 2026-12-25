<?php
defined('ABSPATH') || exit;
$kngd_part = $args['side'] ?? 'all';
if (is_active_sidebar('kngd-lateral')) {
    dynamic_sidebar('kngd-lateral');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $kngd_part));
}
