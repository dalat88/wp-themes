<?php
defined('ABSPATH') || exit;
$utmw_part = $args['side'] ?? 'all';
if (is_active_sidebar('utmw-side')) {
    dynamic_sidebar('utmw-side');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $utmw_part));
}
