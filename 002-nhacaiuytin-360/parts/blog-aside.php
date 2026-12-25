<?php
defined('ABSPATH') || exit;
$utts_part = $args['side'] ?? 'all';
if (is_active_sidebar('utts-side')) {
    dynamic_sidebar('utts-side');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $utts_part));
}
