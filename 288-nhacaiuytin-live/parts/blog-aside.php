<?php
defined('ABSPATH') || exit;
$utlv_part = $args['side'] ?? 'all';
if (is_active_sidebar('utlv-side')) {
    dynamic_sidebar('utlv-side');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $utlv_part));
}
