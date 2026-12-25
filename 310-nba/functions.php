<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S172_SITE['load'] as $s172_file) {
    require_once __DIR__ . '/inc/' . $s172_file . '.php';
}
unset($s172_file);
