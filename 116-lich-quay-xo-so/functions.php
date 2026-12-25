<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S168_SITE['load'] as $s168_file) {
    require_once __DIR__ . '/inc/' . $s168_file . '.php';
}
unset($s168_file);
