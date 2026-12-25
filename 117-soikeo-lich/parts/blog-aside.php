<?php
defined('ABSPATH') || exit;
$skli_part = $args['side'] ?? 'all';
if (is_active_sidebar('skli-side')) {
    dynamic_sidebar('skli-side');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $skli_part));
}
