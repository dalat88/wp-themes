<?php
defined('ABSPATH') || exit;
$tll_part = $args['side'] ?? 'all';
if (is_active_sidebar('tll-side')) {
    dynamic_sidebar('tll-side');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $tll_part));
}
