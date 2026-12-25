<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S152_SITE['load'] as $s152_file) {
    require_once __DIR__ . '/inc/' . $s152_file . '.php';
}
unset($s152_file);
