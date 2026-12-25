<?php
defined('ABSPATH') || exit;
$tln_part = $args['side'] ?? 'all';
if (is_active_sidebar('tln-side')) {
    dynamic_sidebar('tln-side');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $tln_part));
}
