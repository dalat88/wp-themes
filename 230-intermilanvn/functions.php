<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S280_SITE['load'] as $s280_file) {
    require_once __DIR__ . '/inc/' . $s280_file . '.php';
}
unset($s280_file);
