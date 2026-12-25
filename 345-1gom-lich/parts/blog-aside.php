<?php
defined('ABSPATH') || exit;
$goli_part = $args['side'] ?? 'all';
if (is_active_sidebar('goli-wing')) {
    dynamic_sidebar('goli-wing');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $goli_part));
}
