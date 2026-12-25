<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S296_SITE['load'] as $s296_file) {
    require_once __DIR__ . '/inc/' . $s296_file . '.php';
}
unset($s296_file);
