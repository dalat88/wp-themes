<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (KNLV_SITE['load'] as $knlv_file) {
    require_once __DIR__ . '/inc/' . $knlv_file . '.php';
}
unset($knlv_file);
