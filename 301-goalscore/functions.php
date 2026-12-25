<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S201_SITE['load'] as $s201_file) {
    require_once __DIR__ . '/inc/' . $s201_file . '.php';
}
unset($s201_file);
