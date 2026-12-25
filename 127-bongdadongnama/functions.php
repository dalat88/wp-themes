<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S295_SITE['load'] as $s295_file) {
    require_once __DIR__ . '/inc/' . $s295_file . '.php';
}
unset($s295_file);
