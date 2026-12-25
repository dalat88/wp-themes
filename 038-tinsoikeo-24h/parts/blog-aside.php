<?php
defined('ABSPATH') || exit;
$tsh_part = $args['side'] ?? 'all';
if (is_active_sidebar('tsh-side')) {
    dynamic_sidebar('tsh-side');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $tsh_part));
}
