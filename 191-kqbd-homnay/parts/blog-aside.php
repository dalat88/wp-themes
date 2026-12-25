<?php
defined('ABSPATH') || exit;
$kzhn_part = $args['side'] ?? 'all';
if (is_active_sidebar('kzhn-side')) {
    dynamic_sidebar('kzhn-side');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $kzhn_part));
}
