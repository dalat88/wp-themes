<?php
defined('ABSPATH') || exit;
$skkq_part = $args['side'] ?? 'all';
if (is_active_sidebar('skkq-side')) {
    dynamic_sidebar('skkq-side');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $skkq_part));
}
