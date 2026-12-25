<?php
defined('ABSPATH') || exit;
$knlv_part = $args['side'] ?? 'all';
if (is_active_sidebar('knlv-lateral')) {
    dynamic_sidebar('knlv-lateral');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $knlv_part));
}
