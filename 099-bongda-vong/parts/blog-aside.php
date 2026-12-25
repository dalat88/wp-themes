<?php
defined('ABSPATH') || exit;
$bzvo_part = $args['side'] ?? 'all';
if (is_active_sidebar('bzvo-side')) {
    dynamic_sidebar('bzvo-side');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $bzvo_part));
}
