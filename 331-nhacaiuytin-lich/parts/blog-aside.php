<?php
defined('ABSPATH') || exit;
$utli_part = $args['side'] ?? 'all';
if (is_active_sidebar('utli-side')) {
    dynamic_sidebar('utli-side');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $utli_part));
}
