<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S145_SITE['load'] as $s145_file) {
    require_once __DIR__ . '/inc/' . $s145_file . '.php';
}
unset($s145_file);
