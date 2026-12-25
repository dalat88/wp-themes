<?php
defined('ABSPATH') || exit;
$gost_part = $args['side'] ?? 'all';
if (is_active_sidebar('gost-flank')) {
    dynamic_sidebar('gost-flank');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $gost_part));
}
