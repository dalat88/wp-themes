<?php
defined('ABSPATH') || exit;
$tls_part = $args['side'] ?? 'all';
if (is_active_sidebar('tls-side')) {
    dynamic_sidebar('tls-side');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $tls_part));
}
