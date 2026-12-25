<?php
defined('ABSPATH') || exit;
$bdkq_part = $args['side'] ?? 'all';
if (is_active_sidebar('bdkq-side')) {
    dynamic_sidebar('bdkq-side');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $bdkq_part));
}
