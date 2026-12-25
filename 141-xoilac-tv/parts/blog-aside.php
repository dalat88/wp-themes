<?php
defined('ABSPATH') || exit;
$xlt_part = $args['side'] ?? 'all';
if (is_active_sidebar('xlt-side')) {
    dynamic_sidebar('xlt-side');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $xlt_part));
}
