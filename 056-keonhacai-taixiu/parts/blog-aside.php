<?php
defined('ABSPATH') || exit;
$knou_part = $args['side'] ?? 'all';
if (is_active_sidebar('knou-sidepart')) {
    dynamic_sidebar('knou-sidepart');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $knou_part));
}
