<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (BDL_SITE['load'] as $bdl_file) {
    require_once __DIR__ . '/inc/' . $bdl_file . '.php';
}
unset($bdl_file);
