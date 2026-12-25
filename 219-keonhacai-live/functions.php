<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (KNL_SITE['load'] as $knl_file) {
    require_once __DIR__ . '/inc/' . $knl_file . '.php';
}
unset($knl_file);
