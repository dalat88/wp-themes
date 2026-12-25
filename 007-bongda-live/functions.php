<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (BDLV_SITE['load'] as $bdlv_file) {
    require_once __DIR__ . '/inc/' . $bdlv_file . '.php';
}
unset($bdlv_file);
