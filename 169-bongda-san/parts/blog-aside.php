<?php
defined('ABSPATH') || exit;
$bzsa_part = $args['side'] ?? 'all';
if (is_active_sidebar('bzsa-side')) {
    dynamic_sidebar('bzsa-side');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $bzsa_part));
}
