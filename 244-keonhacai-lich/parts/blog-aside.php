<?php
defined('ABSPATH') || exit;
$knli_part = $args['side'] ?? 'all';
if (is_active_sidebar('knli-sidepart')) {
    dynamic_sidebar('knli-sidepart');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $knli_part));
}
