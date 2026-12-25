<?php
defined('ABSPATH') || exit;
$knk_part = $args['side'] ?? 'all';
if (is_active_sidebar('knk-side')) {
    dynamic_sidebar('knk-side');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $knk_part));
}
