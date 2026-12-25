<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (BZCL_SITE['load'] as $bzcl_file) {
    require_once __DIR__ . '/inc/' . $bzcl_file . '.php';
}
unset($bzcl_file);
