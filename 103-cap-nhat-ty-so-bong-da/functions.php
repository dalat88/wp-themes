<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S109_SITE['load'] as $s109_file) {
    require_once __DIR__ . '/inc/' . $s109_file . '.php';
}
unset($s109_file);
