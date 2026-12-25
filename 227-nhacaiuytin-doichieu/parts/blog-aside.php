<?php
defined('ABSPATH') || exit;
$utdc_part = $args['side'] ?? 'all';
if (is_active_sidebar('utdc-side')) {
    dynamic_sidebar('utdc-side');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $utdc_part));
}
