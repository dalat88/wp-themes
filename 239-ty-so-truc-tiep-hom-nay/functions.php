<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S104_SITE['load'] as $s104_file) {
    require_once __DIR__ . '/inc/' . $s104_file . '.php';
}
unset($s104_file);
