<?php
defined('ABSPATH') || exit;
$skpr_part = $args['side'] ?? 'all';
if (is_active_sidebar('skpr-side')) {
    dynamic_sidebar('skpr-side');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $skpr_part));
}
