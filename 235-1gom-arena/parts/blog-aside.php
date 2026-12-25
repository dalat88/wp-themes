<?php
defined('ABSPATH') || exit;
$goar_part = $args['side'] ?? 'all';
if (is_active_sidebar('goar-wing')) {
    dynamic_sidebar('goar-wing');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $goar_part));
}
