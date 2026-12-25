<?php
defined('ABSPATH') || exit;
$gml_part = $args['side'] ?? 'all';
if (is_active_sidebar('gml-flank')) {
    dynamic_sidebar('gml-flank');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $gml_part));
}
