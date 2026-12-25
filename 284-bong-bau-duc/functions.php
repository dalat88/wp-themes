<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S179_SITE['load'] as $s179_file) {
    require_once __DIR__ . '/inc/' . $s179_file . '.php';
}
unset($s179_file);
