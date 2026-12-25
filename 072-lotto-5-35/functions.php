<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S163_SITE['load'] as $s163_file) {
    require_once __DIR__ . '/inc/' . $s163_file . '.php';
}
unset($s163_file);
