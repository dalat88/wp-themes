<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S230_SITE['load'] as $s230_file) {
    require_once __DIR__ . '/inc/' . $s230_file . '.php';
}
unset($s230_file);
