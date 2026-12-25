<?php
defined('ABSPATH') || exit;
$kni_part = $args['side'] ?? 'all';
if (is_active_sidebar('kni-side')) {
    dynamic_sidebar('kni-side');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $kni_part));
}
