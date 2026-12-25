<?php
defined('ABSPATH') || exit;
$tlp_part = $args['side'] ?? 'all';
if (is_active_sidebar('tlp-side')) {
    dynamic_sidebar('tlp-side');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $tlp_part));
}
