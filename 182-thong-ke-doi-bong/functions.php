<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S128_SITE['load'] as $s128_file) {
    require_once __DIR__ . '/inc/' . $s128_file . '.php';
}
unset($s128_file);
