<?php
defined('ABSPATH') || exit;
$gotv_part = $args['side'] ?? 'all';
if (is_active_sidebar('gotv-edge')) {
    dynamic_sidebar('gotv-edge');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $gotv_part));
}
