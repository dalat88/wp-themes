<?php
defined('ABSPATH') || exit;
$ncp_part = $args['side'] ?? 'all';
if (is_active_sidebar('ncp-side')) {
    dynamic_sidebar('ncp-side');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $ncp_part));
}
