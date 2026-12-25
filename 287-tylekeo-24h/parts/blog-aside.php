<?php
defined('ABSPATH') || exit;
$tlh_part = $args['side'] ?? 'all';
if (is_active_sidebar('tlh-side')) {
    dynamic_sidebar('tlh-side');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $tlh_part));
}
