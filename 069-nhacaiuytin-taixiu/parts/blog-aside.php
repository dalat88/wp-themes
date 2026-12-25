<?php
defined('ABSPATH') || exit;
$utou_part = $args['side'] ?? 'all';
if (is_active_sidebar('utou-side')) {
    dynamic_sidebar('utou-side');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $utou_part));
}
