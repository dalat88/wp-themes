<?php
defined('ABSPATH') || exit;
$ccp_part = $args['side'] ?? 'all';
if (is_active_sidebar('ccp-side')) {
    dynamic_sidebar('ccp-side');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $ccp_part));
}
