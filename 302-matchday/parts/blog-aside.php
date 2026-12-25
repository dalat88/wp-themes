<?php
defined('ABSPATH') || exit;
$md_part = $args['side'] ?? 'all';
if (is_active_sidebar('md-side')) {
    dynamic_sidebar('md-side');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $md_part));
}
