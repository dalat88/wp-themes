<?php
defined('ABSPATH') || exit;
$tsk_part = $args['side'] ?? 'all';
if (is_active_sidebar('tsk-side')) {
    dynamic_sidebar('tsk-side');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $tsk_part));
}
