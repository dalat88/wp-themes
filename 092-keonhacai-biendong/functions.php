<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (KNBD_SITE['load'] as $knbd_file) {
    require_once __DIR__ . '/inc/' . $knbd_file . '.php';
}
unset($knbd_file);
