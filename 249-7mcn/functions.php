<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (MCN_SITE['load'] as $mcn_file) {
    require_once __DIR__ . '/inc/' . $mcn_file . '.php';
}
unset($mcn_file);
