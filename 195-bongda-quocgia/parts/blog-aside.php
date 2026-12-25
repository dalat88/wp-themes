<?php
defined('ABSPATH') || exit;
$bzqg_part = $args['side'] ?? 'all';
if (is_active_sidebar('bzqg-side')) {
    dynamic_sidebar('bzqg-side');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $bzqg_part));
}
