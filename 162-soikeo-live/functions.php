<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (SKLV_SITE['load'] as $sklv_file) {
    require_once __DIR__ . '/inc/' . $sklv_file . '.php';
}
unset($sklv_file);
