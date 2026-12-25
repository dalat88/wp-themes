<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S249_SITE['load'] as $s249_file) {
    require_once __DIR__ . '/inc/' . $s249_file . '.php';
}
unset($s249_file);
