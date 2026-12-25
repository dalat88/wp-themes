<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S132_SITE['load'] as $s132_file) {
    require_once __DIR__ . '/inc/' . $s132_file . '.php';
}
unset($s132_file);
