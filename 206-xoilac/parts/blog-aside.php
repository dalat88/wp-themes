<?php
defined('ABSPATH') || exit;
$xlc_part = $args['side'] ?? 'all';
if (is_active_sidebar('xlc-side')) {
    dynamic_sidebar('xlc-side');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $xlc_part));
}
