<?php
defined('ABSPATH') || exit;
$sklv_part = $args['side'] ?? 'all';
if (is_active_sidebar('sklv-side')) {
    dynamic_sidebar('sklv-side');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $sklv_part));
}
