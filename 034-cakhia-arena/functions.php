<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (CKAR_SITE['load'] as $ckar_file) {
    require_once __DIR__ . '/inc/' . $ckar_file . '.php';
}
unset($ckar_file);
