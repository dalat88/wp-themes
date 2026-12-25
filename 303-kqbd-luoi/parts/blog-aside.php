<?php
defined('ABSPATH') || exit;
$kzlu_part = $args['side'] ?? 'all';
if (is_active_sidebar('kzlu-side')) {
    dynamic_sidebar('kzlu-side');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $kzlu_part));
}
