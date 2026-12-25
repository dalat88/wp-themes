<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S223_SITE['load'] as $s223_file) {
    require_once __DIR__ . '/inc/' . $s223_file . '.php';
}
unset($s223_file);
