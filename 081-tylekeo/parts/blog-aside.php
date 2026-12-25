<?php
defined('ABSPATH') || exit;
$tlk_part = $args['side'] ?? 'all';
if (is_active_sidebar('tlk-side')) {
    dynamic_sidebar('tlk-side');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $tlk_part));
}
