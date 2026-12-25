<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (SKB_SITE['load'] as $skb_file) {
    require_once __DIR__ . '/inc/' . $skb_file . '.php';
}
unset($skb_file);
