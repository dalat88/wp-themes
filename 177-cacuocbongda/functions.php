<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (CCB_SITE['load'] as $ccb_file) {
    require_once __DIR__ . '/inc/' . $ccb_file . '.php';
}
unset($ccb_file);
