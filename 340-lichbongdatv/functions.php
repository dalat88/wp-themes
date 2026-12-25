<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S219_SITE['load'] as $s219_file) {
    require_once __DIR__ . '/inc/' . $s219_file . '.php';
}
unset($s219_file);
