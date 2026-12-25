<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S181_SITE['load'] as $s181_file) {
    require_once __DIR__ . '/inc/' . $s181_file . '.php';
}
unset($s181_file);
