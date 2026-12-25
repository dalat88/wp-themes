<?php
defined('ABSPATH') || exit;
$skdc_part = $args['side'] ?? 'all';
if (is_active_sidebar('skdc-side')) {
    dynamic_sidebar('skdc-side');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $skdc_part));
}
