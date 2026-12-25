<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (BDP_SITE['load'] as $bdp_file) {
    require_once __DIR__ . '/inc/' . $bdp_file . '.php';
}
unset($bdp_file);
