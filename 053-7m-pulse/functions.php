<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (SVPU_SITE['load'] as $svpu_file) {
    require_once __DIR__ . '/inc/' . $svpu_file . '.php';
}
unset($svpu_file);
