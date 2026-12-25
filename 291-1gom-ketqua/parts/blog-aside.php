<?php
defined('ABSPATH') || exit;
$gokq_part = $args['side'] ?? 'all';
if (is_active_sidebar('gokq-sidepart')) {
    dynamic_sidebar('gokq-sidepart');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $gokq_part));
}
