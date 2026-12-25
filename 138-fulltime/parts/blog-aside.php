<?php
defined('ABSPATH') || exit;
$ft_part = $args['side'] ?? 'all';
if (is_active_sidebar('ft-side')) {
    dynamic_sidebar('ft-side');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $ft_part));
}
