<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (SKT_SITE['load'] as $skt_file) {
    require_once __DIR__ . '/inc/' . $skt_file . '.php';
}
unset($skt_file);
