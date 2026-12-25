<?php
defined('ABSPATH') || exit;
$skb_part = $args['side'] ?? 'all';
if (is_active_sidebar('skb-side')) {
    dynamic_sidebar('skb-side');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $skb_part));
}
